<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require 'config/conexion.php';

// El id del producto viene por la URL: editar_producto.php?id=3
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: productos.php');
    exit;
}
$id = $_GET['id'];

// Buscamos el producto
$stmt = $conexion->prepare("SELECT * FROM producto WHERE id_producto = :id");
$stmt->execute(['id' => $id]);
$producto = $stmt->fetch();

if (!$producto) {
    header('Location: productos.php?msg=' . urlencode('Producto no encontrado.'));
    exit;
}

// Traemos las categorías para el <select>
$categorias = $conexion->query("SELECT * FROM categoria WHERE estado = 1 ORDER BY nombre")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto - TecnoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/estilos.css" rel="stylesheet">
   
</head>
<body class="bg-light">
<?php include 'navbar.php'; ?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4">Editar producto</h3>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
                    <?php endif; ?>

                    <form action="actualizar_producto.php" method="POST" id="formProducto">
                        <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Código</label>
                            <input type="text" name="codigo" class="form-control" required maxlength="50"
                                   value="<?= htmlspecialchars($producto['codigo']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required maxlength="150"
                                   value="<?= htmlspecialchars($producto['nombre']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" maxlength="255"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <select name="id_categoria" class="form-select" required>
                                <?php foreach ($categorias as $c): ?>
                                    <option value="<?= $c['id_categoria'] ?>"
                                        <?= $c['id_categoria'] == $producto['id_categoria'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label class="form-label">Precio</label>
                                <input type="number" name="precio" class="form-control" min="0" step="1" required
                                       value="<?= $producto['precio'] ?>">
                            </div>
                            <div class="col mb-3">
                                <label class="form-label">Stock actual</label>
                                <input type="number" name="stock_actual" class="form-control" min="0" step="1" required
                                       value="<?= $producto['stock_actual'] ?>">
                            </div>
                            <div class="col mb-3">
                                <label class="form-label">Stock mínimo</label>
                                <input type="number" name="stock_minimo" class="form-control" min="0" step="1" required
                                       value="<?= $producto['stock_minimo'] ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        <a href="productos.php" class="btn btn-outline-secondary">Cancelar</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('formProducto').addEventListener('submit', function (e) {
    const precio = parseFloat(document.querySelector('[name="precio"]').value);
    const stock = parseInt(document.querySelector('[name="stock_actual"]').value);
    const stockMin = parseInt(document.querySelector('[name="stock_minimo"]').value);

    if (precio < 0 || stock < 0 || stockMin < 0) {
        alert('El precio y el stock no pueden ser negativos.');
        e.preventDefault();
    }
});
</script>

</body>
</html>
