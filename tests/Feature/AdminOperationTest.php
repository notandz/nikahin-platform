<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Package;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOperationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;
    protected Package $package;
    protected Template $template;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->customer = User::factory()->create([
            'role' => UserRole::Customer,
            'must_change_password' => false,
        ]);

        $this->package = Package::create([
            'name' => 'Paket Silver Test',
            'slug' => 'paket-silver-test',
            'price' => 150000,
            'max_photos' => 10,
            'max_revisions' => 3,
            'has_music' => true,
            'has_rsvp' => true,
            'has_guestbook' => true,
            'is_active' => true,
        ]);

        $this->template = Template::create([
            'name' => 'Template Minimalist Test',
            'slug' => 'template-minimalist-test',
            'category' => 'Modern',
            'design_data' => json_encode(['version' => '1.0', 'content' => 'Master Content']),
            'is_active' => true,
        ]);
    }

    public function test_admin_can_access_filament_panel(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');
        $response->assertSuccessful();
    }

    public function test_customer_cannot_access_filament_panel(): void
    {
        $response = $this->actingAs($this->customer)->get('/admin');
        $response->assertForbidden();
    }

    public function test_order_can_be_created_with_generated_order_number(): void
    {
        $order = Order::create([
            'customer_id' => $this->customer->id,
            'template_id' => $this->template->id,
            'package_id' => $this->package->id,
            'customer_name' => 'Budi & Melati',
            'customer_whatsapp' => '08123456789',
            'total_amount' => $this->package->price,
        ]);

        $this->assertNotEmpty($order->order_number);
        $this->assertStringStartsWith('ORD-', $order->order_number);
        $this->assertEquals(PaymentStatus::Unpaid, $order->payment_status);
        $this->assertEquals(OrderStatus::PendingPayment, $order->order_status);
    }

    public function test_admin_can_manually_verify_payment(): void
    {
        $order = Order::create([
            'customer_id' => $this->customer->id,
            'template_id' => $this->template->id,
            'package_id' => $this->package->id,
            'customer_name' => 'Budi & Melati',
            'customer_whatsapp' => '08123456789',
            'total_amount' => 150000,
        ]);

        $this->assertEquals(PaymentStatus::Unpaid, $order->payment_status);

        // Verifikasi pembayaran oleh admin
        $order->verifyPayment($this->admin);

        $fresh = $order->fresh();
        $this->assertEquals(PaymentStatus::Paid, $fresh->payment_status);
        $this->assertEquals(OrderStatus::Paid, $fresh->order_status);
        $this->assertEquals($this->admin->id, $fresh->payment_verified_by);
        $this->assertNotNull($fresh->payment_verified_at);
    }

    public function test_creating_working_copy_clones_master_template_without_mutating_master(): void
    {
        $originalMasterData = json_encode(['version' => '1.0', 'content' => 'Original Master Data']);

        $template = Template::create([
            'name' => 'Template Sakral',
            'slug' => 'template-sakral',
            'category' => 'Tradisional',
            'design_data' => $originalMasterData,
            'is_active' => true,
        ]);

        $order = Order::create([
            'customer_id' => $this->customer->id,
            'template_id' => $template->id,
            'package_id' => $this->package->id,
            'customer_name' => 'Bayu & Citra',
            'customer_whatsapp' => '08123456789',
            'total_amount' => 150000,
        ]);

        // Buat salinan kerja undangan
        $invitation = $order->createWorkingCopyInvitation();

        $this->assertNotNull($invitation);
        $this->assertEquals($order->id, $invitation->order_id);
        $this->assertEquals($originalMasterData, $invitation->design_data);
        $this->assertEquals(OrderStatus::InProgress, $order->fresh()->order_status);

        // Modifikasi data desain pada salinan kerja pesanan
        $modifiedCustomerData = json_encode(['version' => '1.0', 'content' => 'Customized for Bayu & Citra']);
        $invitation->update(['design_data' => $modifiedCustomerData]);

        // Verifikasi mutlak: Master template TETAP utuh dan TIDAK TERPENGARUH!
        $this->assertEquals($originalMasterData, $template->fresh()->design_data);
        $this->assertEquals($modifiedCustomerData, $invitation->fresh()->design_data);

        // Verifikasi idempotensi: memanggil createWorkingCopy kembali tidak membuat duplikat
        $invitationSecondCall = $order->createWorkingCopyInvitation();
        $this->assertEquals($invitation->id, $invitationSecondCall->id);
    }

    public function test_admin_can_access_filament_orders_and_create_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/orders');
        $response->assertSuccessful();

        $createResponse = $this->actingAs($this->admin)->get('/admin/orders/create');
        $createResponse->assertSuccessful();
    }

    public function test_admin_can_access_filament_templates_and_create_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/templates');
        $response->assertSuccessful();

        $createResponse = $this->actingAs($this->admin)->get('/admin/templates/create');
        $createResponse->assertSuccessful();
    }

    public function test_admin_can_access_filament_packages_and_create_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/packages');
        $response->assertSuccessful();

        $createResponse = $this->actingAs($this->admin)->get('/admin/packages/create');
        $createResponse->assertSuccessful();
    }

    public function test_admin_can_access_filament_invitations_and_users(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/invitations');
        $response->assertSuccessful();

        $usersResponse = $this->actingAs($this->admin)->get('/admin/users');
        $usersResponse->assertSuccessful();
    }

    public function test_filament_dashboard_renders_stats_and_latest_orders_widgets(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');
        $response->assertSuccessful();
        $response->assertSee('NikahYuk Studio');

        \Livewire\Livewire::actingAs($this->admin)
            ->test(\App\Filament\Widgets\StatsOverviewWidget::class)
            ->assertSuccessful()
            ->assertSee('Total Pesanan')
            ->assertSee('Omset Terverifikasi')
            ->assertSee('Undangan Aktif');

        \Livewire\Livewire::actingAs($this->admin)
            ->test(\App\Filament\Widgets\LatestOrdersWidget::class)
            ->assertSuccessful();
    }
}
