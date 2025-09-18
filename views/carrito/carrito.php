<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$carrito = $_SESSION['carrito'] ?? [];
?>

<div id="mainContent" class="carrito">
  <h2>🛒 Tu carrito</h2>
  
  <?php if (empty($carrito)): ?>
    <p>Tu carrito está vacío.</p>
  <?php else: ?>
    <table class="tabla-carrito">
      <thead>
        <tr>
          <th>Imagen</th>
          <th>Producto</th>
          <th>Precio</th>
          <th>Cantidad</th>
          <th>Total</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php $granTotal = 0; ?>
        <?php foreach ($carrito as $item): ?>
          <?php
            $total = $item['precio'] * $item['cantidad'];
            $granTotal += $total;
          ?>
          <tr>
            <td><img src="<?php echo htmlspecialchars($item['imagen']); ?>" width="60"></td>
            <td><?php echo htmlspecialchars($item['nombre']); ?></td>
            <td>$<?php echo number_format($item['precio'],0,',','.'); ?></td>
            <td>
              <input type="number" class="input-cantidad" data-id="<?php echo $item['id']; ?>" 
                     value="<?php echo $item['cantidad']; ?>" min="1" style="width:60px;">
            </td>
            <td>$<?php echo number_format($total,0,',','.'); ?></td>
            <td>
              <button class="btn-eliminar" data-id="<?php echo $item['id']; ?>">❌</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="4" style="text-align:right"><strong>Total:</strong></td>
          <td colspan="2"><strong>$<?php echo number_format($granTotal,0,',','.'); ?></strong></td>
        </tr>
      </tfoot>
    </table>

    <div class="acciones-carrito">
      <button id="btn-seguir-comprando" class="btn btn-seguir-comprando">🛍️ Seguir comprando</button>
    </div>

    <div style="text-align:center; margin-top:20px;">
      <button id="btnProcederPago" class="btn btn-pagar">💳 Proceder al pago</button>
    </div>
  <?php endif; ?>
</div>

<script>
let carrito = <?php echo json_encode($_SESSION['carrito'] ?? []); ?>;
</script>



