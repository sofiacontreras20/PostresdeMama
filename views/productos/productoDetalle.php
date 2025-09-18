<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . '/../../models/conexion.php';

// Verifica si se ha recibido un parámetro 'id' en la URL
if (!isset($_GET['id'])) {
    echo "<p>Producto no especificado.</p>";
    exit; // Si no se ha especificado un ID de producto, muestra un mensaje de error y termina la ejecución
}

// Obtiene el valor del ID del producto de la URL (y lo convierte a entero)
$id = (int) $_GET['id'];

// Realiza una consulta a la base de datos para obtener el producto con el ID especificado
$stmt = $conexion->prepare("SELECT * FROM producto WHERE id_producto = :id");
$stmt->execute([':id' => $id]);

// Recupera los datos del producto en un array asociativo
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no se encuentra un producto con ese ID, muestra un mensaje de error
if (!$producto) {
    echo "<p>Producto no encontrado.</p>";
    exit; // Si no se encuentra el producto, termina la ejecución
}
?>


