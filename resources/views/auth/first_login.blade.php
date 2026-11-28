<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>PachaDash — Primer Inicio de Sesión | Cambio Obligatorio de Contraseña</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

  <!-- CSS Modular y Compartido -->
  <link rel="stylesheet" href="{{ asset('css/pachadash-core.css') }}">
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

  <!-- Ambient Animated Background -->
  <div class="ambient-background">
    <div class="ambient-grid-overlay"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
  </div>

  <div class="first-login-wrapper">
    <div class="first-badge-wrap">
      <span class="badge-dot"></span>
      <span>Primer Inicio de Sesión Obligatorio</span>
    </div>

    <h1 class="first-title">Establece tu Nueva Contraseña</h1>
    <p class="first-desc">
      Hola <strong>{{ $user->nombres ?? $user->name }}</strong>, por políticas de seguridad de PachaDash debes cambiar tu clave temporal por una personal antes de acceder al ecosistema.
    </p>

    <!-- User Pill Summary -->
    <div class="user-pill-info">
      <div class="user-pill-avatar">
        {{ $user->initials ?? strtoupper(substr($user->name, 0, 2)) }}
      </div>
      <div class="user-pill-text">
        <b>{{ $user->name }}</b>
        <small>{{ $user->cargo ?? 'Investigador / Colaborador' }} &bull; {{ $user->email }}</small>
      </div>
    </div>

    @if ($errors->any())
      <div class="error-alert">
        @foreach ($errors->all() as $error)
          <div>• {{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('password.first_login.update') }}">
      @csrf
      <input type="hidden" name="email" value="{{ $user->email }}">

      <div class="form-group">
        <label for="password">Nueva Contraseña Segura</label>
        <div class="input-box">
          <input type="password" id="password" name="password" required placeholder="Ingresa al menos 8 caracteres" oninput="checkPasswordStrength()" autofocus autocomplete="new-password" />
          <button type="button" class="toggle-eye" onclick="togglePasswordVisibility('password', this)" title="Ver contraseña">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirmar Nueva Contraseña</label>
        <div class="input-box">
          <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Repite tu nueva contraseña" oninput="checkPasswordMatch()" autocomplete="new-password" />
          <button type="button" class="toggle-eye" onclick="togglePasswordVisibility('password_confirmation', this)" title="Ver contraseña">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>

      <!-- Requirements Guide -->
      <div class="pwd-requirements">
        <div class="req-item" id="req-len">
          <span class="req-icon">✓</span>
          <span>Mínimo 8 caracteres</span>
        </div>
        <div class="req-item" id="req-char">
          <span class="req-icon">✓</span>
          <span>Contiene letras y números o símbolos</span>
        </div>
        <div class="req-item" id="req-match">
          <span class="req-icon">✓</span>
          <span>Las dos contraseñas coinciden exactamente</span>
        </div>
      </div>

      <button type="submit" class="btn-submit" id="submitBtn">
        <span>Guardar Contraseña y Acceder al Dashboard</span>
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </button>
    </form>
  </div>

  <!-- SweetAlert2 & JavaScript Modular de Primer Login -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{ asset('js/pacha-swal.js') }}"></script>
  <script src="{{ asset('js/first-login.js') }}"></script>
</body>
</html>
