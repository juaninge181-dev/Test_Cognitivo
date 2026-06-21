<?php
// Datos exactos de tu panel de InfinityFree
$host = "sql204.infinityfree.com";
$user = "if0_41672810";
$pass = "AGMjbGHKtnY"; 
$db   = "if0_41672810_bd_marpa";

$conn = new mysqli($host, $user, $pass, $db);

// Configuración para que se vean bien los acentos y la letra ñ
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>