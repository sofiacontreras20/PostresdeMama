<?php

$host = "localhost"; // Servidor de la base de datos
$db = "postres_mama"; // Nombre de la base de datos
$user = "root"; // Usuario de la base de datos
$pass = ""; // Contraseña 


try {
    // Crea una nueva conexión PDO a la base de datos MySQL
    $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    // Configura PDO para lanzar excepciones si ocurre un error
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si ocurre un error de conexión, muestra el mensaje y termina el script
    die("Error de conexión: " . $e->getMessage());
}
?>
