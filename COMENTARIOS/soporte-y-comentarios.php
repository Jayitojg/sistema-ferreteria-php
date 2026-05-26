<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soporte y Opiniones - Ferretería LUMART</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .testimonial-card {
            transition: all 0.3s;
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }
        .testimonial-card:hover { transform: translateY(-10px); }
        .stars { color: #ffc107; font-size: 1.4rem; }
        .contact-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            padding: 2.5rem;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark sticky-top shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold fs-4" href="index.php">
            FERRETERÍA LUMART
        </a>
        <a href="index.php" class="btn btn-outline-light">Volver al inicio</a>
    </div>
</nav>

<div class="container my-5 py-5">

    <!-- Título principal -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Soporte y Opiniones</h1>
        <p class="lead text-muted">Lo que dicen nuestros clientes y cómo podemos ayudarte</p>
    </div>

    <!-- Sección de Opiniones -->
    <h2 class="text-center mb-5 display-6 fw-bold text-dark">Opiniones de clientes reales</h2>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-5 mb-5">

        <div class="col">
            <div class="card testimonial-card h-100 shadow">
                <div class="card-body p-4 text-center">
                    <img src="https://randomuser.me/api/portraits/women/32.jpg" class="rounded-circle mb-3" width="90" alt="Cliente">
                    <h5 class="mt-3 fw-bold">Rosa Villanueva</h5>
                    <p class="text-muted">San Juan de Lurigancho</p>
                    <div class="stars mb-3">★★★★★</div>
                    <p class="fst-italic">"Compré materiales para toda mi casa y me ahorré más de S/800 comparado con otras ferreterías. ¡Entrega rápida y todo perfecto!"</p>
                    <small class="text-muted">Hace 3 días</small>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card testimonial-card h-100 shadow">
                <div class="card-body p-4 text-center">
                    <img src="https://randomuser.me/api/portraits/men/45.jpg" class="rounded-circle mb-3" width="90" alt="Cliente">
                    <h5 class="mt-3 fw-bold">Miguel Torres</h5>
                    <p class="text-muted">Surco</p>
                    <div class="stars mb-3">★★★★★</div>
                    <p class="fst-italic">"El taladro que compré es original y llegó con garantía. La página es súper fácil de usar y los precios son los mejores."</p>
                    <small class="text-muted">Hace 1 semana</small>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card testimonial-card h-100 shadow">
                <div class="card-body p-4 text-center">
                    <img src="https://randomuser.me/api/portraits/women/68.jpg" class="rounded-circle mb-3" width="90" alt="Cliente">
                    <h5 class="mt-3 fw-bold">Carmen Rojas</h5>
                    <p class="text-muted">Comas</p>
                    <div class="stars mb-3">★★★★★</div>
                    <p class="fst-italic">"Atención por WhatsApp rapidísima. Me ayudaron a elegir la pintura correcta y llegó todo bien empacado. ¡Gracias LUMART!"</p>
                    <small class="text-muted">Hace 5 días</small>
                </div>
            </div>
        </div>

        <!-- Puedes seguir agregando más aquí abajo -->

    </div>

    <!-- Sección de Soporte / Contacto -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto">
            <div class="contact-box text-center text-white shadow-lg">
                <h2 class="fw-bold mb-4">¿Necesitas ayuda?</h2>
                <p class="fs-5 mb-4">Nuestro equipo está aquí para ayudarte 24/7</p>
                <div class="d-flex flex-column flex-md-row justify-content-center gap-4 flex-wrap">
                    <a href="https://wa.me/51987654321" target="_blank" class="btn btn-success btn-lg px-5">
                        WhatsApp +51 987 654 321
                    </a>
                    <a href="mailto:soporte@lumart.com" class="btn btn-outline-light btn-lg px-5">
                        Enviar correo
                    </a>
                    <a href="tel:+51987654321" class="btn btn-outline-light btn-lg px-5">
                        Llamar ahora
                    </a>
                </div>
                <p class="mt-4 mb-0 opacity-90">Tiempo de respuesta promedio: <strong>menos de 3 minutos</strong></p>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>