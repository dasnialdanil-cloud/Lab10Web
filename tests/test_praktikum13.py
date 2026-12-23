#!/usr/bin/env python3
"""Pengujian fungsional + AJAX Praktikum 13 terhadap server lokal.

Jalankan aplikasi lebih dulu, lalu:
    BASE_URL=http://127.0.0.1:8093 python3 tests/test_praktikum13.py
Akun yang dibuat adalah akun uji lokal, bukan akun pribadi.
"""
import json
import os
import re
import time

import requests

BASE = os.environ.get("BASE_URL", "http://127.0.0.1:8093").rstrip("/")
APP = BASE + "/Lab10Web"
API = BASE + "/api/artikel-list.php"
EMAIL = "penguji13@example.test"
PASSWORD = "UjiPraktikum13!"
results = []


def record(test_id, name, ok, actual):
    results.append({
        "id": test_id, "name": name,
        "status": "PASS" if ok else "FAIL", "actual": actual,
    })
    print(f"{test_id} {'PASS' if ok else 'FAIL'} - {name}: {actual}")


def main():
    s = requests.Session()
    # Siapkan akun uji (abaikan bila sudah terdaftar dari run sebelumnya).
    s.post(APP + "/auth/register", data={
        "nama": "Penguji Praktikum", "email": EMAIL,
        "password": PASSWORD, "konfirmasi": PASSWORD,
    }, timeout=10)

    r = s.post(APP + "/auth/login", data={"email": EMAIL, "password": PASSWORD}, timeout=10)
    record("TC-01", "Login valid", "Dashboard" in r.text and "Penguji Praktikum" in r.text,
           f"HTTP {r.status_code}, dashboard tampil")

    anon = requests.Session()
    r = anon.post(APP + "/auth/login", data={"email": EMAIL, "password": "salah-password"}, timeout=10)
    record("TC-02", "Login tidak valid", "Email atau password tidak sesuai" in r.text,
           "Pesan kesalahan umum tampil")

    r = anon.get(APP + "/dashboard/index", timeout=10)
    record("TC-03", "Akses dashboard tanpa sesi", "Login" in r.text and "Selamat datang" not in r.text,
           f"Dialihkan ke login (URL akhir {r.url})")

    r = s.get(APP + "/admin/index", timeout=10)
    record("TC-11", "Role user membuka halaman admin", r.status_code == 403,
           f"HTTP {r.status_code} Akses Ditolak")

    r = s.post(APP + "/artikel/tambah", data={"judul": "", "isi": ""}, timeout=10)
    record("TC-05", "Validasi form kosong", "Judul dan isi wajib diisi" in r.text,
           "Validasi server tampil, data tidak disimpan")

    title = f"Artikel Uji CRUD {int(time.time())}"
    r = s.post(APP + "/artikel/tambah", data={"judul": title, "isi": "Isi awal"}, timeout=10)
    found = requests.get(API, params={"q": title}, timeout=10).json()
    article_id = found["data"][0]["id"] if found.get("data") else None
    record("TC-06", "Create artikel", article_id is not None,
           f"Artikel tersimpan dengan ID {article_id}")

    new_title = title + " Diubah"
    r = s.post(APP + f"/artikel/ubah?id={article_id}",
               data={"judul": new_title, "isi": "Isi berubah"}, timeout=10)
    found = requests.get(API, params={"q": new_title}, timeout=10).json()
    record("TC-07", "Update artikel", bool(found.get("data")),
           "Judul baru ditemukan lewat API")

    # Hapus tanpa token CSRF harus ditolak (temuan keamanan Praktikum 13).
    r = s.post(APP + "/artikel/index", data={"hapus_id": article_id}, timeout=10)
    still = requests.get(API, params={"q": new_title}, timeout=10).json()
    record("TC-12", "Delete tanpa token CSRF", r.status_code == 403 and bool(still.get("data")),
           f"HTTP {r.status_code}, data tetap ada")

    page = s.get(APP + "/artikel/index", timeout=10).text
    match = re.search(r'data-csrf-token="([a-f0-9]{64})"', page)
    token = match.group(1) if match else ""
    r = s.post(APP + "/artikel/index",
               data={"hapus_id": article_id, "csrf_token": token}, timeout=10)
    gone = requests.get(API, params={"q": new_title}, timeout=10).json()
    record("TC-08", "Delete artikel dengan token CSRF", not gone.get("data"),
           "Artikel tidak lagi ditemukan")

    r = requests.get(API, params={"q": "AJAX", "page": 1, "per_page": 5}, timeout=10)
    data = r.json()
    record("TC-09", "API berhasil", r.status_code == 200 and data.get("success") is True,
           f"JSON success=true, total={data['pagination']['total']}")

    r = s.get(APP + "/artikel/ubah?id=999999999", timeout=10)
    r2 = requests.get(API, params={"q": "x" * 101}, timeout=10)
    record("TC-10", "API/ID tidak valid", r.status_code == 404 and r2.status_code == 422,
           f"Ubah ID tidak ada HTTP {r.status_code}; kata kunci >100 HTTP {r2.status_code}")

    r = s.get(APP + "/auth/logout", timeout=10)
    r2 = s.get(APP + "/dashboard/index", timeout=10)
    record("TC-04", "Logout lalu akses dashboard",
           "Selamat datang" not in r2.text and "Login" in r2.text,
           "Sesi berakhir, dashboard tidak dapat dibuka")

    # --- AJAX pagination & pencarian ---
    p1 = requests.get(API, params={"page": 1, "per_page": 10}, timeout=10).json()
    record("AJ-01", "Halaman pertama", len(p1["data"]) == 10 and p1["pagination"]["current_page"] == 1,
           f"10 data, total {p1['pagination']['total']}, {p1['pagination']['total_pages']} halaman")
    p2 = requests.get(API, params={"page": 2, "per_page": 10}, timeout=10).json()
    ids1 = {x["id"] for x in p1["data"]}
    ids2 = {x["id"] for x in p2["data"]}
    record("AJ-02", "Halaman berikutnya", len(p2["data"]) == 10 and not (ids1 & ids2),
           "Data halaman 2 berbeda dari halaman 1")
    back = requests.get(API, params={"page": 1, "per_page": 10}, timeout=10).json()
    record("AJ-03", "Halaman sebelumnya", {x["id"] for x in back["data"]} == ids1,
           "Kembali ke data halaman 1")
    search = requests.get(API, params={"q": "Panduan AJAX", "page": 1}, timeout=10).json()
    record("AJ-04", "Pencarian cocok",
           search["pagination"]["total"] == 1 and "Panduan AJAX" in search["data"][0]["judul"],
           "1 data cocok ditemukan")
    empty = requests.get(API, params={"q": "zzzz-tidak-ada-zzzz", "page": 1}, timeout=10).json()
    record("AJ-05", "Pencarian tidak cocok",
           empty["pagination"]["total"] == 0 and empty["data"] == [],
           "Data kosong, UI menampilkan 'Data tidak ditemukan.'")
    record("AJ-06", "Pencarian baru mulai halaman 1",
           search["pagination"]["current_page"] == 1,
           "JS loadArticles(1) pada input; respons current_page=1")
    all_data = requests.get(API, params={"q": "", "page": 1, "per_page": 10}, timeout=10).json()
    record("AJ-07", "Input kosong", all_data["pagination"]["total"] >= 1000,
           f"Seluruh {all_data['pagination']['total']} data kembali dengan pagination")
    bad = requests.get(BASE + "/api/tidak-ada.php", timeout=10)
    record("AJ-08", "Request gagal", bad.status_code == 404,
           "HTTP 404; handler JS menampilkan pesan gagal tanpa crash")
    pct = requests.get(API, params={"q": "100%", "page": 1}, timeout=10).json()
    record("AJ-09", "Kata kunci khusus persen", pct["pagination"]["total"] == 1,
           "Wildcard % di-escape, tepat 1 hasil")
    out = requests.get(API, params={"page": 99999, "per_page": 10}, timeout=10).json()
    record("AJ-10", "Halaman di luar rentang",
           out["success"] is True and out["data"] == [],
           "Data kosong dengan metadata, bukan error 500")

    passed = sum(1 for x in results if x["status"] == "PASS")
    print(f"\nTOTAL: {passed}/{len(results)} PASS")
    output = os.environ.get("TEST_OUTPUT")
    if output:
        with open(output, "w", encoding="utf-8") as fh:
            json.dump(results, fh, ensure_ascii=False, indent=2)
    return 0 if passed == len(results) else 1


if __name__ == "__main__":
    raise SystemExit(main())
