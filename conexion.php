<?php
$servidor = "localhost";
$usuario = "fruteria";
$password = "fruteria123";
$basedatos = "fruteria";

$conn = new mysqli($servidor, $usuario, $password, $basedatos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
