<?php
// postresdemama/controllers/carrito/actualizarCarrito.php

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['id'], $_POST['cantidad'])) {
    $id = (int) $_POST['id'];
    $cantidad = max(1, (int) $_POST['cantidad']);

    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad'] = $cantidad;
    }
}

// 👇 en lugar de JSON, devuelvo el HTML del carrito
require_once __DIR__ . "/../../config.php";
include BASE_PATH . "views/carrito/carrito.php";
exit;




