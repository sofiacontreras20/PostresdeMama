<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Consulta para obtener los usuarios con rol "Cliente"
// ⚠️ Nota: Aquí se está filtrando por id_rol = 1 (que suele ser 'Administrador')
// Si lo que se quiere es obtener los clientes, probablemente debería ser id_rol = 2
$sql = "SELECT id_usuario, nom_usuario FROM usuario WHERE id_rol = 1";

// Prepara y ejecuta la consulta
$stmt = $conexion->prepare($sql);
$stmt->execute();

// Obtiene todos los resultados como array asociativo
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Formulario para agregar una nueva venta -->
<form id="formAgregarVenta">
  <h3>➕ Agregar Nueva Venta</h3>

  <!-- Selector para elegir un cliente (usuario) -->
  <label>Cliente (Usuario):</label>
  <select name="id_usuario" required>
    <option value="">Seleccione...</option>
    <?php foreach ($clientes as $cliente): ?>
      <!-- Muestra cada cliente como una opción del select -->
      <option value="<?= $cliente['id_usuario'] ?>">
        <?= htmlspecialchars($cliente['nom_usuario']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <!-- Campo para ingresar la descripción de la venta -->
  <label>Descripción de la Venta:</label>
  <textarea name="descrip_venta" required></textarea>

  <!-- Campo para ingresar el total de la venta -->
  <label>Total de la Venta:</label>
  <input type="number" name="total_venta" step="0.01" required>

  <!-- Campo para seleccionar la fecha de la venta -->
  <label>Fecha de la Venta:</label>
  <input type="date" name="fecha_venta" required>

  <!-- Selector para el estado de la venta -->
  <label>Estado:</label>
  <select name="estado_venta" required>
    <option value="Realizada">Realizada</option>
    <option value="Pendiente">Pendiente</option>
    <option value="Cancelada">Cancelada</option>
  </select>

  <!-- Botones para enviar o cancelar el formulario -->
  <div style="margin-top: 15px;">
    <button type="submit">💾 Guardar</button>
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>

