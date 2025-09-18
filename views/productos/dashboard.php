<!-- Contenedor de botones para seleccionar las categorías -->
<div class="categorias">
  <!-- Botón que carga la categoría "Promociones" al hacer clic -->
  <button onclick="cargarCategoria('/postresdemama/views/productos/categorias/promociones.php', this)">Promociones</button>
  <!-- Botón que carga la categoría "Postres" al hacer clic -->
  <button onclick="cargarCategoria('/postresdemama/views/productos/categorias/postres.php', this)">Postres</button>
  <!-- Botón que carga la categoría "Tortas" al hacer clic -->
  <button onclick="cargarCategoria('/postresdemama/views/productos/categorias/tortas.php', this)">Tortas</button>
  <!-- Botón que carga la categoría "Galletería" al hacer clic -->
  <button onclick="cargarCategoria('/postresdemama/views/productos/categorias/galleteria.php', this)">Galletería</button>
  <!-- Botón que carga la categoría "Comidas de sal" al hacer clic -->
  <button onclick="cargarCategoria('/postresdemama/views/productos/categorias/comidasSal.php', this)">Comidas de sal</button>
</div>

<!-- Contenedor principal donde se mostrarán los productos cargados dinámicamente -->
<main class="productos" id="contenedor-productos">
  <!-- Aquí se insertará el contenido HTML con los productos cargados -->
</main>

<!-- Se incluye el archivo JavaScript externo que contiene la función cargarCategoria -->
<script src="/postresdemama/assets/js/script.js"></script>

