<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\PachalabContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PachalabCmsController extends Controller
{
    /**
     * Guardar datos de una página en la base de datos MySQL y sincronizar con PachaLab
     */
    public function savePage(Request $request)
    {
        $raw = json_decode($request->getContent(), true);
        $payload = is_array($raw) ? $raw : $request->all();
        $page = $payload['page'] ?? 'home';
        $fields = $payload['fields'] ?? [];

        if (is_object($fields)) {
            $fields = (array)$fields;
        }

        if (!is_array($fields)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Los datos enviados no tienen un formato válido.'
            ], 422);
        }

        // Mapeo de alias comunes para compatibilidad total con vistas Blade
        $aliasesMap = [
            'navBrandName' => ['nav_brand', 'nav_brand_name'],
            'navBrandSlogan' => ['nav_slogan', 'nav_brand_slogan'],
            'navCtaText' => ['nav_cta_text'],
            'navCtaLink' => ['nav_cta_link'],
            'inputHomeHeroImg' => ['home_hero_img', 'homeHeroImg'],
            'footerBrandDesc' => ['footer_desc', 'footer_brand_desc'],
            'footerCopy' => ['footer_copy'],
            'footerSubline' => ['footer_subline'],
            'contactWa' => ['contact_wa'],
            'contactWaLink' => ['contact_wa_link'],
            'contactEmail' => ['contact_email'],
            'contactFb' => ['contact_fb'],
            'contactAddress' => ['contact_address'],
        ];

        // 1. Guardar o actualizar cada campo en la base de datos MySQL (pachadash)
        foreach ($fields as $key => $val) {
            $valStr = is_array($val) ? json_encode($val) : (string)$val;

            // Guardar clave original
            PachalabContent::updateOrCreate(
                ['key' => $key],
                ['page' => $page, 'value' => $valStr]
            );

            // Guardar versión snake_case si difiere
            $snakeKey = Str::snake($key);
            if ($snakeKey !== $key) {
                PachalabContent::updateOrCreate(
                    ['key' => $snakeKey],
                    ['page' => $page, 'value' => $valStr]
                );
            }

            // Guardar alias registrados
            if (isset($aliasesMap[$key])) {
                foreach ($aliasesMap[$key] as $alias) {
                    PachalabContent::updateOrCreate(
                        ['key' => $alias],
                        ['page' => $page, 'value' => $valStr]
                    );
                }
            }
        }

        // 2. Extraer todo el contenido consolidado de la base de datos
        $allContent = PachalabContent::pluck('value', 'key')->toArray();
        $formattedContent = [];
        foreach ($allContent as $k => $v) {
            if (is_string($v) && (str_starts_with($v, '{') || str_starts_with($v, '['))) {
                $decoded = json_decode($v, true);
                $formattedContent[$k] = (json_last_error() === JSON_ERROR_NONE) ? $decoded : $v;
            } else {
                $formattedContent[$k] = $v;
            }
        }

        // 3. Sincronizar directamente con el repositorio PachaLab
        $pachalabStorageDir = $this->getPachalabStorageCmsDir();
        if (!File::exists($pachalabStorageDir)) {
            File::makeDirectory($pachalabStorageDir, 0755, true, true);
        }
        $targetJsonFile = $this->getPachalabCmsFile();
        File::put($targetJsonFile, json_encode($formattedContent, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'status' => 'success',
            'message' => "¡Página '{$page}' guardada en la base de datos y sincronizada con PachaLab!",
            'page' => $page,
            'updated_count' => count($fields),
            'synced_file' => $targetJsonFile
        ]);
    }

    /**
     * Obtener todo el contenido guardado en la base de datos
     */
    public function getContent(?Request $request = null)
    {
        $allContent = PachalabContent::pluck('value', 'key')->toArray();
        $formattedContent = [];
        foreach ($allContent as $k => $v) {
            if (is_string($v) && (str_starts_with($v, '{') || str_starts_with($v, '['))) {
                $decoded = json_decode($v, true);
                $formattedContent[$k] = (json_last_error() === JSON_ERROR_NONE) ? $decoded : $v;
            } else {
                $formattedContent[$k] = $v;
            }
        }
        return response()->json($formattedContent);
    }

    /**
     * Carga la configuración de correo priorizando la base de datos MySQL sobre el JSON de respaldo.
     */
    protected function loadMailSettings(): array
    {
        $jsonCms = [];
        $cmsFile = $this->getPachalabCmsFile();
        if (File::exists($cmsFile)) {
            $jsonCms = json_decode(File::get($cmsFile), true) ?: [];
        }

        $dbMail = [];
        try {
            $dbMail = PachalabContent::where('page', 'mail_settings')
                ->orWhere('key', 'like', 'mail_%')
                ->pluck('value', 'key')
                ->toArray();
        } catch (\Throwable $e) {
            // Fallback a JSON si falla la lectura en BD
        }

        return !empty($dbMail) ? array_merge($jsonCms, $dbMail) : $jsonCms;
    }

    /**
     * Obtiene la configuración de correo SMTP para cotizaciones.
     */
    public function getMailConfig()
    {
        $cms = $this->loadMailSettings();

        $config = [
            'mail_from_address' => $cms['mail_from_address'] ?? 'notificaciones@pachabol.com',
            'mail_from_name' => $cms['mail_from_name'] ?? 'PachaLab - Cotizaciones',
            'mail_notify_recipient' => $cms['mail_notify_recipient'] ?? 'laboratorio@pachabol.com',
            'mail_host' => $cms['mail_host'] ?? 'mail.pachabol.com',
            'mail_port' => (int) ($cms['mail_port'] ?? 465),
            'mail_encryption' => $cms['mail_encryption'] ?? 'ssl',
            'mail_username' => $cms['mail_username'] ?? 'notificaciones@pachabol.com',
            'mail_password' => $cms['mail_password'] ?? '',
            'mail_attach_pdf' => (bool) ($cms['mail_attach_pdf'] ?? 1),
            'mail_notify_client' => (bool) ($cms['mail_notify_client'] ?? 1),
            'mail_notify_team' => (bool) ($cms['mail_notify_team'] ?? 1),
        ];

        return response()->json($config);
    }

    /**
     * Guarda la configuración de correo SMTP y la sincroniza con PachaLab.
     */
    public function saveMailConfig(Request $request)
    {
        $data = $request->validate([
            'mail_from_address' => 'required|email|max:190',
            'mail_from_name' => 'required|string|max:190',
            'mail_notify_recipient' => 'nullable|string|max:190',
            'mail_host' => 'required|string|max:190',
            'mail_port' => 'required|integer',
            'mail_encryption' => 'required|string|in:ssl,tls,none',
            'mail_username' => 'required|string|max:190',
            'mail_password' => 'nullable|string|max:190',
            'mail_attach_pdf' => 'nullable|boolean',
            'mail_notify_client' => 'nullable|boolean',
            'mail_notify_team' => 'nullable|boolean',
        ]);

        $fields = [
            'mail_from_address' => $data['mail_from_address'],
            'mail_from_name' => $data['mail_from_name'],
            'mail_notify_recipient' => $data['mail_notify_recipient'] ?? 'laboratorio@pachabol.com',
            'mail_host' => $data['mail_host'],
            'mail_port' => (string) $data['mail_port'],
            'mail_encryption' => $data['mail_encryption'],
            'mail_username' => $data['mail_username'],
            'mail_attach_pdf' => $request->boolean('mail_attach_pdf', true) ? '1' : '0',
            'mail_notify_client' => $request->boolean('mail_notify_client', true) ? '1' : '0',
            'mail_notify_team' => $request->boolean('mail_notify_team', true) ? '1' : '0',
        ];

        if ($request->filled('mail_password')) {
            $fields['mail_password'] = $data['mail_password'];
        }

        // 1. Guardar en Base de Datos MySQL
        foreach ($fields as $key => $val) {
            PachalabContent::updateOrCreate(
                ['key' => $key],
                ['page' => 'mail_settings', 'value' => (string) $val]
            );
        }

        // 2. Sincronizar en JSON de PachaLab sin exponer mail_password en texto plano
        $pachalabStorageDir = $this->getPachalabStorageCmsDir();
        if (!File::exists($pachalabStorageDir)) {
            File::makeDirectory($pachalabStorageDir, 0755, true, true);
        }
        $targetJsonFile = $this->getPachalabCmsFile();
        $currentJson = File::exists($targetJsonFile) ? json_decode(File::get($targetJsonFile), true) : [];
        if (!is_array($currentJson)) $currentJson = [];

        foreach ($fields as $k => $v) {
            if ($k === 'mail_password') {
                continue;
            }
            $currentJson[$k] = $v;
        }
        unset($currentJson['mail_password']);
        File::put($targetJsonFile, json_encode($currentJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // 3. Sincronizar variables MAIL en Pachalab .env
        $this->updatePachalabEnv($fields);

        return response()->json([
            'status' => 'success',
            'message' => '¡Configuración de correo SMTP actualizada y sincronizada con éxito!',
            'config' => $fields
        ]);
    }

    /**
     * Actualiza el archivo .env de PachaLab con los nuevos parámetros SMTP.
     */
    protected function updatePachalabEnv(array $fields): void
    {
        $envPath = $this->getPachalabEnvFile();
        if (!File::exists($envPath)) return;

        $envContent = File::get($envPath);
        $scheme = ($fields['mail_port'] == 465 || $fields['mail_encryption'] === 'ssl') ? 'smtps' : 'null';

        $replacements = [
            'MAIL_MAILER' => 'smtp',
            'MAIL_SCHEME' => $scheme,
            'MAIL_HOST' => $fields['mail_host'],
            'MAIL_PORT' => $fields['mail_port'],
            'MAIL_USERNAME' => $fields['mail_username'],
            'MAIL_FROM_ADDRESS' => '"' . $fields['mail_from_address'] . '"',
            'MAIL_FROM_NAME' => '"' . $fields['mail_from_name'] . '"',
        ];

        if (!empty($fields['mail_password'])) {
            $replacements['MAIL_PASSWORD'] = '"' . addslashes($fields['mail_password']) . '"';
        }

        foreach ($replacements as $key => $val) {
            if (preg_match("/^{$key}=.*/m", $envContent)) {
                $envContent = preg_replace("/^{$key}=.*/m", "{$key}={$val}", $envContent);
            } else {
                $envContent .= "\n{$key}={$val}";
            }
        }

        File::put($envPath, $envContent);
    }

    /**
     * Prueba el envío de correo real enviando un mensaje únicamente al destinatario indicado.
     */
    public function testMailConfig(Request $request)
    {
        $targetEmail = $request->input('email', $request->input('mail_from_address', 'notificaciones@pachabol.com'));
        if (!filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ingrese una dirección de correo válida para la prueba.'
            ], 422);
        }

        // Cargar configuración guardada en MySQL / respaldo si algún campo viene vacío
        $cms = $this->loadMailSettings();

        $host = $request->input('mail_host') ?: ($cms['mail_host'] ?? 'mail.pachabol.com');
        $port = (int) ($request->input('mail_port') ?: ($cms['mail_port'] ?? 465));
        $encryption = strtolower($request->input('mail_encryption') ?: ($cms['mail_encryption'] ?? 'ssl'));
        $user = $request->input('mail_username') ?: ($cms['mail_username'] ?? 'notificaciones@pachabol.com');
        $pass = $request->input('mail_password') ?: ($cms['mail_password'] ?? '');
        $from = $request->input('mail_from_address') ?: ($cms['mail_from_address'] ?? 'notificaciones@pachabol.com');
        $name = $request->input('mail_from_name') ?: ($cms['mail_from_name'] ?? 'PachaLab - Cotizaciones');

        $isSsl = ($port === 465 || $encryption === 'ssl');

        Config::set('mail.default', 'smtp');
        Config::set('mail.mailers.smtp.transport', 'smtp');
        Config::set('mail.mailers.smtp.scheme', $isSsl ? 'smtps' : null);
        Config::set('mail.mailers.smtp.host', $host);
        Config::set('mail.mailers.smtp.port', $port);
        Config::set('mail.mailers.smtp.username', $user);
        Config::set('mail.mailers.smtp.password', $pass);
        Config::set('mail.from.address', $from);
        Config::set('mail.from.name', $name);
        Config::set('mail.mailers.smtp.stream', [
            'ssl' => [
                'allow_self_signed' => true,
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ]);

        try {
            $html = "
            <div style='font-family:Segoe UI,sans-serif; max-width:540px; margin:0 auto; padding:24px; border:1px solid #bcebec; border-radius:16px; background:#f9fdfd;'>
              <h2 style='color:#06454a; margin-top:0;'>✓ Prueba de Correo SMTP Exitosa</h2>
              <p style='color:#273b43; font-size:14px;'>Este es un correo de prueba enviado únicamente a tu destinatario desde el Dashboard de <strong>PachaDash / PachaLab</strong>.</p>
              <div style='background:#ffffff; border-radius:10px; padding:14px 16px; margin:16px 0; border:1px solid #e1ebed; font-size:13px;'>
                <p style='margin:4px 0;'><strong>Remitente:</strong> {$name} &lt;{$from}&gt;</p>
                <p style='margin:4px 0;'><strong>Servidor SMTP:</strong> {$host}:{$port} (" . strtoupper($encryption) . ")</p>
                <p style='margin:4px 0;'><strong>Destinatario de prueba:</strong> {$targetEmail}</p>
                <p style='margin:4px 0;'><strong>Fecha y Hora:</strong> " . date('d/m/Y H:i:s') . "</p>
              </div>
              <p style='color:#229c71; font-size:13px; font-weight:bold; margin-bottom:0;'>La configuración SMTP funciona correctamente para enviar cotizaciones.</p>
            </div>";

            Mail::html($html, function ($message) use ($targetEmail, $from, $name) {
                $message->to($targetEmail)
                        ->from($from, $name)
                        ->subject("✓ Correo de Prueba SMTP — {$name}");
            });

            return response()->json([
                'status' => 'success',
                'message' => "¡Correo de prueba enviado correctamente solo a {$targetEmail} desde {$from}!"
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se pudo enviar el correo de prueba: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene todas las cotizaciones generadas en PachaLab (sincronizando desde JSON si es necesario).
     */
    public function getCotizaciones()
    {
        // Sincronizar registros desde Pachalab cotizaciones_log.json si existen nuevos
        $logFile = $this->getPachalabCotizacionesLogFile();
        if (File::exists($logFile)) {
            $logItems = json_decode(File::get($logFile), true);
            if (is_array($logItems)) {
                foreach ($logItems as $item) {
                    if (empty($item['codigo'])) continue;
                    Cotizacion::firstOrCreate(
                        ['codigo' => $item['codigo']],
                        [
                            'tipo' => $item['tipo'] ?? 'general',
                            'tipo_nombre' => $item['tipo_nombre'] ?? 'Cotización General',
                            'cliente_nombre' => $item['cliente_nombre'] ?? 'Cliente',
                            'cliente_email' => $item['cliente_email'] ?? '',
                            'cliente_telefono' => $item['cliente_telefono'] ?? '',
                            'cliente_empresa' => $item['cliente_empresa'] ?? 'No especificada',
                            'departamento' => $item['departamento'] ?? 'Bolivia',
                            'cargo' => $item['cargo'] ?? '-',
                            'total' => $item['total'] ?? '0.00',
                            'items' => $item['items'] ?? [],
                            'detalles' => $item['detalles'] ?? '',
                            'estado' => $item['estado'] ?? 'pendiente',
                            'email_enviado' => !empty($item['email_enviado']),
                            'created_at' => $item['created_at'] ?? now(),
                        ]
                    );
                }
            }
        }

        $cotizaciones = Cotizacion::orderByDesc('id')->get();

        $counts = [
            'todas' => $cotizaciones->count(),
            'pendiente' => $cotizaciones->where('estado', 'pendiente')->count(),
            'revision' => $cotizaciones->where('estado', 'revision')->count(),
            'cotizado' => $cotizaciones->where('estado', 'cotizado')->count(),
            'cerrado' => $cotizaciones->where('estado', 'cerrado')->count(),
        ];

        return response()->json([
            'status' => 'success',
            'cotizaciones' => $cotizaciones,
            'counts' => $counts,
        ]);
    }

    /**
     * Actualiza el estado de una cotización en la bandeja.
     */
    public function updateCotizacionEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|string|in:pendiente,revision,cotizado,cerrado',
        ]);

        $cot = Cotizacion::findOrFail($id);
        $cot->estado = $request->input('estado');
        $cot->save();

        // Sincronizar también en JSON si existe
        $logFile = $this->getPachalabCotizacionesLogFile();
        if (File::exists($logFile)) {
            $logItems = json_decode(File::get($logFile), true);
            if (is_array($logItems)) {
                foreach ($logItems as &$item) {
                    if (($item['codigo'] ?? '') === $cot->codigo) {
                        $item['estado'] = $cot->estado;
                    }
                }
                File::put($logFile, json_encode($logItems, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => "Estado de {$cot->codigo} actualizado correctamente.",
            'cotizacion' => $cot,
        ]);
    }

    /**
     * Elimina una cotización de la bandeja.
     */
    public function deleteCotizacion($id)
    {
        $cot = Cotizacion::findOrFail($id);
        $codigo = $cot->codigo;
        $cot->delete();

        $logFile = $this->getPachalabCotizacionesLogFile();
        if (File::exists($logFile)) {
            $logItems = json_decode(File::get($logFile), true);
            if (is_array($logItems)) {
                $logItems = array_values(array_filter($logItems, fn($item) => ($item['codigo'] ?? '') !== $codigo));
                File::put($logFile, json_encode($logItems, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => "Cotización {$codigo} eliminada.",
        ]);
    }

    /**
     * Estadísticas reales y dinámicas para el Dashboard de PachaLab (KPIs + Gráficos).
     */
    public function getDashboardStats()
    {
        // Reutiliza la sincronización automática desde JSON si existe
        $cotizacionesResp = $this->getCotizaciones();
        $payload = json_decode($cotizacionesResp->getContent(), true);
        $list = $payload['cotizaciones'] ?? [];
        $counts = $payload['counts'] ?? ['todas' => 0, 'pendiente' => 0, 'revision' => 0, 'cotizado' => 0, 'cerrado' => 0];

        $montoTotal = 0.0;
        $emailsEnviados = 0;
        $topItemsMap = [];
        $ciudadesMap = [];

        $divisiones = [
            'ambiental' => ['label' => 'Monitoreo Ambiental', 'count' => 0, 'monto' => 0.0],
            'ocupacional' => ['label' => 'Monitoreo Ocupacional', 'count' => 0, 'monto' => 0.0],
            'equipos' => ['label' => 'Alquiler de Equipos', 'count' => 0, 'monto' => 0.0],
            'general' => ['label' => 'Cotización General', 'count' => 0, 'monto' => 0.0],
        ];

        // Agrupar últimos 7 días (etiquetas dinámicas reales)
        $daysMap = [];
        for ($i = 6; $i >= 0; $i--) {
            $dateKey = date('Y-m-d', strtotime("-{$i} days"));
            $label = $i === 0 ? 'Hoy' : date('d M', strtotime("-{$i} days"));
            $daysMap[$dateKey] = ['label' => $label, 'count' => 0, 'monto' => 0.0];
        }

        foreach ($list as $c) {
            $rawTotal = str_replace([',', 'Bs', 'bs', ' '], '', (string) ($c['total'] ?? '0'));
            $val = is_numeric($rawTotal) ? (float) $rawTotal : 0.0;
            $montoTotal += $val;

            if (!empty($c['email_enviado'])) {
                $emailsEnviados++;
            }

            $tipo = strtolower((string) ($c['tipo'] ?? 'general'));
            if (str_contains($tipo, 'ambiental')) $divKey = 'ambiental';
            elseif (str_contains($tipo, 'ocupacional')) $divKey = 'ocupacional';
            elseif (str_contains($tipo, 'equipo')) $divKey = 'equipos';
            else $divKey = 'general';

            $divisiones[$divKey]['count']++;
            $divisiones[$divKey]['monto'] += $val;

            // Agrupar por ciudad/departamento
            $ciudad = trim((string) ($c['departamento'] ?? 'Bolivia')) ?: 'Bolivia';
            $ciudadesMap[$ciudad] = ($ciudadesMap[$ciudad] ?? 0) + 1;

            // Agrupar ítems/parámetros/equipos más cotizados
            if (!empty($c['items']) && is_array($c['items'])) {
                foreach ($c['items'] as $it) {
                    $name = trim((string) ($it['parametro'] ?? $it['equipo'] ?? ''));
                    if ($name === '') continue;
                    $qty = (int) ($it['cantidad'] ?? $it['dias'] ?? 1);
                    $sub = (float) str_replace([',', 'Bs', ' '], '', (string) ($it['subtotal'] ?? '0'));
                    if (!isset($topItemsMap[$name])) {
                        $topItemsMap[$name] = ['nombre' => $name, 'cantidad' => 0, 'monto' => 0.0];
                    }
                    $topItemsMap[$name]['cantidad'] += max(1, $qty);
                    $topItemsMap[$name]['monto'] += $sub;
                }
            }

            $createdDate = !empty($c['created_at']) ? date('Y-m-d', strtotime($c['created_at'])) : date('Y-m-d');
            if (isset($daysMap[$createdDate])) {
                $daysMap[$createdDate]['count']++;
                $daysMap[$createdDate]['monto'] += $val;
            }
        }

        usort($topItemsMap, fn($a, $b) => $b['monto'] <=> $a['monto']);
        $topItems = array_slice($topItemsMap, 0, 6);

        arsort($ciudadesMap);
        $ciudades = array_slice($ciudadesMap, 0, 6, true);

        $totalCotiz = (int) ($counts['todas'] ?? 0);
        $tasaEnvio = $totalCotiz > 0 ? round(($emailsEnviados / $totalCotiz) * 100, 1) : 100.0;

        // Datos reales de Plataforma / Ecosistema General (Usuarios, CMS, Seguridad, SMTP)
        $usersTotal = 0;
        $usersActive = 0;
        $users2fa = 0;
        $usersAdmin = 0;
        $usersPwdOk = 0;
        $usersByDate = [];
        try {
            $allUsers = \App\Models\User::all(['id', 'rol', 'estado', 'two_factor_enabled', 'must_change_password', 'created_at']);
            $usersTotal = $allUsers->count();
            foreach ($allUsers as $u) {
                if (strtolower((string) $u->estado) === 'activo') $usersActive++;
                if ((bool) $u->two_factor_enabled) $users2fa++;
                if (str_contains(strtolower((string) $u->rol), 'admin')) $usersAdmin++;
                if (!(bool) $u->must_change_password) $usersPwdOk++;
                $uDate = $u->created_at ? date('Y-m-d', strtotime($u->created_at)) : date('Y-m-d');
                $usersByDate[$uDate] = ($usersByDate[$uDate] ?? 0) + 1;
            }
        } catch (\Throwable $e) {}

        $cmsTotal = 0;
        $cmsPagesMap = [];
        $cmsByDate = [];
        $smtpConfigured = false;
        try {
            $cmsItems = PachalabContent::all(['page', 'key', 'value', 'updated_at']);
            $cmsTotal = $cmsItems->count();
            foreach ($cmsItems as $ci) {
                $pg = trim((string) ($ci->page ?: 'general'));
                $cmsPagesMap[$pg] = ($cmsPagesMap[$pg] ?? 0) + 1;
                $cDate = $ci->updated_at ? date('Y-m-d', strtotime($ci->updated_at)) : null;
                if ($cDate) {
                    $cmsByDate[$cDate] = ($cmsByDate[$cDate] ?? 0) + 1;
                }
                if ($ci->key === 'pachalab_mail_config' || $ci->key === 'mail_host') {
                    $smtpConfigured = !empty($ci->value);
                }
            }
            arsort($cmsPagesMap);
        } catch (\Throwable $e) {}

        $platLabels = [];
        $platEvents = [];
        $platCmsUpdates = [];
        foreach ($daysMap as $dKey => $dInfo) {
            $platLabels[] = $dInfo['label'];
            $cmsDay = (int) ($cmsByDate[$dKey] ?? 0);
            $usrDay = (int) ($usersByDate[$dKey] ?? 0);
            $cotDay = (int) ($dInfo['count'] ?? 0);
            $platCmsUpdates[] = $cmsDay;
            $platEvents[] = $cmsDay + $usrDay + $cotDay;
        }

        $totalRecords = $usersTotal + $cmsTotal + $totalCotiz;

        return response()->json([
            'status' => 'success',
            'kpis' => [
                'total_cotizaciones' => $totalCotiz,
                'pendientes' => (int) ($counts['pendiente'] ?? 0),
                'revision' => (int) ($counts['revision'] ?? 0),
                'cotizadas' => (int) ($counts['cotizado'] ?? 0),
                'cerradas' => (int) ($counts['cerrado'] ?? 0),
                'emails_enviados' => $emailsEnviados,
                'tasa_envio' => $tasaEnvio,
                'monto_total' => round($montoTotal, 2),
                'usuarios_count' => $usersTotal,
            ],
            'divisiones' => $divisiones,
            'tendencia' => [
                'labels' => array_values(array_map(fn($d) => $d['label'], $daysMap)),
                'counts' => array_values(array_map(fn($d) => $d['count'], $daysMap)),
                'montos' => array_values(array_map(fn($d) => round($d['monto'], 2), $daysMap)),
            ],
            'top_items' => $topItems,
            'ciudades' => $ciudades,
            'ultimas' => array_slice($list, 0, 5),
            'general' => [
                'modules_total' => 4,
                'modules_active' => 1,
                'modules_construction' => 3,
                'deploy_pct' => 25,
                'total_records' => $totalRecords,
                'cms_total' => $cmsTotal,
                'smtp_configured' => $smtpConfigured,
                'users' => [
                    'total' => $usersTotal,
                    'active' => $usersActive,
                    'two_factor' => $users2fa,
                    'admins' => $usersAdmin,
                    'pwd_updated' => $usersPwdOk,
                ],
                'cms_pages' => array_slice($cmsPagesMap, 0, 5, true),
                'platform_activity' => [
                    'labels' => $platLabels,
                    'events' => $platEvents,
                    'cms_updates' => $platCmsUpdates,
                ],
            ],
        ]);
    }

    /**
     * Obtiene la ruta física del directorio de PachaLab (en local Windows y hosting cPanel/Linux).
     */
    protected function getPachalabPath(): string
    {
        if ($custom = env('PACHALAB_PATH')) {
            if (File::isDirectory($custom)) {
                return rtrim($custom, '/\\');
            }
        }

        $candidates = [
            base_path('../pachalab.pachabol.com'),
            base_path('../pachalab'),
            base_path('../Pachalab'),
            dirname(base_path()) . '/pachalab.pachabol.com',
            dirname(base_path()) . '/pachalab',
            dirname(base_path()) . '/Pachalab',
            'D:/Dave/Proyectos/Pachabol/Pachabol/Pachalab',
        ];

        foreach ($candidates as $candidate) {
            if (File::isDirectory($candidate)) {
                return realpath($candidate) ?: $candidate;
            }
        }

        return base_path('../pachalab.pachabol.com');
    }

    protected function getPachalabStorageCmsDir(): string
    {
        return $this->getPachalabPath() . '/storage/cms';
    }

    protected function getPachalabCmsFile(): string
    {
        return $this->getPachalabStorageCmsDir() . '/pachalab_content.json';
    }

    protected function getPachalabEnvFile(): string
    {
        return $this->getPachalabPath() . '/.env';
    }

    protected function getPachalabCotizacionesLogFile(): string
    {
        return $this->getPachalabStorageCmsDir() . '/cotizaciones_log.json';
    }
}
