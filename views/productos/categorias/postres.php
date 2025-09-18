<?php
// Incluimos el archivo de conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';


// Definimos el ID de la categoría "postres", en este caso 1.
$id_categoria_postres = 1;

// Preparamos la consulta SQL para obtener los productos de la categoría "postres"
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta pasando el ID de la categoría como parámetro
$stmt->execute([':cat' => $id_categoria_postres]);

// Fetch todos los productos de la categoría "postres" y los almacenamos en la variable $productos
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
        <!-- Precio del producto formateado como moneda -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <!-- Título "Porción" -->
        <h4>Porción</h4>
        <!-- Botón de compra con varios atributos de datos -->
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
  <?php else: // Si no hay productos en la categoría ?>
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>




