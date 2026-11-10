import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';

export default class LayoutController {
  constructor(container) {
    this.container = container;
    this.bindEvents();
    this.loadUserData();
    this.highlightActiveLink();
    window.addEventListener('hashchange', () => this.highlightActiveLink());
  }

  highlightActiveLink() {
    const currentHash = window.location.hash || '#/dashboard';
    this.container.querySelectorAll('.side-link').forEach(link => {
      link.classList.toggle('active', link.getAttribute('href') === currentHash);
    });
  }

  async loadUserData() {
    try {
      const session = await ApiClient.request('/session', 'GET');
      
      // REVISIÓN: Esto imprimirá en la consola (F12) los datos de Javier
      console.log("DATOS DE SESIÓN:", session.user);

      if (session.user) {
        this.container.querySelector('#layout-user-name').textContent = session.user.name.split(' ')[0];
        
        // OPCIÓN NUCLEAR: Si es empleado, destruye los botones del menú para siempre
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