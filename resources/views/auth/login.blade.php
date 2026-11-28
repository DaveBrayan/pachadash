<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>PachaDash — Iniciar Sesión en el Ecosistema</title>
  
  <!-- Google Fonts: Plus Jakarta Sans & Manrope -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

  <!-- CSS Modular y Compartido de Autenticación -->
  <link rel="stylesheet" href="{{ asset('css/pachadash-core.css') }}?v={{ filemtime(public_path('css/pachadash-core.css')) }}">
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ filemtime(public_path('css/auth.css')) }}">
</head>
<body>

  <!-- ========================================================
       OVERLAY DE CARGA Y TRANSICIÓN DE LOGIN A DASHBOARD
       ======================================================== -->
  <div id="loginLoaderOverlay" class="system-loader-backdrop" aria-hidden="true">
    <div class="system-loader-box">
      <div class="loader-spinner-orbit">
        <div class="loader-ring"></div>
        <div class="loader-inner-gem" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
        </div>
      </div>
      <div class="loader-text-group">
        <h3 id="loginLoaderTitle">Accediendo a PachaDash...</h3>
        <p id="loginLoaderSubtitle">Autenticando credenciales y preparando el centro de mando</p>
        <div class="loader-progress-track">
          <div class="loader-progress-bar"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- FONDO CON ORBES LUMINOSOS, MALLA DINÁMICA Y RED DE PARTÍCULAS -->
  <div class="ambient-background">
    <canvas id="loginAmbientCanvas" aria-hidden="true"></canvas>
    <div class="ambient-grid-overlay"></div>
    <div class="ambient-scan-beam"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
  </div>

  <!-- TARJETA PRINCIPAL DEL LOGIN -->
  <main class="login-wrapper">

    <!-- ========================================================
         COLUMNA IZQUIERDA: HERO ANIMADO CON VISUAL FUTURISTA
         ======================================================== -->
    <section class="login-hero-pane">
      <div class="hero-particles"></div>
      <div class="hero-aurora-glow"></div>

      <div class="hero-top-brand">
        <a href="{{ route('dashboard') }}" class="brand-cluster auth-anim auth-d1" title="PachaDash">
          <div class="brand-gem-logo" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="4"/><circle cx="12" cy="12" r="3"/></svg>
          </div>
          <div class="brand-text-col">
            <h1>PachaDash</h1>
            <span>Ecosistema Digital Pachabol</span>
          </div>
        </a>

        <div class="hero-main-copy auth-anim auth-d2">
          <h2>El motor digital que impulsa a <span>Pachabol</span>.</h2>
          <p>
            Centro unificado de control operativo, gestión de servicios de laboratorio y administración del ecosistema digital en tiempo real.
          </p>
        </div>
      </div>

      <!-- ESCENARIO VISUAL ANIMADO EN 3D (PRISMA DIGITAL PACHABOL) -->
      <div class="hero-visual-stage auth-anim auth-d3" aria-hidden="true">
        <div id="heroTiltStage" class="hero-tilt-stage">
          <svg class="hero-orbit-ring hero-orbit-outer" viewBox="0 0 360 360" fill="none">
            <circle cx="180" cy="180" r="168" stroke="rgba(45, 212, 191, 0.24)" stroke-width="1.2" stroke-dasharray="6 10" />
            <circle cx="180" cy="12" r="4" fill="#5eead4" />
          </svg>
          <svg class="hero-orbit-ring hero-orbit-inner" viewBox="0 0 360 360" fill="none">
            <circle cx="180" cy="180" r="134" stroke="rgba(94, 234, 212, 0.18)" stroke-width="1" stroke-dasharray="24 14 4 14" />
            <circle cx="314" cy="180" r="3" fill="#14b8a6" />
          </svg>
          <div class="hero-art-glow"></div>
          <div class="hero-art-frame">
            <img
              src="{{ asset('images/login-hero-art.jpg') }}"
              alt="Núcleo digital del ecosistema Pachabol"
              class="hero-art-img"
              loading="eager"
              decoding="async"
            >
          </div>
        </div>
      </div>

      <!-- PIE DE HERO CON STATUS EN VIVO -->
      <footer class="hero-bottom-status auth-anim auth-d4">
        <span class="status-live-pill">
          <span class="live-dot"></span>
          Plataforma Segura Conectada
        </span>
        <span>PachaShield v2.5.0</span>
      </footer>
    </section>

    <!-- ========================================================
         COLUMNA DERECHA: FORMULARIO DE ACCESO LIMPIO Y ANIMADO
         ======================================================== -->
    <section class="login-form-pane">
      <header class="form-heading-group auth-anim auth-d2">
        <div class="form-badge-pill">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Portal de Autenticación
        </div>
        <h2>Iniciar Sesión</h2>
        <p>Ingresa tus credenciales corporativas para acceder al centro de administración</p>
      </header>

      <!-- FORMULARIO (SIN ACCESO RÁPIDO NI CREDENCIALES PRELLENADAS) -->
      <form id="pachaLoginForm" onsubmit="handleLoginSubmit(event)" novalidate>
        @csrf
        <div class="form-fields-stack auth-anim auth-d3">
          <!-- CAMPO EMAIL / USUARIO -->
          <div class="input-unit-group">
            <label for="loginEmail">Correo Electrónico</label>
            <div class="input-with-icon-wrapper">
              <input
                type="email"
                id="loginEmail"
                name="email"
                class="login-input-field"
                placeholder="nombre@pachabol.com"
                value="{{ old('email') }}"
                autocomplete="email"
                required
              />
              <span class="input-lead-icon" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 17a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9.5C2 7 4 5 6.5 5H18c2.2 0 4 1.8 4 4v8Z"/><polyline points="22,9.5 12,15 2,9.5"/></svg>
              </span>
            </div>
          </div>

          <!-- CAMPO CONTRASEÑA -->
          <div class="input-unit-group">
            <label for="loginPassword">
              <span>Contraseña</span>
            </label>
            <div class="input-with-icon-wrapper">
              <input
                type="password"
                id="loginPassword"
                name="password"
                class="login-input-field"
                placeholder="Ingresa tu contraseña"
                autocomplete="current-password"
                required
              />
              <span class="input-lead-icon" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              </span>
              <button type="button" class="toggle-pass-btn" onclick="togglePasswordVisibility()" title="Mostrar/Ocultar contraseña" aria-label="Mostrar u ocultar contraseña">
                <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>
        </div>

        <!-- OPCIONES: RECORDAR Y OLVIDÓ CONTRASEÑA -->
        <div class="form-options-row auth-anim auth-d4">
          <label class="remember-custom-check">
            <input type="checkbox" id="rememberSession" checked />
            <span class="custom-check-box">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </span>
            <span>Mantener sesión activa</span>
          </label>
          <a href="#" class="forgot-pass-link" onclick="handleForgotPassword(event)">¿Olvidaste tu clave?</a>
        </div>

        <!-- BOTÓN DE ACCESO PRINCIPAL CON SHIMMER Y FLECHA ANIMADA -->
        <button type="submit" class="btn-submit-login auth-anim auth-d5" id="btnLoginSubmit">
          <span class="btn-text-label">Ingresar al Ecosistema</span>
          <span class="btn-icon-glide" aria-hidden="true">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>
              <polyline points="10 17 15 12 10 7"/>
              <line x1="15" x2="3" y1="12" y2="12"/>
            </svg>
          </span>
          <span class="btn-spinner"></span>
        </button>

        <!-- BANNER DE FEEDBACK / RESPUESTA DINÁMICA -->
        <div class="login-feedback-banner" id="loginFeedbackBanner" role="status" aria-live="polite">
          <span id="feedbackIcon" aria-hidden="true"></span>
          <span id="feedbackText">Autenticando credenciales...</span>
        </div>
      </form>

      <!-- PIE DE SEGURIDAD -->
      <footer class="form-foot-security auth-anim auth-d6">
        <div class="foot-badges-group">
          <span class="security-badge-item">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            SSL 256-Bit
          </span>
          <span class="security-badge-item">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            TLS 1.3
          </span>
        </div>
        <span>Pachabol © {{ date('Y') }}</span>
      </footer>
    </section>

  </main>

  <!-- SCRIPT INTERACTIVO Y ANIMADO -->

  <!-- Configuración de Rutas Dinámicas y JavaScript Modular -->
  <script>
    window.PachaRoutes = {
      login: "{{ route('login.post') }}",
      firstLogin: "{{ route('password.first_login') }}",
      dashboard: "{{ route('dashboard') }}"
    };
  </script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{ asset('js/pacha-swal.js') }}?v={{ filemtime(public_path('js/pacha-swal.js')) }}"></script>
  <script src="{{ asset('js/login.js') }}?v={{ filemtime(public_path('js/login.js')) }}"></script>
</body>
</html>
