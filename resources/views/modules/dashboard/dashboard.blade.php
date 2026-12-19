<div class="page-content ws-dashboard" id="main-content">

  <!-- BIENVENIDA + GENERACIÓN RÁPIDA + ESTADO DEL MOTOR IA -->
  <section class="dash-hero">
    <div class="dash-hero-main">
      <span class="ws-kicker"><i></i> <span id="dash-date">HOY</span></span>
      <h1>Hola, <span id="user-name">…</span>. <em>¿Qué vamos a crear hoy?</em></h1>
      <p>Describe tu idea y el Estudio IA la convierte en publicaciones, anuncios o guiones con los datos reales de <b id="dash-company">tu negocio</b>.</p>

      <form class="dash-prompt" id="dash-prompt" autocomplete="off">
        <label class="sr-only" for="dash-topic">¿Qué quieres comunicar?</label>
        <svg class="dash-prompt-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 1.9 5.8L20 10.7l-6.1 1.9L12 18.4l-1.9-5.8L4 10.7l6.1-1.9Z" /></svg>
        <input id="dash-topic" maxlength="500" placeholder="Ej. Promoción de fin de semana para nuestro producto estrella">
        <button type="submit" id="btn-new-post">
          <span>Crear</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </button>
      </form>

      <div class="ws-channel-pills" role="group" aria-label="Canal del contenido">
        <button type="button" class="ws-channel-pill active" data-channel="Facebook"><i class="dot-fb"></i> Facebook</button>
        <button type="button" class="ws-channel-pill" data-channel="Instagram"><i class="dot-ig"></i> Instagram</button>
        <button type="button" class="ws-channel-pill" data-channel="TikTok"><i class="dot-tk"></i> TikTok</button>
        <button type="button" class="ws-channel-pill" data-channel="WhatsApp"><i class="dot-wa"></i> WhatsApp</button>
        <button type="button" class="ws-channel-pill" data-channel="Email"><i class="dot-em"></i> Email</button>
      </div>
    </div>

    <aside class="dash-engine" id="dash-engine" aria-live="polite">
      <div class="dash-engine-top">
        <span class="dash-engine-label">Motor IA</span>
        <span class="dash-engine-status" id="engine-status"><i></i> Activo</span>
      </div>
      <strong id="engine-name">Consultando…</strong>
      <small id="engine-model">—</small>
      <p id="engine-hint">Comprobando el proveedor configurado.</p>
      <a href="#/admin-configuracion" class="dash-engine-link admin-only">Configurar proveedor
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
      </a>
    </aside>
  </section>

  <!-- ACCESOS RÁPIDOS -->
  <nav class="dash-actions" aria-label="Accesos rápidos">
    <a href="#/crear" class="dash-action">
      <i class="tone-ink"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" /></svg></i>
      <span><strong>Nueva publicación</strong><small>Texto y pieza visual con IA</small></span>
    </a>
    <a href="#/catalogo" class="dash-action">
      <i class="tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="m21 8-9-5-9 5 9 5 9-5Z" /><path d="M3 8v8l9 5 9-5V8M12 13v8" /></svg></i>
      <span><strong>Catálogo</strong><small>Productos y servicios</small></span>
    </a>
    <a href="#/campanias" class="dash-action">
      <i class="tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11h3l12-6v14L6 13H3zM6 13l2 6h3" /></svg></i>
      <span><strong>Campañas</strong><small>Objetivos y vigencias</small></span>
    </a>
    <a href="#/evaluaciones" class="dash-action">
      <i class="tone-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V10M10 19V5M16 19v-8M22 19v-13" /></svg></i>
      <span><strong>Resultados</strong><small>Registra métricas</small></span>
    </a>
  </nav>

  <!-- MÉTRICAS -->
  <div class="metric-grid">
    <article class="metric-card">
      <span>Publicaciones</span>
      <strong id="metric-posts">0</strong>
      <small>Guardadas en tu biblioteca</small>
    </article>
    <article class="metric-card">
      <span>Aprobadas</span>
      <strong id="metric-approved">0</strong>
      <small>Listas para publicar</small>
      <div class="metric-bar" aria-hidden="true"><i id="metric-approved-bar"></i></div>
    </article>
    <article class="metric-card">
      <span>Borradores</span>
      <strong id="metric-drafts">0</strong>
      <small>Pendientes de revisión</small>
    </article>
    <article class="metric-card">
      <span>Conversiones</span>
      <strong id="metric-conversions">0</strong>
      <small id="metric-conversions-note">Registradas en Resultados</small>
    </article>
  </div>

  <div class="dash-columns">
    <!-- ACTIVIDAD RECIENTE -->
    <section class="card home-recent">
      <div class="card-heading">
        <div>
          <h2>Contenido reciente</h2>
          <p>Tus últimas piezas guardadas.</p>
        </div>
        <button id="btn-go-library" class="ws-pill-action" type="button">
          Ver biblioteca <span aria-hidden="true">→</span>
        </button>
      </div>
      <div id="recent-posts-container" class="recent-list">
        <div class="dash-skeleton"></div><div class="dash-skeleton"></div><div class="dash-skeleton"></div>
      </div>
    </section>

    <!-- CONTEXTO QUE ALIMENTA A LA IA -->
    <section class="card dash-context">
      <div class="card-heading">
        <div>
          <h2>Contexto del negocio</h2>
          <p>Cuanto más completo, más precisa la IA.</p>
        </div>
        <div class="dash-ring" id="context-ring" style="--p:0" role="img" aria-label="Contexto completo al 0%"><span id="context-percent">0%</span></div>
      </div>
      <ul class="dash-checklist" id="context-checklist">
        <li data-key="empresa"><a href="#/perfil"><i></i><span><strong>Perfil empresarial</strong><small>Datos y canales del negocio</small></span><b>—</b></a></li>
        <li data-key="catalogo"><a href="#/catalogo"><i></i><span><strong>Catálogo</strong><small>Productos y servicios</small></span><b>—</b></a></li>
        <li data-key="publicos"><a href="#/publicos"><i></i><span><strong>Público objetivo</strong><small>Segmentos de clientes</small></span><b>—</b></a></li>
        <li data-key="marca"><a href="#/marca"><i></i><span><strong>Identidad de marca</strong><small>Tono, valores y estilo</small></span><b>—</b></a></li>
        <li data-key="campanias"><a href="#/campanias"><i></i><span><strong>Campañas</strong><small>Objetivos comerciales</small></span><b>—</b></a></li>
      </ul>
    </section>
  </div>
</div>
