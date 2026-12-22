<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use App\Models\UserSetting;
use App\Services\AfipService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiscalIssuerDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_saves_activity_start_date_and_future_dates_are_rejected(): void
    {
        $user = User::factory()->create();
        UserSetting::create(['user_id' => $user->id]);
        $this->actingAs($user)->putJson('/api/v1/settings', ['activity_start_date' => '2019-03-01'])->assertOk();
        $this->getJson('/api/v1/settings')->assertOk()->assertJsonPath('settings.activity_start_date', '2019-03-01');
        $this->putJson('/api/v1/settings', ['activity_start_date' => now()->addDay()->toDateString()])->assertUnprocessable();
    }

    public function test_invoice_keeps_activity_start_in_its_fiscal_snapshot(): void
    {
        $user = User::factory()->create();
        UserSetting::create(['user_id' => $user->id, 'arca_cert_path' => 'test', 'arca_key_path' => 'test',
            'tax_condition' => 'Monotributista', 'activity_start_date' => '2019-03-01', 'iibb_number' => '901-123456-7']);
        $mock = \Mockery::mock(AfipService::class);
        $mock->shouldReceive('createInvoice')->once()->andReturn(['cae' => '12345678901234', 'vencimiento' => '20261231', 'numero' => 1]);
        $this->app->bind(AfipService::class, fn () => $mock);
        $product = Product::factory()->create(['user_id' => $user->id, 'stock' => 5, 'cost_usd' => 100, 'unlimited_stock' => false]);

        $id = $this->actingAs($user)->postJson('/api/v1/invoices', ['payment_method' => 'cash', 'items' => [['product_id' => $product->id, 'quantity' => 1]]])
            ->assertCreated()->json('invoice.id');

        $snapshot = Invoice::findOrFail($id)->fiscal_snapshot;
        $this->assertSame('2019-03-01', $snapshot['issuer_activity_start']);
        $this->assertSame('901-123456-7', $snapshot['issuer_iibb_number']);
    }
}
