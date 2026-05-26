<?php
session_start();

$id = $_GET["id"] ?? null;

if ($id === null) {
    header("Location: construccion.php");
    exit();
}

// Crear carrito si no existe
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// Agregar producto
if (!isset($_SESSION["carrito"][$id])) {
    $_SESSION["carrito"][$id] = 1;
} else {
    $_SESSION["carrito"][$id]++;
}

header("Location: carrito.php");
exit();
