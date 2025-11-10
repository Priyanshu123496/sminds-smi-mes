#!/usr/bin/env python
import argparse
import json
import os
import re
import sys

try:
    import cv2
    import numpy as np
    from PIL import Image
    import pytesseract
except Exception as e:
    # Print an error in JSON and exit non-zero so PHP can surface it
    sys.stderr.write(f"Import error: {e}\n")
    sys.exit(2)


def crop_display_region(img):
    """Attempt to crop the 7‑segment display region.
    First try to isolate red lit segments in HSV; fall back to a centered crop.
    Returns a BGR image of the cropped region."""
    h, w = img.shape[:2]
    # Conservative center crop as fallback (focus around middle area where display likely is)
    cx1, cy1 = int(w * 0.18), int(h * 0.28)
    cx2, cy2 = int(w * 0.82), int(h * 0.65)
    center_crop = img[cy1:cy2, cx1:cx2]

    try:
        hsv = cv2.cvtColor(img, cv2.COLOR_BGR2HSV)
        # Red color may wrap HSV hue, combine two ranges
        mask1 = cv2.inRange(hsv, (0, 70, 60), (10, 255, 255))
        mask2 = cv2.inRange(hsv, (170, 70, 60), (180, 255, 255))
        mask = cv2.bitwise_or(mask1, mask2)
        kernel = np.ones((3, 3), np.uint8)
        mask = cv2.morphologyEx(mask, cv2.MORPH_OPEN, kernel, iterations=1)
        mask = cv2.dilate(mask, kernel, iterations=2)

        cnts, _ = cv2.findContours(mask, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
        if not cnts:
            return center_crop
        # Choose a wide contour near center — typical of a multi-digit window
        best = None
        best_score = -1
        img_center = (w / 2.0, h / 2.0)
        for c in cnts:
            x, y, cw, ch = cv2.boundingRect(c)
            area = cw * ch
            ar = cw / float(ch + 1e-6)
            # Score: prefer wide rectangles, closer to image center, sufficient area
            cx, cy = x + cw / 2.0, y + ch / 2.0
            dist = ((cx - img_center[0]) ** 2 + (cy - img_center[1]) ** 2) ** 0.5
            score = area * (1 + ar) / (1 + dist)
            if area > 500 and ar > 1.5 and score > best_score:
                best = (x, y, cw, ch)
                best_score = score
        if best is None:
            return center_crop
        x, y, cw, ch = best
        pad = 6
        x1 = max(x - pad, 0)
        y1 = max(y - pad, 0)
        x2 = min(x + cw + pad, w)
        y2 = min(y + ch + pad, h)
        roi = img[y1:y2, x1:x2]
        return roi if roi.size else center_crop
    except Exception:
        return center_crop


def preprocess(img):
    # Work on a cropped region around the display
    img = crop_display_region(img)
    # Convert to grayscale
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    # Normalize contrast and reduce noise
    gray = cv2.equalizeHist(gray)
    gray = cv2.medianBlur(gray, 3)
    # Binary threshold
    _, th = cv2.threshold(gray, 0, 255, cv2.THRESH_BINARY + cv2.THRESH_OTSU)
    inv = cv2.bitwise_not(th)
    # Keep variant with more external contours (typical for lit segments)
    cnts_th, _ = cv2.findContours(th.copy(), cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
    cnts_inv, _ = cv2.findContours(inv.copy(), cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
    bw = inv if len(cnts_inv) > len(cnts_th) else th
    # Tighten to non-empty area
    nz = cv2.findNonZero(255 - bw)
    if nz is not None:
        x, y, w2, h2 = cv2.boundingRect(nz)
        bw = bw[max(y - 4, 0): y + h2 + 4, max(x - 4, 0): x + w2 + 4]
    # Scale up for OCR
    bw = cv2.resize(bw, None, fx=2.0, fy=2.0, interpolation=cv2.INTER_CUBIC)
    return bw


def correct_common_misreads(s: str) -> str:
    # Replace common OCR mistakes for 7-seg / digital displays
    mapping = {
        'O': '0', 'o': '0', 'D': '0',
        'I': '1', 'l': '1', '|': '1',
        'Z': '2',
        'S': '5', 's': '5',
        'B': '8',
        'g': '9', 'q': '9'
    }
    return ''.join(mapping.get(c, c) for c in s)


def ocr_digits(img):
    # Tesseract configuration targeting digits
    configs = [
        r"--oem 1 --psm 7 -c tessedit_char_whitelist=0123456789.",
        r"--oem 1 --psm 8 -c tessedit_char_whitelist=0123456789.",
        r"--oem 1 --psm 6 -c tessedit_char_whitelist=0123456789."
    ]

    for cfg in configs:
        txt = pytesseract.image_to_string(img, config=cfg)
        if txt:
            cleaned = correct_common_misreads(txt)
            m = re.search(r"([0-9]+(?:\.[0-9]+)?)", cleaned)
            if m:
                return m.group(1)
    # Fallback: try data-level extraction
    try:
        data = pytesseract.image_to_data(img, output_type=pytesseract.Output.DICT)
        parts = []
        for t in data.get('text', []):
            if not t:
                continue
            t2 = correct_common_misreads(t)
            t3 = re.sub(r"[^0-9.]", "", t2)
            if t3:
                parts.append(t3)
        if parts:
            # Join and extract first plausible number
            s = ''.join(parts)
            m = re.search(r"([0-9]+(?:\.[0-9]+)?)", s)
            if m:
                return m.group(1)
    except Exception:
        pass
    return None


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument('--image', required=True, help='Path to input image')
    parser.add_argument('--tesseract', default=os.environ.get('TESSERACT_CMD', ''), help='Path to tesseract executable if not on PATH')
    args = parser.parse_args()

    if args.tesseract:
        pytesseract.pytesseract.tesseract_cmd = args.tesseract

    if not os.path.isfile(args.image):
        print(json.dumps({'error': 'file_not_found', 'path': args.image}))
        sys.exit(1)

    img = cv2.imread(args.image)
    if img is None:
        print(json.dumps({'error': 'load_failed'}))
        sys.exit(1)

    proc = preprocess(img)
    # Convert to PIL Image for pytesseract
    pil = Image.fromarray(proc)
    value = ocr_digits(pil)
    if not value:
        print(json.dumps({'value': ''}))
        sys.exit(0)
    print(json.dumps({'value': value}))


if __name__ == '__main__':
    main()
