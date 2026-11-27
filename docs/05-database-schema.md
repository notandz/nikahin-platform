# 05. Desain Skema Database & Relasi

**Versi:** 1.0  
**Tanggal:** 27 November 2026  

---

## 1. Diagram Relasi Entitas (ERD)

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "dibuat untuk"
    USERS ||--o{ AUDIT_LOGS : "mencatat aktivitas"
    PACKAGES ||--o{ ORDERS : "dipilih dalam"
    TEMPLATES ||--o{ ORDERS : "referensi master"
    ORDERS ||--|| ORDER_MATERIALS : "memiliki materi"
    ORDERS ||--|| INVITATIONS : "menghasilkan"
    INVITATIONS ||--o{ INVITATION_VERSIONS : "memiliki riwayat"
    INVITATIONS ||--o{ INVITATION_MEDIA : "memiliki aset"
    INVITATIONS ||--o{ GUESTS : "memiliki daftar"
    INVITATIONS ||--o{ RSVPS : "menerima konfirmasi"
    INVITATIONS ||--o{ GUESTBOOKS : "menerima ucapan"
    INVITATIONS ||--o{ PREVIEW_TOKENS : "memiliki link tinjauan"
```

---

## 2. Struktur Tabel Lengkap

### 2.1 `users`
Menyimpan akun admin dan pelanggan.
- `id` (BIGINT, PK, Auto Increment)
- `name` (VARCHAR 255)
- `email` (VARCHAR 255, Unique)
- `phone` (VARCHAR 50, Nullable) - untuk kontak WhatsApp
- `password` (VARCHAR 255) - hashed bcrypt / argon2id
- `role` (ENUM: `'admin'`, `'customer'`) - default `'customer'`
- `must_change_password` (BOOLEAN) - default `true` untuk pelanggan baru
- `remember_token` (VARCHAR 100, Nullable)
- `created_at`, `updated_at` (TIMESTAMP)

### 2.2 `packages`
Daftar paket layanan yang ditawarkan ke pengunjung.
- `id` (BIGINT, PK)
- `name` (VARCHAR 100) - contoh: 'Bronze', 'Silver', 'Gold'
- `slug` (VARCHAR 100, Unique)
- `price` (DECIMAL 12,2)
- `max_photos` (INT) - batas upload foto
- `max_revisions` (INT) - kuota revisi yang diizinkan
- `has_music` (BOOLEAN) - fitur musik latar
- `has_rsvp` (BOOLEAN) - fitur form kehadiran
- `has_guestbook` (BOOLEAN) - fitur buku ucapan
- `is_active` (BOOLEAN) - status tayang di paket katalog
- `created_at`, `updated_at` (TIMESTAMP)

### 2.3 `templates`
Master template desain yang menjadi cetak biru undangan.
- `id` (BIGINT, PK)
- `name` (VARCHAR 150)
- `slug` (VARCHAR 150, Unique)
- `category` (VARCHAR 100) - misal: Modern, Adat Jawa, Islami, Minimalis
- `thumbnail_url` (VARCHAR 500)
- `demo_url` (VARCHAR 500, Nullable)
- `design_data` (LONGTEXT / JSON) - struktur block & style GrapesJS default
- `is_active` (BOOLEAN) - tampil/sembunyi di etalase
- `created_at`, `updated_at` (TIMESTAMP)

### 2.4 `orders`
Transaksi pemesanan undangan.
- `id` (BIGINT, PK)
- `order_number` (VARCHAR 50, Unique) - contoh: `ORD-202611-0001`
- `customer_id` (BIGINT, FK -> `users.id`, Nullable saat awal order)
- `template_id` (BIGINT, FK -> `templates.id`)
- `package_id` (BIGINT, FK -> `packages.id`)
- `customer_name` (VARCHAR 255)
- `customer_whatsapp` (VARCHAR 50)
- `total_amount` (DECIMAL 12,2)
- `payment_status` (ENUM: `'unpaid'`, `'paid'`) - default `'unpaid'`
- `payment_verified_at` (TIMESTAMP, Nullable)
- `payment_verified_by` (BIGINT, FK -> `users.id`, Nullable)
- `order_status` (ENUM: `'pending_payment'`, `'paid'`, `'awaiting_materials'`, `'in_progress'`, `'preview'`, `'revision'`, `'approved'`, `'published'`, `'expired'`, `'purged'`)
- `notes` (TEXT, Nullable)
- `created_at`, `updated_at` (TIMESTAMP)

### 2.5 `order_materials`
Catatan kelengkapan data & materi dari klien.
- `id` (BIGINT, PK)
- `order_id` (BIGINT, FK -> `orders.id`, On Delete Cascade)
- `event_type` (VARCHAR 50) - 'wedding', 'khitan', 'birthday', dll
- `bride_name` (VARCHAR 255, Nullable)
- `groom_name` (VARCHAR 255, Nullable)
- `event_dates` (JSON, Nullable) - jadwal akad, resepsi, dll
- `locations` (JSON, Nullable) - alamat & link Google Maps
- `custom_text` (TEXT, Nullable) - ayat/kutipan suci/cerita cinta
- `music_preference` (VARCHAR 255, Nullable)
- `is_complete` (BOOLEAN) - default `false`
- `created_at`, `updated_at` (TIMESTAMP)

### 2.6 `invitations`
Salinan kerja dan entitas undangan final milik klien.
- `id` (BIGINT, PK)
- `order_id` (BIGINT, FK -> `orders.id`, Unique)
- `customer_id` (BIGINT, FK -> `users.id`)
- `slug` (VARCHAR 150, Unique) - contoh: `u/romeo-dan-juliet`
- `title` (VARCHAR 255)
- `design_data` (LONGTEXT / JSON) - data GrapesJS aktif milik pesanan ini
- `published_html` (LONGTEXT, Nullable) - hasil compile render statis
- `published_css` (LONGTEXT, Nullable)
- `published_at` (TIMESTAMP, Nullable)
- `expires_at` (TIMESTAMP, Nullable) - default: `published_at` + 365 hari
- `is_active` (BOOLEAN) - default `true`
- `created_at`, `updated_at` (TIMESTAMP)

### 2.7 `invitation_versions`
Riwayat versi desain untuk backup dan rollback saat revisi.
- `id` (BIGINT, PK)
- `invitation_id` (BIGINT, FK -> `invitations.id`, On Delete Cascade)
- `version_number` (INT)
- `design_data` (LONGTEXT / JSON)
- `created_by` (BIGINT, FK -> `users.id`)
- `change_summary` (VARCHAR 255, Nullable)
- `created_at` (TIMESTAMP)

### 2.8 `invitation_media`
Metadata file gambar/audio yang diunggah ke undangan.
- `id` (BIGINT, PK)
- `invitation_id` (BIGINT, FK -> `invitations.id`, On Delete Cascade)
- `file_type` (ENUM: `'image'`, `'audio'`, `'video'`)
- `original_name` (VARCHAR 255)
- `storage_disk` (VARCHAR 50) - `'public'` atau `'r2'`
- `file_path` (VARCHAR 500)
- `file_size_bytes` (BIGINT)
- `mime_type` (VARCHAR 100)
- `created_at` (TIMESTAMP)

### 2.9 `guests`
Daftar tamu undangan yang dikelola pelanggan di dashboard-nya.
- `id` (BIGINT, PK)
- `invitation_id` (BIGINT, FK -> `invitations.id`, On Delete Cascade)
- `name` (VARCHAR 255)
- `slug_token` (VARCHAR 64, Index) - token acak untuk URL parameter `?g=TOKEN`
- `phone_number` (VARCHAR 50, Nullable)
- `category` (VARCHAR 50, Nullable) - contoh: 'Keluarga', 'Sahabat', 'VIP'
- `is_delivered` (BOOLEAN) - penanda apakah pesan WA sudah dikirim
- `created_at`, `updated_at` (TIMESTAMP)

### 2.10 `rsvps`
Data konfirmasi kehadiran dari tamu.
- `id` (BIGINT, PK)
- `invitation_id` (BIGINT, FK -> `invitations.id`, On Delete Cascade)
- `guest_id` (BIGINT, FK -> `guests.id`, Nullable)
- `guest_name` (VARCHAR 255)
- `attendance_status` (ENUM: `'attending'`, `'not_attending'`, `'tentative'`)
- `pax_count` (INT) - default 1
- `ip_address` (VARCHAR 45, Nullable)
- `created_at` (TIMESTAMP)

### 2.11 `guestbooks`
Ucapan, doa, dan pesan dari tamu di undangan.
- `id` (BIGINT, PK)
- `invitation_id` (BIGINT, FK -> `invitations.id`, On Delete Cascade)
- `guest_id` (BIGINT, FK -> `guests.id`, Nullable)
- `name` (VARCHAR 255)
- `message` (TEXT)
- `is_approved` (BOOLEAN) - default `true` (dapat disembunyikan jika spam)
- `ip_address` (VARCHAR 45, Nullable)
- `created_at` (TIMESTAMP)

### 2.12 `preview_tokens`
Akses preview privat sebelum undangan resmi diterbitkan.
- `id` (BIGINT, PK)
- `invitation_id` (BIGINT, FK -> `invitations.id`, On Delete Cascade)
- `token` (VARCHAR 64, Unique)
- `expires_at` (TIMESTAMP)
- `is_revoked` (BOOLEAN) - default `false`
- `created_at` (TIMESTAMP)

### 2.13 `audit_logs` & `settings`
- `audit_logs`: Mencatat aktivitas sensitif admin (`user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `ip_address`).
- `settings`: Konfigurasi global sistem berbentuk *key-value store*.

---

## 3. Aturan Query & Indexing

1. **Multi-Tenant Scope Pelanggan:**
   Setiap query di area dashboard pelanggan **WAJIB** menerapkan global scope atau filter ketat:
   ```php
   Guest::where('invitation_id', Auth::user()->invitation->id)->...
   ```
2. **Pencarian Cepat Tamu:**
   Kolom `slug_token` pada tabel `guests` diindeks (`INDEX(slug_token, invitation_id)`) agar query resolusi nama tamu saat membuka undangan berlangsung di bawah 5 milidetik.
