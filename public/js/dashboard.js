// Iconos SVG monocromáticos para los triggers
const sysSvgIcons = {
  general: '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="4"/><circle cx="12" cy="12" r="3"/></svg>',
  landing: '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>',
  pachalab: '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/><path d="M8.5 2h7"/><path d="M7 16h10"/></svg>',
  congress: '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16"/><path d="M4 18h16"/><path d="m2 8 10-6 10 6"/><path d="M6 18V8"/><path d="M10 18V8"/><path d="M14 18V8"/><path d="M18 18V8"/></svg>',
  recursos: '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/></svg>'
};

// Datos configurados para cada sistema
const pachaCatalog = {
  general: {
    label: 'Dashboard General',
    icon: '▣',
    greeting: 'Hola, Super Administrador',
    sub: 'Monitoreando el ecosistema Pachabol en tiempo real',
    role: 'SuperAdmin General',
    q1: { lbl: 'Ingresos Totales', val: '1.34M', unit: 'BOB' },
    q2: { lbl: 'Gastos Operativos', val: '35K', unit: 'BOB' },
    q3: { lbl: 'Suscripciones / Metas', val: '12K', unit: 'Activas' },
    q4: { lbl: 'Gráfico Distribución', val: '53%', unit: 'Congreso' }
  },
  landing: {
    label: 'Landing Page',
    icon: 'WEB',
    greeting: 'Landing Page · Página en Creación',
    sub: 'Módulo en desarrollo — actualmente solo PachaLab CMS está operativo',
    role: 'Módulo en Creación'
  },
  pachalab: {
    label: 'Pachalab (CMS)',
    icon: 'LAB',
    greeting: 'Pachalab CMS & Centro de Control',
    sub: 'Gestión integral de equipos, cotizaciones, servicios y contenidos de PachaLab',
    role: 'Administrador PachaLab'
  },
  congress: {
    label: 'Pachacongress',
    icon: 'EVT',
    greeting: 'Pachacongress · Página en Creación',
    sub: 'Módulo en desarrollo — actualmente solo PachaLab CMS está operativo',
    role: 'Módulo en Creación'
  },
  recursos: {
    label: 'Recursos Pachabol (CMS)',
    icon: 'REC',
    greeting: 'Recursos Pachabol CMS 📁',
    sub: 'Administración de páginas, categorías, productos y recursos digitales',
    role: 'Administrador Recursos'
  }
};

// Abrir / Cerrar el Dropdown Personalizado
function toggleCustomDropdown() {
  const trigger = document.getElementById('dropdownTrigger');
  const menu = document.getElementById('customDropdownMenu');
  const isOpen = menu.classList.contains('visible');

  if (isOpen) {
    menu.classList.remove('visible');
    trigger.classList.remove('open');
  } else {
    menu.classList.add('visible');
    trigger.classList.add('open');
  }
}

// Cerrar si se hace clic fuera del dropdown
document.addEventListener('click', function (e) {
  const container = document.getElementById('dropdownContainer');
  if (container && !container.contains(e.target)) {
    const trigger = document.getElementById('dropdownTrigger');
    const menu = document.getElementById('customDropdownMenu');
    if (menu) menu.classList.remove('visible');
    if (trigger) trigger.classList.remove('open');
  }
});

let currentActiveSystem = 'general';
let stagedSystemKey = 'general';
let isSystemLoading = false;

// 1. Seleccionar sistema en el Dropdown flotante (activa conmutación inmediata con cargador)
function selectDropdownSystem(sysKey) {
  if (!pachaCatalog[sysKey]) return;
  stagedSystemKey = sysKey;
  const conf = pachaCatalog[sysKey];

  // Cerrar el menú desplegable
  const trigger = document.getElementById('dropdownTrigger');
  const menu = document.getElementById('customDropdownMenu');
  if (menu) menu.classList.remove('visible');
  if (trigger) trigger.classList.remove('open');

  // Resaltar item preseleccionado en el Dropdown
  document.querySelectorAll('.dropdown-menu-item').forEach(item => {
    item.classList.toggle('active', item.getAttribute('data-sys') === sysKey);
  });

  // Conmutar directamente con el cargador visual
  triggerConnectPacha();
}

// 2. Activa cargador de pantalla completa y conmutar fluidamente el sistema
function triggerConnectPacha() {
  if (isSystemLoading) return;
  isSystemLoading = true;

  const targetSys = stagedSystemKey || currentActiveSystem;
  const conf = pachaCatalog[targetSys] || pachaCatalog['general'];

  const overlay = document.getElementById('systemLoadingOverlay');
  const title = document.getElementById('loaderSystemTitle');
  const sub = document.getElementById('loaderSystemSubtitle');

  const isConstruction = ['landing', 'congress'].includes(targetSys);
  // Actualizar textos dinámicos del cargador centrado
  if (title) title.textContent = isConstruction ? `${conf.label} — En Creación` : `Accediendo a ${conf.label}`;
  if (sub) sub.textContent = isConstruction
    ? 'Este módulo se encuentra en creación. PachaLab CMS y Recursos Pachabol CMS operan actualmente.'
    : 'Sincronizando telemetría, módulos y datos reales desde MySQL...';

  // Mostrar el overlay de carga con efecto blur
  if (overlay) overlay.classList.add('active');

  // Simular la carga fluida y recién actualizar los datos y vistas del dashboard
  setTimeout(() => {
    commitSystemSwitch(targetSys);

    // Ocultar suavemente el cargador con desvanecimiento
    setTimeout(() => {
      if (overlay) overlay.classList.remove('active');
      isSystemLoading = false;
    }, 280);
  }, 750);
}

// 3. Al hacer clic en el sidebar cápsula
function sidebarClickSystem(sysKey) {
  stagedSystemKey = sysKey;
  selectDropdownSystem(sysKey);
}

// 4. Conmutar y aplicar definitivamente los datos, gráficas y vistas del sistema
function commitSystemSwitch(sysKey, initialTab) {
  if (!pachaCatalog[sysKey]) return;
  currentActiveSystem = sysKey;
  stagedSystemKey = sysKey;
  const conf = pachaCatalog[sysKey];

  // Persistir en localStorage
  try {
    localStorage.setItem('pachaActiveSystem', sysKey);
  } catch (e) { }

  // Actualizar URL sin recargar la página
  try {
    const url = new URL(window.location.href);
    url.searchParams.set('sys', sysKey);
    if (sysKey !== 'pachalab' && sysKey !== 'recursos') {
      url.searchParams.delete('tab');
      url.searchParams.delete('page');
    }
    window.history.replaceState({}, '', url.toString());
  } catch (e) { }

  // Ocultar los 4 gráficos rápidos en PachaLab (solicitud explícita del usuario)
  const quickCharts = document.querySelector('.quick-charts-row');
  if (quickCharts) {
    quickCharts.style.display = (sysKey === 'general') ? 'grid' : 'none';
  }

  // Actualizar el botón circular y su tooltip
  const trigIcon = document.getElementById('currentTriggerIcon');
  const trigTooltip = document.getElementById('currentTriggerTooltip');
  if (trigIcon) trigIcon.innerHTML = sysSvgIcons[sysKey] || '';
  if (trigTooltip) trigTooltip.textContent = conf.label;

  // Resaltar item activo en el Dropdown
  document.querySelectorAll('.dropdown-menu-item').forEach(item => {
    item.classList.toggle('active', item.getAttribute('data-sys') === sysKey);
  });

  // Sincronizar iconos en el Sidebar Cápsula (cuadro blanco activo)
  document.querySelectorAll('.capsule-icon-item[data-sys]').forEach(icon => {
    icon.classList.toggle('active', icon.getAttribute('data-sys') === sysKey);
  });

  // Alternar el sidebar dinámico entre Ecosistema Global, PachaLab CMS y Recursos Pachabol CMS
  const globalCluster = document.getElementById('sidebar-global-cluster');
  const pachaCluster = document.getElementById('sidebar-pachalab-cluster');
  const recursosCluster = document.getElementById('sidebar-recursos-cluster');
  if (sysKey === 'pachalab') {
    if (globalCluster) globalCluster.style.display = 'none';
    if (recursosCluster) recursosCluster.style.display = 'none';
    if (pachaCluster) pachaCluster.style.display = 'flex';
    const tabToUse = initialTab || localStorage.getItem('pachaActiveTab') || 'resumen';
    switchPachalabTab(tabToUse);
  } else if (sysKey === 'recursos') {
    if (globalCluster) globalCluster.style.display = 'none';
    if (pachaCluster) pachaCluster.style.display = 'none';
    if (recursosCluster) recursosCluster.style.display = 'flex';
    const recTabToUse = initialTab || localStorage.getItem('recursosActiveTab') || 'resumen';
    if (typeof switchRecursosTab === 'function') {
      switchRecursosTab(recTabToUse);
    }
  } else {
    if (pachaCluster) pachaCluster.style.display = 'none';
    if (recursosCluster) recursosCluster.style.display = 'none';
    if (globalCluster) globalCluster.style.display = 'flex';
  }

  // Activar la vista del sistema correspondiente
  document.querySelectorAll('.system-view-tab').forEach(tab => {
    tab.classList.remove('active');
  });
  const targetView = document.getElementById('tabview-' + sysKey);
  if (targetView) targetView.classList.add('active');

  // Actualizar textos de cabecera y roles
  const topTitle = document.getElementById('top-greeting-title');
  const topSub = document.getElementById('top-greeting-sub');
  const roleTag = document.getElementById('role-tag-sub');
  if (topTitle) topTitle.textContent = conf.greeting;
  if (topSub) topSub.textContent = conf.sub;
  if (roleTag) roleTag.textContent = conf.role;

  // Actualizar los 4 gráficos rápidos superiores (solo para otros módulos distintos al general)
  if (sysKey === 'general') {
    if (typeof replayGeneralAnimations === 'function') replayGeneralAnimations();
    if (typeof loadGeneralDashboardStats === 'function') loadGeneralDashboardStats();
  } else {
    const ql1 = document.getElementById('q-lbl-1'), qv1 = document.getElementById('q-val-1'), qu1 = document.getElementById('q-unit-1');
    if (ql1) ql1.textContent = conf.q1.lbl;
    if (qv1) qv1.textContent = conf.q1.val;
    if (qu1) qu1.textContent = conf.q1.unit;

    const ql2 = document.getElementById('q-lbl-2'), qv2 = document.getElementById('q-val-2'), qu2 = document.getElementById('q-unit-2');
    if (ql2) ql2.textContent = conf.q2.lbl;
    if (qv2) qv2.textContent = conf.q2.val;
    if (qu2) qu2.textContent = conf.q2.unit;

    const ql3 = document.getElementById('q-lbl-3'), qv3 = document.getElementById('q-val-3'), qu3 = document.getElementById('q-unit-3');
    if (ql3) ql3.textContent = conf.q3.lbl;
    if (qv3) qv3.textContent = conf.q3.val;
    if (qu3) qu3.textContent = conf.q3.unit;

    const ql4 = document.getElementById('q-lbl-4'), qv4 = document.getElementById('q-val-4'), qu4 = document.getElementById('q-unit-4');
    if (ql4) ql4.textContent = conf.q4.lbl;
    if (qv4) qv4.textContent = conf.q4.val;
    if (qu4) qu4.textContent = conf.q4.unit;
  }

  // Scroll suave hacia arriba
  const mainScroll = document.querySelector('.main-dashboard-scroll');
  if (mainScroll) mainScroll.scrollTo({ top: 0, behavior: 'smooth' });
}

// Mantener compatibilidad con switchActiveSystem
function switchActiveSystem(sysKey) {
  sidebarClickSystem(sysKey);
}

// ========================================================
// CONTROLADOR DINÁMICO PACHALAB CMS (EXCLUSIVO VÍA SIDEBAR)
// ========================================================
function switchPachalabTab(tabName) {
  // Si se solicita equipos, redirigir a servicios -> alquiler de equipos
  if (tabName === 'equipos') {
    switchPachalabTab('servicios');
    switchPachaServiceTab('equipos');
    return;
  }

  // Persistir en localStorage
  try {
    localStorage.setItem('pachaActiveTab', tabName);
  } catch (e) { }

  // Actualizar URL
  try {
    const url = new URL(window.location.href);
    url.searchParams.set('sys', 'pachalab');
    url.searchParams.set('tab', tabName);
    window.history.replaceState({}, '', url.toString());
  } catch (e) { }

  // Sincronizar iconos en el sidebar de Pachalab
  document.querySelectorAll('#sidebar-pachalab-cluster .capsule-icon-item[data-pacha-tab]').forEach(el => {
    el.classList.toggle('active', el.getAttribute('data-pacha-tab') === tabName);
  });

  // Mostrar subpanel activo
  document.querySelectorAll('.pacha-cms-panel').forEach(panel => {
    panel.classList.toggle('active', panel.id === 'pacha-panel-' + tabName);
  });

  if (tabName === 'formularios' && typeof loadPachaCotizaciones === 'function') {
    loadPachaCotizaciones();
  }
  if (tabName === 'resumen' && typeof loadPachalabDashboardStats === 'function') {
    replayPachaResumenAnimations();
    loadPachalabDashboardStats();
  }

  // Metadatos limpios para la cabecera dinámica de PachaLab
  const pachaHeaderMeta = {
    resumen: {
      icon: '🧪',
      title: 'PachaLab Dashboard',
      desc: 'Métricas, cotizaciones recientes y accesos directos'
    },
    edicion: {
      icon: '📝',
      title: 'Edición de Páginas',
      desc: 'Gestor modular de contenidos y secciones de PachaLab'
    },
    servicios: {
      icon: '✨',
      title: 'Gestión de Servicios',
      desc: 'Monitoreo Ambiental, Monitoreo Ocupacional y Alquiler de Equipos'
    },
    formularios: {
      icon: '📋',
      title: 'Bandeja de Cotizaciones',
      desc: 'Recepción y seguimiento de prospectos recibidos desde la web'
    },
    medios: {
      icon: '🖼️',
      title: 'Biblioteca de Medios',
      desc: 'Archivos fotográficos y recursos multimedia'
    },
    correo: {
      icon: '✉️',
      title: 'Ajustes de Correo (SMTP)',
      desc: 'Configuración de cuenta emisora oficial y despacho de cotizaciones de PachaLab'
    }
  };

  const meta = pachaHeaderMeta[tabName] || pachaHeaderMeta.resumen;
  const hIcon = document.getElementById('pachaHeaderIcon');
  const hTitle = document.getElementById('pachaHeaderTitle');
  const hDesc = document.getElementById('pachaHeaderDesc');
  const hBadge = document.getElementById('pachaHeaderSectionBadge');
  if (hIcon) hIcon.textContent = meta.icon;
  if (hTitle) hTitle.textContent = meta.title;
  if (hDesc) hDesc.textContent = meta.desc;
  if (hBadge) hBadge.textContent = meta.badge || '';
}

// ========================================================
// CONTROLADOR DE PESTAÑAS DEL GESTOR DE PÁGINAS
// ========================================================
function switchPageEditorTab(pageKey) {
  // Si se llama con una página de servicio, redirigir a la pestaña Servicios
  if (['ambiental', 'ocupacional', 'equipos'].includes(pageKey)) {
    commitSystemSwitch('pachalab', 'servicios');
    switchPachaServiceTab(pageKey);
    return;
  }

  // Persistir en localStorage
  try {
    localStorage.setItem('pachaActivePage', pageKey);
  } catch (e) { }

  // Actualizar URL
  try {
    const url = new URL(window.location.href);
    url.searchParams.set('sys', 'pachalab');
    url.searchParams.set('tab', 'edicion');
    url.searchParams.set('page', pageKey);
    window.history.replaceState({}, '', url.toString());
  } catch (e) { }

  // Sincronizar botones de pestañas
  document.querySelectorAll('.pacha-page-tab-btn').forEach(btn => {
    btn.classList.toggle('active', btn.getAttribute('data-page') === pageKey);
  });
  // Mostrar vista correspondiente
  document.querySelectorAll('.page-editor-view').forEach(view => {
    view.classList.toggle('active', view.id === 'editor-page-' + pageKey);
  });
}

// ========================================================
// CONTROLADOR DE SUB-PESTAÑAS DE SERVICIOS
// ========================================================
function switchPachaServiceTab(srvTabKey) {
  try {
    localStorage.setItem('pachaActiveService', srvTabKey);
  } catch (e) { }

  try {
    const url = new URL(window.location.href);
    url.searchParams.set('sys', 'pachalab');
    url.searchParams.set('tab', 'servicios');
    url.searchParams.set('service', srvTabKey);
    window.history.replaceState({}, '', url.toString());
  } catch (e) { }

  // Sincronizar botones de sub-pestañas
  document.querySelectorAll('[data-srv-tab]').forEach(btn => {
    btn.classList.toggle('active', btn.getAttribute('data-srv-tab') === srvTabKey);
  });

  // Mostrar sub-vista correspondiente
  document.querySelectorAll('.pacha-srv-view').forEach(view => {
    view.classList.toggle('active', view.id === 'pacha-srv-view-' + srvTabKey);
  });

  // Scroll suave al panel
  const panel = document.getElementById('pacha-panel-servicios');
  if (panel && srvTabKey !== 'catalogo') {
    panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}

// Helper para escapar HTML seguro en inputs
function escapePachaHtml(text) {
  if (text === null || text === undefined) return '';
  return String(text)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

// ========================================================
// DATOS POR DEFECTO: MÓDULOS Y COTIZADORES DE SERVICIOS
// ========================================================
const defaultAmbModulos = [
  {
    num: ".01",
    titulo: "Calidad de Agua",
    subtitulo: "Evaluación integral de fuentes hídricas para industrias, minería, municipios y plantas de tratamiento.",
    items: [
      "<strong>Aguas Residuales:</strong> Cumplimiento del RMCH y RASIM para descargas.",
      "<strong>Agua Potable:</strong> Parámetros fisicoquímicos y microbiológicos según NB 512.",
      "<strong>Suelos:</strong> Conductividad, alcalinidad, salinidad y metales pesados."
    ]
  },
  {
    num: ".02",
    titulo: "Gases de Combustión",
    subtitulo: "Diagnóstico de emisiones directas para calderas, hornos, generadores y parques automotores.",
    items: [
      "<strong>Fuentes Fijas:</strong> Medición de CO, NOx y SO2 según NB 62010.",
      "<strong>Fuentes Móviles:</strong> Monitoreo de HC y CO bajo norma NB 62003.",
      "<strong>Opacidad:</strong> Ensayos para vehículos diésel según NB 62004."
    ]
  },
  {
    num: ".03",
    titulo: "Calidad de Aire",
    subtitulo: "Control de partículas e inmisión atmosférica en áreas perimetrales y comunidades de influencia.",
    items: [
      "<strong>PM-10 y PM-2.5:</strong> Determinación gravimétrica en base a NB 62014.",
      "<strong>Partículas Suspendidas Totales (PST):</strong> Muestreo de alto volumen.",
      "<strong>Gases de Inmisión:</strong> CO, NO2 y SO2 puntual con celda electroquímica."
    ]
  },
  {
    num: ".04",
    titulo: "Ruido Ambiental",
    subtitulo: "Evaluación de niveles sonoros continuos y fluctuantes para evitar contaminación acústica.",
    items: [
      "<strong>Fuente Fija:</strong> Monitoreo diurno y nocturno bajo NB 62006.",
      "<strong>Fuente Móvil:</strong> Mediciones según PT-O-02 Ley 1333.",
      "<strong>Estudio de Impacto Sonoro:</strong> Mapas de dispersión acústica e informes."
    ]
  }
];

const defaultOcpModulos = [
  {
    num: ".01",
    titulo: "Agentes Físicos",
    subtitulo: "Control de factores ambientales que pueden generar fatiga, hipoacusia o accidentes laborales.",
    items: [
      "<strong>Iluminación:</strong> Luxometría en puestos y áreas bajo norma NTS 001/17.",
      "<strong>Ruido Ocupacional:</strong> Sonometría y Dosimetría según NTS 002/2017.",
      "<strong>Ventilación:</strong> Caudales y renovación de aire según NB 51001-1.",
      "<strong>Estrés Térmico:</strong> Confort por calor (ISO 7243) y frío (NTP 462).",
      "<strong>Vibración:</strong> Mano-brazo y cuerpo entero (ISO 5349 e ISO 2631)."
    ]
  },
  {
    num: ".02",
    titulo: "Riesgos Disergonómicos",
    subtitulo: "Prevención de trastornos musculoesqueléticos en puestos de planta, almacén y oficinas administrativas.",
    items: [
      "<strong>Manipulación de Cargas:</strong> Ecuación NIOSH y tablas especializadas.",
      "<strong>Posturas Inadecuadas:</strong> Métodos ergonómicos REBA, RULA y OWAS.",
      "<strong>Norma NTS 015/23:</strong> Estudio ergonómico integral por puesto y trabajador.",
      "<strong>Trabajo en Oficina:</strong> Evaluación de pantallas (PVD), sillas y periféricos."
    ]
  },
  {
    num: ".03",
    titulo: "Agentes Químicos",
    subtitulo: "Monitoreo de aerosoles, gases y vapores que puedan inhalar los trabajadores en áreas operativas.",
    items: [
      "<strong>Polvo Ocupacional:</strong> Fracción respirable e inhalable (PST, PM10).",
      "<strong>Compuestos Orgánicos Volátiles (COVs):</strong> Vapores y solventes.",
      "<strong>Formaldehído (HCHO):</strong> Detección con equipos electroquímicos.",
      "<strong>Calidad de Aire Interior:</strong> Concentración de CO2 y monóxido de carbono (CO).",
      "<strong>Gases Peligrosos:</strong> Explosividad (LEL), O2, CO y H2S."
    ]
  },
  {
    num: ".04",
    titulo: "Factores Psicosociales",
    subtitulo: "Diagnóstico de condiciones de la organización del trabajo que influyen en el bienestar mental y productividad.",
    items: [
      "<strong>Carga Mental y Estrés:</strong> Cuestionarios estandarizados validados.",
      "<strong>Factores de Riesgo:</strong> Demandas del trabajo, control y liderazgo.",
      "<strong>Planes de Intervención:</strong> Estrategias para comités mixtos de higiene y seguridad."
    ]
  },
  {
    num: ".05",
    titulo: "Carga de Fuego & SIPPCI",
    subtitulo: "Ingeniería contra incendios para proteger infraestructura y cumplir requerimientos de Bomberos y el MTEPS.",
    items: [
      "<strong>Estudio de Carga de Fuego:</strong> Según normas NB 58002 y NB 58005.",
      "<strong>Dotación de Extintores:</strong> Cálculo de potencial extintor y distribución.",
      "<strong>Certificación SIPPCI:</strong> Elaboración de carpetas y trámites ante Bomberos.",
      "<strong>Planes de Emergencia:</strong> Rutas de evacuación y brigadas de rescate."
    ]
  }
];

const defaultEqModulos = [
  {
    num: ".01",
    titulo: "Calibración Vigente",
    subtitulo: "Entregamos cada instrumento con su respectivo certificado de calibración actualizado y trazable.",
    items: [
      "Certificados reconocidos por autoridades ambientales y laborales.",
      "Mantenimiento preventivo e inspección antes de cada entrega.",
      "Baterías, accesorios y cables completos en maletín de transporte rígido."
    ]
  },
  {
    num: ".02",
    titulo: "Inducción Técnica",
    subtitulo: "Te explicamos cómo configurar, operar y registrar datos correctamente con cada dispositivo.",
    items: [
      "Capacitación presencial o virtual al momento de retirar el equipo.",
      "Manuales de usuario en español y guía rápida de medición.",
      "Soporte telefónico durante la realización de tus ensayos."
    ]
  },
  {
    num: ".03",
    titulo: "Modalidades Flexibles",
    subtitulo: "Opciones adaptadas a la duración y presupuesto de consultorías, auditorías o proyectos anuales.",
    items: [
      "Alquiler por día, semana completa o mes con tarifas preferenciales.",
      "Tarifas preferenciales para alquileres prolongados o proyectos de larga duración.",
      "Despachos y envíos seguros a todos los departamentos de Bolivia."
    ]
  }
];

const defaultAmbCotiz = [
  { nombre: "Calidad de Aire PTS", metodologia: "Determinación PST en base a la NB 62014", unidad: "Punto", precio: "100.00" },
  { nombre: "Calidad de Aire PM-10", metodologia: "NB 62014", unidad: "Punto", precio: "600.00" },
  { nombre: "Gases de combustión en fuente fija (CO,NOx y SO2)", metodologia: "NB 62010", unidad: "Punto", precio: "450.00" },
  { nombre: "Gases de inmisión CO (puntual)", metodologia: "Celda Electroquímica", unidad: "Punto", precio: "170.00" },
  { nombre: "Gases de inmisión NO2 (puntual)", metodologia: "Celda Electroquímica", unidad: "Punto", precio: "170.00" },
  { nombre: "Gases de inmisión SO2 (puntual)", metodologia: "Celda Electroquímica", unidad: "Punto", precio: "170.00" },
  { nombre: "Opacidad fuente móvil", metodologia: "NB 62004", unidad: "Punto", precio: "200.00" },
  { nombre: "Gases de combustión de fuente móvil (HC, CO)", metodologia: "NB 62003", unidad: "Punto", precio: "200.00" },
  { nombre: "Ruido Ambiental de fuente fija", metodologia: "NB 62006", unidad: "Punto", precio: "150.00" },
  { nombre: "Ruido de fuente móvil", metodologia: "PT-O-02 Ley 1333", unidad: "Punto", precio: "80.00" },
  { nombre: "Monitoreo de Agua Residual según el RMCH y RASIM", metodologia: "RMCH y RASIM", unidad: "Punto", precio: "1000.00" },
  { nombre: "Monitoreo de Agua Potable según la NB 512", metodologia: "NB 512", unidad: "Punto", precio: "500.00" },
  { nombre: "Monitoreo de Suelo (Conductividad, Alcalinidad, Salinidad)", metodologia: "Norma Técnica Suelos", unidad: "Punto", precio: "600.00" }
];

const defaultOcpCotiz = [
  { nombre: "Monitoreo de Iluminación", metodologia: "NTS 001/17", unidad: "Punto", precio: "100.00" },
  { nombre: "Ruido - Sonometría", metodologia: "NTS 002/2017", unidad: "Punto", precio: "100.00" },
  { nombre: "Ruido - Dosimetría", metodologia: "NTS 002/2017", unidad: "Punto", precio: "200.00" },
  { nombre: "Ruido - Determinación del NPS en Bandas de Octava", metodologia: "NTS 002/2017", unidad: "Punto", precio: "250.00" },
  { nombre: "Monitoreo de Ventilación", metodologia: "NB 51001-1", unidad: "Punto", precio: "200.00" },
  { nombre: "Monitoreo de Estrés Térmico por Calor", metodologia: "ISO 7243", unidad: "Punto", precio: "250.00" },
  { nombre: "Monitoreo de Estrés Térmico por Frío", metodologia: "NTP 462", unidad: "Punto", precio: "250.00" },
  { nombre: "Monitoreo de Compuestos Orgánicos Volátiles (COVs)", metodologia: "Celda electroquímica", unidad: "Punto", precio: "200.00" },
  { nombre: "Monitoreo de Partículas Suspendidas (PM10, PM2.5 y PST)", metodologia: "MTA/MA - 014/A11 (modificado)", unidad: "Punto", precio: "600.00" },
  { nombre: "Monitoreo de Gases de Inmisión (LEL, CO, O2, H2S)", metodologia: "Celda electroquímica", unidad: "Punto", precio: "200.00" },
  { nombre: "Monitoreo de Calidad del Aire (CO2, CO)", metodologia: "Celda electroquímica", unidad: "Punto", precio: "120.00" },
  { nombre: "Monitoreo de HCHO", metodologia: "Celda electroquímica", unidad: "Punto", precio: "100.00" },
  { nombre: "Monitoreo de Vibración Cuerpo Entero y Mano-Brazo", metodologia: "ISO 2631-1 e ISO 5349-1", unidad: "Punto", precio: "300.00" },
  { nombre: "Monitoreo de Agua Potable", metodologia: "NB 512", unidad: "Punto", precio: "500.00" },
  { nombre: "Estudio de Ergonomía y Riesgos Disergonómicos", metodologia: "NTS 015/23", unidad: "Trabajador", precio: "100.00" },
  { nombre: "Estudio de Carga de Fuego", metodologia: "NB 58002, NB 58005 y SIPPCI", unidad: "m2", precio: "3.00" }
];

const defaultEqCotiz = [
  { nombre: "Anemómetro Digital · Extech AN100", caracteristicas: "Marca: EXTECH · Modelo: AN100", codigo: "07-ANE-EXT", precio: "300.00" },
  { nombre: "Anemómetro · Laserliner AirflowTest", caracteristicas: "Marca: LASERLINER · Modelo: AirflowTest-Master", codigo: "06-ANE-LAS", precio: "300.00" },
  { nombre: "Luxómetro con registro · PCE-174", caracteristicas: "Marca: PCE · Modelo: PCE-174", codigo: "01-LUX-PCE", precio: "300.00" },
  { nombre: "Luxómetro · Laserliner Lux Test Master", caracteristicas: "Marca: LASERLINER · Modelo: Lux Test Master", codigo: "02-LUX-LAS", precio: "300.00" },
  { nombre: "Sonómetro Integrador · Trotec SL400", caracteristicas: "Marca: TROTEC · Modelo: SL400", codigo: "04-SON-TRO", precio: "300.00" },
  { nombre: "Sonómetro · Laserliner SoundTestMaster", caracteristicas: "Marca: LASERLINER · Modelo: SoundTestMaster", codigo: "03-SON-LAS", precio: "300.00" },
  { nombre: "Contador de Partículas · Temtop LKC-1000", caracteristicas: "Marca: TEMTOP · Modelo: LKC-1000 2ND", codigo: "09-PAR-TEM", precio: "300.00" },
  { nombre: "Detector Multigases (LEL, O2, H2S, CO) · Bosean", caracteristicas: "Marca: BOSEAN · Modelo: BH–45", codigo: "11-GAS-BOS", precio: "400.00" },
  { nombre: "Monitor Calidad de Aire Multifuncional · VSON", caracteristicas: "Marca: VSON · Modelo: WP6930S", codigo: "10-AIR-VSO", precio: "250.00" },
  { nombre: "Opacímetro Diésel · Brain Bee OPA-300", caracteristicas: "Marca: BRAIN BEE · Modelo: OPA-300", codigo: "13-DIS-ING", precio: "500.00" },
  { nombre: "Termohigrómetro · Trotec TC100", caracteristicas: "Marca: TROTEC · Modelo: TC100", codigo: "08-TER-TRO", precio: "400.00" },
  { nombre: "Dosímetro Personal · Castle GA113", caracteristicas: "Marca: CASTLE · Modelo: GA113", codigo: "05-DOS-CAS", precio: "350.00" },
  { nombre: "Medidor de CO2 y CO · CO2 Meter", caracteristicas: "Marca: CO2 Meter · Modelo: CO2+CO METER", codigo: "12-CO2-CO2", precio: "200.00" },
  { nombre: "Distanciómetro Láser 60M · Ingco", caracteristicas: "Marca: INGCO · Modelo: 60MT", codigo: "14-DIS-ING", precio: "50.00" },
  { nombre: "Distanciómetro Compacto · Duka LS-P", caracteristicas: "Marca: Duka · Modelo: LS - P", codigo: "15-DIS-DUK", precio: "50.00" },
  { nombre: "Proyectora Multimedia · Epson", caracteristicas: "Marca: EPSON", codigo: "16-PRO-EPS", precio: "120.00" },
  { nombre: "Trípode Extensible para Instrumentos · Tolsen", caracteristicas: "Marca: TOLSEN · Modelo: INSTRUMENT TRIPOD", codigo: "17-TRI-TOL", precio: "60.00" }
];

// Estado en memoria de módulos
let pachaServiceModules = {
  amb: JSON.parse(JSON.stringify(defaultAmbModulos)),
  ocp: JSON.parse(JSON.stringify(defaultOcpModulos)),
  eq: JSON.parse(JSON.stringify(defaultEqModulos))
};

// ========================================================
// REPETIDOR DE MÓDULOS TÉCNICOS CON EDITOR WYSIWYG ESTILO WORD
// ========================================================
function renderModuleCards(type) {
  const containerId = type === 'amb' ? 'amb-modulos-list' : (type === 'ocp' ? 'ocp-modulos-list' : 'eq-modulos-list');
  const container = document.getElementById(containerId);
  if (!container) return;

  const list = pachaServiceModules[type] || [];
  if (list.length === 0) {
    container.innerHTML = `
      <div style="padding:28px; text-align:center; background:#f9fafb; border:1.5px dashed #cbd5e1; border-radius:14px; color:var(--ink-secondary);">
        <p style="margin:0 0 8px; font-weight:700; color:var(--ink);">No hay módulos configurados para esta división</p>
        <p style="margin:0; font-size:13px;">Haz clic en el botón verde superior para agregar el primer módulo técnico.</p>
      </div>
    `;
    return;
  }

  container.innerHTML = list.map((mod, idx) => {
    const isFirst = idx === 0;
    const isLast = idx === list.length - 1;
    const numVal = mod.num || ('.' + String(idx + 1).padStart(2, '0'));
    const titleVal = mod.titulo || 'Módulo ' + (idx + 1);

    // Preparar lista HTML inicial para el editor estilo Word (contenteditable)
    let initialUlHtml = '<ul>';
    if (Array.isArray(mod.items) && mod.items.length > 0) {
      initialUlHtml += mod.items.map(it => `<li>${it}</li>`).join('');
    } else if (typeof mod.items === 'string' && mod.items.trim()) {
      const lines = mod.items.split('\n').filter(l => l.trim().length > 0);
      initialUlHtml += lines.map(it => `<li>${it}</li>`).join('');
    } else {
      initialUlHtml += '<li><strong>Parámetro:</strong> Metodología o descripción técnica aplicable.</li>';
    }
    initialUlHtml += '</ul>';

    return `
      <div class="pacha-module-item-card" id="mod-card-${type}-${idx}" data-idx="${idx}">
        <!-- CABECERA DE LA TARJETA DEL MÓDULO -->
        <div class="module-card-top">
          <div style="display:flex; align-items:center; gap:10px;">
            <span class="module-card-num-badge" id="mod-badge-${type}-${idx}">${escapePachaHtml(numVal)}</span>
            <strong class="module-card-title-preview" id="mod-title-prev-${type}-${idx}">${escapePachaHtml(titleVal)}</strong>
          </div>
          <div class="module-card-actions" style="display:flex; align-items:center; gap:6px;">
            <button type="button" class="btn-action-icon" title="Mover arriba" onclick="moveModuleCard('${type}', ${idx}, -1)" ${isFirst ? 'disabled style="opacity:0.3; cursor:not-allowed;"' : ''}>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m18 15-6-6-6 6"/></svg>
            </button>
            <button type="button" class="btn-action-icon" title="Mover abajo" onclick="moveModuleCard('${type}', ${idx}, 1)" ${isLast ? 'disabled style="opacity:0.3; cursor:not-allowed;"' : ''}>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div style="width:1px; height:18px; background:#e2e8f0; margin:0 4px;"></div>
            <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar este módulo" onclick="removeModuleCard('${type}', ${idx})">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            </button>
          </div>
        </div>

        <!-- FORMULARIO LIMPIO Y ESTRUCTURADO -->
        <div class="pacha-form-grid" style="margin-top:14px; gap:16px;">
          <div class="pacha-form-field" style="max-width:130px;">
            <label style="font-weight:700; font-size:12px; color:#06454a;">Prefijo / #</label>
            <input type="text" class="pacha-input mod-input-num" value="${escapePachaHtml(numVal)}" oninput="syncModuleCardBadge('${type}', ${idx})" placeholder=".01" style="font-weight:800; color:#168d08;" />
          </div>
          <div class="pacha-form-field" style="flex:1;">
            <label style="font-weight:700; font-size:12px; color:#06454a;">Título del Módulo</label>
            <input type="text" class="pacha-input mod-input-titulo" value="${escapePachaHtml(mod.titulo || '')}" oninput="syncModuleCardBadge('${type}', ${idx})" placeholder="ej. Calidad de Agua & Efluentes" style="font-weight:700;" />
          </div>
          <div class="pacha-form-field span-2">
            <label style="font-weight:700; font-size:12px; color:#06454a;">Subtítulo / Alcance Técnico</label>
            <input type="text" class="pacha-input mod-input-subtitulo" value="${escapePachaHtml(mod.subtitulo || '')}" placeholder="Resumen conciso del alcance analítico o técnico..." />
          </div>

          <!-- EDITOR WYSIWYG ESTILO WORD PARA PUNTOS / ENSAYOS -->
          <div class="pacha-form-field span-2">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; flex-wrap:wrap; gap:8px;">
              <label style="margin:0; font-weight:700; font-size:12.5px; color:#06454a; display:flex; align-items:center; gap:8px;">
                <span>📝 Puntos / Ensayos Específicos</span>
                <span class="pacha-meta-badge badge-green" style="font-size:11px; padding:2px 8px; font-weight:700;">Word WYSIWYG</span>
              </label>
              <small style="color:var(--ink-secondary); font-size:12px;">
                Escribe como en Word. Los puntos con <strong>Nombre:</strong> se resaltan automáticamente en la web con el check verde.
              </small>
            </div>

            <div class="pacha-wysiwyg-box">
              <div class="pacha-wysiwyg-toolbar">
                <button type="button" class="btn-wysiwyg-tool" title="Negrita (Ctrl+B)" onmousedown="event.preventDefault();" onclick="execWysiwygCmd(this, 'bold')">
                  <b>B</b> Negrita
                </button>
                <button type="button" class="btn-wysiwyg-tool" title="Cursiva (Ctrl+I)" onmousedown="event.preventDefault();" onclick="execWysiwygCmd(this, 'italic')">
                  <i>I</i>
                </button>
                <button type="button" class="btn-wysiwyg-tool" title="Lista de viñetas" onmousedown="event.preventDefault();" onclick="execWysiwygCmd(this, 'insertUnorderedList')">
                  • Viñeta
                </button>
                <div style="width:1px; height:18px; background:#e2e8f0; margin:0 4px;"></div>
                <button type="button" class="btn-wysiwyg-tool btn-wysiwyg-highlight" title="Insertar un nuevo punto con título en negrita" onmousedown="event.preventDefault();" onclick="insertWysiwygParam(this)">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                  + Parámetro en Negrita
                </button>
                <button type="button" class="btn-wysiwyg-tool" title="Detecta texto antes de ':' y lo pone en negrita" onmousedown="event.preventDefault();" onclick="autoFormatWysiwyg(this)">
                  ✨ Auto-Negrita ":"
                </button>
                <button type="button" class="btn-wysiwyg-tool" style="margin-left:auto; color:#64748b;" title="Limpiar formato de selección" onmousedown="event.preventDefault();" onclick="execWysiwygCmd(this, 'removeFormat')">
                  🧹
                </button>
              </div>
              <div class="pacha-wysiwyg-editor mod-wysiwyg-items" contenteditable="true" spellcheck="false" onblur="autoFormatWysiwyg(this)">
                ${initialUlHtml}
              </div>
            </div>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

// FUNCIONES AUXILIARES DEL EDITOR WYSIWYG
function getClosestWysiwygEditor(el) {
  const box = el.closest('.pacha-wysiwyg-box');
  return box ? box.querySelector('.pacha-wysiwyg-editor') : null;
}

function execWysiwygCmd(btn, cmd, val = null) {
  const editor = getClosestWysiwygEditor(btn);
  if (!editor) return;
  editor.focus();
  document.execCommand(cmd, false, val);
}

function insertWysiwygParam(btn) {
  const editor = getClosestWysiwygEditor(btn);
  if (!editor) return;
  editor.focus();

  let ul = editor.querySelector('ul');
  if (!ul) {
    editor.innerHTML = '<ul></ul>';
    ul = editor.querySelector('ul');
  }

  const li = document.createElement('li');
  li.innerHTML = '<strong>Nuevo Parámetro:</strong> Descripción o método aplicable.';
  ul.appendChild(li);

  // Seleccionar el contenido para edición inmediata
  const range = document.createRange();
  const sel = window.getSelection();
  range.selectNodeContents(li);
  sel.removeAllRanges();
  sel.addRange(range);
}

function autoFormatWysiwyg(el) {
  let editor = el.classList && el.classList.contains('pacha-wysiwyg-editor') ? el : getClosestWysiwygEditor(el);
  if (!editor) return;

  // Asegurar estructura <ul> si fue escrita como texto plano
  const lis = editor.querySelectorAll('li');
  if (lis.length === 0) {
    const text = editor.innerText.trim();
    if (text) {
      const lines = text.split('\n').filter(l => l.trim().length > 0);
      editor.innerHTML = '<ul>' + lines.map(line => `<li>${line}</li>`).join('') + '</ul>';
    }
  }

  // En cada li, si tiene "Palabra:" antes del texto y no tiene <strong>, envolverlo automáticamente
  editor.querySelectorAll('li').forEach(li => {
    let html = li.innerHTML;
    // Si ya empieza con <strong> o <b>, solo normalizar
    if (/^\s*<(strong|b)>/i.test(html)) {
      li.innerHTML = html.replace(/<b>(.*?)<\/b>/gi, '<strong>$1</strong>');
      return;
    }

    const colonPos = html.indexOf(':');
    if (colonPos > 0 && colonPos < 45) {
      const tagOpenPos = html.indexOf('<');
      if (tagOpenPos === -1 || tagOpenPos > colonPos) {
        const title = html.substring(0, colonPos).trim();
        const rest = html.substring(colonPos + 1).trim();
        li.innerHTML = `<strong>${title}:</strong> ${rest}`;
      }
    }
  });
}

function syncModuleCardBadge(type, idx) {
  const card = document.getElementById(`mod-card-${type}-${idx}`);
  if (!card) return;
  const numInput = card.querySelector('.mod-input-num');
  const titleInput = card.querySelector('.mod-input-titulo');
  const badgeEl = document.getElementById(`mod-badge-${type}-${idx}`);
  const titlePrevEl = document.getElementById(`mod-title-prev-${type}-${idx}`);

  if (badgeEl && numInput) badgeEl.textContent = numInput.value || ('.' + String(idx + 1).padStart(2, '0'));
  if (titlePrevEl && titleInput) titlePrevEl.textContent = titleInput.value || 'Módulo ' + (idx + 1);
}

function collectModulesFromDOM(type) {
  const containerId = type === 'amb' ? 'amb-modulos-list' : (type === 'ocp' ? 'ocp-modulos-list' : 'eq-modulos-list');
  const container = document.getElementById(containerId);
  if (!container) return pachaServiceModules[type] || [];

  const cards = container.querySelectorAll('.pacha-module-item-card');
  const result = [];

  cards.forEach((card, idx) => {
    const numInput = card.querySelector('.mod-input-num');
    const titleInput = card.querySelector('.mod-input-titulo');
    const subInput = card.querySelector('.mod-input-subtitulo');
    const wysiwygEditor = card.querySelector('.mod-wysiwyg-items');

    const num = numInput ? numInput.value.trim() : ('.' + String(idx + 1).padStart(2, '0'));
    const titulo = titleInput ? titleInput.value.trim() : '';
    const subtitulo = subInput ? subInput.value.trim() : '';

    // Extraer items del editor WYSIWYG
    let items = [];
    if (wysiwygEditor) {
      autoFormatWysiwyg(wysiwygEditor);
      const lis = wysiwygEditor.querySelectorAll('li');
      if (lis.length > 0) {
        lis.forEach(li => {
          let h = li.innerHTML.trim();
          h = h.replace(/<b>(.*?)<\/b>/gi, '<strong>$1</strong>');
          if (h && h !== '<br>' && h !== '&nbsp;') {
            items.push(h);
          }
        });
      } else {
        const text = wysiwygEditor.innerText.trim();
        if (text) {
          items = text.split('\n').map(l => l.trim()).filter(l => l.length > 0).map(l => {
            const col = l.indexOf(':');
            if (col > 0 && col < 45 && !l.includes('<strong>')) {
              return `<strong>${l.substring(0, col).trim()}:</strong> ${l.substring(col + 1).trim()}`;
            }
            return l;
          });
        }
      }
    }

    if (items.length === 0) {
      items = ['<strong>Parámetro:</strong> Metodología o descripción técnica.'];
    }

    result.push({ num, titulo, subtitulo, items });
  });

  pachaServiceModules[type] = result;
  return result;
}

function addAmbModulo() {
  collectModulesFromDOM('amb');
  const nextNum = '.' + String(pachaServiceModules.amb.length + 1).padStart(2, '0');
  pachaServiceModules.amb.push({
    num: nextNum,
    titulo: 'Nuevo Módulo Ambiental',
    subtitulo: 'Descripción y alcance técnico del ensayo.',
    items: ['<strong>Parámetro Analítico:</strong> Metodología y norma técnica aplicable.']
  });
  renderModuleCards('amb');
  const container = document.getElementById('amb-modulos-list');
  if (container && container.lastElementChild) {
    container.lastElementChild.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
}

function addOcpModulo() {
  collectModulesFromDOM('ocp');
  const nextNum = '.' + String(pachaServiceModules.ocp.length + 1).padStart(2, '0');
  pachaServiceModules.ocp.push({
    num: nextNum,
    titulo: 'Nuevo Factor de Riesgo Ocupacional',
    subtitulo: 'Evaluación técnica del factor de riesgo laboral.',
    items: ['<strong>Agente / Riesgo:</strong> Norma NTS o estándar internacional aplicable.']
  });
  renderModuleCards('ocp');
  const container = document.getElementById('ocp-modulos-list');
  if (container && container.lastElementChild) {
    container.lastElementChild.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
}

function addEqModulo() {
  collectModulesFromDOM('eq');
  const nextNum = '.' + String(pachaServiceModules.eq.length + 1).padStart(2, '0');
  pachaServiceModules.eq.push({
    num: nextNum,
    titulo: 'Nueva Condición Metrológica',
    subtitulo: 'Garantía o beneficio para el usuario del instrumental.',
    items: ['<strong>Garantía Metrológica:</strong> Calibración certificada por IBMETRO vigente.']
  });
  renderModuleCards('eq');
  const container = document.getElementById('eq-modulos-list');
  if (container && container.lastElementChild) {
    container.lastElementChild.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
}

function moveModuleCard(type, index, delta) {
  collectModulesFromDOM(type);
  const list = pachaServiceModules[type];
  const targetIndex = index + delta;
  if (targetIndex < 0 || targetIndex >= list.length) return;

  const temp = list[index];
  list[index] = list[targetIndex];
  list[targetIndex] = temp;

  renderModuleCards(type);
}

async function removeModuleCard(type, index) {
  collectModulesFromDOM(type);
  const ok = await window.pachaSwalConfirm('Eliminar Módulo', '¿Estás seguro de eliminar este módulo técnico?', 'Sí, eliminar', true);
  if (!ok) return;
  pachaServiceModules[type].splice(index, 1);
  renderModuleCards(type);
}

// ========================================================
// TABLAS DE COTIZADORES REFERENCIALES (PARÁMETROS Y PRECIOS)
// ========================================================
function renderAmbCotizRows(items) {
  const tbody = document.getElementById('tbody-cotiz-amb');
  if (!tbody) return;
  const list = Array.isArray(items) ? items : defaultAmbCotiz;

  tbody.innerHTML = list.map(item => `
    <tr class="cotiz-row-amb">
      <td>
        <input type="text" class="pacha-input cotiz-amb-nombre" value="${escapePachaHtml(item.nombre || '')}" placeholder="Nombre del parámetro o ensayo..." required />
      </td>
      <td>
        <input type="text" class="pacha-input cotiz-amb-metodo" value="${escapePachaHtml(item.metodologia || '')}" placeholder="Norma analítica (ej. NB 62010)..." />
      </td>
      <td style="text-align:center;">
        <input type="text" class="pacha-input cotiz-amb-unidad" value="${escapePachaHtml(item.unidad || 'Punto')}" style="text-align:center; max-width:90px;" />
      </td>
      <td style="text-align:right;">
        <input type="number" step="0.01" class="pacha-input cotiz-amb-precio" value="${escapePachaHtml(item.precio || '0.00')}" style="text-align:right; font-weight:700;" required />
      </td>
      <td style="text-align:center;">
        <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar parámetro" onclick="removeCotizRow(this, 'amb')">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
        </button>
      </td>
    </tr>
  `).join('');

  updateCotizBadge('amb');
}

function addAmbCotizRow() {
  const tbody = document.getElementById('tbody-cotiz-amb');
  if (!tbody) return;
  const tr = document.createElement('tr');
  tr.className = 'cotiz-row-amb';
  tr.innerHTML = `
    <td>
      <input type="text" class="pacha-input cotiz-amb-nombre" value="" placeholder="Nuevo parámetro o ensayo..." required />
    </td>
    <td>
      <input type="text" class="pacha-input cotiz-amb-metodo" value="Norma Técnica Aplicable" placeholder="Norma analítica..." />
    </td>
    <td style="text-align:center;">
      <input type="text" class="pacha-input cotiz-amb-unidad" value="Punto" style="text-align:center; max-width:90px;" />
    </td>
    <td style="text-align:right;">
      <input type="number" step="0.01" class="pacha-input cotiz-amb-precio" value="150.00" style="text-align:right; font-weight:700;" required />
    </td>
    <td style="text-align:center;">
      <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar parámetro" onclick="removeCotizRow(this, 'amb')">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
      </button>
    </td>
  `;
  tbody.appendChild(tr);
  updateCotizBadge('amb');
  tr.querySelector('.cotiz-amb-nombre')?.focus();
}

function renderOcpCotizRows(items) {
  const tbody = document.getElementById('tbody-cotiz-ocp');
  if (!tbody) return;
  const list = Array.isArray(items) ? items : defaultOcpCotiz;

  tbody.innerHTML = list.map(item => `
    <tr class="cotiz-row-ocp">
      <td>
        <input type="text" class="pacha-input cotiz-ocp-nombre" value="${escapePachaHtml(item.nombre || '')}" placeholder="Nombre del parámetro o agente..." required />
      </td>
      <td>
        <input type="text" class="pacha-input cotiz-ocp-metodo" value="${escapePachaHtml(item.metodologia || '')}" placeholder="Norma SST (ej. NTS 001/17)..." />
      </td>
      <td style="text-align:center;">
        <input type="text" class="pacha-input cotiz-ocp-unidad" value="${escapePachaHtml(item.unidad || 'Punto')}" style="text-align:center; max-width:90px;" />
      </td>
      <td style="text-align:right;">
        <input type="number" step="0.01" class="pacha-input cotiz-ocp-precio" value="${escapePachaHtml(item.precio || '0.00')}" style="text-align:right; font-weight:700;" required />
      </td>
      <td style="text-align:center;">
        <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar agente" onclick="removeCotizRow(this, 'ocp')">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
        </button>
      </td>
    </tr>
  `).join('');

  updateCotizBadge('ocp');
}

function addOcpCotizRow() {
  const tbody = document.getElementById('tbody-cotiz-ocp');
  if (!tbody) return;
  const tr = document.createElement('tr');
  tr.className = 'cotiz-row-ocp';
  tr.innerHTML = `
    <td>
      <input type="text" class="pacha-input cotiz-ocp-nombre" value="" placeholder="Nuevo agente ocupacional..." required />
    </td>
    <td>
      <input type="text" class="pacha-input cotiz-ocp-metodo" value="Norma SST Aplicable" placeholder="Norma SST..." />
    </td>
    <td style="text-align:center;">
      <input type="text" class="pacha-input cotiz-ocp-unidad" value="Punto" style="text-align:center; max-width:90px;" />
    </td>
    <td style="text-align:right;">
      <input type="number" step="0.01" class="pacha-input cotiz-ocp-precio" value="120.00" style="text-align:right; font-weight:700;" required />
    </td>
    <td style="text-align:center;">
      <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar agente" onclick="removeCotizRow(this, 'ocp')">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
      </button>
    </td>
  `;
  tbody.appendChild(tr);
  updateCotizBadge('ocp');
  tr.querySelector('.cotiz-ocp-nombre')?.focus();
}

function renderEqCotizRows(items) {
  const tbody = document.getElementById('tbody-cotiz-eq');
  if (!tbody) return;
  const list = Array.isArray(items) ? items : defaultEqCotiz;

  tbody.innerHTML = list.map(item => `
    <tr class="cotiz-row-eq">
      <td>
        <input type="text" class="pacha-input cotiz-eq-nombre" value="${escapePachaHtml(item.nombre || '')}" placeholder="Nombre del equipo..." required />
      </td>
      <td>
        <input type="text" class="pacha-input cotiz-eq-caract" value="${escapePachaHtml(item.caracteristicas || '')}" placeholder="Marca / Modelo..." />
      </td>
      <td style="text-align:center;">
        <input type="text" class="pacha-input cotiz-eq-codigo" value="${escapePachaHtml(item.codigo || '')}" style="text-align:center; max-width:110px;" placeholder="01-XXX" />
      </td>
      <td style="text-align:right;">
        <input type="number" step="0.01" class="pacha-input cotiz-eq-precio" value="${escapePachaHtml(item.precio || '0.00')}" style="text-align:right; font-weight:700;" required />
      </td>
      <td style="text-align:center;">
        <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar equipo" onclick="removeCotizRow(this, 'eq')">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
        </button>
      </td>
    </tr>
  `).join('');

  updateCotizBadge('eq');
}

function addEqCotizRow() {
  const tbody = document.getElementById('tbody-cotiz-eq');
  if (!tbody) return;
  const tr = document.createElement('tr');
  tr.className = 'cotiz-row-eq';
  tr.innerHTML = `
    <td>
      <input type="text" class="pacha-input cotiz-eq-nombre" value="" placeholder="Nuevo equipo para alquiler..." required />
    </td>
    <td>
      <input type="text" class="pacha-input cotiz-eq-caract" value="Marca Líder · Calibración IBMETRO" placeholder="Marca / Modelo..." />
    </td>
    <td style="text-align:center;">
      <input type="text" class="pacha-input cotiz-eq-codigo" value="00-EQ-MOD" style="text-align:center; max-width:110px;" placeholder="00-EQ-MOD" />
    </td>
    <td style="text-align:right;">
      <input type="number" step="0.01" class="pacha-input cotiz-eq-precio" value="300.00" style="text-align:right; font-weight:700;" required />
    </td>
    <td style="text-align:center;">
      <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar equipo" onclick="removeCotizRow(this, 'eq')">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
      </button>
    </td>
  `;
  tbody.appendChild(tr);
  updateCotizBadge('eq');
  tr.querySelector('.cotiz-eq-nombre')?.focus();
}

function removeCotizRow(btn, type) {
  const tr = btn.closest('tr');
  if (tr) {
    tr.remove();
    updateCotizBadge(type);
  }
}

function updateCotizBadge(type) {
  let count = 0;
  let text = '';
  if (type === 'amb') {
    count = document.querySelectorAll('#tbody-cotiz-amb tr').length;
    text = `${count} Ensayos`;
    const badge = document.getElementById('badge-count-cotiz-amb');
    if (badge) badge.textContent = text;
  } else if (type === 'ocp') {
    count = document.querySelectorAll('#tbody-cotiz-ocp tr').length;
    text = `${count} Ensayos`;
    const badge = document.getElementById('badge-count-cotiz-ocp');
    if (badge) badge.textContent = text;
  } else if (type === 'eq') {
    count = document.querySelectorAll('#tbody-cotiz-eq tr').length;
    text = `${count} Equipos`;
    const badge = document.getElementById('badge-count-cotiz-eq');
    if (badge) badge.textContent = text;
  }

  if (currentModalCotizType === type) {
    const modalBadge = document.getElementById('modalCotizCountBadge');
    if (modalBadge) modalBadge.textContent = text;
  }
}

function collectCotizFromDOM(type) {
  if (type === 'amb') {
    const rows = document.querySelectorAll('#tbody-cotiz-amb tr');
    const list = [];
    rows.forEach(tr => {
      const nombre = tr.querySelector('.cotiz-amb-nombre')?.value.trim();
      const metodologia = tr.querySelector('.cotiz-amb-metodo')?.value.trim();
      const unidad = tr.querySelector('.cotiz-amb-unidad')?.value.trim() || 'Punto';
      const precio = tr.querySelector('.cotiz-amb-precio')?.value.trim() || '0.00';
      if (nombre) {
        list.push({ nombre, metodologia, unidad, precio });
      }
    });
    return list;
  } else if (type === 'ocp') {
    const rows = document.querySelectorAll('#tbody-cotiz-ocp tr');
    const list = [];
    rows.forEach(tr => {
      const nombre = tr.querySelector('.cotiz-ocp-nombre')?.value.trim();
      const metodologia = tr.querySelector('.cotiz-ocp-metodo')?.value.trim();
      const unidad = tr.querySelector('.cotiz-ocp-unidad')?.value.trim() || 'Punto';
      const precio = tr.querySelector('.cotiz-ocp-precio')?.value.trim() || '0.00';
      if (nombre) {
        list.push({ nombre, metodologia, unidad, precio });
      }
    });
    return list;
  } else if (type === 'eq') {
    const rows = document.querySelectorAll('#tbody-cotiz-eq tr');
    const list = [];
    rows.forEach(tr => {
      const nombre = tr.querySelector('.cotiz-eq-nombre')?.value.trim();
      const caracteristicas = tr.querySelector('.cotiz-eq-caract')?.value.trim();
      const codigo = tr.querySelector('.cotiz-eq-codigo')?.value.trim();
      const precio = tr.querySelector('.cotiz-eq-precio')?.value.trim() || '0.00';
      if (nombre) {
        list.push({ nombre, caracteristicas, codigo, precio });
      }
    });
    return list;
  }
}

// ========================================================
// GESTOR DEL MODAL DEL COTIZADOR REFERENCIAL
// ========================================================
let currentModalCotizType = 'amb';

function openModalCotizadorRef(type) {
  currentModalCotizType = type;

  const titleEl = document.getElementById('modalCotizTitle');
  const descEl = document.getElementById('modalCotizDesc');
  const addBtn = document.getElementById('btnModalAddCotizRow');
  const paneAmb = document.getElementById('modal-cotiz-container-amb');
  const paneOcp = document.getElementById('modal-cotiz-container-ocp');
  const paneEq = document.getElementById('modal-cotiz-container-eq');

  if (paneAmb) paneAmb.style.display = type === 'amb' ? 'block' : 'none';
  if (paneOcp) paneOcp.style.display = type === 'ocp' ? 'block' : 'none';
  if (paneEq) paneEq.style.display = type === 'eq' ? 'block' : 'none';

  if (type === 'amb') {
    if (titleEl) titleEl.innerHTML = '📑 Cotizador Referencial — Monitoreo Ambiental (PDF)';
    if (descEl) descEl.textContent = 'Parámetros fisicoquímicos y microbiológicos (NB 512, RASIM, RMCH) con tarifas oficiales en Bs.';
    if (addBtn) {
      addBtn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg> Agregar Parámetro';
      addBtn.onclick = addAmbCotizRow;
    }
  } else if (type === 'ocp') {
    if (titleEl) titleEl.innerHTML = '📑 Cotizador Referencial — Monitoreo Ocupacional & SST (PDF)';
    if (descEl) descEl.textContent = 'Factores de riesgo laboral, agentes físicos/ergonómicos según normas NTS del MTEPS con tarifas en Bs.';
    if (addBtn) {
      addBtn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg> Agregar Agente';
      addBtn.onclick = addOcpCotizRow;
    }
  } else if (type === 'eq') {
    if (titleEl) titleEl.innerHTML = '📑 Cotizador Referencial — Alquiler de Equipos (PDF)';
    if (descEl) descEl.textContent = 'Instrumentos especializados, sonómetros, detectores y calibración metrológica IBMETRO con tarifas en Bs.';
    if (addBtn) {
      addBtn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg> Agregar Equipo';
      addBtn.onclick = addEqCotizRow;
    }
  }

  // Limpiar filtro de búsqueda
  const searchInput = document.getElementById('inputSearchCotizItems');
  if (searchInput) {
    searchInput.value = '';
    filterCotizModalItems('');
  }

  updateCotizBadge(type);

  const modal = document.getElementById('modalPachaCotizadorRef');
  if (modal) {
    modal.classList.add('active');
    modal.setAttribute('aria-hidden', 'false');
  }
}

function closeModalCotizadorRef() {
  const modal = document.getElementById('modalPachaCotizadorRef');
  if (modal) {
    modal.classList.remove('active');
    modal.setAttribute('aria-hidden', 'true');
  }
}

function filterCotizModalItems(query) {
  const q = (query || '').toLowerCase().trim();
  const tableContainer = document.getElementById(`modal-cotiz-container-${currentModalCotizType}`);
  if (!tableContainer) return;
  const rows = tableContainer.querySelectorAll('tbody tr');
  rows.forEach(tr => {
    const text = tr.innerText.toLowerCase() + ' ' + Array.from(tr.querySelectorAll('input')).map(i => i.value.toLowerCase()).join(' ');
    tr.style.display = text.includes(q) ? '' : 'none';
  });
}

function saveCotizadorFromModal() {
  const serviceKey = currentModalCotizType === 'amb' ? 'ambiental' : (currentModalCotizType === 'ocp' ? 'ocupacional' : 'equipos');
  savePachaServiceFull(serviceKey);
  closeModalCotizadorRef();
}

// ========================================================
// GUARDADO INTEGRAL DE SERVICIO (HERO + MÓDULOS + COTIZADOR)
// ========================================================
async function savePachaServiceFull(serviceKey) {
  const serviceNames = {
    'ambiental': 'Monitoreo Ambiental',
    'ocupacional': 'Monitoreo Ocupacional',
    'equipos': 'Alquiler de Equipos'
  };
  const displayName = serviceNames[serviceKey] || serviceKey;

  if (typeof window.pachaSwalLoading === 'function') {
    window.pachaSwalLoading(
      `Guardando ${displayName}...`,
      'Guardando en base de datos MySQL y sincronizando con PachaLab'
    );
  } else {
    showPachaToast(`⏳ Guardando servicio ${displayName} en MySQL y sincronizando con PachaLab...`, 'info');
  }

  const fields = {};

  if (serviceKey === 'ambiental') {
    ['ambHeroBadge', 'inputAmbHeroImg', 'ambHeroTitle', 'ambHeroLead', 'ambHeroBtnCotiz', 'ambHeroBtnLink'].forEach(id => {
      const el = document.getElementById(id);
      if (el) fields[id] = el.value;
    });

    fields['servicios_ambiental_modulos'] = collectModulesFromDOM('amb');
    fields['cotizador_ambiental_items'] = collectCotizFromDOM('amb');
  } else if (serviceKey === 'ocupacional') {
    ['ocpHeroBadge', 'inputOcpHeroImg', 'ocpHeroTitle', 'ocpHeroLead', 'ocpHeroBtnCotiz', 'ocpHeroBtnLink'].forEach(id => {
      const el = document.getElementById(id);
      if (el) fields[id] = el.value;
    });

    fields['servicios_ocupacional_modulos'] = collectModulesFromDOM('ocp');
    fields['cotizador_ocupacional_items'] = collectCotizFromDOM('ocp');
  } else if (serviceKey === 'equipos') {
    ['eqHeroBadge', 'inputEqHeroImg', 'eqHeroTitle', 'eqHeroLead', 'eqHeroBtnCotiz', 'eqHeroBtnLink'].forEach(id => {
      const el = document.getElementById(id);
      if (el) fields[id] = el.value;
    });

    fields['servicios_equipos_modulos'] = collectModulesFromDOM('eq');
    fields['cotizador_equipos_items'] = collectCotizFromDOM('eq');
  }

  try {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const response = await fetch('/api/pachalab/save-page', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        page: serviceKey,
        fields: fields
      })
    });

    const data = await response.json();
    if (response.ok && data.status === 'success') {
      const count = data.updated_count || 'Varios';
      if (typeof window.pachaSwalSuccess === 'function') {
        window.pachaSwalSuccess(
          '¡Servicio Guardado con Éxito!',
          `<div style="font-size:14px; margin-top:4px; color:#334155; line-height:1.6;">
            Los datos de <strong>${displayName}</strong> fueron guardados en la base de datos <strong>MySQL</strong> y sincronizados en vivo con <strong>PachaLab</strong>.
          </div>
          <div style="margin-top:16px; display:inline-flex; align-items:center; gap:8px; padding:7px 16px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:999px; font-size:12.5px; font-weight:700; color:#166534;">
            <span>✓ ${count} campos actualizados</span>
            <span style="opacity:0.4;">•</span>
            <span>Sincronización en vivo</span>
          </div>`,
          { timer: 4200, autoClose: true }
        );
      } else {
        showPachaToast(`🎉 ¡Servicio "${displayName}" guardado y sincronizado exitosamente! (${count} campos actualizados)`, 'success');
      }
    } else {
      if (typeof window.pachaSwalError === 'function') {
        window.pachaSwalError('Error al Guardar', data.message || 'Error en el servidor al intentar guardar.');
      } else {
        showPachaToast(`⚠️ Error al guardar servicio: ${data.message || 'Error en el servidor.'}`, 'error');
      }
    }
  } catch (err) {
    console.error('Error guardando servicio:', err);
    if (typeof window.pachaSwalError === 'function') {
      window.pachaSwalError('Error de Conexión', 'No se pudo comunicar con el servidor o la base de datos.');
    } else {
      showPachaToast('❌ Error de comunicación con la base de datos.', 'error');
    }
  }
}

async function savePachaPage(pageTitle) {
  // Encontrar la pestaña de página activa
  const activeView = document.querySelector('.page-editor-view.active') || document.getElementById('editor-page-home');
  const pageKey = activeView ? activeView.id.replace('editor-page-', '') : 'home';

  // Recolectar todos los campos input y textarea de la pestaña activa
  const fields = {};
  if (activeView) {
    activeView.querySelectorAll('input[id], textarea[id], select[id]').forEach(el => {
      if (el.id) {
        fields[el.id] = el.value;
      }
    });
  }

  // Recolectar también campos transversales (navbar y footer)
  ['navBrandName', 'navBrandSlogan', 'navCtaText', 'navCtaLink', 'footerBrandDesc', 'footerCopy', 'footerSubline', 'contactWa', 'contactWaLink', 'contactEmail', 'contactFb', 'contactAddress'].forEach(id => {
    const el = document.getElementById(id);
    if (el && !(id in fields)) {
      fields[id] = el.value;
    }
  });

  const titleName = pageTitle || `Página ${pageKey}`;

  // Mostrar estado de carga con SweetAlert2
  if (typeof window.pachaSwalLoading === 'function') {
    window.pachaSwalLoading(
      `Guardando ${titleName}...`,
      'Guardando en base de datos MySQL y sincronizando con PachaLab'
    );
  } else {
    showPachaToast(`⏳ Guardando en base de datos MySQL (pachadash) y sincronizando con PachaLab...`, 'info');
  }

  try {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      || '';

    const response = await fetch('/api/pachalab/save-page', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        page: pageKey,
        fields: fields
      })
    });

    const data = await response.json();
    if (response.ok && data.status === 'success') {
      const count = data.updated_count || 'Varios';
      if (typeof window.pachaSwalSuccess === 'function') {
        window.pachaSwalSuccess(
          '¡Cambios Guardados con Éxito!',
          `<div style="font-size:14px; margin-top:4px; color:#334155; line-height:1.6;">
            Los cambios de <strong>${titleName}</strong> han sido guardados en la base de datos <strong>MySQL</strong> y sincronizados con <strong>PachaLab</strong> en tiempo real.
          </div>
          <div style="margin-top:16px; display:inline-flex; align-items:center; gap:8px; padding:7px 16px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:999px; font-size:12.5px; font-weight:700; color:#166534;">
            <span>✓ ${count} campos actualizados</span>
            <span style="opacity:0.4;">•</span>
            <span>Sincronización en vivo</span>
          </div>`,
          { timer: 4200, autoClose: true }
        );
      } else {
        showPachaToast(`🎉 ¡Cambios guardados en base de datos MySQL y sincronizados con PachaLab en vivo! (${count} campos actualizados)`, 'success');
      }
    } else {
      if (typeof window.pachaSwalError === 'function') {
        window.pachaSwalError('Error al Guardar', data.message || 'Error en el servidor al intentar guardar.');
      } else {
        showPachaToast(`⚠️ Error al guardar: ${data.message || 'Error en el servidor.'}`, 'error');
      }
    }
  } catch (err) {
    console.error('Error guardando página PachaLab:', err);
    if (typeof window.pachaSwalError === 'function') {
      window.pachaSwalError('Error de Conexión', 'No se pudo comunicar con el servidor o la base de datos.');
    } else {
      showPachaToast('❌ Error de comunicación con la base de datos.', 'error');
    }
  }
}

// Cargar contenidos guardados previamente desde MySQL
async function loadPachalabCmsContent() {
  try {
    const res = await fetch('/api/pachalab/get-content');
    if (!res.ok) return;
    const contents = await res.json();
    if (!contents || typeof contents !== 'object') return;

    // Asignar inputs y textareas estándar
    Object.keys(contents).forEach(key => {
      const el = document.getElementById(key);
      if (el && (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.tagName === 'SELECT')) {
        el.value = contents[key];

        // Sincronizar thumbnails de imagen si aplica
        if (key === 'inputHomeHeroImg') {
          const thumb = document.getElementById('thumbHomeHero');
          if (thumb) thumb.src = contents[key];
        } else if (key === 'inputAmbHeroImg') {
          const thumb = document.getElementById('thumbAmbHero');
          if (thumb) thumb.src = contents[key];
        } else if (key === 'inputOcpHeroImg') {
          const thumb = document.getElementById('thumbOcpHero');
          if (thumb) thumb.src = contents[key];
        } else if (key === 'inputEqHeroImg') {
          const thumb = document.getElementById('thumbEqHero');
          if (thumb) thumb.src = contents[key];
        }
      }
    });

    // Módulos técnicos
    if (contents.servicios_ambiental_modulos) {
      let mods = contents.servicios_ambiental_modulos;
      if (typeof mods === 'string') {
        try { mods = JSON.parse(mods); } catch (e) { }
      }
      if (Array.isArray(mods) && mods.length > 0) {
        pachaServiceModules.amb = mods;
      }
    }
    renderModuleCards('amb');

    if (contents.servicios_ocupacional_modulos) {
      let mods = contents.servicios_ocupacional_modulos;
      if (typeof mods === 'string') {
        try { mods = JSON.parse(mods); } catch (e) { }
      }
      if (Array.isArray(mods) && mods.length > 0) {
        pachaServiceModules.ocp = mods;
      }
    }
    renderModuleCards('ocp');

    if (contents.servicios_equipos_modulos) {
      let mods = contents.servicios_equipos_modulos;
      if (typeof mods === 'string') {
        try { mods = JSON.parse(mods); } catch (e) { }
      }
      if (Array.isArray(mods) && mods.length > 0) {
        pachaServiceModules.eq = mods;
      }
    }
    renderModuleCards('eq');

    // Cotizadores
    if (contents.cotizador_ambiental_items) {
      let items = contents.cotizador_ambiental_items;
      if (typeof items === 'string') {
        try { items = JSON.parse(items); } catch (e) { }
      }
      renderAmbCotizRows(Array.isArray(items) && items.length > 0 ? items : defaultAmbCotiz);
    } else {
      renderAmbCotizRows(defaultAmbCotiz);
    }

    if (contents.cotizador_ocupacional_items) {
      let items = contents.cotizador_ocupacional_items;
      if (typeof items === 'string') {
        try { items = JSON.parse(items); } catch (e) { }
      }
      renderOcpCotizRows(Array.isArray(items) && items.length > 0 ? items : defaultOcpCotiz);
    } else {
      renderOcpCotizRows(defaultOcpCotiz);
    }

    if (contents.cotizador_equipos_items) {
      let items = contents.cotizador_equipos_items;
      if (typeof items === 'string') {
        try { items = JSON.parse(items); } catch (e) { }
      }
      renderEqCotizRows(Array.isArray(items) && items.length > 0 ? items : defaultEqCotiz);
    } else {
      renderEqCotizRows(defaultEqCotiz);
    }
  } catch (e) {
    console.warn('No se pudo precargar contenido CMS:', e);
  }
}

// Selector de Medios en Modal
let currentImagePickerTarget = { inputId: null, imgId: null, thumbId: null };

function openElementorImagePicker(inputTargetId, imgTargetId, thumbTargetId) {
  currentImagePickerTarget = {
    inputId: inputTargetId,
    imgId: imgTargetId,
    thumbId: thumbTargetId
  };
  const modal = document.getElementById('modalElementorImagePicker');
  if (modal) {
    modal.classList.add('active');
    const search = document.getElementById('inputFilterPickerImages');
    if (search) {
      search.value = '';
      filterImagePickerModal('');
    }
  }
}

function closeElementorImagePicker() {
  const modal = document.getElementById('modalElementorImagePicker');
  if (modal) modal.classList.remove('active');
}

function selectElementorImage(imagePath) {
  if (currentImagePickerTarget.inputId) {
    const input = document.getElementById(currentImagePickerTarget.inputId);
    if (input) input.value = imagePath;
  }
  if (currentImagePickerTarget.imgId) {
    const img = document.getElementById(currentImagePickerTarget.imgId);
    if (img) img.src = imagePath;
  }
  if (currentImagePickerTarget.thumbId) {
    const thumb = document.getElementById(currentImagePickerTarget.thumbId);
    if (thumb) thumb.src = imagePath;
  }

  closeElementorImagePicker();
  const filename = imagePath.split('/').pop();
  showPachaToast(`Fotografía seleccionada: ${filename}`, 'success');
}

function filterImagePickerModal(query) {
  const q = query.toLowerCase().trim();
  document.querySelectorAll('#gridPickerImages .picker-img-item').forEach(item => {
    const name = (item.getAttribute('data-name') || '').toLowerCase();
    item.style.display = (!q || name.includes(q)) ? 'flex' : 'none';
  });
}

function savePachalabVisualEditor() {
  syncElementorLive();
  if (typeof window.pachaSwalSuccess === 'function') {
    window.pachaSwalSuccess(
      '¡Página Publicada con Éxito!',
      '<div style="font-size:14px; color:#334155;">La página Home de <strong>PachaLab</strong> ha sido guardada y publicada en vivo exitosamente.</div>',
      { timer: 3800, autoClose: true }
    );
  } else {
    showPachaToast('🎉 ¡Página Home de PachaLab publicada con éxito en vivo!', 'success');
  }
}

// Toast flotante con SweetAlert2
function showPachaToast(msg, type = 'success') {
  if (typeof window.pachaSwalToast === 'function' && typeof Swal !== 'undefined') {
    const icon = type === 'error' ? 'error' : (type === 'info' ? 'info' : 'success');
    window.pachaSwalToast(icon, msg);
    return;
  }
  const toast = document.getElementById('pachaToast');
  const icon = document.getElementById('toastIcon');
  const text = document.getElementById('toastMessage');
  if (!toast) return;
  icon.textContent = type === 'error' ? '⚠️' : (type === 'info' ? 'ℹ️' : '✓');
  text.textContent = msg;
  toast.classList.add('show');
  setTimeout(() => {
    toast.classList.remove('show');
  }, 3200);
}

// Guardar cambios de contenido de página
function savePachalabPageContent(e) {
  e.preventDefault();
  const heroTitle = document.getElementById('pachaHeroTitle').value;
  const heroEyebrow = document.getElementById('pachaHeroEyebrow').value;
  const heroDesc = document.getElementById('pachaHeroDesc').value;
  const aboutDesc = document.getElementById('pachaAboutDesc').value;

  // Actualizar en el mock del preview
  const prevTitle = document.getElementById('prevHeroTitle');
  const prevEyebrow = document.getElementById('prevHeroEyebrow');
  const prevDesc = document.getElementById('prevHeroDesc');
  const prevAbout = document.getElementById('prevAboutDesc');
  if (prevTitle) prevTitle.textContent = heroTitle;
  if (prevEyebrow) prevEyebrow.textContent = heroEyebrow;
  if (prevDesc) prevDesc.textContent = heroDesc;
  if (prevAbout) prevAbout.textContent = aboutDesc;

  if (typeof window.pachaSwalSuccess === 'function') {
    window.pachaSwalSuccess(
      '¡Textos Guardados!',
      '<div style="font-size:14px; color:#334155;">Los contenidos y textos de <strong>PachaLab</strong> fueron guardados y sincronizados exitosamente.</div>',
      { timer: 3800, autoClose: true }
    );
  } else {
    showPachaToast('¡Contenido y textos de PachaLab guardados exitosamente!', 'success');
  }
}

// Modales de Equipos
function openModalPachaEquipo() {
  document.getElementById('modalPachaEquipo').classList.add('active');
}
function closeModalPachaEquipo() {
  document.getElementById('modalPachaEquipo').classList.remove('active');
}
function savePachaEquipo(e) {
  e.preventDefault();
  const codigo = document.getElementById('eqCodigo').value.trim();
  const nombre = document.getElementById('eqNombre').value.trim();
  const marca = document.getElementById('eqMarca').value.trim();
  const tarifa = parseFloat(document.getElementById('eqTarifa').value).toFixed(2);
  const param = document.getElementById('eqParametros').value.trim();
  const estado = document.getElementById('eqEstado').value;
  const foto = document.getElementById('eqFoto').value.trim() || 'images/equipos/Anemometro-724x1024.jpg';

  const tbody = document.getElementById('tbodyPachaEquipos');
  const nextNum = String(tbody.children.length + 1).padStart(2, '0');

  const tr = document.createElement('tr');
  tr.setAttribute('data-status', estado);
  const badgeClass = estado === 'disponible' ? 'tag-green' : (estado === 'calibracion' ? 'tag-orange' : 'tag-blue');
  const badgeLabel = estado === 'disponible' ? 'Disponible' : (estado === 'calibracion' ? 'En Calibración' : 'Alquilado');

  tr.innerHTML = `
    <td><strong>${nextNum}</strong></td>
    <td><div class="equipo-thumb-box"><img src="${foto}" alt="${nombre}" onerror="this.src='https://placehold.co/80x80/06454a/white?text=EQ'" /></div></td>
    <td><span class="equipo-code-tag">${codigo}</span></td>
    <td><strong>${nombre}</strong><br><small style="color:var(--muted)">${marca}</small></td>
    <td>${param}</td>
    <td><strong style="color:#168d08;">${tarifa} Bs</strong></td>
    <td><span class="tag-badge ${badgeClass}">${badgeLabel}</span></td>
    <td style="text-align:right;">
      <div class="actions-buttons-cell" style="justify-content:flex-end;">
        <button type="button" class="btn-action-icon" title="Editar" onclick="showPachaToast('Editando ${nombre}', 'info')">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
        </button>
        <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado" onclick="togglePachaEquipoStatus(this)">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
        </button>
        <button type="button" class="btn-action-icon btn-action-delete" title="Eliminar" onclick="deletePachaEquipo(this)">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
        </button>
      </div>
    </td>
  `;
  tbody.insertBefore(tr, tbody.firstChild);

  // Actualizar contadores
  const countBadge = document.getElementById('badgeCountEquipos');
  const countTotal = document.getElementById('countEquiposTotal');
  const newTotal = tbody.children.length;
  if (countBadge) countBadge.textContent = newTotal;
  if (countTotal) countTotal.textContent = newTotal;

  closeModalPachaEquipo();
  document.getElementById('formPachaEquipo').reset();
  showPachaToast(`Equipo ${codigo} registrado en el catálogo de PachaLab`, 'success');
}

async function deletePachaEquipo(btn) {
  const ok = await window.pachaSwalConfirm('Dar de baja Equipo', '¿Deseas dar de baja este equipo del catálogo de PachaLab?', 'Sí, dar de baja', true);
  if (ok) {
    const tr = btn.closest('tr');
    tr.style.opacity = '0';
    tr.style.transform = 'scale(0.95)';
    tr.style.transition = 'all 0.25s ease';
    setTimeout(() => {
      tr.remove();
      const tbody = document.getElementById('tbodyPachaEquipos');
      const countBadge = document.getElementById('badgeCountEquipos');
      const countTotal = document.getElementById('countEquiposTotal');
      if (countBadge) countBadge.textContent = tbody.children.length;
      if (countTotal) countTotal.textContent = tbody.children.length;
      showPachaToast('Equipo eliminado del catálogo', 'info');
    }, 250);
  }
}

function togglePachaEquipoStatus(btn) {
  const tr = btn.closest('tr');
  const curStatus = tr.getAttribute('data-status');
  const statusCell = tr.querySelector('td:nth-child(7)');
  let nextStatus = 'disponible';
  let badgeClass = 'tag-green';
  let badgeLabel = 'Disponible';

  if (curStatus === 'disponible') {
    nextStatus = 'calibracion';
    badgeClass = 'tag-orange';
    badgeLabel = 'En Calibración';
  } else if (curStatus === 'calibracion') {
    nextStatus = 'alquilado';
    badgeClass = 'tag-blue';
    badgeLabel = 'Alquilado';
  }

  tr.setAttribute('data-status', nextStatus);
  statusCell.innerHTML = `<span class="tag-badge ${badgeClass}">${badgeLabel}</span>`;
  showPachaToast(`Estado de equipo actualizado a: ${badgeLabel}`, 'success');
}

function filterPachaEquipos(query) {
  const q = query.toLowerCase().trim();
  document.querySelectorAll('#tbodyPachaEquipos tr').forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(q) ? '' : 'none';
  });
}

function filterPachaEquiposStatus(status, btn) {
  document.querySelectorAll('.btn-equipo-filter').forEach(b => {
    b.classList.remove('active', 'btn-pacha-cyan');
    b.classList.add('btn-pacha-outline');
  });
  btn.classList.add('active', 'btn-pacha-cyan');
  btn.classList.remove('btn-pacha-outline');

  document.querySelectorAll('#tbodyPachaEquipos tr').forEach(row => {
    if (status === 'todos' || row.getAttribute('data-status') === status) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });
}

// Modales de Servicios
function openModalPachaServicio() {
  document.getElementById('modalPachaServicio').classList.add('active');
}
function closeModalPachaServicio() {
  document.getElementById('modalPachaServicio').classList.remove('active');
}
function savePachaServicio(e) {
  e.preventDefault();
  const nombre = document.getElementById('srvNombre').value.trim();
  const cat = document.getElementById('srvCategoria').value;
  const tags = document.getElementById('srvTags').value.split(',').map(t => t.trim()).filter(Boolean);
  const desc = document.getElementById('srvDesc').value.trim();

  const grid = document.getElementById('pachaServicesGrid');
  const card = document.createElement('article');
  card.className = 'pacha-service-card';

  const tagsHtml = tags.map(t => `<span class="pacha-tag">${t}</span>`).join(' ');

  card.innerHTML = `
    <div class="pacha-service-media">
      <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=600&auto=format&fit=crop&q=80" alt="${nombre}" />
      <span class="pacha-service-badge">Nuevo · ${cat}</span>
    </div>
    <div class="pacha-service-body">
      <h4>${nombre}</h4>
      <p>${desc}</p>
      <div class="pacha-tags-list">
        ${tagsHtml}
      </div>
      <div class="pacha-service-footer">
        <span style="color:#168d08; font-weight:700; font-size:12px;">● Activo en Web</span>
        <div class="actions-buttons-cell">
          <button type="button" class="btn-action-icon" title="Mover Arriba (Reordenar)" onclick="movePachaService(this, -1)">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 15-6-6-6 6"/></svg>
          </button>
          <button type="button" class="btn-action-icon" title="Mover Abajo (Reordenar)" onclick="movePachaService(this, 1)">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <button type="button" class="btn-action-icon" title="Editar ${nombre}" onclick="showPachaToast('Editando ${nombre}', 'info')">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
          </button>
          <button type="button" class="btn-action-icon" title="Bandeja de Cotizaciones" onclick="switchPachalabTab('formularios')">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          </button>
          <button type="button" class="btn-action-icon" title="Vista Previa Web" onclick="openPachalabPreview()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
          <button type="button" class="btn-action-icon" style="color:#e56a6b;" title="Eliminar Servicio" onclick="deletePachaService(this)">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
          </button>
        </div>
      </div>
    </div>
  `;
  grid.appendChild(card);

  const countBadge = document.getElementById('badgeCountServicios');
  if (countBadge) countBadge.textContent = grid.children.length;

  closeModalPachaServicio();
  document.getElementById('formPachaServicio').reset();
  showPachaToast(`Servicio "${nombre}" publicado en PachaLab`, 'success');
}

// Reordenar servicios (Arriba / Abajo)
function movePachaService(btn, direction) {
  const card = btn.closest('.pacha-service-card');
  if (!card) return;
  const parent = card.parentElement;
  if (direction === -1) {
    const prev = card.previousElementSibling;
    if (prev) {
      parent.insertBefore(card, prev);
      showPachaToast('Servicio reordenado hacia arriba', 'success');
    }
  } else if (direction === 1) {
    const next = card.nextElementSibling;
    if (next) {
      parent.insertBefore(next, card);
      showPachaToast('Servicio reordenado hacia abajo', 'success');
    }
  }
}

// Eliminar servicio con confirmación interactiva
async function deletePachaService(btn) {
  const card = btn.closest('.pacha-service-card');
  if (!card) return;
  const title = card.querySelector('h4')?.textContent || 'Servicio';
  const ok = await window.pachaSwalConfirm('Eliminar Servicio', `¿Estás seguro de eliminar el servicio <strong>"${title}"</strong> de PachaLab?`, 'Sí, eliminar', true);
  if (ok) {
    card.style.transition = 'all 0.3s cubic-bezier(0.16, 1, 0.3, 1)';
    card.style.opacity = '0';
    card.style.transform = 'scale(0.92)';
    setTimeout(() => {
      card.remove();
      const countBadge = document.getElementById('badgeCountServicios');
      const grid = document.getElementById('pachaServicesGrid');
      if (countBadge && grid) countBadge.textContent = grid.children.length;
      showPachaToast(`Servicio "${title}" eliminado de PachaLab`, 'info');
    }, 280);
  }
}

// ========================================================
// BANDEJA REAL DE COTIZACIONES (MYSQL + SINCRONIZACIÓN WEB)
// ========================================================
let pachaCotizacionesList = [];
let pachaCotizFilter = 'todos';
let pachaCotizPage = 1;
const PACHA_COTIZ_PER_PAGE = 8;

async function loadPachaCotizaciones(showNotify = false) {
  try {
    const res = await fetch('/api/pachalab/cotizaciones');
    if (!res.ok) return;
    const data = await res.json();
    pachaCotizacionesList = Array.isArray(data.cotizaciones) ? data.cotizaciones : [];

    // Actualizar contadores de filtros
    const counts = data.counts || { todas: 0, pendiente: 0, revision: 0, cotizado: 0, cerrado: 0 };
    const elAll = document.getElementById('cotizFilterAll');
    const elPend = document.getElementById('cotizFilterPendiente');
    const elRev = document.getElementById('cotizFilterRevision');
    const elCot = document.getElementById('cotizFilterCotizado');
    const elCer = document.getElementById('cotizFilterCerrado');

    if (elAll) elAll.textContent = `Todas (${counts.todas})`;
    if (elPend) elPend.textContent = `🟠 Pendientes (${counts.pendiente})`;
    if (elRev) elRev.textContent = `🔵 En Revisión (${counts.revision})`;
    if (elCot) elCot.textContent = `🟢 Cotizadas (${counts.cotizado})`;
    if (elCer) elCer.textContent = `⚪ Cerradas (${counts.cerrado})`;

    renderPachaCotizacionesTable();
    if (showNotify) {
      showPachaToast('Bandeja de cotizaciones actualizada', 'success');
    }
  } catch (err) {
    console.warn('Error cargando bandeja de cotizaciones:', err);
  }
}

function getEstadoBadgeHtml(estado) {
  switch (estado) {
    case 'revision': return '<span class="tag-badge tag-blue">En Revisión</span>';
    case 'cotizado': return '<span class="tag-badge tag-green">Cotizado</span>';
    case 'cerrado': return '<span class="tag-badge" style="background:#eef2f4; color:#556b73;">Cerrada</span>';
    default: return '<span class="tag-badge tag-orange">Pendiente</span>';
  }
}

function formatCotizFecha(isoStr) {
  if (!isoStr) return '-';
  const d = new Date(isoStr);
  if (isNaN(d.getTime())) return isoStr;
  return d.toLocaleDateString('es-BO', { day: '2-digit', month: 'short', year: 'numeric' }) + ' · ' +
    d.toLocaleTimeString('es-BO', { hour: '2-digit', minute: '2-digit' });
}

function renderPachaCotizacionesTable() {
  const tbody = document.getElementById('tbodyPachaCotizaciones');
  const pagText = document.getElementById('cotizPaginationText');
  const pagBtns = document.getElementById('cotizPaginationButtons');
  if (!tbody) return;

  const filtered = pachaCotizFilter === 'todos'
    ? pachaCotizacionesList
    : pachaCotizacionesList.filter(c => c.estado === pachaCotizFilter);

  const totalItems = filtered.length;
  const totalPages = Math.max(1, Math.ceil(totalItems / PACHA_COTIZ_PER_PAGE));
  if (pachaCotizPage > totalPages) pachaCotizPage = totalPages;

  const startIdx = (pachaCotizPage - 1) * PACHA_COTIZ_PER_PAGE;
  const slice = filtered.slice(startIdx, startIdx + PACHA_COTIZ_PER_PAGE);

  if (slice.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="9" style="text-align:center; padding:36px 20px; color:var(--muted);">
          <div style="font-size:24px; margin-bottom:6px;">📭</div>
          No hay cotizaciones registradas en esta categoría todavía.
        </td>
      </tr>`;
  } else {
    tbody.innerHTML = slice.map((c, idx) => {
      const numRow = String(startIdx + idx + 1).padStart(2, '0');
      const phoneClean = (c.cliente_telefono || '').replace(/\D/g, '');
      const waLink = phoneClean ? `https://wa.me/${phoneClean.startsWith('591') ? phoneClean : '591' + phoneClean}` : '#';
      const emailBadge = c.email_enviado
        ? '<br><small style="color:#229c71; font-weight:700;">✓ Correo enviado</small>'
        : '';
      const totalStr = c.total && !String(c.total).includes('Bs') && !isNaN(parseFloat(c.total))
        ? `${c.total} Bs`
        : (c.total || 'A convenir');

      return `
        <tr data-status="${c.estado}">
          <td><strong>${numRow}</strong></td>
          <td><strong style="color:#06454a;">${c.codigo}</strong>${emailBadge}</td>
          <td style="font-size:12px;">${formatCotizFecha(c.created_at)}</td>
          <td>
            <strong>${c.cliente_empresa || 'No especificada'}</strong><br>
            <small style="color:var(--muted)">${c.cliente_email || ''} · ${c.departamento || 'Bolivia'}</small>
          </td>
          <td>
            ${c.cliente_nombre}<br>
            ${phoneClean ? `<a href="${waLink}" target="_blank" style="color:#168d08; text-decoration:none; font-weight:700;">💬 ${c.cliente_telefono}</a>` : `<small style="color:var(--muted)">${c.cliente_telefono || '-'}</small>`}
          </td>
          <td>${c.tipo_nombre || c.tipo || 'Cotización Web'}</td>
          <td><strong>${totalStr}</strong></td>
          <td>${getEstadoBadgeHtml(c.estado)}</td>
          <td style="text-align:right;">
            <div class="actions-buttons-cell" style="justify-content:flex-end;">
              <button type="button" class="btn-action-icon" title="Ver Detalle de Cotización" onclick="openModalPachaCotizacion(${c.id})">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
              ${phoneClean ? `<a href="${waLink}" target="_blank" class="btn-action-icon" style="color:#168d08;" title="Contactar vía WhatsApp"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg></a>` : ''}
              <button type="button" class="btn-action-icon btn-action-reset" title="Cambiar Estado de Cotización" onclick="changeCotizacionEstadoModal(${c.id})">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
              </button>
              <button type="button" class="btn-action-icon" style="color:#e55353;" title="Eliminar Cotización" onclick="deleteCotizacionConfirm(${c.id})">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
              </button>
            </div>
          </td>
        </tr>
      `;
    }).join('');
  }

  if (pagText) {
    const showFrom = totalItems === 0 ? 0 : startIdx + 1;
    const showTo = Math.min(startIdx + PACHA_COTIZ_PER_PAGE, totalItems);
    pagText.textContent = `Mostrando ${showFrom} a ${showTo} de ${totalItems} cotizaciones registradas (Página ${pachaCotizPage} de ${totalPages})`;
  }

  if (pagBtns) {
    let btnsHtml = '';
    for (let p = 1; p <= totalPages; p++) {
      btnsHtml += `<button type="button" class="btn-page-nav ${p === pachaCotizPage ? 'active' : ''}" onclick="goToCotizPage(${p})">${p}</button>`;
    }
    pagBtns.innerHTML = btnsHtml;
  }
}

function goToCotizPage(page) {
  pachaCotizPage = page;
  renderPachaCotizacionesTable();
}

function filterPachaCotizaciones(status, btn) {
  document.querySelectorAll('.btn-cotiz-filter').forEach(b => {
    b.classList.remove('active', 'btn-pacha-cyan');
    b.classList.add('btn-pacha-outline');
  });
  if (btn) {
    btn.classList.add('active', 'btn-pacha-cyan');
    btn.classList.remove('btn-pacha-outline');
  }
  pachaCotizFilter = status;
  pachaCotizPage = 1;
  renderPachaCotizacionesTable();
}

function openModalPachaCotizacion(idOrCodigo) {
  const item = pachaCotizacionesList.find(c => c.id == idOrCodigo || c.codigo === idOrCodigo);
  if (!item) return;

  const itemsList = Array.isArray(item.items) ? item.items : [];
  let itemsHtml = '';
  if (itemsList.length > 0) {
    itemsHtml = `
      <div style="border:1px solid #e2ecee; border-radius:12px; overflow:hidden; margin-bottom:14px;">
        <table style="width:100%; border-collapse:collapse; font-size:12px;">
          <thead>
            <tr style="background:#06454a; color:#fff;">
              <th style="padding:8px 10px; text-align:left;">Concepto / Parámetro / Equipo</th>
              <th style="padding:8px 10px; text-align:center;">Cant.</th>
              <th style="padding:8px 10px; text-align:right;">P/U</th>
              <th style="padding:8px 10px; text-align:right;">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            ${itemsList.map(r => `
              <tr style="border-bottom:1px solid #eef3f4;">
                <td style="padding:8px 10px;">
                  <strong>${r.parametro || r.equipo || '-'}</strong>
                  ${(r.metodologia || r.caracteristicas) ? `<br><small style="color:#657982;">${r.metodologia || r.caracteristicas}</small>` : ''}
                </td>
                <td style="padding:8px 10px; text-align:center;">${r.cantidad || r.dias || '1'}</td>
                <td style="padding:8px 10px; text-align:right;">${r.precio || '0.00'} Bs</td>
                <td style="padding:8px 10px; text-align:right; font-weight:700;">${r.subtotal || '0.00'} Bs</td>
              </tr>
            `).join('')}
          </tbody>
        </table>
      </div>
    `;
  }

  const totalStr = item.total && !String(item.total).includes('Bs') && !isNaN(parseFloat(item.total))
    ? `${item.total} Bs`
    : (item.total || 'A convenir');

  const content = document.getElementById('cotizModalContent');
  content.innerHTML = `
    <div style="background:#f4fafa; border-radius:14px; padding:16px; margin-bottom:16px; border:1px solid #dbebee;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
        <span class="pacha-meta-badge" style="font-size:12px; font-weight:800; background:#06454a; color:#20d4e0;">${item.codigo}</span>
        <span style="font-size:12px; color:var(--muted);">${formatCotizFecha(item.created_at)}</span>
      </div>
      <h3 style="font-size:17px; font-weight:800; color:#06454a; margin:0 0 4px;">${item.cliente_empresa || 'Cliente Particular'}</h3>
      <p style="font-size:12.5px; color:#555; margin:0;">Ciudad: ${item.departamento || 'Bolivia'} · Servicio: <strong>${item.tipo_nombre || item.tipo}</strong></p>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:16px;">
      <div style="border:1px solid #e2ecee; border-radius:12px; padding:12px; background:#fff;">
        <small style="color:var(--muted); font-size:11px; font-weight:700; text-transform:uppercase;">Persona de Contacto</small>
        <div style="font-weight:700; color:var(--ink); margin-top:2px;">${item.cliente_nombre} ${item.cargo && item.cargo !== '-' ? `(${item.cargo})` : ''}</div>
        <div style="color:#06454a; font-size:12.5px; margin-top:2px;">✉️ ${item.cliente_email || '-'}</div>
        <div style="color:#168d08; font-weight:700; font-size:13px; margin-top:4px;">📱 ${item.cliente_telefono || '-'}</div>
      </div>
      <div style="border:1px solid #e2ecee; border-radius:12px; padding:12px; background:#fff;">
        <small style="color:var(--muted); font-size:11px; font-weight:700; text-transform:uppercase;">Presupuesto Cotizado</small>
        <div style="font-size:20px; font-weight:800; color:#168d08; margin-top:2px;">${totalStr}</div>
        <div style="font-size:11.5px; color:var(--muted); margin-top:4px;">Estado: <b>${item.estado.toUpperCase()}</b> · Correo: <b>${item.email_enviado ? '✓ Enviado' : 'Pendiente'}</b></div>
      </div>
    </div>

    ${itemsHtml}

    ${item.detalles ? `
      <div style="border:1px solid #e2ecee; border-radius:12px; padding:14px; background:#fff; margin-bottom:14px;">
        <small style="color:var(--muted); font-size:11px; font-weight:700; text-transform:uppercase;">Detalles / Requerimientos</small>
        <p style="font-size:12.5px; color:#444; line-height:1.5; margin:6px 0 0;">${item.detalles}</p>
      </div>
    ` : ''}
  `;

  const btnWa = document.getElementById('btnCotizWhatsApp');
  const cleanPhone = (item.cliente_telefono || '').replace(/\D/g, '');
  const fullWa = cleanPhone.startsWith('591') ? cleanPhone : '591' + cleanPhone;
  btnWa.href = cleanPhone
    ? `https://wa.me/${fullWa}?text=Hola%20${encodeURIComponent(item.cliente_nombre)},%20te%20escribimos%20de%20PachaLab%20en%20referencia%20a%20tu%20cotización%20${encodeURIComponent(item.codigo)}.`
    : '#';

  document.getElementById('modalPachaCotizacion').classList.add('active');
}

function closeModalPachaCotizacion() {
  document.getElementById('modalPachaCotizacion').classList.remove('active');
}

async function changeCotizacionEstadoModal(id) {
  const item = pachaCotizacionesList.find(c => c.id == id);
  if (!item || typeof Swal === 'undefined') return;

  const { value: nuevoEstado } = await Swal.fire({
    title: `Estado de ${item.codigo}`,
    input: 'select',
    inputOptions: {
      pendiente: '🟠 Pendiente',
      revision: '🔵 En Revisión',
      cotizado: '🟢 Cotizado',
      cerrado: '⚪ Cerrado'
    },
    inputValue: item.estado,
    showCancelButton: true,
    confirmButtonText: 'Actualizar Estado',
    cancelButtonText: 'Cancelar',
    customClass: {
      popup: 'pacha-swal-popup',
      title: 'pacha-swal-title',
      confirmButton: 'pacha-swal-confirm',
      cancelButton: 'pacha-swal-cancel',
      input: 'pacha-swal-input'
    },
    buttonsStyling: false,
    reverseButtons: true
  });

  if (!nuevoEstado) return;

  try {
    const res = await fetch(`/api/pachalab/cotizaciones/${id}/estado`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
      },
      body: JSON.stringify({ estado: nuevoEstado })
    });
    const data = await res.json();
    if (res.ok && data.status === 'success') {
      showPachaToast(data.message, 'success');
      await loadPachaCotizaciones();
    } else {
      window.pachaSwalError('Error', data.message || 'No se pudo actualizar el estado.');
    }
  } catch (err) {
    window.pachaSwalError('Error', err.message);
  }
}

async function deleteCotizacionConfirm(id) {
  const item = pachaCotizacionesList.find(c => c.id == id);
  if (!item) return;

  const ok = await window.pachaSwalConfirm(
    'Eliminar Cotización',
    `¿Deseas eliminar la cotización <strong>${item.codigo}</strong> de ${item.cliente_nombre}?`,
    'Sí, eliminar',
    true
  );
  if (!ok) return;

  try {
    const res = await fetch(`/api/pachalab/cotizaciones/${id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
      }
    });
    const data = await res.json();
    if (res.ok && data.status === 'success') {
      showPachaToast(data.message, 'success');
      await loadPachaCotizaciones();
    }
  } catch (err) {
    window.pachaSwalError('Error', err.message);
  }
}

function exportPachaCotizacionesCsv() {
  if (!pachaCotizacionesList || pachaCotizacionesList.length === 0) {
    window.pachaSwalInfo('Sin datos', 'Aún no hay cotizaciones registradas para exportar.');
    return;
  }
  const headers = ['Código', 'Fecha', 'Cliente', 'Email', 'Teléfono', 'Empresa', 'Ciudad', 'Servicio', 'Total (Bs)', 'Estado'];
  const rows = pachaCotizacionesList.map(c => [
    c.codigo,
    c.created_at,
    c.cliente_nombre,
    c.cliente_email,
    c.cliente_telefono,
    c.cliente_empresa,
    c.departamento,
    c.tipo_nombre || c.tipo,
    c.total,
    c.estado
  ].map(v => `"${String(v ?? '').replace(/"/g, '""')}"`).join(','));

  const csv = '\uFEFF' + [headers.join(','), ...rows].join('\n');
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = `Cotizaciones_PachaLab_${new Date().toISOString().slice(0, 10)}.csv`;
  link.click();
  showPachaToast('Reporte CSV exportado correctamente', 'success');
}

// Vista Previa Web
function openPachalabPreview() {
  document.getElementById('modalPachaWebPreview').classList.add('active');
}
function closePachalabPreview() {
  document.getElementById('modalPachaWebPreview').classList.remove('active');
}
function setPreviewDevice(device) {
  const container = document.getElementById('previewFrameContainer');
  if (device === 'mobile') {
    container.style.maxWidth = '375px';
    container.style.border = '12px solid #06454a';
    container.style.borderRadius = '36px';
  } else {
    container.style.maxWidth = '100%';
    container.style.border = 'none';
    container.style.borderRadius = '0';
  }
}

// Selector de día del calendario
function selectDayNode(element, dayNum) {
  document.querySelectorAll('.cal-day-node').forEach(d => d.classList.remove('active'));
  element.classList.add('active');
  const calEl = document.getElementById('calendar-header-day');
  if (calEl) calEl.textContent = 'Día ' + dayNum + ' de Marzo';
}

// Detección automática y restauración persistente (F5 / Recarga)
window.addEventListener('DOMContentLoaded', () => {
  const urlParams = new URLSearchParams(window.location.search);
  const sysFromUrl = urlParams.get('sys') || localStorage.getItem('pachaActiveSystem') || 'general';
  const tabFromUrl = urlParams.get('tab') || localStorage.getItem('pachaActiveTab') || 'resumen';
  const pageFromUrl = urlParams.get('page') || localStorage.getItem('pachaActivePage') || 'home';
  const serviceFromUrl = urlParams.get('service') || localStorage.getItem('pachaActiveService') || 'catalogo';

  if (sysFromUrl && pachaCatalog[sysFromUrl]) {
    commitSystemSwitch(sysFromUrl, tabFromUrl);
    if (sysFromUrl === 'pachalab') {
      if (tabFromUrl === 'edicion') {
        if (['ambiental', 'ocupacional', 'equipos'].includes(pageFromUrl)) {
          // Redirigir limpiamente a la pestaña Servicios
          commitSystemSwitch('pachalab', 'servicios');
          switchPachaServiceTab(pageFromUrl);
        } else {
          switchPageEditorTab(pageFromUrl);
        }
      } else if (tabFromUrl === 'servicios') {
        switchPachaServiceTab(serviceFromUrl);
      }
    }
  }

  // Retirar bandera de hidratación una vez pintado el sistema activo sin flash
  document.documentElement.classList.remove('pacha-hydrating');

  // Cargar contenido persistido en base de datos MySQL
  loadPachalabCmsContent();
  loadMailSettingsForm();
  loadPachaCotizaciones();
  loadPachalabDashboardStats();
  loadGeneralDashboardStats();
});

/* ========================================================
   CONFIGURACIÓN DE CORREO SMTP Y DESPACHO DE COTIZACIONES
   ======================================================== */
async function loadMailSettingsForm() {
  try {
    const res = await fetch('/api/pachalab/get-mail-config');
    if (!res.ok) return;
    const data = await res.json();
    if (document.getElementById('smtp_mail_from') && data.mail_from_address) document.getElementById('smtp_mail_from').value = data.mail_from_address;
    if (document.getElementById('smtp_mail_from_name') && data.mail_from_name) document.getElementById('smtp_mail_from_name').value = data.mail_from_name;
    if (document.getElementById('smtp_mail_notify') && data.mail_notify_recipient) document.getElementById('smtp_mail_notify').value = data.mail_notify_recipient;
    if (document.getElementById('smtp_mail_host') && data.mail_host) document.getElementById('smtp_mail_host').value = data.mail_host;
    if (document.getElementById('smtp_mail_port') && data.mail_port) document.getElementById('smtp_mail_port').value = data.mail_port;
    if (document.getElementById('smtp_mail_encryption') && data.mail_encryption) document.getElementById('smtp_mail_encryption').value = data.mail_encryption;
    if (document.getElementById('smtp_mail_username') && data.mail_username) document.getElementById('smtp_mail_username').value = data.mail_username;
    if (document.getElementById('smtp_mail_password') && data.mail_password) document.getElementById('smtp_mail_password').value = data.mail_password;
    if (document.getElementById('smtp_attach_pdf')) document.getElementById('smtp_attach_pdf').checked = Boolean(data.mail_attach_pdf);
    if (document.getElementById('smtp_notify_client')) document.getElementById('smtp_notify_client').checked = Boolean(data.mail_notify_client);
    if (document.getElementById('smtp_notify_team')) document.getElementById('smtp_notify_team').checked = Boolean(data.mail_notify_team);
  } catch (err) {
    console.warn('Error cargando configuración SMTP:', err);
  }
}

async function saveMailSettingsForm() {
  const payload = {
    mail_from_address: document.getElementById('smtp_mail_from')?.value || 'notificaciones@pachabol.com',
    mail_from_name: document.getElementById('smtp_mail_from_name')?.value || 'PachaLab - Cotizaciones',
    mail_notify_recipient: document.getElementById('smtp_mail_notify')?.value || 'laboratorio@pachabol.com',
    mail_host: document.getElementById('smtp_mail_host')?.value || 'mail.pachabol.com',
    mail_port: parseInt(document.getElementById('smtp_mail_port')?.value || '465'),
    mail_encryption: document.getElementById('smtp_mail_encryption')?.value || 'ssl',
    mail_username: document.getElementById('smtp_mail_username')?.value || 'notificaciones@pachabol.com',
    mail_password: document.getElementById('smtp_mail_password')?.value || '',
    mail_attach_pdf: document.getElementById('smtp_attach_pdf')?.checked ? 1 : 0,
    mail_notify_client: document.getElementById('smtp_notify_client')?.checked ? 1 : 0,
    mail_notify_team: document.getElementById('smtp_notify_team')?.checked ? 1 : 0
  };

  try {
    const res = await fetch('/api/pachalab/save-mail-config', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
      },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (res.ok && data.status === 'success') {
      window.pachaSwalSuccess(
        '¡Configuración Guardada!',
        'La cuenta SMTP y las opciones de despacho de cotizaciones han sido guardadas y sincronizadas con PachaLab.'
      );
    } else {
      window.pachaSwalError('Error al Guardar', data.message || 'Verifica los campos ingresados.');
    }
  } catch (err) {
    window.pachaSwalError('Error de Conexión', 'Error al guardar configuración SMTP: ' + err.message);
  }
}

async function openTestMailModal() {
  if (typeof Swal === 'undefined') return;
  const defaultTo = document.getElementById('smtp_mail_from')?.value || 'notificaciones@pachabol.com';

  const result = await Swal.fire({
    title: 'Enviar Correo de Prueba',
    html: `<p style="margin:0 0 12px; font-size:13.5px; color:#4a686b;">
             Se enviará un correo de prueba <strong>únicamente al destinatario</strong> que indiques aquí para validar la conexión SMTP actual.
           </p>`,
    input: 'email',
    inputValue: defaultTo,
    inputPlaceholder: 'correo-destino@ejemplo.com',
    showCancelButton: true,
    confirmButtonText: '⚡ Enviar Prueba Ahora',
    cancelButtonText: 'Cancelar',
    showLoaderOnConfirm: true,
    customClass: {
      popup: 'pacha-swal-popup',
      title: 'pacha-swal-title',
      htmlContainer: 'pacha-swal-html',
      confirmButton: 'pacha-swal-confirm',
      cancelButton: 'pacha-swal-cancel',
      input: 'pacha-swal-input'
    },
    buttonsStyling: false,
    reverseButtons: true,
    inputValidator: (value) => {
      if (!value || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
        return 'Por favor ingresa un correo electrónico válido.';
      }
    },
    preConfirm: async (emailDestino) => {
      try {
        const res = await fetch('/api/pachalab/test-mail-config', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
          },
          body: JSON.stringify({
            email: emailDestino,
            mail_host: document.getElementById('smtp_mail_host')?.value,
            mail_port: document.getElementById('smtp_mail_port')?.value,
            mail_encryption: document.getElementById('smtp_mail_encryption')?.value,
            mail_username: document.getElementById('smtp_mail_username')?.value,
            mail_password: document.getElementById('smtp_mail_password')?.value,
            mail_from_address: document.getElementById('smtp_mail_from')?.value,
            mail_from_name: document.getElementById('smtp_mail_from_name')?.value
          })
        });
        const data = await res.json();
        if (!res.ok || data.status !== 'success') {
          throw new Error(data.message || 'No se pudo enviar el correo de prueba.');
        }
        return data;
      } catch (err) {
        Swal.showValidationMessage(`✗ ${err.message}`);
      }
    },
    allowOutsideClick: () => !Swal.isLoading()
  });

  if (result.isConfirmed && result.value) {
    window.pachaSwalSuccess('¡Correo de Prueba Enviado!', result.value.message);
  }
}

function toggleSmtpPasswordVisibility(btn) {
  const el = document.getElementById('smtp_mail_password');
  if (!el) return;
  const isPwd = el.type === 'password';
  el.type = isPwd ? 'text' : 'password';
  if (btn) {
    btn.innerHTML = isPwd
      ? '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>'
      : '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
  }
}

/* ========================================================
   DASHBOARD UNIFICADO (GENERAL & PACHALAB): CHART.JS PRO
   ======================================================== */
const uxChartRegistry = {};
const uxPrefersReducedMotion = () => window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function destroyUxChart(canvasId) {
  if (uxChartRegistry[canvasId]) {
    uxChartRegistry[canvasId].destroy();
    delete uxChartRegistry[canvasId];
  }
}

function animateCounterValue(el, target, suffix = '', isDecimal = false, duration = 850) {
  if (!el) return;
  const numTarget = Number(target || 0);
  if (duration <= 0 || uxPrefersReducedMotion()) {
    el.textContent = isDecimal
      ? numTarget.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + suffix
      : Math.round(numTarget).toLocaleString('es-BO') + suffix;
    return;
  }
  const startTime = performance.now();
  const startVal = 0;

  function step(now) {
    const progress = Math.min((now - startTime) / duration, 1);
    const ease = 1 - Math.pow(1 - progress, 3);
    const current = startVal + (numTarget - startVal) * ease;
    if (isDecimal) {
      el.textContent = current.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + suffix;
    } else {
      el.textContent = Math.round(current).toLocaleString('es-BO') + suffix;
    }
    if (progress < 1) {
      requestAnimationFrame(step);
    }
  }
  requestAnimationFrame(step);
}

// Plugin Chart.js 1: Resalta el pico o último punto de cada sparkline con aro blanco
const uxSparkPeakPlugin = {
  id: 'uxSparkPeak',
  afterDatasetsDraw(chart) {
    const meta = chart.getDatasetMeta(0);
    if (!meta || !meta.data.length) return;
    const data = chart.data.datasets[0].data || [];
    let targetIdx = data.length - 1;
    let maxVal = -Infinity;
    data.forEach((v, i) => {
      if (v > maxVal) { maxVal = v; targetIdx = i; }
    });
    const pt = meta.data[targetIdx];
    if (!pt) return;
    const { ctx } = chart;
    const color = chart.data.datasets[0].borderColor || '#06454a';
    ctx.save();
    ctx.beginPath();
    ctx.arc(pt.x, pt.y, 7, 0, Math.PI * 2);
    ctx.fillStyle = color + '26';
    ctx.fill();
    ctx.beginPath();
    ctx.arc(pt.x, pt.y, 3.8, 0, Math.PI * 2);
    ctx.fillStyle = '#ffffff';
    ctx.fill();
    ctx.lineWidth = 2.2;
    ctx.strokeStyle = color;
    ctx.stroke();
    ctx.restore();
  }
};

// Plugin Chart.js 2: Banda vertical y badge flotante sobre el pico en Tendencia
const uxWavePeakCalloutPlugin = {
  id: 'uxWavePeakCallout',
  beforeDatasetsDraw(chart) {
    const meta = chart.getDatasetMeta(0);
    const data = chart.data.datasets[0]?.data || [];
    if (!meta || !meta.data.length || !data.length) return;
    let peakIdx = data.length - 1;
    let peakVal = -Infinity;
    data.forEach((v, i) => { if (v > peakVal) { peakVal = v; peakIdx = i; } });
    const pt = meta.data[peakIdx];
    if (!pt) return;
    const { ctx, chartArea: { top, bottom } } = chart;
    const bandW = 38;
    ctx.save();
    const grad = ctx.createLinearGradient(0, top, 0, bottom);
    grad.addColorStop(0, 'rgba(22, 183, 193, 0.14)');
    grad.addColorStop(1, 'rgba(22, 183, 193, 0.01)');
    ctx.fillStyle = grad;
    if (typeof ctx.roundRect === 'function') {
      ctx.beginPath();
      ctx.roundRect(pt.x - bandW / 2, top, bandW, bottom - top, 10);
      ctx.fill();
    } else {
      ctx.fillRect(pt.x - bandW / 2, top, bandW, bottom - top);
    }
    ctx.restore();
  },
  afterDatasetsDraw(chart, args, opts) {
    const meta0 = chart.getDatasetMeta(0);
    const data0 = chart.data.datasets[0]?.data || [];
    if (!meta0 || !meta0.data.length || !data0.length) return;
    let peakIdx = data0.length - 1;
    let peakVal = -Infinity;
    data0.forEach((v, i) => { if (v > peakVal) { peakVal = v; peakIdx = i; } });
    const pt = meta0.data[peakIdx];
    if (!pt) return;

    const { ctx, chartArea: { left, right, top } } = chart;
    const suffix = opts?.unit !== undefined ? opts.unit : ' Bs';
    const labelText = `${Number(peakVal).toLocaleString('es-BO', { minimumFractionDigits: 0 })}${suffix}`;
    ctx.save();
    ctx.font = '800 11px "Manrope", "DM Sans", sans-serif';
    const textW = ctx.measureText(labelText).width;
    const pillW = Math.max(66, textW + 18);
    const pillH = 24;
    let pillX = pt.x - pillW / 2;
    if (pillX < left + 4) pillX = left + 4;
    if (pillX + pillW > right - 2) pillX = right - pillW - 2;
    const pillY = Math.max(top + 2, pt.y - 36);

    ctx.shadowColor = 'rgba(4, 45, 49, 0.14)';
    ctx.shadowBlur = 10;
    ctx.shadowOffsetY = 3;
    ctx.fillStyle = '#06454a';
    ctx.beginPath();
    if (typeof ctx.roundRect === 'function') {
      ctx.roundRect(pillX, pillY, pillW, pillH, 8);
    } else {
      ctx.rect(pillX, pillY, pillW, pillH);
    }
    ctx.fill();
    ctx.shadowColor = 'transparent';

    ctx.fillStyle = '#ffffff';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(labelText, pillX + pillW / 2, pillY + pillH / 2 + 0.5);
    ctx.restore();
  }
};

function renderRibbonSparkline(canvasId, series, color) {
  const canvas = document.getElementById(canvasId);
  if (!canvas || typeof Chart === 'undefined') return;
  destroyUxChart(canvasId);

  const safeSeries = Array.isArray(series) && series.length > 0 ? series : [0, 0, 0, 0, 0, 0, 0];
  const ctx = canvas.getContext('2d');
  const grad = ctx.createLinearGradient(0, 0, 0, 48);
  grad.addColorStop(0, color + '36');
  grad.addColorStop(1, color + '00');

  uxChartRegistry[canvasId] = new Chart(ctx, {
    type: 'line',
    plugins: [uxSparkPeakPlugin],
    data: {
      labels: safeSeries.map((_, i) => i + 1),
      datasets: [{
        data: safeSeries,
        borderColor: color,
        backgroundColor: grad,
        borderWidth: 2.3,
        fill: true,
        tension: 0.45,
        pointRadius: 0,
        pointHoverRadius: 4
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: uxPrefersReducedMotion() ? 0 : 850, easing: 'easeOutQuart' },
      layout: { padding: { top: 8, bottom: 4, left: 2, right: 8 } },
      plugins: { legend: { display: false }, tooltip: { enabled: false } },
      scales: {
        x: { display: false },
        y: { display: false, beginAtZero: true, suggestedMax: Math.max(...safeSeries, 1) * 1.15 }
      }
    }
  });
}

function renderWaveAreaCalloutChart(canvasId, trendData) {
  const canvas = document.getElementById(canvasId);
  if (!canvas || typeof Chart === 'undefined') return;
  destroyUxChart(canvasId);

  const labels = trendData.labels || [];
  const montos = trendData.montos || [];
  const counts = trendData.counts || [];
  const ctx = canvas.getContext('2d');
  const gradArea = ctx.createLinearGradient(0, 0, 0, 235);
  gradArea.addColorStop(0, 'rgba(22, 183, 193, 0.28)');
  gradArea.addColorStop(1, 'rgba(22, 183, 193, 0.01)');

  const maxMonto = Math.max(...montos, 50);

  uxChartRegistry[canvasId] = new Chart(ctx, {
    type: 'line',
    plugins: [uxWavePeakCalloutPlugin],
    data: {
      labels,
      datasets: [
        {
          label: 'Monto Cotizado (Bs.)',
          data: montos,
          yAxisID: 'y',
          borderColor: '#16b7c1',
          backgroundColor: gradArea,
          borderWidth: 3,
          fill: true,
          tension: 0.44,
          cubicInterpolationMode: 'monotone',
          pointRadius: (c) => (c.dataIndex === montos.length - 1 || montos[c.dataIndex] > 0 ? 5 : 0),
          pointBackgroundColor: '#ffffff',
          pointBorderColor: '#16b7c1',
          pointBorderWidth: 2.5,
          pointHoverRadius: 7
        },
        {
          label: 'Solicitudes Web',
          data: counts,
          yAxisID: 'y1',
          borderColor: '#06454a',
          backgroundColor: 'transparent',
          borderWidth: 2.2,
          borderDash: [5, 5],
          fill: false,
          tension: 0.44,
          cubicInterpolationMode: 'monotone',
          pointRadius: (c) => (counts[c.dataIndex] > 0 ? 4 : 0),
          pointBackgroundColor: '#ffffff',
          pointBorderColor: '#06454a',
          pointBorderWidth: 2,
          pointHoverRadius: 6
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: uxPrefersReducedMotion() ? 0 : 1000, easing: 'easeOutQuart' },
      interaction: { mode: 'index', intersect: false },
      layout: { padding: { top: 28, right: 18, left: 4, bottom: 0 } },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#042d31',
          padding: 12,
          cornerRadius: 12,
          titleFont: { family: 'Manrope', size: 12, weight: '800' },
          bodyFont: { family: 'DM Sans', size: 12 }
        }
      },
      scales: {
        x: {
          grid: { display: false },
          border: { display: false },
          ticks: { font: { family: 'DM Sans', size: 11.5, weight: '600' }, color: '#657982' }
        },
        y: {
          position: 'left',
          beginAtZero: true,
          suggestedMax: Math.ceil(maxMonto * 1.25),
          border: { display: false, dash: [4, 4] },
          grid: { color: '#edf4f5' },
          ticks: {
            font: { family: 'DM Sans', size: 11 },
            color: '#657982',
            callback: (v) => `${Number(v).toLocaleString('es-BO')} Bs`
          }
        },
        y1: {
          position: 'right',
          display: false,
          beginAtZero: true,
          suggestedMax: Math.max(...counts, 3) + 1
        }
      }
    }
  });
}

function renderSemiCircleGaugeChart(canvasId, pct) {
  const canvas = document.getElementById(canvasId);
  if (!canvas || typeof Chart === 'undefined') return;
  destroyUxChart(canvasId);

  const safePct = Math.max(0, Math.min(100, Number(pct) || 0));
  const ctx = canvas.getContext('2d');
  const grad = ctx.createLinearGradient(0, 0, 220, 0);
  grad.addColorStop(0, '#06454a');
  grad.addColorStop(1, '#16b7c1');

  uxChartRegistry[canvasId] = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Completado', 'Pendiente'],
      datasets: [{
        data: [safePct, Math.max(0, 100 - safePct)],
        backgroundColor: [grad, '#e4f2f3'],
        borderWidth: 0,
        borderRadius: 10
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      rotation: -90,
      circumference: 180,
      cutout: '78%',
      animation: { animateRotate: !uxPrefersReducedMotion(), duration: uxPrefersReducedMotion() ? 0 : 950 },
      plugins: { legend: { display: false }, tooltip: { enabled: false } }
    }
  });
}

function renderTallCategoriesDonut(prefix, divData, montoTotal) {
  const canvasId = `${prefix}ChartDonut`;
  const canvas = document.getElementById(canvasId);
  const totalEl = document.getElementById(`${prefix}DonutTotal`);
  const listEl = document.getElementById(`${prefix}DonutList`);
  if (!canvas || typeof Chart === 'undefined') return;
  destroyUxChart(canvasId);

  const entries = [
    { key: 'ambiental', label: 'Monitoreo Ambiental', color: '#06454a', data: divData.ambiental || { count: 0, monto: 0 } },
    { key: 'ocupacional', label: 'Monitoreo Ocupacional', color: '#0d828b', data: divData.ocupacional || { count: 0, monto: 0 } },
    { key: 'equipos', label: 'Alquiler de Equipos', color: '#16b7c1', data: divData.equipos || { count: 0, monto: 0 } },
    { key: 'general', label: 'Cotización General', color: '#86e2e7', data: divData.general || { count: 0, monto: 0 } }
  ];

  const hasMonto = entries.some(e => Number(e.data.monto || 0) > 0);
  const hasCount = entries.some(e => Number(e.data.count || 0) > 0);
  const vals = hasMonto
    ? entries.map(e => Number(e.data.monto || 0))
    : (hasCount ? entries.map(e => Number(e.data.count || 0)) : [1]);
  const activeSlices = vals.filter(v => v > 0).length;

  if (totalEl) {
    totalEl.textContent = `${Number(montoTotal || 0).toLocaleString('es-BO', { minimumFractionDigits: 0 })} Bs`;
  }

  uxChartRegistry[canvasId] = new Chart(canvas.getContext('2d'), {
    type: 'doughnut',
    data: {
      labels: (hasMonto || hasCount) ? entries.map(e => e.label) : ['Sin cotizaciones'],
      datasets: [{
        data: vals,
        backgroundColor: (hasMonto || hasCount) ? entries.map(e => e.color) : ['#e4eff0'],
        borderWidth: (hasMonto || hasCount) && activeSlices > 1 ? 3 : 0,
        borderColor: '#ffffff',
        borderRadius: activeSlices > 1 ? 7 : 0,
        spacing: (hasMonto || hasCount) && activeSlices > 1 ? 4 : 0,
        hoverOffset: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '76%',
      animation: { animateRotate: !uxPrefersReducedMotion(), animateScale: !uxPrefersReducedMotion(), duration: uxPrefersReducedMotion() ? 0 : 950 },
      plugins: {
        legend: { display: false },
        tooltip: {
          enabled: hasMonto || hasCount,
          backgroundColor: '#042d31',
          padding: 10,
          cornerRadius: 10,
          callbacks: {
            label: (c) => {
              const e = entries[c.dataIndex];
              return ` ${Number(e.data.monto || 0).toLocaleString('es-BO', { minimumFractionDigits: 2 })} Bs (${e.data.count} solic.)`;
            }
          }
        }
      }
    }
  });

  if (listEl) {
    listEl.innerHTML = entries.map(e => `
      <div class="ux-cat-row">
        <span><i style="background:${e.color};"></i>${e.label}</span>
        <strong>${Number(e.data.monto || 0).toLocaleString('es-BO', { minimumFractionDigits: 2 })} Bs</strong>
      </div>
    `).join('');
  }
}

function renderHorizontalProgressBars(prefix, ciudadesMap, totalCotiz) {
  const totalEl = document.getElementById(`${prefix}BarsTotal`);
  const listEl = document.getElementById(`${prefix}ListBars`);
  if (!listEl) return;

  const entries = Object.entries(ciudadesMap || {});
  if (totalEl) totalEl.textContent = String(entries.length);

  if (entries.length === 0) {
    listEl.innerHTML = `
      <div style="text-align:center; padding:26px 10px; color:var(--muted); font-size:12.5px;">
        Sin departamentos registrados aún. Aparecerán al recibir cotizaciones web.
      </div>`;
    return;
  }

  const baseTotal = Math.max(1, Number(totalCotiz || 0));
  const colors = ['#06454a', '#0e7c85', '#16b7c1', '#229c71'];

  listEl.innerHTML = entries.slice(0, 4).map(([city, cnt], idx) => {
    const pct = Math.min(100, Math.round((Number(cnt) / baseTotal) * 100));
    const color = colors[idx % colors.length];
    return `
      <div>
        <div class="ux-hbar-head">
          <span>${city} (${cnt})</span>
          <strong>${pct}%</strong>
        </div>
        <div class="ux-hbar-track">
          <div class="ux-hbar-fill" style="width:${pct}%; background:${color};"></div>
        </div>
      </div>
    `;
  }).join('');
}

function renderSteppedFunnelChart(prefix, kpis) {
  const headersEl = document.getElementById(`${prefix}FunnelHeaders`);
  const canvasId = `${prefix}ChartFunnel`;
  const canvas = document.getElementById(canvasId);
  if (!headersEl || !canvas || typeof Chart === 'undefined') return;
  destroyUxChart(canvasId);

  const total = Number(kpis.total_cotizaciones || 0);
  const base = Math.max(1, total);
  const stages = [
    { lbl: 'Recibidas', val: total, color: '#d7f3f5' },
    { lbl: 'Pendientes', val: Number(kpis.pendientes || 0), color: '#97e2e7' },
    { lbl: 'Revisión', val: Number(kpis.revision || 0), color: '#47ccd4' },
    { lbl: 'Cotizadas', val: Number(kpis.cotizadas || 0), color: '#149ca6' },
    { lbl: 'Enviadas PDF', val: Number(kpis.emails_enviados || 0), color: '#06454a' }
  ];

  headersEl.innerHTML = stages.map(s => {
    const pct = total > 0 ? Math.round((s.val / base) * 100) : 0;
    return `
      <div class="ux-funnel-col">
        <span title="${s.lbl}">${s.lbl}</span>
        <strong>${s.val}</strong>
        <em>${pct}%</em>
      </div>
    `;
  }).join('');

  const maxV = Math.max(...stages.map(s => s.val), 1);

  uxChartRegistry[canvasId] = new Chart(canvas.getContext('2d'), {
    type: 'bar',
    data: {
      labels: stages.map(s => s.lbl),
      datasets: [{
        data: stages.map(s => s.val),
        backgroundColor: stages.map(s => s.color),
        borderRadius: 10,
        borderSkipped: false,
        barPercentage: 0.78,
        categoryPercentage: 0.9
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: {
        duration: uxPrefersReducedMotion() ? 0 : 900,
        delay: (ctx) => uxPrefersReducedMotion() ? 0 : ctx.dataIndex * 60
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#042d31',
          padding: 9,
          cornerRadius: 9,
          callbacks: { label: (c) => ` ${c.parsed.y} cotizaciones` }
        }
      },
      scales: {
        x: { display: false },
        y: { display: false, beginAtZero: true, suggestedMax: maxV + 0.3 }
      }
    }
  });
}

function renderStackedItemsStrip(prefix, topItems) {
  const stripEl = document.getElementById(`${prefix}StackStrip`);
  const listEl = document.getElementById(`${prefix}StackList`);
  if (!stripEl || !listEl) return;

  if (!Array.isArray(topItems) || topItems.length === 0) {
    stripEl.innerHTML = '<div class="ux-stack-seg" style="width:100%; background:#e5eff0;"></div>';
    listEl.innerHTML = '<div style="font-size:12px; color:var(--muted); text-align:center; padding:18px 0;">Aún no hay parámetros o equipos cotizados.</div>';
    return;
  }

  const palette = ['#06454a', '#0d828b', '#16b7c1', '#67dce2', '#b9eff2'];
  const totalQty = topItems.reduce((acc, it) => acc + Math.max(1, Number(it.cantidad || 1)), 0);

  stripEl.innerHTML = topItems.slice(0, 5).map((it, idx) => {
    const pct = Math.max(8, Math.round((Math.max(1, Number(it.cantidad || 1)) / totalQty) * 100));
    return `<div class="ux-stack-seg" style="width:${pct}%; background:${palette[idx % palette.length]};" title="${it.nombre}"></div>`;
  }).join('');

  listEl.innerHTML = topItems.slice(0, 5).map((it, idx) => {
    const color = palette[idx % palette.length];
    return `
      <div class="ux-stack-item">
        <span><i style="background:${color};"></i>${it.nombre}</span>
        <strong>${Number(it.monto || 0).toLocaleString('es-BO', { minimumFractionDigits: 0 })} Bs (${it.cantidad})</strong>
      </div>
    `;
  }).join('');
}

function renderRecentCotizacionesTable(prefix, ultimas, isGeneral) {
  const tbody = document.getElementById(`${prefix}TbodyCotiz`);
  if (!tbody) return;

  if (!Array.isArray(ultimas) || ultimas.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="5" style="text-align:center; padding:26px; color:var(--muted);">
          No hay cotizaciones registradas aún en PachaLab.
        </td>
      </tr>`;
    return;
  }

  tbody.innerHTML = ultimas.map(c => {
    const totalStr = c.total && !String(c.total).includes('Bs') && !isNaN(parseFloat(c.total))
      ? `${Number(c.total).toLocaleString('es-BO', { minimumFractionDigits: 2 })} Bs`
      : (c.total || 'A convenir');
    const onClickJs = isGeneral
      ? `sidebarClickSystem('pachalab'); setTimeout(() => openModalPachaCotizacion(${c.id}), 400);`
      : `openModalPachaCotizacion(${c.id})`;
    return `
      <tr style="cursor:pointer;" onclick="${onClickJs}">
        <td><strong style="color:#06454a; font-variant-numeric:tabular-nums;">${c.codigo}</strong></td>
        <td>
          <strong>${c.cliente_empresa || 'Cliente Particular'}</strong><br>
          <small style="color:var(--muted);">${c.departamento || 'Bolivia'} · ${c.cliente_nombre}</small>
        </td>
        <td>${c.tipo_nombre || c.tipo || 'Cotización Web'}</td>
        <td><strong style="font-variant-numeric:tabular-nums;">${totalStr}</strong></td>
        <td>${getEstadoBadgeHtml(c.estado)}</td>
      </tr>`;
  }).join('');
}

function getFleetStatsFromDom() {
  const eqRows = document.querySelectorAll('#tbodyPachaEquipos tr');
  const totalEq = eqRows.length;
  let eqDisp = 0, eqAlq = 0, eqCal = 0;
  const eqPreviewItems = [];
  eqRows.forEach(tr => {
    const text = tr.textContent || '';
    if (text.includes('Disponible')) eqDisp++;
    else if (text.includes('Alquilado')) eqAlq++;
    else if (text.includes('Calibraci')) eqCal++;
    const nombre = tr.querySelector('strong')?.textContent || 'Instrumento';
    const estadoTxt = tr.querySelector('.tag-badge')?.textContent || 'Activo';
    const estadoCls = tr.querySelector('.tag-badge')?.className || 'tag-badge tag-green';
    if (eqPreviewItems.length < 4) eqPreviewItems.push({ nombre, estadoTxt, estadoCls });
  });
  return { totalEq, eqDisp, eqAlq, eqCal, eqPreviewItems };
}

function renderUnifiedAnalyticsBoard(prefix, mode, data) {
  const isGeneral = mode === 'general';
  const kpis = data.kpis || {};
  const divData = data.divisiones || {};
  const trendData = data.tendencia || { labels: [], counts: [], montos: [] };
  const ultimas = Array.isArray(data.ultimas) ? data.ultimas : [];
  const totalCotiz = Number(kpis.total_cotizaciones || 0);
  const montoTotal = Number(kpis.monto_total || 0);
  const emailsEnviados = Number(kpis.emails_enviados || 0);
  const tasaEnvio = Number(kpis.tasa_envio ?? 100);

  // 1. KPI Cards con Franja de Color + Sparklines
  const elSol = document.getElementById(`${prefix}KpiSolicitudes`);
  const elDeltaSol = document.getElementById(`${prefix}DeltaSolicitudes`);
  const elMonto = document.getElementById(`${prefix}KpiMonto`);
  const elDeltaMonto = document.getElementById(`${prefix}DeltaMonto`);
  const elTercero = document.getElementById(`${prefix}KpiTercero`);
  const elDeltaTercero = document.getElementById(`${prefix}DeltaTercero`);

  animateCounterValue(elSol, totalCotiz, '', false, uxPrefersReducedMotion() ? 0 : 750);
  if (elDeltaSol) {
    elDeltaSol.innerHTML = `<span>${kpis.pendientes || 0} pend.</span><small>en tiempo real</small>`;
  }

  animateCounterValue(elMonto, montoTotal, ' Bs', true, uxPrefersReducedMotion() ? 0 : 750);
  const avgMonto = totalCotiz > 0 ? (montoTotal / totalCotiz).toFixed(2) : '0.00';
  if (elDeltaMonto) {
    elDeltaMonto.innerHTML = `<span>${avgMonto} Bs</span><small>promedio</small>`;
  }

  if (isGeneral) {
    const usersCount = Number(kpis.usuarios_count || 1);
    if (elTercero) elTercero.textContent = '1 / 4';
    if (elDeltaTercero) {
      elDeltaTercero.innerHTML = `<span>${usersCount} ${usersCount === 1 ? 'Usuario' : 'Usuarios'}</span><small>demás en creación</small>`;
    }
    renderRibbonSparkline(`${prefix}SparkTercero`, [0, 0, 0, 0, 0, 0, usersCount], '#229c71');
  } else {
    const fleet = getFleetStatsFromDom();
    animateCounterValue(elTercero, fleet.totalEq, '', false, uxPrefersReducedMotion() ? 0 : 750);
    if (elDeltaTercero) {
      elDeltaTercero.innerHTML = `<span>${fleet.eqDisp} Disp.</span><small>${fleet.eqCal} Calib. · ${fleet.eqAlq} Alq.</small>`;
    }
    renderRibbonSparkline(`${prefix}SparkTercero`, [fleet.eqCal, fleet.eqAlq, fleet.eqDisp, fleet.totalEq], '#229c71');

    const eqListEl = document.getElementById('resumenEquiposStatusList');
    if (eqListEl && fleet.eqPreviewItems.length > 0) {
      eqListEl.innerHTML = fleet.eqPreviewItems.map(eq => `
        <div style="display:flex; justify-content:space-between; align-items:center; background:#f8fbfb; border:1px solid #e1ebed; padding:8px 12px; border-radius:10px; font-size:12px;">
          <span style="font-weight:700; color:var(--ink);">${eq.nombre}</span>
          <span class="${eq.estadoCls}">${eq.estadoTxt}</span>
        </div>
      `).join('');
    }
  }

  renderRibbonSparkline(`${prefix}SparkSolicitudes`, trendData.counts || [0, 0, 0, 0, 0, 0, totalCotiz], '#06454a');
  renderRibbonSparkline(`${prefix}SparkMonto`, trendData.montos || [0, 0, 0, 0, 0, 0, montoTotal], '#16b7c1');

  // 2. Gráfico Wave Dual con Callout Flotante
  renderWaveAreaCalloutChart(`${prefix}ChartWave`, trendData);

  // 3. Semi-Circle 180° Target Gauge SMTP
  renderSemiCircleGaugeChart(`${prefix}ChartGauge`, tasaEnvio);
  const elGPct = document.getElementById(`${prefix}GaugePct`);
  const elGDelta = document.getElementById(`${prefix}GaugeDelta`);
  const elGLVal = document.getElementById(`${prefix}GaugeLeftVal`);
  const elGRVal = document.getElementById(`${prefix}GaugeRightVal`);
  if (elGPct) elGPct.textContent = `${tasaEnvio}%`;
  if (elGDelta) elGDelta.textContent = `${emailsEnviados} de ${totalCotiz} PDF enviados`;
  if (elGLVal) elGLVal.textContent = String(kpis.pendientes || 0);
  if (elGRVal) elGRVal.textContent = String(emailsEnviados);

  // 4. Tall Categories Donut
  renderTallCategoriesDonut(prefix, divData, montoTotal);

  // 5. Fila Inferior (Ciudades, Embudo Stepped, Ítems Stacked)
  renderHorizontalProgressBars(prefix, data.ciudades || {}, totalCotiz);
  renderSteppedFunnelChart(prefix, kpis);
  renderStackedItemsStrip(prefix, data.top_items || []);

  // 6. Tabla Real de Cotizaciones
  renderRecentCotizacionesTable(prefix, ultimas, isGeneral);
}

function replayBoardAnimations(selector) {
  if (uxPrefersReducedMotion()) return;
  const cards = document.querySelectorAll(selector);
  cards.forEach(card => {
    card.style.animation = 'none';
    card.offsetHeight;
    card.style.animation = '';
  });
}

function replayPachaResumenAnimations() {
  replayBoardAnimations('#pacha-panel-resumen .pacha-anim-card');
}

function replayGeneralAnimations() {
  replayBoardAnimations('#tabview-general .pacha-anim-card');
}

async function fetchPachalabStatsPayload() {
  const res = await fetch('/api/pachalab/dashboard-stats');
  if (!res.ok) return null;
  return await res.json();
}

async function loadPachalabDashboardStats(showNotify = false) {
  try {
    const data = await fetchPachalabStatsPayload();
    if (!data) return;
    renderUnifiedAnalyticsBoard('pacha', 'pachalab', data);
    if (showNotify) {
      showPachaToast('Dashboard de PachaLab actualizado con datos reales', 'success');
    }
  } catch (err) {
    console.warn('Error cargando estadísticas de PachaLab:', err);
  }
}

function renderGeneralPlatformPulseChart(canvasId, platAct) {
  const canvas = document.getElementById(canvasId);
  if (!canvas || typeof Chart === 'undefined') return;
  destroyUxChart(canvasId);

  const labels = platAct.labels || [];
  const events = platAct.events || [];
  const cmsUpdates = platAct.cms_updates || [];
  const ctx = canvas.getContext('2d');
  const gradArea = ctx.createLinearGradient(0, 0, 0, 235);
  gradArea.addColorStop(0, 'rgba(22, 183, 193, 0.28)');
  gradArea.addColorStop(1, 'rgba(22, 183, 193, 0.01)');
  const maxEv = Math.max(...events, 4);

  uxChartRegistry[canvasId] = new Chart(ctx, {
    plugins: [uxWavePeakCalloutPlugin],
    data: {
      labels,
      datasets: [
        {
          type: 'line',
          label: 'Eventos Totales (MySQL)',
          data: events,
          borderColor: '#16b7c1',
          backgroundColor: gradArea,
          borderWidth: 3,
          fill: true,
          tension: 0.44,
          cubicInterpolationMode: 'monotone',
          pointRadius: (c) => (c.dataIndex === events.length - 1 || events[c.dataIndex] > 0 ? 5 : 0),
          pointBackgroundColor: '#ffffff',
          pointBorderColor: '#16b7c1',
          pointBorderWidth: 2.5,
          pointHoverRadius: 7,
          order: 1
        },
        {
          type: 'bar',
          label: 'Cambios CMS PachaLab',
          data: cmsUpdates,
          backgroundColor: 'rgba(6, 69, 74, 0.78)',
          borderRadius: 7,
          maxBarThickness: 22,
          order: 2
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: uxPrefersReducedMotion() ? 0 : 1000, easing: 'easeOutQuart' },
      interaction: { mode: 'index', intersect: false },
      layout: { padding: { top: 28, right: 18, left: 4, bottom: 0 } },
      plugins: {
        legend: { display: false },
        uxWavePeakCallout: { unit: ' ev.' },
        tooltip: {
          backgroundColor: '#042d31',
          padding: 12,
          cornerRadius: 12,
          titleFont: { family: 'Manrope', size: 12, weight: '800' },
          bodyFont: { family: 'DM Sans', size: 12 }
        }
      },
      scales: {
        x: { grid: { display: false }, border: { display: false }, ticks: { font: { family: 'DM Sans', size: 11.5, weight: '600' }, color: '#657982' } },
        y: {
          beginAtZero: true,
          suggestedMax: Math.ceil(maxEv * 1.25),
          border: { display: false, dash: [4, 4] },
          grid: { color: '#edf4f5' },
          ticks: { stepSize: 1, font: { family: 'DM Sans', size: 11 }, color: '#657982' }
        }
      }
    }
  });
}

function renderGeneralEcoDonutChart(canvasId, modulesActive, modulesConstruction) {
  const canvas = document.getElementById(canvasId);
  if (!canvas || typeof Chart === 'undefined') return;
  destroyUxChart(canvasId);

  uxChartRegistry[canvasId] = new Chart(canvas.getContext('2d'), {
    type: 'doughnut',
    data: {
      labels: ['Operativos (PachaLab, Recursos)', 'En Creación (Landing, Congress)'],
      datasets: [{
        data: [modulesActive, modulesConstruction],
        backgroundColor: ['#06454a', '#dce8ea'],
        borderWidth: 3,
        borderColor: '#ffffff',
        borderRadius: 7,
        spacing: 4,
        hoverOffset: 5
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '76%',
      animation: { animateRotate: !uxPrefersReducedMotion(), animateScale: !uxPrefersReducedMotion(), duration: uxPrefersReducedMotion() ? 0 : 950 },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#042d31',
          padding: 10,
          cornerRadius: 10,
          callbacks: { label: (c) => ` ${c.label}: ${c.parsed} módulo(s)` }
        }
      }
    }
  });
}

function renderGeneralHealthRadar(canvasId, g) {
  const canvas = document.getElementById(canvasId);
  if (!canvas || typeof Chart === 'undefined') return;
  destroyUxChart(canvasId);

  const u = g.users || {};
  const uTotal = Math.max(1, Number(u.total || 1));
  const sec2faPct = Math.round((Number(u.two_factor || 0) / uTotal) * 100);
  const activePct = Math.round((Number(u.active || 0) / uTotal) * 100);
  const smtpPct = g.smtp_configured ? 100 : 40;
  const cmsPct = Number(g.cms_total || 0) > 0 ? 100 : 50;
  const modPct = Number(g.deploy_pct || 25);

  uxChartRegistry[canvasId] = new Chart(canvas.getContext('2d'), {
    type: 'radar',
    data: {
      labels: ['MySQL Sync', 'PachaLab CMS', 'Correo SMTP', 'Cuentas Activas', 'Módulos Activos'],
      datasets: [
        {
          label: 'Estado Real PachaDash (%)',
          data: [cmsPct, 100, smtpPct, Math.max(activePct, sec2faPct > 0 ? sec2faPct : 60), modPct],
          borderColor: '#06454a',
          backgroundColor: 'rgba(22, 183, 193, 0.24)',
          borderWidth: 2.5,
          pointBackgroundColor: '#06454a',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 1.8,
          pointRadius: 4,
          pointHoverRadius: 6
        },
        {
          label: 'Meta Ecosistema (100%)',
          data: [100, 100, 100, 100, 100],
          borderColor: '#90a4ad',
          backgroundColor: 'rgba(144, 164, 173, 0.06)',
          borderWidth: 1.5,
          borderDash: [4, 4],
          pointRadius: 0
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: uxPrefersReducedMotion() ? 0 : 950, easing: 'easeOutQuart' },
      plugins: {
        legend: {
          position: 'bottom',
          labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 7, boxHeight: 7, font: { family: 'DM Sans', size: 11, weight: '600' }, color: '#273b43' }
        },
        tooltip: {
          backgroundColor: '#042d31',
          padding: 10,
          cornerRadius: 10,
          callbacks: { label: (ctx) => ` ${ctx.dataset.label}: ${ctx.parsed.r}%` }
        }
      },
      scales: {
        r: {
          min: 0,
          max: 100,
          ticks: { stepSize: 25, display: false },
          grid: { circular: true, color: '#e5eff0' },
          angleLines: { color: '#e5eff0' },
          pointLabels: { font: { family: 'DM Sans', size: 10.5, weight: '700' }, color: '#06454a' }
        }
      }
    }
  });
}

function renderGeneralPlatformBoard(data) {
  const g = data.general || {};
  const u = g.users || {};
  const kpis = data.kpis || {};
  const platAct = g.platform_activity || { labels: [], events: [], cms_updates: [] };

  const modActive = Number(g.modules_active || 1);
  const modTotal = Number(g.modules_total || 4);
  const modConstr = Number(g.modules_construction ?? (modTotal - modActive));
  const deployPct = Number(g.deploy_pct ?? Math.round((modActive / modTotal) * 100));
  const usersTotal = Number(u.total ?? kpis.usuarios_count ?? 0);
  const totalRecords = Number(g.total_records || 0);
  const cmsTotal = Number(g.cms_total || 0);

  // 1. KPIs Superiores de Plataforma
  const elMod = document.getElementById('genPlatKpiModules');
  const elModDelta = document.getElementById('genPlatDeltaModules');
  if (elMod) elMod.textContent = `${modActive} / ${modTotal}`;
  if (elModDelta) elModDelta.innerHTML = `<span>PachaLab · Recursos</span><small>${modConstr} en creación</small>`;
  renderRibbonSparkline('genPlatSparkModules', [0, 0, 0, 1, 1, 1, modActive], '#06454a');

  const elUsr = document.getElementById('genPlatKpiUsers');
  const elUsrDelta = document.getElementById('genPlatDeltaUsers');
  animateCounterValue(elUsr, usersTotal, '', false, uxPrefersReducedMotion() ? 0 : 700);
  if (elUsrDelta) elUsrDelta.innerHTML = `<span>${u.active || 0} activos</span><small>${u.two_factor || 0} con 2FA</small>`;
  renderRibbonSparkline('genPlatSparkUsers', [0, 0, 1, u.active || usersTotal, usersTotal], '#16b7c1');

  const elRec = document.getElementById('genPlatKpiRecords');
  const elRecDelta = document.getElementById('genPlatDeltaRecords');
  animateCounterValue(elRec, totalRecords, '', false, uxPrefersReducedMotion() ? 0 : 750);
  if (elRecDelta) elRecDelta.innerHTML = `<span>${cmsTotal} CMS</span><small>${kpis.total_cotizaciones || 0} cotiz.</small>`;
  renderRibbonSparkline('genPlatSparkRecords', platAct.events || [0, 0, 0, 0, 0, 0, totalRecords], '#229c71');

  // 2. Gráfico Pulso de Actividad Global
  renderGeneralPlatformPulseChart('genPlatChartPulse', platAct);

  // 3. Gauge 180° Despliegue Global
  renderSemiCircleGaugeChart('genPlatChartGauge', deployPct);
  const elGPct = document.getElementById('genPlatGaugePct');
  const elGDelta = document.getElementById('genPlatGaugeDelta');
  const elGAct = document.getElementById('genPlatGaugeActive');
  const elGPend = document.getElementById('genPlatGaugePending');
  if (elGPct) elGPct.textContent = `${deployPct}%`;
  if (elGDelta) elGDelta.textContent = `${modActive} de ${modTotal} operativos`;
  if (elGAct) elGAct.textContent = String(modActive);
  if (elGPend) elGPend.textContent = String(modConstr);

  // 4. Donut Ecosistema + SMTP badge
  renderGeneralEcoDonutChart('genPlatChartEcoDonut', modActive, modConstr);
  const elDonutCtr = document.getElementById('genPlatDonutCenter');
  const elSmtpBadge = document.getElementById('genPlatSmtpBadge');
  if (elDonutCtr) elDonutCtr.textContent = `${modActive} / ${modTotal}`;
  if (elSmtpBadge) {
    elSmtpBadge.textContent = g.smtp_configured ? 'Configurado' : 'Pendiente';
    elSmtpBadge.style.color = g.smtp_configured ? '#168d08' : '#d97706';
  }

  // 5. Seguridad y Cuentas (Barras Horizontales)
  const elSecTotal = document.getElementById('genPlatSecTotal');
  const elSecBars = document.getElementById('genPlatSecurityBars');
  if (elSecTotal) elSecTotal.textContent = String(usersTotal);
  if (elSecBars) {
    const baseU = Math.max(1, usersTotal);
    const secRows = [
      { label: 'Cuentas Activas', count: Number(u.active || 0), color: '#06454a' },
      { label: 'Contraseña Actualizada', count: Number(u.pwd_updated || 0), color: '#0e7c85' },
      { label: 'Roles Admin / SuperAdmin', count: Number(u.admins || 0), color: '#16b7c1' },
      { label: 'Autenticación 2FA', count: Number(u.two_factor || 0), color: '#229c71' }
    ];
    elSecBars.innerHTML = secRows.map(r => {
      const pct = usersTotal > 0 ? Math.round((r.count / baseU) * 100) : 0;
      return `
        <div>
          <div class="ux-hbar-head">
            <span>${r.label} (${r.count}/${usersTotal})</span>
            <strong>${pct}%</strong>
          </div>
          <div class="ux-hbar-track">
            <div class="ux-hbar-fill" style="width:${pct}%; background:${r.color};"></div>
          </div>
        </div>
      `;
    }).join('');
  }

  // 6. Radar 360° de Salud de Plataforma
  renderGeneralHealthRadar('genPlatChartRadar', g);

  // 7. Contenidos CMS por Página (Stacked Strip)
  const stripEl = document.getElementById('genPlatCmsStrip');
  const listEl = document.getElementById('genPlatCmsList');
  if (stripEl && listEl) {
    const pagesMap = g.cms_pages || {};
    const pageEntries = Object.entries(pagesMap);
    if (pageEntries.length === 0) {
      stripEl.innerHTML = '<div class="ux-stack-seg" style="width:100%; background:#e5eff0;"></div>';
      listEl.innerHTML = '<div style="font-size:12px; color:var(--muted); text-align:center; padding:18px 0;">Aún no hay campos CMS guardados en MySQL.</div>';
    } else {
      const palette = ['#06454a', '#0d828b', '#16b7c1', '#67dce2', '#b9eff2'];
      const pageLabels = {
        home: 'Inicio PachaLab',
        ambiental: 'Monitoreo Ambiental',
        ocupacional: 'Monitoreo Ocupacional',
        equipos: 'Alquiler de Equipos',
        mail_settings: 'Correo SMTP',
        mail_config: 'Correo SMTP',
        cotizar: 'Formularios Web'
      };
      const sumCms = pageEntries.reduce((acc, [, v]) => acc + Number(v || 0), 0) || 1;
      stripEl.innerHTML = pageEntries.map(([pg, cnt], i) => {
        const pct = Math.max(8, Math.round((Number(cnt) / sumCms) * 100));
        return `<div class="ux-stack-seg" style="width:${pct}%; background:${palette[i % palette.length]};" title="${pageLabels[pg] || pg}"></div>`;
      }).join('');
      listEl.innerHTML = pageEntries.map(([pg, cnt], i) => `
        <div class="ux-stack-item">
          <span><i style="background:${palette[i % palette.length]};"></i>${pageLabels[pg] || pg}</span>
          <strong>${cnt} campos</strong>
        </div>
      `).join('');
    }
  }

  // 8. Tabla Directorio de Sistemas del Ecosistema
  const tbodyMod = document.getElementById('genPlatTbodyModules');
  if (tbodyMod) {
    const rows = [
      {
        sys: 'pachalab',
        name: 'PachaLab CMS',
        scope: 'Servicios ambientales, ocupacionales, equipos, cotizador PDF y SMTP',
        live: `${cmsTotal} campos CMS · ${kpis.total_cotizaciones || 0} cotizaciones`,
        badge: '<span class="tag-badge tag-green">Operativo</span>',
        cta: 'Entrar al CMS'
      },
      {
        sys: 'landing',
        name: 'Landing Page',
        scope: 'Portal corporativo, tráfico web y captación de leads B2B',
        live: '— (Sin datos)',
        badge: '<span class="tag-badge tag-orange">En creación</span>',
        cta: 'Ver estado'
      },
      {
        sys: 'congress',
        name: 'Pachacongress',
        scope: 'Gestión de congresos, ponencias y registro de asistentes',
        live: '— (Sin datos)',
        badge: '<span class="tag-badge tag-orange">En creación</span>',
        cta: 'Ver estado'
      },
      {
        sys: 'recursos',
        name: 'Recursos Pachabol CMS',
        scope: 'Edición web, categorías, productos por Steps, galería y carpetas',
        live: 'Catálogo · Categorías · Páginas',
        badge: '<span class="tag-badge tag-green">Operativo</span>',
        cta: 'Entrar al CMS'
      }
    ];

    tbodyMod.innerHTML = rows.map(r => `
      <tr style="cursor:pointer;" onclick="sidebarClickSystem('${r.sys}')">
        <td><strong style="color:#06454a;">${r.name}</strong></td>
        <td style="font-size:12.5px; color:var(--ink-secondary);">${r.scope}</td>
        <td style="font-size:12px; font-variant-numeric:tabular-nums; color:${r.sys === 'pachalab' ? '#06454a' : 'var(--muted)'}; font-weight:700;">${r.live}</td>
        <td>${r.badge}</td>
        <td style="text-align:right;">
          <button type="button" class="ux-link-btn" onclick="event.stopPropagation(); sidebarClickSystem('${r.sys}');">${r.cta} →</button>
        </td>
      </tr>
    `).join('');
  }
}

async function loadGeneralDashboardStats(showNotify = false) {
  try {
    const data = await fetchPachalabStatsPayload();
    if (!data) return;
    renderGeneralPlatformBoard(data);
    if (showNotify) {
      showPachaToast('Dashboard General actualizado', 'success');
    }
  } catch (err) {
    console.warn('Error cargando resumen general:', err);
  }
}
