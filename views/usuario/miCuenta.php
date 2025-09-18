<?php
if (session_status() === PHP_SESSION_NONE) session_start(); // Inicia la sesión si no está activa aún
require_once __DIR__ . '/../../models/conexion.php';// Incluye el archivo de conexión a la base de datos

// Validar que el usuario esté logueado
if (!isset($_SESSION['usuario'])) { // Si no hay sesión de usuario, redirige
    echo "<p>⚠️ Debes iniciar sesión para acceder a esta página.</p>";
    exit;
}

$id_usuario = $_SESSION['usuario']['id']; // Obtiene el ID del usuario logueado desde la sesión

// Traer datos del usuario desde la base de datos
$sql = "SELECT * FROM usuario WHERE id_usuario = ?"; // Consulta SQL para obtener los datos del usuario
$stmt = $conexion->prepare($sql); // Prepara la consulta SQL
$stmt->execute([$id_usuario]); // Ejecuta la consulta con el ID del usuario
$usuario = $stmt->fetch(PDO::FETCH_ASSOC); // Obtiene los resultados como un array asociativo
?>

<div class="cuenta-wrapper">
    <!-- Columna izquierda: formulario -->
    <div class="cuenta-container">
        <h2>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>.</h2> <!-- Muestra el nombre del usuario logueado -->
        <p>Edita tus datos de cuenta:</p>

        <?php if (!empty($_GET['actualizado'])): ?>
            <div class="mensaje-verde">✅ Cambios guardados correctamente.</div>
        <?php endif; ?>

        <form id="formActualizarCuenta" method="POST">
            <!-- Formulario para actualizar los datos del usuario -->
            <label>Nombre de Usuario</label>
            <input type="text" name="nom_usuario" value="<?= htmlspecialchars($usuario['nom_usuario']) ?>" required>

            <label>Correo Electrónico</label>
            <input type="email" name="correo_usuario" value="<?= htmlspecialchars($usuario['correo_usuario']) ?>" required>

            <label>Teléfono</label>
            <input type="text" name="telefono_usuario" value="<?= htmlspecialchars($usuario['telefono_usuario']) ?>" required>

            <label>Ciudad</label>
            <input type="text" name="ciudad" value="<?= htmlspecialchars($usuario['ciudad']) ?>" required>

            <label>Fecha de Nacimiento</label>
            <input type="date" name="fecha_nac_usuario" value="<?= $usuario['fecha_nac_usuario'] ?>" required>

            <div class="botones">
                <button type="submit" class="btn guardar">Guardar Cambios</button> <!-- Botón para guardar cambios -->
                <button type="button" class="btn cancelar" data-page="/postresdemama/views/auth/miCuenta.php">Cancelar</button> <!-- Botón para cancelar -->
            </div>
        </form>
    </div>

    <!-- 🔑 Formulario de cambio de contraseña -->
    <div class="cuenta-container">
        <h3>Cambiar Contraseña</h3>
        <form id="formCambiarPassword" method="POST">
            <label>Contraseña Actual</label>
            <input type="password" name="contrasena_actual" required>

            <label>Nueva Contraseña</label>
            <input type="password" name="nueva_contrasena" required>

            <label>Confirmar Nueva Contraseña</label>
            <input type="password" name="confirmar_contrasena" required>

            <div class="botones">
                <button type="submit" class="btn guardar">Actualizar Contraseña</button> <!-- Botón para cambiar la contraseña -->
            </div>
        </form>
    </div>

    <!-- Columna derecha: historial de compras -->
    <div class="historial-container">
        <h3>Historial de Compras</h3>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Descripción</th>
                    <th>Total</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Trae el historial de compras del usuario
                $sqlVentas = "SELECT fecha_venta, descrip_venta, total_venta, estado_venta 
                              FROM venta 
                              WHERE id_usuario = ? 
                              ORDER BY fecha_venta DESC"; // Consulta para obtener las compras del usuario
                $stmtVentas = $conexion->prepare($sqlVentas); // Prepara la consulta de ventas
                $stmtVentas->execute([$id_usuario]); // Ejecuta la consulta con el ID del usuario

                // Verifica si el usuario tiene compras
                if ($stmtVentas->rowCount() > 0) {
                    // Si tiene compras, las muestra en una tabla
                    while ($venta = $stmtVentas->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($venta['fecha_venta']) . "</td>"; // Muestra la fecha de la venta
                        echo "<td>" . htmlspecialchars($venta['descrip_venta']) . "</td>"; // Muestra la descripción de la venta
                        echo "<td>$" . number_format($venta['total_venta'], 2) . "</td>"; // Muestra el total de la venta formateado como moneda
                        echo "<td>" . htmlspecialchars($venta['estado_venta']) . "</td>"; // Muestra el estado de la venta
                        echo "</tr>";
                    }
                } else {
                    // Si no hay compras, muestra un mensaje
                    echo "<tr><td colspan='4'>No hay compras registradas.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Enlace para seguir el pedido -->
        <a href="#" class="nav-link btn" data-page="/postresdemama/views/auth/seguimiento.php">📦 Seguimiento del Pedido</a>
    </div>
</div>




