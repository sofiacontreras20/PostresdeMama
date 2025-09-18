<?php
// Inicia la sesión para poder acceder al carrito almacenado en $_SESSION
session_start();

// Verifica si se ha enviado un 'id' del producto por POST
if (isset($_POST['id'])) {
    // Asigna el id del producto enviado por POST a la variable $id
    $id = $_POST['id'];

    // Verifica si el producto con ese 'id' existe en el carrito
    if (isset($_SESSION['carrito'][$id])) {
        // Si el producto existe, lo elimina del carrito usando unset()
        unset($_SESSION['carrito'][$id]);
    }
}

// Después de eliminar el producto, recarga el carrito actualizado
// Esto incluye el carrito actualizado desde la vista para reflejar los cambios
require_once __DIR__ . "/../../config.php";

// usa BASE_PATH que apunta a la raíz del proyecto:
include BASE_PATH . "views/carrito/carrito.php";


