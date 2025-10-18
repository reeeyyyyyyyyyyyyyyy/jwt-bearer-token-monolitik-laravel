# Tel-U Assist - Sistem Pelaporan Terpadu Kampus

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

## Tentang Aplikasi

**Tel-U Assist** adalah sistem terpadu berbasis web yang dirancang untuk memfasilitasi pelaporan masalah kebersihan dan manajemen barang hilang/temuan (Lost & Found) di lingkungan Telkom University. Sistem ini mendukung akses multi-peran (Mahasiswa, Petugas, dan Admin) untuk mengelola alur laporan dari pembuatan hingga penyelesaian.

---

## 🏗️ Analisis Arsitektur

### Jenis Arsitektur: Monolitik

Aplikasi ini dibangun menggunakan arsitektur **Monolitik**.

**Penjelasan:**

Semua fungsionalitas aplikasi — mulai dari antarmuka pengguna (Login, Dashboard), logika bisnis (CRUD Laporan, Lost & Found, Master Data), hingga lapisan data (Models dan Migrations) dan API terintegrasi dalam satu basis kode (`codebase`) tunggal. Arsitektur ini dipilih untuk mempermudah pengembangan dan *deployment* awal.

---

## 🎯 Fitur Utama

1.  **Akses Multi-Role**
    * **Mahasiswa:** Dapat membuat dan memantau Laporan Kebersihan dan Barang Hilang/Temuan.
    * **Petugas:** Dapat memantau dan mengubah status Laporan Kebersihan dan Barang Hilang/Temuan.
    * **Admin:** Memiliki kontrol penuh terhadap semua fitur dan manajemen pengguna (mengubah peran).
2.  **Manajemen Laporan:** Fitur penuh untuk Laporan Kebersihan, termasuk pengunggahan foto, penentuan lokasi, dan pembaruan status (`pending`, `diproses`, `selesai`).
3.  **Master Data:** Pengelolaan Lokasi Kampus dan Kategori Laporan.
4.  **Restful API Terlindungi:** Menyediakan *endpoint* API untuk integrasi pihak ketiga, dilindungi oleh Sanctum Bearer Token.

---

## 🔑 Panduan API dengan Laravel Sanctum (Bearer Token)

Akses ke endpoint API publik (`/api/reports` dan `/api/lostandfound`) kini dilindungi oleh **Laravel Sanctum Bearer Token**. Token ini harus diperoleh melalui proses *login* dan dikirimkan pada setiap *request* yang dilindungi.

### Alur Kerja Otentikasi API

#### 1. Login (Mendapatkan Token)

Endpoint ini bersifat publik. Gunakan kredensial pengguna yang valid (misalnya, `admin@telkomuniversity.ac.id` dengan password `password123`).

| Detail | Nilai |
| :--- | :--- |
| **Method** | `POST` |
| **Endpoint** | `{{base_url}}/api/login` |
| **Headers** | `Content-Type: application/json`, `Accept: application/json` |
| **Body (JSON)** | `{"email": "...", "password": "..."}` |

**Contoh cURL (Windows CMD):**

```cmd
set BASE_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)

curl -X POST "%BASE_URL%/api/login" ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"email\":\"admin@telkomuniversity.ac.id\",\"password\":\"password123\"}"