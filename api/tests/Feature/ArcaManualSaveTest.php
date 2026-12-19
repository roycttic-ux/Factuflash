<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArcaManualSaveTest extends TestCase
{
    use RefreshDatabase;

    public function test_certificate_can_be_saved_without_a_remote_arca_request(): void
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
            'commonName' => 'FactuFlash manual-save test',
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

        $response = $this->actingAs($user)->postJson('/api/v1/arca/cert', [
            'cert' => UploadedFile::fake()->createWithContent('factuflash.crt', $certificatePem),
            'verify_connection' => '0',
        ]);

        $response->assertOk()
            ->assertJsonPath('connected', false)
            ->assertJsonPath('certificate_saved', true)
            ->assertJsonPath('verification_pending', true);

        $settings = UserSetting::findOrFail($user->id);
        $this->assertFalse($settings->arca_connected);
        $this->assertTrue($settings->arca_certificate_uploaded);
        $this->assertTrue(Storage::disk('local')->exists($settings->arca_cert_path));
        $this->assertTrue(Storage::disk('local')->exists($settings->arca_key_path));
    }
}
