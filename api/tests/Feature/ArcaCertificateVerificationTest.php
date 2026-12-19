<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserSetting;
use App\Services\AfipService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArcaCertificateVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_certificate_upload_must_verify_the_arca_connection(): void
    {
        Storage::fake('local');
        config(['afip.production' => true]);

        $user = User::factory()->create(['plan_status' => 'active']);
        $userDir = 'certs/users/' . $user->id;
        Storage::disk('local')->makeDirectory($userDir);

        $options = ['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA];
        if (file_exists('C:/xampp/apache/conf/openssl.cnf')) $options['config'] = 'C:/xampp/apache/conf/openssl.cnf';
        $privateKey = openssl_pkey_new($options);
        $this->assertNotFalse($privateKey, 'OpenSSL must create a test private key.');
        $csr = openssl_csr_new([
            'commonName' => 'FactuFlash certificate verification test',
            'organizationName' => 'AFIP',
        ], $privateKey, $options);
        $this->assertNotFalse($csr, 'OpenSSL must create a test CSR.');
        $certificate = openssl_csr_sign($csr, null, $privateKey, 30, $options);
        $this->assertNotFalse($certificate, 'OpenSSL must create a test certificate.');
        $this->assertTrue(openssl_pkey_export($privateKey, $privateKeyPem, null, $options));
        $this->assertTrue(openssl_x509_export($certificate, $certificatePem));

        $keyPath = $userDir . '/privada.key';
        Storage::disk('local')->put($keyPath, $privateKeyPem);
        UserSetting::create([
            'user_id' => $user->id,
            'arca_cuit' => '20451097025',
            'arca_key_path' => $keyPath,
            'arca_connected' => false,
        ]);

        $service = \Mockery::mock(AfipService::class);
        $service->shouldReceive('validateConnection')->once()->with(1)->andReturn([
            'connected' => true,
            'point_of_sale' => 1,
            'environment' => 'production',
        ]);
        $this->app->bind(AfipService::class, fn () => $service);

        $response = $this->actingAs($user)->postJson('/api/v1/arca/cert', [
            'cert' => UploadedFile::fake()->createWithContent('factuflash.crt', $certificatePem),
            // A legacy client cannot bypass the mandatory server-side ARCA check.
            'verify_connection' => '0',
        ]);

        $response->assertOk()
            ->assertJsonPath('connected', true)
            ->assertJsonPath('certificate_saved', true)
            ->assertJsonPath('verification_pending', false);

        $settings = UserSetting::findOrFail($user->id);
        $this->assertTrue($settings->arca_connected);
        $this->assertTrue($settings->arca_certificate_uploaded);
        $this->assertTrue(Storage::disk('local')->exists($settings->arca_cert_path));
        $this->assertTrue(Storage::disk('local')->exists($settings->arca_key_path));
    }
}
