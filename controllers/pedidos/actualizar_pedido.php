<?php
// Se incluye la conexión a la base de datos desde un archivo externo
require_once __DIR__ . '/../../models/conexion.php';

// Obtención de los datos enviados a través de un formulario POST
$id = $_POST['id_pedido'];  // ID del pedido a actualizar
$metodo = $_POST['id_metodo_pago'];  // ID del método de pago para el pedido
$usuario = $_POST['id_usuario'];  // ID del usuario asociado con el pedido
$descripcion = trim($_POST['descrip_pedido']);  // Descripción del pedido (espacios extra eliminados)
$precio = $_POST['precio_pedido'];  // Precio total del pedido

try {
  // Sentencia SQL para actualizar los datos del pedido en la base de datos
  $sql = "UPDATE pedido 
          SET id_metodo_pago = ?, id_usuario = ?, descrip_pedido = ?, precio_pedido = ?
          WHERE id_pedido = ?";  // Se especifica el id del pedido para asegurar que se actualicen solo los datos correspondientes

  // Preparar la consulta SQL para ejecutarla de forma segura (evita inyecciones SQL)
  $stmt = $conexion->prepare($sql);
  
  // Ejecutar la consulta con los parámetros recibidos
  $stmt->execute([$metodo, $usuario, $descripcion, $precio, $id]);
  
  // Si la actualización es exitosa, se devuelve "OK"
  echo "OK";
} catch (PDOException $e) {
  // En caso de error, se muestra el mensaje de error de la excepción
  echo "Error: " . $e->getMessage();
}
?>

