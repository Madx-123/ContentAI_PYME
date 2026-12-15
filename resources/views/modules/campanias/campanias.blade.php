<div class="page-content ca-module" id="main-content">
  <header class="ca-heading"><span class="ca-kicker">PLANIFICACIÓN COMERCIAL</span><h1>Campañas</h1>
    <p>Organiza tus objetivos y periodos promocionales. Asocia los contenidos generados a una campaña y evalúa sus resultados.</p></header>
  <div class="ca-columns">
    <section class="ca-surface" data-admin-only><h2 data-form-title>Registrar campaña comercial</h2>
      <form data-resource-form class="ca-form"><input type="hidden" name="id">
        <label>Nombre de la campaña<input name="nombre" required maxlength="180" placeholder="Ej. Vuelta a clases"></label>
        <label>Objetivo<input name="objetivo" required maxlength="250" placeholder="Ej. Generar nuevos contactos"></label>
        <label>Descripción<textarea name="descripcion" rows="2" placeholder="Promoción, propuesta de valor... "></textarea></label>
        <label>Canal principal<select name="canal"><option value="">Sin canal específico</option><option>Facebook</option><option>Instagram</option><option>TikTok</option><option>WhatsApp</option><option>Email</option><option>Web</option></select></label>
        <div class="ca-two"><label>Fecha de inicio<input type="date" name="fecha_inicio"></label><label>Fecha de fin<input type="date" name="fecha_fin"></label></div>
        <label>Estado<select name="estado"><option value="borrador">Borrador</option><option value="activa">Activa</option><option value="finalizada">Finalizada</option></select></label>
        <div class="ca-actions"><button type="submit" class="ca-btn ca-btn-primary">Guardar campaña</button><button type="button" class="ca-btn ca-btn-ghost" data-cancel-edit>Limpiar</button></div>
      </form>
    </section>
    <section class="ca-surface"><div class="ca-list-title"><h2>Campañas registradas</h2><span class="ca-tag" data-count>0</span></div><div class="ca-list" data-resource-list>Cargando...</div></section>
  </div>
</div>
