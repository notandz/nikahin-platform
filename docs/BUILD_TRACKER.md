# Build Tracker & Milestone Progress

Dokumen ini melacak kemajuan pengerjaan proyek langkah demi langkah (*step-by-step*), status pengujian, dan penandaan versi Git (*git tags*).

---

## 📊 Ringkasan Status Keseluruhan

| Fase | Target Modul | Target Versi | Status | Git Tag |
| :---: | :--- | :---: | :---: | :--- |
| **0** | Arsitektur, Dokumentasi, & Setup Tracking | `v0.0.1` | **SELESAI** | `v0.0.1-init` |
| **1** | Fondasi, Laravel, Auth, & Multi-Role | `v0.1.0` | **SELESAI** | `v0.1.0-phase1-foundation` |
| **2** | Operasional Admin Filament & Manajemen Pesanan | `v0.2.0` | **SELESAI** | `v0.2.0-phase2-admin` |
| **3** | Visual Editor GrapesJS & Template Engine | `v0.3.0` | **SELESAI** | `v0.3.0-phase3-editor` |
| **4** | Preview Privat, Revisi, & Compiler Publikasi | `v0.4.0` | **BERIKUTNYA** | `v0.4.0-phase4-publish` |
| **5** | Dashboard Pelanggan & Distribusi Tamu | `v0.5.0` | Tertunda | `v0.5.0-phase5-customer` |
| **6** | Halaman Undangan Publik, RSVP, & Buku Tamu | `v0.6.0` | Tertunda | `v0.6.0-phase6-invitation` |
| **7** | Lifecycle 365 Hari, Scheduler, & Purging | `v0.7.0` | Tertunda | `v0.7.0-phase7-lifecycle` |
| **8** | Uji Keamanan, E2E Testing, & Kesiapan Produksi | `v1.0.0` | Tertunda | `v1.0.0-release` |

---

## 🛠️ Micro-Steps Breakdown & Checklist

### 🏁 Fase 0: Setup Repositori & Dokumentasi
- [x] **Step 0.1:** Pecah dokumen instruksi monolitik menjadi modul spesifik di `docs/`.
- [x] **Step 0.2:** Buat indeks navigasi terpusat di `Instruksi.md` dan `docs/README.md`.
- [x] **Step 0.3:** Inisialisasi Git, `.gitignore`, pelacak versi `VERSION`, dan `CHANGELOG.md`.
- [x] **Step 0.4:** Siapkan checklist micro-step di `docs/BUILD_TRACKER.md`.

---

### 🧱 Fase 1: Fondasi Sistem & Otentikasi
*Target: Aplikasi Laravel terpasang, koneksi database stabil, model User dengan role (`admin`, `customer`), dan sistem login siap.*

- [x] **Step 1.1:** Setup project Laravel 12 dengan konfigurasi `.env` (MySQL database `undangan_db`).
- [x] **Step 1.2:** Implementasi migrasi tabel `users` (tambah kolom `phone`, `role`, `must_change_password`).
- [x] **Step 1.3:** Implementasi Model `User`, Enum Role, dan middleware pemisah hak akses (`AdminMiddleware`, `CustomerMiddleware`).
- [x] **Step 1.4:** Setup sistem autentikasi dasar & alur redirect berdasarkan role setelah login.
- [x] **Step 1.5:** Implementasi fitur wajib ganti password awal bagi user pelanggan (`must_change_password`).
- [x] **Step 1.6:** Uji Unit & Feature Auth (Test login admin, test login pelanggan, test isolasi akses).
- [x] **Checkpoint Fase 1:** Update `VERSION` ke `0.1.0`, catat di `CHANGELOG.md`, commit & buat git tag `v0.1.0-phase1-foundation`.

---

### 🏢 Fase 2: Operasional Admin (Filament Panel)
*Target: Panel admin Filament siap untuk mengelola paket, master template, pesanan, dan verifikasi pembayaran.*

- [x] **Step 2.1:** Instalasi & konfigurasi Filament v3 Admin Panel.
- [x] **Step 2.2:** Migrasi & Model untuk `packages` dan `templates`.
- [x] **Step 2.3:** CRUD Resource Filament untuk Paket Layanan (`PackageResource`).
- [x] **Step 2.4:** CRUD Resource Filament untuk Master Template (`TemplateResource`).
- [x] **Step 2.5:** Migrasi & Model untuk `orders` dan `order_materials`.
- [x] **Step 2.6:** Resource Filament untuk Pesanan (`OrderResource`) dengan state machine status pesanan dan verifikasi pembayaran manual.
- [x] **Step 2.7:** Fitur pembuatan salinan kerja (`invitations`) otomatis saat pesanan dibuat tanpa memodifikasi master template.
- [x] **Step 2.8:** Uji Feature Operasional Admin & isolasi salinan kerja.
- [x] **Checkpoint Fase 2:** Update `VERSION` ke `0.2.0`, catat di `CHANGELOG.md`, commit & tag `v0.2.0-phase2-admin`.

---

### 🎨 Fase 3: Visual Editor (GrapesJS) & Komponen Template
*Target: Admin dapat mendesain salinan kerja undangan menggunakan GrapesJS canvas secara visual.*

- [x] **Step 3.1:** Setup canvas GrapesJS di area khusus admin.
- [x] **Step 3.2:** Integrasi komponen blok undangan (Cover, Mempelai, Acara, Peta, Countdown, Galeri, Audio, Form RSVP).
- [x] **Step 3.3:** Asset Manager untuk upload foto/musik lokal ke folder storage undangan terkait.
- [x] **Step 3.4:** Penyimpanan draft dan riwayat versi (`invitation_versions`) berbasis JSON.
- [x] **Step 3.5:** Responsive preview toggle (Desktop, Tablet, Mobile) di dalam editor.
- [x] **Checkpoint Fase 3:** Update `VERSION` ke `0.3.0`, catat di `CHANGELOG.md`, commit & tag `v0.3.0-phase3-editor`.

---

### 🔍 Fase 4: Preview Privat, Revisi, & Compiler Publikasi
*Target: Sistem pengiriman preview aman ke pelanggan dan generator rendering statis saat diterbitkan.*

- [ ] **Step 4.1:** Migrasi & logika tabel `preview_tokens` (token 64 karakter acak, expiration, revoke).
- [ ] **Step 4.2:** Endpoint preview privat (`/preview/{token}`) yang hanya dapat dibuka jika token valid.
- [ ] **Step 4.3:** Fitur pencatatan revisi dan approval pelanggan di admin panel.
- [ ] **Step 4.4:** Pipeline compiler rendering statis (HTML/CSS) dengan metode *atomic swap*.
- [ ] **Step 4.5:** Pembuatan akun otomatis bagi pelanggan saat undangan berstatus `published`.
- [ ] **Checkpoint Fase 4:** Update `VERSION` ke `0.4.0`, catat di `CHANGELOG.md`, commit & tag `v0.4.0-phase4-publish`.

---

### 👥 Fase 5: Dashboard Pelanggan & Distribusi Tamu
*Target: Pelanggan dapat login, mengelola daftar tamu, import file massal, dan menyalin link WhatsApp.*

- [ ] **Step 5.1:** Dashboard pelanggan menggunakan Blade + Livewire (tanpa menu editor desain).
- [ ] **Step 5.2:** Migrasi & Model tabel `guests`.
- [ ] **Step 5.3:** CRUD Tamu (tambah, edit, hapus, cari, pagination).
- [ ] **Step 5.4:** Fitur Impor massal daftar tamu via file Excel (.xlsx) / CSV.
- [ ] **Step 5.5:** Generator token unik tamu otomatis (`slug_token`) dan pembuat link personal (`/u/{slug}?g={token}`).
- [ ] **Step 5.6:** Fitur salin link dan generator pesan WhatsApp siap kirim.
- [ ] **Checkpoint Fase 5:** Update `VERSION` ke `0.5.0`, catat di `CHANGELOG.md`, commit & tag `v0.5.0-phase5-customer`.

---

### 💌 Fase 6: Halaman Undangan Publik & Interaksi
*Target: Tamu dapat membuka undangan personal, memutar lagu, mengisi RSVP, dan menulis ucapan.*

- [ ] **Step 6.1:** Halaman publik undangan (`/u/{slug}`) dengan resolusi token tamu (`?g=token`).
- [ ] **Step 6.2:** Pemutar musik latar (HTML5 Audio / SoundCloud Embed).
- [ ] **Step 6.3:** Migrasi, Model, dan Form interaktif RSVP (`rsvps`) dengan anti-spam rate limiter.
- [ ] **Step 6.4:** Migrasi, Model, dan Buku Tamu (`guestbooks`) dengan sanitasi XSS ketat.
- [ ] **Checkpoint Fase 6:** Update `VERSION` ke `0.6.0`, catat di `CHANGELOG.md`, commit & tag `v0.6.0-phase6-invitation`.

---

### ⏳ Fase 7: Lifecycle 365 Hari, Scheduler, & Storage Purging
*Target: Otomasi masa aktif 365 hari, banner expired, dan job pembersihan file media.*

- [ ] **Step 7.1:** Laravel Scheduler harian untuk mengecek `expires_at` dan mengubah status ke `expired`.
- [ ] **Step 7.2:** Halaman/banner pemberitahuan ketika undangan kedaluwarsa.
- [ ] **Step 7.3:** Fitur perpanjangan masa aktif oleh Admin di Filament.
- [ ] **Step 7.4:** Job retensi & purging pembersihan file media (lokal & opsional Cloudflare R2).
- [ ] **Checkpoint Fase 7:** Update `VERSION` ke `0.7.0`, catat di `CHANGELOG.md`, commit & tag `v0.7.0-phase7-lifecycle`.

---

### 🛡️ Fase 8: Audit Keamanan, E2E Test, & Kesiapan Produksi
*Target: Semua checklist pengujian minimum lolos dan konfigurasi LiteSpeed cPanel siap digunakan.*

- [ ] **Step 8.1:** Security review (Policy isolation, Rate limits, CSRF, XSS filter, Upload sanitization).
- [ ] **Step 8.2:** Eksekusi 18 item Checklist Pengujian Minimum di `docs/06-security-and-testing.md`.
- [ ] **Step 8.3:** Konfigurasi LiteSpeed (`.htaccess`), optimasi cache aset, dan cron deployment guide.
- [ ] **Final Checkpoint:** Update `VERSION` ke `1.0.0`, rilis tag Git `v1.0.0-release`.

---

## 📌 Standar Penulisan Pesan Commit Git

Setiap step yang selesai di-commit dengan format *Conventional Commits*:
- `feat(phase-<N>): <pesan fitur>` (contoh: `feat(phase-1): setup user migration and roles`)
- `fix(phase-<N>): <pesan perbaikan>` (contoh: `fix(phase-1): resolve user role policy scope`)
- `test(phase-<N>): <pesan testing>` (contoh: `test(phase-1): add user authentication pest tests`)
- `docs: <pesan dokumentasi>` (contoh: `docs: update build tracker for step 1.2`)
