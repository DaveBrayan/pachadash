/* ========================================================
   RECURSOS PACHABOL CMS — PANEL DE CONTROL, CATEGORÍAS Y WIZARD POR STEPS
   ======================================================== */

(function () {
  let recCategoriesCache = [];
  let recProductsCache = [];
  let recFilteredProductsCache = [];
  let recProductsPage = 1;
  let recEditingProductObj = null;
  let recFaqsState = [];
  let recCouponsCache = [];
  let recDiscountsCache = [];
  let recCouponsPage = 1;
  let recDiscountsPage = 1;

  // Estado del Wizard de Producto (5 Steps)
  let recWizardStep = 1;
  let recSlugManual = false;
  let recCatSlugManual = false;
  let recWizardFeatures = [];
  let recWizardGallery = [];
  let recWizardModules = [];
  let recWizardFolders = [];
  let recBunnyState = { configured: false, enabled: false, rootPath: '', targetPath: '' };
  let recDrivePathNames = [];
  let recDriveViewMode = 'grid';

  const __initialRecUrlParams = new URLSearchParams(window.location.search);
  const __initialEditorProd = (__initialRecUrlParams.get('sys') === 'recursos' && __initialRecUrlParams.get('tab') === 'productos')
    ? __initialRecUrlParams.get('prod')
    : null;
  let __isHydratingInitialEditor = Boolean(__initialEditorProd);

  function csrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  function escapeRecHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function slugifyRec(text) {
    return String(text || '')
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '');
  }

  function resolveRecAssetUrl(src) {
    const clean = String(src || '').trim();
    if (!clean) return '/api/recursos/asset-preview/images/card-syso-pro.jpg';
    if (clean.startsWith('http://') || clean.startsWith('https://') || clean.startsWith('/uploads/') || clean.startsWith('/api/')) {
      return clean;
    }
    return '/api/recursos/asset-preview/' + clean.replace(/^\/+/, '');
  }

  const REC_SVG_EDIT = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>';
  const REC_SVG_TRASH = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>';
  const REC_SVG_COPY = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>';
  const REC_SVG_EYE = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>';
  const REC_SVG_ZAP = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>';
  const REC_SVG_LEFT = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>';
  const REC_SVG_RIGHT = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>';
  const REC_SVG_CLOSE = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
  const REC_SVG_MAIL = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>';
  const REC_SVG_KEY = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 2-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>';
  const REC_SVG_EXT = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>';
  const REC_SVG_CHECK = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>';
  const REC_SVG_DOWNLOAD = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>';
  const REC_SVG_PACKAGE = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>';

  let recSalesCache = [];
  let recClientsCache = [];
  let recCommunityCache = [];
  let recSalesPage = 1;
  let recClientsPage = 1;
  let recCommunityPage = 1;

  function notifyRec(msg, type = 'success') {
    if (typeof window.pachaSwalToast === 'function' && typeof Swal !== 'undefined') {
      const icon = type === 'error' ? 'error' : (type === 'info' ? 'info' : 'success');
      window.pachaSwalToast(icon, msg);
      return;
    }
    if (typeof showPachaToast === 'function') {
      showPachaToast(msg, type);
    }
  }

  function alertRecSuccess(title, msg = '') {
    if (typeof window.pachaSwalSuccess === 'function' && typeof Swal !== 'undefined') {
      return window.pachaSwalSuccess(title, escapeRecHtml(msg), { timer: 3600, autoClose: true });
    }
    notifyRec(msg || title, 'success');
  }

  function alertRecError(title, msg = '') {
    if (typeof window.pachaSwalError === 'function' && typeof Swal !== 'undefined') {
      return window.pachaSwalError(title, escapeRecHtml(msg));
    }
    notifyRec(msg || title, 'error');
  }

  async function confirmRec(title, messageHtml, confirmText = 'Sí, eliminar', isDanger = true) {
    if (typeof window.pachaSwalConfirm === 'function' && typeof Swal !== 'undefined') {
      return await window.pachaSwalConfirm(title, messageHtml, confirmText, isDanger);
    }
    return window.confirm(title + '\n' + String(messageHtml || '').replace(/<[^>]*>/g, ''));
  }

  // ========================================================
  // 1. NAVEGACIÓN ENTRE SUB-PANELES DE RECURSOS PACHABOL
  // ========================================================
  window.switchRecursosTab = function (tabName) {
    const valid = ['resumen', 'edicion', 'categorias', 'productos', 'marketing', 'ventas', 'comunidad', 'clientes'];
    const target = valid.includes(tabName) ? tabName : 'resumen';

    try {
      localStorage.setItem('recursosActiveTab', target);
      const url = new URL(window.location.href);
      url.searchParams.set('sys', 'recursos');
      url.searchParams.set('tab', target);
      if (!__isHydratingInitialEditor) {
        url.searchParams.delete('prod');
        url.searchParams.delete('step');
        url.searchParams.delete('drive');
      }
      window.history.replaceState({}, '', url.toString());
    } catch (e) {}

    document.querySelectorAll('#sidebar-recursos-cluster .capsule-icon-item[data-rec-tab]').forEach(el => {
      el.classList.toggle('active', el.getAttribute('data-rec-tab') === target);
    });
    document.querySelectorAll('.rec-cms-panel').forEach(panel => {
      panel.classList.toggle('active', panel.id === 'recursos-panel-' + target);
    });
    const topHdr = document.querySelector('#tabview-recursos .rec-cms-header-card');
    if (topHdr) topHdr.style.display = '';

    const headerMeta = {
      resumen: {
        icon: '📊',
        title: 'Recursos Pachabol — Resumen General',
        desc: 'Métricas del catálogo, distribución de categorías y accesos rápidos de edición'
      },
      edicion: {
        icon: '📝',
        title: 'Editar Página — Recursos Pachabol',
        desc: 'Administra Hero, estadísticas, sección por qué elegirnos, FAQs, tienda y contactos'
      },
      categorias: {
        icon: '🏷️',
        title: 'Categorías de Recursos Pachabol',
        desc: 'Crea, organiza y configura las categorías del catálogo técnico'
      },
      productos: {
        icon: '📦',
        title: 'Productos y Recursos Digitales',
        desc: 'Gestiona productos con detalle desplegable, contenido, imágenes, precios y carpetas descargables'
      },
      marketing: {
        icon: '📣',
        title: 'Marketing — Cupones y Descuentos',
        desc: 'Administra cupones paginados con límites de uso y descuentos para categorías o productos específicos'
      },
      ventas: {
        icon: '🛍️',
        title: 'Ventas y Pedidos — Recursos Pachabol',
        desc: 'Revisa los recursos adquiridos en cada orden, verifica pagos Libélula y reenvía comprobantes por correo'
      },
      comunidad: {
        icon: '🤝',
        title: 'Aportes de la Comunidad — Moderación',
        desc: 'Revisa, descarga y aprueba o rechaza los recursos gratuitos enviados por los usuarios'
      },
      clientes: {
        icon: '👥',
        title: 'Clientes — Recursos Pachabol',
        desc: 'Consulta todos los datos de compradores, restablece contraseñas o gestiona cuentas registradas'
      }
    };

    const meta = headerMeta[target] || headerMeta.resumen;
    const hIcon = document.getElementById('recHeaderIcon');
    const hTitle = document.getElementById('recHeaderTitle');
    const hDesc = document.getElementById('recHeaderDesc');
    if (hIcon) hIcon.textContent = meta.icon;
    if (hTitle) hTitle.textContent = meta.title;
    if (hDesc) hDesc.textContent = meta.desc;

    if (target === 'resumen') loadRecursosDashboardStats();
    if (target === 'edicion') loadRecursosPageContent();
    if (target === 'categorias') loadRecursosCategories();
    if (target === 'productos') {
      if (!recCategoriesCache.length) loadRecursosCategories();
      loadRecursosProducts();
    }
    if (target === 'marketing') {
      if (!recCategoriesCache.length) loadRecursosCategories();
      if (!recProductsCache.length) loadRecursosProducts();
      loadRecursosCoupons(1);
      loadRecursosDiscounts(1);
    }
    if (target === 'ventas') {
      loadRecursosSales(1);
    }
    if (target === 'comunidad') {
      loadRecursosCommunity(1);
    }
    if (target === 'clientes') {
      loadRecursosClients(1);
    }
  };

  window.switchRecursosPageTab = function (pageKey) {
    document.querySelectorAll('.rec-page-tab-btn[data-rec-page]').forEach(btn => {
      btn.classList.toggle('active', btn.getAttribute('data-rec-page') === pageKey);
    });
    document.querySelectorAll('.rec-page-editor-view').forEach(view => {
      view.classList.toggle('active', view.id === 'rec-editor-' + pageKey);
    });
  };

  // ========================================================
  // 2. RESUMEN / DASHBOARD STATS
  // ========================================================
  window.loadRecursosDashboardStats = async function () {
    try {
      const res = await fetch('/api/recursos/dashboard-stats');
      if (!res.ok) return;
      const data = await res.json();
      const k = data.kpis || {};

      const setTxt = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
      setTxt('recKpiProducts', String(k.total_products ?? 0));
      setTxt('recKpiProductsSub', `${k.active_products ?? 0} activos en tienda`);
      setTxt('recKpiCategories', String(k.active_categories ?? 0));
      setTxt('recKpiCategoriesSub', `${k.total_categories ?? 0} totales registradas`);
      setTxt('recKpiFeatured', String(k.featured_products ?? 0));
      setTxt('recKpiFiles', String(k.total_files ?? 0));
      setTxt('recKpiFoldersSub', `${k.total_folders ?? 0} carpetas · ${k.total_modules ?? 0} módulos`);

      const barsEl = document.getElementById('recCategoryBarsContainer');
      if (barsEl) {
        const stats = data.category_stats || [];
        const total = Math.max(1, Number(k.total_products || 1));
        const colors = ['#06454a', '#168d08', '#16b7c1', '#6366f1'];
        barsEl.innerHTML = stats.map((st, idx) => {
          const pct = Math.round(((st.products_count || 0) / total) * 100);
          return `
            <div>
              <div class="ux-hbar-head">
                <span>${escapeRecHtml(st.name)} (${st.products_count})</span>
                <strong>${pct}%</strong>
              </div>
              <div class="ux-hbar-track">
                <div class="ux-hbar-fill" style="width:${pct}%; background:${colors[idx % colors.length]};"></div>
              </div>
            </div>
          `;
        }).join('') || '<div style="font-size:12px; color:var(--muted);">Sin categorías registradas.</div>';
      }

      const tbody = document.getElementById('recRecentProductsTbody');
      if (tbody) {
        const recent = data.recent_products || [];
        tbody.innerHTML = recent.map(p => {
          const img = (p.gallery && p.gallery[0] && p.gallery[0].src) ? p.gallery[0].src : 'images/card-syso-pro.jpg';
          return `
            <tr>
              <td>
                <div style="display:flex; align-items:center; gap:10px;">
                  <img src="${escapeRecHtml(resolveRecAssetUrl(img))}" alt="" style="width:40px; height:40px; border-radius:8px; object-fit:cover; border:1px solid #d9eaec;" />
                  <div>
                    <strong style="font-size:13px; color:var(--ink);">${escapeRecHtml(p.title)}</strong>
                    <div style="font-size:11px; color:var(--muted);">${escapeRecHtml(p.slug)}</div>
                  </div>
                </div>
              </td>
              <td><span class="tag-badge tag-green">${escapeRecHtml(p.category_label)}</span></td>
              <td><strong>Bs. ${Number(p.price_bob || 0).toFixed(2)}</strong></td>
              <td>${p.featured ? '<span class="tag-badge tag-green">⭐ Destacado</span>' : '<span class="tag-badge" style="background:#eef4f6; color:#526783;">Estándar</span>'}</td>
              <td style="text-align:right;">
                <div class="actions-buttons-cell">
                  <button type="button" class="btn-action-icon" title="Gestionar producto" onclick="openModalRecursosProducto(${p.id})">
                    ${REC_SVG_EDIT}
                  </button>
                </div>
              </td>
            </tr>
          `;
        }).join('');
      }
    } catch (e) {
      console.warn('Error cargando resumen de Recursos:', e);
    }
  };

  // ========================================================
  // 3. EDICIÓN DE PÁGINA (HOME, TIENDA/CUPONES, CONTACTOS)
  // ========================================================
  window.updateRecPreviewImg = function (inputId, imgId) {
    const inp = document.getElementById(inputId);
    const img = document.getElementById(imgId);
    if (inp && img) {
      img.src = resolveRecAssetUrl(inp.value);
    }
  };

  window.uploadRecursosImageFile = async function (fileInput, targetInputId, targetImgId) {
    const file = fileInput && fileInput.files ? fileInput.files[0] : null;
    if (!file) return;
    const fd = new FormData();
    fd.append('image', file);

    try {
      const res = await fetch('/api/recursos/upload-image', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken() },
        body: fd
      });
      const data = await res.json();
      if (!res.ok || data.status !== 'success') {
        notifyRec(data.message || 'No se pudo subir la imagen.', 'error');
        return;
      }
      const inp = document.getElementById(targetInputId);
      const img = document.getElementById(targetImgId);
      if (inp) inp.value = data.url;
      if (img) img.src = data.url;
      notifyRec('Imagen subida correctamente.', 'success');
    } catch (e) {
      notifyRec('Error de red al subir la imagen.', 'error');
    }
  };

  function renderRecFaqsEditor() {
    const box = document.getElementById('recFaqsEditorList');
    if (!box) return;
    box.innerHTML = recFaqsState.map((faq, idx) => `
      <div class="rec-module-editor-card" style="padding:10px 12px;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <strong style="font-size:12px; color:#06454a;">Pregunta #${idx + 1}</strong>
          <button type="button" class="btn-action-icon btn-action-delete" onclick="removeRecFaqRow(${idx})" title="Eliminar">${REC_SVG_CLOSE}</button>
        </div>
        <input type="text" class="pacha-input" placeholder="Pregunta..." value="${escapeRecHtml(faq.q)}" oninput="updateRecFaqField(${idx}, 'q', this.value)" />
        <textarea class="pacha-textarea" rows="2" placeholder="Respuesta..." oninput="updateRecFaqField(${idx}, 'a', this.value)">${escapeRecHtml(faq.a)}</textarea>
      </div>
    `).join('');
  }

  window.addRecFaqRow = function () {
    recFaqsState.push({ q: 'Nueva pregunta frecuente', a: 'Respuesta detallada para tus clientes.' });
    renderRecFaqsEditor();
  };
  window.removeRecFaqRow = function (idx) {
    recFaqsState.splice(idx, 1);
    renderRecFaqsEditor();
  };
  window.updateRecFaqField = function (idx, field, val) {
    if (recFaqsState[idx]) recFaqsState[idx][field] = val;
  };

  window.loadRecursosPageContent = async function () {
    try {
      const res = await fetch('/api/recursos/get-content');
      if (!res.ok) return;
      const data = await res.json();

      const textIds = [
        'recSiteTitle', 'recBrandName', 'recHeroTag', 'recHeroTitle', 'recHeroDesc',
        'recHeroSearchPlaceholder', 'recHeroImg', 'recStatTotalRecursos', 'recStatTotalArchivos',
        'recStatTotalCategorias', 'recStatSoporte', 'recFeaturedTitle', 'recFeaturedSubtitle',
        'recWhyPill', 'recWhyTitle', 'recWhyDesc', 'recWhyImg',
        'recStoreTag', 'recStoreTitle', 'recStoreDesc', 'recStorePerPage',
        'recCommunityTag', 'recCommunityTitle', 'recCommunityDesc',
        'recContactWhatsapp', 'recContactEmail', 'recContactAddress', 'recFooterDesc', 'recFooterCopy'
      ];

      textIds.forEach(id => {
        const el = document.getElementById(id);
        if (el && data[id] !== undefined) {
          el.value = data[id];
        }
      });

      updateRecPreviewImg('recHeroImg', 'thumbRecHeroImg');
      updateRecPreviewImg('recWhyImg', 'thumbRecWhyImg');

      recFaqsState = Array.isArray(data.recFaqsJson) ? data.recFaqsJson : [];
      renderRecFaqsEditor();
    } catch (e) {
      console.warn('Error cargando contenido de Recursos:', e);
    }
  };

  window.saveRecursosPage = async function (pageKey) {
    const pageFieldMap = {
      home: [
        'recSiteTitle', 'recBrandName', 'recHeroTag', 'recHeroTitle', 'recHeroDesc',
        'recHeroSearchPlaceholder', 'recHeroImg', 'recStatTotalRecursos', 'recStatTotalArchivos',
        'recStatTotalCategorias', 'recStatSoporte', 'recFeaturedTitle', 'recFeaturedSubtitle',
        'recWhyPill', 'recWhyTitle', 'recWhyDesc', 'recWhyImg'
      ],
      tienda: ['recStoreTag', 'recStoreTitle', 'recStoreDesc', 'recStorePerPage'],
      comunidad: ['recCommunityTag', 'recCommunityTitle', 'recCommunityDesc'],
      contactos: ['recContactWhatsapp', 'recContactEmail', 'recContactAddress', 'recFooterDesc', 'recFooterCopy']
    };

    const fields = {};
    (pageFieldMap[pageKey] || []).forEach(id => {
      const el = document.getElementById(id);
      if (el) fields[id] = el.value;
    });

    if (pageKey === 'home') fields.recFaqsJson = recFaqsState;

    try {
      const res = await fetch('/api/recursos/save-page', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken()
        },
        body: JSON.stringify({ page: pageKey, fields })
      });
      const data = await res.json();
      if (!res.ok || data.status !== 'success') {
        alertRecError('No se pudo guardar', data.message || 'No se pudieron guardar los cambios.');
        return;
      }
      alertRecSuccess('¡Página Guardada!', data.message || 'Los cambios fueron guardados y sincronizados.');
    } catch (e) {
      alertRecError('Error de Conexión', 'Error de conexión al guardar la página.');
    }
  };

  // ========================================================
  // 4. GESTIÓN DE CATEGORÍAS
  // ========================================================
  window.loadRecursosCategories = async function () {
    try {
      const res = await fetch('/api/recursos/categories');
      if (!res.ok) return;
      const data = await res.json();
      recCategoriesCache = data.categories || [];
      renderRecursosCategories();
      syncCategorySelectors();
    } catch (e) {
      console.warn('Error cargando categorías:', e);
    }
  };

  function syncCategorySelectors() {
    const filterSel = document.getElementById('recProdCatFilter');
    if (filterSel) {
      const curr = filterSel.value || 'todos';
      filterSel.innerHTML = '<option value="todos">Todas las categorías</option>' +
        recCategoriesCache.map(c => `<option value="${escapeRecHtml(c.slug)}">${escapeRecHtml(c.short_name || c.name)}</option>`).join('');
      filterSel.value = curr;
    }

    const wizardSel = document.getElementById('recProdCategorySlug');
    if (wizardSel) {
      const currW = wizardSel.value;
      wizardSel.innerHTML = recCategoriesCache.map(c =>
        `<option value="${escapeRecHtml(c.slug)}">${escapeRecHtml(c.name)}</option>`
      ).join('');
      if (currW && recCategoriesCache.some(c => c.slug === currW)) {
        wizardSel.value = currW;
      }
    }
  }

  function renderRecursosCategories() {
    const grid = document.getElementById('recCategoriesGrid');
    if (!grid) return;

    if (!recCategoriesCache.length) {
      grid.innerHTML = `<div class="card-ui-box ux-card" style="grid-column:1 / -1; text-align:center; padding:28px; color:var(--muted);">No hay categorías registradas todavía.</div>`;
      return;
    }

    grid.innerHTML = recCategoriesCache.map(cat => `
      <article class="rec-cat-card">
        <div class="rec-cat-card-top">
          <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
            <span class="rec-cat-theme-pill">${escapeRecHtml(cat.short_name)}</span>
            ${cat.is_active ? '<span class="tag-badge tag-green">Activa</span>' : '<span class="tag-badge tag-orange">Oculta</span>'}
          </div>
          <span style="font-size:11.5px; font-weight:700; color:var(--muted);">#${Number(cat.sort_order || 0)} · ${cat.products_count || 0} productos</span>
        </div>
        <h4 style="margin:0; font-size:15.5px; font-weight:800; color:var(--ink);">${escapeRecHtml(cat.name)}</h4>
        <p style="margin:0; font-size:12.5px; color:var(--ink-secondary); line-height:1.45; min-height:36px;">${escapeRecHtml(cat.description || 'Sin descripción configurada.')}</p>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:6px; padding-top:10px; border-top:1px solid #edf4f5; gap:8px;">
          <div style="display:flex; flex-direction:column; gap:2px;">
            <small style="color:var(--muted); font-weight:700;">/${escapeRecHtml(cat.slug)}</small>
            <small style="color:var(--muted); font-size:11px;">Tema: ${escapeRecHtml(cat.color_theme || 'syso')} · Icono: ${escapeRecHtml(cat.icon || 'folder')}</small>
          </div>
          <div class="actions-buttons-cell">
            <button type="button" class="btn-action-icon" title="Gestionar categoría" onclick="openModalRecursosCategoria(${cat.id})">${REC_SVG_EDIT}</button>
            <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar categoría" onclick="deleteRecursosCategory(${cat.id})">${REC_SVG_TRASH}</button>
          </div>
        </div>
      </article>
    `).join('');
  }

  window.autoSlugRecCategory = function () {
    const idVal = document.getElementById('recCatId')?.value;
    if (idVal || recCatSlugManual) return;
    const name = document.getElementById('recCatName')?.value || '';
    const slugEl = document.getElementById('recCatSlug');
    if (slugEl) slugEl.value = slugifyRec(name);
  };

  window.openModalRecursosCategoria = function (catId = null) {
    const modal = document.getElementById('modalRecursosCategoria');
    const titleEl = document.getElementById('modalRecCatTitle');
    recCatSlugManual = Boolean(catId);

    const cat = catId ? recCategoriesCache.find(c => Number(c.id) === Number(catId)) : null;
    document.getElementById('recCatId').value = cat ? cat.id : '';
    document.getElementById('recCatName').value = cat ? cat.name : '';
    document.getElementById('recCatShortName').value = cat ? cat.short_name : '';
    document.getElementById('recCatSlug').value = cat ? cat.slug : '';
    document.getElementById('recCatIcon').value = cat ? (cat.icon || 'layers') : 'layers';
    document.getElementById('recCatTheme').value = cat ? (cat.color_theme || 'syso') : 'syso';
    document.getElementById('recCatSortOrder').value = cat ? (cat.sort_order ?? 1) : (recCategoriesCache.length + 1);
    document.getElementById('recCatIsActive').checked = cat ? Boolean(cat.is_active) : true;
    document.getElementById('recCatDesc').value = cat ? (cat.description || '') : '';

    if (titleEl) titleEl.textContent = cat ? '✏️ Editar Categoría — Recursos Pachabol' : '🏷️ Nueva Categoría — Recursos Pachabol';
    if (modal) modal.classList.add('active');
  };

  window.closeModalRecursosCategoria = function () {
    const modal = document.getElementById('modalRecursosCategoria');
    if (modal) modal.classList.remove('active');
  };

  window.saveRecursosCategory = async function (e) {
    e.preventDefault();
    const payload = {
      id: document.getElementById('recCatId').value || null,
      name: document.getElementById('recCatName').value,
      short_name: document.getElementById('recCatShortName').value,
      slug: document.getElementById('recCatSlug').value,
      icon: document.getElementById('recCatIcon').value,
      color_theme: document.getElementById('recCatTheme').value,
      sort_order: Number(document.getElementById('recCatSortOrder').value || 1),
      is_active: document.getElementById('recCatIsActive').checked,
      description: document.getElementById('recCatDesc').value
    };

    try {
      const res = await fetch('/api/recursos/categories', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (!res.ok || data.status !== 'success') {
        alertRecError('Verifica los campos', data.message || 'Verifica los campos de la categoría.');
        return;
      }
      closeModalRecursosCategoria();
      alertRecSuccess('¡Categoría Guardada!', data.message);
      await loadRecursosCategories();
      loadRecursosDashboardStats();
    } catch (err) {
      alertRecError('Error', 'Error al guardar la categoría.');
    }
  };

  window.deleteRecursosCategory = async function (id) {
    const ok = await confirmRec('Eliminar Categoría', '¿Estás seguro de eliminar esta categoría de <strong>Recursos Pachabol</strong>?', 'Sí, eliminar', true);
    if (!ok) return;
    try {
      const res = await fetch('/api/recursos/categories/' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        alertRecSuccess('Categoría Eliminada', data.message);
        await loadRecursosCategories();
        loadRecursosDashboardStats();
      } else {
        alertRecError('No se pudo eliminar', data.message || 'Error eliminando categoría.');
      }
    } catch (e) {
      alertRecError('Error', 'Error eliminando categoría.');
    }
  };

  // ========================================================
  // 5. LISTADO DE PRODUCTOS + DETALLE DESPLEGABLE
  // ========================================================
  window.loadRecursosProducts = async function () {
    try {
      const res = await fetch('/api/recursos/products');
      if (!res.ok) return;
      const data = await res.json();
      recProductsCache = data.products || [];
      filterRecursosProducts();
    } catch (e) {
      console.warn('Error cargando productos:', e);
    }
  };

  window.filterRecursosProducts = function (resetPage = true) {
    const q = (document.getElementById('recProdSearchInput')?.value || '').trim().toLowerCase();
    const cat = document.getElementById('recProdCatFilter')?.value || 'todos';
    const featuredOnly = Boolean(document.getElementById('recProdFeaturedFilter')?.checked);

    const filtered = recProductsCache.filter(p => {
      if (cat !== 'todos' && p.category_slug !== cat) return false;
      if (featuredOnly && !p.featured) return false;
      if (q) {
        const hay = `${p.title} ${p.slug} ${p.category_label} ${p.subtitle}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });

    recFilteredProductsCache = filtered;
    if (resetPage) recProductsPage = 1;

    const badge = document.getElementById('recProductsCountBadge');
    if (badge) badge.textContent = `${filtered.length} producto(s)`;

    renderRecursosProductsTable(filtered);
  };

  window.goToRecProductsPage = function (page = 1) {
    recProductsPage = Math.max(1, Number(page || 1));
    renderRecursosProductsTable(recFilteredProductsCache);
  };

  function renderRecursosProductsTable(list) {
    const tbody = document.getElementById('recProductsTbody');
    if (!tbody) return;

    const total = list.length;
    const perPage = 10;
    const lastPage = Math.max(1, Math.ceil(total / perPage));
    recProductsPage = Math.min(lastPage, Math.max(1, recProductsPage));
    const offset = (recProductsPage - 1) * perPage;
    const pageItems = list.slice(offset, offset + perPage);

    if (!pageItems.length) {
      tbody.innerHTML = '<tr><td colspan="8" style="text-align:center; padding:28px; color:var(--muted);">No hay productos con ese filtro.</td></tr>';
      renderRecPaginationBar('recProductsPaginationBar', { current_page: 1, last_page: 1, total: 0, from: 0, to: 0 }, 'goToRecProductsPage');
      return;
    }

    const formatProdDate = (raw) => {
      if (!raw) return '—';
      const d = new Date(raw);
      if (!Number.isNaN(d.getTime())) {
        return d.toLocaleDateString('es-BO', { day: '2-digit', month: '2-digit', year: 'numeric' }) + ' ' +
          d.toLocaleTimeString('es-BO', { hour: '2-digit', minute: '2-digit', hour12: false });
      }
      return String(raw).slice(0, 16).replace('T', ' ');
    };

    tbody.innerHTML = pageItems.map((p, idx) => {
      const rowNum = offset + idx + 1;
      const gallery = Array.isArray(p.gallery) ? p.gallery : [];
      const modules = Array.isArray(p.modules) ? p.modules : [];
      const folders = Array.isArray(p.folders) ? p.folders : [];
      const filesCount = folders.reduce((acc, f) => acc + ((f.files || []).length), 0);
      const cover = (gallery[0] && gallery[0].src) ? gallery[0].src : 'images/card-syso-pro.jpg';
      const createdAtStr = formatProdDate(p.created_at);
      const createdByStr = p.created_by_name || 'Catálogo Inicial';

      return `
        <tr>
          <td style="text-align:center; font-weight:700; color:var(--muted);">${rowNum}</td>
          <td>
            <div style="display:flex; align-items:center; gap:11px;">
              <img src="${escapeRecHtml(resolveRecAssetUrl(cover))}" alt="" style="width:46px; height:46px; border-radius:10px; object-fit:cover; border:1px solid #d5e7ea; flex:none;" />
              <div>
                <strong style="font-size:13px; color:var(--ink); display:block;">${escapeRecHtml(p.title)}</strong>
                <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap; margin-top:2px;">
                  <small style="font-size:11px; color:var(--muted);">/${escapeRecHtml(p.slug)}</small>
                  ${p.is_active ? '<span class="tag-badge tag-green" style="font-size:10px; padding:2px 7px;">Publicado</span>' : '<span class="tag-badge tag-orange" style="font-size:10px; padding:2px 7px;">Borrador</span>'}
                </div>
                <div style="margin-top:4px;">
                  <button type="button" class="ux-link-btn" style="font-size:11px;" onclick="toggleRecProductDetail(${p.id})">
                    ▾ Desplegar detalle (imágenes, precios, módulos y carpetas)
                  </button>
                </div>
              </div>
            </div>
          </td>
          <td><span class="tag-badge tag-green">${escapeRecHtml(p.category_label)}</span></td>
          <td>
            <strong style="font-size:13.5px; color:#06454a;">Bs. ${Number(p.price_bob || 0).toFixed(2)}</strong>
            ${Number(p.old_price_bob || 0) > 0 ? `<div style="font-size:11px; color:var(--muted); text-decoration:line-through;">Bs. ${Number(p.old_price_bob).toFixed(2)}</div>` : ''}
            ${p.discount_text ? `<span class="tag-badge tag-orange" style="font-size:10px;">${escapeRecHtml(p.discount_text)}</span>` : ''}
          </td>
          <td style="font-size:12px; color:var(--ink-secondary);">
            <div>🖼️ ${gallery.length} imagen(es)</div>
            <div>📚 ${modules.length} módulo(s)</div>
            <div>📂 ${folders.length} carpeta(s) · ${filesCount} arch.</div>
          </td>
          <td>
            <button type="button" class="btn-pacha-cms ${p.featured ? 'btn-pacha-primary' : 'btn-pacha-outline'}" style="padding:5px 10px; font-size:11px;" onclick="toggleRecProductFeatured(${p.id})">
              ${p.featured ? '⭐ En Home' : '☆ Estándar'}
            </button>
          </td>
          <td style="font-size:11.5px; color:var(--ink-secondary); white-space:nowrap;">
            <strong style="display:block; color:var(--ink);">${escapeRecHtml(createdAtStr)}</strong>
            <small style="color:var(--muted);">👤 ${escapeRecHtml(createdByStr)}</small>
          </td>
          <td style="text-align:right; white-space:nowrap;">
            <div class="actions-buttons-cell">
              <button type="button" class="btn-action-icon" title="Ver detalle desplegable" onclick="toggleRecProductDetail(${p.id})">${REC_SVG_EYE}</button>
              <button type="button" class="btn-action-icon" title="Gestionar producto" onclick="openModalRecursosProducto(${p.id})">${REC_SVG_EDIT}</button>
              <button type="button" class="btn-action-icon" title="Duplicar producto" onclick="duplicateRecursosProduct(${p.id})">${REC_SVG_COPY}</button>
              <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar producto" onclick="deleteRecursosProduct(${p.id})">${REC_SVG_TRASH}</button>
            </div>
          </td>
        </tr>
        <tr id="rec-expand-row-${p.id}" class="rec-expand-detail-row" style="display:none;">
          <td colspan="8" style="padding:0;">
            <div class="rec-expand-detail-box">
              <div class="rec-expand-col">
                <h5>🖼️ Galería &amp; Oferta</h5>
                <div style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:8px;">
                  ${gallery.map(g => `<img src="${escapeRecHtml(resolveRecAssetUrl(g.src))}" style="width:46px; height:46px; border-radius:8px; object-fit:cover; border:1px solid #cde2e5;" />`).join('')}
                </div>
                <ul style="margin:0; padding-left:18px; font-size:12px; color:var(--ink-secondary);">
                  ${(p.features || []).map(f => `<li>${escapeRecHtml(f)}</li>`).join('')}
                </ul>
              </div>
              <div class="rec-expand-col">
                <h5>📚 Módulos en Detalle</h5>
                <ul style="margin:0; padding-left:18px; font-size:12px; color:var(--ink-secondary);">
                  ${modules.map(m => `<li><strong>${escapeRecHtml(m.num)}.</strong> ${escapeRecHtml(m.title)}</li>`).join('')}
                </ul>
              </div>
              <div class="rec-expand-col">
                <h5>📂 Carpetas en Mi Perfil</h5>
                <ul style="margin:0; padding-left:18px; font-size:12px; color:var(--ink-secondary);">
                  ${folders.map(f => `<li>📁 ${escapeRecHtml(f.name)} (${(f.files || []).length} archivos)</li>`).join('')}
                </ul>
              </div>
            </div>
          </td>
        </tr>
      `;
    }).join('');

    renderRecPaginationBar('recProductsPaginationBar', {
      current_page: recProductsPage,
      last_page: lastPage,
      total: total,
      from: offset + 1,
      to: offset + pageItems.length
    }, 'goToRecProductsPage');
  }

  window.toggleRecProductDetail = function (id) {
    const row = document.getElementById('rec-expand-row-' + id);
    if (!row) return;
    row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
  };

  window.toggleRecProductFeatured = async function (id) {
    try {
      const res = await fetch(`/api/recursos/products/${id}/toggle-featured`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        notifyRec(data.message, 'success');
        await loadRecursosProducts();
        loadRecursosDashboardStats();
      }
    } catch (e) {
      notifyRec('Error actualizando estado destacado.', 'error');
    }
  };

  window.duplicateRecursosProduct = async function (id) {
    try {
      const res = await fetch(`/api/recursos/products/${id}/duplicate`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        alertRecSuccess('Producto Duplicado', data.message);
        await loadRecursosProducts();
        loadRecursosDashboardStats();
      }
    } catch (e) {
      alertRecError('Error', 'Error duplicando producto.');
    }
  };

  window.deleteRecursosProduct = async function (id) {
    const ok = await confirmRec('Eliminar Producto', '¿Seguro que deseas eliminar este producto de <strong>Recursos Pachabol</strong>?', 'Sí, eliminar', true);
    if (!ok) return;
    try {
      const res = await fetch(`/api/recursos/products/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        alertRecSuccess('Producto Eliminado', data.message);
        await loadRecursosProducts();
        loadRecursosDashboardStats();
      } else {
        alertRecError('No se pudo eliminar', data.message || 'Error eliminando producto.');
      }
    } catch (e) {
      alertRecError('Error', 'Error eliminando producto.');
    }
  };

  // ========================================================
  // 6. PÁGINA DEDICADA DE GESTIÓN DE PRODUCTO (5 PASOS + VISTA EN VIVO)
  // ========================================================
  window.autoSlugRecProduct = function () {
    const title = document.getElementById('recProdTitle')?.value || '';
    const autoSlug = slugifyRec(title) || 'nuevo-recurso';
    const slugEl = document.getElementById('recProdSlug');
    if (slugEl) slugEl.value = autoSlug;
    const badgeEl = document.getElementById('recEditorSlugPreviewBadge');
    if (badgeEl) badgeEl.textContent = `URL automática: /detalle/${autoSlug}`;
  };

  window.setRecProductVisibility = function (isPublished) {
    const active = Boolean(isPublished);
    const chk = document.getElementById('recProdIsActive');
    if (chk) chk.checked = active;

    const btnDraft = document.getElementById('recProdVisDraftBtn');
    const btnPub = document.getElementById('recProdVisPublishedBtn');
    if (btnDraft) btnDraft.classList.toggle('active', !active);
    if (btnPub) btnPub.classList.toggle('active', active);

    const topPill = document.getElementById('recEditorTopVisibilityPill');
    if (topPill) {
      topPill.className = 'tag-badge ' + (active ? 'tag-green' : 'tag-orange');
      topPill.textContent = active ? '🌐 Publicado · Visible en tienda' : '📝 Borrador · No visible en tienda';
    }
    const prevPill = document.getElementById('recLivePreviewVis');
    if (prevPill) {
      prevPill.className = 'tag-badge ' + (active ? 'tag-green' : 'tag-orange');
      prevPill.textContent = active ? 'Publicado' : 'Borrador';
    }
  };

  function getRecComputedPricing() {
    const normalPrice = Math.max(0, Number(document.getElementById('recProdNormalPrice')?.value || 0));
    const discRaw = document.getElementById('recProdDiscountPrice')?.value;
    const hasDiscVal = discRaw !== '' && discRaw !== null && discRaw !== undefined;
    const discPrice = hasDiscVal ? Math.max(0, Number(discRaw)) : normalPrice;

    if (hasDiscVal && normalPrice > 0 && discPrice < normalPrice) {
      const savings = normalPrice - discPrice;
      const pct = Math.round((savings / normalPrice) * 100);
      return {
        hasDiscount: true,
        normalPrice,
        price_bob: discPrice,
        old_price_bob: normalPrice,
        savings,
        pct,
        discount_text: pct > 0 ? `-${pct}% OFF` : ''
      };
    }

    return {
      hasDiscount: false,
      normalPrice,
      price_bob: normalPrice,
      old_price_bob: 0,
      savings: 0,
      pct: 0,
      discount_text: ''
    };
  }

  window.recalcRecDiscount = function () {
    const pricing = getRecComputedPricing();
    const prevEl = document.getElementById('recPriceSavingsPreview');
    const discInp = document.getElementById('recProdDiscountText');
    const discRaw = document.getElementById('recProdDiscountPrice')?.value;
    const hasDiscVal = discRaw !== '' && discRaw !== null && discRaw !== undefined;

    if (pricing.hasDiscount) {
      if (discInp) discInp.value = pricing.discount_text;
      if (prevEl) {
        prevEl.textContent = `Normal: Bs. ${pricing.normalPrice.toFixed(2)} → Oferta: Bs. ${pricing.price_bob.toFixed(2)} · Ahorro Bs. ${pricing.savings.toFixed(2)} (${pricing.pct}% OFF)`;
      }
    } else if (hasDiscVal && Number(discRaw) >= pricing.normalPrice && pricing.normalPrice > 0) {
      if (discInp) discInp.value = 'Sin rebaja';
      if (prevEl) prevEl.textContent = `Ingresa un precio menor a Bs. ${pricing.normalPrice.toFixed(2)} para aplicar descuento`;
    } else {
      if (discInp) discInp.value = 'Sin descuento';
      if (prevEl) prevEl.textContent = `Precio único sin oferta: Bs. ${pricing.price_bob.toFixed(2)}`;
    }
  };

  window.updateRecLivePreview = function () {
    const title = document.getElementById('recProdTitle')?.value || 'Nuevo Recurso Pachabol';
    const subtitle = document.getElementById('recProdSubtitle')?.value || 'Documentación técnica editable lista para implementar.';
    const badge = document.getElementById('recProdBadge')?.value || 'PACK RECOMENDADO';
    const filesInfo = document.getElementById('recProdFilesInfo')?.value || 'Editable Word / Excel';
    const catSel = document.getElementById('recProdCategorySlug');
    const catText = catSel && catSel.selectedOptions[0] ? catSel.selectedOptions[0].textContent : 'Categoría';
    const coverSrc = (recWizardGallery[0] && recWizardGallery[0].src) ? recWizardGallery[0].src : 'images/card-syso-pro.jpg';
    const pricing = getRecComputedPricing();

    const imgEl = document.getElementById('recLivePreviewImg');
    if (imgEl) imgEl.src = resolveRecAssetUrl(coverSrc);
    const badgeEl = document.getElementById('recLivePreviewBadge');
    if (badgeEl) badgeEl.textContent = badge || 'PACK';
    const discPillEl = document.getElementById('recLivePreviewDiscountPill');
    if (discPillEl) {
      discPillEl.style.display = pricing.hasDiscount && pricing.discount_text ? 'inline-block' : 'none';
      discPillEl.textContent = pricing.discount_text || '';
    }
    const catEl = document.getElementById('recLivePreviewCat');
    if (catEl) catEl.textContent = catText;
    const titleEl = document.getElementById('recLivePreviewTitle');
    if (titleEl) titleEl.textContent = title;
    const subEl = document.getElementById('recLivePreviewSubtitle');
    if (subEl) subEl.textContent = subtitle;
    const finalEl = document.getElementById('recLivePreviewFinalPrice');
    if (finalEl) finalEl.textContent = `Bs. ${pricing.price_bob.toFixed(2)}`;
    const oldEl = document.getElementById('recLivePreviewNormalPrice');
    if (oldEl) {
      oldEl.style.display = pricing.hasDiscount ? 'inline' : 'none';
      oldEl.textContent = `Bs. ${pricing.old_price_bob.toFixed(2)}`;
    }
    const statsEl = document.getElementById('recLivePreviewStats');
    if (statsEl) {
      statsEl.textContent = `📦 ${filesInfo} · 📚 ${recWizardModules.length} módulo(s) · 📂 ${recWizardFolders.length} carpeta(s)`;
    }
  };

  function renderRecFeaturesList() {
    const box = document.getElementById('recProdFeaturesList');
    if (!box) return;
    box.innerHTML = recWizardFeatures.map((feat, idx) => `
      <div style="display:flex; gap:8px; align-items:center;">
        <input type="text" class="pacha-input" value="${escapeRecHtml(feat)}" oninput="recUpdateFeature(${idx}, this.value)" />
        <button type="button" class="btn-action-icon btn-action-delete" onclick="removeRecFeatureItem(${idx})" title="Quitar beneficio">${REC_SVG_CLOSE}</button>
      </div>
    `).join('');
  }
  window.recUpdateFeature = (idx, val) => { recWizardFeatures[idx] = val; };
  window.addRecFeatureItem = () => { recWizardFeatures.push('Nuevo beneficio incluido'); renderRecFeaturesList(); };
  window.removeRecFeatureItem = (idx) => { recWizardFeatures.splice(idx, 1); renderRecFeaturesList(); };

  function renderRecGalleryList() {
    const box = document.getElementById('recProdGalleryList');
    if (!box) return;
    box.innerHTML = recWizardGallery.map((img, idx) => `
      <div class="rec-gallery-item-card">
        <div class="rec-gallery-thumb-box">
          <img src="${escapeRecHtml(resolveRecAssetUrl(img.src))}" alt="${escapeRecHtml(img.alt || '')}" />
          ${idx === 0 ? '<span class="rec-gallery-cover-badge">PORTADA</span>' : ''}
        </div>
        <input type="text" class="pacha-input" style="font-size:11.5px;" value="${escapeRecHtml(img.src)}" placeholder="Ruta o URL..." oninput="recUpdateGalleryField(${idx}, 'src', this.value)" />
        <input type="text" class="pacha-input" style="font-size:11.5px;" value="${escapeRecHtml(img.alt || '')}" placeholder="Texto alt..." oninput="recUpdateGalleryField(${idx}, 'alt', this.value)" />
        <div style="display:flex; justify-content:space-between; gap:6px;">
          <button type="button" class="btn-action-icon" onclick="moveRecGalleryItem(${idx}, -1)" title="Mover izquierda">${REC_SVG_LEFT}</button>
          <button type="button" class="btn-action-icon" onclick="moveRecGalleryItem(${idx}, 1)" title="Mover derecha">${REC_SVG_RIGHT}</button>
          <button type="button" class="btn-action-icon btn-action-delete" onclick="removeRecGalleryItem(${idx})" title="Quitar imagen">${REC_SVG_TRASH}</button>
        </div>
      </div>
    `).join('');
  }
  window.recUpdateGalleryField = (idx, key, val) => {
    if (!recWizardGallery[idx]) return;
    recWizardGallery[idx][key] = val;
    if (key === 'src') {
      const box = document.getElementById('recProdGalleryList');
      const imgs = box ? box.querySelectorAll('.rec-gallery-thumb-box img') : [];
      if (imgs[idx]) imgs[idx].src = resolveRecAssetUrl(val);
    }
  };
  window.addRecGalleryItem = (src = 'images/card-syso-pro.jpg') => {
    const title = document.getElementById('recProdTitle')?.value || 'Recurso Pachabol';
    recWizardGallery.push({ src, alt: title });
    renderRecGalleryList();
  };
  window.removeRecGalleryItem = (idx) => {
    recWizardGallery.splice(idx, 1);
    renderRecGalleryList();
  };
  window.moveRecGalleryItem = (idx, dir) => {
    const target = idx + dir;
    if (target < 0 || target >= recWizardGallery.length) return;
    const tmp = recWizardGallery[idx];
    recWizardGallery[idx] = recWizardGallery[target];
    recWizardGallery[target] = tmp;
    renderRecGalleryList();
  };
  window.uploadRecGalleryImage = async function (fileInput) {
    const file = fileInput && fileInput.files ? fileInput.files[0] : null;
    if (!file) return;
    const fd = new FormData();
    fd.append('image', file);
    try {
      const res = await fetch('/api/recursos/upload-image', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken() },
        body: fd
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        addRecGalleryItem(data.url);
        notifyRec('Imagen agregada a la galería.', 'success');
      } else {
        notifyRec(data.message || 'No se pudo subir la imagen.', 'error');
      }
    } catch (e) {
      notifyRec('Error subiendo imagen.', 'error');
    }
  };

  window.switchRecStep4Tab = function (tabName) {
    document.querySelectorAll('[data-step4-tab]').forEach(b => {
      b.classList.toggle('active', b.getAttribute('data-step4-tab') === tabName);
    });
    const modPane = document.getElementById('recStep4ModulosPane');
    const folPane = document.getElementById('recStep4CarpetasPane');
    if (modPane) modPane.classList.toggle('active', tabName === 'modulos');
    if (folPane) folPane.classList.toggle('active', tabName === 'carpetas');
    if (tabName === 'carpetas') {
      syncBunnyProductFolders(false);
    }
  };

  const REC_MODULE_ICON_MAP = {
    'crown': { label: 'Corona · Liderazgo', svg: '<path d="M11.562 3.266a.5.5 0 0 1 .876 0L15.39 8.87a1 1 0 0 0 1.516.294L21.183 5.5a.5.5 0 0 1 .798.519l-2.834 10.246a1 1 0 0 1-.956.734H5.81a1 1 0 0 1-.957-.734L2.02 6.02a.5.5 0 0 1 .798-.519l4.276 3.664a1 1 0 0 0 1.516-.294z"/><path d="M5 21h14"/>' },
    'users': { label: 'Equipos · Personas', svg: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>' },
    'bar-chart-3': { label: 'Indicadores · KPIs', svg: '<path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>' },
    'file-spreadsheet': { label: 'Planilla Excel / Matriz', svg: '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/>' },
    'building-2': { label: 'Empresa · Organización', svg: '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>' },
    'file-signature': { label: 'Contratos · Firmas', svg: '<path d="M20 19.5v.5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8.5L18 5.5"/><path d="M8 18h1"/><path d="M18.42 9.61a2.1 2.1 0 1 1 2.97 2.97L16.95 17 13 18l.99-3.95 4.43-4.44Z"/>' },
    'hard-hat': { label: 'Casco · Seguridad SYSO', svg: '<path d="M2 18a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v2z"/><path d="M10 10V5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5"/><path d="M4 15v-3a6 6 0 0 1 6-6h0"/><path d="M14 6h0a6 6 0 0 1 6 6v3"/>' },
    'shield-alert': { label: 'Alerta · Prevención', svg: '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="M12 8v4"/><path d="M12 16h.01"/>' },
    'trees': { label: 'Medio Ambiente · Ecología', svg: '<path d="M10 10v.2A3 3 0 0 1 8.9 16H5a3 3 0 0 1-1-5.8V10a3 3 0 0 1 6 0Z"/><path d="M7 16v6"/><path d="M13 19v3"/><path d="M12 19h8.3a1 1 0 0 0 .7-1.7L18 14h.3a1 1 0 0 0 .7-1.7L16 9h.2a1 1 0 0 0 .8-1.7L13 3l-1.4 1.5"/>' },
    'shield-check': { label: 'Escudo · Calidad / Inocuidad', svg: '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>' },
    'clipboard-check': { label: 'Checklist · Auditoría', svg: '<rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>' },
    'book-open': { label: 'Manual · Normativa', svg: '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>' }
  };

  function getRecModuleIconSvg(iconName, size = 18) {
    const entry = REC_MODULE_ICON_MAP[iconName] || REC_MODULE_ICON_MAP['file-spreadsheet'];
    return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${entry.svg}</svg>`;
  }

  function renderRecModulesList() {
    const box = document.getElementById('recProdModulesList');
    if (!box) return;
    const iconOptions = Object.keys(REC_MODULE_ICON_MAP);

    box.innerHTML = recWizardModules.map((mod, idx) => {
      const currentIcon = REC_MODULE_ICON_MAP[mod.icon] ? mod.icon : 'file-spreadsheet';
      return `
      <div class="rec-module-editor-card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
          <div style="display:flex; align-items:center; gap:8px;">
            <span class="rec-mod-header-icon" id="recModHeaderIcon-${idx}">${getRecModuleIconSvg(currentIcon, 16)}</span>
            <strong style="font-size:12.5px; color:#06454a;">Módulo ${escapeRecHtml(mod.num || String(idx + 1).padStart(2, '0'))}</strong>
          </div>
          <button type="button" class="btn-action-icon btn-action-delete" onclick="removeRecModuleItem(${idx})" title="Eliminar módulo">${REC_SVG_TRASH}</button>
        </div>
        <div class="pacha-form-grid">
          <div class="pacha-form-field">
            <label>Número</label>
            <input type="text" class="pacha-input" value="${escapeRecHtml(mod.num)}" oninput="recUpdateModuleField(${idx}, 'num', this.value)" />
          </div>
          <div class="pacha-form-field">
            <label>Icono (Vista previa en vivo)</label>
            <div class="rec-mod-icon-select-wrap">
              <div class="rec-mod-icon-preview" id="recModIconPreview-${idx}" title="${escapeRecHtml(REC_MODULE_ICON_MAP[currentIcon].label)}">
                ${getRecModuleIconSvg(currentIcon, 22)}
              </div>
              <select class="pacha-input" id="recModIconSelect-${idx}" onchange="recUpdateModuleIcon(${idx}, this.value)">
                ${iconOptions.map(ic => `<option value="${ic}" ${currentIcon === ic ? 'selected' : ''}>${escapeRecHtml(ic)} — ${escapeRecHtml(REC_MODULE_ICON_MAP[ic].label)}</option>`).join('')}
              </select>
            </div>
            <div class="rec-mod-icon-picker" id="recModIconPicker-${idx}">
              ${iconOptions.map(ic => `
                <button type="button" class="rec-mod-icon-chip ${currentIcon === ic ? 'active' : ''}" data-icon="${ic}" title="${escapeRecHtml(REC_MODULE_ICON_MAP[ic].label)}" onclick="recUpdateModuleIcon(${idx}, '${ic}')">
                  ${getRecModuleIconSvg(ic, 15)}
                </button>
              `).join('')}
            </div>
          </div>
          <div class="pacha-form-field span-2">
            <label>Título del Módulo</label>
            <input type="text" class="pacha-input" value="${escapeRecHtml(mod.title)}" oninput="recUpdateModuleField(${idx}, 'title', this.value)" />
          </div>
          <div class="pacha-form-field span-2">
            <label>Ítems incluidos (uno por línea)</label>
            <textarea class="pacha-textarea" rows="3" oninput="recUpdateModuleItems(${idx}, this.value)">${escapeRecHtml((mod.items || []).join('\n'))}</textarea>
          </div>
        </div>
      </div>
    `;
    }).join('');
  }
  window.recUpdateModuleField = (idx, key, val) => { if (recWizardModules[idx]) recWizardModules[idx][key] = val; };
  window.recUpdateModuleIcon = (idx, iconName) => {
    if (!recWizardModules[idx]) return;
    recWizardModules[idx].icon = iconName;

    const sel = document.getElementById(`recModIconSelect-${idx}`);
    if (sel && sel.value !== iconName) sel.value = iconName;

    const prev = document.getElementById(`recModIconPreview-${idx}`);
    if (prev) {
      prev.innerHTML = getRecModuleIconSvg(iconName, 22);
      prev.title = (REC_MODULE_ICON_MAP[iconName] || {}).label || iconName;
    }

    const hdr = document.getElementById(`recModHeaderIcon-${idx}`);
    if (hdr) hdr.innerHTML = getRecModuleIconSvg(iconName, 16);

    const picker = document.getElementById(`recModIconPicker-${idx}`);
    if (picker) {
      picker.querySelectorAll('.rec-mod-icon-chip').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-icon') === iconName);
      });
    }
  };
  window.recUpdateModuleItems = (idx, text) => {
    if (recWizardModules[idx]) {
      recWizardModules[idx].items = text.split('\n').map(s => s.trim()).filter(Boolean);
    }
  };
  window.addRecModuleItem = () => {
    const nextNum = String(recWizardModules.length + 1).padStart(2, '0');
    recWizardModules.push({
      num: nextNum,
      icon: 'file-spreadsheet',
      title: 'Nuevo Módulo Técnico ' + nextNum,
      items: ['Material editable incluido', 'Plantillas en Word y Excel']
    });
    renderRecModulesList();
  };
  window.removeRecModuleItem = (idx) => {
    recWizardModules.splice(idx, 1);
    renderRecModulesList();
  };

  function cloneRecFolderNode(folder) {
    if (!folder || typeof folder !== 'object') return null;
    return {
      id: folder.id || undefined,
      name: String(folder.name || 'Carpeta'),
      bunny_path: folder.bunny_path || undefined,
      updated_at: folder.updated_at || undefined,
      folders: Array.isArray(folder.folders)
        ? folder.folders.map(cloneRecFolderNode).filter(Boolean)
        : [],
      files: Array.isArray(folder.files)
        ? folder.files.map(fl => ({ ...fl }))
        : []
    };
  }

  function countRecFoldersTreeStats(folders) {
    let totalFolders = 0;
    let totalFiles = 0;
    let totalBunnyFiles = 0;
    const walk = (list) => {
      (list || []).forEach(f => {
        totalFolders += 1;
        const files = Array.isArray(f.files) ? f.files : [];
        totalFiles += files.length;
        files.forEach(fl => { if (fl.bunny_path) totalBunnyFiles += 1; });
        if (Array.isArray(f.folders) && f.folders.length) {
          walk(f.folders);
        }
      });
    };
    walk(folders);
    return { folders: totalFolders, files: totalFiles, bunnyFiles: totalBunnyFiles };
  }

  function getActiveRecProductSlug() {
    autoSlugRecProduct();
    const raw = document.getElementById('recProdSlug')?.value || document.getElementById('recProdTitle')?.value || '';
    return slugifyRec(raw);
  }

  function getFolderNodeByPath(pathStr) {
    const parts = String(pathStr || '').split('.').filter(x => x !== '').map(Number);
    let currentList = recWizardFolders;
    let target = null;
    for (let i = 0; i < parts.length; i++) {
      const idx = parts[i];
      if (!Array.isArray(currentList) || !currentList[idx]) return null;
      target = currentList[idx];
      currentList = target.folders || [];
    }
    return target;
  }

  function removeFolderNodeByPath(pathStr) {
    const parts = String(pathStr || '').split('.').filter(x => x !== '').map(Number);
    if (!parts.length) return;
    let currentList = recWizardFolders;
    for (let i = 0; i < parts.length - 1; i++) {
      const node = currentList[parts[i]];
      if (!node || !Array.isArray(node.folders)) return;
      currentList = node.folders;
    }
    currentList.splice(parts[parts.length - 1], 1);
  }

  function updateBunnyToolbarStatusUI() {
    const badge = document.getElementById('recBunnyConfigBadge');
    const routeHint = document.getElementById('recBunnyRouteHint');
    const slug = getActiveRecProductSlug() || 'nuevo-recurso';

    if (routeHint) {
      routeHint.textContent = recBunnyState.rootPath
        ? `Ruta en Bunny.net: /${recBunnyState.rootPath}/`
        : `Ruta en Bunny.net: /PachaDash/${slug}/`;
    }
    if (badge) {
      if (recBunnyState.enabled) {
        badge.className = 'tag-badge tag-green';
        badge.textContent = '✓ Bunny.net Conectado';
      } else if (recBunnyState.configured) {
        badge.className = 'tag-badge tag-orange';
        badge.textContent = 'Bunny.net Desactivado en Ajustes';
      } else {
        badge.className = 'tag-badge tag-orange';
        badge.textContent = 'Configurar Bunny.net en Ajustes';
      }
    }
  }

  function renderDriveBreadcrumb(pathItems) {
    const bc = document.getElementById('pachaDriveBreadcrumb');
    if (!bc) return;
    const slug = getActiveRecProductSlug() || 'recurso';
    const isRoot = pathItems.length === 0;
    let html = '';
    if (!isRoot) {
      html += `<button type="button" class="pacha-drive-crumb-btn" onclick="navigateRecDriveToDepth(${pathItems.length - 1})" title="Subir un nivel">← Volver</button>`;
    }
    html += `<button type="button" class="pacha-drive-crumb-btn ${isRoot ? 'is-current' : ''}" onclick="navigateRecDriveToDepth(0)">🏠 ${escapeRecHtml(slug)}</button>`;
    pathItems.forEach((folder, idx) => {
      const isLast = idx === pathItems.length - 1;
      html += `<span class="pacha-drive-crumb-sep">›</span>`;
      html += `<button type="button" class="pacha-drive-crumb-btn ${isLast ? 'is-current' : ''}" onclick="navigateRecDriveToDepth(${idx + 1})">📁 ${escapeRecHtml(folder.name)}</button>`;
    });
    bc.innerHTML = html;
  }

  function resolveCurrentDriveState() {
    let folders = recWizardFolders;
    let files = [];
    let currentFolder = null;
    const resolvedPath = [];

    for (let i = 0; i < recDrivePathNames.length; i++) {
      const name = recDrivePathNames[i];
      const match = (folders || []).find(f => f.name === name);
      if (!match) break;
      resolvedPath.push(match);
      currentFolder = match;
      folders = Array.isArray(match.folders) ? match.folders : [];
      files = Array.isArray(match.files) ? match.files : [];
    }

    if (resolvedPath.length !== recDrivePathNames.length) {
      recDrivePathNames = resolvedPath.map(f => f.name);
    }

    return {
      folders: Array.isArray(folders) ? folders : [],
      files: Array.isArray(files) ? files : [],
      currentFolder,
      pathItems: resolvedPath
    };
  }

  function getCurrentDriveBunnyPath() {
    const state = resolveCurrentDriveState();
    if (state.currentFolder && state.currentFolder.bunny_path) {
      return state.currentFolder.bunny_path;
    }
    if (state.pathItems.length) {
      const slug = getActiveRecProductSlug();
      const base = recBunnyState.rootPath || ('PachaDash/' + slug);
      return [base, ...state.pathItems.map(p => p.name)].join('/');
    }
    return '';
  }

  window.setRecDriveViewMode = function (mode) {
    recDriveViewMode = mode === 'list' ? 'list' : 'grid';
    document.getElementById('pachaDriveViewGridBtn')?.classList.toggle('active', recDriveViewMode === 'grid');
    document.getElementById('pachaDriveViewListBtn')?.classList.toggle('active', recDriveViewMode === 'list');
    renderRecFoldersList();
  };

  function syncProductEditorUrlParams() {
    try {
      const editorPanel = document.getElementById('recursos-panel-producto-editor');
      if (!editorPanel || !editorPanel.classList.contains('active')) return;
      const prodId = document.getElementById('recProdId')?.value || '';
      const url = new URL(window.location.href);
      url.searchParams.set('sys', 'recursos');
      url.searchParams.set('tab', 'productos');
      url.searchParams.set('prod', prodId ? String(prodId) : 'new');
      url.searchParams.set('step', String(recWizardStep || 1));
      if (Array.isArray(recDrivePathNames) && recDrivePathNames.length) {
        url.searchParams.set('drive', recDrivePathNames.join('/'));
      } else {
        url.searchParams.delete('drive');
      }
      window.history.replaceState({}, '', url.toString());
    } catch (e) {}
  }

  window.openRecDriveFolder = function (folderName) {
    if (!folderName) return;
    recDrivePathNames.push(folderName);
    syncProductEditorUrlParams();
    renderRecFoldersList();
  };

  window.navigateRecDriveToDepth = function (depth) {
    const d = Math.max(0, Number(depth) || 0);
    recDrivePathNames = recDrivePathNames.slice(0, d);
    syncProductEditorUrlParams();
    renderRecFoldersList();
  };

  function getDriveFileEmoji(ext) {
    const e = String(ext || '').toLowerCase();
    if (e === 'pdf') return '📕';
    if (['xlsx', 'xls', 'csv'].includes(e)) return '📗';
    if (['docx', 'doc'].includes(e)) return '📘';
    if (['pptx', 'ppt'].includes(e)) return '📙';
    if (['png', 'jpg', 'jpeg', 'webp', 'svg'].includes(e)) return '🖼️';
    if (['zip', 'rar', '7z'].includes(e)) return '🗜️';
    return '📄';
  }

  function isDriveImageExt(ext) {
    return ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg'].includes(String(ext || '').toLowerCase());
  }

  let pachaDriveMenuRegistry = {};
  let pachaDriveOpenMenuId = null;

  window.closeAllPachaDriveMenus = function () {
    pachaDriveOpenMenuId = null;
    const portal = document.getElementById('pachaDriveFloatingMenu');
    if (portal) portal.remove();
    document.querySelectorAll('.is-menu-open').forEach(el => el.classList.remove('is-menu-open'));
  };

  window.togglePachaDriveMenu = function (menuId, btnEl) {
    const actions = pachaDriveMenuRegistry[menuId];
    if (!actions || !btnEl) return;

    const alreadySame = pachaDriveOpenMenuId === menuId && Boolean(document.getElementById('pachaDriveFloatingMenu'));
    closeAllPachaDriveMenus();
    if (alreadySame) return;

    pachaDriveOpenMenuId = menuId;
    btnEl.closest('.pacha-drive-folder-card, .pacha-drive-file-card')?.classList.add('is-menu-open');

    const menu = document.createElement('div');
    menu.id = 'pachaDriveFloatingMenu';
    menu.className = 'pacha-drive-menu-popover';

    const renameBtn = document.createElement('button');
    renameBtn.type = 'button';
    renameBtn.className = 'pacha-drive-menu-item';
    renameBtn.textContent = '✏️ Cambiar nombre';
    renameBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      closeAllPachaDriveMenus();
      actions.onRename();
    });

    const delBtn = document.createElement('button');
    delBtn.type = 'button';
    delBtn.className = 'pacha-drive-menu-item is-danger';
    delBtn.textContent = '🗑️ Eliminar';
    delBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      closeAllPachaDriveMenus();
      actions.onDelete();
    });

    menu.appendChild(renameBtn);
    menu.appendChild(delBtn);
    document.body.appendChild(menu);

    const rect = btnEl.getBoundingClientRect();
    const mRect = menu.getBoundingClientRect();
    let left = rect.right - mRect.width;
    if (left < 8) left = 8;
    if (left + mRect.width > window.innerWidth - 8) {
      left = window.innerWidth - mRect.width - 8;
    }
    let top = rect.bottom + 4;
    if (top + mRect.height > window.innerHeight - 8) {
      top = Math.max(8, rect.top - mRect.height - 4);
    }
    menu.style.left = `${Math.round(left)}px`;
    menu.style.top = `${Math.round(top)}px`;
  };

  if (!window.__pachaDriveMenuOutsideBound) {
    window.__pachaDriveMenuOutsideBound = true;
    document.addEventListener('click', (e) => {
      if (!e.target.closest('#pachaDriveFloatingMenu') && !e.target.closest('.pacha-drive-dots-btn')) {
        closeAllPachaDriveMenus();
      }
    });
    window.addEventListener('scroll', () => closeAllPachaDriveMenus(), true);
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeAllPachaDriveMenus();
    });
  }

  function buildDriveItemMenuHtml(menuId, opts) {
    const isDir = Boolean(opts.isDir);
    const name = opts.name || '';
    const bunnyPath = opts.bunnyPath || '';
    const manualIdx = Number.isInteger(opts.manualFileIdx) ? opts.manualFileIdx : -1;

    pachaDriveMenuRegistry[menuId] = {
      onRename: () => renameDriveObjectPrompt(isDir, bunnyPath, name, manualIdx),
      onDelete: () => {
        if (bunnyPath) {
          deleteBunnyObjectItem(bunnyPath, isDir, name);
        } else if (isDir) {
          removeManualDriveFolder(name);
        } else {
          removeManualDriveFile(manualIdx);
        }
      }
    };

    return `
      <div class="pacha-drive-menu-wrap">
        <button type="button" class="pacha-drive-dots-btn" onclick="event.stopPropagation(); togglePachaDriveMenu('${menuId}', this)" title="Opciones">⋮</button>
      </div>
    `;
  }

  window.renameDriveObjectPrompt = async function (isDir, bunnyPath, currentName, manualFileIdx = -1) {
    const result = await Swal.fire({
      title: isDir ? 'Renombrar Carpeta' : 'Renombrar Archivo',
      input: 'text',
      inputValue: currentName || '',
      inputPlaceholder: 'Nuevo nombre...',
      showCancelButton: true,
      confirmButtonText: 'Guardar Nombre',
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

    const newName = (result.value || '').trim();
    if (!result.isConfirmed || !newName || newName === currentName) return;

    if (!bunnyPath) {
      const state = resolveCurrentDriveState();
      if (isDir) {
        const list = state.currentFolder ? state.currentFolder.folders : recWizardFolders;
        const target = (list || []).find(f => f.name === currentName);
        if (target) target.name = newName;
      } else if (state.currentFolder && state.currentFolder.files && state.currentFolder.files[manualFileIdx]) {
        state.currentFolder.files[manualFileIdx].name = newName;
      }
      renderRecFoldersList();
      return;
    }

    const slug = getActiveRecProductSlug();
    if (!slug) return;

    notifyRec(`Renombrando "${currentName}"...`, 'info');

    try {
      const res = await fetch('/api/recursos/bunny/rename', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken(),
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          product_slug: slug,
          product_id: document.getElementById('recProdId')?.value || null,
          bunny_path: bunnyPath,
          new_name: newName,
          is_directory: Boolean(isDir)
        })
      });
      const data = await res.json();
      if (!res.ok || data.status !== 'success') {
        alertRecError('No se pudo renombrar', data.message || 'Error actualizando el nombre en Bunny.net.');
        return;
      }
      recWizardFolders = (data.folders || []).map(cloneRecFolderNode).filter(Boolean);
      renderRecFoldersList();
      notifyRec(data.message || 'Nombre actualizado.', 'success');
    } catch (e) {
      alertRecError('Error de Red', 'No se pudo conectar para renombrar.');
    }
  };

  function renderRecFoldersList() {
    closeAllPachaDriveMenus();
    pachaDriveMenuRegistry = {};
    updateBunnyToolbarStatusUI();
    const box = document.getElementById('recProdFoldersList');
    if (!box) return;

    const { folders, files, pathItems } = resolveCurrentDriveState();
    renderDriveBreadcrumb(pathItems);

    if (!folders.length && !files.length) {
      const bunnyHint = !recBunnyState.enabled
        ? `<div style="margin-top:8px; font-size:12px; color:#b45309;">⚠️ Activa <strong>Bunny.net</strong> en <em>Ajustes → Integraciones &amp; API</em> para subir archivos reales.</div>`
        : '';
      box.innerHTML = `
        <div class="pacha-drive-empty">
          <div style="font-size:38px; margin-bottom:8px;">📂</div>
          <strong style="font-size:14px; color:var(--navy); display:block; margin-bottom:4px;">Esta carpeta está vacía</strong>
          <div style="font-size:12.5px;">Arrastra archivos o carpetas desde tu computadora aquí, o usa <strong>+ Nueva Carpeta</strong> / <strong>Subir Archivos</strong>.</div>
          ${bunnyHint}
        </div>
      `;
      updateRecLivePreview();
      return;
    }

    if (recDriveViewMode === 'list') {
      const folderRows = folders.map((fol, idx) => {
        const stats = countRecFoldersTreeStats([fol]);
        const subLabel = `${stats.folders - 1} subcarpeta(s) · ${stats.files} archivo(s)`;
        const isVirtualRoot = Boolean(fol.bunny_path && recBunnyState.rootPath && fol.bunny_path === recBunnyState.rootPath);
        const menuHtml = isVirtualRoot ? '' : buildDriveItemMenuHtml(`drv-list-fol-${idx}`, {
          isDir: true,
          name: fol.name,
          bunnyPath: fol.bunny_path || ''
        });
        return `
          <tr class="pacha-drive-list-row-folder" onclick="openRecDriveFolder('${escapeRecHtml(fol.name)}')">
            <td>
              <div style="display:flex; align-items:center; gap:9px; font-weight:700;">
                <span style="font-size:17px;">📁</span>
                <span>${escapeRecHtml(fol.name)}</span>
              </div>
            </td>
            <td>Carpeta</td>
            <td style="color:var(--muted);">${escapeRecHtml(subLabel)}</td>
            <td>${fol.bunny_path ? '<span class="tag-badge tag-green">☁️ Bunny</span>' : '<span class="tag-badge tag-orange">Local</span>'}</td>
            <td style="text-align:right;">${menuHtml}</td>
          </tr>
        `;
      }).join('');

      const fileRows = files.map((fl, fIdx) => {
        const ext = String(fl.ext || 'file').toLowerCase();
        const menuHtml = buildDriveItemMenuHtml(`drv-list-fil-${fIdx}`, {
          isDir: false,
          name: fl.name,
          bunnyPath: fl.bunny_path || '',
          manualFileIdx: fIdx
        });
        return `
          <tr>
            <td>
              <div style="display:flex; align-items:center; gap:9px; font-weight:600;">
                <span>${getDriveFileEmoji(ext)}</span>
                <span>${escapeRecHtml(fl.name)}</span>
              </div>
            </td>
            <td><span class="pacha-drive-ext-badge ext-${escapeRecHtml(ext)}">${escapeRecHtml(ext.toUpperCase())}</span></td>
            <td style="color:var(--muted);">${escapeRecHtml(fl.size || '—')}</td>
            <td>${fl.bunny_path ? '<span class="tag-badge tag-green">☁️ Bunny</span>' : '<span class="tag-badge tag-orange">Local</span>'}</td>
            <td style="text-align:right;">${menuHtml}</td>
          </tr>
        `;
      }).join('');

      box.innerHTML = `
        <table class="pacha-drive-list-table">
          <thead>
            <tr>
              <th>Nombre</th>
              <th>Tipo</th>
              <th>Contenido / Tamaño</th>
              <th>Estado</th>
              <th style="text-align:right;">Acción</th>
            </tr>
          </thead>
          <tbody>
            ${folderRows}
            ${fileRows}
          </tbody>
        </table>
      `;
      updateRecLivePreview();
      return;
    }

    // Vista Mosaicos (Grid estilo Google Drive con miniaturas y menú de 3 puntos)
    let html = '';
    if (folders.length) {
      html += `<div style="margin-bottom:${files.length ? '18px' : '0'};">
        <h5 class="pacha-drive-section-label">Carpetas (${folders.length})</h5>
        <div class="pacha-drive-grid">
          ${folders.map((fol, idx) => {
            const stats = countRecFoldersTreeStats([fol]);
            const subCount = Math.max(0, stats.folders - 1);
            const metaText = [
              subCount ? `${subCount} carp.` : '',
              `${stats.files} arch.`
            ].filter(Boolean).join(' · ');
            const isVirtualRoot = Boolean(fol.bunny_path && recBunnyState.rootPath && fol.bunny_path === recBunnyState.rootPath);
            const menuHtml = isVirtualRoot ? '' : buildDriveItemMenuHtml(`drv-grid-fol-${idx}`, {
              isDir: true,
              name: fol.name,
              bunnyPath: fol.bunny_path || ''
            });
            return `
              <div class="pacha-drive-folder-card" role="button" tabindex="0" onclick="openRecDriveFolder('${escapeRecHtml(fol.name)}')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openRecDriveFolder('${escapeRecHtml(fol.name)}');}">
                <span class="pacha-drive-folder-icon">📁</span>
                <div class="pacha-drive-card-info">
                  <div class="pacha-drive-card-title" title="${escapeRecHtml(fol.name)}">${escapeRecHtml(fol.name)}</div>
                  <div class="pacha-drive-card-sub">${escapeRecHtml(metaText)}</div>
                </div>
                ${menuHtml}
              </div>
            `;
          }).join('')}
        </div>
      </div>`;
    }

    if (files.length) {
      html += `<div>
        <h5 class="pacha-drive-section-label">Archivos (${files.length})</h5>
        <div class="pacha-drive-grid">
          ${files.map((fl, fIdx) => {
            const ext = String(fl.ext || 'file').toLowerCase();
            const isImg = isDriveImageExt(ext) && Boolean(fl.bunny_path);
            const previewUrl = isImg ? `/api/recursos/bunny/preview?path=${encodeURIComponent(fl.bunny_path)}` : '';
            const menuHtml = buildDriveItemMenuHtml(`drv-grid-fil-${fIdx}`, {
              isDir: false,
              name: fl.name,
              bunnyPath: fl.bunny_path || '',
              manualFileIdx: fIdx
            });
            const thumbHtml = isImg
              ? `<img src="${previewUrl}" alt="${escapeRecHtml(fl.name)}" class="pacha-drive-thumb-img" loading="lazy" />`
              : `<div class="pacha-drive-doc-preview"><span style="font-size:32px; line-height:1;">${getDriveFileEmoji(ext)}</span><span class="pacha-drive-ext-badge ext-${escapeRecHtml(ext)}">${escapeRecHtml(ext.toUpperCase())}</span></div>`;

            return `
              <div class="pacha-drive-file-card">
                <div class="pacha-drive-file-top">
                  <div class="pacha-drive-file-head-title" title="${escapeRecHtml(fl.name)}">
                    <span style="font-size:15px; flex-shrink:0;">${getDriveFileEmoji(ext)}</span>
                    <span class="pacha-drive-card-title">${escapeRecHtml(fl.name)}</span>
                  </div>
                  ${menuHtml}
                </div>
                <div class="pacha-drive-thumb-box">
                  ${thumbHtml}
                </div>
                <div class="pacha-drive-card-sub" style="display:flex; justify-content:space-between; align-items:center;">
                  <span>${escapeRecHtml(fl.size || '—')}</span>
                  <span>${fl.bunny_path ? '☁️ Nube' : 'Local'}</span>
                </div>
              </div>
            `;
          }).join('')}
        </div>
      </div>`;
    }

    box.innerHTML = html;
    updateRecLivePreview();
  }

  window.removeManualDriveFolder = (folderName) => {
    const state = resolveCurrentDriveState();
    const list = state.currentFolder ? state.currentFolder.folders : recWizardFolders;
    const idx = list.findIndex(f => f.name === folderName);
    if (idx !== -1) {
      list.splice(idx, 1);
      renderRecFoldersList();
    }
  };

  window.removeManualDriveFile = (fileIdx) => {
    const state = resolveCurrentDriveState();
    if (state.currentFolder && Array.isArray(state.currentFolder.files)) {
      state.currentFolder.files.splice(fileIdx, 1);
      renderRecFoldersList();
    }
  };

  window.recUpdateFolderName = (fIdx, val) => { if (recWizardFolders[fIdx]) recWizardFolders[fIdx].name = val; };
  window.recUpdateFolderNameByPath = (pathStr, val) => {
    const node = getFolderNodeByPath(pathStr);
    if (node) node.name = val;
  };
  window.recUpdateFileField = (fIdx, fileIdx, key, val) => {
    if (recWizardFolders[fIdx] && recWizardFolders[fIdx].files && recWizardFolders[fIdx].files[fileIdx]) {
      recWizardFolders[fIdx].files[fileIdx][key] = val;
    }
  };
  window.recUpdateFileFieldByPath = (pathStr, fileIdx, key, val) => {
    const node = getFolderNodeByPath(pathStr);
    if (node && node.files && node.files[fileIdx]) {
      node.files[fileIdx][key] = val;
    }
  };
  window.addRecFolderItem = () => {
    recWizardFolders.push({
      name: `0${recWizardFolders.length + 1}. Nueva Carpeta`,
      folders: [],
      files: [{ name: 'Plantilla_Editable.xlsx', ext: 'xlsx', size: '1.8 MB', description: 'Plantilla editable lista para usar.' }]
    });
    renderRecFoldersList();
  };
  window.addRecSubfolderByPath = (pathStr) => {
    const node = getFolderNodeByPath(pathStr);
    if (!node) return;
    node.folders = node.folders || [];
    node.folders.push({
      name: `Subcarpeta 0${node.folders.length + 1}`,
      folders: [],
      files: []
    });
    renderRecFoldersList();
  };
  window.removeRecFolderItem = (fIdx) => { recWizardFolders.splice(fIdx, 1); renderRecFoldersList(); };
  window.removeRecFolderByPath = (pathStr) => { removeFolderNodeByPath(pathStr); renderRecFoldersList(); };
  window.addRecFileToFolder = (fIdx) => {
    if (!recWizardFolders[fIdx]) return;
    recWizardFolders[fIdx].files = recWizardFolders[fIdx].files || [];
    recWizardFolders[fIdx].files.push({ name: 'Documento_Tecnico.docx', ext: 'docx', size: '1.2 MB', description: 'Archivo editable Word.' });
    renderRecFoldersList();
  };
  window.addRecFileToFolderByPath = (pathStr) => {
    const node = getFolderNodeByPath(pathStr);
    if (!node) return;
    node.files = node.files || [];
    node.files.push({ name: 'Documento_Tecnico.docx', ext: 'docx', size: '1.2 MB', description: 'Archivo editable Word.' });
    renderRecFoldersList();
  };
  window.removeRecFileFromFolder = (fIdx, fileIdx) => {
    if (recWizardFolders[fIdx] && recWizardFolders[fIdx].files) {
      recWizardFolders[fIdx].files.splice(fileIdx, 1);
      renderRecFoldersList();
    }
  };
  window.removeRecFileFromFolderByPath = (pathStr, fileIdx) => {
    const node = getFolderNodeByPath(pathStr);
    if (node && node.files) {
      node.files.splice(fileIdx, 1);
      renderRecFoldersList();
    }
  };

  window.syncBunnyProductFolders = async function (showFeedback = false) {
    const slug = getActiveRecProductSlug();
    if (!slug) {
      updateBunnyToolbarStatusUI();
      if (showFeedback) {
        alertRecError('Falta el Título', 'Escribe primero el título del producto en el Paso 1 para asignar su carpeta en Bunny.net.');
      }
      return;
    }

    const prodId = document.getElementById('recProdId')?.value || '';
    const qs = new URLSearchParams({ product_slug: slug });
    if (prodId) qs.set('product_id', prodId);

    try {
      const res = await fetch('/api/recursos/bunny/tree?' + qs.toString(), {
        headers: { 'Accept': 'application/json' }
      });
      const data = await res.json();
      if (!res.ok) {
        if (showFeedback) alertRecError('Error Bunny.net', data.message || 'No se pudo consultar Bunny.net.');
        return;
      }

      recBunnyState.configured = Boolean(data.configured);
      recBunnyState.enabled = Boolean(data.enabled);
      recBunnyState.rootPath = data.root_path || '';

      if (recBunnyState.enabled && Array.isArray(data.folders)) {
        if (data.folders.length > 0 || showFeedback) {
          recWizardFolders = data.folders.map(cloneRecFolderNode).filter(Boolean);
        }
      }
      renderRecFoldersList();
      if (showFeedback) {
        const countFiles = (data.stats && data.stats.files) || 0;
        const countFol = (data.stats && data.stats.folders) || 0;
        notifyRec(`Sincronizado con Bunny.net: ${countFol} carpeta(s), ${countFiles} archivo(s).`, 'success');
      }
    } catch (e) {
      updateBunnyToolbarStatusUI();
      if (showFeedback) alertRecError('Error de Red', 'No se pudo conectar con el servidor para consultar Bunny.net.');
    }
  };

  window.createBunnyFolderPrompt = async function (parentPath = null) {
    const slug = getActiveRecProductSlug();
    if (!slug) {
      alertRecError('Falta el Título', 'Escribe primero el título del producto en el Paso 1.');
      return;
    }
    if (!recBunnyState.enabled) {
      alertRecError('Bunny.net no activo', 'Activa y configura Bunny.net en Ajustes → Integraciones & API primero.');
      return;
    }

    const effectiveParent = (parentPath !== null && parentPath !== undefined)
      ? parentPath
      : getCurrentDriveBunnyPath();

    const result = await Swal.fire({
      title: effectiveParent ? 'Nueva Subcarpeta' : 'Nueva Carpeta en Drive',
      html: `<div class="pacha-swal-body-text">Se creará dentro de: <code>/${escapeRecHtml(effectiveParent || recBunnyState.rootPath || ('PachaDash/' + slug))}</code></div>`,
      input: 'text',
      inputPlaceholder: 'Ej. 01. Matrices Excel',
      showCancelButton: true,
      confirmButtonText: 'Crear Carpeta',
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

    const folderName = (result.value || '').trim();
    if (!result.isConfirmed || !folderName) return;

    try {
      const res = await fetch('/api/recursos/bunny/folder', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken(),
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          product_slug: slug,
          product_id: document.getElementById('recProdId')?.value || null,
          parent_path: effectiveParent || '',
          folder_name: folderName
        })
      });
      const data = await res.json();
      if (!res.ok || data.status !== 'success') {
        alertRecError('No se pudo crear', data.message || 'Error creando carpeta en Bunny.net.');
        return;
      }
      recWizardFolders = (data.folders || []).map(cloneRecFolderNode).filter(Boolean);
      renderRecFoldersList();
      notifyRec(data.message || 'Carpeta creada en Bunny.net.', 'success');
    } catch (e) {
      alertRecError('Error de Red', 'Error al crear carpeta en Bunny.net.');
    }
  };

  window.triggerBunnyFilesUpload = function (targetPath = null) {
    if (!getActiveRecProductSlug()) {
      alertRecError('Falta el Título', 'Escribe primero el título del producto en el Paso 1.');
      return;
    }
    if (!recBunnyState.enabled) {
      alertRecError('Bunny.net no activo', 'Activa y configura Bunny.net en Ajustes → Integraciones & API primero.');
      return;
    }
    recBunnyState.targetPath = (targetPath !== null && targetPath !== undefined)
      ? targetPath
      : getCurrentDriveBunnyPath();
    const inp = document.getElementById('recBunnyFilesInput');
    if (inp) {
      inp.value = '';
      inp.click();
    }
  };

  window.triggerBunnyDirectoryUpload = function (targetPath = null) {
    if (!getActiveRecProductSlug()) {
      alertRecError('Falta el Título', 'Escribe primero el título del producto en el Paso 1.');
      return;
    }
    if (!recBunnyState.enabled) {
      alertRecError('Bunny.net no activo', 'Activa y configura Bunny.net en Ajustes → Integraciones & API primero.');
      return;
    }
    recBunnyState.targetPath = (targetPath !== null && targetPath !== undefined)
      ? targetPath
      : getCurrentDriveBunnyPath();
    const inp = document.getElementById('recBunnyDirInput');
    if (inp) {
      inp.value = '';
      inp.click();
    }
  };

  async function uploadEntriesBatchToBunny(entries, emptyDirs = [], targetPathOverride = null) {
    const slug = getActiveRecProductSlug();
    if (!slug) return;

    const validEntries = (entries || []).filter(item => {
      const n = (item?.file?.name || '').toLowerCase();
      return n && n !== '.ds_store' && n !== 'thumbs.db';
    });
    if (!validEntries.length && !emptyDirs.length) return;

    const targetDir = (targetPathOverride !== null && targetPathOverride !== undefined)
      ? targetPathOverride
      : (recBunnyState.targetPath || getCurrentDriveBunnyPath());

    const progBox = document.getElementById('recBunnyUploadProgress');
    const progLbl = document.getElementById('recBunnyProgressLabel');
    const progPct = document.getElementById('recBunnyProgressPct');
    const progBar = document.getElementById('recBunnyProgressBar');

    if (progBox) progBox.style.display = 'block';

    const prodId = document.getElementById('recProdId')?.value || '';
    for (const dirRelPath of emptyDirs) {
      await fetch('/api/recursos/bunny/folder', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken(),
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          product_slug: slug,
          product_id: prodId || null,
          parent_path: targetDir || '',
          folder_name: dirRelPath
        })
      }).catch(() => {});
    }

    let uploaded = 0;
    const failedFiles = [];

    for (let i = 0; i < validEntries.length; i++) {
      const { file, relativePath } = validEntries[i];
      const pct = Math.round((i / Math.max(1, validEntries.length)) * 100);
      if (progLbl) progLbl.textContent = `Subiendo (${i + 1}/${validEntries.length}): ${relativePath || file.name}`;
      if (progPct) progPct.textContent = `${pct}%`;
      if (progBar) progBar.style.width = `${pct}%`;

      let fileOk = false;
      let fileErr = '';

      for (let attempt = 0; attempt < 2 && !fileOk; attempt++) {
        const fd = new FormData();
        fd.append('product_slug', slug);
        if (prodId) fd.append('product_id', prodId);
        if (targetDir) fd.append('target_path', targetDir);
        if (relativePath) fd.append('relative_path', relativePath);
        fd.append('skip_tree', '1');
        fd.append('file', file);

        try {
          const res = await fetch('/api/recursos/bunny/upload', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken(), 'Accept': 'application/json' },
            body: fd
          });
          const rawText = await res.text();
          let data = {};
          try { data = JSON.parse(rawText); } catch (parseErr) {}

          if (res.ok && data.status === 'success') {
            fileOk = true;
            uploaded += 1;
          } else {
            fileErr = data.message || (data.errors && Object.values(data.errors).flat()[0]) || `HTTP ${res.status}`;
            if (res.status < 500 && res.status !== 429) {
              break;
            }
          }
        } catch (err) {
          fileErr = 'Error de red';
        }
      }

      if (!fileOk) {
        failedFiles.push(`${relativePath || file.name} (${fileErr || 'error'})`);
      }
    }

    if (progBar) progBar.style.width = '100%';
    if (progPct) progPct.textContent = '100%';

    if (uploaded > 0 || emptyDirs.length > 0) {
      await syncBunnyProductFolders(false);
    }

    setTimeout(() => {
      if (progBox) progBox.style.display = 'none';
      if (progBar) progBar.style.width = '0%';
    }, 600);

    if ((uploaded > 0 || emptyDirs.length > 0) && !failedFiles.length) {
      notifyRec(
        uploaded > 0 ? `Se subieron ${uploaded} archivo(s) al Drive.` : 'Carpeta(s) creadas en el Drive.',
        'success'
      );
    } else if (uploaded > 0 && failedFiles.length) {
      alertRecError(
        'Subida Parcial',
        `Se subieron ${uploaded} archivo(s), pero ${failedFiles.length} fallaron: ${failedFiles.slice(0, 3).join(', ')}`
      );
    } else if (failedFiles.length) {
      alertRecError('Error de Subida', `No se pudo subir: ${failedFiles.slice(0, 3).join(', ')}`);
    }
  }

  window.handleBunnyFilesSelected = async function (inputEl, isDirectoryMode) {
    const files = Array.from((inputEl && inputEl.files) || []);
    if (!files.length) return;
    const entries = files.map(file => ({
      file,
      relativePath: isDirectoryMode && file.webkitRelativePath ? file.webkitRelativePath : ''
    }));
    await uploadEntriesBatchToBunny(entries, [], recBunnyState.targetPath);
  };

  function readAllDirectoryEntriesSyncLoop(dirEntry) {
    return new Promise((resolve) => {
      const reader = dirEntry.createReader();
      const allEntries = [];
      const readNext = () => {
        reader.readEntries((batch) => {
          if (!batch || !batch.length) {
            resolve(allEntries);
            return;
          }
          allEntries.push(...batch);
          readNext();
        }, () => resolve(allEntries));
      };
      readNext();
    });
  }

  async function readDirectoryEntryAsync(dirEntry, basePath = '') {
    const collectedFiles = [];
    const collectedEmptyDirs = [];
    const children = await readAllDirectoryEntriesSyncLoop(dirEntry);

    if (!children.length && basePath) {
      collectedEmptyDirs.push(basePath);
      return { files: collectedFiles, emptyDirs: collectedEmptyDirs };
    }

    for (const entry of children) {
      const rel = basePath ? `${basePath}/${entry.name}` : entry.name;
      if (entry.isDirectory) {
        const sub = await readDirectoryEntryAsync(entry, rel);
        collectedFiles.push(...sub.files);
        collectedEmptyDirs.push(...sub.emptyDirs);
      } else if (entry.isFile) {
        await new Promise((resFile) => {
          entry.file((fileObj) => {
            collectedFiles.push({ file: fileObj, relativePath: rel });
            resFile();
          }, () => resFile());
        });
      }
    }

    return { files: collectedFiles, emptyDirs: collectedEmptyDirs };
  }

  window.handlePachaDriveDragOver = function (e) {
    e.preventDefault();
    e.stopPropagation();
    document.getElementById('pachaDriveDropzone')?.classList.add('is-dragover');
  };

  window.handlePachaDriveDragLeave = function (e) {
    e.preventDefault();
    e.stopPropagation();
    const dz = document.getElementById('pachaDriveDropzone');
    if (dz && !dz.contains(e.relatedTarget)) {
      dz.classList.remove('is-dragover');
    }
  };

  window.handlePachaDriveDrop = async function (e) {
    e.preventDefault();
    e.stopPropagation();
    document.getElementById('pachaDriveDropzone')?.classList.remove('is-dragover');

    if (!getActiveRecProductSlug()) {
      alertRecError('Falta el Título', 'Escribe primero el título del producto en el Paso 1.');
      return;
    }
    if (!recBunnyState.enabled) {
      alertRecError('Bunny.net no activo', 'Activa y configura Bunny.net en Ajustes → Integraciones & API primero.');
      return;
    }

    const dt = e.dataTransfer;
    if (!dt) return;

    // Capturar síncronamente todas las entradas ANTES de cualquier await (Chrome limpia DataTransfer tras el primer await)
    const rootEntries = [];
    const items = Array.from(dt.items || []);
    for (const item of items) {
      if (typeof item.webkitGetAsEntry === 'function') {
        const entry = item.webkitGetAsEntry();
        if (entry) rootEntries.push(entry);
      }
    }
    const fallbackFiles = Array.from(dt.files || []);

    const entries = [];
    const emptyDirs = [];

    if (rootEntries.length) {
      for (const entry of rootEntries) {
        if (entry.isDirectory) {
          const sub = await readDirectoryEntryAsync(entry, entry.name);
          entries.push(...sub.files);
          emptyDirs.push(...sub.emptyDirs);
        } else if (entry.isFile) {
          await new Promise((resFile) => {
            entry.file((fileObj) => {
              entries.push({ file: fileObj, relativePath: '' });
              resFile();
            }, () => resFile());
          });
        }
      }
    } else {
      fallbackFiles.forEach(fileObj => {
        entries.push({ file: fileObj, relativePath: '' });
      });
    }

    await uploadEntriesBatchToBunny(entries, emptyDirs, getCurrentDriveBunnyPath());
  };

  window.deleteBunnyObjectItem = async function (bunnyPath, isDirectory, displayName) {
    const slug = getActiveRecProductSlug();
    if (!slug || !bunnyPath) return;

    const ok = await Swal.fire({
      title: isDirectory ? '¿Eliminar Carpeta de Bunny.net?' : '¿Eliminar Archivo de Bunny.net?',
      html: `<div class="pacha-swal-body-text">Se eliminará <strong>${escapeRecHtml(displayName || bunnyPath)}</strong> del almacenamiento en Bunny.net. Esta acción no se puede deshacer.</div>`,
      showCancelButton: true,
      confirmButtonText: 'Sí, Eliminar',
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
      reverseButtons: true
    });
    if (!ok.isConfirmed) return;

    try {
      const res = await fetch('/api/recursos/bunny/object', {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken(),
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          product_slug: slug,
          product_id: document.getElementById('recProdId')?.value || null,
          bunny_path: bunnyPath,
          is_directory: Boolean(isDirectory)
        })
      });
      const data = await res.json();
      if (!res.ok || data.status !== 'success') {
        alertRecError('Error al Eliminar', data.message || 'No se pudo eliminar en Bunny.net.');
        return;
      }
      recWizardFolders = (data.folders || []).map(cloneRecFolderNode).filter(Boolean);
      renderRecFoldersList();
      notifyRec(data.message || 'Eliminado de Bunny.net.', 'success');
    } catch (e) {
      alertRecError('Error de Red', 'No se pudo conectar para eliminar el archivo.');
    }
  };
  window.autoGenerateRecFoldersFromModules = () => {
    const generated = [
      {
        name: '00. Guía de Inicio y Licencia',
        files: [
          { name: 'Leeme_Primero_Guia_Rapida.pdf', ext: 'pdf', size: '1.2 MB', description: 'Guía rápida de implementación.' },
          { name: 'Licencia_Uso_Profesional_Pachabol.pdf', ext: 'pdf', size: '420 KB', description: 'Licencia digital autorizada.' }
        ]
      }
    ];
    const exts = ['xlsx', 'docx', 'pdf'];
    recWizardModules.forEach((mod, idx) => {
      const files = (mod.items || []).map((it, i) => {
        const ext = exts[(idx + i) % exts.length];
        return {
          name: (slugifyRec(it).replace(/-/g, '_') || 'archivo_' + (i + 1)) + '.' + ext,
          ext,
          size: '1.6 MB',
          description: it
        };
      });
      generated.push({
        name: `${mod.num || String(idx + 1).padStart(2, '0')}. ${mod.title}`,
        files
      });
    });
    recWizardFolders = generated;
    renderRecFoldersList();
    notifyRec('Carpetas y archivos generados desde los módulos.', 'success');
  };

  function renderRecWizardSummary() {
    const box = document.getElementById('recWizardSummaryBox');
    if (!box) return;
    const title = document.getElementById('recProdTitle')?.value || 'Sin título';
    const slug = document.getElementById('recProdSlug')?.value || slugifyRec(title);
    const catSel = document.getElementById('recProdCategorySlug');
    const catText = catSel && catSel.selectedOptions[0] ? catSel.selectedOptions[0].textContent : '';
    const pricing = getRecComputedPricing();
    const isActive = Boolean(document.getElementById('recProdIsActive')?.checked);
    const cover = (recWizardGallery[0] && recWizardGallery[0].src) ? recWizardGallery[0].src : 'images/card-syso-pro.jpg';
    const treeStats = countRecFoldersTreeStats(recWizardFolders);
    const totalFiles = treeStats.files;

    box.innerHTML = `
      <div class="rec-summary-cover">
        <img src="${escapeRecHtml(resolveRecAssetUrl(cover))}" alt="${escapeRecHtml(title)}" />
      </div>
      <div>
        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
          <span class="tag-badge tag-green">${escapeRecHtml(catText)}</span>
          ${isActive ? '<span class="tag-badge tag-green">🌐 Publicado (Visible en tienda)</span>' : '<span class="tag-badge tag-orange">📝 Borrador (Oculto en tienda)</span>'}
        </div>
        <h3 style="margin:8px 0 4px; font-size:18px; color:var(--ink);">${escapeRecHtml(title)}</h3>
        <small style="color:var(--muted);">URL automática: /detalle/${escapeRecHtml(slug)}</small>
        <div style="margin-top:10px; display:flex; align-items:baseline; gap:10px;">
          <strong style="font-size:22px; color:#06454a;">Bs. ${pricing.price_bob.toFixed(2)}</strong>
          ${pricing.hasDiscount ? `<span style="font-size:13px; color:var(--muted); text-decoration:line-through;">Bs. ${pricing.old_price_bob.toFixed(2)}</span>` : ''}
          ${pricing.hasDiscount && pricing.discount_text ? `<span class="tag-badge tag-orange">${escapeRecHtml(pricing.discount_text)}</span>` : ''}
        </div>
        <div class="rec-summary-metrics">
          <span class="rec-summary-chip">🖼️ ${recWizardGallery.length} imagen(es) en galería</span>
          <span class="rec-summary-chip">📚 ${recWizardModules.length} módulo(s)</span>
          <span class="rec-summary-chip">📂 ${treeStats.folders} carpeta(s) / ${totalFiles} archivo(s)</span>
          <span class="rec-summary-chip">✅ ${recWizardFeatures.length} beneficios en oferta</span>
        </div>
      </div>
    `;
  }

  window.goToRecWizardStep = function (step) {
    recWizardStep = Math.min(6, Math.max(1, Number(step)));

    document.querySelectorAll('#recWizardStepsBar .rec-step-pill').forEach(btn => {
      const s = Number(btn.getAttribute('data-step'));
      btn.classList.toggle('active', s === recWizardStep);
      btn.classList.toggle('completed', s < recWizardStep);
    });
    document.querySelectorAll('#recursos-panel-producto-editor .rec-step-pane').forEach(pane => {
      pane.classList.toggle('active', Number(pane.getAttribute('data-step-pane')) === recWizardStep);
    });
    updateRecLivePreview();

    const prevBtn = document.getElementById('recWizardPrevBtn');
    const nextBtn = document.getElementById('recWizardNextBtn');
    const submitBtn = document.getElementById('recWizardSubmitBtn');
    if (prevBtn) prevBtn.disabled = recWizardStep === 1;
    if (nextBtn) nextBtn.style.display = recWizardStep === 6 ? 'none' : 'inline-flex';
    if (submitBtn) submitBtn.style.display = recWizardStep === 6 ? 'inline-flex' : 'none';

    if (recWizardStep === 5) {
      syncBunnyProductFolders(false);
    } else if (recWizardStep === 6) {
      renderRecWizardSummary();
    }
    syncProductEditorUrlParams();
  };

  window.nextRecWizardStep = function () {
    if (recWizardStep === 1) {
      const t = document.getElementById('recProdTitle')?.value.trim();
      if (!t) {
        notifyRec('Ingresa el título del producto antes de continuar.', 'error');
        return;
      }
    }
    goToRecWizardStep(recWizardStep + 1);
  };

  window.prevRecWizardStep = function () {
    goToRecWizardStep(recWizardStep - 1);
  };

  window.openModalRecursosProducto = async function (prodId = null, initialStep = 1, initialDrivePath = []) {
    if (!recCategoriesCache.length) {
      await loadRecursosCategories();
    }
    syncCategorySelectors();

    const editorPanel = document.getElementById('recursos-panel-producto-editor');
    const titleHeader = document.getElementById('modalRecProdTitle');
    const p = prodId ? recProductsCache.find(item => Number(item.id) === Number(prodId)) : null;
    recEditingProductObj = p || null;

    document.getElementById('recProdId').value = p ? p.id : '';
    document.getElementById('recProdTitle').value = p ? p.title : '';
    autoSlugRecProduct();
    document.getElementById('recProdCategorySlug').value = p ? p.category_slug : (recCategoriesCache[0]?.slug || 'syso');
    document.getElementById('recProdSubtitle').value = p ? (p.subtitle || '') : 'Documentación técnica editable en Word y Excel con normativa vigente lista para tus proyectos.';
    document.getElementById('recProdFilesInfo').value = p ? (p.files_info || 'Editable Word / Excel') : 'Editable Word / Excel';
    document.getElementById('recProdFormatLabel').value = p ? (p.format_label || 'Word / Excel') : 'Word / Excel';
    document.getElementById('recProdSizeLabel').value = p ? (p.size_label || 'Descarga 24/7') : 'Descarga 24/7';
    document.getElementById('recProdBadge').value = p ? (p.badge || 'PACK RECOMENDADO') : 'PACK RECOMENDADO';
    setRecProductVisibility(p ? Boolean(p.is_active) : true);

    const normalEl = document.getElementById('recProdNormalPrice');
    const discPriceEl = document.getElementById('recProdDiscountPrice');
    if (p) {
      const pPrice = Number(p.price_bob || 0);
      const pOld = Number(p.old_price_bob || 0);
      if (pOld > pPrice && pOld > 0) {
        if (normalEl) normalEl.value = pOld;
        if (discPriceEl) discPriceEl.value = pPrice;
      } else {
        if (normalEl) normalEl.value = pPrice;
        if (discPriceEl) discPriceEl.value = '';
      }
    } else {
      if (normalEl) normalEl.value = 50;
      if (discPriceEl) discPriceEl.value = 45;
    }
    recalcRecDiscount();

    const bonus = (p && p.bonus) ? p.bonus : {};
    document.getElementById('recProdBonusTitle').value = bonus.title || 'BONUS ESTRATÉGICO:';
    document.getElementById('recProdBonusSubtitle').value = bonus.subtitle || 'Acceso Inmediato + Soporte Técnico';
    document.getElementById('recProdBonusDesc').value = bonus.desc || 'Utiliza los recursos en cualquier momento adaptándolos a tus necesidades profesionales.';
    document.getElementById('recProdBonusBadge').value = bonus.badge || 'Sin costo adicional';

    recWizardFeatures = (p && Array.isArray(p.features) && p.features.length)
      ? [...p.features]
      : ['Descarga inmediata 24/7', '100% Editable en Excel y Word', 'Pago con QR, Tarjeta o PayPal'];
    recWizardGallery = (p && Array.isArray(p.gallery) && p.gallery.length)
      ? p.gallery.map(g => ({ ...g }))
      : [{ src: 'images/card-syso-pro.jpg', alt: p ? p.title : 'Nuevo Recurso' }];
    recWizardModules = (p && Array.isArray(p.modules) && p.modules.length)
      ? p.modules.map(m => ({ ...m, items: [...(m.items || [])] }))
      : [
          { num: '01', icon: 'file-spreadsheet', title: 'Documentación Técnica Completa', items: ['Estructura profesional editable', 'Normativa vigente'] },
          { num: '02', icon: 'clipboard-check', title: 'Matrices y Planillas Excel', items: ['Hojas automatizadas', 'Listas para implementar'] }
        ];
    recDrivePathNames = Array.isArray(initialDrivePath) ? initialDrivePath.filter(Boolean) : [];
    recWizardFolders = (p && Array.isArray(p.folders) && p.folders.length)
      ? p.folders.map(cloneRecFolderNode).filter(Boolean)
      : [];

    document.querySelectorAll('#sidebar-recursos-cluster .capsule-icon-item[data-rec-tab]').forEach(el => {
      el.classList.toggle('active', el.getAttribute('data-rec-tab') === 'productos');
    });
    document.querySelectorAll('.rec-cms-panel').forEach(panel => {
      panel.classList.toggle('active', panel === editorPanel);
    });
    const topHdr = document.querySelector('#tabview-recursos .rec-cms-header-card');
    if (topHdr) topHdr.style.display = 'none';

    renderRecFeaturesList();
    renderRecGalleryList();
    renderRecModulesList();
    renderRecFoldersList();
    goToRecWizardStep(initialStep || 1);
    updateRecLivePreview();
    syncBunnyProductFolders(false);

    if (titleHeader) {
      titleHeader.textContent = p ? `📦 Gestionar Producto: ${p.title}` : '✨ Crear Nuevo Producto';
    }

    syncProductEditorUrlParams();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  window.closeModalRecursosProducto = function () {
    switchRecursosTab('productos');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  window.saveRecursosProduct = async function (e) {
    e.preventDefault();
    const catSel = document.getElementById('recProdCategorySlug');
    const catSlug = catSel ? catSel.value : 'syso';
    const catObj = recCategoriesCache.find(c => c.slug === catSlug);
    const pricing = getRecComputedPricing();
    autoSlugRecProduct();

    const payload = {
      id: document.getElementById('recProdId').value || null,
      title: document.getElementById('recProdTitle').value,
      slug: document.getElementById('recProdSlug').value,
      category_slug: catSlug,
      category_label: catObj ? (catObj.short_name || catObj.name) : 'SYSO / SST',
      subtitle: document.getElementById('recProdSubtitle').value,
      files_info: document.getElementById('recProdFilesInfo').value,
      format_label: document.getElementById('recProdFormatLabel').value,
      size_label: document.getElementById('recProdSizeLabel').value,
      badge: document.getElementById('recProdBadge').value,
      featured: recEditingProductObj ? Boolean(recEditingProductObj.featured) : false,
      is_top_seller: recEditingProductObj ? Boolean(recEditingProductObj.is_top_seller) : false,
      is_active: Boolean(document.getElementById('recProdIsActive').checked),
      price_bob: pricing.price_bob,
      old_price_bob: pricing.old_price_bob,
      discount_text: pricing.discount_text,
      features: recWizardFeatures,
      gallery: recWizardGallery,
      modules: recWizardModules,
      folders: recWizardFolders,
      bonus: {
        title: document.getElementById('recProdBonusTitle').value,
        subtitle: document.getElementById('recProdBonusSubtitle').value,
        desc: document.getElementById('recProdBonusDesc').value,
        badge: document.getElementById('recProdBonusBadge').value
      }
    };

    try {
      const res = await fetch('/api/recursos/products', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (!res.ok || data.status !== 'success') {
        alertRecError('Verifica los campos', data.message || 'Verifica los campos del producto.');
        return;
      }
      closeModalRecursosProducto();
      alertRecSuccess('¡Producto Guardado!', data.message);
      await loadRecursosProducts();
      loadRecursosDashboardStats();
      loadRecursosCategories();
    } catch (err) {
      alertRecError('Error al Guardar', 'Error guardando producto.');
    }
  };

  /* ================= MARKETING: CUPONES Y DESCUENTOS ================= */
  window.switchRecursosMarketingTab = function (tab) {
    const target = tab === 'descuentos' ? 'descuentos' : 'cupones';
    document.querySelectorAll('.rec-mkt-tab-btn').forEach(btn => {
      btn.classList.toggle('active', btn.getAttribute('data-mkt-tab') === target);
    });
    document.querySelectorAll('.rec-mkt-pane').forEach(pane => {
      pane.classList.toggle('active', pane.id === 'rec-mkt-' + target);
    });
    if (target === 'cupones') {
      loadRecursosCoupons(recCouponsPage || 1);
    } else {
      loadRecursosDiscounts(recDiscountsPage || 1);
    }
  };

  window.filterChecklistItems = function (listId, query) {
    const container = document.getElementById(listId);
    if (!container) return;
    const q = (query || '').trim().toLowerCase();
    container.querySelectorAll('.rec-checklist-item').forEach(item => {
      const hay = (item.getAttribute('data-search') || '').toLowerCase();
      item.style.display = (!q || hay.includes(q)) ? 'flex' : 'none';
    });
  };

  function renderScopeCategoriesCheckboxes(containerId, selectedSlugs = []) {
    const box = document.getElementById(containerId);
    if (!box) return;
    const selected = Array.isArray(selectedSlugs) ? selectedSlugs : [];
    if (!recCategoriesCache.length) {
      box.innerHTML = '<small style="color:var(--muted);">No hay categorías cargadas.</small>';
      return;
    }
    box.innerHTML = recCategoriesCache.map(c => {
      const checked = selected.includes(c.slug) ? 'checked' : '';
      return `
        <label class="rec-check-pill">
          <input type="checkbox" value="${escapeRecHtml(c.slug)}" ${checked} />
          <span>${escapeRecHtml(c.short_name || c.name)}</span>
        </label>
      `;
    }).join('');
  }

  function renderScopeProductsCheckboxes(containerId, selectedIds = []) {
    const box = document.getElementById(containerId);
    if (!box) return;
    const selected = Array.isArray(selectedIds) ? selectedIds.map(Number) : [];
    if (!recProductsCache.length) {
      box.innerHTML = '<div style="padding:12px; color:var(--muted); font-size:12.5px;">No hay productos disponibles todavía.</div>';
      return;
    }
    box.innerHTML = recProductsCache.map(p => {
      const checked = selected.includes(Number(p.id)) ? 'checked' : '';
      const searchStr = `${p.title || ''} ${p.category_label || ''} ${p.category_slug || ''}`;
      return `
        <label class="rec-checklist-item" data-search="${escapeRecHtml(searchStr)}">
          <input type="checkbox" value="${Number(p.id)}" ${checked} />
          <span style="flex:1; font-weight:600; font-size:12.5px;">${escapeRecHtml(p.title)}</span>
          <small style="color:var(--muted);">${escapeRecHtml(p.category_label || p.category_slug)} · Bs. ${Number(p.price_bob || 0).toFixed(0)}</small>
        </label>
      `;
    }).join('');
  }

  function renderRecPaginationBar(containerId, pagination, loaderName) {
    const bar = document.getElementById(containerId);
    if (!bar) return;
    const p = pagination || { current_page: 1, last_page: 1, total: 0, from: 0, to: 0 };
    if (!p.total) {
      bar.innerHTML = '<small style="color:var(--muted);">0 registros encontrados</small>';
      return;
    }

    let btns = '';
    const prevDisabled = p.current_page <= 1 ? 'disabled' : '';
    const nextDisabled = p.current_page >= p.last_page ? 'disabled' : '';
    btns += `<button type="button" class="rec-page-btn" ${prevDisabled} onclick="${loaderName}(${Math.max(1, p.current_page - 1)})">‹ Anterior</button>`;
    for (let i = 1; i <= p.last_page; i++) {
      btns += `<button type="button" class="rec-page-btn ${i === p.current_page ? 'active' : ''}" onclick="${loaderName}(${i})">${i}</button>`;
    }
    btns += `<button type="button" class="rec-page-btn" ${nextDisabled} onclick="${loaderName}(${Math.min(p.last_page, p.current_page + 1)})">Siguiente ›</button>`;

    bar.innerHTML = `
      <small style="color:var(--ink-secondary); font-weight:600;">Mostrando ${p.from || 0}–${p.to || 0} de ${p.total}</small>
      <div class="rec-page-btns">${btns}</div>
    `;
  }

  function formatRecScopeSummary(scopeType, categories = [], products = []) {
    if (scopeType === 'categories') {
      if (!categories || !categories.length) return '<span class="tag-badge tag-orange">Sin categorías</span>';
      return categories.map(slug => {
        const cat = recCategoriesCache.find(c => c.slug === slug);
        const label = cat ? (cat.short_name || cat.name) : slug;
        return `<span class="rec-cat-theme-pill" style="margin:2px;">${escapeRecHtml(label)}</span>`;
      }).join(' ');
    }
    if (scopeType === 'products') {
      if (!products || !products.length) return '<span class="tag-badge tag-orange">0 productos</span>';
      const names = products.slice(0, 2).map(id => {
        const prod = recProductsCache.find(p => Number(p.id) === Number(id));
        return prod ? prod.title : `#${id}`;
      });
      const extra = products.length > 2 ? ` +${products.length - 2} más` : '';
      return `<div><strong>${products.length} producto(s)</strong><div style="font-size:11px; color:var(--muted);">${escapeRecHtml(names.join(', ') + extra)}</div></div>`;
    }
    return '<span class="tag-badge tag-green">Todo el catálogo</span>';
  }

  window.loadRecursosCoupons = async function (page = 1) {
    recCouponsPage = page;
    const q = document.getElementById('recCouponSearchInput')?.value || '';
    const status = document.getElementById('recCouponStatusFilter')?.value || 'all';
    const scope = document.getElementById('recCouponScopeFilter')?.value || 'all';

    try {
      const qs = new URLSearchParams({ page: String(page), per_page: '5', q, status, scope });
      const res = await fetch('/api/recursos/coupons?' + qs.toString());
      if (!res.ok) return;
      const data = await res.json();
      recCouponsCache = data.coupons || [];

      const sTotal = document.getElementById('recCouponStatTotal');
      const sActive = document.getElementById('recCouponStatActive');
      const sUses = document.getElementById('recCouponStatUses');
      if (sTotal) sTotal.textContent = data.stats?.total ?? 0;
      if (sActive) sActive.textContent = data.stats?.active ?? 0;
      if (sUses) sUses.textContent = data.stats?.total_uses ?? 0;

      const tbody = document.getElementById('recCouponsTbody');
      if (tbody) {
        if (!recCouponsCache.length) {
          tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:26px; color:var(--muted);">No se encontraron cupones con los filtros seleccionados.</td></tr>';
        } else {
          tbody.innerHTML = recCouponsCache.map(c => {
            const discountStr = c.discount_type === 'fixed'
              ? `Bs. ${Number(c.discount_value || 0).toFixed(2)}`
              : `${Number(c.discount_value || 0)}% OFF`;
            const minPurchase = Number(c.min_purchase_bob || 0) > 0
              ? `Mín: Bs. ${Number(c.min_purchase_bob).toFixed(0)}`
              : 'Sin mínimo';
            const used = Number(c.used_count || 0);
            const maxUses = c.max_uses ? Number(c.max_uses) : null;
            const pct = maxUses ? Math.min(100, Math.round((used / maxUses) * 100)) : 20;
            const limitText = maxUses ? `${used} / ${maxUses} usos` : `${used} / ∞ ilimitado`;
            const perUser = `${Number(c.per_user_limit || 1)} por usuario`;
            const vigText = (c.starts_at || c.expires_at)
              ? `${c.starts_at || 'Ahora'} → ${c.expires_at || 'Sin vencimiento'}`
              : 'Permanente';

            return `
              <tr>
                <td>
                  <strong style="font-size:13.5px; letter-spacing:0.4px; color:#06454a;">${escapeRecHtml(c.code)}</strong>
                  <div style="font-size:11.5px; color:var(--muted);">${escapeRecHtml(c.label || '')}</div>
                </td>
                <td>
                  <span class="tag-badge tag-green">${escapeRecHtml(discountStr)}</span>
                  <div style="font-size:11px; color:var(--muted); margin-top:4px;">${escapeRecHtml(minPurchase)}</div>
                </td>
                <td>${formatRecScopeSummary(c.scope_type, c.scope_categories, c.scope_products)}</td>
                <td>
                  <div style="font-size:12px; font-weight:700;">${escapeRecHtml(limitText)}</div>
                  <div class="rec-usage-bar-track"><div class="rec-usage-bar-fill" style="width:${pct}%;"></div></div>
                  <div style="font-size:11px; color:var(--muted); margin-top:2px;">${escapeRecHtml(perUser)}</div>
                </td>
                <td><small style="color:var(--ink-secondary);">${escapeRecHtml(vigText)}</small></td>
                <td>
                  <button type="button" class="tag-badge ${c.is_active ? 'tag-green' : 'tag-orange'}" style="border:none; cursor:pointer;" onclick="toggleRecCouponStatus(${c.id})" title="Cambiar estado">
                    ${c.is_active ? 'Activo' : 'Inactivo'}
                  </button>
                </td>
                <td style="text-align:right; white-space:nowrap;">
                  <div class="actions-buttons-cell">
                    <button type="button" class="btn-action-icon" title="Gestionar cupón" onclick="openModalRecursosCupon(${c.id})">${REC_SVG_EDIT}</button>
                    <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar cupón" onclick="deleteRecursosCoupon(${c.id})">${REC_SVG_TRASH}</button>
                  </div>
                </td>
              </tr>
            `;
          }).join('');
        }
      }

      renderRecPaginationBar('recCouponsPaginationBar', data.pagination, 'loadRecursosCoupons');
    } catch (e) {
      console.warn('Error cargando cupones:', e);
    }
  };

  window.toggleRecCouponScopeFields = function () {
    const scope = document.getElementById('recCouponScopeType')?.value || 'all';
    const catBox = document.getElementById('recCouponCategoriesBox');
    const prodBox = document.getElementById('recCouponProductsBox');
    if (catBox) catBox.style.display = scope === 'categories' ? 'block' : 'none';
    if (prodBox) prodBox.style.display = scope === 'products' ? 'block' : 'none';
  };

  window.openModalRecursosCupon = async function (couponId = null) {
    if (!recCategoriesCache.length) await loadRecursosCategories();
    if (!recProductsCache.length) await loadRecursosProducts();

    const modal = document.getElementById('modalRecursosCupon');
    const titleEl = document.getElementById('modalRecCouponTitle');
    const existing = couponId ? recCouponsCache.find(c => Number(c.id) === Number(couponId)) : null;

    document.getElementById('recCouponId').value = existing ? existing.id : '';
    document.getElementById('recCouponCode').value = existing ? existing.code : '';
    document.getElementById('recCouponLabel').value = existing ? (existing.label || '') : '';
    document.getElementById('recCouponType').value = existing ? (existing.discount_type || 'percent') : 'percent';
    document.getElementById('recCouponValue').value = existing ? Number(existing.discount_value || 15) : 15;
    document.getElementById('recCouponMinPurchase').value = existing ? Number(existing.min_purchase_bob || 0) : 0;
    document.getElementById('recCouponMaxUses').value = existing && existing.max_uses ? existing.max_uses : '';
    document.getElementById('recCouponUsedCount').value = existing ? Number(existing.used_count || 0) : 0;
    document.getElementById('recCouponPerUserLimit').value = existing ? Number(existing.per_user_limit || 1) : 1;
    document.getElementById('recCouponStartsAt').value = existing ? (existing.starts_at || '') : '';
    document.getElementById('recCouponExpiresAt').value = existing ? (existing.expires_at || '') : '';
    document.getElementById('recCouponScopeType').value = existing ? (existing.scope_type || 'all') : 'all';
    document.getElementById('recCouponIsActive').checked = existing ? !!existing.is_active : true;

    renderScopeCategoriesCheckboxes('recCouponCategoriesList', existing?.scope_categories || []);
    renderScopeProductsCheckboxes('recCouponProductsList', existing?.scope_products || []);
    toggleRecCouponScopeFields();

    if (titleEl) titleEl.textContent = existing ? `🎟️ Gestionar Cupón: ${existing.code}` : '🎟️ Nuevo Cupón de Descuento';
    if (modal) {
      modal.classList.add('active');
      modal.setAttribute('aria-hidden', 'false');
    }
  };

  window.closeModalRecursosCupon = function () {
    const modal = document.getElementById('modalRecursosCupon');
    if (modal) {
      modal.classList.remove('active');
      modal.setAttribute('aria-hidden', 'true');
    }
  };

  window.saveRecursosCoupon = async function (e) {
    e.preventDefault();
    const scopeCategories = Array.from(document.querySelectorAll('#recCouponCategoriesList input[type="checkbox"]:checked')).map(el => el.value);
    const scopeProducts = Array.from(document.querySelectorAll('#recCouponProductsList input[type="checkbox"]:checked')).map(el => Number(el.value));
    const maxUsesRaw = document.getElementById('recCouponMaxUses').value;

    const payload = {
      id: document.getElementById('recCouponId').value || null,
      code: document.getElementById('recCouponCode').value,
      label: document.getElementById('recCouponLabel').value,
      discount_type: document.getElementById('recCouponType').value,
      discount_value: Number(document.getElementById('recCouponValue').value || 0),
      min_purchase_bob: Number(document.getElementById('recCouponMinPurchase').value || 0),
      max_uses: maxUsesRaw !== '' ? Number(maxUsesRaw) : null,
      used_count: Number(document.getElementById('recCouponUsedCount').value || 0),
      per_user_limit: Number(document.getElementById('recCouponPerUserLimit').value || 1),
      starts_at: document.getElementById('recCouponStartsAt').value || null,
      expires_at: document.getElementById('recCouponExpiresAt').value || null,
      scope_type: document.getElementById('recCouponScopeType').value,
      scope_categories: scopeCategories,
      scope_products: scopeProducts,
      is_active: document.getElementById('recCouponIsActive').checked
    };

    try {
      const res = await fetch('/api/recursos/coupons', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (!res.ok || data.status !== 'success') {
        alertRecError('Verifica los datos', data.message || 'Verifica los datos del cupón.');
        return;
      }
      closeModalRecursosCupon();
      alertRecSuccess('¡Cupón Guardado!', data.message);
      loadRecursosCoupons(recCouponsPage || 1);
    } catch (err) {
      alertRecError('Error', 'Error guardando cupón.');
    }
  };

  window.toggleRecCouponStatus = async function (id) {
    try {
      const res = await fetch(`/api/recursos/coupons/${id}/toggle`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (data.status === 'success') {
        notifyRec('Estado del cupón actualizado.', 'success');
        loadRecursosCoupons(recCouponsPage || 1);
      }
    } catch (err) {
      alertRecError('Error', 'No se pudo actualizar el cupón.');
    }
  };

  window.deleteRecursosCoupon = async function (id) {
    const ok = await confirmRec('Eliminar Cupón', '¿Estás seguro de eliminar este cupón permanentemente?', 'Sí, eliminar', true);
    if (!ok) return;
    try {
      const res = await fetch(`/api/recursos/coupons/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        alertRecSuccess('Cupón Eliminado', data.message);
        loadRecursosCoupons(1);
      } else {
        alertRecError('Error', data.message || 'No se pudo eliminar el cupón.');
      }
    } catch (err) {
      alertRecError('Error', 'Error eliminando cupón.');
    }
  };

  window.loadRecursosDiscounts = async function (page = 1) {
    recDiscountsPage = page;
    const q = document.getElementById('recDiscountSearchInput')?.value || '';
    const targetType = document.getElementById('recDiscountTargetFilter')?.value || 'all_types';

    try {
      const qs = new URLSearchParams({ page: String(page), per_page: '5', q, target_type: targetType });
      const res = await fetch('/api/recursos/discounts?' + qs.toString());
      if (!res.ok) return;
      const data = await res.json();
      recDiscountsCache = data.discounts || [];

      const tbody = document.getElementById('recDiscountsTbody');
      if (tbody) {
        if (!recDiscountsCache.length) {
          tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:26px; color:var(--muted);">No hay ofertas o descuentos registrados.</td></tr>';
        } else {
          tbody.innerHTML = recDiscountsCache.map(d => {
            const valLabel = d.discount_type === 'fixed'
              ? `-Bs. ${Number(d.discount_value || 0).toFixed(2)}`
              : `-${Number(d.discount_value || 0)}% OFF`;
            const vigText = (d.starts_at || d.ends_at)
              ? `${d.starts_at || 'Ahora'} → ${d.ends_at || 'Indefinido'}`
              : 'Permanente';

            return `
              <tr>
                <td>
                  <strong style="font-size:13.5px; color:var(--ink);">${escapeRecHtml(d.name)}</strong>
                  <div style="margin-top:4px;">
                    <span class="tag-badge tag-green">${escapeRecHtml(d.badge_label || valLabel)}</span>
                  </div>
                </td>
                <td><strong style="color:#06454a;">${escapeRecHtml(valLabel)}</strong></td>
                <td>${formatRecScopeSummary(d.target_type, d.target_categories, d.target_products)}</td>
                <td><small style="color:var(--ink-secondary);">${escapeRecHtml(vigText)}</small></td>
                <td>${d.is_active ? '<span class="tag-badge tag-green">Activa</span>' : '<span class="tag-badge tag-orange">Pausada</span>'}</td>
                <td style="text-align:right; white-space:nowrap;">
                  <div class="actions-buttons-cell">
                    <button type="button" class="btn-action-icon" style="color:#0891b2;" title="Aplicar descuento a productos seleccionados" onclick="applyRecursosDiscount(${d.id})">${REC_SVG_ZAP}</button>
                    <button type="button" class="btn-action-icon" title="Gestionar oferta" onclick="openModalRecursosDescuento(${d.id})">${REC_SVG_EDIT}</button>
                    <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar oferta" onclick="deleteRecursosDiscount(${d.id})">${REC_SVG_TRASH}</button>
                  </div>
                </td>
              </tr>
            `;
          }).join('');
        }
      }

      renderRecPaginationBar('recDiscountsPaginationBar', data.pagination, 'loadRecursosDiscounts');
    } catch (e) {
      console.warn('Error cargando descuentos:', e);
    }
  };

  window.toggleRecDiscountTargetFields = function () {
    const targetType = document.getElementById('recDiscountTargetType')?.value || 'categories';
    const catBox = document.getElementById('recDiscountCategoriesBox');
    const prodBox = document.getElementById('recDiscountProductsBox');
    if (catBox) catBox.style.display = targetType === 'categories' ? 'block' : 'none';
    if (prodBox) prodBox.style.display = targetType === 'products' ? 'block' : 'none';
  };

  window.autoBadgeRecDiscount = function () {
    const type = document.getElementById('recDiscountType')?.value || 'percent';
    const val = Number(document.getElementById('recDiscountValue')?.value || 0);
    const badgeEl = document.getElementById('recDiscountBadge');
    if (!badgeEl) return;
    badgeEl.value = type === 'fixed' ? `-Bs. ${Math.round(val)} OFF` : `-${Math.round(val)}% OFF`;
  };

  window.openModalRecursosDescuento = async function (discountId = null) {
    if (!recCategoriesCache.length) await loadRecursosCategories();
    if (!recProductsCache.length) await loadRecursosProducts();

    const modal = document.getElementById('modalRecursosDescuento');
    const titleEl = document.getElementById('modalRecDiscountTitle');
    const existing = discountId ? recDiscountsCache.find(d => Number(d.id) === Number(discountId)) : null;

    document.getElementById('recDiscountId').value = existing ? existing.id : '';
    document.getElementById('recDiscountName').value = existing ? existing.name : '';
    document.getElementById('recDiscountType').value = existing ? (existing.discount_type || 'percent') : 'percent';
    document.getElementById('recDiscountValue').value = existing ? Number(existing.discount_value || 25) : 25;
    document.getElementById('recDiscountBadge').value = existing ? (existing.badge_label || '-25% OFF') : '-25% OFF';
    document.getElementById('recDiscountTargetType').value = existing ? (existing.target_type || 'categories') : 'categories';
    document.getElementById('recDiscountStartsAt').value = existing ? (existing.starts_at || '') : '';
    document.getElementById('recDiscountEndsAt').value = existing ? (existing.ends_at || '') : '';
    document.getElementById('recDiscountIsActive').checked = existing ? !!existing.is_active : true;
    document.getElementById('recDiscountApplyNow').checked = true;

    renderScopeCategoriesCheckboxes('recDiscountCategoriesList', existing?.target_categories || []);
    renderScopeProductsCheckboxes('recDiscountProductsList', existing?.target_products || []);
    toggleRecDiscountTargetFields();

    if (titleEl) titleEl.textContent = existing ? `🏷️ Gestionar Oferta: ${existing.name}` : '🏷️ Nueva Oferta / Descuento de Productos';
    if (modal) {
      modal.classList.add('active');
      modal.setAttribute('aria-hidden', 'false');
    }
  };

  window.closeModalRecursosDescuento = function () {
    const modal = document.getElementById('modalRecursosDescuento');
    if (modal) {
      modal.classList.remove('active');
      modal.setAttribute('aria-hidden', 'true');
    }
  };

  window.saveRecursosDiscount = async function (e) {
    e.preventDefault();
    const targetCategories = Array.from(document.querySelectorAll('#recDiscountCategoriesList input[type="checkbox"]:checked')).map(el => el.value);
    const targetProducts = Array.from(document.querySelectorAll('#recDiscountProductsList input[type="checkbox"]:checked')).map(el => Number(el.value));

    const payload = {
      id: document.getElementById('recDiscountId').value || null,
      name: document.getElementById('recDiscountName').value,
      badge_label: document.getElementById('recDiscountBadge').value,
      discount_type: document.getElementById('recDiscountType').value,
      discount_value: Number(document.getElementById('recDiscountValue').value || 0),
      target_type: document.getElementById('recDiscountTargetType').value,
      target_categories: targetCategories,
      target_products: targetProducts,
      starts_at: document.getElementById('recDiscountStartsAt').value || null,
      ends_at: document.getElementById('recDiscountEndsAt').value || null,
      is_active: document.getElementById('recDiscountIsActive').checked,
      apply_now: document.getElementById('recDiscountApplyNow').checked
    };

    try {
      const res = await fetch('/api/recursos/discounts', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (!res.ok || data.status !== 'success') {
        alertRecError('Verifica los datos', data.message || 'Verifica los datos del descuento.');
        return;
      }
      closeModalRecursosDescuento();
      alertRecSuccess('¡Oferta Guardada!', data.message);
      loadRecursosDiscounts(recDiscountsPage || 1);
      loadRecursosProducts();
    } catch (err) {
      alertRecError('Error', 'Error guardando descuento.');
    }
  };

  window.applyRecursosDiscount = async function (id) {
    try {
      const res = await fetch(`/api/recursos/discounts/${id}/apply`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (data.status === 'success') {
        alertRecSuccess('¡Descuento Aplicado!', data.message);
        loadRecursosDiscounts(recDiscountsPage || 1);
        loadRecursosProducts();
      } else {
        alertRecError('No se pudo aplicar', data.message || 'No se pudo aplicar el descuento.');
      }
    } catch (err) {
      alertRecError('Error', 'Error aplicando descuento a productos.');
    }
  };

  window.deleteRecursosDiscount = async function (id) {
    const ok = await confirmRec('Eliminar Oferta', '¿Estás seguro de eliminar esta campaña de descuento?', 'Sí, eliminar', true);
    if (!ok) return;
    try {
      const res = await fetch(`/api/recursos/discounts/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        alertRecSuccess('Oferta Eliminada', data.message);
        loadRecursosDiscounts(1);
      } else {
        alertRecError('Error', data.message || 'No se pudo eliminar la oferta.');
      }
    } catch (err) {
      alertRecError('Error', 'Error eliminando descuento.');
    }
  };

  /* ================= VENTAS Y CLIENTES DE RECURSOS ================= */
  window.loadRecursosSales = async function (page = 1) {
    recSalesPage = page;
    const q = document.getElementById('recSalesSearchInput')?.value || '';
    const status = document.getElementById('recSalesStatusFilter')?.value || 'all';

    try {
      const qs = new URLSearchParams({ page: String(page), per_page: '8', q, status });
      const res = await fetch('/api/recursos/sales?' + qs.toString());
      const data = await res.json();
      recSalesCache = data.sales || [];

      const sTotal = document.getElementById('recSalesStatTotal');
      const sPaid = document.getElementById('recSalesStatPaid');
      const sPend = document.getElementById('recSalesStatPending');
      const sRev = document.getElementById('recSalesStatRevenue');
      if (sTotal) sTotal.textContent = data.stats?.total_orders ?? 0;
      if (sPaid) sPaid.textContent = data.stats?.paid_orders ?? 0;
      if (sPend) sPend.textContent = data.stats?.pending_orders ?? 0;
      if (sRev) sRev.textContent = `Bs. ${Number(data.stats?.total_revenue_bob ?? 0).toFixed(2)}`;

      const tbody = document.getElementById('recSalesTbody');
      if (tbody) {
        if (!recSalesCache.length) {
          tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:26px; color:var(--muted);">No hay ventas registradas todavía.</td></tr>';
        } else {
          tbody.innerHTML = recSalesCache.map(s => {
            const items = Array.isArray(s.items) ? s.items : [];
            const itemsHtml = items.length
              ? items.map(it => `<div style="font-size:12px; margin-bottom:3px;"><strong>• ${escapeRecHtml(it.product_title)}</strong> <small style="color:var(--muted);">(Bs. ${Number(it.subtotal_bob || 0).toFixed(2)})</small></div>`).join('')
              : '<small style="color:var(--muted);">Sin ítems detallados</small>';
            const isPaid = String(s.status || '').toLowerCase() === 'pagado';
            const dateStr = s.purchased_at ? String(s.purchased_at).slice(0, 16) : '';

            return `
              <tr>
                <td>
                  <strong style="font-size:13px; color:#06454a;">${escapeRecHtml(s.invoice_number)}</strong>
                  <div style="font-size:11px; color:var(--muted);">${escapeRecHtml(dateStr)}</div>
                </td>
                <td>
                  <strong style="font-size:12.5px;">${escapeRecHtml(s.billing_name)}</strong>
                  <div style="font-size:11.5px; color:var(--ink-secondary);">${escapeRecHtml(s.billing_email)}</div>
                  <div style="font-size:11px; color:var(--muted);">CI/NIT: ${escapeRecHtml(s.billing_nit || 'S/N')} · ${escapeRecHtml(s.billing_company || 'Particular')}</div>
                </td>
                <td style="max-width:280px;">${itemsHtml}</td>
                <td>
                  <strong style="color:#06454a;">Bs. ${Number(s.total_bob || 0).toFixed(2)}</strong>
                  ${Number(s.discount_bob || 0) > 0 ? `<div style="font-size:11px; color:#059669;">Cupón ${escapeRecHtml(s.coupon_code || '')} (-Bs. ${Number(s.discount_bob).toFixed(2)})</div>` : ''}
                </td>
                <td>
                  <div style="font-size:12px; font-weight:700;">${escapeRecHtml(s.payment_method || 'Libélula')}</div>
                  ${s.libelula_codigo_recaudacion ? `<div style="font-size:11px; color:var(--muted);">Cód: ${escapeRecHtml(s.libelula_codigo_recaudacion)}</div>` : ''}
                </td>
                <td>
                  <span class="tag-badge ${isPaid ? 'tag-green' : 'tag-orange'}">${escapeRecHtml(s.status)}</span>
                </td>
                <td style="text-align:right; white-space:nowrap;">
                  <div class="actions-buttons-cell">
                    <button type="button" class="btn-action-icon" title="Ver detalle completo de la venta" onclick="viewRecursosSaleDetail(${s.id})">${REC_SVG_EYE}</button>
                    ${!isPaid && s.libelula_identificador ? `<button type="button" class="btn-action-icon" style="color:#0891b2;" title="Verificar pago en Libélula" onclick="verifyRecursosSaleLibelula(${s.id})">${REC_SVG_ZAP}</button>` : ''}
                    <button type="button" class="btn-action-icon" style="color:#168d08;" title="Enviar / Reenviar comprobante desde Notificaciones Pachabol" onclick="resendRecursosSaleEmail(${s.id})">${REC_SVG_MAIL}</button>
                    ${s.libelula_invoice_url ? `<a href="${escapeRecHtml(s.libelula_invoice_url)}" target="_blank" rel="noopener" class="btn-action-icon" title="Ver factura electrónica Libélula">${REC_SVG_EXT}</a>` : ''}
                  </div>
                </td>
              </tr>
            `;
          }).join('');
        }
      }

      renderRecPaginationBar('recSalesPaginationBar', data.pagination, 'loadRecursosSales');
    } catch (e) {
      console.warn('Error cargando ventas de Recursos:', e);
    }
  };

  window.viewRecursosSaleDetail = function (id) {
    const s = recSalesCache.find(item => Number(item.id) === Number(id));
    if (!s || typeof Swal === 'undefined') return;
    const itemsHtml = (s.items || []).map(it =>
      `<li><strong>${escapeRecHtml(it.product_title)}</strong> — Bs. ${Number(it.subtotal_bob || 0).toFixed(2)}</li>`
    ).join('');
    Swal.fire({
      title: `Venta ${escapeRecHtml(s.invoice_number)}`,
      html: `
        <div class="pacha-swal-body-text" style="text-align:left; font-size:13.5px;">
          <p><strong>Cliente:</strong> ${escapeRecHtml(s.billing_name)} (${escapeRecHtml(s.billing_email)})</p>
          <p><strong>CI/NIT:</strong> ${escapeRecHtml(s.billing_nit || 'S/N')} · <strong>Razón Social:</strong> ${escapeRecHtml(s.billing_company || 'Particular')}</p>
          <p><strong>Método:</strong> ${escapeRecHtml(s.payment_method)} · <strong>Estado:</strong> ${escapeRecHtml(s.status)}</p>
          ${s.libelula_transaction_id ? `<p><strong>ID Libélula:</strong> <code>${escapeRecHtml(s.libelula_transaction_id)}</code></p>` : ''}
          <p style="margin-bottom:6px;"><strong>Recursos adquiridos:</strong></p>
          <ul style="margin:0 0 10px; padding-left:18px;">${itemsHtml}</ul>
          <p><strong>Total Pagado:</strong> Bs. ${Number(s.total_bob || 0).toFixed(2)}</p>
        </div>
      `,
      confirmButtonText: 'Cerrar',
      customClass: {
        popup: 'pacha-swal-popup',
        title: 'pacha-swal-title',
        htmlContainer: 'pacha-swal-html',
        confirmButton: 'pacha-swal-confirm',
        actions: 'pacha-swal-actions'
      },
      buttonsStyling: false
    });
  };

  window.verifyRecursosSaleLibelula = async function (id) {
    try {
      const res = await fetch(`/api/recursos/sales/${id}/verify-libelula`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (res.ok && data.paid) {
        alertRecSuccess('¡Pago Confirmado!', data.message);
        loadRecursosSales(recSalesPage || 1);
      } else if (res.ok) {
        notifyRec(data.message, 'info');
      } else {
        alertRecError('Error al Verificar', data.message || 'No se pudo consultar Libélula.');
      }
    } catch (e) {
      alertRecError('Error de Red', 'Error verificando pago con Libélula.');
    }
  };

  window.resendRecursosSaleEmail = async function (id) {
    const s = recSalesCache.find(item => Number(item.id) === Number(id));
    const ok = await confirmRec(
      'Enviar Comprobante por Correo',
      `Se enviará el detalle de compra desde <strong>Notificaciones Pachabol</strong> a <strong>${escapeRecHtml(s?.billing_email || '')}</strong>.`,
      'Sí, enviar correo',
      false
    );
    if (!ok) return;

    try {
      const res = await fetch(`/api/recursos/sales/${id}/resend-email`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        alertRecSuccess('¡Correo Enviado!', data.message);
      } else {
        alertRecError('No se pudo enviar', data.message || 'Verifica la configuración SMTP en Ajustes Generales -> Notificaciones.');
      }
    } catch (e) {
      alertRecError('Error', 'Error enviando correo de confirmación.');
    }
  };

  window.loadRecursosClients = async function (page = 1) {
    recClientsPage = page;
    const q = document.getElementById('recClientsSearchInput')?.value || '';

    try {
      const qs = new URLSearchParams({ page: String(page), per_page: '8', q });
      const res = await fetch('/api/recursos/clients?' + qs.toString());
      const data = await res.json();
      recClientsCache = data.clients || [];

      const cTotal = document.getElementById('recClientsStatTotal');
      const cBuyers = document.getElementById('recClientsStatBuyers');
      const cSpent = document.getElementById('recClientsStatSpent');
      if (cTotal) cTotal.textContent = data.stats?.total_clients ?? 0;
      if (cBuyers) cBuyers.textContent = data.stats?.clients_with_orders ?? 0;
      if (cSpent) cSpent.textContent = `Bs. ${Number(data.stats?.total_spent_bob ?? 0).toFixed(2)}`;

      const tbody = document.getElementById('recClientsTbody');
      if (tbody) {
        if (!recClientsCache.length) {
          tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:26px; color:var(--muted);">No hay clientes registrados en Recursos todavía.</td></tr>';
        } else {
          tbody.innerHTML = recClientsCache.map(c => {
            const purchasedTitles = Array.isArray(c.purchased_titles) ? c.purchased_titles : [];
            const assignedTitles = Array.isArray(c.assigned_titles) ? c.assigned_titles : [];
            const allTitles = Array.from(new Set([...purchasedTitles, ...assignedTitles]));
            const titlesLine = allTitles.length
              ? `<div style="font-size:11px; color:var(--ink-secondary); margin-top:3px;">${escapeRecHtml(allTitles.slice(0, 2).join(', '))}${allTitles.length > 2 ? ` +${allTitles.length - 2} más` : ''}</div>`
              : '<div style="font-size:11px; color:var(--muted); margin-top:3px;">Sin recursos activos</div>';
            const assignedBadge = assignedTitles.length
              ? `<span style="display:inline-block; margin-left:6px; padding:1px 7px; border-radius:999px; font-size:10.5px; font-weight:700; background:#e0f2fe; color:#0369a1;">+${assignedTitles.length} asignado(s)</span>`
              : '';
            const createdStr = c.created_at ? String(c.created_at).slice(0, 10) : '';

            return `
              <tr>
                <td>
                  <strong style="font-size:13px; color:var(--ink);">${escapeRecHtml(c.name)}</strong>
                  ${c.username ? `<div style="font-size:11.5px; color:#1e40af; font-weight:700;">@${escapeRecHtml(c.username)}</div>` : ''}
                  <div style="font-size:11px; color:var(--muted);">Registro: ${escapeRecHtml(createdStr)}</div>
                </td>
                <td>
                  <div style="font-size:12.5px; font-weight:600; color:#06454a;">${escapeRecHtml(c.email)}</div>
                  <div style="font-size:11.5px; color:var(--muted);">Tel: ${escapeRecHtml(c.phone || 'Sin registrar')}</div>
                </td>
                <td>
                  <div style="font-size:12.5px; font-weight:600;">${escapeRecHtml(c.company || c.name || 'Particular')}</div>
                </td>
                <td><span class="rec-cat-theme-pill">${escapeRecHtml(c.nit ? (c.nit + (c.doc_complement ? '-' + c.doc_complement : '')) : 'S/N')}</span></td>
                <td>
                  <div><strong style="color:#168d08;">${c.paid_orders_count || 0} compra(s)</strong> · Bs. ${Number(c.total_spent_bob || 0).toFixed(2)}${assignedBadge}</div>
                  ${titlesLine}
                </td>
                <td style="text-align:right; white-space:nowrap;">
                  <div class="actions-buttons-cell">
                    <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:5px 10px; font-size:11.5px; border-radius:8px; display:inline-flex; align-items:center; gap:5px;" title="Asignar recurso sin compra" onclick="assignRecursosToClient(${c.id})">${REC_SVG_PACKAGE} Asignar recurso</button>
                    <button type="button" class="btn-action-icon" title="Ver todos los datos del cliente" onclick="viewRecursosClientDetail(${c.id})">${REC_SVG_EYE}</button>
                    <button type="button" class="btn-action-icon btn-action-reset" title="Restablecer contraseña" onclick="resetRecursosClientPassword(${c.id})">${REC_SVG_KEY}</button>
                    <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar cliente" onclick="deleteRecursosClient(${c.id})">${REC_SVG_TRASH}</button>
                  </div>
                </td>
              </tr>
            `;
          }).join('');
        }
      }

      renderRecPaginationBar('recClientsPaginationBar', data.pagination, 'loadRecursosClients');
    } catch (e) {
      console.warn('Error cargando clientes de Recursos:', e);
    }
  };

  window.viewRecursosClientDetail = function (id) {
    const c = recClientsCache.find(item => Number(item.id) === Number(id));
    if (!c || typeof Swal === 'undefined') return;
    const packs = (c.purchased_titles || []).length
      ? c.purchased_titles.map(t => `<li>${escapeRecHtml(t)}</li>`).join('')
      : '<li>Ninguno todavía</li>';
    const assignedPacks = (c.assigned_titles || []).length
      ? c.assigned_titles.map(t => `<li>${escapeRecHtml(t)} <span style="color:#0369a1; font-size:11px; font-weight:700;">(Asignado por Admin)</span></li>`).join('')
      : '<li>Ninguno asignado</li>';

    Swal.fire({
      title: `Ficha del Cliente`,
      html: `
        <div class="pacha-swal-body-text" style="text-align:left; font-size:13.5px;">
          <p><strong>Usuario:</strong> ${escapeRecHtml(c.username ? '@' + c.username : '—')}</p>
          <p><strong>Nombre completo:</strong> ${escapeRecHtml(c.name)}</p>
          <p><strong>Correo electrónico:</strong> ${escapeRecHtml(c.email)}</p>
          <p><strong>Teléfono / WhatsApp:</strong> ${escapeRecHtml(c.phone || 'Sin registrar')}</p>
          <p><strong>Razón Social:</strong> ${escapeRecHtml(c.company || 'Sin registrar')}</p>
          <p><strong>CI / NIT:</strong> ${escapeRecHtml(c.nit ? (c.nit + (c.doc_complement ? '-' + c.doc_complement : '')) : 'Sin registrar')}</p>
          <p><strong>Total Compras:</strong> ${c.paid_orders_count || 0} (Bs. ${Number(c.total_spent_bob || 0).toFixed(2)})</p>
          <p style="margin-bottom:5px;"><strong>Recursos comprados:</strong></p>
          <ul style="margin:0 0 8px; padding-left:18px;">${packs}</ul>
          <p style="margin-bottom:5px;"><strong>Recursos asignados directamente:</strong></p>
          <ul style="margin:0; padding-left:18px;">${assignedPacks}</ul>
        </div>
      `,
      confirmButtonText: 'Cerrar',
      customClass: {
        popup: 'pacha-swal-popup',
        title: 'pacha-swal-title',
        htmlContainer: 'pacha-swal-html',
        confirmButton: 'pacha-swal-confirm',
        actions: 'pacha-swal-actions'
      },
      buttonsStyling: false
    });
  };

  window.assignRecursosToClient = async function (id) {
    const c = recClientsCache.find(item => Number(item.id) === Number(id));
    if (!c || typeof Swal === 'undefined') return;

    let products = [];
    try {
      const res = await fetch('/api/recursos/products');
      const data = await res.json();
      products = Array.isArray(data.products) ? data.products : [];
    } catch (e) {
      alertRecError('Error', 'No se pudo cargar el catálogo de recursos.');
      return;
    }

    if (!products.length) {
      alertRecError('Sin Recursos', 'No existen recursos creados todavía en Recursos Pachabol.');
      return;
    }

    let purchasedSlugs = Array.isArray(c.purchased_slugs) ? [...c.purchased_slugs] : [];
    let assignedSlugs = Array.isArray(c.assigned_slugs) ? [...c.assigned_slugs] : [];
    const selectedSlugs = new Set();

    function renderAssignRows(filterText = '') {
      const listEl = document.getElementById('recAssignProductsList');
      const countEl = document.getElementById('recAssignSelectedCount');
      if (!listEl) return;

      const needle = String(filterText || '').trim().toLowerCase();
      const filtered = products.filter(p => {
        if (!needle) return true;
        const hay = `${p.title || ''} ${p.category_label || ''} ${p.slug || ''}`.toLowerCase();
        return hay.includes(needle);
      });

      if (!filtered.length) {
        listEl.innerHTML = '<div style="padding:18px; text-align:center; color:#64748b; font-size:12.5px;">No se encontraron recursos con ese filtro.</div>';
      } else {
        listEl.innerHTML = filtered.map(p => {
          const slug = String(p.slug || '');
          const isPurchased = purchasedSlugs.includes(slug);
          const isAssigned = !isPurchased && assignedSlugs.includes(slug);
          const isOwned = isPurchased || isAssigned;
          const isChecked = isOwned || selectedSlugs.has(slug);
          const priceLabel = Number(p.price_bob || 0) > 0 ? `Bs. ${Number(p.price_bob).toFixed(2)}` : 'Gratis';

          return `
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; padding:9px 12px; border:1px solid ${isOwned ? '#bbf7d0' : '#e2e8f0'}; background:${isOwned ? '#f0fdf4' : '#ffffff'}; border-radius:10px;">
              <label style="display:flex; align-items:flex-start; gap:10px; flex:1; min-width:0; cursor:${isOwned ? 'default' : 'pointer'}; margin:0;">
                <input type="checkbox"
                       class="rec-assign-prod-chk"
                       data-slug="${escapeRecHtml(slug)}"
                       ${isChecked ? 'checked' : ''}
                       ${isOwned ? 'disabled' : ''}
                       style="margin-top:3px; width:16px; height:16px; accent-color:#06454a;" />
                <div style="min-width:0;">
                  <div style="font-size:13px; font-weight:700; color:#0f172a; line-height:1.3;">${escapeRecHtml(p.title)}</div>
                  <div style="font-size:11.5px; color:#64748b; margin-top:2px;">
                    <span>${escapeRecHtml(p.category_label || 'Recurso')}</span> · <span>${escapeRecHtml(priceLabel)}</span>
                    ${!p.is_active ? ' · <span style="color:#b45309; font-weight:600;">Oculto en tienda</span>' : ''}
                  </div>
                </div>
              </label>
              <div style="flex-shrink:0; display:flex; align-items:center; gap:6px;">
                ${isPurchased ? '<span style="padding:3px 8px; border-radius:999px; font-size:11px; font-weight:700; background:#dcfce7; color:#166534;">✓ Comprado</span>' : ''}
                ${isAssigned ? `
                  <span style="padding:3px 8px; border-radius:999px; font-size:11px; font-weight:700; background:#e0f2fe; color:#0369a1;">Asignado</span>
                  <button type="button" class="rec-revoke-assigned-btn" data-slug="${escapeRecHtml(slug)}" title="Quitar asignación" style="border:1px solid #fecaca; background:#fef2f2; color:#b91c1c; font-size:11px; font-weight:700; padding:3px 8px; border-radius:8px; cursor:pointer;">Quitar</button>
                ` : ''}
              </div>
            </div>
          `;
        }).join('');
      }

      if (countEl) {
        countEl.textContent = `${selectedSlugs.size} recurso(s) nuevo(s) seleccionado(s)`;
      }

      listEl.querySelectorAll('.rec-assign-prod-chk:not(:disabled)').forEach(chk => {
        chk.addEventListener('change', () => {
          const slug = chk.getAttribute('data-slug');
          if (!slug) return;
          if (chk.checked) selectedSlugs.add(slug);
          else selectedSlugs.delete(slug);
          if (countEl) {
            countEl.textContent = `${selectedSlugs.size} recurso(s) nuevo(s) seleccionado(s)`;
          }
        });
      });

      listEl.querySelectorAll('.rec-revoke-assigned-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
          const slug = btn.getAttribute('data-slug');
          if (!slug) return;
          btn.disabled = true;
          btn.textContent = '...';
          try {
            const delRes = await fetch(`/api/recursos/clients/${id}/assigned-resources/${encodeURIComponent(slug)}`, {
              method: 'DELETE',
              headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken() }
            });
            const delData = await delRes.json();
            if (delRes.ok && delData.status === 'success') {
              assignedSlugs = assignedSlugs.filter(s => s !== slug);
              renderAssignRows(document.getElementById('recAssignSearchInput')?.value || '');
              loadRecursosClients(recClientsPage || 1);
              notifyRec('Asignación quitada del perfil del cliente.', 'info');
            } else {
              btn.disabled = false;
              btn.textContent = 'Quitar';
              Swal.showValidationMessage(delData.message || 'No se pudo quitar la asignación.');
            }
          } catch (err) {
            btn.disabled = false;
            btn.textContent = 'Quitar';
            Swal.showValidationMessage('Error de red al quitar asignación.');
          }
        });
      });
    }

    const result = await Swal.fire({
      title: '📦 Asignar Recursos al Cliente',
      width: 640,
      html: `
        <div class="pacha-swal-body-text" style="text-align:left; font-size:13px;">
          <p style="margin:0 0 10px;">
            Cliente: <strong>${escapeRecHtml(c.name)}</strong> ${c.username ? `(<span style="color:#1e40af;">@${escapeRecHtml(c.username)}</span>)` : ''}<br>
            <span style="color:#64748b;">Los recursos seleccionados aparecerán de inmediato en su <strong>Mi Perfil</strong> sin necesidad de realizar una compra.</span>
          </p>
          <input type="search" id="recAssignSearchInput" class="pacha-input" placeholder="🔍 Buscar recurso por nombre o categoría..." style="margin-bottom:10px;" />
          <div id="recAssignProductsList" style="max-height:310px; overflow-y:auto; display:grid; gap:7px; padding-right:4px;"></div>
          <div id="recAssignSelectedCount" style="margin-top:10px; font-size:12px; font-weight:700; color:#06454a;">0 recurso(s) nuevo(s) seleccionado(s)</div>
        </div>
      `,
      showCancelButton: true,
      confirmButtonText: 'Asignar Seleccionados',
      cancelButtonText: 'Cerrar',
      showLoaderOnConfirm: true,
      allowOutsideClick: () => !Swal.isLoading(),
      customClass: {
        popup: 'pacha-swal-popup',
        title: 'pacha-swal-title',
        htmlContainer: 'pacha-swal-html',
        confirmButton: 'pacha-swal-confirm',
        cancelButton: 'pacha-swal-cancel',
        actions: 'pacha-swal-actions'
      },
      buttonsStyling: false,
      didOpen: () => {
        renderAssignRows('');
        const searchEl = document.getElementById('recAssignSearchInput');
        if (searchEl) {
          searchEl.addEventListener('input', () => renderAssignRows(searchEl.value));
        }
      },
      preConfirm: async () => {
        const chosen = Array.from(selectedSlugs);
        if (!chosen.length) {
          Swal.showValidationMessage('Selecciona al menos un recurso para asignar al cliente.');
          return false;
        }
        try {
          const postRes = await fetch(`/api/recursos/clients/${id}/assign-resources`, {
            method: 'POST',
            headers: {
              'Accept': 'application/json',
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken()
            },
            body: JSON.stringify({ product_slugs: chosen })
          });
          const postData = await postRes.json();
          if (!postRes.ok || postData.status === 'error') {
            Swal.showValidationMessage(postData.message || 'No se pudieron asignar los recursos.');
            return false;
          }
          return postData;
        } catch (err) {
          Swal.showValidationMessage('Error de red al asignar recursos.');
          return false;
        }
      }
    });

    if (result.isConfirmed && result.value) {
      alertRecSuccess('¡Recursos Asignados!', result.value.message || 'Recursos habilitados en el perfil del cliente.');
      loadRecursosClients(recClientsPage || 1);
    }
  };

  window.resetRecursosClientPassword = function (id) {
    const c = recClientsCache.find(item => Number(item.id) === Number(id));
    if (!c || typeof Swal === 'undefined') return;

    Swal.fire({
      title: `🔑 Restablecer Contraseña`,
      html: `
        <div id="recResetSwalBody" class="pacha-swal-body-text" style="text-align:left; font-size:13.5px;">
          <p style="margin:0 0 10px;">Cliente: <strong>${escapeRecHtml(c.name)}</strong> ${c.username ? `(<span style="color:#1e40af;">@${escapeRecHtml(c.username)}</span>)` : ''}<br>
          Correo: <strong>${escapeRecHtml(c.email)}</strong></p>

          <div id="recResetFeedback" style="display:none; padding:10px 12px; border-radius:10px; font-size:12.5px; margin-bottom:12px;"></div>

          <div id="recResetStepChoose" style="display:grid; gap:10px;">
            <button type="button" id="recBtnSendResetEmail" class="btn-pacha-cms btn-pacha-outline" style="width:100%; justify-content:center; padding:10px 14px;">
              📧 Enviar correo de restablecimiento
            </button>

            <div style="border-top:1px solid #e2e8f0; padding-top:10px; margin-top:2px;">
              <label for="recManualTempPassInput" style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:5px;">
                Contraseña provisional (opcional — vacío genera automática):
              </label>
              <input type="text" id="recManualTempPassInput" class="pacha-input" placeholder="Ej. Pacha2026! (o deja vacío)" style="margin-bottom:8px;" />
              <button type="button" id="recBtnManualReset" class="btn-pacha-cms btn-pacha-primary" style="width:100%; justify-content:center; padding:10px 14px;">
                🔐 Restablecer desde aquí (texto WhatsApp)
              </button>
            </div>
          </div>

          <div id="recResetStepResult" style="display:none; margin-top:6px;">
            <label style="display:block; font-size:12px; font-weight:700; color:#06454a; margin-bottom:6px;">
              Mensaje listo para enviar por WhatsApp (con negritas):
            </label>
            <textarea id="recWaResetMsgBox" rows="9" readonly style="width:100%; padding:10px 12px; border-radius:10px; border:1px solid #cbd5e1; background:#f8fafc; font-size:12.5px; line-height:1.45; color:#0f172a; font-family:inherit; resize:vertical;"></textarea>
            <div style="display:flex; gap:8px; margin-top:10px;">
              <button type="button" id="recBtnCopyWaMsg" class="btn-pacha-cms btn-pacha-primary" style="flex:1; justify-content:center;">
                📋 Copiar mensaje
              </button>
            </div>
          </div>
        </div>
      `,
      showConfirmButton: true,
      confirmButtonText: 'Cerrar',
      allowOutsideClick: false,
      customClass: {
        popup: 'pacha-swal-popup',
        title: 'pacha-swal-title',
        htmlContainer: 'pacha-swal-html',
        confirmButton: 'pacha-swal-cancel',
        actions: 'pacha-swal-actions'
      },
      buttonsStyling: false,
      didOpen: () => {
        const fb = document.getElementById('recResetFeedback');
        const btnEmail = document.getElementById('recBtnSendResetEmail');
        const btnManual = document.getElementById('recBtnManualReset');
        const passInput = document.getElementById('recManualTempPassInput');
        const stepChoose = document.getElementById('recResetStepChoose');
        const stepResult = document.getElementById('recResetStepResult');
        const msgBox = document.getElementById('recWaResetMsgBox');
        const btnCopy = document.getElementById('recBtnCopyWaMsg');

        const showMsg = (txt, isErr = false) => {
          if (!fb) return;
          fb.style.display = 'block';
          fb.style.background = isErr ? '#fee2e2' : '#dcfce7';
          fb.style.color = isErr ? '#991b1b' : '#166534';
          fb.style.border = isErr ? '1px solid #fecaca' : '1px solid #bbf7d0';
          fb.textContent = txt;
        };

        if (btnEmail) {
          btnEmail.addEventListener('click', async () => {
            btnEmail.disabled = true;
            const orig = btnEmail.innerHTML;
            btnEmail.innerHTML = 'Enviando enlace...';
            try {
              const res = await fetch(`/api/recursos/clients/${id}/reset-password`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
                body: JSON.stringify({ mode: 'email_link' })
              });
              const data = await res.json();
              if (res.ok && data.status === 'success') {
                showMsg('✅ ' + (data.message || 'Correo de restablecimiento enviado.'), false);
              } else {
                showMsg(data.message || 'No se pudo enviar el correo de restablecimiento.', true);
              }
            } catch (e) {
              showMsg('Error de red al enviar correo.', true);
            } finally {
              btnEmail.disabled = false;
              btnEmail.innerHTML = orig;
            }
          });
        }

        if (btnManual) {
          btnManual.addEventListener('click', async () => {
            btnManual.disabled = true;
            const orig = btnManual.innerHTML;
            btnManual.innerHTML = 'Generando clave...';
            try {
              const res = await fetch(`/api/recursos/clients/${id}/reset-password`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
                body: JSON.stringify({ mode: 'manual', password: passInput ? passInput.value.trim() : '' })
              });
              const data = await res.json();
              if (res.ok && data.status === 'success') {
                if (stepChoose) stepChoose.style.display = 'none';
                if (stepResult) stepResult.style.display = 'block';
                if (msgBox) msgBox.value = data.whatsapp_message || '';
                showMsg('✅ Contraseña provisional lista. El cliente deberá cambiarla al ingresar.', false);
              } else {
                showMsg(data.message || 'No se pudo restablecer la contraseña.', true);
              }
            } catch (e) {
              showMsg('Error de red al restablecer contraseña.', true);
            } finally {
              btnManual.disabled = false;
              btnManual.innerHTML = orig;
            }
          });
        }

        if (btnCopy && msgBox) {
          btnCopy.addEventListener('click', async () => {
            try {
              if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(msgBox.value);
              } else {
                msgBox.focus();
                msgBox.select();
                document.execCommand('copy');
              }
              btnCopy.innerHTML = '✓ ¡Mensaje copiado!';
              setTimeout(() => { btnCopy.innerHTML = '📋 Copiar mensaje'; }, 2400);
            } catch (e) {
              msgBox.focus();
              msgBox.select();
              document.execCommand('copy');
              btnCopy.innerHTML = '✓ ¡Mensaje copiado!';
            }
          });
        }
      }
    });
  };

  window.deleteRecursosClient = async function (id) {
    const c = recClientsCache.find(item => Number(item.id) === Number(id));
    if (!c) return;
    const ok = await confirmRec(
      'Eliminar Cliente',
      `¿Eliminar la cuenta de <strong>${escapeRecHtml(c.name)}</strong> y su historial en Recursos? Esta acción no se puede deshacer.`,
      'Sí, eliminar cliente',
      true
    );
    if (!ok) return;

    try {
      const res = await fetch(`/api/recursos/clients/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        alertRecSuccess('Cliente Eliminado', data.message);
        loadRecursosClients(1);
      } else {
        alertRecError('No se pudo eliminar', data.message || 'Error eliminando cliente.');
      }
    } catch (e) {
      alertRecError('Error', 'Error eliminando cliente.');
    }
  };

  // ========================================================
  // 8. MODERACIÓN DE APORTES DE LA COMUNIDAD
  // ========================================================
  window.loadRecursosCommunity = async function (page = 1) {
    recCommunityPage = Math.max(1, Number(page || 1));
    const q = document.getElementById('recCommunitySearchInput')?.value || '';
    const status = document.getElementById('recCommunityStatusFilter')?.value || 'all';

    try {
      const url = `/api/recursos/community-contributions?page=${recCommunityPage}&per_page=10&q=${encodeURIComponent(q)}&status=${encodeURIComponent(status)}`;
      const res = await fetch(url);
      const data = await res.json();
      recCommunityCache = Array.isArray(data.contributions) ? data.contributions : [];

      const stats = data.stats || {};
      const sTot = document.getElementById('recCommStatTotal');
      const sPen = document.getElementById('recCommStatPending');
      const sApr = document.getElementById('recCommStatApproved');
      const sRej = document.getElementById('recCommStatRejected');
      if (sTot) sTot.textContent = String(stats.total ?? 0);
      if (sPen) sPen.textContent = String(stats.pendientes ?? 0);
      if (sApr) sApr.textContent = String(stats.aprobados ?? 0);
      if (sRej) sRej.textContent = String(stats.rechazados ?? 0);

      const tbody = document.getElementById('recCommunityTbody');
      if (tbody) {
        if (!recCommunityCache.length) {
          tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:26px; color:var(--muted);">No se encontraron aportes comunitarios con ese filtro.</td></tr>';
        } else {
          const curPage = Number(data.pagination?.current_page || 1);
          const perPage = Number(data.pagination?.per_page || 10);
          tbody.innerHTML = recCommunityCache.map((c, idx) => {
            const rowNum = ((curPage - 1) * perPage) + idx + 1;
            const badgeClass = c.status === 'aprobado'
              ? 'tag-green'
              : (c.status === 'rechazado' ? '' : 'tag-orange');
            const badgeStyle = c.status === 'rechazado' ? 'background:#fee2e2; color:#991b1b;' : '';
            const statusText = c.status === 'aprobado'
              ? 'Aprobado'
              : (c.status === 'rechazado' ? 'Rechazado' : 'Pendiente');
            const sizeKb = c.file_size_bytes > 0 ? Math.max(1, Math.round(c.file_size_bytes / 1024)) : 0;
            const sizeTxt = sizeKb >= 1024 ? `${(sizeKb / 1024).toFixed(2)} MB` : `${sizeKb} KB`;

            return `
              <tr>
                <td style="text-align:center; font-weight:700; color:var(--muted);">${rowNum}</td>
                <td>
                  <strong style="color:var(--ink); display:block;">${escapeRecHtml(c.title)}</strong>
                  <div style="font-size:11.5px; color:var(--muted);">📎 ${escapeRecHtml(c.original_filename)} (${sizeTxt})</div>
                  ${c.moderation_note ? `<div style="font-size:11px; color:#b91c1c; margin-top:2px;">Nota: ${escapeRecHtml(c.moderation_note)}</div>` : ''}
                </td>
                <td>
                  <strong>${escapeRecHtml(c.author_name)}</strong>
                  <div style="font-size:11.5px; color:var(--muted);">${escapeRecHtml(c.user_email || 'Sin correo')}</div>
                </td>
                <td>
                  <span class="tag-badge" style="margin-bottom:3px; display:inline-block;">${escapeRecHtml(c.area_label)}</span>
                  <div style="font-size:11.5px; color:var(--ink-secondary);">${escapeRecHtml(c.format_label)}</div>
                </td>
                <td><strong>${Number(c.downloads_count || 0)}</strong></td>
                <td>
                  <span class="tag-badge ${badgeClass}" style="${badgeStyle}">${statusText}</span>
                </td>
                <td style="text-align:right; white-space:nowrap;">
                  <div class="actions-buttons-cell">
                    <button type="button" class="btn-action-icon" title="Ver detalles del aporte" onclick="viewRecursosCommunityDetail(${c.id})">${REC_SVG_EYE}</button>
                    <a href="/api/recursos/community-contributions/${c.id}/download" class="btn-action-icon" style="color:#0284c7;" title="Descargar archivo para revisar">${REC_SVG_DOWNLOAD}</a>
                    ${c.status !== 'aprobado' ? `<button type="button" class="btn-action-icon" style="color:#168d08;" title="Aprobar y publicar" onclick="approveRecursosCommunity(${c.id})">${REC_SVG_CHECK}</button>` : ''}
                    ${c.status !== 'rechazado' ? `<button type="button" class="btn-action-icon" style="color:#d97706;" title="Rechazar aporte" onclick="rejectRecursosCommunity(${c.id})">${REC_SVG_CLOSE}</button>` : ''}
                    <button type="button" class="btn-action-icon is-danger" title="Eliminar aporte" onclick="deleteRecursosCommunity(${c.id})">${REC_SVG_TRASH}</button>
                  </div>
                </td>
              </tr>
            `;
          }).join('');
        }
      }

      renderRecPaginationBar('recCommunityPaginationBar', data.pagination, 'loadRecursosCommunity');
    } catch (e) {
      console.warn('Error cargando aportes comunitarios:', e);
    }
  };

  window.viewRecursosCommunityDetail = function (id) {
    const c = recCommunityCache.find(item => Number(item.id) === Number(id));
    if (!c || typeof Swal === 'undefined') return;
    Swal.fire({
      title: escapeRecHtml(c.title),
      html: `
        <div class="pacha-swal-body-text" style="text-align:left; font-size:13.5px;">
          <p><strong>Autor / Subido por:</strong> ${escapeRecHtml(c.author_name)} (${escapeRecHtml(c.user_email || '—')})</p>
          <p><strong>Área:</strong> ${escapeRecHtml(c.area_label)} · <strong>Formato:</strong> ${escapeRecHtml(c.format_label)}</p>
          <p><strong>Archivo:</strong> ${escapeRecHtml(c.original_filename)} · <strong>Estado:</strong> ${escapeRecHtml(c.status)}</p>
          <p style="margin-bottom:6px;"><strong>Descripción:</strong></p>
          <p style="background:#f8fafc; padding:10px 12px; border-radius:10px; border:1px solid #e2e8f0;">${escapeRecHtml(c.description)}</p>
          ${c.moderation_note ? `<p><strong>Nota de moderación:</strong> ${escapeRecHtml(c.moderation_note)}</p>` : ''}
        </div>
      `,
      confirmButtonText: 'Cerrar',
      customClass: {
        popup: 'pacha-swal-popup',
        title: 'pacha-swal-title',
        htmlContainer: 'pacha-swal-html',
        confirmButton: 'pacha-swal-confirm',
        actions: 'pacha-swal-actions'
      },
      buttonsStyling: false
    });
  };

  window.approveRecursosCommunity = async function (id) {
    const c = recCommunityCache.find(item => Number(item.id) === Number(id));
    if (!c) return;
    const ok = await confirmRec(
      'Aprobar y Publicar Aporte',
      `¿Aprobar el recurso <strong>${escapeRecHtml(c.title)}</strong> subido por <strong>${escapeRecHtml(c.author_name)}</strong>? Se publicará inmediatamente en Aportes de la Comunidad.`,
      'Sí, aprobar y publicar',
      false
    );
    if (!ok) return;

    try {
      const res = await fetch(`/api/recursos/community-contributions/${id}/approve`, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body: JSON.stringify({})
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        alertRecSuccess('Aporte Aprobado', data.message);
        loadRecursosCommunity(recCommunityPage || 1);
      } else {
        alertRecError('No se pudo aprobar', data.message || 'Error aprobando aporte.');
      }
    } catch (e) {
      alertRecError('Error', 'Error aprobando aporte.');
    }
  };

  window.rejectRecursosCommunity = async function (id) {
    const c = recCommunityCache.find(item => Number(item.id) === Number(id));
    if (!c || typeof Swal === 'undefined') return;

    const result = await Swal.fire({
      title: 'Rechazar Aporte',
      html: `<p class="pacha-swal-body-text">Indica el motivo del rechazo para <strong>${escapeRecHtml(c.title)}</strong> (visible en el perfil del autor):</p>`,
      input: 'text',
      inputPlaceholder: 'Ej. El archivo está incompleto o no corresponde al área.',
      showCancelButton: true,
      confirmButtonText: 'Confirmar rechazo',
      cancelButtonText: 'Cancelar',
      customClass: {
        popup: 'pacha-swal-popup',
        title: 'pacha-swal-title',
        htmlContainer: 'pacha-swal-html',
        confirmButton: 'pacha-swal-confirm is-danger',
        cancelButton: 'pacha-swal-cancel',
        actions: 'pacha-swal-actions'
      },
      buttonsStyling: false
    });
    if (!result.isConfirmed) return;

    try {
      const res = await fetch(`/api/recursos/community-contributions/${id}/reject`, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body: JSON.stringify({ note: result.value || '' })
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        alertRecSuccess('Aporte Rechazado', data.message);
        loadRecursosCommunity(recCommunityPage || 1);
      } else {
        alertRecError('No se pudo rechazar', data.message || 'Error rechazando aporte.');
      }
    } catch (e) {
      alertRecError('Error', 'Error rechazando aporte.');
    }
  };

  window.deleteRecursosCommunity = async function (id) {
    const c = recCommunityCache.find(item => Number(item.id) === Number(id));
    if (!c) return;
    const ok = await confirmRec(
      'Eliminar Aporte',
      `¿Eliminar definitivamente el aporte <strong>${escapeRecHtml(c.title)}</strong> y su archivo adjunto?`,
      'Sí, eliminar aporte',
      true
    );
    if (!ok) return;

    try {
      const res = await fetch(`/api/recursos/community-contributions/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken() }
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        alertRecSuccess('Aporte Eliminado', data.message);
        loadRecursosCommunity(recCommunityPage || 1);
      } else {
        alertRecError('No se pudo eliminar', data.message || 'Error eliminando aporte.');
      }
    } catch (e) {
      alertRecError('Error', 'Error eliminando aporte.');
    }
  };

  window.addEventListener('DOMContentLoaded', async () => {
    const sys = __initialRecUrlParams.get('sys') || localStorage.getItem('pachaActiveSystem') || 'general';
    const tab = __initialRecUrlParams.get('tab') || localStorage.getItem('recursosActiveTab') || 'resumen';
    const prodParam = __initialEditorProd;
    const stepParam = Math.min(6, Math.max(1, Number(__initialRecUrlParams.get('step') || 1) || 1));
    const driveParam = __initialRecUrlParams.get('drive') || '';

    if (sys === 'recursos') {
      if (tab === 'productos' && prodParam) {
        await loadRecursosProducts();
        __isHydratingInitialEditor = false;
        const driveSegments = driveParam ? driveParam.split('/').filter(Boolean) : [];
        await openModalRecursosProducto(prodParam === 'new' ? null : Number(prodParam), stepParam, driveSegments);
      } else {
        __isHydratingInitialEditor = false;
        switchRecursosTab(tab);
      }
    } else {
      __isHydratingInitialEditor = false;
    }
  });
})();
