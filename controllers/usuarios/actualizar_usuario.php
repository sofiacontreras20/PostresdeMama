<?php
// Inicia la sesión, por si es necesario validar permisos o acceder a datos del usuario actual
session_start();

// Incluye el archivo de conexión con la base de datos
require_once __DIR__ . "/../../config.php";
require_once BASE_PATH . "models/conexion.php";

// Verifica que la solicitud venga por el método POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    // Sentencia SQL para actualizar los datos de un usuario
    $sql = "UPDATE usuario SET 
              id_rol = ?,                     -- Rol del usuario (admin, cliente, etc.)
              nom_usuario = ?,                -- Nombre del usuario
              telefono_usuario = ?,           -- Teléfono del usuario
              correo_usuario = ?,             -- Correo electrónico del usuario
              fecha_nac_usuario = ?,          -- Fecha de nacimiento
              ciudad = ?,                     -- Ciudad donde vive
              id_estado = ?                   -- ID del estado (provincia o región)
            WHERE id_usuario = ?";            // ID del usuario que se va a actualizar

    // Prepara la consulta para evitar inyecciones SQL
    $stmt = $conexion->prepare($sql);

    // Ejecuta la consulta con los datos recibidos desde el formulario
    $stmt->execute([
      $_POST['id_rol'],
      $_POST['nom_usuario'],
      $_POST['telefono_usuario'],
      $_POST['correo_usuario'],
      $_POST['fecha_nac_usuario'],
      $_POST['ciudad'],
      $_POST['id_estado'],
      $_POST['id_usuario']
    ]);

    // Si no hubo errores, muestra un mensaje de éxito
    echo "✅ Usuario actualizado correctamente.";
  } catch (PDOException $e) {
    // Si ocurre un error al ejecutar la consulta, lo captura y muestra
    echo "❌ Error al actualizar usuario: " . $e->getMessage();
  }
}

