<?php
require_once __DIR__ . '/../../models/conexion.php';
 // Incluye el archivo de conexión a la base de datos
session_start(); // Inicia la sesión o la recupera si ya está activa

// Verifica que el método de la solicitud sea POST (esto indica que el formulario fue enviado)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Limpiar entradas para evitar problemas de seguridad (como espacios extras)
    $correo = trim($_POST['correo'] ?? ''); // Obtener el correo enviado, o cadena vacía si no se recibe
    $contrasena = trim($_POST['contrasena'] ?? ''); // Obtener la contraseña enviada, o cadena vacía si no se recibe

    // Verificar que ambos campos no estén vacíos
    if (empty($correo) || empty($contrasena)) {
        // Si falta algún campo, enviar una respuesta JSON indicando que la validación falló
        echo json_encode([
            "success" => false,
            
            "mensaje" => "Debes llenar todos los campos."
        ]);
        exit; // Detener la ejecución del script
    }

    try {
        // Preparar la consulta SQL para obtener el usuario con el correo proporcionado
        $sql = "SELECT * FROM usuario WHERE correo_usuario = :correo LIMIT 1"; 
        $stmt = $conexion->prepare($sql); // Preparar la sentencia SQL
        $stmt->bindParam(':correo', $correo, PDO::PARAM_STR); // Vincular el valor del correo a la consulta
        $stmt->execute(); // Ejecutar la consulta

        // Verificar si se encontró un usuario con ese correo
        if ($stmt->rowCount() === 1) {
            // Si existe un usuario con ese correo, obtener sus datos
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC); // Obtener el usuario como un array asociativo

            // 🔐 Verificar que la contraseña ingresada coincide con la almacenada (encriptada)
            if (password_verify($contrasena, $usuario['contraseña_usuario'])) {
                
                // ✅ Si la contraseña es correcta, guardar los datos del usuario en la sesión
                $_SESSION['id_usuario'] = $usuario['id_usuario']; // Almacenar el ID del usuario en la sesión
                $_SESSION['usuario'] = [
                    'id'     => $usuario['id_usuario'],     // ID del usuario
                    'nombre' => $usuario['nom_usuario'],    // Nombre del usuario
                    'correo' => $usuario['correo_usuario'], // Correo del usuario
                    'rol'    => $usuario['id_rol']          // Rol del usuario (administrador, cliente, etc.)
                ];

                // ✅ Redirigir según el rol del usuario (2 es el ID de rol de administrador)
                $redirect = ($usuario['id_rol'] == 2) 
                    ? '/postresdemama/views/admin/modulos.php'    // Si es admin, redirigir a la página de módulos
                    : '/postresdemama/views/productos/dashboard.php';  // Si es otro rol, redirigir al dashboard

                // Enviar una respuesta JSON indicando que el login fue exitoso y la redirección
                echo json_encode([
                    "success"  => true,   // El login fue exitoso
                    "redirect" => $redirect // URL de redirección según el rol
                ]);
                exit; // Detener la ejecución después de enviar la respuesta
            } else {
                // Si la contraseña no es correcta, enviar mensaje de error
                echo json_encode([
                    "success" => false, // El login falló
                    "mensaje" => "Contraseña incorrecta." // Mensaje de error
                ]);
                exit; // Detener la ejecución
            }
        } else {
            // Si no se encuentra un usuario con ese correo, enviar mensaje de error
            echo json_encode([
                "success" => false, // El login falló
                "mensaje" => "El correo no está registrado." // Mensaje de error
            ]);
            exit; // Detener la ejecución
        }
    } catch (PDOException $e) {
        // Si ocurre un error con la base de datos (por ejemplo, conexión fallida), capturarlo y enviarlo
        echo json_encode([
            "success" => false, // El login falló
            "mensaje" => "Error en el login: " . $e->getMessage() // Mensaje de error con detalles
        ]);
        exit; // Detener la ejecución
    }
}
?>





