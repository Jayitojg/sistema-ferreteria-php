<?php
session_start();
if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = session_id();
}

// Conexión a la base de datos
try {
    $pdo = new PDO("mysql:host=localhost;dbname=ferreteria;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Obtener todos los productos
$stmt = $pdo->query("SELECT id, nombre, precio, imagen FROM productos ORDER BY id DESC");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(Exception $e) {
    // En producción querrás manejar esto mejor, pero por ahora:
    $productos = [];
    $error_db = "Error de conexión: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferretería LUMART</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
        body{color:white;background:#000}
        .video-index{position:fixed;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:-1;opacity:0.85}
        header{display:flex;justify-content:space-between;align-items:center;padding:20px 40px;background:rgba(0,0,0,0.6);z-index:10;position:relative}
        .logo{width:70px;border-radius:50%}
        .nombre-logo{font-size:28px;color:#00ccff;font-weight:bold}
        nav{background:rgba(0,0,0,0.7);padding:15px;text-align:center;position:sticky;top:0;z-index:9}
        nav a{color:white;margin:0 20px;text-decoration:none;font-size:18px;transition:0.3s}
        nav a:hover{color:#00ccff}
        .contenedor{max-width:1200px;margin:80px auto 100px;padding:20px;text-align:center}
        .titulo{font-size:42px;margin-bottom:20px;text-shadow:0 0 10px #000}
        .card{background:rgba(255,255,255,0.15);padding:30px;border-radius:15px;margin-bottom:50px;font-size:20px}
        .pagos{background:white;color:#333;padding:30px;border-radius:15px;display:inline-block;box-shadow:0 10px 30px rgba(0,0,0,0.5)}
        .iconos-pago{display:flex;gap:40px;flex-wrap:wrap;justify-content:center;margin-top:20px}
        .iconos-pago img{width:90px;cursor:pointer;transition:0.3s}
        .iconos-pago img:hover{transform:scale(1.2)}

        #productosContainer{
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(270px,1fr));
            gap:30px;
            margin-top:60px;
        }
        .producto{
            background:white;
            color:#333;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 10px 25px rgba(0,0,0,0.4);
            transition:0.3s;
        }
        .producto:hover{transform:translateY(-10px);box-shadow:0 20px 40px rgba(0,0,0,0.6)}
        .producto img{
            width:100%;
            height:220px;
            object-fit:cover;
            background:#eee;
        }
        .producto h3{
            padding:15px 15px 5px;
            font-size:19px;
            font-weight:bold;
        }
        .producto p{
            font-size:24px;
            font-weight:bold;
            color:#004aad;
            padding:0 15px 15px;
        }
        .btn-carrito{
            background:#004aad;
            color:white;
            border:none;
            padding:15px;
            font-size:17px;
            cursor:pointer;
            width:100%;
            transition:0.3s;
        }
        .btn-carrito:hover{background:#003380}

        /* Carrito */
        .carrito-contenedor{position:relative;display:inline-block}
        .carrito-link{display:flex;align-items:center;color:white;font-size:19px;cursor:pointer}
        .carrito-icon{width:35px;margin-right:8px}
        #contadorCarrito{color:#00ff00;font-weight:bold}
        .carrito-menu{
            display:none;
            position:absolute;
            right:0;
            top:60px;
            width:380px;
            max-height:70vh;
            overflow-y:auto;
            background:white;
            color:#333;
            border-radius:12px;
            box-shadow:0 10px 30px rgba(0,0,0,0.6);
            z-index:9999;
            padding:10px;
        }
        .carrito-menu.visible{display:block}
        .carrito-item{
            display:flex;
            gap:15px;
            padding:15px;
            border-bottom:1px solid #eee;
            align-items:center;
        }
        .carrito-item img{width:60px;height:60px;object-fit:cover;border-radius:8px}
        .btn-eliminar{
            background:#ff4444;
            color:white;
            border:none;
            width:35px;
            height:35px;
            border-radius:50%;
            font-size:20px;
            cursor:pointer;
        }
        .carrito-total{
            padding:15px;
            background:#004aad;
            color:white;
            font-size:19px;
            text-align:right;
            font-weight:bold;
        }
        .carrito-vacio{padding:40px;color:#999;font-size:18px;text-align:center}

        /* Modal Pago */
        .modal{
            display:none;
            position:fixed;
            top:0;left:0;
            width:100%;height:100%;
            background:rgba(0,0,0,0.95);
            z-index:99999;
            justify-content:center;
            align-items:center;
        }
        .modal-contenido{
            background:white;
            padding:30px;
            border-radius:15px;
            width:360px;
            text-align:center;
            position:relative;
        }
        .cerrar{
            position:absolute;
            top:10px;
            right:15px;
            font-size:35px;
            color:red;
            cursor:pointer;
        }
        .qr-img{width:220px;margin:15px 0;border-radius:10px}
    </style>
</head>
<body>

<video autoplay muted loop class="video-index">
    <source src="Video.mp4" type="video/mp4">
    Tu navegador no soporta video.
</video>

<header>
    <div class="logo-contenedor">
        <img src="imagenes/2cd453ea-310a-42a3-8c86-2accfe9d6f54.jpg" alt="Logo" class="logo">
        <h1 class="nombre-logo">Ferretería LUMART</h1>
    </div>
    <div class="carrito-contenedor">
        <div id="carritoToggle" class="carrito-link">
            <img src="imagenes/9af01913-8b5e-47bc-ba21-97d277eed38c.jpg" alt="Carrito" class="carrito-icon">
            <span>Carrito (<span id="contadorCarrito">0</span>)</span>
        </div>
        <div id="carritoMenu" class="carrito-menu">
            <div class="carrito-vacio">El carrito está vacío.</div>
        </div>
    </div>
</header>

<nav>
    <a href="#">Inicio</a>
    <a href="CATEGORIAS/categorias.php">Categorías</a>
    <a href="OFERTAS/ofertas.php">Ofertas</a>
    <a href="PRODUCTOS/productos.php">Productos</a>
    <a href="NOSOTROS/acerca-de-nosotros.php">Sobre Nosotros</a>
    <a href="COMENTARIOS/soporte-y-comentarios.php">Soporte y Comentarios</a>
    <a href="LOGIN/index.php">¿Registrarse?</a>
</nav>

<div class="contenedor">
    <h2 class="titulo">Bienvenido a Ferretería LUMART</h2>
    <div class="card">
        <p>Todo lo que necesitas para construcción y herramientas al mejor precio</p>
    </div>

    <div class="pagos">
        <h3>Formas de Pago Aceptadas</h3>
        <div class="iconos-pago">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/08/Icono_de_la_aplicaci%C3%B3n_Yape.png/250px-Icono_de_la_aplicaci%C3%B3n_Yape.png" alt="Yape" onclick="abrirPago('yape')">
            <img src="https://yt3.googleusercontent.com/oMO6w1-mQulcV0_oy_g2eyCH17HcDKenPPbEiGgfkRJiJYdUcZgzvJammAGoMDBhrjX66neAg8U=s900-c-k-c0x00ffffff-no-rj" alt="Plin" onclick="abrirPago('plin')">
            <img src="https://play-lh.googleusercontent.com/XuD8oS2M4OfU_8cwp-a01P5KLjEIHgc7j11Bw9O2wNPQT27nTGW-0wSd68s1ZclyMsB0" alt="Visa" onclick="abrirPago('visa')">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ8n0Hn4rVLhu387bbIZeYQW9H6_ecwjtZhcQ&s" alt="Efectivo" onclick="abrirPago('cash')">
        </div>
    </div>

    <!-- Productos desde la base de datos -->
    <div id="productosContainer">
        <?php if (!empty($productos)): ?>
            <?php foreach($productos as $p): ?>
                <div class="producto">
                    <img src="<?= htmlspecialchars($p['imagen'] ?? 'img/default.jpg') ?>" 
                         alt="<?= htmlspecialchars($p['nombre']) ?>"
                         onerror="this.src='img/default.jpg'">
                    <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                    <p>S/ <?= number_format($p['precio'], 2) ?></p>
                    <button class="btn-carrito" 
                        onclick="agregarAlCarrito(
                            '<?= addslashes(htmlspecialchars($p['nombre'])) ?>',
                            <?= $p['precio'] ?>,
                            '<?= addslashes(htmlspecialchars($p['imagen'] ?? 'img/default.jpg')) ?>'
                        )">
                        Agregar al Carrito
                    </button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column:1/-1;color:#ccc;font-size:22px;">
                <?= isset($error_db) ? $error_db : "No hay productos disponibles en este momento." ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Pago -->
<div id="modalPago" class="modal" onclick="if(event.target===this) cerrarPago()">
    <div class="modal-contenido">
        <span class="cerrar" onclick="cerrarPago()">×</span>
        <h2 id="tituloPago"></h2>
        <img id="qrPago" src="" class="qr-img" style="display:none">
        <p id="numeroPago"></p>
    </div>
</div>

<script>
// === CARRITO CON API PHP ===
function actualizarCarrito() {
    fetch('conexion/carrito_api.php?accion=contar')
        .then(r => r.json())
        .then(d => document.getElementById("contadorCarrito").textContent = d.total || 0);

    fetch('conexion/carrito_api.php?accion=listar')
        .then(r => r.json())
        .then(items => {
            const menu = document.getElementById("carritoMenu");
            menu.innerHTML = items.length === 0 ? '<div class="carrito-vacio">El carrito está vacío.</div>' : '';
            let total = 0;
            items.forEach(item => {
                total += item.precio * item.cantidad;
                menu.innerHTML += `
                <div class="carrito-item">
                    <img src="${item.imagen}" alt="${item.nombre}">
                    <div style="flex:1">
                        <strong>${item.nombre}</strong><br>
                        S/ ${parseFloat(item.precio).toFixed(2)} × ${item.cantidad}
                        <div style="font-weight:bold">Subtotal: S/ ${(item.precio * item.cantidad).toFixed(2)}</div>
                    </div>
                    <button class="btn-eliminar" onclick="eliminar('${item.nombre}')">×</button>
                </div>`;
            });
            if (items.length > 0) {
                menu.innerHTML += `<div class="carrito-total">Total: S/ ${total.toFixed(2)}</div>`;
            }
        });
}

function agregarAlCarrito(nombre, precio, imagen) {
    fetch('conexion/carrito_api.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `accion=agregar&nombre=${encodeURIComponent(nombre)}&precio=${precio}&imagen=${encodeURIComponent(imagen)}`
    })
    .then(() => {
        actualizarCarrito();
        alert(nombre + " agregado al carrito");
    });
}

function eliminar(nombre) {
    if(confirm("¿Quitar del carrito?")) {
        fetch('conexion/carrito_api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'accion=eliminar&nombre=' + encodeURIComponent(nombre)
        }).then(() => actualizarCarrito());
    }
}

// Inicialización
document.addEventListener("DOMContentLoaded", () => {
    actualizarCarrito();

    document.getElementById("carritoToggle").onclick = (e) => {
        e.stopPropagation();
        document.getElementById("carritoMenu").classList.toggle("visible");
        actualizarCarrito();
    };

    document.addEventListener("click", (e) => {
        const menu = document.getElementById("carritoMenu");
        if (!e.target.closest(".carrito-contenedor")) {
            menu.classList.remove("visible");
        }
    });
});

// Modal de pagos
function abrirPago(t) {
    const pagos = {
        yape: {t:"Yape", qr:"https://suministrosperu.com/wp-content/uploads/2016/01/YAPE-QR.png", n:"987 654 321"},
        plin: {t:"Plin", qr:"https://adelossantos.wordpress.com/wp-content/uploads/2022/01/plin-1.png?w=1131", n:"912 345 678"},
        visa: {t:"Visa", qr:"", n:"Tarjeta: 4111 1111 1111 1111"},
        cash: {t:"Efectivo", qr:"", n:"Paga al momento de la entrega"}
    };
    const m = pagos[t];
    document.getElementById("tituloPago").textContent = "Pagar con " + m.t;
    const qr = document.getElementById("qrPago");
    qr.src = m.qr; 
    qr.style.display = m.qr ? "block" : "none";
    document.getElementById("numeroPago").textContent = m.n;
    document.getElementById("modalPago").style.display = "flex";
}
function cerrarPago() { 
    document.getElementById("modalPago").style.display = "none"; 
}
</script>

</body>
</html>