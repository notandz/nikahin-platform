# 06. Standar Keamanan & Checklist Pengujian

**Versi:** 1.0  
**Tanggal:** 27 November 2026  

---

## 1. Standar Keamanan & Privasi

### 1.1 Autentikasi & Akun Pengguna
- **Password Hashing:** Menggunakan standar keamanan bawaan Laravel (bcrypt dengan work factor yang memadai atau Argon2id).
- **Mandatory Password Reset:** Pelanggan baru diberikan akun sementara dan **wajib** mengubah password saat login pertama kali (`must_change_password = true`).
- **Rate Limiting:** Proteksi login throttle (maksimal 5 percobaan gagal per menit per IP) untuk mencegah brute-force.

### 1.2 Otorisasi Backend (Authorization Policies)
- Jangan hanya mengandalkan penyembunyian tombol di antarmuka (UI).
- Buat Laravel Policies untuk setiap entitas:
  - Pelanggan dilarang keras mengakses endpoint editor GrapesJS.
  - Pelanggan dilarang membaca atau memanipulasi data tamu dari undangan milik orang lain.
  - Endpoint publik hanya menerima parameter valid dan tidak membocorkan data sensitif.

### 1.3 Keamanan Token & Tautan
- **Preview Token:** Dibuat menggunakan `Str::random(64)` atau hash kriptografis yang tidak dapat ditebak. Token dapat diatur kedaluwarsa atau dicabut manual sewaktu-waktu.
- **Guest Token:** Token nama tamu terhubung unik ke satu tamu dan satu undangan. Perubahan nama tamu tidak mengubah token untuk menghindari broken link yang sudah dibagikan.

### 1.4 Validasi Upload & File Handling
- Validasi ketat MIME type dan ekstensi (hanya izinkan: `jpg`, `jpeg`, `png`, `webp`, dan `mp3`).
- Batasi ukuran file maksimum (misal: gambar maks 3 MB, audio maks 5 MB).
- Selalu ganti nama file yang diunggah dengan UUID acak (`uuid().webp`) untuk mencegah *path traversal* atau eksekusi file berbahaya.
- Simpan metadata file di tabel database (`invitation_media`), bukan menyimpan binary file langsung di database.

### 1.5 Proteksi XSS & Sanitasi Konten
- Seluruh input ucapan pada Buku Tamu dan nama tamu disanitasi menggunakan fungsi `strip_tags()` atau HTML Purifier sebelum disimpan dan ditampilkan.
- Hindari penggunaan raw HTML output `{!! $input !!}` tanpa validasi ketat.

### 1.6 Keamanan Data Lingkungan & Backup
- Secret API, kredensial database, dan token Cloudflare R2 wajib disimpan di file `.env`, dilarang keras di-commit ke Git.
- Lakukan backup database dan konfigurasi harian otomatis via cron job, serta jadwalkan simulasi restore secara berkala.

---

## 2. Checklist Pengujian Minimum (18 Poin Validasi)

Sebelum sistem dinyatakan siap rilis, seluruh 18 item pengujian ini wajib lolos pengujian:

- [ ] **1. Etalase Publik:** Halaman katalog dan demo interaktif template dapat dibuka dengan cepat tanpa error.
- [ ] **2. Tombol Order WhatsApp:** Klik tombol pesan menghasilkan tautan WhatsApp dengan pesan URL-encoded berisi kode template dan paket yang sesuai.
- [ ] **3. Manajemen Pesanan Admin:** Admin dapat membuat pesanan baru dan memverifikasi pembayaran secara manual di Filament.
- [ ] **4. Kloning Salinan Kerja:** Undangan baru berhasil dibuat sebagai salinan kerja terpisah dari master template.
- [ ] **5. Integritas Master Template:** Modifikasi pada salinan kerja undangan pesanan TIDAK mengubah master template maupun undangan pelanggan lain.
- [ ] **6. Keamanan Preview Privat:** Tautan preview privat hanya bisa diakses dengan token valid; token salah atau yang sudah dicabut wajib ditolak (403/404).
- [ ] **7. Isolasi Data Pelanggan:** Pelanggan yang login hanya dapat melihat dan mengelola undangan serta daftar tamu miliknya sendiri.
- [ ] **8. CRUD Daftar Tamu:** Pelanggan dapat menambah, mengubah, mencari, dan menghapus nama tamu dengan pagination yang benar.
- [ ] **9. Impor Massal Tamu:** Fitur impor file Excel/CSV dapat memasukkan puluhan hingga ratusan nama tamu sekaligus tanpa timeout.
- [ ] **10. Keunikan Token Tamu:** Setiap nama tamu memiliki `slug_token` unik yang terhubung tepat ke satu undangan.
- [ ] **11. Resolusi Personalisasi Nama:** Membuka URL `/u/{slug}?g={token}` menampilkan nama tamu yang benar pada elemen cover undangan.
- [ ] **12. Pembatalan Token Terhapus:** Tamu yang telah dihapus dari dashboard pelanggan otomatis membuat tokennya tidak berlaku jika diakses kembali.
- [ ] **13. Atomic Publishing:** Jika proses compile/publikasi gagal di tengah jalan, versi aktif sebelumnya tidak boleh rusak atau hilang.
- [ ] **14. Scheduler Kedaluwarsa:** Undangan otomatis beralih status menjadi `expired` tepat setelah melewati masa aktif 365 hari.
- [ ] **15. Pembersihan File Terisolasi:** Proses purge file hanya menghapus direktori aset media milik undangan bersangkutan, tanpa menyentuh file lain.
- [ ] **16. Penanganan Retry Purge:** Jika penghapusan storage (lokal atau R2) gagal sementara, sistem mencatat log error dan menyediakan mekanisme retry.
- [ ] **17. Validasi & Sanitasi RSVP:** Form RSVP dan buku tamu memvalidasi kelengkapan isian serta menolak injeksi script HTML/XSS berbahaya.
- [ ] **18. Responsivitas Layar:** Tampilan undangan teruji tampil presisi di perangkat Mobile (iOS/Android), Tablet, dan Desktop pada berbagai browser utama.
