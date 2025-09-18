<?php
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';


// Definimos la categoría de productos, en este caso galletería con ID = 3
$id_categoria_galleteria = 3;

// Preparamos la consulta SQL para obtener los productos de la categoría especificada
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta pasando el ID de la categoría como parámetro
$stmt->execute([':cat' => $id_categoria_galleteria]);

// Fetch todas las filas de la consulta y las almacenamos en la variable $productos
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="contenedor-productos">
  <?php if ($productos): // Si se encontraron productos ?>
    <?php foreach ($productos as $p): // Iteramos sobre cada producto ?>
      <div class="producto">
        <!-- Mostramos la imagen del producto -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>"
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>"
        >
        <!-- Nombre del producto -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Precio del producto, formateado como moneda -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <!-- Título "Porción" -->
        <h4>Porción</h4>
        <!-- Botón para comprar el producto, contiene atributos de datos para usar con JavaScript -->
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
  <?php else: // Si no se encontraron productos ?>
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>


