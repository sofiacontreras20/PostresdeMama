<?php
// Se incluye el archivo de conexión a la base de datos para poder interactuar con ella.
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";
// Verifica que el método de solicitud sea POST, lo que indica que se están enviando datos.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    // Prepara la consulta SQL para actualizar un producto en la tabla `producto`.
    // La consulta reemplaza los valores de los campos `nom_producto`, `descrip_producto`, `precio_producto` y `id_categoria_produc`
    // de la base de datos con los valores enviados en el formulario.
    $sql = "UPDATE producto SET 
              nom_producto = ?, 
              descrip_producto = ?, 
              precio_producto = ?, 
              id_categoria_produc = ?
            WHERE id_producto = ?";  // La condición WHERE se usa para seleccionar el producto a actualizar según su ID.

    // Prepara la sentencia SQL.
    $stmt = $conexion->prepare($sql);
    
    // Ejecuta la sentencia, pasando los valores de los campos enviados en el formulario a la consulta.
    $stmt->execute([
      $_POST['nom_producto'],           // Nombre del producto.
      $_POST['descrip_producto'],       // Descripción del producto.
      $_POST['precio_producto'],        // Precio del producto.
      $_POST['id_categoria_produc'],    // ID de la categoría del producto.
      $_POST['id_producto']             // ID del producto que se va a actualizar.
    ]);

    // Si la actualización se ejecuta correctamente, se muestra un mensaje de éxito.
    echo "✅ Producto actualizado correctamente.";
  } catch (PDOException $e) {
    // Si ocurre un error en la base de datos (por ejemplo, un problema con la consulta),
    // se captura la excepción y se muestra el mensaje de error.
    echo "❌ Error al actualizar producto: " . $e->getMessage();
  }
}

