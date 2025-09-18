<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica si todos los campos requeridos han sido enviados por POST
if (
    isset($_POST['id_domicilio'], $_POST['fecha_domicilio'], $_POST['hora_domicilio'], $_POST['id_metodo_pago'], $_POST['id_usuario'])
) {
    // Asigna los valores de los campos recibidos a variables locales
    // Convierte el ID del domicilio a un entero
    $id = intval($_POST['id_domicilio']);
    
    // Elimina espacios en blanco antes y después de la fecha y hora
    $fecha = trim($_POST['fecha_domicilio']);
    $hora = trim($_POST['hora_domicilio']);
    
    // Convierte el ID del método de pago y el ID del usuario a enteros
    $metodo = intval($_POST['id_metodo_pago']);
    $usuario = intval($_POST['id_usuario']);

    try {
        // Prepara la consulta SQL para actualizar los datos del domicilio
        $sql = "UPDATE domicilio 
                SET fecha_domicilio = :fecha, 
                    hora_domicilio = :hora, 
                    id_metodo_pago = :metodo, 
                    id_usuario = :usuario 
                WHERE id_domicilio = :id";

        // Prepara la consulta para ejecutarse
        $stmt = $conexion->prepare($sql);

        // Vincula los parámetros a las variables correspondientes
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':hora', $hora);
        $stmt->bindParam(':metodo', $metodo);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':id', $id);

        // Ejecuta la consulta
        $stmt->execute();

        // Si la consulta se ejecutó correctamente, se responde con un mensaje "OK"
        echo "OK";
    } catch (PDOException $e) {
        // Si ocurre algún error al ejecutar la consulta, se muestra el mensaje de error
        echo "❌ Error al actualizar domicilio: " . $e->getMessage();
    }
} else {
    // Si no se reciben los datos necesarios, se muestra un mensaje de error
    echo "❌ Faltan datos.";
}

