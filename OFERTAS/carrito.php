<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi Carrito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="ofertas.php">← Volver a ofertas</a>
    </div>
</nav>
<div class="container my-5">
    <h2>Tu Carrito</h2>
    <?php
    $res = $conn->query("SELECT *, precio*cantidad as subtotal FROM carrito WHERE session_id='$session_id'");
    if($res->num_rows==0){
        echo "<p>Carrito vacío</p><a href='ofertas.php' class='btn btn-primary'>Volver</a>";
    } else {
        $total = 0;
        while($c=$res->fetch_assoc()){
            $total += $c['subtotal'];
            echo "<div class='alert alert-light'>
                    <img src='../imagenes/".basename($c['imagen'])."' width='60'> 
                    {$c['nombre']} × {$c['cantidad']} = S/ ".number_format($c['subtotal'],2)."
                  </div>";
        }
        echo "<h3>Total: S/ ".number_format($total,2)."</h3>";
    }
    ?>
</div>
</body>
</html>