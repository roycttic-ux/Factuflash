<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Recipient;
use App\Models\User;
use App\Models\UserSetting;
use App\Services\AfipService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Casos de prueba del rol cajero (CT-CAJ-03 a CT-CAJ-10).
 * El cajero solo cobra en su caja: no administra el negocio.
 */
class CashierPermissionsTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $cashier;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->create(['role' => 'owner']);
        $this->cashier = User::factory()->create(['role' => 'cashier', 'owner_id' => $this->owner->id]);
        UserSetting::create(['user_id' => $this->owner->id, 'arca_cert_path' => 'test', 'arca_key_path' => 'test', 'tax_condition' => 'Monotributista']);
    }

    public function test_ct_caj_03_cashier_registers_a_sale_attributed_to_their_register(): void
    {
        $mock = \Mockery::mock(AfipService::class);
        $mock->shouldReceive('createInvoice')->once()->andReturn(['cae' => '12345678901234', 'vencimiento' => '20261231', 'numero' => 1]);
        $this->app->bind(AfipService::class, fn () => $mock);
        $product = Product::factory()->create(['user_id' => $this->owner->id, 'stock' => 5, 'cost_usd' => 100, 'unlimited_stock' => false]);

        $id = $this->actingAs($this->cashier)->postJson('/api/v1/invoices', ['payment_method' => 'cash', 'items' => [['product_id' => $product->id, 'quantity' => 1]]])
            ->assertCreated()->json('invoice.id');

        $invoice = Invoice::findOrFail($id);
        $this->assertSame($this->owner->id, $invoice->user_id);
        $this->assertSame($this->cashier->id, $invoice->cashier_id);
        $this->assertEquals(4, $product->fresh()->stock);
    }

    public function test_ct_caj_04_cashier_cannot_manage_products(): void
    {
        $product = Product::factory()->create(['user_id' => $this->owner->id]);
        $this->actingAs($this->cashier);
        $this->postJson('/api/v1/products', ['name' => 'Nuevo', 'cost_usd' => 10])->assertForbidden();
        $this->putJson('/api/v1/products/' . $product->id, ['name' => 'Cambiado'])->assertForbidden();
        $this->deleteJson('/api/v1/products/' . $product->id)->assertForbidden();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => $product->name]);
        $this->getJson('/api/v1/products')->assertOk();
    }

    public function test_ct_caj_05_cashier_cannot_manage_customers(): void
    {
        $customer = Recipient::create(['user_id' => $this->owner->id, 'name' => 'Cliente Uno']);
        $this->actingAs($this->cashier);
        $this->postJson('/api/v1/customers', ['name' => 'Otro'])->assertForbidden();
        $this->putJson('/api/v1/customers/' . $customer->id, ['name' => 'Cambiado'])->assertForbidden();
        $this->deleteJson('/api/v1/customers/' . $customer->id)->assertForbidden();
        $this->assertDatabaseHas('recipients', ['id' => $customer->id, 'name' => 'Cliente Uno']);
        $this->getJson('/api/v1/customers')->assertOk();
    }

    public function test_ct_caj_06_cashier_cannot_apply_inflation_adjustment(): void
    {
        $this->actingAs($this->cashier)->postJson('/api/v1/products/inflation', ['percentage' => 3])->assertForbidden();
    }

    public function test_ct_caj_07_cashier_cannot_change_fiscal_configuration(): void
    {
        $this->actingAs($this->cashier);
        $this->postJson('/api/v1/arca/csr', ['cuit' => '20111111112'])->assertForbidden();
        $this->postJson('/api/v1/arca/reset')->assertForbidden();
        $this->putJson('/api/v1/settings', ['arca_pto_vta' => 9])->assertForbidden();
        $this->assertNotEquals(9, UserSetting::where('user_id', $this->owner->id)->value('arca_pto_vta'));
    }

    public function test_ct_caj_08_cashier_cannot_administer_users_or_subscription(): void
    {
        $this->actingAs($this->cashier);
        $this->getJson('/api/v1/cashiers')->assertForbidden();
        $this->postJson('/api/v1/cashiers', ['name' => 'X', 'email' => 'x@example.com', 'password' => 'secret123'])->assertForbidden();
        $this->postJson('/api/v1/subscription/checkout', ['plan' => 'monthly'])->assertForbidden();
        $this->postJson('/api/v1/subscription/cancel')->assertForbidden();
        $this->getJson('/api/v1/admin/users')->assertForbidden();
        $this->getJson('/api/v1/dashboard/stats')->assertForbidden();
        $this->getJson('/api/v1/invoices/export/excel')->assertForbidden();
        $this->postJson('/api/v1/pos-devices', ['name' => 'Caja', 'type' => 'mercadopago_point', 'external_id' => 'X1'])->assertForbidden();
    }

    public function test_ct_caj_09_cashier_cannot_see_or_delete_other_sales(): void
    {
        $other = User::factory()->create(['role' => 'cashier', 'owner_id' => $this->owner->id]);
        $base = ['user_id' => $this->owner->id, 'dollar_rate' => 1, 'total_usd' => 10, 'total_local' => 10, 'status' => 'paid', 'payment_method' => 'cash'];
        $mine = Invoice::create($base + ['invoice_number' => 'C-1', 'cashier_id' => $this->cashier->id]);
        $foreign = Invoice::create($base + ['invoice_number' => 'C-2', 'cashier_id' => $other->id]);

        $this->actingAs($this->cashier);
        $this->getJson('/api/v1/invoices/' . $mine->id)->assertOk();
        $this->getJson('/api/v1/invoices/' . $foreign->id)->assertNotFound();
        $this->deleteJson('/api/v1/invoices/' . $mine->id)->assertForbidden();
        $list = $this->getJson('/api/v1/invoices')->assertOk()->json('invoices');
        $ids = collect($list['data'] ?? $list)->pluck('id');
        $this->assertTrue($ids->contains($mine->id));
        $this->assertFalse($ids->contains($foreign->id));
    }

    public function test_ct_caj_10_owner_keeps_administration_and_manages_cashiers(): void
    {
        $this->actingAs($this->owner);
        $this->postJson('/api/v1/products', ['name' => 'Cuerdas', 'cost_usd' => 10, 'stock' => 3])->assertCreated();
        $this->getJson('/api/v1/cashiers')->assertOk()->assertJsonFragment(['id' => $this->cashier->id]);
        $this->deleteJson('/api/v1/cashiers/' . $this->cashier->id)->assertOk();
    }
}
