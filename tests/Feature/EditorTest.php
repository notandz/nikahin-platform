<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Package;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EditorTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;
    protected Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::factory()->admin()->create();
        $this->customer = User::factory()->create([
            'role' => UserRole::Customer,
            'must_change_password' => false,
        ]);

        $package = Package::create([
            'name' => 'Paket Gold',
            'slug' => 'paket-gold',
            'price' => 200000,
            'is_active' => true,
        ]);

        $template = Template::create([
            'name' => 'Master Template',
            'slug' => 'master-template',
            'category' => 'Modern',
            'design_data' => json_encode(['components' => []]),
            'is_active' => true,
        ]);

        $order = Order::create([
            'customer_id' => $this->customer->id,
            'template_id' => $template->id,
            'package_id' => $package->id,
            'customer_name' => 'Faris & Zahra',
            'customer_whatsapp' => '081234567890',
            'total_amount' => 200000,
        ]);

        $this->invitation = $order->createWorkingCopyInvitation();
    }

    public function test_admin_can_access_visual_editor(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.editor', $this->invitation));

        $response->assertSuccessful();
        $response->assertSee('Visual Editor');
        $response->assertSee($this->invitation->title);
        $response->assertSee('initWeddingEditor');
    }

    public function test_customer_is_forbidden_from_accessing_visual_editor(): void
    {
        $response = $this->actingAs($this->customer)->get(route('admin.editor', $this->invitation));

        // Pelanggan mutlak dilarang mengakses editor
        $response->assertForbidden();
    }

    public function test_unauthenticated_user_cannot_access_visual_editor(): void
    {
        $response = $this->get(route('admin.editor', $this->invitation));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_save_design_and_create_version_history(): void
    {
        $newDesignData = json_encode([
            'components' => [
                ['type' => 'text', 'content' => 'Walimatul Ursy Faris & Zahra']
            ],
            'styles' => []
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('admin.editor.save', $this->invitation), [
            'design_data' => $newDesignData,
            'html' => '<div>Walimatul Ursy Faris & Zahra</div>',
            'css' => 'div { color: red; }',
            'summary' => 'Revisi nama mempelai dan warna font',
        ]);

        $response->assertSuccessful();
        $response->assertJson([
            'success' => true,
            'version_number' => 1,
        ]);

        // Verifikasi database
        $this->assertDatabaseHas('invitation_versions', [
            'invitation_id' => $this->invitation->id,
            'version_number' => 1,
            'change_summary' => 'Revisi nama mempelai dan warna font',
        ]);

        $freshInvitation = $this->invitation->fresh();
        $this->assertEquals($newDesignData, $freshInvitation->design_data);
        $this->assertEquals('<div>Walimatul Ursy Faris & Zahra</div>', $freshInvitation->published_html);

        // Simpan versi kedua
        $secondDesignData = json_encode(['components' => ['updated' => true]]);
        $secondResponse = $this->actingAs($this->admin)->postJson(route('admin.editor.save', $this->invitation), [
            'design_data' => $secondDesignData,
            'summary' => 'Perubahan kedua',
        ]);

        $secondResponse->assertJson([
            'success' => true,
            'version_number' => 2,
        ]);

        $this->assertEquals(2, $this->invitation->versions()->count());
    }

    public function test_admin_can_upload_media_asset(): void
    {
        $fakeImage = UploadedFile::fake()->image('wedding-cover.webp', 800, 600);

        $response = $this->actingAs($this->admin)->postJson(route('admin.editor.upload', $this->invitation), [
            'files' => [$fakeImage],
        ]);

        $response->assertSuccessful();
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'src', 'name', 'type'],
            ]
        ]);

        // Pastikan URL bersifat root-relative (/storage/...) agar tampil di semua port/host
        $uploadedSrc = $response->json('data.0.src');
        $this->assertStringStartsWith('/storage/invitations/' . $this->invitation->id . '/', $uploadedSrc);

        $this->assertDatabaseHas('invitation_media', [
            'invitation_id' => $this->invitation->id,
            'original_name' => 'wedding-cover.webp',
            'file_type' => 'image',
        ]);
    }

    public function test_invalid_file_extension_is_rejected(): void
    {
        $fakeScript = UploadedFile::fake()->create('malicious.php', 100);

        $response = $this->actingAs($this->admin)->postJson(route('admin.editor.upload', $this->invitation), [
            'files' => [$fakeScript],
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseMissing('invitation_media', [
            'original_name' => 'malicious.php',
        ]);
    }

    public function test_admin_can_load_historical_version(): void
    {
        $version = $this->invitation->saveNewVersion(
            json_encode(['version' => '1.0']),
            $this->admin,
            'Versi Awal'
        );

        $response = $this->actingAs($this->admin)->getJson(
            route('admin.editor.version', [$this->invitation, $version])
        );

        $response->assertSuccessful();
        $response->assertJson([
            'version_number' => 1,
            'summary' => 'Versi Awal',
        ]);
    }

    public function test_save_strips_outer_body_tags_from_compiled_html(): void
    {
        $response = $this->actingAs($this->admin)->postJson(route('admin.editor.save', $this->invitation), [
            'design_data' => json_encode(['pages' => []]),
            'html' => '<body id="i123"><div id="wedding-invitation">Halo</div></body>',
            'css' => '#wedding-invitation { color: white; }',
        ]);

        $response->assertSuccessful();
        $this->assertEquals('<div id="wedding-invitation">Halo</div>', $this->invitation->fresh()->published_html);
    }

    public function test_load_version_supports_raw_html_snapshot(): void
    {
        $rawHtml = '<div id="wedding-invitation"><h1>Versi HTML Mentah</h1></div>';
        $version = $this->invitation->saveNewVersion($rawHtml, $this->admin, 'Snapshot HTML');

        $response = $this->actingAs($this->admin)->getJson(
            route('admin.editor.version', [$this->invitation, $version])
        );

        $response->assertSuccessful();
        $response->assertJson([
            'version_number' => 1,
            'design_data' => $rawHtml,
        ]);
    }

    public function test_editor_source_contains_all_blueprint_component_blocks(): void
    {
        $editorJs = file_get_contents(resource_path('js/editor.js'));

        // Kategori 1: Sampul & Sistem (Audio player dipindahkan ke Global Settings agar tidak masuk ke kanvas elemen)
        $this->assertStringContainsString("bm.add('block-cover-gate'", $editorJs);
        $this->assertStringNotContainsString("bm.add('block-audio-player'", $editorJs);
        $this->assertStringContainsString("bm.add('block-bottom-nav'", $editorJs);
        $this->assertStringContainsString("bm.add('block-hero-header'", $editorJs);

        // Kategori 2: Konten Acara & Pasangan
        $this->assertStringContainsString("bm.add('block-greeting-quote'", $editorJs);
        $this->assertStringContainsString("bm.add('block-couple-profile'", $editorJs);
        $this->assertStringContainsString("bm.add('block-event-schedule'", $editorJs);
        $this->assertStringContainsString("bm.add('block-countdown'", $editorJs);
        $this->assertStringContainsString("bm.add('block-live-streaming'", $editorJs);

        // Kategori 3: Media & Cerita
        $this->assertStringContainsString("bm.add('block-gallery-grid'", $editorJs);
        $this->assertStringContainsString("bm.add('block-video-film'", $editorJs);
        $this->assertStringContainsString("bm.add('block-love-story'", $editorJs);

        // Kategori 4: Interaktif & Kado
        $this->assertStringContainsString("bm.add('block-digital-gift'", $editorJs);
        $this->assertStringContainsString("bm.add('block-qris-code'", $editorJs);
        $this->assertStringContainsString("bm.add('block-rsvp-form'", $editorJs);
        $this->assertStringContainsString("bm.add('block-closing-footer'", $editorJs);

        // Kategori 5: Dekorasi & Bentuk
        $this->assertStringContainsString("bm.add('deco-corner-ornament'", $editorJs);
        $this->assertStringContainsString("bm.add('shape-divider'", $editorJs);

        // Kategori 6: Elemen Dasar
        $this->assertStringContainsString("bm.add('basic-heading'", $editorJs);
        $this->assertStringContainsString("bm.add('basic-text'", $editorJs);
        $this->assertStringContainsString("bm.add('basic-image'", $editorJs);
        $this->assertStringContainsString("bm.add('basic-button'", $editorJs);
    }

    public function test_editor_has_global_music_settings_and_dynamic_inspector_panels(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.editor', $this->invitation));
        $response->assertStatus(200);

        // Memastikan modal musik global dan inspector dinamis hadir
        $response->assertSee('music-settings-modal', false);
        $response->assertSee('insp-sec-countdown', false);
        $response->assertSee('insp-sec-bank', false);
        $response->assertSee('insp-sec-video', false);
        $response->assertSee('insp-sec-gallery', false);
        $response->assertSee('insp-gallery-count-slider', false);
        $response->assertSee('insp-img-pos-y', false);
        $response->assertSee('insp-img-pos-x', false);
        $response->assertSee('data-focal-pos', false);
        $response->assertSee('insp-sec-animation', false);
        $response->assertSee('insp-anim-type', false);
        $response->assertSee('btnOpenMusicModal', false);

        // Memastikan Controller dapat menyimpan meta_data musik global
        $savePayload = [
            'design_data' => ['pages' => []],
            'html' => '<section id="sampul"><h1>Save Test</h1></section>',
            'css' => 'h1 { color: red; }',
            'meta_data' => [
                'music' => [
                    'enabled' => true,
                    'autoplay' => true,
                    'source' => 'custom',
                    'url' => 'https://soundcloud.com/artist/romantic-track',
                    'position' => 'bottom-right',
                ],
            ],
        ];

        $saveResponse = $this->actingAs($this->admin)->postJson(
            route('admin.editor.save', $this->invitation),
            $savePayload
        );

        $saveResponse->assertStatus(200);
        $saveResponse->assertJson(['success' => true]);

        $this->invitation->refresh();
        $this->assertIsArray($this->invitation->meta_data);
        $this->assertEquals('https://soundcloud.com/artist/romantic-track', $this->invitation->meta_data['music']['url']);
        $this->assertTrue($this->invitation->meta_data['music']['autoplay']);
    }
}
