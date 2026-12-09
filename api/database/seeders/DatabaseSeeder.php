<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Crea cuentas ficticias solo para desarrollo y pruebas automatizadas.
     */
    public function run(): void
    {
        $environment = app()->environment();
        if (! in_array($environment, ['local', 'testing'], true)) {
            return;
        }

        if ($environment === 'local' && config('database.default') === 'mysql') {
            $host = (string) config('database.connections.mysql.host');
            if (! in_array($host, ['localhost', '127.0.0.1', '::1', 'mysql'], true)) {
                throw new RuntimeException(
                    'Las cuentas ficticias solo se pueden crear en una base local; revisá DB_HOST.'
                );
            }
        }

        $password = env('FACTUFLASH_DEMO_PASSWORD');
        if ($environment === 'local' && (! is_string($password) || $password === '')) {
            throw new RuntimeException(
                'Definí FACTUFLASH_DEMO_PASSWORD en el .env local antes de ejecutar los seeders.'
            );
        }
        $password = is_string($password) && $password !== '' ? $password : 'password';

        $common = [
            'password' => $password,
            'plan_status' => 'active',
            'paid_until' => now()->addMonth(),
        ];

        $owner = User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            $common + ['name' => 'Usuario de prueba local', 'role' => 'owner'],
        );

        User::query()->firstOrCreate(
            ['email' => 'admin@example.test'],
            $common + ['name' => 'Administración de prueba', 'role' => 'admin'],
        );

        User::query()->firstOrCreate(
            ['email' => 'cajero@example.test'],
            $common + [
                'name' => 'Cajero de prueba',
                'role' => 'cashier',
                'owner_id' => $owner->id,
                'cash_register_name' => 'Caja de prueba',
            ],
        );

        User::query()->firstOrCreate(
            ['email' => 'usuario@example.test'],
            $common + ['name' => 'Usuario general de prueba', 'role' => 'user'],
        );
    }
}
