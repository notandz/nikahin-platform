# Nikahin Platform 💍✨

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Filament-3.x-FFA500?style=for-the-badge&logo=filament&logoColor=white" alt="Filament 3">
  <img src="https://img.shields.io/badge/TailwindCSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/GrapesJS-0.23.9_Studio-4A154B?style=for-the-badge&logo=javascript&logoColor=white" alt="GrapesJS">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License MIT">
</p>

<p align="center">
  <strong>Platform Pembuatan & Manajemen Undangan Pernikahan Digital Modern</strong><br>
  Dilengkapi dengan <em>Filament Admin Operations Panel</em> dan <em>Custom Visual Studio Editor</em> bergaya Figma yang intuitif, ramah admin, dan bebas kerumitan teknis.
</p>

---

## 📖 Tentang Nikahin Platform

**Nikahin Platform** adalah solusi digital end-to-end untuk bisnis undangan pernikahan digital dengan model *Admin-Managed*:

- **Admin Studio:** Merancang dan mengkustomisasi undangan pelanggan secara visual menggunakan editor 3-kolom bergaya Figma dengan sistem layering, drop zone terkontrol, dan preset dekorasi PNG anti-acak-adul.
- **Filament Admin Panel:** Mengelola katalog paket, master template, pesanan masuk, verifikasi bukti pembayaran manual, dan siklus hidup undangan pelanggan.
- **Portal Pelanggan:** Akses khusus pengantin untuk mengelola daftar tamu, import kontak, dan generate tautan undangan personal siap kirim via WhatsApp (`/u/{slug}?to=Nama+Tamu`).
- **Tamu Undangan:** Menikmati pengalaman undangan yang elegan, responsif di mobile, irit kuota, dengan musik latar, galeri foto, peta lokasi, amplop digital, dan buku ucapan/RSVP.

---

## 🌟 Fitur Utama

### 🎨 1. Figma-Like Visual Studio Editor
- **Layout 3-Kolom Intuitif:**
  - **Panel Kiri:** Tree Lapisan (*Layer Navigator*), Tambah Blok Undangan, dan Galeri Media.
  - **Kanvas Tengah:** Default Mobile Canvas (400px) & Desktop Preview yang mulus, lengkap dengan *Breadcrumb Navigator*.
  - **Panel Kanan (Inspector):** Pengaturan dinamis berbasis peran elemen (*Strict Role-based Inspector*).
- **Self-Hosted Engine:** Dibangun menggunakan bundle GrapesJS 0.23.9 via Vite, 100% independen tanpa ketergantungan CDN eksternal.

### 🌸 2. Smart Layering & Dekorasi PNG
- **9-Point Position Presets:** Taruh ornamen bunga/sudut secara instan di Kiri Atas, Tengah, Kanan Bawah, dsb.
- **Kustomisasi Detail:** Atur ukuran (px), rotasi (°), flip horizontal/vertikal, opacity, dan posisi presisi X/Y (%).
- **Pengaturan Kedalaman (`z-index`):** Opsi instan satu-klik untuk meletakkan dekorasi di belakang teks (`z-index: 1`) atau melayang di depan teks (`z-index: 25`).

### 🛡️ 3. Builder Rules & Isolasi Komponen (`data-el-type`)
Mencegah kekacauan format dan kesalahan tata letak oleh admin:
- **Elemen Kontainer (`root`, `section`, `card`):** Mengisolasi warna/gambar latar dan dekorasi. Kontrol tipografi disembunyikan agar font global tidak rusak secara tidak sengaja.
- **Elemen Konten (`text`, `button`):** Menampilkan kontrol tipografi lengkap (Google Fonts, bobot, ukuran, jarak baris, warna, alignment).
- **Elemen Media (`image`):** Upload langsung, pilih dari galeri, atur aspek rasio, rounded corner, dan border.

### 💼 4. Manajemen Operasional Lengkap
- **Master Template Isolation:** Mengedit undangan pesanan klien tidak akan pernah merusak template master asli.
- **Alur Pemesanan & Pembayaran:** Verifikasi transfer bank manual dengan bukti bayar, status transisi otomatis.
- **Masa Aktif Otomatis:** Perhitungan masa aktif tayang 365 hari pasca publikasi.
- **Keamanan Ketat:** Customer dilarang mengakses panel admin atau visual builder; akun dibuat otomatis dengan kewajiban ganti password di login pertama.

---

## 🛠️ Tech Stack

| Komponen | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 12.x (PHP 8.2+) |
| **Database** | MySQL 8.0+ / MariaDB |
| **Admin Panel** | Filament PHP 3.x |
| **Styling & Assets** | Tailwind CSS v4, Vite |
| **Visual Editor Engine** | GrapesJS 0.23.9 (Custom Studio Build) |
| **Testing Suite** | PHPUnit / Pest (29 Tests, 95 Assertions Passed) |

---

## 🚀 Panduan Instalasi Lokal

### 1. Prasyarat
- PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `intl`, `mbstring`, `gd`, `fileinfo`)
- Composer >= 2.x
- Node.js >= 20.x & NPM
- Database MySQL / MariaDB

### 2. Kloning Repositori
```bash
git clone https://github.com/notandz/nikahin-platform.git
cd nikahin-platform
```

### 3. Install Dependensi
```bash
composer install
npm install
```

### 4. Konfigurasi Environment
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Sesuaikan konfigurasi database Anda di `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=undangan_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Key, Migrasi, & Seeder
```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
```

### 6. Build Aset Frontend
```bash
npm run build
```

### 7. Jalankan Server Pengembangan
```bash
php artisan serve
```
Aplikasi siap diakses di `http://127.0.0.1:8000`.

---

## 👤 Akun Bawaan (Hasil Seeder)

| Peran | URL Login | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **Super Admin** | `/admin/login` | `admin@undangan.test` | `password` | Akses penuh dashboard Filament & Studio Builder |
| **Customer Demo** | `/login` | `budi@example.test` | `password` | Dashboard kelola tamu undangan |

---

## 🧪 Menjalankan Pengujian Otomatis

Seluruh modul telah divalidasi dengan pengujian otomatis:
```bash
php artisan test
```

---

## 📂 Struktur Dokumentasi

Dokumentasi rancangan teknis dan pedoman pengembangan lengkap tersimpan di folder [`docs/`](file:///e:/undangan/docs):
- [`01-product-overview.md`](file:///e:/undangan/docs/01-product-overview.md) - Gambaran Produk & Matriks Aktor
- [`02-business-flow.md`](file:///e:/undangan/docs/02-business-flow.md) - Alur Bisnis & Transisi Status
- [`03-system-modules.md`](file:///e:/undangan/docs/03-system-modules.md) - Rincian Modul Sistem
- [`04-architecture-and-infrastructure.md`](file:///e:/undangan/docs/04-architecture-and-infrastructure.md) - Arsitektur & Deployment
- [`05-database-schema.md`](file:///e:/undangan/docs/05-database-schema.md) - Skema Database & Relasi Eloquent
- [`06-security-and-testing.md`](file:///e:/undangan/docs/06-security-and-testing.md) - Standar Keamanan & Pengujian
- [`07-roadmap-and-delivery.md`](file:///e:/undangan/docs/07-roadmap-and-delivery.md) - Roadmap Pengembangan Bertahap
- [`08-agent-guidelines.md`](file:///e:/undangan/docs/08-agent-guidelines.md) - Panduan Standar Kode & Aturan PowerShell
- [`09-builder-rules.md`](file:///e:/undangan/docs/09-builder-rules.md) - Standar Baku Builder Studio & Skema `data-el-type`

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah lisensi [MIT License](LICENSE).
