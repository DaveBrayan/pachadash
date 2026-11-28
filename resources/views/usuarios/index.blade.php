<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>PachaDash — Gestión de Usuarios y Accesos</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&family=Manrope:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

<!-- CSS Modular y Compartido -->
<link rel="stylesheet" href="{{ asset('css/pachadash-core.css') }}">
<link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">
</head>
<body>
<div class="pachadash-layout">

  <!-- ========================================================
       SIDEBAR LATERAL FLOTANTE EN CÁPSULA
       ======================================================== -->
  <div class="sidebar-outer">
    <aside class="sidebar-capsule">
      <a href="{{ route('dashboard') }}?sys=general" class="brand-gem" title="Volver al Dashboard">⌁</a>

      <a href="{{ route('dashboard') }}?sys=general" class="nav-item-pill" title="Dashboard General">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="4"/><circle cx="12" cy="12" r="3"/></svg>
        <span class="item-tooltip">Dashboard Principal</span>
      </a>

      <!-- PARTE INFERIOR: USUARIOS (ACTIVO), AJUSTES, PERFIL -->
      <div class="sidebar-bottom-stack">
        <a href="{{ route('usuarios') }}" class="nav-item-pill active" title="Gestión de Usuarios">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span class="item-tooltip">Gestión de Usuarios</span>
        </a>
        <a href="{{ route('ajustes') }}" class="nav-item-pill" title="Ajustes del Sistema">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
          <span class="item-tooltip">Ajustes Generales</span>
        </a>
        <a href="{{ route('perfil') }}" class="nav-item-pill" title="Mi Perfil">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
          <span class="item-tooltip">Mi Perfil</span>
        </a>
      </div>
    </aside>
  </div>

  <!-- ========================================================
       ÁREA PRINCIPAL DE GESTIÓN DE USUARIOS (FULL-WIDTH)
       ======================================================== -->
  <main class="main-content-scroll">
    <!-- ENCABEZADO -->
    <header class="view-header-strip">
      <div class="header-titles">
        <h1>Gestión de Usuarios y Accesos</h1>
        <p>Base de datos MySQL pachadash: roles, credenciales, verificación en dos pasos (2FA) y reseteos</p>
      </div>

      <div class="header-actions">
        <button class="btn-primary-add" onclick="openNewUserModal()">
          <span>＋</span> Nuevo Usuario
        </button>
        <a href="{{ route('logout') }}" class="btn-primary-add" style="background:#fff;color:var(--navy);border:1px solid #c9dede;text-decoration:none;" title="Cerrar Sesión">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg> Salir
        </a>
      </div>
    </header>

    <!-- 4 CARDS DE MÉTRICAS RÁPIDAS -->
    <section class="user-metrics-quad">
      <article class="metric-box-card">
        <div class="metric-ico-circle ico-teal-bg">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="metric-text-group">
          <small>Total Usuarios</small>
          <b id="totalUsersCounter">0</b>
        </div>
      </article>

      <article class="metric-box-card">
        <div class="metric-ico-circle ico-blue-bg">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="metric-text-group">
          <small>Administradores</small>
          <b id="adminUsersCounter">0</b>
        </div>
      </article>

      <article class="metric-box-card">
        <div class="metric-ico-circle ico-green-bg">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/><path d="M8.5 2h7"/><path d="M7 16h10"/></svg>
        </div>
        <div class="metric-text-group">
          <small>Investigadores I+D</small>
          <b id="investUsersCounter">0</b>
        </div>
      </article>

      <article class="metric-box-card">
        <div class="metric-ico-circle ico-orange-bg">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </div>
        <div class="metric-text-group">
          <small>Con 2FA Activo</small>
          <b id="twoFaUsersCounter">0</b>
        </div>
      </article>
    </section>

    <!-- TOOLBAR DE BÚSQUEDA Y FILTRADO EN TIEMPO REAL -->
    <section class="filter-toolbar-box">
      <div class="search-input-group">
        <span>🔍</span>
        <input type="text" id="userLiveSearch" placeholder="Buscar por nombre, apellidos, cargo, correo o teléfono..." oninput="handleSearchFilter()" />
      </div>

      <div class="filters-select-group">
        <select id="roleFilterSelect" class="select-filter-pill" onchange="handleSearchFilter()">
          <option value="">Todos los Roles</option>
          <option value="Admin">Super Administrador</option>
          <option value="Investigador">Investigador Pachalab</option>
          <option value="Congreso">Coordinador Congreso</option>
          <option value="Marketing">Lead Marketing</option>
          <option value="Recursos">Gestor de Recursos</option>
        </select>

        <select id="twoFaFilterSelect" class="select-filter-pill" onchange="handleSearchFilter()">
          <option value="">Seguridad 2FA</option>
          <option value="1">2FA Activado</option>
          <option value="0">2FA Desactivado</option>
        </select>

        <span class="results-counter-tag" id="resultsCountLabel">Cargando usuarios...</span>
      </div>
    </section>

    <!-- TABLA DE USUARIOS Y ROLES CON # COMO PRIMERA COLUMNA Y SCROLL RESPONSIVO -->
    <section class="users-table-container">
      <div class="table-responsive-wrapper">
        <table class="table-users-view">
          <thead>
            <tr>
              <th style="width: 48px; text-align: center;">#</th>
              <th>Usuario & Cargo</th>
              <th>Teléfono</th>
              <th>Rol Principal</th>
              <th>Sistemas Autorizados</th>
              <th>2FA (Doble Factor)</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody id="usersTableBody">
            <!-- Renderizado dinámico desde MySQL -->
          </tbody>
        </table>
      </div>

      <!-- PAGINACIÓN -->
      <footer class="pagination-footer-row">
        <div class="pagination-info-text" id="paginationRangeText">
          Cargando registros...
        </div>

        <div class="pagination-controls-buttons" id="paginationButtons">
          <!-- Botones dinámicos -->
        </div>
      </footer>
    </section>
  </main>
</div>

<!-- ========================================================
     MODAL: NUEVO USUARIO (CON CAMPOS SOLICITADOS)
     ======================================================== -->
<div class="modal-overlay" id="newUserModal">
  <div class="modal-dialog-box">
    <div class="modal-head-line">
      <h3>Crear Nuevo Usuario</h3>
      <button class="modal-close-btn" onclick="closeModal('newUserModal')">✕</button>
    </div>

    <form onsubmit="createNewUser(event)" class="modal-form-grid">
      <div class="modal-two-fields">
        <div class="form-field-unit">
          <label>Nombres</label>
          <input type="text" id="newNombres" placeholder="Ej. Mauricio" required />
        </div>
        <div class="form-field-unit">
          <label>Apellidos</label>
          <input type="text" id="newApellidos" placeholder="Ej. Rodríguez" required />
        </div>
      </div>

      <div class="modal-two-fields">
        <div class="form-field-unit">
          <label>Cargo / Puesto</label>
          <input type="text" id="newCargo" placeholder="Ej. Investigador Senior" required />
        </div>
        <div class="form-field-unit">
          <label>Teléfono</label>
          <input type="text" id="newTelefono" placeholder="Ej. +591 71234567" />
        </div>
      </div>

      <div class="form-field-unit">
        <label>Correo Electrónico</label>
        <input type="email" id="newEmail" placeholder="usuario@pachabol.bo" required />
      </div>

      <div class="modal-two-fields">
        <div class="form-field-unit">
          <label>Rol Asignado</label>
          <select id="newRol">
            <option value="Investigador">Investigador Pachalab</option>
            <option value="Congreso">Coordinador Pachacongress</option>
            <option value="Marketing">Lead Marketing Web</option>
            <option value="Recursos">Gestor de Recursos</option>
            <option value="Admin">Super Administrador</option>
          </select>
        </div>
        <div class="form-field-unit" style="display:flex;align-items:flex-end;">
          <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--navy);cursor:pointer;padding-bottom:10px;">
            <input type="checkbox" id="newTwoFactor" />
            Activar 2FA inicialmente
          </label>
        </div>
      </div>

      <div style="background:#eaf8f8;padding:10px 14px;border-radius:10px;border:1px dashed #b7e3e4;font-size:11.5px;color:var(--navy);display:flex;align-items:center;gap:8px;">
        <span style="font-size:16px;">💡</span>
        <span>La contraseña provisional se generará automáticamente y podrás <strong>copiarla en un clic para enviarla por WhatsApp</strong>.</span>
      </div>

      <div class="modal-foot-actions">
        <button type="button" class="btn-modal-cancel" onclick="closeModal('newUserModal')">Cancelar</button>
        <button type="submit" class="btn-modal-save">Guardar y Generar Accesos</button>
      </div>
    </form>
  </div>
</div>

<!-- ========================================================
     MODAL: COMPARTIR CREDENCIALES POR WHATSAPP (SOLICITADO)
     ======================================================== -->
<div class="modal-overlay" id="shareCredentialsModal">
  <div class="modal-dialog-box" style="max-width: 500px;">
    <div class="modal-head-line" style="border-bottom:none;margin-bottom:8px;">
      <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:40px;height:40px;border-radius:12px;background:#e7fbf0;display:grid;place-items:center;color:#25D366;font-size:20px;">💬</div>
        <div>
          <h3 style="margin:0;font-size:17px;font-weight:800;color:var(--ink);">Credenciales de Acceso</h3>
          <small style="color:var(--muted)">Listo para compartir por WhatsApp</small>
        </div>
      </div>
      <button class="modal-close-btn" onclick="closeModal('shareCredentialsModal')">✕</button>
    </div>

    <!-- WhatsApp Preview Bubble -->
    <div style="background:#eef8f5;border:1.5px dashed #a2dec0;border-radius:14px;padding:16px;margin:12px 0 16px;font-family:inherit;font-size:12.5px;color:#1c3d33;line-height:1.6;">
      <div style="display:flex;align-items:center;gap:6px;font-weight:800;color:#0d6e4b;margin-bottom:8px;">
        <span>📲 Vista Previa del Mensaje:</span>
      </div>
      <p style="margin:0 0 8px;">👋 ¡Hola <strong id="shareUserName"></strong>! Te damos la bienvenida a <strong>PachaDash</strong> (Ecosistema Pachabol).</p>
      <div style="background:#ffffff;border-radius:10px;padding:12px 14px;border:1px solid #c8ebd8;margin-bottom:8px;display:flex;flex-direction:column;gap:5px;">
        <div>🌐 <strong>Acceso:</strong> <span id="shareUserUrl" style="color:var(--teal);word-break:break-all;"></span></div>
        <div>📧 <strong>Correo:</strong> <span id="shareUserEmail" style="font-weight:700;"></span></div>
        <div>🔑 <strong>Contraseña Provisional:</strong> <span id="shareUserPass" style="font-family:monospace;font-size:14px;font-weight:800;color:#06454a;background:#edf5f5;padding:2px 8px;border-radius:6px;"></span></div>
      </div>
      <small style="display:block;color:#457b6a;font-size:11px;line-height:1.35;">
        ⚠️ <em>Al iniciar sesión por primera vez, el sistema te solicitará obligatoriamente crear una contraseña nueva y personal.</em>
      </small>
    </div>

    <div class="modal-foot-actions" style="margin-top:14px;">
      <button type="button" class="btn-modal-cancel" onclick="closeModal('shareCredentialsModal')">Cerrar</button>
      <button type="button" class="btn-modal-save" id="btnCopyShare" onclick="copyWhatsAppInvite()" style="background:#25D366;color:#ffffff;display:inline-flex;align-items:center;gap:8px;box-shadow:0 4px 14px rgba(37,211,102,0.35);">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
        <span>Copiar</span>
      </button>
    </div>
  </div>
</div>
    </form>
  </div>
</div>

<!-- ========================================================
     MODAL: EDITAR USUARIO
     ======================================================== -->
<div class="modal-overlay" id="editUserModal">
  <div class="modal-dialog-box">
    <div class="modal-head-line">
      <h3 id="editModalHeading">Editar Usuario</h3>
      <button class="modal-close-btn" onclick="closeModal('editUserModal')">✕</button>
    </div>

    <form onsubmit="saveUserChanges(event)" class="modal-form-grid">
      <input type="hidden" id="editUserId" />
      <div class="modal-two-fields">
        <div class="form-field-unit">
          <label>Nombres</label>
          <input type="text" id="editNombres" required />
        </div>
        <div class="form-field-unit">
          <label>Apellidos</label>
          <input type="text" id="editApellidos" required />
        </div>
      </div>

      <div class="modal-two-fields">
        <div class="form-field-unit">
          <label>Cargo</label>
          <input type="text" id="editCargo" required />
        </div>
        <div class="form-field-unit">
          <label>Teléfono</label>
          <input type="text" id="editTelefono" />
        </div>
      </div>

      <div class="form-field-unit">
        <label>Correo Electrónico</label>
        <input type="email" id="editEmail" required />
      </div>

      <div class="modal-two-fields">
        <div class="form-field-unit">
          <label>Rol Principal</label>
          <select id="editRol">
            <option value="Admin">Super Administrador</option>
            <option value="Investigador">Investigador Pachalab</option>
            <option value="Congreso">Coordinador Congreso</option>
            <option value="Marketing">Lead Marketing</option>
            <option value="Recursos">Gestor Recursos</option>
          </select>
        </div>
        <div class="form-field-unit">
          <label>Estado</label>
          <select id="editEstado">
            <option value="Activo">Activo</option>
            <option value="Pendiente">Pendiente</option>
          </select>
        </div>
      </div>

      <div class="modal-foot-actions">
        <button type="button" class="btn-modal-cancel" onclick="closeModal('editUserModal')">Cancelar</button>
        <button type="submit" class="btn-modal-save">Actualizar Usuario</button>
      </div>
    </form>
  </div>
</div>

<!-- ========================================================
     MODAL: DIÁLOGO DE CONTRASEÑA RESTABLECIDA
     ======================================================== -->
<div class="modal-overlay" id="resetModal">
  <div class="modal-dialog-box" style="max-width:460px;">
    <div class="modal-head-line">
      <h3>🔑 Contraseña Restablecida</h3>
      <button class="modal-close-btn" onclick="closeModal('resetModal')">✕</button>
    </div>
    <div style="font-size:13px;color:var(--ink-secondary);line-height:1.5;">
      <p id="resetModalMessage">Se ha generado una nueva contraseña provisional en la base de datos.</p>
      <div style="background:#f7fafb;border:1px dashed #bce2e4;padding:12px;border-radius:10px;margin:14px 0;">
        <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">Clave Provisional:</div>
        <div style="font-family:monospace;font-size:16px;font-weight:800;color:var(--navy);" id="resetTempPassBadge">PachaRst9999!</div>
      </div>
      <small style="color:var(--muted)">Al iniciar sesión con esta clave provisional, el sistema le pedirá obligatoriamente crear una contraseña nueva.</small>
    </div>
    <div class="modal-foot-actions">
      <button type="button" class="btn-modal-save" onclick="closeModal('resetModal')">Aceptar y Cerrar</button>
    </div>
  </div>
</div>

<!-- TOAST EN VIVO -->
<div class="live-toast-bar" id="liveToast">
  <span id="toastIcon">✓</span>
  <span id="toastMsg">Acción procesada con éxito.</span>
</div>

<!-- Datos Iniciales y JavaScript Modular de Usuarios -->
<script>
  window.pachaUsersInitial = @json($users ?? []);
  window.PachaRoutes = {
    storeUser: "{{ route('usuarios.store') }}"
  };
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/pacha-swal.js') }}"></script>
<script src="{{ asset('js/usuarios.js') }}"></script>
</body>
</html>
