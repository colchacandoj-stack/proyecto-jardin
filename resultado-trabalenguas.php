<?php
session_start();
include("conexion.php"); // o ajusta la ruta según tu proyecto

if (isset($_SESSION['estudiante_id'])) {
    $estudiante_id = $_SESSION['estudiante_id'];
    $juego = "Trabalenguas";
    $palabra = $_POST['palabra'];
    $respuesta = $_POST['respuesta'];
    $correcta = 1; // se marca como completado
    $tiempo_juego = $_POST['tiempo_juego'] ?? 0;
    $intentos = $_POST['intentos'] ?? 1;
    $nivel = "Basico2"; // o lo que corresponda

    $sql = "INSERT INTO resultado_juego (estudiante_id, juego, palabra, respuesta, correcta, fecha, tiempo_juego, intentos, nivel)
            VALUES (?, ?, ?, ?, ?, NOW(), ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("isssiiis", $estudiante_id, $juego, $palabra, $respuesta, $correcta, $tiempo_juego, $intentos, $nivel);

    if ($stmt->execute()) {
        echo "ok";
    } else {
        echo "error: " . $stmt->error;
    }

    $stmt->close();
    $conexion->close();
} else {
    echo "error_sesion";
}
?>
