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


def preprocess(img):
    # Convert to grayscale
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    # Reduce noise but keep edges
    gray = cv2.medianBlur(gray, 3)
    # Try Otsu threshold
    _, th = cv2.threshold(gray, 0, 255, cv2.THRESH_BINARY + cv2.THRESH_OTSU)
    # Ensure digits are dark on light background or vice versa; pick the variant with more foreground pixels typical for digits
    inv = cv2.bitwise_not(th)
    # Choose the variant with more black digits area by checking which has more contours
    cnts_th, _ = cv2.findContours(th.copy(), cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
    cnts_inv, _ = cv2.findContours(inv.copy(), cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
    bw = inv if len(cnts_inv) > len(cnts_th) else th

    # Optional: tighten ROI to non-empty area
    nz = cv2.findNonZero(255 - bw)  # digits as dark (0)
    if nz is not None:
        x, y, w, h = cv2.boundingRect(nz)
        roi = bw[max(y - 4, 0): y + h + 4, max(x - 4, 0): x + w + 4]
    else:
        roi = bw

    # Scale up for OCR
    scale = 2
    roi = cv2.resize(roi, None, fx=scale, fy=scale, interpolation=cv2.INTER_CUBIC)

    return roi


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

