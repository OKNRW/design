# Klare, reduzierte Grafiken im Stil der Beitragsbilder: flach, schwarze Konturen, Grün und Weiß,
# durchsichtiger Hintergrund, höchstens ein Knoten mit roter Kontur (Entscheidung 42).
# Aufruf aus dem Wurzelverzeichnis: python3 werkzeug/bildstil/grafik.py [zielordner]
import math

INK = "#1a1a1a"      # neutral-900
ROT = "#c20e1a"      # text-highlight (rot-700), nur ein Akzent je Grafik
GRUEN = "#3aaa35"    # gruen-500
WEISS = "#ffffff"
LINIE = 4.5
RAND = 5


def f(v):
    return f"{v:.1f}".rstrip("0").rstrip(".")


def linien(paare):
    d = " ".join(f"M{f(a[0])} {f(a[1])}L{f(b[0])} {f(b[1])}" for a, b in paare)
    return f'<path d="{d}" fill="none" stroke="{INK}" stroke-width="{LINIE}" stroke-linecap="round"/>\n'


def knoten(x, y, r, fill, rand=INK):
    return f'<circle cx="{f(x)}" cy="{f(y)}" r="{f(r)}" fill="{fill}" stroke="{rand}" stroke-width="{RAND}"/>\n'


def punkt(x, y, r=8):
    return f'<circle cx="{f(x)}" cy="{f(y)}" r="{r}" fill="{INK}"/>\n'


def person(x, y, r, fill, rand=INK):
    s = knoten(x, y, r, fill, rand)
    s += f'<circle cx="{f(x)}" cy="{f(y - 0.2 * r)}" r="{f(0.18 * r)}" fill="{INK}"/>\n'
    s += (f'<path d="M{f(x - 0.33 * r)} {f(y + 0.38 * r)}A{f(0.33 * r)} {f(0.32 * r)} 0 0 1 '
          f'{f(x + 0.33 * r)} {f(y + 0.38 * r)}Z" fill="{INK}"/>\n')
    return s


def rathaus(x, y, r):
    s = knoten(x, y, r, WEISS)
    R = r
    s += (f'<path d="M{f(x - 0.52 * R)} {f(y - 0.17 * R)}L{f(x)} {f(y - 0.5 * R)}L{f(x + 0.52 * R)} '
          f'{f(y - 0.17 * R)}Z" fill="{INK}" stroke="{INK}" stroke-width="3" stroke-linejoin="round"/>\n')
    for i in range(4):
        cx = x - 0.36 * R + i * 0.24 * R
        s += f'<rect x="{f(cx - 0.055 * R)}" y="{f(y - 0.08 * R)}" width="{f(0.11 * R)}" height="{f(0.36 * R)}" fill="{INK}"/>\n'
    s += f'<rect x="{f(x - 0.55 * R)}" y="{f(y + 0.32 * R)}" width="{f(1.1 * R)}" height="{f(0.11 * R)}" rx="2" fill="{INK}"/>\n'
    return s


def daten(x, y, r):
    s = knoten(x, y, r, GRUEN)
    R = r
    basis = y + 0.38 * R
    for i, h in enumerate((0.34, 0.66, 0.5)):
        cx = x - 0.26 * R + i * 0.26 * R
        s += (f'<rect x="{f(cx - 0.085 * R)}" y="{f(basis - h * R)}" width="{f(0.17 * R)}" '
              f'height="{f(h * R)}" rx="2.5" fill="{INK}"/>\n')
    return s


def karte(x, y, w, h, fill, zeilen=2):
    s = (f'<rect x="{f(x)}" y="{f(y)}" width="{f(w)}" height="{f(h)}" rx="5" fill="{fill}" '
         f'stroke="{INK}" stroke-width="4" stroke-linejoin="round"/>\n')
    for i in range(zeilen):
        ly = y + h * (0.38 + i * 0.26)
        lw = w * (0.56 if i == 0 else 0.38)
        s += (f'<path d="M{f(x + w * 0.2)} {f(ly)}h{f(lw)}" stroke="{INK}" stroke-width="4" '
              f'stroke-linecap="round"/>\n')
    return s


def leer(w, h):
    return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w} {h}" width="{w}" height="{h}">\n'


def anliegen_reduziert():
    W, H = 600, 500
    A, B, C, J = (150, 192), (450, 192), (300, 372), (300, 270)
    s = leer(W, H)
    s += linien([(A, J), (B, J), (C, J), (A, (52, 282)), (B, (548, 282))])
    s += punkt(*J, 9) + punkt(52, 282, 7) + punkt(548, 282, 7)
    s += rathaus(*A, 62)
    s += daten(*B, 62)
    s += person(*C, 62, WEISS, ROT)
    return s + "</svg>\n"


def tisch_reduziert():
    W, H = 480, 380
    M = (240, 200)
    s = leer(W, H)
    pts = [(M[0] + 175 * math.cos(math.radians(a)), M[1] + 140 * math.sin(math.radians(a)))
           for a in (-90, -18, 54, 126, 198)]
    s += linien([(p, M) for p in pts])
    s += f'<ellipse cx="{M[0]}" cy="{M[1]}" rx="100" ry="78" fill="{WEISS}" stroke="{INK}" stroke-width="{RAND}"/>\n'
    s += karte(188, 168, 60, 42, GRUEN)
    s += karte(234, 192, 60, 42, WEISS)
    stil = [(GRUEN, INK), (WEISS, ROT), (GRUEN, INK), (WEISS, INK), (GRUEN, INK)]
    for p, (fill, rand) in zip(pts, stil):
        s += person(*p, 31, fill, rand)
    return s + "</svg>\n"


if __name__ == "__main__":
    import sys
    out = sys.argv[1] if len(sys.argv) > 1 else "assets/grafiken"
    open(f"{out}/anliegen.svg", "w").write(anliegen_reduziert())
    open(f"{out}/grundsaetze.svg", "w").write(tisch_reduziert())
    print("ok")
