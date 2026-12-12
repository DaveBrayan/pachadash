<div class="pacha-cms-container">

  <!-- CABECERA DINÁMICA RECURSOS PACHABOL CMS (NAVEGACIÓN EXCLUSIVA VÍA SIDEBAR) -->
  <header class="pacha-cms-header-card rec-cms-header-card" style="padding:16px 22px; margin-bottom:18px;">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:14px; flex-wrap:wrap;">
      <div class="pacha-cms-title-group">
        <h2 style="font-size:18px; margin:0 0 4px; display:flex; align-items:center; gap:8px;">
          <span id="recHeaderIcon">📊</span> <span id="recHeaderTitle">Recursos Pachabol — Resumen General</span>
        </h2>
        <p id="recHeaderDesc" style="margin:0; font-size:13px; color:var(--ink-secondary);">
          Administra la página web, categorías, productos y campañas de marketing
        </p>
      </div>
      <a href="https://recursos.pachabol.com" target="_blank" rel="noopener" class="btn-pacha-cms btn-pacha-outline" style="text-decoration:none;">
        🌐 Ver Sitio Web
      </a>
    </div>
  </header>

  <!-- ========================================================
       SUB-PANEL 1: RESUMEN GENERAL RECURSOS PACHABOL
       ======================================================== -->
  <section id="recursos-panel-resumen" class="rec-cms-panel active">
    <div class="rec-kpi-grid">
      <article class="card-ui-box rec-kpi-card">
        <span class="rec-kpi-badge">📦 Catálogo</span>
        <strong id="recKpiProducts">0</strong>
        <small id="recKpiProductsSub">Productos publicados</small>
      </article>
      <article class="card-ui-box rec-kpi-card">
        <span class="rec-kpi-badge">🏷️ Taxonomía</span>
        <strong id="recKpiCategories">0</strong>
        <small id="recKpiCategoriesSub">Categorías activas</small>
      </article>
      <article class="card-ui-box rec-kpi-card">
        <span class="rec-kpi-badge">⭐ Home</span>
        <strong id="recKpiFeatured">0</strong>
        <small>Destacados en portada</small>
      </article>
      <article class="card-ui-box rec-kpi-card">
        <span class="rec-kpi-badge">📂 Estructura</span>
        <strong id="recKpiFiles">0</strong>
        <small id="recKpiFoldersSub">Archivos en carpetas y módulos</small>
      </article>
    </div>

    <div class="rec-overview-grid">
      <article class="card-ui-box ux-card">
        <div class="ux-card-head">
          <h3>Distribución por Categoría</h3>
          <button type="button" class="ux-link-btn" onclick="switchRecursosTab('categorias')">Gestionar Categorías →</button>
        </div>
        <div id="recCategoryBarsContainer" class="ux-progress-bars-stack" style="margin-top:12px;"></div>
      </article>

      <article class="card-ui-box ux-card">
        <div class="ux-card-head">
          <h3>Accesos Rápidos de Administración</h3>
          <span class="ux-badge-soft">Recursos Pachabol</span>
        </div>
        <div class="rec-quick-actions-grid">
          <button type="button" class="rec-quick-action-tile" onclick="switchRecursosTab('edicion')">
            <strong>📝 Editar Textos e Imágenes de la Página</strong>
            <small>Hero, estadísticas, por qué elegirnos, FAQs y tienda</small>
          </button>
          <button type="button" class="rec-quick-action-tile" onclick="switchRecursosTab('categorias')">
            <strong>🏷️ Administrar Categorías (Cards)</strong>
            <small>Crea, edita o elimina las categorías del catálogo</small>
          </button>
          <button type="button" class="rec-quick-action-tile" onclick="openModalRecursosProducto()">
            <strong>📦 Gestionar Nuevo Producto</strong>
            <small>Precios, galería, contenido, módulos y carpetas descargables</small>
          </button>
          <button type="button" class="rec-quick-action-tile" onclick="switchRecursosTab('marketing')">
            <strong>🎟️ Marketing · Cupones y Descuentos</strong>
            <small>Cupones paginados con usos y ofertas por categoría o producto</small>
          </button>
        </div>
      </article>
    </div>

    <article class="card-ui-box ux-card" style="margin-top:16px;">
      <div class="ux-card-head" style="margin-bottom:12px;">
        <div>
          <h3>Últimos Productos en Recursos Pachabol</h3>
          <span style="font-size:12px; color:var(--muted);">Haz clic en Gestionar para editar contenido, imágenes, precios y carpetas</span>
        </div>
        <button type="button" class="ux-link-btn" onclick="switchRecursosTab('productos')">Ver todos los productos →</button>
      </div>
      <div class="table-responsive-wrapper" style="overflow-x:auto;">
        <table class="table-styled-lux" style="min-width:720px;">
          <thead>
            <tr>
              <th>Producto / Recurso</th>
              <th>Categoría</th>
              <th>Precio (Bs.)</th>
              <th>Estado Home</th>
              <th style="text-align:right;">Acción</th>
            </tr>
          </thead>
          <tbody id="recRecentProductsTbody"></tbody>
        </table>
      </div>
    </article>
  </section>

  <!-- ========================================================
       SUB-PANEL 4B: PÁGINA DEDICADA PARA CREAR / GESTIONAR PRODUCTO
       ======================================================== -->
  <section id="recursos-panel-producto-editor" class="rec-cms-panel">
    <div class="rec-editor-hero-bar">
      <div class="rec-editor-hero-left">
        <button type="button" class="btn-pacha-cms btn-pacha-outline rec-back-btn" onclick="closeModalRecursosProducto()">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
          Volver a Productos
        </button>
        <div>
          <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <h3 id="modalRecProdTitle" style="margin:0; font-size:19px; font-weight:800; color:var(--ink);">✨ Gestionar Producto</h3>
            <span id="recEditorTopVisibilityPill" class="tag-badge tag-green">🌐 Publicado · Visible en tienda</span>
          </div>
          <p id="recEditorSlugPreviewBadge" style="margin:4px 0 0; font-size:12px; color:var(--muted); font-family:monospace;">
            URL automática: /detalle/nuevo-recurso
          </p>
        </div>
      </div>
      <div class="rec-editor-hero-actions">
        <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="document.getElementById('formRecursosProducto').requestSubmit()">
          💾 Guardar Cambios
        </button>
      </div>
    </div>

    <div class="rec-editor-stepper-wrap">
      <div class="rec-wizard-steps-bar rec-editor-steps-bar" id="recWizardStepsBar">
        <button type="button" class="rec-step-pill active" data-step="1" onclick="goToRecWizardStep(1)">
          <span class="rec-step-num">1</span>
          <span>Información &amp; Visibilidad</span>
        </button>
        <button type="button" class="rec-step-pill" data-step="2" onclick="goToRecWizardStep(2)">
          <span class="rec-step-num">2</span>
          <span>Precios &amp; Oferta</span>
        </button>
        <button type="button" class="rec-step-pill" data-step="3" onclick="goToRecWizardStep(3)">
          <span class="rec-step-num">3</span>
          <span>Imágenes y Galería</span>
        </button>
        <button type="button" class="rec-step-pill" data-step="4" onclick="goToRecWizardStep(4)">
          <span class="rec-step-num">4</span>
          <span>Contenido, Módulos y Carpetas</span>
        </button>
        <button type="button" class="rec-step-pill" data-step="5" onclick="goToRecWizardStep(5)">
          <span class="rec-step-num">5</span>
          <span>Resumen y Guardar</span>
        </button>
      </div>
    </div>

    <div class="rec-editor-studio-grid">
      <form id="formRecursosProducto" class="rec-editor-main-card card-ui-box ux-card" onsubmit="saveRecursosProduct(event)">
        <input type="hidden" id="recProdId" value="" />
        <input type="checkbox" id="recProdIsActive" checked style="display:none;" />

        <!-- PASO 1: INFORMACIÓN, SLUG AUTOMÁTICO Y VISIBILIDAD -->
        <div class="rec-step-pane active" data-step-pane="1">
          <div class="rec-editor-section-head">
            <h4>Información Principal del Recurso</h4>
            <p>El slug se genera automáticamente desde el título y puedes elegir si el producto queda en borrador o publicado.</p>
          </div>

          <div class="pacha-form-grid">
            <div class="pacha-form-field span-2">
              <label>Título Completo del Producto / Pack *</label>
              <input type="text" id="recProdTitle" class="pacha-input" placeholder="Ej. SISTEMA GERENCIAL 360™" required oninput="autoSlugRecProduct(); updateRecLivePreview();" />
            </div>

            <div class="pacha-form-field">
              <label>Slug URL Automático</label>
              <div class="rec-auto-slug-wrap">
                <span class="rec-slug-prefix">/detalle/</span>
                <input type="text" id="recProdSlug" class="pacha-input rec-slug-readonly" placeholder="se-genera-automaticamente" readonly tabindex="-1" />
                <span class="rec-slug-lock" title="Se actualiza automáticamente con el título">Auto</span>
              </div>
            </div>

            <div class="pacha-form-field">
              <label>Categoría *</label>
              <select id="recProdCategorySlug" class="pacha-input" required onchange="updateRecLivePreview()"></select>
            </div>

            <div class="pacha-form-field span-2">
              <label>Subtítulo / Descripción del Detalle</label>
              <textarea id="recProdSubtitle" class="pacha-textarea" rows="3" placeholder="Documentación técnica editable en Word y Excel con normativa vigente lista para tus proyectos." oninput="updateRecLivePreview()"></textarea>
            </div>

            <div class="pacha-form-field span-2">
              <label>Visibilidad en Tienda y Catálogo *</label>
              <div class="rec-vis-cards-grid">
                <button type="button" class="rec-vis-card is-draft" id="recProdVisDraftBtn" onclick="setRecProductVisibility(false)">
                  <div class="rec-vis-card-icon">📝</div>
                  <div>
                    <strong>Borrador (Oculto)</strong>
                    <small>No visible en la tienda, catálogo ni buscador público</small>
                  </div>
                </button>
                <button type="button" class="rec-vis-card active" id="recProdVisPublishedBtn" onclick="setRecProductVisibility(true)">
                  <div class="rec-vis-card-icon">🌐</div>
                  <div>
                    <strong>Publicado (Visible en todo lado)</strong>
                    <small>Visible en toda la tienda, categorías y detalle público</small>
                  </div>
                </button>
              </div>
            </div>

            <div class="pacha-form-field">
              <label>Etiqueta de Archivos</label>
              <input type="text" id="recProdFilesInfo" class="pacha-input" value="Editable Word / Excel" oninput="updateRecLivePreview()" />
            </div>
            <div class="pacha-form-field">
              <label>Formato Principal</label>
              <input type="text" id="recProdFormatLabel" class="pacha-input" value="Word / Excel" />
            </div>
            <div class="pacha-form-field">
              <label>Acceso / Disponibilidad</label>
              <input type="text" id="recProdSizeLabel" class="pacha-input" value="Descarga 24/7" />
            </div>
            <div class="pacha-form-field">
              <label>Sello / Badge del Pack</label>
              <input type="text" id="recProdBadge" class="pacha-input" value="PACK RECOMENDADO" oninput="updateRecLivePreview()" />
            </div>
          </div>
        </div>

        <!-- PASO 2: PRECIOS (NORMAL -> CON DESCUENTO -> CÁLCULO AUTOMÁTICO), BENEFICIOS Y BONUS -->
        <div class="rec-step-pane" data-step-pane="2">
          <div class="rec-editor-section-head">
            <h4>Precios y Descuento Automático</h4>
            <p>Ingresa primero el precio normal (ej. 50) y luego el precio con descuento (ej. 45). El porcentaje de descuento se calculará automáticamente.</p>
          </div>

          <div class="rec-pricing-studio-card">
            <div class="pacha-form-grid">
              <div class="pacha-form-field">
                <label>Precio Normal (Bs.) *</label>
                <input type="number" step="0.01" min="0" id="recProdNormalPrice" class="pacha-input rec-price-input-lg" value="50" required oninput="recalcRecDiscount(); updateRecLivePreview();" />
                <small style="color:var(--muted);">Precio regular sin descuento</small>
              </div>
              <div class="pacha-form-field">
                <label>Precio con Descuento (Bs.)</label>
                <input type="number" step="0.01" min="0" id="recProdDiscountPrice" class="pacha-input rec-price-input-lg" value="45" placeholder="Opcional (ej. 45)" oninput="recalcRecDiscount(); updateRecLivePreview();" />
                <small style="color:var(--muted);">Déjalo vacío si no tiene rebaja</small>
              </div>
              <div class="pacha-form-field">
                <label>Descuento Calculado (Automático)</label>
                <input type="text" id="recProdDiscountText" class="pacha-input rec-discount-auto-field" readonly value="-10% OFF" />
              </div>
              <div class="pacha-form-field" style="display:flex; align-items:flex-end;">
                <div class="rec-price-preview-pill rec-price-preview-rich" id="recPriceSavingsPreview">
                  Ahorro: Bs. 5.00 (-10% OFF)
                </div>
              </div>
            </div>
          </div>

          <div class="rec-subblock-card" style="margin-top:16px;">
            <div class="rec-subblock-head">
              <strong>Puntos clave de la Caja de Oferta (Sidebar del Detalle)</strong>
              <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:5px 11px; font-size:11.5px;" onclick="addRecFeatureItem()">+ Agregar Punto</button>
            </div>
            <div id="recProdFeaturesList" style="display:grid; gap:8px;"></div>
          </div>

          <div class="rec-subblock-card">
            <div class="rec-subblock-head">
              <strong>🎁 Bonus Estratégico (Bloque destacado en Detalle)</strong>
            </div>
            <div class="pacha-form-grid">
              <div class="pacha-form-field">
                <label>Título del Bonus</label>
                <input type="text" id="recProdBonusTitle" class="pacha-input" value="BONUS ESTRATÉGICO:" />
              </div>
              <div class="pacha-form-field">
                <label>Subtítulo del Bonus</label>
                <input type="text" id="recProdBonusSubtitle" class="pacha-input" value="Acceso Inmediato + Soporte Técnico" />
              </div>
              <div class="pacha-form-field">
                <label>Descripción del Bonus</label>
                <input type="text" id="recProdBonusDesc" class="pacha-input" value="Utiliza los recursos en cualquier momento adaptándolos a tus necesidades profesionales." />
              </div>
              <div class="pacha-form-field">
                <label>Etiqueta Pill</label>
                <input type="text" id="recProdBonusBadge" class="pacha-input" value="Sin costo adicional" />
              </div>
            </div>
          </div>
        </div>

        <!-- PASO 3: IMÁGENES Y GALERÍA -->
        <div class="rec-step-pane" data-step-pane="3">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
            <div>
              <h4 style="margin:0; font-size:15.5px; color:var(--ink);">Galería de Imágenes del Producto</h4>
              <p style="margin:3px 0 0; font-size:12.5px; color:var(--ink-secondary);">La primera imagen es la portada en Tienda y las siguientes aparecen en el carrusel de detalle.</p>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
              <label class="btn-pacha-cms btn-pacha-primary" style="cursor:pointer; margin:0;">
                📤 Subir Imagen
                <input type="file" accept="image/*" style="display:none;" onchange="uploadRecGalleryImage(this)" />
              </label>
              <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="addRecGalleryItem('images/card-syso-pro.jpg')">
                + Agregar por Ruta / URL
              </button>
            </div>
          </div>

          <div id="recProdGalleryList" class="rec-gallery-editor-grid"></div>
        </div>

        <!-- PASO 4: CONTENIDO, MÓDULOS Y CARPETAS -->
        <div class="rec-step-pane" data-step-pane="4">
          <div class="rec-step4-subtabs">
            <button type="button" class="pacha-page-tab-btn active" data-step4-tab="modulos" onclick="switchRecStep4Tab('modulos')">
              📚 1. Módulos del Detalle ("¿Qué incluye?")
            </button>
            <button type="button" class="pacha-page-tab-btn" data-step4-tab="carpetas" onclick="switchRecStep4Tab('carpetas')">
              📂 2. Carpetas y Archivos (Mi Perfil)
            </button>
          </div>

          <div id="recStep4ModulosPane" class="rec-step4-pane active">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
              <span style="font-size:12.5px; color:var(--ink-secondary);">Define los módulos numerados y viñetas que se muestran en la página de detalle.</span>
              <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:6px 13px; font-size:12px;" onclick="addRecModuleItem()">
                + Agregar Módulo
              </button>
            </div>
            <div id="recProdModulesList" style="display:grid; gap:10px;"></div>
          </div>

          <div id="recStep4CarpetasPane" class="rec-step4-pane">
            <div class="rec-bunny-cloud-toolbar" style="background:#f4faf9; border:1px solid #cce3df; border-radius:14px; padding:14px 16px; margin-bottom:14px;">
              <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
                <div>
                  <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    <strong style="font-size:13.5px; color:var(--navy);">🐰 Nube Privada Bunny.net (Carpetas y Archivos Reales)</strong>
                    <span id="recBunnyConfigBadge" class="tag-badge tag-green" style="font-size:11px;">Verificando...</span>
                  </div>
                  <div id="recBunnyRouteHint" style="font-size:12px; color:var(--ink-secondary); margin-top:4px; font-family:monospace;">
                    Ruta destino: /PachaDash/nuevo-recurso/
                  </div>
                </div>
                <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                  <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:6px 11px; font-size:12px;" onclick="syncBunnyProductFolders(true)">
                    🔄 Sincronizar
                  </button>
                  <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:6px 12px; font-size:12px;" onclick="createBunnyFolderPrompt('')">
                    📁 + Nueva Carpeta en Bunny
                  </button>
                  <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:6px 12px; font-size:12px;" onclick="triggerBunnyFilesUpload('')">
                    📄 Subir Archivos
                  </button>
                  <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:6px 12px; font-size:12px;" onclick="triggerBunnyDirectoryUpload('')">
                    🗂️ Subir Carpeta Local
                  </button>
                </div>
              </div>
              <div id="recBunnyUploadProgress" style="display:none; margin-top:12px; background:#ffffff; border:1px solid #d5e6e4; border-radius:10px; padding:10px 12px;">
                <div style="display:flex; justify-content:space-between; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:6px;">
                  <span id="recBunnyProgressLabel">Subiendo archivos...</span>
                  <span id="recBunnyProgressPct">0%</span>
                </div>
                <div style="height:8px; background:#e5efee; border-radius:999px; overflow:hidden;">
                  <div id="recBunnyProgressBar" style="height:100%; width:0%; background:#0a7c71; transition:width .2s ease;"></div>
                </div>
              </div>
              <input type="file" id="recBunnyFilesInput" multiple style="display:none;" onchange="handleBunnyFilesSelected(this, false)" />
              <input type="file" id="recBunnyDirInput" webkitdirectory directory multiple style="display:none;" onchange="handleBunnyFilesSelected(this, true)" />
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:10px;">
              <span style="font-size:12px; color:var(--ink-secondary);">Vista previa del árbol que verá el comprador en <strong>Recursos Pachabol → Mi Perfil → Revisar</strong> (nunca se muestran enlaces de Bunny.net).</span>
              <div style="display:flex; gap:8px;">
                <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:5px 10px; font-size:11.5px;" onclick="autoGenerateRecFoldersFromModules()">
                  ⚡ Autogenerar Estructura desde Módulos
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:5px 10px; font-size:11.5px;" onclick="addRecFolderItem()">
                  + Carpeta Manual
                </button>
              </div>
            </div>
            <div id="recProdFoldersList" style="display:grid; gap:12px;"></div>
          </div>
        </div>

        <!-- PASO 5: RESUMEN FINAL Y GUARDAR -->
        <div class="rec-step-pane" data-step-pane="5">
          <div class="rec-editor-section-head">
            <h4>Revisión Final antes de Guardar</h4>
            <p>Verifica la visibilidad, precios calculados y recursos incluidos antes de confirmar.</p>
          </div>
          <div class="rec-wizard-summary-box" id="recWizardSummaryBox"></div>
        </div>

        <div class="rec-editor-footer-nav">
          <button type="button" class="btn-pacha-cms btn-pacha-outline" id="recWizardPrevBtn" onclick="prevRecWizardStep()">← Paso Anterior</button>
          <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="closeModalRecursosProducto()">Cancelar</button>
            <button type="button" class="btn-pacha-cms btn-pacha-cyan" id="recWizardNextBtn" onclick="nextRecWizardStep()">Siguiente Paso →</button>
            <button type="submit" class="btn-pacha-cms btn-pacha-primary" id="recWizardSubmitBtn" style="display:none;">💾 Guardar Producto</button>
          </div>
        </div>
      </form>

      <!-- VISTA PREVIA EN VIVO LATERAL -->
      <aside class="rec-editor-preview-col">
        <div class="rec-editor-preview-card card-ui-box ux-card">
          <div class="rec-preview-label-row">
            <span>👁️ Vista Previa en Tienda</span>
            <span id="recLivePreviewVis" class="tag-badge tag-green">Publicado</span>
          </div>
          <div class="rec-live-cover-box">
            <img id="recLivePreviewImg" src="/api/recursos/asset-preview/images/card-syso-pro.jpg" alt="Portada" />
            <span id="recLivePreviewBadge" class="rec-live-badge-overlay">PACK RECOMENDADO</span>
            <span id="recLivePreviewDiscountPill" class="rec-live-discount-overlay">-10% OFF</span>
          </div>
          <div class="rec-live-body">
            <span id="recLivePreviewCat" class="rec-cat-theme-pill">SYSO / SST</span>
            <h4 id="recLivePreviewTitle">Nuevo Recurso Pachabol</h4>
            <p id="recLivePreviewSubtitle">Documentación técnica editable en Word y Excel.</p>
            <div class="rec-live-price-row">
              <strong id="recLivePreviewFinalPrice">Bs. 45.00</strong>
              <span id="recLivePreviewNormalPrice" class="rec-live-old-price">Bs. 50.00</span>
            </div>
            <div id="recLivePreviewStats" class="rec-live-stats-line">
              📦 Editable Word / Excel · 📚 2 módulos · 📂 1 carpeta
            </div>
          </div>
        </div>
      </aside>
    </div>
  </section>

  <!-- ========================================================
       SUB-PANEL 2: EDITAR PÁGINA WEB DE RECURSOS PACHABOL
       ======================================================== -->
  <section id="recursos-panel-edicion" class="rec-cms-panel">
    <nav class="pacha-pages-tab-bar" aria-label="Páginas de Recursos Pachabol">
      <button type="button" class="pacha-page-tab-btn rec-page-tab-btn active" data-rec-page="home" onclick="switchRecursosPageTab('home')">
        1. Inicio (Home)
      </button>
      <button type="button" class="pacha-page-tab-btn rec-page-tab-btn" data-rec-page="tienda" onclick="switchRecursosPageTab('tienda')">
        2. Tienda &amp; Catálogo
      </button>
      <button type="button" class="pacha-page-tab-btn rec-page-tab-btn" data-rec-page="comunidad" onclick="switchRecursosPageTab('comunidad')">
        3. Aportes Comunidad
      </button>
      <button type="button" class="pacha-page-tab-btn rec-page-tab-btn" data-rec-page="contactos" onclick="switchRecursosPageTab('contactos')">
        4. Contactos &amp; Footer
      </button>
    </nav>

    <!-- PESTAÑA 1: INICIO (HOME) -->
    <div id="rec-editor-home" class="rec-page-editor-view active">
      <div class="page-editor-top-banner" style="margin-bottom:18px; padding:16px 20px;">
        <div class="page-editor-info">
          <h3 style="margin:0; font-size:16px; font-weight:800; color:var(--ink);">🏠 Página de Inicio — Recursos Pachabol</h3>
          <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">Edita portada, buscador, estadísticas, destacados, banner corporativo y preguntas frecuentes</p>
        </div>
        <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="saveRecursosPage('home')">
          💾 Guardar Página de Inicio
        </button>
      </div>

      <article class="pacha-editor-card">
        <div class="pacha-editor-card-header">
          <h3>Sección 1: Identidad &amp; Portada Principal (Hero)</h3>
          <span class="pacha-meta-badge badge-green">Hero Principal</span>
        </div>
        <div class="pacha-form-grid">
          <div class="pacha-form-field">
            <label>Título del Sitio (Pestaña Navegador)</label>
            <input type="text" id="recSiteTitle" class="pacha-input" value="Recursos Pachabol" />
          </div>
          <div class="pacha-form-field">
            <label>Nombre de Marca en Navbar</label>
            <input type="text" id="recBrandName" class="pacha-input" value="Recursos Pachabol" />
          </div>
          <div class="pacha-form-field">
            <label>Etiqueta Superior del Hero (Tag)</label>
            <input type="text" id="recHeroTag" class="pacha-input" value="Aprende · Trabaja · Crece" />
          </div>
          <div class="pacha-form-field">
            <label>Imagen Principal del Hero</label>
            <div style="display:flex; gap:8px; align-items:center;">
              <img id="thumbRecHeroImg" src="/api/recursos/asset-preview/images/hero-recursos-pro.jpg" alt="Hero" style="width:42px; height:42px; border-radius:8px; object-fit:cover; border:1px solid #d4e4e7;" />
              <input type="text" id="recHeroImg" class="pacha-input" value="images/hero-recursos-pro.jpg" oninput="updateRecPreviewImg('recHeroImg','thumbRecHeroImg')" />
              <label class="btn-pacha-cms btn-pacha-outline" style="cursor:pointer; white-space:nowrap; padding:7px 12px; font-size:12px; margin:0;">
                Subir
                <input type="file" accept="image/*" style="display:none;" onchange="uploadRecursosImageFile(this, 'recHeroImg', 'thumbRecHeroImg')" />
              </label>
            </div>
          </div>
          <div class="pacha-form-field span-2">
            <label>Título Principal H1</label>
            <input type="text" id="recHeroTitle" class="pacha-input" value="Recursos Digitales Especializados" />
          </div>
          <div class="pacha-form-field span-2">
            <label>Subtítulo del Hero</label>
            <textarea id="recHeroDesc" class="pacha-textarea" rows="2">Plantillas editables, normativas y herramientas técnicas listas para impulsar tu desarrollo profesional.</textarea>
          </div>
          <div class="pacha-form-field span-2">
            <label>Placeholder del Buscador Principal</label>
            <input type="text" id="recHeroSearchPlaceholder" class="pacha-input" value="Buscar manuales, matrices IPER, EIA, BPM..." />
          </div>
        </div>
      </article>

      <article class="pacha-editor-card">
        <div class="pacha-editor-card-header">
          <h3>Sección 2: Barra de Estadísticas &amp; Más Vendidos</h3>
          <span class="pacha-meta-badge">Indicadores &amp; Catálogo</span>
        </div>
        <div class="pacha-form-grid">
          <div class="pacha-form-field">
            <label>Contador Recursos Especializados</label>
            <input type="text" id="recStatTotalRecursos" class="pacha-input" value="+33" />
          </div>
          <div class="pacha-form-field">
            <label>Contador Archivos Disponibles</label>
            <input type="text" id="recStatTotalArchivos" class="pacha-input" value="+1,800" />
          </div>
          <div class="pacha-form-field">
            <label>Contador Categorías Técnicas</label>
            <input type="text" id="recStatTotalCategorias" class="pacha-input" value="4" />
          </div>
          <div class="pacha-form-field">
            <label>Texto Soporte 24/7</label>
            <input type="text" id="recStatSoporte" class="pacha-input" value="Soporte 24/7" />
          </div>
          <div class="pacha-form-field">
            <label>Título Sección Más Vendidos</label>
            <input type="text" id="recFeaturedTitle" class="pacha-input" value="Recursos Más Vendidos" />
          </div>
          <div class="pacha-form-field">
            <label>Subtítulo Sección Más Vendidos</label>
            <input type="text" id="recFeaturedSubtitle" class="pacha-input" value="Los 3 packs favoritos y más descargados por especialistas para implementar de inmediato." />
          </div>
        </div>
      </article>

      <article class="pacha-editor-card">
        <div class="pacha-editor-card-header">
          <h3>Sección 3: Banner Respaldo Profesional &amp; Preguntas Frecuentes (FAQs)</h3>
          <span class="pacha-meta-badge">Respaldo &amp; Dudas</span>
        </div>
        <div class="pacha-form-grid" style="margin-bottom:16px;">
          <div class="pacha-form-field">
            <label>Etiqueta Pill del Banner</label>
            <input type="text" id="recWhyPill" class="pacha-input" value="Respaldo Profesional" />
          </div>
          <div class="pacha-form-field">
            <label>Título del Banner</label>
            <input type="text" id="recWhyTitle" class="pacha-input" value="Recursos Pachabol" />
          </div>
          <div class="pacha-form-field span-2">
            <label>Descripción del Banner</label>
            <textarea id="recWhyDesc" class="pacha-textarea" rows="2">Respaldado por los profesionales de la empresa Pachabol. Recursos técnicos actualizados y verificados para elevar la calidad de tus proyectos.</textarea>
          </div>
          <div class="pacha-form-field span-2">
            <label>Imagen Retrato del Banner</label>
            <div style="display:flex; gap:8px; align-items:center;">
              <img id="thumbRecWhyImg" src="/api/recursos/asset-preview/images/why-corporate-pachabol.jpg" alt="Why" style="width:42px; height:42px; border-radius:8px; object-fit:cover; border:1px solid #d4e4e7;" />
              <input type="text" id="recWhyImg" class="pacha-input" value="images/why-corporate-pachabol.jpg" oninput="updateRecPreviewImg('recWhyImg','thumbRecWhyImg')" />
              <label class="btn-pacha-cms btn-pacha-outline" style="cursor:pointer; white-space:nowrap; padding:7px 12px; font-size:12px; margin:0;">
                Subir
                <input type="file" accept="image/*" style="display:none;" onchange="uploadRecursosImageFile(this, 'recWhyImg', 'thumbRecWhyImg')" />
              </label>
            </div>
          </div>
        </div>

        <div style="border-top:1px solid #e7eff0; padding-top:14px;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
            <strong style="font-size:13.5px; color:var(--ink);">Preguntas Frecuentes (FAQs del Home)</strong>
            <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:6px 12px; font-size:12px;" onclick="addRecFaqRow()">
              + Agregar Pregunta
            </button>
          </div>
          <div id="recFaqsEditorList" style="display:grid; gap:10px;"></div>
        </div>
      </article>
    </div>

    <!-- PESTAÑA 2: TIENDA Y CATÁLOGO (SIN CUPONES AQUÍ; AHORA ESTÁN EN MARKETING) -->
    <div id="rec-editor-tienda" class="rec-page-editor-view">
      <div class="page-editor-top-banner" style="margin-bottom:18px; padding:16px 20px;">
        <div class="page-editor-info">
          <h3 style="margin:0; font-size:16px; font-weight:800; color:var(--ink);">🛒 Tienda de Recursos &amp; Catálogo</h3>
          <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">Configura la cabecera de la tienda y paginación del mosaico (los cupones y ofertas se gestionan desde Marketing en el sidebar)</p>
        </div>
        <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="saveRecursosPage('tienda')">
          💾 Guardar Tienda
        </button>
      </div>

      <article class="pacha-editor-card">
        <div class="pacha-editor-card-header">
          <h3>Encabezado de la Tienda</h3>
          <span class="pacha-meta-badge">/tienda</span>
        </div>
        <div class="pacha-form-grid">
          <div class="pacha-form-field">
            <label>Etiqueta Superior (Tag)</label>
            <input type="text" id="recStoreTag" class="pacha-input" value="Catálogo Técnico Completo" />
          </div>
          <div class="pacha-form-field">
            <label>Productos por Página (Mosaico)</label>
            <input type="number" id="recStorePerPage" class="pacha-input" value="9" min="3" max="36" />
          </div>
          <div class="pacha-form-field span-2">
            <label>Título H1 de la Tienda</label>
            <input type="text" id="recStoreTitle" class="pacha-input" value="Tienda de Recursos Digitales" />
          </div>
          <div class="pacha-form-field span-2">
            <label>Descripción de la Tienda</label>
            <textarea id="recStoreDesc" class="pacha-textarea" rows="2">Explora nuestros packs digitales especializados organizados en mosaico con su categoría distintiva.</textarea>
          </div>
        </div>
      </article>
    </div>

    <!-- PESTAÑA 3: APORTES DE LA COMUNIDAD -->
    <div id="rec-editor-comunidad" class="rec-page-editor-view">
      <div class="page-editor-top-banner" style="margin-bottom:18px; padding:16px 20px;">
        <div class="page-editor-info">
          <h3 style="margin:0; font-size:16px; font-weight:800; color:var(--ink);">🤝 Encabezado de Aportes de la Comunidad</h3>
          <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">Edita los textos superiores de /aportes-comunidad (para revisar y aprobar aportes usa la sección "Aportes Comunidad" del menú lateral)</p>
        </div>
        <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="saveRecursosPage('comunidad')">
          💾 Guardar Aportes Comunidad
        </button>
      </div>

      <article class="pacha-editor-card">
        <div class="pacha-editor-card-header">
          <h3>Cabecera de Aportes de la Comunidad</h3>
          <span class="pacha-meta-badge badge-green">/aportes-comunidad</span>
        </div>
        <div class="pacha-form-grid">
          <div class="pacha-form-field">
            <label>Etiqueta Superior (Tag)</label>
            <input type="text" id="recCommunityTag" class="pacha-input" value="Recursos Gratuitos · Acceso Libre" />
          </div>
          <div class="pacha-form-field">
            <label>Título H1 de la Sección</label>
            <input type="text" id="recCommunityTitle" class="pacha-input" value="Aportes de la Comunidad" />
          </div>
          <div class="pacha-form-field span-2">
            <label>Descripción Principal</label>
            <textarea id="recCommunityDesc" class="pacha-textarea" rows="2">Materiales técnicos compartidos de forma gratuita por la comunidad y los profesionales de Pachabol para apoyar tu labor diaria.</textarea>
          </div>
        </div>
      </article>
    </div>

    <!-- PESTAÑA 4: CONTACTOS & FOOTER -->
    <div id="rec-editor-contactos" class="rec-page-editor-view">
      <div class="page-editor-top-banner" style="margin-bottom:18px; padding:16px 20px;">
        <div class="page-editor-info">
          <h3 style="margin:0; font-size:16px; font-weight:800; color:var(--ink);">📞 Contactos, Canales &amp; Footer</h3>
          <p style="margin:4px 0 0; font-size:12.5px; color:var(--ink-secondary);">Administra WhatsApp oficial, correo de soporte, dirección física y pie de página</p>
        </div>
        <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="saveRecursosPage('contactos')">
          💾 Guardar Contactos y Footer
        </button>
      </div>

      <article class="pacha-editor-card">
        <div class="pacha-editor-card-header">
          <h3>Canales de Atención &amp; Footer Global</h3>
          <span class="pacha-meta-badge badge-green">/contactos</span>
        </div>
        <div class="pacha-form-grid">
          <div class="pacha-form-field">
            <label>WhatsApp Oficial</label>
            <input type="text" id="recContactWhatsapp" class="pacha-input" value="+591 76767729" />
          </div>
          <div class="pacha-form-field">
            <label>Correo Electrónico de Soporte</label>
            <input type="email" id="recContactEmail" class="pacha-input" value="contacto@pachabol.com" />
          </div>
          <div class="pacha-form-field span-2">
            <label>Dirección Oficina Central</label>
            <input type="text" id="recContactAddress" class="pacha-input" value="Av. Raúl Salmón #26, Edif. Victoria, Planta Baja Of. 7 · La Paz, Bolivia" />
          </div>
          <div class="pacha-form-field span-2">
            <label>Descripción Institucional en Footer</label>
            <textarea id="recFooterDesc" class="pacha-textarea" rows="2">Tu aliado en el acceso a recursos técnicos, normativas y herramientas especializadas para profesionales.</textarea>
          </div>
          <div class="pacha-form-field span-2">
            <label>Texto de Copyright</label>
            <input type="text" id="recFooterCopy" class="pacha-input" value="Pachabol. Todos los derechos reservados." />
          </div>
        </div>
      </article>
    </div>
  </section>

  <!-- ========================================================
       SUB-PANEL 3: CATEGORÍAS (SOLO FORMATO CARDS)
       ======================================================== -->
  <section id="recursos-panel-categorias" class="rec-cms-panel">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:18px;">
      <div>
        <h3 style="margin:0; font-size:18px; font-weight:800; color:var(--ink);">🏷️ Categorías de Recursos Pachabol</h3>
        <p style="margin:4px 0 0; font-size:13px; color:var(--ink-secondary);">Agrega, edita o elimina las categorías en tarjetas visuales del catálogo</p>
      </div>
      <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="openModalRecursosCategoria()">
        + Agregar Categoría
      </button>
    </div>

    <div class="rec-categories-grid" id="recCategoriesGrid"></div>
  </section>

  <!-- ========================================================
       SUB-PANEL 4: PRODUCTOS / RECURSOS (CON DESPLIEGUE Y WIZARD POR STEPS)
       ======================================================== -->
  <section id="recursos-panel-productos" class="rec-cms-panel">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
      <div>
        <h3 style="margin:0; font-size:18px; font-weight:800; color:var(--ink);">📦 Productos y Recursos Digitales</h3>
        <p style="margin:4px 0 0; font-size:13px; color:var(--ink-secondary);">Crea y gestiona productos con detalle desplegable: contenido, imágenes, precios, oferta, módulos y carpetas</p>
      </div>
      <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="openModalRecursosProducto()">
        + Crear Producto
      </button>
    </div>

    <article class="card-ui-box ux-card" style="margin-bottom:16px; padding:14px 18px;">
      <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
        <input type="search" id="recProdSearchInput" class="pacha-input" placeholder="🔍 Buscar producto por título, slug o categoría..." style="flex:1 1 240px;" oninput="filterRecursosProducts()" />
        <select id="recProdCatFilter" class="pacha-input" style="max-width:220px;" onchange="filterRecursosProducts()">
          <option value="todos">Todas las categorías</option>
        </select>
        <label style="display:inline-flex; align-items:center; gap:7px; font-size:12.5px; font-weight:700; color:var(--ink); cursor:pointer;">
          <input type="checkbox" id="recProdFeaturedFilter" onchange="filterRecursosProducts()" />
          Solo Destacados Home
        </label>
        <span class="pacha-meta-badge badge-green" id="recProductsCountBadge">0 productos</span>
      </div>
    </article>

    <article class="card-ui-box ux-card">
      <div class="table-responsive-wrapper" style="overflow-x:auto;">
        <table class="table-styled-lux" style="min-width:860px;">
          <thead>
            <tr>
              <th style="width:46px; text-align:center;">#</th>
              <th style="width:34%;">Producto</th>
              <th>Categoría</th>
              <th>Precios (Bs.)</th>
              <th>Contenido</th>
              <th>Destacado</th>
              <th>Creación / Usuario</th>
              <th style="text-align:right;">Acciones</th>
            </tr>
          </thead>
          <tbody id="recProductsTbody"></tbody>
        </table>
      </div>
      <div class="rec-pagination-bar" id="recProductsPaginationBar"></div>
    </article>
  </section>

  <!-- ========================================================
       SUB-PANEL 4B: PÁGINA DEDICADA PARA CREAR / GESTIONAR PRODUCTO
       ======================================================== -->
  <section id="recursos-panel-producto-editor" class="rec-cms-panel">
    <div class="rec-editor-hero-bar">
      <div class="rec-editor-hero-left">
        <button type="button" class="btn-pacha-cms btn-pacha-outline rec-back-btn" onclick="closeModalRecursosProducto()">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
          Volver a Productos
        </button>
        <div>
          <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <h3 id="modalRecProdTitle" style="margin:0; font-size:19px; font-weight:800; color:var(--ink);">✨ Gestionar Producto</h3>
            <span id="recEditorTopVisibilityPill" class="tag-badge tag-green">🌐 Publicado · Visible en tienda</span>
          </div>
          <p id="recEditorSlugPreviewBadge" style="margin:4px 0 0; font-size:12px; color:var(--muted); font-family:monospace;">
            URL automática: /detalle/nuevo-recurso
          </p>
        </div>
      </div>
      <div class="rec-editor-hero-actions">
        <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="document.getElementById('formRecursosProducto').requestSubmit()">
          💾 Guardar Cambios
        </button>
      </div>
    </div>

    <div class="rec-editor-stepper-wrap">
      <div class="rec-wizard-steps-bar rec-editor-steps-bar" id="recWizardStepsBar">
        <button type="button" class="rec-step-pill active" data-step="1" onclick="goToRecWizardStep(1)">
          <span class="rec-step-num">1</span>
          <span>Información &amp; Visibilidad</span>
        </button>
        <button type="button" class="rec-step-pill" data-step="2" onclick="goToRecWizardStep(2)">
          <span class="rec-step-num">2</span>
          <span>Precios &amp; Oferta</span>
        </button>
        <button type="button" class="rec-step-pill" data-step="3" onclick="goToRecWizardStep(3)">
          <span class="rec-step-num">3</span>
          <span>Imágenes y Galería</span>
        </button>
        <button type="button" class="rec-step-pill" data-step="4" onclick="goToRecWizardStep(4)">
          <span class="rec-step-num">4</span>
          <span>Contenido, Módulos y Carpetas</span>
        </button>
        <button type="button" class="rec-step-pill" data-step="5" onclick="goToRecWizardStep(5)">
          <span class="rec-step-num">5</span>
          <span>Resumen y Guardar</span>
        </button>
      </div>
    </div>

    <div class="rec-editor-studio-grid">
      <form id="formRecursosProducto" class="rec-editor-main-card card-ui-box ux-card" onsubmit="saveRecursosProduct(event)">
        <input type="hidden" id="recProdId" value="" />
        <input type="checkbox" id="recProdIsActive" checked style="display:none;" />

        <!-- PASO 1: INFORMACIÓN, SLUG AUTOMÁTICO Y VISIBILIDAD -->
        <div class="rec-step-pane active" data-step-pane="1">
          <div class="rec-editor-section-head">
            <h4>Información Principal del Recurso</h4>
            <p>El slug se genera automáticamente desde el título y puedes elegir si el producto queda en borrador o publicado.</p>
          </div>

          <div class="pacha-form-grid">
            <div class="pacha-form-field span-2">
              <label>Título Completo del Producto / Pack *</label>
              <input type="text" id="recProdTitle" class="pacha-input" placeholder="Ej. SISTEMA GERENCIAL 360™" required oninput="autoSlugRecProduct(); updateRecLivePreview();" />
            </div>

            <div class="pacha-form-field">
              <label>Slug URL Automático</label>
              <div class="rec-auto-slug-wrap">
                <span class="rec-slug-prefix">/detalle/</span>
                <input type="text" id="recProdSlug" class="pacha-input rec-slug-readonly" placeholder="se-genera-automaticamente" readonly tabindex="-1" />
                <span class="rec-slug-lock" title="Se actualiza automáticamente con el título">Auto</span>
              </div>
            </div>

            <div class="pacha-form-field">
              <label>Categoría *</label>
              <select id="recProdCategorySlug" class="pacha-input" required onchange="updateRecLivePreview()"></select>
            </div>

            <div class="pacha-form-field span-2">
              <label>Subtítulo / Descripción del Detalle</label>
              <textarea id="recProdSubtitle" class="pacha-textarea" rows="3" placeholder="Documentación técnica editable en Word y Excel con normativa vigente lista para tus proyectos." oninput="updateRecLivePreview()"></textarea>
            </div>

            <div class="pacha-form-field span-2">
              <label>Visibilidad en Tienda y Catálogo *</label>
              <div class="rec-vis-cards-grid">
                <button type="button" class="rec-vis-card is-draft" id="recProdVisDraftBtn" onclick="setRecProductVisibility(false)">
                  <div class="rec-vis-card-icon">📝</div>
                  <div>
                    <strong>Borrador (Oculto)</strong>
                    <small>No visible en la tienda, catálogo ni buscador público</small>
                  </div>
                </button>
                <button type="button" class="rec-vis-card active" id="recProdVisPublishedBtn" onclick="setRecProductVisibility(true)">
                  <div class="rec-vis-card-icon">🌐</div>
                  <div>
                    <strong>Publicado (Visible en todo lado)</strong>
                    <small>Visible en toda la tienda, categorías y detalle público</small>
                  </div>
                </button>
              </div>
            </div>

            <div class="pacha-form-field">
              <label>Etiqueta de Archivos</label>
              <input type="text" id="recProdFilesInfo" class="pacha-input" value="Editable Word / Excel" oninput="updateRecLivePreview()" />
            </div>
            <div class="pacha-form-field">
              <label>Formato Principal</label>
              <input type="text" id="recProdFormatLabel" class="pacha-input" value="Word / Excel" />
            </div>
            <div class="pacha-form-field">
              <label>Acceso / Disponibilidad</label>
              <input type="text" id="recProdSizeLabel" class="pacha-input" value="Descarga 24/7" />
            </div>
            <div class="pacha-form-field">
              <label>Sello / Badge del Pack</label>
              <input type="text" id="recProdBadge" class="pacha-input" value="PACK RECOMENDADO" oninput="updateRecLivePreview()" />
            </div>
          </div>
        </div>

        <!-- PASO 2: PRECIOS (NORMAL -> CON DESCUENTO -> CÁLCULO AUTOMÁTICO), BENEFICIOS Y BONUS -->
        <div class="rec-step-pane" data-step-pane="2">
          <div class="rec-editor-section-head">
            <h4>Precios y Descuento Automático</h4>
            <p>Ingresa primero el precio normal (ej. 50) y luego el precio con descuento (ej. 45). El porcentaje de descuento se calculará automáticamente.</p>
          </div>

          <div class="rec-pricing-studio-card">
            <div class="pacha-form-grid">
              <div class="pacha-form-field">
                <label>Precio Normal (Bs.) *</label>
                <input type="number" step="0.01" min="0" id="recProdNormalPrice" class="pacha-input rec-price-input-lg" value="50" required oninput="recalcRecDiscount(); updateRecLivePreview();" />
                <small style="color:var(--muted);">Precio regular sin descuento</small>
              </div>
              <div class="pacha-form-field">
                <label>Precio con Descuento (Bs.)</label>
                <input type="number" step="0.01" min="0" id="recProdDiscountPrice" class="pacha-input rec-price-input-lg" value="45" placeholder="Opcional (ej. 45)" oninput="recalcRecDiscount(); updateRecLivePreview();" />
                <small style="color:var(--muted);">Déjalo vacío si no tiene rebaja</small>
              </div>
              <div class="pacha-form-field">
                <label>Descuento Calculado (Automático)</label>
                <input type="text" id="recProdDiscountText" class="pacha-input rec-discount-auto-field" readonly value="-10% OFF" />
              </div>
              <div class="pacha-form-field" style="display:flex; align-items:flex-end;">
                <div class="rec-price-preview-pill rec-price-preview-rich" id="recPriceSavingsPreview">
                  Ahorro: Bs. 5.00 (-10% OFF)
                </div>
              </div>
            </div>
          </div>

          <div class="rec-subblock-card" style="margin-top:16px;">
            <div class="rec-subblock-head">
              <strong>Puntos clave de la Caja de Oferta (Sidebar del Detalle)</strong>
              <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:5px 11px; font-size:11.5px;" onclick="addRecFeatureItem()">+ Agregar Punto</button>
            </div>
            <div id="recProdFeaturesList" style="display:grid; gap:8px;"></div>
          </div>

          <div class="rec-subblock-card">
            <div class="rec-subblock-head">
              <strong>🎁 Bonus Estratégico (Bloque destacado en Detalle)</strong>
            </div>
            <div class="pacha-form-grid">
              <div class="pacha-form-field">
                <label>Título del Bonus</label>
                <input type="text" id="recProdBonusTitle" class="pacha-input" value="BONUS ESTRATÉGICO:" />
              </div>
              <div class="pacha-form-field">
                <label>Subtítulo del Bonus</label>
                <input type="text" id="recProdBonusSubtitle" class="pacha-input" value="Acceso Inmediato + Soporte Técnico" />
              </div>
              <div class="pacha-form-field">
                <label>Descripción del Bonus</label>
                <input type="text" id="recProdBonusDesc" class="pacha-input" value="Utiliza los recursos en cualquier momento adaptándolos a tus necesidades profesionales." />
              </div>
              <div class="pacha-form-field">
                <label>Etiqueta Pill</label>
                <input type="text" id="recProdBonusBadge" class="pacha-input" value="Sin costo adicional" />
              </div>
            </div>
          </div>
        </div>

        <!-- PASO 3: IMÁGENES Y GALERÍA -->
        <div class="rec-step-pane" data-step-pane="3">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
            <div>
              <h4 style="margin:0; font-size:15.5px; color:var(--ink);">Galería de Imágenes del Producto</h4>
              <p style="margin:3px 0 0; font-size:12.5px; color:var(--ink-secondary);">La primera imagen es la portada en Tienda y las siguientes aparecen en el carrusel de detalle.</p>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
              <label class="btn-pacha-cms btn-pacha-primary" style="cursor:pointer; margin:0;">
                📤 Subir Imagen
                <input type="file" accept="image/*" style="display:none;" onchange="uploadRecGalleryImage(this)" />
              </label>
              <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="addRecGalleryItem('images/card-syso-pro.jpg')">
                + Agregar por Ruta / URL
              </button>
            </div>
          </div>

          <div id="recProdGalleryList" class="rec-gallery-editor-grid"></div>
        </div>

        <!-- PASO 4: CONTENIDO, MÓDULOS Y CARPETAS -->
        <div class="rec-step-pane" data-step-pane="4">
          <div class="rec-step4-subtabs">
            <button type="button" class="pacha-page-tab-btn active" data-step4-tab="modulos" onclick="switchRecStep4Tab('modulos')">
              📚 1. Módulos del Detalle ("¿Qué incluye?")
            </button>
            <button type="button" class="pacha-page-tab-btn" data-step4-tab="carpetas" onclick="switchRecStep4Tab('carpetas')">
              📂 2. Carpetas y Archivos (Mi Perfil)
            </button>
          </div>

          <div id="recStep4ModulosPane" class="rec-step4-pane active">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
              <span style="font-size:12.5px; color:var(--ink-secondary);">Define los módulos numerados y viñetas que se muestran en la página de detalle.</span>
              <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:6px 13px; font-size:12px;" onclick="addRecModuleItem()">
                + Agregar Módulo
              </button>
            </div>
            <div id="recProdModulesList" style="display:grid; gap:10px;"></div>
          </div>

          <div id="recStep4CarpetasPane" class="rec-step4-pane">
            <div class="rec-bunny-cloud-toolbar" style="background:#f4faf9; border:1px solid #cce3df; border-radius:14px; padding:14px 16px; margin-bottom:14px;">
              <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
                <div>
                  <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    <strong style="font-size:13.5px; color:var(--navy);">🐰 Nube Privada Bunny.net (Carpetas y Archivos Reales)</strong>
                    <span id="recBunnyConfigBadge" class="tag-badge tag-green" style="font-size:11px;">Verificando...</span>
                  </div>
                  <div id="recBunnyRouteHint" style="font-size:12px; color:var(--ink-secondary); margin-top:4px; font-family:monospace;">
                    Ruta destino: /PachaDash/nuevo-recurso/
                  </div>
                </div>
                <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                  <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:6px 11px; font-size:12px;" onclick="syncBunnyProductFolders(true)">
                    🔄 Sincronizar
                  </button>
                  <button type="button" class="btn-pacha-cms btn-pacha-primary" style="padding:6px 12px; font-size:12px;" onclick="createBunnyFolderPrompt('')">
                    📁 + Nueva Carpeta en Bunny
                  </button>
                  <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:6px 12px; font-size:12px;" onclick="triggerBunnyFilesUpload('')">
                    📄 Subir Archivos
                  </button>
                  <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:6px 12px; font-size:12px;" onclick="triggerBunnyDirectoryUpload('')">
                    🗂️ Subir Carpeta Local
                  </button>
                </div>
              </div>
              <div id="recBunnyUploadProgress" style="display:none; margin-top:12px; background:#ffffff; border:1px solid #d5e6e4; border-radius:10px; padding:10px 12px;">
                <div style="display:flex; justify-content:space-between; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:6px;">
                  <span id="recBunnyProgressLabel">Subiendo archivos...</span>
                  <span id="recBunnyProgressPct">0%</span>
                </div>
                <div style="height:8px; background:#e5efee; border-radius:999px; overflow:hidden;">
                  <div id="recBunnyProgressBar" style="height:100%; width:0%; background:#0a7c71; transition:width .2s ease;"></div>
                </div>
              </div>
              <input type="file" id="recBunnyFilesInput" multiple style="display:none;" onchange="handleBunnyFilesSelected(this, false)" />
              <input type="file" id="recBunnyDirInput" webkitdirectory directory multiple style="display:none;" onchange="handleBunnyFilesSelected(this, true)" />
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:10px;">
              <span style="font-size:12px; color:var(--ink-secondary);">Vista previa del árbol que verá el comprador en <strong>Recursos Pachabol → Mi Perfil → Revisar</strong> (nunca se muestran enlaces de Bunny.net).</span>
              <div style="display:flex; gap:8px;">
                <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:5px 10px; font-size:11.5px;" onclick="autoGenerateRecFoldersFromModules()">
                  ⚡ Autogenerar Estructura desde Módulos
                </button>
                <button type="button" class="btn-pacha-cms btn-pacha-outline" style="padding:5px 10px; font-size:11.5px;" onclick="addRecFolderItem()">
                  + Carpeta Manual
                </button>
              </div>
            </div>
            <div id="recProdFoldersList" style="display:grid; gap:12px;"></div>
          </div>
        </div>

        <!-- PASO 5: RESUMEN FINAL Y GUARDAR -->
        <div class="rec-step-pane" data-step-pane="5">
          <div class="rec-editor-section-head">
            <h4>Revisión Final antes de Guardar</h4>
            <p>Verifica la visibilidad, precios calculados y recursos incluidos antes de confirmar.</p>
          </div>
          <div class="rec-wizard-summary-box" id="recWizardSummaryBox"></div>
        </div>

        <div class="rec-editor-footer-nav">
          <button type="button" class="btn-pacha-cms btn-pacha-outline" id="recWizardPrevBtn" onclick="prevRecWizardStep()">← Paso Anterior</button>
          <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="closeModalRecursosProducto()">Cancelar</button>
            <button type="button" class="btn-pacha-cms btn-pacha-cyan" id="recWizardNextBtn" onclick="nextRecWizardStep()">Siguiente Paso →</button>
            <button type="submit" class="btn-pacha-cms btn-pacha-primary" id="recWizardSubmitBtn" style="display:none;">💾 Guardar Producto</button>
          </div>
        </div>
      </form>

      <!-- VISTA PREVIA EN VIVO LATERAL -->
      <aside class="rec-editor-preview-col">
        <div class="rec-editor-preview-card card-ui-box ux-card">
          <div class="rec-preview-label-row">
            <span>👁️ Vista Previa en Tienda</span>
            <span id="recLivePreviewVis" class="tag-badge tag-green">Publicado</span>
          </div>
          <div class="rec-live-cover-box">
            <img id="recLivePreviewImg" src="/api/recursos/asset-preview/images/card-syso-pro.jpg" alt="Portada" />
            <span id="recLivePreviewBadge" class="rec-live-badge-overlay">PACK RECOMENDADO</span>
            <span id="recLivePreviewDiscountPill" class="rec-live-discount-overlay">-10% OFF</span>
          </div>
          <div class="rec-live-body">
            <span id="recLivePreviewCat" class="rec-cat-theme-pill">SYSO / SST</span>
            <h4 id="recLivePreviewTitle">Nuevo Recurso Pachabol</h4>
            <p id="recLivePreviewSubtitle">Documentación técnica editable en Word y Excel.</p>
            <div class="rec-live-price-row">
              <strong id="recLivePreviewFinalPrice">Bs. 45.00</strong>
              <span id="recLivePreviewNormalPrice" class="rec-live-old-price">Bs. 50.00</span>
            </div>
            <div id="recLivePreviewStats" class="rec-live-stats-line">
              📦 Editable Word / Excel · 📚 2 módulos · 📂 1 carpeta
            </div>
          </div>
        </div>
      </aside>
    </div>
  </section>

  <!-- ========================================================
       SUB-PANEL 5: MARKETING (CUPONES CON PAGINACIÓN Y DESCUENTOS/OFERTAS)
       ======================================================== -->
  <section id="recursos-panel-marketing" class="rec-cms-panel">
    <nav class="pacha-pages-tab-bar" aria-label="Herramientas de Marketing" style="margin-bottom:18px;">
      <button type="button" class="pacha-page-tab-btn rec-mkt-tab-btn active" data-mkt-tab="cupones" onclick="switchRecursosMarketingTab('cupones')">
        🎟️ Cupones de Descuento
      </button>
      <button type="button" class="pacha-page-tab-btn rec-mkt-tab-btn" data-mkt-tab="descuentos" onclick="switchRecursosMarketingTab('descuentos')">
        🏷️ Descuentos y Ofertas de Productos
      </button>
    </nav>

    <!-- MARKETING TAB 1: CUPONES CON PAGINACIÓN Y CONTROLES AVANZADOS -->
    <div id="rec-mkt-cupones" class="rec-mkt-pane active">
      <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
        <div>
          <h3 style="margin:0; font-size:18px; font-weight:800; color:var(--ink);">🎟️ Cupones de Descuento</h3>
          <p style="margin:4px 0 0; font-size:13px; color:var(--ink-secondary);">Controla códigos, límites de uso, alcance por categoría o productos específicos y vigencia</p>
        </div>
        <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="openModalRecursosCupon()">
          + Crear Cupón
        </button>
      </div>

      <div class="rec-mkt-stats-row">
        <div class="card-ui-box rec-mkt-mini-stat">
          <small>Total Cupones</small>
          <strong id="recCouponStatTotal">0</strong>
        </div>
        <div class="card-ui-box rec-mkt-mini-stat">
          <small>Cupones Activos</small>
          <strong id="recCouponStatActive" style="color:#168d08;">0</strong>
        </div>
        <div class="card-ui-box rec-mkt-mini-stat">
          <small>Usos Acumulados</small>
          <strong id="recCouponStatUses" style="color:#06454a;">0</strong>
        </div>
      </div>

      <article class="card-ui-box ux-card" style="margin-bottom:14px; padding:14px 18px;">
        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
          <input type="search" id="recCouponSearchInput" class="pacha-input" placeholder="🔍 Buscar código o descripción..." style="flex:1 1 220px;" oninput="loadRecursosCoupons(1)" />
          <select id="recCouponStatusFilter" class="pacha-input" style="max-width:170px;" onchange="loadRecursosCoupons(1)">
            <option value="all">Todos los estados</option>
            <option value="active">Solo activos</option>
            <option value="inactive">Pausados</option>
            <option value="exhausted">Agotados</option>
          </select>
          <select id="recCouponScopeFilter" class="pacha-input" style="max-width:190px;" onchange="loadRecursosCoupons(1)">
            <option value="all">Todo alcance</option>
            <option value="categories">Por categoría(s)</option>
            <option value="products">Por producto(s)</option>
          </select>
        </div>
      </article>

      <article class="card-ui-box ux-card">
        <div class="table-responsive-wrapper" style="overflow-x:auto;">
          <table class="table-styled-lux" style="min-width:900px;">
            <thead>
              <tr>
                <th>Código &amp; Campaña</th>
                <th>Descuento / Mín.</th>
                <th>Alcance (Categorías / Productos)</th>
                <th>Usos &amp; Límites</th>
                <th>Vigencia</th>
                <th>Estado</th>
                <th style="text-align:right;">Acciones</th>
              </tr>
            </thead>
            <tbody id="recCouponsTbody"></tbody>
          </table>
        </div>

        <div class="rec-pagination-bar" id="recCouponsPaginationBar"></div>
      </article>
    </div>

    <!-- MARKETING TAB 2: DESCUENTOS Y OFERTAS POR CATÁLOGO, CATEGORÍA O PRODUCTO(S) -->
    <div id="rec-mkt-descuentos" class="rec-mkt-pane">
      <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
        <div>
          <h3 style="margin:0; font-size:18px; font-weight:800; color:var(--ink);">🏷️ Descuentos y Ofertas de Productos</h3>
          <p style="margin:4px 0 0; font-size:13px; color:var(--ink-secondary);">Crea promociones para todo el catálogo, por categoría o seleccionando uno o varios productos específicos</p>
        </div>
        <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="openModalRecursosDescuento()">
          + Crear Descuento / Oferta
        </button>
      </div>

      <article class="card-ui-box ux-card" style="margin-bottom:14px; padding:14px 18px;">
        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
          <input type="search" id="recDiscountSearchInput" class="pacha-input" placeholder="🔍 Buscar campaña o etiqueta..." style="flex:1 1 220px;" oninput="loadRecursosDiscounts(1)" />
          <select id="recDiscountTargetFilter" class="pacha-input" style="max-width:220px;" onchange="loadRecursosDiscounts(1)">
            <option value="all_types">Todos los tipos de aplicación</option>
            <option value="all">Todo el catálogo</option>
            <option value="categories">Por categoría(s)</option>
            <option value="products">Producto(s) específico(s)</option>
          </select>
        </div>
      </article>

      <article class="card-ui-box ux-card">
        <div class="table-responsive-wrapper" style="overflow-x:auto;">
          <table class="table-styled-lux" style="min-width:860px;">
            <thead>
              <tr>
                <th>Campaña / Oferta</th>
                <th>Descuento</th>
                <th>Aplicación (Catálogo / Categoría / Productos)</th>
                <th>Vigencia</th>
                <th>Estado</th>
                <th style="text-align:right;">Acciones</th>
              </tr>
            </thead>
            <tbody id="recDiscountsTbody"></tbody>
          </table>
        </div>

        <div class="rec-pagination-bar" id="recDiscountsPaginationBar"></div>
      </article>
    </div>
  </section>

  <!-- ========================================================
       SUB-PANEL 6: VENTAS Y PEDIDOS DE RECURSOS PACHABOL
       ======================================================== -->
  <section id="recursos-panel-ventas" class="rec-cms-panel">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
      <div>
        <h3 style="margin:0; font-size:18px; font-weight:800; color:var(--ink);">🛍️ Ventas y Recursos Adquiridos</h3>
        <p style="margin:4px 0 0; font-size:13px; color:var(--ink-secondary);">Consulta cada pedido, los recursos comprados, estado en Libélula y reenvía comprobantes desde Notificaciones Pachabol</p>
      </div>
      <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="loadRecursosSales(1)">
        🔄 Actualizar Ventas
      </button>
    </div>

    <div class="rec-kpi-grid" style="margin-bottom:16px;">
      <article class="card-ui-box rec-kpi-card">
        <span>Total Órdenes</span>
        <strong id="recSalesStatTotal">0</strong>
      </article>
      <article class="card-ui-box rec-kpi-card">
        <span>Pagadas</span>
        <strong id="recSalesStatPaid" style="color:#168d08;">0</strong>
      </article>
      <article class="card-ui-box rec-kpi-card">
        <span>Pendientes</span>
        <strong id="recSalesStatPending" style="color:#d97706;">0</strong>
      </article>
      <article class="card-ui-box rec-kpi-card">
        <span>Ingresos Confirmados</span>
        <strong id="recSalesStatRevenue" style="color:#06454a;">Bs. 0.00</strong>
      </article>
    </div>

    <article class="card-ui-box ux-card" style="margin-bottom:14px; padding:14px 18px;">
      <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <input type="search" id="recSalesSearchInput" class="pacha-input" placeholder="🔍 Buscar orden, cliente, CI/NIT, correo o recurso comprado..." style="flex:1 1 260px;" oninput="loadRecursosSales(1)" />
        <select id="recSalesStatusFilter" class="pacha-input" style="max-width:190px;" onchange="loadRecursosSales(1)">
          <option value="all">Todos los estados</option>
          <option value="Pagado">Pagados</option>
          <option value="Pendiente">Pendientes</option>
        </select>
      </div>
    </article>

    <article class="card-ui-box ux-card">
      <div class="table-responsive-wrapper" style="overflow-x:auto;">
        <table class="table-styled-lux" style="min-width:980px;">
          <thead>
            <tr>
              <th>Orden / Fecha</th>
              <th>Cliente &amp; Facturación</th>
              <th>Recursos Comprados</th>
              <th>Monto (Bs.)</th>
              <th>Pago / Libélula</th>
              <th>Estado</th>
              <th style="text-align:right;">Acciones</th>
            </tr>
          </thead>
          <tbody id="recSalesTbody"></tbody>
        </table>
      </div>
      <div class="rec-pagination-bar" id="recSalesPaginationBar"></div>
    </article>
  </section>

  <!-- ========================================================
       SUB-PANEL 7: CLIENTES REGISTRADOS DE RECURSOS PACHABOL
       ======================================================== -->
  <section id="recursos-panel-clientes" class="rec-cms-panel">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
      <div>
        <h3 style="margin:0; font-size:18px; font-weight:800; color:var(--ink);">👥 Clientes de Recursos Pachabol</h3>
        <p style="margin:4px 0 0; font-size:13px; color:var(--ink-secondary);">Visualiza todos los datos ingresados por cada cliente, restablece contraseñas o elimina cuentas</p>
      </div>
      <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="loadRecursosClients(1)">
        🔄 Actualizar Clientes
      </button>
    </div>

    <div class="rec-mkt-stats-row" style="margin-bottom:16px;">
      <div class="rec-mkt-mini-stat">
        <small>Total Clientes Registrados</small>
        <strong id="recClientsStatTotal">0</strong>
      </div>
      <div class="rec-mkt-mini-stat">
        <small>Con Compras Confirmadas</small>
        <strong id="recClientsStatBuyers" style="color:#168d08;">0</strong>
      </div>
      <div class="rec-mkt-mini-stat">
        <small>Facturación Acumulada</small>
        <strong id="recClientsStatSpent" style="color:#06454a;">Bs. 0.00</strong>
      </div>
    </div>

    <article class="card-ui-box ux-card" style="margin-bottom:14px; padding:14px 18px;">
      <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <input type="search" id="recClientsSearchInput" class="pacha-input" placeholder="🔍 Buscar por nombre, usuario, correo, teléfono, razón social o CI/NIT..." style="flex:1 1 280px;" oninput="loadRecursosClients(1)" />
      </div>
    </article>

    <article class="card-ui-box ux-card">
      <div class="table-responsive-wrapper" style="overflow-x:auto;">
        <table class="table-styled-lux" style="min-width:980px;">
          <thead>
            <tr>
              <th>Cliente / Usuario</th>
              <th>Correo &amp; Teléfono</th>
              <th>Razón Social</th>
              <th>Documento (CI / NIT)</th>
              <th>Compras &amp; Recursos</th>
              <th style="text-align:right;">Acciones</th>
            </tr>
          </thead>
          <tbody id="recClientsTbody"></tbody>
        </table>
      </div>
      <div class="rec-pagination-bar" id="recClientsPaginationBar"></div>
    </article>
  </section>

  <!-- ========================================================
       SUB-PANEL 8: MODERACIÓN DE APORTES DE LA COMUNIDAD
       ======================================================== -->
  <section id="recursos-panel-comunidad" class="rec-cms-panel">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
      <div>
        <h3 style="margin:0; font-size:18px; font-weight:800; color:var(--ink);">🤝 Aportes de la Comunidad — Moderación</h3>
        <p style="margin:4px 0 0; font-size:13px; color:var(--ink-secondary);">Revisa los archivos subidos por los usuarios desde Mi Perfil, descárgalos para verificarlos y apruébalos o recházalos</p>
      </div>
      <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="loadRecursosCommunity(1)">
        🔄 Actualizar Lista
      </button>
    </div>

    <div class="rec-kpi-grid" style="margin-bottom:16px;">
      <article class="card-ui-box rec-kpi-card">
        <span>Total Recibidos</span>
        <strong id="recCommStatTotal">0</strong>
      </article>
      <article class="card-ui-box rec-kpi-card">
        <span>Pendientes de Revisión</span>
        <strong id="recCommStatPending" style="color:#d97706;">0</strong>
      </article>
      <article class="card-ui-box rec-kpi-card">
        <span>Aprobados y Publicados</span>
        <strong id="recCommStatApproved" style="color:#168d08;">0</strong>
      </article>
      <article class="card-ui-box rec-kpi-card">
        <span>Rechazados</span>
        <strong id="recCommStatRejected" style="color:#dc2626;">0</strong>
      </article>
    </div>

    <article class="card-ui-box ux-card" style="margin-bottom:14px; padding:14px 18px;">
      <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <input type="search" id="recCommunitySearchInput" class="pacha-input" placeholder="🔍 Buscar por título, autor, correo, área, formato o archivo..." style="flex:1 1 260px;" oninput="loadRecursosCommunity(1)" />
        <select id="recCommunityStatusFilter" class="pacha-input" style="max-width:210px;" onchange="loadRecursosCommunity(1)">
          <option value="all">Todos los estados</option>
          <option value="pendiente">Pendientes de aprobación</option>
          <option value="aprobado">Aprobados y publicados</option>
          <option value="rechazado">Rechazados</option>
        </select>
      </div>
    </article>

    <article class="card-ui-box ux-card">
      <div class="table-responsive-wrapper" style="overflow-x:auto;">
        <table class="table-styled-lux" style="min-width:980px;">
          <thead>
            <tr>
              <th style="width:46px; text-align:center;">#</th>
              <th>Aporte / Archivo</th>
              <th>Subido Por</th>
              <th>Área &amp; Formato</th>
              <th>Descargas</th>
              <th>Estado</th>
              <th style="text-align:right;">Acciones</th>
            </tr>
          </thead>
          <tbody id="recCommunityTbody"></tbody>
        </table>
      </div>
      <div class="rec-pagination-bar" id="recCommunityPaginationBar"></div>
    </article>
  </section>

</div>
