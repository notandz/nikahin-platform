# 08. Panduan Khusus AI Coding Agent

**Versi:** 1.0  
**Tanggal:** 27 November 2026  

---

## 1. 20 Peraturan Mutlak AI Coding Agent

Saat mengerjakan kode di proyek ini, AI Agent **WAJIB** mematuhi 20 aturan berikut:

1. **Baca Dokumentasi Terlebih Dahulu:** Selalu tinjau dokumen arsitektur dan skema di direktori `docs/` sebelum memulai modifikasi kode.
2. **Periksa Status Kode Eksisting:** Selalu verifikasi kondisi file dan migration yang ada di repository sebelum berasumsi fitur sudah atau belum tersedia.
3. **Verifikasi via Test:** Jangan mengasumsikan kode berjalan; buktikan dengan menjalankan automated test (Pest/PHPUnit/Playwright).
4. **Fokus Satu Fase/Modul per Turn:** Kerjakan pekerjaan secara terisolasi berdasarkan fase pada roadmap; jangan melompat antar fitur yang belum saatnya dibangun.
5. **Hindari Mega-Changes:** Dilarang membangun keseluruhan aplikasi dalam satu prompt atau satu commit raksasa; pecah menjadi langkah kecil yang mudah ditinjau.
6. **Rencanakan Perubahan:** Sebelum menulis kode, jelaskan rencana file yang akan dibuat/diubah, perubahan migration database, dan logika bisnis yang diterapkan.
7. **Konsistensi Arsitektur & Penamaan:** Ikuti standar penamaan Laravel (PSR-12, CamelCase untuk class, snake_case untuk tabel/kolom database, kebab-case untuk route).
8. **Maksimalkan Fitur Bawaan Framework:** Gunakan fungsi bawaan Laravel/Filament (Policies, Casts, Observers, Form Requests) sebelum membuat abstraksi kustom sendiri.
9. **Kendalikan Dependensi:** Dilarang menambah package Composer atau NPM tanpa alasan dan pertimbangan yang kuat.
10. **Proteksi Mutlak Master Template:** Logika bisnis dilarang keras mengizinkan edit langsung pada master template saat menangani pesanan pelanggan.
11. **Otorisasi Ketat di Backend:** Wajib menerapkan Laravel Policies / Gates di tingkat controller/Livewire; menyembunyikan tombol UI tidak dianggap aman.
12. **Isolasi Total Editor:** Pelanggan dilarang keras diberikan rute, view, atau akses ke GrapesJS visual editor.
13. **Larangan Menyimpan Secret:** Jangan pernah menyimpan API key, password database, atau token ke dalam repository source code; gunakan `.env`.
14. **Kejujuran Pengujian:** Dilarang mengklaim pengujian berhasil jika perintah test belum benar-benar dijalankan di terminal.
15. **Laporkan Hasil Test:** Jalankan unit/feature test relevan dan sertakan output terminalnya dalam laporan.
16. **Perbarui Dokumentasi:** Jika ada perubahan skema database atau arsitektur baru, perbarui file terkait di dalam direktori `docs/`.
17. **Konfirmasi Ketidakjelasan:** Jika menemukan spesifikasi yang ambigu atau bertentangan, ajukan pertanyaan kepada pengguna sebelum mengambil keputusan krusial.
18. **Patuhi Stack Inti:** Jangan mengganti teknologi utama (Laravel, Filament, Livewire, GrapesJS, MySQL) tanpa persetujuan tertulis dari pengguna.
19. **Fokus Keamanan & Stabilitas:** Prioritaskan keamanan aplikasi, efisiensi memori, dan kompatibilitas dengan server hosting LiteSpeed.
20. **Perubahan Atomik & Rollback Friendly:** Setiap perubahan kode harus terstruktur rapi sehingga mudah ditinjau dan mudah di-rollback jika terjadi kendala.

---

## 2. Format Standar Laporan Pekerjaan Agent

Setiap kali menyelesaikan suatu tugas atau fase, berikan laporan terstruktur dengan format berikut:

```markdown
### 📋 Laporan Progres Pekerjaan

- **Tujuan Pengerjaan:**
  (Jelaskan modul atau tiket fitur yang diselesaikan)

- **File yang Dibuat / Diubah:**
  - `app/...`
  - `database/migrations/...`
  - `resources/views/...`

- **Perubahan Database & Migration:**
  (Tabel baru, penambahan kolom, foreign key, atau index)

- **Fitur yang Berhasil Diselesaikan:**
  - Item 1
  - Item 2

- **Pengujian & Hasil:**
  (Perintah test yang dijalankan beserta status passing/failing)

- **Catatan Risiko / Hal yang Belum Selesai:**
  (Edge cases, dependensi tertunda, atau keputusan terbuka)

- **Panduan Menjalankan & Verifikasi Manual:**
  (Langkah-langkah yang dapat diikuti pengguna untuk menguji langsung di browser)

- **Rekomendasi Langkah Berikutnya:**
  (Tugas logis selanjutnya sesuai roadmap)
```
