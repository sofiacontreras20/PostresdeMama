<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . "/../../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica si se ha pasado el ID del producto por la URL
if (!isset($_GET['id'])) {
  echo "ID de producto no especificado.";
  exit; // Si no hay ID, se termina la ejecución del script
}

// Se guarda el ID del producto en una variable
$id_producto = $_GET['id'];

// Prepara y ejecuta una consulta para obtener los datos del producto según su ID
$stmt = $conexion->prepare("SELECT * FROM producto WHERE id_producto = ?");
$stmt->execute([$id_producto]);

// Se guarda el resultado de la consulta como un array asociativo
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no se encontró el producto, se muestra un mensaje y se detiene el script
if (!$producto) {
  echo "Producto no encontrado.";
  exit;
}

// Se obtienen todas las categorías disponibles de la base de datos
$categorias = $conexion->query("SELECT id_categoria_produc, categoria_produc FROM categoria_producto")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Formulario para editar los datos del producto -->
<form id="formEditarProducto">
  <h3>✏️ Editar Producto</h3>

  <!-- Campo oculto con el ID del producto -->
  <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">

  <!-- Campo para editar el nombre del producto -->
  <label>Nombre del producto:</label>
  <input type="text" name="nom_producto" value="<?= htmlspecialchars($producto['nom_producto']) ?>" required>

  <!-- Campo para editar la descripción del producto -->
  <label>Descripción:</label>
  <textarea name="descrip_producto" required><?= htmlspecialchars($producto['descrip_producto']) ?></textarea>

  <!-- Campo para editar el precio del producto -->
  <label>Precio:</label>
  <input type="number" name="precio_producto" value="<?= $producto['precio_producto'] ?>" step="0.01" required>

  <!-- Selector desplegable para elegir la categoría del producto -->
  <label>Categoría:</label>
  <select name="id_categoria_produc" required>
    <option value="">Seleccione...</option>

    <!-- Itera sobre las categorías y marca como seleccionada la del producto actual -->
    <?php foreach ($categorias as $cat): ?>
      <option value="<?= $cat['id_categoria_produc'] ?>" <?= $cat['id_categoria_produc'] == $producto['id_categoria_produc'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($cat['categoria_produc']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <!-- Botones para guardar cambios o cancelar -->
  <div style="margin-top: 15px;">
    <button type="submit">💾 Guardar cambios</button>
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>
