<div class="ws-studio-app" id="main-content">
  <header class="ws-studio-topbar">
    <div class="ws-studio-title">
      <span class="ws-studio-dot"></span>
      <h1>Estudio IA</h1>
      <span class="ws-studio-sep">/</span>
      <span class="ws-tone-indicator">Tono activo: <strong id="display-tone">Cargando...</strong></span>
      <span class="ws-tone-indicator" id="generator-mode">Motor: consultando...</span>
    </div>
  </header>

  <div class="st-split" id="studio-split">
    <!-- ===== COLUMNA IZQUIERDA: CONSTRUCTOR DE CONTEXTO Y SOLICITUD ===== -->
    <section class="st-col st-left" aria-label="Constructor de contexto">
      <nav class="st-tools" id="studio-tools" aria-label="Herramientas de creación">
        <button type="button" id="studio-tools-toggle" class="st-tools-toggle" aria-controls="studio-tools-options" aria-expanded="true" aria-label="Contraer herramientas" title="Contraer herramientas">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16m7-11-3 3 3 3"/></svg><span class="st-tools-label">HERRAMIENTAS</span>
        </button>
        <div class="st-tools-options" id="studio-tools-options">
        <button type="button" class="active" data-tool="text" aria-label="Textos" title="Textos" aria-pressed="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h10"/></svg><span>Textos</span></button>
        <button type="button" class="" data-tool="image" aria-label="Imágenes" title="Imágenes" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m3 17 5-5 4 4 4-5 5 6"/></svg><span>Imágenes</span></button>
        <button type="button" class="" data-tool="short" aria-label="Mini shorts" title="Mini shorts" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="3"/><path d="m10 8 5 4-5 4z"/></svg><span>Mini shorts</span></button>
        <button type="button" data-tool="landing" aria-label="Landing page" title="Landing page" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 6.5h.01M6 12h7M6 15h5M16 12h2v5h-2z"/></svg><span>Landing page</span></button>
        <button type="button" class="" data-tool="edit" aria-label="Editar" title="Editar" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14 5 5 5M4 20l4-1 12-12a2.8 2.8 0 0 0-4-4L4 15z"/></svg><span>Editar</span></button>
        <button type="button" class="" data-tool="history" aria-label="Versiones" title="Versiones" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 1 3 6.7M3 4v8h8M12 7v5l3 2"/></svg><span>Versiones</span></button>
        </div>
      </nav>
      <div class="st-tool-workspace">
      <div class="st-tool-intro"><span class="ws-kicker-sm">ESPACIO DE CREACIÓN</span><h2 id="tool-title">Generador de textos</h2><p id="tool-description">Crea publicaciones, anuncios y otros textos con el contexto de tu negocio.</p></div>
    <div class="ws-TopChannelPicker" id="channel-picker" data-tool-view="text edit history" role="group" aria-label="Canal de publicación">
      <button type="button" class="platform-button active" data-channel="Facebook"><span>Facebook</span></button>
      <button type="button" class="platform-button" data-channel="Instagram"><span>Instagram</span></button>
      <button type="button" class="platform-button" data-channel="TikTok"><span>TikTok</span></button>
      <button type="button" class="platform-button" data-channel="WhatsApp"><span>WhatsApp</span></button>
      <button type="button" class="platform-button" data-channel="Email"><span>Email</span></button>
    </div>
      <div class="st-card" data-tool-view="text image short landing">
        <span class="ws-kicker-sm">1 · CONTEXTO DE LA EMPRESA</span>
        <h2 class="st-h2">¿Qué quieres promocionar?</h2>
        <p class="st-sub">Los datos se leen de tu módulo Negocio (productos, servicios, público, campañas).</p>

        <div class="st-target-tabs" id="target-tabs" role="group">
          <button type="button" class="active" data-target="producto">Producto</button>
          <button type="button" data-target="servicio">Servicio</button>
          <button type="button" data-target="campania">Campaña</button>
          <button type="button" data-target="general">Perfil general</button>
        </div>

        <label class="st-label" for="input-target-item" id="label-target-item">Producto a promocionar</label>
        <select class="ws-select" id="input-target-item"></select>

        <div class="st-grid-2">
          <div>
            <label class="st-label" for="input-audience">Público objetivo</label>
            <select class="ws-select" id="input-audience"><option value="">Segmento principal</option></select>
          </div>
          <div>
            <label class="st-label" for="input-campaign">Campaña vinculada</label>
            <select class="ws-select" id="input-campaign"><option value="">Sin campaña</option></select>
          </div>
        </div>

        <div class="st-context-chips" id="context-chips" aria-live="polite"></div>
      </div>

      <div class="st-card" data-tool-view="text">
        <span class="ws-kicker-sm">2 · FORMATO DEL TEXTO</span>
        <div class="st-format-grid" id="format-grid">
          <button type="button" class="st-format active" data-format="publicacion"><b>Publicación</b><small>Redes sociales</small></button>
          <button type="button" class="st-format" data-format="descripcion_producto"><b>Desc. de producto</b><small>Ficha comercial</small></button>
          <button type="button" class="st-format" data-format="descripcion_servicio"><b>Desc. de servicio</b><small>Detalle y ventajas</small></button>
          <button type="button" class="st-format" data-format="anuncio"><b>Anuncio</b><small>Publicitario</small></button>
          <button type="button" class="st-format" data-format="correo"><b>Correo comercial</b><small>Asunto + cuerpo</small></button>
          <button type="button" class="st-format" data-format="articulo"><b>Artículo</b><small>Blog / contenido</small></button>
          <button type="button" class="st-format" data-format="promocion"><b>Mensaje promocional</b><small>Oferta directa</small></button>
          <button type="button" class="st-format" data-format="web"><b>Texto para web</b><small>Secciones del sitio</small></button>
          <button type="button" class="st-format" data-format="cta"><b>Llamados a la acción</b><small>CTAs</small></button>
        </div>
      </div>

      <div class="st-card" data-tool-view="text landing">
        <span class="ws-kicker-sm">SOLICITUD DE CONTENIDO</span>
        <div class="st-grid-2">
          <div>
            <label class="st-label" for="input-objective">Objetivo</label>
            <select class="ws-select" id="input-objective">
              <option>Aumentar las ventas</option><option>Presentar un producto</option>
              <option>Informar y educar</option><option>Fidelizar clientes</option><option>Atraer seguidores</option>
            </select>
          </div>
        </div>

        <div class="ws-label-row" style="margin-top:14px;">
          <label class="st-label" for="input-topic" style="margin:0;">Mensaje principal</label>
          <span class="ws-counter" id="topic-counter">0 / 500</span>
        </div>
        <textarea class="ws-textarea-brief" id="input-topic" rows="3" maxlength="500" placeholder="Ej. Generar una publicación promocionando el nuevo servicio de mantenimiento preventivo de computadoras."></textarea>

        <label class="st-label" for="input-instructions" style="margin-top:12px;">Instrucciones específicas (opcional)</label>
        <textarea class="ws-textarea-brief" id="input-instructions" rows="2" maxlength="1000" placeholder="Ej. Menciona que atendemos a domicilio y evita hablar de descuentos."></textarea>

        <label class="st-check"><input type="checkbox" id="include-visual" checked> Incluir pieza gráfica SVG</label>
        <div class="ws-action-bar" style="margin-top:16px;">
          <button type="button" id="btn-generate" class="ws-btn-primary-lg" style="flex:1;justify-content:center;">
            <span>✦ Generar contenido</span>
          </button>
          <button type="button" id="btn-regenerate" class="ws-btn-outline-lg" disabled>Otra variante</button>
        </div>
      </div>
      <div class="st-card" data-tool-view="landing" hidden>
        <span class="ws-kicker-sm">DISEÑO DE LANDING PAGE</span>
        <div class="st-grid-2">
          <div>
            <label class="st-label" for="landing-theme">Plantilla visual</label>
            <select class="ws-select" id="landing-theme">
              <option value="auto">Automática (según IA)</option>
              <option value="modern">Moderna / SaaS</option>
              <option value="editorial">Editorial minimal</option>
              <option value="corporate">Corporativa ejecutiva</option>
            </select>
          </div>
          <div>
            <label class="st-label" for="landing-accent">Color de acento</label>
            <input type="color" class="ws-select" id="landing-accent" value="#235acb" style="padding:4px;height:44px;cursor:pointer;">
          </div>
        </div>
      </div>
      <div class="st-card" data-tool-view="image landing" hidden>
        <span class="ws-kicker-sm">DISEÑO COMERCIAL</span><h2 class="st-h2">Crear pieza gráfica o foto</h2>
        <p class="st-sub">Busca fotos reales gratis (Pexels/Unsplash), genera una imagen IA (con tu clave OpenAI), usa una plantilla SVG o sube una foto.</p>
        <label class="st-label" for="visual-title">Título de la pieza</label>
        <input class="ws-select" id="visual-title" maxlength="140" placeholder="Ej. Descubre nuestro café artesanal">
          <div>
            <label class="st-label" for="input-image-style">Estilo del mockup visual</label>
            <select class="ws-select" id="input-image-style">
              <option value="dark">Nocturno ejecutivo</option>
              <option value="editorial">Editorial minimal</option>
              <option value="Cobalt">Azul comercial</option>
            </select>
          </div>          <div class="st-image-bar">
            <div>
              <b>Sugerencia de imagen comercial</b>
              <p id="image-prompt-text">Se generará automáticamente junto con el texto.</p>
            </div>
            <div class="st-image-actions">
              <button type="button" class="ws-mini-btn" id="btn-ai-image">✦ Generar imagen IA</button>
              <button type="button" class="ws-mini-btn" id="btn-new-visual">Plantilla SVG</button>
              <label class="ws-mini-btn" style="cursor:pointer;">Subir foto<input type="file" id="input-upload-image" accept="image/*" hidden></label>
              <button type="button" class="ws-mini-btn danger" id="btn-remove-image">Quitar</button>
            </div>
          </div>
        <div class="st-media-search">
          <label class="st-label" for="media-search-query" style="margin:0;">Buscar fotos reales (Pexels / Unsplash)</label>
          <div class="st-media-search-row">
            <input class="ws-select" id="media-search-query" maxlength="120" placeholder="Ej. cafetería minimalista, laptop oficina...">
            <button type="button" class="ws-mini-btn" id="btn-search-photos">Buscar fotos</button>
          </div>
          <div class="st-media-results" id="media-results" hidden></div>
        </div>
        <div class="ws-action-bar" style="margin-top:12px;"><button type="button" class="ws-btn-outline-lg" id="btn-download-visual">Descargar imagen</button></div>
      </div>
      <div class="st-card" data-tool-view="short" hidden>
        <span class="ws-kicker-sm">VIDEO VERTICAL · 9:16</span><h2 class="st-h2">Mini short comercial</h2>
        <p class="st-sub">Crea un video de tres escenas con texto animado. Motor local de plantillas, sin voz ni video de IA externa.</p>
        <label class="st-label" for="short-duration">Duración</label><select class="ws-select" id="short-duration"><option value="9">9 segundos</option><option value="15" selected>15 segundos</option><option value="30">30 segundos</option></select>
        <label class="st-label" for="short-style">Estilo visual</label><select class="ws-select" id="short-style"><option value="dark">Nocturno ejecutivo</option><option value="editorial">Editorial minimal</option><option value="Cobalt">Azul comercial</option></select>
        <button type="button" id="btn-short-build" class="ws-btn-primary-lg" style="margin-top:16px">✦ Crear guion y escenas</button>
        <label class="st-label" for="short-hook">Escena 1 · Gancho</label><textarea class="ws-textarea-brief" id="short-hook" rows="2" maxlength="100" placeholder="Una frase que llame la atención"></textarea>
        <label class="st-label" for="short-benefit">Escena 2 · Beneficio</label><textarea class="ws-textarea-brief" id="short-benefit" rows="2" maxlength="120" placeholder="Lo que ofrece tu negocio"></textarea>
        <label class="st-label" for="short-cta">Escena 3 · Llamada a la acción</label><textarea class="ws-textarea-brief" id="short-cta" rows="2" maxlength="100" placeholder="Invita a conocer más"></textarea>
        <div class="ws-action-bar" style="margin-top:16px"><button type="button" class="ws-btn-outline-lg" id="btn-short-play">Reproducir / detener</button><button type="button" class="ws-btn-primary-lg" id="btn-short-export">Descargar video</button></div>
        <p class="st-sub" id="short-status" aria-live="polite">El video se exporta localmente; no se guarda en MySQL.</p>
      </div>
      <div class="st-card" data-tool-view="edit landing" hidden><span class="ws-kicker-sm">EDICIÓN</span><h2 class="st-h2">Editor de contenido</h2>
          <textarea id="input-text" class="ws-textarea-editor st-editor" rows="14" placeholder="El texto generado aparecerá aquí. Puedes modificarlo libremente; la vista previa se actualiza al instante."></textarea>
          <div class="ws-editor-statusbar">
            <span id="word-counter">0 palabras · 0 caracteres</span>
            <div class="ws-quick-format">
              <button type="button" class="ws-format-btn" id="btn-copy">Copiar</button>
              <button type="button" class="ws-format-btn" id="btn-clear">Limpiar</button>
            </div>
          </div>
      </div>
      <div class="st-card" data-tool-view="history" hidden><span class="ws-kicker-sm">HISTORIAL</span><h2 class="st-h2">Versiones de la publicación</h2>
          <div id="versions-list" class="st-versions"><p class="st-sub">Guarda el contenido para comenzar el historial de versiones.</p></div>
      </div>
      <div class="st-card" data-tool-view="text image edit history landing">
        <div class="st-review-bar">
          <div class="st-review-hint" id="review-hint">Genera contenido para iniciar la revisión.</div>
          <div class="st-review-actions">
            <button type="button" class="adm-btn adm-btn-secondary" id="btn-save-draft">Guardar borrador / Modificar</button>
            <button type="button" class="adm-btn adm-btn-danger" id="btn-discard">Descartar</button>
            <button type="button" class="adm-btn adm-btn-primary" id="btn-approve">✓ Aprobar</button>
          </div>
        </div>
      </div>
      </div><!-- /st-tool-workspace -->
    </section>
    <div class="st-splitter" id="studio-splitter" role="separator" aria-orientation="vertical" aria-label="Arrastra para redimensionar la vista previa" title="Arrastra para redimensionar la vista previa (doble clic para restablecer)" tabindex="0"></div>
    <section class="st-col st-right" aria-label="Visualización del contenido">
      <div class="st-card st-result">
        <div class="st-result-head"><div><span class="ws-kicker-sm">VISTA EN TIEMPO REAL</span><h2 class="st-h2">Visualización previa</h2></div>
          <div class="st-state-box"><span class="st-status st-status-none" id="post-status-badge">Sin guardar</span><span class="st-version-tag" id="post-version-tag"></span></div></div>
        <div class="ws-preview-stage st-preview-stage" id="live-preview"></div>
        <div class="st-preview-stage" id="short-preview" hidden><canvas id="short-canvas" width="540" height="960" aria-label="Vista previa del video vertical"></canvas></div>
        <p class="st-sub st-preview-note" id="preview-note">Simulación visual; no representa una publicación real en redes sociales.</p>
      </div>
    </section>
  </div>
</div>
