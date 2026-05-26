<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ofertas - Ferretería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-oferta { border: 4px solid #e74c3c; position:relative; overflow:hidden; transition:.4s; }
        .card-oferta:hover { transform:scale(1.05); box-shadow:0 15px 30px rgba(231,76,60,.4); }
        .ribbon { position:absolute; top:15px; left:-10px; background:#e74c3c; color:white; padding:8px 40px; transform:rotate(-45deg); font-weight:bold; }
        .precio { font-size:2rem; color:#e74c3c; font-weight:bold; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="ofertas.php">OFERTAS FERRETERÍA</a>
        <a href="carrito.php" class="btn btn-warning position-relative">
            Carrito
            <?php
            $t = $conn->query("SELECT SUM(cantidad) as total FROM carrito WHERE session_id='$session_id'")->fetch_assoc()['total']??0;
            if($t>0) echo "<span class='position-absolute top-0 start-100 translate-middle badge bg-danger rounded-pill'>$t</span>";
            ?>
        </a>
    </div>
</nav>

<div class="container my-5 my-5">
    <h1 class="text-center display-4 text-danger fw-bold mb-5">OFERTAS DEL DÍA</h1>

    <div class="row g-4">
        <?php
        $res = $conn->query("SELECT * FROM productos WHERE precio <= 100 ORDER BY precio ASC");
        if($res->num_rows == 0){
            echo '<div class="text-center py-5"><h3>No hay ofertas ahora</h3><a href="../index.php" class="btn btn-primary">Ir a la tienda</a></div>';
        }
        while($p = $res->fetch_assoc()){ ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-oferta h-100 shadow">
                    <div class="ribbon">OFERTA</div>
                    <img src="../imagenes/<?=basename($p['imagen'])?>" class="card-img-top" style="height:200px;object-fit:contain;background:#f8f9fa;">
                    <div class="card-body text-center d-flex flex-column">
                        <h6 class="card-title"><?=$p['nombre']?></h6>
                        <p class="precio mt-auto">S/ <?=number_format($p['precio'],2)?></p>
                        <form action="agregar.php" method="post">
                            <input type="hidden" name="id" value="<?=$p['id']?>">
                            <button class="btn btn-danger w-100 mt-2">Añadir al carrito</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>