<?php
// Inicia la sesión si aún no ha sido iniciada
session_start();
require_once __DIR__ . '/../../../models/conexion.php';


try {
  // Arreglos para la construcción dinámica de filtros y sus parámetros
  $where = [];
  $params = [];

  // Si se pasa un nombre, se agrega el filtro correspondiente
  if (!empty($_GET['nombre'])) {
    $where[] = "p.nom_producto LIKE ?";  // Filtra por el nombre del producto
    $params[] = "%" . $_GET['nombre'] . "%";  // Se utiliza LIKE para permitir búsquedas parciales
  }

  // Si se pasa una categoría, se agrega el filtro correspondiente
  if (!empty($_GET['categoria'])) {
    $where[] = "c.categoria_produc LIKE ?";  // Filtra por la categoría del producto
    $params[] = "%" . $_GET['categoria'] . "%";  // Se utiliza LIKE para permitir búsquedas parciales
  }

  // Si se pasa un precio mínimo, se agrega el filtro correspondiente
  if (!empty($_GET['precio_min'])) {
    $where[] = "p.precio_producto >= ?";  // Filtra productos con un precio mayor o igual al mínimo
    $params[] = $_GET['precio_min'];  // Se agrega el valor del precio mínimo
  }

  // Si se pasa un precio máximo, se agrega el filtro correspondiente
  if (!empty($_GET['precio_max'])) {
    $where[] = "p.precio_producto <= ?";  // Filtra productos con un precio menor o igual al máximo
    $params[] = $_GET['precio_max'];  // Se agrega el valor del precio máximo
  }

  // Consulta base para obtener los productos y sus categorías
  $sql = "SELECT p.id_producto, p.nom_producto, p.descrip_producto, p.precio_producto, c.categoria_produc
          FROM producto p
          JOIN categoria_producto c ON p.id_categoria_produc = c.id_categoria_produc";

  // Si hay filtros activos, se agregan a la consulta
  if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);  // La cláusula WHERE se construye dinámicamente
  }

  // Prepara y ejecuta la consulta SQL con los parámetros filtrados
  $stmt = $conexion->prepare($sql);
  $stmt->execute($params);
  // Obtiene todos los productos que cumplen con los filtros
  $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  // Si ocurre un error durante la consulta, muestra el mensaje de error y detiene el script
  echo "Error al consultar productos: " . $e->getMessage();
  exit();
}
?>

<div class="modulo">
  <!-- Título del módulo -->
  <h2 class="titulo-modulo">GESTIÓN DE PRODUCTOS</h2>
  <!-- Botón para agregar un nuevo producto -->
  <button class="btn-agregar" data-page="/postresdemama/views/admin/productos/agregar_producto.php">➕ Agregar Producto</button>

  <!-- 🔍 Barra de filtros -->
  <form id="formFiltrosProductos" class="filtros">
    <!-- Campo para filtrar por nombre del producto -->
    <input type="text" name="nombre" placeholder="🔎 Nombre" value="<?= $_GET['nombre'] ?? '' ?>">
    <!-- Campo para filtrar por categoría del producto -->
    <input type="text" name="categoria" placeholder="📂 Categoría" value="<?= $_GET['categoria'] ?? '' ?>">
    <!-- Campo para filtrar por precio mínimo del producto -->
    <input type="number" name="precio_min" placeholder="💰 Precio mínimo" value="<?= $_GET['precio_min'] ?? '' ?>">
    <!-- Campo para filtrar por precio máximo del producto -->
    <input type="number" name="precio_max" placeholder="💰 Precio máximo" value="<?= $_GET['precio_max'] ?? '' ?>">
    <!-- Botón para aplicar los filtros -->
    <button type="submit" class="btn">Aplicar</button>
    <!-- Botón para limpiar los filtros -->
    <button type="button" class="btn" id="btnLimpiarFiltrosProductos">Limpiar</button>
  </form>

  <!-- Tabla que muestra los productos filtrados -->
  <div class="tabla-modulos">
    <table>
      <thead>
        <tr>
          <!-- Encabezados de la tabla -->
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Precio</th>
          <th>Categoría</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <!-- Si se encontraron productos con los filtros, se muestran en la tabla -->
        <?php if (count($productos) > 0): ?>
          <?php foreach ($productos as $producto): ?>
          <tr>
            <!-- Muestra los datos de cada producto -->
            <td><?= $producto['id_producto'] ?></td>
            <td><?= htmlspecialchars($producto['nom_producto']) ?></td>
            <td><?= htmlspecialchars($producto['descrip_producto']) ?></td>
            <td>$<?= number_format($producto['precio_producto'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($producto['categoria_produc']) ?></td>
            <td>
              <!-- Botón para editar el producto -->
              <button class="btn-editar" data-page="views/admin/productos/editar_producto.php?id=<?= $producto['id_producto'] ?>">✏️</button>
              <!-- Botón para eliminar el producto (llama a la función JavaScript eliminarProducto) -->
              <button class="btn-eliminar" onclick="eliminarProducto(<?= $producto['id_producto'] ?>)">🗑️</button>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- Si no se encuentran productos, muestra un mensaje -->
          <tr>
            <td colspan="6">⚠️ No se encontraron productos con los filtros aplicados</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Botón para volver a la página anterior -->
<button class="btn volver nav-link" data-page="/postresdemama/views/admin/modulos.php">Volver</button>


