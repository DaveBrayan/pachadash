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
<link rel="stylesheet" href="{{ asset('css/pachadash-core.css') }}">
<link rel="stylesheet" href="{{ asset('css/ajustes.css') }}">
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
  html[data-init-ajustes-tab="sec-api"].pacha-hydrating-ajustes #sec-api,
  html[data-init-ajustes-tab="sec-notifications"].pacha-hydrating-ajustes #sec-notifications { display: block !important; }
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

        <!-- AJUSTES ACTIVO EN ESTA PÁGINA (CUADRO BLANCO) -->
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
        <p>Configura los parámetros globales, seguridad e integraciones del ecosistema PachaDash</p>
      </div>

      <div style="display:flex;align-items:center;gap:12px;">
        <button class="btn-save-all" onclick="saveSettingsToast()">Guardar Ajustes</button>
        <a href="{{ route('login') }}" class="btn-save-all" style="background:#fff;color:var(--navy);border:1px solid #c9dede;text-decoration:none;display:inline-flex;align-items:center;gap:6px;" title="Cerrar Sesión / Salir">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg> Salir
        </a>
      </div>
    </header>

    <!-- TABS DE SECCIONES -->
    <nav class="settings-tabs-bar">
      <button class="setting-tab-btn active" onclick="switchSettingsSection(this, 'sec-general')">General</button>
      <button class="setting-tab-btn" onclick="switchSettingsSection(this, 'sec-security')">Seguridad & 2FA</button>
      <button class="setting-tab-btn" onclick="switchSettingsSection(this, 'sec-api')">Integraciones & API</button>
      <button class="setting-tab-btn" onclick="switchSettingsSection(this, 'sec-notifications')">Notificaciones</button>
    </nav>

    <!-- SECCIÓN GENERAL -->
    <section class="settings-card-panel active" id="sec-general">
      <h3 class="setting-section-title">Parámetros del Ecosistema</h3>
      <div class="setting-section-sub">Información básica y configuración regional</div>

      <div class="setting-form-row">
        <div class="setting-label-col">
          <b>Nombre de la Plataforma</b>
          <small>Identificador del panel de control</small>
        </div>
        <div class="setting-input-col">
          <input type="text" value="PachaDash" />
        </div>
      </div>

      <div class="setting-form-row">
        <div class="setting-label-col">
          <b>Nombre del Ecosistema</b>
          <small>Entidad central matriz</small>
        </div>
        <div class="setting-input-col">
          <input type="text" value="Pachabol Ecosistema Integral" />
        </div>
      </div>

      <div class="setting-form-row">
        <div class="setting-label-col">
          <b>Zona Horaria Regional</b>
          <small>Horario de servidores y eventos</small>
        </div>
        <div class="setting-input-col">
          <select>
            <option selected>America/La_Paz (UTC -4:00)</option>
            <option>America/Santiago (UTC -3:00)</option>
            <option>America/Bogota (UTC -5:00)</option>
          </select>
        </div>
      </div>

      <div class="setting-form-row">
        <div class="setting-label-col">
          <b>Modo Mantenimiento</b>
          <small>Restringe el acceso solo a Administradores</small>
        </div>
        <div class="setting-input-col">
          <div class="toggle-switch-ui" style="background:#ccdada;" onclick="toggleSettingSwitch(this)">
            <div class="toggle-thumb-node"></div>
          </div>
        </div>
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
          <div class="toggle-switch-ui" onclick="toggleSettingSwitch(this)">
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
          <select>
            <option>15 minutos</option>
            <option selected>30 minutos</option>
            <option>1 hora</option>
            <option>8 horas</option>
          </select>
        </div>
      </div>
    </section>

    <!-- SECCIÓN API & INTEGRACIONES -->
    <section class="settings-card-panel" id="sec-api">
      <h3 class="setting-section-title">Llaves de API e Integraciones</h3>
      <div class="setting-section-sub">Conexión con Pachalab, Pachacongress y AWS S3</div>

      <div class="setting-form-row">
        <div class="setting-label-col">
          <b>Clave de API Pachalab (Sensores)</b>
          <small>Token de telemetría de laboratorio</small>
        </div>
        <div class="setting-input-col">
          <input type="password" value="pk_live_pachalab_sensor_784129x" />
        </div>
      </div>

      <div class="setting-form-row">
        <div class="setting-label-col">
          <b>Conector AWS S3 (Recursos)</b>
          <small>Bucket de almacenamiento en nube (1.4 TB / 2.0 TB)</small>
        </div>
        <div class="setting-input-col">
          <input type="text" value="s3://pachabol-cloud-vault-sa-east-1" />
        </div>
      </div>
    </section>

    <!-- SECCIÓN NOTIFICACIONES -->
    <section class="settings-card-panel" id="sec-notifications">
      <h3 class="setting-section-title">Preferencias de Notificaciones</h3>
      <div class="setting-section-sub">Alertas del sistema y avisos en tiempo real para administradores</div>

      <div class="setting-form-row">
        <div class="setting-label-col">
          <b>Alertas de Nuevas Cotizaciones</b>
          <small>Notificar al equipo cuando un cliente solicite cotización en PachaLab</small>
        </div>
        <div class="setting-input-col">
          <div class="toggle-switch-ui" onclick="toggleSettingSwitch(this)">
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
          <div class="toggle-switch-ui" onclick="toggleSettingSwitch(this)">
            <div class="toggle-thumb-node"></div>
          </div>
        </div>
      </div>
    </section>
  </main>
</div>

<!-- SweetAlert2 & JavaScript Modular de Ajustes -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/pacha-swal.js') }}"></script>
<script src="{{ asset('js/ajustes.js') }}"></script>
</body>
</html>
