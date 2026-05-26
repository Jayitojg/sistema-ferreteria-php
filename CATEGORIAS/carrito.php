<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi Carrito - Ferretería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="productos.php">Volver a Productos</a>
    </div>
</nav>

<div class="container my-5">
    <h1 class="text-center display-5 fw-bold mb-5 text-primary">Mi Carrito de Compras</h1>

    <?php
    $res = $conn->query("SELECT *, (precio*cantidad) as subtotal FROM carrito WHERE session_id='$session_id' ORDER BY fecha_agregado DESC");
    
    if($res->num_rows == 0): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
            <h3>Tu carrito está vacío</h3>
            <a href="productos.php" class="btn btn-primary btn-lg mt-3">Ir a comprar ahora</a>
        </div>
    <?php else: 
        $gran_total = 0;
    ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($c = $res->fetch_assoc()): 
                        $gran_total += $c['subtotal'];
                    ?>
                    <tr>
                        <td>
                            <img src="../imagenes/<?= basename($c['imagen']) ?>" width="80" class="rounded me-3" style="object-fit:contain;">
                            <strong><?= htmlspecialchars($c['nombre']) ?></strong>
                        </td>
                        <td>S/ <?= number_format($c['precio'],2) ?></td>
                        <td><span class="badge bg-secondary fs-6"><?= $c['cantidad'] ?></span></td>
                        <td class="fw-bold text-success">S/ <?= number_format($c['subtotal'],2) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr class="table-success">
                        <td colspan="3" class="text-end fw-bold fs-3">TOTAL:</td>
                        <td class="fw-bold fs-3 text-success">S/ <?= number_format($gran_total,2) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="text-center mt-4">
            <a href="productos.php" class="btn btn-outline-primary btn-lg px-5">Seguir comprando</a>
            <a href="#" class="btn btn-success btn-lg px-5 ms-3">Proceder al pago</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>