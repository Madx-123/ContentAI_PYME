// La API pertenece al mismo proyecto, independientemente del nombre de la carpeta en htdocs.
// No abrir con Live Server: PHP necesita Apache o un servidor que ejecute PHP.
const API_URL = new URL('../../api/', import.meta.url);

export const ApiClient = {
  async request(endpoint, method = 'GET', data = null) {
    const csrfToken = method === 'GET' ? null : (await this.request('/csrf-token')).token;
    const options = {
      method,
      credentials: 'same-origin',
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    };
    if (csrfToken) options.headers['X-CSRF-TOKEN'] = csrfToken;
    if (data !== null) {
      const formData = new FormData();
      for (const [key, value] of Object.entries(data)) {
        if (value !== undefined && value !== null) formData.append(key, value);
      }
      options.body = formData;
    }

    let response;
    try {
      response = await fetch(new URL(endpoint.replace(/^\//, ''), API_URL).href, options);
    } catch {
      throw new Error('No se pudo conectar con Laravel. Abre el proyecto desde Apache/XAMPP o php artisan serve.');
    }

    const raw = await response.text();
    let result;
    try {
      result = JSON.parse(raw);
    } catch {
      throw new Error('La API no devolvió JSON. Revisa la URL, Apache y los errores de PHP.');
    }
    if (!response.ok || result.status === 'error') {
      throw new Error(result.message || `Error HTTP ${response.status}`);
    }
    return result;
  },
  login(correo, password) { return this.request('/login', 'POST', { correo, password }); },
  register(nombre, correo, password) { return this.request('/registro', 'POST', { nombre, correo, password }); },
  getCompany() { return this.request('/empresa', 'GET'); },
  getCatalog() { return this.request('/catalogo'); },
  getCampaigns() { return this.request('/campanias'); },
  getAudiences() { return this.request('/publicos'); },
  generate(data) { return this.request('/generar', 'POST', data); },
  searchMedia(query, count = 6) { return this.request('/media/buscar', 'POST', { query, count }); },
  generateImage(prompt, size = '1024x1024') { return this.request('/media/generar-imagen', 'POST', { prompt, size }); },
  getPosts() { return this.request('/posts'); },
  getVersions(id) { return this.request(`/posts/versiones?id=${encodeURIComponent(id)}`); },
  getEvaluations() { return this.request('/evaluaciones'); }
};
