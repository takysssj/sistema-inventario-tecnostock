<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require 'config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registrar_movimiento.php');
    exit;
}

$id_producto = $_POST['id_producto'];
$tipo        = $_POST['tipo'];
$cantidad    = $_POST['cantidad'];
$observacion = trim($_POST['observacion']);
$id_usuario  = $_SESSION['id_usuario'];

// ============================================
// VALIDACIÓN SERVER-SIDE
// ============================================
$errores = [];

if ($id_producto === '' || !is_numeric($id_producto)) {
    $errores[] = "Debes seleccionar un producto.";
}
if (!in_array($tipo, ['entrada', 'salida'])) {
    $errores[] = "Tipo de movimiento inválido.";
}
if (!is_numeric($cantidad) || $cantidad <= 0) {
    $errores[] = "La cantidad debe ser un número mayor a 0.";
}

if (count($errores) > 0) {
    header('Location: registrar_movimiento.php?error=' . urlencode(implode(' ', $errores)));
    exit;
}

// Buscamos el producto para conocer su stock actual
$stmt = $conexion->prepare("SELECT * FROM producto WHERE id_producto = :id AND estado = 1");
$stmt->execute(['id' => $id_producto]);
$producto = $stmt->fetch();

if (!$producto) {
    header('Location: registrar_movimiento.php?error=' . urlencode('Producto no encontrado.'));
    exit;
}

// Calculamos el nuevo stock según el tipo de movimiento
if ($tipo === 'entrada') {
    $nuevo_stock = $producto['stock_actual'] + $cantidad;
} else { // salida
    $nuevo_stock = $producto['stock_actual'] - $cantidad;

    // REGLA DE NEGOCIO CLAVE: una salida nunca puede dejar el stock en negativo
    if ($nuevo_stock < 0) {
        $mensaje = "No hay suficiente stock. Stock disponible: {$producto['stock_actual']}, intentaste sacar {$cantidad}.";
        header('Location: registrar_movimiento.php?error=' . urlencode($mensaje));
        exit;
    }
}

// ============================================
// TRANSACCIÓN: insertar movimiento + actualizar stock, todo o nada
// ============================================
try {
    $conexion->beginTransaction();

    // 1. Registramos el movimiento
    $sql = "INSERT INTO movimiento (tipo, cantidad, observacion, id_producto, id_usuario)
            VALUES (:tipo, :cantidad, :observacion, :id_producto, :id_usuario)";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        'tipo'        => $tipo,
        'cantidad'    => $cantidad,
        'observacion' => $observacion,
        'id_producto' => $id_producto,
        'id_usuario'  => $id_usuario,
    ]);

    // 2. Actualizamos el stock del producto
    $sql2 = "UPDATE producto SET stock_actual = :nuevo_stock WHERE id_producto = :id";
    $stmt2 = $conexion->prepare($sql2);
    $stmt2->execute([
        'nuevo_stock' => $nuevo_stock,
        'id'          => $id_producto,
    ]);

    $conexion->commit();

} catch (Exception $e) {
    $conexion->rollBack();
    header('Location: registrar_movimiento.php?error=' . urlencode('Ocurrió un error al registrar el movimiento.'));
    exit;
}

header('Location: productos.php?msg=' . urlencode('Movimiento registrado correctamente. Stock actualizado.'));
exit;
