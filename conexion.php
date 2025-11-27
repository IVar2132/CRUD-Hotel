<?php
$host = "localhost";
$dbname = "hotel_crud";
$user = "root";
$pass = "";

try {
    // Conexión con PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    // Configurar modo de errores para que lance excepciones
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Si falla la conexión, se detiene el script mostrando el error
    die("Error de conexión: " . $e->getMessage());
}
