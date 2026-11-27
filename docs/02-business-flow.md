# 02. Alur Bisnis & Siklus Status Pesanan

**Versi:** 1.0  
**Tanggal:** 27 November 2026  

---

## 1. Alur Bisnis End-to-End (20 Langkah)

Berikut adalah diagram urutan alur operasional dari kunjungan pertama hingga pembersihan data:

```mermaid
sequenceDiagram
    autonumber
    actor Pengunjung as Pengunjung / Pelanggan
    participant Web as Platform Web Publik
    actor Admin as Admin Platform
    participant Editor as GrapesJS Visual Editor
    participant Dash as Dashboard Pelanggan
    actor Tamu as Tamu Undangan

    Pengunjung->>Web: 1. Buka katalog template & demo
    Pengunjung->>Web: 2. Klik tombol "Pesan via WhatsApp"
    Web->>Admin: 3. Redirect ke WA Admin (bawa kode template & paket)
    Admin->>Pengunjung: 4. Berikan rincian harga & rekening pembayaran
    Pengunjung->>Admin: 5. Transfer pembayaran & kirim bukti
    Admin->>Admin: 6. Verifikasi pembayaran manual di admin panel
    Pengunjung->>Admin: 7. Kirim materi (foto, data mempelai, lagu, dll)
    Admin->>Editor: 8. Gandakan master template -> working copy undangan
    Admin->>Editor: 9. Kustomisasi desain & konten sesuai materi
    Admin->>Pengunjung: 10. Kirim link preview privat (bertoken khusus)
    Pengunjung->>Admin: 11. Review preview & sampaikan revisi jika ada
    Admin->>Editor: 12. Terapkan revisi hingga status 'Approved'
    Admin->>Web: 13. Publikasikan undangan (generate versi aktif)
    Admin->>Dash: 14. Buat / aktifkan akun pelanggan
    Admin->>Pengunjung: 15. Kirim akun dashboard & paksa ganti password
    Pengunjung->>Dash: 16. Input / impor daftar nama tamu
    Dash->>Dash: 17. Generate token & link unik personal otomatis
    Pengunjung->>Tamu: 18. Salin & bagikan link/pesan personal via WhatsApp
    Tamu->>Web: 19. Buka undangan personal, dengarkan musik, isi RSVP
    Note over Web,Admin: 20. Masa aktif 365 hari berakhir -> Expired -> Purge media
```

---

## 2. Alur Status Pesanan (State Machine)

Pesanan memiliki siklus hidup yang terdefinisi dengan jelas untuk memisahkan antara status pembayaran dan status pengerjaan desain.

```mermaid
stateDiagram-v2
    [*] --> pending_payment: Pesanan dibuat
    pending_payment --> paid: Admin verifikasi pembayaran
    paid --> awaiting_materials: Menunggu materi dari pelanggan
    awaiting_materials --> in_progress: Materi lengkap, admin mulai desain
    in_progress --> preview: Admin rilis token preview privat
    preview --> revision: Pelanggan meminta revisi
    revision --> preview: Revisi selesai, update preview
    preview --> approved: Pelanggan menyetujui hasil
    approved --> published: Undangan dipublikasikan (aktif 365 hari)
    published --> expired: Lewat 365 hari / tanggal kadaluarsa
    expired --> published: Admin perpanjang masa aktif
    expired --> purged: Lewat masa retensi (hapus media & konten)
    purged --> [*]
```

### Definisi Status Pesanan:

| Status | Kode Status | Keterangan & Aturan Bisnis |
| :--- | :--- | :--- |
| **Menunggu Pembayaran** | `pending_payment` | Pesanan baru tercatat, menunggu konfirmasi transfer dari pelanggan. |
| **Pembayaran Diterima** | `paid` | Pembayaran diverifikasi manual oleh admin. |
| **Menunggu Materi** | `awaiting_materials` | Admin menunggu kelengkapan foto, teks, jadwal acara, lagu, dan informasi detail. |
| **Sedang Dikerjakan** | `in_progress` | Admin membuat working copy dari master template dan mengedit di GrapesJS. |
| **Tahap Preview** | `preview` | Tautan preview privat bertoken aman dikirimkan ke pelanggan untuk dicek. |
| **Revisi** | `revision` | Pelanggan mengajukan perubahan teks/gambar/posisi. |
| **Disetujui** | `approved` | Pelanggan menyetujui preview secara tertulis/formal. |
| **Dipublikasikan** | `published` | Undangan live di URL publik. Dashboard pelanggan aktif. Masa hitung 365 hari dimulai. |
| **Kedaluwarsa** | `expired` | Masa aktif berakhir. Halaman publik menampilkan banner kadaluarsa. Akses admin/pelanggan masih read-only. |
| **Dibersihkan** | `purged` | File media (lokal/R2) dan konten desain dihapus permanen sesuai kebijakan retensi. Data log transaksi tetap diarsipkan. |

> [!CAUTION]
> **Pemisahan Validasi Finansial:**
> Perubahan status pesanan tidak boleh dijadikan bukti pembayaran tanpa adanya verifikasi manual dari admin terhadap mutasi rekening.

---

## 3. Siklus Hidup & Retensi Undangan

- **Masa Aktif Default:** 365 hari kalender sejak nilai timestamp `published_at` dicatat.
- **Ekstensi Masa Aktif:** Admin dapat memperpanjang masa tayang undangan dengan memperbarui kolom `expires_at`.
- **Scheduler Pengecekan:** Laravel Scheduler berjalan secara harian (via cron) untuk mendeteksi `now() >= expires_at` dan memindahkan status dari `published` ke `expired`.
- **Kebijakan Pembersihan (Purge Policy):**
  - Setelah lewat masa retensi pasca expired (misal: 30-90 hari setelah expired), job scheduler akan memicu proses purge.
  - Proses purge **HANYA** menghapus direktori penyimpanan aset spesifik undangan tersebut (`invitations/{id}/`).
  - Data historis pesanan (`orders`), nama pelanggan, dan riwayat transaksi keuangan **WAJIB** dipertahankan untuk kebutuhan pembukuan & audit.
