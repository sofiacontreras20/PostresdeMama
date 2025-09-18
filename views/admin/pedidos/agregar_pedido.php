<?php
// Se incluye la conexión a la base de datos
require_once __DIR__ . "/../../../config.php";

?>

<form id="formAgregarPedido">
  <!-- Título del formulario para agregar un nuevo pedido -->
  <h3>➕ Agregar Pedido</h3>

  <!-- Selección del método de pago -->
  <label>Método de Pago:</label>
  <select name="id_metodo_pago" required>
    <!-- Opción por defecto cuando no se ha seleccionado ningún método -->
    <option value="">Seleccione...</option>
    <?php
    try {
      // Consulta SQL para obtener los métodos de pago disponibles
      $sql = "SELECT id_metodo_pago, metodo_pago FROM metodo_pago";
      $result = $conexion->query($sql);
      
      // Se itera sobre los resultados para generar las opciones del select
      while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        // Se genera un <option> por cada método de pago disponible
        echo "<option value='{$row['id_metodo_pago']}'>{$row['metodo_pago']}</option>";
      }
    } catch (PDOException $e) {
      // Si hay un error, se muestra un mensaje de error en el select
      echo "<option value=''>Error al cargar métodos</option>";
    }
    ?>
  </select>

  <!-- Selección del usuario -->
  <label>Usuario:</label>
  <select name="id_usuario" required>
    <!-- Opción por defecto cuando no se ha seleccionado ningún usuario -->
    <option value="">Seleccione...</option>
    <?php
    try {
      // Consulta SQL para obtener los usuarios con rol de cliente (id_rol = 1)
      $sql = "SELECT id_usuario, nom_usuario FROM usuario WHERE id_rol = 1";
      $result = $conexion->query($sql);
      
      // Se itera sobre los resultados para generar las opciones del select
      while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        // Se genera un <option> por cada usuario disponible
        echo "<option value='{$row['id_usuario']}'>{$row['nom_usuario']}</option>";
      }
    } catch (PDOException $e) {
      // Si hay un error, se muestra un mensaje de error en el select
      echo "<option value=''>Error al cargar usuarios</option>";
    }
    ?>
  </select>

  <!-- Campo para la descripción del pedido -->
  <label>Descripción del Pedido:</label>
  <!-- Campo de texto donde el usuario puede escribir una descripción del pedido -->
  <textarea name="descrip_pedido" required></textarea>

  <!-- Campo para el precio del pedido -->
  <label>Precio:</label>
  <!-- Campo para ingresar el precio total del pedido -->
  <input type="number" name="precio_pedido" required>

  <!-- Botones para enviar el formulario o cancelarlo -->
  <div style="margin-top: 15px;">
    <!-- Botón para guardar el pedido -->
    <button type="submit">💾 Guardar</button>
    <!-- Botón para cerrar el modal y cancelar la acción -->
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>


