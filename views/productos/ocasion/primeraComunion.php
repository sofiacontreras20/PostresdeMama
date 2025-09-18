<?php
// Incluimos la conexión a la base de datos para poder hacer consultas
require_once __DIR__ . '/../../../models/conexion.php';

// Definimos la categoría "Primera Comunión" con su ID correspondiente (14)
$id_categoria_primeraComunion = 14;

// Preparamos la consulta para obtener todos los productos que pertenecen a la categoría Primera Comunión
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta pasando el parámetro para filtrar productos por la categoría Primera Comunión
$stmt->execute([':cat' => $id_categoria_primeraComunion]);

// Obtenemos todos los productos resultantes en un arreglo asociativo
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Contenedor principal para mostrar los productos -->
<div class="contenedor-productos">
  <?php if ($productos): ?>
    <!-- Si hay productos, recorremos cada uno para mostrar su información -->
    <?php foreach ($productos as $p): ?>
      <div class="producto">
        <!-- Mostramos la imagen del producto, usando htmlspecialchars para evitar ataques XSS -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>"
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>"
        >
        <!-- Nombre del producto, escapado para seguridad -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Precio formateado sin decimales y con separadores adecuados -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <h4>Porción</h4>
        <!-- Botón o enlace para comprar el producto, con atributos data- para usar en JavaScript -->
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
    <!-- Mensaje que se muestra si no hay productos en esta categoría -->
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>


