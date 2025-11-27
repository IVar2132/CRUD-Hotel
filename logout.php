<?php
// Iniciamos la sesión para poder manipularla
session_start();        

// Eliminamos todas las variables de sesión
session_unset();        

// Destruimos la sesión actual en el servidor
session_destroy();      

// Redirigimos al usuario nuevamente al formulario de login
header("Location: login.php");
exit; // Terminamos la ejecución del script
