let libelulaSystemsState = Array.isArray(window.PACHA_LIBELULA_SYSTEMS) && window.PACHA_LIBELULA_SYSTEMS.length
  ? window.PACHA_LIBELULA_SYSTEMS
  : [{
      key: 'recursos',
      name: 'Recursos Pachabol',
      badge: 'Tienda Activa',
      callback_url: 'https://recursos.pachabol.com/api/libelula/callback',
      url_retorno: 'https://recursos.pachabol.com/mi-perfil',
      expiration_hours: 48,
      is_active: true
    }];

function escapeAjustesHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function renderLibelulaSystemCards() {
  const grid = document.getElementById('libelulaSystemsCardsGrid');
  if (!grid) return;

  grid.innerHTML = libelulaSystemsState.map((sys, idx) => `
    <article class="libelula-sys-card" data-sys-index="${idx}">
      <div class="libelula-sys-card-head">
        <div>
          <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <strong class="libelula-sys-title">${escapeAjustesHtml(sys.name || 'Sistema')}</strong>
            <span class="ajustes-badge-pill">${escapeAjustesHtml(sys.badge || 'Sistema Integrado')}</span>
          </div>
          <small class="libelula-sys-key">Identificador interno: <code>${escapeAjustesHtml(sys.key)}</code></small>
        </div>
        <div style="display:flex; align-items:center; gap:8px;">
          <label class="libelula-sys-active-pill">
            <input type="checkbox" class="libelula-sys-active-chk" ${sys.is_active ? 'checked' : ''} onchange="updateLibelulaSystemField(${idx}, 'is_active', this.checked)" />
            <span>${sys.is_active ? 'Activo' : 'Pausado'}</span>
          </label>
          ${sys.key !== 'recursos' ? `
            <button type="button" class="btn-action-icon btn-action-delete" onclick="removeLibelulaSystemCard(${idx})" title="Eliminar sistema">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
            </button>
          ` : ''}
        </div>
      </div>

      <div class="libelula-sys-card-fields">
        <div>
          <label>Nombre del Sistema</label>
          <input type="text" value="${escapeAjustesHtml(sys.name || '')}" oninput="updateLibelulaSystemField(${idx}, 'name', this.value)" />
        </div>
        <div>
          <label>Vigencia de Deuda (horas)</label>
          <input type="number" min="1" max="720" value="${Number(sys.expiration_hours || 48)}" oninput="updateLibelulaSystemField(${idx}, 'expiration_hours', Number(this.value))" />
        </div>
        <div class="libelula-span-2">
          <label>Callback URL (<code>callback_url</code>)</label>
          <input type="url" value="${escapeAjustesHtml(sys.callback_url || '')}" placeholder="https://dominio.pachabol.com/api/libelula/callback" oninput="updateLibelulaSystemField(${idx}, 'callback_url', this.value)" />
        </div>
        <div class="libelula-span-2">
          <label>URL de Retorno (<code>url_retorno</code>)</label>
          <input type="url" value="${escapeAjustesHtml(sys.url_retorno || '')}" placeholder="https://dominio.pachabol.com/mi-perfil" oninput="updateLibelulaSystemField(${idx}, 'url_retorno', this.value)" />
        </div>
      </div>
    </article>
  `).join('');
}

window.updateLibelulaSystemField = function (idx, field, val) {
  if (!libelulaSystemsState[idx]) return;
  libelulaSystemsState[idx][field] = val;
  if (field === 'is_active') {
    renderLibelulaSystemCards();
  }
  if (field === 'name') {
    const titleEl = document.querySelector(`.libelula-sys-card[data-sys-index="${idx}"] .libelula-sys-title`);
    if (titleEl) titleEl.textContent = val || 'Sistema';
  }
};

window.removeLibelulaSystemCard = async function (idx) {
  const sys = libelulaSystemsState[idx];
  if (!sys || sys.key === 'recursos') return;
  const ok = typeof window.pachaSwalConfirm === 'function'
    ? await window.pachaSwalConfirm('Quitar Sistema', `¿Eliminar la configuración de rutas Libélula para <strong>${escapeAjustesHtml(sys.name)}</strong>?`, 'Sí, quitar', true)
    : confirm(`¿Eliminar ${sys.name}?`);
  if (!ok) return;
  libelulaSystemsState.splice(idx, 1);
  renderLibelulaSystemCards();
};

window.openAddLibelulaSystemModal = async function () {
  const presets = {
    pachalab: { key: 'pachalab', name: 'PachaLab', badge: 'Laboratorio / Cotizaciones', callback_url: 'https://pachalab.pachabol.com/api/libelula/callback', url_retorno: 'https://pachalab.pachabol.com/pago-confirmado' },
    pachacongress: { key: 'pachacongress', name: 'PachaCongress', badge: 'Eventos & Congresos', callback_url: 'https://congresos.pachabol.com/api/libelula/callback', url_retorno: 'https://congresos.pachabol.com/mi-entrada' },
    principal: { key: 'principal', name: 'Pachabol Principal', badge: 'Portal Principal', callback_url: 'https://pachabol.com/api/libelula/callback', url_retorno: 'https://pachabol.com/gracias' },
    custom: { key: '', name: '', badge: 'Sistema Personalizado', callback_url: '', url_retorno: '' }
  };

  const { value: formValues } = await Swal.fire({
    title: 'Agregar Sistema a Libélula',
    html: `
      <div style="text-align:left; display:grid; gap:10px; margin-top:8px;">
        <label style="font-size:12px; font-weight:700; color:#273b43;">Plantilla de Sistema</label>
        <select id="swalSysPreset" class="pacha-swal-input" style="width:100%;" onchange="
          const p = (${JSON.stringify(presets)})[this.value] || {};
          document.getElementById('swalSysName').value = p.name || '';
          document.getElementById('swalSysKey').value = p.key || '';
          document.getElementById('swalSysCallback').value = p.callback_url || '';
          document.getElementById('swalSysRetorno').value = p.url_retorno || '';
        ">
          <option value="pachalab">PachaLab (pachalab.pachabol.com)</option>
          <option value="pachacongress">PachaCongress (congresos.pachabol.com)</option>
          <option value="principal">Pachabol Principal (pachabol.com)</option>
          <option value="custom">Otro Sistema Personalizado</option>
        </select>
        <label style="font-size:12px; font-weight:700; color:#273b43;">Nombre del Sistema *</label>
        <input id="swalSysName" class="pacha-swal-input" style="width:100%;" value="${presets.pachalab.name}" placeholder="Ej. PachaLab" />
        <label style="font-size:12px; font-weight:700; color:#273b43;">Identificador único (slug)</label>
        <input id="swalSysKey" class="pacha-swal-input" style="width:100%;" value="${presets.pachalab.key}" placeholder="Ej. pachalab" />
        <label style="font-size:12px; font-weight:700; color:#273b43;">Callback URL</label>
        <input id="swalSysCallback" class="pacha-swal-input" style="width:100%;" value="${presets.pachalab.callback_url}" />
        <label style="font-size:12px; font-weight:700; color:#273b43;">URL de Retorno</label>
        <input id="swalSysRetorno" class="pacha-swal-input" style="width:100%;" value="${presets.pachalab.url_retorno}" />
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Agregar Card',
    cancelButtonText: 'Cancelar',
    customClass: {
      popup: 'pacha-swal-popup',
      title: 'pacha-swal-title',
      htmlContainer: 'pacha-swal-html',
      confirmButton: 'pacha-swal-confirm',
      cancelButton: 'pacha-swal-cancel',
      actions: 'pacha-swal-actions'
    },
    buttonsStyling: false,
    reverseButtons: true,
    preConfirm: () => {
      const name = document.getElementById('swalSysName')?.value.trim();
      const rawKey = document.getElementById('swalSysKey')?.value.trim() || name;
      const key = String(rawKey || '').toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '');
      if (!name || !key) {
        Swal.showValidationMessage('Ingresa el nombre e identificador del sistema.');
        return false;
      }
      if (libelulaSystemsState.some(s => s.key === key)) {
        Swal.showValidationMessage(`Ya existe una card configurada para "${key}".`);
        return false;
      }
      const presetKey = document.getElementById('swalSysPreset')?.value || 'custom';
      return {
        key,
        name,
        badge: (presets[presetKey] && presets[presetKey].badge) || 'Sistema Integrado',
        callback_url: document.getElementById('swalSysCallback')?.value.trim() || '',
        url_retorno: document.getElementById('swalSysRetorno')?.value.trim() || '',
        expiration_hours: 48,
        is_active: true
      };
    }
  });

  if (formValues) {
    libelulaSystemsState.push(formValues);
    renderLibelulaSystemCards();
    if (typeof window.pachaSwalToast === 'function') {
      window.pachaSwalToast('info', `Card "${formValues.name}" agregada. Haz clic en Guardar Ajustes.`);
    }
  }
};

function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
}

function applySwitchVisualState(elem, isOn) {
  if (!elem) return;
  elem.setAttribute('data-checked', isOn ? '1' : '0');
  elem.style.justifyContent = isOn ? 'flex-end' : 'flex-start';
  elem.style.background = isOn ? 'var(--navy)' : '#ccdada';
}

function toggleSettingSwitch(elem) {
  const curr = elem.getAttribute('data-checked') === '1';
  applySwitchVisualState(elem, !curr);
}

function getSwitchState(id) {
  const el = document.getElementById(id);
  return el ? el.getAttribute('data-checked') === '1' : false;
}

function toggleSecretInput(btn, inputId) {
  const inp = document.getElementById(inputId);
  if (!inp) return;
  const isPass = inp.type === 'password';
  inp.type = isPass ? 'text' : 'password';
  btn.style.color = isPass ? 'var(--navy)' : 'var(--muted)';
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
  document.querySelectorAll('.toggle-switch-ui[data-checked]').forEach(sw => {
    applySwitchVisualState(sw, sw.getAttribute('data-checked') === '1');
  });

  try {
    const savedTab = localStorage.getItem('pachaAjustesTab') || 'sec-general';
    const btn = document.querySelector(`.setting-tab-btn[onclick*="${savedTab}"]`);
    if (btn) {
      switchSettingsSection(btn, savedTab);
    }
  } catch (e) {}
  document.documentElement.classList.remove('pacha-hydrating-ajustes');
});

function collectAjustesPayload() {
  const rawRate = String(document.getElementById('set_usd_exchange_rate')?.value ?? '').replace(',', '.').trim();
  const parsedRate = Number(rawRate);

  return {
    platform_name: document.getElementById('set_platform_name')?.value || 'PachaDash',
    ecosystem_name: document.getElementById('set_ecosystem_name')?.value || 'Pachabol Ecosistema Integral',
    timezone: document.getElementById('set_timezone')?.value || 'America/La_Paz',
    maintenance_mode: getSwitchState('sw_maintenance_mode'),
    default_currency: document.getElementById('set_default_currency')?.value || 'BOB',
    currency_bob_enabled: getSwitchState('sw_currency_bob_enabled'),
    currency_usd_enabled: getSwitchState('sw_currency_usd_enabled'),
    usd_exchange_rate: Number.isFinite(parsedRate) && parsedRate > 0 ? parsedRate : 6.96,

    require_2fa: getSwitchState('sw_require_2fa'),
    session_timeout_minutes: Number(document.getElementById('set_session_timeout_minutes')?.value || 30),

    pachalab_api_key: document.getElementById('set_pachalab_api_key')?.value || '',
    aws_s3_bucket: document.getElementById('set_aws_s3_bucket')?.value || '',

    bunny_enabled: getSwitchState('sw_bunny_enabled'),
    bunny_storage_zone: document.getElementById('set_bunny_storage_zone')?.value || 'pachabol-drive',
    bunny_api_key: document.getElementById('set_bunny_api_key')?.value || '',
    bunny_storage_host: document.getElementById('set_bunny_storage_host')?.value || 'https://storage.bunnycdn.com',
    bunny_base_path: document.getElementById('set_bunny_base_path')?.value || 'PachaDash',
    bunny_cdn_url: document.getElementById('set_bunny_cdn_url')?.value || '',
    bunny_cdn_token_key: document.getElementById('set_bunny_cdn_token_key')?.value || '',
    bunny_cdn_token_ttl: Number(document.getElementById('set_bunny_cdn_token_ttl')?.value || 3600),

    libelula_enabled: getSwitchState('sw_libelula_enabled'),
    libelula_environment: document.getElementById('set_libelula_environment')?.value || 'sandbox',
    libelula_api_url: document.getElementById('set_libelula_api_url')?.value || 'https://api.libelula.bo',
    libelula_appkey: document.getElementById('set_libelula_appkey')?.value || '',
    libelula_moneda: document.getElementById('set_libelula_moneda')?.value || 'BOB',
    libelula_systems: libelulaSystemsState,
    libelula_emite_factura: getSwitchState('sw_libelula_emite_factura'),
    libelula_tipo_factura: document.getElementById('set_libelula_tipo_factura')?.value || 'Servicios',
    libelula_codigo_documento_sector: document.getElementById('set_libelula_codigo_documento_sector')?.value || '1',
    libelula_codigo_punto_venta: document.getElementById('set_libelula_codigo_punto_venta')?.value || '',
    libelula_actividad_economica: document.getElementById('set_libelula_actividad_economica')?.value || '',
    libelula_codigo_producto_sin: document.getElementById('set_libelula_codigo_producto_sin')?.value || '',

    paypal_enabled: getSwitchState('sw_paypal_enabled'),
    paypal_environment: document.getElementById('set_paypal_environment')?.value || 'sandbox',
    paypal_client_id: document.getElementById('set_paypal_client_id')?.value || '',
    paypal_client_secret: document.getElementById('set_paypal_client_secret')?.value || '',
    paypal_webhook_id: document.getElementById('set_paypal_webhook_id')?.value || '',
    paypal_brand_name: document.getElementById('set_paypal_brand_name')?.value || 'Recursos Pachabol',

    notify_quotes: getSwitchState('sw_notify_quotes'),
    notify_payments: getSwitchState('sw_notify_payments'),
    notify_security: getSwitchState('sw_notify_security'),
    mail_from_address: document.getElementById('set_mail_from_address')?.value || '',
    mail_from_name: document.getElementById('set_mail_from_name')?.value || '',
    mail_notify_recipient: document.getElementById('set_mail_notify_recipient')?.value || '',
    mail_host: document.getElementById('set_mail_host')?.value || '',
    mail_port: Number(document.getElementById('set_mail_port')?.value || 465),
    mail_encryption: document.getElementById('set_mail_encryption')?.value || 'ssl',
    mail_username: document.getElementById('set_mail_username')?.value || '',
    mail_password: document.getElementById('set_mail_password')?.value || ''
  };
}

function refreshSecretHints(settings) {
  if (!settings) return;

  const defCurrEl = document.getElementById('set_default_currency');
  if (defCurrEl && settings.default_currency) {
    defCurrEl.value = settings.default_currency;
  }
  const bobSw = document.getElementById('sw_currency_bob_enabled');
  if (bobSw && typeof settings.currency_bob_enabled === 'boolean') {
    applySwitchVisualState(bobSw, settings.currency_bob_enabled);
  }
  const usdSw = document.getElementById('sw_currency_usd_enabled');
  if (usdSw && typeof settings.currency_usd_enabled === 'boolean') {
    applySwitchVisualState(usdSw, settings.currency_usd_enabled);
  }
  const rateEl = document.getElementById('set_usd_exchange_rate');
  if (rateEl && settings.usd_exchange_rate !== undefined && settings.usd_exchange_rate !== null) {
    rateEl.value = Number(settings.usd_exchange_rate).toFixed(2);
  }

  const badge = document.getElementById('libelulaStatusBadge');
  const appHint = document.getElementById('libelulaAppKeySavedHint');
  const appInp = document.getElementById('set_libelula_appkey');
  if (appInp) appInp.value = '';

  if (settings.has_libelula_appkey) {
    if (badge) {
      badge.classList.remove('is-warn');
      badge.textContent = '✓ AppKey en Base de Datos';
    }
    if (appHint) {
      appHint.style.display = 'inline-flex';
      appHint.textContent = `🔒 AppKey configurada en base de datos (${settings.libelula_appkey_masked})`;
    }
    if (appInp) {
      appInp.placeholder = `Guardada en BD (${settings.libelula_appkey_masked}) — deja vacío para mantener`;
    }
  }

  const mailHint = document.getElementById('mailPassSavedHint');
  const mailInp = document.getElementById('set_mail_password');
  if (mailInp) mailInp.value = '';
  if (settings.has_mail_password && mailHint) {
    mailHint.style.display = 'inline-flex';
    mailHint.textContent = `🔒 Contraseña SMTP guardada en base de datos (${settings.mail_password_masked})`;
    if (mailInp) {
      mailInp.placeholder = `Guardada en BD (${settings.mail_password_masked}) — deja vacío para mantener`;
    }
  }

  const apiInp = document.getElementById('set_pachalab_api_key');
  if (apiInp) apiInp.value = '';

  const bunnyBadge = document.getElementById('bunnyStatusBadge');
  const bunnyGeneralBadge = document.getElementById('bunnyGeneralShortcutBadge');
  const bunnyHint = document.getElementById('bunnyKeySavedHint');
  const bunnyInp = document.getElementById('set_bunny_api_key');
  if (bunnyInp) bunnyInp.value = '';
  if (settings.has_bunny_api_key) {
    if (bunnyBadge) {
      bunnyBadge.classList.remove('is-warn');
      bunnyBadge.textContent = '✓ AccessKey en Base de Datos';
    }
    if (bunnyHint) {
      bunnyHint.style.display = 'inline-flex';
      bunnyHint.textContent = `🔒 AccessKey guardada en BD (${settings.bunny_api_key_masked})`;
    }
    if (bunnyInp) {
      bunnyInp.placeholder = `Guardada en BD (${settings.bunny_api_key_masked}) — deja vacío para mantener`;
    }
  }
  if (bunnyGeneralBadge) {
    const activeBunny = Boolean(settings.has_bunny_api_key && settings.bunny_enabled);
    bunnyGeneralBadge.classList.toggle('is-warn', !activeBunny);
    bunnyGeneralBadge.textContent = activeBunny
      ? `✓ Activo (${settings.bunny_storage_zone || 'pachabol-drive'})`
      : 'Pendiente de configurar';
  }

  const cdnTokenHint = document.getElementById('bunnyCdnTokenSavedHint');
  const cdnTokenInp = document.getElementById('set_bunny_cdn_token_key');
  if (cdnTokenInp) cdnTokenInp.value = '';
  if (settings.has_bunny_cdn_token_key) {
    if (cdnTokenHint) {
      cdnTokenHint.style.display = 'inline-flex';
      cdnTokenHint.textContent = `🔒 Token Key guardada en BD (${settings.bunny_cdn_token_key_masked})`;
    }
    if (cdnTokenInp) {
      cdnTokenInp.placeholder = `Guardada en BD (${settings.bunny_cdn_token_key_masked}) — deja vacío para mantener`;
    }
  }

  const paypalBadge = document.getElementById('paypalStatusBadge');
  const paypalHint = document.getElementById('paypalSecretSavedHint');
  const paypalSecretInp = document.getElementById('set_paypal_client_secret');
  if (paypalSecretInp) paypalSecretInp.value = '';
  if (settings.has_paypal_client_secret && settings.paypal_client_id) {
    if (paypalBadge) {
      paypalBadge.classList.remove('is-warn');
      paypalBadge.textContent = '✓ Credenciales PayPal en BD';
    }
  }
  if (settings.has_paypal_client_secret) {
    if (paypalHint) {
      paypalHint.style.display = 'inline-flex';
      paypalHint.textContent = `🔒 Client Secret guardado en BD (${settings.paypal_client_secret_masked})`;
    }
    if (paypalSecretInp) {
      paypalSecretInp.placeholder = `Guardada en BD (${settings.paypal_client_secret_masked}) — deja vacío para mantener`;
    }
  }

  if (Array.isArray(settings.libelula_systems) && settings.libelula_systems.length) {
    libelulaSystemsState = settings.libelula_systems;
    renderLibelulaSystemCards();
  }
}

async function saveAjustesSettings() {
  const payload = collectAjustesPayload();

  if (typeof window.pachaSwalLoading === 'function') {
    window.pachaSwalLoading('Guardando Ajustes...', 'Persistiendo configuración de Libélula y Notificaciones en MySQL (sin tocar .env)');
  }

  try {
    const res = await fetch('/api/ajustes/save', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    const data = await res.json();
    if (!res.ok || data.status !== 'success') {
      const msg = data.message || 'Verifica los campos ingresados.';
      if (typeof window.pachaSwalError === 'function') {
        window.pachaSwalError('No se pudo guardar', msg);
      }
      return;
    }

    refreshSecretHints(data.settings);
    if (typeof window.pachaSwalSuccess === 'function') {
      window.pachaSwalSuccess('¡Ajustes Guardados en BD!', data.message, { timer: 4200, autoClose: true });
    }
  } catch (err) {
    if (typeof window.pachaSwalError === 'function') {
      window.pachaSwalError('Error de Conexión', 'No se pudo comunicar con el servidor para guardar los ajustes.');
    }
  }
}

window.saveSettingsToast = saveAjustesSettings;

async function testLibelulaConnectionBtn() {
  const payload = {
    libelula_appkey: document.getElementById('set_libelula_appkey')?.value || '',
    libelula_api_url: document.getElementById('set_libelula_api_url')?.value || 'https://api.libelula.bo'
  };

  if (typeof window.pachaSwalLoading === 'function') {
    window.pachaSwalLoading('Probando Libélula...', 'Consultando /rest/deuda/consultar_pagos con el appkey de base de datos');
  }

  try {
    const res = await fetch('/api/ajustes/libelula/test', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (res.ok && data.status === 'success') {
      window.pachaSwalSuccess('¡Conexión Exitosa con Libélula!', data.message);
    } else {
      window.pachaSwalError('Respuesta de Libélula', data.message || 'No se pudo validar el AppKey con Libélula.');
    }
  } catch (err) {
    window.pachaSwalError('Error de Red', 'No se pudo contactar con el endpoint de prueba de Libélula.');
  }
}

window.copyPaypalWebhookUrl = function () {
  const inp = document.getElementById('set_paypal_webhook_url_readonly');
  if (!inp) return;
  const url = inp.value;
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(url);
  } else {
    inp.select();
    document.execCommand('copy');
  }
  if (typeof window.pachaSwalSuccess === 'function') {
    window.pachaSwalSuccess('URL Copiada', `Se copió ${url} para pegarla en PayPal Developer.`, { timer: 2600, autoClose: true });
  }
};

async function testPayPalConnectionBtn() {
  const payload = {
    paypal_environment: document.getElementById('set_paypal_environment')?.value || 'sandbox',
    paypal_client_id: document.getElementById('set_paypal_client_id')?.value || '',
    paypal_client_secret: document.getElementById('set_paypal_client_secret')?.value || ''
  };

  if (typeof window.pachaSwalLoading === 'function') {
    window.pachaSwalLoading('Probando PayPal...', 'Solicitando token OAuth2 (/v1/oauth2/token) con tus credenciales');
  }

  try {
    const res = await fetch('/api/ajustes/paypal/test', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (res.ok && data.status === 'success') {
      window.pachaSwalSuccess('¡Conexión Exitosa con PayPal!', data.message);
    } else {
      window.pachaSwalError('Respuesta de PayPal', data.message || 'No se pudieron validar las credenciales de PayPal.');
    }
  } catch (err) {
    window.pachaSwalError('Error de Red', 'No se pudo contactar con el endpoint de prueba de PayPal.');
  }
}

async function testBunnyConnectionBtn() {
  const payload = {
    bunny_storage_zone: document.getElementById('set_bunny_storage_zone')?.value || '',
    bunny_api_key: document.getElementById('set_bunny_api_key')?.value || '',
    bunny_storage_host: document.getElementById('set_bunny_storage_host')?.value || 'https://storage.bunnycdn.com',
    bunny_base_path: document.getElementById('set_bunny_base_path')?.value || 'PachaDash'
  };

  if (typeof window.pachaSwalLoading === 'function') {
    window.pachaSwalLoading('Probando Bunny.net...', `Conectando con Storage Zone "${payload.bunny_storage_zone || 'pachabol-drive'}"`);
  }

  try {
    const res = await fetch('/api/ajustes/bunny/test', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (res.ok && data.status === 'success') {
      window.pachaSwalSuccess('¡Conexión Exitosa con Bunny.net!', data.message);
    } else {
      window.pachaSwalError('Error en Bunny.net', data.message || 'No se pudo conectar con la Storage Zone.');
    }
  } catch (err) {
    window.pachaSwalError('Error de Red', 'No se pudo contactar con el endpoint de prueba de Bunny.net.');
  }
}

async function testNotificationMailBtn() {
  const defaultDest = document.getElementById('set_mail_notify_recipient')?.value || document.getElementById('set_mail_from_address')?.value || '';
  const result = await Swal.fire({
    title: 'Enviar Correo de Prueba',
    html: '<div class="pacha-swal-body-text">Se usará la configuración SMTP guardada en la base de datos (sin modificar .env).</div>',
    input: 'email',
    inputValue: defaultDest,
    inputPlaceholder: 'correo@destino.com',
    showCancelButton: true,
    confirmButtonText: 'Enviar Prueba',
    cancelButtonText: 'Cancelar',
    customClass: {
      popup: 'pacha-swal-popup',
      title: 'pacha-swal-title',
      htmlContainer: 'pacha-swal-html',
      confirmButton: 'pacha-swal-confirm',
      cancelButton: 'pacha-swal-cancel',
      input: 'pacha-swal-input',
      actions: 'pacha-swal-actions'
    },
    buttonsStyling: false,
    reverseButtons: true
  });

  if (!result.isConfirmed || !result.value) return;

  window.pachaSwalLoading('Enviando Correo de Prueba...', `Enviando mensaje a ${result.value} usando la configuración SMTP de MySQL`);

  try {
    const res = await fetch('/api/ajustes/notifications/test-mail', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        test_email: result.value,
        mail_from_address: document.getElementById('set_mail_from_address')?.value || '',
        mail_from_name: document.getElementById('set_mail_from_name')?.value || '',
        mail_host: document.getElementById('set_mail_host')?.value || '',
        mail_port: Number(document.getElementById('set_mail_port')?.value || 465),
        mail_encryption: document.getElementById('set_mail_encryption')?.value || 'ssl',
        mail_username: document.getElementById('set_mail_username')?.value || '',
        mail_password: document.getElementById('set_mail_password')?.value || ''
      })
    });
    const data = await res.json();
    if (res.ok && data.status === 'success') {
      window.pachaSwalSuccess('¡Correo Enviado!', data.message);
    } else {
      window.pachaSwalError('Error al Enviar Correo', data.message || 'Verifica tus credenciales SMTP guardadas en BD.');
    }
  } catch (err) {
    window.pachaSwalError('Error de Red', 'No se pudo completar el envío de prueba.');
  }
}
