import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';
import { notify } from '../../ui/toast.js';

export default class SetupController {
  constructor(container) {
    this.container = container;
    this.bindEvents();
  }

  bindEvents() {
    const form = this.container.querySelector('#setup-form');
    
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const nombre = this.container.querySelector('#setup-name').value.trim();
      const password = this.container.querySelector('#setup-password').value;

      if (nombre.length < 2 || password.length < 6) {
        notify('Datos inválidos.', 'error');
        return;
      }

      try {
        const res = await ApiClient.request('/setup-perfil', 'POST', { nombre, password });
        if (res.status === 'success') {
          notify('Perfil actualizado. ¡Bienvenido!', 'success');
          appRouter.navigate('/dashboard'); // Ya puede entrar
        }
      } catch (error) {
        notify(error.message, 'error');
      }
    });
  }
}