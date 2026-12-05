<!-- Barra de navegación TecnoStock -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="panel.php">📦 TecnoStock</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="dashboard.php">Dashboard</a>
            <a class="nav-link" href="productos.php">Productos</a>
            <a class="nav-link" href="registrar_movimiento.php">Registrar movimiento</a>
        </div>
        <span class="navbar-text text-light me-3">
            <?= isset($_SESSION['nombre']) ? htmlspecialchars($_SESSION['nombre']) : '' ?>
        </span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
</nav>
