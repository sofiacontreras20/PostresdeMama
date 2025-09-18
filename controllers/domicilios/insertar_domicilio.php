<?php
// Incluye la conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica si los datos necesarios están presentes en la solicitud POST
if (
    isset($_POST['fecha_domicilio'], $_POST['hora_domicilio'], $_POST['id_metodo_pago'], $_POST['id_usuario'])
) {
    // Limpia y obtiene los datos enviados a través del formulario
    $fecha = trim($_POST['fecha_domicilio']);
    $hora = trim($_POST['hora_domicilio']);
    $id_metodo_pago = intval($_POST['id_metodo_pago']);  // Convierte el ID del método de pago a un número entero
    $id_usuario = intval($_POST['id_usuario']);  // Convierte el ID del usuario a un número entero

    try {
        // Prepara la consulta SQL para insertar un nuevo domicilio
        $sql = "INSERT INTO domicilio (fecha_domicilio, hora_domicilio, id_metodo_pago, id_usuario)
                VALUES (:fecha, :hora, :metodo, :usuario)";
        $stmt = $conexion->prepare($sql);

        // Vincula los parámetros a los valores correspondientes
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':hora', $hora);
        $stmt->bindParam(':metodo', $id_metodo_pago);
        $stmt->bindParam(':usuario', $id_usuario);

        // Ejecuta la consulta de inserción
        $stmt->execute();

        // Si todo es exitoso, muestra el mensaje "OK"
        echo "OK";
    } catch (PDOException $e) {
        // Si ocurre un error en la ejecución de la consulta, muestra el mensaje de error
        echo "❌ Error al agregar domicilio: " . $e->getMessage();
    }
} else {
    // Si faltan algunos datos en la solicitud POST, muestra un mensaje de error
    echo "❌ Faltan datos obligatorios.";
}
