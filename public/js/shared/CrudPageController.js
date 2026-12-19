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
      this.list.innerHTML = `<div class="ca-empty"><strong>Todavía no hay registros</strong><span>${this.isAdmin ? 'Completa el formulario para agregar el primero. La IA lo usará como contexto al generar.' : 'El administrador de tu empresa aún no registró información aquí.'}</span></div>`;
      return;
    }
    const tag = value => {
      const key = String(value).toLowerCase().replace(/[^a-z]/g, '');
      return `<span class="ca-tag ca-tag--${key}">${h(value)}</span>`;
    };
    const editIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>';
    const archiveIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h18v4H3zM5 8v12h14V8M10 12h4"/></svg>';
    this.list.innerHTML = this.items.map(record => {
      const details = this.config.previewFields
        .filter(key => record[key])
        .map(key => `<div><dt>${h(this.config.fields.find(f => f.name === key)?.label || key)}</dt><dd>${h(record[key])}</dd></div>`).join('');
      const initial = h(String(record.nombre || '?').trim().charAt(0).toUpperCase());
      return `<article class="ca-item">
        <div class="ca-item-head">
          <span class="ca-item-mark" aria-hidden="true">${initial}</span>
          <div class="ca-item-top"><strong>${h(record.nombre)}</strong>
          ${record.tipo ? tag(record.tipo) : ''}
          ${record.estado ? tag(record.estado) : ''}</div>
        </div>
        ${details ? `<dl class="ca-item-details">${details}</dl>` : ''}
        ${this.isAdmin ? `<div class="ca-actions"><button type="button" class="ca-btn ca-btn-ghost ca-btn-sm" data-edit="${Number(record.id)}">${editIcon}Editar</button><button type="button" class="ca-btn ca-btn-ghost ca-btn-sm" data-archive="${Number(record.id)}">${archiveIcon}Archivar</button></div>` : ''}
      </article>`;
    }).join('');
  }
}
