import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';

export default class LayoutController {
  constructor(container) {
    this.container = container;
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
    const titles = {
      '#/dashboard':'Centro de control', '#/crear':'Estudio IA', '#/biblioteca':'Biblioteca',
      '#/perfil':'Perfil empresarial', '#/catalogo':'Productos y servicios',
      '#/publicos':'Público objetivo', '#/marca':'Identidad de marca',
      '#/campanias':'Campañas comerciales', '#/evaluaciones':'Evaluaciones', '#/equipo':'Mi equipo',
      '#/admin-negocio':'Negocio', '#/admin-configuracion':'Configuración', '#/admin-facturacion':'Facturación'
    };
    const breadcrumb = this.container.querySelector('.breadcrumb strong');
    if (breadcrumb) breadcrumb.textContent = titles[currentHash] || 'ContentAI-PYME';
    this.container.querySelectorAll('.side-link').forEach(link => {
      link.classList.toggle('active', link.getAttribute('href') === currentHash);
    });
  }

  async loadUserData() {
    try {
      const session = await ApiClient.request('/session', 'GET');
      
      if (session.user) {
        this.container.querySelector('#layout-user-name').textContent = session.user.name.split(' ')[0];
        
        // El servidor verifica permisos en cada operación; el menú solo refleja el rol.
        if (session.user.rol === 'empleado') {
          this.container.querySelectorAll('#app-sidebar .admin-only').forEach(el => el.remove());
        }
      }
      
      const empRes = await ApiClient.request('/empresa', 'GET');
      if (empRes.company) {
        this.container.querySelector('#layout-company-name').textContent = empRes.company.name;
      }
    } catch (e) {
      console.error("Error cargando datos del layout", e);
    }
  }

  destroy() {
    window.removeEventListener('hashchange', this.onHashChange);
    document.removeEventListener('keydown', this.onSidebarKeydown);
    this.mobileMedia?.removeEventListener('change', this.onMobileBreakpoint);
    document.body.classList.remove('sidebar-mobile-open');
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
          alert("Error cerrando sesión");
        }
      }
    });
  }
}