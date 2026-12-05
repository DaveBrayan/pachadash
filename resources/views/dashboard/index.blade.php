<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>PachaDash — Plataforma Integral Pachabol</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&family=Manrope:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

<!-- CSS Modular y Compartido del Ecosistema -->
<link rel="stylesheet" href="{{ asset('css/pachadash-core.css') }}?v={{ filemtime(public_path('css/pachadash-core.css')) }}">
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">
<script>
  (function () {
    try {
      var params = new URLSearchParams(window.location.search);
      var sys = params.get('sys') || localStorage.getItem('pachaActiveSystem') || 'general';
      var tab = params.get('tab') || localStorage.getItem('pachaActiveTab') || 'resumen';
      var service = params.get('service') || localStorage.getItem('pachaActiveService') || 'catalogo';
      var el = document.documentElement;
      el.setAttribute('data-init-sys', sys);
      el.setAttribute('data-init-tab', tab);
      el.setAttribute('data-init-service', service);
      el.classList.add('pacha-hydrating');
    } catch (e) {}
  })();
</script>
<style>
  html.pacha-hydrating .system-view-tab,
  html.pacha-hydrating .pacha-cms-panel { display: none !important; }
  html[data-init-sys="general"].pacha-hydrating #tabview-general,
  html[data-init-sys="landing"].pacha-hydrating #tabview-landing,
  html[data-init-sys="pachalab"].pacha-hydrating #tabview-pachalab,
  html[data-init-sys="congress"].pacha-hydrating #tabview-congress,
  html[data-init-sys="recursos"].pacha-hydrating #tabview-recursos { display: block !important; }
  html[data-init-sys="pachalab"].pacha-hydrating #sidebar-global-cluster,
  html[data-init-sys="recursos"].pacha-hydrating #sidebar-global-cluster { display: none !important; }
  html[data-init-sys="pachalab"].pacha-hydrating #sidebar-pachalab-cluster { display: flex !important; }
  html[data-init-sys="recursos"].pacha-hydrating #sidebar-recursos-cluster { display: flex !important; }
  html[data-init-tab="resumen"].pacha-hydrating #pacha-panel-resumen,
  html[data-init-tab="edicion"].pacha-hydrating #pacha-panel-edicion,
  html[data-init-tab="servicios"].pacha-hydrating #pacha-panel-servicios,
  html[data-init-tab="formularios"].pacha-hydrating #pacha-panel-formularios,
  html[data-init-tab="medios"].pacha-hydrating #pacha-panel-medios,
  html[data-init-tab="correo"].pacha-hydrating #pacha-panel-correo { display: block !important; }
</style>
</head>
<body>
<div class="pachadash-app">

  <!-- ========================================================
       OVERLAY DE CARGA Y TRANSICIÓN DE ECOSISTEMA PACHADASH
       ======================================================== -->
  <div id="systemLoadingOverlay" class="system-loader-backdrop" aria-hidden="true">
    <div class="system-loader-box">
      <div class="loader-spinner-orbit">
        <div class="loader-ring"></div>
        <div class="loader-inner-gem">⌁</div>
      </div>
      <div class="loader-text-group">
        <h3 id="loaderSystemTitle">Cargando Ecosistema...</h3>
        <p id="loaderSystemSubtitle">Sincronizando telemetría, gráficas y datos en tiempo real</p>
        <div class="loader-progress-track">
          <div class="loader-progress-bar"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ========================================================
       SIDEBAR LATERAL FLOTANTE EN CÁPSULA
       ======================================================== -->
  <div class="sidebar-outer-wrap">
    <aside class="sidebar-capsule-bar">
      <!-- BLOQUE 1: ECOSISTEMA GLOBAL (Solo Dashboard Principal + Accesos de Administración) -->
      <div id="sidebar-global-cluster" class="sidebar-cluster">
        <div class="capsule-brand-gem" onclick="sidebarClickSystem('general')" title="PachaDash — Inicio">⌁</div>

        <!-- Solo Dashboard General en la barra superior -->
        <div class="capsule-icon-item active" data-sys="general" onclick="sidebarClickSystem('general')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="4"/><circle cx="12" cy="12" r="3"/></svg>
          <span class="capsule-item-tooltip">Dashboard General</span>
        </div>

        <div class="capsule-bottom-controls">
          <a href="{{ route('usuarios') }}" class="capsule-icon-item" title="Gestión de Usuarios" style="text-decoration:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="capsule-item-tooltip">Gestión de Usuarios</span>
          </a>
          <a href="{{ route('ajustes') }}" class="capsule-icon-item" title="Ajustes Generales" style="text-decoration:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
            <span class="capsule-item-tooltip">Ajustes Generales</span>
          </a>
          <a href="{{ route('perfil') }}" class="capsule-icon-item" title="Mi Perfil" style="text-decoration:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
            <span class="capsule-item-tooltip">Mi Perfil</span>
          </a>
        </div>
      </div>

      <!-- BLOQUE 2: MODO PACHALAB CMS (WordPress-Style: Servicios, Equipos, Formularios, etc.) -->
      <div id="sidebar-pachalab-cluster" class="sidebar-cluster" style="display: none;">
        <!-- Botón para volver al Ecosistema -->
        <div class="capsule-brand-gem pacha-return-gem" onclick="sidebarClickSystem('general')" title="← Volver al Ecosistema Pachabol">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#20d4e0" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
          <span class="capsule-item-tooltip">← Salir a Ecosistema</span>
        </div>

        <!-- Herramientas del CMS PachaLab -->
        <div class="capsule-icon-item active" data-pacha-tab="resumen" onclick="switchPachalabTab('resumen')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
          <span class="capsule-item-tooltip">Dashboard PachaLab</span>
        </div>
        <div class="capsule-icon-item" data-pacha-tab="edicion" onclick="switchPachalabTab('edicion')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
          <span class="capsule-item-tooltip">Edición de Páginas</span>
        </div>
        <div class="capsule-icon-item" data-pacha-tab="servicios" onclick="switchPachalabTab('servicios')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275Z"/></svg>
          <span class="capsule-item-tooltip">Gestión de Servicios</span>
        </div>
        <div class="capsule-icon-item" data-pacha-tab="formularios" onclick="switchPachalabTab('formularios')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          <span class="dot-ping" style="background:#20d4e0;"></span>
          <span class="capsule-item-tooltip">Bandeja de Cotizaciones</span>
        </div>
        <div class="capsule-icon-item" data-pacha-tab="medios" onclick="switchPachalabTab('medios')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
          <span class="capsule-item-tooltip">Biblioteca de Medios</span>
        </div>
        <div class="capsule-icon-item" data-pacha-tab="correo" onclick="switchPachalabTab('correo')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
          <span class="capsule-item-tooltip">Ajustes de Correo (SMTP)</span>
        </div>

        <div class="capsule-bottom-controls">
          <div class="capsule-icon-item" onclick="openPachalabPreview()" title="Ver PachaLab Web">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
            <span class="capsule-item-tooltip">Ver PachaLab Web</span>
          </div>
          <a href="{{ route('usuarios') }}" class="capsule-icon-item" title="Gestión de Usuarios" style="text-decoration:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="capsule-item-tooltip">Gestión de Usuarios</span>
          </a>
          <a href="{{ route('ajustes') }}" class="capsule-icon-item" title="Ajustes Generales" style="text-decoration:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
            <span class="capsule-item-tooltip">Ajustes Generales</span>
          </a>
          <a href="{{ route('perfil') }}" class="capsule-icon-item" title="Mi Perfil" style="text-decoration:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
            <span class="capsule-item-tooltip">Mi Perfil</span>
          </a>
          <div class="capsule-icon-item" onclick="sidebarClickSystem('general')" title="Salir del CMS PachaLab">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span class="capsule-item-tooltip">Volver al Ecosistema</span>
          </div>
        </div>
      </div>

      <!-- BLOQUE 3: MODO RECURSOS PACHABOL CMS -->
      <div id="sidebar-recursos-cluster" class="sidebar-cluster" style="display: none;">
        <div class="capsule-brand-gem pacha-return-gem" onclick="sidebarClickSystem('general')" title="← Volver al Ecosistema Pachabol">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#168d08" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
          <span class="capsule-item-tooltip">← Salir a Ecosistema</span>
        </div>

        <div class="capsule-icon-item active" data-rec-tab="resumen" onclick="switchRecursosTab('resumen')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
          <span class="capsule-item-tooltip">Dashboard Recursos</span>
        </div>
        <div class="capsule-icon-item" data-rec-tab="edicion" onclick="switchRecursosTab('edicion')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
          <span class="capsule-item-tooltip">Editar Página</span>
        </div>
        <div class="capsule-icon-item" data-rec-tab="categorias" onclick="switchRecursosTab('categorias')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><path d="M7 7h.01"/></svg>
          <span class="capsule-item-tooltip">Categorías</span>
        </div>
        <div class="capsule-icon-item" data-rec-tab="productos" onclick="switchRecursosTab('productos')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
          <span class="capsule-item-tooltip">Productos y Recursos</span>
        </div>
        <div class="capsule-icon-item" data-rec-tab="marketing" onclick="switchRecursosTab('marketing')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
          <span class="capsule-item-tooltip">Marketing · Cupones y Descuentos</span>
        </div>
        <div class="capsule-icon-item" data-rec-tab="ventas" onclick="switchRecursosTab('ventas')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          <span class="capsule-item-tooltip">Ventas y Pedidos</span>
        </div>
        <div class="capsule-icon-item" data-rec-tab="comunidad" onclick="switchRecursosTab('comunidad')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="m9 15 2 2 4-4"/></svg>
          <span class="capsule-item-tooltip">Aportes Comunidad</span>
        </div>
        <div class="capsule-icon-item" data-rec-tab="clientes" onclick="switchRecursosTab('clientes')">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span class="capsule-item-tooltip">Clientes de Recursos</span>
        </div>

        <div class="capsule-bottom-controls">
          <a href="https://recursos.pachabol.com" target="_blank" rel="noopener" class="capsule-icon-item" title="Ver Recursos Pachabol Web" style="text-decoration:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
            <span class="capsule-item-tooltip">Ver Recursos Web</span>
          </a>
          <a href="{{ route('usuarios') }}" class="capsule-icon-item" title="Gestión de Usuarios" style="text-decoration:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="capsule-item-tooltip">Gestión de Usuarios</span>
          </a>
          <a href="{{ route('ajustes') }}" class="capsule-icon-item" title="Ajustes Generales" style="text-decoration:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
            <span class="capsule-item-tooltip">Ajustes Generales</span>
          </a>
          <a href="{{ route('perfil') }}" class="capsule-icon-item" title="Mi Perfil" style="text-decoration:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
            <span class="capsule-item-tooltip">Mi Perfil</span>
          </a>
          <div class="capsule-icon-item" onclick="sidebarClickSystem('general')" title="Salir del CMS Recursos">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span class="capsule-item-tooltip">Volver al Ecosistema</span>
          </div>
        </div>
      </div>
    </aside>
  </div>

  <!-- ========================================================
       ÁREA CENTRAL PRINCIPAL
       ======================================================== -->
  <main class="main-dashboard-scroll">
    <!-- BARRA SUPERIOR: SALUDO + LUXURY DROPDOWN (SIN SELECT NATIVO) + BOTÓN CONECTAR -->
    <header class="top-header-strip">
      <div class="top-welcome-col">
        <h1 id="top-greeting-title">Hola, Super Administrador</h1>
        <p id="top-greeting-sub">Monitoreando el ecosistema Pachabol en tiempo real</p>
      </div>

      <div class="top-header-right-cluster">
        <!-- PERFIL SUPERADMIN -->
        <a href="{{ route('perfil') }}" class="header-profile-badge" title="Mi Perfil — Super Administrador">
          <div class="header-avatar-circle">SA</div>
          <div class="header-user-meta">
            <strong>Super Administrador</strong>
            <small id="role-tag-sub">SuperAdmin General</small>
          </div>
        </a>
      </div>
    </header>
    <script>
      (function () {
        var sys = document.documentElement.getAttribute('data-init-sys');
        var titles = {
          landing: ['Landing Page — Analítica y Leads 🌐', 'Embudo de conversión, tráfico orgánico y campañas'],
          pachalab: ['Pachalab CMS & Centro de Control 🧪', 'Gestión integral de equipos, cotizaciones, servicios y contenidos de PachaLab'],
          congress: ['Pachacongress — Gestión de Eventos 🏛️', 'Inscripciones, ponentes internacionales y control de aforo'],
          recursos: ['Recursos Pachabol CMS 📁', 'Administración de páginas, categorías, productos y recursos digitales']
        };
        if (sys && titles[sys]) {
          var t = document.getElementById('top-greeting-title');
          var s = document.getElementById('top-greeting-sub');
          if (t) t.textContent = titles[sys][0];
          if (s) s.textContent = titles[sys][1];
        }
      })();
    </script>

    <!-- ========================================================
         VISTA 1: DASHBOARD GENERAL — RESUMEN DE PLATAFORMA Y ECOSISTEMA
         ======================================================== -->
    <div id="tabview-general" class="system-view-tab active">
      @include('dashboard.partials.general-board')
    </div>

    <!-- ========================================================
         VISTA 2: LANDING PAGE (PÁGINA EN CREACIÓN)
         ======================================================== -->
    <div id="tabview-landing" class="system-view-tab">
      @include('dashboard.partials.module-construction', [
        'title' => 'Landing Page — Página en Creación',
        'description' => 'Este módulo corporativo aún se encuentra en etapa de creación y no cuenta con métricas ni datos publicados. Actualmente solo PachaLab CMS está habilitado.'
      ])
    </div>

    <!-- ========================================================
         VISTA 3: PACHALAB CMS & CENTRO DE GOBERNANZA (ESTILO WORDPRESS)
         Sincronizado con D:\Dave\Proyectos\Pachabol\Pachabol\Pachalab
         ======================================================== -->
    <div id="tabview-pachalab" class="system-view-tab">
      <div class="pacha-cms-container">

        <!-- CABECERA PRINCIPAL DEL CMS DE PACHALAB (DINÁMICA) -->
        <header class="pacha-cms-header-card" style="padding:16px 22px; margin-bottom:18px;">
          <div class="pacha-cms-title-group">
            <h2 style="font-size:18px; margin:0 0 4px; display:flex; align-items:center; gap:8px;">
              <span id="pachaHeaderIcon">✨</span> <span id="pachaHeaderTitle">Gestión de Servicios</span>
            </h2>
            <p id="pachaHeaderDesc" style="margin:0; font-size:13px; color:var(--ink-secondary);">Monitoreo Ambiental, Monitoreo Ocupacional y Alquiler de Equipos</p>
          </div>
        </header>

        <!-- ========================================================
             SUB-PANEL 1: RESUMEN GENERAL PACHALAB (MISMO DISEÑO UNIFICADO)
             ======================================================== -->
        <section id="pacha-panel-resumen" class="pacha-cms-panel active">
          @include('dashboard.partials.analytics-board', ['prefix' => 'pacha', 'mode' => 'pachalab'])
        </section>

        <!-- ========================================================
             SUB-PANEL 2: EDICIÓN DE PÁGINAS (SISTEMA DE PESTAÑAS POR PÁGINA)
             Permite administrar todos los textos, imágenes y secciones de PachaLab
             ======================================================== -->
        <section id="pacha-panel-edicion" class="pacha-cms-panel">

          <!-- BARRA DE PESTAÑAS DE PÁGINAS GENERALES (HOME & FORMULARIOS) -->
          <nav class="pacha-pages-tab-bar" aria-label="Páginas de PachaLab">
            <button type="button" class="pacha-page-tab-btn active" data-page="home" onclick="switchPageEditorTab('home')">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
              1. Inicio (Home)
            </button>
            <button type="button" class="pacha-page-tab-btn" data-page="cotizar" onclick="switchPageEditorTab('cotizar')">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
              2. Formularios de Cotización & Contacto
            </button>
          </nav>

          <!-- ========================================================
               PESTAÑA 1: PÁGINA DE INICIO (HOME)
               /Pachalab/resources/views/home.blade.php
               ======================================================== -->
          <div id="editor-page-home" class="page-editor-view active">
            <div class="page-editor-top-banner" style="margin-bottom:18px; padding:16px 20px;">
              <div class="page-editor-info">
                <h3 style="margin:0; font-size:16px; font-weight:800; color:var(--ink);">🏠 Página de Inicio (Home)</h3>
                <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">Gestiona los textos de portada, información institucional, servicios destacados y contadores de impacto</p>
              </div>
              <div style="display:flex; gap:10px;">
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="openPachalabPreview()">
                  👁️ Ver Sitio Web
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="savePachaPage('Página de Inicio (Home)')">
                  💾 Guardar Página de Inicio
                </button>
              </div>
            </div>

            <!-- SECCIÓN 1: CABECERA & BARRA DE NAVEGACIÓN (NAVBAR) -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#168d08" stroke-width="2.5"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                  Sección 1: Cabecera Superior & Barra de Navegación (Navbar)
                </h3>
                <span class="pacha-meta-badge badge-green">Navegación Global</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>Nombre de la Marca (Brand)</label>
                  <input type="text" id="navBrandName" class="pacha-input" value="PachaLab" />
                </div>
                <div class="pacha-form-field">
                  <label>Sublema Institucional del Logo</label>
                  <input type="text" id="navBrandSlogan" class="pacha-input" value="Soluciones que cuidan tu entorno" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Enlaces de Navegación del Menú</label>
                  <input type="text" id="navLinksList" class="pacha-input" value="Inicio (home), Quiénes Somos (#quienes-somos), Servicios (Dropdown), Cotización (Dropdown), Contactos (#contacto)" />
                </div>
                <div class="pacha-form-field">
                  <label>Texto Botón CTA Navbar</label>
                  <input type="text" id="navCtaText" class="pacha-input" value="Cotizar ahora" />
                </div>
                <div class="pacha-form-field">
                  <label>Enlace Botón CTA Navbar</label>
                  <input type="text" id="navCtaLink" class="pacha-input" value="/cotizar-ahora" />
                </div>
              </div>
            </article>

            <!-- SECCIÓN 2: PORTADA & HERO PRINCIPAL -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#06454a" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                  Sección 2: Portada & Hero Principal
                </h3>
                <span class="pacha-meta-badge">Primer Impacto Visual</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>Eyebrow / Kicker Superior</label>
                  <input type="text" id="homeHeroEyebrow" class="pacha-input" value="Bienvenidos a PachaLab" />
                </div>
                <div class="pacha-form-field">
                  <label>Fotografía de Portada <small>(hero.png)</small></label>
                  <div style="display:flex; gap:8px; align-items:center;">
                    <img id="thumbHomeHero" src="/images/hero.png" style="width:42px; height:42px; border-radius:8px; object-fit:cover; border:1px solid #cde0e3;" alt="Hero" />
                    <input type="text" id="inputHomeHeroImg" class="pacha-input" value="/images/hero.png" readonly style="font-size:11.5px;" />
                    <button type="button" class="btn-pacha-cms btn-pacha-outline" style="white-space:nowrap; padding:6px 12px; font-size:12px;" onclick="openElementorImagePicker('inputHomeHeroImg', 'thumbHomeHero', 'thumbHomeHero')">
                      Cambiar
                    </button>
                  </div>
                </div>
                <div class="pacha-form-field span-2">
                  <label>Título Principal H1 de la Portada</label>
                  <input type="text" id="homeHeroTitle" class="pacha-input" value="Especialistas en Monitoreo Ambiental y Ocupacional" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Texto Descriptivo Principal</label>
                  <textarea id="homeHeroDesc" class="pacha-textarea" rows="3">La seguridad de tus proyectos comienza con datos confiables. Confía en PachaLab para obtener resultados precisos y confiables, asegurando el cumplimiento normativo.</textarea>
                </div>
                <div class="pacha-form-field">
                  <label>Texto Botón CTA Principal</label>
                  <input type="text" id="homeHeroBtn1Text" class="pacha-input" value="Cotizar ahora" />
                </div>
                <div class="pacha-form-field">
                  <label>Enlace Botón CTA Principal</label>
                  <input type="text" id="homeHeroBtn1Link" class="pacha-input" value="/cotizar-ahora" />
                </div>
                <div class="pacha-form-field">
                  <label>Texto Botón Secundario</label>
                  <input type="text" id="homeHeroBtn2Text" class="pacha-input" value="Ver Servicios" />
                </div>
                <div class="pacha-form-field">
                  <label>Enlace Botón Secundario</label>
                  <input type="text" id="homeHeroBtn2Link" class="pacha-input" value="#servicios" />
                </div>
              </div>
            </article>

            <!-- SECCIÓN 3: ¿QUIÉNES SOMOS? -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#229c71" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                  Sección 3: ¿Quiénes somos? & Respaldo Oficial
                </h3>
                <span class="pacha-meta-badge">Acreditaciones MMAyA / MTEPS</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>Kicker Institucional</label>
                  <input type="text" id="homeAboutKicker" class="pacha-input" value="PACHABOL SRL" />
                </div>
                <div class="pacha-form-field">
                  <label>Título de Sección</label>
                  <input type="text" id="homeAboutTitle" class="pacha-input" value="¿Quiénes somos?" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Descripción Institucional de PachaLab</label>
                  <textarea id="homeAboutDesc" class="pacha-textarea" rows="3">PachaLab es parte de la consultora internacional PACHABOL SRL que cuenta con los más altos estándares de calidad exigidos por nuestros clientes: instituciones, empresas, industrias y otros. Nuestra experiencia y compromiso nos posicionan como referentes en monitoreo ambiental, ocupacional y en el suministro de equipos especializados.</textarea>
                </div>
                <div class="pacha-form-field">
                  <label>Certificación 01 · MMAyA (Ambiental)</label>
                  <textarea id="homeCert1" class="pacha-textarea" rows="2">Consultores Ambientales categoría C con registro en el Ministerio de Producción Sostenible, Medio Ambiente y Agua.</textarea>
                </div>
                <div class="pacha-form-field">
                  <label>Certificación 02 · MTEPS (SST Ocupacional)</label>
                  <textarea id="homeCert2" class="pacha-textarea" rows="2">Profesionales en Seguridad Ocupacional categoría A con registro en el Ministerio de Trabajo, Empleo y Previsión Social.</textarea>
                </div>
                <div class="pacha-form-field span-2">
                  <label>Certificación 03 · Equipo Técnico Multidisciplinario</label>
                  <textarea id="homeCert3" class="pacha-textarea" rows="2">Ingenieros químicos, ambientales e industriales con más de 10 años de experiencia y entrenamiento metrológico.</textarea>
                </div>
              </div>
            </article>

            <!-- SECCIÓN 4: NUESTRO COMPROMISO (CALIDAD, RESPALDO & RESULTADOS) -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#168d08" stroke-width="2.5"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275Z"/></svg>
                  Sección 4: Nuestro Compromiso (Métricas & Confianza)
                </h3>
                <span class="pacha-meta-badge badge-green">Indicadores de Confianza</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>Pill / Eyebrow</label>
                  <input type="text" id="commitPill" class="pacha-input" value="Nuestro Compromiso" />
                </div>
                <div class="pacha-form-field">
                  <label>Título H2</label>
                  <input type="text" id="commitTitle" class="pacha-input" value="Calidad, respaldo y resultados confiables" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Descripción / Párrafo</label>
                  <textarea id="commitDesc" class="pacha-textarea" rows="2">Acompañamos a instituciones, empresas e industrias en todo el país con datos precisos y cumplimiento normativo garantizado.</textarea>
                </div>
                <div class="pacha-form-field">
                  <label>Texto Botón CTA</label>
                  <input type="text" id="commitBtnText" class="pacha-input" value="Cotiza en Línea" />
                </div>
                <div class="pacha-form-field">
                  <label>Enlace Botón CTA</label>
                  <input type="text" id="commitBtnLink" class="pacha-input" value="#cotizar" />
                </div>

                <!-- 3 ESTADÍSTICAS -->
                <div style="background:#f8fcfc; border:1px solid #d8ecee; border-radius:12px; padding:14px;">
                  <label style="font-weight:700; color:#06454a; font-size:12px;">Métrica 01 (Casos de Éxito)</label>
                  <input type="text" id="commitStat1Val" class="pacha-input" value="+100" style="margin-bottom:6px; font-weight:800;" />
                  <input type="text" id="commitStat1Lbl" class="pacha-input" value="Casos de Éxito Completados" style="font-size:12px;" />
                </div>
                <div style="background:#f8fcfc; border:1px solid #d8ecee; border-radius:12px; padding:14px;">
                  <label style="font-weight:700; color:#06454a; font-size:12px;">Métrica 02 (Calidad del Servicio)</label>
                  <input type="text" id="commitStat2Val" class="pacha-input" value="100%" style="margin-bottom:6px; font-weight:800;" />
                  <input type="text" id="commitStat2Lbl" class="pacha-input" value="Calidad del Servicio" style="font-size:12px;" />
                </div>
                <div style="background:#f8fcfc; border:1px solid #d8ecee; border-radius:12px; padding:14px;">
                  <label style="font-weight:700; color:#06454a; font-size:12px;">Métrica 03 (Clientes de Confianza)</label>
                  <input type="text" id="commitStat3Val" class="pacha-input" value="+50" style="margin-bottom:6px; font-weight:800;" />
                  <input type="text" id="commitStat3Lbl" class="pacha-input" value="Confianza de Nuestros Clientes" style="font-size:12px;" />
                </div>
                <div style="background:#f8fcfc; border:1px solid #d8ecee; border-radius:12px; padding:14px;">
                  <label style="font-weight:700; color:#06454a; font-size:12px;">Badge Cobertura Globo 3D</label>
                  <input type="text" id="commitBadgeText" class="pacha-input" value="Cobertura Nacional · Bolivia" style="margin-top:6px;" />
                </div>
              </div>
            </article>

            <!-- SECCIÓN 5: COTIZA EN LÍNEA (PROCESO EN 3 PASOS & CONFIGURADOR) -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#06454a" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                  Sección 5: Cotiza en Línea (3 Pasos & Configurador de Presupuesto)
                </h3>
                <span class="pacha-meta-badge">Generador de Presupuestos PDF</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>Kicker de Sección</label>
                  <input type="text" id="processKicker" class="pacha-input" value="Cotiza en Línea" />
                </div>
                <div class="pacha-form-field">
                  <label>Título H2</label>
                  <input type="text" id="processTitle" class="pacha-input" value="Solicita tu presupuesto rápido y sin compromiso" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Descripción General del Proceso</label>
                  <textarea id="processDesc" class="pacha-textarea" rows="2">Completa el formulario detallando los servicios que necesitas y recibe un presupuesto inmediato listo para descargar.</textarea>
                </div>

                <!-- LOS 3 PASOS -->
                <div style="background:#f8fcfc; border:1px solid #d8ecee; border-radius:12px; padding:14px;">
                  <strong style="color:#06454a; font-size:12.5px; display:block; margin-bottom:6px;">01 Paso 01</strong>
                  <input type="text" id="step1Title" class="pacha-input" value="Respuesta en menos de 24 horas" style="margin-bottom:6px;" />
                  <textarea id="step1Desc" class="pacha-textarea" rows="2">Atención ágil y oportuna para tus requerimientos técnicos.</textarea>
                </div>

                <div style="background:#f8fcfc; border:1px solid #d8ecee; border-radius:12px; padding:14px;">
                  <strong style="color:#06454a; font-size:12.5px; display:block; margin-bottom:6px;">02 Paso 02</strong>
                  <input type="text" id="step2Title" class="pacha-input" value="Asesoría gratuita" style="margin-bottom:6px;" />
                  <textarea id="step2Desc" class="pacha-textarea" rows="2">Orientación especializada para definir el alcance de tu proyecto.</textarea>
                </div>

                <div style="background:#f8fcfc; border:1px solid #d8ecee; border-radius:12px; padding:14px;" class="span-2">
                  <strong style="color:#06454a; font-size:12.5px; display:block; margin-bottom:6px;">03 Paso 03</strong>
                  <input type="text" id="step3Title" class="pacha-input" value="Servicio en todo el país" style="margin-bottom:6px;" />
                  <textarea id="step3Desc" class="pacha-textarea" rows="2">Cobertura nacional con equipos calibrados y personal certificado.</textarea>
                </div>

                <!-- CONFIGURADOR Y ENLACES COTIZADORES -->
                <div class="pacha-form-field">
                  <label>Título Configurador de Presupuesto</label>
                  <input type="text" id="quoteConfigTitle" class="pacha-input" value="Elige el tipo de cotización" />
                </div>
                <div class="pacha-form-field">
                  <label>Pestañas de Modalidad</label>
                  <input type="text" id="quoteConfigTabs" class="pacha-input" value="Referencial (PDF Instantáneo) / Personalizada (A Medida)" />
                </div>

                <div class="pacha-form-field span-2">
                  <label>Cotizadores Rápidos Disponibles (Modo Referencial PDF)</label>
                  <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:12px; margin-top:6px;">
                    <div style="padding:10px; background:#fff; border:1px solid #cde0e3; border-radius:10px;">
                      <b style="font-size:12px; color:#06454a; display:block;">1. Cotizar Monitoreo Ambiental</b>
                      <small style="color:var(--muted); display:block; margin:2px 0 6px;">Aire, agua y ruido ambiental (PDF)</small>
                      <input type="text" class="pacha-input" value="/cotiza-monitoreo-ambiental" style="font-size:11px;" readonly />
                    </div>
                    <div style="padding:10px; background:#fff; border:1px solid #cde0e3; border-radius:10px;">
                      <b style="font-size:12px; color:#06454a; display:block;">2. Cotizar Monitoreo Ocupacional</b>
                      <small style="color:var(--muted); display:block; margin:2px 0 6px;">Agentes físicos y químicos SST (PDF)</small>
                      <input type="text" class="pacha-input" value="/cotiza-monitoreo-ocupacional" style="font-size:11px;" readonly />
                    </div>
                    <div style="padding:10px; background:#fff; border:1px solid #cde0e3; border-radius:10px;">
                      <b style="font-size:12px; color:#06454a; display:block;">3. Cotizar Alquiler de Equipos</b>
                      <small style="color:var(--muted); display:block; margin:2px 0 6px;">Equipos certificados y calibrados (PDF)</small>
                      <input type="text" class="pacha-input" value="/cotiza-venta-y-alquiler-de-equipos" style="font-size:11px;" readonly />
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <!-- SECCIÓN 6: SUGERENCIAS DE MEJORA (FEEDBACK) -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#229c71" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
                  Sección 6: Sugerencias de Mejora (Feedback de Clientes)
                </h3>
                <span class="pacha-meta-badge">Formulario PDF Descargable</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>Título de la Barra de Sugerencias</label>
                  <input type="text" id="feedbackTitle" class="pacha-input" value="Sugerencias de mejora" />
                </div>
                <div class="pacha-form-field">
                  <label>Texto del Botón de Descarga</label>
                  <input type="text" id="feedbackBtnText" class="pacha-input" value="Descargar formulario" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Párrafo Explicativo</label>
                  <textarea id="feedbackDesc" class="pacha-textarea" rows="2">Queremos ofrecerte siempre el mejor servicio. Si deseas enviarnos una queja o sugerencia sobre la atención recibida, descarga el formulario y compártenos tus comentarios.</textarea>
                </div>
                <div class="pacha-form-field span-2">
                  <label>Enlace / URL del Archivo PDF de Sugerencias</label>
                  <input type="text" id="feedbackPdfUrl" class="pacha-input" value="https://pachalab.pachabol.com/wp-content/uploads/2025/10/Sugerencias-de-mejora.pdf" />
                </div>
              </div>
            </article>

            <!-- SECCIÓN 7: CONTACTO DIRECTO & COTIZACIÓN PERSONALIZADA -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#168d08" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                  Sección 7: Contacto Directo & Canales de Atención
                </h3>
                <span class="pacha-meta-badge badge-green">Atención Inmediata</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>Pill / Kicker</label>
                  <input type="text" id="contactPill" class="pacha-input" value="Contáctanos" />
                </div>
                <div class="pacha-form-field">
                  <label>Título H2</label>
                  <input type="text" id="contactTitle" class="pacha-input" value="¿Necesitas un servicio? Contáctanos ahora" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Texto Descriptivo</label>
                  <textarea id="contactDesc" class="pacha-textarea" rows="2">La seguridad de tus proyectos comienza con datos confiables. Solicita tu cotización personalizada para proyectos a medida, estudios complejos o licitaciones.</textarea>
                </div>
                <div class="pacha-form-field">
                  <label>WhatsApp de Contacto Directo</label>
                  <input type="text" id="contactWa" class="pacha-input" value="76358189 (WhatsApp)" />
                </div>
                <div class="pacha-form-field">
                  <label>Link Directo de WhatsApp</label>
                  <input type="text" id="contactWaLink" class="pacha-input" value="https://wa.link/3lf4u6" />
                </div>
                <div class="pacha-form-field">
                  <label>Correo Electrónico Institucional</label>
                  <input type="text" id="contactEmail" class="pacha-input" value="laboratorio@pachabol.com" />
                </div>
                <div class="pacha-form-field">
                  <label>Página de Facebook</label>
                  <input type="text" id="contactFb" class="pacha-input" value="Facebook · Pacha Consulting" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Dirección Física en La Paz - Bolivia</label>
                  <input type="text" id="contactAddress" class="pacha-input" value="Av. Raúl Salmón #26, Edif. Victoria, P. Baja Of. 7 · La Paz - Bolivia" />
                </div>
              </div>
            </article>

            <!-- SECCIÓN 8: PIE DE PÁGINA (FOOTER INSTITUCIONAL) -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#06454a" stroke-width="2.5"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                  Sección 8: Pie de Página Institucional (Footer)
                </h3>
                <span class="pacha-meta-badge">Cierre Institucional</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field span-2">
                  <label>Descripción Institucional de PachaLab (Footer Brand)</label>
                  <textarea id="footerBrandDesc" class="pacha-textarea" rows="2">La seguridad de tus proyectos comienza con datos confiables. Confía en PachaLab para obtener resultados precisos y confiables, asegurando el cumplimiento normativo nacional e internacional.</textarea>
                </div>
                <div class="pacha-form-field">
                  <label>Columna 1: Menú y Servicios</label>
                  <input type="text" id="footerCol1" class="pacha-input" value="Inicio, Quiénes Somos, Monitoreo Ambiental, Monitoreo Ocupacional, Alquiler de Equipos, Contactos" />
                </div>
                <div class="pacha-form-field">
                  <label>Columna 2: Cotizaciones Online</label>
                  <input type="text" id="footerCol2" class="pacha-input" value="Cotizar Ahora (General), Cotizador Ambiental (PDF), Cotizador Ocupacional (PDF), Cotizador Alquiler de Equipos (PDF)" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Texto de Derechos Reservados (Copyright)</label>
                  <input type="text" id="footerCopy" class="pacha-input" value="© 2026 PachaLab — PACHABOL SRL. Todos los derechos reservados." />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Sublínea de Especialidades</label>
                  <input type="text" id="footerSubline" class="pacha-input" value="Monitoreo Ambiental · Monitoreo Ocupacional · Alquiler de Equipos" />
                </div>
              </div>
              <div style="margin-top:20px; display:flex; justify-content:flex-end;">
                <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:11px 26px;" onclick="savePachaPage('Página de Inicio (Home)')">
                  💾 Guardar Todos los Cambios de la Página de Inicio
                </button>
              </div>
            </article>
          </div>

          <!-- ========================================================
               PESTAÑA 2: PÁGINA FORMULARIOS DE COTIZACIÓN & CONTACTO
               /Pachalab/resources/views/cotizar/ahora.blade.php
               (Nota: Los editores de Monitoreo Ambiental, Ocupacional y
               Alquiler de Equipos ahora residen en Gestión de Servicios)
               ======================================================== -->
          <div id="editor-page-cotizar" class="page-editor-view">
            <div class="page-editor-top-banner" style="margin-bottom:18px; padding:16px 20px;">
              <div class="page-editor-info">
                <h3 style="margin:0; font-size:16px; font-weight:800; color:var(--ink);">📋 Formularios de Cotización & Contacto</h3>
                <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">Configuración de textos introductorios, canales de contacto comercial y tiempos de respuesta</p>
              </div>
              <div style="display:flex; gap:10px;">
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="openPachalabPreview()">
                  👁️ Ver Sitio Web
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="savePachaPage('Cotizador & Contacto')">
                  💾 Guardar Cotizador & Contacto
                </button>
              </div>
            </div>

            <!-- SECCIÓN 5.1: ENCABEZADO DEL FORMULARIO -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#168d08" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                  Encabezado del Formulario de Cotización Web
                </h3>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field span-2">
                  <label>Título H1 del Formulario</label>
                  <input type="text" id="cotizFormTitle" class="pacha-input" value="Solicita tu Cotización Personalizada" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Instrucciones para el Cliente</label>
                  <textarea id="cotizFormInstruct" class="pacha-textarea" rows="3">Completa los datos de tu empresa y el servicio requerido. Recibirás una propuesta técnica y económica formal en menos de 2 horas con los alcances detallados.</textarea>
                </div>
                <div class="pacha-form-field span-2">
                  <label>Mensaje de Tiempo de Respuesta (SLA)</label>
                  <input type="text" id="cotizFormSla" class="pacha-input" value="⚡ Tiempo estimado de respuesta: Menos de 2 horas hábiles vía WhatsApp o correo electrónico" />
                </div>
              </div>
            </article>

            <!-- SECCIÓN 5.2: CANALES DE CONTACTO COMERCIAL -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#06454a" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                  Canales de Contacto Directo & Soporte Técnico
                </h3>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>WhatsApp Comercial</label>
                  <input type="text" id="cotizContactWa" class="pacha-input" value="+591 76358189" />
                </div>
                <div class="pacha-form-field">
                  <label>Correo Electrónico de Cotizaciones</label>
                  <input type="text" id="cotizContactEmail" class="pacha-input" value="cotizaciones@pachabol.bo" />
                </div>
                <div class="pacha-form-field">
                  <label>Horario de Atención</label>
                  <input type="text" id="cotizContactHours" class="pacha-input" value="Lunes a Viernes de 08:30 a 18:30 · Sábados de 09:00 a 13:00" />
                </div>
                <div class="pacha-form-field">
                  <label>Sede Principal de Operaciones</label>
                  <input type="text" id="cotizContactOffice" class="pacha-input" value="La Paz - Bolivia · Cobertura a nivel nacional" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Mensaje de Confirmación al Enviar el Formulario</label>
                  <textarea id="cotizSuccessMsg" class="pacha-textarea" rows="2">¡Gracias por contactar con PachaLab! Tu solicitud ha sido registrada exitosamente. Un ingeniero especialista se comunicará contigo de inmediato.</textarea>
                </div>
              </div>
              <div style="margin-top:20px; display:flex; justify-content:flex-end;">
                <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:11px 26px;" onclick="savePachaPage('Cotizador & Contacto')">
                  💾 Guardar Cambios de Cotizador & Contacto
                </button>
              </div>
            </article>
          </div>

        </section>

        <!-- ========================================================
             SUB-PANEL 3: GESTIÓN DE SERVICIOS & COTIZADORES REFERENCIALES
             ======================================================== -->
        <section id="pacha-panel-servicios" class="pacha-cms-panel">

          <!-- ========================================================
               SUB-VISTA 1: CATÁLOGO GENERAL DE SERVICIOS
               ======================================================== -->
          <div id="pacha-srv-view-catalogo" class="pacha-srv-view active">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
              <div>
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:18px; font-weight:800; color:var(--ink); margin:0;">Servicios Especializados de PachaLab</h3>
                <p style="font-size:13px; color:var(--ink-secondary); margin:4px 0 0;">Controla, reordena y edita las divisiones técnicas, módulos de ensayos y cotizadores referenciales</p>
              </div>
              <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="openModalPachaServicio()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Agregar Servicio
              </button>
            </div>

            <div class="pacha-services-grid" id="pachaServicesGrid">
              <!-- SERVICIO 1: AMBIENTAL -->
              <article class="pacha-service-card">
                <div class="pacha-service-media" onclick="switchPachaServiceTab('ambiental')" style="cursor:pointer;" title="Clic para editar servicio y cotizador">
                  <img id="srvMediaImg1" src="/images/monitoreo-ambiental.jpg" alt="Monitoreo Ambiental Especializado" onerror="this.src='https://placehold.co/600x340/06454a/white?text=Monitoreo+Ambiental'" />
                  <span class="pacha-service-badge">01 · Gestión Ambiental</span>
                </div>
                <div class="pacha-service-body">
                  <h4 onclick="switchPachaServiceTab('ambiental')" style="cursor:pointer;" title="Clic para editar servicio y cotizador">Monitoreo Ambiental Especializado</h4>
                  <p>Evaluación técnica de agua, fuentes de combustión, calidad de aire y ruido según Ley 1333 y normativas IBNORCA.</p>
                  <div class="pacha-tags-list">
                    <span class="pacha-tag">💧 Calidad de Agua</span>
                    <span class="pacha-tag">🔥 Gases de Combustión</span>
                    <span class="pacha-tag">🍃 Calidad de Aire</span>
                    <span class="pacha-tag">🔊 Ruido Ambiental</span>
                  </div>
                  <div class="pacha-service-footer">
                    <span style="font-size:11.5px; font-weight:600; color:var(--ink-secondary);">División Técnica</span>
                    <div class="actions-buttons-cell">
                      <button type="button" class="btn-action-icon" title="Mover Arriba (Reordenar)" onclick="movePachaService(this, -1)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 15-6-6-6 6"/></svg>
                      </button>
                      <button type="button" class="btn-action-icon" title="Mover Abajo (Reordenar)" onclick="movePachaService(this, 1)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                      </button>
                      <button type="button" class="btn-action-icon" title="Editar Servicio & Cotizador" onclick="switchPachaServiceTab('ambiental')">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                      </button>
                      <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar Servicio" onclick="deletePachaService(this)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                      </button>
                    </div>
                  </div>
                </div>
              </article>

              <!-- SERVICIO 2: OCUPACIONAL -->
              <article class="pacha-service-card">
                <div class="pacha-service-media" onclick="switchPachaServiceTab('ocupacional')" style="cursor:pointer;" title="Clic para editar servicio y cotizador">
                  <img id="srvMediaImg2" src="/images/monitoreo-ocupacional.jpg" alt="Monitoreo Ocupacional SST" onerror="this.src='https://placehold.co/600x340/06454a/white?text=Monitoreo+Ocupacional'" />
                  <span class="pacha-service-badge">02 · Seguridad SST</span>
                </div>
                <div class="pacha-service-body">
                  <h4 onclick="switchPachaServiceTab('ocupacional')" style="cursor:pointer;" title="Clic para editar servicio y cotizador">Monitoreo Ocupacional & Ergonomía</h4>
                  <p>Control integral de factores de riesgo laboral bajo Normas Técnicas de Seguridad (NTS) del MTEPS y ergonomía.</p>
                  <div class="pacha-tags-list">
                    <span class="pacha-tag">⚡ Agentes Físicos</span>
                    <span class="pacha-tag">🧍 Riesgos Disergonómicos</span>
                    <span class="pacha-tag">🧪 Agentes Químicos</span>
                    <span class="pacha-tag">🚒 Carga de Fuego & SIPPCI</span>
                  </div>
                  <div class="pacha-service-footer">
                    <span style="font-size:11.5px; font-weight:600; color:var(--ink-secondary);">División Técnica</span>
                    <div class="actions-buttons-cell">
                      <button type="button" class="btn-action-icon" title="Mover Arriba (Reordenar)" onclick="movePachaService(this, -1)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 15-6-6-6 6"/></svg>
                      </button>
                      <button type="button" class="btn-action-icon" title="Mover Abajo (Reordenar)" onclick="movePachaService(this, 1)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                      </button>
                      <button type="button" class="btn-action-icon" title="Editar Servicio & Cotizador" onclick="switchPachaServiceTab('ocupacional')">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                      </button>
                      <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar Servicio" onclick="deletePachaService(this)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                      </button>
                    </div>
                  </div>
                </div>
              </article>

              <!-- SERVICIO 3: ALQUILER DE EQUIPOS -->
              <article class="pacha-service-card">
                <div class="pacha-service-media" onclick="switchPachaServiceTab('equipos')" style="cursor:pointer;" title="Clic para editar servicio y cotizador">
                  <img id="srvMediaImg3" src="/images/venta-equipos.jpg" alt="Venta y Alquiler de Equipos" onerror="this.src='https://placehold.co/600x340/06454a/white?text=Alquiler+de+Equipos'" />
                  <span class="pacha-service-badge">03 · Equipamiento</span>
                </div>
                <div class="pacha-service-body">
                  <h4 onclick="switchPachaServiceTab('equipos')" style="cursor:pointer;" title="Clic para editar servicio y cotizador">Alquiler & Venta de Equipos Calibrados</h4>
                  <p>Flota instrumental especializada con calibración vigente de IBMETRO para auditorías ambientales y mediciones laborales.</p>
                  <div class="pacha-tags-list">
                    <span class="pacha-tag">📜 Certificado IBMETRO</span>
                    <span class="pacha-tag">🎛️ Sonómetros Clase 2</span>
                    <span class="pacha-tag">⚠️ Detectores Multigás</span>
                    <span class="pacha-tag">🚚 Envíos a todo el país</span>
                  </div>
                  <div class="pacha-service-footer">
                    <span style="font-size:11.5px; font-weight:600; color:var(--ink-secondary);">División Técnica</span>
                    <div class="actions-buttons-cell">
                      <button type="button" class="btn-action-icon" title="Mover Arriba (Reordenar)" onclick="movePachaService(this, -1)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 15-6-6-6 6"/></svg>
                      </button>
                      <button type="button" class="btn-action-icon" title="Mover Abajo (Reordenar)" onclick="movePachaService(this, 1)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                      </button>
                      <button type="button" class="btn-action-icon" title="Editar Servicio & Cotizador" onclick="switchPachaServiceTab('equipos')">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                      </button>
                      <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar Servicio" onclick="deletePachaService(this)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                      </button>
                    </div>
                  </div>
                </div>
              </article>
            </div>
          </div>

          <!-- ========================================================
               SUB-VISTA 2: EDICIÓN MONITOREO AMBIENTAL & COTIZADOR
               /Pachalab/resources/views/servicios/ambiental.blade.php
               ======================================================== -->
          <div id="pacha-srv-view-ambiental" class="pacha-srv-view">
            <div class="page-editor-top-banner">
              <div class="page-editor-info">
                <h3>💧 Monitoreo Ambiental & Cotizador</h3>
                <p>Módulos técnicos (.01 Agua, .02 Gases, etc.) y tabla de cotización referencial en PDF</p>
              </div>
              <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="switchPachaServiceTab('catalogo')">
                  ← Volver a Servicios
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="openPachalabPreview()">
                  👁️ Ver Sitio Web
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="savePachaServiceFull('ambiental')">
                  💾 Guardar Cambios
                </button>
              </div>
            </div>

            <!-- SECCIÓN 2.1: HERO AMBIENTAL -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#168d08" stroke-width="2.5"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                  Encabezado de la Página Ambiental
                </h3>
                <span class="pacha-meta-badge badge-green">Portada del Servicio</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>Insignia / Kicker de Servicio</label>
                  <input type="text" id="ambHeroBadge" class="pacha-input" value="Gestión Ambiental & Cumplimiento Normativo" />
                </div>
                <div class="pacha-form-field">
                  <label>Fotografía de Portada de Servicio</label>
                  <div style="display:flex; gap:8px; align-items:center;">
                    <img id="thumbAmbHero" src="/images/monitoreo-ambiental.jpg" style="width:42px; height:42px; border-radius:8px; object-fit:cover;" alt="Ambiental" />
                    <input type="text" id="inputAmbHeroImg" class="pacha-input" value="/images/monitoreo-ambiental.jpg" readonly style="font-size:11.5px;" />
                    <button type="button" class="btn-pacha-cms btn-pacha-outline" style="white-space:nowrap; padding:6px 12px; font-size:12px;" onclick="openElementorImagePicker('inputAmbHeroImg', 'thumbAmbHero', 'thumbAmbHero')">
                      Cambiar
                    </button>
                  </div>
                </div>
                <div class="pacha-form-field span-2">
                  <label>Título H1 de la Página</label>
                  <input type="text" id="ambHeroTitle" class="pacha-input" value="Monitoreo Ambiental Especializado" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Párrafo Lead / Introducción Técnica</label>
                  <textarea id="ambHeroLead" class="pacha-textarea" rows="3">Realizamos mediciones precisas de calidad de aire, agua, ruido y gases de combustión, asegurando el estricto cumplimiento de normativas ambientales (Ley 1333, RMCH, RASIM) y estándares internacionales.</textarea>
                </div>
                <div class="pacha-form-field">
                  <label>Texto Botón Cotizador PDF</label>
                  <input type="text" id="ambHeroBtnCotiz" class="pacha-input" value="Cotización Referencial Online (PDF)" />
                </div>
                <div class="pacha-form-field">
                  <label>Enlace Cotizador Online</label>
                  <input type="text" id="ambHeroBtnLink" class="pacha-input" value="/cotiza-monitoreo-ambiental" />
                </div>
              </div>
            </article>

            <!-- SECCIÓN 2.2: MÓDULOS DE ENSAYOS AMBIENTALES (REPETIDOR DINÁMICO) -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header" style="flex-wrap:wrap; gap:10px;">
                <div>
                  <h3 style="margin:0; font-size:16px; font-weight:800; color:#06454a; display:flex; align-items:center; gap:8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#06454a" stroke-width="2.5"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 7h10M7 12h10M7 17h10"/></svg>
                    Módulos y Ensayos Técnicos Ambientales
                  </h3>
                  <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">
                    Configura cada bloque (.01 Calidad de Agua, .02 Gases, etc.). Puedes agregar todos los módulos que requiera tu laboratorio.
                  </p>
                </div>
                <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:7px 16px; font-size:12px;" onclick="addAmbModulo()">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                  Agregar Módulo / Ensayo
                </button>
              </div>

              <!-- CONTENEDOR DE TARJETAS DINÁMICAS -->
              <div id="amb-modulos-list" style="margin-top:16px;">
                <!-- RENDERIZADO DINÁMICAMENTE VÍA JS -->
              </div>
            </article>

                        <!-- SECCIÓN COTIZADOR REFERENCIAL ONLINE (PDF) COMPACTA -->
            <article class="pacha-editor-card" style="background: linear-gradient(135deg, #ffffff 0%, #f6fbfb 100%); border: 1.5px solid #d4ebed;">
              <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                <div style="display:flex; align-items:center; gap:14px;">
                  <div style="width:48px; height:48px; border-radius:14px; background:#eef6f7; display:flex; align-items:center; justify-content:center; color:#06454a; font-size:22px; flex-shrink:0;">
                    📑
                  </div>
                  <div>
                    <h3 style="margin:0; font-size:16px; font-weight:800; color:#06454a; display:flex; align-items:center; gap:8px;">
                      Cotizador Referencial Online (PDF)
                      <span class="pacha-meta-badge badge-green" id="badge-count-cotiz-amb">13 Parámetros</span>
                    </h3>
                    <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">
                      Configura parámetros analíticos, normativas y tarifas oficiales en Bolivianos (Bs) para el cotizador interactivo web y PDF.
                    </p>
                  </div>
                </div>
                <button type="button" class="btn-pacha-cms btn-pacha-cyan" style="padding:10px 20px; font-weight:700; font-size:13px;" onclick="openModalCotizadorRef('amb')">
                  ⚙️ Configurar Cotizador Referencial
                </button>
              </div>
            </article>

            <div style="margin-top:20px; display:flex; justify-content:flex-end;">
              <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:11px 26px;" onclick="savePachaServiceFull('ambiental')">
                💾 Guardar Cambios de Monitoreo Ambiental
              </button>
            </div>
          </div>
<!-- ========================================================
               SUB-VISTA 3: EDICIÓN MONITOREO OCUPACIONAL & COTIZADOR
               /Pachalab/resources/views/servicios/ocupacional.blade.php
               ======================================================== -->
          <div id="pacha-srv-view-ocupacional" class="pacha-srv-view">
            <div class="page-editor-top-banner">
              <div class="page-editor-info">
                <h3>⚡ Monitoreo Ocupacional & Seguridad SST</h3>
                <p>Módulos técnicos (.01 Agentes Físicos, .02 Ergonomía, etc.) y tabla de cotización referencial en PDF</p>
              </div>
              <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="switchPachaServiceTab('catalogo')">
                  ← Volver a Servicios
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="openPachalabPreview()">
                  👁️ Ver Sitio Web
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="savePachaServiceFull('ocupacional')">
                  💾 Guardar Cambios
                </button>
              </div>
            </div>

            <!-- SECCIÓN 3.1: HERO OCUPACIONAL -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#168d08" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                  Encabezado de la Página Ocupacional
                </h3>
                <span class="pacha-meta-badge badge-green">Portada del Servicio</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>Insignia / Kicker de Seguridad</label>
                  <input type="text" id="ocpHeroBadge" class="pacha-input" value="Seguridad y Salud en el Trabajo (SST) · MTEPS" />
                </div>
                <div class="pacha-form-field">
                  <label>Fotografía de Portada de Servicio</label>
                  <div style="display:flex; gap:8px; align-items:center;">
                    <img id="thumbOcpHero" src="/images/monitoreo-ocupacional.jpg" style="width:42px; height:42px; border-radius:8px; object-fit:cover;" alt="Ocupacional" />
                    <input type="text" id="inputOcpHeroImg" class="pacha-input" value="/images/monitoreo-ocupacional.jpg" readonly style="font-size:11.5px;" />
                    <button type="button" class="btn-pacha-cms btn-pacha-outline" style="white-space:nowrap; padding:6px 12px; font-size:12px;" onclick="openElementorImagePicker('inputOcpHeroImg', 'thumbOcpHero', 'thumbOcpHero')">
                      Cambiar
                    </button>
                  </div>
                </div>
                <div class="pacha-form-field span-2">
                  <label>Título H1 de la Página</label>
                  <input type="text" id="ocpHeroTitle" class="pacha-input" value="Monitoreo Ocupacional & Ergonomía" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Párrafo Lead / Introducción Técnica SST</label>
                  <textarea id="ocpHeroLead" class="pacha-textarea" rows="3">Evaluación técnica de agentes físicos, químicos, ergonómicos y psicosociales en puestos de trabajo para proteger la salud de tus colaboradores y cumplir la Ley General de Higiene y Seguridad Ocupacional y normas NTS del Ministerio de Trabajo.</textarea>
                </div>
                <div class="pacha-form-field">
                  <label>Texto Botón Cotizador Ocupacional</label>
                  <input type="text" id="ocpHeroBtnCotiz" class="pacha-input" value="Cotización Referencial Online (PDF)" />
                </div>
                <div class="pacha-form-field">
                  <label>Enlace Cotizador Online</label>
                  <input type="text" id="ocpHeroBtnLink" class="pacha-input" value="/cotiza-monitoreo-ocupacional" />
                </div>
              </div>
            </article>

            <!-- SECCIÓN 3.2: MÓDULOS OCUPACIONALES (REPETIDOR DINÁMICO) -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header" style="flex-wrap:wrap; gap:10px;">
                <div>
                  <h3 style="margin:0; font-size:16px; font-weight:800; color:#06454a; display:flex; align-items:center; gap:8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#06454a" stroke-width="2.5"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 7h10M7 12h10M7 17h10"/></svg>
                    Factores de Riesgo Laboral y Agentes Ocupacionales
                  </h3>
                  <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">
                    Configura cada bloque ocupacional (.01 Físicos, .02 Ergonomía, .03 Químicos, .04 Carga de Fuego). Puedes agregar todos los módulos que requieras.
                  </p>
                </div>
                <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:7px 16px; font-size:12px;" onclick="addOcpModulo()">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                  Agregar Módulo Ocupacional
                </button>
              </div>

              <!-- CONTENEDOR DE TARJETAS DINÁMICAS -->
              <div id="ocp-modulos-list" style="margin-top:16px;">
                <!-- RENDERIZADO DINÁMICAMENTE VÍA JS -->
              </div>
            </article>

                        <!-- SECCIÓN COTIZADOR REFERENCIAL ONLINE (PDF) COMPACTA -->
            <article class="pacha-editor-card" style="background: linear-gradient(135deg, #ffffff 0%, #f6fbfb 100%); border: 1.5px solid #d4ebed;">
              <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                <div style="display:flex; align-items:center; gap:14px;">
                  <div style="width:48px; height:48px; border-radius:14px; background:#eef6f7; display:flex; align-items:center; justify-content:center; color:#06454a; font-size:22px; flex-shrink:0;">
                    📑
                  </div>
                  <div>
                    <h3 style="margin:0; font-size:16px; font-weight:800; color:#06454a; display:flex; align-items:center; gap:8px;">
                      Cotizador Referencial Online (PDF)
                      <span class="pacha-meta-badge badge-green" id="badge-count-cotiz-ocp">16 Parámetros</span>
                    </h3>
                    <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">
                      Configura parámetros analíticos, normativas y tarifas oficiales en Bolivianos (Bs) para el cotizador interactivo web y PDF.
                    </p>
                  </div>
                </div>
                <button type="button" class="btn-pacha-cms btn-pacha-cyan" style="padding:10px 20px; font-weight:700; font-size:13px;" onclick="openModalCotizadorRef('ocp')">
                  ⚙️ Configurar Cotizador Referencial
                </button>
              </div>
            </article>

            <div style="margin-top:20px; display:flex; justify-content:flex-end;">
              <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:11px 26px;" onclick="savePachaServiceFull('ocupacional')">
                💾 Guardar Cambios de Monitoreo Ocupacional
              </button>
            </div>
          </div>
<!-- ========================================================
               SUB-VISTA 4: EDICIÓN ALQUILER DE EQUIPOS & COTIZADOR
               /Pachalab/resources/views/servicios/equipos.blade.php
               ======================================================== -->
          <div id="pacha-srv-view-equipos" class="pacha-srv-view">
            <div class="page-editor-top-banner">
              <div class="page-editor-info">
                <h3>🔬 Alquiler de Equipos & Cotizador Instrumental</h3>
                <p>Flota de instrumentos, beneficios metrológicos y cotizador referencial de tarifas diarias</p>
              </div>
              <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="switchPachaServiceTab('catalogo')">
                  ← Volver a Servicios
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="openPachalabPreview()">
                  👁️ Ver Sitio Web
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="savePachaServiceFull('equipos')">
                  💾 Guardar Cambios
                </button>
              </div>
            </div>

            <!-- SECCIÓN 4.1: HERO EQUIPOS -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header">
                <h3>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#168d08" stroke-width="2.5"><rect width="16" height="20" x="4" y="2" rx="2"/><line x1="12" x2="12.01" y1="18" y2="18"/></svg>
                  Encabezado de la Página de Alquiler de Equipos
                </h3>
                <span class="pacha-meta-badge badge-green">Portada del Servicio</span>
              </div>
              <div class="pacha-form-grid">
                <div class="pacha-form-field">
                  <label>Insignia / Kicker de Metrología</label>
                  <input type="text" id="eqHeroBadge" class="pacha-input" value="Equipos con Calibración Certificada IBMETRO" />
                </div>
                <div class="pacha-form-field">
                  <label>Fotografía de Portada de Equipos</label>
                  <div style="display:flex; gap:8px; align-items:center;">
                    <img id="thumbEqHero" src="/images/venta-equipos.jpg" style="width:42px; height:42px; border-radius:8px; object-fit:cover;" alt="Equipos" />
                    <input type="text" id="inputEqHeroImg" class="pacha-input" value="/images/venta-equipos.jpg" readonly style="font-size:11.5px;" />
                    <button type="button" class="btn-pacha-cms btn-pacha-outline" style="white-space:nowrap; padding:6px 12px; font-size:12px;" onclick="openElementorImagePicker('inputEqHeroImg', 'thumbEqHero', 'thumbEqHero')">
                      Cambiar
                    </button>
                  </div>
                </div>
                <div class="pacha-form-field span-2">
                  <label>Título H1 de la Página</label>
                  <input type="text" id="eqHeroTitle" class="pacha-input" value="Alquiler de Equipos Certificados" />
                </div>
                <div class="pacha-form-field span-2">
                  <label>Párrafo Lead / Propuesta Comercial</label>
                  <textarea id="eqHeroLead" class="pacha-textarea" rows="3">Amplía tus capacidades técnicas. Ponemos a tu disposición instrumentos de medición ambiental y ocupacional de marcas líderes a nivel mundial (Trotec, Extech, Temtop, PCE, Laserliner, Bosean), calibrados y listos para campo.</textarea>
                </div>
                <div class="pacha-form-field">
                  <label>Texto Botón Cotizador de Equipos</label>
                  <input type="text" id="eqHeroBtnCotiz" class="pacha-input" value="Cotizador Online de Alquiler (PDF)" />
                </div>
                <div class="pacha-form-field">
                  <label>Enlace Cotizador Online</label>
                  <input type="text" id="eqHeroBtnLink" class="pacha-input" value="/cotiza-venta-y-alquiler-de-equipos" />
                </div>
              </div>
            </article>

            <!-- SECCIÓN 4.2: BENEFICIOS Y GARANTÍAS METROLÓGICAS (REPETIDOR DINÁMICO) -->
            <article class="pacha-editor-card">
              <div class="pacha-editor-card-header" style="flex-wrap:wrap; gap:10px;">
                <div>
                  <h3 style="margin:0; font-size:16px; font-weight:800; color:#06454a; display:flex; align-items:center; gap:8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#06454a" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Garantía, Respaldo y Trazabilidad Metrológica
                  </h3>
                  <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">
                    Configura cada bloque de valor (.01 Calibración, .02 Inducción, .03 Despacho). Puedes agregar todas las condiciones que desees.
                  </p>
                </div>
                <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:7px 16px; font-size:12px;" onclick="addEqModulo()">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                  Agregar Beneficio / Condición
                </button>
              </div>

              <!-- CONTENEDOR DE TARJETAS DINÁMICAS -->
              <div id="eq-modulos-list" style="margin-top:16px;">
                <!-- RENDERIZADO DINÁMICAMENTE VÍA JS -->
              </div>
            </article>

            
            <!-- SECCIÓN 4.3: CATÁLOGO DE LA FLOTA INSTRUMENTAL -->
            <article class="pacha-editor-card">
<div class="card-header-line" style="flex-wrap:wrap; gap:12px;">
              <div>
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:18px; font-weight:800; color:var(--ink); margin:0;">
                  Catálogo de Equipos e Instrumentos de Medición
                </h3>
                <p style="font-size:12.5px; color:var(--ink-secondary); margin:4px 0 0;">
                  Administra las fichas técnicas, tarifas en Bolivianos y estado de calibración
                </p>
              </div>
              <div style="display:flex; gap:10px; align-items:center;">
                <input type="text" id="pachaSearchEquipos" class="pacha-input" placeholder="🔍 Buscar por código o nombre..." style="width:240px; padding:7px 12px; font-size:12px;" oninput="filterPachaEquipos(this.value)" />
                <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="openModalPachaEquipo()">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                  Agregar Equipo
                </button>
              </div>
            </div>

            <!-- FILTRO DE ESTADO DE EQUIPOS -->
            <div style="display:flex; gap:8px; margin-bottom:14px; flex-wrap:wrap;">
              <button type="button" class="btn-pacha-cms btn-pacha-cyan btn-equipo-filter active" onclick="filterPachaEquiposStatus('todos', this)" style="padding:5px 12px; font-size:11.5px;">Todos (<span id="countEquiposTotal">11</span>)</button>
              <button type="button" class="btn-pacha-cms btn-pacha-outline btn-equipo-filter" onclick="filterPachaEquiposStatus('disponible', this)" style="padding:5px 12px; font-size:11.5px;">🟢 Disponibles (9)</button>
              <button type="button" class="btn-pacha-cms btn-pacha-outline btn-equipo-filter" onclick="filterPachaEquiposStatus('calibracion', this)" style="padding:5px 12px; font-size:11.5px;">🟠 En Calibración (1)</button>
              <button type="button" class="btn-pacha-cms btn-pacha-outline btn-equipo-filter" onclick="filterPachaEquiposStatus('alquilado', this)" style="padding:5px 12px; font-size:11.5px;">🔵 Alquilados (1)</button>
            </div>

            <!-- TABLA DE EQUIPOS -->
            <div class="table-responsive-wrapper" style="overflow-x:auto;">
              <table class="table-styled-lux" id="tablePachaEquipos" style="min-width:850px;">
                <thead>
                  <tr>
                    <th style="width:50px;">#</th>
                    <th style="width:60px;">Foto</th>
                    <th>Código</th>
                    <th>Equipo & Marca</th>
                    <th>Parámetro de Medición</th>
                    <th>Tarifa / Día</th>
                    <th>Estado</th>
                    <th style="text-align:right;">Acciones</th>
                  </tr>
                </thead>
                <tbody id="tbodyPachaEquipos">
                  <!-- 01: ANEMOMETRO -->
                  <tr data-status="disponible">
                    <td><strong>01</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Anemometro-724x1024.jpg" alt="Anemómetro" onerror="this.src='https://placehold.co/80x80/06454a/white?text=ANE'" /></div></td>
                    <td><span class="equipo-code-tag">07-ANE-EXT</span></td>
                    <td><strong>Anemómetro Digital</strong><br><small style="color:var(--muted)">EXTECH AN100 / Laserliner AirflowTest</small></td>
                    <td>Flujo de aire, velocidad y temperatura</td>
                    <td><strong style="color:#168d08;">300.00 Bs</strong></td>
                    <td><span class="tag-badge tag-green">Disponible</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Anemómetro Digital', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <!-- 02: SONOMETRO -->
                  <tr data-status="disponible">
                    <td><strong>02</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Sonometro-724x1024.jpg" alt="Sonómetro" onerror="this.src='https://placehold.co/80x80/06454a/white?text=SON'" /></div></td>
                    <td><span class="equipo-code-tag">04-SON-TRO</span></td>
                    <td><strong>Sonómetro Integrador</strong><br><small style="color:var(--muted)">TROTEC SL400 / Laserliner SoundTest</small></td>
                    <td>Clase 2, dBA/dBC continuo, NTS 002/17</td>
                    <td><strong style="color:#168d08;">300.00 Bs</strong></td>
                    <td><span class="tag-badge tag-green">Disponible</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Sonómetro Integrador', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <!-- 03: CONTADOR DE PARTICULAS -->
                  <tr data-status="disponible">
                    <td><strong>03</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Contador-de-Particulas-724x1024.jpg" alt="Contador Partículas" onerror="this.src='https://placehold.co/80x80/06454a/white?text=PAR'" /></div></td>
                    <td><span class="equipo-code-tag">09-PAR-TEM</span></td>
                    <td><strong>Contador de Partículas</strong><br><small style="color:var(--muted)">TEMTOP LKC-1000 2ND</small></td>
                    <td>Detección láser de PM2.5, PM10 y partículas</td>
                    <td><strong style="color:#168d08;">300.00 Bs</strong></td>
                    <td><span class="tag-badge tag-green">Disponible</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Contador de Partículas', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <!-- 04: DETECTOR MULTIGASES -->
                  <tr data-status="disponible">
                    <td><strong>04</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Detector-de-Multigases-724x1024.jpg" alt="Detector Multigases" onerror="this.src='https://placehold.co/80x80/06454a/white?text=GAS'" /></div></td>
                    <td><span class="equipo-code-tag">11-GAS-BOS</span></td>
                    <td><strong>Detector Multigases (4 en 1)</strong><br><small style="color:var(--muted)">BOSEAN BH-45</small></td>
                    <td>Monitoreo continuo de LEL, O2, H2S y CO</td>
                    <td><strong style="color:#168d08;">400.00 Bs</strong></td>
                    <td><span class="tag-badge tag-green">Disponible</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Detector Multigases', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <!-- 05: LUXOMETRO -->
                  <tr data-status="disponible">
                    <td><strong>05</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Luxometro_-724x1024.jpg" alt="Luxómetro" onerror="this.src='https://placehold.co/80x80/06454a/white?text=LUX'" /></div></td>
                    <td><span class="equipo-code-tag">01-LUX-PCE</span></td>
                    <td><strong>Luxómetro de Precisión</strong><br><small style="color:var(--muted)">PCE-174 / Laserliner Lux Test</small></td>
                    <td>Sensor fotométrico para NTS 001/17</td>
                    <td><strong style="color:#168d08;">300.00 Bs</strong></td>
                    <td><span class="tag-badge tag-green">Disponible</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Luxómetro de Precisión', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <!-- 06: TERMOHIGROMETRO -->
                  <tr data-status="disponible">
                    <td><strong>06</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Termohigrometro--724x1024.jpg" alt="Termohigrómetro" onerror="this.src='https://placehold.co/80x80/06454a/white?text=TER'" /></div></td>
                    <td><span class="equipo-code-tag">08-TER-TRO</span></td>
                    <td><strong>Termohigrómetro Profesional</strong><br><small style="color:var(--muted)">TROTEC TC100</small></td>
                    <td>Temperatura ambiente, humedad % y rocío</td>
                    <td><strong style="color:#168d08;">400.00 Bs</strong></td>
                    <td><span class="tag-badge tag-green">Disponible</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Termohigrómetro', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <!-- 07: OPACÍMETRO -->
                  <tr data-status="calibracion">
                    <td><strong>07</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Opacimetro-724x1024.jpg" alt="Opacímetro" onerror="this.src='https://placehold.co/80x80/06454a/white?text=OPA'" /></div></td>
                    <td><span class="equipo-code-tag">13-DIS-ING</span></td>
                    <td><strong>Opacímetro para Diésel</strong><br><small style="color:var(--muted)">BRAIN BEE OPA-300</small></td>
                    <td>Módulo de humo y opacidad de gases NB 62004</td>
                    <td><strong style="color:#168d08;">550.00 Bs</strong></td>
                    <td><span class="tag-badge tag-orange">En Calibración</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Opacímetro para Diésel', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <!-- 08: MEDIDOR DE CO2 -->
                  <tr data-status="disponible">
                    <td><strong>08</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Medidor-portatil-de-gases-CO2-724x1024.jpg" alt="Medidor CO2" onerror="this.src='https://placehold.co/80x80/06454a/white?text=CO2'" /></div></td>
                    <td><span class="equipo-code-tag">12-CO2-CO2</span></td>
                    <td><strong>Medidor de CO2 / Calidad Aire</strong><br><small style="color:var(--muted)">CO2 METER Pro NDIR</small></td>
                    <td>Sensor infrarrojo no dispersivo para oficinas</td>
                    <td><strong style="color:#168d08;">350.00 Bs</strong></td>
                    <td><span class="tag-badge tag-green">Disponible</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Medidor de CO2', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <!-- 09: DISTANCIÓMETRO LÁSER -->
                  <tr data-status="disponible">
                    <td><strong>09</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Distanciometro-laser-724x1024.jpg" alt="Distanciómetro Láser" onerror="this.src='https://placehold.co/80x80/06454a/white?text=DIS'" /></div></td>
                    <td><span class="equipo-code-tag">14-DIS-ING</span></td>
                    <td><strong>Distanciómetro Láser 60M</strong><br><small style="color:var(--muted)">INGCO 60MT / DUKA LS-P</small></td>
                    <td>Cálculo de áreas, volúmenes y alturas SST</td>
                    <td><strong style="color:#168d08;">150.00 Bs</strong></td>
                    <td><span class="tag-badge tag-green">Disponible</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Distanciómetro Láser', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <!-- 10: TRÍPODE -->
                  <tr data-status="disponible">
                    <td><strong>10</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Tripode-para-instrumentos-724x1024.jpg" alt="Trípode" onerror="this.src='https://placehold.co/80x80/06454a/white?text=TRI'" /></div></td>
                    <td><span class="equipo-code-tag">17-TRI-TOL</span></td>
                    <td><strong>Trípode para Instrumentos</strong><br><small style="color:var(--muted)">TOLSEN Instrument Tripod</small></td>
                    <td>Soporte extensible con rosca estándar sonómetro</td>
                    <td><strong style="color:#168d08;">60.00 Bs</strong></td>
                    <td><span class="tag-badge tag-green">Disponible</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Trípode para Instrumentos', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <!-- 11: MONITOR MULTIFUNCIONAL -->
                  <tr data-status="alquilado">
                    <td><strong>11</strong></td>
                    <td><div class="equipo-thumb-box"><img src="/images/equipos/Monitor-multifuncional-y-de-Calidad-de-Aire-724x1024.jpg" alt="Monitor Multifuncional" onerror="this.src='https://placehold.co/80x80/06454a/white?text=MON'" /></div></td>
                    <td><span class="equipo-code-tag">10-MON-AIR</span></td>
                    <td><strong>Monitor de Calidad de Aire</strong><br><small style="color:var(--muted)">AIR-TEST PRO Multi-Air</small></td>
                    <td>Sensor CO2, TVOC, HCHO, PM2.5/PM10 continuo</td>
                    <td><strong style="color:#168d08;">450.00 Bs</strong></td>
                    <td><span class="tag-badge tag-blue">Alquilado</span></td>
                    <td style="text-align:right;">
                      <div class="actions-buttons-cell" style="justify-content:flex-end;">
                        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando Monitor de Calidad de Aire', 'info')">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        </button>
                        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- FOOTER PAGINACIÓN EQUIPOS -->
            <footer class="pagination-footer-row">
              <div class="pagination-info-text" id="equiposPaginationText">
                Mostrando 1 a 11 de 11 instrumentos registrados (Página 1 de 1)
              </div>
              <div class="pagination-controls-buttons" id="equiposPaginationButtons">
                <button type="button" class="btn-page-nav active">1</button>
              </div>
            </footer>
            </article>

                        <!-- SECCIÓN COTIZADOR REFERENCIAL ONLINE (PDF) COMPACTA -->
            <article class="pacha-editor-card" style="background: linear-gradient(135deg, #ffffff 0%, #f6fbfb 100%); border: 1.5px solid #d4ebed;">
              <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                <div style="display:flex; align-items:center; gap:14px;">
                  <div style="width:48px; height:48px; border-radius:14px; background:#eef6f7; display:flex; align-items:center; justify-content:center; color:#06454a; font-size:22px; flex-shrink:0;">
                    📑
                  </div>
                  <div>
                    <h3 style="margin:0; font-size:16px; font-weight:800; color:#06454a; display:flex; align-items:center; gap:8px;">
                      Cotizador Referencial Online (PDF)
                      <span class="pacha-meta-badge badge-green" id="badge-count-cotiz-eq">17 Equipos</span>
                    </h3>
                    <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">
                      Configura parámetros analíticos, normativas y tarifas oficiales en Bolivianos (Bs) para el cotizador interactivo web y PDF.
                    </p>
                  </div>
                </div>
                <button type="button" class="btn-pacha-cms btn-pacha-cyan" style="padding:10px 20px; font-weight:700; font-size:13px;" onclick="openModalCotizadorRef('eq')">
                  ⚙️ Configurar Cotizador Referencial
                </button>
              </div>
            </article>

            <div style="margin-top:20px; display:flex; justify-content:flex-end;">
              <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:11px 26px;" onclick="savePachaServiceFull('equipos')">
                💾 Guardar Cambios de Alquiler de Equipos
              </button>
            </div>
          </div>
        </section>

<!-- ========================================================
             SUB-PANEL 5: CONTROL DE FORMULARIOS & COTIZACIONES
             ======================================================== -->
        <section id="pacha-panel-formularios" class="pacha-cms-panel">
          <div class="card-ui-box">
            <div class="card-header-line" style="flex-wrap:wrap; gap:12px;">
              <div>
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:18px; font-weight:800; color:var(--ink); margin:0;">
                  Bandeja de Cotizaciones & Formularios Web
                </h3>
                <p style="font-size:12.5px; color:var(--ink-secondary); margin:4px 0 0;">
                  Recepción de prospectos desde /cotizar-ahora, /cotizar-ambiental, /cotizar-ocupacional y /cotizar-equipos
                </p>
              </div>
              <div style="display:flex; gap:10px;">
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="loadPachaCotizaciones(true)">
                  🔄 Actualizar
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="exportPachaCotizacionesCsv()">
                  📥 Exportar Excel/CSV
                </button>
              </div>
            </div>

            <!-- FILTRO DE ESTADO DE COTIZACIONES -->
            <div style="display:flex; gap:8px; margin-bottom:14px; flex-wrap:wrap;">
              <button type="button" id="cotizFilterAll" class="btn-pacha-cms btn-pacha-cyan btn-cotiz-filter active" onclick="filterPachaCotizaciones('todos', this)" style="padding:5px 12px; font-size:11.5px;">Todas (0)</button>
              <button type="button" id="cotizFilterPendiente" class="btn-pacha-cms btn-pacha-outline btn-cotiz-filter" onclick="filterPachaCotizaciones('pendiente', this)" style="padding:5px 12px; font-size:11.5px;">🟠 Pendientes (0)</button>
              <button type="button" id="cotizFilterRevision" class="btn-pacha-cms btn-pacha-outline btn-cotiz-filter" onclick="filterPachaCotizaciones('revision', this)" style="padding:5px 12px; font-size:11.5px;">🔵 En Revisión (0)</button>
              <button type="button" id="cotizFilterCotizado" class="btn-pacha-cms btn-pacha-outline btn-cotiz-filter" onclick="filterPachaCotizaciones('cotizado', this)" style="padding:5px 12px; font-size:11.5px;">🟢 Cotizadas (0)</button>
              <button type="button" id="cotizFilterCerrado" class="btn-pacha-cms btn-pacha-outline btn-cotiz-filter" onclick="filterPachaCotizaciones('cerrado', this)" style="padding:5px 12px; font-size:11.5px;">⚪ Cerradas (0)</button>
            </div>

            <!-- TABLA DE COTIZACIONES -->
            <div class="table-responsive-wrapper" style="overflow-x:auto;">
              <table class="table-styled-lux" id="tablePachaCotizaciones" style="min-width:920px;">
                <thead>
                  <tr>
                    <th style="width:50px;">#</th>
                    <th>Código</th>
                    <th>Fecha & Hora</th>
                    <th>Cliente / Razón Social</th>
                    <th>Contacto / Celular</th>
                    <th>Servicio Requerido</th>
                    <th>Presupuesto</th>
                    <th>Estado</th>
                    <th style="text-align:right;">Acciones</th>
                  </tr>
                </thead>
                <tbody id="tbodyPachaCotizaciones">
                  <tr>
                    <td colspan="9" style="text-align:center; padding:32px; color:var(--muted);">
                      Cargando cotizaciones registradas...
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- FOOTER PAGINACIÓN COTIZACIONES -->
            <footer class="pagination-footer-row">
              <div class="pagination-info-text" id="cotizPaginationText">
                Mostrando 0 de 0 cotizaciones registradas
              </div>
              <div class="pagination-controls-buttons" id="cotizPaginationButtons"></div>
            </footer>
          </div>
        </section>

        <!-- ========================================================
             SUB-PANEL 6: BIBLIOTECA DE MEDIOS
             ======================================================== -->
<!-- ========================================================
             SUB-PANEL 6: AJUSTES DE CORREO (SMTP) DE PACHALAB
             ======================================================== -->
        <section id="pacha-panel-correo" class="pacha-cms-panel">
          <div class="card-ui-box" style="border:1.5px solid var(--teal-border); background:linear-gradient(180deg, #ffffff 0%, #f6fbfb 100%); border-radius:20px; padding:26px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; border-bottom:1px solid #dceced; padding-bottom:16px; margin-bottom:22px;">
              <div style="display:flex; align-items:center; gap:14px;">
                <div style="width:46px; height:46px; border-radius:14px; background:linear-gradient(135deg, var(--navy) 0%, var(--teal) 100%); color:#fff; display:flex; align-items:center; justify-content:center; font-size:21px; box-shadow:0 4px 14px rgba(22,183,193,0.3);">
                  ✉️
                </div>
                <div>
                  <h4 style="margin:0; font-size:17px; font-weight:800; color:var(--navy-dark); font-family:var(--font-heading);">
                    Configuración de Correo Remitente (SMTP) & Despacho de Cotizaciones
                  </h4>
                  <p style="margin:4px 0 0; font-size:12.5px; color:var(--muted);">
                    Todas las cotizaciones referenciales y personalizadas de PachaLab se envían automáticamente desde esta cuenta oficial.
                  </p>
                </div>
              </div>
              <div style="display:flex; gap:10px;">
                <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="openTestMailModal()" style="font-size:12.5px; padding:9px 18px;">
                  ⚡ Enviar Correo de Prueba
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="saveMailSettingsForm()" style="font-size:12.5px; padding:9px 20px;">
                  💾 Guardar Configuración
                </button>
              </div>
            </div>

            <!-- FORMULARIO DE CAMPOS SMTP -->
            <form id="formPachaMailSettings" onsubmit="event.preventDefault(); saveMailSettingsForm();">
              <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:18px; margin-bottom:18px;">
                <div>
                  <label style="display:block; font-size:12px; font-weight:700; color:var(--ink-secondary); margin-bottom:6px;">
                    Correo Remitente Oficial (FROM):
                  </label>
                  <input type="email" id="smtp_mail_from" class="pacha-input" value="notificaciones@pachabol.com" required placeholder="notificaciones@pachabol.com" style="background:#ffffff;" />
                  <small style="font-size:11px; color:var(--muted);">Cuenta cPanel configurada en tu dominio.</small>
                </div>

                <div>
                  <label style="display:block; font-size:12px; font-weight:700; color:var(--ink-secondary); margin-bottom:6px;">
                    Nombre del Remitente:
                  </label>
                  <input type="text" id="smtp_mail_from_name" class="pacha-input" value="PachaLab - Cotizaciones" required placeholder="PachaLab - Cotizaciones" style="background:#ffffff;" />
                  <small style="font-size:11px; color:var(--muted);">Nombre que verá el cliente al recibir el correo.</small>
                </div>

                <div>
                  <label style="display:block; font-size:12px; font-weight:700; color:var(--ink-secondary); margin-bottom:6px;">
                    Correo Receptor de Respaldo Interno:
                  </label>
                  <input type="email" id="smtp_mail_notify" class="pacha-input" value="laboratorio@pachabol.com" placeholder="laboratorio@pachabol.com" style="background:#ffffff;" />
                  <small style="font-size:11px; color:var(--muted);">Recibe una copia con el mismo PDF adjunto de cada cotización.</small>
                </div>
              </div>

              <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:18px; margin-bottom:20px;">
                <div>
                  <label style="display:block; font-size:12px; font-weight:700; color:var(--ink-secondary); margin-bottom:6px;">
                    Servidor Saliente SMTP (Host):
                  </label>
                  <input type="text" id="smtp_mail_host" class="pacha-input" value="mail.pachabol.com" required placeholder="mail.pachabol.com" style="background:#ffffff;" />
                </div>

                <div>
                  <label style="display:block; font-size:12px; font-weight:700; color:var(--ink-secondary); margin-bottom:6px;">
                    Puerto SMTP:
                  </label>
                  <input type="number" id="smtp_mail_port" class="pacha-input" value="465" required placeholder="465" style="background:#ffffff;" />
                </div>

                <div>
                  <label style="display:block; font-size:12px; font-weight:700; color:var(--ink-secondary); margin-bottom:6px;">
                    Seguridad / Cifrado:
                  </label>
                  <select id="smtp_mail_encryption" class="pacha-input" style="background:#ffffff;">
                    <option value="ssl" selected>SSL (Recomendado para puerto 465)</option>
                    <option value="tls">TLS / STARTTLS (Puerto 587)</option>
                    <option value="none">Sin cifrado (Puerto 25)</option>
                  </select>
                </div>

                <div>
                  <label style="display:block; font-size:12px; font-weight:700; color:var(--ink-secondary); margin-bottom:6px;">
                    Usuario SMTP:
                  </label>
                  <input type="text" id="smtp_mail_username" class="pacha-input" value="notificaciones@pachabol.com" required placeholder="notificaciones@pachabol.com" style="background:#ffffff;" />
                </div>

                <div>
                  <label style="display:block; font-size:12px; font-weight:700; color:var(--ink-secondary); margin-bottom:6px;">
                    Contraseña de Correo:
                  </label>
                  <div style="position:relative; display:flex; align-items:center;">
                    <input type="password" id="smtp_mail_password" class="pacha-input" placeholder="Ingresa contraseña de cPanel" style="background:#ffffff; padding-right:42px; width:100%;" />
                    <button type="button" onclick="toggleSmtpPasswordVisibility(this)" title="Mostrar u ocultar contraseña" style="position:absolute; right:8px; top:50%; transform:translateY(-50%); background:transparent; border:none; cursor:pointer; color:var(--muted); width:30px; height:30px; border-radius:8px; display:flex; align-items:center; justify-content:center; transition:all 0.2s;">
                      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                  </div>
                </div>
              </div>

              <!-- SWITCHES DE AUTOMATIZACIÓN -->
              <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:14px; background:#ffffff; padding:16px 20px; border-radius:14px; border:1px solid #e1ebed;">
                <label style="display:inline-flex; align-items:center; gap:10px; cursor:pointer; font-size:13px; color:var(--ink);">
                  <input type="checkbox" id="smtp_attach_pdf" checked style="width:18px; height:18px; min-width:18px; margin:0; accent-color:var(--teal); cursor:pointer;" />
                  <span><strong>Adjuntar PDF oficial</strong> generado al correo del cliente</span>
                </label>
                <label style="display:inline-flex; align-items:center; gap:10px; cursor:pointer; font-size:13px; color:var(--ink);">
                  <input type="checkbox" id="smtp_notify_client" checked style="width:18px; height:18px; min-width:18px; margin:0; accent-color:var(--teal); cursor:pointer;" />
                  <span><strong>Enviar al cliente</strong> confirmación inmediata con adjunto</span>
                </label>
                <label style="display:inline-flex; align-items:center; gap:10px; cursor:pointer; font-size:13px; color:var(--ink);">
                  <input type="checkbox" id="smtp_notify_team" checked style="width:18px; height:18px; min-width:18px; margin:0; accent-color:var(--teal); cursor:pointer;" />
                  <span><strong>Copia de respaldo</strong> con el mismo adjunto a <strong>laboratorio@pachabol.com</strong></span>
                </label>
              </div>
            </form>
          </div>
        </section>

<!-- ========================================================
             SUB-PANEL 7: BIBLIOTECA DE MEDIOS
             ======================================================== -->
        <section id="pacha-panel-medios" class="pacha-cms-panel">
          <div class="card-ui-box">
            <div class="card-header-line" style="flex-wrap:wrap; gap:12px;">
              <div>
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:18px; font-weight:800; color:var(--ink); margin:0;">
                  Biblioteca de Medios & Recursos Visuales
                </h3>
                <p style="font-size:12.5px; color:var(--ink-secondary); margin:4px 0 0;">
                  Imágenes ubicadas en /Pachalab/public/images/
                </p>
              </div>
              <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="showPachaToast('Subida de archivos multimedia lista', 'info')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                + Subir Nueva Imagen
              </button>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:16px; margin-top:16px;">
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/hero.png" alt="Hero" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=hero.png'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">hero.png</strong>
                  <small style="color:var(--muted); font-size:11px;">En uso en Hero Portada</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/monitoreo-ambiental.jpg" alt="Ambiental" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=ambiental.jpg'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">monitoreo-ambiental.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">En uso en Servicio 01</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/monitoreo-ocupacional.jpg" alt="Ocupacional" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=ocupacional.jpg'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">monitoreo-ocupacional.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">En uso en Servicio 02</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/venta-equipos.jpg" alt="Equipos" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=venta-equipos.jpg'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">venta-equipos.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">En uso en Servicio 03</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Anemometro-724x1024.jpg" alt="Anemómetro" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=Anemometro'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Anemometro-724x1024.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">07-ANE-EXT</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Sonometro-724x1024.jpg" alt="Sonómetro" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=Sonometro'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Sonometro-724x1024.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">04-SON-TRO</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Contador-de-Particulas-724x1024.jpg" alt="Contador Partículas" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=Particulas'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Contador-de-Particulas.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">09-PAR-TEM</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Detector-de-Multigases-724x1024.jpg" alt="Detector Multigás" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=Multigas'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Detector-de-Multigases.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">11-GAS-BOS</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Luxometro_-724x1024.jpg" alt="Luxómetro" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=Luxometro'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Luxometro_-724x1024.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">01-LUX-PCE</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Termohigrometro--724x1024.jpg" alt="Termohigrómetro" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=Termohigrometro'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Termohigrometro.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">08-TER-TRO</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Opacimetro-724x1024.jpg" alt="Opacímetro" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=Opacimetro'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Opacimetro-724x1024.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">13-DIS-ING</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Medidor-portatil-de-gases-CO2-724x1024.jpg" alt="Medidor CO2" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=CO2'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Medidor-gases-CO2.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">12-CO2-CO2</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Distanciometro-laser-724x1024.jpg" alt="Distanciómetro Láser" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=Laser'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Distanciometro-laser.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">14-DIS-ING</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Tripode-para-instrumentos-724x1024.jpg" alt="Trípode" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=Tripode'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Tripode-instrumentos.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">17-TRI-TOL</small>
                </div>
              </div>
              <div style="border:1px solid #e1ebed; border-radius:14px; overflow:hidden; background:#fafdfd;">
                <div style="height:120px; background:#eef5f6; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                  <img src="/images/equipos/Monitor-multifuncional-y-de-Calidad-de-Aire-724x1024.jpg" alt="Monitor Multifuncional" style="max-height:100%; object-fit:contain;" onerror="this.src='https://placehold.co/200x120/06454a/white?text=Monitor+Air'" />
                </div>
                <div style="padding:10px 12px;">
                  <strong style="font-size:12px; color:var(--ink); display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Monitor-multifuncional.jpg</strong>
                  <small style="color:var(--muted); font-size:11px;">10-MON-AIR</small>
                </div>
              </div>
            </div>
          </div>
        </section>

      </div>
    </div>

    <!-- ========================================================
         VISTA 4: PACHACONGRESS (PÁGINA EN CREACIÓN)
         ======================================================== -->
    <div id="tabview-congress" class="system-view-tab">
      @include('dashboard.partials.module-construction', [
        'title' => 'Pachacongress — Página en Creación',
        'description' => 'La plataforma de gestión de congresos e inscripciones aún está en construcción. Por el momento solo puedes ingresar y operar en PachaLab CMS.'
      ])
    </div>

    <!-- ========================================================
         VISTA 5: RECURSOS PACHABOL CMS (PÁGINAS, CATEGORÍAS Y PRODUCTOS POR STEPS)
         ======================================================== -->
    <div id="tabview-recursos" class="system-view-tab">
      @include('dashboard.partials.recursos-cms')
    </div>
  </main>
</div>

<!-- ========================================================
     BURBUJA FLOTANTE INFERIOR DERECHA: CONMUTADOR DE SISTEMAS Y ACCESO
     (Posición fija en esquina inferior derecha - Estilo Luxury)
     ======================================================== -->
<aside class="floating-system-switcher-bubble" id="floatingSystemBubble" aria-label="Selector Rápido de Sistemas Pachabol">
  <div class="dropdown-system-container" id="dropdownContainer">
    <!-- Botón Circular Flotante (FAB) -->
    <button type="button" class="floating-fab-circle" id="dropdownTrigger" onclick="toggleCustomDropdown()" title="Cambiar Sistema Pachabol" aria-label="Cambiar Sistema Pachabol">
      <div class="floating-fab-icon" id="currentTriggerIcon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="4"/><circle cx="12" cy="12" r="3"/></svg>
      </div>
      <span class="floating-fab-status-dot" title="Sistema Conectado"></span>
      <span class="floating-fab-tooltip" id="currentTriggerTooltip">Dashboard General</span>
    </button>

    <!-- Menú flotante estilizado hacia arriba -->
    <div class="custom-dropdown-menu" id="customDropdownMenu">
      <div class="dropdown-menu-item active" data-sys="general" onclick="selectDropdownSystem('general')">
        <div class="dropdown-item-left">
          <span class="dropdown-item-ico">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="4"/><circle cx="12" cy="12" r="3"/></svg>
          </span>
          <div class="dropdown-item-text">
            <b>Dashboard General</b>
            <small>Resumen real PachaDash</small>
          </div>
        </div>
        <span class="dropdown-item-check">✓</span>
      </div>

      <div class="dropdown-menu-item" data-sys="pachalab" onclick="selectDropdownSystem('pachalab')">
        <div class="dropdown-item-left">
          <span class="dropdown-item-ico">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/><path d="M8.5 2h7"/><path d="M7 16h10"/></svg>
          </span>
          <div class="dropdown-item-text">
            <b>Pachalab (CMS)</b>
            <small style="color:#168d08; font-weight:700;">Operativo · Activo</small>
          </div>
        </div>
        <span class="dropdown-item-check">✓</span>
      </div>

      <div class="dropdown-menu-item" data-sys="landing" onclick="selectDropdownSystem('landing')">
        <div class="dropdown-item-left">
          <span class="dropdown-item-ico" style="color:var(--muted);">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
          </span>
          <div class="dropdown-item-text">
            <b>Landing Page</b>
            <small style="color:#d97706;">Página en creación</small>
          </div>
        </div>
        <span class="dropdown-item-check">✓</span>
      </div>

      <div class="dropdown-menu-item" data-sys="congress" onclick="selectDropdownSystem('congress')">
        <div class="dropdown-item-left">
          <span class="dropdown-item-ico" style="color:var(--muted);">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16"/><path d="M4 18h16"/><path d="m2 8 10-6 10 6"/><path d="M6 18V8"/><path d="M10 18V8"/><path d="M14 18V8"/><path d="M18 18V8"/></svg>
          </span>
          <div class="dropdown-item-text">
            <b>Pachacongress</b>
            <small style="color:#d97706;">Página en creación</small>
          </div>
        </div>
        <span class="dropdown-item-check">✓</span>
      </div>

      <div class="dropdown-menu-item" data-sys="recursos" onclick="selectDropdownSystem('recursos')">
        <div class="dropdown-item-left">
          <span class="dropdown-item-ico">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/></svg>
          </span>
          <div class="dropdown-item-text">
            <b>Recursos Pachabol (CMS)</b>
            <small style="color:#168d08; font-weight:700;">Operativo · Activo</small>
          </div>
        </div>
        <span class="dropdown-item-check">✓</span>
      </div>
    </div>
  </div>
</aside>

<!-- ========================================================
   SCRIPT SINCRONIZADO Y CONTROL DEL DROPDOWN PERSONALIZADO
   ======================================================== -->

<!-- ========================================================
     MODAL: CONFIGURACIÓN DEL COTIZADOR REFERENCIAL ONLINE (PDF)
     ======================================================== -->
<div id="modalPachaCotizadorRef" class="pacha-modal-backdrop" aria-hidden="true">
  <div class="pacha-modal-box" style="max-width:960px;">
    <div class="pacha-modal-header">
      <div>
        <h3 id="modalCotizTitle" style="margin:0; font-size:18px; font-weight:800; color:#06454a; display:flex; align-items:center; gap:8px;">
          📑 Editor del Cotizador Referencial (PDF)
        </h3>
        <p id="modalCotizDesc" style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">
          Administra las metodologías analíticas, unidades y tarifas oficiales en Bolivianos (Bs).
        </p>
      </div>
      <button type="button" class="pacha-modal-close" onclick="closeModalCotizadorRef()">✕</button>
    </div>

    <div class="pacha-modal-body" style="padding:18px 24px;">
      <!-- TOOLBAR DE BÚSQUEDA Y AGREGAR FILA -->
      <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:16px; flex-wrap:wrap;">
        <input type="text" id="inputSearchCotizItems" class="pacha-input" placeholder="🔍 Buscar parámetro o norma..." style="max-width:280px; padding:7px 12px; font-size:12px;" oninput="filterCotizModalItems(this.value)" />
        <button type="button" id="btnModalAddCotizRow" class="btn-pacha-cms btn-pacha-cyan" style="padding:7px 16px; font-size:12px;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
          Agregar Parámetro
        </button>
      </div>

      <!-- CONTENEDOR DE TABLAS (SE MUESTRA UNA SEGÚN EL SERVICIO ACTIVO) -->
      <div id="modal-cotiz-container-amb" class="modal-cotiz-pane">
        <div class="table-responsive-wrapper" style="overflow-x:auto; margin-top:14px;">
                <table class="table-styled-lux" id="table-cotiz-amb" style="min-width:780px;">
                  <thead>
                    <tr>
                      <th style="width:34%;">Parámetro / Ensayo</th>
                      <th style="width:32%;">Metodología / Norma Analítica</th>
                      <th style="width:12%; text-align:center;">Unidad</th>
                      <th style="width:14%; text-align:right;">P/U (Bs)</th>
                      <th style="width:8%; text-align:center;">Acción</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-cotiz-amb">
                    <!-- RENDERIZADO DINÁMICAMENTE VÍA JS -->
                  </tbody>
                </table>
              </div>
      </div>

      <div id="modal-cotiz-container-ocp" class="modal-cotiz-pane" style="display:none;">
        <div class="table-responsive-wrapper" style="overflow-x:auto; margin-top:14px;">
                <table class="table-styled-lux" id="table-cotiz-ocp" style="min-width:780px;">
                  <thead>
                    <tr>
                      <th style="width:34%;">Parámetro / Agente</th>
                      <th style="width:32%;">Metodología / Norma SST</th>
                      <th style="width:12%; text-align:center;">Unidad</th>
                      <th style="width:14%; text-align:right;">P/U (Bs)</th>
                      <th style="width:8%; text-align:center;">Acción</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-cotiz-ocp">
                    <!-- RENDERIZADO DINÁMICAMENTE VÍA JS -->
                  </tbody>
                </table>
              </div>
      </div>

      <div id="modal-cotiz-container-eq" class="modal-cotiz-pane" style="display:none;">
        <div class="table-responsive-wrapper" style="overflow-x:auto; margin-top:14px;">
                <table class="table-styled-lux" id="table-cotiz-eq" style="min-width:780px;">
                  <thead>
                    <tr>
                      <th style="width:30%;">Equipo / Modelo</th>
                      <th style="width:30%;">Características / Marca</th>
                      <th style="width:14%; text-align:center;">Código</th>
                      <th style="width:16%; text-align:right;">Tarifa / Día (Bs)</th>
                      <th style="width:10%; text-align:center;">Acción</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-cotiz-eq">
                    <!-- RENDERIZADO DINÁMICAMENTE VÍA JS -->
                  </tbody>
                </table>
              </div>
      </div>
    </div>

    <div class="pacha-modal-footer" style="display:flex; justify-content:space-between; align-items:center;">
      <span class="pacha-meta-badge badge-green" id="modalCotizCountBadge">13 Parámetros</span>
      <div style="display:flex; gap:10px;">
        <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="closeModalCotizadorRef()">Cerrar</button>
        <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="saveCotizadorFromModal()">💾 Guardar y Aplicar Cambios</button>
      </div>
    </div>
  </div>
</div>
<!-- ========================================================
     MODALES Y TOAST PARA PACHALAB CMS
     ======================================================== -->
<!-- 1. MODAL NUEVO EQUIPO -->
<div id="modalPachaEquipo" class="pacha-modal-backdrop" aria-hidden="true">
  <div class="pacha-modal-box">
    <div class="pacha-modal-header">
      <h3 id="modalEquipoTitle">📦 Agregar Equipo al Catálogo</h3>
      <button type="button" class="pacha-modal-close" onclick="closeModalPachaEquipo()">✕</button>
    </div>
    <form id="formPachaEquipo" onsubmit="savePachaEquipo(event)">
      <div class="pacha-modal-body">
        <div class="pacha-form-grid">
          <div class="pacha-form-field">
            <label>Código de Inventario <small>(ej. 12-VIB-PCE)</small></label>
            <input type="text" id="eqCodigo" class="pacha-input" placeholder="12-VIB-PCE" required />
          </div>
          <div class="pacha-form-field">
            <label>Estado del Instrumento</label>
            <select id="eqEstado" class="pacha-select">
              <option value="disponible">🟢 Disponible para alquiler</option>
              <option value="calibracion">🟠 En Calibración Metrológica</option>
              <option value="alquilado">🔵 Alquilado en Campo</option>
            </select>
          </div>
          <div class="pacha-form-field span-2">
            <label>Nombre del Equipo</label>
            <input type="text" id="eqNombre" class="pacha-input" placeholder="ej. Acelerómetro y Vibrómetro Digital" required />
          </div>
          <div class="pacha-form-field">
            <label>Marca & Modelo</label>
            <input type="text" id="eqMarca" class="pacha-input" placeholder="ej. PCE Instruments PCE-VM 20" required />
          </div>
          <div class="pacha-form-field">
            <label>Tarifa Diaria (Bs)</label>
            <input type="number" id="eqTarifa" class="pacha-input" placeholder="350.00" step="10" required />
          </div>
          <div class="pacha-form-field span-2">
            <label>Parámetros y Alcance Técnico</label>
            <input type="text" id="eqParametros" class="pacha-input" placeholder="ej. Medición de aceleración, velocidad y desplazamiento de vibraciones" required />
          </div>
          <div class="pacha-form-field span-2">
            <label>URL de Imagen o Selector</label>
            <input type="text" id="eqFoto" class="pacha-input" value="images/equipos/Anemometro-724x1024.jpg" />
          </div>
        </div>
      </div>
      <div class="pacha-modal-footer">
        <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="closeModalPachaEquipo()">Cancelar</button>
        <button type="submit" class="btn-pacha-cms btn-pacha-primary">Guardar en Catálogo</button>
      </div>
    </form>
  </div>
</div>

<!-- 2. MODAL NUEVO SERVICIO -->
<div id="modalPachaServicio" class="pacha-modal-backdrop" aria-hidden="true">
  <div class="pacha-modal-box">
    <div class="pacha-modal-header">
      <h3>🛠 Agregar Nuevo Servicio a PachaLab</h3>
      <button type="button" class="pacha-modal-close" onclick="closeModalPachaServicio()">✕</button>
    </div>
    <form id="formPachaServicio" onsubmit="savePachaServicio(event)">
      <div class="pacha-modal-body">
        <div class="pacha-form-grid">
          <div class="pacha-form-field span-2">
            <label>Nombre del Servicio</label>
            <input type="text" id="srvNombre" class="pacha-input" placeholder="ej. Monitoreo de Emisiones en Chimeneas" required />
          </div>
          <div class="pacha-form-field">
            <label>Categoría</label>
            <select id="srvCategoria" class="pacha-select">
              <option value="Ambiental">Gestión Ambiental</option>
              <option value="Ocupacional">Seguridad & Salud Ocupacional (SST)</option>
              <option value="Equipamiento">Alquiler & Metrología</option>
            </select>
          </div>
          <div class="pacha-form-field">
            <label>Etiquetas (separadas por comas)</label>
            <input type="text" id="srvTags" class="pacha-input" placeholder="Fuentes Fijas, Isocinético, Gases" required />
          </div>
          <div class="pacha-form-field span-2">
            <label>Descripción Corta para la Web</label>
            <textarea id="srvDesc" class="pacha-textarea" rows="3" placeholder="Medición de contaminantes en fuentes fijas conforme a la normativa..." required></textarea>
          </div>
        </div>
      </div>
      <div class="pacha-modal-footer">
        <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="closeModalPachaServicio()">Cancelar</button>
        <button type="submit" class="btn-pacha-cms btn-pacha-primary">Publicar Servicio</button>
      </div>
    </form>
  </div>
</div>

<!-- 3. MODAL DETALLE DE COTIZACIÓN -->
<div id="modalPachaCotizacion" class="pacha-modal-backdrop" aria-hidden="true">
  <div class="pacha-modal-box" style="max-width:680px;">
    <div class="pacha-modal-header">
      <h3>📋 Detalle de Solicitud de Cotización</h3>
      <button type="button" class="pacha-modal-close" onclick="closeModalPachaCotizacion()">✕</button>
    </div>
    <div class="pacha-modal-body" id="cotizModalContent">
      <!-- Inyectado dinámicamente -->
    </div>
    <div class="pacha-modal-footer">
      <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="closeModalPachaCotizacion()">Cerrar</button>
      <a id="btnCotizWhatsApp" href="#" target="_blank" class="btn-pacha-cms btn-pacha-primary" style="text-decoration:none;">
        💬 Responder vía WhatsApp
      </a>
    </div>
  </div>
</div>

<!-- 4. MODAL VISTA PREVIA WEB PACHALAB -->
<div id="modalPachaWebPreview" class="pacha-modal-backdrop" aria-hidden="true">
  <div class="pacha-modal-box" style="max-width:960px; height:85vh;">
    <div class="pacha-modal-header">
      <div style="display:flex; align-items:center; gap:10px;">
        <h3>🌐 Vista Previa en Vivo: PachaLab Web</h3>
        <span class="pacha-meta-badge badge-green">/Pachalab</span>
      </div>
      <div style="display:flex; gap:8px;">
        <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:4px 10px; font-size:11px;" onclick="setPreviewDevice('desktop')">💻 Escritorio</button>
        <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:4px 10px; font-size:11px;" onclick="setPreviewDevice('mobile')">📱 Móvil</button>
        <button type="button" class="pacha-modal-close" onclick="closePachalabPreview()">✕</button>
      </div>
    </div>
    <div class="pacha-modal-body" style="padding:0; flex:1; background:#f4fafa; display:flex; justify-content:center; align-items:center; overflow:hidden;">
      <div id="previewFrameContainer" style="width:100%; height:100%; transition:all 0.3s ease; background:#ffffff; overflow-y:auto; padding:24px;">
        <div style="background:#06454a; color:#ffffff; padding:32px 24px; border-radius:18px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
          <div style="max-width:540px;">
            <span style="background:rgba(32, 212, 224, 0.2); color:#20d4e0; font-size:11px; font-weight:700; padding:4px 10px; border-radius:99px;" id="prevHeroEyebrow">🌱 Bienvenidos a PachaLab</span>
            <h1 style="font-size:26px; font-weight:800; margin:10px 0; line-height:1.2;" id="prevHeroTitle">Especialistas en Monitoreo Ambiental y Ocupacional</h1>
            <p style="font-size:13px; color:#cbe7e8; margin-bottom:16px;" id="prevHeroDesc">La seguridad de tus proyectos comienza con datos confiables. Confía en PachaLab para obtener resultados precisos y confiables, asegurando el cumplimiento normativo.</p>
            <button type="button" class="btn-pacha-cms btn-pacha-primary" style="font-size:12px;">Cotizar ahora →</button>
          </div>
          <div style="width:160px; height:160px; background:rgba(255,255,255,0.06); border-radius:16px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(255,255,255,0.15);">
            <span style="font-size:42px;">🔬</span>
          </div>
        </div>
        <div style="border:1px solid #e1ebed; border-radius:16px; padding:20px; background:#fafdfd;">
          <h4 style="font-size:15px; font-weight:800; color:#06454a; margin:0 0 8px;">¿Quiénes somos? — PACHABOL SRL</h4>
          <p style="font-size:12.5px; color:#555; line-height:1.5;" id="prevAboutDesc">PachaLab es parte de la consultora internacional PACHABOL SRL con los más altos estándares de calidad exigidos por nuestros clientes.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 4.5. MODAL SELECTOR DE IMÁGENES ELEMENTOR -->
<div id="modalElementorImagePicker" class="pacha-modal-backdrop" aria-hidden="true">
  <div class="pacha-modal-box" style="max-width:780px; max-height:85vh;">
    <div class="pacha-modal-header">
      <div style="display:flex; align-items:center; gap:10px;">
        <h3>🖼️ Seleccionar Fotografía de la Biblioteca</h3>
        <span class="pacha-meta-badge badge-green">/Pachalab/public/images</span>
      </div>
      <button type="button" class="pacha-modal-close" onclick="closeElementorImagePicker()">✕</button>
    </div>
    <div class="pacha-modal-body" style="padding:18px 24px;">
      <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:16px;">
        <input type="text" id="inputFilterPickerImages" class="pacha-input" placeholder="🔍 Buscar fotografía por nombre..." oninput="filterImagePickerModal(this.value)" style="flex:1;" />
        <span style="font-size:12px; color:var(--ink-secondary); white-space:nowrap;">Clic sobre una foto para seleccionarla</span>
      </div>
      <div id="gridPickerImages" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(140px, 1fr)); gap:12px; max-height:480px; overflow-y:auto; padding-right:4px;">
        <!-- IMÁGENES PRINCIPALES DE PACHALAB -->
        <div class="picker-img-item" data-name="hero.png portada" onclick="selectElementorImage('/images/hero.png')">
          <div class="picker-img-preview"><img src="/images/hero.png" alt="hero.png"></div>
          <span class="picker-img-title">hero.png (Portada)</span>
        </div>
        <div class="picker-img-item" data-name="monitoreo-ambiental.jpg ambiental" onclick="selectElementorImage('/images/monitoreo-ambiental.jpg')">
          <div class="picker-img-preview"><img src="/images/monitoreo-ambiental.jpg" alt="monitoreo-ambiental.jpg"></div>
          <span class="picker-img-title">monitoreo-ambiental.jpg</span>
        </div>
        <div class="picker-img-item" data-name="monitoreo-ocupacional.jpg ocupacional sst" onclick="selectElementorImage('/images/monitoreo-ocupacional.jpg')">
          <div class="picker-img-preview"><img src="/images/monitoreo-ocupacional.jpg" alt="monitoreo-ocupacional.jpg"></div>
          <span class="picker-img-title">monitoreo-ocupacional.jpg</span>
        </div>
        <div class="picker-img-item" data-name="venta-equipos.jpg equipos alquiler" onclick="selectElementorImage('/images/venta-equipos.jpg')">
          <div class="picker-img-preview"><img src="/images/venta-equipos.jpg" alt="venta-equipos.jpg"></div>
          <span class="picker-img-title">venta-equipos.jpg</span>
        </div>
        <div class="picker-img-item" data-name="Logo-PachaLab-HB.png logo" onclick="selectElementorImage('/images/Logo-PachaLab-HB.png')">
          <div class="picker-img-preview" style="background:#06454a;"><img src="/images/Logo-PachaLab-HB.png" alt="Logo-PachaLab-HB.png" style="object-fit:contain;"></div>
          <span class="picker-img-title">Logo PachaLab</span>
        </div>
        <div class="picker-img-item" data-name="Cotizacion-fondo-bn.png cotizacion" onclick="selectElementorImage('/images/Cotizacion-fondo-bn.png')">
          <div class="picker-img-preview"><img src="/images/Cotizacion-fondo-bn.png" alt="Cotizacion-fondo-bn.png"></div>
          <span class="picker-img-title">Cotizacion-fondo.png</span>
        </div>
        <div class="picker-img-item" data-name="Cotizacion-vae-bn.jpg cotizacion" onclick="selectElementorImage('/images/Cotizacion-vae-bn.jpg')">
          <div class="picker-img-preview"><img src="/images/Cotizacion-vae-bn.jpg" alt="Cotizacion-vae-bn.jpg"></div>
          <span class="picker-img-title">Cotizacion-vae.jpg</span>
        </div>

        <!-- INSTRUMENTOS Y EQUIPOS -->
        <div class="picker-img-item" data-name="Anemometro-724x1024.jpg anemometro viento" onclick="selectElementorImage('/images/equipos/Anemometro-724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Anemometro-724x1024.jpg" alt="Anemómetro"></div>
          <span class="picker-img-title">Anemómetro Digital</span>
        </div>
        <div class="picker-img-item" data-name="Sonometro-724x1024.jpg sonometro ruido" onclick="selectElementorImage('/images/equipos/Sonometro-724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Sonometro-724x1024.jpg" alt="Sonómetro"></div>
          <span class="picker-img-title">Sonómetro Integrador</span>
        </div>
        <div class="picker-img-item" data-name="Contador-de-Particulas-724x1024.jpg particulas polvo pm10" onclick="selectElementorImage('/images/equipos/Contador-de-Particulas-724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Contador-de-Particulas-724x1024.jpg" alt="Contador Partículas"></div>
          <span class="picker-img-title">Contador Partículas</span>
        </div>
        <div class="picker-img-item" data-name="Detector-de-Multigases-724x1024.jpg multigases gases lel" onclick="selectElementorImage('/images/equipos/Detector-de-Multigases-724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Detector-de-Multigases-724x1024.jpg" alt="Detector Multigases"></div>
          <span class="picker-img-title">Detector Multigases</span>
        </div>
        <div class="picker-img-item" data-name="Luxometro_-724x1024.jpg luxometro iluminacion luz" onclick="selectElementorImage('/images/equipos/Luxometro_-724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Luxometro_-724x1024.jpg" alt="Luxómetro"></div>
          <span class="picker-img-title">Luxómetro Precisión</span>
        </div>
        <div class="picker-img-item" data-name="Termohigrometro--724x1024.jpg termohigrometro temperatura humedad" onclick="selectElementorImage('/images/equipos/Termohigrometro--724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Termohigrometro--724x1024.jpg" alt="Termohigrómetro"></div>
          <span class="picker-img-title">Termohigrómetro</span>
        </div>
        <div class="picker-img-item" data-name="Opacimetro-724x1024.jpg opacimetro humo diesel" onclick="selectElementorImage('/images/equipos/Opacimetro-724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Opacimetro-724x1024.jpg" alt="Opacímetro"></div>
          <span class="picker-img-title">Opacímetro Diésel</span>
        </div>
        <div class="picker-img-item" data-name="Medidor-portatil-de-gases-CO2-724x1024.jpg co2 gases" onclick="selectElementorImage('/images/equipos/Medidor-portatil-de-gases-CO2-724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Medidor-portatil-de-gases-CO2-724x1024.jpg" alt="Medidor CO2"></div>
          <span class="picker-img-title">Medidor CO2</span>
        </div>
        <div class="picker-img-item" data-name="Distanciometro-laser-724x1024.jpg distanciometro laser metro" onclick="selectElementorImage('/images/equipos/Distanciometro-laser-724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Distanciometro-laser-724x1024.jpg" alt="Distanciómetro Láser"></div>
          <span class="picker-img-title">Distanciómetro Láser</span>
        </div>
        <div class="picker-img-item" data-name="Tripode-para-instrumentos-724x1024.jpg tripode soporte" onclick="selectElementorImage('/images/equipos/Tripode-para-instrumentos-724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Tripode-para-instrumentos-724x1024.jpg" alt="Trípode"></div>
          <span class="picker-img-title">Trípode Soporte</span>
        </div>
        <div class="picker-img-item" data-name="Monitor-multifuncional-y-de-Calidad-de-Aire-724x1024.jpg monitor aire calidadaire" onclick="selectElementorImage('/images/equipos/Monitor-multifuncional-y-de-Calidad-de-Aire-724x1024.jpg')">
          <div class="picker-img-preview"><img src="/images/equipos/Monitor-multifuncional-y-de-Calidad-de-Aire-724x1024.jpg" alt="Monitor Calidad Aire"></div>
          <span class="picker-img-title">Monitor Calidad Aire</span>
        </div>
      </div>
    </div>
    <div class="pacha-modal-footer">
      <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="closeElementorImagePicker()">Cerrar</button>
    </div>
  </div>
</div>

@include('dashboard.partials.recursos-modals')

<!-- 5. TOAST NOTIFICACIÓN FLOTANTE -->
<div id="pachaToast" class="pacha-toast" aria-live="polite">
  <span id="toastIcon">✓</span>
  <span id="toastMessage">Operación realizada con éxito</span>
</div>

<!-- Chart.js, SweetAlert2 & JavaScript Modular del Dashboard y CMS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/pacha-swal.js') }}?v={{ filemtime(public_path('js/pacha-swal.js')) }}"></script>
<script src="{{ asset('js/dashboard.js') }}?v={{ filemtime(public_path('js/dashboard.js')) }}"></script>
<script src="{{ asset('js/recursos-cms.js') }}?v={{ filemtime(public_path('js/recursos-cms.js')) }}"></script>
</body>
</html>
