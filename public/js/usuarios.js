const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// Cargar usuarios desde MySQL provistos por Blade
let pachaUsers = window.pachaUsersInitial || [];

let currentPage = 1;
const itemsPerPage = 10; // Paginación por defecto en 10 usuarios
let filteredUsers = [...pachaUsers];

function showToast(msg, isErr = false) {
  if (typeof window.pachaSwalToast === 'function' && typeof Swal !== 'undefined') {
    window.pachaSwalToast(isErr ? 'error' : 'success', msg);
    return;
  }
  const toast = document.getElementById('liveToast');
  document.getElementById('toastMsg').textContent = msg;
  document.getElementById('toastIcon').textContent = isErr ? '⚠️' : '✓';
  toast.style.background = isErr ? '#9b1c1c' : '#06454a';
  toast.classList.add('visible');
  setTimeout(() => toast.classList.remove('visible'), 3800);
}

function getInitials(name) {
  if (!name) return 'PD';
  const parts = name.trim().split(' ');
  return parts.length >= 2 ? (parts[0][0] + parts[1][0]).toUpperCase() : parts[0].substring(0, 2).toUpperCase();
}

function renderUsersTable() {
  const tbody = document.getElementById('usersTableBody');
  tbody.innerHTML = '';

  const total = filteredUsers.length;
  const totalPages = Math.ceil(total / itemsPerPage) || 1;
  if (currentPage > totalPages) currentPage = totalPages;

  const startIdx = (currentPage - 1) * itemsPerPage;
  const endIdx = Math.min(startIdx + itemsPerPage, total);
  const pageItems = filteredUsers.slice(startIdx, endIdx);

  if (pageItems.length === 0) {
    tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:32px;color:var(--muted)">No se encontraron usuarios en la base de datos.</td></tr>`;
  } else {
    pageItems.forEach((u, idx) => {
      const rowNum = startIdx + idx + 1;
      const initials = getInitials(u.name);
      const roleClass = u.rol === 'Admin' ? 'role-admin' : (u.rol === 'Investigador' ? 'role-pachalab' : (u.rol === 'Congreso' ? 'role-congress' : 'role-marketing'));
      const statusClass = (u.estado || 'Activo') === 'Activo' ? 'active' : 'pending';
      const systems = Array.isArray(u.sistemas) ? u.sistemas : (typeof u.sistemas === 'string' ? JSON.parse(u.sistemas || '[]') : ['Landing']);
      const systemsPills = systems.map(s => `<span class="sys-mini-chip">${s}</span>`).join(' ');
      const twoFaActive = !!u.two_factor_enabled;

      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td style="text-align:center;font-weight:800;color:var(--navy);font-size:12px;opacity:0.85;">${rowNum}</td>
        <td>
          <div class="user-cell-meta">
            <div class="user-avatar-initials" style="background:${u.color || '#06454a'}">${initials}</div>
            <div>
              <span class="user-name-title">${u.name}</span>
              <span class="user-cargo-sub">${u.cargo || 'Colaborador'}</span>
              <span class="user-email-subtitle">${u.email}</span>
            </div>
          </div>
        </td>
        <td style="font-size:12px;color:var(--ink-secondary);">${u.telefono || '—'}</td>
        <td><span class="badge-role ${roleClass}">${u.rol}</span></td>
        <td><div class="systems-chips-list">${systemsPills}</div></td>
        <td>
          <span class="two-fa-pill-badge ${twoFaActive ? 'two-fa-active' : 'two-fa-inactive'}" title="${twoFaActive ? '2FA habilitado' : 'Sin 2FA'}">
            ${twoFaActive ? '🛡️ Activo' : '⚪ Inactivo'}
          </span>
        </td>
        <td><span class="status-indicator-pill ${statusClass}">${u.estado || 'Activo'}</span></td>
        <td>
          <div class="actions-buttons-cell">
            <button class="btn-action-icon btn-action-reset" onclick="triggerResetUserPassword(${u.id})" title="Restablecer Contraseña (Clave provisional)">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 2-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
            </button>
            <button class="btn-action-icon" onclick="triggerToggleUser2FA(${u.id})" title="Alternar estado de 2FA">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </button>
            <button class="btn-action-icon" onclick="openEditModal(${u.id})" title="Editar usuario">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
            </button>
            <button class="btn-action-icon btn-action-delete" onclick="triggerDeleteUser(${u.id})" title="Eliminar usuario">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            </button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }

  // Métricas
  document.getElementById('resultsCountLabel').textContent = `Mostrando ${pageItems.length} de ${total}`;
  document.getElementById('paginationRangeText').textContent = `Página ${currentPage} de ${totalPages} (${total} usuarios registrados)`;
  document.getElementById('totalUsersCounter').textContent = pachaUsers.length;
  document.getElementById('adminUsersCounter').textContent = pachaUsers.filter(u => u.rol === 'Admin').length;
  document.getElementById('investUsersCounter').textContent = pachaUsers.filter(u => u.rol === 'Investigador').length;
  document.getElementById('twoFaUsersCounter').textContent = pachaUsers.filter(u => !!u.two_factor_enabled).length;

  // Botones de paginación
  const paginationBox = document.getElementById('paginationButtons');
  paginationBox.innerHTML = `
    <button class="btn-page-nav" onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>‹</button>
  `;
  for (let i = 1; i <= totalPages; i++) {
    paginationBox.innerHTML += `
      <button class="btn-page-nav ${i === currentPage ? 'active' : ''}" onclick="changePage(${i})">${i}</button>
    `;
  }
  paginationBox.innerHTML += `
    <button class="btn-page-nav" onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>›</button>
  `;
}

function changePage(p) {
  const totalPages = Math.ceil(filteredUsers.length / itemsPerPage) || 1;
  if (p < 1 || p > totalPages) return;
  currentPage = p;
  renderUsersTable();
}

function handleSearchFilter() {
  const query = document.getElementById('userLiveSearch').value.toLowerCase().trim();
  const roleFilter = document.getElementById('roleFilterSelect').value;
  const twoFaFilter = document.getElementById('twoFaFilterSelect').value;

  filteredUsers = pachaUsers.filter(u => {
    const fullName = (u.name || (u.nombres + ' ' + u.apellidos)).toLowerCase();
    const email = (u.email || '').toLowerCase();
    const cargo = (u.cargo || '').toLowerCase();
    const tel = (u.telefono || '').toLowerCase();

    const matchesQuery = fullName.includes(query) || email.includes(query) || cargo.includes(query) || tel.includes(query);
    const matchesRole = !roleFilter || u.rol === roleFilter;
    const matches2Fa = twoFaFilter === '' || (twoFaFilter === '1' ? !!u.two_factor_enabled : !u.two_factor_enabled);

    return matchesQuery && matchesRole && matches2Fa;
  });

  currentPage = 1;
  renderUsersTable();
}

function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

function openNewUserModal() {
  document.getElementById('newNombres').value = '';
  document.getElementById('newApellidos').value = '';
  document.getElementById('newCargo').value = '';
  document.getElementById('newTelefono').value = '';
  document.getElementById('newEmail').value = '';
  openModal('newUserModal');
}

// Crear Usuario en MySQL y abrir modal de credenciales para WhatsApp
let currentShareText = '';

async function createNewUser(e) {
  e.preventDefault();
  const nombres = document.getElementById('newNombres').value.trim();
  const apellidos = document.getElementById('newApellidos').value.trim();
  const cargo = document.getElementById('newCargo').value.trim();
  const telefono = document.getElementById('newTelefono').value.trim();
  const email = document.getElementById('newEmail').value.trim();
  const rol = document.getElementById('newRol').value;
  const two_factor_enabled = document.getElementById('newTwoFactor').checked;

  try {
    const res = await fetch(window.PachaRoutes?.storeUser || '/usuarios', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        nombres, apellidos, cargo, telefono, email, rol, two_factor_enabled
      })
    });

    const data = await res.json();
    if (data.success) {
      closeModal('newUserModal');
      pachaUsers.unshift(data.user);
      filteredUsers = [...pachaUsers];
      renderUsersTable();
      showToast(data.message);

      // Mostrar modal para compartir credenciales generadas por WhatsApp
      openShareCredentialsModal(data.user, data.plain_password, data.login_url);
    } else {
      showToast(data.message || 'Error al guardar usuario.', true);
    }
  } catch (err) {
    showToast('Error de conexión con el servidor MySQL.', true);
  }
}

// Modal y copia al portapapeles para WhatsApp
function openShareCredentialsModal(user, plainPass, loginUrl) {
  const url = loginUrl || (window.location.origin + '/login');
  currentShareText = `👋 ¡Hola ${user.name}! Te damos la bienvenida a PachaDash (Ecosistema Pachabol).

Aquí tienes tus credenciales de acceso al sistema:
🌐 Enlace: ${url}
📧 Correo: ${user.email}
🔑 Contraseña Provisional: ${plainPass}

⚠️ Al iniciar sesión por primera vez, el sistema te solicitará obligatoriamente establecer tu nueva contraseña personal.`;

  document.getElementById('shareUserName').textContent = user.name;
  document.getElementById('shareUserEmail').textContent = user.email;
  document.getElementById('shareUserPass').textContent = plainPass;
  document.getElementById('shareUserUrl').textContent = url;
  
  openModal('shareCredentialsModal');
}

function copyWhatsAppInvite() {
  navigator.clipboard.writeText(currentShareText).then(() => {
    const btn = document.getElementById('btnCopyShare');
    const oldHtml = btn.innerHTML;
    btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> <span>¡Copiado!</span>`;
    btn.style.background = '#1da851';
    showToast('¡Texto copiado al portapapeles! Listo para pegar y enviar en WhatsApp.');
    setTimeout(() => {
      btn.innerHTML = oldHtml;
      btn.style.background = '#25D366';
    }, 2800);
  }).catch(() => {
    showToast('Error al copiar al portapapeles. Selecciona y copia manualmente.', true);
  });
}

// Abrir Modal de Edición
function openEditModal(id) {
  const user = pachaUsers.find(u => u.id === id);
  if (!user) return;

  document.getElementById('editUserId').value = user.id;
  document.getElementById('editNombres').value = user.nombres || user.name.split(' ')[0];
  document.getElementById('editApellidos').value = user.apellidos || user.name.split(' ').slice(1).join(' ');
  document.getElementById('editCargo').value = user.cargo || '';
  document.getElementById('editTelefono').value = user.telefono || '';
  document.getElementById('editEmail').value = user.email;
  document.getElementById('editRol').value = user.rol;
  document.getElementById('editEstado').value = user.estado || 'Activo';

  openModal('editUserModal');
}

// Guardar Cambios en MySQL
async function saveUserChanges(e) {
  e.preventDefault();
  const id = document.getElementById('editUserId').value;
  const nombres = document.getElementById('editNombres').value.trim();
  const apellidos = document.getElementById('editApellidos').value.trim();
  const cargo = document.getElementById('editCargo').value.trim();
  const telefono = document.getElementById('editTelefono').value.trim();
  const email = document.getElementById('editEmail').value.trim();
  const rol = document.getElementById('editRol').value;
  const estado = document.getElementById('editEstado').value;

  try {
    const res = await fetch(`/usuarios/${id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      body: JSON.stringify({ nombres, apellidos, cargo, telefono, email, rol, estado })
    });

    const data = await res.json();
    if (data.success) {
      closeModal('editUserModal');
      const idx = pachaUsers.findIndex(u => u.id == id);
      if (idx !== -1) {
        pachaUsers[idx] = data.user;
        handleSearchFilter();
      }
      showToast('¡Usuario actualizado con éxito en MySQL!');
    } else {
      showToast(data.message || 'Error al actualizar usuario.', true);
    }
  } catch (err) {
    showToast('Error de conexión.', true);
  }
}

// Restablecer Contraseña (Clave provisional)
async function triggerResetUserPassword(id) {
  const user = pachaUsers.find(u => u.id === id);
  const confirmed = await window.pachaSwalConfirm(
    'Restablecer Contraseña',
    `¿Restablecer la contraseña para <strong>${user.name}</strong>? Se le asignará una contraseña temporal obligatoria.`,
    'Sí, restablecer',
    false
  );
  if (!confirmed) return;

  try {
    const res = await fetch(`/usuarios/${id}/reset-password`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      }
    });

    const data = await res.json();
    if (data.success) {
      user.must_change_password = true;
      document.getElementById('resetModalMessage').textContent = `Contraseña restablecida para ${user.name}. El usuario deberá cambiarla en su próximo ingreso.`;
      document.getElementById('resetTempPassBadge').textContent = data.temp_password;
      openModal('resetModal');
      showToast('Contraseña restablecida con éxito.');
    }
  } catch (err) {
    showToast('Error al restablecer contraseña.', true);
  }
}

// Alternar 2FA
async function triggerToggleUser2FA(id) {
  try {
    const res = await fetch(`/usuarios/${id}/toggle-2fa`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      }
    });

    const data = await res.json();
    if (data.success) {
      const user = pachaUsers.find(u => u.id === id);
      if (user) {
        user.two_factor_enabled = data.two_factor_enabled;
        renderUsersTable();
      }
      showToast(data.message);
    }
  } catch (err) {
    showToast('Error al cambiar 2FA.', true);
  }
}

// Eliminar Usuario en MySQL
async function triggerDeleteUser(id) {
  const user = pachaUsers.find(u => u.id === id);
  const confirmed = await window.pachaSwalConfirm(
    'Eliminar Usuario',
    `¿Estás seguro de eliminar a <strong>${user.name}</strong> permanentemente de la base de datos?`,
    'Sí, eliminar',
    true
  );
  if (!confirmed) return;

  try {
    const res = await fetch(`/usuarios/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      }
    });

    const data = await res.json();
    if (data.success) {
      pachaUsers = pachaUsers.filter(u => u.id !== id);
      handleSearchFilter();
      showToast(data.message);
    }
  } catch (err) {
    showToast('Error al eliminar usuario.', true);
  }
}

// Inicializar tabla al cargar
document.addEventListener('DOMContentLoaded', () => {
  renderUsersTable();
});