# Changelog

Semua perubahan penting pada proyek platform undangan digital ini didokumentasikan di file ini.
Format penulisan berpedoman pada [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) dan menganut [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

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
