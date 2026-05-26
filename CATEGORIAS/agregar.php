<?php
require 'config.php';

if (!isset($_POST['id'])) {
    header("Location: categorias.php");
    exit;
}

$id = (int)$_POST['id'];
$prod = $conn->query("SELECT nombre, precio, imagen FROM productos WHERE id=$id")->fetch_assoc();

$nombre = $conn->real_escape_string($prod['nombre']);
$precio = $prod['precio'];
$imagen = $conn->real_escape_string($prod['imagen']);

$existe = $conn->query("SELECT id FROM carrito WHERE session_id='$session_id' AND nombre='$nombre'");
if ($existe->num_rows > 0) {
    $conn->query("UPDATE carrito SET cantidad=cantidad+1 WHERE session_id='$session_id' AND nombre='$nombre'");
} else {
    $conn->query("INSERT INTO carrito (session_id, nombre, precio, imagen) VALUES ('$session_id', '$nombre', $precio, '$imagen')");
}

header("Location: categorias.php");
exit;
?>