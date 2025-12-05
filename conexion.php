<?php
$host = "localhost";
$usuario = "root";
$password = "usbw";
$base_de_datos = "channel37501kmpg"; // <- reemplaza TUCLAVE

$conexion = new mysqli($host, $usuario, $password, $base_de_datos);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8");
?>
