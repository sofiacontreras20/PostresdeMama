<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica si la solicitud fue enviada mediante el método POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // Se almacenan los datos del formulario en variables
    $rol = $_POST['id_rol'];                     // Rol del usuario
    $nombre = $_POST['nom_usuario'];             // Nombre del usuario
    $telefono = $_POST['telefono_usuario'];      // Teléfono
    $correo = $_POST['correo_usuario'];          // Correo electrónico
    $fecha_nac = $_POST['fecha_nac_usuario'];    // Fecha de nacimiento
    $ciudad = $_POST['ciudad'];                  // Ciudad
    $estado = $_POST['id_estado'];               // Estado (activo/inactivo)
    $contrasena = $_POST['contrasena'];          // Contraseña sin encriptar

    // 🔐 Se encripta la contraseña usando password_hash
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    try {
        // Se prepara la sentencia SQL para insertar un nuevo usuario
        $sql = "INSERT INTO usuario (
                    id_rol, 
                    nom_usuario, 
                    telefono_usuario, 
                    correo_usuario, 
                    fecha_nac_usuario, 
                    ciudad, 
                    id_estado, 
                    contraseña_usuario
                ) 
                VALUES (
                    :rol, :nombre, :telefono, :correo, :fecha_nac, :ciudad, :estado, :contrasena
                )";

        // Se prepara la consulta con parámetros nombrados
        $stmt = $conexion->prepare($sql);

        // Se ejecuta la consulta con los valores vinculados
        $stmt->execute([
            ':rol' => $rol,
            ':nombre' => $nombre,
            ':telefono' => $telefono,
            ':correo' => $correo,
            ':fecha_nac' => $fecha_nac,
            ':ciudad' => $ciudad,
            ':estado' => $estado,
            ':contrasena' => $hash
        ]);

        // Si todo sale bien, muestra un alert y redirige al index
        echo "✅ Usuario agregado con éxito";
    } catch (PDOException $e) {
        // Si ocurre un error, se muestra un mensaje con el detalle
        echo "❌ Error: " . $e->getMessage();
    }
}
?>



