import { ApiClient } from '../../core/ApiClient.js';
import { escapeHtml as h, initials } from '../../core/utils.js';
import { safeImage } from '../../ui/media.js';
import { notify } from '../../ui/toast.js';

export default class AdminController {
  constructor(container) {
    this.container = container;
    const route = window.location.hash.replace('#', '').split('?')[0];
    this.module = ({
      '/admin-negocio': 'negocio',
      '/admin-configuracion': 'configuracion',
      '/admin-facturacion': 'facturacion',
    })[route] || 'negocio';

    this.bizState = null;
    this.billingState = null;
    this.selectedCycle = 'mensual';
    this.activeInvoice = null;

    this.bindSharedModals();

    if (this.module === 'negocio') {
      this.bindNegocio();
      this.loadNegocio();
    } else if (this.module === 'facturacion') {
      this.bindFacturacion();
      this.loadFacturacion();
    } else if (this.module === 'configuracion') {
      this.bindConfiguracion();
      this.loadConfiguracion();
    }
  }

  setText(sel, val) {
    const el = this.container.querySelector(sel);
    if (el) el.textContent = String(val ?? '');
  }

  setVal(sel, val) {
    const el = this.container.querySelector(sel);
    if (el && val !== undefined && val !== null) el.value = String(val);
  }

  openModal(id) {
    const m = this.container.querySelector(`#${id}`);
    if (m) m.hidden = false;
  }

  closeModal(id) {
    const m = this.container.querySelector(`#${id}`);
    if (m) m.hidden = true;
  }

  bindSharedModals() {
    this.container.querySelectorAll('[data-close-modal]').forEach(btn => {
      btn.addEventListener('click', () => this.closeModal(btn.dataset.closeModal));
    });
    this.container.querySelectorAll('.adm-modal-backdrop').forEach(backdrop => {
      backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) backdrop.hidden = true;
      });
    });
  }

  /* =========================================================================
     MÓDULO 1: NEGOCIO · PERFIL DIGITAL PYME (LOS 6 PILARES DE CONTEXTO IA)
     ========================================================================= */
  async loadNegocio() {
    try {
      const data = await ApiClient.request('/admin/resumen-negocio', 'GET');
      this.bizState = data;
      this.renderNegocioOverview(data);
    } catch (error) {
      notify(error.message || 'Configura primero los datos iniciales de tu empresa.', 'info');
    }
  }

  renderNegocioOverview(data) {
    const c = data.company || {};
    const b = data.brand || {};
    const counts = data.counts || {};
    const pillars = data.pillars || {};

    this.setText('#biz-banner-title', c.name ? `Perfil Digital · ${c.name}` : 'Perfil Digital de tu PYME');
    this.setText('#biz-completeness-label', `${data.completeness ?? 0}% (${data.completedPillars ?? 0}/6 pilares)`);
    const bar = this.container.querySelector('#biz-completeness-bar');
    if (bar) bar.style.width = `${data.completeness ?? 0}%`;

    this.setText('#stat-count-prod', counts.products ?? 0);
    this.setText('#stat-count-serv', counts.services ?? 0);
    this.setText('#stat-count-camp', counts.activeCampaigns ?? 0);

    for (const [key, ok] of Object.entries(pillars)) {
      const badge = this.container.querySelector(`[data-pillar-status="${key}"]`);
      if (badge) badge.textContent = ok ? '✓' : '';
    }

    // Pilar 1: Empresa
    this.setVal('#emp-nombre', c.name || '');
    this.setVal('#emp-sector', c.sector || '');
    this.setVal('#emp-ciudad', c.city || '');
    this.setVal('#emp-productos', c.offer || '');
    this.setVal('#emp-clientes', c.audience || '');
    this.setVal('#emp-diferencia', c.differentiator || '');
    if (c.tone) {
      const sel = this.container.querySelector('#emp-tono-base');
      if (sel) {
        if (![...sel.options].some(o => o.value === c.tone)) {
          const opt = document.createElement('option');
          opt.value = c.tone;
          opt.textContent = c.tone;
          sel.append(opt);
        }
        sel.value = c.tone;
      }
    }

    const logoBox = this.container.querySelector('#biz-logo-preview');
    const logoUrl = safeImage(c.logo || '');
    if (logoBox) {
      logoBox.innerHTML = logoUrl ? `<img src="${h(logoUrl)}" alt="Logo">` : h(initials(c.name || 'PYME'));
    }

    const activeChannels = new Set((c.channels || []).map(x => String(x).trim()));
    if (activeChannels.size > 0) {
      this.container.querySelectorAll('#emp-canales-group .adm-channel-chip').forEach(chip => {
        const input = chip.querySelector('input');
        const checked = activeChannels.has(input.value);
        input.checked = checked;
        chip.classList.toggle('is-checked', checked);
      });
    }

    // Pilar 2 y 3: Productos y Servicios
    this.setText('#badge-total-productos', `${(data.products || []).length} productos`);
    this.setText('#badge-total-servicios', `${(data.services || []).length} servicios`);
    this.renderCatalogCards('#list-pillar-productos', data.products || [], 'producto');
    this.renderCatalogCards('#list-pillar-servicios', data.services || [], 'servicio');

    // Pilar 4: Públicos
    this.setText('#badge-total-publicos', `${(data.audiences || []).length} segmentos`);
    this.renderAudienceCards(data.audiences || []);

    // Pilar 5: Identidad de Marca
    this.setVal('#marca-tono', b.tono || c.tone || '');
    this.setVal('#marca-estilo', b.estilo || '');
    this.setVal('#marca-valores', b.valores || '');
    this.setVal('#marca-propuesta', b.propuesta_valor || c.differentiator || '');
    this.setVal('#marca-keywords', b.palabras_clave || '');
    this.setVal('#marca-restricciones', b.restricciones || '');

    // Pilar 6: Campañas
    this.setText('#badge-total-campanias', `${(data.campaigns || []).length} campañas`);
    this.renderCampaignCards(data.campaigns || []);

    // JSON Preview
    const viewer = this.container.querySelector('#context-json-viewer');
    if (viewer) viewer.textContent = JSON.stringify(data.contextPreview || {}, null, 2);
  }

  renderCatalogCards(selector, items, tipo) {
    const box = this.container.querySelector(selector);
    if (!box) return;
    if (!items.length) {
      box.innerHTML = `
        <div class="adm-empty" style="grid-column: 1 / -1;">
          <h4>Aún no has registrado ${tipo === 'servicio' ? 'servicios' : 'productos'}</h4>
          <p style="margin:0;font-size:12.5px;">Usa el formulario de la izquierda para añadir el primero y habilitarlo en el Estudio IA.</p>
        </div>`;
      return;
    }

    box.innerHTML = items.map(item => `
      <article class="adm-item-card">
        <div>
          <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
            <span class="adm-badge ${tipo === 'servicio' ? 'adm-badge-analista' : 'adm-badge-editor'}">${tipo === 'servicio' ? 'Servicio' : 'Producto'}</span>
            ${item.precio_referencia ? `<strong style="font-size:12px;color:#111317;">${h(item.precio_referencia)}</strong>` : ''}
          </div>
          <h4>${h(item.nombre)}</h4>
          ${item.descripcion ? `<p>${h(item.descripcion)}</p>` : ''}
          <div class="adm-item-meta">
            ${item.caracteristicas ? `<span><b>Características:</b> ${h(item.caracteristicas)}</span>` : ''}
            ${item.beneficios ? `<span><b>Beneficios:</b> ${h(item.beneficios)}</span>` : ''}
          </div>
        </div>
        <div class="adm-item-foot">
          <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" data-edit-cat="${item.id}" data-cat-type="${tipo}">Editar</button>
          <button type="button" class="adm-btn adm-btn-danger adm-btn-sm" data-arch-cat="${item.id}">Archivar</button>
        </div>
      </article>
    `).join('');
  }

  renderAudienceCards(items) {
    const box = this.container.querySelector('#list-pillar-publicos');
    if (!box) return;
    if (!items.length) {
      box.innerHTML = `
        <div class="adm-empty" style="grid-column: 1 / -1;">
          <h4>Sin segmentos de público objetivo aún</h4>
          <p style="margin:0;font-size:12.5px;">Registra a quién le vendes para personalizar argumentos, correos y anuncios.</p>
        </div>`;
      return;
    }

    box.innerHTML = items.map(item => `
      <article class="adm-item-card">
        <div>
          <span class="adm-badge adm-badge-admin">Segmento Cliente</span>
          <h4>${h(item.nombre)}</h4>
          <p>${h(item.descripcion)}</p>
          <div class="adm-item-meta">
            ${item.necesidades ? `<span><b>Necesidades:</b> ${h(item.necesidades)}</span>` : ''}
            ${item.canales ? `<span><b>Canales:</b> ${h(item.canales)}</span>` : ''}
          </div>
        </div>
        <div class="adm-item-foot">
          <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" data-edit-pub="${item.id}">Editar</button>
          <button type="button" class="adm-btn adm-btn-danger adm-btn-sm" data-arch-pub="${item.id}">Archivar</button>
        </div>
      </article>
    `).join('');
  }

  renderCampaignCards(items) {
    const box = this.container.querySelector('#list-pillar-campanias');
    if (!box) return;
    if (!items.length) {
      box.innerHTML = `
        <div class="adm-empty" style="grid-column: 1 / -1;">
          <h4>No hay campañas comerciales registradas</h4>
          <p style="margin:0;font-size:12.5px;">Crea una campaña activa para alinear todas las piezas generadas bajo una misma meta.</p>
        </div>`;
      return;
    }

    box.innerHTML = items.map(item => {
      const badgeCls = item.estado === 'activa' ? 'adm-badge-active' : (item.estado === 'borrador' ? 'adm-badge-pending' : 'adm-badge-muted');
      const dates = [item.fecha_inicio, item.fecha_fin].filter(Boolean).join(' → ');
      return `
        <article class="adm-item-card">
          <div>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
              <span class="adm-badge ${badgeCls}">${h((item.estado || 'activa').toUpperCase())}</span>
              ${item.canal ? `<small style="color:#667085;font-weight:700;">${h(item.canal)}</small>` : ''}
            </div>
            <h4>${h(item.nombre)}</h4>
            <p><strong>Objetivo:</strong> ${h(item.objetivo)}</p>
            <div class="adm-item-meta">
              ${item.descripcion ? `<span>${h(item.descripcion)}</span>` : ''}
              ${dates ? `<span><b>Vigencia:</b> ${h(dates)}</span>` : ''}
            </div>
          </div>
          <div class="adm-item-foot">
            <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" data-edit-camp="${item.id}">Editar</button>
            <button type="button" class="adm-btn adm-btn-danger adm-btn-sm" data-arch-camp="${item.id}">Archivar</button>
          </div>
        </article>
      `;
    }).join('');
  }

  bindNegocio() {
    // Pestañas de los 6 pilares
    this.container.querySelectorAll('[data-pillar-tab]').forEach(tab => {
      tab.addEventListener('click', () => {
        const target = tab.dataset.pillarTab;
        this.container.querySelectorAll('[data-pillar-tab]').forEach(t => t.classList.toggle('active', t === tab));
        this.container.querySelectorAll('[data-pillar-panel]').forEach(p => {
          p.hidden = p.dataset.pillarPanel !== target;
        });
      });
    });

    // Inspector JSON
    this.container.querySelector('#btn-inspect-context')?.addEventListener('click', () => {
      this.openModal('modal-context-json');
    });

    // Chips de canales
    this.container.querySelectorAll('#emp-canales-group .adm-channel-chip').forEach(chip => {
      chip.addEventListener('click', () => {
        const input = chip.querySelector('input');
        setTimeout(() => chip.classList.toggle('is-checked', input.checked), 0);
      });
    });

    // Subir logo
    this.container.querySelector('#biz-logo-input')?.addEventListener('change', async (e) => {
      const file = e.target.files?.[0];
      if (!file) return;
      try {
        await ApiClient.request('/empresa/logo', 'POST', { logo: file });
        notify('Logo empresarial actualizado.', 'success');
        await this.loadNegocio();
      } catch (err) {
        notify(err.message, 'error');
      }
    });

    // Guardar Pilar 1: Empresa
    this.container.querySelector('#form-pillar-empresa')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const canales = [...this.container.querySelectorAll('#emp-canales-group input:checked')].map(i => i.value).join(',');
      const payload = {
        nombre: this.container.querySelector('#emp-nombre').value.trim(),
        sector: this.container.querySelector('#emp-sector').value.trim(),
        ciudad: this.container.querySelector('#emp-ciudad').value.trim(),
        tono: this.container.querySelector('#emp-tono-base').value,
        productos: this.container.querySelector('#emp-productos').value.trim(),
        clientes: this.container.querySelector('#emp-clientes').value.trim(),
        diferencia: this.container.querySelector('#emp-diferencia').value.trim(),
        canales,
      };
      try {
        const res = await ApiClient.request('/empresa', 'POST', payload);
        notify(res.message || 'Información de la empresa guardada.', 'success');
        const headerCompany = document.querySelector('#layout-company-name');
        if (headerCompany && payload.nombre) headerCompany.textContent = payload.nombre;
        await this.loadNegocio();
      } catch (err) {
        notify(err.message, 'error');
      }
    });

    // Guardar Pilar 2: Producto
    const resetProdForm = () => {
      this.container.querySelector('#form-pillar-producto')?.reset();
      this.setVal('#prod-id', '');
      this.setText('#prod-form-title', 'Registrar Producto');
      const btn = this.container.querySelector('#btn-reset-prod');
      if (btn) btn.hidden = true;
    };
    this.container.querySelector('#btn-reset-prod')?.addEventListener('click', resetProdForm);

    this.container.querySelector('#form-pillar-producto')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        await ApiClient.request('/catalogo', 'POST', {
          id: this.container.querySelector('#prod-id').value,
          tipo: 'producto',
          nombre: this.container.querySelector('#prod-nombre').value.trim(),
          precio_referencia: this.container.querySelector('#prod-precio').value.trim(),
          descripcion: this.container.querySelector('#prod-descripcion').value.trim(),
          caracteristicas: this.container.querySelector('#prod-caracteristicas').value.trim(),
          beneficios: this.container.querySelector('#prod-beneficios').value.trim(),
        });
        notify('Producto guardado en el catálogo contextual.', 'success');
        resetProdForm();
        await this.loadNegocio();
      } catch (err) {
        notify(err.message, 'error');
      }
    });

    // Guardar Pilar 3: Servicio
    const resetServForm = () => {
      this.container.querySelector('#form-pillar-servicio')?.reset();
      this.setVal('#serv-id', '');
      this.setText('#serv-form-title', 'Registrar Servicio');
      const btn = this.container.querySelector('#btn-reset-serv');
      if (btn) btn.hidden = true;
    };
    this.container.querySelector('#btn-reset-serv')?.addEventListener('click', resetServForm);

    this.container.querySelector('#form-pillar-servicio')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        await ApiClient.request('/catalogo', 'POST', {
          id: this.container.querySelector('#serv-id').value,
          tipo: 'servicio',
          nombre: this.container.querySelector('#serv-nombre').value.trim(),
          precio_referencia: this.container.querySelector('#serv-precio').value.trim(),
          descripcion: this.container.querySelector('#serv-descripcion').value.trim(),
          caracteristicas: this.container.querySelector('#serv-caracteristicas').value.trim(),
          beneficios: this.container.querySelector('#serv-beneficios').value.trim(),
        });
        notify('Servicio guardado en el portafolio contextual.', 'success');
        resetServForm();
        await this.loadNegocio();
      } catch (err) {
        notify(err.message, 'error');
      }
    });

    // Guardar Pilar 4: Público Objetivo
    const resetPubForm = () => {
      this.container.querySelector('#form-pillar-publico')?.reset();
      this.setVal('#pub-id', '');
      this.setText('#pub-form-title', 'Definir Segmento de Clientes');
      const btn = this.container.querySelector('#btn-reset-pub');
      if (btn) btn.hidden = true;
    };
    this.container.querySelector('#btn-reset-pub')?.addEventListener('click', resetPubForm);

    this.container.querySelector('#form-pillar-publico')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        await ApiClient.request('/publicos', 'POST', {
          id: this.container.querySelector('#pub-id').value,
          nombre: this.container.querySelector('#pub-nombre').value.trim(),
          descripcion: this.container.querySelector('#pub-descripcion').value.trim(),
          necesidades: this.container.querySelector('#pub-necesidades').value.trim(),
          canales: this.container.querySelector('#pub-canales').value.trim(),
        });
        notify('Segmento de público objetivo guardado.', 'success');
        resetPubForm();
        await this.loadNegocio();
      } catch (err) {
        notify(err.message, 'error');
      }
    });

    // Guardar Pilar 5: Identidad de Marca
    this.container.querySelector('#form-pillar-marca')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        const res = await ApiClient.request('/marca', 'POST', {
          tono: this.container.querySelector('#marca-tono').value.trim(),
          estilo: this.container.querySelector('#marca-estilo').value.trim(),
          valores: this.container.querySelector('#marca-valores').value.trim(),
          propuesta_valor: this.container.querySelector('#marca-propuesta').value.trim(),
          palabras_clave: this.container.querySelector('#marca-keywords').value.trim(),
          restricciones: this.container.querySelector('#marca-restricciones').value.trim(),
        });
        notify(res.message || 'Identidad de marca actualizada.', 'success');
        await this.loadNegocio();
      } catch (err) {
        notify(err.message, 'error');
      }
    });

    // Guardar Pilar 6: Campaña Comercial
    const resetCampForm = () => {
      this.container.querySelector('#form-pillar-campania')?.reset();
      this.setVal('#camp-id', '');
      this.setText('#camp-form-title', 'Nueva Campaña Comercial');
      const btn = this.container.querySelector('#btn-reset-camp');
      if (btn) btn.hidden = true;
    };
    this.container.querySelector('#btn-reset-camp')?.addEventListener('click', resetCampForm);

    this.container.querySelector('#form-pillar-campania')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        await ApiClient.request('/campanias', 'POST', {
          id: this.container.querySelector('#camp-id').value,
          nombre: this.container.querySelector('#camp-nombre').value.trim(),
          objetivo: this.container.querySelector('#camp-objetivo').value.trim(),
          canal: this.container.querySelector('#camp-canal').value,
          estado: this.container.querySelector('#camp-estado').value,
          fecha_inicio: this.container.querySelector('#camp-inicio').value,
          fecha_fin: this.container.querySelector('#camp-fin').value,
          descripcion: this.container.querySelector('#camp-descripcion').value.trim(),
        });
        notify('Campaña comercial guardada.', 'success');
        resetCampForm();
        await this.loadNegocio();
      } catch (err) {
        notify(err.message, 'error');
      }
    });

    // Delegación para Editar y Archivar en las listas de los pilares
    this.container.addEventListener('click', async (e) => {
      const editCat = e.target.closest('[data-edit-cat]');
      if (editCat && this.bizState) {
        const id = Number(editCat.dataset.editCat);
        const type = editCat.dataset.catType;
        const list = type === 'servicio' ? this.bizState.services : this.bizState.products;
        const item = (list || []).find(x => Number(x.id) === id);
        if (!item) return;
        const prefix = type === 'servicio' ? 'serv' : 'prod';
        this.setVal(`#${prefix}-id`, item.id);
        this.setVal(`#${prefix}-nombre`, item.nombre || '');
        this.setVal(`#${prefix}-precio`, item.precio_referencia || '');
        this.setVal(`#${prefix}-descripcion`, item.descripcion || '');
        this.setVal(`#${prefix}-caracteristicas`, item.caracteristicas || '');
        this.setVal(`#${prefix}-beneficios`, item.beneficios || '');
        this.setText(`#${prefix}-form-title`, `Editando: ${item.nombre}`);
        const resetBtn = this.container.querySelector(`#btn-reset-${prefix}`);
        if (resetBtn) resetBtn.hidden = false;
        return;
      }

      const archCat = e.target.closest('[data-arch-cat]');
      if (archCat) {
        if (!confirm('¿Archivar este elemento del catálogo activo?')) return;
        try {
          await ApiClient.request('/catalogo/archivar', 'POST', { id: archCat.dataset.archCat });
          notify('Elemento archivado.', 'info');
          await this.loadNegocio();
        } catch (err) { notify(err.message, 'error'); }
        return;
      }

      const editPub = e.target.closest('[data-edit-pub]');
      if (editPub && this.bizState) {
        const item = (this.bizState.audiences || []).find(x => Number(x.id) === Number(editPub.dataset.editPub));
        if (!item) return;
        this.setVal('#pub-id', item.id);
        this.setVal('#pub-nombre', item.nombre || '');
        this.setVal('#pub-descripcion', item.descripcion || '');
        this.setVal('#pub-necesidades', item.necesidades || '');
        this.setVal('#pub-canales', item.canales || '');
        this.setText('#pub-form-title', `Editando: ${item.nombre}`);
        const resetBtn = this.container.querySelector('#btn-reset-pub');
        if (resetBtn) resetBtn.hidden = false;
        return;
      }

      const archPub = e.target.closest('[data-arch-pub]');
      if (archPub) {
        if (!confirm('¿Archivar este segmento de público objetivo?')) return;
        try {
          await ApiClient.request('/publicos/archivar', 'POST', { id: archPub.dataset.archPub });
          notify('Segmento archivado.', 'info');
          await this.loadNegocio();
        } catch (err) { notify(err.message, 'error'); }
        return;
      }

      const editCamp = e.target.closest('[data-edit-camp]');
      if (editCamp && this.bizState) {
        const item = (this.bizState.campaigns || []).find(x => Number(x.id) === Number(editCamp.dataset.editCamp));
        if (!item) return;
        this.setVal('#camp-id', item.id);
        this.setVal('#camp-nombre', item.nombre || '');
        this.setVal('#camp-objetivo', item.objetivo || '');
        this.setVal('#camp-canal', item.canal || 'Multicanal');
        this.setVal('#camp-estado', item.estado || 'activa');
        this.setVal('#camp-inicio', item.fecha_inicio || '');
        this.setVal('#camp-fin', item.fecha_fin || '');
        this.setVal('#camp-descripcion', item.descripcion || '');
        this.setText('#camp-form-title', `Editando: ${item.nombre}`);
        const resetBtn = this.container.querySelector('#btn-reset-camp');
        if (resetBtn) resetBtn.hidden = false;
        return;
      }

      const archCamp = e.target.closest('[data-arch-camp]');
      if (archCamp) {
        if (!confirm('¿Archivar esta campaña comercial?')) return;
        try {
          await ApiClient.request('/campanias/archivar', 'POST', { id: archCamp.dataset.archCamp });
          notify('Campaña archivada.', 'info');
          await this.loadNegocio();
        } catch (err) { notify(err.message, 'error'); }
      }
    });
  }

  /* =========================================================================
     MÓDULO 2: FACTURACIÓN Y PLANES (ESTILO STRIPE)
     ========================================================================= */
  async loadFacturacion() {
    try {
      const data = await ApiClient.request('/admin/facturacion', 'GET');
      this.billingState = data;
      this.selectedCycle = data.subscription?.cycle || 'mensual';
      this.renderFacturacion(data);
    } catch (error) {
      notify(error.message, 'error');
    }
  }

  renderFacturacion(data) {
    const sub = data.subscription || {};
    const plans = data.plans || [];
    const invoices = data.invoices || [];

    this.setText('#bill-plan-name', `Plan ${sub.planName || 'Pro PYME'}`);
    this.setText('#bill-plan-tagline', sub.tagline || '');
    this.setText('#bill-plan-price', `S/ ${Number(sub.price || 0).toFixed(2)}`);
    this.setText('#bill-plan-cycle', sub.cycle === 'anual' ? 'Facturación anual (-20%)' : 'Facturación mensual');
    this.setText('#bill-next-renewal', sub.nextRenewal || '—');
    this.setText('#bill-payment-method', sub.paymentMethod || 'Visa •••• 4242');
    this.setText('#bill-seats-summary', `${sub.seatsUsed || 1} / ${sub.seatsLimit || 10}`);
    this.setText('#bill-email-badge', sub.billingEmail ? `Envío a: ${sub.billingEmail}` : 'Facturación electrónica');

    this.setText('#bill-credits-percent', `${sub.creditsPercent || 0}% usado`);
    this.setText('#bill-credits-used', `${sub.creditsUsed || 0} / ${sub.creditsLimit || 500}`);
    this.setText('#bill-credits-remaining', `${sub.creditsRemaining || 0} generaciones disponibles`);
    this.setText('#bill-total-gen', sub.generationsTotal || 0);
    this.setText('#bill-approved-posts', sub.postsApproved || 0);

    const bar = this.container.querySelector('#bill-credits-bar');
    if (bar) {
      bar.style.width = `${sub.creditsPercent || 0}%`;
      bar.classList.toggle('warn', (sub.creditsPercent || 0) >= 80);
    }

    // Sincronizar toggle Mensual / Anual
    this.container.querySelectorAll('#billing-cycle-toggle button').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.cycle === this.selectedCycle);
    });

    // Prellenar modal de pago
    this.setVal('#pay-holder', sub.cardHolder || '');
    this.setVal('#pay-email', sub.billingEmail || '');

    this.renderPlansGrid(plans, sub);
    this.renderInvoicesTable(invoices);
  }

  renderPlansGrid(plans, sub) {
    const grid = this.container.querySelector('#billing-plans-grid');
    if (!grid) return;

    grid.innerHTML = plans.map(plan => {
      const isCurrent = plan.id === sub.plan && this.selectedCycle === sub.cycle;
      const amount = this.selectedCycle === 'anual' ? Number(plan.precio_anual) : Number(plan.precio_mensual);
      const period = this.selectedCycle === 'anual' ? '/ año' : '/ mes';

      return `
        <article class="adm-plan-tier ${plan.destacado ? 'is-featured' : ''}">
          ${plan.destacado ? '<span class="adm-plan-popular">RECOMENDADO PYME</span>' : ''}
          <div>
            <h3>${h(plan.nombre)}</h3>
            <p>${h(plan.tagline)}</p>
            <div class="adm-tier-price">
              ${amount === 0 ? 'Gratis' : `S/ ${amount.toFixed(2)}`}
              <span>${amount === 0 ? 'para siempre' : period}</span>
            </div>
            <ul class="adm-tier-features">
              ${(plan.features || []).map(f => `<li>${h(f)}</li>`).join('')}
            </ul>
          </div>
          <button
            type="button"
            class="adm-btn ${isCurrent ? 'adm-btn-secondary' : (plan.destacado ? 'adm-btn-primary' : 'adm-btn-secondary')}"
            data-select-plan="${h(plan.id)}"
            ${isCurrent ? 'disabled' : ''}
            style="width:100%;"
          >
            ${isCurrent ? '✓ Plan actual activo' : `Elegir Plan ${h(plan.nombre)}`}
          </button>
        </article>
      `;
    }).join('');
  }

  renderInvoicesTable(invoices) {
    const tbody = this.container.querySelector('#billing-invoices-body');
    if (!tbody) return;
    if (!invoices.length) {
      tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;padding:28px;color:#667085;">Aún no se registran comprobantes emitidos.</td></tr>`;
      return;
    }

    tbody.innerHTML = invoices.map(inv => {
      const dateStr = inv.issuedAt
        ? new Date(String(inv.issuedAt).replace(' ', 'T')).toLocaleDateString('es-PE', { day: '2-digit', month: 'short', year: 'numeric' })
        : '—';
      return `
        <tr>
          <td><strong style="font-family:Consolas,monospace;color:#111317;">${h(inv.number)}</strong></td>
          <td>${h(dateStr)}</td>
          <td>${h(inv.concept)}</td>
          <td>${h(inv.paymentMethod)}</td>
          <td><strong>S/ ${Number(inv.amount || 0).toFixed(2)}</strong></td>
          <td><span class="adm-badge adm-badge-active">Pagado</span></td>
          <td style="text-align:right;white-space:nowrap;">
            <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" data-view-inv="${inv.id}">Ver</button>
            <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" data-dl-inv="${inv.id}">Descargar</button>
          </td>
        </tr>
      `;
    }).join('');
  }

  openInvoiceModal(inv) {
    this.activeInvoice = inv;
    const comp = this.billingState?.company || { name: 'Empresa PYME', sector: 'Comercio', city: 'Perú' };
    const sub = this.billingState?.subscription || {};
    this.setText('#inv-modal-number', `Comprobante ${inv.number}`);
    this.setText('#inv-modal-date', `Fecha de emisión: ${inv.issuedAt}`);

    const body = this.container.querySelector('#inv-modal-body');
    if (body) {
      body.innerHTML = `
        <div style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;padding-bottom:14px;border-bottom:1px solid #e5e7eb;margin-bottom:14px;">
          <div>
            <strong style="font-size:15px;color:#111317;">ContentAI-PYME Cloud SaaS</strong>
            <div style="font-size:12px;color:#667085;">Plataforma de Generación Comercial Contextualizada</div>
          </div>
          <div style="text-align:right;font-size:12px;color:#475467;">
            <div><strong>Cliente:</strong> ${h(comp.name)}</div>
            <div><strong>Titular:</strong> ${h(sub.cardHolder || 'Administrador')}</div>
            <div><strong>Medio:</strong> ${h(inv.paymentMethod)}</div>
          </div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;font-size:13.5px;">
          <span>${h(inv.concept)}</span>
          <strong>S/ ${Number(inv.amount || 0).toFixed(2)}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:12px;border-top:1px solid #e5e7eb;font-size:15px;">
          <strong>Total abonado (${h(inv.currency || 'PEN')})</strong>
          <strong style="color:#067647;">S/ ${Number(inv.amount || 0).toFixed(2)} · PAGADO</strong>
        </div>
      `;
    }
    this.openModal('modal-invoice-view');
  }

  downloadInvoiceHtml(inv) {
    if (!inv) {
      notify('No hay comprobante disponible para descargar.', 'info');
      return;
    }
    const comp = this.billingState?.company || { name: 'Empresa PYME', city: 'Perú' };
    const sub = this.billingState?.subscription || {};
    const doc = `<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Comprobante ${h(inv.number)}</title>
<style>
  body{font-family:'Segoe UI',Arial,sans-serif;background:#f4f5f7;padding:40px;color:#111317}
  .sheet{max-width:680px;margin:0 auto;background:#fff;border:1px solid #e4e7ec;border-radius:16px;padding:36px}
  .row{display:flex;justify-content:space-between;align-items:flex-start;gap:20px}
  .pill{background:#ecfdf3;color:#067647;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700}
  table{width:100%;border-collapse:collapse;margin:28px 0}
  th,td{padding:12px;border-bottom:1px solid #eceef2;text-align:left;font-size:13px}
  th{background:#f9fafb;color:#667085;text-transform:uppercase;font-size:11px}
</style></head><body>
<div class="sheet">
  <div class="row">
    <div><h2 style="margin:0 0 4px;">ContentAI-PYME</h2><small style="color:#667085;">Comprobante Electrónico de Suscripción SaaS</small></div>
    <span class="pill">PAGADO</span>
  </div>
  <hr style="border:0;border-top:1px solid #eceef2;margin:22px 0;">
  <div class="row" style="font-size:13px;">
    <div><strong>Facturado a:</strong><br>${h(comp.name)}<br>${h(sub.cardHolder || '')}<br>${h(sub.billingEmail || '')}</div>
    <div style="text-align:right;"><strong>N°:</strong> ${h(inv.number)}<br><strong>Emisión:</strong> ${h(inv.issuedAt)}<br><strong>Pago:</strong> ${h(inv.paymentMethod)}</div>
  </div>
  <table><thead><tr><th>Concepto</th><th>Ciclo</th><th style="text-align:right;">Importe</th></tr></thead>
  <tbody><tr><td>${h(inv.concept)}</td><td>${h(inv.cycle)}</td><td style="text-align:right;"><strong>S/ ${Number(inv.amount || 0).toFixed(2)}</strong></td></tr></tbody></table>
  <div class="row" style="font-size:16px;"><strong>Total Pagado (${h(inv.currency || 'PEN')})</strong><strong>S/ ${Number(inv.amount || 0).toFixed(2)}</strong></div>
</div></body></html>`;

    const blob = new Blob([doc], { type: 'text/html;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `${inv.number}_ContentAI_PYME.html`;
    document.body.append(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
    notify(`Comprobante ${inv.number} descargado.`, 'success');
  }

  bindFacturacion() {
    this.container.querySelectorAll('#billing-cycle-toggle button').forEach(btn => {
      btn.addEventListener('click', () => {
        this.selectedCycle = btn.dataset.cycle;
        if (this.billingState) {
          this.container.querySelectorAll('#billing-cycle-toggle button').forEach(b => b.classList.toggle('active', b === btn));
          this.renderPlansGrid(this.billingState.plans || [], this.billingState.subscription || {});
        }
      });
    });

    this.container.querySelector('#billing-plans-grid')?.addEventListener('click', async (e) => {
      const btn = e.target.closest('[data-select-plan]');
      if (!btn) return;
      const plan = btn.dataset.selectPlan;
      btn.disabled = true;
      try {
        const res = await ApiClient.request('/admin/facturacion/plan', 'POST', {
          plan,
          ciclo: this.selectedCycle,
        });
        this.billingState = res;
        this.renderFacturacion(res);
        notify(res.message || 'Suscripción actualizada correctamente.', 'success');
      } catch (err) {
        notify(err.message, 'error');
        btn.disabled = false;
      }
    });

    this.container.querySelector('#btn-open-payment-modal')?.addEventListener('click', () => {
      this.openModal('modal-payment-method');
    });

    this.container.querySelector('#form-payment-method')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        const res = await ApiClient.request('/admin/facturacion/pago', 'POST', {
          marca_tarjeta: this.container.querySelector('#pay-brand').value,
          ultimos4: this.container.querySelector('#pay-last4').value,
          titular: this.container.querySelector('#pay-holder').value.trim(),
          correo_facturacion: this.container.querySelector('#pay-email').value.trim(),
        });
        this.billingState = res;
        this.renderFacturacion(res);
        this.closeModal('modal-payment-method');
        notify(res.message || 'Método de pago actualizado.', 'success');
      } catch (err) {
        notify(err.message, 'error');
      }
    });

    this.container.querySelector('#btn-download-latest-invoice')?.addEventListener('click', () => {
      const first = this.billingState?.invoices?.[0];
      this.downloadInvoiceHtml(first);
    });

    this.container.querySelector('#btn-modal-download-inv')?.addEventListener('click', () => {
      this.downloadInvoiceHtml(this.activeInvoice);
    });

    this.container.querySelector('#billing-invoices-body')?.addEventListener('click', (e) => {
      const viewBtn = e.target.closest('[data-view-inv]');
      if (viewBtn) {
        const inv = (this.billingState?.invoices || []).find(i => Number(i.id) === Number(viewBtn.dataset.viewInv));
        if (inv) this.openInvoiceModal(inv);
        return;
      }
      const dlBtn = e.target.closest('[data-dl-inv]');
      if (dlBtn) {
        const inv = (this.billingState?.invoices || []).find(i => Number(i.id) === Number(dlBtn.dataset.dlInv));
        if (inv) this.downloadInvoiceHtml(inv);
      }
    });
  }

  /* =========================================================================
     MÓDULO 3: CONFIGURACIÓN (CUENTA · SEGURIDAD · PREFERENCIAS · API KEYS IA)
     ========================================================================= */
  async loadConfiguracion() {
    try {
      const res = await ApiClient.request('/admin/configuracion', 'GET');
      this.renderConfiguracion(res);
    } catch (error) {
      notify(error.message, 'error');
    }
  }

  renderConfiguracion(res) {
    const acc = res.account || {};
    const s = res.settings || {};

    this.setVal('#cfg-user-name', acc.name || '');
    this.setVal('#cfg-user-email', acc.email || '');

    this.setVal('#cfg-workspace-name', s.workspaceName || '');
    this.setVal('#cfg-timezone', s.timezone || 'America/Lima');
    this.setVal('#cfg-default-channel', s.defaultChannel || 'Facebook');
    this.setVal('#cfg-default-format', s.defaultFormat || 'publicacion');
    this.setVal('#cfg-default-objective', s.defaultObjective || 'Aumentar las ventas');
    this.setVal('#cfg-ai-provider', s.aiProvider || 'auto');
    this.setVal('#cfg-openai-model', s.openaiModel || 'gpt-4.1-mini');
    this.setVal('#cfg-gemini-model', s.geminiModel || 'gemini-2.5-flash');

    const tempVal = Number(s.temperature ?? 0.7).toFixed(2);
    this.setVal('#cfg-ai-temp', tempVal);
    this.setText('#cfg-temp-val', tempVal);

    const setCheck = (sel, val) => {
      const el = this.container.querySelector(sel);
      if (el) el.checked = Boolean(val);
    };
    setCheck('#cfg-toggle-team-notif', s.teamNotifications);
    setCheck('#cfg-toggle-usage-alert', s.usageAlerts);
    setCheck('#cfg-toggle-force-pass', s.forcePasswordChange);
    setCheck('#cfg-toggle-emojis', s.includeEmojis);
    setCheck('#cfg-toggle-hashtags', s.includeHashtags);
    setCheck('#cfg-toggle-cta', s.includeCta);
    setCheck('#cfg-toggle-autoimg', s.autoGenerateImage);

    // Estado de las API Keys
    const oaiBadge = this.container.querySelector('#status-openai-key');
    if (oaiBadge) {
      oaiBadge.textContent = s.hasOpenaiKey ? `Clave guardada (${s.openaiKeyMask})` : 'Sin clave configurada';
      oaiBadge.className = `adm-badge ${s.hasOpenaiKey ? 'adm-badge-active' : 'adm-badge-muted'}`;
    }

    const gemBadge = this.container.querySelector('#status-gemini-key');
    if (gemBadge) {
      gemBadge.textContent = s.hasGeminiKey ? `Clave guardada (${s.geminiKeyMask})` : 'Sin clave configurada';
      gemBadge.className = `adm-badge ${s.hasGeminiKey ? 'adm-badge-active' : 'adm-badge-muted'}`;
    }

    const mediaBadge = this.container.querySelector('#status-media-key');
    if (mediaBadge) {
      if (s.hasPexelsKey && s.hasUnsplashKey) {
        mediaBadge.textContent = 'Pexels y Unsplash guardadas';
        mediaBadge.className = 'adm-badge adm-badge-active';
      } else if (s.hasPexelsKey) {
        mediaBadge.textContent = `Pexels (${s.pexelsKeyMask})`;
        mediaBadge.className = 'adm-badge adm-badge-active';
      } else if (s.hasUnsplashKey) {
        mediaBadge.textContent = `Unsplash (${s.unsplashKeyMask})`;
        mediaBadge.className = 'adm-badge adm-badge-active';
      } else {
        mediaBadge.textContent = 'Sin clave configurada';
        mediaBadge.className = 'adm-badge adm-badge-muted';
      }
    }

    const activeBadge = this.container.querySelector('#cfg-ai-active-badge');
    if (activeBadge) {
      if (s.aiProvider === 'demo' || (!s.hasOpenaiKey && !s.hasGeminiKey)) {
        activeBadge.textContent = 'Simulador Contextual DB Activo';
      } else if (s.hasOpenaiKey && s.aiProvider !== 'gemini') {
        activeBadge.textContent = 'OpenAI configurado';
      } else if (s.hasGeminiKey) {
        activeBadge.textContent = 'Google Gemini configurado';
      }
    }
  }

  showSavedBanner(message) {
    const banner = this.container.querySelector('#cfg-save-banner');
    this.setText('#cfg-save-banner-text', `✓ ${message}`);
    if (banner) banner.hidden = false;
  }

  async saveAllSettings() {
    const payload = {
      nombre_espacio: this.container.querySelector('#cfg-workspace-name').value.trim(),
      idioma: 'es',
      zona_horaria: this.container.querySelector('#cfg-timezone').value,
      canal_defecto: this.container.querySelector('#cfg-default-channel').value,
      formato_defecto: this.container.querySelector('#cfg-default-format').value,
      objetivo_defecto: this.container.querySelector('#cfg-default-objective').value,
      incluir_emojis: this.container.querySelector('#cfg-toggle-emojis').checked ? '1' : '0',
      incluir_hashtags: this.container.querySelector('#cfg-toggle-hashtags').checked ? '1' : '0',
      incluir_cta: this.container.querySelector('#cfg-toggle-cta').checked ? '1' : '0',
      autogenerar_imagen: this.container.querySelector('#cfg-toggle-autoimg').checked ? '1' : '0',
      notificaciones_equipo: this.container.querySelector('#cfg-toggle-team-notif').checked ? '1' : '0',
      alerta_consumo: this.container.querySelector('#cfg-toggle-usage-alert').checked ? '1' : '0',
      forzar_cambio_clave: this.container.querySelector('#cfg-toggle-force-pass').checked ? '1' : '0',
      proveedor_ia: this.container.querySelector('#cfg-ai-provider').value,
      modelo_openai: this.container.querySelector('#cfg-openai-model').value,
      modelo_gemini: this.container.querySelector('#cfg-gemini-model').value,
      temperatura: this.container.querySelector('#cfg-ai-temp').value,
      openai_api_key: this.container.querySelector('#cfg-openai-key').value.trim(),
      gemini_api_key: this.container.querySelector('#cfg-gemini-key').value.trim(),
    };

    try {
      const res = await ApiClient.request('/admin/configuracion', 'POST', payload);
      this.setVal('#cfg-openai-key', '');
      this.setVal('#cfg-gemini-key', '');
      this.renderConfiguracion(res);
      this.showSavedBanner(res.message || 'Preferencias y configuración de IA guardadas.');
      notify(res.message || 'Configuración guardada.', 'success');
    } catch (err) {
      notify(err.message, 'error');
    }
  }

  bindConfiguracion() {
    // Navegación por las 4 secciones
    this.container.querySelectorAll('[data-cfg-tab]').forEach(btn => {
      btn.addEventListener('click', () => {
        const target = btn.dataset.cfgTab;
        this.container.querySelectorAll('[data-cfg-tab]').forEach(b => b.classList.toggle('active', b === btn));
        this.container.querySelectorAll('[data-cfg-panel]').forEach(p => {
          p.hidden = p.dataset.cfgPanel !== target;
        });
      });
    });

    this.container.querySelector('#btn-dismiss-banner')?.addEventListener('click', () => {
      const banner = this.container.querySelector('#cfg-save-banner');
      if (banner) banner.hidden = true;
    });

    this.container.querySelector('#cfg-ai-temp')?.addEventListener('input', (e) => {
      this.setText('#cfg-temp-val', Number(e.target.value).toFixed(2));
    });

    this.container.querySelectorAll('[data-toggle-pass]').forEach(btn => {
      btn.addEventListener('click', () => {
        const input = this.container.querySelector(`#${btn.dataset.togglePass}`);
        if (!input) return;
        const isPass = input.type === 'password';
        input.type = isPass ? 'text' : 'password';
        btn.textContent = isPass ? 'Ocultar' : 'Mostrar';
      });
    });

    this.container.querySelector('#btn-save-all-settings')?.addEventListener('click', () => this.saveAllSettings());
    this.container.querySelector('#btn-save-ai-section')?.addEventListener('click', () => this.saveAllSettings());

    // Actualizar datos de cuenta
    this.container.querySelector('#form-cfg-account')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        const res = await ApiClient.request('/admin/cuenta', 'POST', {
          nombre: this.container.querySelector('#cfg-user-name').value.trim(),
          correo: this.container.querySelector('#cfg-user-email').value.trim(),
        });
        this.renderConfiguracion(res);
        this.showSavedBanner(res.message || 'Cuenta actualizada.');
        notify(res.message || 'Datos de cuenta actualizados.', 'success');
      } catch (err) {
        notify(err.message, 'error');
      }
    });

    // Cambiar contraseña
    this.container.querySelector('#form-cfg-password')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        const res = await ApiClient.request('/admin/seguridad/password', 'POST', {
          password_actual: this.container.querySelector('#sec-current-pass').value,
          password_nueva: this.container.querySelector('#sec-new-pass').value,
        });
        e.target.reset();
        this.showSavedBanner(res.message || 'Contraseña actualizada.');
        notify(res.message || 'Contraseña cambiada con éxito.', 'success');
      } catch (err) {
        notify(err.message, 'error');
      }
    });
  }
}
