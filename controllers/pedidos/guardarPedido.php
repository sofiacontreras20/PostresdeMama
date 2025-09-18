<?php
require_once __DIR__ . "/../../config.php"; 
require_once BASE_PATH . "models/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    session_start();

    $id_usuario = $_SESSION['usuario']['id'] ?? null;
    if (!$id_usuario) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Debes iniciar sesión para realizar el pedido"
        ]);
        exit;
    }

    // Validar método de pago
    $id_metodo_pago = intval($_POST['id_metodo_pago'] ?? 0);
    if ($id_metodo_pago < 1 || $id_metodo_pago > 4) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Método de pago inválido"
        ]);
        exit;
    }

    // Recuperar carrito
    $productos = $_SESSION['carrito'] ?? [];
    if (empty($productos)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "El carrito está vacío, no se puede guardar el pedido"
        ]);
        exit;
    }

    // Construir descripción del pedido
    $items = [];
    $total = 0;
    foreach ($productos as $p) {
        $items[] = "{$p['nombre']} x{$p['cantidad']}";
        $total += $p['precio'] * $p['cantidad'];
    }

    $descrip = implode("\n", $items);

    $observaciones = trim($_POST['observaciones'] ?? "");
    if ($observaciones) {
        $descrip .= "\nIndicaciones: $observaciones";
    }

    try {
        $sql = "INSERT INTO pedido (id_metodo_pago, id_usuario, descrip_pedido, precio_pedido)
                VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $ok = $stmt->execute([$id_metodo_pago, $id_usuario, $descrip, $total]);

        // Vaciar carrito de la sesión
        unset($_SESSION['carrito']);

        echo json_encode([
            "success" => $ok,
            "mensaje" => $ok ? "Pedido guardado correctamente" : "No se pudo guardar el pedido"
        ]);
    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Error en la BD: " . $e->getMessage()
        ]);
    }
}



