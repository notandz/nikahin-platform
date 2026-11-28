<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Package;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerGuestTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;
    protected User $otherCustomer;
    protected Order $order;
    protected Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create([
            'role' => UserRole::Customer,
            'must_change_password' => false,
        ]);

        $this->otherCustomer = User::factory()->create([
            'role' => UserRole::Customer,
            'must_change_password' => false,
        ]);

        $package = Package::create([
            'name' => 'Paket Gold Test',
            'slug' => 'paket-gold-test',
            'price' => 250000,
            'max_photos' => 10,
            'max_revisions' => 3,
            'is_active' => true,
        ]);

        $template = Template::create([
            'name' => 'Template Sakral',
            'slug' => 'template-sakral',
            'category' => 'Modern',
            'design_data' => json_encode(['pages' => []]),
            'is_active' => true,
        ]);

        $this->order = Order::create([
            'customer_id' => $this->customer->id,
            'template_id' => $template->id,
            'package_id' => $package->id,
            'customer_name' => 'Rangga & Cinta',
            'customer_whatsapp' => '08123456789',
            'total_amount' => 250000,
            'payment_status' => PaymentStatus::Paid,
            'order_status' => OrderStatus::InProgress,
        ]);

        $this->invitation = $this->order->createWorkingCopyInvitation();
    }

    public function test_customer_can_access_dashboard_and_see_their_order_and_invitation(): void
    {
        $response = $this->actingAs($this->customer)->get('/customer');
        $response->assertSuccessful();
        $response->assertSee('Dashboard Pengantin');
        $response->assertSee('Rangga & Cinta');
        $response->assertSee($this->order->order_number);
        $response->assertSee($this->invitation->slug);
    }

    public function test_customer_without_order_sees_friendly_empty_state(): void
    {
        $response = $this->actingAs($this->otherCustomer)->get('/customer');
        $response->assertSuccessful();
        $response->assertSee('Pesanan Belum Ditemukan');
    }

    public function test_customer_cannot_manipulate_other_customers_invitation_guests(): void
    {
        // otherCustomer mencoba menambahkan tamu ke undangan milik customer -> Harusnya 403 Forbidden!
        $response = $this->actingAs($this->otherCustomer)->post('/customer/guests', [
            'invitation_id' => $this->invitation->id,
            'name' => 'Penyusup Liar',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('guests', [
            'name' => 'Penyusup Liar',
        ]);
    }

    public function test_customer_can_add_single_guest_and_it_generates_correct_personal_url(): void
    {
        $response = $this->actingAs($this->customer)->post('/customer/guests', [
            'invitation_id' => $this->invitation->id,
            'name' => 'Bpk. Bambang & Istri',
            'phone' => '081298765432',
            'category' => 'VIP',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('guests', [
            'invitation_id' => $this->invitation->id,
            'name' => 'Bpk. Bambang & Istri',
            'category' => 'VIP',
        ]);

        $guest = Guest::where('name', 'Bpk. Bambang & Istri')->first();
        $this->assertNotNull($guest);

        // Verifikasi URL personal
        $expectedSlug = $this->invitation->slug;
        $this->assertStringContainsString('/u/' . $expectedSlug . '?to=Bpk.+Bambang+%26+Istri', $guest->personal_invitation_url);

        // Verifikasi link WhatsApp
        $waUrl = $guest->getWhatsAppShareUrl();
        $this->assertStringContainsString('api.whatsapp.com/send?phone=6281298765432', $waUrl);
    }

    public function test_customer_can_bulk_import_guests_from_multiline_text(): void
    {
        $multilineText = "Keluarga Besar Bpk. Handoko\nIbu Hj. Maryam\nSahabat Doni Wijaya";

        $response = $this->actingAs($this->customer)->post('/customer/guests/bulk', [
            'invitation_id' => $this->invitation->id,
            'names' => $multilineText,
            'category' => 'Keluarga',
        ]);

        $response->assertRedirect();
        $this->assertEquals(3, Guest::where('invitation_id', $this->invitation->id)->count());
        $this->assertDatabaseHas('guests', ['name' => 'Keluarga Besar Bpk. Handoko', 'category' => 'Keluarga']);
        $this->assertDatabaseHas('guests', ['name' => 'Ibu Hj. Maryam', 'category' => 'Keluarga']);
        $this->assertDatabaseHas('guests', ['name' => 'Sahabat Doni Wijaya', 'category' => 'Keluarga']);
    }

    public function test_customer_can_toggle_sent_status_and_delete_guest(): void
    {
        $guest = Guest::create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Tamu Percobaan',
            'is_sent' => false,
        ]);

        // Toggle sent
        $response = $this->actingAs($this->customer)->patch("/customer/guests/{$guest->id}/toggle-sent");
        $response->assertRedirect();
        $this->assertTrue($guest->fresh()->is_sent);
        $this->assertNotNull($guest->fresh()->sent_at);

        // Delete guest
        $deleteResponse = $this->actingAs($this->customer)->delete("/customer/guests/{$guest->id}");
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('guests', ['id' => $guest->id]);
    }
}
