<section class="adm-shell" id="main-content">
  <header class="adm-header">
    <div>
      <span class="adm-eyebrow"><i></i> ADMINISTRACIÓN · PREFERENCIAS DEL SISTEMA</span>
      <h1>Configuración del Espacio e IA</h1>
      <p>Gestiona tus credenciales de cuenta, políticas de seguridad, preferencias por defecto del generador y la conexión futura con APIs externas.</p>
    </div>
    <div class="adm-header-actions">
      <a href="#/equipo" class="adm-btn adm-btn-secondary">Gestionar miembros →</a>
      <button type="button" class="adm-btn adm-btn-primary" id="btn-save-all-settings">
        <span>Guardar configuración</span>
      </button>
    </div>
  </header>

  <!-- Alerta visual de confirmación de guardado -->
  <div class="adm-save-alert" id="cfg-save-banner" hidden role="status">
    <span id="cfg-save-banner-text">✓ Tus cambios han sido guardados y sincronizados con el espacio de trabajo.</span>
    <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" id="btn-dismiss-banner">Ocultar</button>
  </div>

  <div class="adm-settings-layout">
    <!-- Navegación lateral por secciones -->
    <aside class="adm-settings-nav" role="tablist" aria-label="Secciones de configuración">
      <button type="button" class="active" data-cfg-tab="cuenta">
        <span>1. Datos de cuenta</span>
        <span>›</span>
      </button>
      <button type="button" data-cfg-tab="seguridad">
        <span>2. Seguridad y acceso</span>
        <span>›</span>
      </button>
      <button type="button" data-cfg-tab="generacion">
        <span>3. Preferencias IA</span>
        <span>›</span>
      </button>
      <button type="button" data-cfg-tab="apikeys">
        <span>4. API Keys (OpenAI / Gemini)</span>
        <span>›</span>
      </button>
    </aside>

    <!-- Contenedor de secciones -->
    <div>
      <!-- SECCIÓN 1: DATOS DE CUENTA Y ESPACIO -->
      <section class="adm-card" data-cfg-panel="cuenta">
        <div class="adm-card-head">
          <div>
            <h2>Datos de la cuenta administradora</h2>
            <p>Información del propietario del espacio de trabajo y localización regional.</p>
          </div>
          <span class="adm-badge adm-badge-owner">Administrador</span>
        </div>

        <form id="form-cfg-account" novalidate>
          <div class="adm-form-grid">
            <div class="adm-field">
              <label for="cfg-user-name">Nombre del administrador *</label>
              <input type="text" id="cfg-user-name" required maxlength="120">
            </div>
            <div class="adm-field">
              <label for="cfg-user-email">Correo de inicio de sesión *</label>
              <input type="email" id="cfg-user-email" required maxlength="190">
            </div>
          </div>
          <div style="display:flex;justify-content:flex-end;margin-bottom:22px;">
            <button type="submit" class="adm-btn adm-btn-secondary">Actualizar perfil de administrador</button>
          </div>
        </form>

        <hr style="border:0;border-top:1px solid #eef0f4;margin:18px 0;">

        <div class="adm-form-grid">
          <div class="adm-field">
            <label for="cfg-workspace-name">Nombre del espacio de trabajo</label>
            <input type="text" id="cfg-workspace-name" placeholder="Ej. ContentAI · Mi PYME">
          </div>
          <div class="adm-field">
            <label for="cfg-timezone">Zona horaria comercial</label>
            <select id="cfg-timezone">
              <option value="America/Lima">América/Lima (GMT-5 · Perú)</option>
              <option value="America/Bogota">América/Bogotá (GMT-5 · Colombia)</option>
              <option value="America/Mexico_City">América/Ciudad de México (GMT-6)</option>
              <option value="America/Santiago">América/Santiago (GMT-4 · Chile)</option>
            </select>
          </div>
        </div>

        <div class="adm-toggle-list">
          <div class="adm-toggle-item">
            <div>
              <b>Notificaciones de actividad del equipo</b>
              <small>Mostrar alertas cuando un editor apruebe o modifique versiones comerciales.</small>
            </div>
            <label class="adm-switch">
              <input type="checkbox" id="cfg-toggle-team-notif" checked>
              <span class="adm-switch-slider"></span>
            </label>
          </div>
          <div class="adm-toggle-item">
            <div>
              <b>Alertas preventivas de límite de créditos IA</b>
              <small>Avisar al administrador cuando el consumo mensual alcance el 80% del plan.</small>
            </div>
            <label class="adm-switch">
              <input type="checkbox" id="cfg-toggle-usage-alert" checked>
              <span class="adm-switch-slider"></span>
            </label>
          </div>
        </div>
      </section>

      <!-- SECCIÓN 2: SEGURIDAD -->
      <section class="adm-card" data-cfg-panel="seguridad" hidden>
        <div class="adm-card-head">
          <div>
            <h2>Seguridad de la cuenta y políticas del equipo</h2>
            <p>Actualiza tu contraseña maestra y controla los requisitos de acceso de tus colaboradores.</p>
          </div>
          <span class="adm-badge adm-badge-active">Sesión protegida HTTP-Only</span>
        </div>

        <form id="form-cfg-password" novalidate>
          <div class="adm-form-grid">
            <div class="adm-field">
              <label for="sec-current-pass">Contraseña actual *</label>
              <input type="password" id="sec-current-pass" placeholder="Ingresa tu clave actual" required>
            </div>
            <div class="adm-field">
              <label for="sec-new-pass">Nueva contraseña (mín. 6 caracteres) *</label>
              <input type="password" id="sec-new-pass" placeholder="Nueva contraseña segura" required minlength="6">
            </div>
          </div>
          <div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
            <button type="submit" class="adm-btn adm-btn-primary">Cambiar contraseña ahora</button>
          </div>
        </form>

        <hr style="border:0;border-top:1px solid #eef0f4;margin:18px 0;">

        <div class="adm-toggle-list">
          <div class="adm-toggle-item">
            <div>
              <b>Forzar cambio de contraseña en nuevas invitaciones</b>
              <small>Exige que todo miembro invitado reemplace su clave temporal en su primer inicio de sesión.</small>
            </div>
            <label class="adm-switch">
              <input type="checkbox" id="cfg-toggle-force-pass" checked>
              <span class="adm-switch-slider"></span>
            </label>
          </div>
        </div>
      </section>

      <!-- SECCIÓN 3: PREFERENCIAS POR DEFECTO DE GENERACIÓN -->
      <section class="adm-card" data-cfg-panel="generacion" hidden>
        <div class="adm-card-head">
          <div>
            <h2>Preferencias por defecto de generación comercial</h2>
            <p>Estos ajustes personalizan automáticamente <code>ContextBuilderService</code> y el Estudio IA.</p>
          </div>
        </div>

        <div class="adm-form-grid">
          <div class="adm-field">
            <label for="cfg-default-channel">Canal comercial predeterminado</label>
            <select id="cfg-default-channel">
              <option value="Facebook">Facebook</option>
              <option value="Instagram">Instagram</option>
              <option value="TikTok">TikTok</option>
              <option value="WhatsApp">WhatsApp</option>
              <option value="Email">Correo Comercial</option>
            </select>
          </div>
          <div class="adm-field">
            <label for="cfg-default-format">Tipo de contenido inicial</label>
            <select id="cfg-default-format">
              <option value="publicacion">Publicaciones para redes sociales</option>
              <option value="descripcion_producto">Descripciones de productos</option>
              <option value="descripcion_servicio">Descripciones de servicios</option>
              <option value="anuncio">Anuncios publicitarios</option>
              <option value="correo">Correos comerciales</option>
              <option value="articulo">Artículos</option>
              <option value="promocion">Mensajes promocionales</option>
              <option value="web">Textos para páginas web</option>
              <option value="landing">Landing pages</option>
              <option value="cta">Llamados a la acción (CTAs)</option>
            </select>
          </div>
        </div>

        <div class="adm-field">
          <label for="cfg-default-objective">Objetivo estratégico predeterminado</label>
          <select id="cfg-default-objective">
            <option value="Aumentar las ventas">Aumentar las ventas</option>
            <option value="Presentar un producto">Presentar un producto o servicio</option>
            <option value="Informar y educar">Informar y educar al cliente</option>
            <option value="Fidelizar clientes">Fidelizar clientes actuales</option>
            <option value="Atraer seguidores">Captar nuevos prospectos</option>
          </select>
        </div>

        <div class="adm-toggle-list">
          <div class="adm-toggle-item">
            <div>
              <b>Incluir emojis comerciales moderados</b>
              <small>Añade iconos visuales sutiles para mejorar la lectura en redes y WhatsApp.</small>
            </div>
            <label class="adm-switch">
              <input type="checkbox" id="cfg-toggle-emojis" checked>
              <span class="adm-switch-slider"></span>
            </label>
          </div>
          <div class="adm-toggle-item">
            <div>
              <b>Insertar hashtags de marca y rubro automáticamente</b>
              <small>Agrega etiquetas construidas a partir del nombre y sector de tu PYME.</small>
            </div>
            <label class="adm-switch">
              <input type="checkbox" id="cfg-toggle-hashtags" checked>
              <span class="adm-switch-slider"></span>
            </label>
          </div>
          <div class="adm-toggle-item">
            <div>
              <b>Cerrar siempre con Llamado a la Acción (CTA)</b>
              <small>Incluye una invitación clara adaptada al canal seleccionado.</small>
            </div>
            <label class="adm-switch">
              <input type="checkbox" id="cfg-toggle-cta" checked>
              <span class="adm-switch-slider"></span>
            </label>
          </div>
          <div class="adm-toggle-item">
            <div>
              <b>Generar sugerencia y mockup de imagen automáticamente</b>
              <small>Al redactar un contenido en Estudio IA, actualiza también el arte comercial en la vista previa.</small>
            </div>
            <label class="adm-switch">
              <input type="checkbox" id="cfg-toggle-autoimg" checked>
              <span class="adm-switch-slider"></span>
            </label>
          </div>
        </div>
      </section>

      <!-- SECCIÓN 4: PROVEEDORES IA Y FUTURAS API KEYS -->
      <section class="adm-card" data-cfg-panel="apikeys" hidden>
        <div class="adm-card-head">
          <div>
            <h2>Configuración de inteligencia artificial</h2>
            <p>Selecciona un proveedor y configura su clave. Una clave guardada no confirma la conexión: genera un texto en Estudio IA para comprobarla.</p>
          </div>
          <span class="adm-badge adm-badge-editor" id="cfg-ai-active-badge">Modo Contextual DB</span>
        </div>

        <div class="adm-form-grid">
          <div class="adm-field">
            <label for="cfg-ai-provider">Motor de generación preferido</label>
            <select id="cfg-ai-provider">
              <option value="auto">Automático (Usa API Key si existe; si no, Motor Contextual DB)</option>
              <option value="demo">Simulador Contextual Inteligente (Sin API externa)</option>
              <option value="openai">OpenAI API (GPT-4.1)</option>
              <option value="gemini">Google Gemini API</option>
            </select>
          </div>
          <div class="adm-field">
            <label for="cfg-ai-temp">Temperatura creativa (<span id="cfg-temp-val">0.70</span>)</label>
            <input type="range" id="cfg-ai-temp" min="0.1" max="1.0" step="0.05" value="0.70" style="padding:8px 0;background:transparent;border:0;">
            <small>0.2 = Más corporativo y literal · 0.8 = Más creativo y publicitario</small>
          </div>
        </div>

        <!-- OpenAI Card -->
        <div class="adm-api-card">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
            <strong>OpenAI API (Chat Completions)</strong>
            <span class="adm-badge adm-badge-muted" id="status-openai-key">Sin clave configurada</span>
          </div>
          <div class="adm-form-grid">
            <div class="adm-field" style="margin-bottom:0;">
              <label for="cfg-openai-key">OPENAI_API_KEY (Opcional en esta fase)</label>
              <div class="adm-key-input-row">
                <input type="password" id="cfg-openai-key" placeholder="sk-proj-••••••••••••••••••••••••" autocomplete="off">
                <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" data-toggle-pass="cfg-openai-key">Mostrar</button>
              </div>
            </div>
            <div class="adm-field" style="margin-bottom:0;">
              <label for="cfg-openai-model">Modelo OpenAI</label>
              <select id="cfg-openai-model">
                <option value="gpt-4.1-mini">gpt-4.1-mini (Rápido y económico)</option>
                <option value="gpt-4.1">gpt-4.1 (Alta precisión comercial)</option>
                <option value="gpt-4o-mini">gpt-4o-mini</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Google Gemini Card -->
        <div class="adm-api-card">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
            <strong>Google Gemini API</strong>
            <span class="adm-badge adm-badge-muted" id="status-gemini-key">Sin clave configurada</span>
          </div>
          <div class="adm-form-grid">
            <div class="adm-field" style="margin-bottom:0;">
              <label for="cfg-gemini-key">GEMINI_API_KEY (Opcional en esta fase)</label>
              <div class="adm-key-input-row">
                <input type="password" id="cfg-gemini-key" placeholder="AIzaSy••••••••••••••••••••••••" autocomplete="off">
                <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" data-toggle-pass="cfg-gemini-key">Mostrar</button>
              </div>
            </div>
            <div class="adm-field" style="margin-bottom:0;">
              <label for="cfg-gemini-model">Modelo Gemini</label>
              <select id="cfg-gemini-model">
                <option value="gemini-3.5-flash-lite">gemini-3.5-flash-lite</option>
                <option value="gemini-2.5-flash">gemini-2.5-flash (Sujeto a disponibilidad)</option>
                <option value="gemini-2.5-pro">gemini-2.5-pro (Razonamiento profundo)</option>
              </select>
              <small>Si GEMINI_MODEL está definido en .env, ese valor tiene prioridad.</small>
            </div>
          </div>
        </div>

        <!-- Banco de fotos reales (Pexels / Unsplash) -->
        <div class="adm-api-card">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;flex-wrap:wrap;gap:8px;">
            <strong>Fotos reales gratis (Pexels / Unsplash · Global en <code>.env</code>)</strong>
            <span class="adm-badge adm-badge-muted" id="status-media-key">Sin clave en .env</span>
          </div>
          <p style="font-size:12px;color:#667085;margin:0;">Configúralo de forma global en el archivo <code>.env</code> del servidor (<code>PEXELS_API_KEY</code> o <code>UNSPLASH_API_KEY</code>), sin cambios en la base de datos. Si el cliente agrega su <code>OPENAI_API_KEY</code> arriba, también se habilita la generación de imágenes IA.</p>
        </div>

        <div style="display:flex;justify-content:flex-end;margin-top:16px;">
          <button type="button" class="adm-btn adm-btn-primary" id="btn-save-ai-section">Guardar preferencias y configuración IA</button>
        </div>
      </section>
    </div>
  </div>
</section>
