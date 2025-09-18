<?php
// Inicio de sesión para usar variables de sesión
session_start();

// Inicializar el carrito si no existe en sesión, para evitar errores al usarlo
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Postres de Mamá</title>
  <!-- Enlace al archivo CSS para estilos generales -->
  <link rel="stylesheet" href="/postresdemama/assets/css/estilos.css">
</head>

<body>

  <!-- Contenedor para el header común del sitio -->
  <div id="header-contenedor">
    <?php include 'views/layout/header.php'; ?>
  </div>

  <!-- Contenido principal de la página -->
  <main class="body" id="main-content">
    <?php if (isset($_GET['producto'])): ?>
      <?php
      // Si hay un parámetro 'producto' en la URL, incluimos la vista detalleProducto
      // Pasamos un flag para mostrar el botón volver si viene con ?volver=1
      $mostrar_volver = isset($_GET['volver']) && $_GET['volver'] == 1;
      include 'views/productos/productoDetalle.php';
      ?>
    <?php elseif (isset($_SESSION['usuario'])): ?>
      <?php if ($_SESSION['usuario']['rol'] == 2): ?>
        <!-- Si el usuario está logueado y tiene rol 2, mostramos módulos administrativos -->
        <?php include 'views/admin/modulos.php'; ?>
      <?php else: ?>
        <!-- Si está logueado pero con otro rol, mostramos el dashboard normal -->
        <?php include 'views/productos/dashboard.php'; ?>
      <?php endif; ?>
    <?php else: ?>
      <!-- Si no hay usuario logueado, mostramos la página de inicio -->
      <?php include 'views/inicio.php'; ?>
    <?php endif; ?>
  </main>

  <!-- Modal para mostrar detalles del producto (inicialmente oculto) -->
  <div id="modal-producto" class="modal-producto-overlay" style="display:none;">
    <div class="modal-producto-card">
      <button type="button" class="cerrar-modal-producto">✖</button>

      <div class="modal-producto-content">
        <!-- Imagen del producto -->
        <div class="modal-producto-imagen">
          <img id="modal-imagen" alt="Producto" />
        </div>

        <!-- Información del producto -->
        <div class="modal-producto-info">
          <h3 id="modal-nombre"></h3>
          <p id="modal-precio" class="precio"></p>

          <!-- Selector de cantidad -->
          <div class="modal-size">
            <label for="modal-cantidad">Cantidad:</label>
            <input type="number" id="modal-cantidad" min="1" value="1">
          </div>

          <!-- Precio total calculado -->
          <p>Total: <span id="modal-total" class="precio-total"></span></p>

          <!-- Botón para agregar el producto al carrito -->
          <button id="btn-agregar-carrito" type="button" class="btn-carrito">Agregar al carrito</button>

          <!-- Descripción del producto -->
          <p id="modal-descripcion" class="descripcion"></p>

          <!-- Información extra fija -->
          <p class="extra-info">Conservación: Refrigerado</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para mostrar formularios dinámicos (inicialmente oculto) -->
  <div id="modal-formulario" class="modal-overlay" style="display: none;">
    <div class="modal-contenido">
      <button id="cerrar-modal" class="cerrar-modal">✖</button>
      <div id="contenido-modal"></div> <!-- Aquí se cargan los formularios dinámicamente -->
    </div>
  </div>





  <!-- Incluir el footer común -->
  <?php include 'views/layout/footer.php'; ?>

  <!-- Cargar jQuery desde CDN -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- Cargar SweetAlert2 para alertas bonitas -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Pasar variable JS para saber si usuario está logueado -->
  <script>
    const isLoggedIn = <?php echo isset($_SESSION['usuario']) ? 'true' : 'false'; ?>;
  </script>

<!-- Pasar carrito a JS -->
<script>
  var carrito = <?php echo json_encode($_SESSION['carrito'] ?? []); ?>;
  if(!Array.isArray(carrito)) carrito = [];
  console.log("Carrito desde PHP:", carrito);
</script>

<!-- Cargar script principal de la aplicación -->
<script src="assets/js/script.js"></script>


</body>
</html>


