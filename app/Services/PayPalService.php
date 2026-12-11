<?php

namespace App\Services;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;

class PayPalService
{
    public function getConfig(): array
    {
        return SystemSetting::getGroup('payments_paypal');
    }

    public function baseUrl(?string $environment = null): string
    {
        $env = strtolower(trim((string) ($environment ?: ($this->getConfig()['paypal_environment'] ?? 'sandbox'))));
        return $env === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    /**
     * Prueba la autenticación OAuth2 contra PayPal (/v1/oauth2/token)
     * usando el Client ID y Client Secret almacenados en base de datos.
     */
    public function testConnection(
        ?string $overrideEnv = null,
        ?string $overrideClientId = null,
        ?string $overrideSecret = null
    ): array {
        $cfg = $this->getConfig();
        $env = strtolower(trim((string) ($overrideEnv ?: ($cfg['paypal_environment'] ?? 'sandbox'))));
        $clientId = trim((string) ($overrideClientId ?: ($cfg['paypal_client_id'] ?? '')));
        $secret = trim((string) ($overrideSecret ?: ($cfg['paypal_client_secret'] ?? '')));

        if ($clientId === '' || $secret === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'message' => 'Ingresa el Client ID y Client Secret de PayPal (o guárdalos primero) para probar la conexión.',
                'data' => null,
            ];
        }

        $url = $this->baseUrl($env) . '/v1/oauth2/token';
        $verifyOption = $this->resolveSslVerifyOption();

        try {
            $response = Http::timeout(15)
                ->withOptions(['verify' => $verifyOption])
                ->withBasicAuth($clientId, $secret)
                ->asForm()
                ->acceptJson()
                ->post($url, ['grant_type' => 'client_credentials']);
        } catch (\Throwable $e) {
            $msg = $e->getMessage();
            $isSslIssuerErr = str_contains($msg, 'cURL error 60')
                || str_contains($msg, 'cURL error 77')
                || str_contains($msg, 'SSL certificate problem');

            if ($isSslIssuerErr && app()->isLocal()) {
                try {
                    $response = Http::timeout(15)
                        ->withoutVerifying()
                        ->withBasicAuth($clientId, $secret)
                        ->asForm()
                        ->acceptJson()
                        ->post($url, ['grant_type' => 'client_credentials']);
                } catch (\Throwable $retryEx) {
                    return [
                        'ok' => false,
                        'status_code' => 502,
                        'message' => 'No se pudo conectar con PayPal: ' . $retryEx->getMessage(),
                        'data' => null,
                    ];
                }
            } else {
                return [
                    'ok' => false,
                    'status_code' => 502,
                    'message' => 'No se pudo conectar con PayPal: ' . $msg,
                    'data' => null,
                ];
            }
        }

        $json = $response->json();
        if (!is_array($json)) {
            return [
                'ok' => false,
                'status_code' => $response->status(),
                'message' => 'PayPal devolvió una respuesta no válida (HTTP ' . $response->status() . ').',
                'data' => $response->body(),
            ];
        }

        if ($response->successful() && !empty($json['access_token'])) {
            $envLabel = $env === 'live' ? 'Producción (Live)' : 'Pruebas (Sandbox)';
            return [
                'ok' => true,
                'status_code' => 200,
                'message' => "Credenciales PayPal válidas en {$envLabel}. App ID: " . ($json['app_id'] ?? 'OK'),
                'data' => [
                    'environment' => $env,
                    'app_id' => $json['app_id'] ?? null,
                    'expires_in' => $json['expires_in'] ?? null,
                ],
            ];
        }

        $errMsg = $json['error_description'] ?? ($json['error'] ?? 'Credenciales PayPal rechazadas.');

        if ($response->status() === 401 || str_contains(strtolower((string) $errMsg), 'authentication failed')) {
            $altEnv = $env === 'live' ? 'sandbox' : 'live';
            $altUrl = $this->baseUrl($altEnv) . '/v1/oauth2/token';
            try {
                $altResp = Http::timeout(10)
                    ->withOptions(['verify' => $verifyOption])
                    ->withBasicAuth($clientId, $secret)
                    ->asForm()
                    ->acceptJson()
                    ->post($altUrl, ['grant_type' => 'client_credentials']);
                $altJson = $altResp->json();
                if ($altResp->successful() && !empty($altJson['access_token'])) {
                    $curLabel = $env === 'live' ? 'Live (Producción)' : 'Sandbox (Pruebas)';
                    $altLabel = $altEnv === 'live' ? 'Live (Producción)' : 'Sandbox (Pruebas)';
                    $errMsg = "Tus llaves SÍ son válidas para {$altLabel}, pero tienes seleccionado {$curLabel}. Cambia 'Entorno PayPal' a {$altLabel} y haz clic en Guardar Ajustes.";
                    return [
                        'ok' => false,
                        'status_code' => 422,
                        'message' => $errMsg,
                        'data' => $json,
                    ];
                }
            } catch (\Throwable) {
                // Ignorar error de diagnóstico alternativo
            }
            $errMsg = "PayPal rechazó el Client ID o Client Secret en modo " . ($env === 'live' ? 'Live' : 'Sandbox')
                . " ({$errMsg}). Verifica que hayas pegado AMBOS (Client ID y Client Secret) de la misma App REST de developer.paypal.com y presionado Guardar Ajustes.";
        }

        return [
            'ok' => false,
            'status_code' => $response->status(),
            'message' => $errMsg,
            'data' => $json,
        ];
    }

    protected function resolveSslVerifyOption(): bool|string
    {
        $candidates = [
            ini_get('curl.cainfo') ?: '',
            ini_get('openssl.cafile') ?: '',
            base_path('storage/certs/cacert.pem'),
            'C:/php82/extras/ssl/cacert.pem',
            'C:/Program Files/Git/mingw64/etc/ssl/certs/ca-bundle.crt',
            'C:/Program Files/Git/usr/ssl/certs/ca-bundle.crt',
            '/etc/ssl/certs/ca-certificates.crt',
            '/etc/pki/tls/certs/ca-bundle.crt',
        ];

        foreach ($candidates as $path) {
            $clean = trim((string) $path);
            if ($clean !== '' && is_file($clean)) {
                return $clean;
            }
        }

        return true;
    }
}
