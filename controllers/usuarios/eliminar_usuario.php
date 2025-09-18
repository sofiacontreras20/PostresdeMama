<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica si se recibió el ID del usuario a eliminar
if (!isset($_GET['id'])) {
  echo "❌ ID no recibido."; // Muestra mensaje de error si no se pasa el ID
  exit; // Detiene la ejecución del script
}

// Se almacena el ID recibido en una variable
$id = $_GET['id'];

try {
  // Prepara la sentencia SQL para eliminar el usuario con el ID proporcionado
  $stmt = $conexion->prepare("DELETE FROM usuario WHERE id_usuario = ?");

  // Ejecuta la consulta pasando el ID como parámetro
  $stmt->execute([$id]);

  // Si la eliminación fue exitosa, muestra mensaje de éxito
  echo "✅ Usuario eliminado correctamente.";
} catch (PDOException $e) {
  // Si ocurre un error durante la ejecución, se captura y se muestra un mensaje de error con detalles
  echo "❌ Error al eliminar usuario: " . $e->getMessage();
}
