<?php
session_start();

// Lista de productos
$productos = [
    1 => ["nombre" => "Cemento 50kg", "precio" => 12.50],
    2 => ["nombre" => "Arena fina m3", "precio" => 25.00],
    3 => ["nombre" => "Varilla 3/8\" x 12m", "precio" => 8.70],
    4 => ["nombre" => "Bloque #15", "precio" => 0.90],
];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Construcción COPNM - Productos</title>
</head>
<body>

<h1>Productos de Construcción</h1>

<?php foreach ($productos as $id => $p): ?>
    <div style="border:1px solid #ccc; padding:10px; margin:10px; width:250px;">
        <h3><?= $p["nombre"] ?></h3>
        <p>Precio: $<?= number_format($p["precio"], 2) ?></p>
        <a href="agregar.php?id=<?= $id ?>">Agregar al carrito</a>
    </div>
<?php endforeach; ?>

<hr>
<a href="carrito.php">Ver carrito</a>

</body>
</html>
