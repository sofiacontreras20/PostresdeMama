<?php
// Inicia la sesión si aún no se ha iniciado
session_start();
// Incluye la conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';


try {
  // Inicializa los arreglos para los filtros y los parámetros
  $where = [];
  $params = [];

  // Si se recibe un nombre de usuario en la URL, se agrega un filtro para buscar el usuario por nombre
  if (!empty($_GET['usuario'])) {
    $where[] = "u.nom_usuario LIKE ?";  // Filtra por nombre de usuario
    $params[] = "%" . $_GET['usuario'] . "%";  // Agrega el valor del nombre con comodines para búsqueda parcial
  }

  // Si se recibe un método de pago en la URL, se agrega un filtro para buscar por método de pago
  if (!empty($_GET['metodo_pago'])) {
    $where[] = "m.metodo_pago LIKE ?";  // Filtra por método de pago
    $params[] = "%" . $_GET['metodo_pago'] . "%";  // Agrega el valor del método de pago con comodines para búsqueda parcial
  }

  // Si se recibe una descripción de pedido en la URL, se agrega un filtro para buscar por descripción
  if (!empty($_GET['descripcion'])) {
    $where[] = "p.descrip_pedido LIKE ?";  // Filtra por la descripción del pedido
    $params[] = "%" . $_GET['descripcion'] . "%";  // Agrega el valor de la descripción con comodines para búsqueda parcial
  }

  // Si se recibe un precio mínimo en la URL, se agrega un filtro para los pedidos con precio mayor o igual al mínimo
  if (!empty($_GET['precio_min'])) {
    $where[] = "p.precio_pedido >= ?";  // Filtra por precio mínimo
    $params[] = $_GET['precio_min'];  // Agrega el valor del precio mínimo
  }

  // Si se recibe un precio máximo en la URL, se agrega un filtro para los pedidos con precio menor o igual al máximo
  if (!empty($_GET['precio_max'])) {
    $where[] = "p.precio_pedido <= ?";  // Filtra por precio máximo
    $params[] = $_GET['precio_max'];  // Agrega el valor del precio máximo
  }

  // Consulta base para obtener los pedidos, incluyendo usuario y método de pago
  $sql = "SELECT p.id_pedido, u.nom_usuario, m.metodo_pago, p.descrip_pedido, p.precio_pedido
          FROM pedido p
          JOIN usuario u ON p.id_usuario = u.id_usuario
          JOIN metodo_pago m ON p.id_metodo_pago = m.id_metodo_pago";

  // Si se han agregado filtros, los incorpora a la consulta
  if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);  // Los filtros se combinan con "AND"
  }

  // Prepara la consulta SQL para ejecutar
  $stmt = $conexion->prepare($sql);
  $stmt->execute($params);  // Ejecuta la consulta con los parámetros filtrados
  // Obtiene los resultados de la consulta
  $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  // Si ocurre un error en la consulta, se muestra un mensaje de error
  echo "Error al consultar pedidos: " . $e->getMessage();
  exit();  // Detiene el script si hay error
}
?>

<div class="modulo">
  <!-- Título del módulo -->
  <h2 class="titulo-modulo">GESTIÓN DE PEDIDOS</h2>
  <!-- Botón para agregar un nuevo pedido -->
  <button class="btn-agregar" data-page="/postresdemama/views/admin/pedidos/agregar_pedido.php">➕ Agregar Pedido</button>

  <!-- Formulario de filtros para buscar pedidos -->
  <form id="formFiltrosPedidos" class="filtros">
    <!-- Campo de búsqueda para filtrar por nombre de usuario -->
    <input type="text" name="usuario" placeholder="👤 Usuario" value="<?= $_GET['usuario'] ?? '' ?>">
    <!-- Campo de búsqueda para filtrar por método de pago -->
    <input type="text" name="metodo_pago" placeholder="💳 Método de Pago" value="<?= $_GET['metodo_pago'] ?? '' ?>">
    <!-- Campo de búsqueda para filtrar por descripción de pedido -->
    <input type="text" name="descripcion" placeholder="📋 Descripción" value="<?= $_GET['descripcion'] ?? '' ?>">
    <!-- Campo de búsqueda para filtrar por precio mínimo -->
    <input type="number" name="precio_min" placeholder="💰 Precio mínimo" value="<?= $_GET['precio_min'] ?? '' ?>">
    <!-- Campo de búsqueda para filtrar por precio máximo -->
    <input type="number" name="precio_max" placeholder="💰 Precio máximo" value="<?= $_GET['precio_max'] ?? '' ?>">
    <!-- Botón para aplicar los filtros -->
    <button type="submit" class="btn">Aplicar</button>
    <!-- Botón para limpiar los filtros -->
    <button type="button" class="btn" id="btnLimpiarFiltrosPedidos">Limpiar</button>
  </form>

  <div class="tabla-modulos">
    <!-- Si no se encuentran pedidos con los filtros aplicados, se muestra un mensaje -->
    <?php if (count($pedidos) === 0): ?>
      <p>⚠️ No hay pedidos con los filtros aplicados.</p>
    <?php else: ?>
    <!-- Si hay pedidos, se muestran en una tabla -->
    <table>
      <thead>
        <tr>
          <!-- Encabezados de la tabla -->
          <th>ID</th>
          <th>Usuario</th>
          <th>Método de Pago</th>
          <th>Descripción</th>
          <th>Precio</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <!-- Se recorre el arreglo de pedidos y se muestran en las filas de la tabla -->
        <?php foreach ($pedidos as $pedido): ?>
        <tr>
          <!-- Datos de cada pedido -->
          <td><?= $pedido['id_pedido'] ?></td>
          <td><?= htmlspecialchars($pedido['nom_usuario']) ?></td>
          <td><?= htmlspecialchars($pedido['metodo_pago']) ?></td>
          <td><?= htmlspecialchars($pedido['descrip_pedido']) ?></td>
          <td>$<?= number_format($pedido['precio_pedido'], 0, ',', '.') ?></td>
          <td>
            <!-- Botón para editar el pedido -->
            <button class="btn-editar" data-page="/postresdemama/views/admin/pedidos/editar_pedido.php?id=<?= $pedido['id_pedido'] ?>">✏️</button>
            <!-- Botón para eliminar el pedido, invoca la función eliminarPedido -->
            <button class="btn-eliminar" onclick="eliminarPedido(<?= $pedido['id_pedido'] ?>)">🗑️</button>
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

