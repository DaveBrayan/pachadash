<div class="ux-dash-shell" data-dash-prefix="gen-platform">
  <!-- TOP COMPOSITE: LEFT 9 COLS (3 KPI PLATAFORMA + PULSO PLATAFORMA & DESPLIEGUE 180°) + RIGHT 3 COLS (ECOSISTEMA) -->
  <div class="ux-bento-top">
    <div class="ux-left-9">
      <!-- FILA 1: 3 TARJETAS KPI DE PLATAFORMA GENERAL CON FRANJA LATERAL Y SPARKLINE -->
      <div class="ux-kpi-trio">
        <!-- KPI 1: MÓDULOS OPERATIVOS -->
        <article class="ux-kpi-ribbon ux-kpi-tint pacha-anim-card pacha-delay-1"
                 role="button" tabindex="0"
                 onclick="sidebarClickSystem('pachalab')"
                 onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();sidebarClickSystem('pachalab');}">
          <div class="ux-ribbon-tab" style="background:linear-gradient(165deg, #042d31 0%, #0b5960 100%);">
            <span class="ux-ribbon-lbl">Módulos</span>
            <span class="ux-ribbon-ico" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
            </span>
          </div>
          <div class="ux-ribbon-body">
            <div class="ux-ribbon-head">
              <div class="ux-ribbon-figure">
                <strong id="genPlatKpiModules">1 / 4</strong>
                <small>Sistemas Activos</small>
              </div>
              <div class="ux-ribbon-delta" id="genPlatDeltaModules">
                <span>PachaLab</span>
                <small>3 en creación</small>
              </div>
            </div>
            <div class="ux-ribbon-spark">
              <canvas id="genPlatSparkModules"></canvas>
            </div>
          </div>
        </article>

        <!-- KPI 2: USUARIOS DE PLATAFORMA -->
        <article class="ux-kpi-ribbon pacha-anim-card pacha-delay-2"
                 role="button" tabindex="0"
                 onclick="window.location.href='{{ route('usuarios') }}'"
                 onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.location.href='{{ route('usuarios') }}';}">
          <div class="ux-ribbon-tab" style="background:linear-gradient(165deg, #0b747d 0%, #16b7c1 100%);">
            <span class="ux-ribbon-lbl">Accesos</span>
            <span class="ux-ribbon-ico" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
          </div>
          <div class="ux-ribbon-body">
            <div class="ux-ribbon-head">
              <div class="ux-ribbon-figure">
                <strong id="genPlatKpiUsers">0</strong>
                <small>Usuarios PachaDash</small>
              </div>
              <div class="ux-ribbon-delta" id="genPlatDeltaUsers">
                <span>0 activos</span>
                <small>0 con 2FA</small>
              </div>
            </div>
            <div class="ux-ribbon-spark">
              <canvas id="genPlatSparkUsers"></canvas>
            </div>
          </div>
        </article>

        <!-- KPI 3: REGISTROS MYSQL SINCRONIZADOS -->
        <article class="ux-kpi-ribbon pacha-anim-card pacha-delay-3"
                 role="button" tabindex="0"
                 onclick="sidebarClickSystem('pachalab')"
                 onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();sidebarClickSystem('pachalab');}">
          <div class="ux-ribbon-tab" style="background:linear-gradient(165deg, #17805c 0%, #229c71 100%);">
            <span class="ux-ribbon-lbl">MySQL</span>
            <span class="ux-ribbon-ico" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>
            </span>
          </div>
          <div class="ux-ribbon-body">
            <div class="ux-ribbon-head">
              <div class="ux-ribbon-figure">
                <strong id="genPlatKpiRecords">0</strong>
                <small>Registros en Base</small>
              </div>
              <div class="ux-ribbon-delta" id="genPlatDeltaRecords">
                <span>0 CMS</span>
                <small>sincronizados</small>
              </div>
            </div>
            <div class="ux-ribbon-spark">
              <canvas id="genPlatSparkRecords"></canvas>
            </div>
          </div>
        </article>
      </div>

      <!-- FILA 2: PULSO DE ACTIVIDAD GLOBAL + PROGRESO DE DESPLIEGUE 180° -->
      <div class="ux-mid-pair">
        <!-- WAVE + BARRAS: ACTIVIDAD GLOBAL DE PLATAFORMA -->
        <article class="card-ui-box ux-card pacha-anim-card pacha-delay-4">
          <div class="ux-card-head">
            <div>
              <h3>Actividad Global de Plataforma</h3>
              <div class="ux-inline-legend">
                <span><i style="background:#16b7c1;"></i> Eventos Totales (MySQL)</span>
                <span><i style="background:#06454a; border-radius:2px;"></i> Cambios CMS PachaLab</span>
              </div>
            </div>
            <div class="ux-head-right">
              <span class="ux-period-pill">Últimos 7 días</span>
              <button type="button" class="ux-refresh-btn"
                      onclick="loadGeneralDashboardStats(true)"
                      title="Actualizar métricas globales" aria-label="Actualizar métricas globales">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
              </button>
            </div>
          </div>
          <div class="ux-wave-box">
            <canvas id="genPlatChartPulse"></canvas>
          </div>
        </article>

        <!-- SEMI-CIRCLE GAUGE: DESPLIEGUE DEL ECOSISTEMA -->
        <article class="card-ui-box ux-card ux-gauge-card pacha-anim-card pacha-delay-5">
          <div class="ux-card-head" style="margin-bottom:4px;">
            <h3>Despliegue Global</h3>
            <span class="ux-badge-soft">Ecosistema</span>
          </div>
          <div class="ux-gauge-wrap">
            <canvas id="genPlatChartGauge"></canvas>
            <div class="ux-gauge-center">
              <strong id="genPlatGaugePct">25%</strong>
              <span id="genPlatGaugeDelta">1 de 4 operativos</span>
            </div>
          </div>
          <p class="ux-gauge-note">
            Actualmente <strong>PachaLab CMS</strong> está operativo en producción; los otros módulos figuran en creación.
          </p>
          <div class="ux-gauge-split">
            <div>
              <span>Operativos</span>
              <strong id="genPlatGaugeActive">1</strong>
            </div>
            <div>
              <span>En Creación</span>
              <strong id="genPlatGaugePending">3</strong>
            </div>
          </div>
        </article>
      </div>
    </div>

    <!-- COLUMNA DERECHA ALTA (SPAN 3): ESTADO DEL ECOSISTEMA PACHADASH -->
    <div class="ux-right-3">
      <article class="card-ui-box ux-card ux-tall-card pacha-anim-card pacha-delay-6">
        <div class="ux-card-head">
          <h3>Sistemas Pachabol</h3>
          <button type="button" class="ux-link-btn" onclick="sidebarClickSystem('pachalab')">Abrir PachaLab</button>
        </div>

        <div class="ux-donut-box">
          <canvas id="genPlatChartEcoDonut"></canvas>
          <div class="ux-donut-center">
            <small>Habilitados</small>
            <strong id="genPlatDonutCenter">1 / 4</strong>
          </div>
        </div>

        <div class="ux-cat-list">
          <div class="ux-cat-row" style="cursor:pointer;" role="button" tabindex="0" onclick="sidebarClickSystem('pachalab')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();sidebarClickSystem('pachalab');}">
            <span><i style="background:#06454a;"></i>PachaLab CMS</span>
            <strong style="color:#168d08;">Operativo</strong>
          </div>
          <div class="ux-cat-row" style="cursor:pointer;" role="button" tabindex="0" onclick="sidebarClickSystem('landing')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();sidebarClickSystem('landing');}">
            <span><i style="background:#cbd5e1;"></i>Landing Page</span>
            <strong style="color:var(--muted);">En creación</strong>
          </div>
          <div class="ux-cat-row" style="cursor:pointer;" role="button" tabindex="0" onclick="sidebarClickSystem('congress')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();sidebarClickSystem('congress');}">
            <span><i style="background:#cbd5e1;"></i>Pachacongress</span>
            <strong style="color:var(--muted);">En creación</strong>
          </div>
          <div class="ux-cat-row" style="cursor:pointer;" role="button" tabindex="0" onclick="sidebarClickSystem('recursos')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();sidebarClickSystem('recursos');}">
            <span><i style="background:#cbd5e1;"></i>Recursos &amp; Datos</span>
            <strong style="color:var(--muted);">En creación</strong>
          </div>
        </div>

        <div class="ux-eco-blank-box">
          <div class="ux-eco-blank-title">Configuración Activa</div>
          <div class="ux-eco-blank-row" role="button" tabindex="0" onclick="window.location.href='{{ route('ajustes') }}'" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.location.href='{{ route('ajustes') }}';}">
            <span><i style="background:#16b7c1;"></i>Servidor SMTP</span>
            <em id="genPlatSmtpBadge" style="color:#06454a;">Verificando...</em>
          </div>
        </div>
      </article>
    </div>
  </div>

  <!-- FILA INFERIOR DE 3 CARDS DISTINTOS (SEGURIDAD USUARIOS + RADAR INFRAESTRUCTURA + CONTENIDO CMS) -->
  <div class="ux-bottom-trio">
    <!-- 1. SEGURIDAD Y ROLES DE USUARIO (BARRAS HORIZONTALES) -->
    <article class="card-ui-box ux-card pacha-anim-card pacha-delay-7">
      <div class="ux-card-head" style="margin-bottom:8px;">
        <h3>Seguridad &amp; Cuentas</h3>
        <span class="ux-badge-soft">Usuarios</span>
      </div>
      <div class="ux-sub-metric-row">
        <div>
          <strong id="genPlatSecTotal">0</strong>
          <small>Cuentas registradas en MySQL</small>
        </div>
        <a href="{{ route('usuarios') }}" class="ux-delta-chip" style="text-decoration:none;">Gestionar</a>
      </div>
      <div class="ux-progress-bars-stack" id="genPlatSecurityBars"></div>
    </article>

    <!-- 2. RADAR 360° DE SALUD DE PLATAFORMA -->
    <article class="card-ui-box ux-card pacha-anim-card pacha-delay-8">
      <div class="ux-card-head" style="margin-bottom:6px;">
        <h3>Salud de Infraestructura 360°</h3>
        <span class="ux-period-pill" style="font-size:11px; padding:4px 10px;">Estado Real</span>
      </div>
      <div class="pacha-chart-box" style="height:210px; flex:1;">
        <canvas id="genPlatChartRadar"></canvas>
      </div>
    </article>

    <!-- 3. COMPOSICIÓN DE CONTENIDOS CMS EN MYSQL (STACKED STRIP) -->
    <article class="card-ui-box ux-card pacha-anim-card pacha-delay-9">
      <div class="ux-card-head" style="margin-bottom:12px;">
        <h3>Contenidos CMS (MySQL)</h3>
        <span class="ux-badge-soft">Por Página</span>
      </div>
      <div class="ux-stack-bar" id="genPlatCmsStrip"></div>
      <div class="ux-stack-list" id="genPlatCmsList"></div>
    </article>
  </div>

  <!-- TABLA DIRECTORIO DE SISTEMAS DEL ECOSISTEMA -->
  <article class="card-ui-box ux-card pacha-anim-card pacha-delay-10" style="margin-bottom:0;">
    <div class="ux-card-head" style="margin-bottom:12px;">
      <div>
        <h3>Estado de Módulos del Ecosistema Pachabol</h3>
        <span style="font-size:12px; color:var(--muted);">Solo los sistemas operativos muestran métricas en vivo; los módulos en construcción permanecen sin datos</span>
      </div>
      <button type="button" class="ux-link-btn" onclick="sidebarClickSystem('pachalab')">Ingresar a PachaLab CMS →</button>
    </div>
    <div class="table-responsive-wrapper" style="overflow-x:auto;">
      <table class="table-styled-lux">
        <thead>
          <tr>
            <th>Sistema</th>
            <th>Alcance / Función</th>
            <th>Datos en Vivo</th>
            <th>Estado</th>
            <th style="text-align:right;">Acceso</th>
          </tr>
        </thead>
        <tbody id="genPlatTbodyModules">
          <tr>
            <td colspan="5" style="text-align:center; padding:24px; color:var(--muted);">Cargando estado de módulos...</td>
          </tr>
        </tbody>
      </table>
    </div>
  </article>
</div>
