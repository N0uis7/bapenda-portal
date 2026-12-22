from pathlib import Path
import json
import requests
from bs4 import BeautifulSoup
import urllib3

urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

UPPD_TARGETS = {
    "banjarmasin-i": ("UPPD Banjarmasin I", "https://bapenda.kalselprov.go.id/banjarmasin-i/"),
    "banjarmasin-ii": ("UPPD Banjarmasin II", "https://bapenda.kalselprov.go.id/banjarmasin-ii/"),
    "banjarbaru": ("UPPD Banjarbaru", "https://bapenda.kalselprov.go.id/banjarbaru-2/"),
    "martapura": ("UPPD Martapura", "https://bapenda.kalselprov.go.id/martapura/"),
    "kotabaru": ("UPPD Kotabaru", "https://bapenda.kalselprov.go.id/kotabaru/"),
    "pelaihari": ("UPPD Pelaihari", "https://bapenda.kalselprov.go.id/pelaihari/"),
    "marabahan": ("UPPD Marabahan", "https://bapenda.kalselprov.go.id/marabahan/"),
    "rantau": ("UPPD Rantau", "https://bapenda.kalselprov.go.id/rantau/"),
    "kandangan": ("UPPD Kandangan", "https://bapenda.kalselprov.go.id/kandangan/"),
    "barabai": ("UPPD Barabai", "https://bapenda.kalselprov.go.id/barabai/"),
    "paringin": ("UPPD Paringin", "https://bapenda.kalselprov.go.id/paringin/"),
}

HEADERS = {
    "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36"
}


def resolve_output_file() -> Path:
    here = Path(__file__).resolve().parent
    if (here / "bapenda-portal").is_dir():
        return here / "bapenda-portal" / "uppd_bapenda.json"
    if (here.parent / "bapenda-portal").is_dir():
        return here.parent / "bapenda-portal" / "uppd_bapenda.json"
    out_dir = here / "bapenda-portal"
    out_dir.mkdir(parents=True, exist_ok=True)
    return out_dir / "uppd_bapenda.json"


def scrape_uppd(nama: str, url: str) -> dict:
    resp = requests.get(url, headers=HEADERS, verify=False, timeout=25)
    resp.raise_for_status()
    soup = BeautifulSoup(resp.text, "html.parser")

    container = (
        soup.find("div", class_="entry-content")
        or soup.find("div", class_="elementor-widget-theme-post-content")
        or soup.find("main")
        or soup.body
    )

    gambar = []
    konten = []
    tabel = []
    iframes = []

    if container:
        for img in container.find_all("img"):
            src = (img.get("src") or "").strip()
            if src and not src.startswith("data:") and src not in gambar:
                gambar.append(src)

        for tag in container.find_all(["h1", "h2", "h3", "h4", "p", "li"]):
            teks = " ".join(tag.get_text(" ", strip=True).split())
            if len(teks) > 1:
                konten.append({"tag": tag.name, "isi": teks})

        for tbl in container.find_all("table"):
            rows = []
            for tr in tbl.find_all("tr"):
                cols = [" ".join(td.get_text(" ", strip=True).split()) for td in tr.find_all(["th", "td"])]
                if any(cols):
                    rows.append(cols)
            if rows:
                tabel.append(rows)

        for frame in container.find_all("iframe"):
            src = (frame.get("src") or "").strip()
            if src and src not in iframes:
                iframes.append(src)

    return {
        "nama": nama,
        "url": url,
        "gambar": gambar,
        "konten": konten,
        "tabel": tabel,
        "iframes": iframes,
    }


def main() -> None:
    hasil = {}
    for slug, (nama, url) in UPPD_TARGETS.items():
        print(f"Mengambil: {nama}...")
        try:
            hasil[slug] = scrape_uppd(nama, url)
        except Exception as err:
            print(f"  -> Gagal ({nama}): {err}")
            hasil[slug] = {
                "nama": nama,
                "url": url,
                "gambar": [],
                "konten": [],
                "tabel": [],
                "iframes": [],
                "error": str(err),
            }

    output_path = resolve_output_file()
    output_path.parent.mkdir(parents=True, exist_ok=True)
    with output_path.open("w", encoding="utf-8") as f:
        json.dump(hasil, f, ensure_ascii=False, indent=2)

    print(f"\nSelesai! Tersimpan di: {output_path}")


if __name__ == "__main__":
    main()