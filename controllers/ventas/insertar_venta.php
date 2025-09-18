<?php
// Inicia la sesión para acceder a variables de sesión si es necesario
session_start();

// Incluye el archivo para la conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica que la petición sea de tipo POST (envío de formulario)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    // Define la consulta SQL para insertar una nueva venta en la base de datos
    $sql = "INSERT INTO venta (id_usuario, descrip_venta, total_venta, fecha_venta, estado_venta)
            VALUES (?, ?, ?, ?, ?)";
    // Prepara la consulta para prevenir inyección SQL
    $stmt = $conexion->prepare($sql);
    // Ejecuta la consulta pasando los datos recibidos por POST
    $stmt->execute([
      $_POST['id_usuario'],       // ID del usuario que realiza la venta
      $_POST['descrip_venta'],    // Descripción de la venta
      $_POST['total_venta'],      // Total monetario de la venta
      $_POST['fecha_venta'],      // Fecha en que se realizó la venta
      $_POST['estado_venta']      // Estado actual de la venta (ej. Pendiente, Completada)
    ]);
    // Mensaje que confirma que la venta se registró correctamente
    echo "✅ Venta registrada correctamente.";
  } catch (PDOException $e) {
    // Si ocurre un error al insertar los datos, se captura y muestra un mensaje de error
    echo "❌ Error al registrar venta: " . $e->getMessage();
  }
}
?>

