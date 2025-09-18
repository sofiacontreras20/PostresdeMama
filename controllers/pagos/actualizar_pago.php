<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica si el método de la solicitud es POST (se espera una solicitud de tipo POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Obtiene los valores enviados por el formulario (desde $_POST)
  $id_pago = $_POST['id_pago'];  // ID del pago que se va a actualizar
  $id_usuario = $_POST['id_usuario'];  // ID del usuario asociado al pago
  $id_metodo_pago = $_POST['id_metodo_pago'];  // ID del método de pago utilizado
  $fecha_pago = $_POST['fecha_pago'];  // Fecha en que se realizó el pago
  $total_pago = $_POST['total_pago'];  // Monto total del pago
  $observaciones = $_POST['observaciones'];  // Observaciones sobre el pago

  try {
    // Prepara la consulta SQL para actualizar un pago existente en la base de datos
    $sql = "UPDATE pago 
            SET id_usuario = ?, id_metodo_pago = ?, fecha_pago = ?, total_pago = ?, observaciones = ?
            WHERE id_pago = ?";

    // Prepara la consulta con los parámetros recibidos
    $stmt = $conexion->prepare($sql);

    // Ejecuta la consulta con los valores obtenidos del formulario
    $stmt->execute([$id_usuario, $id_metodo_pago, $fecha_pago, $total_pago, $observaciones, $id_pago]);

    // Si la actualización es exitosa, se muestra "OK"
    echo "OK";
  } catch (PDOException $e) {
    // Si ocurre un error en la consulta, muestra un mensaje de error
    echo "Error al actualizar: " . $e->getMessage();
  }
}
?>

