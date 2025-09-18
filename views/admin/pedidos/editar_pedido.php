<?php
// Se incluye la conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Verificar si se ha pasado un ID en la URL, si no, mostrar un error
if (!isset($_GET['id'])) {
  echo "<p>Error: ID no especificado.</p>";
  exit(); // Termina la ejecución si no hay ID
}

// Obtener el ID del pedido desde la URL
$id_pedido = intval($_GET['id']); // Se convierte a entero para evitar inyecciones SQL

// Se prepara la consulta SQL para obtener los detalles del pedido por su ID
$sql = "SELECT * FROM pedido WHERE id_pedido = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id_pedido]); // Ejecuta la consulta
$pedido = $stmt->fetch(PDO::FETCH_ASSOC); // Obtener el resultado en un array asociativo

// Si no se encuentra el pedido, mostrar un error
if (!$pedido) {
  echo "<p>Error: Pedido no encontrado.</p>";
  exit(); // Termina la ejecución si no se encuentra el pedido
}
?>

<!-- Formulario para editar los detalles del pedido -->
<form id="formEditarPedido">
  <h3>✏️ Editar Pedido</h3>
  
  <!-- Campo oculto que almacena el ID del pedido para enviarlo al backend -->
  <input type="hidden" name="id_pedido" value="<?= $pedido['id_pedido'] ?>">

  <!-- Selector de Método de Pago -->
  <label>Método de Pago:</label>
  <select name="id_metodo_pago" required>
    <option value="">Seleccione...</option>
    <?php
    // Consulta SQL para obtener todos los métodos de pago
    $sql = "SELECT id_metodo_pago, metodo_pago FROM metodo_pago";
    $result = $conexion->query($sql);
    
    // Iterar sobre los métodos de pago y mostrar las opciones
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
      // Si el método de pago coincide con el del pedido, lo marca como seleccionado
      $selected = ($row['id_metodo_pago'] == $pedido['id_metodo_pago']) ? "selected" : "";
      echo "<option value='{$row['id_metodo_pago']}' $selected>{$row['metodo_pago']}</option>";
    }
    ?>
  </select>

  <!-- Selector de Usuario -->
  <label>Usuario:</label>
  <select name="id_usuario" required>
    <option value="">Seleccione...</option>
    <?php
    // Consulta SQL para obtener los usuarios con rol de cliente (id_rol = 1)
    $sql = "SELECT id_usuario, nom_usuario FROM usuario WHERE id_rol = 1";
    $result = $conexion->query($sql);
    
    // Iterar sobre los usuarios y mostrar las opciones
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
      // Si el usuario coincide con el del pedido, lo marca como seleccionado
      $selected = ($row['id_usuario'] == $pedido['id_usuario']) ? "selected" : "";
      echo "<option value='{$row['id_usuario']}' $selected>{$row['nom_usuario']}</option>";
    }
    ?>
  </select>

  <!-- Campo para la descripción del pedido -->
  <label>Descripción del Pedido:</label>
  <!-- Se muestra la descripción del pedido ya existente, y se usa htmlspecialchars para evitar problemas de seguridad -->
  <textarea name="descrip_pedido" required><?= htmlspecialchars($pedido['descrip_pedido']) ?></textarea>

  <!-- Campo para el precio del pedido -->
  <label>Precio:</label>
  <!-- Se muestra el precio actual del pedido -->
  <input type="number" name="precio_pedido" value="<?= $pedido['precio_pedido'] ?>" required>

  <!-- Botones para guardar los cambios o cancelar -->
  <div style="margin-top: 15px;">
    <!-- Botón para guardar los cambios realizados en el pedido -->
    <button type="submit">💾 Guardar Cambios</button>
    <!-- Botón para cerrar el formulario sin guardar nada (Cancelar) -->
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>


