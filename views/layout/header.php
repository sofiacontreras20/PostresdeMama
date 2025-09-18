<?php
// Inicia la sesión si no se ha iniciado ya
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Inicializa el carrito si no existe
if (!isset($_SESSION['carrito'])) {
  $_SESSION['carrito'] = [];  // Si el carrito no está iniciado, lo inicializa como un array vacío
}

// Calcula la cantidad de productos en el carrito
$carrito_count = 0;
if (!empty($_SESSION['carrito'])) {
  foreach ($_SESSION['carrito'] as $item) {
    $carrito_count += $item['cantidad'];  // Suma la cantidad de cada producto en el carrito
  }
}
?>

<header class="header-con-imagen">
<div class="barra-navegacion">
  <img class="logo" src="/postresdemama/assets/img/info/LogoPostres.jpg" alt="Postres de Mamá">  <!-- Logo de la tienda -->
  <nav>
    <?php
    // Si el usuario no ha iniciado sesión
    if (!isset($_SESSION['usuario'])) {
      echo '<a href="#" class="nav-link" data-page="/postresdemama/views/inicio.php">Inicio</a>';  // Muestra el enlace de "Inicio"
    } elseif (isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] == 2) {
      // Si el usuario tiene rol 2 (administrador)
      echo '<a href="#" class="nav-link" data-page="/postresdemama/views/admin/modulos.php">Inicio</a>';  // Muestra el enlace de "Inicio" para administrador
    } else {
      // Si el usuario ha iniciado sesión pero no es administrador
      echo '<a href="#" class="nav-link" data-page="/postresdemama/views/productos/dashboard.php">Inicio</a>';  // Muestra el enlace de "Inicio" para usuarios regulares
    }
    ?>

    <?php if (!isset($_SESSION['usuario']) || (isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] != 2)): ?>
      <!-- Si el usuario no está logueado o tiene rol distinto a 2, se muestra el menú de "Ocasión" -->
      <div class="dropdown">
        <a href="#" class="dropdown-toggle nav-link" id="btn-ocasion">Ocasión ▼</a>
        <div class="dropdown-menu" id="menu-ocasion">
          <!-- Se listan las distintas ocasiones para las cuales pueden comprar productos -->
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/navidad.php">Navidad</a>
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/diaMadre.php">Día de la Madre</a>
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/diaPadre.php">Día del Padre</a>
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/halloween.php">Halloween</a>
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/cumpleaños.php">Cumpleaños</a>
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/boda.php">Bodas</a>
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/babyShower.php">Baby Shower</a>
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/revelacion.php">Revelación</a>
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/grado.php">Grados</a>
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/primeraComunion.php">Primeras Comuniones</a>
          <a href="#" class="nav-link" data-page="/postresdemama/views/productos/ocasion/sanValentin.php">San Valentín</a>
        </div>
      </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['usuario'])): ?>
      <!-- Si el usuario está logueado, mostrar enlaces de "Mi cuenta" y "Cerrar sesión" -->
      <a href="#" class="nav-link" data-page="/postresdemama/views/usuario/miCuenta.php">Mi cuenta</a>
      <a href="/postresdemama/controllers/auth/logout.php" class="nav-link">Cerrar sesión</a>
    <?php else: ?>
      <!-- Si el usuario no está logueado, mostrar enlaces de "Iniciar sesión" y "Registrarse" -->
      <a href="#" class="nav-link" data-page="/postresdemama/views/auth/loginForm.php">Iniciar sesión</a>
      <a href="#" class="nav-link" data-page="/postresdemama/views/auth/registerForm.php">Registrarse</a>
    <?php endif; ?>

    <?php
    // Mostrar icono de carrito si el usuario no está logueado o si es cliente (rol 1)
    if (!isset($_SESSION['usuario']) || (isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] == 1)) :
    ?>
      <!-- Icono de carrito de compras -->
      <a href="/postresdemama/views/carrito/carrito.php" class="nav-link" id="btn-carrito">
        🛒
        <?php if ($carrito_count > 0): ?>
          <!-- Si hay productos en el carrito, mostrar la cantidad -->
          <span class="carrito-cantidad"><?php echo $carrito_count; ?></span>
        <?php endif; ?>
      </a>
    <?php endif; ?>

  </nav>
</div>

<!-- Carrusel de imágenes solo si el usuario no ha iniciado sesión o si el rol es distinto de 2 -->
<?php if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 2): ?>
  <div class="carrusel">
    <!-- Imágenes que rotan en el carrusel -->
    <img src="/postresdemama/assets/img/galletas/galletaspanderitos.jpg" alt="Postre 1" class="active">
    <img src="/postresdemama/assets/img/postres/tartaleta.jpg" alt="Postre 3">
    <img src="/postresdemama/assets/img/postres/chocoflan.jpg" alt="Postre 4">
  </div>
<?php endif; ?>

</header>


