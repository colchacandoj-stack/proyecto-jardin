<?php
$host = "localhost"; 
$usuario = "root"; 
$clave = ""; 
$bd = "happy_estudiantes";

// Crear conexión
$conexion = mysqli_connect($host, $usuario, $clave, $bd);

// Verificar conexión
if (!$conexion) {
    die(json_encode([
        'ok' => false,
        'error' => 'db_connection_failed',
        'mensaje' => mysqli_connect_error()
    ]));
}

// Configurar codificación UTF-8
mysqli_set_charset($conexion, "utf8mb4");

// ⚠️ Importante: no imprimas nada aquí
// para evitar romper las respuestas JSON
?>
