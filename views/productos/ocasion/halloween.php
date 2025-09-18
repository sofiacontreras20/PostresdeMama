<?php
// Incluimos la conexión a la base de datos para poder hacer consultas
require_once __DIR__ . '/../../../models/conexion.php';

// Definimos la categoría "Halloween" con su ID correspondiente (8)
$id_categoria_halloween = 8;

// Preparamos la consulta para obtener todos los productos que pertenecen a la categoría Halloween
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta pasando el parámetro de categoría para filtrar productos
$stmt->execute([':cat' => $id_categoria_halloween]);

// Guardamos todos los productos obtenidos en un arreglo asociativo
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Contenedor principal donde se mostrarán los productos -->
<div class="contenedor-productos">
  <?php if ($productos): ?>
    <!-- Si existen productos, recorremos cada uno para mostrar su información -->
    <?php foreach ($productos as $p): ?>
      <div class="producto">
        <!-- Mostramos la imagen del producto, escapando para evitar inyección -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>"
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>"
        >
        <!-- Nombre del producto, protegido contra XSS -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Precio formateado sin decimales y con punto como separador de miles -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <h4>Porción</h4>
        <!-- Botón o enlace para comprar, con datos almacenados en atributos data- para usar en JavaScript -->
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
    <!-- Mensaje para cuando no hay productos en la categoría -->
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>

