<!-- Formulario para agregar un nuevo usuario -->
<form id="formAgregarUsuario" method="post" action="/postresdemama/views/admin/usuarios/insertar_usuario.php">
  <h3>➕ Agregar Nuevo Usuario</h3>

  <!-- Selector de rol del usuario -->
  <label>Rol:</label>
  <select name="id_rol" required>
    <option value="">Seleccione...</option>
    <option value="1">Administrador</option> <!-- Rol 1 = Administrador -->
    <option value="2">Cliente</option>       <!-- Rol 2 = Cliente -->
  </select>

  <!-- Campo para el nombre del usuario -->
  <label>Nombre:</label>
  <input type="text" name="nom_usuario" required>

  <!-- Campo para el teléfono del usuario -->
  <label>Teléfono:</label>
  <input type="text" name="telefono_usuario" required>

  <!-- Campo para el correo electrónico del usuario -->
  <label>Correo:</label>
  <input type="email" name="correo_usuario" required>

  <!-- Campo para la fecha de nacimiento del usuario -->
  <label>Fecha de nacimiento:</label>
  <input type="date" name="fecha_nac_usuario" required>

  <!-- Campo para la ciudad donde vive el usuario -->
  <label>Ciudad:</label>
  <input type="text" name="ciudad" required>

  <!-- Selector para el estado del usuario (activo/inactivo) -->
  <label>Estado:</label>
  <select name="id_estado" required>
    <option value="1">Activo</option>     <!-- Estado 1 = Activo -->
    <option value="2">Inactivo</option>   <!-- Estado 2 = Inactivo -->
  </select>

  <!-- Campo para la contraseña del usuario -->
  <label>Contraseña:</label>
  <input type="password" name="contrasena" required>

  <!-- Botones para guardar o cancelar el formulario -->
  <div style="margin-top: 15px;">
    <button type="submit">💾 Guardar</button>
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>


