<form id="formAgregarProducto">
  <!-- Título del formulario -->
  <h3>➕ Agregar Nuevo Producto</h3>

  <!-- Campo para ingresar el nombre del producto -->
  <label>Nombre del Producto:</label>
  <input type="text" name="nom_producto" required> <!-- Campo de texto obligatorio -->

  <!-- Campo para ingresar la descripción del producto -->
  <label>Descripción:</label>
  <textarea name="descrip_producto" required></textarea> <!-- Área de texto obligatoria -->

  <!-- Campo para ingresar el precio del producto -->
  <label>Precio:</label>
  <input type="number" name="precio_producto" step="0.01" required> <!-- Campo de número, con paso de 0.01 para decimales -->

  <!-- Selección de la categoría del producto -->
  <label>Categoría:</label>
  <select name="id_categoria_produc" required> <!-- Selección obligatoria -->
    <option value="">Seleccione...</option> <!-- Opción para seleccionar una categoría -->
    <!-- Opciones de categorías disponibles -->
    <option value="2">Tortas</option>
    <option value="3">Galletas</option>
    <option value="1">Postres</option>
    <option value="4">Comidas de Sal</option>
  </select>

  <!-- Botones para enviar el formulario o cancelar -->
  <div style="margin-top: 15px;">
    <button type="submit">💾 Guardar</button> <!-- Botón para guardar el producto -->
    <button id="cerrar-modal" type="button">❌ Cancelar</button> <!-- Botón para cancelar -->
  </div>
</form>

