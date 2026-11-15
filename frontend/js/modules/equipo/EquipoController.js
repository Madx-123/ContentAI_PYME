import { ApiClient } from '../../core/ApiClient.js';
import { notify } from '../../ui/toast.js';
import { escapeHtml as h } from '../../core/utils.js';

export default class EquipoController {
  constructor(container) {
    this.container = container;
    this.init();
    this.bindEvents();
  }

  async init() {
    await this.cargarEquipo();
  }

  async cargarEquipo() {
    const listaContainer = this.container.querySelector('#lista-empleados');
    try {
      const response = await ApiClient.request('/equipo', 'GET');
      const equipo = response.equipo || [];

      if (equipo.length === 0) {
        listaContainer.innerHTML = `
          <div class="empty-state" style="padding: 20px;">
            <p style="font-size: 13px; color: var(--ws-muted);">No tienes empleados registrados aún.</p>
          </div>`;
        return;
      }

      // Se inyecta el HTML con el botón de eliminar (icono de basura)
      listaContainer.innerHTML = equipo.map(emp => `
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px; border: 1px solid var(--ws-line); border-radius: 12px; background: #fafaf9;">
          <div style="display: flex; align-items: center; gap: 14px;">
            <div class="profile-avatar" style="width: 40px; height: 40px; background: var(--ws-pill); color: var(--ws-ink); display: grid; place-items: center; border-radius: 50%; font-weight: 800; font-size: 14px;">
              ${h(emp.nombre.charAt(0).toUpperCase())}
            </div>
            <div>
              <strong style="display: block; font-size: 13px; color: var(--ws-ink); margin-bottom: 2px;">${h(emp.nombre)}</strong>
              <small style="display: block; font-size: 11px; color: var(--ws-muted);">${h(emp.correo)}</small>
            </div>
          </div>
          <button type="button" class="icon-button danger btn-eliminar-emp" data-id="${emp.id_usuario}" title="Revocar acceso">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
              <path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6M14 11v6"/>
            </svg>
          </button>
        </div>
      `).join('');

    } catch (error) {
      listaContainer.innerHTML = `<p style="color: red; font-size: 12px;">Error al cargar tu equipo.</p>`;
    }
  }

  bindEvents() {
    const form = this.container.querySelector('#form-crear-empleado');
    const listaContainer = this.container.querySelector('#lista-empleados');
    
    // Evento: Crear empleado
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const nombre = this.container.querySelector('#emp-nombre').value.trim();
      const correo = this.container.querySelector('#emp-correo').value.trim();
      const btnSubmit = form.querySelector('button');

      if (!nombre || !correo) {
        notify('Por favor, completa nombre y correo.', 'error');
        return;
      }

      try {
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Creando...';
        const response = await ApiClient.request('/equipo', 'POST', { nombre, correo });
        
        if (response.status === 'success') {
          notify(response.message, 'success');
          // Solo se muestra en este momento; nunca se guarda en el navegador ni en el código.
          if (response.temporaryPassword) {
            window.prompt('Copia y comparte la contraseña temporal de forma segura (solo se mostrará una vez):', response.temporaryPassword);
          }
          form.reset();
          await this.cargarEquipo(); // Refrescar lista
        }
      } catch (error) {
        notify(error.message, 'error');
      } finally {
        btnSubmit.disabled = false;
        btnSubmit.textContent = 'Crear acceso';
      }
    });

    // Evento: Eliminar empleado (Delegación de eventos en la lista)
    listaContainer.addEventListener('click', async (e) => {
      const btn = e.target.closest('.btn-eliminar-emp');
      if (!btn) return;

      const idEmpleado = btn.dataset.id;
      
      if (confirm('¿Estás seguro de que deseas revocar el acceso a este empleado? No podrá volver a ingresar al sistema.')) {
        try {
          // Desactivar el botón mientras carga para evitar doble clic
          btn.style.opacity = '0.5';
          btn.style.pointerEvents = 'none';
          
          const response = await ApiClient.request('/equipo/eliminar', 'POST', { id: idEmpleado });
          if (response.status === 'success') {
            notify(response.message, 'success');
            await this.cargarEquipo(); // Refrescar lista
          }
        } catch (error) {
          notify(error.message, 'error');
          btn.style.opacity = '1';
          btn.style.pointerEvents = 'auto';
        }
      }
    });
  }
}