@php
  $pfx = $prefix ?? 'gen';
  $isGeneral = ($mode ?? 'general') === 'general';
@endphp

<div class="ux-dash-shell" data-dash-prefix="{{ $pfx }}">
  <!-- TOP COMPOSITE: LEFT 9 COLS (3 KPI SPARKLINE RIBBONS + WAVE CHART & 180° GAUGE) + RIGHT 3 COLS (TALL CATEGORIES) -->
  <div class="ux-bento-top">
    <div class="ux-left-9">
      <!-- FILA 1: 3 TARJETAS KPI CON FRANJA LATERAL DE COLOR Y SPARKLINE ONDULADO (ESTILO REFERENCIA 1 & 2) -->
      <div class="ux-kpi-trio">
        <!-- KPI 1 -->
        <article class="ux-kpi-ribbon ux-kpi-tint pacha-anim-card pacha-delay-1"
                 @if($isGeneral) role="button" tabindex="0" onclick="sidebarClickSystem('pachalab')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();sidebarClickSystem('pachalab');}" @else role="button" tabindex="0" onclick="switchPachalabTab('formularios')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();switchPachalabTab('formularios');}" @endif>
          <div class="ux-ribbon-tab" style="background:linear-gradient(165deg, #042d31 0%, #0b5960 100%);">
            <span class="ux-ribbon-lbl">Solicitudes</span>
            <span class="ux-ribbon-ico" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </span>
          </div>
          <div class="ux-ribbon-body">
            <div class="ux-ribbon-head">
              <div class="ux-ribbon-figure">
                <strong id="{{ $pfx }}KpiSolicitudes">0</strong>
                <small>Cotizaciones Web</small>
              </div>
              <div class="ux-ribbon-delta delta-pos" id="{{ $pfx }}DeltaSolicitudes">
                <span>En vivo</span>
                <small>PachaLab MySQL</small>
              </div>
            </div>
            <div class="ux-ribbon-spark">
              <canvas id="{{ $pfx }}SparkSolicitudes"></canvas>
            </div>
          </div>
        </article>

        <!-- KPI 2 -->
        <article class="ux-kpi-ribbon pacha-anim-card pacha-delay-2"
                 role="button" tabindex="0"
                 onclick="@if($isGeneral) sidebarClickSystem('pachalab') @else switchPachalabTab('formularios') @endif"
                 onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();@if($isGeneral) sidebarClickSystem('pachalab') @else switchPachalabTab('formularios') @endif;}">
          <div class="ux-ribbon-tab" style="background:linear-gradient(165deg, #0b747d 0%, #16b7c1 100%);">
            <span class="ux-ribbon-lbl">Cotizado</span>
            <span class="ux-ribbon-ico" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M14.8 9A2 2 0 0 0 13 8h-2a2 2 0 1 0 0 4h2a2 2 0 1 1 0 4h-2a2 2 0 0 1-1.8-1"/><path d="M12 6v2"/><path d="M12 16v2"/></svg>
            </span>
          </div>
          <div class="ux-ribbon-body">
            <div class="ux-ribbon-head">
              <div class="ux-ribbon-figure">
                <strong id="{{ $pfx }}KpiMonto">0 Bs</strong>
                <small>Volumen Referencial</small>
              </div>
              <div class="ux-ribbon-delta delta-pos" id="{{ $pfx }}DeltaMonto">
                <span>0.00 Bs</span>
                <small>promedio</small>
              </div>
            </div>
            <div class="ux-ribbon-spark">
              <canvas id="{{ $pfx }}SparkMonto"></canvas>
            </div>
          </div>
        </article>

        <!-- KPI 3 -->
        <article class="ux-kpi-ribbon pacha-anim-card pacha-delay-3"
                 role="button" tabindex="0"
                 onclick="@if($isGeneral) sidebarClickSystem('pachalab') @else switchPachalabTab('servicios') @endif"
                 onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();@if($isGeneral) sidebarClickSystem('pachalab') @else switchPachalabTab('servicios') @endif;}">
          <div class="ux-ribbon-tab" style="background:linear-gradient(165deg, #17805c 0%, #229c71 100%);">
            <span class="ux-ribbon-lbl">{{ $isGeneral ? 'Sistema' : 'Equipos' }}</span>
            <span class="ux-ribbon-ico" aria-hidden="true">
              @if($isGeneral)
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/><path d="M8.5 2h7"/><path d="M7 16h10"/></svg>
              @else
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="5" y="5" rx="2"/><path d="M9 9h6v6H9z"/></svg>
              @endif
            </span>
          </div>
          <div class="ux-ribbon-body">
            <div class="ux-ribbon-head">
              <div class="ux-ribbon-figure">
                <strong id="{{ $pfx }}KpiTercero">{{ $isGeneral ? '1 / 4' : '0' }}</strong>
                <small>{{ $isGeneral ? 'PachaLab Operativo' : 'Flota Instrumentos' }}</small>
              </div>
              <div class="ux-ribbon-delta delta-pos" id="{{ $pfx }}DeltaTercero">
                <span>{{ $isGeneral ? '1 Usuario' : 'Activos' }}</span>
                <small>{{ $isGeneral ? 'otros en blanco' : 'catálogo' }}</small>
              </div>
            </div>
            <div class="ux-ribbon-spark">
              <canvas id="{{ $pfx }}SparkTercero"></canvas>
            </div>
          </div>
        </article>
      </div>

      <!-- FILA 2: WAVE LINE CHART CON CALLOUT FLOTANTE + SEMI-CIRCLE 180° TARGET GAUGE -->
      <div class="ux-mid-pair">
        <!-- WAVE ANALYTICS CHART -->
        <article class="card-ui-box ux-card pacha-anim-card pacha-delay-4">
          <div class="ux-card-head">
            <div>
              <h3>Tendencia de Cotizaciones</h3>
              <div class="ux-inline-legend">
                <span><i style="background:#16b7c1;"></i> Monto (Bs.)</span>
                <span><i style="border:1.5px dashed #06454a; background:transparent;"></i> Solicitudes</span>
              </div>
            </div>
            <div class="ux-head-right">
              <span class="ux-period-pill" id="{{ $pfx }}WavePeriodPill">Últimos 7 días</span>
              <button type="button" class="ux-refresh-btn"
                      onclick="{{ $isGeneral ? 'loadGeneralDashboardStats(true)' : 'loadPachalabDashboardStats(true)' }}"
                      title="Actualizar datos reales" aria-label="Actualizar datos reales">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
              </button>
            </div>
          </div>
          <div class="ux-wave-box">
            <canvas id="{{ $pfx }}ChartWave"></canvas>
          </div>
        </article>

        <!-- SEMI-CIRCLE TARGET GAUGE (180° ARCH) -->
        <article class="card-ui-box ux-card ux-gauge-card pacha-anim-card pacha-delay-5">
          <div class="ux-card-head" style="margin-bottom:4px;">
            <h3>Despacho SMTP</h3>
            <span class="ux-badge-soft">PDF Auto</span>
          </div>
          <div class="ux-gauge-wrap">
            <canvas id="{{ $pfx }}ChartGauge"></canvas>
            <div class="ux-gauge-center">
              <strong id="{{ $pfx }}GaugePct">100%</strong>
              <span id="{{ $pfx }}GaugeDelta">0 de 0 enviadas</span>
            </div>
          </div>
          <p class="ux-gauge-note" id="{{ $pfx }}GaugeNote">
            Envío automático oficial desde <strong>notificaciones@pachabol.com</strong> con respaldo técnico activo.
          </p>
          <div class="ux-gauge-split">
            <div>
              <span id="{{ $pfx }}GaugeLeftLbl">Pendientes</span>
              <strong id="{{ $pfx }}GaugeLeftVal">0</strong>
            </div>
            <div>
              <span id="{{ $pfx }}GaugeRightLbl">Enviadas PDF</span>
              <strong id="{{ $pfx }}GaugeRightVal">0</strong>
            </div>
          </div>
        </article>
      </div>
    </div>

    <!-- COLUMNA DERECHA ALTA (SPAN 3): RING DONUT DIVISIONES + LISTADO -->
    <div class="ux-right-3">
      <article class="card-ui-box ux-card ux-tall-card pacha-anim-card pacha-delay-6">
        <div class="ux-card-head">
          <h3>Por División</h3>
          @if($isGeneral)
            <button type="button" class="ux-link-btn" onclick="sidebarClickSystem('pachalab')">Ir a PachaLab</button>
          @else
            <button type="button" class="ux-link-btn" onclick="switchPachalabTab('formularios')">Ver Bandeja</button>
          @endif
        </div>

        <div class="ux-donut-box">
          <canvas id="{{ $pfx }}ChartDonut"></canvas>
          <div class="ux-donut-center">
            <small>Total Cotizado</small>
            <strong id="{{ $pfx }}DonutTotal">0 Bs</strong>
          </div>
        </div>

        <div class="ux-cat-list" id="{{ $pfx }}DonutList"></div>

        @if($isGeneral)
          <div class="ux-eco-blank-box">
            <div class="ux-eco-blank-title">Otros Sistemas (En Creación)</div>
            <div class="ux-eco-blank-row" role="button" tabindex="0" onclick="sidebarClickSystem('landing')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();sidebarClickSystem('landing');}">
              <span><i style="background:#cbd5e1;"></i>Landing Page</span>
              <em>En creación</em>
            </div>
            <div class="ux-eco-blank-row" role="button" tabindex="0" onclick="sidebarClickSystem('congress')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();sidebarClickSystem('congress');}">
              <span><i style="background:#cbd5e1;"></i>Pachacongress</span>
              <em>En creación</em>
            </div>
            <div class="ux-eco-blank-row" role="button" tabindex="0" onclick="sidebarClickSystem('recursos')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();sidebarClickSystem('recursos');}">
              <span><i style="background:#05b66c;"></i>Recursos Pachabol CMS</span>
              <em style="color:#168d08; font-weight:700;">Operativo</em>
            </div>
          </div>
        @endif
      </article>
    </div>
  </div>

  <!-- FILA INFERIOR DE 3 CARDS ANALÍTICOS (BARRAS HORIZONTALES + STEPPED FUNNEL + SEGMENTED STACK) -->
  <div class="ux-bottom-trio">
    <!-- 1. COBERTURA POR CIUDAD / DEPARTAMENTO (HORIZ PILL BARS) -->
    <article class="card-ui-box ux-card pacha-anim-card pacha-delay-7">
      <div class="ux-card-head" style="margin-bottom:8px;">
        <h3>Departamentos</h3>
        <span class="ux-badge-soft">Cobertura</span>
      </div>
      <div class="ux-sub-metric-row">
        <div>
          <strong id="{{ $pfx }}BarsTotal">0</strong>
          <small id="{{ $pfx }}BarsSub">Regiones registradas</small>
        </div>
        <span class="ux-delta-chip" id="{{ $pfx }}BarsTag">Bolivia</span>
      </div>
      <div class="ux-progress-bars-stack" id="{{ $pfx }}ListBars"></div>
    </article>

    <!-- 2. EMBUDO DE COTIZACIONES (STEPPED COLUMNS ESTILO CONVERSION RATE) -->
    <article class="card-ui-box ux-card pacha-anim-card pacha-delay-8">
      <div class="ux-card-head" style="margin-bottom:10px;">
        <h3>Embudo de Cotizaciones</h3>
        <span class="ux-period-pill" style="font-size:11px; padding:4px 10px;">Estado Comercial</span>
      </div>
      <div class="ux-funnel-headers" id="{{ $pfx }}FunnelHeaders"></div>
      <div class="ux-funnel-chart-box">
        <canvas id="{{ $pfx }}ChartFunnel"></canvas>
      </div>
    </article>

    <!-- 3. TOP PARÁMETROS / EQUIPOS COTIZADOS (STACKED STRIP ESTILO TRAFFIC SOURCES) -->
    <article class="card-ui-box ux-card pacha-anim-card pacha-delay-9">
      <div class="ux-card-head" style="margin-bottom:12px;">
        <h3>Ítems Más Cotizados</h3>
        <span class="ux-badge-soft">Demanda</span>
      </div>
      <div class="ux-stack-bar" id="{{ $pfx }}StackStrip"></div>
      <div class="ux-stack-list" id="{{ $pfx }}StackList"></div>
    </article>
  </div>

  <!-- FILA TABLA REAL DE ÚLTIMAS COTIZACIONES PACHALAB -->
  <article class="card-ui-box ux-card pacha-anim-card pacha-delay-10" style="margin-bottom:0;">
    <div class="ux-card-head" style="margin-bottom:12px;">
      <div>
        <h3>{{ $isGeneral ? 'Solicitudes Recientes · PachaLab (Único Módulo Activo)' : 'Últimas Solicitudes de Cotización Web' }}</h3>
        <span style="font-size:12px; color:var(--muted);">Registros reales sincronizados desde MySQL · Haz clic en una fila para ver el detalle</span>
      </div>
      <button type="button" class="ux-link-btn" onclick="{{ $isGeneral ? "sidebarClickSystem('pachalab')" : "switchPachalabTab('formularios')" }}">
        {{ $isGeneral ? 'Entrar a PachaLab CMS →' : 'Ver Bandeja Completa →' }}
      </button>
    </div>
    <div class="table-responsive-wrapper" style="overflow-x:auto;">
      <table class="table-styled-lux">
        <thead>
          <tr>
            <th>Código</th>
            <th>Cliente / Empresa</th>
            <th>Servicio / División</th>
            <th>Monto Total</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody id="{{ $pfx }}TbodyCotiz">
          <tr>
            <td colspan="5" style="text-align:center; padding:24px; color:var(--muted);">Cargando cotizaciones reales...</td>
          </tr>
        </tbody>
      </table>
    </div>
    @if(!$isGeneral)
      <div id="resumenEquiposStatusList" class="ux-fleet-strip"></div>
    @endif
  </article>
</div>
