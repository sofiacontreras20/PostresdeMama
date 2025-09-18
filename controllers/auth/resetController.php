<?php
require_once __DIR__ . '/../../models/conexion.php'; // Incluimos el archivo de conexión a la base de datos

// Verificamos que la solicitud sea POST (se envió desde el formulario)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recogemos el token de la URL y la nueva contraseña del formulario
    $token = $_POST['token'];
    $nuevaContrasena = password_hash($_POST['nueva_contrasena'], PASSWORD_BCRYPT); // Encriptamos la nueva contraseña

    // Primero verificamos si el token es válido
    $sql = "SELECT id_usuario FROM password_resets WHERE token = :token AND expira > NOW() LIMIT 1"; 
    // Preparamos la consulta que busca el token en la base de datos y que aún no haya expirado
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(":token", $token); // Asociamos el token con la consulta
    $stmt->execute(); // Ejecutamos la consulta

    // Si encontramos un usuario con ese token válido
    if ($stmt->rowCount() === 1) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC); // Traemos la información del usuario
        $idUsuario = $usuario['id_usuario']; // Guardamos el ID del usuario

        // Ahora vamos a actualizar la contraseña en la base de datos
        $sqlUpdate = "UPDATE usuario SET contrasena_usuario = :contrasena WHERE id_usuario = :id"; 
        // Preparamos la consulta para actualizar la contraseña
        $stmtUpdate = $conexion->prepare($sqlUpdate);
        $stmtUpdate->execute([ // Ejecutamos la consulta con los nuevos datos
            ":contrasena" => $nuevaContrasena, // La nueva contraseña encriptada
            ":id" => $idUsuario // El ID del usuario que está cambiando la contraseña
        ]);

        // Ya que la contraseña se actualizó, eliminamos el token de la base de datos
        $conexion->prepare("DELETE FROM password_resets WHERE token = :token")->execute([":token" => $token]);

        // Mostramos un mensaje de éxito y redirigimos al usuario a la página de inicio
        echo "<script>alert('Contraseña actualizada correctamente.');window.location='/postresdemama/views/inicio.php';</script>";
    } else {
        // Si no encontramos el token o ha expirado, mostramos un mensaje de error
        echo "<script>alert('Enlace inválido o expirado.');window.location='/postresdemama/views/inicio.php';</script>";
    }
}
?>
