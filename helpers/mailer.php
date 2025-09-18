<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '/postresdemama/vendor/autoload.php';

function enviarCorreo($destinatario, $asunto, $cuerpo) {
    $mail = new PHPMailer(true);

    try {
        // Configuración SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'tu_correo@gmail.com';   // 👈 tu correo Gmail
        $mail->Password   = 'TU_CLAVE_DE_APP';       // 👈 contraseña de aplicación (no la normal de Gmail)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // mejor que 'tls'
        $mail->Port       = 587;

        // Remitente y destinatario
        $mail->setFrom('tu_correo@gmail.com', 'Postres de Mamá');
        $mail->addAddress($destinatario);

        // Contenido
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $cuerpo;

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Error al enviar correo: {$mail->ErrorInfo}");
        return false;
    }
}
