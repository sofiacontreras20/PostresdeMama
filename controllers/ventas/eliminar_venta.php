<?php
// Incluye el archivo para la conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica que se haya recibido el parámetro 'id' vía GET
if (!isset($_GET['id'])) {
  // Si no se recibe el id, muestra mensaje de error
  echo "❌ ID no recibido.";
  exit; // Termina la ejecución del script
}

// Guarda el id recibido en la variable $id
$id = $_GET['id'];

try {
  // Prepara la consulta para eliminar la venta con el id especificado
  $stmt = $conexion->prepare("DELETE FROM venta WHERE id_venta = ?");
  // Ejecuta la consulta con el id pasado como parámetro
  $stmt->execute([$id]);
  // Muestra mensaje de éxito si se elimina correctamente
  echo "✅ Venta eliminada correctamente.";
} catch (PDOException $e) {
  // Si ocurre un error en la consulta, muestra el mensaje de error
  echo "❌ Error al eliminar venta: " . $e->getMessage();
}
