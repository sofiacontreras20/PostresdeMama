<?php
// Se incluye el archivo de conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';


// Se define el ID de la categoría de tortas (ID 2)
$id_categoria_tortas = 2;

// Preparamos la consulta SQL para obtener los productos de la categoría de tortas
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");
// Ejecutamos la consulta pasando el ID de la categoría como parámetro
$stmt->execute([':cat' => $id_categoria_tortas]);
// Obtenemos los resultados de la consulta en un array asociativo
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="contenedor-productos">
  <?php if ($productos): ?> <!-- Si hay productos en la categoría, muestra los productos -->
    <?php foreach ($productos as $p): ?> <!-- Itera sobre cada producto -->
      <div class="producto">
        <!-- Mostrar la imagen del producto -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>" <!-- Usamos htmlspecialchars para evitar inyecciones de código -->
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>" <!-- Descripción alternativa de la imagen -->
        >
        <!-- Mostrar el nombre del producto -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Mostrar el precio del producto, formateado con un separador de miles -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <!-- Mostrar la etiqueta 'Porción' -->
        <h4>Porción</h4>
        <!-- Botón para comprar el producto, pasando los datos del producto con atributos data-* -->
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
  <?php else: ?> <!-- Si no hay productos, muestra el mensaje -->
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>





