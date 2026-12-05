<?php

namespace App\Services;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;

class LibelulaService
{
    public function getConfig(): array
    {
        $cfg = SystemSetting::getGroup('payments_libelula');
        $cfg['libelula_api_url'] = rtrim((string) ($cfg['libelula_api_url'] ?: 'https://api.libelula.bo'), '/');
        return $cfg;
    }

    /**
     * Obtiene las rutas de callback, retorno y vigencia configuradas para un sistema específico.
     */
    public function getSystemRoutes(string $systemKey = 'recursos'): array
    {
        $cfg = $this->getConfig();
        $systems = json_decode((string) ($cfg['libelula_systems_json'] ?? '[]'), true);
        $cleanKey = strtolower(trim($systemKey));

        if (is_array($systems)) {
            foreach ($systems as $sys) {
                if (strtolower((string) ($sys['key'] ?? '')) === $cleanKey) {
                    return [
                        'key' => (string) ($sys['key'] ?? $cleanKey),
                        'name' => (string) ($sys['name'] ?? $cleanKey),
                        'callback_url' => (string) ($sys['callback_url'] ?? ($cfg['libelula_callback_url'] ?? '')),
                        'url_retorno' => (string) ($sys['url_retorno'] ?? ($cfg['libelula_url_retorno'] ?? '')),
                        'expiration_hours' => max(1, (int) ($sys['expiration_hours'] ?? ($cfg['libelula_expiration_hours'] ?? 48))),
                        'is_active' => (bool) ($sys['is_active'] ?? true),
                    ];
                }
            }
        }

        return [
            'key' => $cleanKey ?: 'recursos',
            'name' => 'Recursos Pachabol',
            'callback_url' => (string) ($cfg['libelula_callback_url'] ?? ''),
            'url_retorno' => (string) ($cfg['libelula_url_retorno'] ?? ''),
            'expiration_hours' => max(1, (int) ($cfg['libelula_expiration_hours'] ?? 48)),
            'is_active' => true,
        ];
    }

    /**
     * 1. REGISTRAR DEUDA (POST /rest/deuda/registrar) — Manual Libélula v2.145
     */
    public function registrarDeuda(
        array $orderData,
        ?string $overrideAppKey = null,
        ?string $overrideApiUrl = null,
        string $systemKey = 'recursos'
    ): array {
        $cfg = $this->getConfig();
        $routes = $this->getSystemRoutes($systemKey);
        $appkey = trim((string) ($overrideAppKey ?: ($cfg['libelula_appkey'] ?? '')));
        $baseUrl = rtrim((string) ($overrideApiUrl ?: $cfg['libelula_api_url']), '/');

        if ($appkey === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'message' => 'El appkey de Libélula no está configurado en la base de datos.',
                'data' => null,
            ];
        }

        $hours = max(1, (int) ($routes['expiration_hours'] ?? 48));
        $defaultExp = now()->addHours($hours)->format('Y-m-d');

        $payload = array_merge([
            'appkey' => $appkey,
            'moneda' => $cfg['libelula_moneda'] ?: 'BOB',
            'callback_url' => $routes['callback_url'] ?: '',
            'url_retorno' => $routes['url_retorno'] ?: '',
            'fecha_vencimiento' => $defaultExp,
            'emite_factura' => ($cfg['libelula_emite_factura'] ?? '0') === '1',
        ], $orderData);

        if (!empty($payload['emite_factura'])) {
            if (!empty($cfg['libelula_tipo_factura']) && empty($payload['tipo_factura'])) {
                $payload['tipo_factura'] = $cfg['libelula_tipo_factura'];
            }
            if (!empty($cfg['libelula_codigo_documento_sector']) && empty($payload['codigo_documento_sector'])) {
                $payload['codigo_documento_sector'] = $cfg['libelula_codigo_documento_sector'];
            }
            if (!empty($cfg['libelula_codigo_punto_venta']) && empty($payload['codigo_punto_venta'])) {
                $payload['codigo_punto_venta'] = $cfg['libelula_codigo_punto_venta'];
            }
        }

        return $this->postEndpoint($baseUrl . '/rest/deuda/registrar', $payload);
    }

    /**
     * 4. CONSULTA DE PAGOS / CONCILIACIÓN (POST /rest/deuda/consultar_pagos)
     */
    public function consultarPagos(
        string $fechaInicial,
        string $fechaFinal,
        ?string $overrideAppKey = null,
        ?string $overrideApiUrl = null
    ): array {
        $cfg = $this->getConfig();
        $appkey = trim((string) ($overrideAppKey ?: ($cfg['libelula_appkey'] ?? '')));
        $baseUrl = rtrim((string) ($overrideApiUrl ?: $cfg['libelula_api_url']), '/');

        if ($appkey === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'message' => 'Ingresa o guarda primero un appkey de Libélula en la base de datos.',
                'data' => null,
            ];
        }

        return $this->postEndpoint($baseUrl . '/rest/deuda/consultar_pagos', [
            'appkey' => $appkey,
            'fecha_inicial' => $fechaInicial,
            'fecha_final' => $fechaFinal,
        ]);
    }

    /**
     * 8. CONSULTA DE DEUDAS POR IDENTIFICADOR (POST /rest/deuda/consultar_deudas/por_identificador)
     */
    public function consultarDeudaPorIdentificador(
        ?string $identificador = null,
        ?string $codigoRecaudacion = null,
        ?string $overrideAppKey = null,
        ?string $overrideApiUrl = null
    ): array {
        $cfg = $this->getConfig();
        $appkey = trim((string) ($overrideAppKey ?: ($cfg['libelula_appkey'] ?? '')));
        $baseUrl = rtrim((string) ($overrideApiUrl ?: $cfg['libelula_api_url']), '/');

        if ($appkey === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'message' => 'El appkey de Libélula no está configurado.',
                'data' => null,
            ];
        }

        $payload = ['appkey' => $appkey];
        if (!empty($identificador)) {
            $payload['identificador'] = $identificador;
        }
        if (!empty($codigoRecaudacion)) {
            $payload['codigo_recaudacion'] = $codigoRecaudacion;
        }

        return $this->postEndpoint($baseUrl . '/rest/deuda/consultar_deudas/por_identificador', $payload);
    }

    /**
     * Verifica conectividad y validez del appkey contra /rest/deuda/consultar_pagos.
     */
    public function testConnection(?string $overrideAppKey = null, ?string $overrideApiUrl = null): array
    {
        $start = now()->startOfDay()->format('Y-m-d H:i:s');
        $end = now()->endOfDay()->format('Y-m-d H:i:s');
        return $this->consultarPagos($start, $end, $overrideAppKey, $overrideApiUrl);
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

    protected function postEndpoint(string $url, array $payload): array
    {
        $verifyOption = $this->resolveSslVerifyOption();

        try {
            $response = Http::timeout(15)
                ->withOptions(['verify' => $verifyOption])
                ->acceptJson()
                ->asJson()
                ->post($url, $payload);
        } catch (\Throwable $e) {
            $msg = $e->getMessage();
            $isSslIssuerErr = str_contains($msg, 'cURL error 60')
                || str_contains($msg, 'cURL error 77')
                || str_contains($msg, 'SSL certificate problem');

            // En entorno local de Windows (sin cacert.pem o cadena intermedia incompleta), reintenta sin bloquear pruebas locales
            if ($isSslIssuerErr && app()->isLocal()) {
                try {
                    $response = Http::timeout(15)
                        ->withoutVerifying()
                        ->acceptJson()
                        ->asJson()
                        ->post($url, $payload);
                } catch (\Throwable $retryEx) {
                    return [
                        'ok' => false,
                        'status_code' => 502,
                        'message' => 'No se pudo conectar con Libélula: ' . $retryEx->getMessage(),
                        'data' => null,
                    ];
                }
            } else {
                return [
                    'ok' => false,
                    'status_code' => 502,
                    'message' => 'No se pudo conectar con Libélula: ' . $msg,
                    'data' => null,
                ];
            }
        }

        try {
            $json = $response->json();
            if (!is_array($json)) {
                return [
                    'ok' => false,
                    'status_code' => $response->status(),
                    'message' => 'Libélula devolvió una respuesta no válida (HTTP ' . $response->status() . ').',
                    'data' => $response->body(),
                ];
            }

            $hasLibelulaError = isset($json['error']) && ((int) $json['error'] !== 0 && $json['error'] !== false);
            $ok = $response->successful() && !$hasLibelulaError;

            return [
                'ok' => $ok,
                'status_code' => $response->status(),
                'message' => $json['mensaje'] ?? ($ok ? 'Conexión exitosa con Libélula.' : 'Error reportado por Libélula.'),
                'data' => $json,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status_code' => 502,
                'message' => 'Error procesando respuesta de Libélula: ' . $e->getMessage(),
                'data' => null,
            ];
        }
    }
}
