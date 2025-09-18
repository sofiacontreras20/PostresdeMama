<?php
// Iniciar sesión para manejar variables de sesión si es necesario
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrarse</title>
  <!-- Enlace al archivo de estilos CSS para dar formato a la página -->
  <link rel="stylesheet" href="/postresdemama/assets/css/estilos.css">
</head>
<body>

  <!-- Incluir el encabezado común de la página -->
  <?php include '/postresdemama/views/layout/header.php'; ?>

  <!-- Contenido principal donde se carga el formulario de registro -->
  <main class="body" id="main-content">
    <?php include '/postresdemama/views/auth/registerForm.php'; ?>
  </main>

  <!-- Incluir el pie de página común -->
  <?php include '/postresdemama/views/layout/footer.php'; ?>

  <!-- Cargar archivo JavaScript para funcionalidades generales -->
  <script src="/postresdemama/assets/js/script.js"></script>
  
</body>
</html>

