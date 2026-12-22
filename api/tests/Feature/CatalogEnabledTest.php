<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogEnabledTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_is_enabled_by_default(): void
    {
        $user = User::factory()->create();
        UserSetting::create(['user_id' => $user->id, 'slug' => 'casa-martin', 'company_name' => 'Casa Martín']);
        $this->getJson('/api/v1/public/catalog/casa-martin')->assertOk()->assertJsonPath('company.name', 'Casa Martín');
        $this->getJson('/api/v1/public/catalog/' . $user->id)->assertOk();
    }

    public function test_owner_can_turn_catalog_off_and_on(): void
    {
        $user = User::factory()->create();
        UserSetting::create(['user_id' => $user->id, 'slug' => 'casa-martin', 'company_name' => 'Casa Martín']);

        $this->actingAs($user)->putJson('/api/v1/settings', ['catalog_enabled' => false])->assertOk();
        $this->assertFalse(UserSetting::where('user_id', $user->id)->value('catalog_enabled'));
        $this->getJson('/api/v1/public/catalog/casa-martin')->assertNotFound()->assertJsonMissing(['name' => 'Casa Martín']);
        $this->getJson('/api/v1/public/catalog/' . $user->id)->assertNotFound();

        // Guardar otros datos del catálogo no lo vuelve a encender.
        $this->putJson('/api/v1/settings', ['catalog_title' => 'Ofertas'])->assertOk();
        $this->getJson('/api/v1/public/catalog/casa-martin')->assertNotFound();

        $this->putJson('/api/v1/settings', ['catalog_enabled' => true])->assertOk();
        $this->getJson('/api/v1/public/catalog/casa-martin')->assertOk();
    }

    public function test_cashier_cannot_turn_catalog_off(): void
    {
        $owner = User::factory()->create();
        $cashier = User::factory()->create(['role' => 'cashier', 'owner_id' => $owner->id]);
        UserSetting::create(['user_id' => $owner->id, 'slug' => 'casa-martin']);
        $this->actingAs($cashier)->putJson('/api/v1/settings', ['catalog_enabled' => false])->assertForbidden();
        $this->getJson('/api/v1/public/catalog/casa-martin')->assertOk();
    }
}
