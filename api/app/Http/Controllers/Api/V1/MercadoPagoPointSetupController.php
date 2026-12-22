<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PosDevice;
use App\Models\UserSetting;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Asistente para vincular un posnet Mercado Pago Point sin tocar la API a mano:
 * prueba el Access Token guardado, lista los posnets de la cuenta y los pasa a modo PDV.
 * Siempre usa el token del propio comercio, nunca las credenciales de la plataforma.
 */
class MercadoPagoPointSetupController extends Controller
{
    private const API = 'https://api.mercadopago.com';

    public function check(Request $request): JsonResponse
    {
        $token = $this->token($request);
        if (!$token) return $this->missingToken();

        $response = $this->call(fn () => Http::withToken($token)->timeout(15)->get(self::API . '/users/me'));
        if ($response instanceof JsonResponse) return $response;
        if (!$response->successful()) return $this->providerError($response);

        return response()->json([
            'ok' => true,
            'account' => $response->json('nickname') ?: $response->json('email') ?: ('Cuenta ' . $response->json('id')),
        ]);
    }

    public function terminals(Request $request): JsonResponse
    {
        $token = $this->token($request);
        if (!$token) return $this->missingToken();

        $response = $this->call(fn () => Http::withToken($token)->timeout(15)
            ->get(self::API . '/terminals/v1/list', ['limit' => 50, 'offset' => 0]));
        if ($response instanceof JsonResponse) return $response;
        if (!$response->successful()) return $this->providerError($response);

        $owner = $request->user()->system_owner_id;
        $added = PosDevice::where('user_id', $owner)->pluck('external_id')->all();

        $terminals = collect($response->json('data.terminals', []))
            ->filter(fn ($t) => is_array($t) && !empty($t['id']))
            ->map(fn ($t) => [
                'id' => (string) $t['id'],
                'operating_mode' => (string) ($t['operating_mode'] ?? ''),
                'integrated' => ($t['operating_mode'] ?? '') === 'PDV',
                'added' => in_array((string) $t['id'], $added, true),
            ])->values();

        return response()->json(['terminals' => $terminals]);
    }

    public function activate(Request $request): JsonResponse
    {
        $data = $request->validate(['terminal_id' => ['required', 'string', 'max:120', 'regex:/^[A-Za-z0-9_\-]+$/']]);
        $token = $this->token($request);
        if (!$token) return $this->missingToken();

        $response = $this->call(fn () => Http::withToken($token)->timeout(15)
            ->patch(self::API . '/terminals/v1/setup', [
                'terminals' => [['id' => $data['terminal_id'], 'operating_mode' => 'PDV']],
            ]));
        if ($response instanceof JsonResponse) return $response;
        if (!$response->successful()) return $this->providerError($response);

        $updated = collect($response->json('terminals', []))->firstWhere('id', $data['terminal_id']);
        if ($updated && ($updated['operating_mode'] ?? '') !== 'PDV') {
            return response()->json(['error' => 'Mercado Pago no confirmó el cambio. Probá de nuevo en unos minutos.'], 502);
        }

        return response()->json(['ok' => true, 'terminal_id' => $data['terminal_id']]);
    }

    private function token(Request $request): ?string
    {
        return UserSetting::where('user_id', $request->user()->system_owner_id)->value('mp_access_token');
    }

    private function missingToken(): JsonResponse
    {
        return response()->json(['error' => 'Primero guardá el Access Token de tu cuenta de Mercado Pago.'], 422);
    }

    /** @return Response|JsonResponse */
    private function call(callable $request)
    {
        try {
            return $request();
        } catch (ConnectionException) {
            return response()->json(['error' => 'No pudimos comunicarnos con Mercado Pago. Revisá la conexión e intentá de nuevo.'], 502);
        }
    }

    private function providerError(Response $response): JsonResponse
    {
        $message = match (true) {
            in_array($response->status(), [401, 403], true) =>
                'Mercado Pago rechazó el Access Token. Revisá que lo hayas copiado completo y que sea de una aplicación de tipo "Point".',
            $response->status() === 404 => 'Mercado Pago no encontró ese posnet en tu cuenta.',
            default => 'Mercado Pago no respondió bien (código ' . $response->status() . '). Intentá de nuevo en unos minutos.',
        };
        // 422 para errores de datos del comercio; 502 cuando falla el proveedor.
        return response()->json(['error' => $message], $response->status() >= 500 ? 502 : 422);
    }
}
