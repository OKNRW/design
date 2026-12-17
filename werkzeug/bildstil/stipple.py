# Organischer Punktstil (Stippling) fuer Fotos: gewichtetes Voronoi-Stippling und organisches Raster
import numpy as np
from PIL import Image, ImageFilter, ImageOps, ImageDraw
from scipy.spatial import cKDTree

def tone(img, gamma=1.0, local=1.2):
    g = ImageOps.autocontrast(img.convert('L'), cutoff=1)
    g = g.filter(ImageFilter.UnsharpMask(radius=24, percent=int(local*100), threshold=0))
    a = np.asarray(g, dtype=np.float32) / 255.0
    return np.clip(a, 0, 1) ** gamma

def lloyd(dens, n, iters=24, seed=1):
    h, w = dens.shape
    rng = np.random.default_rng(seed)
    p = dens.ravel() / dens.sum()
    idx = rng.choice(h * w, size=n, replace=False, p=p)
    pts = np.stack([idx % w + rng.random(n), idx // w + rng.random(n)], 1).astype(np.float64)
    yy, xx = np.mgrid[0:h, 0:w]
    grid = np.stack([xx.ravel() + .5, yy.ravel() + .5], 1)
    wts = dens.ravel().astype(np.float64) + 1e-6
    for _ in range(iters):
        _, lab = cKDTree(pts).query(grid, workers=-1)
        m = np.bincount(lab, weights=wts, minlength=n)
        cx = np.bincount(lab, weights=wts * grid[:, 0], minlength=n)
        cy = np.bincount(lab, weights=wts * grid[:, 1], minlength=n)
        ok = m > 1e-4
        pts[ok, 0] = cx[ok] / m[ok]; pts[ok, 1] = cy[ok] / m[ok]
    return pts

def poisson(w, h, r, seed=2, k=20):
    # Bridson-Verfahren fuer blaues Rauschen
    rng = np.random.default_rng(seed); cell = r / np.sqrt(2)
    gw, gh = int(w / cell) + 1, int(h / cell) + 1
    grid = -np.ones((gh, gw), dtype=np.int64); pts = []; act = []
    def add(q):
        pts.append(q); act.append(len(pts) - 1); grid[int(q[1] / cell), int(q[0] / cell)] = len(pts) - 1
    add((rng.random() * w, rng.random() * h))
    while act:
        i = act[rng.integers(len(act))]; base = pts[i]; found = False
        for _ in range(k):
            a = rng.random() * 2 * np.pi; d = r * (1 + rng.random())
            q = (base[0] + d * np.cos(a), base[1] + d * np.sin(a))
            if not (0 <= q[0] < w and 0 <= q[1] < h): continue
            gx, gy = int(q[0] / cell), int(q[1] / cell); bad = False
            for yy in range(max(gy - 2, 0), min(gy + 3, gh)):
                for xx in range(max(gx - 2, 0), min(gx + 3, gw)):
                    j = grid[yy, xx]
                    if j >= 0 and (pts[j][0] - q[0]) ** 2 + (pts[j][1] - q[1]) ** 2 < r * r: bad = True; break
                if bad: break
            if not bad: add(q); found = True; break
        if not found: act.remove(i)
    return np.array(pts)

def render(layers, size, ground, ss=2):
    # layers: Liste von (punkte in Ausgabepixeln, radien, farbe)
    W, H = size
    im = Image.new('RGB', (W * ss, H * ss), ground); d = ImageDraw.Draw(im)
    for pts, rad, col in layers:
        for (x, y), r in zip(pts, rad):
            r *= ss; x *= ss; y *= ss
            d.ellipse((x - r, y - r, x + r, y + r), fill=col)
    return im.resize(size, Image.LANCZOS)
