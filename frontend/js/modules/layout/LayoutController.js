import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';

export default class LayoutController {
  constructor(container) {
    this.container = container;
    this.bindEvents();
    this.loadUserData();
    this.highlightActiveLink();
    this.onHashChange = () => this.highlightActiveLink();
    window.addEventListener('hashchange', this.onHashChange);
  }

  highlightActiveLink() {
    const currentHash = window.location.hash || '#/dashboard';
    const titles = {
      '#/dashboard':'Centro de control', '#/crear':'Estudio IA', '#/biblioteca':'Biblioteca',
      '#/perfil':'Perfil empresarial', '#/catalogo':'Productos y servicios',
      '#/publicos':'Público objetivo', '#/marca':'Identidad de marca',
      '#/campanias':'Campañas comerciales', '#/evaluaciones':'Evaluaciones', '#/equipo':'Mi equipo'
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
          this.container.querySelectorAll('.admin-only').forEach(el => el.remove());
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

  destroy() { window.removeEventListener('hashchange', this.onHashChange); }

  bindEvents() {
    // Manejar menú móvil
    const sidebar = this.container.querySelector('#app-sidebar');
    const backdrop = this.container.querySelector('#sidebar-backdrop');
    
    this.container.querySelector('#btn-mobile-menu')?.addEventListener('click', () => {
      sidebar.classList.add('mobile-open');
      backdrop.classList.add('show');
    });

    const closeSidebar = () => {
      sidebar.classList.remove('mobile-open');
      backdrop.classList.remove('show');
    };
    
    this.container.querySelector('#btn-close-sidebar')?.addEventListener('click', closeSidebar);
    backdrop?.addEventListener('click', closeSidebar);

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