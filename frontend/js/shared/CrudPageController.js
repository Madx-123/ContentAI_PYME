import { ApiClient } from '../core/ApiClient.js';
import { ResourceService } from './ResourceService.js';
import { escapeHtml as h } from '../core/utils.js';
import { notify } from '../ui/toast.js';

/** Formulario y lista reutilizables; módulos hijos definen campos y etiquetas. */
export class CrudPageController {
  constructor(container, config) {
    this.container = container;
    this.config = config;
    this.service = new ResourceService(config.endpoint);
    this.form = container.querySelector('[data-resource-form]');
    this.list = container.querySelector('[data-resource-list]');
    this.items = [];
    this.isAdmin = false;
    this.bindEvents();
    this.load();
  }

  async load() {
    try {
      const [items, session] = await Promise.all([this.service.list(), ApiClient.request('/session')]);
      this.items = items;
      this.isAdmin = session.user?.rol === 'admin';
      this.container.querySelectorAll('[data-admin-only]').forEach(node => { node.hidden = !this.isAdmin; });
      this.render();
    } catch (error) {
      this.list.innerHTML = `<p class="ca-alert">No se pudieron cargar los registros: ${h(error.message)}</p>`;
    }
  }

  bindEvents() {
    this.form.addEventListener('submit', async event => {
      event.preventDefault();
      if (!this.form.reportValidity()) return;
      const values = Object.fromEntries(new FormData(this.form).entries());
      const button = this.form.querySelector('[type="submit"]');
      button.disabled = true;
      try {
        await this.service.save(values);
        notify('Información guardada correctamente.', 'success');
        this.form.reset();
        this.form.elements.namedItem('id').value = '';
        this.container.querySelector('[data-form-title]').textContent = this.config.newLabel;
        await this.load();
      } catch (error) { notify(error.message, 'error'); }
      finally { button.disabled = false; }
    });
    this.container.querySelector('[data-cancel-edit]').addEventListener('click', () => {
      this.form.reset(); this.form.elements.namedItem('id').value = '';
      this.container.querySelector('[data-form-title]').textContent = this.config.newLabel;
    });
    this.list.addEventListener('click', async event => {
      const edit = event.target.closest('[data-edit]');
      const archive = event.target.closest('[data-archive]');
      if (!edit && !archive) return;
      const id = Number((edit || archive).dataset[edit ? 'edit' : 'archive']);
      const record = this.items.find(item => Number(item.id) === id);
      if (!record || !this.isAdmin) return;
      if (edit) {
        this.form.reset();
        this.form.elements.namedItem('id').value = record.id;
        for (const field of this.config.fields) {
          const input = this.form.elements.namedItem(field.name);
          if (input) input.value = record[field.name] ?? '';
        }
        this.container.querySelector('[data-form-title]').textContent = `Editar: ${record.nombre}`;
        this.form.scrollIntoView({ behavior: 'smooth', block: 'start' });
      } else if (confirm(`¿Archivar "${record.nombre}"? Los registros anteriores se conservarán.`)) {
        try { await this.service.archive(record.id); notify('Registro archivado.', 'success'); await this.load(); }
        catch (error) { notify(error.message, 'error'); }
      }
    });
  }

  render() {
    this.container.querySelector('[data-count]').textContent = String(this.items.length);
    if (!this.items.length) {
      this.list.innerHTML = `<div class="ca-empty">Todavía no hay registros. ${this.isAdmin ? 'Completa el formulario para agregar el primero.' : ''}</div>`;
      return;
    }
    this.list.innerHTML = this.items.map(record => {
      const details = this.config.previewFields
        .filter(key => record[key])
        .map(key => `<p><b>${h(this.config.fields.find(f => f.name === key)?.label || key)}:</b> ${h(record[key])}</p>`).join('');
      return `<article class="ca-item">
        <div class="ca-item-top"><strong>${h(record.nombre)}</strong>
        ${record.tipo ? `<span class="ca-tag">${h(record.tipo)}</span>` : ''}
        ${record.estado ? `<span class="ca-tag">${h(record.estado)}</span>` : ''}</div>
        ${details}
        ${this.isAdmin ? `<div class="ca-actions"><button type="button" class="ca-btn ca-btn-ghost" data-edit="${Number(record.id)}">Editar</button><button type="button" class="ca-btn ca-btn-ghost" data-archive="${Number(record.id)}">Archivar</button></div>` : ''}
      </article>`;
    }).join('');
  }
}
