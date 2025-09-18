<?php
session_start(); // Inicia o reanuda la sesión actual para poder acceder a sus variables
session_unset(); // Elimina todas las variables de sesión (borra su contenido)
session_destroy(); // Destruye completamente la sesión actual en el servidor
header("Location: /postresdemama/index.php"); // Redirige al usuario de vuelta a la página principal (login, por ejemplo)
exit(); // Finaliza el script para evitar que se ejecute cualquier código adicional
?>