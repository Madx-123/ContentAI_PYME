<section class="adm-shell" id="main-content">
  <header class="adm-header">
    <div>
      <span class="adm-eyebrow"><i></i> ADMINISTRACIÓN · PERFIL DIGITAL PYME</span>
      <h1>Negocio y Contexto Estratégico IA</h1>
      <p>Centraliza los 6 pilares comerciales de tu empresa. Cada dato registrado aquí alimenta dinámicamente a <code>ContextBuilderService</code> al generar contenidos.</p>
    </div>
    <div class="adm-header-actions">
      <button type="button" class="adm-btn adm-btn-secondary" id="btn-inspect-context">
        <span>{ } Inspeccionar Payload IA</span>
      </button>
      <a href="#/crear" class="adm-btn adm-btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 3 1.9 5.8L20 10.7l-6.1 1.9L12 18.4l-1.9-5.8L4 10.7l6.1-1.9Z"/></svg>
        <span>Ir al Estudio IA →</span>
      </a>
    </div>
  </header>

  <!-- Banner de Salud de los 6 Pilares -->
  <div class="adm-pillar-banner">
    <div>
      <span class="adm-badge adm-badge-owner">ARQUITECTURA CONTEXTUAL · 6 PILARES</span>
      <h2 id="biz-banner-title">Perfil Digital de tu PYME</h2>
      <p>Un perfil completo permite generar anuncios, correos, descripciones y landing pages con tus productos reales, beneficios, público objetivo y tono de marca sin prompts genéricos.</p>
    </div>
    <div class="adm-progress-box">
      <div class="adm-progress-label">
        <span>Nivel de completitud del contexto IA</span>
        <strong id="biz-completeness-label">0% (0/6 pilares)</strong>
      </div>
      <div class="adm-progress-track">
        <div class="adm-progress-fill" id="biz-completeness-bar" style="width: 0%;"></div>
      </div>
      <div style="display:flex;justify-content:space-between;margin-top:10px;font-size:11px;color:#cbd5e1;">
        <span>Productos: <b id="stat-count-prod" style="color:#fff;">0</b> · Servicios: <b id="stat-count-serv" style="color:#fff;">0</b></span>
        <span>Campañas activas: <b id="stat-count-camp" style="color:#dff48a;">0</b></span>
      </div>
    </div>
  </div>

  <!-- Navegación por los 6 Pilares Exigidos en el Caso -->
  <nav class="adm-pillar-tabs" role="tablist" aria-label="6 Pilares de Contexto PYME">
    <button type="button" class="adm-pillar-tab active" data-pillar-tab="empresa">
      <span class="adm-pillar-num">1</span>
      <span>Información de la empresa</span>
      <span class="adm-pillar-check" data-pillar-status="empresa"></span>
    </button>
    <button type="button" class="adm-pillar-tab" data-pillar-tab="productos">
      <span class="adm-pillar-num">2</span>
      <span>Productos</span>
      <span class="adm-pillar-check" data-pillar-status="productos"></span>
    </button>
    <button type="button" class="adm-pillar-tab" data-pillar-tab="servicios">
      <span class="adm-pillar-num">3</span>
      <span>Servicios</span>
      <span class="adm-pillar-check" data-pillar-status="servicios"></span>
    </button>
    <button type="button" class="adm-pillar-tab" data-pillar-tab="publicos">
      <span class="adm-pillar-num">4</span>
      <span>Público objetivo</span>
      <span class="adm-pillar-check" data-pillar-status="publicos"></span>
    </button>
    <button type="button" class="adm-pillar-tab" data-pillar-tab="marca">
      <span class="adm-pillar-num">5</span>
      <span>Identidad de la marca</span>
      <span class="adm-pillar-check" data-pillar-status="marca"></span>
    </button>
    <button type="button" class="adm-pillar-tab" data-pillar-tab="campanias">
      <span class="adm-pillar-num">6</span>
      <span>Campañas comerciales</span>
      <span class="adm-pillar-check" data-pillar-status="campanias"></span>
    </button>
  </nav>

  <!-- =====================================================
       PILAR 1: INFORMACIÓN DE LA EMPRESA
       ===================================================== -->
  <div data-pillar-panel="empresa" class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2>1. Información general de la empresa y canales</h2>
        <p>Define la actividad económica, ubicación, resumen comercial y los canales oficiales donde comunica tu PYME.</p>
      </div>
      <div style="display:flex;align-items:center;gap:12px;">
        <div class="adm-avatar" id="biz-logo-preview" style="width:48px;height:48px;border-radius:14px;">CA</div>
        <label class="adm-btn adm-btn-secondary adm-btn-sm" style="cursor:pointer;">
          <span>Subir logo</span>
          <input type="file" id="biz-logo-input" accept="image/*" hidden>
        </label>
      </div>
    </div>

    <form id="form-pillar-empresa" novalidate>
      <div class="adm-form-grid">
        <div class="adm-field">
          <label for="emp-nombre">Nombre comercial de la PYME *</label>
          <input type="text" id="emp-nombre" placeholder="Ej. AgroAndina Perú / TechFix Soluciones" required maxlength="180">
        </div>
        <div class="adm-field">
          <label for="emp-sector">Actividad económica / Rubro *</label>
          <input type="text" id="emp-sector" placeholder="Ej. Comercialización de insumos agrícolas / Servicios TI" required maxlength="120">
        </div>
        <div class="adm-field">
          <label for="emp-ciudad">Ubicación / Ciudad de atención</label>
          <input type="text" id="emp-ciudad" placeholder="Ej. Lima, Arequipa y envíos a nivel nacional" maxlength="180">
        </div>
        <div class="adm-field">
          <label for="emp-tono-base">Tono base de atención *</label>
          <select id="emp-tono-base" required>
            <option value="Profesional y cercano">Profesional y cercano</option>
            <option value="Cercano y amigable">Cercano y amigable</option>
            <option value="Ejecutivo y confiable">Ejecutivo y confiable</option>
            <option value="Moderno y dinámico">Moderno y dinámico</option>
            <option value="Educativo y experto">Educativo y experto</option>
          </select>
        </div>
      </div>

      <div class="adm-form-grid">
        <div class="adm-field">
          <label for="emp-productos">Resumen de oferta comercial (Qué vende u ofrece) *</label>
          <textarea id="emp-productos" rows="3" placeholder="Describe los productos o servicios principales que comercializa tu negocio..."></textarea>
        </div>
        <div class="adm-field">
          <label for="emp-clientes">Perfil general de clientes *</label>
          <textarea id="emp-clientes" rows="3" placeholder="Ej. Pequeños productores, familias urbanas, oficinas y comercios locales..."></textarea>
        </div>
      </div>

      <div class="adm-field">
        <label for="emp-diferencia">Diferenciador competitivo (¿Por qué te eligen?)</label>
        <input type="text" id="emp-diferencia" placeholder="Ej. Garantía real de 12 meses, asesoría técnica gratuita y entrega en 24 horas">
      </div>

      <div class="adm-field">
        <label>Canales de comunicación activos *</label>
        <div class="adm-channel-chips" id="emp-canales-group">
          <label class="adm-channel-chip is-checked"><input type="checkbox" value="Facebook" checked><span>Facebook</span></label>
          <label class="adm-channel-chip is-checked"><input type="checkbox" value="Instagram" checked><span>Instagram</span></label>
          <label class="adm-channel-chip"><input type="checkbox" value="TikTok"><span>TikTok</span></label>
          <label class="adm-channel-chip is-checked"><input type="checkbox" value="WhatsApp" checked><span>WhatsApp Business</span></label>
          <label class="adm-channel-chip"><input type="checkbox" value="Email"><span>Correo Comercial</span></label>
          <label class="adm-channel-chip"><input type="checkbox" value="Web"><span>Página Web / Landing</span></label>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;margin-top:10px;">
        <button type="submit" class="adm-btn adm-btn-primary">Guardar información de la empresa</button>
      </div>
    </form>
  </div>

  <!-- =====================================================
       PILAR 2: PRODUCTOS (CARACTERÍSTICAS Y BENEFICIOS)
       ===================================================== -->
  <div data-pillar-panel="productos" hidden>
    <div class="adm-split-layout">
      <form class="adm-card" id="form-pillar-producto" novalidate>
        <div class="adm-card-head">
          <div>
            <h3 id="prod-form-title">Registrar Producto</h3>
            <p>Detalla características y beneficios reales para fichas y anuncios.</p>
          </div>
          <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" id="btn-reset-prod" hidden>Cancelar edición</button>
        </div>
        <input type="hidden" id="prod-id">
        <div class="adm-field">
          <label for="prod-nombre">Nombre del producto *</label>
          <input type="text" id="prod-nombre" placeholder="Ej. Fertilizante Orgánico BioGrow 20kg" required>
        </div>
        <div class="adm-field">
          <label for="prod-precio">Precio referencial / Presentación</label>
          <input type="text" id="prod-precio" placeholder="Ej. S/ 89.00 saco de 20kg">
        </div>
        <div class="adm-field">
          <label for="prod-descripcion">Descripción breve</label>
          <textarea id="prod-descripcion" rows="2" placeholder="¿En qué consiste este producto?"></textarea>
        </div>
        <div class="adm-field">
          <label for="prod-caracteristicas">Características técnicas o comerciales</label>
          <textarea id="prod-caracteristicas" rows="2" placeholder="Ej. 100% libre de químicos, rico en nitrógeno y ácidos húmicos..."></textarea>
        </div>
        <div class="adm-field">
          <label for="prod-beneficios">Beneficios clave para el cliente</label>
          <textarea id="prod-beneficios" rows="2" placeholder="Ej. Incrementa el rendimiento de cosecha hasta un 25% y regenera el suelo..."></textarea>
        </div>
        <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;">Guardar producto en el catálogo</button>
      </form>

      <div class="adm-card">
        <div class="adm-card-head">
          <div>
            <h2>2. Catálogo de Productos Registrados</h2>
            <p>Disponibles para promocionar directamente en el Estudio IA.</p>
          </div>
          <span class="adm-badge adm-badge-editor" id="badge-total-productos">0 productos</span>
        </div>
        <div class="adm-items-grid" id="list-pillar-productos"></div>
      </div>
    </div>
  </div>

  <!-- =====================================================
       PILAR 3: SERVICIOS (DETALLES Y VENTAJAS)
       ===================================================== -->
  <div data-pillar-panel="servicios" hidden>
    <div class="adm-split-layout">
      <form class="adm-card" id="form-pillar-servicio" novalidate>
        <div class="adm-card-head">
          <div>
            <h3 id="serv-form-title">Registrar Servicio</h3>
            <p>Describe el alcance operativo y las ventajas competitivas.</p>
          </div>
          <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" id="btn-reset-serv" hidden>Cancelar edición</button>
        </div>
        <input type="hidden" id="serv-id">
        <div class="adm-field">
          <label for="serv-nombre">Nombre del servicio *</label>
          <input type="text" id="serv-nombre" placeholder="Ej. Mantenimiento Preventivo de Computadoras" required>
        </div>
        <div class="adm-field">
          <label for="serv-precio">Tarifa / Inversión referencial</label>
          <input type="text" id="serv-precio" placeholder="Ej. Desde S/ 120.00 por equipo">
        </div>
        <div class="adm-field">
          <label for="serv-descripcion">Detalles del servicio</label>
          <textarea id="serv-descripcion" rows="2" placeholder="¿Qué problema resuelve este servicio?"></textarea>
        </div>
        <div class="adm-field">
          <label for="serv-caracteristicas">¿Qué incluye? (Alcance / Proceso)</label>
          <textarea id="serv-caracteristicas" rows="2" placeholder="Ej. Limpieza interna, cambio de pasta térmica, optimización de sistema y diagnóstico..."></textarea>
        </div>
        <div class="adm-field">
          <label for="serv-beneficios">Ventajas y garantías para el cliente</label>
          <textarea id="serv-beneficios" rows="2" placeholder="Ej. Alarga la vida útil de tus equipos, evita paradas imprevistas y entrega en el mismo día..."></textarea>
        </div>
        <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;">Guardar servicio en el portafolio</button>
      </form>

      <div class="adm-card">
        <div class="adm-card-head">
          <div>
            <h2>3. Portafolio de Servicios Registrados</h2>
            <p>Servicios listos para campañas, anuncios o correos comerciales.</p>
          </div>
          <span class="adm-badge adm-badge-analista" id="badge-total-servicios">0 servicios</span>
        </div>
        <div class="adm-items-grid" id="list-pillar-servicios"></div>
      </div>
    </div>
  </div>

  <!-- =====================================================
       PILAR 4: PÚBLICO OBJETIVO (SEGMENTOS DE CLIENTES)
       ===================================================== -->
  <div data-pillar-panel="publicos" hidden>
    <div class="adm-split-layout">
      <form class="adm-card" id="form-pillar-publico" novalidate>
        <div class="adm-card-head">
          <div>
            <h3 id="pub-form-title">Definir Segmento de Clientes</h3>
            <p>Orienta el lenguaje, dolores y argumentos persuasivos de la IA.</p>
          </div>
          <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" id="btn-reset-pub" hidden>Cancelar edición</button>
        </div>
        <input type="hidden" id="pub-id">
        <div class="adm-field">
          <label for="pub-nombre">Nombre del segmento *</label>
          <input type="text" id="pub-nombre" placeholder="Ej. Gerentes de oficinas y estudios contables" required>
        </div>
        <div class="adm-field">
          <label for="pub-descripcion">Perfil y características del segmento *</label>
          <textarea id="pub-descripcion" rows="3" placeholder="Ej. Empresas de 5 a 30 colaboradores que dependen de sus computadoras a diario..." required></textarea>
        </div>
        <div class="adm-field">
          <label for="pub-necesidades">Necesidades, intereses o puntos de dolor</label>
          <textarea id="pub-necesidades" rows="2" placeholder="Ej. Evitar lentitud operativa, pérdida de información y soporte técnico impuntual..."></textarea>
        </div>
        <div class="adm-field">
          <label for="pub-canales">Canales donde interactúan</label>
          <input type="text" id="pub-canales" placeholder="Ej. Facebook, WhatsApp, Correo corporativo">
        </div>
        <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;">Guardar segmento objetivo</button>
      </form>

      <div class="adm-card">
        <div class="adm-card-head">
          <div>
            <h2>4. Segmentos de Público Objetivo</h2>
            <p>Selecciona cualquiera de estos perfiles al redactar en el Estudio IA.</p>
          </div>
          <span class="adm-badge adm-badge-admin" id="badge-total-publicos">0 segmentos</span>
        </div>
        <div class="adm-items-grid" id="list-pillar-publicos"></div>
      </div>
    </div>
  </div>

  <!-- =====================================================
       PILAR 5: IDENTIDAD DE LA MARCA (TONO Y VALORES)
       ===================================================== -->
  <div data-pillar-panel="marca" class="adm-card" hidden>
    <div class="adm-card-head">
      <div>
        <h2>5. Identidad Verbal, Tono de Comunicación y Valores</h2>
        <p>Establece las reglas editoriales para que todas las piezas generadas suenen auténticamente a tu empresa.</p>
      </div>
    </div>

    <form id="form-pillar-marca" novalidate>
      <div class="adm-form-grid">
        <div class="adm-field">
          <label for="marca-tono">Tono de comunicación principal *</label>
          <input type="text" id="marca-tono" placeholder="Ej. Cercano, experto, empático y orientado a soluciones" required maxlength="160">
        </div>
        <div class="adm-field">
          <label for="marca-estilo">Estilo de redacción</label>
          <input type="text" id="marca-estilo" placeholder="Ej. Párrafos ágiles, enfoque en beneficios medibles y llamado claro" maxlength="500">
        </div>
      </div>

      <div class="adm-form-grid">
        <div class="adm-field">
          <label for="marca-valores">Valores de la marca</label>
          <textarea id="marca-valores" rows="3" placeholder="Ej. Puntualidad, honestidad técnica, garantía transparente y apoyo al emprendedor local..."></textarea>
        </div>
        <div class="adm-field">
          <label for="marca-propuesta">Propuesta de valor central</label>
          <textarea id="marca-propuesta" rows="3" placeholder="¿Qué promesa única distingue a tu marca frente a otras opciones del mercado?"></textarea>
        </div>
      </div>

      <div class="adm-form-grid">
        <div class="adm-field">
          <label for="marca-keywords">Palabras clave y expresiones recomendadas</label>
          <textarea id="marca-keywords" rows="2" placeholder="Ej. garantía escrita, diagnóstico sin costo, atención inmediata..."></textarea>
        </div>
        <div class="adm-field">
          <label for="marca-restricciones">Restricciones editoriales (Qué evitar)</label>
          <textarea id="marca-restricciones" rows="2" placeholder="Ej. No prometer descuentos irreales ni usar tecnicismos confusos..."></textarea>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;">
        <button type="submit" class="adm-btn adm-btn-primary">Guardar identidad de marca</button>
      </div>
    </form>
  </div>

  <!-- =====================================================
       PILAR 6: CAMPAÑAS COMERCIALES (OBJETIVOS ACTIVOS)
       ===================================================== -->
  <div data-pillar-panel="campanias" hidden>
    <div class="adm-split-layout">
      <form class="adm-card" id="form-pillar-campania" novalidate>
        <div class="adm-card-head">
          <div>
            <h3 id="camp-form-title">Nueva Campaña Comercial</h3>
            <p>Vincula objetivos estratégicos y temporadas a tus generaciones.</p>
          </div>
          <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" id="btn-reset-camp" hidden>Cancelar edición</button>
        </div>
        <input type="hidden" id="camp-id">
        <div class="adm-field">
          <label for="camp-nombre">Nombre de la campaña *</label>
          <input type="text" id="camp-nombre" placeholder="Ej. Campaña Preventiva Cierre de Año" required>
        </div>
        <div class="adm-field">
          <label for="camp-objetivo">Objetivo comercial activo *</label>
          <input type="text" id="camp-objetivo" placeholder="Ej. Captar 30 nuevos contratos de mantenimiento PYME" required>
        </div>
        <div class="adm-form-grid">
          <div class="adm-field">
            <label for="camp-canal">Canal prioritario</label>
            <select id="camp-canal">
              <option value="Multicanal">Multicanal</option>
              <option value="Facebook">Facebook</option>
              <option value="Instagram">Instagram</option>
              <option value="TikTok">TikTok</option>
              <option value="WhatsApp">WhatsApp</option>
              <option value="Email">Correo Comercial</option>
            </select>
          </div>
          <div class="adm-field">
            <label for="camp-estado">Estado</label>
            <select id="camp-estado">
              <option value="activa">Activa</option>
              <option value="borrador">Borrador</option>
              <option value="finalizada">Finalizada</option>
            </select>
          </div>
        </div>
        <div class="adm-form-grid">
          <div class="adm-field">
            <label for="camp-inicio">Fecha inicio</label>
            <input type="date" id="camp-inicio">
          </div>
          <div class="adm-field">
            <label for="camp-fin">Fecha cierre</label>
            <input type="date" id="camp-fin">
          </div>
        </div>
        <div class="adm-field">
          <label for="camp-descripcion">Lineamientos / Promoción de campaña</label>
          <textarea id="camp-descripcion" rows="2" placeholder="Ej. Diagnóstico gratuito en visitas agendadas durante esta quincena..."></textarea>
        </div>
        <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;">Guardar campaña comercial</button>
      </form>

      <div class="adm-card">
        <div class="adm-card-head">
          <div>
            <h2>6. Campañas Comerciales y Objetivos</h2>
            <p>Las campañas activas contextualizan automáticamente tus anuncios y publicaciones.</p>
          </div>
          <span class="adm-badge adm-badge-active" id="badge-total-campanias">0 campañas</span>
        </div>
        <div class="adm-items-grid" id="list-pillar-campanias"></div>
      </div>
    </div>
  </div>

  <!-- Modal: Inspector del Payload de Contexto IA -->
  <div class="adm-modal-backdrop" id="modal-context-json" hidden>
    <div class="adm-modal wide" role="dialog" aria-modal="true">
      <div class="adm-modal-head">
        <div>
          <span class="adm-eyebrow">ARQUITECTURA LIMPIA · CONTEXTBUILDERSERVICE</span>
          <h3>Contexto Estructurado en Tiempo Real</h3>
          <p>Este es el objeto dinámico construido desde MySQL que se inyecta al modelo de lenguaje.</p>
        </div>
        <button type="button" class="adm-kebab-btn" data-close-modal="modal-context-json">✕</button>
      </div>
      <pre class="adm-code-preview" id="context-json-viewer">{}</pre>
    </div>
  </div>
</section>
