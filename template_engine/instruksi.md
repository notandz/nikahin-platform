# Blueprint & Spesifikasi Teknis: Web Builder Templating Engine (GrapesJS Edition)

Dokumen ini berisi spesifikasi arsitektur, katalog komponen/elemen (*building blocks*), dan panduan implementasi teknis menggunakan **GrapesJS** untuk membangun platform *web builder* undangan digital mainstream (mencakup gaya modern minimalis, mewah/elegan, hingga adat lokal seperti Bali/Nusantara).

---

## 1. Arsitektur Dasar di Ekosistem GrapesJS

Untuk membangun pengalaman *drag-and-drop* yang mulus di GrapesJS tanpa membingungkan pengguna saat mengedit, sistem harus dibagi menjadi 4 lapisan utama:

1. **Global Theme Tokens (CSS Variables):** Mengatur variabel warna dan font global (`--primary-color`, `--secondary-color`, `--font-heading`, `--font-body`, `--bg-texture`) di level `:root` atau *wrapper* utama agar penggantian tema warna berjalan instan di semua komponen.
2. **Blocks (`editor.BlockManager`):** Kumpulan *preset* section siap pakai (misal: *Cover Gate*, *Profil Mempelai*, *Jadwal Acara*) yang dapat ditarik (*drag-and-drop*) ke kanvas.
3. **Custom Component Types (`editor.DomComponents`):** Komponen pintar yang memiliki logika JavaScript bawaan (seperti *Countdown*, *Audio Player*, *Copy Rekening*, dan *RSVP*) yang tetap berfungsi baik saat di-preview maupun setelah dipublikasikan.
4. **Traits (`traits` pada Component):** Panel pengaturan cepat di sidebar kanan GrapesJS agar pengguna bisa mengubah data spesifik (misal: tanggal acara, nomor rekening, URL lagu, atau animasi *scroll*) tanpa menyentuh kode HTML/CSS.

---

## 2. Katalog Elemen & Komponen Wajib (Building Blocks)

Berikut adalah daftar elemen yang harus disediakan sebagai **Blocks** dan **Custom Components** di dalam GrapesJS untuk mengakomodasi seluruh kebutuhan tema undangan mainstream:

### A. Sistem & Kontrol Latar (System & Ambient Elements)
1. **Cover / Opening Gate (Sampul Depan):**
   * *Tipe:* Full-screen overlay (`100dvh`) yang mengunci *scroll* halaman utama sebelum tombol "Buka Undangan" diklik.
   * *Sub-elemen:* Background (Gambar/Video), Judul Acara (*The Wedding of* / *Pawiwahan*), Nama Pasangan, Placeholder Nama Tamu (`{{guest_name}}`), dan Tombol Aksi (*Open Invitation* + trigger *autoplay* musik).
2. **Floating Audio Player (Custom Component):**
   * Tombol melayang (*sticky*) dengan ikon piringan berputar untuk *play/pause* musik latar.
   * *Trait:* Input URL MP3 / Pilih dari pustaka musik.
3. **Floating Navigation Dock (Bottom Bar):**
   * Navigasi cepat melayang di bagian bawah layar (ikon menuju: Mempelai, Acara, Galeri, RSVP, Kado) menggunakan *anchor link* (`#mempelai`, `#acara`, dll.).
4. **Ambient Particle Overlay:**
   * Efek visual opsional di atas layar (kelopak bunga jatuh, kunang-kunang, atau kilau cahaya emas).

### B. Elemen Konten Utama (Core Event Sections)
1. **Hero / Header Section:**
   * Foto utama pasangan (mendukung rasio *full-bleed*, *arch/oval frame*, atau *polaroid*), tanggal acara utama, dan kutipan singkat.
2. **Religious / Cultural Greeting (Salam Pembuka & Kutipan Suci):**
   * Blok teks khusus untuk salam pembuka (*Om Swastiastu*, *Assalamu'alaikum*, *Salam Sejahtera*) beserta ayat kitab suci/kutipan filosofis pernikahan.
3. **Couple / Host Profile (Profil Mempelai / Tuan Rumah):**
   * *Preset Layout:* Tersedia varian 2 orang (Pernikahan), 1 orang (Ulang Tahun/Metatah/Potong Gigi), atau grup (Acara Keluarga).
   * *Sub-elemen:* Foto profil (dengan bingkai ornamen), Nama Lengkap + Gelar, Urutan anak ke-berapa, Nama kedua orang tua, Alamat asal, dan tombol tautan Instagram.
4. **Event Details & Schedule (Rangkaian Acara):**
   * *Repeatable Card:* Bisa diduplikasi untuk memuat lebih dari satu sesi (Upacara Adat/Akad/Pemberkatan & Resepsi).
   * *Sub-elemen:* Nama Sesi, Tanggal, Rentang Waktu (WITA/WIB/WIT), Nama Lokasi, Alamat Lengkap, Tombol *Save to Calendar* (Google Calendar), dan Tombol *Google Maps*.
5. **Countdown Timer (Custom Component):**
   * Komponen hitung mundur *real-time* (Hari, Jam, Menit, Detik).
   * *Trait:* Input `datetime-local` untuk target waktu acara.

### C. Elemen Media & Cerita (Visual & Storytelling Elements)
1. **Photo Gallery (Masonry / Grid / Slider):**
   * Kumpulan elemen gambar yang dilengkapi atribut `data-lightbox` agar foto dapat diperbesar (*zoom/swipe*) saat diklik oleh tamu.
2. **Video Embed / Prewedding Film:**
   * Komponen video responsif (YouTube/Vimeo/MP4).
3. **Love Story / Timeline:**
   * Tata letak kronologis vertikal berisi Tahun/Tanggal, Judul Momen, Deskripsi singkat, dan Foto pendukung.

### D. Elemen Interaktif & Utilitas Tamu (Interactive Components)
1. **RSVP & Wishes Form (Custom Component):**
   * Formulir konfirmasi kehadiran (*Hadir*, *Ragu*, *Tidak Hadir*), jumlah tamu (*Pax*), serta kolom ucapan & doa yang terhubung ke API/Database.
2. **Digital Gift / Amplop Digital (Custom Component):**
   * Kartu rekening bank & *E-Wallet* (BCA, Mandiri, BRI, GoPay, DANA) dengan tombol **"Salin Nomor Rekening"** (*one-click copy to clipboard*).
   * *Traits:* Dropdown pilih Bank, Input Nomor Rekening, Input Nama Pemilik Rekening.
3. **QR Code Check-in (Dynamic Widget):**
   * Menampilkan QR Code unik per tamu berdasarkan parameter URL (`?to=...`) untuk buku tamu digital.
4. **Live Streaming Banner:**
   * Kartu informasi dan tombol tautan langsung menuju YouTube Live / Instagram Live / Zoom.

### E. Elemen Dekoratif & Tata Letak (Ornamental Primitives)
1. **Ornament / Sticker Image:** Gambar dekoratif bebas (ukiran Bali, bunga cat air, garis emas) yang diatur posisinya (*absolute/relative*), rotasi, dan opasitasnya.
2. **Shape / Section Divider:** Pemisah antar-section berbentuk gelombang (*wave*), lengkungan (*arch*), sobekan kertas (*torn paper*), atau ukiran SVG.
3. **Scroll Animation Trait (Global Trait):** Menambahkan pengaturan dropdown `data-aos` (*fade-up*, *zoom-in*, *fade-left*, *fade-right*) pada setiap komponen di GrapesJS.

---

## 3. Contoh Implementasi Kode GrapesJS (Plugin Architecture)

Berikut adalah contoh pola kode registrasi **Custom Component**, **Traits**, dan **Blocks** di GrapesJS yang dapat dijadikan acuan pengembangan:

```javascript
// Plugin Kustom Undangan Digital untuk GrapesJS
const weddingBuilderPlugin = (editor) => {
  const domc = editor.DomComponents;
  const bm = editor.BlockManager;

  // 1. GLOBAL TRAIT: Menambahkan opsi animasi scroll (AOS) ke semua komponen
  const defaultType = domc.getType('default');
  const defaultModel = defaultType.model;
  domc.addType('default', {
    model: defaultModel.extend({
      defaults: {
        ...defaultModel.prototype.defaults,
        traits: [
          ...defaultModel.prototype.defaults.traits,
          {
            type: 'select',
            label: 'Animasi Scroll',
            name: 'data-aos',
            options: [
              { id: '', name: 'Tanpa Animasi' },
              { id: 'fade-up', name: 'Fade Up' },
              { id: 'fade-down', name: 'Fade Down' },
              { id: 'zoom-in', name: 'Zoom In' },
              { id: 'flip-left', name: 'Flip Left' },
            ],
          },
        ],
      },
    }),
  });

  // 2. CUSTOM COMPONENT: Countdown Timer
  domc.addType('countdown-timer', {
    isComponent: (el) => el.classList && el.classList.contains('wd-countdown'),
    model: {
      defaults: {
        tagName: 'div',
        classes: ['wd-countdown'],
        attributes: { 'data-target-date': '2026-12-20T10:00' },
        traits: [
          {
            type: 'text',
            label: 'Target Waktu (YYYY-MM-DDTHH:mm)',
            name: 'data-target-date',
            changeProp: 1,
          },
        ],
        script: function () {
          const targetStr = this.getAttribute('data-target-date');
          const targetDate = new Date(targetStr).getTime();
          const el = this;

          const updateTimer = () => {
            const now = new Date().getTime();
            const distance = targetDate - now;
            if (distance < 0) {
              el.innerHTML = '<div class="wd-cd-done">Acara Telah Dimulai</div>';
              return;
            }
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            el.innerHTML = `
              <div class="cd-box"><span>${days}</span><small>Hari</small></div>
              <div class="cd-box"><span>${hours}</span><small>Jam</small></div>
              <div class="cd-box"><span>${minutes}</span><small>Menit</small></div>
              <div class="cd-box"><span>${seconds}</span><small>Detik</small></div>
            `;
          };
          updateTimer();
          setInterval(updateTimer, 1000);
        },
      },
    },
  });

  // 3. CUSTOM COMPONENT: Amplop Digital (Copy Rekening)
  domc.addType('digital-gift-card', {
    isComponent: (el) => el.classList && el.classList.contains('wd-gift-card'),
    model: {
      defaults: {
        tagName: 'div',
        classes: ['wd-gift-card'],
        attributes: {
          'data-bank': 'BCA',
          'data-norek': '1234567890',
          'data-atasnama': 'Nama Mempelai',
        },
        traits: [
          {
            type: 'select',
            label: 'Bank / E-Wallet',
            name: 'data-bank',
            options: [
              { id: 'BCA', name: 'Bank BCA' },
              { id: 'MANDIRI', name: 'Bank Mandiri' },
              { id: 'BRI', name: 'Bank BRI' },
              { id: 'DANA', name: 'DANA' },
              { id: 'GOPAY', name: 'GoPay' },
            ],
          },
          { type: 'text', label: 'Nomor Rekening', name: 'data-norek' },
          { type: 'text', label: 'Atas Nama', name: 'data-atasnama' },
        ],
        script: function () {
          const bank = this.getAttribute('data-bank');
          const norek = this.getAttribute('data-norek');
          const an = this.getAttribute('data-atasnama');

          this.innerHTML = `
            <div class="gift-bank">${bank}</div>
            <div class="gift-norek">${norek}</div>
            <div class="gift-an">a.n. ${an}</div>
            <button type="button" class="gift-copy-btn">Salin Rekening</button>
          `;

          const btn = this.querySelector('.gift-copy-btn');
          btn.addEventListener('click', () => {
            navigator.clipboard.writeText(norek);
            const originalText = btn.innerText;
            btn.innerText = 'Tersalin!';
            setTimeout(() => (btn.innerText = originalText), 2000);
          });
        },
      },
    },
  });

  // 4. BLOCK MANAGER: Mendaftarkan Blok Drag & Drop ke Sidebar
  bm.add('block-cover-gate', {
    label: 'Cover Undangan',
    category: '1. Pembuka & Hero',
    content: `
      <section class="wd-cover-gate" style="min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 24px; background-size: cover; background-position: center;">
        <p class="wd-subtitle">The Wedding of</p>
        <h1 class="wd-title">Bagus &amp; Santi</h1>
        <div class="wd-guest-box" style="margin: 24px 0; padding: 12px 24px; border: 1px solid currentColor; border-radius: 8px;">
          <small>Kepada Yth. Bapak/Ibu/Saudara/i:</small>
          <div class="wd-guest-name" style="font-weight: bold; font-size: 1.1rem; margin-top: 4px;">{{guest_name}}</div>
        </div>
        <button type="button" class="wd-open-btn" style="padding: 12px 28px; border-radius: 99px; cursor: pointer;">Buka Undangan</button>
      </section>
    `,
  });

  bm.add('block-countdown', {
    label: 'Hitung Mundur',
    category: '2. Acara & Waktu',
    content: { type: 'countdown-timer' },
  });

  bm.add('block-digital-gift', {
    label: 'Amplop Digital',
    category: '3. Interaktif & Kado',
    content: { type: 'digital-gift-card' },
  });
};
```

---

## 4. Konfigurasi Wajib Builder & Frontend Runtime

Agar hasil desain dari GrapesJS berjalan sempurna saat dibuka oleh tamu undangan, terapkan aturan teknis berikut:

1. **Mobile-First Canvas di GrapesJS (`deviceManager`):**
   * Set *default device* ke ukuran mobile (`390px` atau `414px`) saat editor pertama kali dimuat, karena mayoritas undangan digital dibuka melalui layar smartphone.
   * Pada halaman publik (*frontend*), bungkus hasil render HTML/CSS dari GrapesJS di dalam *container* `max-width: 480px; margin: 0 auto;` saat diakses dari layar desktop.
2. **Penyimpanan Dua Format (Project JSON + Compiled HTML/CSS):**
   * Simpan `editor.getProjectData()` ke database untuk keperluan **edit ulang** di dalam GrapesJS.
   * Simpan `editor.getHtml()` dan `editor.getCss()` (serta `editor.getJs()`) untuk **halaman publik tamu** agar loading halaman sangat cepat tanpa perlu memuat library editor GrapesJS.
3. **Runtime Parameter & Cover Gate Script (Halaman Publik):**
   * Pada *template* HTML publik yang membungkus hasil export GrapesJS, sertakan skrip ringan untuk:
     * Membaca parameter URL `?to=Nama+Tamu` (dengan sanitasi teks) dan mengganti string `{{guest_name}}` di DOM.
     * Mengunci `overflow: hidden` pada `<body>` selama `.wd-cover-gate` masih aktif, lalu membuka kunci scroll, menyembunyikan cover, memicu `audio.play()`, dan menjalankan `AOS.init()` saat `.wd-open-btn` diklik.
4. **Asset Manager untuk Ornamen & Foto:**
   * Integrasikan `assetManager` GrapesJS dengan *cloud storage* (S3 / Cloudinary / R2) dan sediakan tab khusus **"Pustaka Ornamen"** (berisi aset PNG/SVG transparan seperti ukiran Bali, bingkai foto, dan bunga) agar pengguna tinggal klik untuk memasang dekorasi.