<div class="auth-page" id="main-content">
  <main class="auth-left" style="width: 100%; max-width: 450px; margin: auto;">
    <section class="auth-center-box">
      <h1 style="font-size: 24px; color: var(--primary);">VAMOS A CONFIGURAR TU PERFIL</h1>
      <p class="auth-subtitle">Ingresa tu nombre y una nueva contraseña segura.</p>
      
      <form id="setup-form" class="auth-form" novalidate>
        <!-- Solo se pide Nombre y Contraseña, el correo ya está amarrado a la sesión en el backend -->
        <div class="auth-pill-field">
          <input id="setup-name" type="text" name="nombre" placeholder="Tu Nombre o Usuario" required>
        </div>
        
        <div class="auth-pill-field">
          <input id="setup-password" type="password" name="password" placeholder="Nueva Contraseña" required minlength="6">
        </div>

        <button id="btn-submit-setup" class="auth-submit" type="submit">
          <span class="auth-submit-label">Guardar y Entrar</span>
        </button>
      </form>
    </section>
  </main>
</div>