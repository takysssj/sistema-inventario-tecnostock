<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require 'config/conexion.php';

// Leemos el término de búsqueda y la categoría (si vienen por GET)
$busqueda     = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
$id_categoria = isset($_GET['id_categoria']) ? $_GET['id_categoria'] : '';

// Armamos la consulta de forma dinámica pero siempre con parámetros preparados
$sql = "SELECT p.*, c.nombre AS nombre_categoria
        FROM producto p
        JOIN categoria c ON p.id_categoria = c.id_categoria
        WHERE p.estado = 1";

$params = [];

if ($busqueda !== '') {
    $sql .= " AND (p.nombre LIKE :busqueda OR p.codigo LIKE :busqueda2)";
    $params['busqueda']  = '%' . $busqueda . '%';
    $params['busqueda2'] = '%' . $busqueda . '%';
}

if ($id_categoria !== '' && is_numeric($id_categoria)) {
    $sql .= " AND p.id_categoria = :id_categoria";
    $params['id_categoria'] = $id_categoria;
}

$sql .= " ORDER BY p.nombre ASC";

$stmt = $conexion->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

// Categorías para el filtro desplegable
$categorias = $conexion->query("SELECT * FROM categoria WHERE estado = 1 ORDER BY nombre")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - TecnoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/estilos.css" rel="stylesheet">  
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Productos</h2>
        <div>
            <a href="registrar_producto.php" class="btn btn-primary">+ Nuevo producto</a>
            <a href="registrar_movimiento.php" class="btn btn-success">Registrar movimiento</a>
            <a href="logout.php" class="btn btn-outline-secondary">Cerrar sesión</a>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <!-- Formulario de búsqueda -->
    <form method="GET" action="productos.php" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="busqueda" class="form-control"
                   placeholder="Buscar por nombre o código..."
                   value="<?= htmlspecialchars($busqueda) ?>">
        </div>
        <div class="col-md-4">
            <select name="id_categoria" class="form-select">
                <option value="">Todas las categorías</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= $c['id_categoria'] ?>"
                        <?= $id_categoria == $c['id_categoria'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-secondary w-100">Buscar</button>
            <?php if ($busqueda !== '' || $id_categoria !== ''): ?>
                <a href="productos.php" class="btn btn-link">Limpiar filtro</a>
            <?php endif; ?>
        </div>
    </form>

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
                <tr><td colspan="6" class="text-center text-muted">No se encontraron productos.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
