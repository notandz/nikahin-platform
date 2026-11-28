<?php

namespace App\Services;

class TemplateCatalogService
{
    /**
     * Mengembalikan daftar definisi tema lengkap yang disesuaikan dari katalog Ascarya Photo
     * dan diintegrasikan dengan Template Engine & Builder Rules (data-el-type).
     */
    public static function getThemes(): array
    {
        return [
            // 1. TEMA 06 ASCARYA: OBSIDIAN MIDNIGHT GOLD (DARK LUXURY)
            'obsidian-midnight-gold' => [
                'name' => 'Obsidian Midnight Gold (Luxury Dark)',
                'slug' => 'obsidian-midnight-gold',
                'category' => 'Luxury',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80',
                'demo_url' => '/demo/obsidian-midnight-gold',
                'description' => 'Tema dark luxury premium terinspirasi dari Ascarya Tema 06. Mengusung warna hitam pekat elegan dengan aksen emas berkilau dan tipografi megah.',
                'palette' => [
                    'root_bg' => '#090a0f',
                    'section_alt_bg' => '#10121a',
                    'card_bg' => 'rgba(16, 18, 26, 0.85)',
                    'card_border' => '#3a2e14',
                    'accent_color' => '#d1a442',
                    'accent_secondary' => '#f3d686',
                    'text_primary' => '#ffffff',
                    'text_secondary' => '#cbd5e1',
                    'text_muted' => '#94a3b8',
                    'button_bg' => '#d1a442',
                    'button_text' => '#090a0f',
                    'button_border' => '#f3d686',
                    'font_heading' => "'Playfair Display', serif",
                    'font_body' => "'Plus Jakarta Sans', sans-serif",
                    'font_script' => "'Great Vibes', cursive",
                ],
                'ornament_svg' => "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200' fill='none'%3E%3Cpath d='M10 190V30C10 18.954 18.954 10 30 10H190' stroke='%23d1a442' stroke-width='2.5' stroke-opacity='0.8'/%3E%3Cpath d='M25 160V40C25 31.716 31.716 25 40 25H160' stroke='%23d1a442' stroke-width='1.2' stroke-opacity='0.5'/%3E%3Ccircle cx='30' cy='30' r='5' fill='%23d1a442' fill-opacity='0.9'/%3E%3Cpath d='M48 25C60 42 75 46 88 46C75 50 60 62 48 80C44 62 33 50 22 46C34 46 44 39 48 25Z' fill='%23d1a442' fill-opacity='0.45'/%3E%3C/svg%3E",
                'cover_bg_image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80',
                'quote' => [
                    'bismillah' => '~ Om Swastyastu / Bismillah ~',
                    'title' => 'Cinta Kasih Yang Abadi',
                    'body' => 'Ya Tuhan Yang Maha Pengasih, karuniailah pasangan ini cinta kasih yang tulus dan ketentraman lahir batin dalam membina ikatan suci berumah tangga.',
                    'source' => '— Doa Restu & Peneguhan Suci —',
                ],
                'couple' => [
                    'groom_name' => 'Bagus Surya Darma, S.T.',
                    'groom_role' => 'Mempelai Pria',
                    'groom_parents' => 'Putra pertama dari Bpk. Ir. I Ketut Darmawan & Ibu Ni Made Suhartini',
                    'groom_ig' => '@bagus.suryadarma',
                    'groom_photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
                    'bride_name' => 'Santi Purnama Dewi, S.Ked.',
                    'bride_role' => 'Mempelai Wanita',
                    'bride_parents' => 'Putri kedua dari Bpk. dr. I Wayan Sudira & Ibu Ni Luh Ayu Wardani',
                    'bride_ig' => '@santi.purnama',
                    'bride_photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
                ],
                'event' => [
                    'date_text' => 'Minggu, 28 Juni 2026',
                    'city' => 'Denpasar, Bali',
                    'akad_title' => 'Upacara Pawiwahan / Ijab Qabul',
                    'akad_time' => '09.00 - 11.00 WITA',
                    'akad_venue' => 'Griya Santrian Sanur, Denpasar',
                    'resepsi_title' => 'Resepsi Kebahagiaan',
                    'resepsi_time' => '18.00 WITA - Selesai',
                    'resepsi_venue' => 'Grand Ballroom The Patra Resort, Bali',
                ],
            ],

            // 2. TEMA 03 ASCARYA: CHAMPAGNE IVORY & BOTANICAL (MODERN LIGHT LUXURY)
            'champagne-ivory-botanical' => [
                'name' => 'Champagne Ivory & Botanical (Light Luxury)',
                'slug' => 'champagne-ivory-botanical',
                'category' => 'Modern',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80',
                'demo_url' => '/demo/champagne-ivory-botanical',
                'description' => 'Tema elegan terang bernuansa putih gading dan champagne gold terinspirasi dari Ascarya Tema 03. Memberikan kesan romantis, bersih, dan mewah.',
                'palette' => [
                    'root_bg' => '#fbf9f5',
                    'section_alt_bg' => '#f3ede2',
                    'card_bg' => 'rgba(255, 255, 255, 0.95)',
                    'card_border' => '#e2d5c0',
                    'accent_color' => '#b08e42',
                    'accent_secondary' => '#cdae69',
                    'text_primary' => '#1f2937',
                    'text_secondary' => '#4b5563',
                    'text_muted' => '#6b7280',
                    'button_bg' => '#b08e42',
                    'button_text' => '#ffffff',
                    'button_border' => '#cdae69',
                    'font_heading' => "'Playfair Display', serif",
                    'font_body' => "'Plus Jakarta Sans', sans-serif",
                    'font_script' => "'Great Vibes', cursive",
                ],
                'ornament_svg' => "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200' fill='none'%3E%3Cpath d='M20 180C20 100 60 40 180 20' stroke='%23b08e42' stroke-width='2' stroke-linecap='round' stroke-opacity='0.7'/%3E%3Cpath d='M40 150C60 130 90 130 110 150C90 170 60 170 40 150Z' fill='%23b08e42' fill-opacity='0.3'/%3E%3Cpath d='M80 100C100 80 130 80 150 100C130 120 100 120 80 100Z' fill='%23b08e42' fill-opacity='0.3'/%3E%3Ccircle cx='180' cy='20' r='4' fill='%23b08e42'/%3E%3C/svg%3E",
                'cover_bg_image' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1920&q=80',
                'quote' => [
                    'bismillah' => '~ Bismillahir Rahmanir Rahim ~',
                    'title' => 'Dua Hati Dalam Satu Doa',
                    'body' => 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan untukmu pasangan-pasangan dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya.',
                    'source' => '— QS. Ar-Rum : 21 —',
                ],
                'couple' => [
                    'groom_name' => 'Wahyu Pradipta, S.Kom.',
                    'groom_role' => 'Mempelai Pria',
                    'groom_parents' => 'Putra pertama dari Bpk. Ir. Gunawan Wibisono & Ibu Siti Rahayu',
                    'groom_ig' => '@wahyu.pradipta',
                    'groom_photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=80',
                    'bride_name' => 'Ika Kartika Sari, M.Psi.',
                    'bride_role' => 'Mempelai Wanita',
                    'bride_parents' => 'Putri bungsu dari Bpk. H. Ahmad Fauzi & Ibu Hj. Nur Laila',
                    'bride_ig' => '@ika.kartika',
                    'bride_photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=80',
                ],
                'event' => [
                    'date_text' => 'Sabtu, 14 Maret 2026',
                    'city' => 'Bandung, Jawa Barat',
                    'akad_title' => 'Akad Nikah',
                    'akad_time' => '08.00 - 10.00 WIB',
                    'akad_venue' => 'Masjid Raya Al-Jabbar, Bandung',
                    'resepsi_title' => 'Resepsi Pernikahan',
                    'resepsi_time' => '11.00 - 14.00 WIB',
                    'resepsi_venue' => 'The Papandayan Hotel, Bandung',
                ],
            ],

            // 3. TEMA 08 ASCARYA: CRIMSON ROYAL VELVET (MAROON & ROSE GOLD)
            'crimson-royal-velvet' => [
                'name' => 'Crimson Royal Velvet (Maroon & Rose Gold)',
                'slug' => 'crimson-royal-velvet',
                'category' => 'Tradisional',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=600&q=80',
                'demo_url' => '/demo/crimson-royal-velvet',
                'description' => 'Tema maroon crimson berpadu champagne rose gold terinspirasi dari Ascarya Tema 08. Menghadirkan atmosfer kerajaan yang agung, hangat, dan dramatis.',
                'palette' => [
                    'root_bg' => '#2b030b',
                    'section_alt_bg' => '#3d0612',
                    'card_bg' => 'rgba(48, 5, 15, 0.88)',
                    'card_border' => '#6b1325',
                    'accent_color' => '#ecdebd',
                    'accent_secondary' => '#d4af37',
                    'text_primary' => '#ffffff',
                    'text_secondary' => '#f1dcd4',
                    'text_muted' => '#c29a9e',
                    'button_bg' => '#ecdebd',
                    'button_text' => '#2b030b',
                    'button_border' => '#d4af37',
                    'font_heading' => "'Playfair Display', serif",
                    'font_body' => "'Plus Jakarta Sans', sans-serif",
                    'font_script' => "'Great Vibes', cursive",
                ],
                'ornament_svg' => "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200' fill='none'%3E%3Cpath d='M15 185V35C15 23.954 23.954 15 35 15H185' stroke='%23ecdebd' stroke-width='2.2' stroke-opacity='0.85'/%3E%3Cpath d='M30 160V45C30 36.716 36.716 30 45 30H160' stroke='%23d4af37' stroke-width='1.2' stroke-opacity='0.5'/%3E%3Ccircle cx='35' cy='35' r='5' fill='%23ecdebd'/%3E%3Cpath d='M50 30C65 50 85 55 100 55C85 60 70 75 55 95C50 75 35 60 20 55C35 55 45 45 50 30Z' fill='%23ecdebd' fill-opacity='0.4'/%3E%3C/svg%3E",
                'cover_bg_image' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=1920&q=80',
                'quote' => [
                    'bismillah' => '~ Meniti Janji Suci ~',
                    'title' => 'Cinta Kasih Yang Menyatukan',
                    'body' => 'Kasih itu sabar; kasih itu murah hati; ia tidak cemburu. Ia tidak memegahkan diri dan tidak sombong. Kasih menutupi segala sesuatu, percaya segala sesuatu, mengharapkan segala sesuatu, sabar menanggung segala sesuatu.',
                    'source' => '— Ikrar Kasih Sepanjang Masa —',
                ],
                'couple' => [
                    'groom_name' => 'Raden Mas Bagus Wicaksono',
                    'groom_role' => 'Mempelai Pria',
                    'groom_parents' => 'Putra pertama dari Bpk. K.R.T. Haryo Danurdoro & Ibu R.Ay. Sulistyowati',
                    'groom_ig' => '@bagus.wicaksono',
                    'groom_photo' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=400&q=80',
                    'bride_name' => 'Dyah Ayu Sekar Kinanti, S.Sn.',
                    'bride_role' => 'Mempelai Wanita',
                    'bride_parents' => 'Putri sulung dari Bpk. Ir. H. Bambang Purnomo & Ibu Hj. Endang Sri Wahyuni',
                    'bride_ig' => '@sekar.kinanti',
                    'bride_photo' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=80',
                ],
                'event' => [
                    'date_text' => 'Sabtu, 24 Oktober 2026',
                    'city' => 'Yogyakarta, D.I. Yogyakarta',
                    'akad_title' => 'Upacara Panggih & Ijab Qabul',
                    'akad_time' => '08.30 - 10.30 WIB',
                    'akad_venue' => 'Ndalem Ngabean, Kraton Yogyakarta',
                    'resepsi_title' => 'Resepsi Ageng',
                    'resepsi_time' => '19.00 - 21.30 WIB',
                    'resepsi_venue' => 'Grand Ballroom Hyatt Regency Yogyakarta',
                ],
            ],

            // 4. TEMA 10 ASCARYA: EARTHY TERRACOTTA & SAND (BOHO BALI CHIC)
            'earthy-terracotta-sand' => [
                'name' => 'Earthy Terracotta & Sand (Bohemian Nature)',
                'slug' => 'earthy-terracotta-sand',
                'category' => 'Modern',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?auto=format&fit=crop&w=600&q=80',
                'demo_url' => '/demo/earthy-terracotta-sand',
                'description' => 'Tema hangat terracotta dan warm sand terinspirasi dari Ascarya Tema 10. Mengusung gaya aesthetic bohemian Bali yang alami, hangat, dan menenangkan.',
                'palette' => [
                    'root_bg' => '#f6f1ea',
                    'section_alt_bg' => '#ede4d8',
                    'card_bg' => 'rgba(255, 253, 249, 0.94)',
                    'card_border' => '#d8c7b5',
                    'accent_color' => '#945237',
                    'accent_secondary' => '#c27d5e',
                    'text_primary' => '#2b1b14',
                    'text_secondary' => '#5e483e',
                    'text_muted' => '#8c766b',
                    'button_bg' => '#945237',
                    'button_text' => '#ffffff',
                    'button_border' => '#c27d5e',
                    'font_heading' => "'Playfair Display', serif",
                    'font_body' => "'Plus Jakarta Sans', sans-serif",
                    'font_script' => "'Great Vibes', cursive",
                ],
                'ornament_svg' => "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200' fill='none'%3E%3Cpath d='M20 180Q60 90 180 30' stroke='%23945237' stroke-width='2' stroke-linecap='round' stroke-opacity='0.75'/%3E%3Cellipse cx='90' cy='120' rx='25' ry='12' transform='rotate(-40 90 120)' fill='%23945237' fill-opacity='0.3'/%3E%3Cellipse cx='130' cy='80' rx='25' ry='12' transform='rotate(-40 130 80)' fill='%23945237' fill-opacity='0.3'/%3E%3Ccircle cx='180' cy='30' r='5' fill='%23945237'/%3E%3C/svg%3E",
                'cover_bg_image' => 'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?auto=format&fit=crop&w=1920&q=80',
                'quote' => [
                    'bismillah' => '~ Two Souls, One Journey ~',
                    'title' => 'Bersatu Dalam Kehangatan Kasih',
                    'body' => 'Di antara hamparan semesta dan hembusan angin, dua jiwa dipertemukan bukan karena kebetulan, melainkan takdir yang indah untuk saling melengkapi dan menyayangi selamanya.',
                    'source' => '— Untaian Doa & Syukur —',
                ],
                'couple' => [
                    'groom_name' => 'Wayan Eri Sanjaya, S.Ars.',
                    'groom_role' => 'Mempelai Pria',
                    'groom_parents' => 'Putra dari Bpk. Ir. I Made Sanjaya & Ibu Ni Ketut Murniati',
                    'groom_ig' => '@wayan.eri',
                    'groom_photo' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=400&q=80',
                    'bride_name' => 'Ni Putu Yunita Lestari, S.Ds.',
                    'bride_role' => 'Mempelai Wanita',
                    'bride_parents' => 'Putri dari Bpk. Drs. I Gusti Ngurah Oka & Ibu Ni Gusti Ayu Ratna',
                    'bride_ig' => '@yunita.lestari',
                    'bride_photo' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=400&q=80',
                ],
                'event' => [
                    'date_text' => 'Kamis, 12 November 2026',
                    'city' => 'Badung, Bali',
                    'akad_title' => 'Pawiwahan / Janji Suci',
                    'akad_time' => '10.00 WITA - Selesai',
                    'akad_venue' => 'Desa Bongkasa, Abiansemal, Badung',
                    'resepsi_title' => 'Tasyakuran & Ramah Tamah',
                    'resepsi_time' => '16.00 WITA - Selesai',
                    'resepsi_venue' => 'Sthala Ubud Bali, Gianyar',
                ],
            ],
        ];
    }

    /**
     * Membangun HTML template yang patuh 100% pada aturan Builder (09-builder-rules.md).
     */
    public static function buildHtml(array $theme): string
    {
        $p = $theme['palette'];
        $q = $theme['quote'];
        $c = $theme['couple'];
        $e = $theme['event'];
        $ornament = $theme['ornament_svg'];
        $coverBg = $theme['cover_bg_image'];

        // Initial Monogram (e.g. B & S)
        $initialGroom = substr(explode(' ', $c['groom_name'])[0], 0, 1);
        $initialBride = substr(explode(' ', $c['bride_name'])[0], 0, 1);
        $monogram = "{$initialGroom} &amp; {$initialBride}";

        // Short Couple Names (e.g. Bagus & Santi)
        $shortGroom = explode(' ', $c['groom_name'])[0];
        $shortBride = explode(' ', $c['bride_name'])[0];
        $coupleShort = "{$shortGroom} &amp; {$shortBride}";

        return <<<HTML
<div id="wedding-invitation" data-el-type="root" data-gjs-custom-name="💌 Halaman Undangan" style="background-color: {$p['root_bg']}; color: {$p['text_secondary']}; font-family: {$p['font_body']}; width: 100%; overflow-x: hidden;">

    <!-- 1. SAMPUL PEMBUKA (COVER SECTION) -->
    <section data-el-type="section" data-gjs-custom-name="👰 Sampul Pembuka" data-bg-url="{$coverBg}" data-overlay-opacity="0.75" class="cover-section" style="position: relative; overflow: hidden; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background-color: {$p['root_bg']}; background-image: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.85)), url('{$coverBg}'); background-size: cover; background-position: center; background-repeat: no-repeat; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px;">
        <!-- Dekorasi Sudut Kiri Atas -->
        <img data-el-type="decoration" data-gjs-custom-name="✨ Ornamen Kiri Atas" data-pos-x="0" data-pos-y="0" data-rotate="0" data-flip-x="0" data-flip-y="0" src="{$ornament}" alt="Ornamen" style="position: absolute; left: 0%; top: 0%; width: 120px; height: auto; opacity: 0.8; z-index: 1; pointer-events: auto; transform: rotate(0deg) scaleX(1) scaleY(1);">
        <!-- Dekorasi Sudut Kanan Bawah -->
        <img data-el-type="decoration" data-gjs-custom-name="✨ Ornamen Kanan Bawah" data-pos-x="68" data-pos-y="82" data-rotate="180" data-flip-x="0" data-flip-y="0" src="{$ornament}" alt="Ornamen" style="position: absolute; left: 68%; top: 82%; width: 120px; height: auto; opacity: 0.8; z-index: 1; pointer-events: auto; transform: rotate(180deg) scaleX(1) scaleY(1);">

        <div data-el-type="card" data-gjs-custom-name="📦 Konten Sampul" style="position: relative; z-index: 10; display: flex; flex-direction: column; align-items: center; width: 100%; max-width: 420px; background-color: transparent;">
            <div data-el-type="text" data-gjs-custom-name="🔤 Monogram Inisial" style="width: 64px; height: 64px; border-radius: 9999px; border-width: 1px; border-style: solid; border-color: {$p['accent_color']}; background-color: rgba(0, 0, 0, 0.35); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: {$p['accent_color']}; font-family: {$p['font_heading']}; font-size: 18px; letter-spacing: 2px;">
                {$monogram}
            </div>
            <p data-el-type="text" data-gjs-custom-name="📝 Subjudul Sampul" style="font-family: {$p['font_heading']}; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; color: {$p['accent_color']}; margin-top: 0px; margin-bottom: 10px;">
                The Wedding Celebration Of
            </p>
            <h1 data-el-type="text" data-gjs-custom-name="🔤 Nama Pengantin" style="font-family: {$p['font_heading']}; font-size: 42px; font-weight: 700; color: #ffffff; margin-top: 0px; margin-bottom: 10px; line-height: 1.2;">
                {$coupleShort}
            </h1>
            <div data-el-type="shape" data-gjs-custom-name="🔷 Garis Aksen" style="width: 80px; height: 2px; background-color: {$p['accent_color']}; border-radius: 9999px; opacity: 0.85; margin-top: 4px; margin-bottom: 14px;"></div>
            <p data-el-type="text" data-gjs-custom-name="📝 Tanggal & Kota" style="font-family: {$p['font_body']}; font-size: 14px; color: #f1f5f9; font-weight: 300; margin-top: 0px; margin-bottom: 28px;">
                {$e['date_text']} &bull; {$e['city']}
            </p>
            <div data-el-type="card" data-gjs-custom-name="🗂️ Kartu Nama Tamu" style="position: relative; background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 16px; padding-top: 18px; padding-bottom: 18px; padding-left: 24px; padding-right: 24px; max-width: 360px; width: 100%; margin-bottom: 28px;">
                <p data-el-type="text" data-gjs-custom-name="📝 Label Kepada Yth" style="font-family: {$p['font_body']}; font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: {$p['text_muted']}; margin-top: 0px; margin-bottom: 6px;">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                <div data-el-type="text" data-gjs-custom-name="🔤 Nama Tamu Undangan" style="font-family: {$p['font_heading']}; font-size: 20px; font-weight: 700; color: {$p['accent_color']};">Tamu Undangan Yang Berbahagia</div>
            </div>
            <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Buka Undangan" href="#mempelai" style="display: inline-flex; align-items: center; gap: 8px; padding-top: 14px; padding-bottom: 14px; padding-left: 36px; padding-right: 36px; border-radius: 9999px; background-color: {$p['button_bg']}; color: {$p['button_text']}; font-family: {$p['font_body']}; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; text-decoration: none;">
                💌 Buka Undangan
            </a>
        </div>
    </section>

    <!-- 2. KUTIPAN DOA / AYAT -->
    <section data-el-type="section" data-gjs-custom-name="📖 Bagian Ayat & Doa" style="position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: {$p['section_alt_bg']}; text-align: center; border-bottom-width: 1px; border-bottom-style: solid; border-bottom-color: {$p['card_border']};">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Ayat" style="position: relative; z-index: 10; max-width: 640px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="🔤 Salam Pembuka Doa" style="color: {$p['accent_color']}; font-size: 24px; font-family: {$p['font_script']}; margin-top: 0px; margin-bottom: 12px;">{$q['bismillah']}</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Doa" style="font-family: {$p['font_heading']}; font-size: 24px; font-weight: 700; color: {$p['text_primary']}; margin-top: 0px; margin-bottom: 16px;">{$q['title']}</h2>
            <p data-el-type="text" data-gjs-custom-name="📝 Isi Kutipan Doa" style="font-family: {$p['font_body']}; font-size: 13px; color: {$p['text_secondary']}; font-style: italic; line-height: 1.8; margin-top: 0px; margin-bottom: 16px;">
                &ldquo;{$q['body']}&rdquo;
            </p>
            <div data-el-type="shape" data-gjs-custom-name="🔷 Garis Pemisah Doa" style="width: 60px; height: 2px; background-color: {$p['accent_color']}; border-radius: 9999px; opacity: 0.7; margin-left: auto; margin-right: auto; margin-bottom: 14px;"></div>
            <p data-el-type="text" data-gjs-custom-name="📝 Sumber Doa" style="font-family: {$p['font_heading']}; font-size: 12px; font-weight: 600; color: {$p['accent_color']}; letter-spacing: 2px; margin-top: 0px; margin-bottom: 0px;">
                {$q['source']}
            </p>
        </div>
    </section>

    <!-- 3. PROFIL MEMPELAI (BRIDE & GROOM) -->
    <section id="mempelai" data-el-type="section" data-gjs-custom-name="💑 Bagian Profil Mempelai" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: {$p['root_bg']}; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Profil" style="position: relative; z-index: 10; max-width: 800px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Label Mempelai" style="font-family: {$p['font_heading']}; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: {$p['accent_color']}; margin-top: 0px; margin-bottom: 8px;">Mempelai Yang Berbahagia</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Mempelai" style="font-family: {$p['font_heading']}; font-size: 30px; font-weight: 700; color: {$p['text_primary']}; margin-top: 0px; margin-bottom: 12px;">Dua Hati Menjadi Satu Janji</h2>
            <p data-el-type="text" data-gjs-custom-name="📝 Salam Pembuka Mempelai" style="font-family: {$p['font_body']}; font-size: 13px; color: {$p['text_muted']}; max-width: 520px; margin-left: auto; margin-right: auto; margin-top: 0px; margin-bottom: 36px;">Dengan memohon karunia dan ridho-Nya, kami bermaksud menyelenggarakan syukuran pernikahan kami:</p>

            <div data-el-type="card" data-gjs-custom-name="🗂️ Grid Kartu Mempelai" style="position: relative; display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; background-color: transparent;">
                <!-- Mempelai Pria -->
                <div data-el-type="card" data-gjs-custom-name="🤵 Kartu Mempelai Pria" style="position: relative; overflow: hidden; flex: 1; min-width: 260px; background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 24px; padding-top: 32px; padding-bottom: 32px; padding-left: 20px; padding-right: 20px;">
                    <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Mempelai Pria" src="{$c['groom_photo']}" alt="{$c['groom_name']}" style="width: 130px; height: 130px; border-radius: 9999px; object-fit: cover; margin-left: auto; margin-right: auto; margin-bottom: 16px; border-width: 3px; border-style: solid; border-color: {$p['accent_color']}; display: block;">
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Mempelai Pria" style="font-family: {$p['font_heading']}; font-size: 20px; font-weight: 700; color: {$p['text_primary']}; margin-top: 0px; margin-bottom: 6px;">{$c['groom_name']}</h3>
                    <p data-el-type="text" data-gjs-custom-name="📝 Gelar Pria" style="font-family: {$p['font_body']}; font-size: 12px; color: {$p['accent_color']}; font-weight: 600; margin-top: 0px; margin-bottom: 12px;">{$c['groom_role']}</p>
                    <p data-el-type="text" data-gjs-custom-name="📝 Orang Tua Pria" style="font-family: {$p['font_body']}; font-size: 13px; color: {$p['text_secondary']}; line-height: 1.6; margin-top: 0px; margin-bottom: 16px;">
                        {$c['groom_parents']}
                    </p>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Instagram Pria" href="https://instagram.com" style="display: inline-block; padding-top: 6px; padding-bottom: 6px; padding-left: 18px; padding-right: 18px; border-radius: 9999px; background-color: {$p['section_alt_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; color: {$p['accent_color']}; font-size: 12px; text-decoration: none;">{$c['groom_ig']}</a>
                </div>

                <!-- Mempelai Wanita -->
                <div data-el-type="card" data-gjs-custom-name="👰 Kartu Mempelai Wanita" style="position: relative; overflow: hidden; flex: 1; min-width: 260px; background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 24px; padding-top: 32px; padding-bottom: 32px; padding-left: 20px; padding-right: 20px;">
                    <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Mempelai Wanita" src="{$c['bride_photo']}" alt="{$c['bride_name']}" style="width: 130px; height: 130px; border-radius: 9999px; object-fit: cover; margin-left: auto; margin-right: auto; margin-bottom: 16px; border-width: 3px; border-style: solid; border-color: {$p['accent_color']}; display: block;">
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Mempelai Wanita" style="font-family: {$p['font_heading']}; font-size: 20px; font-weight: 700; color: {$p['text_primary']}; margin-top: 0px; margin-bottom: 6px;">{$c['bride_name']}</h3>
                    <p data-el-type="text" data-gjs-custom-name="📝 Gelar Wanita" style="font-family: {$p['font_body']}; font-size: 12px; color: {$p['accent_color']}; font-weight: 600; margin-top: 0px; margin-bottom: 12px;">{$c['bride_role']}</p>
                    <p data-el-type="text" data-gjs-custom-name="📝 Orang Tua Wanita" style="font-family: {$p['font_body']}; font-size: 13px; color: {$p['text_secondary']}; line-height: 1.6; margin-top: 0px; margin-bottom: 16px;">
                        {$c['bride_parents']}
                    </p>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Instagram Wanita" href="https://instagram.com" style="display: inline-block; padding-top: 6px; padding-bottom: 6px; padding-left: 18px; padding-right: 18px; border-radius: 9999px; background-color: {$p['section_alt_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; color: {$p['accent_color']}; font-size: 12px; text-decoration: none;">{$c['bride_ig']}</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SAVE THE DATE & COUNTDOWN -->
    <section data-el-type="section" data-gjs-custom-name="⏰ Bagian Save The Date" style="position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 60px; padding-left: 20px; padding-right: 20px; background-color: {$p['section_alt_bg']}; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Save The Date" style="position: relative; z-index: 10; max-width: 520px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Label Hitung Mundur" style="font-family: {$p['font_heading']}; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: {$p['accent_color']}; margin-top: 0px; margin-bottom: 8px;">Save The Date</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Hitung Mundur" style="font-family: {$p['font_heading']}; font-size: 26px; font-weight: 700; color: {$p['text_primary']}; margin-top: 0px; margin-bottom: 24px;">Menghitung Hari Bahagia</h2>

            <div data-el-type="card" data-gjs-custom-name="🗂️ Grid Kotak Waktu" style="position: relative; display: flex; justify-content: center; gap: 12px; margin-bottom: 24px; background-color: transparent;">
                <div data-el-type="card" data-gjs-custom-name="📦 Kotak Hari" style="background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 12px; padding: 14px; min-width: 70px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Angka Hari" style="font-family: {$p['font_heading']}; font-size: 24px; font-weight: 700; color: {$p['accent_color']};">120</div>
                    <div data-el-type="text" data-gjs-custom-name="📝 Label Hari" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: {$p['text_muted']}; margin-top: 4px;">Hari</div>
                </div>
                <div data-el-type="card" data-gjs-custom-name="📦 Kotak Jam" style="background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 12px; padding: 14px; min-width: 70px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Angka Jam" style="font-family: {$p['font_heading']}; font-size: 24px; font-weight: 700; color: {$p['accent_color']};">18</div>
                    <div data-el-type="text" data-gjs-custom-name="📝 Label Jam" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: {$p['text_muted']}; margin-top: 4px;">Jam</div>
                </div>
                <div data-el-type="card" data-gjs-custom-name="📦 Kotak Menit" style="background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 12px; padding: 14px; min-width: 70px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Angka Menit" style="font-family: {$p['font_heading']}; font-size: 24px; font-weight: 700; color: {$p['accent_color']};">45</div>
                    <div data-el-type="text" data-gjs-custom-name="📝 Label Menit" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: {$p['text_muted']}; margin-top: 4px;">Menit</div>
                </div>
                <div data-el-type="card" data-gjs-custom-name="📦 Kotak Detik" style="background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 12px; padding: 14px; min-width: 70px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Angka Detik" style="font-family: {$p['font_heading']}; font-size: 24px; font-weight: 700; color: {$p['accent_color']};">30</div>
                    <div data-el-type="text" data-gjs-custom-name="📝 Label Detik" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: {$p['text_muted']}; margin-top: 4px;">Detik</div>
                </div>
            </div>
            <a data-el-type="button" data-gjs-custom-name="🔘 Simpan Ke Kalender" href="#acara" style="display: inline-block; padding-top: 10px; padding-bottom: 10px; padding-left: 24px; padding-right: 24px; border-radius: 9999px; background-color: {$p['button_bg']}; color: {$p['button_text']}; font-size: 12px; font-weight: 600; text-decoration: none;">
                📅 Tambahkan ke Google Calendar
            </a>
        </div>
    </section>

    <!-- 5. RANGKAIAN ACARA (EVENT DETAILS) -->
    <section id="acara" data-el-type="section" data-gjs-custom-name="🗓️ Bagian Rangkaian Acara" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: {$p['root_bg']}; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Rangkaian Acara" style="position: relative; z-index: 10; max-width: 800px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Label Acara" style="font-family: {$p['font_heading']}; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: {$p['accent_color']}; margin-top: 0px; margin-bottom: 8px;">Agenda Bahagia</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Acara" style="font-family: {$p['font_heading']}; font-size: 30px; font-weight: 700; color: {$p['text_primary']}; margin-top: 0px; margin-bottom: 36px;">Rangkaian Acara Pernikahan</h2>

            <div data-el-type="card" data-gjs-custom-name="🗂️ Grid Kartu Acara" style="position: relative; display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; background-color: transparent;">
                <!-- Acara 1: Akad / Upacara Pokok -->
                <div data-el-type="card" data-gjs-custom-name="💍 Kartu Acara Pokok" style="position: relative; overflow: hidden; flex: 1; min-width: 270px; background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 20px; padding-top: 32px; padding-bottom: 32px; padding-left: 24px; padding-right: 24px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Ikon Acara Pokok" style="font-size: 32px; margin-bottom: 12px;">💍</div>
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Acara Pokok" style="font-family: {$p['font_heading']}; font-size: 20px; font-weight: 700; color: {$p['text_primary']}; margin-top: 0px; margin-bottom: 10px;">{$e['akad_title']}</h3>
                    <p data-el-type="text" data-gjs-custom-name="📝 Waktu Acara Pokok" style="font-size: 13px; color: {$p['accent_color']}; font-weight: 600; margin-top: 0px; margin-bottom: 10px;">{$e['date_text']}<br>{$e['akad_time']}</p>
                    <p data-el-type="text" data-gjs-custom-name="📝 Lokasi Acara Pokok" style="font-size: 13px; color: {$p['text_secondary']}; line-height: 1.6; margin-top: 0px; margin-bottom: 20px;">
                        {$e['akad_venue']}
                    </p>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Maps Acara Pokok" href="https://maps.google.com" style="display: inline-block; padding-top: 8px; padding-bottom: 8px; padding-left: 20px; padding-right: 20px; border-radius: 9999px; background-color: {$p['button_bg']}; color: {$p['button_text']}; font-size: 12px; font-weight: 600; text-decoration: none;">📍 Google Maps</a>
                </div>

                <!-- Acara 2: Resepsi -->
                <div data-el-type="card" data-gjs-custom-name="🥂 Kartu Acara Resepsi" style="position: relative; overflow: hidden; flex: 1; min-width: 270px; background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 20px; padding-top: 32px; padding-bottom: 32px; padding-left: 24px; padding-right: 24px;">
                    <div data-el-type="text" data-gjs-custom-name="🔤 Ikon Acara Resepsi" style="font-size: 32px; margin-bottom: 12px;">🥂</div>
                    <h3 data-el-type="text" data-gjs-custom-name="🔤 Nama Acara Resepsi" style="font-family: {$p['font_heading']}; font-size: 20px; font-weight: 700; color: {$p['text_primary']}; margin-top: 0px; margin-bottom: 10px;">{$e['resepsi_title']}</h3>
                    <p data-el-type="text" data-gjs-custom-name="📝 Waktu Acara Resepsi" style="font-size: 13px; color: {$p['accent_color']}; font-weight: 600; margin-top: 0px; margin-bottom: 10px;">{$e['date_text']}<br>{$e['resepsi_time']}</p>
                    <p data-el-type="text" data-gjs-custom-name="📝 Lokasi Acara Resepsi" style="font-size: 13px; color: {$p['text_secondary']}; line-height: 1.6; margin-top: 0px; margin-bottom: 20px;">
                        {$e['resepsi_venue']}
                    </p>
                    <a data-el-type="button" data-gjs-custom-name="🔘 Tombol Maps Acara Resepsi" href="https://maps.google.com" style="display: inline-block; padding-top: 8px; padding-bottom: 8px; padding-left: 20px; padding-right: 20px; border-radius: 9999px; background-color: {$p['button_bg']}; color: {$p['button_text']}; font-size: 12px; font-weight: 600; text-decoration: none;">📍 Google Maps</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. GALERI FOTO PREWEDDING -->
    <section data-el-type="section" data-gjs-custom-name="📷 Bagian Galeri Prewedding" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: {$p['section_alt_bg']}; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Galeri" style="position: relative; z-index: 10; max-width: 800px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Label Galeri" style="font-family: {$p['font_heading']}; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: {$p['accent_color']}; margin-top: 0px; margin-bottom: 8px;">Koleksi Kenangan</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Galeri" style="font-family: {$p['font_heading']}; font-size: 30px; font-weight: 700; color: {$p['text_primary']}; margin-top: 0px; margin-bottom: 30px;">Momen Bahagia Kami</h2>

            <div data-el-type="card" data-gjs-custom-name="🗂️ Grid Foto Galeri" style="position: relative; display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; background-color: transparent;">
                <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 1" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80" alt="Galeri 1" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border-width: 1px; border-style: solid; border-color: {$p['card_border']};">
                <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 2" src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80" alt="Galeri 2" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border-width: 1px; border-style: solid; border-color: {$p['card_border']};">
                <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 3" src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=600&q=80" alt="Galeri 3" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border-width: 1px; border-style: solid; border-color: {$p['card_border']};">
                <img data-el-type="image" data-gjs-custom-name="🖼️ Foto Prewedding 4" src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?auto=format&fit=crop&w=600&q=80" alt="Galeri 4" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border-width: 1px; border-style: solid; border-color: {$p['card_border']};">
            </div>
        </div>
    </section>

    <!-- 7. AMPLOP DIGITAL & KADO KASIH -->
    <section data-el-type="section" data-gjs-custom-name="💳 Bagian Amplop Digital" style="position: relative; overflow: hidden; padding-top: 70px; padding-bottom: 70px; padding-left: 20px; padding-right: 20px; background-color: {$p['root_bg']}; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Amplop Digital" style="position: relative; z-index: 10; max-width: 480px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Label Tanda Kasih" style="font-family: {$p['font_heading']}; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: {$p['accent_color']}; margin-top: 0px; margin-bottom: 8px;">Tanda Kasih</p>
            <h2 data-el-type="text" data-gjs-custom-name="🔤 Judul Amplop Digital" style="font-family: {$p['font_heading']}; font-size: 26px; font-weight: 700; color: {$p['text_primary']}; margin-top: 0px; margin-bottom: 12px;">Amplop Digital</h2>
            <p data-el-type="text" data-gjs-custom-name="📝 Keterangan Amplop" style="font-size: 13px; color: {$p['text_muted']}; line-height: 1.6; margin-top: 0px; margin-bottom: 24px;">Doa restu Anda adalah anugerah terindah bagi kami. Bagi yang berkenan memberikan tanda kasih secara digital:</p>

            <!-- Kartu BCA -->
            <div data-el-type="card" data-gjs-custom-name="🏦 Kartu Bank BCA" style="position: relative; overflow: hidden; background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 20px; padding-top: 22px; padding-bottom: 22px; padding-left: 22px; padding-right: 22px; text-align: left; margin-bottom: 16px;">
                <div data-el-type="text" data-gjs-custom-name="🔤 Nama Bank BCA" style="font-size: 18px; font-weight: 800; color: {$p['accent_color']}; font-family: {$p['font_body']}; margin-bottom: 12px;">BANK BCA</div>
                <p data-el-type="text" data-gjs-custom-name="📝 Label Rekening BCA" style="font-size: 11px; color: {$p['text_muted']}; text-transform: uppercase; margin-top: 0px; margin-bottom: 4px;">Nomor Rekening:</p>
                <div data-el-type="text" data-gjs-custom-name="🔤 Nomor Rekening BCA" style="font-family: {$p['font_body']}; font-size: 20px; font-weight: 700; color: {$p['text_primary']}; margin-bottom: 8px;">8290-9988-77</div>
                <p data-el-type="text" data-gjs-custom-name="📝 Pemilik Rekening BCA" style="font-size: 12px; color: {$p['text_secondary']}; margin-top: 0px; margin-bottom: 0px;">Atas Nama: {$c['groom_name']}</p>
            </div>

            <!-- Kartu Mandiri -->
            <div data-el-type="card" data-gjs-custom-name="🏦 Kartu Bank Mandiri" style="position: relative; overflow: hidden; background-color: {$p['card_bg']}; border-width: 1px; border-style: solid; border-color: {$p['card_border']}; border-radius: 20px; padding-top: 22px; padding-bottom: 22px; padding-left: 22px; padding-right: 22px; text-align: left;">
                <div data-el-type="text" data-gjs-custom-name="🔤 Nama Bank Mandiri" style="font-size: 18px; font-weight: 800; color: {$p['accent_color']}; font-family: {$p['font_body']}; margin-bottom: 12px;">BANK MANDIRI</div>
                <p data-el-type="text" data-gjs-custom-name="📝 Label Rekening Mandiri" style="font-size: 11px; color: {$p['text_muted']}; text-transform: uppercase; margin-top: 0px; margin-bottom: 4px;">Nomor Rekening:</p>
                <div data-el-type="text" data-gjs-custom-name="🔤 Nomor Rekening Mandiri" style="font-family: {$p['font_body']}; font-size: 20px; font-weight: 700; color: {$p['text_primary']}; margin-bottom: 8px;">1420-5544-3322</div>
                <p data-el-type="text" data-gjs-custom-name="📝 Pemilik Rekening Mandiri" style="font-size: 12px; color: {$p['text_secondary']}; margin-top: 0px; margin-bottom: 0px;">Atas Nama: {$c['bride_name']}</p>
            </div>
        </div>
    </section>

    <!-- 8. FOOTER / PENUTUP -->
    <footer data-el-type="section" data-gjs-custom-name="💌 Bagian Penutup" style="position: relative; overflow: hidden; padding-top: 50px; padding-bottom: 50px; padding-left: 20px; padding-right: 20px; background-color: {$p['section_alt_bg']}; border-top-width: 1px; border-top-style: solid; border-top-color: {$p['card_border']}; text-align: center;">
        <div data-el-type="card" data-gjs-custom-name="🗂️ Wadah Penutup" style="position: relative; z-index: 10; max-width: 480px; margin-left: auto; margin-right: auto; background-color: transparent;">
            <p data-el-type="text" data-gjs-custom-name="📝 Ucapan Terima Kasih" style="font-size: 13px; color: {$p['text_muted']}; line-height: 1.6; margin-top: 0px; margin-bottom: 16px;">
                Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu bagi kami berdua.
            </p>
            <p data-el-type="text" data-gjs-custom-name="📝 Salam Penutup" style="font-family: {$p['font_heading']}; font-size: 14px; font-style: italic; color: {$p['accent_color']}; margin-top: 0px; margin-bottom: 20px;">
                Sampai jumpa di hari bahagia kami.
            </p>
            <div data-el-type="text" data-gjs-custom-name="🔤 Nama Pengantin Penutup" style="font-family: {$p['font_heading']}; font-size: 24px; font-weight: 700; color: {$p['text_primary']}; margin-bottom: 8px;">
                {$coupleShort}
            </div>
            <p data-el-type="text" data-gjs-custom-name="📝 Nama Keluarga Besar" style="font-size: 11px; color: {$p['text_muted']}; margin-top: 0px; margin-bottom: 0px;">
                Beserta segenap keluarga besar kedua mempelai
            </p>
        </div>
    </footer>

</div>
HTML;
    }
}
