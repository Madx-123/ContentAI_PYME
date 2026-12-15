<section class="adm-shell" id="main-content">
  <header class="adm-header">
    <div>
      <span class="adm-eyebrow"><i></i> ADMINISTRACIÓN · SUSCRIPCIÓN Y CRÉDITOS IA</span>
      <h1>Facturación y Planes</h1>
      <p>Supervisa tu consumo mensual de generaciones contextualizadas, administra tu suscripción y descarga comprobantes comerciales.</p>
    </div>
    <div class="adm-header-actions">
      <button type="button" class="adm-btn adm-btn-secondary" id="btn-open-payment-modal">
        <span>Método de pago</span>
      </button>
      <button type="button" class="adm-btn adm-btn-primary" id="btn-download-latest-invoice">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
        <span>Descargar último comprobante</span>
      </button>
    </div>
  </header>

  <!-- Hero estilo Stripe: Plan Actual + Medidor de Créditos IA -->
  <div class="adm-stripe-hero">
    <article class="adm-plan-current-card">
      <div class="adm-plan-current-top">
        <div>
          <span class="adm-badge adm-badge-owner" id="bill-status-pill">● SUSCRIPCIÓN ACTIVA</span>
          <h2 id="bill-plan-name">Plan Pro PYME</h2>
          <p id="bill-plan-tagline" style="margin:0;font-size:13px;color:#cbd5e1;">Potencia comercial completa para PYMEs en crecimiento activo.</p>
        </div>
        <div class="adm-plan-price-big" style="text-align:right;">
          <span id="bill-plan-price">S/ 79.00</span>
          <small id="bill-plan-cycle">Facturación mensual</small>
        </div>
      </div>

      <div class="adm-plan-meta-row">
        <span>Próxima renovación: <strong id="bill-next-renewal">—</strong></span>
        <span>Medio de pago: <strong id="bill-payment-method">Visa •••• 4242</strong></span>
        <span>Asientos de equipo: <strong id="bill-seats-summary">1 / 10</strong></span>
      </div>
    </article>

    <article class="adm-usage-card">
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
          <span class="adm-eyebrow" style="margin:0;">CONSUMO DE IA DEL PERIODO</span>
          <span class="adm-badge adm-badge-editor" id="bill-credits-percent">0% usado</span>
        </div>
        <div class="adm-usage-numbers">
          <strong id="bill-credits-used">0 / 500</strong>
          <span id="bill-credits-remaining">500 generaciones disponibles</span>
        </div>
      </div>

      <div>
        <div class="adm-progress-track light">
          <div class="adm-progress-fill stripe" id="bill-credits-bar" style="width: 0%;"></div>
        </div>
        <small style="display:block;margin-top:8px;color:#667085;font-size:11.5px;">
          Cada solicitud o variante en el Estudio IA se contabiliza automáticamente en la tabla <code>generaciones</code>.
        </small>
      </div>

      <div style="display:flex;justify-content:space-between;padding-top:10px;border-top:1px solid #f1f3f6;font-size:12px;color:#475467;">
        <span>Total histórico IA: <b id="bill-total-gen" style="color:#111317;">0</b></span>
        <span>Piezas aprobadas: <b id="bill-approved-posts" style="color:#067647;">0</b></span>
      </div>
    </article>
  </div>

  <!-- Comparativa de Planes (Básico, Pro, Empresarial) -->
  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2>Comparativa de Planes Comerciales</h2>
        <p>Escala tus créditos mensuales de IA y asientos de colaboración según la etapa de tu PYME.</p>
      </div>
      <div class="adm-segmented" id="billing-cycle-toggle" role="group" aria-label="Ciclo de facturación">
        <button type="button" class="active" data-cycle="mensual">Pago Mensual</button>
        <button type="button" data-cycle="anual">Pago Anual (-20%)</button>
      </div>
    </div>

    <div class="adm-plans-grid" id="billing-plans-grid">
      <!-- Renderizado dinámico desde AdminController -->
    </div>
  </div>

  <!-- Historial de Facturación + Descarga de Comprobante -->
  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2>Historial de Facturación y Comprobantes</h2>
        <p>Consulta el detalle de tus movimientos y descarga comprobantes listos para contabilidad.</p>
      </div>
      <span class="adm-badge adm-badge-muted" id="bill-email-badge">Facturación electrónica</span>
    </div>

    <div class="adm-table-wrap">
      <table class="adm-table" aria-label="Historial de comprobantes">
        <thead>
          <tr>
            <th>N° Comprobante</th>
            <th>Fecha de emisión</th>
            <th>Concepto / Plan</th>
            <th>Método de pago</th>
            <th>Importe</th>
            <th>Estado</th>
            <th style="text-align:right;">Comprobante</th>
          </tr>
        </thead>
        <tbody id="billing-invoices-body">
          <tr>
            <td colspan="7" style="text-align:center;padding:28px;color:#667085;">Cargando historial de facturación...</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- MODAL 1: Vista previa de Comprobante Estilo Stripe -->
  <div class="adm-modal-backdrop" id="modal-invoice-view" hidden>
    <div class="adm-modal wide" role="dialog" aria-modal="true">
      <div class="adm-modal-head">
        <div>
          <span class="adm-eyebrow">COMPROBANTE ELECTRÓNICO · CONTENTAI-PYME</span>
          <h3 id="inv-modal-number">INV-2026-0001</h3>
          <p id="inv-modal-date">Emitido</p>
        </div>
        <button type="button" class="adm-kebab-btn" data-close-modal="modal-invoice-view">✕</button>
      </div>
      <div id="inv-modal-body" style="border:1px solid #e6e8ec;border-radius:14px;padding:20px;background:#fafbfc;margin-bottom:18px;"></div>
      <div style="display:flex;justify-content:flex-end;gap:10px;">
        <button type="button" class="adm-btn adm-btn-secondary" data-close-modal="modal-invoice-view">Cerrar</button>
        <button type="button" class="adm-btn adm-btn-primary" id="btn-modal-download-inv">Descargar comprobante (.html)</button>
      </div>
    </div>
  </div>

  <!-- MODAL 2: Actualizar Método de Pago -->
  <div class="adm-modal-backdrop" id="modal-payment-method" hidden>
    <div class="adm-modal" role="dialog" aria-modal="true">
      <div class="adm-modal-head">
        <div>
          <span class="adm-eyebrow">DATOS DE FACTURACIÓN</span>
          <h3>Configurar medio de pago</h3>
          <p>Simulación segura estilo Stripe: solo se registra la referencia comercial y los últimos 4 dígitos.</p>
        </div>
        <button type="button" class="adm-kebab-btn" data-close-modal="modal-payment-method">✕</button>
      </div>
      <form id="form-payment-method">
        <div class="adm-form-grid">
          <div class="adm-field">
            <label for="pay-brand">Red / Medio de pago</label>
            <select id="pay-brand">
              <option value="Visa">Visa Corporativa</option>
              <option value="Mastercard">Mastercard Negocios</option>
              <option value="Amex">American Express</option>
              <option value="Transferencia Corporativa">Transferencia Corporativa</option>
            </select>
          </div>
          <div class="adm-field">
            <label for="pay-last4">Últimos 4 dígitos</label>
            <input type="text" id="pay-last4" maxlength="4" placeholder="4242" value="4242">
          </div>
        </div>
        <div class="adm-field">
          <label for="pay-holder">Titular / Razón social</label>
          <input type="text" id="pay-holder" required placeholder="Nombre del titular o empresa">
        </div>
        <div class="adm-field">
          <label for="pay-email">Correo receptor de comprobantes</label>
          <input type="email" id="pay-email" required placeholder="administracion@tuempresa.pe">
        </div>
        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
          <button type="button" class="adm-btn adm-btn-secondary" data-close-modal="modal-payment-method">Cancelar</button>
          <button type="submit" class="adm-btn adm-btn-primary">Guardar método de pago</button>
        </div>
      </form>
    </div>
  </div>
</section>
