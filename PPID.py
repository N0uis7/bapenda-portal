import json
import os
from urllib.parse import urljoin
import requests
from bs4 import BeautifulSoup
import urllib3

urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

urls_ppid = {
    "seputar_ppid": {
        "nama": "Seputar PPID Pelaksana",
        "url": "https://bapenda.kalselprov.go.id/seputar-ppid-pelaksana/"
    },
    "sk_tim_ppid": {
        "nama": "SK Tim PPID Pelaksana",
        "url": "https://bapenda.kalselprov.go.id/sk-tim-ppid-pelaksana/"
    },
    "sop_ppid": {
        "nama": "SOP PPID Pelaksana",
        "url": "https://bapenda.kalselprov.go.id/sop/"
    },
    "informasi_ppid": {
        "nama": "Informasi PPID",
        "url": "https://bapenda.kalselprov.go.id/informasi/"
    },
    "standar_pelayanan_uppd": {
        "nama": "Standar Pelayanan UPPD Se-Kalsel",
        "url": "https://bapenda.kalselprov.go.id/standar-pelayanan-uppd-se-kalsel/"
    }
}

headers = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64)"}
hasil = {}

for slug, info in urls_ppid.items():
    print(f"Mengambil data: {info['nama']} ({info['url']})...")
    try:
        res = requests.get(info["url"], headers=headers, verify=False, timeout=20)
        res.raise_for_status()
        soup = BeautifulSoup(res.text, "html.parser")

        content = (
            soup.find("div", class_="entry-content")
            or soup.find("div", class_="elementor-widget-theme-post-content")
            or soup.find("main")
            or soup.body
        )

        # 1. Ambil gambar / bagan struktur PPID / infografis
        gambar = []
        for img in content.find_all("img"):
            src = img.get("data-src") or img.get("data-lazy-src") or img.get("src") or ""
            if src and not src.startswith("data:"):
                full_src = urljoin(info["url"], src.strip())
                if full_src not in gambar:
                    gambar.append(full_src)

        # 2. Ambil blok teks terstruktur (heading, paragraf, list)
        konten_teks = []
        for tag in content.find_all(["h1", "h2", "h3", "h4", "p", "li"]):
            teks = tag.get_text(" ", strip=True)
            if teks and len(teks) > 1:
                konten_teks.append({
                    "tag": tag.name,
                    "isi": teks
                })

        # 3. Ambil tabel (daftar SK, SOP, DIP/Informasi Publik, Standar Pelayanan UPPD)
        tabel_list = []
        for table in content.find_all("table"):
            rows = []
            for tr in table.find_all("tr"):
                cols = []
                for td in tr.find_all(["th", "td"]):
                    teks_sel = td.get_text(" ", strip=True)
                    link_sel = td.find("a", href=True)
                    if link_sel:
                        cols.append({
                            "teks": teks_sel,
                            "href": urljoin(info["url"], link_sel["href"])
                        })
                    else:
                        cols.append(teks_sel)
                if any(cols):
                    rows.append(cols)
            if rows:
                tabel_list.append(rows)

        # 4. Ambil link unduhan dokumen langsung (PDF, Word, Excel)
        dokumen = []
        for a in content.find_all("a", href=True):
            href_raw = a["href"].strip()
            if href_raw.lower().endswith((".pdf", ".doc", ".docx", ".xls", ".xlsx")):
                dokumen.append({
                    "teks": a.get_text(" ", strip=True) or os.path.basename(href_raw),
                    "href": urljoin(info["url"], href_raw)
                })

        # 5. Ambil tautan tombol / link Google Drive / dokumen online
        tautan_penting = []
        for a in content.find_all("a", href=True):
            href_raw = a["href"].strip()
            teks_link = a.get_text(" ", strip=True)
            if (
                href_raw.startswith("http")
                and not href_raw.lower().endswith((".pdf", ".doc", ".docx", ".xls", ".xlsx", ".jpg", ".png"))
                and teks_link
            ):
                tautan_penting.append({
                    "teks": teks_link,
                    "href": href_raw
                })

        # 6. Ambil iframe embed (jika SK/SOP/Standar Pelayanan memakai PDF Embedder / Google Drive)
        embeds = [
            urljoin(info["url"], iframe.get("src") or iframe.get("data-src"))
            for iframe in content.find_all("iframe")
            if (iframe.get("src") or iframe.get("data-src"))
        ]

        hasil[slug] = {
            "nama": info["nama"],
            "url": info["url"],
            "gambar": gambar,
            "konten": konten_teks,
            "tabel": tabel_list,
            "dokumen": dokumen,
            "tautan_penting": tautan_penting,
            "embeds": embeds
        }
    except Exception as e:
        print(f"  [!] Gagal mengambil {info['url']}: {e}")
        hasil[slug] = {"nama": info["nama"], "url": info["url"], "error": str(e)}

os.makedirs("bapenda-portal", exist_ok=True)
output_path = "bapenda-portal/konten_ppid.json"
with open(output_path, "w", encoding="utf-8") as f:
    json.dump(hasil, f, ensure_ascii=False, indent=2)

print(f"\nSELESAI! Data tersimpan di: {output_path}")