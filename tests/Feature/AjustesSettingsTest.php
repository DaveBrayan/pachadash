<?php

namespace Tests\Feature;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AjustesSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajustes_renders_libelula_and_notifications_tabs(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/ajustes');

        $response->assertStatus(200);
        $response->assertSee('id="sec-payments"', false);
        $response->assertSee('id="set_default_currency"', false);
        $response->assertSee('id="sw_currency_bob_enabled"', false);
        $response->assertSee('id="sw_currency_usd_enabled"', false);
        $response->assertSee('id="set_usd_exchange_rate"', false);
        $response->assertSee('id="sec-notifications"', false);
        $response->assertSee('id="set_libelula_appkey"', false);
        $response->assertSee('id="sw_paypal_enabled"', false);
        $response->assertSee('id="set_paypal_client_id"', false);
        $response->assertSee('id="set_paypal_client_secret"', false);
        $response->assertSee('id="set_paypal_webhook_id"', false);
        $response->assertSee('https://recursos.pachabol.com/api/paypal/webhook');
        $response->assertSee('id="set_mail_password"', false);
        $response->assertSee('id="libelulaSystemsCardsGrid"', false);
        $response->assertSee('Recursos Pachabol');
        $response->assertSee('https://recursos.pachabol.com/api/libelula/callback');
        $response->assertSee('Pasarela de Pagos (Libélula)');
    }

    public function test_ajustes_saves_libelula_and_notifications_in_db_without_modifying_env(): void
    {
        $envPath = base_path('.env');
        $envBefore = file_exists($envPath) ? file_get_contents($envPath) : null;

        $payload = [
            'platform_name' => 'PachaDash Pro',
            'ecosystem_name' => 'Pachabol Ecosistema Integral',
            'timezone' => 'America/La_Paz',
            'default_currency' => 'USD',
            'currency_bob_enabled' => true,
            'currency_usd_enabled' => true,
            'usd_exchange_rate' => 7.05,
            'maintenance_mode' => false,
            'require_2fa' => true,
            'session_timeout_minutes' => 60,
            'pachalab_api_key' => 'pk_test_123456',
            'aws_s3_bucket' => 's3://pachabol-vault',

            'libelula_enabled' => true,
            'libelula_environment' => 'sandbox',
            'libelula_api_url' => 'https://api.libelula.bo',
            'libelula_appkey' => '588e5e10-d794-4910-91d2-b3952b54df4d',
            'libelula_moneda' => 'BOB',
            'libelula_systems' => [
                [
                    'key' => 'recursos',
                    'name' => 'Recursos Pachabol',
                    'badge' => 'Tienda Activa',
                    'callback_url' => 'https://recursos.pachabol.com/api/libelula/callback',
                    'url_retorno' => 'https://recursos.pachabol.com/mi-perfil',
                    'expiration_hours' => 72,
                    'is_active' => true,
                ],
                [
                    'key' => 'pachacongress',
                    'name' => 'PachaCongress',
                    'badge' => 'Eventos & Congresos',
                    'callback_url' => 'https://congresos.pachabol.com/api/libelula/callback',
                    'url_retorno' => 'https://congresos.pachabol.com/mi-entrada',
                    'expiration_hours' => 24,
                    'is_active' => true,
                ],
            ],
            'libelula_emite_factura' => true,
            'libelula_tipo_factura' => 'Servicios',
            'libelula_codigo_documento_sector' => '1',
            'libelula_codigo_punto_venta' => 'PV-01',
            'libelula_actividad_economica' => '620100',
            'libelula_codigo_producto_sin' => '83141',
            'libelula_expiration_hours' => 72,

            'notify_quotes' => true,
            'notify_payments' => true,
            'notify_security' => true,
            'mail_from_address' => 'notificaciones@pachabol.com',
            'mail_from_name' => 'Pachabol Notificaciones',
            'mail_notify_recipient' => 'finanzas@pachabol.com',
            'mail_host' => 'mail.pachabol.com',
            'mail_port' => 465,
            'mail_encryption' => 'ssl',
            'mail_username' => 'notificaciones@pachabol.com',
            'mail_password' => 'secreto-smtp-2026',

            'paypal_enabled' => true,
            'paypal_environment' => 'sandbox',
            'paypal_client_id' => 'AZDxjDScFpQtjWTOUtWKbyN',
            'paypal_client_secret' => 'pp-secret-xyz-2026',
            'paypal_webhook_id' => '5WH48273AB123456C',
            'paypal_brand_name' => 'Recursos Pachabol Test',

            'bunny_enabled' => true,
            'bunny_storage_zone' => 'pachabol-drive',
            'bunny_api_key' => 'bunny-rw-secret-2026',
            'bunny_storage_host' => 'https://storage.bunnycdn.com',
            'bunny_base_path' => 'PachaDash',
            'bunny_cdn_url' => 'https://descargas.pachabol.com',
            'bunny_cdn_token_key' => 'cdn-token-secret-2026',
            'bunny_cdn_token_ttl' => 7200,
        ];

        $res = $this->postJson('/api/ajustes/save', $payload);
        $res->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonPath('settings.has_libelula_appkey', true)
            ->assertJsonPath('settings.has_paypal_client_secret', true)
            ->assertJsonPath('settings.paypal_enabled', true)
            ->assertJsonPath('settings.bunny_enabled', true)
            ->assertJsonPath('settings.has_bunny_api_key', true)
            ->assertJsonPath('settings.bunny_storage_zone', 'pachabol-drive')
            ->assertJsonPath('settings.bunny_cdn_url', 'https://descargas.pachabol.com')
            ->assertJsonPath('settings.has_bunny_cdn_token_key', true)
            ->assertJsonPath('settings.bunny_cdn_token_ttl', 7200)
            ->assertJsonPath('settings.has_mail_password', true)
            ->assertJsonPath('settings.libelula_enabled', true)
            ->assertJsonPath('settings.default_currency', 'USD')
            ->assertJsonPath('settings.usd_exchange_rate', 7.05);

        $this->assertSame('588e5e10-d794-4910-91d2-b3952b54df4d', SystemSetting::getValue('libelula_appkey'));
        $this->assertSame('1', SystemSetting::getValue('paypal_enabled'));
        $this->assertSame('AZDxjDScFpQtjWTOUtWKbyN', SystemSetting::getValue('paypal_client_id'));
        $this->assertSame('pp-secret-xyz-2026', SystemSetting::getValue('paypal_client_secret'));
        $this->assertSame('5WH48273AB123456C', SystemSetting::getValue('paypal_webhook_id'));
        $this->assertSame('1', SystemSetting::getValue('bunny_enabled'));
        $this->assertSame('pachabol-drive', SystemSetting::getValue('bunny_storage_zone'));
        $this->assertSame('bunny-rw-secret-2026', SystemSetting::getValue('bunny_api_key'));
        $this->assertSame('PachaDash', SystemSetting::getValue('bunny_base_path'));
        $this->assertSame('https://descargas.pachabol.com', SystemSetting::getValue('bunny_cdn_url'));
        $this->assertSame('cdn-token-secret-2026', SystemSetting::getValue('bunny_cdn_token_key'));
        $this->assertSame('7200', SystemSetting::getValue('bunny_cdn_token_ttl'));
        $this->assertSame('USD', SystemSetting::getValue('default_currency'));
        $this->assertSame('1', SystemSetting::getValue('currency_bob_enabled'));
        $this->assertSame('1', SystemSetting::getValue('currency_usd_enabled'));
        $this->assertSame('7.05', SystemSetting::getValue('usd_exchange_rate'));
        $this->assertSame('secreto-smtp-2026', SystemSetting::getValue('mail_password'));
        $this->assertSame('finanzas@pachabol.com', SystemSetting::getValue('mail_notify_recipient'));

        $svc = app(\App\Services\LibelulaService::class);
        $recursosRoutes = $svc->getSystemRoutes('recursos');
        $congressRoutes = $svc->getSystemRoutes('pachacongress');
        $this->assertSame('https://recursos.pachabol.com/api/libelula/callback', $recursosRoutes['callback_url']);
        $this->assertSame(72, $recursosRoutes['expiration_hours']);
        $this->assertSame('https://congresos.pachabol.com/api/libelula/callback', $congressRoutes['callback_url']);
        $this->assertSame('https://congresos.pachabol.com/mi-entrada', $congressRoutes['url_retorno']);
        $this->assertSame(24, $congressRoutes['expiration_hours']);

        // Re-guardar con secretos vacíos preserva los ya guardados en BD y normaliza coma decimal
        $payload['libelula_appkey'] = '';
        $payload['paypal_client_secret'] = '';
        $payload['bunny_api_key'] = '';
        $payload['bunny_cdn_token_key'] = '';
        $payload['mail_password'] = '';
        $payload['usd_exchange_rate'] = '7,25';
        $this->postJson('/api/ajustes/save', $payload)
            ->assertStatus(200)
            ->assertJsonPath('settings.usd_exchange_rate', 7.25);
        $this->assertSame('7.25', SystemSetting::getValue('usd_exchange_rate'));
        $this->actingAs(User::factory()->create())->get('/ajustes')->assertStatus(200)->assertSee('value="7.25"', false);
        $this->assertSame('588e5e10-d794-4910-91d2-b3952b54df4d', SystemSetting::getValue('libelula_appkey'));
        $this->assertSame('bunny-rw-secret-2026', SystemSetting::getValue('bunny_api_key'));
        $this->assertSame('cdn-token-secret-2026', SystemSetting::getValue('bunny_cdn_token_key'));
        $this->assertSame('pp-secret-xyz-2026', SystemSetting::getValue('paypal_client_secret'));
        $this->assertSame('secreto-smtp-2026', SystemSetting::getValue('mail_password'));

        if ($envBefore !== null) {
            $this->assertSame($envBefore, file_get_contents($envPath));
        }

        // Probar conexión Libélula usando appkey almacenada en BD
        Http::fake([
            'https://api.libelula.bo/rest/deuda/consultar_pagos' => Http::response([
                'error' => 0,
                'mensaje' => '0 pagos encontrados.',
                'datos' => [],
            ], 200),
        ]);

        $testRes = $this->postJson('/api/ajustes/libelula/test', []);
        $testRes->assertStatus(200)
            ->assertJson(['status' => 'success']);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.libelula.bo/rest/deuda/consultar_pagos'
                && ($request['appkey'] ?? '') === '588e5e10-d794-4910-91d2-b3952b54df4d';
        });

        // Probar conexión PayPal OAuth2 usando credenciales en BD
        Http::fake([
            'https://api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response([
                'access_token' => 'A21AAFakeToken',
                'app_id' => 'APP-80W284485P519543T',
                'expires_in' => 32400,
            ], 200),
        ]);

        $ppTest = $this->postJson('/api/ajustes/paypal/test', []);
        $ppTest->assertStatus(200)
            ->assertJson(['status' => 'success']);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api-m.sandbox.paypal.com/v1/oauth2/token'
                && $request->hasHeader('Authorization');
        });

        // Probar conexión Bunny.net Storage usando AccessKey guardada en BD
        Http::fake([
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/' => Http::response([
                ['ObjectName' => 'pack-syso', 'IsDirectory' => true],
            ], 200),
        ]);

        $bunnyTest = $this->postJson('/api/ajustes/bunny/test', []);
        $bunnyTest->assertStatus(200)
            ->assertJson(['status' => 'success']);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://storage.bunnycdn.com/pachabol-drive/PachaDash/'
                && ($request->header('AccessKey')[0] ?? '') === 'bunny-rw-secret-2026';
        });
    }
}
