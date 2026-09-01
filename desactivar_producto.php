<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
require 'config/conexion.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: productos.php');
    exit;
}
$id = $_GET['id'];

// Regla de negocio: nunca se elimina un producto, solo se marca como inactivo (estado = 0)
$stmt = $conexion->prepare("UPDATE producto SET estado = 0 WHERE id_producto = :id");
$stmt->execute(['id' => $id]);

header('Location: productos.php?msg=' . urlencode('Producto desactivado correctamente.'));
exit;
