# Generates the simple app icons in web-src/icons/ (run once; output is committed).
import sys
from PIL import Image, ImageDraw, ImageFont
out = sys.argv[1]
for size in (192, 512):
    img = Image.new('RGB', (size, size), '#c9775a')
    d = ImageDraw.Draw(img)
    try:
        font = ImageFont.truetype('/usr/share/fonts/truetype/dejavu/DejaVuSerif-Bold.ttf', int(size * 0.38))
    except OSError:
        font = ImageFont.load_default()
    d.text((size / 2, size / 2), 'MM', fill='#fdfaf7', font=font, anchor='mm')
    img.save(f'{out}/icon-{size}.png')
