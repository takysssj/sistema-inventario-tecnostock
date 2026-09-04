<?php
session_start();
// Si no hay sesión activa, no puede ver esta página: lo mandamos al login
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel - TecnoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/estilos.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'navbar.php'; ?>


<div class="container mt-5">
    <h2>Bienvenida, <?= htmlspecialchars($_SESSION['nombre']) ?> 👋</h2>
    <p class="text-muted">Esta es una página de prueba. Aquí después va a ir el listado de productos.</p>
    <a href="productos.php" class="btn btn-primary">Ver productos</a>
    <a href="logout.php" class="btn btn-outline-danger">Cerrar sesión</a>
</div>

</body>
</html>
