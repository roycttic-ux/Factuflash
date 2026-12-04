<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_local_demo_owner(): void
    {
        $this->seed();

        $user = User::query()
            ->where('name', 'Usuario de prueba local')
            ->first();

        $this->assertNotNull($user);
        $this->assertSame('owner', $user->role);
    }
}
