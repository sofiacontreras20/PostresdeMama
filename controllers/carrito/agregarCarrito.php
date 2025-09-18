<?php
// postresdemama/controllers/carrito/agregarCarrito.php

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../models/conexion.php';

if (!isset($_POST['id'])) {
    echo json_encode(["ok" => false, "mensaje" => "Producto no especificado"]);
    exit;
}

$id = (int) $_POST['id'];
$cantidad = isset($_POST['cantidad']) ? max(1, (int) $_POST['cantidad']) : 1;

// Obtener producto de la BD
$stmt = $conexion->prepare("
    SELECT id_producto, nom_producto, precio_producto, imagen 
    FROM producto 
    WHERE id_producto = :id
");
$stmt->execute([':id' => $id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    echo json_encode(["ok" => false, "mensaje" => "Producto no encontrado"]);
    exit;
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Si ya existe en el carrito, REEMPLAZAR cantidad
$_SESSION['carrito'][$id] = [
    "id"      => $producto['id_producto'],
    "nombre"  => $producto['nom_producto'],
    "precio"  => $producto['precio_producto'],
    "imagen"  => $producto['imagen'],
    "cantidad"=> $cantidad
];

// Devolver respuesta
ob_clean();
echo json_encode([
    "ok" => true,
    "mensaje" => "Producto agregado al carrito",
    "carrito" => $_SESSION['carrito']
]);
exit;




