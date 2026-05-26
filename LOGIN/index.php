<?php
$host = 'localhost';
$db   = 'ferreteria';   // <-- tu base de datos
$user = 'root';
$pass = '';              // si tienes contraseña aquí la pones

$mensaje = "";

if ($_POST) {
    $usuario  = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT * FROM login WHERE usuario = ? AND password = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usuario, $password]);
        $row = $stmt->fetch();

        if ($row) {
            // Login correcto → va al panel
            header("Location: panel.php");
            exit;
        } else {
            $mensaje = "Usuario o contraseña incorrectos";
        }
    } catch (Exception $e) {
        $mensaje = "Error de conexión a la base de datos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ferretería Lumart - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card { border-radius: 15px; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-lg">
                <div class="card-body p-5 text-center">
                    <h1 class="mb-4 text-primary">Lumart</h1>
                    <h4 class="text-muted mb-4">Ferretería</h4>

                    <?php if($mensaje): ?>
                        <div class="alert alert-danger"><?php echo $mensaje; ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <input type="text" name="usuario" class="form-control form-control-lg" 
                                   placeholder="Usuario" required autofocus>
                        </div>
                        <div class="mb-4">
                            <input type="password" name="password" class="form-control form-control-lg" 
                                   placeholder="Contraseña" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">Entrar al sistema</button>
                    </form>

                    <div class="mt-4">
                        <small class="text-muted">
                            Prueba: usuario <b>admin</b> • contraseña <b>1234</b>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>