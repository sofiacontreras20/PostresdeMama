<?php
// Inicia la sesión, permitiendo el uso de variables de sesión en el script.
session_start();

// Incluye el archivo que contiene la conexión a la base de datos.
require_once __DIR__ . '/../../models/conexion.php';

try {
  // Verifica si los datos necesarios fueron enviados por POST.
  if (!isset($_POST['id_metodo_pago'], $_POST['id_usuario'], $_POST['descrip_pedido'], $_POST['precio_pedido'])) {
    // Si faltan datos, lanza una excepción con el mensaje "Datos incompletos".
    throw new Exception("Datos incompletos");
  }

  // Asigna las variables recibidas del formulario POST a variables locales.
  $metodo = $_POST['id_metodo_pago'];  // ID del método de pago.
  $usuario = $_POST['id_usuario'];  // ID del usuario que realiza el pedido.
  $descripcion = trim($_POST['descrip_pedido']);  // Descripción del pedido (eliminando posibles espacios en blanco al inicio y final).
  $precio = floatval($_POST['precio_pedido']);  // Precio del pedido, asegurándose que sea un número flotante.

  // Prepara la consulta SQL para insertar un nuevo pedido en la base de datos.
  $sql = "INSERT INTO pedido (id_metodo_pago, id_usuario, descrip_pedido, precio_pedido)
          VALUES (:metodo, :usuario, :descripcion, :precio)";

  // Prepara la consulta SQL utilizando la conexión establecida.
  $stmt = $conexion->prepare($sql);

  // Asocia los valores de las variables con los parámetros de la consulta SQL.
  $stmt->bindParam(':metodo', $metodo);
  $stmt->bindParam(':usuario', $usuario);
  $stmt->bindParam(':descripcion', $descripcion);
  $stmt->bindParam(':precio', $precio);

  // Ejecuta la consulta SQL para insertar el nuevo pedido en la base de datos.
  $stmt->execute();

  // Si todo fue exitoso, se devuelve "OK" como respuesta.
  echo "OK";
} catch (Exception $e) {
  // Si ocurre algún error (por ejemplo, si faltan datos o hay un error en la base de datos),
  // se captura la excepción y se muestra el mensaje de error correspondiente.
  echo "Error: " . $e->getMessage();
}
?>

