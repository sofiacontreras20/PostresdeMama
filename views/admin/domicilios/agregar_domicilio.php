<form id="formAgregarDomicilio">
  <!-- Título del formulario -->
  <h3>➕ Agregar Domicilio</h3>

  <!-- Campo para seleccionar la fecha del domicilio -->
  <label>Fecha del Domicilio:</label>
  <input type="date" name="fecha_domicilio" required>
  <!-- 'required' asegura que el campo debe ser completado antes de enviar el formulario -->

  <!-- Campo para seleccionar la hora del domicilio -->
  <label>Hora del Domicilio:</label>
  <input type="time" name="hora_domicilio" required>
  <!-- 'required' asegura que el campo debe ser completado antes de enviar el formulario -->

  <!-- Campo para seleccionar el método de pago -->
  <label>Método de Pago:</label>
  <select name="id_metodo_pago" required>
    <!-- Opción vacía por defecto -->
    <option value="">Seleccione...</option>
    <?php
    // Se hace una consulta SQL para obtener todos los métodos de pago disponibles
    require_once __DIR__ . '/../../../models/conexion.php';
    $sql = "SELECT id_metodo_pago, metodo_pago FROM metodo_pago";
    $result = $conexion->query($sql);
    // Itera sobre los resultados y crea un <option> para cada método de pago
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
      echo "<option value='{$row['id_metodo_pago']}'>{$row['metodo_pago']}</option>";
    }
    ?>
  </select>

  <!-- Campo para seleccionar el usuario que realiza el domicilio -->
  <label>Usuario:</label>
  <select name="id_usuario" required>
    <!-- Opción vacía por defecto -->
    <option value="">Seleccione...</option>
    <?php
    // Consulta SQL para obtener todos los usuarios con rol de '1' (por ejemplo, rol de cliente)
    $sql = "SELECT id_usuario, nom_usuario FROM usuario WHERE id_rol = 1";
    $result = $conexion->query($sql);
    // Itera sobre los resultados y crea un <option> para cada usuario
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
      echo "<option value='{$row['id_usuario']}'>{$row['nom_usuario']}</option>";
    }
    ?>
  </select>

  <!-- Botones de acción: Guardar y Cancelar -->
  <div style="margin-top: 15px;">
    <button type="submit">💾 Guardar</button>
    <!-- Botón para cancelar el proceso y cerrar el formulario -->
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>

