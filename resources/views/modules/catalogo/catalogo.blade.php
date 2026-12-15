<div class="page-content ca-module" id="main-content">
  <header class="ca-heading"><span class="ca-kicker">CATÁLOGO COMERCIAL</span><h1>Productos y servicios</h1>
    <p>Registra las características y beneficios de lo que ofreces para que el generador utilice información específica y verificable.</p></header>
  <div class="ca-columns">
    <section class="ca-surface" data-admin-only><h2 data-form-title>Registrar producto o servicio</h2>
      <form data-resource-form class="ca-form"><input type="hidden" name="id">
        <label>Tipo<select name="tipo" required><option value="producto">Producto</option><option value="servicio">Servicio</option></select></label>
        <label>Nombre<input name="nombre" required maxlength="180" placeholder="Ej. Mantenimiento preventivo"></label>
        <label>Descripción<textarea name="descripcion" rows="3" placeholder="¿En qué consiste?"></textarea></label>
        <label>Características<textarea name="caracteristicas" rows="2" placeholder="Materiales, alcance, especificaciones..."></textarea></label>
        <label>Beneficios<textarea name="beneficios" rows="2" placeholder="¿Qué problema resuelve?"></textarea></label>
        <label>Precio de referencia (opcional)<input name="precio_referencia" placeholder="Ej. Desde S/ 80"></label>
        <div class="ca-actions"><button class="ca-btn ca-btn-primary" type="submit">Guardar en catálogo</button><button class="ca-btn ca-btn-ghost" type="button" data-cancel-edit>Limpiar</button></div>
      </form>
    </section>
    <section class="ca-surface"><div class="ca-list-title"><h2>Catálogo de tu empresa</h2><span class="ca-tag" data-count>0</span></div><div class="ca-list" data-resource-list>Cargando...</div></section>
  </div>
</div>
