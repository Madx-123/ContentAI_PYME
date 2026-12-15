import { ApiClient } from '../../core/ApiClient.js';
import { notify } from '../../ui/toast.js';
export default class MarcaController {
  constructor(container) {
    this.form = container.querySelector('#brand-form');
    this.submit = container.querySelector('#brand-save');
    this.init();
    this.form.addEventListener('submit', event => this.save(event));
  }
  async init() {
    try {
      const [response, session] = await Promise.all([ApiClient.request('/marca'),ApiClient.request('/session')]);
      for (const [name, value] of Object.entries(response.marca || {})) {
        const input = this.form.elements.namedItem(name);
        if (input) input.value = value ?? '';
      }
      if (session.user?.rol !== 'admin') {
        this.form.querySelectorAll('input, textarea, button').forEach(el => el.disabled = true);
        notify('Solo el administrador puede modificar la identidad de marca.', 'info');
      }
    } catch (error) { notify(error.message, 'error'); }
  }
  async save(event) {
    event.preventDefault();
    this.submit.disabled = true;
    try {
      await ApiClient.request('/marca','POST',Object.fromEntries(new FormData(this.form).entries()));
      notify('Identidad de marca actualizada.', 'success');
    } catch (error) { notify(error.message, 'error'); }
    finally { this.submit.disabled = false; }
  }
}
