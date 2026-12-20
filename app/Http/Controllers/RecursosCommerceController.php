<?php

namespace App\Http\Controllers;

use App\Models\RecursosProduct;
use App\Models\SystemSetting;
use App\Services\LibelulaService;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RecursosCommerceController extends Controller
{
    protected function recursosDb(): ConnectionInterface
    {
        return DB::connection('recursos_db');
    }

    public function getSales(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));
        $perPage = min(30, max(5, (int) $request->query('per_page', 8)));
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', 'all'));

        try {
            $db = $this->recursosDb();
            $allOrders = $db->table('orders')
                ->where(function ($q) {
                    $q->whereNull('payment_method')
                        ->orWhere('payment_method', '!=', 'Asignación Directa (Admin)');
                })
                ->orderByDesc('id')
                ->get();
            $orderIds = $allOrders->pluck('id')->all();

            $itemsByOrder = [];
            if (!empty($orderIds)) {
                $allItems = $db->table('order_items')->whereIn('order_id', $orderIds)->get();
                foreach ($allItems as $it) {
                    $itemsByOrder[$it->order_id][] = [
                        'id' => $it->id,
                        'product_slug' => $it->product_slug,
                        'product_title' => $it->product_title,
                        'category_label' => $it->category_label,
                        'unit_price_bob' => (float) $it->unit_price_bob,
                        'quantity' => (int) $it->quantity,
                        'subtotal_bob' => (float) $it->subtotal_bob,
                    ];
                }
            }

            $enriched = $allOrders->map(function ($o) use ($itemsByOrder) {
                $items = $itemsByOrder[$o->id] ?? [];
                return [
                    'id' => $o->id,
                    'user_id' => $o->user_id,
                    'invoice_number' => $o->invoice_number,
                    'authorization_code' => $o->authorization_code,
                    'billing_name' => $o->billing_name,
                    'billing_email' => $o->billing_email,
                    'billing_nit' => $o->billing_nit,
                    'billing_company' => $o->billing_company,
                    'payment_method' => $o->payment_method,
                    'status' => $o->status,
                    'coupon_code' => $o->coupon_code,
                    'discount_percent' => (int) $o->discount_percent,
                    'subtotal_bob' => (float) $o->subtotal_bob,
                    'discount_bob' => (float) $o->discount_bob,
                    'total_bob' => (float) $o->total_bob,
                    'purchased_at' => $o->purchased_at,
                    'libelula_identificador' => $o->libelula_identificador ?? null,
                    'libelula_transaction_id' => $o->libelula_transaction_id ?? null,
                    'libelula_codigo_recaudacion' => $o->libelula_codigo_recaudacion ?? null,
                    'libelula_invoice_url' => $o->libelula_invoice_url ?? null,
                    'confirmation_email_sent_at' => $o->confirmation_email_sent_at ?? null,
                    'items' => $items,
                ];
            });

            $stats = [
                'total_orders' => $enriched->count(),
                'paid_orders' => $enriched->where('status', 'Pagado')->count(),
                'pending_orders' => $enriched->where('status', '!=', 'Pagado')->count(),
                'total_revenue_bob' => round($enriched->where('status', 'Pagado')->sum('total_bob'), 2),
            ];

            $filtered = $enriched->filter(function ($s) use ($q, $status) {
                if ($status !== '' && $status !== 'all' && strcasecmp($s['status'], $status) !== 0) {
                    return false;
                }
                if ($q !== '') {
                    $needle = mb_strtolower($q);
                    $titles = implode(' ', array_column($s['items'], 'product_title'));
                    $hay = mb_strtolower(implode(' ', [
                        $s['invoice_number'],
                        $s['billing_name'],
                        $s['billing_email'],
                        $s['billing_nit'] ?? '',
                        $s['billing_company'] ?? '',
                        $s['libelula_identificador'] ?? '',
                        $s['libelula_codigo_recaudacion'] ?? '',
                        $titles,
                    ]));
                    if (!str_contains($hay, $needle)) {
                        return false;
                    }
                }
                return true;
            })->values();

            $total = $filtered->count();
            $lastPage = max(1, (int) ceil($total / $perPage));
            $currentPage = min($page, $lastPage);
            $slice = $filtered->forPage($currentPage, $perPage)->values()->all();

            return response()->json([
                'status' => 'success',
                'sales' => $slice,
                'pagination' => [
                    'current_page' => $currentPage,
                    'last_page' => $lastPage,
                    'per_page' => $perPage,
                    'total' => $total,
                    'from' => $total > 0 ? (($currentPage - 1) * $perPage) + 1 : 0,
                    'to' => min($total, $currentPage * $perPage),
                ],
                'stats' => $stats,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se pudo consultar la base de datos de ventas de Recursos: ' . $e->getMessage(),
                'sales' => [],
                'pagination' => ['current_page' => 1, 'last_page' => 1, 'per_page' => $perPage, 'total' => 0, 'from' => 0, 'to' => 0],
                'stats' => ['total_orders' => 0, 'paid_orders' => 0, 'pending_orders' => 0, 'total_revenue_bob' => 0],
            ], 500);
        }
    }

    public function verifySaleLibelula(int $id, LibelulaService $libelula): JsonResponse
    {
        $db = $this->recursosDb();
        $order = $db->table('orders')->where('id', $id)->first();
        if (!$order) {
            return response()->json(['status' => 'error', 'message' => 'Venta no encontrada.'], 404);
        }

        if ($order->status === 'Pagado') {
            return response()->json(['status' => 'success', 'paid' => true, 'message' => 'Esta venta ya figura como Pagada.']);
        }

        if (empty($order->libelula_identificador) && empty($order->libelula_codigo_recaudacion)) {
            return response()->json(['status' => 'error', 'message' => 'Esta orden no tiene identificador de Libélula.'], 422);
        }

        $res = $libelula->consultarDeudaPorIdentificador(
            $order->libelula_identificador ?: null,
            $order->libelula_codigo_recaudacion ?: null
        );

        $raw = is_array($res['data']) ? $res['data'] : [];
        $datos = is_array($raw['datos'] ?? null) ? $raw['datos'] : $raw;

        if (!empty($datos['pagado'])) {
            $formaPago = (string) ($datos['forma_pago'] ?? 'Libélula QR / Online');
            $facturas = is_array($datos['facturas'] ?? null) ? $datos['facturas'] : [];
            $firstInv = $facturas[0] ?? [];

            $db->table('orders')->where('id', $id)->update([
                'status' => 'Pagado',
                'payment_method' => 'Libélula · ' . $formaPago,
                'authorization_code' => (string) ($datos['codigo_recaudacion'] ?? ($order->libelula_codigo_recaudacion ?: 'LIB-OK')),
                'libelula_invoice_id' => !empty($firstInv['numero_factura']) ? (string) $firstInv['numero_factura'] : $order->libelula_invoice_id,
                'libelula_invoice_url' => !empty($firstInv['url']) ? (string) $firstInv['url'] : $order->libelula_invoice_url,
                'purchased_at' => now(),
                'updated_at' => now(),
            ]);

            $updatedOrder = $db->table('orders')->where('id', $id)->first();
            $items = $db->table('order_items')->where('order_id', $id)->get()->all();
            $emailSent = $this->sendPurchaseEmailFromDbSmtp($updatedOrder, $items);
            if ($emailSent) {
                $db->table('orders')->where('id', $id)->update(['confirmation_email_sent_at' => now()]);
            }

            return response()->json([
                'status' => 'success',
                'paid' => true,
                'message' => 'Pago confirmado en Libélula y compra activada.' . ($emailSent ? ' Correo enviado al cliente.' : ''),
            ]);
        }

        return response()->json([
            'status' => 'info',
            'paid' => false,
            'message' => 'Libélula indica que esta orden sigue pendiente de pago.',
        ]);
    }

    public function resendSaleEmail(int $id): JsonResponse
    {
        $db = $this->recursosDb();
        $order = $db->table('orders')->where('id', $id)->first();
        if (!$order) {
            return response()->json(['status' => 'error', 'message' => 'Venta no encontrada.'], 404);
        }

        if (!filter_var($order->billing_email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['status' => 'error', 'message' => 'El cliente no tiene un correo válido registrado.'], 422);
        }

        $items = $db->table('order_items')->where('order_id', $id)->get()->all();
        $sent = $this->sendPurchaseEmailFromDbSmtp($order, $items, true);

        if (!$sent['ok']) {
            return response()->json(['status' => 'error', 'message' => $sent['message']], 422);
        }

        $db->table('orders')->where('id', $id)->update(['confirmation_email_sent_at' => now(), 'updated_at' => now()]);

        return response()->json([
            'status' => 'success',
            'message' => "Correo de compra enviado a {$order->billing_email} desde Notificaciones Pachabol.",
        ]);
    }

    public function getClients(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));
        $perPage = min(30, max(5, (int) $request->query('per_page', 8)));
        $q = trim((string) $request->query('q', ''));

        try {
            $db = $this->recursosDb();
            $users = $db->table('users')->orderByDesc('id')->get();
            $orders = $db->table('orders')->orderByDesc('id')->get();
            $items = $db->table('order_items')->get()->groupBy('order_id');
            $ordersByUser = $orders->groupBy('user_id');

            $enriched = $users->map(function ($u) use ($ordersByUser, $items) {
                $userOrders = $ordersByUser->get($u->id, collect());
                $paidOrders = $userOrders->where('status', 'Pagado');
                $isAdminAssigned = static fn ($o) => ($o->payment_method ?? '') === 'Asignación Directa (Admin)';
                $realPaidOrders = $paidOrders->reject($isAdminAssigned);
                $assignedOrders = $paidOrders->filter($isAdminAssigned);

                $purchasedTitles = [];
                $purchasedSlugs = [];
                foreach ($realPaidOrders as $po) {
                    foreach (($items->get($po->id) ?? collect()) as $it) {
                        $purchasedTitles[] = $it->product_title;
                        $purchasedSlugs[] = $it->product_slug;
                    }
                }

                $assignedTitles = [];
                $assignedSlugs = [];
                foreach ($assignedOrders as $ao) {
                    foreach (($items->get($ao->id) ?? collect()) as $it) {
                        $assignedTitles[] = $it->product_title;
                        $assignedSlugs[] = $it->product_slug;
                    }
                }

                $purchasedSlugs = array_values(array_unique($purchasedSlugs));
                $assignedSlugs = array_values(array_unique($assignedSlugs));
                $ownedSlugs = array_values(array_unique(array_merge($purchasedSlugs, $assignedSlugs)));

                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'username' => $u->username ?? '',
                    'email' => $u->email,
                    'phone' => $u->phone ?? '',
                    'company' => $u->company ?? '',
                    'nit' => $u->nit ?? '',
                    'doc_type' => $u->doc_type ?? '1',
                    'doc_complement' => $u->doc_complement ?? '',
                    'city' => $u->city ?? '',
                    'created_at' => $u->created_at,
                    'orders_count' => $userOrders->reject($isAdminAssigned)->count(),
                    'paid_orders_count' => $realPaidOrders->count(),
                    'total_spent_bob' => round($realPaidOrders->sum('total_bob'), 2),
                    'purchased_titles' => array_values(array_unique($purchasedTitles)),
                    'purchased_slugs' => $purchasedSlugs,
                    'assigned_titles' => array_values(array_unique($assignedTitles)),
                    'assigned_slugs' => $assignedSlugs,
                    'owned_slugs' => $ownedSlugs,
                ];
            });

            $stats = [
                'total_clients' => $enriched->count(),
                'clients_with_orders' => $enriched->where('paid_orders_count', '>', 0)->count(),
                'total_spent_bob' => round($enriched->sum('total_spent_bob'), 2),
            ];

            $filtered = $enriched->filter(function ($c) use ($q) {
                if ($q === '') {
                    return true;
                }
                $needle = mb_strtolower($q);
                $hay = mb_strtolower(implode(' ', [
                    $c['name'],
                    $c['username'],
                    $c['email'],
                    $c['phone'],
                    $c['company'],
                    $c['nit'],
                ]));
                return str_contains($hay, $needle);
            })->values();

            $total = $filtered->count();
            $lastPage = max(1, (int) ceil($total / $perPage));
            $currentPage = min($page, $lastPage);
            $slice = $filtered->forPage($currentPage, $perPage)->values()->all();

            return response()->json([
                'status' => 'success',
                'clients' => $slice,
                'pagination' => [
                    'current_page' => $currentPage,
                    'last_page' => $lastPage,
                    'per_page' => $perPage,
                    'total' => $total,
                    'from' => $total > 0 ? (($currentPage - 1) * $perPage) + 1 : 0,
                    'to' => min($total, $currentPage * $perPage),
                ],
                'stats' => $stats,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se pudo consultar clientes de Recursos: ' . $e->getMessage(),
                'clients' => [],
                'pagination' => ['current_page' => 1, 'last_page' => 1, 'per_page' => $perPage, 'total' => 0, 'from' => 0, 'to' => 0],
                'stats' => ['total_clients' => 0, 'clients_with_orders' => 0, 'total_spent_bob' => 0],
            ], 500);
        }
    }

    protected function resolveRecursosPublicUrl(): string
    {
        $configured = trim((string) env('RECURSOS_PUBLIC_URL', ''));
        if ($configured !== '') {
            return rtrim($configured, '/');
        }

        $ret = trim((string) SystemSetting::getValue('libelula_url_retorno', 'https://recursos.pachabol.com/mi-perfil'));
        $parts = parse_url($ret);
        if (!empty($parts['scheme']) && !empty($parts['host'])) {
            return $parts['scheme'] . '://' . $parts['host'] . (!empty($parts['port']) ? ':' . $parts['port'] : '');
        }

        return 'https://recursos.pachabol.com';
    }

    public function resetClientPassword(Request $request, int $id): JsonResponse
    {
        $db = $this->recursosDb();
        $client = $db->table('users')->where('id', $id)->first();
        if (!$client) {
            return response()->json(['status' => 'error', 'message' => 'Cliente no encontrado.'], 404);
        }

        $mode = trim((string) $request->input('mode', 'manual'));
        $loginUrl = $this->resolveRecursosPublicUrl();

        if ($mode === 'email_link') {
            if (!filter_var($client->email ?? '', FILTER_VALIDATE_EMAIL)) {
                return response()->json(['status' => 'error', 'message' => 'El cliente no tiene un correo electrónico válido.'], 422);
            }

            $token = Str::random(48);
            $updates = ['updated_at' => now()];
            if (Schema::connection('recursos_db')->hasColumn('users', 'reset_token')) {
                $updates['reset_token'] = hash('sha256', $token);
                $updates['reset_token_expires_at'] = now()->addHours(2);
            }
            $db->table('users')->where('id', $id)->update($updates);

            $resetUrl = $loginUrl . '/restablecer-contrasena/' . $token . '?email=' . urlencode((string) $client->email);
            $mailResult = $this->sendClientPasswordResetLinkEmail($client, $resetUrl);
            if (!$mailResult['ok']) {
                return response()->json([
                    'status' => 'error',
                    'message' => $mailResult['message'] ?? 'No se pudo enviar el correo de restablecimiento.',
                ], 422);
            }

            return response()->json([
                'status' => 'success',
                'mode' => 'email_link',
                'email_sent' => true,
                'message' => "Enlace de restablecimiento enviado a {$client->email} desde Notificaciones Pachabol.",
            ]);
        }

        $tempPass = trim((string) $request->input('password', ''));
        if ($tempPass === '') {
            $tempPass = 'PachaRec' . random_int(1000, 9999) . '!';
        }

        $updates = [
            'password' => Hash::make($tempPass),
            'updated_at' => now(),
        ];
        if (Schema::connection('recursos_db')->hasColumn('users', 'must_change_password')) {
            $updates['must_change_password'] = 1;
        }
        $db->table('users')->where('id', $id)->update($updates);

        $emailNotice = $this->sendClientPasswordResetEmail($client, $tempPass);
        $username = !empty($client->username) ? $client->username : $client->email;
        $waMessage = implode("\n", [
            "Hola *{$client->name}*, 👋",
            "",
            "Se restableció tu acceso en *Recursos Pachabol*. Tus accesos son los siguientes:",
            "",
            "👤 *Usuario:* {$username}",
            "📧 *Correo:* {$client->email}",
            "🔑 *Contraseña provisional:* {$tempPass}",
            "🔗 *Ingresa aquí:* {$loginUrl}",
            "",
            "⚠️ _Por seguridad, al ingresar con esta contraseña provisional deberás cambiarla por una nueva contraseña personal._",
        ]);

        return response()->json([
            'status' => 'success',
            'mode' => 'manual',
            'temp_password' => $tempPass,
            'whatsapp_message' => $waMessage,
            'email_sent' => $emailNotice,
            'message' => "Contraseña provisional generada para {$client->name}: {$tempPass}",
        ]);
    }

    public function deleteClient(int $id): JsonResponse
    {
        $db = $this->recursosDb();
        $client = $db->table('users')->where('id', $id)->first();
        if (!$client) {
            return response()->json(['status' => 'error', 'message' => 'Cliente no encontrado.'], 404);
        }

        $db->transaction(function () use ($db, $id) {
            $orderIds = $db->table('orders')->where('user_id', $id)->pluck('id')->all();
            if (!empty($orderIds)) {
                $db->table('order_items')->whereIn('order_id', $orderIds)->delete();
                $db->table('orders')->whereIn('id', $orderIds)->delete();
            }
            $db->table('users')->where('id', $id)->delete();
        });

        return response()->json([
            'status' => 'success',
            'message' => "Cliente {$client->name} y sus registros fueron eliminados correctamente.",
        ]);
    }

    /**
     * Asigna uno o varios recursos directamente a un cliente sin compra previa,
     * de modo que aparezcan inmediatamente en su Mi Perfil de Recursos Pachabol.
     */
    public function assignClientResources(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'product_slugs' => ['required', 'array', 'min:1'],
            'product_slugs.*' => ['required', 'string', 'max:180'],
        ], [
            'product_slugs.required' => 'Selecciona al menos un recurso para asignar.',
            'product_slugs.min' => 'Selecciona al menos un recurso para asignar.',
        ]);

        $db = $this->recursosDb();
        $client = $db->table('users')->where('id', $id)->first();
        if (!$client) {
            return response()->json(['status' => 'error', 'message' => 'Cliente no encontrado.'], 404);
        }

        $requestedSlugs = array_values(array_unique(array_map('strval', $validated['product_slugs'])));
        $products = RecursosProduct::whereIn('slug', $requestedSlugs)->get()->keyBy('slug');

        if ($products->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'Ninguno de los recursos seleccionados existe en el catálogo.'], 422);
        }

        $existingSlugs = $db->table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.user_id', $id)
            ->where('orders.status', 'Pagado')
            ->pluck('order_items.product_slug')
            ->map(static fn ($s) => (string) $s)
            ->unique()
            ->all();

        $toAssign = [];
        foreach ($requestedSlugs as $slug) {
            if (isset($products[$slug]) && !in_array($slug, $existingSlugs, true)) {
                $toAssign[] = $products[$slug];
            }
        }

        if (empty($toAssign)) {
            return response()->json([
                'status' => 'info',
                'assigned_count' => 0,
                'message' => 'El cliente ya tiene activos todos los recursos seleccionados en su perfil.',
            ]);
        }

        $now = now();
        $invoiceNumber = 'ASIG-' . $now->format('Ymd') . '-' . strtoupper(Str::random(6));
        while ($db->table('orders')->where('invoice_number', $invoiceNumber)->exists()) {
            $invoiceNumber = 'ASIG-' . $now->format('Ymd') . '-' . strtoupper(Str::random(6));
        }

        $db->transaction(function () use ($db, $client, $toAssign, $invoiceNumber, $now) {
            $orderId = $db->table('orders')->insertGetId([
                'user_id' => $client->id,
                'invoice_number' => $invoiceNumber,
                'authorization_code' => 'ADMIN-' . strtoupper(Str::random(8)),
                'billing_name' => $client->name,
                'billing_email' => $client->email,
                'billing_nit' => $client->nit ?: 'S/N',
                'billing_company' => $client->company ?: $client->name,
                'payment_method' => 'Asignación Directa (Admin)',
                'status' => 'Pagado',
                'coupon_code' => null,
                'discount_percent' => 0,
                'subtotal_bob' => 0,
                'discount_bob' => 0,
                'total_bob' => 0,
                'purchased_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($toAssign as $prod) {
                $db->table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_slug' => $prod->slug,
                    'product_title' => $prod->title,
                    'category_label' => $prod->category_label ?: 'Recursos Pachabol',
                    'unit_price_bob' => 0,
                    'quantity' => 1,
                    'subtotal_bob' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        $titles = array_map(static fn ($p) => $p->title, $toAssign);

        return response()->json([
            'status' => 'success',
            'assigned_count' => count($toAssign),
            'assigned_titles' => $titles,
            'message' => count($toAssign) === 1
                ? "Recurso \"{$titles[0]}\" asignado a {$client->name}. Ya aparece en su Mi Perfil."
                : count($toAssign) . " recursos asignados a {$client->name}. Ya aparecen en su Mi Perfil.",
        ]);
    }

    /**
     * Quita únicamente un recurso asignado manualmente por el administrador (nunca compras pagadas).
     */
    public function revokeAssignedClientResource(int $id, string $slug): JsonResponse
    {
        $db = $this->recursosDb();
        $client = $db->table('users')->where('id', $id)->first();
        if (!$client) {
            return response()->json(['status' => 'error', 'message' => 'Cliente no encontrado.'], 404);
        }

        $assignedOrderIds = $db->table('orders')
            ->where('user_id', $id)
            ->where('payment_method', 'Asignación Directa (Admin)')
            ->pluck('id')
            ->all();

        if (empty($assignedOrderIds)) {
            return response()->json(['status' => 'error', 'message' => 'No hay asignaciones directas para quitar.'], 404);
        }

        $deleted = $db->transaction(function () use ($db, $assignedOrderIds, $slug) {
            $count = $db->table('order_items')
                ->whereIn('order_id', $assignedOrderIds)
                ->where('product_slug', $slug)
                ->delete();

            foreach ($assignedOrderIds as $oid) {
                if (!$db->table('order_items')->where('order_id', $oid)->exists()) {
                    $db->table('orders')->where('id', $oid)->delete();
                }
            }

            return $count;
        });

        if ($deleted === 0) {
            return response()->json(['status' => 'error', 'message' => 'Ese recurso no figura como asignación directa.'], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Asignación quitada del perfil del cliente correctamente.',
        ]);
    }

    protected function applyDbSmtpConfig(): array
    {
        $cfg = SystemSetting::getGroup('notifications_mail');
        $host = trim((string) ($cfg['mail_host'] ?? ''));
        $port = (int) ($cfg['mail_port'] ?? 465);
        $enc = (string) ($cfg['mail_encryption'] ?? 'ssl');
        $user = trim((string) ($cfg['mail_username'] ?? ''));
        $pass = (string) ($cfg['mail_password'] ?? '');
        $from = trim((string) ($cfg['mail_from_address'] ?? 'notificaciones@pachabol.com'));
        $fromName = trim((string) ($cfg['mail_from_name'] ?? 'Pachabol - Notificaciones'));

        if ($host === '' || $user === '' || $pass === '') {
            return ['ready' => false, 'from' => $from, 'fromName' => $fromName, 'reason' => 'Configura el servidor y contraseña SMTP en Ajustes -> Notificaciones & Correo.'];
        }

        if (!app()->runningUnitTests()) {
            $isSsl = ($enc === 'ssl' || $port === 465);
            Config::set('mail.default', 'smtp');
            Config::set('mail.mailers.smtp.transport', 'smtp');
            Config::set('mail.mailers.smtp.scheme', $isSsl ? 'smtps' : null);
            Config::set('mail.mailers.smtp.host', $host);
            Config::set('mail.mailers.smtp.port', $port);
            Config::set('mail.mailers.smtp.username', $user);
            Config::set('mail.mailers.smtp.password', $pass);
            Config::set('mail.mailers.smtp.verify_peer', false);
            Config::set('mail.from.address', $from);
            Config::set('mail.from.name', $fromName);
            Mail::purge('smtp');
        }

        return ['ready' => true, 'from' => $from, 'fromName' => $fromName];
    }

    protected function sendPurchaseEmailFromDbSmtp(object $order, array $items, bool $returnDetail = false): bool|array
    {
        $smtp = $this->applyDbSmtpConfig();
        if (!$smtp['ready']) {
            return $returnDetail ? ['ok' => false, 'message' => $smtp['reason']] : false;
        }

        try {
            $rowsHtml = '';
            foreach ($items as $it) {
                $title = e((string) $it->product_title);
                $cat = e((string) $it->category_label);
                $sub = number_format((float) $it->subtotal_bob, 2);
                $rowsHtml .= "<tr><td style='padding:8px 0; border-bottom:1px solid #e2e8f0;'><strong>{$title}</strong><br><small style='color:#64748b;'>{$cat}</small></td><td style='padding:8px 0; border-bottom:1px solid #e2e8f0; text-align:right; font-weight:700;'>Bs. {$sub}</td></tr>";
            }

            $total = number_format((float) $order->total_bob, 2);
            $buyer = e((string) $order->billing_name);
            $inv = e((string) $order->invoice_number);
            $html = "
                <div style='font-family:Arial,sans-serif; max-width:580px; margin:0 auto; padding:24px; border:1px solid #dbe7f0; border-radius:16px; background:#ffffff;'>
                    <h2 style='color:#06454a; margin-top:0;'>✓ Comprobante de Compra — Recursos Pachabol</h2>
                    <p style='color:#334155;'>Hola <strong>{$buyer}</strong>, tu compra <strong>{$inv}</strong> está confirmada.</p>
                    <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse; margin:16px 0;'>{$rowsHtml}</table>
                    <p style='font-size:16px; font-weight:800; color:#059669;'>Total pagado: Bs. {$total}</p>
                    <p style='margin-top:18px;'><a href='https://recursos.pachabol.com/mi-perfil' style='display:inline-block; background:#05b66c; color:#fff; text-decoration:none; padding:11px 20px; border-radius:999px; font-weight:700;'>Ir a Mis Descargas (Mi Perfil)</a></p>
                </div>
            ";

            Mail::html($html, function ($msg) use ($order, $smtp, $inv) {
                $msg->from($smtp['from'], $smtp['fromName'])
                    ->to($order->billing_email)
                    ->subject("✓ Comprobante {$inv} — Recursos Pachabol");
            });

            return $returnDetail ? ['ok' => true] : true;
        } catch (\Throwable $e) {
            return $returnDetail ? ['ok' => false, 'message' => 'No se pudo enviar correo: ' . $e->getMessage()] : false;
        }
    }

    protected function sendClientPasswordResetEmail(object $client, string $tempPass): bool
    {
        if (!filter_var($client->email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        $smtp = $this->applyDbSmtpConfig();
        if (!$smtp['ready']) {
            return false;
        }

        try {
            $name = e((string) $client->name);
            $pass = e($tempPass);
            $html = "
                <div style='font-family:Arial,sans-serif; max-width:540px; margin:0 auto; padding:24px; border:1px solid #dbe7f0; border-radius:16px; background:#ffffff;'>
                    <h2 style='color:#06454a; margin-top:0;'>🔑 Restablecimiento de Contraseña — Recursos Pachabol</h2>
                    <p style='color:#334155;'>Hola <strong>{$name}</strong>, un administrador restableció tu contraseña de acceso a Recursos Pachabol.</p>
                    <div style='background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px; padding:14px; font-size:15px; font-weight:800; color:#06454a; margin:14px 0;'>
                        Contraseña provisional: {$pass}
                    </div>
                    <p><a href='https://recursos.pachabol.com/mi-perfil' style='display:inline-block; background:#05b66c; color:#fff; text-decoration:none; padding:11px 20px; border-radius:999px; font-weight:700;'>Ingresar a Mi Perfil</a></p>
                </div>
            ";

            Mail::html($html, function ($msg) use ($client, $smtp) {
                $msg->from($smtp['from'], $smtp['fromName'])
                    ->to($client->email)
                    ->subject('🔑 Nueva contraseña provisional — Recursos Pachabol');
            });

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function sendClientPasswordResetLinkEmail(object $client, string $resetUrl): array
    {
        $smtp = $this->applyDbSmtpConfig();
        if (!$smtp['ready']) {
            return ['ok' => false, 'message' => $smtp['reason']];
        }

        try {
            $name = e((string) $client->name);
            $username = e((string) ($client->username ?? $client->email));
            $safeUrl = e($resetUrl);
            $html = "
                <div style='font-family:Arial,sans-serif; max-width:560px; margin:0 auto; padding:24px; border:1px solid #dbe7f0; border-radius:16px; background:#ffffff;'>
                    <h2 style='color:#06454a; margin-top:0;'>🔐 Restablecer Contraseña — Recursos Pachabol</h2>
                    <p style='color:#334155;'>Hola <strong>{$name}</strong> (usuario: <strong>{$username}</strong>), desde administración te enviamos este enlace para restablecer tu contraseña:</p>
                    <p style='margin:22px 0;'>
                        <a href='{$safeUrl}' style='display:inline-block; background:#05b66c; color:#fff; text-decoration:none; padding:12px 24px; border-radius:999px; font-weight:700;'>Restablecer Mi Contraseña</a>
                    </p>
                    <p style='font-size:12px; color:#64748b;'>Este enlace es válido por 2 horas.<br><span style='word-break:break-all;'>{$safeUrl}</span></p>
                </div>
            ";

            Mail::html($html, function ($msg) use ($client, $smtp) {
                $msg->from($smtp['from'], $smtp['fromName'])
                    ->to($client->email)
                    ->subject('🔐 Enlace para restablecer contraseña — Recursos Pachabol');
            });

            return ['ok' => true];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Error SMTP al enviar correo: ' . $e->getMessage()];
        }
    }

    protected function resolveRecursosStorageRoot(): ?string
    {
        $configured = trim((string) env('RECURSOS_PATH', ''));
        $candidates = array_filter([
            $configured,
            base_path('../Recursos'),
            dirname(base_path()) . DIRECTORY_SEPARATOR . 'Recursos',
        ]);

        foreach ($candidates as $path) {
            if (is_dir($path . DIRECTORY_SEPARATOR . 'storage')) {
                return $path;
            }
        }

        return null;
    }

    protected function resolveContributionFilePath(?string $relativePath): ?string
    {
        $root = $this->resolveRecursosStorageRoot();
        $clean = ltrim(str_replace(['\\', '..'], ['/', ''], (string) $relativePath), '/');
        if (!$root || $clean === '') {
            return null;
        }

        $candidates = [
            $root . '/storage/app/private/' . $clean,
            $root . '/storage/app/' . $clean,
        ];

        foreach ($candidates as $candidate) {
            if (File::exists($candidate) && File::isFile($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    public function getCommunityContributions(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));
        $perPage = min(30, max(5, (int) $request->query('per_page', 10)));
        $q = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));

        try {
            $db = $this->recursosDb();
            $rows = $db->table('community_contributions as cc')
                ->leftJoin('users as u', 'cc.user_id', '=', 'u.id')
                ->select([
                    'cc.*',
                    'u.email as user_email',
                    'u.name as user_name',
                ])
                ->orderByDesc('cc.id')
                ->get();

            $mapped = $rows->map(function ($row) {
                $status = (string) ($row->status ?? '');
                if ($status === '') {
                    $status = !empty($row->is_active) ? 'aprobado' : 'pendiente';
                }

                return [
                    'id' => (int) $row->id,
                    'slug' => (string) $row->slug,
                    'title' => (string) $row->title,
                    'area' => (string) $row->area,
                    'area_label' => (string) $row->area_label,
                    'format_label' => (string) $row->format_label,
                    'description' => (string) $row->description,
                    'author_name' => (string) ($row->author_name ?: $row->user_name ?: 'Usuario'),
                    'user_email' => (string) ($row->user_email ?? ''),
                    'original_filename' => (string) $row->original_filename,
                    'file_size_bytes' => (int) ($row->file_size_bytes ?? 0),
                    'downloads_count' => (int) ($row->downloads_count ?? 0),
                    'status' => $status,
                    'is_active' => (bool) ($row->is_active ?? false),
                    'moderation_note' => (string) ($row->moderation_note ?? ''),
                    'reviewed_at' => $row->reviewed_at ?? null,
                    'created_at' => $row->created_at ?? null,
                ];
            });

            $stats = [
                'total' => $mapped->count(),
                'pendientes' => $mapped->where('status', 'pendiente')->count(),
                'aprobados' => $mapped->where('status', 'aprobado')->count(),
                'rechazados' => $mapped->where('status', 'rechazado')->count(),
            ];

            $filtered = $mapped->filter(function ($item) use ($q, $statusFilter) {
                if ($statusFilter !== '' && $statusFilter !== 'all' && $item['status'] !== $statusFilter) {
                    return false;
                }

                if ($q === '') {
                    return true;
                }

                $needle = mb_strtolower($q);
                $hay = mb_strtolower(implode(' ', [
                    $item['title'],
                    $item['author_name'],
                    $item['user_email'],
                    $item['area_label'],
                    $item['format_label'],
                    $item['original_filename'],
                ]));

                return str_contains($hay, $needle);
            })->values();

            $total = $filtered->count();
            $lastPage = max(1, (int) ceil($total / $perPage));
            $currentPage = min($page, $lastPage);
            $slice = $filtered->forPage($currentPage, $perPage)->values()->all();

            return response()->json([
                'status' => 'success',
                'contributions' => $slice,
                'pagination' => [
                    'current_page' => $currentPage,
                    'last_page' => $lastPage,
                    'per_page' => $perPage,
                    'total' => $total,
                    'from' => $total > 0 ? (($currentPage - 1) * $perPage) + 1 : 0,
                    'to' => min($total, $currentPage * $perPage),
                ],
                'stats' => $stats,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se pudo consultar aportes de la comunidad: ' . $e->getMessage(),
                'contributions' => [],
                'pagination' => ['current_page' => 1, 'last_page' => 1, 'per_page' => $perPage, 'total' => 0, 'from' => 0, 'to' => 0],
                'stats' => ['total' => 0, 'pendientes' => 0, 'aprobados' => 0, 'rechazados' => 0],
            ], 500);
        }
    }

    public function downloadCommunityContribution(int $id): BinaryFileResponse
    {
        $db = $this->recursosDb();
        $row = $db->table('community_contributions')->where('id', $id)->first();
        if (!$row) {
            abort(404);
        }

        $filePath = $this->resolveContributionFilePath($row->file_path ?? null);
        if (!$filePath) {
            abort(404, 'Archivo del aporte no encontrado.');
        }

        return response()->download($filePath, $row->original_filename ?: basename($filePath));
    }

    public function approveCommunityContribution(Request $request, int $id): JsonResponse
    {
        $db = $this->recursosDb();
        $row = $db->table('community_contributions')->where('id', $id)->first();
        if (!$row) {
            return response()->json(['status' => 'error', 'message' => 'Aporte no encontrado.'], 404);
        }

        $note = trim((string) $request->input('note', ''));
        $db->table('community_contributions')->where('id', $id)->update([
            'status' => 'aprobado',
            'is_active' => true,
            'moderation_note' => $note !== '' ? $note : null,
            'reviewed_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Aporte \"{$row->title}\" aprobado y publicado en Aportes de la Comunidad.",
        ]);
    }

    public function rejectCommunityContribution(Request $request, int $id): JsonResponse
    {
        $db = $this->recursosDb();
        $row = $db->table('community_contributions')->where('id', $id)->first();
        if (!$row) {
            return response()->json(['status' => 'error', 'message' => 'Aporte no encontrado.'], 404);
        }

        $note = trim((string) $request->input('note', ''));
        $db->table('community_contributions')->where('id', $id)->update([
            'status' => 'rechazado',
            'is_active' => false,
            'moderation_note' => $note !== '' ? $note : 'No cumple con los criterios de publicación.',
            'reviewed_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Aporte \"{$row->title}\" marcado como rechazado.",
        ]);
    }

    public function deleteCommunityContribution(int $id): JsonResponse
    {
        $db = $this->recursosDb();
        $row = $db->table('community_contributions')->where('id', $id)->first();
        if (!$row) {
            return response()->json(['status' => 'error', 'message' => 'Aporte no encontrado.'], 404);
        }

        $filePath = $this->resolveContributionFilePath($row->file_path ?? null);
        if ($filePath && File::exists($filePath)) {
            @File::delete($filePath);
        }

        $db->table('community_contributions')->where('id', $id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Aporte eliminado correctamente.',
        ]);
    }
}
