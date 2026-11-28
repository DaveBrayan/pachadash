<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>PachaDash — Mi Perfil de Usuario</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&family=Manrope:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

<!-- CSS Modular y Compartido -->
<link rel="stylesheet" href="{{ asset('css/pachadash-core.css') }}">
<link rel="stylesheet" href="{{ asset('css/perfil.css') }}">
</head>
<body>

<div class="pachadash-layout">

  <!-- SIDEBAR LATERAL FLOTANTE -->
  <div class="sidebar-outer">
    <aside class="sidebar-capsule">
      <a href="{{ route('dashboard') }}?sys=general" class="brand-gem" title="Volver al Dashboard">⌁</a>

      <a href="{{ route('dashboard') }}?sys=general" class="nav-item-pill" title="Dashboard General">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="4"/><circle cx="12" cy="12" r="3"/></svg>
        <span class="item-tooltip">Dashboard Principal</span>
      </a>

      <!-- PARTE INFERIOR: USUARIOS, AJUSTES Y PERFIL -->
      <div class="sidebar-bottom-stack">
        <a href="{{ route('usuarios') }}" class="nav-item-pill" title="Gestión de Usuarios">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span class="item-tooltip">Gestión de Usuarios</span>
        </a>
        <a href="{{ route('ajustes') }}" class="nav-item-pill" title="Ajustes Generales">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
          <span class="item-tooltip">Ajustes Generales</span>
        </a>
        <a href="{{ route('perfil') }}" class="nav-item-pill active" title="Mi Perfil">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
          <span class="item-tooltip">Mi Perfil (Activo)</span>
        </a>
      </div>
    </aside>
  </div>

  <!-- CONTENIDO DE PERFIL -->
  <main class="main-profile-scroll">
    <div class="view-header">
      <div class="header-titles">
        <h1>Mi Perfil & Seguridad de Cuenta</h1>
        <p>Administra tu información personal, foto de perfil, contraseñas y doble factor (2FA) en la base de datos PachaDash</p>
      </div>
      <div style="display:flex;gap:10px;">
        <a href="{{ route('logout') }}" class="btn-action-hero btn-hero-outline" style="text-decoration:none;" title="Cerrar Sesión">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
          <span>Cerrar Sesión</span>
        </a>
      </div>
    </div>

    <!-- HERO PROFILE CARD -->
    <section class="profile-hero-card">
      <div class="hero-accent-strip"></div>
      
      <div class="hero-user-cluster">
        <div class="avatar-wrapper">
          <div class="avatar-img-box" id="avatarDisplayBox">
            @if($user->avatar && !str_starts_with($user->avatar, '#'))
              <img src="{{ $user->avatar }}" alt="{{ $user->name }}" id="avatarImgPreview" />
            @else
              <span id="avatarInitialsText">{{ $user->initials ?? strtoupper(substr($user->name, 0, 2)) }}</span>
            @endif
          </div>
          <label for="avatarFileInput" class="avatar-edit-overlay" title="Cambiar foto de perfil">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
          </label>
          <input type="file" id="avatarFileInput" accept="image/*" style="display:none;" onchange="handleAvatarUpload(event)" />
        </div>

        <div class="hero-meta-col">
          <h2>
            <span id="heroUserName">{{ $user->name }}</span>
            <span class="badge-hero-role">{{ $user->rol ?? 'Super Administrador' }}</span>
          </h2>
          <p id="heroUserSub">{{ $user->cargo ?? 'Director General del Ecosistema' }} &bull; {{ $user->email }}</p>
          <p style="font-size:11.5px;color:var(--muted);margin-top:4px;">
            Miembro desde {{ $user->created_at ? $user->created_at->format('M Y') : '2026' }} &bull; Estado: <strong style="color:var(--green)">{{ $user->estado ?? 'Activo' }}</strong>
          </p>
        </div>
      </div>

      <div class="hero-actions-col">
        <button class="btn-action-hero btn-hero-outline" onclick="triggerResetToken()">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
          <span>Generar Token Reset</span>
        </button>
      </div>
    </section>

    <!-- 2 COLUMNAS DE CONFIGURACIÓN -->
    <div class="profile-sections-grid">

      <!-- SECCIÓN 1: DATOS PERSONALES -->
      <section class="profile-card">
        <div class="card-head-bar">
          <h3>
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--teal)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Datos Personales
          </h3>
          <small>Sincronizado con MySQL</small>
        </div>

        <form id="userDataForm" onsubmit="saveUserData(event)" class="form-grid-stack">
          @csrf
          <div class="field-pair">
            <div class="field-item">
              <label>Nombres</label>
              <input type="text" id="inputNombres" name="nombres" value="{{ $user->nombres ?? explode(' ', $user->name)[0] }}" required />
            </div>
            <div class="field-item">
              <label>Apellidos</label>
              <input type="text" id="inputApellidos" name="apellidos" value="{{ $user->apellidos ?? (count(explode(' ', $user->name)) > 1 ? explode(' ', $user->name)[1] : '') }}" required />
            </div>
          </div>

          <div class="field-pair">
            <div class="field-item">
              <label>Cargo / Especialidad</label>
              <input type="text" id="inputCargo" name="cargo" value="{{ $user->cargo ?? 'Investigador Principal' }}" />
            </div>
            <div class="field-item">
              <label>Teléfono / Celular</label>
              <input type="text" id="inputTelefono" name="telefono" value="{{ $user->telefono ?? '+591 700-12345' }}" />
            </div>
          </div>

          <div class="field-item">
            <label>Correo Electrónico Institucional</label>
            <input type="email" id="inputEmail" name="email" value="{{ $user->email }}" required />
          </div>

          <button type="submit" class="btn-submit-card">
            <span>Guardar Información Personal</span>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
          </button>
        </form>
      </section>

      <!-- SECCIÓN 2: SEGURIDAD Y DOBLE FACTOR (2FA) -->
      <section class="profile-card">
        <div class="card-head-bar">
          <h3>
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--teal)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Autenticación de Dos Factores (2FA)
          </h3>
          <small>Protección Avanzada</small>
        </div>

        <div class="two-fa-card-content">
          <div class="two-fa-status-banner">
            <div class="two-fa-left-meta">
              <div class="two-fa-shield-ico">🛡️</div>
              <div>
                <b id="twoFaStatusTitle">{{ $user->two_factor_enabled ? '2FA Activado y Protegido' : '2FA Desactivado' }}</b>
                <small id="twoFaStatusSub">{{ $user->two_factor_enabled ? 'Tu cuenta solicita código al iniciar sesión' : 'Actívalo para mayor seguridad de tu cuenta' }}</small>
              </div>
            </div>

            <label class="switch-ui">
              <input type="checkbox" id="toggle2FaSwitch" {{ $user->two_factor_enabled ? 'checked' : '' }} onchange="handle2FaToggle(this.checked)" />
              <span class="slider-round"></span>
            </label>
          </div>

          <div class="secret-key-strip">
            <div>
              <div class="secret-label">Clave Secreta 2FA (Authenticator):</div>
              <div class="secret-val" id="secretCodeBadge">{{ $user->two_factor_secret ?? 'PACHA-2FA-SEC99' }}</div>
            </div>
            <button class="btn-copy-code" onclick="copySecretCode()">Copiar Clave</button>
          </div>

          <!-- SECCIÓN DE CAMBIO DE CONTRASEÑA -->
          <div style="margin-top:10px; border-top:1px solid #edf3f4; padding-top:16px;">
            <h4 style="font-size:14px;font-weight:800;color:var(--ink);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
              <span>🔑</span> Cambiar Contraseña de Acceso
            </h4>

            <form id="passwordChangeForm" onsubmit="savePasswordChange(event)" class="form-grid-stack">
              @csrf
              <div class="field-item">
                <label>Contraseña Actual</label>
                <input type="password" id="currentPassword" name="current_password" placeholder="Tu clave actual" required />
              </div>

              <div class="field-pair">
                <div class="field-item">
                  <label>Nueva Contraseña</label>
                  <input type="password" id="newPassword" name="password" placeholder="Mínimo 8 caracteres" required />
                </div>
                <div class="field-item">
                  <label>Confirmar Nueva Contraseña</label>
                  <input type="password" id="confirmPassword" name="password_confirmation" placeholder="Repite la contraseña" required />
                </div>
              </div>

              <button type="submit" class="btn-submit-card">
                <span>Actualizar Contraseña</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
              </button>
            </form>
          </div>
        </div>
      </section>

    </div>
  </main>
</div>

<!-- TOAST NOTIFICATION -->
<div class="toast-pill" id="liveToast">
  <span id="toastIcon">✓</span>
  <span id="toastMsg">Cambios guardados con éxito en la base de datos.</span>
</div>

<!-- Endpoints Dinámicos y JavaScript Modular de Perfil -->
<script>
  window.PachaRoutes = {
    updateData: "{{ route('perfil.update_data') }}",
    updateAvatar: "{{ route('perfil.update_avatar') }}",
    toggle2fa: "{{ route('perfil.toggle_2fa') }}",
    updatePassword: "{{ route('perfil.update_password') }}",
    resetToken: "{{ route('perfil.reset_token') }}"
  };
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/pacha-swal.js') }}"></script>
<script src="{{ asset('js/perfil.js') }}"></script>
</body>
</html>
