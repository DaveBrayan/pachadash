<!-- ========================================================
     MODALES DE RECURSOS PACHABOL CMS
     1. Modal Crear / Editar Categoría
     2. Modal Wizard por Steps (5 Pasos) para Crear / Editar Producto
     ======================================================== -->

<!-- 1. MODAL CATEGORÍA RECURSOS PACHABOL -->
<div id="modalRecursosCategoria" class="pacha-modal-backdrop" aria-hidden="true">
  <div class="pacha-modal-box" style="max-width:580px;">
    <div class="pacha-modal-header">
      <h3 id="modalRecCatTitle">🏷️ Nueva Categoría — Recursos Pachabol</h3>
      <button type="button" class="pacha-modal-close" onclick="closeModalRecursosCategoria()">✕</button>
    </div>
    <form id="formRecursosCategoria" onsubmit="saveRecursosCategory(event)">
      <input type="hidden" id="recCatId" value="" />
      <div class="pacha-modal-body">
        <div class="pacha-form-grid">
          <div class="pacha-form-field span-2">
            <label>Nombre Completo de la Categoría *</label>
            <input type="text" id="recCatName" class="pacha-input" placeholder="Ej. SYSO · Seguridad Ocupacional" required oninput="autoSlugRecCategory()" />
          </div>
          <div class="pacha-form-field">
            <label>Nombre Corto (Etiqueta Card) *</label>
            <input type="text" id="recCatShortName" class="pacha-input" placeholder="Ej. SYSO / SST" required />
          </div>
          <div class="pacha-form-field">
            <label>Slug URL</label>
            <input type="text" id="recCatSlug" class="pacha-input" placeholder="syso" />
          </div>
          <div class="pacha-form-field">
            <label>Icono (Lucide)</label>
            <select id="recCatIcon" class="pacha-input">
              <option value="hard-hat">hard-hat (Casco SYSO)</option>
              <option value="trees">trees (Medio Ambiente)</option>
              <option value="shield-check">shield-check (Inocuidad)</option>
              <option value="briefcase">briefcase (Gestión / Gerencial)</option>
              <option value="layers">layers (Múltiples Recursos)</option>
              <option value="book-open">book-open (Normativa)</option>
              <option value="file-spreadsheet">file-spreadsheet (Matrices Excel)</option>
            </select>
          </div>
          <div class="pacha-form-field">
            <label>Tema de Color</label>
            <select id="recCatTheme" class="pacha-input">
              <option value="syso">SYSO (Naranja / Azul)</option>
              <option value="medio-ambiente">Medio Ambiente (Esmeralda)</option>
              <option value="inocuidad-alimentaria">Inocuidad (Cian / Verde)</option>
              <option value="gestion-empresarial">Gestión (Índigo / Navy)</option>
            </select>
          </div>
          <div class="pacha-form-field">
            <label>Orden</label>
            <input type="number" id="recCatSortOrder" class="pacha-input" value="1" min="0" />
          </div>
          <div class="pacha-form-field" style="display:flex; align-items:flex-end;">
            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:700;">
              <input type="checkbox" id="recCatIsActive" checked />
              Categoría Activa en Tienda
            </label>
          </div>
          <div class="pacha-form-field span-2">
            <label>Descripción Corta</label>
            <textarea id="recCatDesc" class="pacha-textarea" rows="2" placeholder="Describe qué recursos agrupa esta categoría..."></textarea>
          </div>
        </div>
      </div>
      <div class="pacha-modal-footer">
        <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="closeModalRecursosCategoria()">Cancelar</button>
        <button type="submit" class="btn-pacha-cms btn-pacha-primary">💾 Guardar Categoría</button>
      </div>
    </form>
  </div>
</div>

<!-- 2. MODAL CREAR / EDITAR CUPÓN DE DESCUENTO (MARKETING) -->
<div id="modalRecursosCupon" class="pacha-modal-backdrop" aria-hidden="true">
  <div class="pacha-modal-box" style="max-width:740px;">
    <div class="pacha-modal-header">
      <h3 id="modalRecCouponTitle">🎟️ Nuevo Cupón de Descuento</h3>
      <button type="button" class="pacha-modal-close" onclick="closeModalRecursosCupon()">✕</button>
    </div>
    <form id="formRecursosCupon" onsubmit="saveRecursosCoupon(event)">
      <input type="hidden" id="recCouponId" value="" />
      <div class="pacha-modal-body" style="max-height:70vh; overflow-y:auto;">
        <div class="pacha-form-grid">
          <div class="pacha-form-field">
            <label>Código del Cupón *</label>
            <input type="text" id="recCouponCode" class="pacha-input" placeholder="Ej. PACHABOL20" style="text-transform:uppercase; font-weight:800;" required />
          </div>
          <div class="pacha-form-field">
            <label>Descripción / Campaña</label>
            <input type="text" id="recCouponLabel" class="pacha-input" placeholder="Ej. 20% descuento especial" />
          </div>
          <div class="pacha-form-field">
            <label>Tipo de Descuento</label>
            <select id="recCouponType" class="pacha-input">
              <option value="percent">Porcentaje (%)</option>
              <option value="fixed">Monto fijo (Bs.)</option>
            </select>
          </div>
          <div class="pacha-form-field">
            <label>Valor del Descuento *</label>
            <input type="number" step="0.01" min="0.01" id="recCouponValue" class="pacha-input" value="15" required />
          </div>
          <div class="pacha-form-field">
            <label>Compra Mínima (Bs.)</label>
            <input type="number" step="0.01" min="0" id="recCouponMinPurchase" class="pacha-input" value="0" />
          </div>
          <div class="pacha-form-field">
            <label>Límite Total de Usos <small>(vacío = ilimitado)</small></label>
            <input type="number" min="1" id="recCouponMaxUses" class="pacha-input" placeholder="Ej. 100" />
          </div>
          <div class="pacha-form-field">
            <label>Usos Registrados</label>
            <input type="number" min="0" id="recCouponUsedCount" class="pacha-input" value="0" />
          </div>
          <div class="pacha-form-field">
            <label>Límite por Usuario / Cliente</label>
            <input type="number" min="1" id="recCouponPerUserLimit" class="pacha-input" value="1" />
          </div>
          <div class="pacha-form-field">
            <label>Válido Desde</label>
            <input type="date" id="recCouponStartsAt" class="pacha-input" />
          </div>
          <div class="pacha-form-field">
            <label>Válido Hasta</label>
            <input type="date" id="recCouponExpiresAt" class="pacha-input" />
          </div>
          <div class="pacha-form-field">
            <label>Aplicar Alcance</label>
            <select id="recCouponScopeType" class="pacha-input" onchange="toggleRecCouponScopeFields()">
              <option value="all">Todo el catálogo</option>
              <option value="categories">Solo categorías seleccionadas</option>
              <option value="products">Solo productos específicos</option>
            </select>
          </div>
          <div class="pacha-form-field" style="display:flex; align-items:flex-end;">
            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:700;">
              <input type="checkbox" id="recCouponIsActive" checked />
              Cupón Activo
            </label>
          </div>

          <div class="pacha-form-field span-2" id="recCouponCategoriesBox" style="display:none;">
            <label>Selecciona Categorías Permitidas</label>
            <div class="rec-checkbox-pill-grid" id="recCouponCategoriesList"></div>
          </div>

          <div class="pacha-form-field span-2" id="recCouponProductsBox" style="display:none;">
            <label>Selecciona Uno o Varios Productos</label>
            <input type="search" class="pacha-input" placeholder="Filtrar productos..." style="margin-bottom:8px;" oninput="filterChecklistItems('recCouponProductsList', this.value)" />
            <div class="rec-checklist-scroll" id="recCouponProductsList"></div>
          </div>
        </div>
      </div>
      <div class="pacha-modal-footer">
        <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="closeModalRecursosCupon()">Cancelar</button>
        <button type="submit" class="btn-pacha-cms btn-pacha-primary">💾 Guardar Cupón</button>
      </div>
    </form>
  </div>
</div>

<!-- 4. MODAL CREAR / EDITAR DESCUENTO U OFERTA DE PRODUCTOS (MARKETING) -->
<div id="modalRecursosDescuento" class="pacha-modal-backdrop" aria-hidden="true">
  <div class="pacha-modal-box" style="max-width:740px;">
    <div class="pacha-modal-header">
      <h3 id="modalRecDiscountTitle">🏷️ Nueva Oferta / Descuento de Productos</h3>
      <button type="button" class="pacha-modal-close" onclick="closeModalRecursosDescuento()">✕</button>
    </div>
    <form id="formRecursosDescuento" onsubmit="saveRecursosDiscount(event)">
      <input type="hidden" id="recDiscountId" value="" />
      <div class="pacha-modal-body" style="max-height:70vh; overflow-y:auto;">
        <div class="pacha-form-grid">
          <div class="pacha-form-field span-2">
            <label>Nombre de la Campaña / Oferta *</label>
            <input type="text" id="recDiscountName" class="pacha-input" placeholder="Ej. Promoción Seguridad Industrial SYSO" required />
          </div>
          <div class="pacha-form-field">
            <label>Tipo de Descuento</label>
            <select id="recDiscountType" class="pacha-input" onchange="autoBadgeRecDiscount()">
              <option value="percent">Porcentaje (%)</option>
              <option value="fixed">Monto fijo (Bs.)</option>
            </select>
          </div>
          <div class="pacha-form-field">
            <label>Valor del Descuento *</label>
            <input type="number" step="0.01" min="0.01" id="recDiscountValue" class="pacha-input" value="25" required oninput="autoBadgeRecDiscount()" />
          </div>
          <div class="pacha-form-field">
            <label>Etiqueta Visual (Badge)</label>
            <input type="text" id="recDiscountBadge" class="pacha-input" value="-25% OFF" />
          </div>
          <div class="pacha-form-field">
            <label>Aplicar Descuento A:</label>
            <select id="recDiscountTargetType" class="pacha-input" onchange="toggleRecDiscountTargetFields()">
              <option value="all">Todo el catálogo</option>
              <option value="categories">Por categoría(s)</option>
              <option value="products">Producto(s) específico(s)</option>
            </select>
          </div>
          <div class="pacha-form-field">
            <label>Fecha Inicio</label>
            <input type="date" id="recDiscountStartsAt" class="pacha-input" />
          </div>
          <div class="pacha-form-field">
            <label>Fecha Fin</label>
            <input type="date" id="recDiscountEndsAt" class="pacha-input" />
          </div>

          <div class="pacha-form-field span-2" id="recDiscountCategoriesBox" style="display:none;">
            <label>Selecciona una o varias Categorías</label>
            <div class="rec-checkbox-pill-grid" id="recDiscountCategoriesList"></div>
          </div>

          <div class="pacha-form-field span-2" id="recDiscountProductsBox" style="display:none;">
            <label>Selecciona uno o varios Productos específicos</label>
            <input type="search" class="pacha-input" placeholder="Buscar producto..." style="margin-bottom:8px;" oninput="filterChecklistItems('recDiscountProductsList', this.value)" />
            <div class="rec-checklist-scroll" id="recDiscountProductsList"></div>
          </div>

          <div class="pacha-form-field span-2" style="display:flex; gap:18px; flex-wrap:wrap; padding-top:4px;">
            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:700;">
              <input type="checkbox" id="recDiscountIsActive" checked />
              Campaña Activa
            </label>
            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:700; color:#168d08;">
              <input type="checkbox" id="recDiscountApplyNow" checked />
              ⚡ Aplicar precios al catálogo inmediatamente al guardar
            </label>
          </div>
        </div>
      </div>
      <div class="pacha-modal-footer">
        <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="closeModalRecursosDescuento()">Cancelar</button>
        <button type="submit" class="btn-pacha-cms btn-pacha-primary">💾 Guardar Descuento</button>
      </div>
    </form>
  </div>
</div>
