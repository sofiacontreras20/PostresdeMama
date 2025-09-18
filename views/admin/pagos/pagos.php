<?php
// Inicia la sesión si aún no se ha iniciado
session_start();
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';


try {
  // Inicializa los arreglos para almacenar los filtros y los parámetros de la consulta
  $where = [];
  $params = [];

  // Si se pasa un filtro de usuario en la URL, se agrega a los filtros de la consulta
  if (!empty($_GET['usuario'])) {
    $where[] = "u.nom_usuario LIKE ?";  // Se filtra por el nombre del usuario
    $params[] = "%" . $_GET['usuario'] . "%";  // Se agrega el valor del nombre con comodines para búsqueda parcial
  }

  // Si se pasa un filtro de método de pago en la URL, se agrega a los filtros de la consulta
  if (!empty($_GET['metodo_pago'])) {
    $where[] = "m.metodo_pago LIKE ?";  // Se filtra por el método de pago
    $params[] = "%" . $_GET['metodo_pago'] . "%";  // Se agrega el valor del método con comodines para búsqueda parcial
  }

  // Si se pasa una fecha en la URL, se agrega a los filtros de la consulta
  if (!empty($_GET['fecha'])) {
    $where[] = "p.fecha_pago = ?";  // Se filtra por fecha de pago exacta
    $params[] = $_GET['fecha'];  // Se agrega el valor de la fecha
  }

  // Si se pasa un filtro de total mínimo en la URL, se agrega a los filtros de la consulta
  if (!empty($_GET['total_min'])) {
    $where[] = "p.total_pago >= ?";  // Se filtra por total de pago mayor o igual al valor mínimo
    $params[] = $_GET['total_min'];  // Se agrega el valor del total mínimo
  }

  // Si se pasa un filtro de total máximo en la URL, se agrega a los filtros de la consulta
  if (!empty($_GET['total_max'])) {
    $where[] = "p.total_pago <= ?";  // Se filtra por total de pago menor o igual al valor máximo
    $params[] = $_GET['total_max'];  // Se agrega el valor del total máximo
  }

  // Consulta base para obtener los pagos, incluyendo información del usuario y método de pago
  $sql = "SELECT p.id_pago, u.nom_usuario, m.metodo_pago, 
                 p.fecha_pago, p.total_pago, p.observaciones
          FROM pago p
          JOIN usuario u ON p.id_usuario = u.id_usuario
          JOIN metodo_pago m ON p.id_metodo_pago = m.id_metodo_pago";

  // Si hay filtros, se agregan a la consulta SQL
  if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);  // Los filtros se combinan con "AND"
  }

  // Prepara la consulta para ejecutarla con los parámetros
  $stmt = $conexion->prepare($sql);
  $stmt->execute($params);  // Ejecuta la consulta pasando los parámetros
  // Obtiene los resultados de la consulta
  $pagos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  // Si hay un error en la consulta, se muestra un mensaje de error y se detiene la ejecución
  echo "Error al consultar pagos: " . $e->getMessage();
  exit();  // Termina la ejecución del script en caso de error
}
?>

<div class="modulo">
  <!-- Título del módulo -->
  <h2 class="titulo-modulo">GESTIÓN DE PAGOS</h2>
  <!-- Botón para agregar un nuevo pago -->
  <button class="btn-agregar" data-page="/postresdemama/views/admin/pagos/agregar_pago.php">➕ Agregar Pago</button>

  <!-- Formulario de filtros para buscar pagos -->
  <form id="formFiltrosPagos" class="filtros">
    <!-- Campo de búsqueda para filtrar por nombre de usuario -->
    <input type="text" name="usuario" placeholder="👤 Usuario" value="<?= $_GET['usuario'] ?? '' ?>">
    <!-- Campo de búsqueda para filtrar por método de pago -->
    <input type="text" name="metodo_pago" placeholder="💳 Método de Pago" value="<?= $_GET['metodo_pago'] ?? '' ?>">
    <!-- Campo de búsqueda para filtrar por fecha de pago -->
    <input type="date" name="fecha" value="<?= $_GET['fecha'] ?? '' ?>">
    <!-- Campo de búsqueda para filtrar por total mínimo -->
    <input type="number" name="total_min" placeholder="💰 Total mínimo" value="<?= $_GET['total_min'] ?? '' ?>">
    <!-- Campo de búsqueda para filtrar por total máximo -->
    <input type="number" name="total_max" placeholder="💰 Total máximo" value="<?= $_GET['total_max'] ?? '' ?>">
    <!-- Botón para aplicar los filtros -->
    <button type="submit" class="btn">Aplicar</button>
    <!-- Botón para limpiar los filtros -->
    <button type="button" class="btn" id="btnLimpiarFiltrosPagos">Limpiar</button>
  </form>

  <div class="tabla-modulos">
    <!-- Si no hay pagos con los filtros aplicados, se muestra un mensaje -->
    <?php if (count($pagos) === 0): ?>
      <p>⚠️ No hay pagos con los filtros aplicados.</p>
    <?php else: ?>
    <!-- Si hay pagos, se muestran en una tabla -->
    <table>
      <thead>
        <tr>
          <!-- Encabezados de la tabla -->
          <th>ID</th>
          <th>Usuario</th>
          <th>Método</th>
          <th>Fecha</th>
          <th>Total</th>
          <th>Observaciones</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <!-- Se recorre el arreglo de pagos y se muestran en las filas de la tabla -->
        <?php foreach ($pagos as $pago): ?>
        <tr>
          <!-- Datos de cada pago -->
          <td><?= $pago['id_pago'] ?></td>
          <td><?= htmlspecialchars($pago['nom_usuario']) ?></td>
          <td><?= htmlspecialchars($pago['metodo_pago']) ?></td>
          <td><?= htmlspecialchars($pago['fecha_pago']) ?></td>
          <td>$<?= number_format($pago['total_pago'], 0, ',', '.') ?></td>
          <td><?= htmlspecialchars($pago['observaciones']) ?></td>
          <td>
            <!-- Botón para editar el pago -->
            <button class="btn-editar" data-page="/postresdemama/views/admin/pagos/editar_pago.php?id=<?= $pago['id_pago'] ?>">✏️</button>
            <!-- Botón para eliminar el pago, invoca la función eliminarPago -->
            <button class="btn-eliminar" onclick="eliminarPago(<?= $pago['id_pago'] ?>)">🗑️</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<!-- Botón para volver a la página anterior -->
<button class="btn volver nav-link" data-page="/postresdemama/views/admin/modulos.php">Volver</button>

