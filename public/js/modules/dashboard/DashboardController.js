import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';
import { escapeHtml as h } from '../../core/utils.js';

const CHANNELS = {
  facebook: ['FB', 'ch-fb'], instagram: ['IG', 'ch-ig'], tiktok: ['TT', 'ch-tk'],
  whatsapp: ['WA', 'ch-wa'], email: ['@', 'ch-em']
};
const STATUS = { approved: ['Aprobado', 'approved'], discarded: ['Descartado', 'discarded'], draft: ['Borrador', 'draft'] };
const ENGINES = {
  demo: ['Motor Contextual PYME', 'Redacta con los datos de tu negocio sin servicios externos. Conecta OpenAI o Gemini cuando agregues tu clave.'],
  openai: ['OpenAI', 'Conectado con tu clave de OpenAI.'],
  gemini: ['Google Gemini', 'Conectado con tu clave de Google Gemini.']
};

const relativeTime = value => {
  const date = new Date(String(value || '').replace(' ', 'T'));
  if (Number.isNaN(date.getTime())) return '';
  const seconds = Math.round((date.getTime() - Date.now()) / 1000);
  const rtf = new Intl.RelativeTimeFormat('es', { numeric: 'auto' });
  const units = [['year', 31536000], ['month', 2592000], ['week', 604800], ['day', 86400], ['hour', 3600], ['minute', 60]];
  for (const [unit, size] of units) {
    if (Math.abs(seconds) >= size) return rtf.format(Math.round(seconds / size), unit);
  }
  return 'hace un momento';
};

export default class DashboardController {
  constructor(container) {
    this.container = container;
    this.channel = 'Facebook';
    this.$ = selector => this.container.querySelector(selector);
    this.bindEvents();
    this.init();
  }

  async init() {
    const today = new Intl.DateTimeFormat('es-PE', { weekday: 'long', day: 'numeric', month: 'long' }).format(new Date());
    this.$('#dash-date').textContent = today.toUpperCase();

    let session;
    try {
      session = await ApiClient.request('/session', 'GET');
    } catch {
      appRouter.navigate('/login');
      return;
    }
    if (!session.user) {
      appRouter.navigate('/login');
      return;
    }
    this.$('#user-name').textContent = session.user.name.split(' ')[0];
    if (session.user.rol === 'empleado') this.container.querySelectorAll('.admin-only').forEach(node => node.remove());

    // Cada bloque se carga por separado: un fallo no deja vacío el resto del panel.
    const [company, posts, engine, evaluations, catalog, audiences, campaigns, brand] = await Promise.allSettled([
      ApiClient.request('/empresa'), ApiClient.request('/posts'), ApiClient.request('/generar/configuracion'),
      ApiClient.request('/evaluaciones'), ApiClient.request('/catalogo'), ApiClient.request('/publicos'),
      ApiClient.request('/campanias'), ApiClient.request('/marca')
    ]);
    const value = result => (result.status === 'fulfilled' ? result.value : null);

    const companyData = value(company)?.company;
    if (companyData?.name) this.$('#dash-company').textContent = companyData.name;

    this.renderPosts(value(posts)?.posts);
    this.renderEngine(value(engine));
    this.renderConversions(value(evaluations));
    this.renderContext({
      empresa: companyData ? 1 : 0,
      catalogo: value(catalog)?.items?.length ?? 0,
      publicos: value(audiences)?.items?.length ?? 0,
      marca: this.brandReady(value(brand)?.marca) ? 1 : 0,
      campanias: value(campaigns)?.items?.length ?? 0
    });
  }

  brandReady(brand) {
    return Boolean(brand && brand.tono && (brand.estilo || brand.valores || brand.palabras_clave));
  }

  renderPosts(posts) {
    const container = this.$('#recent-posts-container');
    if (!Array.isArray(posts)) {
      container.innerHTML = '<p class="dash-error">No se pudieron cargar las publicaciones.</p>';
      return;
    }
    const approved = posts.filter(p => p.status === 'approved').length;
    const drafts = posts.filter(p => p.status === 'draft').length;
    this.$('#metric-posts').textContent = posts.length;
    this.$('#metric-approved').textContent = approved;
    this.$('#metric-drafts').textContent = drafts;
    this.$('#metric-approved-bar').style.width = posts.length ? `${Math.round(100 * approved / posts.length)}%` : '0%';

    if (!posts.length) {
      container.innerHTML = `
        <div class="dash-empty">
          <strong>Tu primera idea empieza aquí</strong>
          <span>Escribe un tema arriba y guarda la propuesta para verla en tu biblioteca.</span>
        </div>`;
      return;
    }

    container.innerHTML = posts.slice(0, 5).map(post => {
      const [abbr, tone] = CHANNELS[String(post.channel || '').toLowerCase()] || [String(post.channel || '?').slice(0, 2), 'ch-default'];
      const [label, status] = STATUS[post.status] || STATUS.draft;
      const preview = String(post.text || '').replace(/[*_#>`]+/g, '').replace(/\s+/g, ' ').trim();
      return `
        <button class="recent-row" type="button" data-id="${Number(post.id)}">
          <span class="recent-channel ${tone}" aria-hidden="true">${h(abbr)}</span>
          <span class="recent-title">
            <strong>${h(post.topic || 'Sin título')}</strong>
            <small>${h(post.channel)} · ${h(relativeTime(post.updatedAt))}${preview ? ` · ${h(preview.slice(0, 70))}${preview.length > 70 ? '…' : ''}` : ''}</small>
          </span>
          <span class="tag tag--${status}">${label}</span>
        </button>`;
    }).join('');
  }

  renderEngine(engine) {
    const provider = engine?.provider || 'demo';
    const [name, hint] = ENGINES[provider] || [provider, ''];
    this.$('#engine-name').textContent = name;
    this.$('#engine-model').textContent = engine?.model || '—';
    this.$('#engine-hint').textContent = engine ? hint : 'No se pudo consultar el estado del motor.';
    const status = this.$('#engine-status');
    status.classList.toggle('is-demo', provider === 'demo');
    status.lastChild.textContent = provider === 'demo' ? ' Modo demo' : ' Conectado';
  }

  renderConversions(data) {
    const totals = data?.totals || {};
    this.$('#metric-conversions').textContent = Number(totals.conversiones || 0).toLocaleString('es-PE');
    const records = Number(totals.registros || 0);
    this.$('#metric-conversions-note').textContent = records
      ? `${records} ${records === 1 ? 'medición registrada' : 'mediciones registradas'}`
      : 'Registra resultados para medir';
  }

  renderContext(counts) {
    const keys = Object.keys(counts);
    const done = keys.filter(key => counts[key] > 0).length;
    const percent = Math.round((done / keys.length) * 100);
    const ring = this.$('#context-ring');
    ring.style.setProperty('--p', percent);
    ring.setAttribute('aria-label', `Contexto completo al ${percent}%`);
    this.$('#context-percent').textContent = `${percent}%`;
    for (const key of keys) {
      const item = this.$(`#context-checklist [data-key="${key}"]`);
      if (!item) continue;
      const ready = counts[key] > 0;
      item.classList.toggle('is-done', ready);
      const countable = ['catalogo', 'publicos', 'campanias'].includes(key);
      item.querySelector('b').textContent = ready ? (countable ? String(counts[key]) : 'Listo') : 'Completar';
    }
  }

  bindEvents() {
    this.$('#dash-prompt')?.addEventListener('submit', event => {
      event.preventDefault();
      const topic = this.$('#dash-topic').value.trim();
      try {
        sessionStorage.setItem('contentai.studio.prefill', JSON.stringify({ topic, channel: this.channel }));
      } catch { /* almacenamiento no disponible: el estudio abre vacío */ }
      appRouter.navigate('/crear');
    });

    this.container.querySelector('.ws-channel-pills')?.addEventListener('click', event => {
      const pill = event.target.closest('[data-channel]');
      if (!pill) return;
      this.channel = pill.dataset.channel;
      this.container.querySelectorAll('.ws-channel-pill').forEach(node => {
        node.classList.toggle('active', node === pill);
        node.setAttribute('aria-pressed', String(node === pill));
      });
    });

    this.$('#btn-go-library')?.addEventListener('click', () => appRouter.navigate('/biblioteca'));
    this.$('#recent-posts-container')?.addEventListener('click', event => {
      if (event.target.closest('[data-id]')) appRouter.navigate('/biblioteca');
    });
  }
}
