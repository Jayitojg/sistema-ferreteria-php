<?php
session_start();

// Creamos o usamos el ID único del carrito (funciona aunque el usuario no esté logueado)
if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = session_id();
}
$session_id = $_SESSION['session_id'];

// Conexión a la base de datos (cambia solo si tu usuario/contraseña es diferente)
$conn = new mysqli("localhost", "root", "", "ferreteria");

if ($conn->connect_error) {
    die("Error de conexión a la base de datos");
}

$conn->set_charset("utf8mb4");
?>