<?php
require_once __DIR__ . "../../models/conexion.php"; // Incluye el archivo de conexión a la base de datos
require_once __DIR__ . "../../helpers/mailer.php"; // Incluye el archivo donde se configura PHPMailer para el envío de correos
session_start(); // Inicia o reanuda la sesión para acceder a las variables de sesión si es necesario

// Verificar si el método de solicitud es POST (cuando el formulario es enviado)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']); // Recibe el correo del formulario y elimina espacios en blanco al inicio y al final

    // Verificar si el correo existe en la base de datos
    $sql = "SELECT id_usuario FROM usuario WHERE correo_usuario = :correo LIMIT 1"; // Consulta SQL para buscar el correo en la base de datos
    $stmt = $conexion->prepare($sql); // Prepara la consulta para evitar inyecciones SQL
    $stmt->bindParam(":correo", $correo, PDO::PARAM_STR); // Asocia el valor del correo a la consulta
    $stmt->execute(); // Ejecuta la consulta

    // Si el correo existe en la base de datos, se continúa con el proceso
    if ($stmt->rowCount() === 1) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC); // Obtiene los datos del usuario correspondiente al correo
        $idUsuario = $usuario['id_usuario']; // Obtiene el ID del usuario

        // Crear un token único de recuperación
        $token = bin2hex(random_bytes(32)); // Genera un token único aleatorio de 32 bytes y lo convierte a hexadecimal
        $expira = date("Y-m-d H:i:s", strtotime("+1 hour")); // Define la fecha y hora de expiración del token (1 hora después de la creación)

        // Guardar el token en la base de datos en la tabla "password_resets" (puede ser también dentro de la tabla "usuario")
        $sqlInsert = "INSERT INTO password_resets (id_usuario, token, expira) VALUES (:id_usuario, :token, :expira)"; // Consulta para insertar el token y la fecha de expiración
        $stmtInsert = $conexion->prepare($sqlInsert); // Prepara la consulta de inserción
        $stmtInsert->execute([ // Ejecuta la consulta con los valores del usuario, token y expiración
            ":id_usuario" => $idUsuario,
            ":token" => $token,
            ":expira" => $expira
        ]);

        // Enlace de recuperación de contraseña
        $link = "http://localhost/postresdemama/views/auth/reset.php?token=$token"; // Crea el enlace con el token para que el usuario lo use en la página de restablecimiento

        // Configurar el asunto y el cuerpo del correo electrónico
        $asunto = "Recupera tu contraseña"; // Asunto del correo
        $cuerpo = "
          <h2>Hola</h2>
          <p>Haz clic en el siguiente enlace para restablecer tu contraseña:</p>
          <a href='$link'>$link</a>
          <p>Este enlace expirará en 1 hora.</p>
        "; // Cuerpo del correo, incluyendo el enlace de recuperación

        // Enviar el correo al usuario
        enviarCorreo($correo, $asunto, $cuerpo); // Función personalizada para enviar el correo con PHPMailer

        // Mensaje de alerta que se muestra al usuario y redirige a la página de inicio
        echo "<script>alert('Revisa tu correo para restablecer la contraseña');window.location='/postresdemama/views/inicio.php';</script>";
    } else {
        // Si el correo no existe en la base de datos, muestra un mensaje de error
        echo "<script>alert('No existe una cuenta con ese correo');window.location='/postresdemama/views/inicio.php';</script>";
    }
}
?>

