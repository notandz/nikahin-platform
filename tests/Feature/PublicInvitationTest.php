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
}
