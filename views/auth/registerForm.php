<div class="login-container">
  <form id="formRegistro" method="POST">
    <?php
    // Inicia sesión si aún no ha sido iniciada
    if (session_status() === PHP_SESSION_NONE) session_start();

    // Muestra mensaje de error (si existe) y lo borra de la sesión
    if (!empty($_SESSION['registro_error'])) {
        echo '<div class="mensaje rojo">' . $_SESSION['registro_error'] . '</div>'; // Muestra el error
        unset($_SESSION['registro_error']); // Borra el mensaje de error de la sesión
    }

    // Muestra mensaje de éxito (si existe) y lo borra de la sesión
    if (!empty($_SESSION['registro_exito'])) {
        echo '<div class="mensaje verde">' . $_SESSION['registro_exito'] . '</div>'; // Muestra el mensaje de éxito
        unset($_SESSION['registro_exito']); // Borra el mensaje de éxito de la sesión
    }
    ?>

    <h2>REGISTRAR</h2>

    <!-- Campo para el nombre completo -->
    <div class="campo">
      <h5>Nombre Completo</h5>
      <input type="text" name="nombre" placeholder="Nombre" required> <!-- Campo para el nombre -->
    </div>

    <!-- Campo para la contraseña -->
    <div class="campo">
      <h5>Contraseña</h5>
      <input type="password" name="contrasena" placeholder="Contraseña" required> <!-- Campo para la contraseña -->
    </div>

    <!-- Campo para confirmar la contraseña -->
    <div class="campo">
      <h5>Confirmar Contraseña</h5>
      <input type="password" name="confirmar_contrasena" placeholder="Confirmar Contraseña" required> <!-- Campo para confirmar la contraseña -->
    </div>

    <!-- Campo para la ciudad -->
    <div class="campo">
      <h5>Ciudad</h5>
      <input type="text" name="ciudad" placeholder="Ciudad" required> <!-- Campo para la ciudad -->
    </div>

    <!-- Campo para el correo electrónico -->
    <div class="campo">
      <h5>Correo Electrónico</h5>
      <input type="email" name="correo" placeholder="Correo" required> <!-- Campo para el correo -->
    </div>

    <!-- Campo para el teléfono -->
    <div class="campo">
      <h5>Teléfono</h5>
      <input type="number" name="telefono" placeholder="Teléfono" required> <!-- Campo para el teléfono -->
    </div>

    <!-- Campo para la fecha de nacimiento -->
    <div class="campo">
      <h5>Fecha de Nacimiento</h5>
      <input type="date" name="nacimiento" placeholder="Fecha de Nacimiento" required> <!-- Campo para la fecha de nacimiento -->
    </div>

    <!-- Botón para registrar -->
    <button type="submit" class="btn rosa">Registrar</button>

    <!-- Enlace para volver al login -->
    <a href="#" class="nav-link btn" data-page="/postresdemama/views/auth/loginForm.php">Volver al login</a>

    <!-- Mostrar mensaje de error si existe -->
    <?php if (!empty($mensaje)): ?>
      <div class="mensaje rojo"><?php echo $mensaje; ?></div> <!-- Muestra el mensaje de error -->
    <?php endif; ?>
  </form>
  
</div>

<!-- Botón para volver a la página de inicio -->
<button class="btn volver nav-link" data-page="/postresdemama/views/inicio.php">Volver</button>


