<?php
// Iniciamos la sesión para manejar datos de usuario si es necesario
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión</title>
  <!-- Enlace a la hoja de estilos principal -->
  <link rel="stylesheet" href="/postresdemama/assets/css/estilos.css">
</head>
<body>

  <!-- Incluye el encabezado común de la página -->
  <?php include '/postresdemama/views/layout/header.php'; ?>

  <!-- Contenedor principal del contenido de la página -->
  <main class="body" id="main-content">
    <!-- Incluye el formulario de login que está en otro archivo -->
    <?php include '/postresdemama/views/auth/loginForm.php'; ?>
  </main>

  <!-- Incluye el pie de página común -->
  <?php include '/postresdemama/views/layout/footer.php'; ?>

  <!-- Script principal del sitio -->
  <script src="/postresdemama/assets/js/script.js"></script>
</body>
</html>

