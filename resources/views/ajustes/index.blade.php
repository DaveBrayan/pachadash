<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>PachaDash — Ajustes del Sistema</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&family=Manrope:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

<!-- CSS Modular y Compartido -->
<link rel="stylesheet" href="{{ asset('css/pachadash-core.css') }}?v={{ @filemtime(public_path('css/pachadash-core.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ asset('css/ajustes.css') }}?v={{ @filemtime(public_path('css/ajustes.css')) ?: 1 }}">
<script>
  (function () {
    try {
      var tab = localStorage.getItem('pachaAjustesTab') || 'sec-general';
      document.documentElement.setAttribute('data-init-ajustes-tab', tab);
      document.documentElement.classList.add('pacha-hydrating-ajustes');
    } catch (e) {}
  })();
</script>
<style>
  html.pacha-hydrating-ajustes .settings-card-panel { display: none !important; }
  html[data-init-ajustes-tab="sec-general"].pacha-hydrating-ajustes #sec-general,
  html[data-init-ajustes-tab="sec-security"].pacha-hydrating-ajustes #sec-security,
  html[data-init-ajustes-tab="sec-payments"].pacha-hydrating-ajustes #sec-payments,
  html[data-init-ajustes-tab="sec-notifications"].pacha-hydrating-ajustes #sec-notifications,
  html[data-init-ajustes-tab="sec-api"].pacha-hydrating-ajustes #sec-api { display: block !important; }
</style>
</head>
<body>
<div class="pachadash-layout">

  <!-- SIDEBAR LATERAL FLOTANTE -->
  <div class="sidebar-outer">
    <aside class="sidebar-capsule">
      <a href="{{ route('dashboard') }}?sys=general" class="brand-gem" title="Volver al Dashboard">⌁</a>

      <a href="{{ route('dashboard') }}?sys=general" class="nav-item-pill" title="Dashboard">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="4"/><circle cx="12" cy="12" r="3"/></svg>
        <span class="item-tooltip">Dashboard Principal</span>
      </a>

      <!-- ICONOS INFERIORES: USUARIOS, AJUSTES Y PERFIL -->
      <div class="sidebar-bottom-stack">
        <a href="{{ route('usuarios') }}" class="nav-item-pill" title="Gestión de Usuarios">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span class="item-tooltip">Gestión de Usuarios</span>
        </a>

        <!-- AJUSTES ACTIVO EN ESTA PÁGINA -->
        <a href="{{ route('ajustes') }}" class="nav-item-pill active" title="Ajustes Generales">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
          <span class="item-tooltip">Ajustes Generales</span>
        </a>

        <!-- PERFIL -->
        <a href="{{ route('perfil') }}" class="nav-item-pill" title="Mi Perfil">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
          <span class="item-tooltip">Mi Perfil</span>
        </a>
      </div>
    </aside>
  </div>

  <!-- ÁREA PRINCIPAL -->
  <main class="main-content-scroll">
    <header class="view-header-strip">
      <div class="header-titles">
        <h1>Ajustes y Configuración</h1>
        <p>Configura parámetros globales, Pasarela de Pagos Libélula y Notificaciones SMTP directamente en base de datos MySQL (sin modificar .env)</p>
      </div>

      <div style="display:flex;align-items:center;gap:12px;">
        <button type="button" class="btn-save-all" onclick="saveAjustesSettings()">💾 Guardar Ajustes</button>
        <a href="{{ route('login') }}" class="btn-save-all" style="background:#fff;color:var(--navy);border:1px solid #c9dede;text-decoration:none;display:inline-flex;align-items:center;gap:6px;" title="Cerrar Sesión / Salir">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg> Salir
        </a>
      </div>
    </header>

    <!-- TABS DE SECCIONES -->
    <nav class="settings-tabs-bar">
      <button type="button" class="setting-tab-btn active" onclick="switchSettingsSection(this, 'sec-general')">General</button>
      <button type="button" class="setting-tab-btn" onclick="switchSettingsSection(this, 'sec-security')">Seguridad &amp; 2FA</button>
      <button type="button" class="setting-tab-btn" onclick="switchSettingsSection(this, 'sec-payments')">💳 Pasarela de Pagos (Libélula)</button>
      <button type="button" class="setting-tab-btn" onclick="switchSettingsSection(this, 'sec-notifications')">✉️ Notificaciones &amp; Correo</button>
      <button type="button" class="setting-tab-btn" onclick="switchSettingsSection(this, 'sec-api')">Integraciones &amp; API</button>
    </nav>

    <form id="formAjustesGlobales" onsubmit="event.preventDefault(); saveAjustesSettings();">
      <!-- SECCIÓN GENERAL -->
      <section class="settings-card-panel active" id="sec-general">
        <h3 class="setting-section-title">Parámetros del Ecosistema</h3>
        <div class="setting-section-sub">Información básica y configuración regional almacenada en base de datos</div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Nombre de la Plataforma</b>
            <small>Identificador del panel de control</small>
          </div>
          <div class="setting-input-col">
            <input type="text" id="set_platform_name" value="{{ $settings['platform_name'] ?? 'PachaDash' }}" />
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Nombre del Ecosistema</b>
            <small>Entidad central matriz</small>
          </div>
          <div class="setting-input-col">
            <input type="text" id="set_ecosystem_name" value="{{ $settings['ecosystem_name'] ?? 'Pachabol Ecosistema Integral' }}" />
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Zona Horaria Regional</b>
            <small>Horario de servidores y transacciones</small>
          </div>
          <div class="setting-input-col">
            <select id="set_timezone">
              <option value="America/La_Paz" {{ ($settings['timezone'] ?? 'America/La_Paz') === 'America/La_Paz' ? 'selected' : '' }}>America/La_Paz (UTC -4:00)</option>
              <option value="America/Santiago" {{ ($settings['timezone'] ?? '') === 'America/Santiago' ? 'selected' : '' }}>America/Santiago (UTC -3:00)</option>
              <option value="America/Bogota" {{ ($settings['timezone'] ?? '') === 'America/Bogota' ? 'selected' : '' }}>America/Bogota (UTC -5:00)</option>
            </select>
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Modo Mantenimiento</b>
            <small>Restringe el acceso solo a Administradores</small>
          </div>
          <div class="setting-input-col">
            <div class="toggle-switch-ui" id="sw_maintenance_mode" data-checked="{{ !empty($settings['maintenance_mode']) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
              <div class="toggle-thumb-node"></div>
            </div>
          </div>
        </div>

        <hr style="border:none; border-top:1px solid #e7eff0; margin:22px 0;" />
        <h3 class="setting-section-title">Moneda y Tipo de Cambio (Recursos &amp; Checkout)</h3>
        <div class="setting-section-sub">Define qué monedas están activas en el sitio, cuál inicia por defecto y la tasa de conversión BOB ↔ USD para mostrar precios y cobrar en Checkout</div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Moneda Predeterminada</b>
            <small>Moneda inicial al cargar Recursos Pachabol</small>
          </div>
          <div class="setting-input-col">
            <select id="set_default_currency">
              <option value="BOB" {{ ($settings['default_currency'] ?? 'BOB') === 'BOB' ? 'selected' : '' }}>BOB — Bolivianos (Bs.)</option>
              <option value="USD" {{ ($settings['default_currency'] ?? 'BOB') === 'USD' ? 'selected' : '' }}>USD — Dólares Americanos ($us)</option>
            </select>
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Habilitar Bolivianos (BOB)</b>
            <small>Permite visualizar precios y pagar por QR Libélula o Tarjeta en Bs.</small>
          </div>
          <div class="setting-input-col">
            <div class="toggle-switch-ui" id="sw_currency_bob_enabled" data-checked="{{ ($settings['currency_bob_enabled'] ?? true) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
              <div class="toggle-thumb-node"></div>
            </div>
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Habilitar Dólares (USD)</b>
            <small>Permite cambiar a USD en Recursos y cobrar con Tarjeta en dólares</small>
          </div>
          <div class="setting-input-col">
            <div class="toggle-switch-ui" id="sw_currency_usd_enabled" data-checked="{{ ($settings['currency_usd_enabled'] ?? true) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
              <div class="toggle-thumb-node"></div>
            </div>
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Tipo de Cambio (Bs. por 1 USD)</b>
            <small>Ejemplo: 6.96 — Los precios en USD y el cobro en Checkout se calculan dividiendo el monto en Bs. entre este valor</small>
          </div>
          <div class="setting-input-col">
            <input type="number" id="set_usd_exchange_rate" step="0.01" min="0.10" max="999" value="{{ number_format((float) ($settings['usd_exchange_rate'] ?? 6.96), 2, '.', '') }}" placeholder="6.96" />
          </div>
        </div>

        <hr style="border:none; border-top:1px solid #e7eff0; margin:22px 0;" />
        <div class="ajustes-banner-card" style="margin-bottom:0;">
          <div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
              <strong style="font-size:14.5px; color:var(--navy);">🐰 Almacenamiento Privado en Bunny.net Storage</strong>
              <span class="ajustes-badge-pill {{ !empty($settings['has_bunny_api_key']) && !empty($settings['bunny_enabled']) ? '' : 'is-warn' }}" id="bunnyGeneralShortcutBadge">
                {{ !empty($settings['has_bunny_api_key']) && !empty($settings['bunny_enabled']) ? '✓ Activo (' . ($settings['bunny_storage_zone'] ?? 'pachabol-drive') . ')' : 'Pendiente de configurar' }}
              </span>
            </div>
            <div style="font-size:12px; color:var(--muted);">
              Configura tu Storage Zone (<code>{{ $settings['bunny_storage_zone'] ?? 'pachabol-drive' }}</code>) y AccessKey para subir carpetas/archivos directamente desde PachaDash y entregarlos en la web de Recursos.
            </div>
          </div>
          <button type="button" class="ajustes-btn-secondary" onclick="const btn = document.querySelector('.setting-tab-btn[onclick*=&quot;sec-api&quot;]'); if(btn) switchSettingsSection(btn, 'sec-api');">
            ⚙️ Configurar Bunny.net
          </button>
        </div>
      </section>

      <!-- SECCIÓN SEGURIDAD -->
      <section class="settings-card-panel" id="sec-security">
        <h3 class="setting-section-title">Políticas de Seguridad y Acceso</h3>
        <div class="setting-section-sub">Protección de credenciales y sesiones</div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Autenticación de Dos Pasos (2FA)</b>
            <small>Obligatorio para roles Admin e Investigadores</small>
          </div>
          <div class="setting-input-col">
            <div class="toggle-switch-ui" id="sw_require_2fa" data-checked="{{ !empty($settings['require_2fa']) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
              <div class="toggle-thumb-node"></div>
            </div>
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Expiración de Sesión Inactiva</b>
            <small>Cierre automático por seguridad</small>
          </div>
          <div class="setting-input-col">
            <select id="set_session_timeout_minutes">
              <option value="15" {{ (int) ($settings['session_timeout_minutes'] ?? 30) === 15 ? 'selected' : '' }}>15 minutos</option>
              <option value="30" {{ (int) ($settings['session_timeout_minutes'] ?? 30) === 30 ? 'selected' : '' }}>30 minutos</option>
              <option value="60" {{ (int) ($settings['session_timeout_minutes'] ?? 30) === 60 ? 'selected' : '' }}>1 hora</option>
              <option value="480" {{ (int) ($settings['session_timeout_minutes'] ?? 30) === 480 ? 'selected' : '' }}>8 horas</option>
            </select>
          </div>
        </div>
      </section>

      <!-- SECCIÓN PASARELA DE PAGOS (LIBÉLULA MANUAL v2.145) -->
      <section class="settings-card-panel" id="sec-payments">
        <div class="ajustes-banner-card">
          <div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
              <h3 class="setting-section-title" style="margin:0;">Pasarela de Pagos Libélula (Manual v2.145)</h3>
              <span id="libelulaStatusBadge" class="ajustes-badge-pill {{ !empty($settings['has_libelula_appkey']) ? '' : 'is-warn' }}">
                {{ !empty($settings['has_libelula_appkey']) ? '✓ AppKey en Base de Datos' : '⚠️ AppKey pendiente' }}
              </span>
            </div>
            <div class="setting-section-sub" style="margin:0;">
              Canales integrados: QR Simple (BCP/BNB) · Tarjetas Visa/Mastercard (Cybersource ATC) · Botón BCP · Tigo Money · BNBNet · Pago Express. Guardado en MySQL sin .env.
            </div>
          </div>
          <button type="button" class="ajustes-btn-secondary" onclick="testLibelulaConnectionBtn()">
            ⚡ Probar Conexión Libélula
          </button>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Habilitar Pasarela Libélula</b>
            <small>Activa el cobro online mediante Libélula en el ecosistema</small>
          </div>
          <div class="setting-input-col">
            <div class="toggle-switch-ui" id="sw_libelula_enabled" data-checked="{{ !empty($settings['libelula_enabled']) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
              <div class="toggle-thumb-node"></div>
            </div>
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Entorno de Libélula</b>
            <small>Manual v2.145: Pruebas y Producción usan api.libelula.bo cambiando el appkey</small>
          </div>
          <div class="setting-input-col">
            <select id="set_libelula_environment">
              <option value="sandbox" {{ ($settings['libelula_environment'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Pruebas / Sandbox (AppKey de pruebas)</option>
              <option value="production" {{ ($settings['libelula_environment'] ?? '') === 'production' ? 'selected' : '' }}>Producción (AppKey productivo)</option>
            </select>
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>AppKey de Libélula (REQUERIDO) *</b>
            <small>Identificador primario asignado por Libélula. Se guarda únicamente en BD.</small>
          </div>
          <div class="setting-input-col">
            <div class="smtp-password-wrap">
              <input type="password" id="set_libelula_appkey" placeholder="{{ !empty($settings['has_libelula_appkey']) ? 'Guardada en BD (' . ($settings['libelula_appkey_masked'] ?? '••••') . ') — deja vacío para mantener' : 'Ej. 588e5e10-d794-4910-91d2-b3952b54df4d' }}" autocomplete="new-password" />
              <button type="button" class="smtp-eye-btn" onclick="toggleSecretInput(this, 'set_libelula_appkey')" title="Mostrar u ocultar AppKey">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
            @if(!empty($settings['has_libelula_appkey']))
              <span class="setting-secret-hint" id="libelulaAppKeySavedHint">🔒 AppKey configurada en base de datos ({{ $settings['libelula_appkey_masked'] }})</span>
            @else
              <span class="setting-secret-hint" id="libelulaAppKeySavedHint" style="display:none;"></span>
            @endif
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>URL Base API Libélula</b>
            <small>Endpoint raíz según manual oficial v2.145</small>
          </div>
          <div class="setting-input-col">
            <input type="url" id="set_libelula_api_url" value="{{ $settings['libelula_api_url'] ?? 'https://api.libelula.bo' }}" placeholder="https://api.libelula.bo" />
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Moneda de Transacción (ISO 4217)</b>
            <small>Libélula recomienda usar BOB (Bolivianos – Bs.)</small>
          </div>
          <div class="setting-input-col">
            <select id="set_libelula_moneda">
              <option value="BOB" {{ ($settings['libelula_moneda'] ?? 'BOB') === 'BOB' ? 'selected' : '' }}>BOB — Bolivianos (Bs.) [Recomendado]</option>
              <option value="USD" {{ ($settings['libelula_moneda'] ?? '') === 'USD' ? 'selected' : '' }}>USD — Dólares Estadounidenses ($us)</option>
            </select>
          </div>
        </div>

        <!-- BLOQUE CARDS: CALLBACK & RETORNO POR SISTEMA -->
        <div class="ajustes-subblock">
          <div class="ajustes-subblock-head">
            <div>
              <strong style="font-size:14.5px; color:var(--navy);">🌐 Rutas de Callback y Retorno por Sistema</strong>
              <div style="font-size:11.5px; color:var(--muted);">
                Cada sistema dentro de PachaDash tiene su propio <code>callback_url</code>, <code>url_retorno</code> y vigencia de deuda. <strong>Recursos Pachabol</strong> viene configurado por defecto.
              </div>
            </div>
            <button type="button" class="ajustes-btn-secondary" onclick="openAddLibelulaSystemModal()">
              + Agregar Sistema
            </button>
          </div>

          <div class="libelula-systems-grid" id="libelulaSystemsCardsGrid">
            @foreach(($settings['libelula_systems'] ?? []) as $idx => $sys)
              <article class="libelula-sys-card" data-sys-index="{{ $idx }}">
                <div class="libelula-sys-card-head">
                  <div>
                    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                      <strong class="libelula-sys-title">{{ $sys['name'] ?? 'Sistema' }}</strong>
                      <span class="ajustes-badge-pill">{{ $sys['badge'] ?? 'Sistema Integrado' }}</span>
                    </div>
                    <small class="libelula-sys-key">Identificador interno: <code>{{ $sys['key'] ?? 'recursos' }}</code></small>
                  </div>
                  <div style="display:flex; align-items:center; gap:8px;">
                    <label class="libelula-sys-active-pill">
                      <input type="checkbox" class="libelula-sys-active-chk" {{ !empty($sys['is_active']) ? 'checked' : '' }} onchange="updateLibelulaSystemField({{ $idx }}, 'is_active', this.checked)" />
                      <span>{{ !empty($sys['is_active']) ? 'Activo' : 'Pausado' }}</span>
                    </label>
                    @if(($sys['key'] ?? '') !== 'recursos')
                      <button type="button" class="btn-action-icon btn-action-delete" onclick="removeLibelulaSystemCard({{ $idx }})" title="Eliminar sistema">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                      </button>
                    @endif
                  </div>
                </div>

                <div class="libelula-sys-card-fields">
                  <div>
                    <label>Nombre del Sistema</label>
                    <input type="text" value="{{ $sys['name'] ?? '' }}" oninput="updateLibelulaSystemField({{ $idx }}, 'name', this.value)" />
                  </div>
                  <div>
                    <label>Vigencia de Deuda (horas)</label>
                    <input type="number" min="1" max="720" value="{{ $sys['expiration_hours'] ?? 48 }}" oninput="updateLibelulaSystemField({{ $idx }}, 'expiration_hours', Number(this.value))" />
                  </div>
                  <div class="libelula-span-2">
                    <label>Callback URL (<code>callback_url</code>)</label>
                    <input type="url" value="{{ $sys['callback_url'] ?? '' }}" placeholder="https://dominio.pachabol.com/api/libelula/callback" oninput="updateLibelulaSystemField({{ $idx }}, 'callback_url', this.value)" />
                  </div>
                  <div class="libelula-span-2">
                    <label>URL de Retorno (<code>url_retorno</code>)</label>
                    <input type="url" value="{{ $sys['url_retorno'] ?? '' }}" placeholder="https://dominio.pachabol.com/mi-perfil" oninput="updateLibelulaSystemField({{ $idx }}, 'url_retorno', this.value)" />
                  </div>
                </div>
              </article>
            @endforeach
          </div>
        </div>

        <!-- SUB-BLOQUE: FACTURACIÓN ELECTRÓNICA SFE -->
        <div class="ajustes-subblock">
          <div class="ajustes-subblock-head">
            <div>
              <strong style="font-size:14px; color:var(--navy);">🧾 Facturación Electrónica SFE (Manual v2.145)</strong>
              <div style="font-size:11.5px; color:var(--muted);">Parámetros opcionales enviados a <code>/rest/deuda/registrar</code> para emisión fiscal automática</div>
            </div>
            <div class="toggle-switch-ui" id="sw_libelula_emite_factura" data-checked="{{ !empty($settings['libelula_emite_factura']) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
              <div class="toggle-thumb-node"></div>
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Tipo de Factura (<code>tipo_factura</code>)</b>
              <small>Modalidad aplicada cuando <code>emite_factura</code> está activo</small>
            </div>
            <div class="setting-input-col">
              <select id="set_libelula_tipo_factura">
                <option value="Servicios" {{ ($settings['libelula_tipo_factura'] ?? 'Servicios') === 'Servicios' ? 'selected' : '' }}>Servicios (0)</option>
                <option value="Productos" {{ ($settings['libelula_tipo_factura'] ?? '') === 'Productos' ? 'selected' : '' }}>Productos (1)</option>
                <option value="ServiciosConDescuentosDiscriminados" {{ ($settings['libelula_tipo_factura'] ?? '') === 'ServiciosConDescuentosDiscriminados' ? 'selected' : '' }}>ServiciosConDescuentosDiscriminados (3)</option>
              </select>
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Documento Sector SIN (<code>codigo_documento_sector</code>)</b>
              <small>Por defecto 1 (COMPRA-VENTA)</small>
            </div>
            <div class="setting-input-col">
              <select id="set_libelula_codigo_documento_sector">
                <option value="1" {{ ($settings['libelula_codigo_documento_sector'] ?? '1') === '1' ? 'selected' : '' }}>1 — COMPRA-VENTA</option>
                <option value="2" {{ ($settings['libelula_codigo_documento_sector'] ?? '') === '2' ? 'selected' : '' }}>2 — RECIBO DE ALQUILER</option>
                <option value="3" {{ ($settings['libelula_codigo_documento_sector'] ?? '') === '3' ? 'selected' : '' }}>3 — COMERCIAL DE EXPORTACIÓN</option>
                <option value="4" {{ ($settings['libelula_codigo_documento_sector'] ?? '') === '4' ? 'selected' : '' }}>4 — LIBRE CONSIGNACIÓN</option>
                <option value="5" {{ ($settings['libelula_codigo_documento_sector'] ?? '') === '5' ? 'selected' : '' }}>5 — ZONA FRANCA</option>
              </select>
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Código Punto de Venta (<code>codigo_punto_venta</code>)</b>
              <small>Opcional; si queda vacío usa Casa Matriz</small>
            </div>
            <div class="setting-input-col">
              <input type="text" id="set_libelula_codigo_punto_venta" value="{{ $settings['libelula_codigo_punto_venta'] ?? '' }}" placeholder="Opcional (ej. 0 o PV-01)" />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Actividad Económica / Código Producto SIN</b>
              <small>Requerido solo para modalidad SFE en cada ítem</small>
            </div>
            <div class="setting-input-col" style="display:flex; gap:10px; flex-wrap:wrap;">
              <input type="text" id="set_libelula_actividad_economica" value="{{ $settings['libelula_actividad_economica'] ?? '' }}" placeholder="Actividad económica (ej. 620100)" style="max-width:215px;" />
              <input type="text" id="set_libelula_codigo_producto_sin" value="{{ $settings['libelula_codigo_producto_sin'] ?? '' }}" placeholder="Código Producto SIN" style="max-width:215px;" />
            </div>
          </div>

          <div class="ajustes-endpoint-chips">
            <span class="ajustes-endpoint-chip">POST /rest/deuda/registrar</span>
            <span class="ajustes-endpoint-chip">POST /rest/deuda/consultar_pagos</span>
            <span class="ajustes-endpoint-chip">POST /rest/deuda/consultar_deudas/por_identificador</span>
            <span class="ajustes-endpoint-chip">POST /rest/deuda/anular_pagos</span>
          </div>
        </div>

        <!-- SUB-BLOQUE: PAYPAL CHECKOUT (USD) -->
        <div class="ajustes-subblock" style="margin-top:26px;" id="paypalSettingsBlock">
          <div class="ajustes-banner-card" style="margin-bottom:16px;">
            <div>
              <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
                <h3 class="setting-section-title" style="margin:0;">PayPal Checkout (Pagos Internacionales en USD)</h3>
                <span id="paypalStatusBadge" class="ajustes-badge-pill {{ !empty($settings['paypal_client_id']) && !empty($settings['has_paypal_client_secret']) ? '' : 'is-warn' }}">
                  {{ !empty($settings['paypal_client_id']) && !empty($settings['has_paypal_client_secret']) ? '✓ Credenciales PayPal en BD' : '⚠️ Credenciales pendientes' }}
                </span>
              </div>
              <div class="setting-section-sub" style="margin:0;">
                Acepta pagos con saldo PayPal y tarjetas internacionales en USD usando la conversión configurada en General.
              </div>
            </div>
            <button type="button" class="ajustes-btn-secondary" onclick="testPayPalConnectionBtn()">
              ⚡ Probar Conexión PayPal
            </button>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Habilitar PayPal Checkout</b>
              <small>Muestra la opción PayPal en el Paso 3 del Checkout de Recursos</small>
            </div>
            <div class="setting-input-col">
              <div class="toggle-switch-ui" id="sw_paypal_enabled" data-checked="{{ !empty($settings['paypal_enabled']) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
                <div class="toggle-thumb-node"></div>
              </div>
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Entorno PayPal</b>
              <small>Usa Sandbox para pruebas y Live cuando recibas pagos reales</small>
            </div>
            <div class="setting-input-col">
              <select id="set_paypal_environment">
                <option value="sandbox" {{ ($settings['paypal_environment'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Sandbox (Pruebas / developer.paypal.com)</option>
                <option value="live" {{ ($settings['paypal_environment'] ?? '') === 'live' ? 'selected' : '' }}>Live (Producción Real)</option>
              </select>
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>PayPal Client ID *</b>
              <small>Identificador público de tu App REST en PayPal Developer</small>
            </div>
            <div class="setting-input-col">
              <input type="text" id="set_paypal_client_id" value="{{ $settings['paypal_client_id'] ?? '' }}" placeholder="Ej. AZDxjDScFpQtjWTOUtWKbyN_bDt4OgqaF4eYXlewfBP4-8aq..." />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>PayPal Client Secret *</b>
              <small>Clave secreta de tu App REST (guardada en MySQL sin tocar .env)</small>
            </div>
            <div class="setting-input-col">
              <div class="smtp-password-wrap">
                <input type="password" id="set_paypal_client_secret" placeholder="{{ !empty($settings['has_paypal_client_secret']) ? 'Guardada en BD (' . ($settings['paypal_client_secret_masked'] ?? '••••') . ') — deja vacío para mantener' : 'Ingresa el Client Secret generado en PayPal Developer' }}" autocomplete="new-password" />
                <button type="button" class="smtp-eye-btn" onclick="toggleSecretInput(this, 'set_paypal_client_secret')" title="Mostrar u ocultar Client Secret">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
              </div>
              @if(!empty($settings['has_paypal_client_secret']))
                <span class="setting-secret-hint" id="paypalSecretSavedHint">🔒 Client Secret guardado en BD ({{ $settings['paypal_client_secret_masked'] }})</span>
              @else
                <span class="setting-secret-hint" id="paypalSecretSavedHint" style="display:none;"></span>
              @endif
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>URL de Webhook para copiar en PayPal</b>
              <small>Pega esta URL exacta en la sección Webhooks de tu App en PayPal</small>
            </div>
            <div class="setting-input-col" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
              <input type="text" id="set_paypal_webhook_url_readonly" value="https://recursos.pachabol.com/api/paypal/webhook" readonly style="background:#f3f7fa; color:#273b43; font-family:monospace; font-size:12.5px;" />
              <button type="button" class="ajustes-btn-secondary" onclick="copyPaypalWebhookUrl()" style="white-space:nowrap;">
                📋 Copiar URL
              </button>
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>PayPal Webhook ID (Opcional recomendado)</b>
              <small>ID que PayPal genera al registrar la Webhook URL (ej. 5WH48273...)</small>
            </div>
            <div class="setting-input-col">
              <input type="text" id="set_paypal_webhook_id" value="{{ $settings['paypal_webhook_id'] ?? '' }}" placeholder="Ej. 5WH48273AB123456C" />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Nombre visible en PayPal</b>
              <small>Nombre del comercio que verá el cliente en la ventana de PayPal</small>
            </div>
            <div class="setting-input-col">
              <input type="text" id="set_paypal_brand_name" value="{{ $settings['paypal_brand_name'] ?? 'Recursos Pachabol' }}" placeholder="Recursos Pachabol" />
            </div>
          </div>
        </div>
      </section>

      <!-- SECCIÓN NOTIFICACIONES & CORREO SMTP EN BASE DE DATOS (SIN .ENV) -->
      <section class="settings-card-panel" id="sec-notifications">
        <div class="ajustes-banner-card">
          <div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
              <h3 class="setting-section-title" style="margin:0;">Notificaciones &amp; Correo Saliente (SMTP en Base de Datos)</h3>
              <span class="ajustes-badge-pill">🔒 Persistido en MySQL · Sin modificar .env</span>
            </div>
            <div class="setting-section-sub" style="margin:0;">
              Preferencias de alertas para pagos Libélula, cotizaciones, seguridad y cuenta remitente SMTP oficial.
            </div>
          </div>
          <button type="button" class="ajustes-btn-secondary" onclick="testNotificationMailBtn()">
            ✉️ Enviar Correo de Prueba
          </button>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Alertas de Pagos Confirmados (Libélula)</b>
            <small>Notificar al equipo y cliente cuando Libélula confirme un pago exitoso</small>
          </div>
          <div class="setting-input-col">
            <div class="toggle-switch-ui" id="sw_notify_payments" data-checked="{{ !empty($settings['notify_payments']) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
              <div class="toggle-thumb-node"></div>
            </div>
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Alertas de Nuevas Cotizaciones</b>
            <small>Notificar al equipo cuando un cliente solicite cotización en PachaLab</small>
          </div>
          <div class="setting-input-col">
            <div class="toggle-switch-ui" id="sw_notify_quotes" data-checked="{{ !empty($settings['notify_quotes']) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
              <div class="toggle-thumb-node"></div>
            </div>
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Alertas de Seguridad y Accesos</b>
            <small>Avisar ante intentos fallidos o cambios de credenciales</small>
          </div>
          <div class="setting-input-col">
            <div class="toggle-switch-ui" id="sw_notify_security" data-checked="{{ !empty($settings['notify_security']) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
              <div class="toggle-thumb-node"></div>
            </div>
          </div>
        </div>

        <div class="ajustes-subblock">
          <div class="ajustes-subblock-head">
            <div>
              <strong style="font-size:14px; color:var(--navy);">✉️ Servidor SMTP Oficial de Notificaciones (Base de Datos)</strong>
              <div style="font-size:11.5px; color:var(--muted);">Estas credenciales se guardan únicamente en la tabla `system_settings` de MySQL y se aplican en memoria al enviar correos.</div>
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Correo Remitente Oficial (FROM)</b>
              <small>Ej. notificaciones@pachabol.com</small>
            </div>
            <div class="setting-input-col">
              <input type="email" id="set_mail_from_address" value="{{ $settings['mail_from_address'] ?? 'notificaciones@pachabol.com' }}" required />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Nombre del Remitente</b>
              <small>Nombre visible para los usuarios que reciben correos</small>
            </div>
            <div class="setting-input-col">
              <input type="text" id="set_mail_from_name" value="{{ $settings['mail_from_name'] ?? 'Pachabol - Notificaciones' }}" required />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Correo Receptor Interno</b>
              <small>Copia de notificaciones de ventas, pagos y alertas</small>
            </div>
            <div class="setting-input-col">
              <input type="email" id="set_mail_notify_recipient" value="{{ $settings['mail_notify_recipient'] ?? 'notificaciones@pachabol.com' }}" />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Servidor Saliente SMTP (Host)</b>
              <small>Servidor de correo cPanel</small>
            </div>
            <div class="setting-input-col">
              <input type="text" id="set_mail_host" value="{{ $settings['mail_host'] ?? 'mail.pachabol.com' }}" required />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Puerto y Cifrado SMTP</b>
              <small>SSL 465 recomendado o TLS 587</small>
            </div>
            <div class="setting-input-col" style="display:flex; gap:10px; flex-wrap:wrap;">
              <input type="number" id="set_mail_port" value="{{ $settings['mail_port'] ?? 465 }}" style="max-width:130px;" required />
              <select id="set_mail_encryption" style="max-width:300px;">
                <option value="ssl" {{ ($settings['mail_encryption'] ?? 'ssl') === 'ssl' ? 'selected' : '' }}>SSL (Puerto 465)</option>
                <option value="tls" {{ ($settings['mail_encryption'] ?? '') === 'tls' ? 'selected' : '' }}>TLS / STARTTLS (Puerto 587)</option>
                <option value="none" {{ ($settings['mail_encryption'] ?? '') === 'none' ? 'selected' : '' }}>Sin cifrado (Puerto 25)</option>
              </select>
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Usuario SMTP</b>
              <small>Cuenta autenticada en el servidor</small>
            </div>
            <div class="setting-input-col">
              <input type="text" id="set_mail_username" value="{{ $settings['mail_username'] ?? 'notificaciones@pachabol.com' }}" required />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Contraseña SMTP (Guardada en BD)</b>
              <small>Nunca se escribe en el archivo .env</small>
            </div>
            <div class="setting-input-col">
              <div class="smtp-password-wrap">
                <input type="password" id="set_mail_password" placeholder="{{ !empty($settings['has_mail_password']) ? 'Guardada en BD (' . ($settings['mail_password_masked'] ?? '••••') . ') — deja vacío para mantener' : 'Ingresa contraseña de notificaciones@pachabol.com' }}" autocomplete="new-password" />
                <button type="button" class="smtp-eye-btn" onclick="toggleSecretInput(this, 'set_mail_password')" title="Mostrar u ocultar contraseña">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
              </div>
              @if(!empty($settings['has_mail_password']))
                <span class="setting-secret-hint" id="mailPassSavedHint">🔒 Contraseña SMTP guardada en base de datos ({{ $settings['mail_password_masked'] }})</span>
              @else
                <span class="setting-secret-hint" id="mailPassSavedHint" style="display:none;"></span>
              @endif
            </div>
          </div>
        </div>
      </section>

      <!-- SECCIÓN API & INTEGRACIONES -->
      <section class="settings-card-panel" id="sec-api">
        <h3 class="setting-section-title">Llaves de API e Integraciones</h3>
        <div class="setting-section-sub">Conexión interna con Pachalab y almacenamiento en nube (persistido en MySQL)</div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Clave de API Pachalab (Sensores)</b>
            <small>Token de telemetría de laboratorio</small>
          </div>
          <div class="setting-input-col">
            <div class="smtp-password-wrap">
              <input type="password" id="set_pachalab_api_key" placeholder="{{ !empty($settings['has_pachalab_api_key']) ? 'Guardada en BD (' . ($settings['pachalab_api_key_masked'] ?? '••••') . ') — deja vacío para mantener' : 'Ingresa clave API opcional' }}" autocomplete="new-password" />
              <button type="button" class="smtp-eye-btn" onclick="toggleSecretInput(this, 'set_pachalab_api_key')" title="Mostrar u ocultar clave">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>
        </div>

        <div class="setting-form-row">
          <div class="setting-label-col">
            <b>Conector AWS S3 (Legacy)</b>
            <small>Bucket referencial anterior</small>
          </div>
          <div class="setting-input-col">
            <input type="text" id="set_aws_s3_bucket" value="{{ $settings['aws_s3_bucket'] ?? 's3://pachabol-cloud-vault-sa-east-1' }}" />
          </div>
        </div>

        <hr style="border:none; border-top:1px solid #e7eff0; margin:24px 0;" />

        <!-- BUNNY.NET EDGE STORAGE (CARPETAS Y ARCHIVOS DE RECURSOS) -->
        <div class="ajustes-subblock" id="bunnyStorageSettingsBlock">
          <div class="ajustes-subblock-head">
            <div>
              <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
                <strong style="font-size:15px; color:var(--navy);">🐰 Bunny.net Edge Storage (Nube de Recursos)</strong>
                <span class="ajustes-badge-pill {{ !empty($settings['has_bunny_api_key']) ? '' : 'is-warn' }}" id="bunnyStatusBadge">
                  {{ !empty($settings['has_bunny_api_key']) ? '✓ AccessKey en Base de Datos' : 'Sin AccessKey configurada' }}
                </span>
              </div>
              <div style="font-size:12px; color:var(--muted);">
                Sube carpetas y archivos editables desde <strong>Productos</strong> hacia tu Storage Zone en Bunny.net. Los compradores descargan siempre a través de Recursos Pachabol (nunca ven enlaces de Bunny.net).
              </div>
            </div>
            <button type="button" class="ajustes-btn-secondary" onclick="testBunnyConnectionBtn()">
              🔌 Probar Conexión Bunny.net
            </button>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Habilitar Almacenamiento Bunny.net</b>
              <small>Activa subida de archivos en Productos y descarga privada para compradores</small>
            </div>
            <div class="setting-input-col">
              <div class="toggle-switch-ui" id="sw_bunny_enabled" data-checked="{{ !empty($settings['bunny_enabled']) ? '1' : '0' }}" onclick="toggleSettingSwitch(this)">
                <div class="toggle-thumb-node"></div>
              </div>
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Storage Zone Name *</b>
              <small>Nombre exacto de tu zona en Bunny.net (ej. <code>pachabol-drive</code>)</small>
            </div>
            <div class="setting-input-col">
              <input type="text" id="set_bunny_storage_zone" value="{{ $settings['bunny_storage_zone'] ?? 'pachabol-drive' }}" placeholder="pachabol-drive" />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Storage Password / AccessKey *</b>
              <small>En Bunny → Storage → <em>pachabol-drive</em> → <strong>FTP &amp; API Access → Password</strong> (RW)</small>
            </div>
            <div class="setting-input-col">
              <div class="smtp-password-wrap">
                <input type="password" id="set_bunny_api_key" placeholder="{{ !empty($settings['has_bunny_api_key']) ? 'Guardada en BD (' . ($settings['bunny_api_key_masked'] ?? '••••') . ') — deja vacío para mantener' : 'Pega la Storage Password (FTP & API Access)' }}" autocomplete="new-password" />
                <button type="button" class="smtp-eye-btn" onclick="toggleSecretInput(this, 'set_bunny_api_key')" title="Mostrar u ocultar AccessKey">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
              </div>
              @if(!empty($settings['has_bunny_api_key']))
                <span class="setting-secret-hint" id="bunnyKeySavedHint">🔒 AccessKey guardada en BD ({{ $settings['bunny_api_key_masked'] }})</span>
              @else
                <span class="setting-secret-hint" id="bunnyKeySavedHint" style="display:none;"></span>
              @endif
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Endpoint Regional de Bunny Storage</b>
              <small>Debe coincidir con el Hostname mostrado en <em>FTP &amp; API Access</em></small>
            </div>
            <div class="setting-input-col">
              @php($bunnyHost = $settings['bunny_storage_host'] ?? 'https://storage.bunnycdn.com')
              <select id="set_bunny_storage_host">
                <option value="https://storage.bunnycdn.com" {{ $bunnyHost === 'https://storage.bunnycdn.com' ? 'selected' : '' }}>https://storage.bunnycdn.com (Falkenstein / Europa - Por defecto)</option>
                <option value="https://br.storage.bunnycdn.com" {{ $bunnyHost === 'https://br.storage.bunnycdn.com' ? 'selected' : '' }}>https://br.storage.bunnycdn.com (São Paulo - Sudamérica)</option>
                <option value="https://ny.storage.bunnycdn.com" {{ $bunnyHost === 'https://ny.storage.bunnycdn.com' ? 'selected' : '' }}>https://ny.storage.bunnycdn.com (New York - US East)</option>
                <option value="https://la.storage.bunnycdn.com" {{ $bunnyHost === 'https://la.storage.bunnycdn.com' ? 'selected' : '' }}>https://la.storage.bunnycdn.com (Los Angeles - US West)</option>
                <option value="https://uk.storage.bunnycdn.com" {{ $bunnyHost === 'https://uk.storage.bunnycdn.com' ? 'selected' : '' }}>https://uk.storage.bunnycdn.com (London - UK)</option>
                <option value="https://se.storage.bunnycdn.com" {{ $bunnyHost === 'https://se.storage.bunnycdn.com' ? 'selected' : '' }}>https://se.storage.bunnycdn.com (Stockholm - SE)</option>
                <option value="https://sg.storage.bunnycdn.com" {{ $bunnyHost === 'https://sg.storage.bunnycdn.com' ? 'selected' : '' }}>https://sg.storage.bunnycdn.com (Singapore - SG)</option>
                <option value="https://jh.storage.bunnycdn.com" {{ $bunnyHost === 'https://jh.storage.bunnycdn.com' ? 'selected' : '' }}>https://jh.storage.bunnycdn.com (Johannesburg - ZA)</option>
                <option value="https://syd.storage.bunnycdn.com" {{ $bunnyHost === 'https://syd.storage.bunnycdn.com' ? 'selected' : '' }}>https://syd.storage.bunnycdn.com (Sydney - AU)</option>
              </select>
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Carpeta Raíz en Storage Zone</b>
              <small>Según tu captura de Bunny: <code>pachabol-drive &gt; PachaDash</code></small>
            </div>
            <div class="setting-input-col">
              <input type="text" id="set_bunny_base_path" value="{{ $settings['bunny_base_path'] ?? 'PachaDash' }}" placeholder="PachaDash" />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>URL de Pull Zone / CDN (Descarga Rápida 150+ Mbps)</b>
              <small>Tu subdominio CNAME (ej. <code>https://descargas.pachabol.com</code>) o URL <code>*.b-cdn.net</code> conectada a <code>pachabol-drive</code>. Déjalo vacío para usar solo cPanel.</small>
            </div>
            <div class="setting-input-col">
              <input type="url" id="set_bunny_cdn_url" value="{{ $settings['bunny_cdn_url'] ?? '' }}" placeholder="https://descargas.pachabol.com" />
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Token Authentication Key (Seguridad CDN)</b>
              <small>En Bunny → Pull Zone → <strong>Security → Token Authentication → Key</strong>. Firma cada descarga con caducidad automática (en BD, sin .env).</small>
            </div>
            <div class="setting-input-col">
              <div class="smtp-password-wrap">
                <input type="password" id="set_bunny_cdn_token_key" placeholder="{{ !empty($settings['has_bunny_cdn_token_key']) ? 'Guardada en BD (' . ($settings['bunny_cdn_token_key_masked'] ?? '••••') . ') — deja vacío para mantener' : 'Pega la Token Authentication Key de tu Pull Zone' }}" autocomplete="new-password" />
                <button type="button" class="smtp-eye-btn" onclick="toggleSecretInput(this, 'set_bunny_cdn_token_key')" title="Mostrar u ocultar Token Key">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
              </div>
              @if(!empty($settings['has_bunny_cdn_token_key']))
                <span class="setting-secret-hint" id="bunnyCdnTokenSavedHint">🔒 Token Key guardada en BD ({{ $settings['bunny_cdn_token_key_masked'] }})</span>
              @else
                <span class="setting-secret-hint" id="bunnyCdnTokenSavedHint" style="display:none;"></span>
              @endif
            </div>
          </div>

          <div class="setting-form-row">
            <div class="setting-label-col">
              <b>Vigencia de Enlaces Firmados CDN</b>
              <small>Tiempo máximo que el enlace temporal de descarga permanece activo por cliente</small>
            </div>
            <div class="setting-input-col">
              @php($bunnyTtl = (int) ($settings['bunny_cdn_token_ttl'] ?? 3600))
              <select id="set_bunny_cdn_token_ttl">
                <option value="900" {{ $bunnyTtl === 900 ? 'selected' : '' }}>15 minutos (Máxima seguridad)</option>
                <option value="3600" {{ $bunnyTtl === 3600 ? 'selected' : '' }}>1 hora (Recomendado para packs 1–10 GB)</option>
                <option value="21600" {{ $bunnyTtl === 21600 ? 'selected' : '' }}>6 horas (Conexiones lentas)</option>
                <option value="86400" {{ $bunnyTtl === 86400 ? 'selected' : '' }}>24 horas</option>
              </select>
            </div>
          </div>
        </div>
      </section>
    </form>
  </main>
</div>

<!-- SweetAlert2 & JavaScript Modular de Ajustes -->
<script>
  window.PACHA_LIBELULA_SYSTEMS = @json($settings['libelula_systems'] ?? []);
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/pacha-swal.js') }}?v={{ @filemtime(public_path('js/pacha-swal.js')) ?: 1 }}"></script>
<script src="{{ asset('js/ajustes.js') }}?v={{ @filemtime(public_path('js/ajustes.js')) ?: 1 }}"></script>
</body>
</html>
