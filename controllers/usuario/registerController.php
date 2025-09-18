<?php
session_start(); // Inicia o reanuda la sesión actual, permitiendo acceder a variables de sesión si es necesario
require_once __DIR__ . '/../../models/conexion.php'; // Incluye el archivo de conexión a la base de datos

// Verifica que la solicitud sea del tipo POST (cuando se envía el formulario)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Limpia y recoge los datos enviados en el formulario
    $nombre = trim($_POST['nombre']); // Elimina espacios en blanco al inicio y al final del nombre de usuario
    $contrasena = $_POST['contrasena']; // Recibe la contraseña del formulario
    $confirmar_contrasena = $_POST['confirmar_contrasena']; // Recibe la confirmación de la contraseña
    $ciudad = trim($_POST['ciudad']); // Elimina espacios en blanco al inicio y al final de la ciudad
    $correo = trim($_POST['correo']); // Elimina espacios en blanco al inicio y al final del correo
    $telefono = trim($_POST['telefono']); // Elimina espacios en blanco al inicio y al final del teléfono
    $nacimiento = $_POST['nacimiento']; // Recibe la fecha de nacimiento
    $id_rol = 1; // Asigna el rol de usuario (1 por defecto)

    header('Content-Type: application/json'); // Establece que la respuesta será en formato JSON

    // Verifica si algún campo está vacío
    if (empty($nombre) || empty($contrasena) || empty($confirmar_contrasena) || empty($ciudad) || empty($correo) || empty($telefono) || empty($nacimiento)) {
        // Si algún campo está vacío, se devuelve un mensaje de error en formato JSON
        echo json_encode(['success' => false, 'mensaje' => 'Todos los campos son obligatorios.']);
        exit(); // Finaliza el script
    }

    // Verifica si las contraseñas coinciden
    if ($contrasena !== $confirmar_contrasena) {
        // Si las contraseñas no coinciden, se devuelve un mensaje de error
        echo json_encode(['success' => false, 'mensaje' => 'Las contraseñas no coinciden.']);
        exit(); // Finaliza el script
    }

    try {
        // Verifica si el nombre de usuario ya está registrado en la base de datos
        $stmt = $conexion->prepare("SELECT * FROM usuario WHERE nom_usuario = ?");
        $stmt->execute([$nombre]);

        if ($stmt->rowCount() > 0) {
            // Si ya existe el nombre de usuario, se devuelve un mensaje de error
            echo json_encode(['success' => false, 'mensaje' => 'El nombre de usuario ya está registrado.']);
            exit(); // Finaliza el script
        }

        // Encripta la contraseña antes de almacenarla en la base de datos
        $hash = password_hash($contrasena, PASSWORD_DEFAULT); // Crea un hash de la contraseña con el algoritmo predeterminado (BCRYPT)

        // Inserta los datos del nuevo usuario en la base de datos
        $stmt = $conexion->prepare("INSERT INTO usuario (id_rol, nom_usuario, telefono_usuario, contraseña_usuario, correo_usuario, fecha_nac_usuario, ciudad, id_estado)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        // Ejecuta la consulta de inserción con los valores del formulario
        $stmt->execute([$id_rol, $nombre, $telefono, $hash, $correo, $nacimiento, $ciudad, 1]);

        // Si el registro es exitoso, se devuelve un mensaje de éxito
        echo json_encode(['success' => true, 'mensaje' => 'Registro exitoso. Ahora puedes iniciar sesión.']);

    } catch (PDOException $e) {
        // Si ocurre un error en la ejecución de la consulta, se captura la excepción y se devuelve un mensaje de error
        echo json_encode(['success' => false, 'mensaje' => 'Error en el registro: ' . $e->getMessage()]);
    }
}
?>

