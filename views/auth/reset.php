<?php
require_once __DIR__ . '/../../models/conexion.php';
 // Conexión a la base de datos

// Obtener el token de la URL (si existe)
$token = $_GET['token'] ?? ''; // Si el token no está presente en la URL, se asigna un valor vacío

// Consulta para verificar que el token existe y que no ha expirado
$sql = "SELECT * FROM password_resets WHERE token = :token AND expira > NOW() LIMIT 1";
$stmt = $conexion->prepare($sql); // Prepara la consulta SQL
$stmt->bindParam(":token", $token); // Asocia el token con la consulta
$stmt->execute(); // Ejecuta la consulta

// Verifica si la consulta no ha devuelto resultados, lo que indicaría que el token es inválido o ha expirado
if ($stmt->rowCount() === 0) {
    die("Enlace inválido o expirado."); // Si el token no existe o ha expirado, muestra un mensaje de error y termina el script
}
?>

<!-- Contenedor de la página de restablecimiento de contraseña -->
<div class="login-container">
  <h2>Restablecer Contraseña</h2> <!-- Título de la página -->

  <!-- Formulario para ingresar la nueva contraseña -->
  <form method="POST" action="/postresdemama/controllers/auth/resetController.php">
    <!-- Se pasa el token de la URL como un campo oculto para que se pueda enviar con el formulario -->
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
    
    <!-- Campo para que el usuario ingrese la nueva contraseña -->
    <input type="password" name="nueva_contrasena" placeholder="Nueva contraseña" required>
    
    <!-- Botón para enviar el formulario -->
    <button type="submit" class="btn rosa">Guardar nueva contraseña</button>
  </form>
</div>

