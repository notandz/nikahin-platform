# Changelog

Semua perubahan penting pada proyek platform undangan digital ini didokumentasikan di file ini.
Format penulisan berpedoman pada [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) dan menganut [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased] - In Planning / Initial Setup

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
