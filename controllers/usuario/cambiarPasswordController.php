<?php
session_start(); // Inicia o recupera la sesión, asegurando que podamos acceder a la información del usuario

require_once __DIR__ . "/../../config.php";
// Incluye el archivo de conexión a la base de datos

// Verificar si el usuario ha iniciado sesión, si no, mostrar un mensaje y detener la ejecución
if (!isset($_SESSION['usuario']['id'])) {
    echo "⚠️ No has iniciado sesión."; // Mensaje de advertencia si el usuario no está logueado
    exit(); // Detener la ejecución del script
}

// Recuperar el ID del usuario que está logueado desde la sesión
$id_usuario = $_SESSION['usuario']['id'];

// Obtener las contraseñas enviadas a través del formulario
$contrasena_actual = $_POST['contrasena_actual'];  // Contraseña actual del usuario
$nueva = $_POST['nueva_contrasena'];               // Nueva contraseña proporcionada por el usuario
$confirmar = $_POST['confirmar_contrasena'];       // Confirmación de la nueva contraseña

// Verificar que las contraseñas nuevas coincidan
if ($nueva !== $confirmar) {
    echo "❌ Las contraseñas nuevas no coinciden."; // Mensaje de error si las contraseñas no coinciden
    exit(); // Detener la ejecución si las contraseñas no coinciden
}

// Verificar que la contraseña actual sea correcta comparándola con la base de datos
$sql = "SELECT contraseña_usuario FROM usuario WHERE id_usuario = :id"; // Consulta para obtener la contraseña del usuario desde la base de datos
$stmt = $conexion->prepare($sql); // Preparar la consulta
$stmt->bindParam(':id', $id_usuario); // Vincular el ID del usuario en la consulta
$stmt->execute(); // Ejecutar la consulta
$usuario = $stmt->fetch(PDO::FETCH_ASSOC); // Obtener los datos del usuario (en este caso, su contraseña)

if (!$usuario || !password_verify($contrasena_actual, $usuario['contraseña_usuario'])) {
    echo "❌ La contraseña actual no es correcta."; // Mensaje de error si la contraseña actual no es correcta
    exit(); // Detener la ejecución si la contraseña actual no coincide
}

// Encriptar la nueva contraseña para almacenarla de forma segura en la base de datos
$hash = password_hash($nueva, PASSWORD_DEFAULT); // Encriptar la nueva contraseña utilizando el algoritmo de encriptación por defecto de PHP

try {
    // Actualizar la contraseña en la base de datos con la nueva contraseña encriptada
    $update = $conexion->prepare("UPDATE usuario SET contraseña_usuario = :pass WHERE id_usuario = :id"); // Preparar la consulta de actualización
    $update->execute([ // Ejecutar la consulta con los parámetros adecuados
        ":pass" => $hash,   // Nueva contraseña encriptada
        ":id" => $id_usuario // ID del usuario cuyo password debe ser actualizado
    ]);

    echo "✅ Contraseña actualizada correctamente."; // Mensaje de éxito si la contraseña se actualiza correctamente
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage(); // Mensaje de error en caso de que ocurra algún problema con la actualización en la base de datos
}
?>


