<?php
// Incluimos la conexión a la base de datos
require_once __DIR__ . '/../../../models/conexion.php';

// Definimos el ID de la categoría "Grado" (por ejemplo, graduaciones)
$id_categoria_grado = 13;

// Preparamos la consulta para obtener todos los productos que pertenezcan a la categoría indicada
$stmt = $conexion->prepare("
  SELECT id_producto, nom_producto, precio_producto, imagen, descrip_producto
  FROM producto
  WHERE id_categoria_produc = :cat
  ORDER BY nom_producto
");

// Ejecutamos la consulta, pasando el ID de la categoría como parámetro
$stmt->execute([':cat' => $id_categoria_grado]);

// Obtenemos todos los productos resultantes en un arreglo asociativo
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Contenedor principal donde se mostrarán los productos -->
<div class="contenedor-productos">
  <?php if ($productos): ?>
    <!-- Si hay productos, recorremos cada uno para mostrarlo en pantalla -->
    <?php foreach ($productos as $p): ?>
      <div class="producto">
        <!-- Imagen del producto con atributos alt y src escapados para seguridad -->
        <img
          src="<?php echo htmlspecialchars($p['imagen']); ?>"
          alt="<?php echo htmlspecialchars($p['nom_producto']); ?>"
        >
        <!-- Nombre del producto protegido contra inyección de código -->
        <h3><?php echo htmlspecialchars($p['nom_producto']); ?></h3>
        <!-- Precio del producto formateado sin decimales y con puntos como separadores de miles -->
        <p>$<?php echo number_format((float)$p['precio_producto'], 0, ',', '.'); ?></p>
        <h4>Porción</h4>
        <!-- Botón o enlace para "Comprar ahora" con datos del producto para ser usados en JS -->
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
    <!-- Si no hay productos en esta categoría mostramos este mensaje -->
    <p>No hay productos en esta categoría.</p>
  <?php endif; ?>
</div>


