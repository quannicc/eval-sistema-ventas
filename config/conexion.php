<?php
// Conexión única para las pantallas nuevas (tienda, portal y panel).
// Los módulos CRUD originales siguen usando la conexión de su propio modelo.php

// BASE_URL = carpeta del proyecto dentro del servidor (por ejemplo "/eval" en XAMPP)
$raizProyecto = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
$raizServidor = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$base = ($raizServidor !== '' && strpos($raizProyecto, $raizServidor) === 0) ? substr($raizProyecto, strlen($raizServidor)) : '';
define('BASE_URL', rtrim($base, '/'));

function db() {
    static $conexion = null;
    if ($conexion === null) {
        //nombre BD y credenciales
        $conexion = new PDO("mysql:host=localhost;dbname=eval_db;charset=utf8mb4", "root", "");//cambiar por el nombre de la bd , su usuario y pass
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $conexion->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    }
    return $conexion;
}
?>
