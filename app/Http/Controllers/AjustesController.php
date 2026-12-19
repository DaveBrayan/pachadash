<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Services\BunnyStorageService;
use App\Services\LibelulaService;
use App\Services\PayPalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AjustesController extends Controller
{
    public function index(): View
    {
        SystemSetting::ensureDefaults();
        $settings = $this->buildClientSettingsPayload();
        return view('ajustes.index', compact('settings'));
    }

    public function getSettings(): JsonResponse
    {
        SystemSetting::ensureDefaults();
        return response()->json([
            'status' => 'success',
            'settings' => $this->buildClientSettingsPayload(),
        ]);
    }

    /**
     * Guarda TODOS los ajustes generales, seguridad, API, Libélula y Notificaciones/SMTP
     * únicamente en base de datos (sin modificar archivos .env).
     */
    public function saveSettings(Request $request): JsonResponse
    {
        SystemSetting::ensureDefaults();

        if ($request->filled('usd_exchange_rate')) {
            $request->merge([
                'usd_exchange_rate' => str_replace(',', '.', trim((string) $request->input('usd_exchange_rate'))),
            ]);
        }

        $validated = $request->validate([
            'platform_name' => ['required', 'string', 'max:120'],
            'ecosystem_name' => ['required', 'string', 'max:160'],
            'timezone' => ['required', 'string', 'max:80'],
            'maintenance_mode' => ['nullable', 'boolean'],
            'default_currency' => ['nullable', 'string', 'in:BOB,USD'],
            'currency_bob_enabled' => ['nullable', 'boolean'],
            'currency_usd_enabled' => ['nullable', 'boolean'],
            'usd_exchange_rate' => ['nullable', 'numeric', 'min:0.1', 'max:999'],

            'require_2fa' => ['nullable', 'boolean'],
            'session_timeout_minutes' => ['required', 'integer', 'min:5', 'max:1440'],

            'pachalab_api_key' => ['nullable', 'string', 'max:255'],
            'aws_s3_bucket' => ['nullable', 'string', 'max:255'],

            'bunny_enabled' => ['nullable', 'boolean'],
            'bunny_storage_zone' => ['nullable', 'string', 'max:120'],
            'bunny_api_key' => ['nullable', 'string', 'max:255'],
            'bunny_storage_host' => ['nullable', 'url', 'max:255'],
            'bunny_base_path' => ['nullable', 'string', 'max:190'],
            'bunny_cdn_url' => ['nullable', 'url', 'max:255'],
            'bunny_cdn_token_key' => ['nullable', 'string', 'max:255'],
            'bunny_cdn_token_ttl' => ['nullable', 'integer', 'min:60', 'max:86400'],

            'libelula_enabled' => ['nullable', 'boolean'],
            'libelula_environment' => ['required', 'string', 'in:sandbox,production'],
            'libelula_api_url' => ['required', 'url', 'max:255'],
            'libelula_appkey' => ['nullable', 'string', 'max:255'],
            'libelula_moneda' => ['required', 'string', 'in:BOB,USD'],
            'libelula_callback_url' => ['nullable', 'url', 'max:500'],
            'libelula_url_retorno' => ['nullable', 'url', 'max:500'],
            'libelula_emite_factura' => ['nullable', 'boolean'],
            'libelula_tipo_factura' => ['required', 'string', 'in:Servicios,Productos,ServiciosConDescuentosDiscriminados'],
            'libelula_codigo_documento_sector' => ['nullable', 'string', 'max:20'],
            'libelula_codigo_punto_venta' => ['nullable', 'string', 'max:60'],
            'libelula_actividad_economica' => ['nullable', 'string', 'max:120'],
            'libelula_codigo_producto_sin' => ['nullable', 'string', 'max:120'],
            'libelula_expiration_hours' => ['nullable', 'integer', 'min:1', 'max:720'],
            'libelula_systems' => ['nullable', 'array'],
            'libelula_systems.*.key' => ['nullable', 'string', 'max:60'],
            'libelula_systems.*.name' => ['required_with:libelula_systems', 'string', 'max:120'],
            'libelula_systems.*.badge' => ['nullable', 'string', 'max:80'],
            'libelula_systems.*.callback_url' => ['nullable', 'url', 'max:500'],
            'libelula_systems.*.url_retorno' => ['nullable', 'url', 'max:500'],
            'libelula_systems.*.expiration_hours' => ['nullable', 'integer', 'min:1', 'max:720'],
            'libelula_systems.*.is_active' => ['nullable', 'boolean'],

            'paypal_enabled' => ['nullable', 'boolean'],
            'paypal_environment' => ['nullable', 'string', 'in:sandbox,live'],
            'paypal_client_id' => ['nullable', 'string', 'max:255'],
            'paypal_client_secret' => ['nullable', 'string', 'max:255'],
            'paypal_webhook_id' => ['nullable', 'string', 'max:120'],
            'paypal_brand_name' => ['nullable', 'string', 'max:120'],

            'notify_quotes' => ['nullable', 'boolean'],
            'notify_payments' => ['nullable', 'boolean'],
            'notify_security' => ['nullable', 'boolean'],
            'mail_from_address' => ['required', 'email', 'max:190'],
            'mail_from_name' => ['required', 'string', 'max:190'],
            'mail_notify_recipient' => ['nullable', 'email', 'max:190'],
            'mail_host' => ['required', 'string', 'max:190'],
            'mail_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'mail_encryption' => ['required', 'string', 'in:ssl,tls,none'],
            'mail_username' => ['required', 'string', 'max:190'],
            'mail_password' => ['nullable', 'string', 'max:255'],
        ], [
            'libelula_api_url.url' => 'La URL base de la API de Libélula debe ser una URL válida.',
            'mail_from_address.email' => 'El correo remitente de notificaciones debe ser válido.',
        ]);

        $defCurrency = (string) ($validated['default_currency'] ?? SystemSetting::getValue('default_currency', 'BOB'));
        $bobEnabled = $request->has('currency_bob_enabled') ? $request->boolean('currency_bob_enabled') : true;
        $usdEnabled = $request->has('currency_usd_enabled') ? $request->boolean('currency_usd_enabled') : true;
        if (!$bobEnabled && !$usdEnabled) {
            if ($defCurrency === 'USD') {
                $usdEnabled = true;
            } else {
                $bobEnabled = true;
            }
        }
        if ($defCurrency === 'USD' && !$usdEnabled) {
            $defCurrency = 'BOB';
        } elseif ($defCurrency === 'BOB' && !$bobEnabled) {
            $defCurrency = 'USD';
        }
        $exchangeRate = number_format(max(0.1, (float) ($validated['usd_exchange_rate'] ?? SystemSetting::getValue('usd_exchange_rate', '6.96'))), 2, '.', '');

        SystemSetting::setMany('general', [
            'platform_name' => $validated['platform_name'],
            'ecosystem_name' => $validated['ecosystem_name'],
            'timezone' => $validated['timezone'],
            'maintenance_mode' => $request->boolean('maintenance_mode') ? '1' : '0',
            'default_currency' => $defCurrency,
            'currency_bob_enabled' => $bobEnabled ? '1' : '0',
            'currency_usd_enabled' => $usdEnabled ? '1' : '0',
            'usd_exchange_rate' => $exchangeRate,
        ]);

        SystemSetting::setMany('security', [
            'require_2fa' => $request->boolean('require_2fa') ? '1' : '0',
            'session_timeout_minutes' => (string) $validated['session_timeout_minutes'],
        ]);

        SystemSetting::setMany('api', [
            'pachalab_api_key' => $validated['pachalab_api_key'] ?? '',
            'aws_s3_bucket' => $validated['aws_s3_bucket'] ?? '',
        ], ['pachalab_api_key']);

        $bunnyHost = trim((string) ($validated['bunny_storage_host'] ?? ''));
        $bunnyHost = $bunnyHost !== '' ? rtrim($bunnyHost, '/') : BunnyStorageService::DEFAULT_HOST;
        $bunnyBase = trim(str_replace(['\\', '..'], ['/', ''], (string) ($validated['bunny_base_path'] ?? 'PachaDash')), '/');
        $bunnyCdnUrl = trim((string) ($validated['bunny_cdn_url'] ?? ''));
        $bunnyCdnUrl = $bunnyCdnUrl !== '' ? rtrim($bunnyCdnUrl, '/') : '';
        $bunnyCdnTtl = max(60, min(86400, (int) ($validated['bunny_cdn_token_ttl'] ?? 3600)));

        SystemSetting::setMany('storage_bunny', [
            'bunny_enabled' => $request->boolean('bunny_enabled') ? '1' : '0',
            'bunny_storage_zone' => trim((string) ($validated['bunny_storage_zone'] ?? '')),
            'bunny_api_key' => trim((string) ($validated['bunny_api_key'] ?? '')),
            'bunny_storage_host' => $bunnyHost,
            'bunny_base_path' => $bunnyBase,
            'bunny_cdn_url' => $bunnyCdnUrl,
            'bunny_cdn_token_key' => trim((string) ($validated['bunny_cdn_token_key'] ?? '')),
            'bunny_cdn_token_ttl' => (string) $bunnyCdnTtl,
        ], ['bunny_api_key', 'bunny_cdn_token_key']);

        $systemsInput = $request->input('libelula_systems');
        $normalizedSystems = [];
        if (is_array($systemsInput) && !empty($systemsInput)) {
            foreach ($systemsInput as $idx => $item) {
                $name = trim((string) ($item['name'] ?? 'Sistema ' . ($idx + 1)));
                $rawKey = trim((string) ($item['key'] ?? ''));
                $key = Str::slug($rawKey ?: $name, '_');
                if ($key === '') {
                    $key = 'sistema_' . ($idx + 1);
                }
                $normalizedSystems[] = [
                    'key' => $key,
                    'name' => $name,
                    'badge' => trim((string) ($item['badge'] ?? '')) ?: ($key === 'recursos' ? 'Tienda Activa' : 'Sistema Integrado'),
                    'callback_url' => trim((string) ($item['callback_url'] ?? '')),
                    'url_retorno' => trim((string) ($item['url_retorno'] ?? '')),
                    'expiration_hours' => max(1, (int) ($item['expiration_hours'] ?? 48)),
                    'is_active' => array_key_exists('is_active', $item) ? filter_var($item['is_active'], FILTER_VALIDATE_BOOLEAN) : true,
                ];
            }
        } else {
            $normalizedSystems[] = [
                'key' => 'recursos',
                'name' => 'Recursos Pachabol',
                'badge' => 'Tienda Activa',
                'callback_url' => (string) ($validated['libelula_callback_url'] ?? 'https://recursos.pachabol.com/api/libelula/callback'),
                'url_retorno' => (string) ($validated['libelula_url_retorno'] ?? 'https://recursos.pachabol.com/mi-perfil'),
                'expiration_hours' => max(1, (int) ($validated['libelula_expiration_hours'] ?? 48)),
                'is_active' => true,
            ];
        }

        $primarySystem = collect($normalizedSystems)->firstWhere('key', 'recursos') ?? $normalizedSystems[0];

        SystemSetting::setMany('payments_libelula', [
            'libelula_enabled' => $request->boolean('libelula_enabled') ? '1' : '0',
            'libelula_environment' => $validated['libelula_environment'],
            'libelula_api_url' => rtrim($validated['libelula_api_url'], '/'),
            'libelula_appkey' => $validated['libelula_appkey'] ?? '',
            'libelula_moneda' => $validated['libelula_moneda'],
            'libelula_callback_url' => (string) ($primarySystem['callback_url'] ?? ''),
            'libelula_url_retorno' => (string) ($primarySystem['url_retorno'] ?? ''),
            'libelula_emite_factura' => $request->boolean('libelula_emite_factura') ? '1' : '0',
            'libelula_tipo_factura' => $validated['libelula_tipo_factura'],
            'libelula_codigo_documento_sector' => $validated['libelula_codigo_documento_sector'] ?: '1',
            'libelula_codigo_punto_venta' => $validated['libelula_codigo_punto_venta'] ?? '',
            'libelula_actividad_economica' => $validated['libelula_actividad_economica'] ?? '',
            'libelula_codigo_producto_sin' => $validated['libelula_codigo_producto_sin'] ?? '',
            'libelula_expiration_hours' => (string) ($primarySystem['expiration_hours'] ?? 48),
            'libelula_systems_json' => json_encode($normalizedSystems, JSON_UNESCAPED_UNICODE),
        ], ['libelula_appkey']);

        SystemSetting::setMany('payments_paypal', [
            'paypal_enabled' => $request->boolean('paypal_enabled') ? '1' : '0',
            'paypal_environment' => (string) ($validated['paypal_environment'] ?? 'sandbox'),
            'paypal_client_id' => trim((string) ($validated['paypal_client_id'] ?? '')),
            'paypal_client_secret' => trim((string) ($validated['paypal_client_secret'] ?? '')),
            'paypal_webhook_id' => trim((string) ($validated['paypal_webhook_id'] ?? '')),
            'paypal_brand_name' => trim((string) ($validated['paypal_brand_name'] ?? '')) ?: 'Recursos Pachabol',
        ], ['paypal_client_secret']);

        SystemSetting::setMany('notifications_mail', [
            'notify_quotes' => $request->boolean('notify_quotes') ? '1' : '0',
            'notify_payments' => $request->boolean('notify_payments') ? '1' : '0',
            'notify_security' => $request->boolean('notify_security') ? '1' : '0',
            'mail_from_address' => $validated['mail_from_address'],
            'mail_from_name' => $validated['mail_from_name'],
            'mail_notify_recipient' => $validated['mail_notify_recipient'] ?? '',
            'mail_host' => $validated['mail_host'],
            'mail_port' => (string) $validated['mail_port'],
            'mail_encryption' => $validated['mail_encryption'],
            'mail_username' => $validated['mail_username'],
            'mail_password' => $validated['mail_password'] ?? '',
        ], ['mail_password']);

        return response()->json([
            'status' => 'success',
            'message' => 'Todos los ajustes (incluyendo Libélula y Notificaciones SMTP) se guardaron en la base de datos sin modificar archivos .env.',
            'settings' => $this->buildClientSettingsPayload(),
        ]);
    }

    /**
     * Prueba la conexión contra Libélula (/rest/deuda/consultar_pagos) usando el appkey guardado en BD.
     */
    public function testLibelulaConnection(Request $request, LibelulaService $libelula): JsonResponse
    {
        SystemSetting::ensureDefaults();

        $appkey = $request->filled('libelula_appkey')
            ? trim((string) $request->input('libelula_appkey'))
            : null;
        $apiUrl = $request->filled('libelula_api_url')
            ? trim((string) $request->input('libelula_api_url'))
            : null;

        $result = $libelula->testConnection($appkey, $apiUrl);

        if ($result['ok']) {
            return response()->json([
                'status' => 'success',
                'message' => 'Conexión verificada con Libélula: ' . $result['message'],
                'libelula_response' => $result['data'],
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => $result['message'],
            'libelula_response' => $result['data'],
        ], 422);
    }

    /**
     * Prueba la autenticación OAuth2 contra PayPal (/v1/oauth2/token).
     */
    public function testPayPalConnection(Request $request, PayPalService $paypal): JsonResponse
    {
        SystemSetting::ensureDefaults();

        $env = $request->filled('paypal_environment')
            ? trim((string) $request->input('paypal_environment'))
            : null;
        $clientId = $request->filled('paypal_client_id')
            ? trim((string) $request->input('paypal_client_id'))
            : null;
        $secret = $request->filled('paypal_client_secret')
            ? trim((string) $request->input('paypal_client_secret'))
            : null;

        $result = $paypal->testConnection($env, $clientId, $secret);

        if ($result['ok']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
                'paypal_response' => $result['data'],
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => $result['message'],
            'paypal_response' => $result['data'],
        ], 422);
    }

    /**
     * Prueba la conexión y credenciales contra Bunny.net Edge Storage API.
     */
    public function testBunnyConnection(Request $request, BunnyStorageService $bunny): JsonResponse
    {
        SystemSetting::ensureDefaults();

        $overrides = [];
        foreach (['bunny_storage_zone', 'bunny_api_key', 'bunny_storage_host', 'bunny_base_path'] as $key) {
            if ($request->filled($key)) {
                $overrides[$key] = trim((string) $request->input($key));
            }
        }

        $result = $bunny->testConnection($overrides);

        if (!empty($result['ok'])) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => $result['message'] ?? 'No se pudo conectar con Bunny.net.',
        ], 422);
    }

    /**
     * Envía correo de prueba aplicando en memoria la configuración SMTP guardada en BD (sin tocar .env).
     */
    public function testNotificationMail(Request $request): JsonResponse
    {
        SystemSetting::ensureDefaults();
        $db = SystemSetting::getGroup('notifications_mail');

        $targetEmail = trim((string) ($request->input('test_email') ?: ($db['mail_notify_recipient'] ?? $db['mail_from_address'] ?? '')));
        if (!filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ingresa un correo destino válido para realizar la prueba.',
            ], 422);
        }

        $host = trim((string) ($request->input('mail_host') ?: ($db['mail_host'] ?? '')));
        $port = (int) ($request->input('mail_port') ?: ($db['mail_port'] ?? 465));
        $encryption = (string) ($request->input('mail_encryption') ?: ($db['mail_encryption'] ?? 'ssl'));
        $username = trim((string) ($request->input('mail_username') ?: ($db['mail_username'] ?? '')));
        $password = $request->filled('mail_password')
            ? (string) $request->input('mail_password')
            : (string) ($db['mail_password'] ?? '');
        $fromAddress = trim((string) ($request->input('mail_from_address') ?: ($db['mail_from_address'] ?? 'notificaciones@pachabol.com')));
        $fromName = trim((string) ($request->input('mail_from_name') ?: ($db['mail_from_name'] ?? 'PachaDash - Notificaciones')));

        if ($host === '' || $username === '' || $password === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Falta el servidor SMTP, usuario o contraseña en la configuración guardada en base de datos.',
            ], 422);
        }

        try {
            $isSsl = ($encryption === 'ssl' || $port === 465);
            Config::set('mail.default', 'smtp');
            Config::set('mail.mailers.smtp.transport', 'smtp');
            Config::set('mail.mailers.smtp.scheme', $isSsl ? 'smtps' : null);
            Config::set('mail.mailers.smtp.host', $host);
            Config::set('mail.mailers.smtp.port', $port);
            Config::set('mail.mailers.smtp.username', $username);
            Config::set('mail.mailers.smtp.password', $password);
            Config::set('mail.mailers.smtp.verify_peer', false);
            Config::set('mail.from.address', $fromAddress);
            Config::set('mail.from.name', $fromName);

            Mail::purge('smtp');

            $html = "
                <div style='font-family:Arial,sans-serif; max-width:560px; margin:0 auto; padding:24px; border:1px solid #d5e4e6; border-radius:14px; background:#ffffff;'>
                    <h2 style='color:#06454a; margin-top:0;'>✓ Correo de Prueba — Ajustes PachaDash</h2>
                    <p style='color:#273b43; font-size:14px;'>Este correo fue enviado usando exclusivamente la configuración SMTP guardada en la <strong>base de datos MySQL</strong> (sin modificar <code>.env</code>).</p>
                    <p style='margin:6px 0; font-size:13px;'><strong>Servidor:</strong> {$host}:{$port} (" . strtoupper($encryption) . ")</p>
                    <p style='margin:6px 0; font-size:13px;'><strong>Remitente:</strong> {$fromName} &lt;{$fromAddress}&gt;</p>
                </div>
            ";

            Mail::mailer('smtp')->html($html, function ($message) use ($targetEmail, $fromAddress, $fromName) {
                $message->from($fromAddress, $fromName)
                    ->to($targetEmail)
                    ->subject("✓ Prueba de Notificaciones SMTP — {$fromName}");
            });

            return response()->json([
                'status' => 'success',
                'message' => "¡Correo de prueba enviado a {$targetEmail} usando la configuración de base de datos!",
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se pudo enviar el correo de prueba: ' . $e->getMessage(),
            ], 500);
        }
    }

    protected function buildClientSettingsPayload(): array
    {
        $flat = SystemSetting::getAllFlat();

        $appkeyRaw = (string) ($flat['libelula_appkey'] ?? '');
        $paypalSecretRaw = (string) ($flat['paypal_client_secret'] ?? '');
        $bunnyApiKeyRaw = (string) ($flat['bunny_api_key'] ?? '');
        $bunnyCdnTokenRaw = (string) ($flat['bunny_cdn_token_key'] ?? '');
        $mailPassRaw = (string) ($flat['mail_password'] ?? '');
        $apiRaw = (string) ($flat['pachalab_api_key'] ?? '');

        $systems = json_decode((string) ($flat['libelula_systems_json'] ?? '[]'), true);
        if (!is_array($systems) || empty($systems)) {
            $systems = [
                [
                    'key' => 'recursos',
                    'name' => 'Recursos Pachabol',
                    'badge' => 'Tienda Activa',
                    'callback_url' => $flat['libelula_callback_url'] ?? 'https://recursos.pachabol.com/api/libelula/callback',
                    'url_retorno' => $flat['libelula_url_retorno'] ?? 'https://recursos.pachabol.com/mi-perfil',
                    'expiration_hours' => (int) ($flat['libelula_expiration_hours'] ?? 48),
                    'is_active' => true,
                ],
            ];
        }

        return [
            'platform_name' => $flat['platform_name'],
            'ecosystem_name' => $flat['ecosystem_name'],
            'timezone' => $flat['timezone'],
            'maintenance_mode' => ($flat['maintenance_mode'] ?? '0') === '1',
            'default_currency' => $flat['default_currency'] ?? 'BOB',
            'currency_bob_enabled' => ($flat['currency_bob_enabled'] ?? '1') === '1',
            'currency_usd_enabled' => ($flat['currency_usd_enabled'] ?? '1') === '1',
            'usd_exchange_rate' => (float) ($flat['usd_exchange_rate'] ?? 6.96),

            'require_2fa' => ($flat['require_2fa'] ?? '1') === '1',
            'session_timeout_minutes' => (int) ($flat['session_timeout_minutes'] ?? 30),

            'has_pachalab_api_key' => trim($apiRaw) !== '',
            'pachalab_api_key_masked' => SystemSetting::maskSecret($apiRaw),
            'aws_s3_bucket' => $flat['aws_s3_bucket'] ?? '',

            'bunny_enabled' => ($flat['bunny_enabled'] ?? '0') === '1',
            'bunny_storage_zone' => $flat['bunny_storage_zone'] ?? 'pachabol-drive',
            'has_bunny_api_key' => trim($bunnyApiKeyRaw) !== '',
            'bunny_api_key_masked' => SystemSetting::maskSecret($bunnyApiKeyRaw),
            'bunny_storage_host' => $flat['bunny_storage_host'] ?? BunnyStorageService::DEFAULT_HOST,
            'bunny_base_path' => $flat['bunny_base_path'] ?? 'PachaDash',
            'bunny_cdn_url' => $flat['bunny_cdn_url'] ?? '',
            'has_bunny_cdn_token_key' => trim($bunnyCdnTokenRaw) !== '',
            'bunny_cdn_token_key_masked' => SystemSetting::maskSecret($bunnyCdnTokenRaw),
            'bunny_cdn_token_ttl' => (int) ($flat['bunny_cdn_token_ttl'] ?? 3600),

            'libelula_enabled' => ($flat['libelula_enabled'] ?? '0') === '1',
            'libelula_environment' => $flat['libelula_environment'] ?? 'sandbox',
            'libelula_api_url' => $flat['libelula_api_url'] ?? 'https://api.libelula.bo',
            'has_libelula_appkey' => trim($appkeyRaw) !== '',
            'libelula_appkey_masked' => SystemSetting::maskSecret($appkeyRaw),
            'libelula_moneda' => $flat['libelula_moneda'] ?? 'BOB',
            'libelula_callback_url' => $flat['libelula_callback_url'] ?? '',
            'libelula_url_retorno' => $flat['libelula_url_retorno'] ?? '',
            'libelula_emite_factura' => ($flat['libelula_emite_factura'] ?? '0') === '1',
            'libelula_tipo_factura' => $flat['libelula_tipo_factura'] ?? 'Servicios',
            'libelula_codigo_documento_sector' => $flat['libelula_codigo_documento_sector'] ?? '1',
            'libelula_codigo_punto_venta' => $flat['libelula_codigo_punto_venta'] ?? '',
            'libelula_actividad_economica' => $flat['libelula_actividad_economica'] ?? '',
            'libelula_codigo_producto_sin' => $flat['libelula_codigo_producto_sin'] ?? '',
            'libelula_expiration_hours' => (int) ($flat['libelula_expiration_hours'] ?? 48),
            'libelula_systems' => $systems,

            'paypal_enabled' => ($flat['paypal_enabled'] ?? '0') === '1',
            'paypal_environment' => $flat['paypal_environment'] ?? 'sandbox',
            'paypal_client_id' => $flat['paypal_client_id'] ?? '',
            'has_paypal_client_secret' => trim($paypalSecretRaw) !== '',
            'paypal_client_secret_masked' => SystemSetting::maskSecret($paypalSecretRaw),
            'paypal_webhook_id' => $flat['paypal_webhook_id'] ?? '',
            'paypal_brand_name' => $flat['paypal_brand_name'] ?? 'Recursos Pachabol',

            'notify_quotes' => ($flat['notify_quotes'] ?? '1') === '1',
            'notify_payments' => ($flat['notify_payments'] ?? '1') === '1',
            'notify_security' => ($flat['notify_security'] ?? '1') === '1',
            'mail_from_address' => $flat['mail_from_address'] ?? 'notificaciones@pachabol.com',
            'mail_from_name' => $flat['mail_from_name'] ?? 'Pachabol - Notificaciones',
            'mail_notify_recipient' => $flat['mail_notify_recipient'] ?? 'notificaciones@pachabol.com',
            'mail_host' => $flat['mail_host'] ?? 'mail.pachabol.com',
            'mail_port' => (int) ($flat['mail_port'] ?? 465),
            'mail_encryption' => $flat['mail_encryption'] ?? 'ssl',
            'mail_username' => $flat['mail_username'] ?? 'notificaciones@pachabol.com',
            'has_mail_password' => trim($mailPassRaw) !== '',
            'mail_password_masked' => SystemSetting::maskSecret($mailPassRaw),
        ];
    }
}
