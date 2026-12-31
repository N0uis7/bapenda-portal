import json
import os
import requests
from bs4 import BeautifulSoup
import urllib3

urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

urls_samsat = {
    "pelayanan-kesamsatan": {
        "nama": "Pelayanan Kesamsatan",
        "url": "https://bapenda.kalselprov.go.id/pelayanan-kesamsatan/"
    },
    "samsat-pembantu": {
        "nama": "Samsat Pembantu",
        "url": "https://bapenda.kalselprov.go.id/samsat-pembantu/"
    },
    "samsat-keliling": {
        "nama": "Samsat Keliling",
        "url": "https://bapenda.kalselprov.go.id/samsat-keliling/"
    },
    "samsat-mall-pelayanan-publik": {
        "nama": "Samsat Mall Pelayanan Publik",
        "url": "https://bapenda.kalselprov.go.id/samsat-mall-pelayanan-publik/"
    },
    "warung-samsat-sore-malam": {
        "nama": "Warung Samsat Sore Malam",
        "url": "https://bapenda.kalselprov.go.id/warung-samsat-sore-malam/"
    },
    "samsat-antar-jemput": {
        "nama": "Samsat Antar Jemput",
        "url": "https://bapenda.kalselprov.go.id/samsat-antar-jemput/"
    },
    "galuh-samsat": {
        "nama": "Galuh Samsat",
        "url": "https://bapenda.kalselprov.go.id/galuh-samsat/"
    },
    "kedai-samsat": {
        "nama": "Kedai Samsat",
        "url": "https://bapenda.kalselprov.go.id/kedai-samsat/"
    }
}

headers = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64)"}
hasil = {}

for slug, info in urls_samsat.items():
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

        gambar = [
            img["src"]
            for img in content.find_all("img")
            if img.get("src") and not img["src"].startswith("data:")
        ]

        konten_teks = []
        for tag in content.find_all(["h1", "h2", "h3", "h4", "p", "li"]):
            teks = tag.get_text(" ", strip=True)
            if teks and len(teks) > 1:
                konten_teks.append({
                    "tag": tag.name,
                    "isi": teks
                })

        tabel_list = []
        for table in content.find_all("table"):
            rows = []
            for tr in table.find_all("tr"):
                cols = [td.get_text(" ", strip=True) for td in tr.find_all(["th", "td"])]
                if any(cols):
                    rows.append(cols)
            if rows:
                tabel_list.append(rows)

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
output_path = "bapenda-portal/layanan_samsat.json"
with open(output_path, "w", encoding="utf-8") as f:
    json.dump(hasil, f, ensure_ascii=False, indent=2)

print(f"\nSelesai! Data 8 layanan Samsat tersimpan di: {output_path}")