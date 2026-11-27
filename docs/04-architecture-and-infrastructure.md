# 04. Arsitektur & Rekomendasi Infrastruktur

**Versi:** 1.0  
**Tanggal:** 27 November 2026  

---

## 1. Stack Teknologi yang Dipilih

| Komponen | Pilihan Teknologi | Alasan Pemilihan |
| :--- | :--- | :--- |
| **Backend Framework** | **Laravel (PHP 8.2+)** | Ekosistem mature, keamanan bawaan lengkap, ORM Eloquent, dan scheduler tangguh. |
| **Dashboard Admin** | **Filament v3** | Dashboard admin TALL-stack (Tailwind, Alpine, Laravel, Livewire) siap pakai, cepat dibangun. |
| **Dashboard Pelanggan** | **Blade + Livewire** | Ringan, reaktif tanpa perlu SPA kompleks, performa cepat pada server LiteSpeed. |
| **Database** | **MySQL / MariaDB** | Kompatibel penuh dengan cPanel/LiteSpeed dan didukung sempurna oleh Laravel. |
| **Visual Editor** | **GrapesJS Core / Studio SDK**| Standar industri editor drag-and-drop HTML/CSS, berbasis browser client-side. |
| **Styling & UI** | **Tailwind CSS** | Utilitas fleksibel untuk konsistensi desain admin, dashboard, maupun template undangan. |
| **Animasi Undangan** | **GSAP / Animate.css** | Animasi halus untuk transisi halaman cover, elemen bunga, foto, dan countdown. |
| **Penyimpanan Media** | **Local Filesystem -> Cloudflare R2** | Awalnya simpan di hosting; migrasikan media besar ke R2 saat traffic/storage bertambah. |
| **Pemutar Musik** | **HTML5 Audio / SoundCloud** | Fleksibel: file MP3 hosting/R2 sendiri atau embed widget SoundCloud berizin. |
| **Penjadwalan (Cron)**| **Laravel Scheduler** | Mengotomatisasi pengecekan expired, purging file, dan backup harian. |
| **Testing** | **Pest PHP / Playwright** | Unit/feature testing cepat dengan Pest, E2E flow testing dengan Playwright. |
| **Web Server** | **LiteSpeed Web Server** | Performa tinggi, handling request statis efisien, caching terintegrasi. |

---

## 2. Prinsip Desain Arsitektur

1. **Modular Monolith:**
   - Semua modul berjalan dalam satu basis kode Laravel yang rapi.
   - Menghindari kompleksitas microservices yang tidak diperlukan pada skala awal hingga menengah.
2. **Client-Side Heavy Visual Editor:**
   - Proses drag-and-drop, kalkulasi layout, dan manipulasi canvas berjalan sepenuhnya di browser admin (GrapesJS).
   - Server hanya menerima payload JSON saat admin menekan tombol "Simpan Draft" atau "Terbitkan".
3. **Static First Delivery:**
   - Tampilan undangan publik diutamakan disajikan dalam bentuk file statis terkompresi (HTML/CSS/JS).
   - Personalisasi nama tamu dan fitur interaktif (RSVP) di-fetch secara asinkron via AJAX endpoint ringan.
4. **Resilience terhadap Limit Shared Hosting:**
   - Menghindari background worker jangka panjang (`queue:work` daemon) jika lingkungan hosting menerapkan batas waktu proses PHP.
   - Menggunakan scheduled tasks via cron yang mengeksekusi batch kecil dan langsung selesai.

---

## 3. Spesifikasi Hosting & Batasan Lingkungan

### Spesifikasi Hosting yang Tersedia:
- **CPU:** 4 vCPU
- **RAM:** 4 GB Memory
- **Storage:** NVMe 40 GB
- **Control Panel:** cPanel dengan Web Server LiteSpeed
- **Akses:** SSH, Git, Cron Jobs, Node.js App, Python App
- **OS Layer:** CloudLinux OS

> [!WARNING]
> **Waspadai Batasan CloudLinux:**
> Hosting shared/cloud dengan CloudLinux memiliki limitasi ketat pada:
> - **Entry Processes (EP):** Jumlah koneksi bersamaan yang mengeksekusi skrip PHP.
> - **NPROC (Number of Processes):** Batas jumlah proses sistem.
> - **I/O & IOPS Limits:** Batas kecepatan baca-tulis disk.
> Jangan memproses kompresi gambar besar atau video langsung di thread web request PHP!

---

## 4. Analisis Kapasitas Penyimpanan & Cloudflare R2

### 4.1 Asumsi Parameter:
- Rata-rata aset media per undangan (foto, thumbnail, audio pendek): **20 MB**.
- Masa aktif undangan: **365 hari**.
- Undangan lama dihapus otomatis setelah masa retensi.

### 4.2 Formula Kapasitas Stabil:
$$\text{Kapasitas Tahunan} = \text{Pesanan per Bulan} \times 12 \times \text{Ukuran Rata-rata per Undangan}$$

### 4.3 Contoh Simulasi:
- **Skenario 50 pesanan/bulan:**
  - $50 \times 12 = 600$ undangan aktif.
  - $600 \times 20\text{ MB} = 12\text{ GB}$ media $\rightarrow$ **Cukup di disk NVMe 40 GB lokal.**
- **Skenario 100 pesanan/bulan:**
  - $100 \times 12 = 1.200$ undangan aktif.
  - $1.200 \times 20\text{ MB} = 24\text{ GB}$ media $\rightarrow$ **Mendekati batas aman disk lokal.**

### 4.4 Rekomendasi Offloading ke Cloudflare R2:
- Ketika jumlah pesanan melampaui 80 pesanan/bulan atau kapasitas NVMe mencapai 60%, aktifkan driver filesystem S3/R2 di Laravel (`config/filesystems.php`).
- Cloudflare R2 memiliki biaya egress gratis (zero egress fee), sehingga sangat ideal untuk menyajikan file foto undangan ke ribuan tamu tanpa membebani bandwidth dan I/O hosting cPanel.
