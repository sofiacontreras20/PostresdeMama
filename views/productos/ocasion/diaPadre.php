<?php
// Incluimos la conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Definimos el ID de la categoría "Día del Padre"
$id_categoria_diaPadre = 7;

// Preparamos la consulta para obtener los productos de esta categoría
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta pasando el parámetro de la categoría
$stmt->execute([':cat' => $id_categoria_diaPadre]);

// Obtenemos todos los productos como arreglo asociativo
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Contenedor donde se mostrarán los productos -->
<div class="contenedor-productos">
  <?php if ($productos): ?>
    <!-- Si existen productos, recorremos cada uno para mostrarlo -->
    <?php foreach ($productos as $p): ?>
      <div class="producto">
        <!-- Mostramos la imagen del producto, escapando caracteres especiales -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>"
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>"
        >
        <!-- Nombre del producto protegido contra código malicioso -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Precio formateado sin decimales y con separadores de miles -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <h4>Porción</h4>
        <!-- Botón para "Comprar ahora" que incluye atributos data-* con info del producto -->
        <a href="#"
           class="btn btn-pedir"
           data-id="<?php echo $p['id_producto']; ?>"
           data-nombre="<?php echo htmlspecialchars($p['nom_producto']); ?>"
           data-precio="<?php echo $p['precio_producto']; ?>"
           data-imagen="<?php echo htmlspecialchars($p['imagen']); ?>"
           data-descripcion="<?php echo htmlspecialchars($p['descrip_producto']); ?>">
          Comprar ahora
        </a>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <!-- Si no hay productos en la categoría mostramos este mensaje -->
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>


