<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías - Ferretería LUMART</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding-top: 20px; }
        .cat-card {
            height: 190px;
            border: none;
            border-radius: 18px;
            transition: all 0.4s ease;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .cat-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.18);
        }
        .cat-icon {
            font-size: 4rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }
        .badge-custom {
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark sticky-top shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold fs-4" href="index.php">
            <i class="fas fa-tools me-2"></i>FERRETERÍA LUMART
        </a>
        <a href="carrito.php" class="btn btn-warning position-relative fw-bold">
            <i class="fas fa-shopping-cart"></i> Carrito
            <?php
            $r = $conn->query("SELECT SUM(cantidad) as t FROM carrito WHERE session_id='$session_id'");
            $tot = $r->fetch_assoc()['t'] ?? 0;
            if($tot > 0){
                echo '<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">'.$tot.'</span>';
            }
            ?>
        </a>
    </div>
</nav>

<div class="container my-5">
    <h1 class="text-center mb-5 display-5 fw-bold text-primary">
        <i class="fas fa-th-large me-3"></i>Categorías de Productos
    </h1>

    <div class="row g-4">

        <?php
        // Iconos bonitos por categoría
        $iconos = [
            'Herramientas Manuales'     => 'fa-hammer',
            'Herramientas Eléctricas'   => 'fa-drill',
            'Construcción'              => 'fa-hard-hat',
            'Pinturas'                  => 'fa-paint-roller',
            'Ferretería General'        => 'fa-wrench',
        ];

        $sql = "SELECT categoria, COUNT(*) as total 
                FROM productos 
                WHERE categoria IS NOT NULL 
                  AND categoria != '' 
                  AND categoria != 'Sin categoría'
                GROUP BY categoria 
                ORDER BY categoria ASC";

        $resultado = $conn->query($sql);

        if($resultado->num_rows > 0){
            while($cat = $resultado->fetch_assoc()){
                $nombre = trim($cat['categoria']);
                $total  = $cat['total'];
                $icono  = $iconos[$nombre] ?? 'fa-tools';

                // TODAS van al mismo archivo limpio y seguro
                $enlace = "productos.php?categoria=" . urlencode($nombre);
        ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="<?= $enlace ?>" class="text-decoration-none">
                        <div class="card cat-card text-center p-4 h-100 bg-white">
                            <div class="card-body d-flex flex-column justify-content-center">
                                <i class="fas <?= $icono ?> cat-icon text-primary"></i>
                                <h5 class="mb-2 text-dark fw-semibold"><?= htmlspecialchars($nombre) ?></h5>
                                <span class="badge bg-primary badge-custom rounded-pill">
                                    <?= $total ?> producto<?= $total==1?'':'s' ?>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
        <?php
            }
        } else {
            echo '<div class="col-12 text-center"><h3>No hay categorías aún</h3></div>';
        }
        ?>

        <!-- Botón grande "TODOS LOS PRODUCTOS" -->
        <div class="col-6 col-md-4 col-lg-3">
            <a href="productos.php" class="text-decoration-none">
                <div class="card cat-card text-center p-4 h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:white;">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <i class="fas fa-th-large cat-icon"></i>
                        <h5 class="fw-bold">TODOS LOS PRODUCTOS</h5>
                        <?php 
                        $todos = $conn->query("SELECT COUNT(*) as t FROM productos")->fetch_assoc()['t']; 
                        ?>
                        <span class="badge bg-light text-dark badge-custom rounded-pill mt-2">
                            <?= $todos ?> en total
                        </span>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>