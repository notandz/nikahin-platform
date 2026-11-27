<?php

namespace Database\Seeders;

use App\Models\Invitation;
use App\Models\Order;
use App\Models\Template;
use Illuminate\Database\Seeder;

class WeddingTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $weddingHtml = <<<HTML
<div id="wedding-invitation" style="background-color: #060a17; color: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif;">

    <!-- 1. COVER SECTION (HERO) -->
    <section class="cover-section" style="min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background: linear-gradient(rgba(6, 10, 23, 0.78), rgba(6, 10, 23, 0.92)), url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1920&q=80') center/cover; padding: 60px 20px;">
        <div style="width: 60px; height: 60px; border-radius: 50%; border: 1px solid rgba(222, 188, 120, 0.5); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: #debc78; font-family: 'Cinzel', serif; font-size: 18px; letter-spacing: 2px;">
            D &amp; A
        </div>
        <p style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; color: #debc78; margin: 0 0 10px 0;">
            The Wedding Celebration Of
        </p>
        <h1 style="font-family: 'Playfair Display', serif; font-size: 48px; font-weight: 700; color: #ffffff; margin: 0 0 10px 0;">
            Dimas &amp; Anisa
        </h1>
        <p style="font-size: 14px; color: #cbd5e1; font-weight: 300; margin: 0 0 30px 0;">
            Minggu, 15 Desember 2026 &bull; Surabaya, Jawa Timur
        </p>
        <div style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(197, 155, 67, 0.3); border-radius: 16px; padding: 18px 28px; max-width: 380px; width: 100%; margin-bottom: 30px; box-shadow: 0 8px 32px rgba(0,0,0,0.3);">
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: #94a3b8; margin-bottom: 4px;">Kepada Yth. Bapak/Ibu/Saudara/i:</div>
            <div style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #e9d4a6;">Tamu Undangan Yang Berbahagia</div>
        </div>
        <a href="#mempelai" style="display: inline-flex; align-items: center; gap: 8px; padding: 14px 36px; border-radius: 9999px; background: linear-gradient(135deg, #c59b43, #debc78); color: #060a17; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; text-decoration: none; box-shadow: 0 4px 20px rgba(197, 155, 67, 0.4);">
            💌 Buka Undangan
        </a>
    </section>

    <!-- 2. AYAT SUCI AR-RUM 21 -->
    <section style="padding: 70px 20px; background-color: #0b1329; text-align: center; border-bottom: 1px solid rgba(197, 155, 67, 0.15);">
        <div style="max-w: 680px; margin: 0 auto;">
            <div style="color: #debc78; font-size: 22px; font-family: 'Great Vibes', cursive; margin-bottom: 12px;">~ Bismillahir Rahmanir Rahim ~</div>
            <h2 style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: #f3e8cf; margin: 0 0 16px 0;">Mahasuci Allah Yang Menciptakan Pasangan</h2>
            <blockquote style="font-size: 14px; color: #cbd5e1; font-style: italic; line-height: 1.8; margin: 0 0 16px 0; max-width: 650px; margin-left: auto; margin-right: auto;">
                &ldquo;Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir.&rdquo;
            </blockquote>
            <cite style="font-family: 'Cinzel', serif; font-size: 12px; font-weight: 600; color: #debc78; letter-spacing: 2px; font-style: normal;">
                — QS. Ar-Rum : 21 —
            </cite>
        </div>
    </section>

    <!-- 3. PROFIL MEMPELAI (BRIDE & GROOM) -->
    <section id="mempelai" style="padding: 80px 20px; background-color: #060a17; text-align: center;">
        <div style="max-width: 900px; margin: 0 auto;">
            <p style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Mempelai Yang Berbahagia</p>
            <h2 style="font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 700; color: #ffffff; margin-bottom: 12px;">Dua Hati Menjadi Satu Janji</h2>
            <p style="font-size: 13px; color: #94a3b8; max-width: 550px; margin: 0 auto 50px auto;">Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan kami:</p>
            
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px;">
                <!-- Mempelai Pria -->
                <div style="flex: 1; min-width: 280px; background: rgba(11, 19, 41, 0.8); border: 1px solid rgba(197, 155, 67, 0.25); border-radius: 24px; padding: 36px 24px; box-shadow: 0 8px 24px rgba(0,0,0,0.2);">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80" alt="Dimas Prasetyo" style="width: 140px; height: 140px; border-radius: 50%; object-fit: cover; margin: 0 auto 18px auto; border: 3px solid #debc78; box-shadow: 0 4px 16px rgba(0,0,0,0.3);">
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #f3e8cf; margin: 0 0 6px 0;">Dimas Prasetyo, S.T.</h3>
                    <p style="font-size: 12px; color: #debc78; font-weight: 600; margin: 0 0 12px 0;">Mempelai Pria</p>
                    <p style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin: 0 0 20px 0;">
                        Putra pertama dari pasangan<br>
                        <strong style="color: #ffffff;">Bpk. Ir. Bambang Soediro</strong> &amp; <strong style="color: #ffffff;">Ibu Hj. Sri Utami</strong>
                    </p>
                    <a href="https://instagram.com" style="display: inline-block; padding: 6px 18px; border-radius: 9999px; background: rgba(255,255,255,0.06); border: 1px solid rgba(197,155,67,0.3); color: #debc78; font-size: 12px; text-decoration: none;">@dimas.prasetyo</a>
                </div>

                <!-- Mempelai Wanita -->
                <div style="flex: 1; min-width: 280px; background: rgba(11, 19, 41, 0.8); border: 1px solid rgba(197, 155, 67, 0.25); border-radius: 24px; padding: 36px 24px; box-shadow: 0 8px 24px rgba(0,0,0,0.2);">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80" alt="Anisa Rahmawati" style="width: 140px; height: 140px; border-radius: 50%; object-fit: cover; margin: 0 auto 18px auto; border: 3px solid #debc78; box-shadow: 0 4px 16px rgba(0,0,0,0.3);">
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #f3e8cf; margin: 0 0 6px 0;">dr. Anisa Rahmawati</h3>
                    <p style="font-size: 12px; color: #debc78; font-weight: 600; margin: 0 0 12px 0;">Mempelai Wanita</p>
                    <p style="font-size: 13px; color: #cbd5e1; line-height: 1.6; margin: 0 0 20px 0;">
                        Putri kedua dari pasangan<br>
                        <strong style="color: #ffffff;">Bpk. Dr. H. Suryono, Sp.A</strong> &amp; <strong style="color: #ffffff;">Ibu Hj. Fatimah Zahra</strong>
                    </p>
                    <a href="https://instagram.com" style="display: inline-block; padding: 6px 18px; border-radius: 9999px; background: rgba(255,255,255,0.06); border: 1px solid rgba(197,155,67,0.3); color: #debc78; font-size: 12px; text-decoration: none;">@anisa.rahma</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SAVE THE DATE & COUNTDOWN -->
    <section style="padding: 60px 20px; background: linear-gradient(180deg, #0b1329, #060a17); text-align: center; border-top: 1px solid rgba(197, 155, 67, 0.15); border-bottom: 1px solid rgba(197, 155, 67, 0.15);">
        <p style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Save The Date</p>
        <h2 style="font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: #ffffff; margin-bottom: 24px;">Menghitung Hari Menuju Hari Bahagia</h2>
        
        <div style="display: flex; justify-content: center; gap: 16px; max-width: 440px; margin: 0 auto 30px auto;">
            <div style="flex: 1; background: rgba(11, 19, 41, 0.9); border: 1px solid rgba(197, 155, 67, 0.3); border-radius: 14px; padding: 14px 10px;">
                <div style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #f3e8cf;">18</div>
                <div style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Hari</div>
            </div>
            <div style="flex: 1; background: rgba(11, 19, 41, 0.9); border: 1px solid rgba(197, 155, 67, 0.3); border-radius: 14px; padding: 14px 10px;">
                <div style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #f3e8cf;">06</div>
                <div style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Jam</div>
            </div>
            <div style="flex: 1; background: rgba(11, 19, 41, 0.9); border: 1px solid rgba(197, 155, 67, 0.3); border-radius: 14px; padding: 14px 10px;">
                <div style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #f3e8cf;">45</div>
                <div style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Menit</div>
            </div>
            <div style="flex: 1; background: rgba(11, 19, 41, 0.9); border: 1px solid rgba(197, 155, 67, 0.3); border-radius: 14px; padding: 14px 10px;">
                <div style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #f3e8cf;">30</div>
                <div style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-top: 4px;">Detik</div>
            </div>
        </div>

        <a href="https://calendar.google.com" target="_blank" style="display: inline-block; padding: 10px 24px; border-radius: 9999px; background: rgba(197, 155, 67, 0.15); border: 1px solid #debc78; color: #f3e8cf; font-size: 12px; font-weight: 600; text-decoration: none;">
            🗓️ Tambah ke Google Calendar
        </a>
    </section>

    <!-- 5. RANGKAIAN ACARA (AKAD & RESEPSI) -->
    <section style="padding: 80px 20px; background-color: #060a17; text-align: center;">
        <div style="max-width: 900px; margin: 0 auto;">
            <p style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Waktu &amp; Lokasi</p>
            <h2 style="font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 700; color: #ffffff; margin-bottom: 40px;">Rangkaian Acara Pernikahan</h2>

            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 24px;">
                <!-- Akad Nikah -->
                <div style="flex: 1; min-width: 280px; background: #0b1329; border: 1px solid rgba(197, 155, 67, 0.3); border-radius: 20px; padding: 36px 24px; text-align: center;">
                    <span style="display: inline-block; padding: 4px 16px; border-radius: 9999px; background: rgba(197, 155, 67, 0.15); border: 1px solid rgba(197, 155, 67, 0.3); color: #debc78; font-family: 'Cinzel', serif; font-size: 11px; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 16px;">
                        Akad Nikah
                    </span>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin: 0 0 6px 0;">Minggu, 15 Desember 2026</h3>
                    <p style="font-size: 13px; color: #debc78; font-weight: 600; margin: 0 0 20px 0;">Pukul 08.00 - 10.00 WIB</p>
                    <hr style="border: none; border-top: 1px dashed rgba(197, 155, 67, 0.2); margin: 16px 0;">
                    <h4 style="font-family: 'Playfair Display', serif; font-size: 16px; font-weight: 700; color: #f3e8cf; margin: 0 0 6px 0;">Masjid Nasional Al-Akbar Surabaya</h4>
                    <p style="font-size: 12px; color: #94a3b8; line-height: 1.6; margin: 0 0 24px 0;">Jl. Masjid Agung Timur No. 1, Pagesangan, Kota Surabaya</p>
                    <a href="https://maps.google.com/?q=Masjid+Nasional+Al-Akbar+Surabaya" target="_blank" style="display: block; width: 100%; padding: 12px; border-radius: 12px; background: #c59b43; color: #060a17; font-weight: 700; font-size: 12px; text-transform: uppercase; text-decoration: none;">
                        📍 Buka Google Maps
                    </a>
                </div>

                <!-- Resepsi -->
                <div style="flex: 1; min-width: 280px; background: #0b1329; border: 1px solid rgba(197, 155, 67, 0.3); border-radius: 20px; padding: 36px 24px; text-align: center;">
                    <span style="display: inline-block; padding: 4px 16px; border-radius: 9999px; background: rgba(197, 155, 67, 0.15); border: 1px solid rgba(197, 155, 67, 0.3); color: #debc78; font-family: 'Cinzel', serif; font-size: 11px; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 16px;">
                        Resepsi Pernikahan
                    </span>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: #ffffff; margin: 0 0 6px 0;">Minggu, 15 Desember 2026</h3>
                    <p style="font-size: 13px; color: #debc78; font-weight: 600; margin: 0 0 20px 0;">Pukul 11.00 - 14.00 WIB</p>
                    <hr style="border: none; border-top: 1px dashed rgba(197, 155, 67, 0.2); margin: 16px 0;">
                    <h4 style="font-family: 'Playfair Display', serif; font-size: 16px; font-weight: 700; color: #f3e8cf; margin: 0 0 6px 0;">Grand Ballroom Hotel Majapahit</h4>
                    <p style="font-size: 12px; color: #94a3b8; line-height: 1.6; margin: 0 0 24px 0;">Jl. Tunjungan No. 65, Genteng, Kota Surabaya</p>
                    <a href="https://maps.google.com/?q=Hotel+Majapahit+Surabaya" target="_blank" style="display: block; width: 100%; padding: 12px; border-radius: 12px; background: #c59b43; color: #060a17; font-weight: 700; font-size: 12px; text-transform: uppercase; text-decoration: none;">
                        📍 Buka Google Maps
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. GALERI FOTO PREWEDDING -->
    <section style="padding: 70px 20px; background-color: #0b1329; text-align: center;">
        <div style="max-width: 900px; margin: 0 auto;">
            <p style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Momen Kenangan</p>
            <h2 style="font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: #ffffff; margin-bottom: 30px;">Galeri Foto Prewedding</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border: 1px solid rgba(197,155,67,0.25);">
                <img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=600&q=80" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border: 1px solid rgba(197,155,67,0.25);">
                <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border: 1px solid rgba(197,155,67,0.25);">
                <img src="https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=600&q=80" style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; border: 1px solid rgba(197,155,67,0.25);">
            </div>
        </div>
    </section>

    <!-- 7. AMPLOP DIGITAL (WEDDING GIFT) -->
    <section style="padding: 70px 20px; background-color: #060a17; text-align: center;">
        <div style="max-width: 500px; margin: 0 auto;">
            <p style="font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; color: #debc78; margin-bottom: 8px;">Tanda Kasih</p>
            <h2 style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #ffffff; margin-bottom: 12px;">Amplop Digital</h2>
            <p style="font-size: 13px; color: #94a3b8; line-height: 1.6; margin-bottom: 30px;">Doa restu Anda adalah hadiah terindah bagi kami. Namun jika ingin memberikan tanda kasih secara digital, Anda dapat melalui rekening di bawah ini:</p>

            <!-- Kartu BCA -->
            <div style="background: linear-gradient(135deg, #0b1329, #1e293b); border: 1px solid rgba(197, 155, 67, 0.4); border-radius: 20px; padding: 24px; text-align: left; margin-bottom: 18px; box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                    <span style="font-size: 18px; font-weight: 800; color: #60a5fa; font-family: sans-serif;">BCA</span>
                    <span style="font-size: 11px; text-transform: uppercase; color: #debc78; font-family: 'Cinzel', serif;">Kartu Digital</span>
                </div>
                <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; margin-bottom: 4px;">Nomor Rekening:</div>
                <div style="font-family: monospace; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 10px;">8290-1234-56</div>
                <div style="font-size: 12px; color: #cbd5e1;">Atas Nama: <strong style="color: #ffffff;">Dimas Prasetyo</strong></div>
            </div>

            <!-- Kartu Mandiri -->
            <div style="background: linear-gradient(135deg, #0b1329, #1e293b); border: 1px solid rgba(197, 155, 67, 0.4); border-radius: 20px; padding: 24px; text-align: left; box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                    <span style="font-size: 18px; font-weight: 800; color: #fbbf24; font-family: sans-serif;">MANDIRI</span>
                    <span style="font-size: 11px; text-transform: uppercase; color: #debc78; font-family: 'Cinzel', serif;">Kartu Digital</span>
                </div>
                <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; margin-bottom: 4px;">Nomor Rekening:</div>
                <div style="font-family: monospace; font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 10px;">1420-0987-6543</div>
                <div style="font-size: 12px; color: #cbd5e1;">Atas Nama: <strong style="color: #ffffff;">Anisa Rahmawati</strong></div>
            </div>
        </div>
    </section>

    <!-- 8. FOOTER / PENUTUP -->
    <footer style="padding: 60px 20px; background-color: #060a17; border-top: 1px solid rgba(197, 155, 67, 0.2); text-align: center;">
        <p style="font-size: 13px; color: #94a3b8; line-height: 1.6; max-width: 500px; margin: 0 auto 20px auto;">
            Terima kasih atas segala doa restu dan kehadiran Bapak/Ibu/Saudara/i di hari bahagia kami.
        </p>
        <p style="font-family: 'Playfair Display', serif; font-size: 14px; font-style: italic; color: #debc78; margin-bottom: 24px;">
            Wassalamu'alaikum Warahmatullahi Wabarakatuh
        </p>
        <div style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #ffffff; margin-bottom: 8px;">
            Dimas &amp; Anisa
        </div>
        <div style="font-size: 11px; color: #64748b;">
            Keluarga Besar Bpk. Ir. Bambang Soediro &bull; Keluarga Besar Bpk. Dr. H. Suryono
        </div>
    </footer>

</div>
HTML;

        // 1. Simpan ke Master Template
        $template = Template::where('slug', 'modern-minimalist-chic')->first();
        if ($template) {
            $template->update([
                'design_data' => $weddingHtml,
            ]);
        }

        // 2. Hubungkan ke Salinan Kerja pesanan ORD-202611-DEMO01
        $order = Order::where('order_number', 'ORD-202611-DEMO01')->first();
        if ($order) {
            if ($order->invitation) {
                $order->invitation->update([
                    'design_data' => $weddingHtml,
                    'published_html' => $weddingHtml,
                ]);
            } else {
                $order->invitation()->create([
                    'customer_id' => $order->customer_id,
                    'slug' => 'dimas-anisa-demo',
                    'title' => 'Undangan Dimas & Anisa',
                    'design_data' => $weddingHtml,
                    'published_html' => $weddingHtml,
                    'is_active' => true,
                ]);
            }
        }
    }
}
