# Instruksi Proyek: Platform Undangan Digital (Admin-Managed)

**Versi:** 1.0 (Modularized)  
**Tanggal:** 27 November 2026

Dokumen ini telah dipecah menjadi modul-modul terpisah di dalam direktori `docs/` agar lebih terstruktur, mudah diakses per konteks pengerjaan, dan lebih scalable saat proyek berkembang.

---

## 📚 Direktori Dokumentasi Proyek (`docs/`)

| File | Topik Utama | Kapan AI/Developer Harus Membaca File Ini? |
| :--- | :--- | :--- |
| **[01. Gambaran Produk](file:///e:/undangan/docs/01-product-overview.md)** | Ringkasan, Tujuan, & Hak Akses Aktor | Saat butuh gambaran value proposition, batas hak akses pengunjung, admin, pelanggan, dan tamu. |
| **[02. Alur Bisnis & Status](file:///e:/undangan/docs/02-business-flow.md)** | Alur 20 Langkah & State Machine Pesanan | Saat merancang alur transaksi, transisi status pesanan (`pending_payment` s/d `purged`), dan lifecycle. |
| **[03. Modul Sistem](file:///e:/undangan/docs/03-system-modules.md)** | Rincian Fitur Seluruh Komponen | Saat mengimplementasikan Website Publik, Filament Admin, GrapesJS Editor, Dashboard Pelanggan, atau RSVP. |
| **[04. Arsitektur & Hosting](file:///e:/undangan/docs/04-architecture-and-infrastructure.md)** | Stack Teknologi, LiteSpeed, & R2 | Saat setup environment, konfigurasi LiteSpeed cPanel, optimasi queue/cron, dan integrasi Cloudflare R2. |
| **[05. Skema Database](file:///e:/undangan/docs/05-database-schema.md)** | Tabel, Kolom, Relasi, & Indexing | Saat membuat file migrasi database (`database/migrations`), model Eloquent, relasi, dan multi-tenant scoping. |
| **[06. Keamanan & Pengujian](file:///e:/undangan/docs/06-security-and-testing.md)** | Standar Proteksi & 18 Checklist QA | Saat menerapkan otorisasi Laravel Policies, enkripsi token, proteksi XSS, sanitasi upload, dan QA release. |
| **[07. Roadmap & Pengiriman](file:///e:/undangan/docs/07-roadmap-and-delivery.md)** | 8 Fase Pengerjaan & Definition of Done | Saat merencanakan urutan pengerjaan fitur per fase, evaluasi kesiapan rilis (DoD), dan cek keputusan terbuka. |
| **[08. Panduan AI Agent](file:///e:/undangan/docs/08-agent-guidelines.md)** | 20 Aturan Mutlak & Format Laporan | Wajib dibaca oleh AI Coding Agent sebelum menulis kode dan saat menyusun laporan progres pekerjaan. |
| **[📊 Build Tracker](file:///e:/undangan/docs/BUILD_TRACKER.md)** | Progress Pengerjaan Step-by-Step & Tag Git | Tracking micro-steps dari Fase 0 sampai Fase 8, status pengujian, dan riwayat tag versi Git. |

---

## ⚡ Prinsip Kunci Proyek

1. **Admin-Managed:** Pelanggan **TIDAK** memiliki akses ke editor visual desain; pelanggan murni mengelola daftar tamu dan membagikan link personal via WhatsApp.
2. **Isolasi Master Template:** Undangan pelanggan dibuat dari kloning master template; perubahan pada undangan pelanggan tidak boleh mengubah master template.
3. **Masa Aktif 365 Hari:** Undangan otomatis beralih ke status `expired` setelah 365 hari sejak dipublikasikan, dengan pembersihan berkala media pada masa retensi.
4. **Performa Shared Hosting:** Arsitektur dioptimalkan untuk server LiteSpeed cPanel (modular monolith, static rendering, asinkronisasi RSVP, dan cron-based batching).
