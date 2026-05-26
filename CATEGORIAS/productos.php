<?php 
require 'config.php'; 

$categoria = $_GET['categoria'] ?? '';
if(!$categoria) header("Location: categorias.php");

$categoria_segura = $conn->real_escape_string($categoria);
$sql = "SELECT * FROM productos WHERE categoria = '$categoria_segura' ORDER BY nombre";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($categoria) ?> - Ferretería LUMART</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .img-prod {
            height: 230px;
            object-fit: contain;
            background: #f8f9fa;
            padding: 15px;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php">FERRETERÍA LUMART</a>
        <a href="carrito.php" class="btn btn-warning position-relative">
            Carrito
            <?php
            $r = $conn->query("SELECT SUM(cantidad) as t FROM carrito WHERE session_id='$session_id'");
            $tot = $r->fetch_assoc()['t'] ?? 0;
            if($tot > 0) echo '<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">'.$tot.'</span>';
            ?>
        </a>
    </div>
</nav>

<div class="container my-5">
    <div class="d-flex align-items-center mb-4">
        <a href="categorias.php" class="btn btn-outline-secondary me-3">Volver</a>
        <h1 class="h3 fw-bold text-primary mb-0"><?= htmlspecialchars($categoria) ?></h1>
    </div>

    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        <?php while($p = $result->fetch_assoc()): 
            // TRUCO FINAL: usamos ruta absoluta desde la raíz del proyecto
            $ruta_imagen = '/' . ltrim($p['imagen'], '/');
        ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <!-- AQUÍ ESTÁ LA MAGIA: 3 intentos hasta que cargue -->
                    <img src="<?= $ruta_imagen ?>" 
                         class="card-img-top img-prod"
                         alt="<?= htmlspecialchars($p['nombre']) ?>"
                         onerror="
                            this.onerror=null;
                            this.src='<?= $p['imagen'] ?>';
                            setTimeout(() => {
                                if(this.naturalWidth===0) this.src='imagenes/no-image.jpg';
                            }, 100);
                         ">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mae-2 fs-6"><?= htmlspecialchars($p['nombre']) ?></h5>
                        <p class="text-success fw-bold fs-4 mt-auto">S/ <?= number_format($p['precio'],2) ?></p>
                        <a href="agregar_carrito.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm mt-2">
                            Añadir al carrito
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <?php if($result->num_rows == 0): ?>
        <div class="text-center py-5">
            <h3 class="text-muted">No hay productos en esta categoría</h3>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>