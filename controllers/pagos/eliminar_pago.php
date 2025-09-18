<?php
// Incluye la conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica si el parámetro 'id' está presente en la URL (GET)
if (!isset($_GET['id'])) {
    echo "❌ ID no especificado.";
    exit();
}

// Convierte el 'id' recibido a un número entero
$id = intval($_GET['id']);

try {
    // Prepara la consulta SQL para eliminar el pago con el ID proporcionado
    $stmt = $conexion->prepare("DELETE FROM pago WHERE id_pago = ?");
    $stmt->execute([$id]);

    echo "OK"; // Eliminación exitosa
} catch (PDOException $e) {
    echo "❌ Error al eliminar pago: " . $e->getMessage();
}
