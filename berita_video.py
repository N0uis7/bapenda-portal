import json
import os
import re
from urllib.parse import urljoin
import requests
from bs4 import BeautifulSoup
import urllib3

urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

urls_berita_video = {
    "berita_video": {
        "nama": "Berita Video Bapenda Kalsel",
        "url": "https://bapenda.kalselprov.go.id/berita-video/"
    }
}

headers = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64)"}
hasil = {}


def ekstrak_video(blok):
    videos = []
    # 1. Cek iframe embed (YouTube / Vimeo)
    for iframe in blok.find_all("iframe"):
        src = iframe.get("src") or iframe.get("data-src") or ""
        if src and not src.startswith("data:"):
            videos.append(src.strip())

    # 2. Cek data-settings Elementor Video Widget
    for el in blok.find_all(attrs={"data-settings": True}):
        match = re.search(
            r"(https?:\\/\\/(?:www\.)?(?:youtube\.com|youtu\.be)[^\"']+)",
            el.get("data-settings", ""),
        )
        if match:
            url_bersih = match.group(1).replace("\\/", "/")
            if url_bersih not in videos:
                videos.append(url_bersih)

    # 3. Cek tautan <a> menuju YouTube
    for a in blok.find_all("a", href=True):
        href = a["href"].strip()
        if any(d in href for d in ["youtube.com/watch", "youtu.be/", "youtube.com/shorts"]):
            if href not in videos:
                videos.append(href)

    return videos


for slug, info in urls_berita_video.items():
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

        # Ambil daftar item kartu/artikel berita video jika berbentuk grid
        daftar_video = []
        kartu_list = (
            content.select("article.elementor-post")
            or content.select("article.post")
            or content.find_all("article")
        )

        for kartu in kartu_list:
            judul_el = kartu.find(["h1", "h2", "h3", "h4"])
            link_el = kartu.find("a", href=True)
            img_el = kartu.find("img")
            tgl_el = kartu.find("time") or kartu.select_one(".elementor-post-date, .post-date")

            judul = judul_el.get_text(" ", strip=True) if judul_el else ""
            link_detail = urljoin(info["url"], link_el["href"]) if link_el else ""
            thumbnail = ""
            if img_el:
                src_img = img_el.get("data-src") or img_el.get("src") or ""
                if src_img and not src_img.startswith("data:"):
                    thumbnail = urljoin(info["url"], src_img)

            video_kartu = ekstrak_video(kartu)

            # Jika link video ada di halaman detail post, ambil dari halaman detail
            if not video_kartu and link_detail and link_detail != info["url"]:
                try:
                    res_detail = requests.get(link_detail, headers=headers, verify=False, timeout=15)
                    soup_detail = BeautifulSoup(res_detail.text, "html.parser")
                    area_detail = (
                        soup_detail.find("div", class_="entry-content")
                        or soup_detail.find("main")
                        or soup_detail.body
                    )
                    video_kartu = ekstrak_video(area_detail)
                except Exception:
                    pass

            if judul or video_kartu:
                daftar_video.append({
                    "judul": judul,
                    "tanggal": tgl_el.get_text(" ", strip=True) if tgl_el else "",
                    "thumbnail": thumbnail,
                    "video_url": video_kartu,
                    "link_detail": link_detail
                })

        # Fallback: ambil semua embed video langsung di halaman utama jika bukan format article
        semua_video = ekstrak_video(content)

        # Ambil gambar yang ada di konten
        gambar = [
            urljoin(info["url"], img.get("data-src") or img["src"])
            for img in content.find_all("img")
            if (img.get("data-src") or img.get("src"))
            and not (img.get("data-src") or img["src"]).startswith("data:")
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

        hasil[slug] = {
            "nama": info["nama"],
            "url": info["url"],
            "daftar_video": daftar_video,
            "semua_video_url": semua_video,
            "gambar": gambar,
            "konten": konten_teks
        }
    except Exception as e:
        print(f"Gagal mengambil {info['url']}: {e}")
        hasil[slug] = {"nama": info["nama"], "url": info["url"], "error": str(e)}

os.makedirs("bapenda-portal", exist_ok=True)
output_path = "bapenda-portal/berita_video.json"
with open(output_path, "w", encoding="utf-8") as f:
    json.dump(hasil, f, ensure_ascii=False, indent=2)

print(f"\nSELESAI! Data tersimpan di: {output_path}")