<?php
session_start();
require 'config/conexion.php';

// Solo procesar si llegó por POST (evita acceso directo raro a este archivo)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$correo = trim($_POST['correo']);
$clave  = $_POST['clave'];

// Consulta preparada: buscamos al usuario por correo (y que esté activo)
$sql = "SELECT * FROM usuario WHERE correo = :correo AND estado = 1";
$stmt = $conexion->prepare($sql);
$stmt->execute(['correo' => $correo]);
$usuario = $stmt->fetch();

// Verificamos que exista el usuario Y que la clave coincida con el hash guardado
if ($usuario && password_verify($clave, $usuario['clave'])) {

    // Login correcto: guardamos datos en la sesión
    $_SESSION['id_usuario'] = $usuario['id_usuario'];
    $_SESSION['nombre']     = $usuario['nombre'];

    header('Location: panel.php');
    exit;

} else {
    // Login incorrecto: volvemos al formulario con un mensaje de error
    header('Location: login.php?error=1');
    exit;
}
