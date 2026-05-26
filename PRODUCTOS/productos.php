<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todos los Productos - Ferretería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .producto-card {
            transition: all 0.4s;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .producto-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .precio {
            font-size: 1.8rem;
            color: #27ae60;
            font-weight: bold;
        }
        .btn-agregar {
            background: #3498db;
            border: none;
            font-weight: bold;
        }
        .btn-agregar:hover {
            background: #2980b9;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="productos.php">
            FERRETERÍA LUMART
        </a>
        <a href="carrito.php" class="btn btn-warning btn-lg position-relative">
            Mi Carrito
            <?php
            $t = $conn->query("SELECT SUM(cantidad) as total FROM carrito WHERE session_id='$session_id'")->fetch_assoc()['total']??0;
            if($t>0) echo "<span class='position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger'>$t</span>";
            ?>
        </a>
    </div>
</nav>

<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">TODOS LOS PRODUCTOS</h1>
        <p class="lead text-muted">Encuentra todo lo que necesitas para tu proyecto</p>
    </div>

    <div class="row g-4">
        <?php
        $res = $conn->query("SELECT * FROM productos ORDER BY nombre");
        while($p = $res->fetch_assoc()):
        ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card producto-card h-100">
                <img src="../imagenes/<?=basename($p['imagen'])?>" class="card-img-top" style="height:220px; object-fit:contain; background:#f8f9fa;" alt="<?=$p['nombre']?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fs-6 fw-bold"><?=$p['nombre']?></h5>
                    <p class="precio mt-auto">S/ <?=number_format($p['precio'],2)?></p>
                    <form action="agregar.php" method="post" class="mt-2">
                        <input type="hidden" name="id" value="<?=$p['id']?>">
                        <button type="submit" class="btn btn-agregar text-white w-100">
                            Añadir al carrito
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="bg-primary text-white text-center py-4 mt-5">
    <div class="container">
        <h3>¡Los mejores precios del mercado!</h3>
        <p class="mb-0">Envíos a todo el país • Garantía en todos los productos</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>