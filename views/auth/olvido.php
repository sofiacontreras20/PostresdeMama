<div class="login-container">
  <div class="contenedor-flex">

    <!-- Formulario para que el usuario pueda solicitar recuperar su contraseña -->
    <!-- Envía datos vía POST a olvidoController.php que maneja la lógica del reseteo -->
    <form method="POST" action="/postresdemama/controllers/usuario/olvidoController.php">
      <h2>¿Olvidaste tu contraseña?</h2>
      <p>Ingresa el correo electrónico asociado a tu cuenta para enviarte un vínculo para restablecer tu contraseña.</p>
      
      <!-- Aquí hay un formulario anidado, debería evitarse (corregir después) -->
      <form id="formOlvido" method="POST" action="/postresdemama/controllers/usuario/olvidoController.php">
        <input type="email" name="correo" placeholder="Tu correo" required>
        <button type="submit" class="btn rosa">Enviar enlace de recuperación</button>
      </form>
      
    </form>
  </div>
</div>

<!-- Botón para volver al formulario de login -->
<button class="btn volver nav-link" data-page="/postresdemama/views/auth/loginForm.php">Volver</button>


