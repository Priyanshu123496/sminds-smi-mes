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


SEG_MAP = {
    frozenset(list('abcefg')): '0',
    frozenset(list('bc')): '1',
    frozenset(list('abdeg')): '2',
    frozenset(list('abcdg')): '3',
    frozenset(list('bcfg')): '4',
    frozenset(list('acdfg')): '5',
    frozenset(list('acdefg')): '6',
    frozenset(list('abc')): '7',
    frozenset(list('abcdefg')): '8',
    frozenset(list('abcdfg')): '9',
}


def sample_on(bw, x0, y0, x1, y1, thr=0.5):
    h, w = bw.shape[:2]
    xa = max(0, min(w - 1, int(x0)))
    xb = max(0, min(w, int(x1)))
    ya = max(0, min(h - 1, int(y0)))
    yb = max(0, min(h, int(y1)))
    if xb <= xa or yb <= ya:
        return False
    roi = bw[ya:yb, xa:xb]
    if roi.size == 0:
        return False
    on = (roi > 0).sum() / float(roi.size)
    return on >= thr


def decode_7seg(bw):
    # Expect digits as white (255). If not, invert
    if (bw > 0).sum() < (bw == 0).sum():
        bw = cv2.bitwise_not(bw)
    h, w = bw.shape[:2]
    # Vertical projection to split digits
    proj = (bw > 0).sum(axis=0)
    m = proj.max() if proj.size else 0
    if m <= 0:
        return None
    thr = max(1, int(0.2 * m))
    groups = []
    in_run = False
    s = 0
    for x in range(w):
        if proj[x] >= thr and not in_run:
            in_run = True
            s = x
        elif proj[x] < thr and in_run:
            in_run = False
            groups.append((s, x))
    if in_run:
        groups.append((s, w))
    # Filter and sort regions
    cand = []
    for (xs, xe) in groups:
        ww = xe - xs
        if ww < max(4, w * 0.03):
            continue
        cand.append((xs, xe))
    if not cand:
        return None
    # Detect small dot contours (decimal point)
    cnts, _ = cv2.findContours(bw.copy(), cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
    areas = [cv2.contourArea(c) for c in cnts]
    big_h = 0
    for c in cnts:
        x, y, cw, ch = cv2.boundingRect(c)
        if ch > big_h:
            big_h = ch
    dots_x = []
    for c in cnts:
        x, y, cw, ch = cv2.boundingRect(c)
        if ch < max(2, 0.25 * big_h) and cw < max(2, 0.25 * big_h) and y > h * 0.55:
            dots_x.append(x + cw / 2.0)

    result = []
    cand.sort()
    for xs, xe in cand:
        ww = xe - xs
        ys, ye = 0, h
        # sample segments inside this digit box
        x0 = xs
        y0 = ys
        x1 = xe
        y1 = ye
        W = x1 - x0
        H = y1 - y0
        if W <= 0 or H <= 0:
            continue
        segs = set()
        if sample_on(bw, x0 + 0.20 * W, y0 + 0.05 * H, x0 + 0.80 * W, y0 + 0.18 * H):
            segs.add('a')
        if sample_on(bw, x0 + 0.78 * W, y0 + 0.18 * H, x0 + 0.94 * W, y0 + 0.48 * H):
            segs.add('b')
        if sample_on(bw, x0 + 0.78 * W, y0 + 0.52 * H, x0 + 0.94 * W, y0 + 0.85 * H):
            segs.add('c')
        if sample_on(bw, x0 + 0.20 * W, y0 + 0.82 * H, x0 + 0.80 * W, y0 + 0.95 * H):
            segs.add('d')
        if sample_on(bw, x0 + 0.06 * W, y0 + 0.52 * H, x0 + 0.22 * W, y0 + 0.85 * H):
            segs.add('e')
        if sample_on(bw, x0 + 0.06 * W, y0 + 0.18 * H, x0 + 0.22 * W, y0 + 0.48 * H):
            segs.add('f')
        if sample_on(bw, x0 + 0.20 * W, y0 + 0.46 * H, x0 + 0.80 * W, y0 + 0.60 * H):
            segs.add('g')
        key = frozenset(segs)
        digit = SEG_MAP.get(key)
        if digit is None:
            return None
        result.append((xs, digit))

    # Insert decimal point if any dot centers lie between digits
    result.sort()
    out = ''
    for i, (xpos, d) in enumerate(result):
        out += d
        if i < len(result) - 1:
            mid = (result[i][0] + result[i + 1][0]) / 2.0
            for dx in dots_x:
                if result[i][0] < dx < result[i + 1][0]:
                    out += '.'
                    break
    return out if out else None


def ocr_digits(img):
    # Try fast 7-segment decoder first
    try:
        # Convert PIL image to OpenCV binary
        cv_img = np.array(img)
        if len(cv_img.shape) == 3:
            gray = cv2.cvtColor(cv_img, cv2.COLOR_RGB2GRAY)
        else:
            gray = cv_img
        _, bw = cv2.threshold(gray, 0, 255, cv2.THRESH_BINARY + cv2.THRESH_OTSU)
        val = decode_7seg(bw)
        if val:
            return val
    except Exception:
        pass

    # Fallback to Tesseract configs
    configs = [
        r"--oem 1 --psm 7 -c tessedit_char_whitelist=0123456789.",
        r"--oem 1 --psm 8 -c tessedit_char_whitelist=0123456789.",
        r"--oem 1 --psm 6 -c tessedit_char_whitelist=0123456789. -c load_system_dawg=0 -c load_freq_dawg=0"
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
