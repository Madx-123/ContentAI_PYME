import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';
import { escapeHtml as h } from '../../core/utils.js';
import { notify } from '../../ui/toast.js';

export default class ProfileController {
  constructor(container) {
    this.container = container;
    this.companyData = null;
    this.userData = null;
    
    this.init();
    this.bindEvents();
  }

  async init() {
    try {
      // 1. Obtener datos del Usuario
      const sessionRes = await ApiClient.request('/session', 'GET');
      if (sessionRes.user) {
        this.userData = sessionRes.user;
        this.container.querySelector('#profile-user-name').textContent = this.userData.name;
        this.container.querySelector('#profile-user-email').textContent = this.userData.email || 'Cuenta verificada';
        
        // Si el usuario guardó un avatar previo
        if (this.userData.avatar) {
          const avContainer = this.container.querySelector('#user-avatar-preview');
          avContainer.innerHTML = `<img src="${h(this.userData.avatar)}" alt="Avatar de usuario" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
        }

        // Los empleados pueden consultar, pero no administrar la empresa.
        if (this.userData.rol === 'empleado') {
           this.container.querySelectorAll('.admin-only').forEach(el => el.remove());
           this.container.querySelector('.settings-grid')?.classList.add('personal-only');
        }
      }

      // 2. Obtener datos de la Empresa
      const empRes = await ApiClient.request('/empresa', 'GET');
      if (empRes.company) {
        this.companyData = empRes.company;
        this.renderCompanyData();
        await this.loadBrand();
      } else {
        appRouter.navigate('/onboarding');
      }
    } catch (error) {
      console.error("Error al cargar el perfil:", error);
    }
  }

  async loadBrand() {
    try {
      const { marca = {} } = await ApiClient.request('/marca', 'GET');
      const fields = { 'brand-tone': 'tono', 'brand-style': 'estilo',
        'brand-values': 'valores', 'brand-keywords': 'palabras_clave',
        'brand-value': 'propuesta_valor', 'brand-restrictions': 'restricciones' };
      for (const [id, field] of Object.entries(fields)) {
        this.container.querySelector('#' + id).textContent = marca[field] || 'No especificado';
      }
    } catch (error) { notify('No se pudo consultar la identidad de marca: ' + error.message, 'error'); }
  }

  renderCompanyData() {
    const c = this.companyData;
    
    this.container.querySelector('#profile-company-name').textContent = c.name;
    this.container.querySelector('#profile-company-sector').textContent = `${c.sector} ${c.city ? ' - ' + c.city : ''}`;
    
    // Si la empresa tiene logotipo cargado
    const markWrap = this.container.querySelector('#cover-initial-wrap');
    if (c.logo) {
      markWrap.innerHTML = `<img src="${h(c.logo)}" alt="Logotipo de la empresa" style="width:100%;height:100%;object-fit:cover;border-radius:18px;">`;
    } else {
      markWrap.innerHTML = `<span id="cover-initial">${c.name.charAt(0).toUpperCase()}</span>`;
    }
    
    this.container.querySelector('#profile-offer').textContent = c.offer;
    this.container.querySelector('#profile-city').textContent = c.city || 'No especificada';
    this.container.querySelector('#profile-diff').textContent = c.differentiator || 'No especificada';
    
    this.container.querySelector('#profile-audience').textContent = c.audience;
    this.container.querySelector('#profile-tone').textContent = c.tone;
    
    // Canales activos sin emojis
    const channelsHtml = (c.channels || []).map(ch => `<span class="channel-badge">${h(ch)}</span>`).join('');
    this.container.querySelector('#profile-channels').innerHTML = channelsHtml || '<small>Sin canales seleccionados</small>';
  }

  bindEvents() {
    // 1. Botón Editar Información -> Redirige al Onboarding
    this.container.querySelector('#btn-edit-company')?.addEventListener('click', () => {
      appRouter.navigate('/onboarding');
    });

    // 2. Imágenes persistentes: validación real y guardado en servidor.
    this.container.querySelector('#input-user-avatar')?.addEventListener('change', async (event) => {
      const file = event.target.files?.[0];
      if (!file) return;
      try {
        const response = await ApiClient.request('/perfil/avatar', 'POST', { avatar: file });
        this.container.querySelector('#user-avatar-preview').innerHTML = `<img src="${h(response.url)}" alt="Avatar de usuario" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
        this.userData.avatar = response.url;
        notify('Foto de perfil guardada.', 'success');
      } catch (error) { notify(error.message, 'error'); }
    });

    this.container.querySelector('#input-company-logo')?.addEventListener('change', async (event) => {
      const file = event.target.files?.[0];
      if (!file || this.userData?.rol !== 'admin') return;
      try {
        const response = await ApiClient.request('/empresa/logo', 'POST', { logo: file });
        this.container.querySelector('#cover-initial-wrap').innerHTML = `<img src="${h(response.url)}" alt="Logotipo de empresa" style="width:100%;height:100%;object-fit:cover;border-radius:18px;">`;
        this.companyData.logo = response.url;
        notify('Logotipo de empresa guardado.', 'success');
      } catch (error) { notify(error.message, 'error'); }
    });

    // 4. Botón Exportar JSON
    this.container.querySelector('#btn-export-data')?.addEventListener('click', async () => {
      try {
        const [postsRes, catalog, audiences, campaigns, brand, evaluations] = await Promise.all([
          ApiClient.getPosts(), ApiClient.getCatalog(), ApiClient.getAudiences(),
          ApiClient.getCampaigns(), ApiClient.request('/marca'), ApiClient.getEvaluations()
        ]);
        const posts = postsRes.posts || [];
        const versions = {};
        for (const post of posts) {
          versions[post.id] = (await ApiClient.getVersions(post.id)).versions || [];
        }
        const exportData = {
          fecha_exportacion: new Date().toISOString(),
          usuario: this.userData,
          empresa: this.companyData,
          catalogo: catalog.items || [],
          publicos_objetivo: audiences.items || [],
          campanias: campaigns.items || [],
          identidad_marca: brand.marca,
          publicaciones: posts,
          versiones,
          evaluaciones: evaluations.items || []
        };

        const blob = new Blob([JSON.stringify(exportData, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const anchor = document.createElement('a');
        
        anchor.href = url;
        anchor.download = 'contentai-datos.json';
        document.body.append(anchor);
        anchor.click();
        anchor.remove();
        URL.revokeObjectURL(url);
        notify('Respaldo JSON descargado con éxito.', 'success');
      } catch (error) {
        notify("Error al exportar los datos.", 'error');
      }
    });
  }
}