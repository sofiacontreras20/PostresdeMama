<?php
// Incluye la conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Verifica si el parámetro 'id' está presente en la URL (GET)
if (!isset($_GET['id'])) {
  echo "❌ ID no especificado.";  // Si no está, muestra un mensaje de error
  exit();  // Detiene la ejecución del script
}

// Convierte el 'id' recibido a un número entero
$id = intval($_GET['id']);

// Realiza una consulta para obtener el domicilio con el id proporcionado
$stmt = $conexion->prepare("SELECT * FROM domicilio WHERE id_domicilio = ?");
$stmt->execute([$id]);
$domicilio = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no se encuentra el domicilio, muestra un mensaje de error
if (!$domicilio) {
  echo "❌ Domicilio no encontrado.";  // Si no existe, muestra un mensaje
  exit();  // Detiene la ejecución del script
}
?>

<!-- Formulario de edición del domicilio -->
<form id="formEditarDomicilio">
  <h3>✏️ Editar Domicilio</h3>

  <!-- Campo oculto para almacenar el ID del domicilio -->
  <input type="hidden" name="id_domicilio" value="<?= $domicilio['id_domicilio'] ?>">

  <!-- Campo para seleccionar la fecha del domicilio, con valor inicial tomado de la base de datos -->
  <label>Fecha:</label>
  <input type="date" name="fecha_domicilio" value="<?= $domicilio['fecha_domicilio'] ?>" required>
  <!-- 'required' asegura que este campo es obligatorio -->

  <!-- Campo para seleccionar la hora del domicilio, con valor inicial tomado de la base de datos -->
  <label>Hora:</label>
  <input type="time" name="hora_domicilio" value="<?= $domicilio['hora_domicilio'] ?>" required>
  <!-- 'required' asegura que este campo es obligatorio -->

  <!-- Campo de selección del método de pago -->
  <label>Método de Pago:</label>
  <select name="id_metodo_pago" required>
    <option value="">Seleccione...</option>
    <?php
    // Consulta para obtener todos los métodos de pago
    $pagos = $conexion->query("SELECT id_metodo_pago, metodo_pago FROM metodo_pago");
    // Itera sobre los resultados y crea un <option> para cada método de pago
    foreach ($pagos as $pago) {
      // Si el método de pago coincide con el actual en la base de datos, se marca como seleccionado
      $selected = $pago['id_metodo_pago'] == $domicilio['id_metodo_pago'] ? "selected" : "";
      echo "<option value='{$pago['id_metodo_pago']}' $selected>{$pago['metodo_pago']}</option>";
    }
    ?>
  </select>

  <!-- Campo de selección del usuario -->
  <label>Usuario:</label>
  <select name="id_usuario" required>
    <option value="">Seleccione...</option>
    <?php
    // Consulta para obtener todos los usuarios con rol '1' (asumido como rol de cliente)
    $usuarios = $conexion->query("SELECT id_usuario, nom_usuario FROM usuario WHERE id_rol = 1");
    // Itera sobre los resultados y crea un <option> para cada usuario
    foreach ($usuarios as $usuario) {
      // Si el usuario coincide con el actual en la base de datos, se marca como seleccionado
      $selected = $usuario['id_usuario'] == $domicilio['id_usuario'] ? "selected" : "";
      echo "<option value='{$usuario['id_usuario']}' $selected>{$usuario['nom_usuario']}</option>";
    }
    ?>
  </select>

  <!-- Botones para guardar los cambios o cancelar -->
  <div style="margin-top: 15px;">
    <!-- Botón para enviar el formulario y guardar los cambios -->
    <button type="submit">💾 Guardar Cambios</button>
    <!-- Botón para cancelar la edición -->
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>

