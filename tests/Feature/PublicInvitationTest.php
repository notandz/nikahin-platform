<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Order;
use App\Models\Package;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicInvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_wedding_demo_template_can_be_rendered(): void
    {
        $response = $this->get(route('demo.wedding'));

        $response->assertSuccessful();
        $response->assertSee('Dimas &amp; Anisa', false);
        $response->assertSee('Walimatul Ursy');
        $response->assertSee('QS. Ar-Rum : 21');
        $response->assertSee('Grand Ballroom Hotel Majapahit');
        $response->assertSee('Buka Undangan');
    }

    public function test_guest_name_personalization_in_wedding_template(): void
    {
        $response = $this->get('/demo/wedding-elegance?to=Bpk.+Joko+Widodo');

        $response->assertSuccessful();
        $response->assertSee('Bpk. Joko Widodo');
    }

    public function test_public_invitation_route_by_slug(): void
    {
        $package = Package::create(['name' => 'Gold', 'slug' => 'gold', 'price' => 150000]);
        $template = Template::create(['name' => 'Royal', 'slug' => 'royal', 'category' => 'Tradisional']);
        $order = Order::create([
            'template_id' => $template->id,
            'package_id' => $package->id,
            'customer_name' => 'Dimas & Anisa',
            'customer_whatsapp' => '081234567890',
            'total_amount' => 150000,
        ]);
        $invitation = $order->createWorkingCopyInvitation();

        $response = $this->get('/u/' . $invitation->slug);

        $response->assertSuccessful();
        $response->assertSee('Dimas &amp; Anisa', false);
    }

    public function test_public_invitation_renders_saved_editor_html_and_css_with_guest_name(): void
    {
        $package = Package::create(['name' => 'Gold', 'slug' => 'gold-2', 'price' => 150000]);
        $template = Template::create(['name' => 'Royal', 'slug' => 'royal-2', 'category' => 'Tradisional']);
        $order = Order::create([
            'template_id' => $template->id,
            'package_id' => $package->id,
            'customer_name' => 'Raka & Nadia',
            'customer_whatsapp' => '081234567890',
            'total_amount' => 150000,
        ]);
        $invitation = $order->createWorkingCopyInvitation();
        $invitation->update([
            'published_html' => '<h1>Raka &amp; Nadia</h1><div>Tamu Undangan Yang Berbahagia</div>',
            'published_css' => 'h1 { color: #debc78; }',
        ]);

        $response = $this->get('/u/' . $invitation->slug . '?to=Ibu+Siti+Aminah');

        $response->assertSuccessful();
        $response->assertSee('Raka &amp; Nadia', false);
        $response->assertSee('Ibu Siti Aminah');
        $response->assertSee('h1 { color: #debc78; }', false);
    }

    public function test_ascarya_inspired_themes_can_be_rendered_via_demo_slug(): void
    {
        $this->seed(\Database\Seeders\WeddingTemplateSeeder::class);

        // Uji Tema 06: Obsidian Midnight Gold
        $resObsidian = $this->get('/demo/obsidian-midnight-gold');
        $resObsidian->assertSuccessful();
        $resObsidian->assertSee('data-el-type="root"', false);
        $resObsidian->assertSee('Bagus &amp; Santi', false);
        $resObsidian->assertSee('Bagus Surya Darma');
        $resObsidian->assertSee('Santi Purnama Dewi');

        // Uji Tema 03: Champagne Ivory
        $resChampagne = $this->get('/demo/champagne-ivory-botanical');
        $resChampagne->assertSuccessful();
        $resChampagne->assertSee('Wahyu Pradipta');
        $resChampagne->assertSee('Ika Kartika Sari');

        // Uji Tema 08: Crimson Royal Velvet
        $resCrimson = $this->get('/demo/crimson-royal-velvet');
        $resCrimson->assertSuccessful();
        $resCrimson->assertSee('Bagus Wicaksono');
        $resCrimson->assertSee('Sekar Kinanti');

        // Uji Tema 10: Earthy Terracotta
        $resBoho = $this->get('/demo/earthy-terracotta-sand');
        $resBoho->assertSuccessful();
        $resBoho->assertSee('Wayan Eri');
        $resBoho->assertSee('Yunita Lestari');
    }

    public function test_ascarya_theme_demo_personalizes_guest_name(): void
    {
        $this->seed(\Database\Seeders\WeddingTemplateSeeder::class);

        $response = $this->get('/demo/obsidian-midnight-gold?to=Bpk.+Prabowo+Subianto');
        $response->assertSuccessful();
        $response->assertSee('Bpk. Prabowo Subianto');
        $response->assertDontSee('Tamu Undangan Yang Berbahagia');
    }

    public function test_all_catalog_themes_adhere_to_builder_rules(): void
    {
        $themes = \App\Services\TemplateCatalogService::getThemes();

        foreach ($themes as $slug => $themeConfig) {
            $html = \App\Services\TemplateCatalogService::buildHtml($themeConfig);

            // 1. Verifikasi tipe-tipe elemen baku sesuai docs/09-builder-rules.md
            $this->assertStringContainsString('data-el-type="root"', $html, "Theme {$slug} missing root");
            $this->assertStringContainsString('data-el-type="section"', $html, "Theme {$slug} missing section");
            $this->assertStringContainsString('data-el-type="card"', $html, "Theme {$slug} missing card");
            $this->assertStringContainsString('data-el-type="text"', $html, "Theme {$slug} missing text");
            $this->assertStringContainsString('data-el-type="button"', $html, "Theme {$slug} missing button");
            $this->assertStringContainsString('data-el-type="image"', $html, "Theme {$slug} missing image");
            $this->assertStringContainsString('data-el-type="decoration"', $html, "Theme {$slug} missing decoration");
            $this->assertStringContainsString('data-el-type="shape"', $html, "Theme {$slug} missing shape");

            // 2. Verifikasi ornamen melayang memiliki atribut posisi
            $this->assertStringContainsString('data-pos-x=', $html);
            $this->assertStringContainsString('data-pos-y=', $html);
            $this->assertStringContainsString('data-rotate=', $html);

            // 3. Verifikasi ketiadaan tag <body> luar
            $this->assertDoesNotMatchRegularExpression('/^\s*<body/i', $html);
        }
    }

    public function test_public_invitation_renders_floating_music_widget_and_handles_meta_data(): void
    {
        $package = Package::create(['name' => 'Music Test Pack', 'slug' => 'music-pack-' . uniqid(), 'price' => 150000]);
        $template = Template::create(['name' => 'Music Template', 'slug' => 'music-tmpl-' . uniqid(), 'category' => 'Modern']);
        $order = Order::create([
            'template_id' => $template->id,
            'package_id' => $package->id,
            'customer_name' => 'Dimas & Anisa',
            'customer_whatsapp' => '081234567890',
            'total_amount' => 150000,
        ]);

        // 1. Uji pemutar musik aktif standar (Preset Mixkit MP3)
        $invitation = $order->createWorkingCopyInvitation();
        $invitation->update([
            'status' => 'published',
            'published_html' => '<section id="sampul"><h1>Undangan Dimas &amp; Anisa</h1></section>',
            'published_css' => 'h1 { color: #fff; }',
            'meta_data' => [
                'music' => [
                    'enabled' => true,
                    'autoplay' => true,
                    'source' => 'preset',
                    'url' => 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3',
                    'position' => 'bottom-right',
                ],
            ],
        ]);

        $res = $this->get('/u/' . $invitation->slug);
        $res->assertSuccessful();
        $res->assertSee('wedding-floating-music', false);
        $res->assertSee('btn-music-toggle', false);
        $res->assertSee('wedding-audio', false);
        $res->assertSee('https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3', false);
        $res->assertSee('wedding-locked', false);
        $res->assertSee('data-aos', false);
        $res->assertSee('openInvitation', false);

        // 2. Uji jika musik dimatikan (enabled = false)
        $invitation->update([
            'meta_data' => [
                'music' => [
                    'enabled' => false,
                ],
            ],
        ]);

        $resDisabled = $this->get('/u/' . $invitation->slug);
        $resDisabled->assertSuccessful();
        $resDisabled->assertDontSee('id="wedding-floating-music"', false);
        $resDisabled->assertDontSee('class="btn-music-toggle"', false);
        $resDisabled->assertDontSee('<audio id="wedding-audio"', false);

        // 3. Uji jika menggunakan SoundCloud
        $invitation->update([
            'meta_data' => [
                'music' => [
                    'enabled' => true,
                    'autoplay' => false,
                    'source' => 'custom',
                    'url' => 'https://soundcloud.com/wedding-tunes/romantic-acoustic',
                    'position' => 'bottom-left',
                ],
            ],
        ]);

        $resSC = $this->get('/u/' . $invitation->slug);
        $resSC->assertSuccessful();
        $resSC->assertSee('sc-widget', false);
        $resSC->assertSee('left: 20px;', false);
    }

    public function test_public_invitation_replaces_guest_placeholder_and_falls_back_empty_music_url(): void
    {
        $package = Package::create(['name' => 'Gold', 'slug' => 'gold-4', 'price' => 150000]);
        $template = Template::create(['name' => 'Royal', 'slug' => 'royal-4', 'category' => 'Modern']);
        $order = Order::create([
            'template_id' => $template->id,
            'package_id' => $package->id,
            'customer_name' => 'Budi & Sari',
            'customer_whatsapp' => '081234567890',
            'total_amount' => 150000,
        ]);
        $invitation = $order->createWorkingCopyInvitation();
        $invitation->update([
            'published_html' => '<section id="sampul"><div class="guest">{{guest_name}}</div></section>',
            'published_css' => '#g1 { grid-template-columns: repeat(12, 1fr); }',
            'meta_data' => [
                'music' => [
                    'enabled' => true,
                    'autoplay' => true,
                    'url' => '',
                    'position' => 'bottom-right',
                ],
            ],
        ]);

        // Tanpa ?to= tidak boleh muncul raw {{guest_name}} di HTML konten
        $resDefault = $this->get('/u/' . $invitation->slug);
        $resDefault->assertSuccessful();
        $resDefault->assertSee('<div class="guest">Tamu Undangan Yang Berbahagia</div>', false);
        // Empty url harus fallback ke default MP3, bukan src=""
        $resDefault->assertSee('https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3', false);
        // Mobile gallery CSS harus berada SETELAH compiled CSS agar tidak tertimpa selector ID
        $content = $resDefault->getContent();
        $this->assertGreaterThan(
            strpos($content, '#g1 { grid-template-columns: repeat(12, 1fr); }'),
            strpos($content, '[data-gallery-grid][data-gallery-count="3"]')
        );

        // Dengan ?to= harus terisi nama tamu ter-escape
        $resGuest = $this->get('/u/' . $invitation->slug . '?to=Dr.+Andi+Wijaya');
        $resGuest->assertSuccessful();
        $resGuest->assertSee('<div class="guest">Dr. Andi Wijaya</div>', false);
    }
}
