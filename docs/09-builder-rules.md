# 09. Builder Rules & Element Schema (`data-el-type`)

Dokumen ini mendefinisikan **standar baku struktur elemen** untuk seluruh template undangan digital dan Visual Editor Studio agar perilaku *layering*, *drop zone*, dan panel kustomisasi selalu sinkron dan anti acak-adul.

---

## 1. Daftar Tipe Elemen (`data-el-type`)

Setiap elemen HTML di dalam template WAJIB memiliki atribut `data-el-type` dan `data-gjs-custom-name`:

| Tipe (`data-el-type`) | Kategori | Fungsi | Panel Pengaturan di Inspector Kanan | Boleh Menampung Anak (`droppable`)? |
| :--- | :--- | :--- | :--- | :--- |
| `root` | Induk Utama | Wadah utama halaman (`#wedding-invitation`) | Background halaman saja | Hanya `section` |
| `section` | Induk Bagian | Satu segmen penuh (Sampul, Ayat, Mempelai, Acara, Galeri, Amplop, Penutup) | **Background (Warna, Gambar BG, Overlay)**, **Tambah Dekorasi PNG**, **Padding & Garis Pemisah** *(Tanpa Tipografi)* | Ya (`card`, `text`, `image`, `button`, `shape`, `decoration`) |
| `card` | Induk Wadah | Kartu atau kontainer berisi beberapa elemen anak (Kartu Mempelai, Kartu Acara, Kartu Bank, Grid) | **Background (Warna, Gambar BG)**, **Tambah Dekorasi PNG**, **Padding, Sudut & Garis Tepi** *(Tanpa Tipografi)* | Ya (`text`, `image`, `button`, `shape`, `decoration`) |
| `text` | Elemen Konten | Elemen teks murni (`h1`–`h6`, `p`, `span`, `div` teks tanpa anak blok) | **Tipografi Lengkap** (Font, Ukuran, Ketebalan, Jarak Baris, Warna Teks, Rata, Italic) + Opsional Latar Badge & Padding kecil | Tidak (`droppable: false`) |
| `button` | Elemen Aksi | Tombol link (`<a>` Buka Undangan, Google Maps, Instagram, Calendar) | **URL Tujuan**, **Tipografi Tombol**, **Warna Tombol**, **Padding, Sudut & Garis** | Tidak (`droppable: false`) |
| `image` | Elemen Media | Foto utama (Foto Mempelai, Foto Prewedding, Banner) | **Ganti Foto (Galeri / Upload / URL)**, **Tinggi, Potongan (Cover/Contain), Bentuk (Bulat/Kotak), Sudut & Garis** *(Tanpa Tipografi)* | Tidak (`droppable: false`) |
| `decoration` | Elemen Dekorasi | Ornamen melayang PNG/SVG (`position: absolute`) seperti bunga sudut, daun, bingkai emas | **Ganti PNG (Galeri / Upload)**, **Preset Posisi 9-Titik**, **Posisi X/Y (%)**, **Ukuran (px)**, **Rotasi (°)**, **Flip X/Y**, **Opacity (%)**, **Urutan Lapisan (`z-index`: Belakang/Depan Teks)** *(Tanpa Tipografi)* | Tidak (`droppable: false`) |
| `shape` | Elemen Bentuk | Garis pemisah (*divider*), kotak aksen, lingkaran dekoratif | **Warna Bentuk**, **Lebar & Tinggi**, **Lengkungan Sudut**, **Opacity**, **Garis Tepi** *(Tanpa Tipografi)* | Tidak (`droppable: false`) |

---

## 2. Aturan Sinkronisasi Template

1. **Anti-Acak-Adul Layering (`z-index`):**
   - Setiap `section` WAJIB memiliki `position: relative; overflow: hidden;`.
   - Kontainer isi di dalam `section` (`data-el-type="card"` atau wadah konten utama) memiliki `position: relative; z-index: 10;`.
   - Elemen `decoration` (PNG/Ornamen) menggunakan `position: absolute;` dengan pilihan:
     - **Belakang Teks:** `z-index: 1` (di atas background section, di belakang konten & kartu).
     - **Depan Teks:** `z-index: 25` (melayang di atas konten).
2. **Isolasi Pengaturan Induk vs Anak:**
   - Induk (`root`, `section`, `card`) **TIDAK** menampilkan kontrol Tipografi (ganti font/ukuran teks) agar admin tidak bingung atau merusak hirarki font secara tidak sengaja.
   - Pengaturan font hanya muncul saat admin mengeklik elemen anak bertipe `text` atau `button`.
3. **Anti CSS Shorthand:**
   - Template dan blok dilarang menggunakan shorthand `background:` (wajib `background-color`, `background-image`, `background-size`, `background-position`, `background-repeat` secara eksplisit) agar penggantian warna maupun gambar latar selalu berjalan 100%.
