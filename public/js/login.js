const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

const loginStatusIcons = {
  loading: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
  shield: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
  check: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
  warn: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'
};

// Toggle de visibilidad de contraseña
    function togglePasswordVisibility() {
      const passInput = document.getElementById('loginPassword');
      const eyeIcon = document.getElementById('eyeIcon');
      const isPass = passInput.type === 'password';

      passInput.type = isPass ? 'text' : 'password';

      if (isPass) {
        // Icono de ojo tachado
        eyeIcon.innerHTML = `
          <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
          <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
          <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
          <line x1="2" x2="22" y1="2" y2="22"/>
        `;
      } else {
        // Icono de ojo normal
        eyeIcon.innerHTML = `
          <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
          <circle cx="12" cy="12" r="3"/>
        `;
      }
    }

    // Modal / Toast de recuperación de clave
    function handleForgotPassword(e) {
      e.preventDefault();
      const email = document.getElementById('loginEmail').value.trim();
      window.pachaSwalInfo(
        'Recuperación de Contraseña',
        `Se ha enviado un enlace de restauración segura a: <strong>${email || 'tu correo registrado'}</strong>`
      );
    }

    // Envío y autenticación real contra la base de datos MySQL pachadash
    async function handleLoginSubmit(e) {
      e.preventDefault();
      const btn = document.getElementById('btnLoginSubmit');
      const banner = document.getElementById('loginFeedbackBanner');
      const feedIco = document.getElementById('feedbackIcon');
      const feedText = document.getElementById('feedbackText');

      const email = document.getElementById('loginEmail').value.trim();
      const password = document.getElementById('loginPassword').value;
      const remember = document.getElementById('rememberSession').checked;

      if (!email || !password) {
        banner.className = 'login-feedback-banner error';
        feedIco.innerHTML = loginStatusIcons.warn;
        feedText.textContent = 'Ingresa tu correo electrónico y contraseña para continuar.';
        banner.style.display = 'flex';
        return;
      }

      // Estado cargando
      btn.classList.add('loading');
      btn.disabled = true;

      banner.className = 'login-feedback-banner success';
      feedIco.innerHTML = loginStatusIcons.loading;
      feedText.textContent = 'Verificando credenciales...';
      banner.style.display = 'flex';

      try {
        const response = await fetch(window.PachaRoutes?.login || '/login', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ email, password, remember })
        });

        const data = await response.json();

        if (response.ok && data.success) {
          const loaderOverlay = document.getElementById('loginLoaderOverlay');
          const loaderTitle = document.getElementById('loginLoaderTitle');
          const loaderSubtitle = document.getElementById('loginLoaderSubtitle');

          if (data.must_change_password) {
            feedIco.innerHTML = loginStatusIcons.shield;
            feedText.textContent = 'Primer inicio de sesión detectado. Redirigiendo a cambio de clave...';
            if (loaderTitle) loaderTitle.textContent = 'Cambio Obligatorio de Clave';
            if (loaderSubtitle) loaderSubtitle.textContent = 'Configurando credenciales seguras para tu cuenta...';
            if (loaderOverlay) loaderOverlay.classList.add('active');
            setTimeout(() => {
              window.location.href = data.redirect || window.PachaRoutes?.firstLogin || '/primer-login';
            }, 900);
          } else {
            feedIco.innerHTML = loginStatusIcons.check;
            feedText.textContent = `Bienvenido(a) ${data.user?.name || ''}. Accediendo a PachaDash...`;
            if (loaderTitle) loaderTitle.textContent = `Bienvenido(a), ${data.user?.name || 'Administrador'}`;
            if (loaderSubtitle) loaderSubtitle.textContent = 'Sincronizando módulos y datos del ecosistema PachaDash...';
            if (loaderOverlay) loaderOverlay.classList.add('active');
            setTimeout(() => {
              window.location.href = data.redirect || window.PachaRoutes?.dashboard || '/dashboard';
            }, 900);
          }
        } else {
          banner.className = 'login-feedback-banner error';
          feedIco.innerHTML = loginStatusIcons.warn;
          feedText.textContent = data.message || 'Credenciales incorrectas. Verifica tu correo o contraseña.';
          banner.style.display = 'flex';
          btn.classList.remove('loading');
          btn.disabled = false;
        }
      } catch (err) {
        banner.className = 'login-feedback-banner error';
        feedIco.innerHTML = loginStatusIcons.warn;
        feedText.textContent = 'Error al conectar con el servidor.';
        banner.style.display = 'flex';
        btn.classList.remove('loading');
        btn.disabled = false;
      }
    }

    // Parallax suave + inclinación 3D del escenario visual + constelación animada en canvas
    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const heroTiltStage = document.getElementById('heroTiltStage');

    document.addEventListener('mousemove', (e) => {
      if (motionQuery.matches) return;
      const mouseX = e.clientX / window.innerWidth - 0.5;
      const mouseY = e.clientY / window.innerHeight - 0.5;

      const orb1 = document.querySelector('.orb-1');
      const orb2 = document.querySelector('.orb-2');

      if (orb1) orb1.style.transform = `translate(${mouseX * 40}px, ${mouseY * 40}px)`;
      if (orb2) orb2.style.transform = `translate(${mouseX * -30}px, ${mouseY * -30}px)`;

      if (heroTiltStage) {
        const rotateY = (mouseX * 10).toFixed(2);
        const rotateX = (mouseY * -8).toFixed(2);
        heroTiltStage.style.transform = `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
      }
    });

    (function initAmbientConstellation() {
      const canvas = document.getElementById('loginAmbientCanvas');
      if (!canvas) return;
      const ctx = canvas.getContext('2d');
      if (!ctx) return;

      let width = 0;
      let height = 0;
      let dpr = Math.min(window.devicePixelRatio || 1, 2);
      let rafId = null;
      const pointer = { x: -9999, y: -9999, active: false };
      const nodes = [];
      const NODE_COUNT = 54;
      const CONNECT_DIST = 135;

      function resizeCanvas() {
        width = window.innerWidth;
        height = window.innerHeight;
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      }

      function seedNodes() {
        nodes.length = 0;
        for (let i = 0; i < NODE_COUNT; i++) {
          nodes.push({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.42,
            vy: (Math.random() - 0.5) * 0.42,
            r: 1.3 + Math.random() * 1.9,
            alpha: 0.25 + Math.random() * 0.55,
            pulse: Math.random() * Math.PI * 2
          });
        }
      }

      function drawFrame(stepMotion) {
        ctx.clearRect(0, 0, width, height);

        for (let i = 0; i < nodes.length; i++) {
          const n = nodes[i];
          if (stepMotion) {
            n.x += n.vx;
            n.y += n.vy;
            n.pulse += 0.025;

            if (n.x < -10) n.x = width + 10;
            if (n.x > width + 10) n.x = -10;
            if (n.y < -10) n.y = height + 10;
            if (n.y > height + 10) n.y = -10;
          }

          const nodeAlpha = n.alpha * (0.72 + 0.28 * Math.sin(n.pulse));
          ctx.beginPath();
          ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
          ctx.fillStyle = `rgba(94, 234, 212, ${nodeAlpha.toFixed(3)})`;
          ctx.fill();

          for (let j = i + 1; j < nodes.length; j++) {
            const m = nodes[j];
            const dx = n.x - m.x;
            const dy = n.y - m.y;
            const dist = Math.hypot(dx, dy);
            if (dist < CONNECT_DIST) {
              const lineAlpha = (1 - dist / CONNECT_DIST) * 0.22;
              ctx.beginPath();
              ctx.moveTo(n.x, n.y);
              ctx.lineTo(m.x, m.y);
              ctx.strokeStyle = `rgba(45, 212, 191, ${lineAlpha.toFixed(3)})`;
              ctx.lineWidth = 0.85;
              ctx.stroke();
            }
          }

          if (pointer.active) {
            const pdx = n.x - pointer.x;
            const pdy = n.y - pointer.y;
            const pdist = Math.hypot(pdx, pdy);
            if (pdist < 170) {
              const pAlpha = (1 - pdist / 170) * 0.34;
              ctx.beginPath();
              ctx.moveTo(n.x, n.y);
              ctx.lineTo(pointer.x, pointer.y);
              ctx.strokeStyle = `rgba(153, 246, 228, ${pAlpha.toFixed(3)})`;
              ctx.lineWidth = 1;
              ctx.stroke();
            }
          }
        }
      }

      function tick() {
        if (document.hidden || motionQuery.matches) {
          rafId = null;
          return;
        }
        drawFrame(true);
        rafId = window.requestAnimationFrame(tick);
      }

      function startLoop() {
        if (motionQuery.matches) {
          drawFrame(false);
          return;
        }
        if (!rafId && !document.hidden) {
          rafId = window.requestAnimationFrame(tick);
        }
      }

      window.addEventListener('resize', () => {
        resizeCanvas();
        if (motionQuery.matches) drawFrame(false);
      });

      window.addEventListener('mousemove', (e) => {
        pointer.x = e.clientX;
        pointer.y = e.clientY;
        pointer.active = true;
      });

      window.addEventListener('mouseleave', () => {
        pointer.active = false;
      });

      document.addEventListener('visibilitychange', () => {
        if (!document.hidden) startLoop();
      });

      if (typeof motionQuery.addEventListener === 'function') {
        motionQuery.addEventListener('change', () => {
          if (motionQuery.matches && rafId) {
            window.cancelAnimationFrame(rafId);
            rafId = null;
            drawFrame(false);
          } else {
            startLoop();
          }
        });
      }

      resizeCanvas();
      seedNodes();
      startLoop();
    })();