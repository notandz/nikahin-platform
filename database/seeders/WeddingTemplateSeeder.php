<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Template;
use App\Services\TemplateCatalogService;
use Illuminate\Database\Seeder;

class WeddingTemplateSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ornamen sudut bunga emas SVG dasar untuk template Modern Minimalist Chic
        $cornerOrnamentSvg = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200' fill='none'%3E%3Cpath d='M12 188V28C12 19.163 19.163 12 28 12H188' stroke='%23debc78' stroke-width='2.5' stroke-opacity='0.7'/%3E%3Cpath d='M24 160V36C24 29.373 29.373 24 36 24H160' stroke='%23debc78' stroke-width='1.2' stroke-opacity='0.45'/%3E%3Ccircle cx='28' cy='28' r='5' fill='%23debc78' fill-opacity='0.8'/%3E%3Cpath d='M48 24C58 40 72 44 84 44C72 48 58 58 48 76C44 58 34 48 24 44C36 44 44 38 48 24Z' fill='%23debc78' fill-opacity='0.35'/%3E%3C/svg%3E";

        $modernChicHtml = <<<HTML
<div id="wedding-invitation" data-el-type="root" data-gjs-custom-name="💌 Halaman Undangan" style="background-color: #060a17; color: #cbd5e1; font-family: 'Plus Jakarta Sans', sans-serif; width: 100%; overflow-x: hidden;">

    <!-- 1. SAMPUL PEMBUKA (COVER SECTION) -->
    <section data-el-type="section" data-gjs-custom-name="👰 Sampul Pembuka" data-bg-url="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80" data-overlay-opacity="0.75" class="cover-section" style="position: relative; overflow: hidden; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background-color: #060a17; background-image: linear-gradient(rgba(6, 10, 23, 0.75), rgba(6, 10, 23, 0.88)), url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; background-repeat: no-repeat; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px;">
        <!-- Dekorasi Sudut Kiri Atas (PNG/SVG Melayang) -->
        <img data-el-type="decoration" data-gjs-custom-name="✨ Ornamen Sudut Kiri Atas" data-pos-x="0" data-pos-y="0" data-rotate="0" data-flip-x="0" data-flip-y="0" src="{$cornerOrnamentSvg}" alt="Ornamen Sudut" style="position: absolute; left: 0%; top: 0%; width: 120px; height: auto; opacity: 0.75; z-index: 1; pointer-events: auto; transform: rotate(0deg) scaleX(1) scaleY(1);">
        <!-- Dekorasi Sudut Kanan Bawah -->
        <img data-el-type="decoration" data-gjs-custom-name="✨ Ornamen Sudut Kanan Bawah" data-pos-x="68" data-pos-y="82" data-rotate="180" data-flip-x="0" data-flip-y="0" src="{$cornerOrnamentSvg}" alt="Ornamen Sudut" style="position: absolute; left: 68%; top: 82%; width: 120px; height: auto; opacity: 0.75; z-index: 1; pointer-events: auto; transform: rotate(180deg) scaleX(1) scaleY(1);">

        <div data-el-type="card" data-gjs-custom-name="📦 Konten Sampul" style="position: relative; z-index: 10; display: flex; flex-direction: column; align-items: center; width: 100%; max-width: 420px; background-color: transparent;">
            <div data-el-type="text" data-gjs-custom-name="🔤 Monogram Inisial" style="width: 64px; height: 64px; border-radius: 9999px; border-width: 1px; border-style: solid; border-color: #debc78; background-color: rgba(6, 10, 23, 0.45); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: #debc78; font-family: 'Cinzel', serif; font-size: 18px; letter-spacing: 2px;">
                D &amp; A
            </div>
            <p data-el-type="text" data-gjs-custom-name="📝 Subjudul Sampul" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; color: #debc78; margin-top: 0px; margin-bottom: 10px;">
                The Wedding Celebration Of
            </p>
            <h1 data-el-type="text" data-gjs-custom-name="🔤 Nama Pengantin" style="font-family: 'Playfair Display', serif; font-size: 44px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 10px; line-height: 1.2;">
                Dimas &amp; Anisa
            </h1>
            <div data-el-type="shape" data-gjs-custom-name="🔷 Garis Aksen Emas" style="width: 80px; height: 2px; background-color: #debc78; border-radius: 9999px; opacity: 0.85; margin-top: 4px; margin-bottom: 14px;"></div>
            <p data-el-type="text" data-gjs-custom-name="📝 Tanggal & Kota" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: #cbd5e1; font-weight: 300; margin-top: 0px; margin-bottom: 28px;">
                Minggu, 15 Desember 2026 &bull; Surabaya, Jawa Timur
            </p>
            <div data-el-type="card" data-gjs-custom-name="🗂️ Kartu Nama Tamu" style="position: relative; background-color: rgba(11, 19, 41, 0.72); border-width: 1px; border-style: solid; border-color: #c59b43; border-radius: 16px; padding-top: 18px; padding-bottom: 18px; padding-left: 24px; padding-right: 24px; max-width: 360px; width: 100%; margin-bottom: 28px;">
                <p data-el-type="text" data-gjs-custom-name="📝 Label Kepada Yth" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: #94a3b8; margin-top: 0px; margin-bottom: 6px;">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                <div data-el-type="text" data-gjs-custom-name="🔤 Nama Tamu Undangan" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #e9d4a6;">Tamu Undangan Yang Berbahagia</div>
            </div>
            <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Buka Undangan" href="#mempelai" style="display: inline-flex; align-items: center; gap: 8px; padding-top: 14px; padding-bottom: 14px; padding-left: 36px; padding-right: 36px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; text-decoration: none;">
                💌 Buka Undangan
            </a>
        </div>
    </section>

    <!-- 2. AYAT SUCI AR-RUM 21 -->
    <section data-el-type="section" data-gjs-custom-name="📖 Bagian Ayat & Doa" style="position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center; border-bottom-width: 1px; border-bottom-style: solid; border-bottom-color: #2c2416;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Ayat" style="position: relative; z-index: 10; max-width: 640px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="🔤 Kaligrafi Bismillah" style="color: #debc78; font-size: 24px; font-family: 'Great Vibes', cursive; margin-top: 0px; margin-bottom: 12px;">~ Bismillahir Rahmanir Rahim ~</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Ayat" style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 16px;">Mahasuci Allah Yang Menciptakan Pasangan</h2>
            <p data-el-type="text" data-gjs-custom-name="📝 Isi Terjemahan Ayat" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; color: #cbd5e1; font-style: italic; line-height: 1.8; margin-top: 0px; margin-bottom: 16px;">
                &ldquo;Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.&rdquo;
            </p>
            <div data-el-type="shape" data-gjs-custom-name="🔷 Garis Pemisah Ayat" style="width: 60px; height: 2px; background-color: #c59b43; border-radius: 9999px; opacity: 0.7; margin-left: auto; margin-right: auto; margin-bottom: 14px;"></div>
            <p data-el-type="text" data-gjs-custom-name="📝 Sumber Surat" style="font-family: 'Cinzel', serif; font-size: 12px; font-weight: 600; color: #debc78; letter-spacing: 2px; margin-top: 0px; margin-bottom: 0px;">
                — QS. Ar-Rum : 21 —
            </p>
        </div>
    </section>

    <!-- 3. PROFIL MEMPELAI (BRIDE & GROOM) -->
    <section id="mempelai" data-el-type="section" data-gjs-custom-name="💑 Bagian Profil Mempelai" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Profil" style="position: relative; z-index: 10; max-width: 800px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Label Mempelai" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-top: 0px; margin-bottom: 8px;">Mempelai Yang Berbahagia</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Mempelai" style="font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 12px;">Dua Hati Menjadi Satu Janji</h2>
            <p data-el-type="text" data-gjs-custom-name="📝 Salam Pembuka" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; color: #94a3b8; max-width: 520px; margin-left: auto; margin-right: auto; margin-top: 0px; margin-bottom: 36px;">Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan kami:</p>

            <div data-el-type="card" data-gjs-custom-name="🗂️ Grid Kartu Mempelai" style="position: relative; display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; background-color: transparent;">
                <!-- Mempelai Pria -->
                <div data-el-type="card" data-gjs-custom-name="🤵 Kartu Mempelai Pria" style="position: relative; overflow: hidden; flex: 1; min-width: 260px; background-color: #0b1329; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 24px; padding-top: 32px; padding-bottom: 32px; padding-left: 20px; padding-right: 20px;">
                    <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Mempelai Pria" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80" alt="Dimas Prasetyo" style="width: 130px; height: 130px; border-radius: 9999px; object-fit: cover; margin-left: auto; margin-right: auto; margin-bottom: 16px; border-width: 3px; border-style: solid; border-color: #debc78; display: block;">
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Mempelai Pria" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 6px;">Dimas Prasetyo, S.T.</h3>
                    <p data-el-type="text" data-gjs-custom-name="📝 Gelar Pria" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; color: #debc78; font-weight: 600; margin-top: 0px; margin-bottom: 12px;">Mempelai Pria</p>
                    <p data-el-type="text" data-gjs-custom-name="📝 Orang Tua Pria" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; color: #cbd5e1; line-height: 1.6; margin-top: 0px; margin-bottom: 16px;">
                        Putra pertama dari pasangan<br>
                        Bpk. Ir. Bambang Soediro &amp; Ibu Hj. Sri Utami
                    </p>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Instagram Pria" href="https://instagram.com" style="display: inline-block; padding-top: 6px; padding-bottom: 6px; padding-left: 18px; padding-right: 18px; border-radius: 9999px; background-color: #16203d; border-width: 1px; border-style: solid; border-color: #c59b43; color: #debc78; font-size: 12px; text-decoration: none;">@dimas.prasetyo</a>
                </div>

                <!-- Mempelai Wanita -->
                <div data-el-type="card" data-gjs-custom-name="👰 Kartu Mempelai Wanita" style="position: relative; overflow: hidden; flex: 1; min-width: 260px; background-color: #0b1329; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 24px; padding-top: 32px; padding-bottom: 32px; padding-left: 20px; padding-right: 20px;">
                    <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Mempelai Wanita" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80" alt="Anisa Rahmawati" style="width: 130px; height: 130px; border-radius: 9999px; object-fit: cover; margin-left: auto; margin-right: auto; margin-bottom: 16px; border-width: 3px; border-style: solid; border-color: #debc78; display: block;">
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Mempelai Wanita" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 6px;">dr. Anisa Rahmawati</h3>
                    <p data-el-type="text" data-gjs-custom-name="📝 Gelar Wanita" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; color: #debc78; font-weight: 600; margin-top: 0px; margin-bottom: 12px;">Mempelai Wanita</p>
                    <p data-el-type="text" data-gjs-custom-name="📝 Orang Tua Wanita" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; color: #cbd5e1; line-height: 1.6; margin-top: 0px; margin-bottom: 16px;">
                        Putri kedua dari pasangan<br>
                        Bpk. Dr. H. Suryono, Sp.A &amp; Ibu Hj. Fatimah Zahra
                    </p>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Instagram Wanita" href="https://instagram.com" style="display: inline-block; padding-top: 6px; padding-bottom: 6px; padding-left: 18px; padding-right: 18px; border-radius: 9999px; background-color: #16203d; border-width: 1px; border-style: solid; border-color: #c59b43; color: #debc78; font-size: 12px; text-decoration: none;">@anisa.rahma</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SAVE THE DATE & COUNTDOWN -->
    <section data-el-type="section" data-gjs-custom-name="⏰ Bagian Save The Date" style="position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Save The Date" style="position: relative; z-index: 10; max-width: 520px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Label Hitung Mundur" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-top: 0px; margin-bottom: 8px;">Save The Date</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Hitung Mundur" style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 24px;">Menghitung Hari Bahagia</h2>

            <div data-el-type="card" data-gjs-custom-name="🗂️ Grid Kotak Waktu" style="position: relative; display: flex; justify-content: center; gap: 12px; margin-bottom: 24px; background-color: transparent;">
                <div data-el-type="card" data-gjs-custom-name="📦 Kotak Hari" style="background-color: #16203d; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 12px; padding: 14px; min-width: 70px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Angka Hari" style="font-family: 'Cinzel', serif; font-size: 24px; font-weight: 700; color: #debc78;">180</div>
                    <div data-el-type="text" data-gjs-custom-name="📝 Label Hari" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Hari</div>
                </div>
                <div data-el-type="card" data-gjs-custom-name="📦 Kotak Jam" style="background-color: #16203d; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 12px; padding: 14px; min-width: 70px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Angka Jam" style="font-family: 'Cinzel', serif; font-size: 24px; font-weight: 700; color: #debc78;">12</div>
                    <div data-el-type="text" data-gjs-custom-name="📝 Label Jam" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Jam</div>
                </div>
                <div data-el-type="card" data-gjs-custom-name="📦 Kotak Menit" style="background-color: #16203d; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 12px; padding: 14px; min-width: 70px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Angka Menit" style="font-family: 'Cinzel', serif; font-size: 24px; font-weight: 700; color: #debc78;">30</div>
                    <div data-el-type="text" data-gjs-custom-name="📝 Label Menit" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Menit</div>
                </div>
                <div data-el-type="card" data-gjs-custom-name="📦 Kotak Detik" style="background-color: #16203d; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 12px; padding: 14px; min-width: 70px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Angka Detik" style="font-family: 'Cinzel', serif; font-size: 24px; font-weight: 700; color: #debc78;">45</div>
                    <div data-el-type="text" data-gjs-custom-name="📝 Label Detik" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Detik</div>
                </div>
            </div>
            <a data-el-type="button" data-gjs-custom-name="🔘 Simpan Ke Kalender" href="#acara" style="display: inline-block; padding-top: 10px; padding-bottom: 10px; padding-left: 24px; padding-right: 24px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-size: 12px; font-weight: 700; text-decoration: none;">
                📅 Tambahkan ke Google Calendar
            </a>
        </div>
    </section>

    <!-- 5. RANGKAIAN ACARA (EVENT DETAILS) -->
    <section id="acara" data-el-type="section" data-gjs-custom-name="🗓️ Bagian Rangkaian Acara" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Rangkaian Acara" style="position: relative; z-index: 10; max-width: 800px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Label Acara" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-top: 0px; margin-bottom: 8px;">Agenda Bahagia</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Acara" style="font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 36px;">Rangkaian Acara Pernikahan</h2>

            <div data-el-type="card" data-gjs-custom-name="🗂️ Grid Kartu Acara" style="position: relative; display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; background-color: transparent;">
                <!-- Akad Nikah -->
                <div data-el-type="card" data-gjs-custom-name="💍 Kartu Akad Nikah" style="position: relative; overflow: hidden; flex: 1; min-width: 270px; background-color: #0b1329; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 20px; padding-top: 32px; padding-bottom: 32px; padding-left: 24px; padding-right: 24px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Ikon Akad" style="font-size: 32px; margin-bottom: 12px;">💍</div>
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Acara Akad" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 10px;">Akad Nikah</h3>
                    <p data-el-type="text" data-gjs-custom-name="📝 Waktu Akad" style="font-size: 13px; color: #debc78; font-weight: 600; margin-top: 0px; margin-bottom: 10px;">Minggu, 15 Desember 2026<br>08.00 - 10.00 WIB</p>
                    <p data-el-type="text" data-gjs-custom-name="📝 Lokasi Akad" style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin-top: 0px; margin-bottom: 20px;">
                        Masjid Nasional Al-Akbar Surabaya<br>Jl. Pagesangan, Jambangan, Surabaya
                    </p>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Maps Akad" href="https://maps.google.com" style="display: inline-block; padding-top: 8px; padding-bottom: 8px; padding-left: 20px; padding-right: 20px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-size: 12px; font-weight: 700; text-decoration: none;">📍 Google Maps</a>
                </div>

                <!-- Resepsi -->
                <div data-el-type="card" data-gjs-custom-name="🥂 Kartu Resepsi" style="position: relative; overflow: hidden; flex: 1; min-width: 270px; background-color: #0b1329; border-width: 1px; border-style: solid; border-color: #3d3118; border-radius: 20px; padding-top: 32px; padding-bottom: 32px; padding-left: 24px; padding-right: 24px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Ikon Resepsi" style="font-size: 32px; margin-bottom: 12px;">🥂</div>
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Acara Resepsi" style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 10px;">Resepsi Pernikahan</h3>
                    <p data-el-type="text" data-gjs-custom-name="📝 Waktu Resepsi" style="font-size: 13px; color: #debc78; font-weight: 600; margin-top: 0px; margin-bottom: 10px;">Minggu, 15 Desember 2026<br>11.30 - 15.00 WIB</p>
                    <p data-el-type="text" data-gjs-custom-name="📝 Lokasi Resepsi" style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin-top: 0px; margin-bottom: 20px;">
                        Grand Ballroom Hotel Majapahit Surabaya<br>Jl. Tunjungan No. 65, Surabaya
                    </p>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Maps Resepsi" href="https://maps.google.com" style="display: inline-block; padding-top: 8px; padding-bottom: 8px; padding-left: 20px; padding-right: 20px; border-radius: 9999px; background-color: #c59b43; color: #060a17; font-size: 12px; font-weight: 700; text-decoration: none;">📍 Google Maps</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. GALERI FOTO PREWEDDING -->
    <section data-el-type="section" data-gjs-custom-name="📷 Bagian Galeri Prewedding" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: #0b1329; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Galeri" style="position: relative; z-index: 10; max-width: 800px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Label Galeri" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-top: 0px; margin-bottom: 8px;">Koleksi Kenangan</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Galeri" style="font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 30px;">Momen Bahagia Kami</h2>

            <div data-el-type="card" data-gjs-custom-name="🗂️ Grid Foto Galeri" style="position: relative; display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; background-color: transparent;">
                <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 1" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80" alt="Prewedding 1" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border-width: 1px; border-style: solid; border-color: #3d3118;">
                <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 2" src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80" alt="Prewedding 2" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border-width: 1px; border-style: solid; border-color: #3d3118;">
                <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 3" src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=600&q=80" alt="Prewedding 3" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border-width: 1px; border-style: solid; border-color: #3d3118;">
                <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 4" src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?auto=format&fit=crop&w=600&q=80" alt="Prewedding 4" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border-width: 1px; border-style: solid; border-color: #3d3118;">
            </div>
        </div>
    </section>

    <!-- 7. AMPLOP DIGITAL & KADO KASIH -->
    <section data-el-type="section" data-gjs-custom-name="💳 Bagian Amplop Digital" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: #060a17; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Amplop Digital" style="position: relative; z-index: 10; max-width: 480px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Label Tanda Kasih" style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-top: 0px; margin-bottom: 8px;">Tanda Kasih</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Amplop Digital" style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 12px;">Amplop Digital</h2>
            <p data-el-type="text" data-gjs-custom-name="📝 Keterangan Amplop" style="font-size: 13px; color: #94a3b8; line-height: 1.6; margin-top: 0px; margin-bottom: 24px;">Doa restu Anda adalah hadiah terindah bagi kami. Bagi yang berkenan memberikan tanda kasih secara digital:</p>

            <!-- Kartu BCA -->
            <div data-el-type="card" data-gjs-custom-name="🏦 Kartu Bank BCA" style="position: relative; overflow: hidden; background-color: #0b1329; border-width: 1px; border-style: solid; border-color: #4f3e1d; border-radius: 20px; padding-top: 22px; padding-bottom: 22px; padding-left: 22px; padding-right: 22px; text-align: left; margin-bottom: 16px;">
                <div data-el-type="text" data-gjs-custom-name="🔤 Nama Bank BCA" style="font-size: 18px; font-weight: 800; color: #60a5fa; font-family: 'Plus Jakarta Sans', sans-serif; margin-bottom: 12px;">BANK BCA</div>
                <p data-el-type="text" data-gjs-custom-name="📝 Label Rekening BCA" style="font-size: 11px; color: #94a3b8; text-transform: uppercase; margin-top: 0px; margin-bottom: 4px;">Nomor Rekening:</p>
                <div data-el-type="text" data-gjs-custom-name="🔤 Nomor Rekening BCA" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 8px;">8290-1234-56</div>
                <p data-el-type="text" data-gjs-custom-name="📝 Pemilik Rekening BCA" style="font-size: 12px; color: #cbd5e1; margin-top: 0px; margin-bottom: 0px;">Atas Nama: Dimas Prasetyo</p>
            </div>

            <!-- Kartu Mandiri -->
            <div data-el-type="card" data-gjs-custom-name="🏦 Kartu Bank Mandiri" style="position: relative; overflow: hidden; background-color: #0b1329; border-width: 1px; border-style: solid; border-color: #4f3e1d; border-radius: 20px; padding-top: 22px; padding-bottom: 22px; padding-left: 22px; padding-right: 22px; text-align: left;">
                <div data-el-type="text" data-gjs-custom-name="🔤 Nama Bank Mandiri" style="font-size: 18px; font-weight: 800; color: #fbbf24; font-family: 'Plus Jakarta Sans', sans-serif; margin-bottom: 12px;">BANK MANDIRI</div>
                <p data-el-type="text" data-gjs-custom-name="📝 Label Rekening Mandiri" style="font-size: 11px; color: #94a3b8; text-transform: uppercase; margin-top: 0px; margin-bottom: 4px;">Nomor Rekening:</p>
                <div data-el-type="text" data-gjs-custom-name="🔤 Nomor Rekening Mandiri" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 8px;">1420-0987-6543</div>
                <p data-el-type="text" data-gjs-custom-name="📝 Pemilik Rekening Mandiri" style="font-size: 12px; color: #cbd5e1; margin-top: 0px; margin-bottom: 0px;">Atas Nama: Anisa Rahmawati</p>
            </div>
        </div>
    </section>

    <!-- 8. FOOTER / PENUTUP -->
    <footer data-el-type="section" data-gjs-custom-name="💌 Bagian Penutup" style="position: relative; overflow: hidden; padding-top: 50px; padding-bottom: 50px; padding-left: 20px; padding-right: 20px; background-color: #060a17; border-top-width: 1px; border-top-style: solid; border-top-color: #2c2416; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Penutup" style="position: relative; z-index: 10; max-width: 480px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Ucapan Terima Kasih" style="font-size: 13px; color: #94a3b8; line-height: 1.6; margin-top: 0px; margin-bottom: 16px;">
                Terima kasih atas segala doa restu dan kehadiran Bapak/Ibu/Saudara/i di hari bahagia kami.
            </p>
            <p data-el-type="text" data-gjs-custom-name="📝 Salam Penutup" style="font-family: 'Playfair Display', serif; font-size: 14px; font-style: italic; color: #debc78; margin-top: 0px; margin-bottom: 20px;">
                Wassalamu'alaikum Warahmatullahi Wabarakatuh
            </p>
            <div data-el-type="text" data-gjs-custom-name="🔤 Nama Pengantin Penutup" style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; margin-bottom: 8px;">
                Dimas &amp; Anisa
            </div>
            <p data-el-type="text" data-gjs-custom-name="📝 Nama Keluarga Besar" style="font-size: 11px; color: #64748b; margin-top: 0px; margin-bottom: 0px;">
                Keluarga Besar Bpk. Ir. Bambang Soediro &bull; Keluarga Besar Bpk. Dr. H. Suryono
            </p>
        </div>
    </footer>

</div>
HTML;

        // A. Perbarui template dasar: Modern Minimalist Chic
        $template = Template::where('slug', 'modern-minimalist-chic')->first();
        if ($template) {
            $template->update([
                'design_data' => $modernChicHtml,
            ]);
        }

        // B. Seed dan perbarui seluruh tema katalog yang diadaptasi dari Ascarya Photo
        $themes = TemplateCatalogService::getThemes();
        foreach ($themes as $slug => $themeConfig) {
            $compiledHtml = TemplateCatalogService::buildHtml($themeConfig);

            Template::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $themeConfig['name'],
                    'category' => $themeConfig['category'],
                    'thumbnail_url' => $themeConfig['thumbnail_url'],
                    'demo_url' => $themeConfig['demo_url'],
                    'design_data' => $compiledHtml,
                    'is_active' => true,
                ]
            );
        }

        // C. Perkaya template bawaan lain dengan HTML builder standar
        $javaneseTpl = Template::where('slug', 'royal-javanese-elegance')->first();
        if ($javaneseTpl && isset($themes['crimson-royal-velvet'])) {
            $javaneseTpl->update([
                'design_data' => TemplateCatalogService::buildHtml($themes['crimson-royal-velvet']),
            ]);
        }

        $islamicTpl = Template::where('slug', 'islamic-floral-grace')->first();
        if ($islamicTpl && isset($themes['champagne-ivory-botanical'])) {
            $islamicTpl->update([
                'design_data' => TemplateCatalogService::buildHtml($themes['champagne-ivory-botanical']),
            ]);
        }

        // D. Hubungkan ke Salinan Kerja pesanan ORD-202611-DEMO01
        $order = Order::where('order_number', 'ORD-202611-DEMO01')->first();
        if ($order) {
            if ($order->invitation) {
                $order->invitation->update([
                    'design_data' => $modernChicHtml,
                    'published_html' => $modernChicHtml,
                    'published_css' => '',
                ]);
            } else {
                $order->invitation()->create([
                    'customer_id' => $order->customer_id,
                    'slug' => 'dimas-anisa-demo',
                    'title' => 'Undangan Dimas & Anisa',
                    'design_data' => $modernChicHtml,
                    'published_html' => $modernChicHtml,
                    'published_css' => '',
                    'is_active' => true,
                ]);
            }
        }
    }
}
