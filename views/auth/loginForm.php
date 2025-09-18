<div class="login-container"> <!-- Contenedor principal para la vista de inicio de sesión -->
  <div class="contenedor-flex"> <!-- Contenedor secundario para el formulario de login -->
    <form id="formLogin" method="POST"> <!-- Formulario con método POST para enviar los datos -->
      <h2>Iniciar Sesión</h2> <!-- Título del formulario -->

      <!-- Campo de entrada para el correo electrónico del usuario -->
      <input type="text" name="correo" placeholder="Correo electronico" required> 
      <!-- El atributo `required` asegura que el campo no pueda estar vacío -->

      <!-- Campo de entrada para la contraseña del usuario -->
      <input type="password" name="contrasena" placeholder="Contraseña" required> 
      <!-- El atributo `type="password"` oculta el texto ingresado -->

      <!-- Div para mostrar los errores de inicio de sesión de manera dinámica -->
      <div id="mensajeError" class="mensaje rojo" style="display:none;"></div>
      <!-- Inicialmente está oculto con `style="display:none;"` -->

      <div class="botones"> <!-- Contenedor para los botones de acción -->
        <!-- Enlace para recuperar la contraseña en caso de que se haya olvidado -->
        <a href="#" class="nav-link" data-page="/postresdemama/views/auth/olvido.php">¿Olvidaste la contraseña?</a>

        <!-- Botón de envío para iniciar sesión -->
        <button type="submit" class="btn rosa">Iniciar Sesión</button> 
      </div>

      <!-- Enlace para redirigir a la página de registro -->
      <a href="#" class="nav-link btn" data-page="/postresdemama/views/auth/registerForm.php">Registrarse</a>
    </form>
  </div>

  <!-- Botón para regresar a la página de inicio -->
  <button class="btn volver nav-link" data-page="/postresdemama/views/inicio.php">Volver</button>
</div>

