<?php
// Se incluye la conexión a la base de datos
require_once __DIR__ . '/../../models/conexion.php';

// Verificar si se ha pasado un parámetro 'id' en la URL (el ID del pedido)
if (isset($_GET['id'])) {
  // Si se ha proporcionado un ID, lo obtenemos desde la URL
  $id = $_GET['id'];

  try {
    // Preparamos la consulta SQL para eliminar el pedido con el ID dado
    $sql = "DELETE FROM pedido WHERE id_pedido = ?";
    $stmt = $conexion->prepare($sql); // Preparamos la consulta
    $stmt->execute([$id]); // Ejecutamos la consulta, pasando el ID como parámetro

    // Si la eliminación fue exitosa, respondemos con "OK"
    echo "OK";
  } catch (PDOException $e) {
    // Si ocurre un error en la ejecución de la consulta, mostramos el mensaje de error
    echo "Error: " . $e->getMessage();
  }
} else {
  // Si no se ha proporcionado un ID en la URL, mostramos un mensaje de error
  echo "ID no proporcionado.";
}
?>

