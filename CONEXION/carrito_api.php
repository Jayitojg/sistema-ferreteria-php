<?php
session_start();
header('Content-Type: application/json');

// Conexión a la BD
try {
    $pdo = new PDO("mysql:host=localhost;dbname=ferreteria;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(Exception $e) {
    die(json_encode(['error' => 'Conexión fallida']));
}

$session_id = $_SESSION['session_id'] ?? session_id();
$_SESSION['session_id'] = $session_id;

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

switch($accion) {

    case 'agregar':
        $nombre = $_POST['nombre'];
        $precio = floatval($_POST['precio']);
        $imagen = $_POST['imagen'];

        $sql = "INSERT INTO carrito (session_id, nombre, precio, imagen, cantidad) 
                VALUES (?, ?, ?, ?, 1)
                ON DUPLICATE KEY UPDATE cantidad = cantidad + 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$session_id, $nombre, $precio, $imagen]);

        echo json_encode(['success' => true]);
        break;

    case 'eliminar':
        $nombre = $_POST['nombre'];
        $stmt = $pdo->prepare("DELETE FROM carrito WHERE session_id = ? AND nombre = ? LIMIT 1");
        $stmt->execute([$session_id, $nombre]);
        echo json_encode(['success' => true]);
        break;

    case 'listar':
        $stmt = $pdo->prepare("SELECT * FROM carrito WHERE session_id = ? ORDER BY fecha_agregado DESC");
        $stmt->execute([$session_id]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'contar':
        $stmt = $pdo->prepare("SELECT SUM(cantidad) as total FROM carrito WHERE session_id = ?");
        $stmt->execute([$session_id]);
        $row = $stmt->fetch();
        echo json_encode(['total' => $row['total'] ?? 0]);
        break;

    default:
        echo json_encode(['error' => 'Acción no válida']);
}
?>