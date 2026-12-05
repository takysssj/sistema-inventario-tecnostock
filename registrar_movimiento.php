<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require 'config/conexion.php';

// Traemos los productos activos para el <select>
$productos = $conexion->query("SELECT * FROM producto WHERE estado = 1 ORDER BY nombre")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar movimiento - TecnoStock</title>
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
                    <h3 class="mb-4">Registrar movimiento de stock</h3>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
                    <?php endif; ?>

                    <form action="guardar_movimiento.php" method="POST" id="formMovimiento">
                        <div class="mb-3">
                            <label class="form-label">Producto</label>
                            <select name="id_producto" id="selectProducto" class="form-select" required>
                                <option value="">-- Selecciona un producto --</option>
                                <?php foreach ($productos as $p): ?>
                                    <option value="<?= $p['id_producto'] ?>" data-stock="<?= $p['stock_actual'] ?>">
                                        <?= htmlspecialchars($p['nombre']) ?> (Stock actual: <?= $p['stock_actual'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo de movimiento</label>
                            <select name="tipo" class="form-select" required>
                                <option value="entrada">Entrada (aumenta stock)</option>
                                <option value="salida">Salida (disminuye stock)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Cantidad</label>
                            <input type="number" name="cantidad" class="form-control" min="1" step="1" required>
                            <small class="text-muted" id="stockDisponible"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Observación (opcional)</label>
                            <input type="text" name="observacion" class="form-control" maxlength="255">
                        </div>

                        <button type="submit" class="btn btn-primary">Registrar movimiento</button>
                        <a href="productos.php" class="btn btn-outline-secondary">Cancelar</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Mostramos el stock disponible del producto seleccionado, como ayuda visual
const selectProducto = document.getElementById('selectProducto');
const stockDisponible = document.getElementById('stockDisponible');

selectProducto.addEventListener('change', function () {
    const opcion = this.options[this.selectedIndex];
    const stock = opcion.getAttribute('data-stock');
    stockDisponible.textContent = stock ? `Stock disponible: ${stock}` : '';
});

// Validación básica en el navegador
document.getElementById('formMovimiento').addEventListener('submit', function (e) {
    const cantidad = parseInt(document.querySelector('[name="cantidad"]').value);
    if (cantidad <= 0 || isNaN(cantidad)) {
        alert('La cantidad debe ser mayor a 0.');
        e.preventDefault();
    }
});
</script>

</body>
</html>
