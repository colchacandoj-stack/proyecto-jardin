<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");

include("conexion.php");

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "No se recibió JSON válido"
    ]);
    exit;
}

// 📌 Extraemos datos del JSON
$student_id = $data["student_id"];
$area       = $data["area"];
$actividad  = $data["actividad"];
$pregunta   = $data["pregunta"];
$correcto   = $data["correcto"];
$intentos   = $data["intentos"];

// 💾 Insertar en la base de datos
$sql = "INSERT INTO progreso (student_id, area, actividad, pregunta, correcto, intentos) 
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("isssii", $student_id, $area, $actividad, $pregunta, $correcto, $intentos);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Progreso guardado correctamente",
        "data" => $data
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al guardar: " . $stmt->error
    ]);
}
