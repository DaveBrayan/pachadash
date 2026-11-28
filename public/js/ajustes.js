function toggleSettingSwitch(elem) {
  const isRight = elem.style.justifyContent === 'flex-start';
  elem.style.justifyContent = isRight ? 'flex-end' : 'flex-start';
  elem.style.background = isRight ? 'var(--navy)' : '#ccdada';
}

function switchSettingsSection(btn, secId) {
  try { localStorage.setItem('pachaAjustesTab', secId); } catch (e) {}
  document.querySelectorAll('.setting-tab-btn').forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');

  document.querySelectorAll('.settings-card-panel').forEach(panel => {
    panel.classList.remove('active');
  });

  const target = document.getElementById(secId);
  if (target) {
    target.classList.add('active');
  }
}

document.addEventListener('DOMContentLoaded', () => {
  try {
    const savedTab = localStorage.getItem('pachaAjustesTab') || 'sec-general';
    const btn = document.querySelector(`.setting-tab-btn[onclick*="${savedTab}"]`);
    if (btn) {
      switchSettingsSection(btn, savedTab);
    }
  } catch (e) {}
  document.documentElement.classList.remove('pacha-hydrating-ajustes');
});

function saveSettingsToast() {
  if (typeof window.pachaSwalSuccess === 'function') {
    window.pachaSwalSuccess('¡Ajustes Guardados!', 'Los ajustes generales de PachaDash han sido guardados y sincronizados con éxito.');
  } else {
    Swal.fire({
      icon: 'success',
      title: '¡Ajustes Guardados!',
      text: 'Los ajustes generales de PachaDash han sido guardados y sincronizados con éxito.',
      confirmButtonColor: '#06454a'
    });
  }
}
