<?php
session_start();

$productos = [
    1 => ["nombre" => "Cemento 50kg", "precio" => 12.50],
    2 => ["nombre" => "Arena fina m3", "precio" => 25.00],
    3 => ["nombre" => "Varilla 3/8\" x 12m", "precio" => 8.70],
    4 => ["nombre" => "Bloque #15", "precio" => 0.90],
];

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Carrito - Construcción COPNM</title>
</head>
<body>

<h1>Carrito de Compras</h1>

<?php if (empty($_SESSION["carrito"])): ?>
    <p>El carrito está vacío.</p>
<?php else: ?>

<table border="1" cellpadding="8">
    <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio Unitario</th>
        <th>Total</th>
    </tr>

    <?php foreach ($_SESSION["carrito"] as $id => $cantidad): 
        $p = $productos[$id];
        $subtotal = $p["precio"] * $cantidad;
        $total += $subtotal;
    ?>
        <tr>
            <td><?= $p["nombre"] ?></td>
            <td><?= $cantidad ?></td>
            <td>$<?= number_format($p["precio"],2) ?></td>
            <td>$<?= number_format($subtotal,2) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Total a pagar: $<?= number_format($total,2) ?></h3>

<a href="construccion.php">Seguir comprando</a>

<?php endif; ?>

</body>
</html>
