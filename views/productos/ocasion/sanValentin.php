<?php
// Incluimos la conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Definimos el ID de la categoría "San Valentín"
$id_categoria_sanValentin = 15;

// Preparamos la consulta SQL para obtener los productos que pertenecen a esta categoría
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta pasando el ID de la categoría como parámetro
$stmt->execute([':cat' => $id_categoria_sanValentin]);

// Obtenemos todos los productos como un arreglo asociativo
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Contenedor donde mostraremos los productos -->
<div class="contenedor-productos">
  <?php if ($productos): ?>
    <!-- Si hay productos, recorremos cada uno para mostrarlo -->
    <?php foreach ($productos as $p): ?>
      <div class="producto">
        <!-- Imagen del producto, con htmlspecialchars para evitar problemas de seguridad -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>"
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>"
        >
        <!-- Nombre del producto -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Precio del producto, formateado sin decimales -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <h4>Porción</h4>
        <!-- Botón para comprar que contiene atributos data- para pasar información del producto a JavaScript -->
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
    <!-- Mensaje si no hay productos en esta categoría -->
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>


