<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $table = 'system_settings';

    protected $fillable = [
        'group',
        'key',
        'value',
        'is_secret',
    ];

    protected $casts = [
        'is_secret' => 'boolean',
    ];

    public static function defaults(): array
    {
        return [
            'general' => [
                'platform_name' => 'PachaDash',
                'ecosystem_name' => 'Pachabol Ecosistema Integral',
                'timezone' => 'America/La_Paz',
                'maintenance_mode' => '0',
                'default_currency' => 'BOB',
                'currency_bob_enabled' => '1',
                'currency_usd_enabled' => '1',
                'usd_exchange_rate' => '6.96',
            ],
            'security' => [
                'require_2fa' => '1',
                'session_timeout_minutes' => '30',
            ],
            'api' => [
                'pachalab_api_key' => '',
                'aws_s3_bucket' => 's3://pachabol-cloud-vault-sa-east-1',
            ],
            'storage_bunny' => [
                'bunny_enabled' => '0',
                'bunny_storage_zone' => 'pachabol-drive',
                'bunny_api_key' => '',
                'bunny_storage_host' => 'https://storage.bunnycdn.com',
                'bunny_base_path' => 'PachaDash',
                'bunny_cdn_url' => '',
                'bunny_cdn_token_key' => '',
                'bunny_cdn_token_ttl' => '3600',
            ],
            'payments_libelula' => [
                'libelula_enabled' => '0',
                'libelula_environment' => 'sandbox',
                'libelula_api_url' => 'https://api.libelula.bo',
                'libelula_appkey' => '',
                'libelula_moneda' => 'BOB',
                'libelula_callback_url' => 'https://recursos.pachabol.com/api/libelula/callback',
                'libelula_url_retorno' => 'https://recursos.pachabol.com/mi-perfil',
                'libelula_emite_factura' => '0',
                'libelula_tipo_factura' => 'Servicios',
                'libelula_codigo_documento_sector' => '1',
                'libelula_codigo_punto_venta' => '',
                'libelula_actividad_economica' => '',
                'libelula_codigo_producto_sin' => '',
                'libelula_expiration_hours' => '48',
                'libelula_systems_json' => json_encode([
                    [
                        'key' => 'recursos',
                        'name' => 'Recursos Pachabol',
                        'badge' => 'Tienda Activa',
                        'callback_url' => 'https://recursos.pachabol.com/api/libelula/callback',
                        'url_retorno' => 'https://recursos.pachabol.com/mi-perfil',
                        'expiration_hours' => 48,
                        'is_active' => true,
                    ],
                ], JSON_UNESCAPED_UNICODE),
            ],
            'payments_paypal' => [
                'paypal_enabled' => '0',
                'paypal_environment' => 'sandbox',
                'paypal_client_id' => '',
                'paypal_client_secret' => '',
                'paypal_webhook_id' => '',
                'paypal_brand_name' => 'Recursos Pachabol',
            ],
            'notifications_mail' => [
                'notify_quotes' => '1',
                'notify_payments' => '1',
                'notify_security' => '1',
                'mail_from_address' => 'notificaciones@pachabol.com',
                'mail_from_name' => 'Pachabol - Notificaciones',
                'mail_notify_recipient' => 'notificaciones@pachabol.com',
                'mail_host' => 'mail.pachabol.com',
                'mail_port' => '465',
                'mail_encryption' => 'ssl',
                'mail_username' => 'notificaciones@pachabol.com',
                'mail_password' => '',
            ],
        ];
    }

    public static function secretKeys(): array
    {
        return [
            'pachalab_api_key',
            'libelula_appkey',
            'paypal_client_secret',
            'bunny_api_key',
            'bunny_cdn_token_key',
            'mail_password',
        ];
    }

    public static function ensureDefaults(): void
    {
        $secrets = self::secretKeys();
        foreach (self::defaults() as $group => $items) {
            foreach ($items as $key => $defaultVal) {
                self::firstOrCreate(
                    ['key' => $key],
                    [
                        'group' => $group,
                        'value' => $defaultVal,
                        'is_secret' => in_array($key, $secrets, true),
                    ]
                );
            }
        }
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $row = self::where('key', $key)->first();
        if ($row) {
            return $row->value;
        }
        foreach (self::defaults() as $items) {
            if (array_key_exists($key, $items)) {
                return (string) $items[$key];
            }
        }
        return $default;
    }

    public static function getGroup(string $group): array
    {
        $base = self::defaults()[$group] ?? [];
        $stored = self::where('group', $group)->pluck('value', 'key')->toArray();
        return array_merge($base, $stored);
    }

    public static function getAllFlat(): array
    {
        $base = [];
        foreach (self::defaults() as $items) {
            $base = array_merge($base, $items);
        }
        $stored = self::pluck('value', 'key')->toArray();
        return array_merge($base, $stored);
    }

    public static function setMany(string $group, array $pairs, array $preserveIfEmptySecrets = []): void
    {
        $secrets = self::secretKeys();
        foreach ($pairs as $key => $val) {
            $isSecret = in_array($key, $secrets, true);
            $strVal = $val === null ? '' : (string) $val;

            if (in_array($key, $preserveIfEmptySecrets, true) && trim($strVal) === '') {
                continue;
            }

            self::updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'value' => $strVal,
                    'is_secret' => $isSecret,
                ]
            );
        }
    }

    public static function maskSecret(?string $val): string
    {
        $str = trim((string) $val);
        if ($str === '') {
            return '';
        }
        $len = strlen($str);
        if ($len <= 8) {
            return str_repeat('•', $len);
        }
        return substr($str, 0, 4) . str_repeat('•', min(12, $len - 8)) . substr($str, -4);
    }
}
