<?php
// Incluye la conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

try {
  // Recupera los datos enviados por POST desde el formulario
  $id_usuario = $_POST['id_usuario']; // ID del usuario que realiza el pago
  $id_metodo_pago = $_POST['id_metodo_pago']; // ID del método de pago seleccionado
  $fecha_pago = $_POST['fecha_pago']; // Fecha en la que se realiza el pago
  $total_pago = $_POST['total_pago']; // Monto total del pago
  $observaciones = trim($_POST['observaciones']); // Observaciones relacionadas con el pago (se eliminan espacios extra)

  // Prepara la consulta SQL para insertar un nuevo pago en la tabla 'pago'
  $stmt = $conexion->prepare("INSERT INTO pago (id_usuario, id_metodo_pago, fecha_pago, total_pago, observaciones) 
                              VALUES (?, ?, ?, ?, ?)");

  // Ejecuta la consulta con los valores proporcionados en el formulario
  $stmt->execute([$id_usuario, $id_metodo_pago, $fecha_pago, $total_pago, $observaciones]);

  // Si la inserción es exitosa, se devuelve un mensaje de éxito
  echo "OK";
} catch (PDOException $e) {
  // Si ocurre un error en la ejecución de la consulta, se captura y se muestra el mensaje de error
  echo "❌ Error al insertar: " . $e->getMessage();
}
?>

