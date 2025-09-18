<?php
// Incluye la conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Definimos el ID de la categoría Bodas (10)
$id_categoria_bodas = 10;

// Preparamos la consulta para obtener productos de la categoría Bodas
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta pasando el parámetro con el id de categoría
$stmt->execute([':cat' => $id_categoria_bodas]);
// Obtenemos todos los productos como un arreglo asociativo
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Contenedor principal para mostrar los productos -->
<div class="contenedor-productos">
  <?php if ($productos): ?>
    <!-- Si hay productos, recorremos cada uno para mostrarlo -->
    <?php foreach ($productos as $p): ?>
      <div class="producto">
        <!-- Imagen del producto con escape para evitar problemas de seguridad -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>"
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>"
        >
        <!-- Nombre del producto -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Precio formateado sin decimales, con coma como separador -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <h4>Porción</h4>
        <!-- Botón para comprar, con atributos data-* para usar en JavaScript -->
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


