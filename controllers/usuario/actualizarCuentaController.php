<?php
session_start(); // Inicia la sesión para poder usar las variables de $_SESSION
require_once __DIR__ . "/../../config.php";  // Ya carga conexion.php automáticamente
 // Incluye el archivo de conexión a la base de datos

// Verificar que el usuario tenga una sesión activa
if (!isset($_SESSION['usuario']['id'])) {
    echo json_encode([
        "success" => false,
        "mensaje" => "No has iniciado sesión"
    ]);
    exit(); // Si no hay sesión, se corta la ejecución y no se permite continuar
}

$id_usuario = $_SESSION['usuario']['id']; // Se obtiene el ID del usuario desde la sesión
// Se reciben los datos enviados por el formulario (POST) y se limpian con trim() para evitar espacios extra
$nom = trim($_POST['nom_usuario']);
$correo = trim($_POST['correo_usuario']);
$telefono = trim($_POST['telefono_usuario']);
$fecha_nac = $_POST['fecha_nac_usuario'];
$ciudad = trim($_POST['ciudad']);

try {
    // Consulta SQL para actualizar los datos del usuario en la base de datos
    $sql = "UPDATE usuario 
            SET nom_usuario = :nom, 
                correo_usuario = :correo, 
                telefono_usuario = :tel, 
                ciudad = :ciudad,
                fecha_nac_usuario = :fecha 
            WHERE id_usuario = :id";

    // Se prepara la consulta para evitar inyecciones SQL
    $stmt = $conexion->prepare($sql);

    // Se asignan los valores a los parámetros nombrados
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':tel', $telefono);
    $stmt->bindParam(':ciudad', $ciudad);
    $stmt->bindParam(':fecha', $fecha_nac);
    $stmt->bindParam(':id', $id_usuario);

    // Ejecuta la consulta
    $stmt->execute();

    // Actualizar la información del usuario en la sesión con los nuevos datos
    $_SESSION['usuario']['nombre'] = $nom;
    $_SESSION['usuario']['correo'] = $correo;
    $_SESSION['usuario']['telefono'] = $telefono;
    $_SESSION['usuario']['ciudad'] = $ciudad;
    $_SESSION['usuario']['fecha_nac'] = $fecha_nac;

    // Respuesta en caso de éxito
    echo "OK";

} catch (PDOException $e) {
    // Si ocurre un error con la base de datos, se muestra el mensaje
    echo "Error al actualizar: " . $e->getMessage();
}


