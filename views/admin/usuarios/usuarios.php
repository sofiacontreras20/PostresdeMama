<?php
// Inicia la sesión si aún no ha sido iniciada
session_start();
require_once __DIR__ . '/../../../models/conexion.php';


try {
  // Arreglos para construir los filtros dinámicos y los parámetros de la consulta
  $where = [];
  $params = [];

  // Si se pasa un nombre, se agrega a los filtros
  if (!empty($_GET['nombre'])) {
    $where[] = "u.nom_usuario LIKE ?";  // Condición para filtrar por nombre de usuario
    $params[] = "%" . $_GET['nombre'] . "%";  // Se agrega el valor del filtro (usando LIKE)
  }

  // Si se pasa un correo, se agrega a los filtros
  if (!empty($_GET['correo'])) {
    $where[] = "u.correo_usuario LIKE ?";  // Condición para filtrar por correo de usuario
    $params[] = "%" . $_GET['correo'] . "%";  // Se agrega el valor del filtro (usando LIKE)
  }

  // Si se pasa un rol, se agrega a los filtros
  if (!empty($_GET['rol'])) {
    $where[] = "u.id_rol = ?";  // Condición para filtrar por ID de rol (cliente o admin)
    $params[] = $_GET['rol'];  // Se agrega el valor del filtro para el rol
  }

  // Consulta base para obtener los usuarios y sus datos asociados (con JOIN con la tabla 'estado' para obtener el nombre del estado)
  $sql = "SELECT u.id_usuario, u.id_rol, u.nom_usuario, u.telefono_usuario, 
                 u.correo_usuario, u.fecha_nac_usuario, u.ciudad, e.nombre_estado 
          FROM usuario u
          JOIN estado e ON u.id_estado = e.id_estado";

  // Si se aplican filtros, se agregan a la consulta
  if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);  // Se construye la cláusula WHERE dinámicamente
  }

  // Prepara la consulta SQL para ejecutarla
  $stmt = $conexion->prepare($sql);
  $stmt->execute($params);  // Ejecuta la consulta con los parámetros de filtro
  // Obtiene todos los usuarios que cumplen con los filtros aplicados
  $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  // En caso de error al consultar los usuarios, muestra el mensaje de error y termina el script
  echo "Error al consultar usuarios: " . $e->getMessage();
  exit();
}
?>

<div class="modulo">
  <!-- Título del módulo -->
  <h2 class="titulo-modulo">GESTIÓN DE USUARIOS</h2>
  <!-- Botón para agregar un nuevo usuario -->
  <button class="btn-agregar" data-page="/postresdemama/views/admin/usuarios/agregar_usuario.php">➕ Agregar Usuario</button>

  <!-- 🔍 Barra de filtros -->
  <form id="formFiltrosUsuarios" class="filtros">
    <!-- Campo de texto para filtrar por nombre de usuario -->
    <input type="text" name="nombre" placeholder="🔎 Nombre" value="<?= $_GET['nombre'] ?? '' ?>">
    <!-- Campo de correo para filtrar por correo de usuario -->
    <input type="email" name="correo" placeholder="📧 Correo" value="<?= $_GET['correo'] ?? '' ?>">
    <!-- Selector para elegir el rol del usuario -->
    <select name="rol">
      <option value="">-- Rol --</option>
      <option value="1" <?= (($_GET['rol'] ?? '') == 1) ? 'selected' : '' ?>>Cliente</option>
      <option value="2" <?= (($_GET['rol'] ?? '') == 2) ? 'selected' : '' ?>>Admin</option>
    </select>
    <!-- Botón para aplicar los filtros -->
    <button type="submit" class="btn">Aplicar</button>
    <!-- Botón para limpiar los filtros -->
    <button type="button" class="btn" id="btnLimpiarFiltrosUsuarios">Limpiar</button>
  </form>

  <!-- Tabla para mostrar los usuarios filtrados -->
  <div class="tabla-modulos">
    <table>
      <thead>
        <tr>
          <!-- Cabecera de la tabla con las columnas -->
          <th>ID</th>
          <th>Rol</th>
          <th>Nombre</th>
          <th>Teléfono</th>
          <th>Correo</th>
          <th>Fecha Nacimiento</th>
          <th>Ciudad</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <!-- Verifica si se encontraron usuarios -->
        <?php if (count($usuarios) > 0): ?>
          <!-- Si se encuentran usuarios, los muestra en la tabla -->
          <?php foreach ($usuarios as $usuario): ?>
          <tr>
            <td><?= $usuario['id_usuario'] ?></td>
            <td><?= htmlspecialchars($usuario['id_rol']) ?></td>
            <td><?= htmlspecialchars($usuario['nom_usuario']) ?></td>
            <td><?= htmlspecialchars($usuario['telefono_usuario']) ?></td>
            <td><?= htmlspecialchars($usuario['correo_usuario']) ?></td>
            <td><?= htmlspecialchars($usuario['fecha_nac_usuario']) ?></td>
            <td><?= htmlspecialchars($usuario['ciudad']) ?></td>
            <td><?= htmlspecialchars($usuario['nombre_estado']) ?></td>
            <td>
              <!-- Botón para editar el usuario -->
              <button class="btn-editar" data-page="/postresdemama/views/admin/usuarios/editar_usuario.php?id=<?= $usuario['id_usuario'] ?>">✏️</button>
              <!-- Botón para eliminar el usuario (llama a una función JS para eliminar) -->
              <button class="btn-eliminar-usuario" onclick="eliminarUsuario(<?= $usuario['id_usuario'] ?>)">🗑️</button>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- Si no se encuentran usuarios, muestra un mensaje -->
          <tr>
            <td colspan="9">⚠️ No se encontraron usuarios con los filtros aplicados</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Botón para volver a la vista de módulos -->
<button class="btn volver nav-link" data-page="/postresdemama/views/admin/modulos.php">Volver</button>





