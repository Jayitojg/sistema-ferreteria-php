<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Lumart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand">Lumart - Bienvenido <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
        <a href="logout.php" class="btn btn-outline-light">Cerrar sesión</a>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mt-5">Tu perfil</h2>
    <table class="table table-bordered mt-3">
        <tr><th>ID</th>          <td><?php echo $_SESSION['usuario_id']; ?></td></tr>
        <tr><th>Nombre</th>      <td><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></td></tr>
        <tr><th>Correo</th>      <td><?php echo htmlspecialchars($_SESSION['usuario_email']); ?></td></tr>
    </table>
</div>
</body>
</html>