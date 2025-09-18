<?php
// Incluimos el archivo de conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';


// Definimos la categoría de productos (en este caso, comida salada con ID = 4)
$id_categoria_comidasSal = 4;

// Preparamos la consulta SQL para obtener productos de la categoría especificada
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta pasando el ID de la categoría como parámetro
$stmt->execute([':cat' => $id_categoria_comidasSal]);

// Fetch todas las filas de la consulta y las almacenamos en el array $productos
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="contenedor-productos">
  <?php if ($productos): // Si hay productos en la categoría ?>
    <?php foreach ($productos as $p): // Recorremos todos los productos ?>
      <div class="producto">
        <!-- Mostramos la imagen del producto -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>"
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>"
        >
        <!-- Nombre del producto -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Precio del producto formateado -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <!-- Título de la porción -->
        <h4>Porción</h4>
        <!-- Botón para comprar el producto, pasando datos del producto como atributos data- -->
        <a href="#"
          class="btn btn-pedir"
          data-id="<?php echo $p['id_producto']; ?>"
          data-nombre="<?php echo htmlspecialchars($p['nom_producto']); ?>"
          data-precio="<?php echo $p['precio_producto']; ?>"
          data-imagen="<?php echo htmlspecialchars($p['imagen']); ?>"
          data-descripcion="<?php echo htmlspecialchars($p['descrip_producto']); ?>"
        >
          Comprar ahora
        </a>
      </div>
    <?php endforeach; ?>
  <?php else: // Si no hay productos ?>
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>





