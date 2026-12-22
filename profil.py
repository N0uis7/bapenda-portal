import json
import requests
from bs4 import BeautifulSoup
import urllib3

urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

urls = {
    "struktur_organisasi": "https://bapenda.kalselprov.go.id/struktur-organisasi/",
    "tupoksi_bapenda": "https://bapenda.kalselprov.go.id/tupoksi-bapenda/",
    "kepala_bapenda": "https://bapenda.kalselprov.go.id/kepala-bapenda/",
    "sekretariat_bapenda": "https://bapenda.kalselprov.go.id/sekretariat-bapenda/",
    "bidang_pppd": "https://bapenda.kalselprov.go.id/bidang-pppd/",
    "bidang_ppd": "https://bapenda.kalselprov.go.id/bidang-ppd/",
    "bidang_ipsipd": "https://bapenda.kalselprov.go.id/bidang-ipsipd/"
}

headers = {"User-Agent": "Mozilla/5.0"}
hasil = {}

for key, url in urls.items():
    res = requests.get(url, headers=headers, verify=False, timeout=15)
    soup = BeautifulSoup(res.text, "html.parser")
    
    # Mengambil area konten utama WordPress
    content = soup.find("div", class_="entry-content") or soup.find("main") or soup.body
    gambar = [img["src"] for img in content.find_all("img") if img.get("src")]
    teks = [p.get_text(" ", strip=True) for p in content.find_all(["h1", "h2", "h3", "h4", "p", "li"]) if p.get_text(strip=True)]
    
    hasil[key] = {
        "url": url,
        "gambar": gambar,
        "teks": teks
    }

with open("profil_bapenda.json", "w", encoding="utf-8") as f:
    json.dump(hasil, f, ensure_ascii=False, indent=2)

print("Selesai! Data tersimpan di profil_bapenda.json")