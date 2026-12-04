<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $adminEmail = env('FACTUFLASH_ADMIN_EMAIL');

        if (! is_string($adminEmail) || trim($adminEmail) === '') {
            return;
        }

        DB::table('users')
            ->where('email', trim($adminEmail))
            ->update(['role' => 'admin']);
    }

    public function down(): void
    {
        $adminEmail = env('FACTUFLASH_ADMIN_EMAIL');

        if (! is_string($adminEmail) || trim($adminEmail) === '') {
            return;
        }

        DB::table('users')
            ->where('email', trim($adminEmail))
            ->where('role', 'admin')
            ->update(['role' => 'owner']);
    }
};
