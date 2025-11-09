<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");
include("conexion.php");

//  Verificar sesión activa
if (!isset($_SESSION["id_estudiante"])) {
    echo json_encode(["success" => false, "message" => "Sesión no activa"]);
    exit;
}

$estudiante_id = $_SESSION["id_estudiante"];

//  Recibir los datos desde fetch()
$juego        = $_POST["juego"] ?? '';
$palabra      = $_POST["palabra"] ?? '';
$respuesta    = $_POST["respuesta"] ?? '';
$correcta     = isset($_POST["correcta"]) ? intval($_POST["correcta"]) : 0;
$tiempo_juego = isset($_POST["tiempo_juego"]) ? intval($_POST["tiempo_juego"]) : 0;
$intentos     = isset($_POST["intentos"]) ? intval($_POST["intentos"]) : 0;
$nivel        = $_POST["nivel"] ?? '';

//  Validación básica
if (empty($juego) || empty($palabra) || empty($respuesta)) {
    echo json_encode(["success" => false, "message" => "Faltan datos"]);
    exit;
}

//  Insertar en la base de datos
$sql = "INSERT INTO resultado_juego 
        (estudiante_id, juego, palabra, respuesta, correcta, tiempo_juego, intentos, nivel, fecha) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Error en la preparación: " . $conexion->error]);
    exit;
}

$stmt->bind_param(
    "isssiiis",
    $estudiante_id,
    $juego,
    $palabra,
    $respuesta,
    $correcta,
    $tiempo_juego,
    $intentos,
    $nivel
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "✅ Resultado guardado correctamente",
        "data" => [
            "juego" => $juego,
            "palabra" => $palabra,
            "respuesta" => $respuesta,
            "correcta" => $correcta,
            "tiempo_juego" => $tiempo_juego,
            "intentos" => $intentos,
            "nivel" => $nivel
        ]
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "❌ Error al guardar: " . $stmt->error
    ]);
}

$stmt->close();
$conexion->close();
?>
