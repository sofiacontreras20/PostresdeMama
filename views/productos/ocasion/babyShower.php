<?php
// Incluye la conexión a la base de datos (ruta relativa)
require_once __DIR__ . '/../../../models/conexion.php';

// Definimos el ID de la categoría Baby Shower (11)
$id_categoria_babyShower = 11;

// Preparamos la consulta para obtener productos que pertenezcan a la categoría Baby Shower
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta pasando el parámetro de categoría
$stmt->execute([':cat' => $id_categoria_babyShower]);
// Obtenemos todos los resultados en un arreglo asociativo
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Contenedor principal donde se mostrarán los productos -->
<div class="contenedor-productos">
  <!-- Verificamos si hay productos -->
  <?php if ($productos): ?>
    <!-- Recorremos cada producto para mostrarlo -->
    <?php foreach ($productos as $p): ?>
      <div class="producto">
        <!-- Imagen del producto, con protección contra caracteres especiales -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>"
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>"
        >
        <!-- Nombre del producto -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Precio del producto, formateado sin decimales y con coma como separador -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <h4>Porción</h4>
        <!-- Botón para comprar, con atributos data-* para usar en JavaScript (ej: agregar al carrito) -->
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
    <!-- Si no hay productos, mostramos mensaje -->
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>


