# Tel-U Assist - Sistem Pelaporan Terpadu Kampus

<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

**Tel-U Assist** adalah sistem terpadu berbasis web yang dirancang untuk memfasilitasi pelaporan masalah kebersihan dan manajemen barang hilang/temuan (*Lost & Found*) di lingkungan **Telkom University**.

---

## 🏗️ Analisis Arsitektur

### Jenis Arsitektur: Monolitik

Aplikasi ini dibangun menggunakan arsitektur **Monolitik**.

**Penjelasan:**  
Seluruh fungsionalitas — mulai dari antarmuka web, logika bisnis, hingga API — berada dalam satu basis kode tunggal.  
Pendekatan ini dipilih karena menyederhanakan proses pengembangan, pengujian, dan *deployment* awal.

---

## 🚀 Panduan Instalasi dan Setup

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek secara lokal.

### 1. Kloning Repositori

```bash
git clone <URL_REPOSITORY_ANDA> telu-assist
cd telu-assist
```

---

### 2. Konfigurasi Proyek

Salin file konfigurasi lingkungan dan buat kunci aplikasi Laravel.

**Windows (CMD / PowerShell):**
```bash
copy .env.example .env
php artisan key:generate
```

**Unix / macOS (bash/zsh):**
```bash
cp .env.example .env
php artisan key:generate
```

---

### 3. Instalasi Dependensi

Instal semua paket PHP yang dibutuhkan menggunakan Composer.

```bash
composer install
```

---

### 4. Setup Database dan Seeder

**Asumsi:** koneksi database menggunakan **SQLite**.

1. Buat file database kosong (jika belum ada):

**Windows (CMD / PowerShell):**
```bash
type nul > database\database.sqlite
```

**Unix / macOS (bash/zsh):**
```bash
touch database/database.sqlite
```

2. Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

**Akun Admin Default:**

| Peran | Email | Password |
| :---- | :------------------------------- | :------------ |
| Admin | admin@telkomuniversity.ac.id | password123 |

---

### 5. Jalankan Aplikasi

Jalankan server pengembangan Laravel.

```bash
php artisan serve
```

Aplikasi Web dan API akan berjalan di:  
➡️ **http://127.0.0.1:8000**

---

## 🔑 Pengujian API dengan Sanctum Bearer Token

Akses ke endpoint API (`/api/reports` dan `/api/lostandfound`) diwajibkan menggunakan **Sanctum Bearer Token**.

---

### 🧪 A. Pengujian via Postman (Rinci)

| Langkah | Method | URL | Headers Wajib | Body/Auth | Hasil Diharapkan |
| :------ | :------ | :-- | :------------- | :---------- | :---------------- |
| 1. LOGIN | POST | `{{base_url}}/api/login` | Accept: `application/json`<br>Content-Type: `application/json` | Body: `{"email": "...", "password": "..."}` | Status **200 OK** (Dapatkan token) |
| 2. GET Data | GET | `{{base_url}}/api/reports` | Accept: `application/json` | Auth: Bearer Token dari langkah 1 | Status **200 OK** (Data JSON muncul) |
| 3. LOGOUT | POST | `{{base_url}}/api/logout` | Accept: `application/json` | Auth: Bearer Token yang sama | Status **200 OK** (Token Dihapus) |

---

### 💻 B. Pengujian via cURL (Windows CMD - Satu Baris)

Atur **Base URL** dan jalankan perintah di bawah ini di CMD.  
Ganti `<TOKEN_YANG_ANDA_SALIN>` dengan token dari hasil login.

#### 1. Atur Base URL
```dos
set BASE_URL=http://127.0.0.1:8000
```

#### 2. Login (Mendapatkan Token)
```dos
curl -X POST "%BASE_URL%/api/login" -H "Content-Type: application/json" -H "Accept: application/json" -d "{\"email\":\"admin@telkomuniversity.ac.id\",\"password\":\"password123\"}"
```
📋 **Aksi:** Salin string token yang muncul, misalnya:
```
2|H2CdqcmizXFSNgYC1I7pZoWUQWDhVbMQcFvUXdspb14d6b79
```

#### 3. Akses Terlindungi (GET /api/reports)
```dos
curl -i -X GET "%BASE_URL%/api/reports" -H "Accept: application/json" -H "Authorization: Bearer <TOKEN_YANG_ANDA_SALIN>"
```
✅ **Hasil Diharapkan:**  
`HTTP/1.1 200 OK`

#### 4. Logout (POST /api/logout)
```dos
curl -i -X POST "%BASE_URL%/api/logout" -H "Accept: application/json" -H "Authorization: Bearer <TOKEN_YANG_ANDA_SALIN>"
```
✅ **Hasil Diharapkan:**  
`HTTP/1.1 200 OK` *(Token dihapus)*

#### 5. Uji Token Mati (Harus Gagal)
```dos
curl -i -X GET "%BASE_URL%/api/reports" -H "Accept: application/json" -H "Authorization: Bearer <TOKEN_YANG_ANDA_SALIN>"
```
🚫 **Hasil Diharapkan:**  
`HTTP/1.1 401 Unauthorized`

---

🧩 **Catatan:**  
- Jika menggunakan DB selain SQLite (misalnya MySQL), sesuaikan `.env` bagian `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
- Pastikan ekstensi PHP seperti `pdo_sqlite` atau `pdo_mysql` aktif.
- Gunakan `php artisan config:clear` dan `php artisan cache:clear` jika terjadi error konfigurasi.

---

📘 **Lisensi**  
Proyek ini dikembangkan untuk keperluan akademik di lingkungan **Telkom University**.
