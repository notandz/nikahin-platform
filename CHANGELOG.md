# Changelog

Semua perubahan penting pada proyek platform undangan digital ini didokumentasikan di file ini.
Format penulisan berpedoman pada [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) dan menganut [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [0.5.0] - 2026-11-28

### Added
- **Customer / Host Dashboard & Guest List Generator (`/customer`)**:
  - Model & Migration `Guest` (`invitation_id`, `name`, `phone`, `category`, `is_sent`, `sent_at`).
  - Scoping keamanan kepemilikan mutlak: klien hanya dapat mengakses dan mengelola pesanan & undangan miliknya sendiri (`auth()->user()->orders`).
  - Formulir Tambah Tamu Tunggal (Nama, WhatsApp, Kategori) & Generator Cepat Banyak Tamu (Bulk Paste dari Excel/Notes).
  - Generator tautan personal dinamis: `/u/{slug}?to={nama_tamu}`.
  - Integrasi WhatsApp Share sekali klik (`https://api.whatsapp.com/send?phone=...&text=...`) dengan kustomisasi draf pesan di sisi klien (tersinkron otomatis ke `localStorage`).
  - Tombol salin tautan personal ke clipboard dengan indikator feedback visual.
  - Pelacak status pengiriman WhatsApp (Terkirim / Belum) dan ringkasan statistik undangan real-time.
  - Pengujian komprehensif `CustomerGuestTest` mencakup otorisasi 403, bulk import, format tautan personal, dan pembuatan URL WhatsApp.

---

## [0.4.0] - 2026-11-28

### Added
- **Filament Admin Dashboard UI/UX Overhaul**:
  - Menambahkan widget dashboard interaktif `StatsOverviewWidget`: Total Pesanan (indikator menunggu pembayaran vs terverifikasi), Omset Terverifikasi (Rp), Undangan Aktif publik, dan Ringkasan Katalog Desain & Paket Layanan.
  - Menambahkan widget tabel `LatestOrdersWidget` pada halaman muka admin: daftar pesanan terbaru dilengkapi aksi instan "Verifikasi Bayar" modal, "Buat Undangan", dan pintasan langsung "Buka Editor Desain".
  - Menambahkan resource baru `InvitationResource`: manajemen langsung semua undangan klien, tautan instan `/u/{slug}`, hitungan revisi snapshot, status aktif/kedaluwarsa, dan akses langsung ke editor visual.
  - Menambahkan resource baru `UserResource`: manajemen pengguna sistem, pemisahan role Administrator dan Klien, badge total pesanan per user, dan opsi reset password pertama kali login.
- **Enhanced Create / Add Records Flow across Filament**:
  - `OrderForm`: Penambahan modal pembuatan akun Klien langsung dari dropdown (`createOptionForm`), auto-fill nama klien, sinkronisasi otomatis total biaya berdasarkan pilihan paket layanan (`live()`), dan nomor pesanan unik otomatis.
  - `TemplateForm`: Auto-generate slug dari nama via `live(onBlur: true)`, pilihan starter blueprint JSON preset (Modern Romantic, Royal Javanese, Islami Syar'i), dan pratinjau thumbnail/demo URL.
  - `PackageForm`: Auto-generate slug dari nama, pemisahan grup spesifikasi tarif dan toggle fitur interaktif (Musik/SoundCloud, RSVP, Buku Tamu, Galeri Foto hingga 10).
- **Navigation & Panel Theming**:
  - Penataan navigasi ke dalam kelompok terstruktur: `💍 Transaksi & Undangan`, `🎨 Desain & Katalog`, dan `👥 Pengguna & Akses`.
  - Penambahan badge real-time: indikator pesanan belum dibayar pada menu pesanan, total undangan aktif, total master template, dan total klien terdaftar.
  - Penyesuaian tema warna Amber/Gold premium, collapsible sidebar, dan branding NikahYuk Studio.

---

## [0.3.11] - 2026-11-28

### Fixed
- **Editor Logic & Edge-Case Bug Fixes (`resources/js/editor.js`)**:
  - Memperbaiki bug *zero-value falsy* (`0 || 50` dan `0 || 100`) pada `computeObjectViewBox()`, slider opacity dekorasi, dan slider opacity shape — menggeser posisi foto ke `0%` (paling atas/kiri) tidak lagi melompat kembali ke `50%`.
  - Memperbaiki typo keyframe `animFadeLeft` & `animFadeRight` (`translateY(0)` -> `translateX(0)`) agar pratinjau animasi geser horizontal berjalan mulus.
  - Memperbaiki kebocoran style `max-width: 580px` & `margin` saat mengubah jumlah foto galeri dari `1` foto ke `2..10` foto, menambahkan atribut `data-gallery-count`, `type: 'image'` pada slot baru, pengamanan seleksi jika foto terpilih terhapus, serta escaping `src` pada daftar slot galeri.
  - Memperbaiki slider *Kegelapan Overlay* & pemasangan gambar latar agar tidak menimpa kembali `background-position` pilihan pengguna ke `center`.
  - Memperbaiki sinkronisasi teks pada inspector *Kartu Rekening Bank*, *Countdown* (termasuk guard `NaN`), *Video Embed*, serta menyembunyikan `#insp-role-badge` saat elemen di-deselect.
  - Memperbaiki bug tumpang tindih audio di Modal Musik Global (MP3 otomatis jeda saat SoundCloud diputar dan sebaliknya), pergantian lagu MP3 langsung memutar lagu baru, validasi URL kosong saat musik aktif, dan menghapus opsi placeholder kosong setelah MP3 lokal pertama diunggah.
- **Public Invitation & Backend Bug Fixes (`published.blade.php`, `routes/web.php`, `EditorController.php`)**:
  - Memindahkan CSS responsif galeri mobile (`@media (max-width: 640px)`) ke posisi **setelah** `{!! $css !!}` dan menyesuaikan aturan berdasarkan `data-gallery-count` agar tidak tertimpa selector ID GrapesJS maupun merusak kolom di HP.
  - Memperbaiki *race condition* autoplay musik saat cover gate terkunci (musik tidak lagi berputar prematur jika tamu menyentuh area di luar tombol *Buka Undangan*, dan tombol toggle musik tidak bentrok dengan listener dokumen).
  - Membatasi CSS fallback AOS hanya ketika library AOS offline (`html.aos-fallback`) agar durasi dan jeda animasi pilihan user tetap dihormati, serta memanggil `AOS.refreshHard()` setelah scroll lock dibuka.
  - Memperbaiki tombol salin rekening (mencegah bug klik ganda menimpa label tombol, mengembalikan warna inline asli, dan menambahkan fallback non-HTTPS).
  - Menambahkan guard `Number.isNaN` pada countdown publik, perbaikan fallback URL musik kosong (`!empty`), penggantian server-side placeholder `{{guest_name}}` di `routes/web.php`, serta `array_replace_recursive` untuk `meta_data` default di `EditorController::edit()`.

---

## [0.3.10] - 2026-11-28

### Fixed
- **In-Frame Image Zoom (`object-view-box` & Independent Container Sizing)**:
  - Memperbaiki bug perbesaran foto (*zoom bug*): sebelumnya pengaturan zoom menerapkan `transform: scale(...)` langsung pada elemen `<img>`, yang menyebabkan seluruh kotak/border/lingkaran container ikut membesar dan melar keluar dari layout.
  - Sekarang zoom foto menggunakan standar CSS `object-view-box: inset(...)` yang dikombinasikan dengan titik fokus (`posX` & `posY`).
  - Efeknya: **hanya konten foto di dalam bingkai yang diperbesar (*inner crop zoom*)**, sedangkan ukuran lingkaran, border emas/garis tepi, margin, dan tata letak container **tetap 100% stabil dan tidak melar sedikitpun**.
  - Menghapus otomatis `transform: scale` warisan dari elemen agar tidak ada efek melar yang tersisa.
  - Menambahkan input mandiri **"Lebar Bingkai"** dan **"Tinggi Bingkai"** pada panel inspector agar pengguna dapat mengubah ukuran bingkai kontainer secara terpisah dan terkontrol jika memang diinginkan.

---

## [0.3.9] - 2026-11-28

### Added
- **Image Focal Point & Pan Controls (Anti-Wajah Terpotong)**:
  - Menyediakan kontrol geser posisi foto (*Object Position Pan*) di dalam border / frame pada semua elemen foto (mempelai, orang tua, galeri, hero, dll).
  - Dilengkapi tombol 9 titik preset arah (*3x3 alignment grid*) termasuk tombol instan **👤 Wajah / Atas** (`50% 10%`), **🎯 Tengah** (`50% 50%`), dan arah lainnya.
  - Dilengkapi slider presisi tinggi **Geser Vertikal (Y: 0% - 100%)**, **Geser Horizontal (X: 0% - 100%)**, dan **Perbesaran Foto (Zoom: 100% - 180%)** dengan pratinjau langsung di inspector dan kanvas.
  - Memastikan foto wajah orang tua maupun pengantin di dalam bingkai lingkaran (`border-radius: 9999px`) atau persegi panjang tidak akan pernah terpotong kepalanya.
- **Dynamic Harmonious Photo Gallery (1 s/d 10 Foto Anti-Ganjal)**:
  - Panel pengaturan dinamis **"📷 Galeri Foto"** di Inspector Kanan saat memilih bagian galeri atau foto di dalamnya.
  - Pengguna dapat memilih jumlah foto mulai dari **1 hingga 10 foto** lewat slider maupun tombol angka cepat.
  - Tata letak otomatis disusun secara **harmonis dan proporsional** berdasarkan jumlah foto yang dipilih agar tidak ada foto yang janggal/ganjal:
    - **1 Foto:** 1 Kartu Hero Spotlight lebar terpusat.
    - **2 Foto:** 2 Kolom sejajar seimbang (1x2).
    - **3 Foto:** Editorial Majalah (1 Hero atas membentang 2 kolom + 2 foto seimbang di bawah).
    - **4 Foto:** Grid simetris rapi (2x2).
    - **5 Foto:** Desain proporsional 2 baris (2 foto atas @ 3 kolom + 3 foto bawah @ 2 kolom dari grid 6 kolom).
    - **6 Foto:** Grid simetris rapi (3x2).
    - **7 Foto:** Editorial Majalah (1 Hero atas @ 3 kolom + 6 foto dalam 2 baris @ 3 kolom).
    - **8 Foto:** Grid simetris seragam (4x2).
    - **9 Foto:** Grid Instagram klasik simetris (3x3).
    - **10 Foto:** Desain proporsional 3 baris (2 foto spotlight atas @ 6 kolom + 4 foto tengah + 4 foto bawah dari grid 12 kolom).
  - Slot placeholder foto terstruktur rapi dengan tombol pratinjau yang memungkinkan pergantian foto per slot dengan satu klik.
  - Dilengkapi optimasi tata letak responsif untuk perangkat mobile layar kecil (`@media (max-width: 640px)`).

---

## [0.3.8] - 2026-11-28

### Added
- **Dynamic Scroll Destination & Open Invitation Target Picker**:
  - Menyediakan konfigurasi visual target scroll setelah tombol **"Buka Undangan"** diklik langsung dari Panel Inspector Studio Editor.
  - Saat tombol **"Buka Undangan"** (atau tombol apapun) diklik di kanvas, panel **"🔗 Tautan & Tujuan Scroll"** di sisi kanan akan memunculkan:
    - Badge penanda status: `💌 Buka Undangan`.
    - Kotak panduan khusus: `🎯 Target Scroll Setelah Buka Undangan`.
    - Dropdown cepat tujuan bagian (*Section Target Dropdown*):
      - 💑 Profil Mempelai (`#mempelai`)
      - 🗓️ Rangkaian Acara (`#acara`)
      - 📖 Salam & Ayat Suci (`#salam`)
      - 📷 Galeri Foto (`#galeri`)
      - 💖 Kisah Cinta (`#cerita`)
      - 💳 Kado & Rekening (`#amplop`)
      - 📝 Konfirmasi RSVP (`#rsvp`)
      - Bagian/Section kustom yang ada di dalam kanvas undangan (terdeteksi otomatis).
      - Tautan luar / URL manual (`custom`).
    - Input teks manual untuk URL / hash link yang tersinkronisasi 2 arah (*two-way binding*) secara *real-time*.
  - Di halaman undangan publik (`published.blade.php`), fungsi `openInvitation(triggerBtn)` sekarang membaca nilai `href` atau `data-scroll-to` dari tombol yang diklik dan melakukan *smooth scroll* dinamis ke ID section yang dipilih pengguna, dengan fallback cerdas ke `#mempelai` atau elemen setelah sampul jika target tidak ditemukan.

---

## [0.3.7] - 2026-11-28

### Added
- **Cover Gate Scroll Lock System (`wedding-locked`)**:
  - Saat tamu pertama kali membuka tautan undangan, halaman secara otomatis terkunci pada bagian sampul (*Cover Gate*). Tamu tidak dapat melakukan *scroll* ke bawah sebelum mengklik tombol **"💌 Buka Undangan"**.
  - Navigasi melayang bawah (*Bottom Navigation Bar*) dan tombol musik mengambang disembunyikan secara elegan selama halaman terkunci di sampul.
  - Mengklik tombol **"💌 Buka Undangan"** akan:
    1. Membuka kunci *scroll* halaman (`html, body.wedding-locked`).
    2. Memicu *autoplay* musik latar secara mulus.
    3. Melakukan *smooth scroll* transisi ke bagian mempelai atau konten berikutnya.
    4. Memunculkan navigasi melayang dan tombol musik.
    5. Mengaktifkan *Scroll Animation Observer*.
- **Scroll Animation Inspector & Live Canvas Preview**:
  - Menambahkan panel **"✨ Animasi Muncul (Scroll)"** pada Inspector Kanan Studio Editor untuk setiap section/kartu/elemen.
  - Menyediakan pilihan animasi kaya berbasis atribut `data-aos`:
    - `fade-up`: ⬆️ Fade Up (Melayang dari Bawah)
    - `fade-down`: ⬇️ Fade Down (Melayang dari Atas)
    - `fade-left`: ⬅️ Fade Left (Meluncur dari Kanan)
    - `fade-right`: ➡️ Fade Right (Meluncur dari Kiri)
    - `zoom-in`: 🔍 Zoom In (Memperbesar Elegan)
    - `zoom-out`: 🔎 Zoom Out (Mengecil Lembut)
    - `flip-up`: 🔄 Flip Up (Efek Terbuka 3D)
  - Pengaturan durasi (*0.6s*, *1.0s*, *1.5s*, *2.0s*) dan jeda *delay* waktu (*0s - 0.8s*).
  - Tombol **`▶️ Uji Animasi di Kanvas`**: Menjalankan animasi secara instan langsung pada elemen yang dipilih di dalam kanvas Studio Editor.
  - Runtime di undangan publik didukung oleh pustaka **AOS** dan *built-in IntersectionObserver keyframe fallback* tanpa ketergantungan jaringan.

## [0.3.6] - 2026-11-28

### Added
- **Global Background Music Player Modal & Settings**:
  - Memisahkan background audio player dari kanvas elemen DOM GrapesJS agar tidak merusak struktur susunan template dan halaman.
  - Menambahkan modal pengaturan musik latar global (`🎵 Musik Latar`) di top bar Studio Editor dengan konfigurasi:
    - Toggle On/Off musik latar.
    - Toggle Autoplay (berputar otomatis saat tamu mengklik tombol "Buka Undangan").
    - Pilihan sumber musik fleksibel: Preset bebas royalti (Mixkit), Upload MP3 lokal dari komputer / Galeri Media, serta Custom Streaming URL / SoundCloud track link.
    - Pilihan posisi tombol melayang (*bottom-right* atau *bottom-left*).
    - Fitur uji dengar audio langsung (*Preview Audio Player*) di dalam modal.
  - Menyimpan konfigurasi musik ke kolom `meta_data` JSON pada tabel `invitations` dan `templates`.
  - Merender pemutar musik melayang secara global di `resources/views/invitations/published.blade.php` di luar `{!! $html !!}`.
  - Mendukung SoundCloud widget API / iframe streaming dan HTML5 `<audio>`.
- **Dynamic Contextual Inspector Controls**:
  - **Hitung Mundur (Countdown Timer)**: Kontrol tanggal & waktu target acara (`datetime-local`) dengan tombol cepat (+30 Hari, +90 Hari, +6 Bulan), yang otomatis menghitung dan memperbarui angka hari/jam/menit/detik secara langsung di kanvas.
  - **Amplop & Rekening Bank**: Kontrol input Nama Bank/E-Wallet, Nomor Rekening, dan Atas Nama Pemilik yang otomatis memperbarui teks kartu dan atribut `data-copy-text` untuk tombol salin.
  - **Video Film / Live Streaming**: Input URL YouTube (mendukung tautan biasa `watch?v=`, `youtu.be`, dan Shorts) yang otomatis dikonversi ke format embed YouTube (`embed/ID`).

## [0.3.5] - 2026-11-28

### Added
- **Implementasi Penuh Katalog Building Blocks & Komponen Sesuai Blueprint ([template_engine/instruksi.md](file:///e:/undangan/template_engine/instruksi.md))**:
  - **1. Sampul & Sistem (Cover & Ambient):**
    - `block-cover-gate`: Cover Pembuka Fullscreen (`100vh`) dengan Monogram Inisial, Nama Pengantin, Kartu Nama Tamu (`{{guest_name}}`), dan Tombol Buka Undangan.
    - `block-audio-player`: Pemutar Musik Melayang (*Sticky Floating Music Player*) di pojok kanan bawah dengan ikon piringan vinyl berputar.
    - `block-bottom-nav`: Dock Navigasi Cepat Melayang di bawah layar dengan anchor link instan (`#sampul`, `#mempelai`, `#acara`, `#galeri`, `#amplop`).
    - `block-hero-header`: Hero Header Monogram Lingkaran, Judul, Tanggal, dan Foto Utama Pasangan.
  - **2. Konten Acara & Pasangan (Core Sections):**
    - `block-greeting-quote`: Salam Pembuka (*Bismillah* / *Om Swastyastu*), Kaligrafi, Kutipan Doa/Ayat Suci, dan Sumber Ayat.
    - `block-couple-profile`: Profil Mempelai Pria & Wanita berbingkai foto ornamen, gelar, orang tua, dan tombol tautan Instagram.
    - `block-event-schedule`: Rangkaian Acara (Akad/Upacara & Resepsi) lengkap dengan tombol *Google Maps* dan *Google Calendar*.
    - `block-countdown`: Hitung Mundur (Countdown Timer) 4 kotak waktu (Hari, Jam, Menit, Detik).
    - `block-live-streaming`: Banner Siaran Langsung (YouTube Live / Zoom) dengan tombol tonton virtual.
  - **3. Media & Cerita (Gallery & Story):**
    - `block-gallery-grid`: Galeri Foto Prewedding Grid responsif dengan border aksen dan hover preview.
    - `block-video-film`: Video Prewedding Cinematic Embed (YouTube / MP4 player 16:9).
    - `block-love-story`: Timeline vertikal kisah cinta (*Our Love Journey*) 3 fase (Awal Bertemu, Komitmen, Lamaran Menuju Pelaminan).
  - **4. Interaktif & Kado (Gift & RSVP):**
    - `block-digital-gift`: Amplop Digital Bank BCA & Mandiri dengan tombol interaktif **"📋 Salin Rekening"**.
    - `block-qris-code`: Barcode / QRIS Digital untuk donasi amplop atau check-in tamu undangan.
    - `block-rsvp-form`: Formulir Konfirmasi Kehadiran Tamu (Nama, Status Hadir/Ragu/Tidak, Jumlah Pax, dan Doa/Ucapan).
    - `block-closing-footer`: Bagian Penutup, Ucapan Terima Kasih Tulus, Nama Pasangan, dan Keluarga Besar.
  - **5. Dekorasi PNG & Bentuk:**
    - `deco-corner-ornament`: Ornamen Sudut Melayang (PNG/SVG) dengan preset posisi, rotasi, flip, dan z-index.
    - `shape-divider`, `shape-box`, `shape-circle`: Garis dan aksen bentuk geometris tema.
  - **6. Elemen Dasar Konten:**
    - `basic-heading`, `basic-text`, `basic-image`, `basic-button`.
- **Frontend Runtime Scripts & Interaktivitas ([resources/views/invitations/published.blade.php](file:///e:/undangan/resources/views/invitations/published.blade.php))**:
  - Skrip pemicu audio otomatis saat tombol "Buka Undangan" diklik serta toggle play/pause dengan animasi putaran piringan musik.
  - Skrip *copy-to-clipboard* nomor rekening bank dengan umpan balik visual instan ("✅ Tersalin!").
  - Skrip perhitungan *real-time* timer hitung mundur per detik.
  - Pengujian otomatis baru di `EditorTest` sehingga total **33 tests (182 assertions)** lulus 100%.

---

## [0.3.4] - 2026-11-28

### Added
- **Adaptasi Tema dari Katalog Ascarya Photo (`ascaryaphoto.com/tema/`)**:
  - Mengintegrasikan 4 varian tema premium unggulan yang diselaraskan 100% dengan Template Engine & Skema Builder Rules (`data-el-type`):
    - **Obsidian Midnight Gold (`obsidian-midnight-gold`)**: Terinspirasi dari Ascarya Tema 06. Nuansa hitam obsidian pekat (`#090a0f`), aksen emas berkilau (`#d1a442`), tipografi serif megah (`Playfair Display`), dan ornamen sudut emas mewah.
    - **Champagne Ivory & Botanical (`champagne-ivory-botanical`)**: Terinspirasi dari Ascarya Tema 03. Nuansa putih gading (`#fbf9f5`) dengan aksen champagne gold (`#b08e42`), daun botanical lembut, dan layout romantis bersih.
    - **Crimson Royal Velvet (`crimson-royal-velvet`)**: Terinspirasi dari Ascarya Tema 08. Nuansa merah marun kerajaan (`#2b030b`), aksen rose gold (`#ecdebd`), dan atmosfer agung.
    - **Earthy Terracotta & Sand (`earthy-terracotta-sand`)**: Terinspirasi dari Ascarya Tema 10 & 01. Nuansa hangat tanah liat terracotta (`#945237`), warm sand beige (`#f6f1ea`), dan aesthetic bohemian Bali alami.
  - Membangun [app/Services/TemplateCatalogService.php](file:///e:/undangan/app/Services/TemplateCatalogService.php) untuk memprogrammatic seluruh tema secara rapi dan modular.
- **Rute Demo Interaktif Publik (`/demo/{slug}`)**:
  - Akses preview instan untuk semua master template langsung dari browser.
  - Mendukung personalisasi dinamis nama tamu undangan melalui query parameter `?to=...`.
- **Katalog Etalase Tema di Halaman Depan ([welcome.blade.php](file:///e:/undangan/resources/views/welcome.blade.php))**:
  - Menampilkan grid kartu tema interaktif lengkap dengan kategori, thumbnail visual, tombol *Lihat Demo*, dan *Pesan via WhatsApp*.
- **Integrasi Filament Admin Template Table**:
  - Menambahkan tombol aksi *Lihat Demo* (ikon mata) di tabel template untuk membuka preview template di tab baru.
- **Pengujian Otomatis Komprehensif**:
  - Menambahkan uji integrasi untuk seluruh tema Ascarya, builder rules, atribut ornamen melayang, dan personalisasi tamu, mencapai **32 tests (160 assertions)** lulus 100%.

---

## [0.3.3] - 2026-11-27

### Added
- **Sistem Aturan Builder Berbasis Peran (`data-el-type`)** yang didokumentasikan di [docs/09-builder-rules.md](file:///e:/undangan/docs/09-builder-rules.md):
  - 8 peran elemen baku: `root`, `section`, `card`, `text`, `button`, `image`, `decoration`, dan `shape`.
  - **Aturan Proteksi Drop Zone Anti Acak-Adul:** Elemen daun (`text`, `button`, `image`, `decoration`, `shape`) diset `droppable: false` sehingga tidak bisa ditumpuki elemen lain secara tidak sengaja; `root` hanya menerima `section` dan tidak dapat dihapus.
  - **Kontekstual Inspector Per-Peran:**
    - Induk (`root`, `section`, `card` / wadah multi-div) **otomatis menyembunyikan kontrol Tipografi/Font** dan hanya menampilkan pengaturan Background, Jarak/Sudut, serta tombol cepat **✨ Tambah Dekorasi PNG**.
    - Kontrol Tipografi/Font hanya muncul pada elemen anak bertipe `text` dan `button`.
  - **Sistem Dekorasi PNG Melayang (`decoration`):**
    - Bisa ditambahkan dari Panel Kanan (Pilih/Upload PNG), Panel Galeri Kiri (tombol `✨Dekor`), atau Tab Tambah.
    - Dilengkapi kontrol posisi cepat **9-Titik**, slider geser **X/Y (%)**, **Ukuran Lebar (px)**, **Rotasi (-180° s/d 180°)**, **Flip Horizontal/Vertikal**, **Opacity**, dan **Urutan Lapisan (`z-index`: Belakang Teks vs Depan Teks)** tanpa menggeser layout teks.
  - **Sistem Bentuk (`shape`):** Kontrol khusus untuk garis pemisah (*divider*), kotak aksen, dan lingkaran dekoratif (warna, lebar, tinggi, radius, opacity).
- Sinkronisasi penuh seluruh elemen pada template [WeddingTemplateSeeder.php](file:///e:/undangan/database/seeders/WeddingTemplateSeeder.php) agar mengikuti skema `data-el-type`, lengkap dengan kontainer `position: relative; z-index: 10` serta contoh ornamen sudut melayang (`decoration`) dan garis emas (`shape`).

---

## [0.3.2] - 2026-11-27

### Changed
- **Overhaul Total Editor menjadi Custom 3-Column Figma Studio:**
  - **Panel Kiri (`270px`):** Tab `📂 Lapisan` (Layer Tree ala Figma dengan nama ramah untuk setiap bagian, kartu, judul, paragraf, tombol, dan foto), tab `🧩 Tambah` (katalog blok siap pakai), dan tab `🖼️ Galeri` (upload langsung & tombol 1-klik *Pakai* / *BG*).
  - **Tengah (Canvas):** Bar navigasi posisi (*Breadcrumbs*) di atas kanvas + preview responsif HP/Desktop tanpa UI bawaan GrapesJS yang membingungkan.
  - **Panel Kanan (`300px`):** Inspector kustom per-elemen (*Pengaturan Foto + 1-Step Upload, Tautan Tombol, Tipografi 8 font + slider ukuran, Latar Belakang + Overlay Gelap, Jarak/Sudut/Garis*).
  - Menghapus panel *Global Theme Customizer* agar pengeditan fokus sepenuhnya per-elemen secara presisi.
- Merombak template [WeddingTemplateSeeder.php](file:///e:/undangan/database/seeders/WeddingTemplateSeeder.php) tanpa CSS shorthand `background:` dan tanpa variabel tema global yang menghalangi color picker/font dropdown, dilengkapi atribut `data-gjs-custom-name` pada seluruh lapisan.
- Menghubungkan rute publik `/u/{slug}` dengan hasil simpanan editor (`published_html` & `published_css`) beserta personalisasi nama tamu `?to=...` melalui view [published.blade.php](file:///e:/undangan/resources/views/invitations/published.blade.php).

### Fixed
- Memperbaiki URL upload media di `InvitationMedia` dari `http://localhost/storage/...` menjadi *root-relative* `/storage/...` sehingga gambar tampil di semua host dan port (`127.0.0.1:8000`, dll.).
- Memperbaiki callback Asset Manager GrapesJS `v0.23.9` dari `onSelect` menjadi `select(asset)` agar pemilihan foto dari galeri langsung mengganti gambar/background di kanvas.
- Memperbaiki bug font, warna, dan background yang gagal berubah dengan membaca *computed style* dari iframe DOM (konversi `rgb()` → `#hex`) serta menghapus shorthand `background` sebelum menerapkan warna/gambar latar baru.
- Menghapus `<style>` inline duplikat di `editor.blade.php` dan script Tailwind CDN yang salah tempat di `canvas.styles`.
- Menambahkan pengujian otomatis baru sehingga total **27 tests (91 assertions)** lulus 100%.

---

## [0.3.1] - 2026-11-27

### Added
- **Figma-Style Layers Panel (Struktur Lapisan):** Tab `📂 Lapisan` di sidebar menampilkan pohon hirarki semua bagian, kartu, teks, dan foto dengan penamaan ramah awam. Memilih lapisan di daftar ini otomatis menyeleksi dan mengarahkan canvas ke elemen tersebut.
- **Figma-Style Breadcrumbs Bar:** Bar navigasi posisi aktif di atas canvas (`Posisi: Bagian > Kartu > Teks/Foto`) untuk memilih wadah/kartu induk secara presisi dengan satu klik tanpa salah klik teks.
- **Koneksi Gambar & Media Lengkap:**
  - Tombol aksi *"🖼️ Ganti Foto"* tersemat langsung di floating canvas toolbar, sidebar inspector, serta interaksi klik dua kali (*double click*) pada seluruh foto/gambar.
  - Integrasi penggantian background gambar pada kartu/bagian melalui galeri media.
  - Upload file gambar/audio langsung ke folder undangan via AJAX.

### Fixed
- Memperbaiki bug penggantian font dan background pada teks yang tidak berubah: Mengaktifkan `avoidInlineStyle: false` di GrapesJS dan menambahkan mutator *direct inline styles* (`updateSelectedFont`, `updateSelectedFontSize`, `updateSelectedColor`, `updateSelectedBgColor`, `updateSelectedTextAlign`, `toggleSelectedBold`) sehingga perubahan gaya langsung diterapkan ke elemen tanpa tertimpa oleh inline style sebelumnya.

### Added (Previous)
- Sinkronisasi arsitektur template undangan dengan visual editor berbasis **Design Tokens & CSS Theme Variables**:
  - Root container `#wedding-invitation` kini menggunakan variabel CSS (`--theme-bg`, `--theme-card-bg`, `--theme-card-border`, `--theme-accent`, `--theme-accent-light`, `--theme-text-primary`, `--theme-font-heading`, `--theme-font-body`, dll).
  - Seluruh bagian template dan 10 blok siap pakai otomatis mengikuti variabel tema aktif.
  - Widget **🎨 Tema Keseluruhan (1-Klik Jadi)** di sidebar editor:
    - 👑 *Royal Navy Gold* (Mewah Biru & Emas)
    - 🌸 *Romantic Rose Gold* (Romantis Velvet & Pink Rose)
    - 🌿 *Emerald Botanical* (Alam Hijau Botani & Sage)
    - 🤍 *Pure Ivory* (Tema Terang Putih Gading & Champagne)
    - 💜 *Majestic Lilac* (Modern Ungu Anggun)
  - Color Picker instan untuk *Warna Aksen / Tombol* dan *Warna Latar Belakang (BG)* yang memperbarui seluruh undangan secara *real-time*.
  - Pemilih *Font Pairing* instan (Mewah Kerajaan, Modern Bersih, Romantis Manis, Simpel Minimalis).
  - State tema global disimpan langsung ke model GrapesJS sehingga tersimpan permanen saat klik *Simpan Perubahan*.

### Changed
- Antarmuka (UI/UX) Visual Editor yang disederhanakan khusus untuk admin non-teknis / awam:
  - Sidebar disederhanakan menjadi 2 tab intuitif: `🧩 Tambah Bagian` dan `🎨 Atur Tampilan` (menghilangkan tab teknis seperti *Layer DOM* dan *HTML Traits*).
  - Penghapusan pengaturan CSS tingkat lanjut yang membingungkan (*Flexbox, display, complex margin/padding box, float, z-index*).
  - Style Manager ramah awam dengan bahasa Indonesia sehari-hari (*Model Huruf, Ukuran Huruf, Ketebalan, Warna Tulisan, Posisi Tulisan, Warna & Gambar Latar, Lengkungan Sudut, Jarak Ruang*).
  - Mode Tampilan otomatis fokus ke **📱 Layar HP (Mobile-First)** karena 95% undangan digital dibuka di smartphone, dengan opsi beralih ke **💻 Layar Komputer**.
  - Interaksi foto instan: **Klik dua kali pada foto langsung membuka galeri media** untuk memilih/mengunggah foto baru tanpa perlu menyentuh URL.
  - Banner panduan cepat (*Quick Tips Bar*) di bagian atas editor yang memandu cara mengetik langsung dan mengganti gambar.
  - Blok siap pakai khusus pernikahan dengan ikon visual menarik (*Sampul Pembuka, Profil Pengantin, Jadwal Acara, Hitung Mundur, Peta & Lokasi, Amplop Digital, Galeri Foto, Tulisan Bebas, Foto Satuan*).

### Changed
- Migrasi dependensi visual editor GrapesJS dari CDN eksternal (`unpkg.com`) menjadi self-hosted via NPM (`grapesjs`) dan dibundel secara lokal menggunakan Vite (`npm run build`).
- Bundle stylesheet khusus `resources/css/editor.css` dan modul interaksi JavaScript `resources/js/editor.js`.
- Template editor Blade di `/admin/editor/{invitation}` diperbarui menggunakan `@vite(['resources/css/editor.css', 'resources/js/editor.js'])`.
- Kecepatan muat visual editor meningkat signifikan dan berjalan sepenuhnya tanpa ketergantungan koneksi CDN pihak ketiga.

---

## [0.3.0] - 2026-11-27

### Added
- Integrasi visual editor GrapesJS untuk Admin di `/admin/editor/{invitation}`.
- Komponen blok siap pakai khusus undangan digital:
  - Cover Utama (Hero section dengan nama mempelai dan tombol interaktif 'Buka Undangan').
  - Profil Mempelai Pria & Wanita (Foto melingkar, data orang tua, dan styling elegan).
  - Rangkaian Acara (Kartu Akad Nikah & Resepsi dengan waktu, tempat, dan peta).
  - Countdown Timer interaktif menuju hari H.
  - Galeri Foto grid responsif.
  - Form RSVP & Buku Tamu/Doa Restu.
- Device Switcher Toolbar untuk penyesuaian tata letak responsif (Desktop, Tablet 768px, Mobile 375px).
- Asset Manager backend & frontend terintegrasi:
  - Upload file gambar (`jpg`, `jpeg`, `png`, `webp`) dan audio (`mp3`).
  - Penyimpanan file terisolasi per folder undangan (`invitations/{id}/`).
  - Penamaan file UUID acak yang aman dari path traversal.
  - Validasi ketat yang menolak file berbahaya (`.php`, executable).
- Sistem riwayat revisi dan snapshot versi (`invitation_versions`):
  - Tombol simpan draft via AJAX tanpa reload halaman.
  - Dropdown snapshot versi historis untuk inspeksi dan rollback desain.
- Tombol aksi "Buka Editor Desain" di tabel pesanan Filament (`OrderResource`).
- Rangkaian pengujian otomatis visual editor (`tests/Feature/EditorTest.php`) dengan 100% kelulusan (23 tests, 76 assertions).

---

## [0.2.0] - 2026-11-27

### Added
- Instalasi Filament Admin Panel v5/v3 terintegrasi di `/admin`.
- Migrasi dan model `Package` (Paket Layanan: harga, kuota foto, kuota revisi, fitur musik, RSVP, buku tamu).
- Migrasi dan model `Template` (Master Template Desain: kategori, thumbnail, demo URL, JSON design data).
- Migrasi dan model `Order` & `OrderMaterial` (Nomor pesanan otomatis, verifikasi manual pembayaran, data pengantin & acara).
- Migrasi dan model `Invitation` (Salinan kerja desain pesanan terisolasi).
- Enums `PaymentStatus` (`unpaid`, `paid`) dan `OrderStatus` (10 transisi state machine).
- Filament CRUD Resources:
  - `PackageResource`: Manajemen paket dan fitur katalog.
  - `TemplateResource`: Manajemen cetak biru master template.
  - `OrderResource`: Manajemen pesanan, tombol aksi verifikasi bayar manual, dan tombol kloning salinan kerja desain.
- Logika bisnis kloning `createWorkingCopyInvitation()`: Menggandakan data desain master ke salinan kerja pesanan tanpa pernah mengubah master template.
- Seeder komprehensif paket default (Bronze, Silver, Gold), master template (Modern, Javanese, Islamic), dan pesanan contoh.
- Rangkaian pengujian otomatis operasi admin (`tests/Feature/AdminOperationTest.php`) dengan 100% kelulusan (16 tests, 50 assertions).

---

## [0.1.0] - 2026-11-27

### Added
- Setup fondasi project menggunakan Laravel 12 pada PHP 8.2 & MariaDB (`undangan_db`).
- Migrasi tabel `users` dengan atribut kustom: `phone`, `role` (`admin`, `customer`), dan `must_change_password`.
- Model `User` dan Enum `UserRole` dengan helper authorization (`isAdmin()`, `isCustomer()`).
- Tiga middleware otorisasi:
  - `EnsureUserIsAdmin` (`admin`)
  - `EnsureUserIsCustomer` (`customer`)
  - `EnsurePasswordIsChanged` (`password.changed`)
- Sistem login dengan regenerasi sesi dan alur redirect berbasis role.
- Mekanisme proteksi dan alur wajib ganti password awal untuk akun pelanggan baru (`must_change_password`).
- Layout Blade responsif berbasis Tailwind CSS (`resources/views/layouts/base.blade.php`).
- Halaman Login (`/login`), Ganti Password (`/password/change`), Admin Dashboard (`/admin`), dan Customer Dashboard (`/customer`).
- Seeder akun default `admin@undangan.local` dan `pelanggan@undangan.local`.
- Rangkaian pengujian otomatis fitur autentikasi (`tests/Feature/AuthTest.php`) dengan 100% kelulusan (11 tests, 32 assertions).

---

## [0.0.1] - 2026-11-27

### Added
- Inisialisasi arsitektur proyek dan dokumentasi terstruktur di `docs/`.
- Panduan modul sistem, skema database, alur bisnis, infrastruktur, keamanan, dan testing.
- `docs/BUILD_TRACKER.md` untuk pelacakan pengerjaan micro-step per fase.
- Setup versioning dengan file `VERSION` (`v0.1.0-dev`).
- Repositori Git diinisialisasi beserta aturan `.gitignore`.

---

## Roadmap Versi Target

- `v0.1.0` — **Fase 1: Fondasi** (Laravel, Auth, Role, Database Migration dasar)
- `v0.2.0` — **Fase 2: Operasional Admin** (Filament Panel, Template master, Paket, Order)
- `v0.3.0` — **Fase 3: Editor & Template** (GrapesJS Canvas, Block Components, Versioning JSON)
- `v0.4.0` — **Fase 4: Preview & Publikasi** (Token preview privat, Revision workflow, Static publishing)
- `v0.5.0` — **Fase 5: Dashboard Pelanggan** (Blade/Livewire Guest list, Import Excel, Token generator)
- `v0.6.0` — **Fase 6: Undangan Publik** (Dynamic personal guest name, RSVP, Guestbook, Music)
- `v0.7.0` — **Fase 7: Lifecycle & Storage** (365 Days Expire Cron, Purge media, Cloudflare R2 optional)
- `v1.0.0` — **Fase 8: Production Release** (Security audit, E2E testing, LiteSpeed deployment config)
