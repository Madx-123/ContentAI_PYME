<div class="dashboard-shell sidebar-is-collapsed">
  <div class="sidebar-backdrop" id="sidebar-backdrop" aria-hidden="true"></div>

  <!-- DOCK LATERAL IA (Se expande al pasar el cursor y empuja el workspace) -->
  <aside id="app-sidebar" class="app-sidebar collapsed" aria-label="Navegación principal">
    <div class="sidebar-heading">
      <a href="#/dashboard" class="logo-button sidebar-logo-full" aria-label="Inicio ContentAI">
        <i class="ws-brand-mark">c<span></span></i>
        <b class="ws-brand-text">content<em>ai</em><small>PYMES</small></b>
      </a>
      <button class="icon-button sidebar-close" id="btn-close-sidebar" type="button" aria-label="Cerrar menú">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M6 6l12 12M18 6 6 18" />
        </svg>
      </button>
    </div>

    <div class="sidebar-section-title">WORKSPACE IA</div>

    <nav class="side-nav">
      <a href="#/dashboard" class="side-link">
        <i class="side-link-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
            stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" rx="1.8" />
            <rect x="14" y="3" width="7" height="7" rx="1.8" />
            <rect x="3" y="14" width="7" height="7" rx="1.8" />
            <rect x="14" y="14" width="7" height="7" rx="1.8" />
          </svg>
        </i>
        <span class="side-link-label">Centro de control</span>
      </a>

      <a href="#/crear" class="side-link">
        <i class="side-link-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="m12 3 1.9 5.8L20 10.7l-6.1 1.9L12 18.4l-1.9-5.8L4 10.7l6.1-1.9Z" />
            <path d="M19 17v4M17 19h4" />
          </svg>
        </i>
        <span class="side-link-label">Estudio IA</span>
      </a>

      <a href="#/biblioteca" class="side-link">
        <i class="side-link-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M4 5h16v14H4zM4 9h16M8 13h8M8 16h5" />
          </svg>
        </i>
        <span class="side-link-label">Biblioteca</span>
      </a>

      <a href="#/perfil" class="side-link">
        <i class="side-link-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M3 10h18l-2-6H5zM5 10v11h14V10M9 21v-7h6v7" />
          </svg>
        </i>
        <span class="side-link-label">Contexto de marca</span>
      </a>



      <!-- Módulos comerciales contextualizados -->
      <a href="#/catalogo" class="side-link"><i class="side-link-icon"><svg viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="4" width="16" height="16" rx="2" />
            <path d="M4 10h16M10 10v10" />
          </svg></i><span class="side-link-label">Catálogo</span></a>
      <a href="#/publicos" class="side-link"><i class="side-link-icon"><svg viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="8" r="3" />
            <path d="M3 20a6 6 0 0 1 12 0M17 8h4M19 6v4" />
          </svg></i><span class="side-link-label">Público objetivo</span></a>
      <a href="#/marca" class="side-link admin-only"><i class="side-link-icon"><svg viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2 4 6v5c0 5 3 8 8 11 5-3 8-6 8-11V6l-8-4Z" />
            <path d="m9 12 2 2 4-4" />
          </svg></i><span class="side-link-label">Identidad de marca</span></a>
      <a href="#/campanias" class="side-link"><i class="side-link-icon"><svg viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 11h3l12-6v14L6 13H3zM6 13l2 6h3" />
          </svg></i><span class="side-link-label">Campañas</span></a>
      <a href="#/evaluaciones" class="side-link"><i class="side-link-icon"><svg viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 19V10M10 19V5M16 19v-8M22 19v-13" />
          </svg></i><span class="side-link-label">Evaluaciones</span></a>

      <a href="#/equipo" class="side-link admin-only">
        <i class="side-link-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
            stroke-linejoin="round">
            <circle cx="9" cy="8" r="3" />
            <path d="M3 20v-2a6 6 0 0 1 12 0v2M17 5a3 3 0 0 1 0 6M17 14a5 5 0 0 1 4 5" />
          </svg>
        </i>
        <span class="side-link-label">Mi Equipo</span>
      </a>
      <a href="#/admin-negocio" class="side-link admin-only"><i class="side-link-icon"><svg viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="1.9">
            <path d="M3 21V7l9-4 9 4v14M3 10h18M8 21v-6h8v6" />
          </svg></i><span class="side-link-label">Negocio</span></a>
      <a href="#/admin-configuracion" class="side-link admin-only"><i class="side-link-icon"><svg viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="1.9">
            <circle cx="12" cy="12" r="3" />
            <path d="m19 13 2 1-2 4-2-1-2 1v2H9v-2l-2-1-2 1-2-4 2-1v-2l-2-1 2-4 2 1 2-1V4h6v2l2 1 2-1 2 4-2 1z" />
          </svg></i><span class="side-link-label">Configuración</span></a>
      <a href="#/admin-facturacion" class="side-link admin-only"><i class="side-link-icon"><svg viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="1.9">
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="M3 10h18M7 15h4" />
          </svg></i><span class="side-link-label">Facturación</span></a>



    </nav>

    <div class="sidebar-spacer"></div>

    <!-- PERFIL INFERIOR -->
    <div class="sidebar-profile">
      <div class="profile-avatar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
          stroke-linejoin="round">
          <circle cx="12" cy="8" r="4" />
          <path d="M4 21v-2a8 8 0 0 1 16 0v2" />
        </svg>
      </div>
      <div class="sidebar-profile-copy">
        <strong id="layout-user-name">Usuario</strong>
        <small>Motor IA listo</small>
      </div>
      <button class="icon-button sidebar-logout" id="btn-logout" type="button" title="Cerrar sesión"
        aria-label="Cerrar sesión">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
          stroke-linejoin="round">
          <path d="M10 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h5M15 8l4 4-4 4M9 12h10" />
        </svg>
      </button>
    </div>
  </aside>

  <!-- CONTENEDOR DERECHO (Se desplaza suavemente cuando el menú se abre) -->
  <div class="workspace">
    <header class="workspace-header">
      <div class="workspace-header-left">
        <button class="icon-button mobile-menu" id="btn-mobile-menu" type="button" aria-label="Abrir menú"
          aria-controls="app-sidebar" aria-expanded="false">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M4 7h16M4 12h16M4 17h16" />
          </svg>
        </button>
        <div class="breadcrumb">
          <span class="ws-live-badge"><i></i> AI STUDIO</span>
          <b>/</b>
          <strong>Panel de generación</strong>
        </div>
      </div>

      <div class="workspace-header-right">
        <button class="header-user" id="btn-header-profile" type="button" aria-label="Ver perfil empresarial"
          title="Ver perfil empresarial">
          <div class="header-avatar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round">
              <path d="M3 10h18l-2-6H5zM5 10v11h14V10" />
            </svg>
          </div>
          <span id="layout-company-name">Mi Empresa</span>
        </button>
      </div>
    </header>

    <main class="workspace-body" id="module-content"></main>
  </div>
</div>