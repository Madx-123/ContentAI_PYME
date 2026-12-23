import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';
import { escapeHtml as h } from '../../core/utils.js';
import { notify } from '../../ui/toast.js';
import { previewForFormat, parseLandingJson } from './previews.js';
import { buildVisualDataUri } from './visualBuilder.js';
import { safeImage } from '../../ui/media.js';
import { ShortStudio } from './ShortStudio.js';

const FORMAT_LABELS = {
  publicacion: 'Publicación para redes sociales', descripcion_producto: 'Descripción de producto',
  descripcion_servicio: 'Descripción de servicio', anuncio: 'Anuncio publicitario', correo: 'Correo comercial',
  articulo: 'Artículo', promocion: 'Mensaje promocional', web: 'Texto para página web',
  landing: 'Landing page', cta: 'Llamados a la acción'
};
const STATUS_META = {
  none: ['Sin guardar', 'st-status-none'], draft: ['Borrador', 'st-status-draft'],
  approved: ['Aprobado', 'st-status-approved'], discarded: ['Descartado', 'st-status-discarded']
};

export default class CreatorController {
  constructor(container) {
    this.container = container;
    this.company = null;
    this.catalog = [];
    this.campaigns = [];
    this.audiences = [];
    this.target = 'producto';
    this.format = 'publicacion';
    this.channel = 'Facebook';
    this.variant = 0;
    this.generationId = null;
    this.headline = '';
    this.image = '';
    this.imagePrompt = '';
    this.tool = 'text';
    this.generating = false;
    this.previewWidth = null;
    this.resetPost();
    this.init();
  }

  $(selector) { return this.container.querySelector(selector); }

  destroy() { this.cleanupSplitter?.(); this.shortStudio?.stop(); }

  resetPost() {
    this.postId = null;
    this.status = 'none';
    this.version = 0;
    this.savedText = '';
    this.savedImage = '';
  }

  async init() {
    try {
      const res = await ApiClient.request('/empresa', 'GET');
      if (!res.company) {
        notify('Primero debes configurar los datos de tu empresa.', 'info');
        appRouter.navigate('/onboarding');
        return;
      }
      this.company = res.company;
      this.$('#display-tone').textContent = this.company.tone || 'Profesional';
      await this.loadContext();
      this.shortStudio = new ShortStudio(this);
      this.bind();
      this.switchTool('text');
      this.refreshTargetSelect();
      this.applyPrefill();
      this.renderAll();
    } catch (error) {
      notify('No se pudo iniciar el Estudio IA: ' + error.message, 'error');
    }
  }

  /** Recibe una sola vez el tema y canal enviados desde el Inicio. */
  applyPrefill() {
    let prefill = null;
    try {
      prefill = JSON.parse(sessionStorage.getItem('contentai.studio.prefill') || 'null');
      sessionStorage.removeItem('contentai.studio.prefill');
    } catch { prefill = null; }
    if (!prefill) return;
    if (prefill.channel) {
      this.container.querySelector(`#channel-picker [data-channel="${CSS.escape(prefill.channel)}"]`)?.click();
    }
    const topic = this.$('#input-topic');
    if (topic && typeof prefill.topic === 'string' && prefill.topic.trim()) {
      topic.value = prefill.topic.slice(0, 500);
      topic.dispatchEvent(new Event('input', { bubbles: true }));
      topic.focus();
    }
  }

  async loadContext() {
    try {
      const [catalog, audiences, campaigns, mode] = await Promise.all([
        ApiClient.getCatalog(), ApiClient.getAudiences(), ApiClient.getCampaigns(),
        ApiClient.request('/generar/configuracion')
      ]);
      this.catalog = catalog.items || [];
      this.audiences = audiences.items || [];
      this.campaigns = campaigns.items || [];
      this.fill('#input-audience', this.audiences, a => a.nombre);
      this.fill('#input-campaign', this.campaigns, c => c.nombre);
      this.$('#generator-mode').textContent = mode.provider === 'demo'
        ? 'Motor: Contextual PYME (sin API externa)'
        : `Motor: ${String(mode.provider).toUpperCase()} · ${mode.model}`;
    } catch (error) { notify('No se pudo cargar todo el contexto: ' + error.message, 'error'); }
  }

  fill(selector, rows, label) {
    const select = this.$(selector);
    select.replaceChildren(select.options[0]);
    rows.forEach(item => {
      const option = document.createElement('option');
      option.value = item.id;
      option.textContent = label(item);
      select.append(option);
    });
  }

  refreshTargetSelect() {
    const select = this.$('#input-target-item');
    const label = this.$('#label-target-item');
    let rows = [];
    let empty = '';
    if (this.target === 'producto' || this.target === 'servicio') {
      rows = this.catalog.filter(i => i.tipo === this.target);
      label.textContent = this.target === 'producto' ? 'Producto a promocionar' : 'Servicio a promocionar';
      empty = rows.length ? 'Selecciona…' : `No hay ${this.target}s registrados (módulo Negocio)`;
    } else if (this.target === 'campania') {
      rows = this.campaigns;
      label.textContent = 'Campaña a promocionar';
      empty = rows.length ? 'Selecciona…' : 'No hay campañas registradas (módulo Negocio)';
    } else {
      label.textContent = 'Se usará el perfil general de la empresa';
      empty = 'Perfil general';
    }
    select.replaceChildren();
    const first = document.createElement('option');
    first.value = '';
    first.textContent = empty;
    select.append(first);
    rows.forEach(r => {
      const o = document.createElement('option');
      o.value = r.id;
      o.textContent = r.nombre;
      select.append(o);
    });
    select.disabled = this.target === 'general';
    this.renderChips();
  }

  selectedItem() {
    const id = this.$('#input-target-item').value;
    if (!id) return null;
    const list = this.target === 'campania' ? this.campaigns : this.catalog;
    return list.find(x => String(x.id) === String(id)) || null;
  }

  renderChips(summary = null) {
    const chips = [];
    const item = this.selectedItem();
    chips.push(`Empresa: ${this.company.name}`);
    chips.push(`Tono: ${summary?.tono || this.company.tone || 'Profesional'}`);
    if (item) chips.push(`${this.target === 'campania' ? 'Campaña' : (item.tipo === 'servicio' ? 'Servicio' : 'Producto')}: ${item.nombre}`);
    const audience = this.audiences.find(a => String(a.id) === this.$('#input-audience').value);
    chips.push(`Público: ${audience?.nombre || summary?.publico || 'Segmento principal'}`);
    const camp = this.campaigns.find(c => String(c.id) === this.$('#input-campaign').value);
    if (camp) chips.push(`Campaña: ${camp.nombre}`);
    this.$('#context-chips').innerHTML = chips.map(c => `<span>${h(c)}</span>`).join('');
  }

  brief(variant = this.variant) {
    const topicInput = this.$('#input-topic');
    const item = this.selectedItem();
    if (!topicInput.value.trim()) {
      const name = item?.nombre || this.company.name;
      topicInput.value = `Generar ${FORMAT_LABELS[this.format].toLowerCase()} promocionando ${name}`;
      this.updateCounters();
    }
    const campaignSelect = this.$('#input-campaign').value;
    return {
      topic: topicInput.value.trim(),
      instructions: this.$('#input-instructions').value.trim(),
      objective: this.$('#input-objective').value,
      channel: this.format === 'landing' ? 'Web' : this.channel,
      format: this.format,
      catalogId: this.target === 'producto' || this.target === 'servicio' ? this.$('#input-target-item').value : '',
      audienceId: this.$('#input-audience').value,
      campaignId: this.target === 'campania' ? (this.$('#input-target-item').value || campaignSelect) : campaignSelect,
      variant
    };
  }

  async generate(variant) {
    const btn = this.$('#btn-generate');
    const again = this.$('#btn-regenerate');
    this.generating = true;
    const toolButtons = this.container.querySelectorAll('[data-tool]');
    toolButtons.forEach(b => b.disabled = true);
    btn.disabled = again.disabled = true;
    btn.querySelector('span').textContent = 'Construyendo contexto y generando…';
    try {
      const res = await ApiClient.generate(this.brief(variant));
      this.generationId = res.generationId;
      this.resetPost();
      this.$('#input-text').value = res.text;
      this.imagePrompt = this.$('#include-visual').checked ? (res.imagePrompt || '') : '';
      this.headline = res.visualHeadline || this.company.name;
      this.image = this.$('#include-visual').checked ? this.makeVisual() : '';
      this.$('#image-prompt-text').textContent = this.imagePrompt || 'Arte comercial generado.';
      if (this.format === 'landing') {
        const parsed = parseLandingJson(res.text);
        const queryInput = this.$('#media-search-query');
        if (parsed?.imageKeywords && queryInput) queryInput.value = String(parsed.imageKeywords).slice(0, 120);
      }
      this.renderChips(res.contextSummary);
      this.renderAll();
      this.switchTool(this.format === 'landing' ? 'landing' : 'edit', true);
      notify(res.message || 'Contenido generado.', 'success');
    } catch (error) {
      notify('Error al generar: ' + error.message, 'error');
    } finally {
      btn.disabled = false;
      again.disabled = false;
      this.generating = false;
      toolButtons.forEach(b => b.disabled = false);
      btn.querySelector('span').textContent = '✦ Generar contenido';
    }
  }

  makeVisual() {
    const style = this.$('#input-image-style').value;
    return buildVisualDataUri(this.headline || this.company.name, style, this.company);
  }

  updateCounters() {
    const topic = this.$('#input-topic').value;
    const text = this.$('#input-text').value;
    const words = text.trim() ? text.trim().split(/\s+/).length : 0;
    this.$('#topic-counter').textContent = `${topic.length} / 500`;
    this.$('#word-counter').textContent = `${words} palabras · ${text.length} caracteres`;
  }

  updatePreview() {
    const live = this.$('#live-preview');
    const short = this.tool === 'short';
    const imageOnly = this.tool === 'image';
    const landing = this.format === 'landing' && !short && !imageOnly;
    live.classList.toggle('st-landing-viewport', landing);
    live.hidden = short;
    live.classList.toggle('st-no-image', !this.image);
    this.$('#short-preview').hidden = !short;
    this.$('.st-state-box').hidden = short;
    this.$('#preview-note').textContent = short ? 'Video vertical local · sin audio · exportación WebM.' : imageOnly ? 'Pieza gráfica de plantilla local o fotografía cargada.' : this.format === 'landing' ? 'Vista previa de landing page; no está publicada y sus botones no envían solicitudes.' : 'Simulación visual; no representa una publicación real en redes sociales.';
    if (short) { this.shortStudio?.draw(0); return; }
    if (imageOnly) {
      const image = safeImage(this.image);
      live.innerHTML = image ? `<img class="st-image-preview" src="${h(image)}" alt="Pieza gráfica comercial">` : '<div class="preview-empty"><h3>Diseño listo para crear</h3><p>Genera una pieza gráfica o sube una foto desde el panel izquierdo.</p></div>';
      return;
    }
    const landingOptions = {
      theme: this.$('#landing-theme')?.value || 'auto',
      accent: this.$('#landing-accent')?.value || ''
    };
    live.innerHTML = previewForFormat(this.format, this.channel, this.$('#input-text').value, this.company, this.image, this.headline, landingOptions);
  }

  renderStatus() {
    const [label, cls] = STATUS_META[this.status] || STATUS_META.none;
    const badge = this.$('#post-status-badge');
    badge.textContent = label;
    badge.className = `st-status ${cls}`;
    this.$('#post-version-tag').textContent = this.version ? `v${this.version} · #${this.postId}` : '';
    const hint = this.$('#review-hint');
    const dirty = this.isDirty();
    hint.textContent = !this.$('#input-text').value.trim()
      ? 'Genera contenido para iniciar la revisión.'
      : this.postId
        ? (dirty ? 'Hay cambios sin guardar: se almacenarán como nueva versión.' : 'Versión almacenada en la base de datos.')
        : 'Aún no guardado: elige Borrador, Aprobar o Descartar.';
  }

  isDirty() {
    return this.$('#input-text').value !== this.savedText || this.image !== this.savedImage;
  }

  renderAll() {
    this.updateCounters();
    this.updatePreview();
    this.renderStatus();
  }

  switchTool(name, force = false) {
    if (this.generating && !force) return;
    const labels = {
      text: ['Generador de textos', 'Crea publicaciones, anuncios y otros textos con el contexto de tu negocio.'],
      image: ['Generador de imágenes', 'Crea diseños SVG, cambia el estilo o sube una fotografía.'],
      short: ['Mini shorts', 'Construye un video vertical de tres escenas con textos animados.'],
      landing: ['Creador de landing page', 'Genera tu propuesta comercial, añade una imagen y edita las secciones con vista previa en tiempo real.'],
      edit: ['Editar contenido', 'Modifica el texto y revisa los cambios en tiempo real.'],
      history: ['Historial de versiones', 'Consulta y recupera versiones de la publicación actual.']
    };
    if (!labels[name]) return;
    if (this.tool === 'short' && name !== 'short') this.shortStudio?.stop();
    this.tool = name;
    if (name === 'landing') this.setFormat('landing');
    else if (name === 'text' && this.format === 'landing') this.setFormat(this.textFormat || 'publicacion');
    this.$('#tool-title').textContent = labels[name][0];
    this.$('#tool-description').textContent = labels[name][1];
    this.container.querySelectorAll('[data-tool]').forEach(b => {
      b.classList.toggle('active', b.dataset.tool === name);
      b.setAttribute('aria-pressed', String(b.dataset.tool === name));
    });
    this.container.querySelectorAll('[data-tool-view]').forEach(p => p.hidden = !p.dataset.toolView.split(' ').includes(name));
    if (this.format === 'landing') this.$('#channel-picker').hidden = true;
    this.updatePreview();
    if (name === 'history') this.loadVersions();
    this.$('.st-left').scrollTop = 0;
  }

  async loadVersions() {
    const box = this.$('#versions-list');
    if (!this.postId) {
      box.innerHTML = '<p class="st-sub">Guarda el contenido para comenzar el historial de versiones.</p>';
      return;
    }
    box.textContent = 'Cargando versiones…';
    try {
      const res = await ApiClient.getVersions(this.postId);
      box.innerHTML = (res.versions || []).map(v => `
        <article class="st-version">
          <header><b>Versión ${v.numero}</b><span>${h(v.origen)} · ${h(v.autor || 'Usuario')} · ${h(v.creado_en)}</span>
          <button type="button" class="ws-mini-btn" data-restore="${v.numero}">Restaurar en editor</button></header>
          <pre>${h(v.texto)}</pre>
        </article>`).join('') || '<p class="st-sub">Sin versiones.</p>';
      this.versionRows = res.versions || [];
    } catch (error) { box.textContent = error.message; }
  }

  async persist(target) {
    const text = this.$('#input-text').value.trim();
    if (!text) { notify('Genera o redacta un texto antes de guardar.', 'error'); return; }
    const buttons = this.container.querySelectorAll('.st-review-actions button');
    buttons.forEach(b => { b.disabled = true; });
    try {
      if (!this.postId) {
        const brief = this.brief();
        const res = await ApiClient.request('/posts', 'POST', {
          channel: brief.channel, objective: brief.objective, topic: brief.topic, text,
          image: this.image, imagePrompt: this.imagePrompt, format: this.format,
          catalogId: brief.catalogId, audienceId: brief.audienceId, campaignId: brief.campaignId,
          generationId: this.generationId, status: target
        });
        this.postId = res.postId;
        this.version = 1;
      } else {
        if (this.isDirty()) {
          const res = await ApiClient.request('/posts/editar', 'POST', {
            id: this.postId, text, image: this.image, imagePrompt: this.imagePrompt
          });
          this.version = res.version;
        }
        await ApiClient.request('/posts/estado', 'POST', { id: this.postId, status: target });
      }
      this.status = target;
      this.savedText = this.$('#input-text').value;
      this.savedImage = this.image;
      this.renderStatus();
      if (this.tool === 'history') this.loadVersions();
      notify({ draft: 'Borrador guardado.', approved: 'Contenido aprobado.', discarded: 'Contenido descartado.' }[target], 'success');
    } catch (error) {
      notify('Error al guardar: ' + error.message, 'error');
    } finally {
      buttons.forEach(b => { b.disabled = false; });
    }
  }

  bindSplitter() {
    const split = this.$('#studio-split');
    const splitter = this.$('#studio-splitter');
    const rightCol = this.$('.st-right');
    if (!split || !splitter || !rightCol) return;

    const storageKey = 'contentai.studio.previewWidth';
    const desktopQuery = window.matchMedia('(min-width: 1081px)');
    const MIN_PREVIEW = 320;
    const MIN_LEFT = 320;

    const readStored = () => {
      try {
        const raw = localStorage.getItem(storageKey);
        const value = raw === null ? NaN : Number(raw);
        return Number.isFinite(value) && value > 0 ? Math.round(value) : null;
      } catch (_) { return null; }
    };

    const writeStored = (value) => {
      try {
        if (value === null) localStorage.removeItem(storageKey);
        else localStorage.setItem(storageKey, String(value));
      } catch (_) { /* Ignorar si storage no está disponible */ }
    };

    const getBounds = () => {
      const splitWidth = split.getBoundingClientRect().width;
      const splitterWidth = splitter.getBoundingClientRect().width || 14;
      const max = Math.max(MIN_PREVIEW, Math.floor(splitWidth - splitterWidth - MIN_LEFT));
      return { min: MIN_PREVIEW, max };
    };

    const syncAria = () => {
      if (!desktopQuery.matches) return;
      const { min, max } = getBounds();
      const current = Math.round(rightCol.getBoundingClientRect().width);
      splitter.setAttribute('aria-valuemin', String(min));
      splitter.setAttribute('aria-valuemax', String(max));
      splitter.setAttribute('aria-valuenow', String(Math.max(min, Math.min(max, current))));
    };

    const applyWidth = (value, clamp = true) => {
      if (!desktopQuery.matches || value === null) {
        split.style.removeProperty('--st-preview-width');
        syncAria();
        return null;
      }
      const { min, max } = getBounds();
      const next = clamp ? Math.max(min, Math.min(max, Math.round(value))) : Math.round(value);
      split.style.setProperty('--st-preview-width', `${next}px`);
      syncAria();
      return next;
    };

    this.previewWidth = readStored();
    if (this.previewWidth !== null) applyWidth(this.previewWidth);
    else syncAria();

    let dragState = null;

    splitter.addEventListener('pointerdown', (e) => {
      if (e.button !== 0 || !desktopQuery.matches) return;
      e.preventDefault();
      splitter.focus({ preventScroll: true });
      dragState = {
        pointerId: e.pointerId,
        startX: e.clientX,
        startWidth: rightCol.getBoundingClientRect().width
      };
      split.classList.add('is-resizing');
      try { splitter.setPointerCapture(e.pointerId); } catch (_) {}
    });

    splitter.addEventListener('pointermove', (e) => {
      if (!dragState || e.pointerId !== dragState.pointerId) return;
      const delta = dragState.startX - e.clientX;
      this.previewWidth = applyWidth(dragState.startWidth + delta);
    });

    const endDrag = (e) => {
      if (!dragState || (e.pointerId !== undefined && e.pointerId !== dragState.pointerId)) return;
      const pointerId = dragState.pointerId;
      dragState = null;
      split.classList.remove('is-resizing');
      try {
        if (splitter.hasPointerCapture(pointerId)) splitter.releasePointerCapture(pointerId);
      } catch (_) {}
      if (this.previewWidth !== null) writeStored(this.previewWidth);
    };

    splitter.addEventListener('pointerup', endDrag);
    splitter.addEventListener('pointercancel', endDrag);

    splitter.addEventListener('dblclick', () => {
      this.previewWidth = null;
      applyWidth(null);
      writeStored(null);
    });

    splitter.addEventListener('keydown', (e) => {
      if (!desktopQuery.matches) return;
      const step = e.shiftKey ? 60 : 24;
      const current = this.previewWidth ?? rightCol.getBoundingClientRect().width;
      const { min, max } = getBounds();
      let next = null;
      if (e.key === 'ArrowLeft') next = current + step;
      else if (e.key === 'ArrowRight') next = current - step;
      else if (e.key === 'Home') next = min;
      else if (e.key === 'End') next = max;
      else if (e.key === 'Enter') {
        e.preventDefault();
        this.previewWidth = null;
        applyWidth(null);
        writeStored(null);
        return;
      } else return;
      e.preventDefault();
      this.previewWidth = applyWidth(next);
      writeStored(this.previewWidth);
    });

    const handleResize = () => {
      if (!desktopQuery.matches) {
        split.style.removeProperty('--st-preview-width');
        return;
      }
      if (this.previewWidth !== null) applyWidth(this.previewWidth);
      else syncAria();
    };
    window.addEventListener('resize', handleResize);
    this.cleanupSplitter = () => window.removeEventListener('resize', handleResize);
  }

  bind() {
    this.bindSplitter();
    this.$('#target-tabs').addEventListener('click', e => {
      const b = e.target.closest('[data-target]');
      if (!b) return;
      this.target = b.dataset.target;
      this.container.querySelectorAll('#target-tabs button').forEach(x => x.classList.toggle('active', x === b));
      this.refreshTargetSelect();
    });
    this.$('#input-target-item').addEventListener('change', () => {
      const item = this.selectedItem();
      if (item && this.target === 'campania') this.$('#input-campaign').value = item.id;
      if (item && (this.target === 'producto' || this.target === 'servicio')) {
        const f = this.target === 'servicio' ? 'descripcion_servicio' : 'descripcion_producto';
        if (this.format === 'publicacion') this.setFormat(f === 'descripcion_servicio' ? 'publicacion' : 'publicacion');
      }
      this.renderChips();
    });
    ['#input-audience', '#input-campaign'].forEach(s => this.$(s).addEventListener('change', () => this.renderChips()));

    this.$('#format-grid').addEventListener('click', e => {
      const b = e.target.closest('[data-format]');
      if (b) this.setFormat(b.dataset.format);
    });
    this.$('#channel-picker').addEventListener('click', e => {
      const b = e.target.closest('[data-channel]');
      if (!b) return;
      this.channel = b.dataset.channel;
      this.container.querySelectorAll('#channel-picker .platform-button').forEach(x => x.classList.toggle('active', x === b));
      this.updatePreview();
    });
    // Menú independiente del sidebar principal. Conserva la preferencia local.
    const tools = this.$('#studio-tools');
    const toggle = this.$('#studio-tools-toggle');
    const storageKey = 'contentai.studio.toolsCollapsed';
    let collapsed = window.matchMedia('(max-width: 640px)').matches;
    try {
      const stored = localStorage.getItem(storageKey);
      if (stored === 'true' || stored === 'false') collapsed = stored === 'true';
    } catch (_) { /* Si el navegador bloquea storage, el menú sigue funcionando. */ }
    const applyToolsState = () => {
      tools.classList.toggle('is-collapsed', collapsed);
      toggle.setAttribute('aria-expanded', String(!collapsed));
      const label = collapsed ? 'Expandir herramientas' : 'Contraer herramientas';
      toggle.setAttribute('aria-label', label);
      toggle.title = label;
    };
    applyToolsState();
    toggle.addEventListener('click', () => {
      collapsed = !collapsed;
      applyToolsState();
      try { localStorage.setItem(storageKey, String(collapsed)); } catch (_) {}
    });
    this.$('#studio-tools').addEventListener('click', e => {
      const b = e.target.closest('[data-tool]');
      if (b) this.switchTool(b.dataset.tool);
    });
    this.shortStudio.bind();
    this.$('#btn-download-visual').addEventListener('click', () => {
      const url = safeImage(this.image);
      if (!url) { notify('Primero genera o carga una imagen.', 'error'); return; }
      const a = document.createElement('a');
      a.href = url;
      a.download = url.startsWith('data:image/svg+xml') ? 'contentai-arte.svg' : (url.split('/').pop().split('?')[0] || 'contentai-imagen');
      a.click();
    });
    this.$('#input-topic').addEventListener('input', () => this.updateCounters());
    this.$('#input-text').addEventListener('input', () => { this.updateCounters(); this.updatePreview(); this.renderStatus(); });
    this.$('#input-image-style').addEventListener('change', () => {
      if (this.image.startsWith('data:image/svg+xml')) { this.image = this.makeVisual(); this.renderAll(); }
    });

    this.$('#btn-generate').addEventListener('click', () => this.generate(this.variant));
    this.$('#btn-regenerate').addEventListener('click', () => { this.variant++; this.generate(this.variant); });

    this.$('#btn-new-visual').addEventListener('click', () => {
      this.headline = this.$('#visual-title').value.trim() || this.selectedItem()?.nombre || this.headline || this.company.name;
      this.imagePrompt = `Pieza SVG local: ${this.headline}`;
      this.$('#image-prompt-text').textContent = this.imagePrompt;
      this.image = this.makeVisual();
      this.renderAll();
      notify('Mockup visual actualizado (simulación, no es imagen generada por IA).', 'info');
    });
    this.$('#btn-remove-image').addEventListener('click', () => { this.image = ''; this.imagePrompt = ''; this.$('#image-prompt-text').textContent = 'Sin pieza gráfica adjunta.'; this.renderAll(); });
    this.$('#landing-theme')?.addEventListener('change', () => this.updatePreview());
    this.$('#landing-accent')?.addEventListener('input', () => this.updatePreview());
    this.$('#btn-ai-image')?.addEventListener('click', async () => {
      const btn = this.$('#btn-ai-image');
      const prompt = this.$('#visual-title').value.trim() || this.imagePrompt || this.$('#input-topic').value.trim() || this.company.name;
      btn.disabled = true;
      const original = btn.textContent;
      btn.textContent = 'Generando…';
      try {
        const res = await ApiClient.generateImage(prompt);
        if (!res.configured || !res.url) {
          notify(res.message || 'Configura OPENAI_API_KEY en Configuración para generar imágenes IA.', 'info');
          return;
        }
        this.image = res.url;
        this.imagePrompt = prompt;
        this.$('#image-prompt-text').textContent = `Imagen IA generada (${res.model || 'OpenAI'}).`;
        this.renderAll();
        notify(res.message || 'Imagen generada con IA.', 'success');
      } catch (error) {
        notify(error.message, 'error');
      } finally {
        btn.disabled = false;
        btn.textContent = original;
      }
    });
    this.$('#btn-search-photos')?.addEventListener('click', async () => {
      const btn = this.$('#btn-search-photos');
      const queryInput = this.$('#media-search-query');
      const grid = this.$('#media-results');
      const query = (queryInput.value.trim() || this.selectedItem()?.nombre || this.company.sector || this.company.name || '').trim();
      if (!query) { notify('Escribe palabras clave para buscar fotos.', 'error'); return; }
      queryInput.value = query;
      btn.disabled = true;
      const original = btn.textContent;
      btn.textContent = 'Buscando…';
      try {
        const res = await ApiClient.searchMedia(query, 6);
        if (!res.configured) {
          grid.hidden = true;
          grid.innerHTML = '';
          notify(res.message || 'Configura una clave gratis de Pexels o Unsplash en Configuración.', 'info');
          return;
        }
        const items = res.items || [];
        if (!items.length) {
          grid.hidden = true;
          grid.innerHTML = '';
          notify(res.message || 'Sin resultados para esa búsqueda.', 'info');
          return;
        }
        grid.innerHTML = items.map((item, idx) => `<button type="button" class="st-media-thumb" data-media-idx="${idx}" title="${h(item.alt || item.author)}"><img src="${h(safeImage(item.thumb))}" alt="${h(item.alt || 'Foto sugerida')}" loading="lazy"></button>`).join('');
        grid.hidden = false;
        this.mediaSearchItems = items;
        notify(res.message || 'Selecciona una foto para aplicarla.', 'success');
      } catch (error) {
        notify(error.message, 'error');
      } finally {
        btn.disabled = false;
        btn.textContent = original;
      }
    });
    this.$('#media-results')?.addEventListener('click', e => {
      const btn = e.target.closest('[data-media-idx]');
      if (!btn) return;
      const item = (this.mediaSearchItems || [])[Number(btn.dataset.mediaIdx)];
      if (!item?.url) return;
      this.image = item.url;
      this.imagePrompt = `Foto de ${item.author || item.source} (${item.source})`;
      this.$('#image-prompt-text').textContent = this.imagePrompt;
      this.renderAll();
      notify('Foto aplicada a la vista previa.', 'success');
    });
    this.$('#input-upload-image').addEventListener('change', async e => {
      const file = e.target.files?.[0];
      if (!file) return;
      try {
        const res = await ApiClient.request('/posts/imagen', 'POST', { image: file });
        this.image = res.url;
        this.imagePrompt = `Imagen subida: ${file.name}`;
        this.$('#image-prompt-text').textContent = this.imagePrompt;
        this.renderAll();
        notify('Fotografía aplicada a la vista previa.', 'success');
      } catch (error) { notify(error.message, 'error'); }
    });

    this.$('#btn-copy').addEventListener('click', async () => {
      const v = this.$('#input-text').value;
      if (!v.trim()) { notify('No hay texto para copiar.', 'error'); return; }
      try { await navigator.clipboard.writeText(v); notify('Texto copiado.', 'success'); }
      catch { this.$('#input-text').select(); notify('Presiona Ctrl+C para copiar.', 'info'); }
    });
    this.$('#btn-clear').addEventListener('click', () => { this.$('#input-text').value = ''; this.renderAll(); });

    this.$('#btn-save-draft').addEventListener('click', () => this.persist('draft'));
    this.$('#btn-approve').addEventListener('click', () => this.persist('approved'));
    this.$('#btn-discard').addEventListener('click', () => {
      if (confirm('¿Descartar este contenido? Se conservará en la biblioteca con estado Descartado.')) this.persist('discarded');
    });

    this.$('#versions-list').addEventListener('click', e => {
      const b = e.target.closest('[data-restore]');
      if (!b) return;
      const v = (this.versionRows || []).find(x => String(x.numero) === b.dataset.restore);
      if (!v) return;
      this.$('#input-text').value = v.texto;
      this.renderAll();
      this.switchTool('edit');
      notify(`Versión ${v.numero} cargada. Guarda para crear una nueva versión.`, 'info');
    });
  }

  setFormat(format) {
    if (format !== 'landing') this.textFormat = format;
    this.format = format;
    this.container.querySelectorAll('#format-grid .st-format').forEach(b => b.classList.toggle('active', b.dataset.format === format));
    this.updatePreview();
  }
}
