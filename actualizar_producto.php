<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require 'config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: productos.php');
    exit;
}

$id_producto  = $_POST['id_producto'];
$codigo       = trim($_POST['codigo']);
$nombre       = trim($_POST['nombre']);
$descripcion  = trim($_POST['descripcion']);
$id_categoria = $_POST['id_categoria'];
$precio       = $_POST['precio'];
$stock_actual = $_POST['stock_actual'];
$stock_minimo = $_POST['stock_minimo'];

// ============================================
// VALIDACIÓN SERVER-SIDE
// ============================================
$errores = [];

if ($codigo === '' || $nombre === '' || $id_categoria === '') {
    $errores[] = "Código, nombre y categoría son obligatorios.";
}
if (!is_numeric($precio) || $precio < 0) {
    $errores[] = "El precio debe ser un número mayor o igual a 0.";
}
if (!is_numeric($stock_actual) || $stock_actual < 0) {
    $errores[] = "El stock actual debe ser un número mayor o igual a 0.";
}
if (!is_numeric($stock_minimo) || $stock_minimo < 0) {
    $errores[] = "El stock mínimo debe ser un número mayor o igual a 0.";
}

// Código único, pero EXCLUYENDO el propio producto que estamos editando
if ($codigo !== '') {
    $stmt = $conexion->prepare("SELECT id_producto FROM producto WHERE codigo = :codigo AND id_producto != :id");
    $stmt->execute(['codigo' => $codigo, 'id' => $id_producto]);
    if ($stmt->fetch()) {
        $errores[] = "Ya existe otro producto con ese código.";
    }
}

if (count($errores) > 0) {
    $mensaje = implode(' ', $errores);
    header('Location: editar_producto.php?id=' . $id_producto . '&error=' . urlencode($mensaje));
    exit;
}

// ============================================
// ACTUALIZACIÓN
// ============================================
$sql = "UPDATE producto
        SET codigo = :codigo, nombre = :nombre, descripcion = :descripcion,
            precio = :precio, stock_actual = :stock_actual, stock_minimo = :stock_minimo,
            id_categoria = :id_categoria
        WHERE id_producto = :id";
$stmt = $conexion->prepare($sql);
$stmt->execute([
    'codigo'       => $codigo,
    'nombre'       => $nombre,
    'descripcion'  => $descripcion,
    'precio'       => $precio,
    'stock_actual' => $stock_actual,
    'stock_minimo' => $stock_minimo,
    'id_categoria' => $id_categoria,
    'id'           => $id_producto,
]);

header('Location: productos.php?msg=' . urlencode('Producto actualizado correctamente.'));
exit;
