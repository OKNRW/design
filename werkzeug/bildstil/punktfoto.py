# Wendet Punktstil A (feines Stippling, Gruen 700 auf Weiss) auf ein Foto an.
# Aufruf: python3 punktfoto.py quelle ziel breite hoehe css_breite punkte_je_css_px2 radius_css
import os, sys, numpy as np
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from stipple import tone, lloyd, render
from PIL import Image
GRUEN7 = '#287a25'; WEISS = '#ffffff'
def punktfoto(src, out, W, H, css_w, dichte=0.0408, r_css=1.2, seed=1, gamma=1.1, local=1.6, power=1.8):
    im = Image.open(src).convert('RGB')
    w, h = im.size; r = W / H
    if w / h > r: nw = round(h * r); l = (w - nw) // 2; im = im.crop((l, 0, l + nw, h))
    else: nh = round(w / r); t = (h - nh) // 2; im = im.crop((0, t, w, t + nh))
    gw = min(900, W); gh = round(gw / r); s = W / gw
    L = tone(im.resize((gw, gh), Image.LANCZOS), gamma=gamma, local=local)
    dens = (1 - L) ** power
    k = W / css_w                     # Ausgabepixel je CSS-Pixel
    css_area = (W / k) * (H / k)
    n = int(css_area * dichte)
    pts = lloyd(dens, n, iters=26, seed=seed) * s
    lv = dens[np.clip((pts[:, 1] / s).astype(int), 0, gh - 1), np.clip((pts[:, 0] / s).astype(int), 0, gw - 1)]
    rad = r_css * k * (0.65 + 0.7 * lv)
    img = render([(pts, rad, GRUEN7)], (W, H), WEISS)
    if out.endswith('.webp'): img.save(out, 'WEBP', quality=72, method=6)
    else: img.save(out, 'PNG')
    return n
if __name__ == '__main__':
    a = sys.argv
    print(punktfoto(a[1], a[2], int(a[3]), int(a[4]), float(a[5]), float(a[6]), float(a[7])))
