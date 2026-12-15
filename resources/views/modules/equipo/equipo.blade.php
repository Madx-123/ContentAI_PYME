<section class="adm-shell" id="main-content">
  <header class="adm-header">
    <div>
      <span class="adm-eyebrow"><i></i> ADMINISTRACIÓN · ORGANIZACIÓN Y ACCESOS</span>
      <h1>Gestión de Usuarios y Equipo</h1>
      <p>Administra quiénes colaboran en la creación, revisión y análisis comercial de tu PYME con roles diferenciados.</p>
    </div>
    <div class="adm-header-actions">
      <a href="#/admin-facturacion" class="adm-btn adm-btn-secondary" id="team-seats-pill">
        <span>Cupos del plan: <strong id="kpi-seats-inline">— / —</strong></span>
      </a>
      <button type="button" class="adm-btn adm-btn-primary" id="btn-open-invite">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6M23 11h-6"/>
        </svg>
        <span>Invitar miembro</span>
      </button>
    </div>
  </header>

  <!-- KPI Strip -->
  <div class="adm-kpi-grid">
    <article class="adm-kpi-card">
      <div class="adm-kpi-top"><span>Total en el espacio</span><span class="adm-badge adm-badge-muted">Organización</span></div>
      <strong id="kpi-total-members">1</strong>
      <small>Incluye propietario y equipo</small>
    </article>
    <article class="adm-kpi-card">
      <div class="adm-kpi-top"><span>Miembros activos</span><span class="adm-badge adm-badge-active"><i class="adm-badge-dot"></i> Activo</span></div>
      <strong id="kpi-active-members">1</strong>
      <small>Con acceso verificado</small>
    </article>
    <article class="adm-kpi-card">
      <div class="adm-kpi-top"><span>Invitaciones pendientes</span><span class="adm-badge adm-badge-pending"><i class="adm-badge-dot"></i> Pendiente</span></div>
      <strong id="kpi-pending-members">0</strong>
      <small>Pendientes de primer ingreso</small>
    </article>
    <article class="adm-kpi-card">
      <div class="adm-kpi-top"><span>Asientos disponibles</span><span class="adm-badge adm-badge-editor">Plan activo</span></div>
      <strong id="kpi-free-seats">—</strong>
      <small id="kpi-plan-hint">Ampliable desde Facturación</small>
    </article>
  </div>

  <!-- Panel principal estilo GitHub People -->
  <div class="adm-card">
    <div class="adm-toolbar">
      <div class="adm-search-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/>
        </svg>
        <input type="search" id="team-search-input" placeholder="Buscar miembro por nombre, correo o rol..." autocomplete="off">
      </div>

      <div class="adm-filter-group">
        <div class="adm-segmented" id="team-status-filter" role="group" aria-label="Filtrar por estado">
          <button type="button" class="active" data-status="all">Todos</button>
          <button type="button" data-status="activo">Activos</button>
          <button type="button" data-status="pendiente">Pendientes</button>
        </div>

        <select id="team-role-filter" style="height:38px;border:1px solid #d5d9e2;border-radius:10px;padding:0 12px;font-size:12px;font-weight:700;background:#fff;color:#111317;">
          <option value="all">Todos los roles</option>
          <option value="propietario">Propietario</option>
          <option value="administrador">Administrador</option>
          <option value="editor">Editor</option>
          <option value="colaborador">Colaborador</option>
          <option value="analista">Analista</option>
        </select>
      </div>
    </div>

    <div class="adm-table-wrap">
      <table class="adm-table" aria-label="Miembros del equipo">
        <thead>
          <tr>
            <th>Miembro</th>
            <th>Rol asignado</th>
            <th>Alcance de permisos</th>
            <th>Estado</th>
            <th>Incorporación</th>
            <th style="text-align:right;">Acciones rápidas</th>
          </tr>
        </thead>
        <tbody id="team-table-body">
          <tr>
            <td colspan="6" style="text-align:center;padding:32px;color:#667085;">Cargando miembros del espacio de trabajo...</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- MODAL 1: Invitar nuevo miembro (Estilo GitHub Invite) -->
  <div class="adm-modal-backdrop" id="modal-invite" hidden>
    <div class="adm-modal" role="dialog" aria-modal="true" aria-labelledby="invite-modal-title">
      <div class="adm-modal-head">
        <div>
          <span class="adm-eyebrow">NUEVA INVITACIÓN</span>
          <h3 id="invite-modal-title">Invitar miembro a tu espacio PYME</h3>
          <p>Asigna un rol claro; se generará una credencial temporal segura para su primer ingreso.</p>
        </div>
        <button type="button" class="adm-kebab-btn" data-close-modal="modal-invite" aria-label="Cerrar">✕</button>
      </div>

      <form id="form-invite-member" novalidate>
        <div class="adm-form-grid">
          <div class="adm-field">
            <label for="inv-nombre">Nombre completo</label>
            <input type="text" id="inv-nombre" placeholder="Ej. Valeria Paredes" required maxlength="120">
          </div>
          <div class="adm-field">
            <label for="inv-correo">Correo corporativo</label>
            <input type="email" id="inv-correo" placeholder="valeria@tuempresa.pe" required maxlength="190">
          </div>
        </div>

        <div class="adm-field">
          <label>Rol en el equipo</label>
          <input type="hidden" id="inv-rol" value="editor">
          <div class="adm-role-picker" id="invite-role-picker">
            <div class="adm-role-option selected" data-role-val="editor">
              <strong>Editor de Contenido</strong>
              <small>Genera copy e imágenes en Estudio IA, edita borradores y gestiona biblioteca.</small>
            </div>
            <div class="adm-role-option" data-role-val="colaborador">
              <strong>Colaborador Comercial</strong>
              <small>Propone borradores contextualizados y consulta catálogo y campañas.</small>
            </div>
            <div class="adm-role-option" data-role-val="analista">
              <strong>Analista de Rendimiento</strong>
              <small>Registra métricas de evaluación y audita versiones ganadoras.</small>
            </div>
            <div class="adm-role-option" data-role-val="administrador">
              <strong>Co-Administrador</strong>
              <small>Coordina campañas, catálogo y supervisión integral del equipo.</small>
            </div>
          </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
          <button type="button" class="adm-btn adm-btn-secondary" data-close-modal="modal-invite">Cancelar</button>
          <button type="submit" class="adm-btn adm-btn-primary" id="btn-submit-invite">
            <span>Enviar invitación y generar acceso</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL 2: Cambiar Rol Rápido -->
  <div class="adm-modal-backdrop" id="modal-role" hidden>
    <div class="adm-modal" role="dialog" aria-modal="true">
      <div class="adm-modal-head">
        <div>
          <span class="adm-eyebrow">GESTIÓN DE PERMISOS</span>
          <h3>Cambiar rol del miembro</h3>
          <p id="role-modal-member-label">Selecciona el nuevo nivel de responsabilidad.</p>
        </div>
        <button type="button" class="adm-kebab-btn" data-close-modal="modal-role" aria-label="Cerrar">✕</button>
      </div>
      <form id="form-change-role">
        <input type="hidden" id="change-role-user-id">
        <div class="adm-field">
          <label for="change-role-select">Nuevo rol asignado</label>
          <select id="change-role-select">
            <option value="editor">Editor de Contenido (Generación, Edición y Biblioteca)</option>
            <option value="colaborador">Colaborador Comercial (Redacción de borradores)</option>
            <option value="analista">Analista de Rendimiento (Evaluaciones y métricas)</option>
            <option value="administrador">Co-Administrador (Supervisión operativa)</option>
          </select>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
          <button type="button" class="adm-btn adm-btn-secondary" data-close-modal="modal-role">Cancelar</button>
          <button type="submit" class="adm-btn adm-btn-primary">Guardar nuevo rol</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL 3: Credencial Temporal Generada / Reenviada -->
  <div class="adm-modal-backdrop" id="modal-secret" hidden>
    <div class="adm-modal" role="dialog" aria-modal="true">
      <div class="adm-modal-head">
        <div>
          <span class="adm-eyebrow">CREDENCIAL DE INVITACIÓN LISTA</span>
          <h3>Comparte el acceso temporal</h3>
          <p id="secret-modal-desc">Entrega esta clave única al miembro; el sistema le solicitará cambiarla en su primer ingreso.</p>
        </div>
        <button type="button" class="adm-kebab-btn" data-close-modal="modal-secret" aria-label="Cerrar">✕</button>
      </div>

      <div class="adm-secret-box">
        <span id="secret-password-value">••••••••••••</span>
        <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" id="btn-copy-secret">Copiar clave</button>
      </div>

      <p style="font-size:12px;color:#667085;line-height:1.5;margin:0 0 18px;">
        Por seguridad (arquitectura Zero-Plaintext), esta contraseña solo se muestra una vez y se almacena con hash criptográfico <code>bcrypt</code> en MySQL.
      </p>

      <div style="display:flex;justify-content:flex-end;">
        <button type="button" class="adm-btn adm-btn-primary" data-close-modal="modal-secret">Entendido, ya la copié</button>
      </div>
    </div>
  </div>
</section>
