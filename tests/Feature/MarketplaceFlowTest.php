<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_and_catalog_filters_work(): void
    {
        $this->seed();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('RasaKantor')
            ->assertSee('Dapur Nusantara Mandiri')
            ->assertSee('Ferdiansyah')
            ->assertSee('https://wa.me/6285972978367', false)
            ->assertSee('Taman Pesona Taktakan Blok A7 No. 10')
            ->assertSee('https://maps.app.goo.gl/owrDrHLNRewQcNx3A', false)
            ->assertSee('chatbotWidget')
            ->assertDontSee('/akses-portal', false);

        $this->get('/login')->assertNotFound();
        $this->get('/akses-portal')->assertOk()->assertDontSee('password123');

        $this->get(route('catalog', ['lokasi' => 'Bandung', 'jenis_makanan' => 'Nasi Box']))
            ->assertOk()
            ->assertSee('Nasi Box Ayam Bakar Taliwang');
    }

    public function test_merchant_registration_profile_and_menu_crud_flow(): void
    {
        Storage::fake('public');

        $registerResponse = $this->post(route('register.merchant.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi.katering@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'company_name' => 'Katering Berkah Rasa',
            'city' => 'Serang',
            'address' => 'Jl. Raya Serang No. 10',
            'contact_phone' => '081299998888',
            'specialty' => 'Nasi Box',
            'min_order_portions' => 10,
            'description' => 'Katering makan siang perusahaan terpercaya.',
        ]);

        $registerResponse->assertRedirect(route('merchant.dashboard'));
        $this->assertAuthenticated();

        $merchant = Merchant::where('company_name', 'Katering Berkah Rasa')->firstOrFail();

        // Update profile
        $this->put(route('merchant.profile.update'), [
            'pic_name' => 'Budi Santoso',
            'company_name' => 'Katering Berkah Rasa Nusantara',
            'city' => 'Serang',
            'address' => 'Jl. Raya Serang No. 12',
            'contact_phone' => '081299998888',
            'contact_email' => 'budi.katering@example.com',
            'specialty' => 'Nasi Box',
            'min_order_portions' => 15,
            'description' => 'Deskripsi terbaru.',
            'is_active' => '1',
        ])->assertRedirect(route('merchant.profile.edit'));

        $this->assertDatabaseHas('merchants', [
            'id' => $merchant->id,
            'company_name' => 'Katering Berkah Rasa Nusantara',
            'min_order_portions' => 15,
        ]);

        // Create menu with image
        $photo = UploadedFile::fake()->image('ayam.jpg', 640, 480);
        $this->post(route('merchant.menus.store'), [
            'name' => 'Nasi Box Rendang Spesial',
            'food_type' => 'Nasi Box',
            'description' => 'Rendang empuk dengan nasi hangat dan sambal hijau.',
            'price' => 38000,
            'min_portion' => 10,
            'photo' => $photo,
            'is_available' => '1',
        ])->assertRedirect(route('merchant.menus.index'));

        $menu = Menu::where('name', 'Nasi Box Rendang Spesial')->firstOrFail();
        Storage::disk('public')->assertExists($menu->photo_path);

        // Update menu
        $this->put(route('merchant.menus.update', $menu), [
            'name' => 'Nasi Box Rendang Premium',
            'food_type' => 'Nasi Box',
            'description' => 'Rendang empuk kualitas premium.',
            'price' => 42000,
            'min_portion' => 10,
            'is_available' => '1',
        ])->assertRedirect(route('merchant.menus.index'));

        $this->assertDatabaseHas('menus', [
            'id' => $menu->id,
            'name' => 'Nasi Box Rendang Premium',
            'price' => 42000,
        ]);

        // Delete menu
        $this->delete(route('merchant.menus.destroy', $menu))
            ->assertRedirect(route('merchant.menus.index'));
        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
    }

    public function test_customer_order_creates_invoice_accessible_by_both_sides_only(): void
    {
        $this->seed();

        $customerUser = User::where('email', 'kantor@rasakantor.test')->firstOrFail();
        $merchantUser = User::where('email', 'merchant@rasakantor.test')->firstOrFail();
        $otherCustomer = User::where('email', 'banten@rasakantor.test')->firstOrFail();

        $merchant = Merchant::where('slug', 'dapur-nusantara-mandiri')->firstOrFail();
        $menu = $merchant->menus()->firstOrFail();

        // Customer cannot access merchant portal
        $this->actingAs($customerUser)
            ->get(route('merchant.dashboard'))
            ->assertForbidden();

        // Customer places order
        $deliveryDate = now()->addDays(3)->toDateString();
        $response = $this->actingAs($customerUser)
            ->post(route('customer.orders.store', $merchant->slug), [
                'delivery_date' => $deliveryDate,
                'delivery_time' => '11:30 WIB',
                'delivery_address' => 'Jl. Cikutra Baru Raya No. 28',
                'notes' => 'Antar sebelum jam istirahat',
                'quantities' => [
                    $menu->id => 20,
                ],
            ]);

        $invoice = Invoice::latest('id')->firstOrFail();
        $order = $invoice->order;

        $response->assertRedirect(route('invoices.show', $invoice->invoice_number));
        $this->assertEquals(20, $order->total_portions);
        $this->assertEquals($menu->price * 20, $order->total_amount);

        // Customer can view invoice
        $this->actingAs($customerUser)
            ->get(route('invoices.show', $invoice->invoice_number))
            ->assertOk()
            ->assertSee($invoice->invoice_number)
            ->assertSee($menu->name);

        // Owning merchant can view invoice and update order/payment status
        $this->actingAs($merchantUser)
            ->get(route('invoices.show', $invoice->invoice_number))
            ->assertOk()
            ->assertSee($invoice->invoice_number);

        $this->actingAs($merchantUser)
            ->patch(route('merchant.orders.update-status', $order), [
                'status' => 'completed',
                'payment_status' => 'paid',
            ])
            ->assertRedirect(route('merchant.orders.show', $order));

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'completed']);
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id, 'payment_status' => 'paid']);

        // Unrelated customer gets 403
        $this->actingAs($otherCustomer)
            ->get(route('invoices.show', $invoice->invoice_number))
            ->assertForbidden();
    }

    public function test_order_validation_and_cancellation_and_merchant_isolation(): void
    {
        $this->seed();

        $customerUser = User::where('email', 'kantor@rasakantor.test')->firstOrFail();
        $otherMerchantUser = User::where('email', 'bento@rasakantor.test')->firstOrFail();
        $merchant = Merchant::where('slug', 'dapur-nusantara-mandiri')->firstOrFail();
        $menu = $merchant->menus()->firstOrFail();

        // Dashboard & profile pages render cleanly
        $this->actingAs($customerUser)->get(route('customer.dashboard'))->assertOk();
        $this->actingAs($customerUser)->get(route('customer.profile.edit'))->assertOk();
        $this->actingAs($customerUser)->get(route('customer.orders.create', $merchant->slug))->assertOk();
        $this->actingAs($otherMerchantUser)->get(route('merchant.dashboard'))->assertOk();

        // Reject quantity below menu minimum portion
        $this->actingAs($customerUser)
            ->post(route('customer.orders.store', $merchant->slug), [
                'delivery_date' => now()->addDay()->toDateString(),
                'delivery_time' => '11:30 WIB',
                'delivery_address' => 'Jl. Cikutra Baru Raya No. 28',
                'quantities' => [$menu->id => 1],
            ])
            ->assertSessionHas('error');

        // Valid pending order can be cancelled by customer, and other merchant cannot view it
        $this->actingAs($customerUser)
            ->post(route('customer.orders.store', $merchant->slug), [
                'delivery_date' => now()->addDay()->toDateString(),
                'delivery_time' => '11:30 WIB',
                'delivery_address' => 'Jl. Cikutra Baru Raya No. 28',
                'quantities' => [$menu->id => 15],
            ]);

        $order = Order::latest('id')->firstOrFail();

        $this->actingAs($otherMerchantUser)
            ->get(route('merchant.orders.show', $order))
            ->assertForbidden();

        $this->actingAs($customerUser)
            ->patch(route('customer.orders.cancel', $order))
            ->assertRedirect(route('customer.orders.show', $order));

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('invoices', ['order_id' => $order->id, 'payment_status' => 'cancelled']);
    }

    public function test_ajax_catalog_quick_view_and_merchant_toggles(): void
    {
        $this->seed();

        $merchantUser = User::where('email', 'merchant@rasakantor.test')->firstOrFail();
        $otherMerchantUser = User::where('email', 'bento@rasakantor.test')->firstOrFail();
        $menu = Menu::firstOrFail();

        // AJAX catalog filter JSON
        $this->getJson(route('catalog', ['jenis_makanan' => 'Nasi Box']))
            ->assertOk()
            ->assertJsonStructure(['total', 'menus' => [['id', 'name', 'formatted_price', 'merchant_name']]]);

        // AJAX quick-view JSON
        $this->getJson(route('ajax.menus.show', $menu))
            ->assertOk()
            ->assertJsonFragment(['id' => $menu->id, 'name' => $menu->name]);

        // AJAX merchant menu availability toggle
        $initial = $menu->is_available;
        $this->actingAs($merchantUser)
            ->patchJson(route('merchant.menus.toggle', $menu))
            ->assertOk()
            ->assertJson(['ok' => true, 'is_available' => !$initial]);

        // Ownership isolation on AJAX toggle
        $this->actingAs($otherMerchantUser)
            ->patchJson(route('merchant.menus.toggle', $menu))
            ->assertForbidden();
    }
}
