<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require 'config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registrar_producto.php');
    exit;
}

// Recogemos y limpiamos los datos del formulario
$codigo       = trim($_POST['codigo']);
$nombre       = trim($_POST['nombre']);
$descripcion  = trim($_POST['descripcion']);
$id_categoria = $_POST['id_categoria'];
$precio       = $_POST['precio'];
$stock_actual = $_POST['stock_actual'];
$stock_minimo = $_POST['stock_minimo'];

// ============================================
// VALIDACIÓN SERVER-SIDE (obligatoria, no basta con JS)
// ============================================
$errores = [];

if ($codigo === '' || $nombre === '' || $id_categoria === '') {
    $errores[] = "Código, nombre y categoría son obligatorios.";
}
if (!is_numeric($precio) || $precio < 0) {
    $errores[] = "El precio debe ser un número mayor o igual a 0.";
}
if (!is_numeric($stock_actual) || $stock_actual < 0) {
    $errores[] = "El stock inicial debe ser un número mayor o igual a 0.";
}
if (!is_numeric($stock_minimo) || $stock_minimo < 0) {
    $errores[] = "El stock mínimo debe ser un número mayor o igual a 0.";
}

// Verificamos que el código no esté repetido (regla de negocio: código único)
if ($codigo !== '') {
    $stmt = $conexion->prepare("SELECT id_producto FROM producto WHERE codigo = :codigo");
    $stmt->execute(['codigo' => $codigo]);
    if ($stmt->fetch()) {
        $errores[] = "Ya existe un producto con ese código.";
    }
}

if (count($errores) > 0) {
    $mensaje = implode(' ', $errores);
    header('Location: registrar_producto.php?error=' . urlencode($mensaje));
    exit;
}

// ============================================
// INSERCIÓN (con consulta preparada, sin excepciones)
// ============================================
$sql = "INSERT INTO producto (codigo, nombre, descripcion, precio, stock_actual, stock_minimo, id_categoria, estado)
        VALUES (:codigo, :nombre, :descripcion, :precio, :stock_actual, :stock_minimo, :id_categoria, 1)";
$stmt = $conexion->prepare($sql);
$stmt->execute([
    'codigo'       => $codigo,
    'nombre'       => $nombre,
    'descripcion'  => $descripcion,
    'precio'       => $precio,
    'stock_actual' => $stock_actual,
    'stock_minimo' => $stock_minimo,
    'id_categoria' => $id_categoria,
]);

header('Location: productos.php?msg=' . urlencode('Producto registrado correctamente.'));
exit;
