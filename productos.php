<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require 'config/conexion.php';

// Traemos productos activos junto con el nombre de su categoría
$sql = "SELECT p.*, c.nombre AS nombre_categoria
        FROM producto p
        JOIN categoria c ON p.id_categoria = c.id_categoria
        WHERE p.estado = 1
        ORDER BY p.nombre ASC";
$stmt = $conexion->query($sql);
$productos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - TecnoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Productos</h2>
        <div>
            <a href="registrar_producto.php" class="btn btn-primary">+ Nuevo producto</a>
            <a href="logout.php" class="btn btn-outline-secondary">Cerrar sesión</a>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr class="<?= $p['stock_actual'] <= $p['stock_minimo'] ? 'table-danger' : '' ?>">
                    <td><?= htmlspecialchars($p['codigo']) ?></td>
                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                    <td><?= htmlspecialchars($p['nombre_categoria']) ?></td>
                    <td>$<?= number_format($p['precio'], 0, ',', '.') ?></td>
                    <td>
                        <?= $p['stock_actual'] ?>
                        <?php if ($p['stock_actual'] <= $p['stock_minimo']): ?>
                            <span class="badge bg-danger">Stock bajo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="editar_producto.php?id=<?= $p['id_producto'] ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="desactivar_producto.php?id=<?= $p['id_producto'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Desactivar este producto?')">Desactivar</a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (count($productos) === 0): ?>
                <tr><td colspan="6" class="text-center text-muted">No hay productos registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
