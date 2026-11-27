# 03. Rincian Modul Sistem

**Versi:** 1.0  
**Tanggal:** 27 November 2026  

---

## 1. Modul 1: Website Publik

### 1.1 Halaman & Konten
- **Beranda (Landing Page):** Hero section, value proposition, keunggulan fitur, alur pemesanan singkat, testimoni, dan CTA.
- **Katalog Template:** Grid katalog dengan filter kategori (Elegan, Tradisional/Adat, Modern, Rustic, Minimalis, Islami, dll).
- **Detail Template:** Deskripsi fitur, cuplikan screenshot, daftar komponen bawaan, dan paket yang cocok.
- **Demo Interaktif:** Halaman demonstrasi langsung dari template dengan data dummy/contoh (BUKAN data asli milik klien).
- **Paket Harga:** Komparasi paket (Basic, Premium, Exclusive) dengan daftar fitur (jumlah foto, ada/tidaknya musik, batas revisi, RSVP & buku tamu).
- **FAQ & Kontak:** Pertanyaan umum dan kontak bantuan via WhatsApp.

### 1.2 Ketentuan Teknis
- Tanpa alur checkout payment gateway otomatis pada fase awal (mengurangi biaya gateway & kompleksitas).
- Tombol aksi mengarahkan pengunjung ke WhatsApp dengan format pesan URL-encoded:
  `Halo Admin, saya tertarik memesan undangan digital template [KODE_TEMPLATE] dengan paket [NAMA_PAKET].`

---

## 2. Modul 2: Dashboard Admin (Filament)

Dashboard terpusat untuk operasional back-office menggunakan Filament PHP:
- **Ringkasan Metrik:** Jumlah pesanan aktif, antrean revisi, undangan mendekati kedaluwarsa, pendapatan bulanan.
- **Manajemen Template:** CRUD master template, upload thumbnail, toggle visibilitas katalog.
- **Manajemen Paket Layanan:** Pengaturan fitur paket, kuota foto, kuota revisi, dan harga.
- **Manajemen Pesanan:** Alur perubahan status pesanan, pencatatan bukti bayar, catatan khusus pelanggan.
- **Manajemen Materi:** Checklist kelengkapan data (foto mempelai pria & wanita, ortu, acara akad, resepsi, maps URL, audio file/link).
- **Integrasi Visual Editor:** Membuka visual editor langsung dari pesanan dengan single-click.
- **Manajemen Preview & Revisi:** Generate preview token, log catatan revisi, dan persetujuan.
- **Manajemen Akun Pelanggan:** Pembuatan kredensial akun pelanggan secara otomatis saat status `published`.
- **Lifecycle & Expired:** Tombol perpanjang masa aktif, trigger manual purge, monitoring storage.
- **Audit Logs:** Pencatatan aktivitas admin (siapa mengubah apa dan kapan).

---

## 3. Modul 3: Manajemen Master Template vs Salinan Kerja

```mermaid
flowchart TD
    Master[("Master Template (templates table)")]
    Order[Order Dikonfirmasi]
    WorkingCopy["Salinan Kerja Undangan (invitations table)"]
    AdminEdit["Admin Edit Desain di GrapesJS"]
    PublicPage["Halaman Publik Undangan (/u/{slug})"]

    Master -->|Clone saat order diproses| WorkingCopy
    Order --> WorkingCopy
    WorkingCopy --> AdminEdit
    AdminEdit -->|Publish Versi Aktif| PublicPage

    subgraph Isolasi Template
        WorkingCopy -.->|DILARANG Mengubah| Master
    end
```

### Aturan Ketat Isolasi Template:
1. Saat pesanan dibuat, sistem menduplikasi struktur komponen dan stylesheet dari `templates.design_data` ke `invitations.design_data`.
2. Admin mengedit salinan kerja milik pesanan tersebut.
3. Modifikasi warna, font, maupun tata letak undangan seorang klien **HARAM** berdampak pada master template atau pesanan klien lain.

---

## 4. Modul 4: Editor Visual Undangan (GrapesJS)

Editor visual berbasis browser yang hanya boleh diakses oleh Admin.

### 4.1 Fitur Inti Editor
- **Manipulasi Konten:** Teks, font family, heading, paragraf, gambar, warna primer/aksen, spacing (margin/padding).
- **Blok Bagian (Sections):**
  - Cover Utama (Fullscreen intro dengan tombol 'Buka Undangan').
  - Profil Mempelai (Pria & Wanita, orang tua, akun media sosial).
  - Rangkaian Acara (Akad, Pemberkatan, Resepsi, Unduh Mantu, Live Streaming).
  - Countdown Timer interaktif menuju hari H.
  - Galeri Foto & Video (Grid / Carousel / Lightbox).
  - Peta Lokasi / Integrasi Google Maps & Tombol Navigasi.
  - Rekening Digital / Amplop Digital / QRIS.
  - Background Music (SoundCloud Embed atau pemutar HTML5 Audio lokal).
  - Animasi & Transisi elemen (dukungan GSAP atau AOS/Animate.css).
  - Formulir RSVP & Buku Tamu interaktif.
- **Preview Responsif:** Toggle tampilan Desktop, Tablet, dan Mobile.
- **Version History & Draft:** Penyimpanan otomatis draft dan pembuatan snapshot versi saat disimpan.

### 4.2 Dasar Implementasi: GrapesJS
- Menggunakan GrapesJS Core (atau Studio SDK bila lisensi dan biayanya sesuai).
- Data desain disimpan dalam format tervalidasi: JSON Blocks, Components, dan CSS Stylesheet.

---

## 5. Modul 5: Preview, Revisi, dan Publikasi

- **Token Preview Privat:** URL preview berbentuk `/preview/{token}` yang menggunakan string hash acak kriptografis (32-64 karakter) sehingga tidak dapat ditebak (un-guessable).
- **Hak Akses Preview:** Token preview dapat disetel masa berlakunya atau dicabut (revoked) oleh admin kapan saja.
- **Penerbitan Statis vs Dinamis (Publishing Strategy):**
  - Konten visual undangan di-render menjadi HTML/CSS statis teroptimasi untuk performa loading maksimal dan konsumsi server minimal.
  - Komponen dinamis (nama tamu personal, RSVP, ucapan) dimuat secara asinkron (AJAX / REST endpoint) tanpa membebani rendering dokumen utama.
  - Publikasi menggunakan mekanisme *atomic swap*: versi baru diuji berhasil di-render sebelum status versi aktif dialihkan.

---

## 6. Modul 6: Dashboard Pelanggan (Host Area)

Dibuat menggunakan Blade + Livewire untuk kesederhanaan dan kecepatan interaksi.

### 6.1 Fitur Khusus Pelanggan
1. **Autentikasi Aman:** Login menggunakan email/username & password. Wajib mengganti password default saat pertama kali login.
2. **Ringkasan Undangan:** Judul acara, tanggal acara, status publikasi, sisa hari aktif, serta link publik.
3. **Manajemen Daftar Tamu (Guest Book Management):**
   - Tambah tamu satu per satu (Nama tamu, nomor WhatsApp, kategori: Keluarga/Teman/VIP).
   - Edit nama dan data tamu.
   - Hapus tamu (otomatis menonaktifkan token tamu tersebut).
   - Pencarian real-time dan pagination.
   - **Impor Massal:** Unggah file Excel (.xlsx) atau CSV untuk memasukkan ratusan nama tamu dalam hitungan detik.
4. **Generator Tautan Personal & Template Pesan WA:**
   - Tombol "Salin Link" per tamu (`/u/{slug}?g={token}`).
   - Tombol "Salin Pesan WhatsApp" yang menyertakan teks undangan resmi + nama tamu + link personal.
   - Tombol "Kirim via WhatsApp" langsung membuka WhatsApp Web / WhatsApp Mobile ke nomor tamu terkait.

> [!NOTE]
> Dashboard pelanggan sama sekali tidak menampilkan tombol, navigasi, atau iframe yang berhubungan dengan editor tata letak visual.

---

## 7. Modul 7: Mekanisme Tautan Personal Tamu

- **Pola URL:**
  - URL Umum: `https://domain.com/u/nama-undangan`
  - URL Personal: `https://domain.com/u/nama-undangan?g=X8k9Lm2PqR1`
- **Arsitektur Rendering Nama Tamu:**
  - Server TIDAK membuat ribuan file HTML terpisah untuk setiap tamu.
  - Satu file/template undangan yang sama di-render; nama tamu diinjeksi ke elemen target (misal: `<span class="guest-name"></span>`) berdasarkan parameter query `g` yang valid.
  - Jika token `g` tidak ada atau tidak valid, nama tamu menampilkan teks default (misal: "Tamu Undangan").
  - Penghapusan nama tamu di dashboard pelanggan otomatis membatalkan validitas token tersebut.

---

## 8. Modul 8: RSVP & Buku Tamu

- **RSVP:** Pilihan konfirmasi (Hadir / Tidak Hadir / Masih Ragu) + jumlah orang yang hadir (opsional sesuai paket).
- **Buku Tamu / Doa Restu:** Form ucapan selamat dan doa untuk mempelai.
- **Proteksi Spam & Moderasi:**
  - Rate limiting submission (maksimal 3 submit per IP/menit).
  - Sanitasi teks dari tag HTML/script berbahaya.
  - Admin dan Pelanggan memiliki tombol untuk menyembunyikan atau menghapus ucapan yang tidak pantas.
