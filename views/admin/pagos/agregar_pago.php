<form id="formAgregarPago">
  <h3>➕ Agregar Pago</h3>

  <!-- Selección del Usuario -->
  <label>Usuario:</label>
  <select name="id_usuario" required>
    <option value="">Seleccione...</option>
    <?php
    // Incluye la conexión a la base de datos
    require_once __DIR__ . '/../../../models/conexion.php';

    // Consulta para obtener los usuarios con rol de 1 (suponiendo que rol 1 es el de cliente o usuario)
    $sql = "SELECT id_usuario, nom_usuario FROM usuario WHERE id_rol = 1";
    // Ejecuta la consulta
    $result = $conexion->query($sql);

    // Recorre los usuarios encontrados y los coloca como opciones en el select
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
      echo "<option value='{$row['id_usuario']}'>{$row['nom_usuario']}</option>";
    }
    ?>
  </select>

  <!-- Selección del Método de Pago -->
  <label>Método de Pago:</label>
  <select name="id_metodo_pago" required>
    <option value="">Seleccione...</option>
    <?php
    // Consulta para obtener los métodos de pago disponibles
    $sql = "SELECT id_metodo_pago, metodo_pago FROM metodo_pago";
    // Ejecuta la consulta
    $result = $conexion->query($sql);

    // Recorre los métodos de pago encontrados y los coloca como opciones en el select
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
      echo "<option value='{$row['id_metodo_pago']}'>{$row['metodo_pago']}</option>";
    }
    ?>
  </select>

  <!-- Fecha del Pago -->
  <label>Fecha de Pago:</label>
  <input type="date" name="fecha_pago" required>

  <!-- Total Pagado -->
  <label>Total Pagado:</label>
  <input type="number" step="0.01" name="total_pago" required>

  <!-- Observaciones -->
  <label>Observaciones:</label>
  <textarea name="observaciones" rows="3"></textarea>

  <!-- Botones de Acción -->
  <div style="margin-top: 15px;">
    <!-- Botón para enviar el formulario y guardar el pago -->
    <button type="submit">💾 Guardar</button>
    
    <!-- Botón para cerrar el formulario sin guardar -->
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>

