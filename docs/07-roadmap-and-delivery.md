# 07. Roadmap Pengembangan, DoD, & Keputusan Terbuka

**Versi:** 1.0  
**Tanggal:** 27 November 2026  

---

## 1. Roadmap Pengembangan 8 Fase

Pengembangan harus dilakukan secara bertahap dan terukur modul per modul:

```mermaid
flowchart LR
    F1[Fase 1: Fondasi] --> F2[Fase 2: Operasional Admin]
    F2 --> F3[Fase 3: Editor & Template]
    F3 --> F4[Fase 4: Preview & Publikasi]
    F4 --> F5[Fase 5: Dashboard Pelanggan]
    F5 --> F6[Fase 6: Undangan Publik]
    F6 --> F7[Fase 7: Lifecycle & Purging]
    F7 --> F8[Fase 8: Production Readiness]
```

### Rincian Tiap Fase:

- **Fase 1 — Fondasi & Autentikasi:**
  - Setup repository, fresh install Laravel, konfigurasi database MySQL, environment `.env`.
  - Sistem autentikasi pengguna, role-based access (`admin` vs `customer`), dan struktur navigasi dasar.
- **Fase 2 — Operasional Admin (Filament):**
  - CRUD master template, paket layanan, pesanan, verifikasi manual mutasi pembayaran.
  - Pencatatan kelengkapan materi pengantin/acara.
- **Fase 3 — Integrasi Editor Visual & Master Template:**
  - Integrasi canvas GrapesJS di area admin.
  - Pembangunan blok komponen undangan (Cover, Profil, Acara, Countdown, Peta, Musik).
  - Skema JSON storage untuk project editor, media asset manager, dan version history.
- **Fase 4 — Sistem Preview & Publikasi:**
  - Generate token preview privat, alur pencatatan revisi dan persetujuan pelanggan.
  - Pipeline compiler rendering statis (HTML/CSS) dan pengelolaan versi aktif secara aman (*atomic swap*).
- **Fase 5 — Dashboard Pelanggan (Blade + Livewire):**
  - Halaman login pelanggan, fitur wajib ganti password awal.
  - Manajemen daftar nama tamu (CRUD, filter, pagination, impor massal Excel/CSV).
  - Pembuatan token tamu otomatis, generator link personal, dan integrasi template pesan share WhatsApp.
- **Fase 6 — Halaman Undangan Publik & Fitur Interaktif:**
  - Resolusi query token personal tamu (`?g=TOKEN`), pemutar musik latar, galeri foto lightbox.
  - Integrasi form interaktif RSVP dan Buku Tamu lengkap dengan proteksi spam & sanitasi XSS.
- **Fase 7 — Lifecycle 365 Hari & Purging Media:**
  - Scheduler cron job untuk deteksi expired otomatis (365 hari pasca publikasi).
  - Mekanisme ekstensi masa aktif oleh admin.
  - Job retensi & purging pembersihan file media (lokal dan integrasi Cloudflare R2).
- **Fase 8 — Production Readiness & Deployment:**
  - Security review, regression testing, load testing endpoint dinamis.
  - Setup konfigurasi LiteSpeed cPanel, optimasi cache, SSL certificate, backup database otomatis, dan dokumentasi operasional.

---

## 2. Definition of Done (DoD) Rilis Awal

Aplikasi dinyatakan **selesai dan siap diluncurkan** ke tahap produksi jika seluruh kriteria berikut terpenuhi:

1. [x] **Alur Order & Pembayaran:** Pengunjung dapat memesan template dan admin dapat mencatat serta memverifikasi pembayaran.
2. [x] **Kloning Aman:** Admin dapat membuat salinan kerja pesanan tanpa pernah merusak atau memodifikasi master template.
3. [x] **Alur Desain Lengkap:** Admin dapat mengedit via GrapesJS, menyimpan draft, mengirim preview privat, merevisi, dan menerbitkan undangan.
4. [x] **Akses Terisolasi Pelanggan:** Pelanggan dapat login dan HANYA memiliki akses ke data tamu miliknya (bebas dari akses editor desain).
5. [x] **Tautan Personal Berfungsi:** Setiap tamu memiliki link unik yang berhasil menampilkan nama personal mereka saat dibuka.
6. [x] **Desain Mobile First:** Tampilan undangan nyaman, responsif, dan ringan dibuka pada ponsel Android & iOS.
7. [x] **Lifecycle Otomatis:** Status masa aktif 365 hari dan pembersihan file berjalan sesuai jadwal cron serta tercatat rapi di log.
8. [x] **Keamanan Teruji:** Validasi otorisasi backend, CSRF, XSS filter, sanitasi upload, dan rate limit telah diuji.
9. [x] **Prosedur Backup:** Backup database berkala dan tata cara pemulihan (restore) telah diuji coba.
10. [x] **Dokumentasi Lengkap:** Panduan deployment cPanel dan pedoman operasional admin tersedia secara jelas.

---

## 3. Daftar Keputusan Terbuka (Belum Final)

Jangan mengambil asumsi sepihak mengenai item-item berikut tanpa konfirmasi dengan pemilik proyek:

- **Identitas Brand:** Nama resmi produk, domain utama, logo, dan identitas visual platform.
- **Harga & Batas Paket:** Nominal harga definitif per paket dan batas kuota revisi per paket.
- **Batasan Fitur per Paket:** Apakah paket terendah mendapatkan fitur RSVP dan Buku Tamu.
- **Sumber Musik:** Apakah hanya menggunakan embed SoundCloud berizin atau memperbolehkan upload file MP3 lokal.
- **Batas Kuota Media:** Batas maksimum resolusi, ukuran total, dan jumlah file foto/video per undangan.
- **Kanal Pengumpulan Materi:** Apakah tetap lewat obrolan WhatsApp atau menyediakan formulir web upload mandiri.
- **Masa Retensi Purge:** Berapa lama jeda hari antara status `expired` hingga file media benar-benar dihapus permanen (misal: 30 hari atau 90 hari).
- **Biaya Perpanjangan:** Skema biaya perpanjangan jika pelanggan ingin menambah masa aktif setelah 365 hari.
- **Fitur Ekspor Tamu:** Apakah pelanggan memerlukan tombol ekspor daftar kehadiran tamu ke Excel/PDF.
- **Tingkat Akses Tim Admin:** Apakah ada pembagian peran staf (misal: desainer vs admin keuangan) atau hanya satu level super-admin.
- **Lisensi GrapesJS:** Keputusan final antara GrapesJS Core (open source + custom UI) atau GrapesJS Studio SDK (commercial license).
- **Opsi Storage:** Apakah langsung menggunakan Cloudflare R2 sejak hari pertama atau mulai dari storage lokal hosting cPanel.
