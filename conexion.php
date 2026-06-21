<?php
$servername = "sqlXXX.infinityfree.com"; // Lo encuentras en tu panel
$username = "if0_XXXXXX"; 
$password = "tu_password";
$dbname = "if0_XXXXXX_nombre_bd";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>