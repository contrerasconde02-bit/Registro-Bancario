<?php
// Configuración de la base de datos local (XAMPP con puerto 3307)
$host = "127.0.0.1:3307"; 
$user = "root";
$password = "";
$database = "bancobd";

// Crear la conexión usando la extensión mysqli
$conn = new mysqli($host, $user, $password, $database);

// Validar si hay errores en la conexión
if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}
?>