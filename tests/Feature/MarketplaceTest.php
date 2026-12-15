<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    private function account(string $role, string $email): User
    {
        $user = User::create([
            'name' => 'Tes', 'email' => $email, 'password' => Hash::make('password123'),
            'role' => $role, 'company_name' => 'PT '.$email, 'address' => 'Bandung', 'phone' => '0812',
        ]);

        if ($user->isMerchant()) {
            $user->merchant()->create([
                'company_name' => 'Katering '.$email, 'address' => 'Jl. Melati, Bandung', 'contact' => '0812',
            ]);
        }

        return $user;
    }

    private function menu(User $merchant): Menu
    {
        return $merchant->merchant->menus()->create([
            'name' => 'Nasi Box Ayam', 'food_type' => 'Nasi Box', 'description' => 'Enak', 'price' => 30000,
        ]);
    }

    public function test_registrasi_merchant_membuat_profil(): void
    {
        $this->post('/register', [
            'role' => 'merchant', 'name' => 'Budi', 'email' => 'BUDI@tes.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'company_name' => 'Dapur Budi', 'address' => 'Bandung', 'phone' => '0812',
        ])->assertRedirect(route('merchant.orders.index'));

        $this->assertDatabaseHas('users', ['email' => 'budi@tes.com']);
        $this->assertDatabaseHas('merchants', ['company_name' => 'Dapur Budi']);
    }

    public function test_customer_tidak_bisa_membuka_portal_merchant(): void
    {
        $customer = $this->account('customer', 'kantor@tes.com');

        $this->actingAs($customer)->get('/merchant/menus')->assertForbidden();
    }

    public function test_checkout_membuat_invoice_yang_bisa_dilihat_kedua_pihak(): void
    {
        $merchant = $this->account('merchant', 'katering@tes.com');
        $customer = $this->account('customer', 'kantor@tes.com');
        $menu = $this->menu($merchant);

        $this->actingAs($customer)->get('/customer/catalog?location=bandung')->assertOk()->assertSee('Nasi Box Ayam');
        $this->actingAs($customer)->get("/customer/checkout/{$menu->id}")->assertOk();
        $this->actingAs($customer)->post("/customer/checkout/{$menu->id}", [
            'quantity' => 10, 'delivery_date' => now()->addDay()->toDateString(),
        ])->assertRedirect();

        $invoice = Invoice::firstOrFail();
        $this->assertSame('300000.00', $invoice->total_amount);

        $this->actingAs($customer)->get("/customer/orders/{$invoice->order_id}")
            ->assertOk()->assertSee($invoice->invoice_number);
        $this->actingAs($merchant)->get("/merchant/orders/{$invoice->order_id}")
            ->assertOk()->assertSee($invoice->invoice_number);
        $this->actingAs($merchant)->get('/merchant/orders')->assertOk()->assertSee($invoice->invoice_number);
    }

    public function test_porsi_nol_dan_tanggal_lampau_ditolak(): void
    {
        $menu = $this->menu($this->account('merchant', 'katering@tes.com'));
        $customer = $this->account('customer', 'kantor@tes.com');

        $this->actingAs($customer)->post("/customer/checkout/{$menu->id}", [
            'quantity' => 0, 'delivery_date' => now()->subDay()->toDateString(),
        ])->assertSessionHasErrors(['quantity', 'delivery_date']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_dibatalkan_jika_invoice_gagal(): void
    {
        $menu = $this->menu($this->account('merchant', 'katering@tes.com'));
        $customer = $this->account('customer', 'kantor@tes.com');
        // Hanya untuk tes: paksa penyimpanan invoice gagal
        Invoice::creating(fn () => throw new RuntimeException('simulasi gagal'));

        $this->actingAs($customer)->post("/customer/checkout/{$menu->id}", [
            'quantity' => 5, 'delivery_date' => now()->addDay()->toDateString(),
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_merchant_hanya_bisa_mengubah_menu_sendiri(): void
    {
        $menu = $this->menu($this->account('merchant', 'satu@tes.com'));
        $other = $this->account('merchant', 'dua@tes.com');

        $this->actingAs($other)->get("/merchant/menus/{$menu->id}/edit")->assertForbidden();
        $this->actingAs($other)->delete("/merchant/menus/{$menu->id}")->assertForbidden();
    }
}
