import json
import os
import requests
from bs4 import BeautifulSoup
import urllib3

urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

urls_pajak_lainnya = {
    "pab": {
        "nama": "Pelayanan Pajak Alat Berat",
        "url": "https://bapenda.kalselprov.go.id/pelayanan-pajak-alat-berat/"
    },
    "pap": {
        "nama": "Pelayanan Pajak Air Permukaan",
        "url": "https://bapenda.kalselprov.go.id/pelayanan-pajak-air-permukaan/"
    }
}

headers = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64)"}
hasil = {}

for slug, info in urls_pajak_lainnya.items():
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

        # Ambil gambar atau alur pelayanan jika ada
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

        # Ambil tabel jika ada
        tabel_list = []
        for table in content.find_all("table"):
            rows = []
            for tr in table.find_all("tr"):
                cols = [td.get_text(" ", strip=True) for td in tr.find_all(["th", "td"])]
                if any(cols):
                    rows.append(cols)
            if rows:
                tabel_list.append(rows)

        # Ambil link unduhan dokumen/formulir PDF jika ada
        dokumen = [
            {"teks": a.get_text(" ", strip=True), "href": a["href"]}
            for a in content.find_all("a", href=True)
            if a["href"].lower().endswith((".pdf", ".doc", ".docx", ".xls", ".xlsx"))
        ]

        hasil[slug] = {
            "nama": info["nama"],
            "url": info["url"],
            "gambar": gambar,
            "konten": konten_teks,
            "tabel": tabel_list,
            "dokumen": dokumen
        }
    except Exception as e:
        print(f"Gagal mengambil {info['url']}: {e}")
        hasil[slug] = {"nama": info["nama"], "url": info["url"], "error": str(e)}

os.makedirs("bapenda-portal", exist_ok=True)
output_path = "bapenda-portal/layanan_pajak_lainnya.json"
with open(output_path, "w", encoding="utf-8") as f:
    json.dump(hasil, f, ensure_ascii=False, indent=2)

print(f"\nSELESAI! Data tersimpan di: {output_path}")
