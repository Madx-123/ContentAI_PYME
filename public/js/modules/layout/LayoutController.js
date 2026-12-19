import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';
import { safeImage } from '../../ui/media.js';

const RAIL_KEY = 'contentai.sidebar.rail';

/** Título y descripción breve de cada vista para la cabecera del área de trabajo. */
const PAGES = {
  '#/dashboard': ['Inicio', 'Resumen de tu contenido y del motor IA'],
  '#/crear': ['Estudio IA', 'Genera textos, piezas visuales y guiones'],
  '#/biblioteca': ['Biblioteca', 'Contenido guardado, versiones y aprobaciones'],
  '#/evaluaciones': ['Resultados', 'Métricas registradas de tus publicaciones'],
  '#/perfil': ['Perfil empresarial', 'Datos del negocio que usa la IA'],
  '#/catalogo': ['Catálogo', 'Productos y servicios que promocionas'],
  '#/publicos': ['Público objetivo', 'Segmentos a los que te diriges'],
  '#/marca': ['Identidad de marca', 'Tono, valores y reglas de comunicación'],
  '#/campanias': ['Campañas', 'Objetivos comerciales y vigencias'],
  '#/equipo': ['Mi equipo', 'Miembros, roles y accesos'],
  '#/admin-negocio': ['Contexto IA', 'Los 6 pilares que alimentan la generación'],
  '#/admin-configuracion': ['Configuración', 'Preferencias del espacio y proveedor de IA'],
  '#/admin-facturacion': ['Plan y facturación', 'Suscripción, consumo y comprobantes']
};

const initials = (text, fallback) => {
  const parts = String(text || '').trim().split(/\s+/).filter(Boolean);
  return ((parts[0]?.[0] || fallback) + (parts[1]?.[0] || '')).toUpperCase();
};

export default class LayoutController {
  constructor(container) {
    this.container = container;
    this.shell = container.querySelector('.dashboard-shell');
    this.bindEvents();
    this.loadUserData();
    this.highlightActiveLink();
    this.onHashChange = () => {
      this.highlightActiveLink();
      this.closeSidebar?.();
    };
    window.addEventListener('hashchange', this.onHashChange);
  }

  highlightActiveLink() {
    const currentHash = window.location.hash || '#/dashboard';
    const [title, subtitle] = PAGES[currentHash] || ['ContentAI-PYME', ''];
    const titleNode = this.container.querySelector('#layout-page-title');
    const subtitleNode = this.container.querySelector('#layout-page-subtitle');
    if (titleNode) titleNode.textContent = title;
    if (subtitleNode) subtitleNode.textContent = subtitle;
    document.title = `${title} · ContentAI PYMES`;
    this.shell?.classList.toggle('is-studio', currentHash === '#/crear');
    this.container.querySelectorAll('.side-link, .tab-link[href]').forEach(link => {
      const active = link.getAttribute('href') === currentHash;
      link.classList.toggle('active', active);
      if (active) link.setAttribute('aria-current', 'page');
      else link.removeAttribute('aria-current');
    });
  }

  async loadUserData() {
    try {
      const session = await ApiClient.request('/session', 'GET');

      if (session.user) {
        const name = session.user.name || 'Usuario';
        this.container.querySelector('#layout-user-name').textContent = name.split(' ')[0];
        this.container.querySelector('#layout-user-role').textContent = session.user.rol === 'empleado' ? 'Miembro del equipo' : 'Administrador';
        const avatarNode = this.container.querySelector('#layout-user-initials');
        const avatar = safeImage(session.user.avatar || '');
        if (avatar) {
          avatarNode.textContent = '';
          const img = document.createElement('img');
          img.src = avatar; img.alt = '';
          avatarNode.append(img);
        } else {
          avatarNode.textContent = initials(name, 'U');
        }

        // El servidor verifica permisos en cada operación; el menú solo refleja el rol.
        if (session.user.rol === 'empleado') {
          this.container.querySelectorAll('#app-sidebar .admin-only').forEach(el => el.remove());
        }
      }

      const empRes = await ApiClient.request('/empresa', 'GET');
      if (empRes.company) {
        this.container.querySelector('#layout-company-name').textContent = empRes.company.name;
        const companyNode = this.container.querySelector('#layout-company-initials');
        const logo = safeImage(empRes.company.logo || '');
        if (logo) {
          companyNode.textContent = '';
          const img = document.createElement('img');
          img.src = logo; img.alt = '';
          companyNode.append(img);
        } else {
          companyNode.textContent = initials(empRes.company.name, 'E');
        }
      }
    } catch (e) {
      console.error('Error cargando datos del layout', e);
    }
  }

  destroy() {
    window.removeEventListener('hashchange', this.onHashChange);
    document.removeEventListener('keydown', this.onSidebarKeydown);
    this.mobileMedia?.removeEventListener('change', this.onMobileBreakpoint);
    document.body.classList.remove('sidebar-mobile-open');
  }

  applyRailPreference(rail) {
    this.shell?.classList.toggle('sidebar-rail', rail);
    const toggle = this.container.querySelector('#btn-sidebar-toggle');
    if (toggle) {
      const label = rail ? 'Expandir menú lateral' : 'Plegar menú lateral';
      toggle.setAttribute('aria-label', label);
      toggle.title = label;
      toggle.setAttribute('aria-pressed', String(rail));
    }
  }

  bindEvents() {
    // Menú móvil independiente del hover del escritorio.
    const sidebar = this.container.querySelector('#app-sidebar');
    const backdrop = this.container.querySelector('#sidebar-backdrop');
    const trigger = this.container.querySelector('#btn-mobile-menu');
    const closeButton = this.container.querySelector('#btn-close-sidebar');
    this.mobileMedia = window.matchMedia('(max-width: 800px)');

    trigger?.setAttribute('aria-controls', 'app-sidebar');
    trigger?.setAttribute('aria-expanded', 'false');
    backdrop?.setAttribute('aria-hidden', 'true');

    this.closeSidebar = (restoreFocus = false) => {
      const wasOpen = sidebar?.classList.contains('mobile-open');
      sidebar?.classList.remove('mobile-open');
      backdrop?.classList.remove('show');
      document.body.classList.remove('sidebar-mobile-open');
      trigger?.setAttribute('aria-expanded', 'false');
      backdrop?.setAttribute('aria-hidden', 'true');
      sidebar?.toggleAttribute('inert', this.mobileMedia.matches);
      if (wasOpen && restoreFocus && this.mobileMedia.matches) trigger?.focus();
    };

    const openSidebar = () => {
      if (!this.mobileMedia.matches || !sidebar) return;
      sidebar.removeAttribute('inert');
      sidebar.classList.add('mobile-open');
      backdrop?.classList.add('show');
      document.body.classList.add('sidebar-mobile-open');
      trigger?.setAttribute('aria-expanded', 'true');
      backdrop?.setAttribute('aria-hidden', 'false');
      closeButton?.focus();
    };

    trigger?.addEventListener('click', () => {
      if (sidebar.classList.contains('mobile-open')) this.closeSidebar(true);
      else openSidebar();
    });
    closeButton?.addEventListener('click', () => this.closeSidebar(true));
    backdrop?.addEventListener('click', () => this.closeSidebar(true));

    // Al seleccionar otra vista, el panel debe cerrarse, incluso si la vista reutiliza el layout.
    sidebar?.querySelectorAll('a[href^="#/"]').forEach(link => {
      link.addEventListener('click', () => this.closeSidebar());
    });
    this.onSidebarKeydown = event => {
      if (event.key === 'Escape' && sidebar?.classList.contains('mobile-open')) {
        this.closeSidebar(true);
      }
    };
    document.addEventListener('keydown', this.onSidebarKeydown);
    this.onMobileBreakpoint = () => this.closeSidebar();
    this.mobileMedia.addEventListener('change', this.onMobileBreakpoint);
    this.closeSidebar();

    // Menú lateral plegable en escritorio; la preferencia vive en el navegador.
    let rail = false;
    try { rail = localStorage.getItem(RAIL_KEY) === '1'; } catch { rail = false; }
    this.applyRailPreference(rail);
    this.container.querySelector('#btn-sidebar-toggle')?.addEventListener('click', () => {
      rail = !this.shell.classList.contains('sidebar-rail');
      this.applyRailPreference(rail);
      try { localStorage.setItem(RAIL_KEY, rail ? '1' : '0'); } catch { /* almacenamiento no disponible */ }
    });

    // Navegar al perfil
    this.container.querySelector('#btn-header-profile')?.addEventListener('click', () => {
      appRouter.navigate('/perfil');
    });

    // Cerrar sesión
    this.container.querySelector('#btn-logout')?.addEventListener('click', async () => {
      if (confirm('¿Seguro que deseas cerrar sesión?')) {
        try {
          await ApiClient.request('/logout', 'POST');
          appRouter.navigate('/login');
        } catch (error) {
          alert('Error cerrando sesión');
        }
      }
    });
  }
}
