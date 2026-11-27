# 01. Gambaran Produk & Aktor

**Versi:** 1.0  
**Tanggal:** 27 November 2026  

---

## 1. Ringkasan Eksekutif

Platform ini adalah layanan undangan digital berbasis web dengan model **admin-managed**.

- **Pengunjung** mengeksplorasi landing page, melihat katalog template, dan mencoba demo interaktif, lalu memesan melalui WhatsApp.
- **Admin** menerima pembayaran, mengumpulkan materi, mendesain serta mengedit undangan menggunakan visual editor, mengirim preview privat, menangani revisi, hingga menerbitkan undangan.
- **Pelanggan** menerima akun dashboard terbatas khusus untuk mengelola daftar nama tamu, mengimpor kontak, dan men-generate tautan undangan personal siap kirim via WhatsApp.
- **Tamu Undangan** membuka tautan personal dengan nama khusus terpersonalisasi, membaca detail acara, mendengarkan musik, serta mengisi RSVP dan buku tamu jika fitur aktif.

> [!IMPORTANT]
> **Batasan Utama Hak Akses Pelanggan:**
> Pelanggan sama sekali **tidak** diberikan akses ke editor desain visual. Seluruh tata letak, styling, revisi, dan publikasi dikerjakan secara eksklusif oleh Admin.

---

## 2. Tujuan Produk

1. **Katalog & Konversi**: Menampilkan etalase template profesional, demo interaktif yang cepat, dan paket harga transparan.
2. **Pemesanan Mudah**: Alur pemesanan langsung terhubung ke WhatsApp admin tanpa friksi registrasi rumit di awal.
3. **Pusat Operasional Admin**: Mengelola seluruh siklus hidup pesanan, verifikasi pembayaran manual, pengumpulan materi, revisi, dan publishing dalam satu dashboard terintegrasi.
4. **Editor Visual Terpusat**: Memberikan sarana desain yang kaya bagi admin tanpa perlu koding manual tiap pesanan.
5. **Dashboard Tamu yang Simpel**: Pengalaman pengguna pelanggan fokus 100% pada distribusi undangan (tamu, grup, tautan unik WhatsApp).
6. **Masa Aktif Terkelola**: Mengatur masa tayang undangan selama 365 hari secara otomatis.
7. **Efisiensi Biaya Hosting**: Beroperasi optimal pada infrastruktur hosting hemat (LiteSpeed shared/cloud hosting) dengan opsi offloading media ke Cloudflare R2.

---

## 3. Matriks Aktor & Hak Akses

```
+--------------------------------------------------------------------------+
|                               AKTOR SISTEM                               |
+-------------------+------------------+-------------------+---------------+
|    PENGUNJUNG     |      ADMIN       |     PELANGGAN     |     TAMU      |
+-------------------+------------------+-------------------+---------------+
| - Akses Landing   | - Kelola Katalog | - Login & Ganti   | - Buka Link   |
|   Page & Katalog  |   & Paket        |   Password awal   |   Umum/Personal|
| - Coba Demo       | - Pesanan & Cek  | - Ringkasan info  | - Lihat Nama  |
| - Order via WA    |   Pembayaran     |   undangan        |   Penerima    |
| - Tanpa Akun      | - Input Materi   | - Tambah/Ubah/    | - Lihat Acara,|
|                   | - Visual Editor  |   Hapus Tamu      |   Galeri, Map |
|                   | - Kirim Preview  | - Impor Tamu      | - Putar Musik |
|                   | - Terbitkan Web  |   massal          | - Kirim RSVP  |
|                   | - Buat Akun User | - Generate & Copy |   & Ucapan    |
|                   | - Lifecycle      |   Link/Pesan WA   |               |
|                   | - Audit Log      | - DILARANG EDIT   |               |
|                   |                  |   DESAIN          |               |
+-------------------+------------------+-------------------+---------------+
```

### Detail Peran:

### 3.1 Pengunjung (Public Visitor)
- Mengakses landing page, etalase katalog template, detail spesifikasi, demo template, paket harga, FAQ, dan form kontak.
- Memilih template dan diarahkan ke WhatsApp admin dengan template pesan otomatis.
- Tidak perlu register akun maupun checkout payment gateway pada fase awal.

### 3.2 Admin (Super Admin / Operator)
- Mengelola data master template, paket layanan, pesanan, dan verifikasi mutasi pembayaran.
- Mencatat checklist kelengkapan materi pengantin/acara (foto, teks, cerita, lagu).
- Menggandakan master template menjadi salinan kerja (working copy) pesanan.
- Mendesain dan mengedit undangan via editor visual (GrapesJS).
- Membuat tautan preview privat bertoken aman untuk ditinjau pemesan.
- Mencatat log revisi dan mempublikasikan undangan final.
- Men-generate kredensial awal akun pelanggan.
- Mengatur masa aktif, ekstensi masa tayang, dan trigger purging data/media.
- Menginspeksi audit log aktivitas sistem.

### 3.3 Pelanggan (Client / Host Acara)
- Login dengan kredensial yang diberikan admin, diwajibkan ganti password pada login perdana.
- Melihat ringkasan data undangan, status pesanan, dan countdown masa aktif (365 hari).
- Manajemen Buku Tamu:
  - Tambah, edit, cari, pagination, dan hapus nama tamu.
  - Impor data tamu secara massal (Excel / CSV).
  - Generate token personal unik per tamu secara otomatis.
  - Fitur one-click copy pesan WhatsApp yang sudah disematkan nama tamu dan link personal.
- **Restriksi**: Dilarang mengedit visual/desain, dilarang mengganti template, dilarang mengakses data pesanan atau pelanggan lain.

### 3.4 Tamu Undangan (Guest)
- Membuka tautan undangan (umum: `/u/{slug}` atau personal: `/u/{slug}?g={token}`).
- Menyaksikan personalisasi nama di cover undangan.
- Menikmati konten undangan: rundown acara, galeri foto, peta lokasi/Google Maps, countdown timer, dan musik latar.
- Memberikan respons RSVP dan ucapan/doa restu di buku tamu digital (jika fitur aktif pada paket terkait).
