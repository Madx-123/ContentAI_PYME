import { ApiClient } from '../core/ApiClient.js';

/** Servicio de acceso a recursos, reutilizable sin conocer el DOM. */
export class ResourceService {
  constructor(endpoint) { this.endpoint = endpoint; }
  async list() { return (await ApiClient.request(this.endpoint)).items || []; }
  save(values) { return ApiClient.request(this.endpoint, 'POST', values); }
  archive(id) { return ApiClient.request(`${this.endpoint}/archivar`, 'POST', { id }); }
}
