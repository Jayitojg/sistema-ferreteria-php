<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acerca de Nosotros - Ferretería Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); }
        .hero { background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1581092580497-e0d23cbdf1dc?ixlib=rb-4.0.3&auto=format&fit=crop&q=80'); 
                 background-size: cover; background-position: center; color:white; padding:120px 0; }
        .icono-circulo { width:80px; height:80px; background:#0d6efd; color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:2rem; margin:0 auto 20px; }
        .card-equipo:hover { transform:translateY(-10px); transition:all 0.4s; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="../PRODUCTOS/productos.php">
            FERRETERÍA LUMART
        </a>
        <div>
            <a href="../PRODUCTOS/carrito.php" class="btn btn-warning position-relative me-3">
                Mi Carrito
                <?php
                $t = $conn->query("SELECT SUM(cantidad) as total FROM carrito WHERE session_id='$session_id'")->fetch_assoc()['total']??0;
                if($t>0) echo "<span class='position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger'>$t</span>";
                ?>
            </a>
            <a href="../PRODUCTOS/productos.php" class="btn btn-outline-light">Volver a Productos</a>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero text-center">
    <div class="container">
        <h1 class="display-3 fw-bold">Acerca de Nosotros</h1>
        <p class="lead fs-3">Más de 20 años llevando calidad y confianza a tu hogar</p>
    </div>
</section>

<div class="container my-5">
    <div class="row text-center mb-5">
        <div class="col-lg-4 mb-4">
            <div class="icono-circulo">
                <i class="fas fa-tools"></i>
            </div>
            <h3>Calidad Garantizada</h3>
            <p>Trabajamos solo con las mejores marcas del mercado</p>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="icono-circulo">
                <i class="fas fa-truck"></i>
            </div>
            <h3>Envíos a Todo el País</h3>
            <p>Entregamos rápido y seguro a cualquier punto del Perú</p>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="icono-circulo">
                <i class="fas fa-headset"></i>
            </div>
            <h3>Atención Personalizada</h3>
            <p>Nuestro equipo está siempre listo para ayudarte</p>
        </div>
    </div>

    <div class="row align-items-center mb-5">
        <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1581093450021-4a7360e9a6b5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                 class="img-fluid rounded shadow-lg" alt="Nuestro local">
        </div>
        <div class="col-lg-6">
            <h2 class="fw-bold text-primary">Nuestra Historia</h2>
            <p class="lead">
                Fundada en 2022, <strong>Ferretería LUMAR</strong> nació con el sueño de llevar herramientas y materiales de calidad a cada rincón del país.
            </p>
            <p>
                Lo que empezó como una pequeña tienda familiar hoy es una de las ferreterías online más confiables del Perú, 
                gracias a la confianza de miles de clientes que año tras año eligen nuestra calidad, precio justo y atención personalizada.
            </p>
            <ul class="list-unstyled">
                <li><strong>Más de 5,000</strong> productos en stock</li>
                <li><strong>24/7</strong> atención por WhatsApp</li>
                <li><strong>Envíos gratis</strong> desde S/ 300 en Lima</li>
            </ul>
        </div>
    </div>

    <h2 class="text-center fw-bold mb-5 text-primary">Nuestro Equipo</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-equipo border-0 shadow text-center p-4">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" class="rounded-circle mx-auto mb-3" width="120">
                <h5>ARTURO RAMOS INGA</h5>
                <p class="text-muted">Fundador & Gerente General</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-equipo border-0 shadow text-center p-4">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" class="rounded-circle mx-auto mb-3" width="120">
                <h5>CIELO MARICIELO AMADO EUSTAQUIO </h5>
                <p class="text-muted">Jefa de Ventas y Atención al Cliente</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-equipo border-0 shadow text-center p-4">
                <img src="https://randomuser.me/api/portraits/men/65.jpg" class="rounded-circle mx-auto mb-3" width="120">
                <h5>LUZ SILVA ROJAS </h5>
                <p class="text-muted">Jefe de Logística y Envíos</p>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-5 mt-5">
    <div class="container">
        <h2>Ferretería Online</h2>
        <p>Tu ferretería de confianza desde 2022</p>
        <p>
            <i class="fas fa-phone"></i> 987 654 321 | 
            <i class="fas fa-envelope"></i> ventas@ferreteria.com.pe
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>