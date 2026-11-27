# Dokumentasi Proyek Platform Undangan Digital (Admin-Managed)

Selamat datang di dokumentasi proyek platform layanan undangan digital model **admin-managed**. Dokumentasi ini dipecah menjadi modul-modul terpisah agar terstruktur, mudah dirujuk, dan dapat dikembangkan secara berkelanjutan (scalable).

---

## 🗺️ Peta Navigasi Dokumentasi

| Dokumen | Topik Pembahasan | Deskripsi Singkat |
| :--- | :--- | :--- |
| **[01. Gambaran Produk](file:///e:/undangan/docs/01-product-overview.md)** | Ringkasan, Tujuan, & Aktor | Model bisnis admin-managed, value proposition, dan matriks hak akses aktor. |
| **[02. Alur Bisnis & Status](file:///e:/undangan/docs/02-business-flow.md)** | Alur Operasional & Siklus Pesanan | 20 langkah proses dari landing page hingga purge data, serta finite state machine pesanan. |
| **[03. Modul Sistem](file:///e:/undangan/docs/03-system-modules.md)** | Rincian Fitur Per Komponen | Website publik, Admin Filament, Template & GrapesJS Editor, Customer Dashboard, RSVP, & Token. |
| **[04. Arsitektur & Infrastruktur](file:///e:/undangan/docs/04-architecture-and-infrastructure.md)** | Stack Teknologi & Hosting | Laravel, Filament, Livewire, LiteSpeed, CloudLinux process limits, & estimasi Cloudflare R2. |
| **[05. Skema Database](file:///e:/undangan/docs/05-database-schema.md)** | Struktur Data & Relasi | Desain tabel, relasi foreign key, indexing, enkripsi, dan aturan multi-tenant scope. |
| **[06. Keamanan & Pengujian](file:///e:/undangan/docs/06-security-and-testing.md)** | Proteksi & Checklist QA | Kebijakan proteksi (XSS, auth, token, file upload) dan 18 checklist pengujian minimum. |
| **[07. Roadmap & Pengiriman](file:///e:/undangan/docs/07-roadmap-and-delivery.md)** | Fase Pengembangan & DoD | Fase 1 s/d Fase 8, Definition of Done, serta daftar keputusan yang belum final. |
| **[08. Panduan AI Agent](file:///e:/undangan/docs/08-agent-guidelines.md)** | Standar & Konvensi Kerja Agent | 20 aturan mutlak bagi AI Coding Agent dan format laporan pekerjaan standar. |
| **[09. Builder Rules & Schema](file:///e:/undangan/docs/09-builder-rules.md)** | Standar Elemen Editor & Template | Aturan tipe elemen (`section`, `card`, `text`, `image`, `decoration`, `shape`) & sinkronisasi studio editor. |
| **[📊 Build Tracker](file:///e:/undangan/docs/BUILD_TRACKER.md)** | Pelacak Milestone Step-by-Step | Progress micro-steps dari Fase 0 hingga 8, status pengujian, dan penandaan versi (Git tags). |

---

## 💡 Konsep Utama Platform

1. **Admin-Managed Workflow**:
   - Pengunjung memilih template di katalog dan memesan via WhatsApp.
   - Admin mendesain, mengedit, dan menerbitkan undangan menggunakan editor visual (GrapesJS).
   - Pelanggan **TIDAK** memiliki akses ke visual editor desain; dashboard pelanggan murni untuk manajemen daftar nama tamu dan pembuatan link personal unik.
2. **Isolasi Master Template**:
   - Master template digandakan menjadi working copy untuk setiap pesanan. Modifikasi pada undangan pelanggan tidak akan pernah menyentuh master template.
3. **Masa Aktif & Retensi**:
   - Setiap undangan aktif selama 365 hari sejak tanggal publikasi.
   - Lifecycle otomatis menangani status expired dan pembersihan media/data (purge).
