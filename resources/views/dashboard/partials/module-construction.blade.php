<section class="ux-construction-card pacha-anim-card pacha-delay-1" aria-label="{{ $title ?? 'Módulo en creación' }}">
  <div class="ux-construction-ico" aria-hidden="true">
    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
  </div>
  <span class="tag-badge tag-orange">En desarrollo</span>
  <h2>{{ $title ?? 'Página en Creación' }}</h2>
  <p>{{ $description ?? 'Este módulo se encuentra en etapa de construcción y aún no registra métricas operativas. Actualmente solo PachaLab CMS está activo.' }}</p>
  <div class="ux-construction-actions">
    <button type="button" class="btn-pacha-cms btn-pacha-primary" onclick="sidebarClickSystem('pachalab')">
      Entrar a PachaLab CMS
    </button>
    <button type="button" class="btn-pacha-cms btn-pacha-outline" onclick="sidebarClickSystem('general')">
      Volver al Dashboard General
    </button>
  </div>
</section>
