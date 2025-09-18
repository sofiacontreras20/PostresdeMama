<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Verifica que se haya recibido el parámetro 'id' por GET
if (!isset($_GET['id'])) {
  echo "ID de venta no especificado.";  // Mensaje de error si no se recibe el ID
  exit;  // Detiene la ejecución del script
}

// Obtiene el ID de la venta enviado por GET
$id_venta = $_GET['id'];

// Prepara la consulta para obtener los datos de la venta con ese ID
$stmt = $conexion->prepare("SELECT * FROM venta WHERE id_venta = ?");
$stmt->execute([$id_venta]);
// Guarda el resultado en un array asociativo
$venta = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no se encontró la venta con ese ID, muestra mensaje y detiene la ejecución
if (!$venta) {
  echo "Venta no encontrada.";
  exit;
}

// Inicializa el array para guardar los clientes
$clientes = [];

// Verifica si la sesión tiene 'id_rol' y si ese rol es administrador (1)
if (isset($_SESSION['id_rol']) && $_SESSION['id_rol'] == 1) {
  // Si es administrador, obtiene la lista de todos los usuarios (clientes)
  $clientes = $conexion->query("SELECT id_usuario, nom_usuario FROM usuario")->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!-- Formulario para editar la venta -->
<form id="formEditarVenta">
  <h3>✏️ Editar Venta</h3>
  
  <!-- Campo oculto que guarda el ID de la venta para identificarla al actualizar -->
  <input type="hidden" name="id_venta" value="<?= $venta['id_venta'] ?>">

  <!-- Si la variable $clientes no está vacía, mostrar selector para cambiar cliente -->
  <?php if (!empty($clientes)): ?>
    <label>Cliente:</label>
    <select name="id_usuario" required>
      <option value="">Seleccione...</option>
      <?php foreach ($clientes as $cliente): ?>
        <!-- Marca como seleccionado el cliente que coincide con la venta actual -->
        <option value="<?= $cliente['id_usuario'] ?>" <?= $cliente['id_usuario'] == $venta['id_usuario'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($cliente['nom_usuario']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  <?php else: ?>
    <!-- Si no hay clientes (es decir, no es admin), se guarda el id_usuario en un campo oculto -->
    <input type="hidden" name="id_usuario" value="<?= $venta['id_usuario'] ?>">
  <?php endif; ?>

  <!-- Campo para editar la descripción de la venta -->
  <label>Descripción:</label>
  <textarea name="descrip_venta" required><?= htmlspecialchars($venta['descrip_venta']) ?></textarea>

  <!-- Campo para editar el total de la venta -->
  <label>Total:</label>
  <input type="number" name="total_venta" value="<?= $venta['total_venta'] ?>" step="0.01" required>

  <!-- Campo para editar la fecha de la venta -->
  <label>Fecha:</label>
  <input type="date" name="fecha_venta" value="<?= $venta['fecha_venta'] ?>" required>

  <!-- Selector para cambiar el estado de la venta -->
  <label>Estado:</label>
  <select name="estado_venta" required>
    <option value="Completada" <?= $venta['estado_venta'] == "Completada" ? 'selected' : '' ?>>Completada</option>
    <option value="Pendiente" <?= $venta['estado_venta'] == "Pendiente" ? 'selected' : '' ?>>Pendiente</option>
    <option value="Cancelada" <?= $venta['estado_venta'] == "Cancelada" ? 'selected' : '' ?>>Cancelada</option>
  </select>

  <!-- Botones para guardar cambios o cancelar -->
  <div style="margin-top: 15px;">
    <button type="submit">💾 Guardar cambios</button>
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>

