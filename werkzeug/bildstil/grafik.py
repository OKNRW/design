# Klare, reduzierte Grafiken im Stil der Beitragsbilder: flach, schwarze Konturen, Grün und Weiß,
# durchsichtiger Hintergrund, höchstens ein Knoten mit roter Kontur (Entscheidung 42).
# Aufruf aus dem Wurzelverzeichnis: python3 werkzeug/bildstil/grafik.py [zielordner]
import math

INK = "#1a1a1a"      # neutral-900
ROT = "#c20e1a"      # text-highlight (rot-700), nur ein Akzent je Grafik
GRUEN = "#287a25"    # gruen-700 (Entscheidung 87)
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


# ---- Piktogramme für die Themenfelder (Version 0.6) ----

def auge(x, y, r, fill=GRUEN, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r
    s += (f'<path d="M{f(x - 0.56 * R)} {f(y)}Q{f(x)} {f(y - 0.5 * R)} {f(x + 0.56 * R)} {f(y)}'
          f'Q{f(x)} {f(y + 0.5 * R)} {f(x - 0.56 * R)} {f(y)}Z" fill="{WEISS}" stroke="{INK}" stroke-width="4" stroke-linejoin="round"/>\n')
    s += f'<circle cx="{f(x)}" cy="{f(y)}" r="{f(0.17 * R)}" fill="{INK}"/>\n'
    return s


def dokument(x, y, r, fill=WEISS, rand=INK, blatt=GRUEN):
    s = knoten(x, y, r, fill, rand)
    R = r
    w, h, k = 0.62 * R, 0.8 * R, 0.2 * R
    x0, y0 = x - w / 2, y - h / 2
    s += (f'<path d="M{f(x0)} {f(y0)}h{f(w - k)}l{f(k)} {f(k)}v{f(h - k)}h{f(-w)}Z" fill="{blatt}" '
          f'stroke="{INK}" stroke-width="4" stroke-linejoin="round"/>\n')
    for i, lw in enumerate((0.62, 0.62, 0.4)):
        ly = y0 + h * (0.42 + i * 0.18)
        s += f'<path d="M{f(x0 + 0.18 * w)} {f(ly)}h{f(lw * w)}" stroke="{INK}" stroke-width="4" stroke-linecap="round"/>\n'
    return s


def tabelle(x, y, r, fill=WEISS, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r
    w, h = 0.86 * R, 0.66 * R
    x0, y0 = x - w / 2, y - h / 2
    s += f'<rect x="{f(x0)}" y="{f(y0)}" width="{f(w)}" height="{f(h)}" rx="4" fill="{GRUEN}" stroke="{INK}" stroke-width="4"/>\n'
    s += f'<rect x="{f(x0)}" y="{f(y0)}" width="{f(w)}" height="{f(h / 3)}" rx="4" fill="{INK}"/>\n'
    d = f"M{f(x0)} {f(y0 + 2 * h / 3)}h{f(w)}M{f(x0 + w / 3)} {f(y0 + h / 3)}v{f(2 * h / 3)}M{f(x0 + 2 * w / 3)} {f(y0 + h / 3)}v{f(2 * h / 3)}"
    s += f'<path d="{d}" stroke="{INK}" stroke-width="3.5"/>\n'
    return s


def sprechblase(x, y, r, fill=GRUEN, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r
    x0, y0, w, h = x - 0.5 * R, y - 0.4 * R, R, 0.62 * R
    s += (f'<path d="M{f(x0 + 0.12 * R)} {f(y0)}h{f(w - 0.24 * R)}q{f(0.12 * R)} 0 {f(0.12 * R)} {f(0.12 * R)}'
          f'v{f(h - 0.24 * R)}q0 {f(0.12 * R)} {f(-0.12 * R)} {f(0.12 * R)}H{f(x - 0.04 * R)}l{f(-0.24 * R)} {f(0.22 * R)}'
          f'v{f(-0.22 * R)}H{f(x0 + 0.12 * R)}q{f(-0.12 * R)} 0 {f(-0.12 * R)} {f(-0.12 * R)}V{f(y0 + 0.12 * R)}'
          f'q0 {f(-0.12 * R)} {f(0.12 * R)} {f(-0.12 * R)}Z" fill="{INK}"/>\n')
    for i in (-1, 0, 1):
        s += f'<circle cx="{f(x + i * 0.24 * R)}" cy="{f(y0 + h / 2)}" r="{f(0.07 * R)}" fill="{WEISS}"/>\n'
    return s


def gluehbirne(x, y, r, fill=GRUEN, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r
    cy = y - 0.12 * R
    s += f'<circle cx="{f(x)}" cy="{f(cy)}" r="{f(0.3 * R)}" fill="{WEISS}" stroke="{INK}" stroke-width="4"/>\n'
    s += f'<rect x="{f(x - 0.15 * R)}" y="{f(cy + 0.26 * R)}" width="{f(0.3 * R)}" height="{f(0.24 * R)}" rx="3" fill="{INK}"/>\n'
    d = (f"M{f(x)} {f(cy - 0.44 * R)}v{f(-0.12 * R)}"
         f"M{f(x - 0.4 * R)} {f(cy - 0.22 * R)}l{f(-0.09 * R)} {f(-0.08 * R)}"
         f"M{f(x + 0.4 * R)} {f(cy - 0.22 * R)}l{f(0.09 * R)} {f(-0.08 * R)}")
    s += f'<path d="{d}" stroke="{INK}" stroke-width="4" stroke-linecap="round"/>\n'
    return s


def code(x, y, r, fill=GRUEN, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r
    d = (f"M{f(x - 0.2 * R)} {f(y - 0.26 * R)}L{f(x - 0.46 * R)} {f(y)}L{f(x - 0.2 * R)} {f(y + 0.26 * R)}"
         f"M{f(x + 0.2 * R)} {f(y - 0.26 * R)}L{f(x + 0.46 * R)} {f(y)}L{f(x + 0.2 * R)} {f(y + 0.26 * R)}"
         f"M{f(x + 0.08 * R)} {f(y - 0.34 * R)}L{f(x - 0.08 * R)} {f(y + 0.34 * R)}")
    s += f'<path d="{d}" fill="none" stroke="{INK}" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>\n'
    return s


def schloss_offen(x, y, r, fill=WEISS, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r
    s += (f'<path d="M{f(x - 0.2 * R)} {f(y - 0.02 * R)}V{f(y - 0.3 * R)}A{f(0.2 * R)} {f(0.2 * R)} 0 0 1 '
          f'{f(x + 0.2 * R)} {f(y - 0.3 * R)}V{f(y - 0.2 * R)}" fill="none" stroke="{INK}" stroke-width="6" stroke-linecap="round" '
          f'transform="translate({f(-0.16 * R)} 0)"/>\n')
    s += f'<rect x="{f(x - 0.34 * R)}" y="{f(y - 0.04 * R)}" width="{f(0.68 * R)}" height="{f(0.46 * R)}" rx="5" fill="{GRUEN}" stroke="{INK}" stroke-width="4"/>\n'
    s += f'<circle cx="{f(x)}" cy="{f(y + 0.16 * R)}" r="{f(0.07 * R)}" fill="{INK}"/>\n'
    return s


def buch(x, y, r, fill=WEISS, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r
    links = (f"M{f(x)} {f(y - 0.2 * R)}Q{f(x - 0.24 * R)} {f(y - 0.34 * R)} {f(x - 0.52 * R)} {f(y - 0.26 * R)}"
             f"V{f(y + 0.3 * R)}Q{f(x - 0.24 * R)} {f(y + 0.22 * R)} {f(x)} {f(y + 0.34 * R)}Z")
    rechts = (f"M{f(x)} {f(y - 0.2 * R)}Q{f(x + 0.24 * R)} {f(y - 0.34 * R)} {f(x + 0.52 * R)} {f(y - 0.26 * R)}"
              f"V{f(y + 0.3 * R)}Q{f(x + 0.24 * R)} {f(y + 0.22 * R)} {f(x)} {f(y + 0.34 * R)}Z")
    for d in (links, rechts):
        s += f'<path d="{d}" fill="{GRUEN}" stroke="{INK}" stroke-width="4" stroke-linejoin="round"/>\n'
    return s


def herz(x, y, r, fill=WEISS, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r
    d = (f"M{f(x)} {f(y + 0.38 * R)}C{f(x - 0.62 * R)} {f(y - 0.02 * R)} {f(x - 0.36 * R)} {f(y - 0.52 * R)} {f(x)} {f(y - 0.2 * R)}"
         f"C{f(x + 0.36 * R)} {f(y - 0.52 * R)} {f(x + 0.62 * R)} {f(y - 0.02 * R)} {f(x)} {f(y + 0.38 * R)}Z")
    s += f'<path d="{d}" fill="{GRUEN}" stroke="{INK}" stroke-width="4" stroke-linejoin="round"/>\n'
    return s


def wahlurne(x, y, r, fill=WEISS, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r
    s += (f'<rect x="{f(x - 0.2 * R)}" y="{f(y - 0.48 * R)}" width="{f(0.4 * R)}" height="{f(0.46 * R)}" rx="3" '
          f'fill="{WEISS}" stroke="{INK}" stroke-width="4"/>\n')
    s += (f'<path d="M{f(x - 0.09 * R)} {f(y - 0.28 * R)}l{f(0.06 * R)} {f(0.07 * R)}l{f(0.12 * R)} {f(-0.13 * R)}" '
          f'fill="none" stroke="{INK}" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>\n')
    s += f'<rect x="{f(x - 0.44 * R)}" y="{f(y - 0.06 * R)}" width="{f(0.88 * R)}" height="{f(0.5 * R)}" rx="5" fill="{GRUEN}" stroke="{INK}" stroke-width="4"/>\n'
    s += f'<path d="M{f(x - 0.26 * R)} {f(y - 0.06 * R)}h{f(0.52 * R)}" stroke="{INK}" stroke-width="7" stroke-linecap="round"/>\n'
    return s


def funken(x, y, r, fill=GRUEN, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r

    def stern(cx, cy, a):
        k = 0.12 * a
        return (f"M{f(cx)} {f(cy - a)}C{f(cx + k)} {f(cy - k)} {f(cx + k)} {f(cy - k)} {f(cx + a)} {f(cy)}"
                f"C{f(cx + k)} {f(cy + k)} {f(cx + k)} {f(cy + k)} {f(cx)} {f(cy + a)}"
                f"C{f(cx - k)} {f(cy + k)} {f(cx - k)} {f(cy + k)} {f(cx - a)} {f(cy)}"
                f"C{f(cx - k)} {f(cy - k)} {f(cx - k)} {f(cy - k)} {f(cx)} {f(cy - a)}Z")
    s += f'<path d="{stern(x - 0.08 * R, y + 0.06 * R, 0.46 * R)}" fill="{INK}"/>\n'
    s += f'<path d="{stern(x + 0.36 * R, y - 0.32 * R, 0.18 * R)}" fill="{INK}"/>\n'
    return s


def waage(x, y, r, fill=WEISS, rand=INK):
    s = knoten(x, y, r, fill, rand)
    R = r
    d = (f"M{f(x)} {f(y - 0.42 * R)}V{f(y + 0.36 * R)}M{f(x - 0.26 * R)} {f(y + 0.36 * R)}h{f(0.52 * R)}"
         f"M{f(x - 0.46 * R)} {f(y - 0.26 * R)}H{f(x + 0.46 * R)}"
         f"M{f(x - 0.46 * R)} {f(y - 0.26 * R)}L{f(x - 0.6 * R)} {f(y + 0.04 * R)}M{f(x - 0.46 * R)} {f(y - 0.26 * R)}L{f(x - 0.32 * R)} {f(y + 0.04 * R)}"
         f"M{f(x + 0.46 * R)} {f(y - 0.26 * R)}L{f(x + 0.32 * R)} {f(y + 0.04 * R)}M{f(x + 0.46 * R)} {f(y - 0.26 * R)}L{f(x + 0.6 * R)} {f(y + 0.04 * R)}")
    s += f'<path d="{d}" fill="none" stroke="{INK}" stroke-width="4" stroke-linecap="round"/>\n'
    for sx in (-1, 1):
        cx = x + sx * 0.46 * R
        s += (f'<path d="M{f(cx - 0.16 * R)} {f(y + 0.04 * R)}A{f(0.16 * R)} {f(0.13 * R)} 0 0 0 {f(cx + 0.16 * R)} {f(y + 0.04 * R)}Z" '
              f'fill="{GRUEN}" stroke="{INK}" stroke-width="4" stroke-linejoin="round"/>\n')
    return s


def netz(W, H, mitte, aussen, enden=()):
    """Linien von jedem äußeren Knoten zur Mitte, dazu kurze Linien mit Endpunkt."""
    s = leer(W, H)
    s += linien([(p[:2], mitte[:2]) for p in aussen] + [(a, b) for a, b in enden])
    for _, b in enden:
        s += punkt(*b, 7)
    return s


def feld_offene_verwaltung():
    W, H = 480, 360
    M, A, B, C = (240, 176), (88, 96), (392, 96), (240, 304)
    s = netz(W, H, M, [A, B, C], [((392, 96), (452, 210))])
    s += auge(*A, 46)
    s += dokument(*B, 46)
    s += person(*C, 44, WEISS, ROT)
    s += rathaus(*M, 62)
    return s + "</svg>\n"


def feld_offene_daten():
    W, H = 480, 360
    M, A, B, C = (240, 172), (86, 270), (394, 270), (240, 52)
    s = netz(W, H, M, [A, B, C], [((86, 270), (40, 160)), ((394, 270), (444, 160))])
    s += tabelle(*A, 46)
    s += dokument(*B, 46, rand=ROT)
    s += person(*C, 38, WEISS)
    s += daten(*M, 64)
    return s + "</svg>\n"


def feld_beteiligung():
    W, H = 480, 360
    M = (240, 180)
    pos = [(82, 92), (398, 92), (82, 268), (398, 268)]
    s = netz(W, H, M, pos)
    stil = [(WEISS, INK), (GRUEN, INK), (GRUEN, INK), (WEISS, ROT)]
    for p, (fill, rand) in zip(pos, stil):
        s += person(*p, 40, fill, rand)
    s += sprechblase(*M, 64)
    return s + "</svg>\n"


def feld_verwaltungsentwicklung():
    W, H = 480, 360
    A, M, B, C = (92, 196), (240, 120), (388, 196), (240, 298)
    s = leer(W, H)
    s += linien([(A, M), (B, M), (A, C), (B, C), (M, (240, 30))])
    s += punkt(240, 30, 7)
    s += rathaus(*A, 56)
    s += rathaus(*B, 56)
    s += person(*C, 40, GRUEN)
    s += gluehbirne(*M, 54, GRUEN, ROT)
    return s + "</svg>\n"


def feld_digitale_souveraenitaet():
    W, H = 480, 360
    M, A, B, C = (240, 180), (86, 98), (394, 98), (240, 310)
    s = netz(W, H, M, [A, B, C], [((86, 98), (40, 220)), ((394, 98), (444, 220))])
    s += schloss_offen(*A, 46, WEISS, ROT)
    s += buch(*B, 46)
    s += person(*C, 38, WEISS)
    s += code(*M, 64)
    return s + "</svg>\n"


def feld_digitales_ehrenamt():
    W, H = 480, 360
    M = (240, 186)
    pts = [(M[0] + 178 * math.cos(math.radians(a)), M[1] + 128 * math.sin(math.radians(a)))
           for a in (-150, -90, -30, 30, 150)]
    s = netz(W, H, M, pts)
    s += linien([(pts[0], pts[1]), (pts[1], pts[2])])
    stil = [(GRUEN, INK), (WEISS, INK), (GRUEN, INK), (WEISS, ROT), (WEISS, INK)]
    for p, (fill, rand) in zip(pts, stil):
        s += person(*p, 34, fill, rand)
    s += herz(*M, 58)
    return s + "</svg>\n"


def feld_demokratie():
    W, H = 480, 360
    M = (240, 196)
    pos = [(80, 110), (180, 54), (300, 54), (400, 110)]
    s = netz(W, H, M, pos, [((240, 196), (130, 316)), ((240, 196), (350, 316))])
    stil = [(WEISS, INK), (GRUEN, INK), (WEISS, ROT), (GRUEN, INK)]
    for p, (fill, rand) in zip(pos, stil):
        s += person(*p, 36, fill, rand)
    s += wahlurne(*M, 64)
    return s + "</svg>\n"


def feld_ki():
    W, H = 480, 360
    M, A, B, C = (240, 184), (88, 272), (392, 272), (240, 56)
    s = netz(W, H, M, [A, B, C], [((88, 272), (40, 150)), ((392, 272), (444, 150))])
    s += person(*A, 42, WEISS)
    s += waage(*B, 46, WEISS, ROT)
    s += dokument(*C, 40)
    s += funken(*M, 64)
    return s + "</svg>\n"


def gruppe(x, y, r, fill=GRUEN, rand=INK):
    """Drei Personensymbole in einem Kreis: der Verein als Gemeinschaft."""
    s = knoten(x, y, r, fill, rand)
    for dx, dy, k in ((-0.36, 0.06, 0.8), (0.36, 0.06, 0.8), (0, -0.04, 1.0)):
        cx, cy, q = x + dx * r, y + dy * r, 0.5 * k * r
        s += f'<circle cx="{f(cx)}" cy="{f(cy - 0.34 * q)}" r="{f(0.3 * q)}" fill="{INK}"/>\n'
        s += (f'<path d="M{f(cx - 0.52 * q)} {f(cy + 0.62 * q)}A{f(0.52 * q)} {f(0.5 * q)} 0 0 1 '
              f'{f(cx + 0.52 * q)} {f(cy + 0.62 * q)}Z" fill="{INK}" stroke="{fill}" stroke-width="2"/>\n')
    return s


def institut():
    """Institutsseite: der Verein verbindet Verwaltung, Wissenschaft, Austausch und Veröffentlichungen."""
    W, H = 480, 360
    M = (240, 186)
    A, B, C, D = (84, 96), (396, 96), (110, 296), (370, 296)
    s = netz(W, H, M, [A, B, C, D], [((84, 96), (36, 200)), ((396, 96), (444, 200))])
    s += rathaus(*A, 46)
    s += buch(*B, 44)
    s += sprechblase(*C, 40, WEISS, ROT)
    s += dokument(*D, 40)
    s += gruppe(*M, 68)
    return s + "</svg>\n"


FELDER = {
    "feld-offene-verwaltung": feld_offene_verwaltung,
    "feld-offene-daten": feld_offene_daten,
    "feld-beteiligung": feld_beteiligung,
    "feld-verwaltungsentwicklung": feld_verwaltungsentwicklung,
    "feld-digitale-souveraenitaet": feld_digitale_souveraenitaet,
    "feld-digitales-ehrenamt": feld_digitales_ehrenamt,
    "feld-demokratie": feld_demokratie,
    "feld-ki": feld_ki,
}


if __name__ == "__main__":
    import sys
    out = sys.argv[1] if len(sys.argv) > 1 else "assets/grafiken"
    open(f"{out}/anliegen.svg", "w").write(anliegen_reduziert())
    open(f"{out}/grundsaetze.svg", "w").write(tisch_reduziert())
    open(f"{out}/institut.svg", "w").write(institut())
    for name, motiv in FELDER.items():
        open(f"{out}/{name}.svg", "w").write(motiv())
    print("ok")
