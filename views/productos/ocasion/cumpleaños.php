<?php
// Incluimos el archivo de conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Definimos el ID de la categoría Cumpleaños
$id_categoria_cumpleaños = 9;

// Preparamos una consulta para obtener los productos que pertenecen a la categoría Cumpleaños
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta pasando el parámetro con el id de categoría
$stmt->execute([':cat' => $id_categoria_cumpleaños]);

// Obtenemos todos los resultados como un arreglo asociativo
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Contenedor principal donde se mostrarán los productos -->
<div class="contenedor-productos">
  <?php if ($productos): ?>
    <!-- Si existen productos en la categoría -->
    <?php foreach ($productos as $p): ?>
      <!-- Cada producto se representa dentro de un div con clase 'producto' -->
      <div class="producto">
        <!-- Mostramos la imagen del producto con su nombre como texto alternativo (alt) -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>"
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>"
        >
        <!-- Nombre del producto, protegido contra inyección de HTML con htmlspecialchars -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Precio del producto, formateado para mostrar sin decimales y con separadores -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <h4>Porción</h4>
        <!-- Botón "Comprar ahora" que no lleva a ninguna parte (href="#"), pero tiene atributos data-*
             para usar con JavaScript, como id, nombre, precio, imagen y descripción -->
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
    <!-- Si no hay productos en esta categoría, mostramos un mensaje informativo -->
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>

