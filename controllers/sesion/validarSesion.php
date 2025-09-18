<?php
// Verificamos si la sesión no ha sido iniciada, si no lo está, la iniciamos
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Preparamos una respuesta en formato de array con valores por defecto
$response = [
    "logueado" => false,  // Por defecto asumimos que el usuario no está logueado
    "rol" => null          // Por defecto no asignamos ningún rol
];

// Verificamos si hay una variable 'usuario' en la sesión
if (isset($_SESSION['usuario'])) {
    // Si existe la variable 'usuario', significa que el usuario está logueado
    $response['logueado'] = true;  // Marcamos que el usuario está logueado
    $response['rol'] = $_SESSION['usuario']['rol'];  // Guardamos el rol del usuario en la respuesta
}

// Indicamos que la respuesta será de tipo JSON
header('Content-Type: application/json');
// Convertimos el array $response a formato JSON y lo enviamos como respuesta
echo json_encode($response);

