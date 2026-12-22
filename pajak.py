import json
import requests
from bs4 import BeautifulSoup
import urllib3

urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

urls_pajak = {
    "pkb": {
        "nama": "Pajak Kendaraan Bermotor (PKB)",
        "url": "https://bapenda.kalselprov.go.id/pajak-kendaraan-bermotor/"
    },
    "pbbkb": {
        "nama": "Pajak Bahan Bakar Kendaraan Bermotor (PBBKB)",
        "url": "https://bapenda.kalselprov.go.id/pajak-bahan-bakar-kendaraan-bermotor/"
    },
    "bbnkb": {
        "nama": "Pajak Bea Balik Nama Kendaraan Bermotor (BBNKB)",
        "url": "https://bapenda.kalselprov.go.id/pajak-bea-bahan-bakar-kendaraan-bermotor/"
    },
    "pajak_alat_berat": {
        "nama": "Pajak Alat Berat (PAB)",
        "url": "https://bapenda.kalselprov.go.id/pajak-alat-berat/"
    },
    "pajak_air_permukaan": {
        "nama": "Pajak Air Permukaan (PAP)",
        "url": "https://bapenda.kalselprov.go.id/pajak-air-permukaan/"
    },
    "pajak_rokok": {
        "nama": "Pajak Rokok",
        "url": "https://bapenda.kalselprov.go.id/pajak-rokok/"
    },
    "opsen_mblb": {
        "nama": "Opsen Pajak Mineral Bukan Logam dan Batuan (MBLB)",
        "url": "https://bapenda.kalselprov.go.id/opsen-pajak-mblb/"
    }
}

headers = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64)"}
hasil = {}

for slug, info in urls_pajak.items():
    print(f"Mengambil data: {info['nama']}...")
    try:
        res = requests.get(info["url"], headers=headers, verify=False, timeout=20)
        soup = BeautifulSoup(res.text, "html.parser")

        content = (
            soup.find("div", class_="entry-content")
            or soup.find("div", class_="elementor-widget-theme-post-content")
            or soup.find("main")
            or soup.body
        )

        # Ambil gambar jika ada
        gambar = [
            img["src"]
            for img in content.find_all("img")
            if img.get("src") and not img["src"].startswith("data:")
        ]

        # Ambil blok teks terstruktur (heading, paragraf, list)
        konten_teks = []
        for tag in content.find_all(["h1", "h2", "h3", "h4", "p", "li"]):
            teks = tag.get_text(" ", strip=True)
            if teks and len(teks) > 1:
                konten_teks.append({
                    "tag": tag.name,
                    "isi": teks
                })

        # Ambil tabel jika ada (misalnya tabel tarif pajak)
        tabel_list = []
        for table in content.find_all("table"):
            rows = []
            for tr in table.find_all("tr"):
                cols = [td.get_text(" ", strip=True) for td in tr.find_all(["th", "td"])]
                if any(cols):
                    rows.append(cols)
            if rows:
                tabel_list.append(rows)

        hasil[slug] = {
            "nama": info["nama"],
            "url": info["url"],
            "gambar": gambar,
            "konten": konten_teks,
            "tabel": tabel_list
        }
    except Exception as e:
        print(f"Gagal mengambil {info['url']}: {e}")
        hasil[slug] = {"nama": info["nama"], "url": info["url"], "error": str(e)}

# Langsung simpan ke dalam folder bapenda-portal agar terbaca Antigravity
output_path = "bapenda-portal/pajak_bapenda.json"
with open(output_path, "w", encoding="utf-8") as f:
    json.dump(hasil, f, ensure_ascii=False, indent=2)

print(f"\nSelesai! Data 7 pajak tersimpan langsung di: {output_path}")