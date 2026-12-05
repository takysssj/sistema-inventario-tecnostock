<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require 'config/conexion.php';

// Traemos las categorías para el <select>
$categorias = $conexion->query("SELECT * FROM categoria WHERE estado = 1 ORDER BY nombre")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo producto - TecnoStock</title>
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
                    <h3 class="mb-4">Registrar producto</h3>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
                    <?php endif; ?>

                    <form action="guardar_producto.php" method="POST" id="formProducto">
                        <div class="mb-3">
                            <label class="form-label">Código</label>
                            <input type="text" name="codigo" class="form-control" required maxlength="50">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required maxlength="150">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" maxlength="255"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <select name="id_categoria" class="form-select" required>
                                <option value="">-- Selecciona una categoría --</option>
                                <?php foreach ($categorias as $c): ?>
                                    <option value="<?= $c['id_categoria'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label class="form-label">Precio</label>
                                <input type="number" name="precio" class="form-control" min="0" step="1" required>
                            </div>
                            <div class="col mb-3">
                                <label class="form-label">Stock inicial</label>
                                <input type="number" name="stock_actual" class="form-control" min="0" step="1" required>
                            </div>
                            <div class="col mb-3">
                                <label class="form-label">Stock mínimo</label>
                                <input type="number" name="stock_minimo" class="form-control" min="0" step="1" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar producto</button>
                        <a href="productos.php" class="btn btn-outline-secondary">Cancelar</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Validación básica en el navegador (además de la validación en PHP)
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
