<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\InvoiceController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\RecipientController;
use App\Http\Controllers\Api\V1\SettingsController;
use App\Http\Controllers\Api\V1\ArcaController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Auth (públicas)
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:auth-register');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:auth-login')->name('login');

    // Catálogo Público
    Route::get('/public/catalog/{userId}', [\App\Http\Controllers\Api\V1\CatalogController::class, 'show']);

    // Rutas protegidas
    Route::middleware('auth:sanctum')->group(function () {
        // Auth
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);

        Route::get('/products/tags', [ProductController::class, 'getTags']);
        Route::get('/products', [ProductController::class, 'index']);
        Route::post('/products/inflation', [ProductController::class, 'applyInflation'])->middleware('owner.or.admin');
        Route::post('/products', [ProductController::class, 'store'])->middleware('owner.or.admin');
        Route::get('/products/low-stock', [ProductController::class, 'lowStock']);
        Route::get('/products/{id}', [ProductController::class, 'show']);
        Route::put('/products/{id}', [ProductController::class, 'update'])->middleware('owner.or.admin');
        Route::post('/products/{id}', [ProductController::class, 'update'])->middleware('owner.or.admin'); // Support multipart updates
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->middleware('owner.or.admin');

        // Customers/Recipients
        Route::get('/customers', [RecipientController::class, 'index']);
        Route::post('/customers', [RecipientController::class, 'store'])->middleware('owner.or.admin');
        Route::get('/customers/{id}', [RecipientController::class, 'show']);
        Route::put('/customers/{id}', [RecipientController::class, 'update'])->middleware('owner.or.admin');
        Route::delete('/customers/{id}', [RecipientController::class, 'destroy'])->middleware('owner.or.admin');
        Route::get('/padron/{cuit}', [\App\Http\Controllers\Api\V1\PadronController::class, 'lookup']);

        // Invoices
        Route::get('/invoices', [InvoiceController::class, 'index']);
        Route::post('/invoices', [InvoiceController::class, 'store']);
        Route::get('/invoices/{id}', [InvoiceController::class, 'show']);
        Route::delete('/invoices/{id}', [InvoiceController::class, 'destroy'])->middleware('owner.or.admin');
        Route::get('/invoices/{id}/pdf', [InvoiceController::class, 'downloadPdf']);
        Route::get('/invoices/export/excel', [InvoiceController::class, 'exportExcel'])->middleware('owner.or.admin');
        Route::get('/invoices/export/zip', [InvoiceController::class, 'exportZip'])->middleware('owner.or.admin');

        // Dashboard
        Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->middleware('owner.or.admin');

        // Employees / Cashiers
        Route::get('/cashiers', [\App\Http\Controllers\Api\V1\CashierController::class, 'index']);
        Route::post('/cashiers', [\App\Http\Controllers\Api\V1\CashierController::class, 'store']);
        Route::delete('/cashiers/{id}', [\App\Http\Controllers\Api\V1\CashierController::class, 'destroy']);

        // Settings
        Route::get('/settings', [SettingsController::class, 'show']);
        Route::put('/settings', [SettingsController::class, 'update'])->middleware('owner.or.admin');
        Route::post('/settings/logo', [SettingsController::class, 'uploadLogo'])->middleware('owner.or.admin');
        Route::post('/settings/onboarding-complete', [SettingsController::class, 'completeOnboarding'])->middleware('owner.or.admin');

        Route::get('/arca/status', [ArcaController::class, 'status']);
        Route::get('/arca/tribute-types', [ArcaController::class, 'tributeTypes']);
        // ARCA
        Route::post('/arca/csr', [ArcaController::class, 'generateCsr'])->middleware('owner.or.admin');
        Route::post('/arca/cert', [ArcaController::class, 'uploadCert'])->middleware('owner.or.admin');
        Route::post('/arca/reset', [ArcaController::class, 'reset'])->middleware('owner.or.admin');

        // POS Devices
        Route::get('/pos-devices', [\App\Http\Controllers\Api\V1\PosController::class, 'index']);
        Route::post('/pos-devices', [\App\Http\Controllers\Api\V1\PosController::class, 'store'])->middleware('owner.or.admin');
        Route::post('/pos-devices/confirm', [\App\Http\Controllers\Api\V1\PosController::class, 'confirmPayment']);
        Route::get('/pos-devices/status/{externalId}', [\App\Http\Controllers\Api\V1\PosController::class, 'checkStatus']);
        Route::delete('/pos-devices/{id}', [\App\Http\Controllers\Api\V1\PosController::class, 'destroy'])->middleware('owner.or.admin');
        // Asistente de vinculación de Mercado Pago Point (solo titular)
        Route::post('/mp/point/check', [\App\Http\Controllers\Api\V1\MercadoPagoPointSetupController::class, 'check'])->middleware(['owner.or.admin', 'throttle:20,1']);
        Route::get('/mp/point/terminals', [\App\Http\Controllers\Api\V1\MercadoPagoPointSetupController::class, 'terminals'])->middleware(['owner.or.admin', 'throttle:20,1']);
        Route::post('/mp/point/terminals/activate', [\App\Http\Controllers\Api\V1\MercadoPagoPointSetupController::class, 'activate'])->middleware(['owner.or.admin', 'throttle:20,1']);

        // POS Bridge Webhook (llamado por factuflash_agent.exe con Bearer token)
        Route::post('/pos/webhook', [\App\Http\Controllers\Api\V1\PosWebhookController::class, 'handle']);

        // Mercado Pago
        Route::post('/mp/preference', [\App\Http\Controllers\Api\V1\MercadoPagoController::class, 'createPreference']);
        Route::post('/mp/point-intent', [\App\Http\Controllers\Api\V1\MercadoPagoController::class, 'createPointPaymentIntent']);
        Route::get('/mp/invoices/{id}/status', [\App\Http\Controllers\Api\V1\MercadoPagoController::class, 'paymentStatus'])->middleware('throttle:30,1');
        Route::post('/mp/subscription-preference', [\App\Http\Controllers\Api\V1\MercadoPagoController::class, 'createSubscriptionPreference'])->middleware('owner.or.admin');

        // Suscripciones
        Route::get('/subscription/plans', [\App\Http\Controllers\Api\V1\SubscriptionController::class, 'plans']);
        Route::post('/subscription/checkout', [\App\Http\Controllers\Api\V1\SubscriptionController::class, 'createCheckout'])->middleware('owner.or.admin');
        Route::get('/subscription/status', [\App\Http\Controllers\Api\V1\SubscriptionController::class, 'status']);
        Route::post('/subscription/cancel', [\App\Http\Controllers\Api\V1\SubscriptionController::class, 'cancel'])->middleware('owner.or.admin');

        // Admin
        Route::get('/admin/users', [\App\Http\Controllers\Api\V1\AdminController::class, 'users']);
        Route::delete('/admin/users/{id}', [\App\Http\Controllers\Api\V1\AdminController::class, 'deleteUser']);
        Route::post('/admin/users/{id}/activate-subscription', [\App\Http\Controllers\Api\V1\AdminController::class, 'activateSubscription']);
    });

    // Webhooks (Públicos)
    Route::post('/webhooks/mp', [\App\Http\Controllers\Api\V1\MercadoPagoController::class, 'webhook'])->name('mp.webhook');
    Route::post('/webhooks/subscription', [\App\Http\Controllers\Api\V1\SubscriptionController::class, 'webhook'])->name('subscription.webhook');

    // Descarga del Agente POS Bridge
    Route::get('/pos-devices/download-agent/{platform}', [\App\Http\Controllers\Api\V1\PosController::class, 'downloadAgent']);
    Route::get('/download/pos-agent', function () {
        $file = base_path('../factuflash_agent/factuflash_agent.py');
        if (!file_exists($file)) {
            return response()->json(['error' => 'Archivo no encontrado'], 404);
        }
        return response()->download($file, 'factuflash_agent.py', [
            'Content-Type' => 'text/plain',
        ]);
    });
});
