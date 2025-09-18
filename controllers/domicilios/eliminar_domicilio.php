<?php
// Incluye la conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica si el parámetro 'id' está presente en la URL (GET)
if (!isset($_GET['id'])) {
    echo "❌ ID no especificado.";  // Si no está, muestra un mensaje de error
    exit();  // Detiene la ejecución del script
}

// Convierte el 'id' recibido a un número entero
$id = intval($_GET['id']);

try {
    // Prepara la consulta SQL para eliminar el domicilio con el ID proporcionado
    $stmt = $conexion->prepare("DELETE FROM domicilio WHERE id_domicilio = ?");
    // Ejecuta la consulta con el ID proporcionado como parámetro
    $stmt->execute([$id]);
    echo "OK";  // Si la eliminación fue exitosa, muestra un mensaje de éxito
} catch (PDOException $e) {
    // Si ocurre un error en la consulta, muestra el mensaje de error
    echo "❌ Error al eliminar domicilio: " . $e->getMessage();
}


