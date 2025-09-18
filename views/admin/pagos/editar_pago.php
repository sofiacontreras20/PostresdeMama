<?php
// Incluye la conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Verifica si se ha recibido el ID de pago a través del parámetro GET
if (!isset($_GET['id'])) {
  // Si no se proporciona el ID, muestra un mensaje de error y termina la ejecución
  echo "<p>Error: ID no proporcionado.</p>";
  exit();
}

// Recupera el ID de pago desde la URL
$id = $_GET['id'];

// Prepara la consulta SQL para obtener los detalles del pago con el ID proporcionado
$sql = "SELECT * FROM pago WHERE id_pago = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id]);

// Obtiene los resultados de la consulta
$pago = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no se encuentra el pago, muestra un mensaje de error y termina la ejecución
if (!$pago) {
  echo "<p>Error: Pago no encontrado.</p>";
  exit();
}
?>

<!-- Formulario de edición de pago -->
<form id="formEditarPago">
  <h3>✏️ Editar Pago</h3>

  <!-- Campo oculto para almacenar el ID de pago que se está editando -->
  <input type="hidden" name="id_pago" value="<?= $pago['id_pago'] ?>">

  <!-- Selector de usuario -->
  <label>Usuario:</label>
  <select name="id_usuario" required>
    <option value="">Seleccione...</option>
    <?php
    // Consulta para obtener los usuarios con rol 1
    $sqlUsuarios = "SELECT id_usuario, nom_usuario FROM usuario WHERE id_rol = 1";
    $usuarios = $conexion->query($sqlUsuarios);

    // Recorre los usuarios y genera las opciones en el select
    while ($row = $usuarios->fetch(PDO::FETCH_ASSOC)) {
      // Si el usuario actual es el mismo que el del pago, marca la opción como seleccionada
      $selected = $row['id_usuario'] == $pago['id_usuario'] ? "selected" : "";
      echo "<option value='{$row['id_usuario']}' $selected>{$row['nom_usuario']}</option>";
    }
    ?>
  </select>

  <!-- Selector de método de pago -->
  <label>Método de Pago:</label>
  <select name="id_metodo_pago" required>
    <option value="">Seleccione...</option>
    <?php
    // Consulta para obtener los métodos de pago disponibles
    $sqlMetodos = "SELECT id_metodo_pago, metodo_pago FROM metodo_pago";
    $metodos = $conexion->query($sqlMetodos);

    // Recorre los métodos de pago y genera las opciones en el select
    while ($row = $metodos->fetch(PDO::FETCH_ASSOC)) {
      // Si el método de pago actual es el mismo que el del pago, marca la opción como seleccionada
      $selected = $row['id_metodo_pago'] == $pago['id_metodo_pago'] ? "selected" : "";
      echo "<option value='{$row['id_metodo_pago']}' $selected>{$row['metodo_pago']}</option>";
    }
    ?>
  </select>

  <!-- Campo de fecha de pago -->
  <label>Fecha de Pago:</label>
  <input type="date" name="fecha_pago" value="<?= $pago['fecha_pago'] ?>" required>

  <!-- Campo de total de pago -->
  <label>Total:</label>
  <input type="number" name="total_pago" value="<?= $pago['total_pago'] ?>" required>

  <!-- Campo de observaciones -->
  <label>Observaciones:</label>
  <textarea name="observaciones"><?= $pago['observaciones'] ?></textarea>

  <!-- Botones de guardar y cancelar -->
  <div style="margin-top: 15px;">
    <button type="submit">💾 Guardar Cambios</button>
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>

