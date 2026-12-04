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

        $expectedRoles = [
            'admin@example.test' => 'admin',
            'cajero@example.test' => 'cashier',
            'usuario@example.test' => 'user',
        ];

        foreach ($expectedRoles as $email => $role) {
            $this->assertSame(
                $role,
                User::query()->where('email', $email)->value('role'),
                "La cuenta {$email} debe tener el rol {$role}.",
            );
        }

        $cashier = User::query()->where('email', 'cajero@example.test')->firstOrFail();
        $this->assertSame($user->id, $cashier->owner_id);
    }
}
