<?php
// Inicia la sesión (por si se necesita controlar accesos o guardar datos de usuario)
session_start();

// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica que la solicitud sea de tipo POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    // Prepara la consulta SQL para insertar un nuevo producto
    $sql = "INSERT INTO producto (nom_producto, descrip_producto, precio_producto, id_categoria_produc)
            VALUES (?, ?, ?, ?)";

    // Prepara la consulta usando PDO
    $stmt = $conexion->prepare($sql);

    // Ejecuta la consulta con los valores recibidos desde el formulario
    $stmt->execute([
      $_POST['nom_producto'],         // Nombre del producto
      $_POST['descrip_producto'],     // Descripción del producto
      $_POST['precio_producto'],      // Precio del producto
      $_POST['id_categoria_produc']   // Categoría del producto
    ]);

    // Si se ejecuta sin errores, muestra mensaje de éxito
    echo "✅ Producto agregado correctamente.";
  } catch (PDOException $e) {
    // Si ocurre un error durante la inserción, lo captura y muestra el mensaje
    echo "❌ Error al agregar producto: " . $e->getMessage();
  }
}

