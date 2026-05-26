<?php
session_start();
if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = session_id();
}
$session_id = $_SESSION['session_id'];

$conn = new mysqli("localhost", "root", "", "ferreteria");
if ($conn->connect_error) {
    die("Error de conexión a la base de datos");
}
$conn->set_charset("utf8mb4");
?>