<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Verifica si se recibió el ID del usuario por la URL
if (!isset($_GET['id'])) {
  echo "ID de usuario no especificado."; // Muestra mensaje si no hay ID
  exit; // Detiene la ejecución
}

// Almacena el ID del usuario en una variable
$id_usuario = $_GET['id'];

// Prepara y ejecuta la consulta para obtener los datos del usuario
$stmt = $conexion->prepare("SELECT * FROM usuario WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);

// Obtiene los datos como array asociativo
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no se encuentra el usuario, muestra mensaje y detiene ejecución
if (!$usuario) {
  echo "Usuario no encontrado.";
  exit;
}
?>

<!-- Formulario para editar los datos de un usuario -->
<form id="formEditarUsuario">
  <h3>✏️ Editar Usuario</h3>

  <!-- Campo oculto con el ID del usuario -->
  <input type="hidden" name="id_usuario" value="<?= $usuario['id_usuario'] ?>">

  <!-- Selector para elegir el rol del usuario -->
  <label>Rol:</label>
  <select name="id_rol" required>
    <!-- Se marca la opción seleccionada según el valor actual del usuario -->
    <option value="1" <?= $usuario['id_rol'] == 1 ? 'selected' : '' ?>>Cliente</option>
    <option value="2" <?= $usuario['id_rol'] == 2 ? 'selected' : '' ?>>Administrador</option>
  </select>

  <!-- Campo de texto para el nombre del usuario -->
  <label>Nombre:</label>
  <input type="text" name="nom_usuario" value="<?= htmlspecialchars($usuario['nom_usuario']) ?>" required>

  <!-- Campo de texto para el teléfono -->
  <label>Teléfono:</label>
  <input type="text" name="telefono_usuario" value="<?= htmlspecialchars($usuario['telefono_usuario']) ?>" required>

  <!-- Campo de email para el correo -->
  <label>Correo:</label>
  <input type="email" name="correo_usuario" value="<?= htmlspecialchars($usuario['correo_usuario']) ?>" required>

  <!-- Campo de fecha para la fecha de nacimiento -->
  <label>Fecha de Nacimiento:</label>
  <input type="date" name="fecha_nac_usuario" value="<?= $usuario['fecha_nac_usuario'] ?>" required>

  <!-- Campo de texto para la ciudad -->
  <label>Ciudad:</label>
  <input type="text" name="ciudad" value="<?= htmlspecialchars($usuario['ciudad']) ?>" required>

  <!-- Selector de estado (activo o inactivo) -->
  <label>Estado:</label>
  <select name="id_estado" required>
    <!-- Se marca como seleccionado el valor actual del usuario -->
    <option value="1" <?= $usuario['id_estado'] == 1 ? 'selected' : '' ?>>Activo</option>
    <option value="2" <?= $usuario['id_estado'] == 2 ? 'selected' : '' ?>>Inactivo</option>
  </select>

  <!-- Botones para guardar o cancelar la edición -->
  <div style="margin-top: 15px;">
    <button type="submit">💾 Guardar cambios</button>
    <button id="cerrar-modal" type="button">❌ Cancelar</button>
  </div>
</form>

