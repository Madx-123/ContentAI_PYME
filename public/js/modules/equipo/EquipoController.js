import { ApiClient } from '../../core/ApiClient.js';
import { escapeHtml as h, initials } from '../../core/utils.js';
import { safeImage } from '../../ui/media.js';
import { notify } from '../../ui/toast.js';

const ROLE_META = {
  propietario: { label: 'Propietario', badge: 'adm-badge-owner', scope: 'Control total · Facturación y Seguridad' },
  administrador: { label: 'Co-Admin', badge: 'adm-badge-admin', scope: 'Campañas, Catálogo y Supervisión' },
  editor: { label: 'Editor', badge: 'adm-badge-editor', scope: 'Estudio IA, Versiones y Biblioteca' },
  colaborador: { label: 'Colaborador', badge: 'adm-badge-colaborador', scope: 'Borradores y Consulta de Contexto' },
  analista: { label: 'Analista', badge: 'adm-badge-analista', scope: 'Evaluaciones y Métricas Comerciales' },
};

export default class EquipoController {
  constructor(container) {
    this.container = container;
    this.owner = null;
    this.members = [];
    this.seats = { usados: 1, limite: 10, disponibles: 9 };
    this.statusFilter = 'all';
    this.roleFilter = 'all';
    this.searchQuery = '';
    this.openMenuId = null;

    this.onDocClick = (e) => {
      if (!e.target.closest('.adm-action-menu-wrap')) {
        this.closeAllMenus();
      }
    };
    document.addEventListener('click', this.onDocClick);

    this.bindEvents();
    this.loadTeam();
  }

  destroy() {
    document.removeEventListener('click', this.onDocClick);
  }

  async loadTeam() {
    const tbody = this.container.querySelector('#team-table-body');
    try {
      const res = await ApiClient.request('/equipo', 'GET');
      this.owner = res.propietario || null;
      this.members = res.equipo || [];
      this.seats = res.cupos || {
        usados: this.members.length + (this.owner ? 1 : 0),
        limite: 10,
        disponibles: Math.max(0, 10 - (this.members.length + 1)),
      };
      this.updateKpis();
      this.renderTable();
    } catch (error) {
      tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:30px;color:#be123c;">${h(error.message)}</td></tr>`;
    }
  }

  allRows() {
    const list = [];
    if (this.owner) list.push({ ...this.owner, isOwner: true });
    for (const m of this.members) {
      list.push({ ...m, isOwner: false });
    }
    return list;
  }

  updateKpis() {
    const rows = this.allRows();
    const active = rows.filter(r => r.estado === 'activo').length;
    const pending = rows.filter(r => r.estado === 'pendiente').length;

    this.setText('#kpi-total-members', rows.length);
    this.setText('#kpi-active-members', active);
    this.setText('#kpi-pending-members', pending);
    this.setText('#kpi-free-seats', this.seats.disponibles);
    this.setText('#kpi-seats-inline', `${this.seats.usados} / ${this.seats.limite}`);
  }

  setText(sel, val) {
    const el = this.container.querySelector(sel);
    if (el) el.textContent = String(val);
  }

  filteredRows() {
    const q = this.searchQuery.toLowerCase().trim();
    return this.allRows().filter(row => {
      const roleKey = (row.rol_equipo || (row.isOwner ? 'propietario' : 'editor')).toLowerCase();
      if (this.statusFilter !== 'all' && row.estado !== this.statusFilter) return false;
      if (this.roleFilter !== 'all' && roleKey !== this.roleFilter) return false;
      if (q) {
        const hay = `${row.nombre || ''} ${row.correo || ''} ${roleKey}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });
  }

  renderTable() {
    const tbody = this.container.querySelector('#team-table-body');
    const rows = this.filteredRows();

    if (rows.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="6">
            <div class="adm-empty" style="border:0;background:transparent;padding:28px 14px;">
              <h4>No hay miembros que coincidan con el filtro actual</h4>
              <p style="margin:0;font-size:12.5px;">Prueba limpiando la búsqueda o invita a un nuevo colaborador comercial.</p>
            </div>
          </td>
        </tr>`;
      return;
    }

    tbody.innerHTML = rows.map(row => {
      const roleKey = (row.rol_equipo || (row.isOwner ? 'propietario' : 'editor')).toLowerCase();
      const meta = ROLE_META[roleKey] || ROLE_META.editor;
      const isPending = row.estado === 'pendiente';
      const avatarImg = safeImage(row.avatar_url || '');
      const dateLabel = row.creado_en
        ? new Date(String(row.creado_en).replace(' ', 'T')).toLocaleDateString('es-PE', { day: '2-digit', month: 'short', year: 'numeric' })
        : 'Activo';

      return `
        <tr>
          <td>
            <div class="adm-member-cell">
              <div class="adm-avatar ${row.isOwner ? '' : 'is-member'}">
                ${avatarImg ? `<img src="${h(avatarImg)}" alt="${h(row.nombre)}">` : h(initials(row.nombre))}
              </div>
              <div class="adm-member-info">
                <strong>
                  ${h(row.nombre)}
                  ${row.isOwner ? '<span class="adm-badge adm-badge-muted" style="font-size:10px;padding:2px 7px;">Tú</span>' : ''}
                </strong>
                <small>${h(row.correo)}</small>
              </div>
            </div>
          </td>
          <td>
            <span class="adm-badge ${meta.badge}">${h(meta.label)}</span>
          </td>
          <td style="color:#525866;font-size:12px;">${h(meta.scope)}</td>
          <td>
            ${isPending
              ? '<span class="adm-badge adm-badge-pending"><i class="adm-badge-dot"></i> Invitación pendiente</span>'
              : '<span class="adm-badge adm-badge-active"><i class="adm-badge-dot"></i> Activo</span>'}
          </td>
          <td style="color:#667085;font-size:12px;">${h(dateLabel)}</td>
          <td class="adm-actions-cell">
            ${row.isOwner
              ? '<span style="font-size:11.5px;color:#98a2b3;">Acceso raíz</span>'
              : `
                <div class="adm-action-menu-wrap">
                  <button type="button" class="adm-kebab-btn" data-toggle-menu="${row.id_usuario}" title="Acciones rápidas" aria-label="Acciones de ${h(row.nombre)}">•••</button>
                  <div class="adm-dropdown-menu" id="menu-member-${row.id_usuario}" hidden>
                    <button type="button" data-action="role" data-id="${row.id_usuario}" data-name="${h(row.nombre)}" data-role="${h(roleKey)}">
                      <span>⇄ Cambiar rol asignado</span>
                    </button>
                    <button type="button" data-action="resend" data-id="${row.id_usuario}" data-name="${h(row.nombre)}" data-email="${h(row.correo)}">
                      <span>✉ Reenviar invitación / clave</span>
                    </button>
                    <div class="adm-dropdown-sep"></div>
                    <button type="button" class="danger" data-action="revoke" data-id="${row.id_usuario}" data-name="${h(row.nombre)}">
                      <span>✕ Revocar acceso</span>
                    </button>
                  </div>
                </div>
              `}
          </td>
        </tr>
      `;
    }).join('');
  }

  closeAllMenus() {
    this.container.querySelectorAll('.adm-dropdown-menu').forEach(m => { m.hidden = true; });
    this.openMenuId = null;
  }

  openModal(id) {
    const el = this.container.querySelector(`#${id}`);
    if (el) el.hidden = false;
  }

  closeModal(id) {
    const el = this.container.querySelector(`#${id}`);
    if (el) el.hidden = true;
  }

  showSecretModal(password, memberName, memberEmail) {
    this.setText('#secret-password-value', password);
    this.setText(
      '#secret-modal-desc',
      `Comparte esta credencial temporal con ${memberName} (${memberEmail}). En su primer ingreso el sistema le pedirá crear su contraseña personal.`
    );
    this.openModal('modal-secret');
  }

  bindEvents() {
    // Abrir / Cerrar modales
    this.container.querySelector('#btn-open-invite')?.addEventListener('click', () => {
      this.openModal('modal-invite');
      this.container.querySelector('#inv-nombre')?.focus();
    });

    this.container.querySelectorAll('[data-close-modal]').forEach(btn => {
      btn.addEventListener('click', () => this.closeModal(btn.dataset.closeModal));
    });

    this.container.querySelectorAll('.adm-modal-backdrop').forEach(backdrop => {
      backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) backdrop.hidden = true;
      });
    });

    // Selector visual de rol en el modal de invitación
    this.container.querySelectorAll('#invite-role-picker .adm-role-option').forEach(card => {
      card.addEventListener('click', () => {
        this.container.querySelectorAll('#invite-role-picker .adm-role-option').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        this.container.querySelector('#inv-rol').value = card.dataset.roleVal;
      });
    });

    // Búsqueda y filtros
    this.container.querySelector('#team-search-input')?.addEventListener('input', (e) => {
      this.searchQuery = e.target.value;
      this.renderTable();
    });

    this.container.querySelectorAll('#team-status-filter button').forEach(btn => {
      btn.addEventListener('click', () => {
        this.container.querySelectorAll('#team-status-filter button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        this.statusFilter = btn.dataset.status;
        this.renderTable();
      });
    });

    this.container.querySelector('#team-role-filter')?.addEventListener('change', (e) => {
      this.roleFilter = e.target.value;
      this.renderTable();
    });

    // Crear invitación
    this.container.querySelector('#form-invite-member')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const nombre = this.container.querySelector('#inv-nombre').value.trim();
      const correo = this.container.querySelector('#inv-correo').value.trim();
      const rol_equipo = this.container.querySelector('#inv-rol').value;
      const submitBtn = this.container.querySelector('#btn-submit-invite');

      if (!nombre || !correo) {
        notify('Completa el nombre y el correo electrónico del colaborador.', 'error');
        return;
      }

      submitBtn.disabled = true;
      try {
        const res = await ApiClient.request('/equipo', 'POST', { nombre, correo, rol_equipo });
        notify(res.message || 'Miembro invitado con éxito.', 'success');
        e.target.reset();
        this.closeModal('modal-invite');
        if (res.temporaryPassword) {
          this.showSecretModal(res.temporaryPassword, nombre, correo);
        }
        await this.loadTeam();
      } catch (err) {
        notify(err.message, 'error');
      } finally {
        submitBtn.disabled = false;
      }
    });

    // Copiar clave temporal
    this.container.querySelector('#btn-copy-secret')?.addEventListener('click', async () => {
      const secret = this.container.querySelector('#secret-password-value')?.textContent || '';
      try {
        await navigator.clipboard.writeText(secret);
        notify('Clave temporal copiada al portapapeles.', 'success');
      } catch {
        notify('Selecciona la clave y presiona Ctrl+C.', 'info');
      }
    });

    // Delegación en la tabla (Menú ••• y acciones rápidas)
    this.container.querySelector('#team-table-body')?.addEventListener('click', async (e) => {
      const toggleBtn = e.target.closest('[data-toggle-menu]');
      if (toggleBtn) {
        e.stopPropagation();
        const id = toggleBtn.dataset.toggleMenu;
        const menu = this.container.querySelector(`#menu-member-${id}`);
        const wasHidden = menu?.hidden;
        this.closeAllMenus();
        if (menu && wasHidden) {
          menu.hidden = false;
          this.openMenuId = id;
        }
        return;
      }

      const actionBtn = e.target.closest('[data-action]');
      if (!actionBtn) return;

      const action = actionBtn.dataset.action;
      const id = actionBtn.dataset.id;
      const name = actionBtn.dataset.name || 'el miembro';
      const email = actionBtn.dataset.email || '';
      this.closeAllMenus();

      if (action === 'role') {
        this.container.querySelector('#change-role-user-id').value = id;
        this.container.querySelector('#change-role-select').value = actionBtn.dataset.role || 'editor';
        this.setText('#role-modal-member-label', `Configurando rol para ${name}`);
        this.openModal('modal-role');
      } else if (action === 'resend') {
        try {
          const res = await ApiClient.request('/equipo/reenviar', 'POST', { id });
          notify(res.message || 'Invitación reenviada.', 'success');
          if (res.temporaryPassword) {
            this.showSecretModal(res.temporaryPassword, name, email);
          }
          await this.loadTeam();
        } catch (err) {
          notify(err.message, 'error');
        }
      } else if (action === 'revoke') {
        if (!confirm(`¿Revocar el acceso de ${name}? Ya no podrá iniciar sesión en este espacio.`)) return;
        try {
          const res = await ApiClient.request('/equipo/eliminar', 'POST', { id });
          notify(res.message || 'Acceso revocado.', 'success');
          await this.loadTeam();
        } catch (err) {
          notify(err.message, 'error');
        }
      }
    });

    // Guardar cambio de rol
    this.container.querySelector('#form-change-role')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const id = this.container.querySelector('#change-role-user-id').value;
      const rol_equipo = this.container.querySelector('#change-role-select').value;
      try {
        const res = await ApiClient.request('/equipo/rol', 'POST', { id, rol_equipo });
        notify(res.message || 'Rol actualizado.', 'success');
        this.closeModal('modal-role');
        await this.loadTeam();
      } catch (err) {
        notify(err.message, 'error');
      }
    });
  }
}
