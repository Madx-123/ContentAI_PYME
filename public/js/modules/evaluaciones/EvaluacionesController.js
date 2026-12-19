import { ApiClient } from '../../core/ApiClient.js';
import { escapeHtml as h } from '../../core/utils.js';
import { notify } from '../../ui/toast.js';

export default class EvaluacionesController {
  constructor(container) {
    this.container = container;
    this.form = container.querySelector('#evaluation-form');
    this.form.addEventListener('submit', event => this.save(event));
    this.load();
  }
  async load() {
    try {
      const [data, posts] = await Promise.all([ApiClient.getEvaluations(), ApiClient.getPosts()]);
      const menu = this.container.querySelector('#evaluation-post');
      const previous = menu.value;
      menu.innerHTML = '<option value="">Selecciona un contenido</option>' +
        (posts.posts || []).map(p => `<option value="${Number(p.id)}">${h(p.topic || 'Contenido')} — ${h(p.channel)} (v${p.versions})</option>`).join('');
      menu.value = previous;
      for (const key of ['impresiones','interacciones','clics','conversiones']) {
        this.container.querySelector(`#ev-${key}`).textContent = Number(data.totals?.[key] || 0).toLocaleString('es-PE');
      }
      const campaignsBox = this.container.querySelector('#evaluation-campaigns');
      campaignsBox.innerHTML = data.campaigns?.length
        ? `<div class="ca-comparison-wrap"><table class="ca-comparison"><thead><tr><th>Campaña</th><th>Impresiones</th><th>Clics</th><th>CTR</th><th>Conversiones</th></tr></thead><tbody>${data.campaigns.map(item => {
          const impressions = Number(item.impresiones || 0);
          const clicks = Number(item.clics || 0);
          const ctr = impressions ? (100 * clicks / impressions).toFixed(2) : '—';
          return `<tr><td>${h(item.campania)}</td><td>${impressions.toLocaleString('es-PE')}</td><td>${clicks.toLocaleString('es-PE')}</td><td>${ctr}${ctr === '—' ? '' : '%'}</td><td>${Number(item.conversiones).toLocaleString('es-PE')}</td></tr>`;
        }).join('')}</tbody></table></div>`
        : '<p class="ca-empty">Registra métricas para comparar las campañas.</p>';
      const list = this.container.querySelector('#evaluation-list');
      const n = value => Number(value || 0).toLocaleString('es-PE');
      list.innerHTML = data.items?.length ? data.items.map(row => `<div class="ca-item ev-item">
          <div class="ca-item-top"><strong>${h(row.contenido || 'Contenido')}</strong><span class="ca-tag">v${Number(row.numero_version)}</span></div>
          <p class="ev-meta">${h(row.canal)} · ${h(row.campania || 'Sin campaña')}</p>
          <div class="ev-stats">
            <span><b>${n(row.impresiones)}</b>Impresiones</span>
            <span><b>${n(row.interacciones)}</b>Interacciones</span>
            <span><b>${n(row.clics)}</b>Clics</span>
            <span><b>${n(row.conversiones)}</b>Conversiones</span>
          </div>
          ${row.observaciones ? `<p class="ev-note">${h(row.observaciones)}</p>` : ''}
        </div>`).join('') : '<p class="ca-empty">No se han registrado mediciones todavía.</p>';
    } catch (error) { notify(error.message, 'error'); }
  }
  async save(event) {
    event.preventDefault();
    if (!this.form.reportValidity()) return;
    const button = this.form.querySelector('[type="submit"]');
    button.disabled = true;
    try {
      await ApiClient.request('/evaluaciones','POST',Object.fromEntries(new FormData(this.form).entries()));
      notify('Resultados guardados y vinculados a la versión del contenido.', 'success');
      this.form.reset(); await this.load();
    } catch (error) { notify(error.message, 'error'); }
    finally { button.disabled = false; }
  }
}
