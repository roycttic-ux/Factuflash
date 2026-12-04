<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Promueve a administrador solo la cuenta indicada de forma privada
     * mediante FACTUFLASH_ADMIN_EMAIL. Si no está definida, no modifica usuarios.
     */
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

    /**
     * Revierte el rol de la cuenta configurada, si se indicó una.
     */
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
