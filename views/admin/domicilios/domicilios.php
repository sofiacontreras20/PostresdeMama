<?php
// Inicia la sesión si no se ha iniciado previamente
session_start();
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';


try {
  // Arreglos para construir los filtros y almacenar los parámetros de la consulta
  $where = [];
  $params = [];

  // Si se pasa un filtro de fecha en la URL, se agrega a la consulta
  if (!empty($_GET['fecha'])) {
    $where[] = "d.fecha_domicilio = ?";  // Se filtra por fecha exacta de domicilio
    $params[] = $_GET['fecha'];  // Se agrega la fecha como parámetro
  }

  // Si se pasa un filtro de usuario en la URL, se agrega a la consulta
  if (!empty($_GET['usuario'])) {
    $where[] = "u.nom_usuario LIKE ?";  // Se filtra por nombre de usuario (búsqueda parcial)
    $params[] = "%" . $_GET['usuario'] . "%";  // Se agrega el nombre con comodines para búsqueda parcial
  }

  // Si se pasa un filtro de método de pago en la URL, se agrega a la consulta
  if (!empty($_GET['metodo_pago'])) {
    $where[] = "p.metodo_pago LIKE ?";  // Se filtra por el método de pago
    $params[] = "%" . $_GET['metodo_pago'] . "%";  // Se agrega el método de pago con comodines para búsqueda parcial
  }

  // Consulta base para obtener los domicilios
  $sql = "SELECT d.id_domicilio, d.fecha_domicilio, d.hora_domicilio,
                 p.metodo_pago, u.nom_usuario
          FROM domicilio d
          JOIN metodo_pago p ON d.id_metodo_pago = p.id_metodo_pago
          JOIN usuario u ON d.id_usuario = u.id_usuario";

  // Si hay filtros, se agregan a la consulta SQL
  if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);  // Los filtros se combinan con "AND"
  }

  // Prepara la consulta para ejecutarla con los parámetros
  $stmt = $conexion->prepare($sql);
  $stmt->execute($params);  // Ejecuta la consulta pasando los parámetros
  // Obtiene los resultados de la consulta
  $domicilios = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  // Si ocurre un error en la consulta, muestra un mensaje de error y termina la ejecución
  echo "Error al consultar domicilios: " . $e->getMessage();
  exit();  // Detiene la ejecución del script si ocurre un error
}
?>

<div class="modulo">
  <!-- Título del módulo -->
  <h2 class="titulo-modulo">GESTIÓN DE DOMICILIOS</h2>
  <!-- Botón para agregar un nuevo domicilio -->
  <button class="btn-agregar" data-page="/postresdemama/views/admin/domicilios/agregar_domicilio.php">➕ Agregar Domicilio</button>

  <!-- Formulario de filtros para buscar domicilios -->
  <form id="formFiltrosDomicilios" class="filtros">
    <!-- Filtro de fecha de domicilio -->
    <input type="date" name="fecha" value="<?= $_GET['fecha'] ?? '' ?>">
    <!-- Filtro de nombre de usuario -->
    <input type="text" name="usuario" placeholder="👤 Usuario" value="<?= $_GET['usuario'] ?? '' ?>">
    <!-- Filtro de método de pago -->
    <input type="text" name="metodo_pago" placeholder="💳 Método de pago" value="<?= $_GET['metodo_pago'] ?? '' ?>">
    <!-- Botón para aplicar los filtros -->
    <button type="submit" class="btn">Aplicar</button>
    <!-- Botón para limpiar los filtros -->
    <button type="button" class="btn" id="btnLimpiarFiltrosDomicilios">Limpiar</button>
  </form>

  <div class="tabla-modulos">
    <!-- Si no hay domicilios con los filtros aplicados, se muestra un mensaje -->
    <?php if (count($domicilios) > 0): ?>
      <!-- Si hay domicilios, se muestran en una tabla -->
      <table>
        <thead>
          <tr>
            <!-- Encabezados de la tabla -->
            <th>ID</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Método de Pago</th>
            <th>Usuario</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <!-- Se recorre el arreglo de domicilios y se muestran en las filas de la tabla -->
          <?php foreach ($domicilios as $dom): ?>
          <tr>
            <!-- Datos de cada domicilio -->
            <td><?= $dom['id_domicilio'] ?></td>
            <td><?= htmlspecialchars($dom['fecha_domicilio']) ?></td>
            <td><?= htmlspecialchars($dom['hora_domicilio']) ?></td>
            <td><?= htmlspecialchars($dom['metodo_pago']) ?></td>
            <td><?= htmlspecialchars($dom['nom_usuario']) ?></td>
            <td>
              <!-- Botón para editar el domicilio -->
              <button class="btn-editar" data-page="/postresdemama/views/admin/domicilios/editar_domicilio.php?id=<?= $dom['id_domicilio'] ?>">✏️</button>
              <!-- Botón para eliminar el domicilio, invoca la función eliminarDomicilio -->
              <button class="btn-eliminar" onclick="eliminarDomicilio(<?= $dom['id_domicilio'] ?>)">🗑️</button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <!-- Si no se encuentran domicilios, se muestra un mensaje -->
      <tr>
        <td colspan="6">⚠️ No se encontraron domicilios con los filtros aplicados</td>
      </tr>
    <?php endif; ?>
  </div>
</div>

<!-- Botón para volver a la página anterior -->
<button class="btn volver nav-link" data-page="/postresdemama/views/admin/modulos.php">Volver</button>


