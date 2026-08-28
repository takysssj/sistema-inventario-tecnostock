<?php
// Este archivo es SOLO para generar el hash una vez. Después lo puedes borrar.
$clave = '123456';
$hash = password_hash($clave, PASSWORD_DEFAULT);
echo "Hash generado para la clave '123456':<br><br>";
echo $hash;
?>
