<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require 'config/conexion.php';

// ============================================
// KPI 1: Total de productos activos
// ============================================
$total_productos = $conexion->query("SELECT COUNT(*) AS total FROM producto WHERE estado = 1")->fetch()['total'];

// ============================================
// KPI 2: Valor total del inventario (precio * stock)
// ============================================
$valor_inventario = $conexion->query("SELECT SUM(precio * stock_actual) AS valor FROM producto WHERE estado = 1")->fetch()['valor'];
$valor_inventario = $valor_inventario ?? 0;

// ============================================
// KPI 3: Productos con stock bajo
// ============================================
$stock_bajo = $conexion->query("SELECT COUNT(*) AS total FROM producto WHERE estado = 1 AND stock_actual <= stock_minimo")->fetch()['total'];

// ============================================
// KPI 4: Movimientos de los últimos 7 días
// ============================================
$movimientos_semana = $conexion->query("
    SELECT COUNT(*) AS total FROM movimiento
    WHERE fecha_hora >= DATE_SUB(NOW(), INTERVAL 7 DAY)
")->fetch()['total'];

// ============================================
// Gráfico 1: Stock total por categoría
// ============================================
$stmt = $conexion->query("
    SELECT c.nombre AS categoria, SUM(p.stock_actual) AS stock_total
    FROM producto p
    JOIN categoria c ON p.id_categoria = c.id_categoria
    WHERE p.estado = 1
    GROUP BY c.nombre
    ORDER BY stock_total DESC
");
$datos_categoria = $stmt->fetchAll();
$labels_categoria = array_column($datos_categoria, 'categoria');
$valores_categoria = array_column($datos_categoria, 'stock_total');

// ============================================
// Gráfico 2: Entradas vs Salidas, últimos 7 días
// ============================================
$stmt = $conexion->query("
    SELECT DATE(fecha_hora) AS dia,
           SUM(CASE WHEN tipo = 'entrada' THEN cantidad ELSE 0 END) AS entradas,
           SUM(CASE WHEN tipo = 'salida' THEN cantidad ELSE 0 END) AS salidas
    FROM movimiento
    WHERE fecha_hora >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(fecha_hora)
    ORDER BY dia ASC
");
$datos_movimientos = $stmt->fetchAll();
$labels_dias = array_column($datos_movimientos, 'dia');
$valores_entradas = array_column($datos_movimientos, 'entradas');
$valores_salidas = array_column($datos_movimientos, 'salidas');

// ============================================
// Tabla: Top 5 productos más urgentes de reponer
// (menor diferencia entre stock actual y mínimo, priorizando los que ya están en alerta)
// ============================================
$stmt = $conexion->query("
    SELECT nombre, codigo, stock_actual, stock_minimo,
           (stock_actual - stock_minimo) AS diferencia
    FROM producto
    WHERE estado = 1
    ORDER BY diferencia ASC
    LIMIT 5
");
$productos_urgentes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - TecnoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/estilos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
</head>
<body class="bg-light">
<?php include 'navbar.php'; ?>

<div class="container mb-5">

    <h2 class="mb-4">Dashboard</h2>

    <!-- Tarjetas KPI -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="text-muted small">Productos activos</div>
                    <div class="fs-2 fw-bold" style="color: var(--tecno-primary);"><?= $total_productos ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="text-muted small">Valor del inventario</div>
                    <div class="fs-2 fw-bold" style="color: var(--tecno-accent);">
                        $<?= number_format($valor_inventario, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="text-muted small">Con stock bajo</div>
                    <div class="fs-2 fw-bold text-danger"><?= $stock_bajo ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="text-muted small">Movimientos (7 días)</div>
                    <div class="fs-2 fw-bold" style="color: var(--tecno-primary);"><?= $movimientos_semana ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Stock por categoría</h5>
                    <canvas id="graficoCategoria" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Entradas vs. Salidas (últimos 7 días)</h5>
                    <canvas id="graficoMovimientos" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de productos urgentes -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Productos más urgentes de reponer</h5>
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Stock actual</th>
                        <th>Stock mínimo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos_urgentes as $p): ?>
                        <tr class="<?= $p['stock_actual'] <= $p['stock_minimo'] ? 'table-danger' : '' ?>">
                            <td><?= htmlspecialchars($p['codigo']) ?></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= $p['stock_actual'] ?></td>
                            <td><?= $p['stock_minimo'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($productos_urgentes) === 0): ?>
                        <tr><td colspan="4" class="text-center text-muted">No hay productos registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
// Gráfico de barras: stock por categoría
new Chart(document.getElementById('graficoCategoria'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels_categoria) ?>,
        datasets: [{
            label: 'Stock total',
            data: <?= json_encode($valores_categoria) ?>,
            backgroundColor: '#2EC4B6'
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// Gráfico de líneas: entradas vs salidas
new Chart(document.getElementById('graficoMovimientos'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labels_dias) ?>,
        datasets: [
            {
                label: 'Entradas',
                data: <?= json_encode($valores_entradas) ?>,
                borderColor: '#2EC4B6',
                backgroundColor: 'rgba(46,196,182,0.15)',
                tension: 0.3,
                fill: true
            },
            {
                label: 'Salidas',
                data: <?= json_encode($valores_salidas) ?>,
                borderColor: '#E63946',
                backgroundColor: 'rgba(230,57,70,0.15)',
                tension: 0.3,
                fill: true
            }
        ]
    },
    options: {
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>
