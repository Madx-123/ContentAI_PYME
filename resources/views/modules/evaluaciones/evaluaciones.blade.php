<div class="page-content ca-module" id="main-content">
  <header class="ca-heading"><span class="ca-kicker">RESULTADOS COMERCIALES</span><h1>Evaluación de contenidos</h1>
  <p>Registra métricas observadas después de publicar tus materiales. Esta versión no accede automáticamente a las redes sociales.</p></header>
  <div class="ca-metrics">
    <div><small>Impresiones registradas</small><strong id="ev-impresiones">0</strong></div>
    <div><small>Interacciones</small><strong id="ev-interacciones">0</strong></div>
    <div><small>Clics</small><strong id="ev-clics">0</strong></div>
    <div><small>Conversiones</small><strong id="ev-conversiones">0</strong></div>
  </div>
  <section class="ca-surface ca-evaluation-comparison">
    <h2>Comparación por campaña</h2>
    <p class="ca-eval-explanation">Cifras introducidas manualmente. La tasa de clics es clics / impresiones y no representa métricas verificadas automáticamente por plataformas externas.</p>
    <div id="evaluation-campaigns">Todavía no hay mediciones comparables.</div>
  </section>
  <div class="ca-columns">
    <section class="ca-surface"><h2>Registrar medición</h2>
      <form id="evaluation-form" class="ca-form">
        <label>Contenido evaluado<select name="postId" required id="evaluation-post"><option value="">Selecciona un contenido</option></select></label>
        <div class="ca-two"><label>Impresiones<input type="number" name="impresiones" min="0" max="1000000000" value="0" required></label>
        <label>Interacciones<input type="number" name="interacciones" min="0" max="1000000000" value="0" required></label></div>
        <div class="ca-two"><label>Clics<input type="number" name="clics" min="0" max="1000000000" value="0" required></label>
        <label>Conversiones<input type="number" name="conversiones" min="0" max="1000000000" value="0" required></label></div>
        <label>Observaciones<textarea name="observaciones" rows="3" placeholder="Fuente de datos, fechas, aprendizajes..."></textarea></label>
        <button type="submit" class="ca-btn ca-btn-primary">Guardar medición</button>
      </form>
    </section>
    <section class="ca-surface"><h2>Historial de evaluaciones</h2><div id="evaluation-list" class="ca-list">Cargando...</div></section>
  </div>
</div>
