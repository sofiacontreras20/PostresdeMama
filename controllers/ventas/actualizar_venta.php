<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica si la solicitud se hizo por el método POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    // Prepara la consulta SQL para actualizar los datos de la venta
    $stmt = $conexion->prepare("UPDATE venta SET 
      id_usuario = ?,          -- ID del usuario relacionado con la venta
      descrip_venta = ?,       -- Descripción de la venta
      total_venta = ?,         -- Total de la venta
      fecha_venta = ?,         -- Fecha de la venta
      estado_venta = ?         -- Estado (ej. completada, pendiente, cancelada)
      WHERE id_venta = ?");    // ID de la venta que se va a actualizar

    // Ejecuta la consulta con los datos recibidos desde el formulario
    $stmt->execute([
      $_POST['id_usuario'],      // Nuevo ID de usuario
      $_POST['descrip_venta'],   // Nueva descripción
      $_POST['total_venta'],     // Nuevo total
      $_POST['fecha_venta'],     // Nueva fecha
      $_POST['estado_venta'],    // Nuevo estado
      $_POST['id_venta']         // ID de la venta a actualizar
    ]);

    // Si se ejecuta correctamente, muestra mensaje de éxito
    echo "✅ Venta actualizada correctamente.";
  } catch (PDOException $e) {
    // Si ocurre un error en la ejecución de la consulta, lo captura y muestra
    echo "❌ Error al actualizar venta: " . $e->getMessage();
  }
}
