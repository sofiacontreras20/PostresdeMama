<?php
// Inicia la sesión si no ha sido iniciada aún
session_start();
require_once __DIR__ . '/../../../models/conexion.php';


try {
  // Arreglo donde almacenaremos las condiciones de la consulta
  $where = [];
  // Arreglo para almacenar los parámetros que se pasarán a la consulta SQL
  $params = [];

  // Si el campo 'usuario' está presente en los parámetros GET
  if (!empty($_GET['usuario'])) {
    $where[] = "u.nom_usuario LIKE ?";  // Agrega una condición para buscar por nombre de usuario
    $params[] = "%" . $_GET['usuario'] . "%";  // El valor es lo que se pasa como parámetro para la búsqueda
  }

  // Si el campo 'descripcion' está presente en los parámetros GET
  if (!empty($_GET['descripcion'])) {
    $where[] = "v.descrip_venta LIKE ?";  // Agrega una condición para buscar por descripción de venta
    $params[] = "%" . $_GET['descripcion'] . "%";  // El valor es lo que se pasa como parámetro para la búsqueda
  }

  // Si el campo 'estado' está presente en los parámetros GET
  if (!empty($_GET['estado'])) {
    $where[] = "v.estado_venta = ?";  // Agrega una condición para buscar por estado de la venta
    $params[] = $_GET['estado'];  // El valor es lo que se pasa como parámetro para el estado
  }

  // Si el campo 'fecha' está presente en los parámetros GET
  if (!empty($_GET['fecha'])) {
    $where[] = "v.fecha_venta = ?";  // Agrega una condición para buscar por fecha de la venta
    $params[] = $_GET['fecha'];  // El valor es lo que se pasa como parámetro para la fecha
  }

  // Si el campo 'total_min' está presente en los parámetros GET
  if (!empty($_GET['total_min'])) {
    $where[] = "v.total_venta >= ?";  // Agrega una condición para filtrar por total de venta mínimo
    $params[] = $_GET['total_min'];  // El valor es lo que se pasa como parámetro para el total mínimo
  }

  // Si el campo 'total_max' está presente en los parámetros GET
  if (!empty($_GET['total_max'])) {
    $where[] = "v.total_venta <= ?";  // Agrega una condición para filtrar por total de venta máximo
    $params[] = $_GET['total_max'];  // El valor es lo que se pasa como parámetro para el total máximo
  }

  // Consulta SQL para obtener ventas y sus detalles asociados a un usuario
  $sql = "SELECT v.id_venta, u.nom_usuario, v.descrip_venta, v.total_venta, 
                 v.fecha_venta, v.estado_venta
          FROM venta v
          JOIN usuario u ON v.id_usuario = u.id_usuario";

  // Si hay condiciones (filtros), se agregan al SQL
  if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
  }

  // Prepara la consulta con los parámetros de búsqueda
  $stmt = $conexion->prepare($sql);
  $stmt->execute($params);  // Ejecuta la consulta con los parámetros definidos
  // Obtiene todas las ventas que cumplen con los filtros
  $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  // Si hay un error en la consulta, se muestra un mensaje y se detiene el script
  echo "Error al consultar ventas: " . $e->getMessage();
  exit();
}
?>

<div class="modulo">
  <h2 class="titulo-modulo">GESTIÓN DE VENTAS</h2>
  <!-- Botón para agregar una nueva venta -->
  <button class="btn-agregar" data-page="/postresdemama/views/admin/ventas/agregar_venta.php">➕ Agregar Venta</button>

  <!-- Filtros de búsqueda de ventas -->
  <form id="formFiltrosVentas" class="filtros">
    <!-- Campo para buscar por nombre de usuario -->
    <input type="text" name="usuario" placeholder="👤 Usuario" value="<?= $_GET['usuario'] ?? '' ?>">
    <!-- Campo para buscar por descripción de la venta -->
    <input type="text" name="descripcion" placeholder="📋 Descripción" value="<?= $_GET['descripcion'] ?? '' ?>">
    <!-- Campo para seleccionar la fecha de la venta -->
    <input type="date" name="fecha" value="<?= $_GET['fecha'] ?? '' ?>">
    <!-- Campo para seleccionar el estado de la venta -->
    <select name="estado">
      <option value="">📌 Estado</option>
      <option value="Pendiente" <?= (($_GET['estado'] ?? '') === "Pendiente") ? "selected" : "" ?>>Pendiente</option>
      <option value="Pagado" <?= (($_GET['estado'] ?? '') === "Pagado") ? "selected" : "" ?>>Pagado</option>
      <option value="Cancelado" <?= (($_GET['estado'] ?? '') === "Cancelado") ? "selected" : "" ?>>Cancelado</option>
    </select>
    <!-- Campo para buscar por total mínimo de la venta -->
    <input type="number" name="total_min" placeholder="💰 Total mínimo" value="<?= $_GET['total_min'] ?? '' ?>">
    <!-- Campo para buscar por total máximo de la venta -->
    <input type="number" name="total_max" placeholder="💰 Total máximo" value="<?= $_GET['total_max'] ?? '' ?>">
    <!-- Botón para aplicar los filtros -->
    <button type="submit" class="btn">Aplicar</button>
    <!-- Botón para limpiar los filtros -->
    <button type="button" class="btn" id="btnLimpiarFiltrosVentas">Limpiar</button>
  </form>

  <div class="tabla-modulos">
    <?php if (count($ventas) === 0): ?>
      <!-- Mensaje si no hay ventas que coincidan con los filtros -->
      <p>⚠️ No hay ventas con los filtros aplicados.</p>
    <?php else: ?>
    <!-- Tabla con los resultados de las ventas -->
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Usuario</th>
          <th>Descripción</th>
          <th>Total</th>
          <th>Fecha</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <!-- Mostrar las ventas filtradas -->
        <?php foreach ($ventas as $venta): ?>
        <tr>
          <td><?= $venta['id_venta'] ?></td>
          <td><?= htmlspecialchars($venta['nom_usuario']) ?></td>
          <td><?= htmlspecialchars($venta['descrip_venta']) ?></td>
          <td>$<?= number_format($venta['total_venta'], 0, ',', '.') ?></td>
          <td><?= htmlspecialchars($venta['fecha_venta']) ?></td>
          <td><?= htmlspecialchars($venta['estado_venta']) ?></td>
          <td>
            <!-- Botón para editar la venta -->
            <button class="btn-editar" data-page="/postresdemama/views/admin/ventas/editar_venta.php?id=<?= $venta['id_venta'] ?>">✏️</button>
            <!-- Botón para eliminar la venta -->
            <button class="btn-eliminar" onclick="eliminarVenta(<?= $venta['id_venta'] ?>)">🗑️</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<!-- Botón para volver al módulo principal -->
<button class="btn volver nav-link" data-page="/postresdemama/views/admin/modulos.php">Volver</button>


