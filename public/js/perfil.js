const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  function showToast(message, isError = false) {
    if (typeof window.pachaSwalToast === 'function' && typeof Swal !== 'undefined') {
      window.pachaSwalToast(isError ? 'error' : 'success', message);
      return;
    }
    const toast = document.getElementById('liveToast');
    const msg = document.getElementById('toastMsg');
    const ico = document.getElementById('toastIcon');

    msg.textContent = message;
    ico.textContent = isError ? '⚠️' : '✓';
    toast.style.background = isError ? '#9b1c1c' : '#06454a';
    toast.classList.add('visible');

    setTimeout(() => {
      toast.classList.remove('visible');
    }, 3800);
  }

  // Guardar Datos Personales
  async function saveUserData(e) {
    e.preventDefault();
    const nombres = document.getElementById('inputNombres').value.trim();
    const apellidos = document.getElementById('inputApellidos').value.trim();
    const cargo = document.getElementById('inputCargo').value.trim();
    const telefono = document.getElementById('inputTelefono').value.trim();
    const email = document.getElementById('inputEmail').value.trim();

    try {
      const res = await fetch(window.PachaRoutes?.updateData || '/perfil/datos', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ nombres, apellidos, cargo, telefono, email })
      });

      const data = await res.json();
      if (data.success) {
        document.getElementById('heroUserName').textContent = data.user.name;
        document.getElementById('heroUserSub').textContent = `${data.user.cargo || 'Colaborador'} • ${data.user.email}`;
        showToast('¡Datos personales actualizados correctamente en MySQL!');
      } else {
        showToast(data.message || 'Error al actualizar datos.', true);
      }
    } catch (err) {
      showToast('Error de conexión con el servidor.', true);
    }
  }

  // Subir / Actualizar Avatar
  async function handleAvatarUpload(e) {
    const file = e.target.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('avatar', file);

    try {
      const res = await fetch(window.PachaRoutes?.updateAvatar || '/perfil/avatar', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: formData
      });

      const data = await res.json();
      if (data.success) {
        const box = document.getElementById('avatarDisplayBox');
        box.innerHTML = `<img src="${data.avatar}" alt="Avatar" />`;
        showToast('¡Foto de perfil actualizada con éxito!');
      } else {
        showToast('No se pudo subir la imagen.', true);
      }
    } catch (err) {
      showToast('Error al conectar con el servidor.', true);
    }
  }

  // Activar / Desactivar 2FA
  async function handle2FaToggle(enable) {
    try {
      const res = await fetch(window.PachaRoutes?.toggle2fa || '/perfil/2fa', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ enable })
      });

      const data = await res.json();
      if (data.success) {
        document.getElementById('twoFaStatusTitle').textContent = data.two_factor_enabled ? '2FA Activado y Protegido' : '2FA Desactivado';
        document.getElementById('twoFaStatusSub').textContent = data.two_factor_enabled ? 'Tu cuenta solicita código al iniciar sesión' : 'Actívalo para mayor seguridad de tu cuenta';
        if (data.two_factor_secret) {
          document.getElementById('secretCodeBadge').textContent = data.two_factor_secret;
        }
        showToast(data.message);
      }
    } catch (err) {
      showToast('Error al cambiar estado de 2FA.', true);
    }
  }

  // Cambiar Contraseña
  async function savePasswordChange(e) {
    e.preventDefault();
    const current_password = document.getElementById('currentPassword').value;
    const password = document.getElementById('newPassword').value;
    const password_confirmation = document.getElementById('confirmPassword').value;

    if (password !== password_confirmation) {
      showToast('La nueva contraseña y su confirmación no coinciden.', true);
      return;
    }

    try {
      const res = await fetch(window.PachaRoutes?.updatePassword || '/perfil/password', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ current_password, password, password_confirmation })
      });

      const data = await res.json();
      if (data.success) {
        document.getElementById('passwordChangeForm').reset();
        showToast(data.message);
      } else {
        showToast(data.message || 'Error al actualizar contraseña.', true);
      }
    } catch (err) {
      showToast('Error de conexión al cambiar contraseña.', true);
    }
  }

  // Generar Token de Restablecimiento
  async function triggerResetToken() {
    try {
      const res = await fetch(window.PachaRoutes?.resetToken || '/perfil/reset-token', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        }
      });
      const data = await res.json();
      if (data.success) {
        navigator.clipboard?.writeText(data.token);
        showToast(`Token generado: ${data.token} (Copiado al portapapeles)`);
      }
    } catch (err) {
      showToast('Error al generar token.', true);
    }
  }

  function copySecretCode() {
    const code = document.getElementById('secretCodeBadge').textContent.trim();
    navigator.clipboard?.writeText(code);
    showToast('Clave 2FA copiada al portapapeles.');
  }