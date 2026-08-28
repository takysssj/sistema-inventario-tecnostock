<?php
// =========================================================
// Archivo de conexión a la base de datos - TecnoStock
// Usa PDO con consultas preparadas (requisito del caso)
// =========================================================

// Datos de conexión (ajusta si tu MySQL tiene contraseña distinta)
$host   = '127.0.0.1';
$dbname = 'tecnostock';
$user   = 'root';
$pass   = '';   // por defecto XAMPP no trae contraseña en root

try {
    $conexion = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );

    // Que PDO lance excepciones si algo falla (en vez de fallar en silencio)
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Que devuelva arrays asociativos (más fácil de manejar en PHP)
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Nunca mostrar el error real de la BD al usuario final (riesgo de seguridad)
    // Pero mientras desarrollas, te sirve verlo:
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
