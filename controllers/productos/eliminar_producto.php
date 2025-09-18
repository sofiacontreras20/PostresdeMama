<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica si se ha recibido un ID por la URL
if (!isset($_GET['id'])) {
  echo "❌ ID no recibido."; // Muestra mensaje si no hay ID
  exit; // Detiene la ejecución del script
}

// Se guarda el ID recibido en una variable
$id = $_GET['id'];

try {
  // Prepara la sentencia SQL para eliminar el producto según su ID
  $stmt = $conexion->prepare("DELETE FROM producto WHERE id_producto = ?");
  
  // Ejecuta la sentencia con el ID recibido
  $stmt->execute([$id]);

  // Si todo va bien, muestra mensaje de éxito
  echo "✅ Producto eliminado correctamente.";
} catch (PDOException $e) {
  // Si ocurre un error durante la ejecución, lo captura y muestra el mensaje
  echo "❌ Error al eliminar producto: " . $e->getMessage();
}
