<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Package;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Super Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@undangan.local'],
            [
                'name' => 'Super Administrator',
                'phone' => '081234567890',
                'password' => Hash::make('Admin#2026!'),
                'role' => UserRole::Admin,
                'must_change_password' => false,
                'email_verified_at' => now(),
            ]
        );

        // 2. Akun Pelanggan default
        $customer = User::updateOrCreate(
            ['email' => 'pelanggan@undangan.local'],
            [
                'name' => 'Pelanggan Uji Coba',
                'phone' => '081987654321',
                'password' => Hash::make('PasswordAwal123!'),
                'role' => UserRole::Customer,
                'must_change_password' => true,
                'email_verified_at' => now(),
            ]
        );

        // 3. Paket Layanan Default
        $pkgBronze = Package::updateOrCreate(
            ['slug' => 'paket-bronze'],
            [
                'name' => 'Paket Bronze (Ekonomis)',
                'price' => 99000,
                'max_photos' => 5,
                'max_revisions' => 1,
                'has_music' => true,
                'has_rsvp' => false,
                'has_guestbook' => false,
                'is_active' => true,
            ]
        );

        $pkgSilver = Package::updateOrCreate(
            ['slug' => 'paket-silver'],
            [
                'name' => 'Paket Silver (Favorit)',
                'price' => 149000,
                'max_photos' => 15,
                'max_revisions' => 3,
                'has_music' => true,
                'has_rsvp' => true,
                'has_guestbook' => true,
                'is_active' => true,
            ]
        );

        $pkgGold = Package::updateOrCreate(
            ['slug' => 'paket-gold'],
            [
                'name' => 'Paket Gold (Eksklusif)',
                'price' => 249000,
                'max_photos' => 30,
                'max_revisions' => 5,
                'has_music' => true,
                'has_rsvp' => true,
                'has_guestbook' => true,
                'is_active' => true,
            ]
        );

        // 4. Master Template Default
        $tplModern = Template::updateOrCreate(
            ['slug' => 'modern-minimalist-chic'],
            [
                'name' => 'Modern Minimalist Chic',
                'category' => 'Modern',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80',
                'demo_url' => '/demo/modern-minimalist',
                'design_data' => json_encode([
                    'pages' => [
                        [
                            'component' => [
                                'type' => 'wrapper',
                                'components' => [
                                    ['type' => 'text', 'content' => 'The Wedding Celebration'],
                                    ['type' => 'text', 'content' => 'Dimas & Anisa'],
                                ]
                            ]
                        ]
                    ],
                    'styles' => []
                ]),
                'is_active' => true,
            ]
        );

        $tplJavanese = Template::updateOrCreate(
            ['slug' => 'royal-javanese-elegance'],
            [
                'name' => 'Royal Javanese Elegance',
                'category' => 'Tradisional',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=600&q=80',
                'demo_url' => '/demo/royal-javanese',
                'design_data' => json_encode([
                    'pages' => [
                        [
                            'component' => [
                                'type' => 'wrapper',
                                'components' => [
                                    ['type' => 'text', 'content' => 'Pawiwahan Ageng'],
                                    ['type' => 'text', 'content' => 'Raden Mas Bagus & Dyah Ayu Sekar'],
                                ]
                            ]
                        ]
                    ],
                    'styles' => []
                ]),
                'is_active' => true,
            ]
        );

        $tplIslamic = Template::updateOrCreate(
            ['slug' => 'islamic-floral-grace'],
            [
                'name' => 'Islamic Floral Grace',
                'category' => 'Islami',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80',
                'demo_url' => '/demo/islamic-floral',
                'design_data' => json_encode([
                    'pages' => [
                        [
                            'component' => [
                                'type' => 'wrapper',
                                'components' => [
                                    ['type' => 'text', 'content' => 'Walimatul Ursy'],
                                    ['type' => 'text', 'content' => 'Faris & Zahra'],
                                ]
                            ]
                        ]
                    ],
                    'styles' => []
                ]),
                'is_active' => true,
            ]
        );

        // 5. Pesanan Contoh
        $order = Order::updateOrCreate(
            ['order_number' => 'ORD-202611-DEMO01'],
            [
                'customer_id' => $customer->id,
                'template_id' => $tplModern->id,
                'package_id' => $pkgSilver->id,
                'customer_name' => 'Dimas & Anisa',
                'customer_whatsapp' => '081987654321',
                'total_amount' => $pkgSilver->price,
                'payment_status' => PaymentStatus::Unpaid,
                'order_status' => OrderStatus::PendingPayment,
                'notes' => 'Pesanan uji coba alur pembayaran dan pembuatan working copy.',
            ]
        );

        // Buat materi pesanan dasar
        $order->material()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'event_type' => 'wedding',
                'bride_name' => 'Anisa Rahmawati',
                'groom_name' => 'Dimas Prasetyo',
                'event_dates' => [
                    'akad' => '2026-12-15 08:00',
                    'resepsi' => '2026-12-15 11:00',
                ],
                'locations' => [
                    'venue' => 'Grand Ballroom Hotel Majapahit',
                    'maps_url' => 'https://maps.google.com/?q=Hotel+Majapahit',
                ],
                'custom_text' => 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu...',
                'is_complete' => true,
            ]
        );

        // 6. Hubungkan Desain Wedding Template Nyata
        $this->call(WeddingTemplateSeeder::class);
    }
}
