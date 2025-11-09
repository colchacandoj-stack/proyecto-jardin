<?php
// curso.php
include("conexion.php");

// Recibir el curso desde la URL
$curso_id = isset($_GET['curso']) ? intval($_GET['curso']) : 0;

// Obtener nombre del curso
$cursos = [1 => "Inicial 1", 2 => "Inicial 2"];
$nombre_curso = $cursos[$curso_id] ?? "Curso desconocido";

// Consultar estudiantes de este curso
$sql = "SELECT id, nombre FROM estudiantes WHERE curso_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $curso_id);
$stmt->execute();
$result = $stmt->get_result();
$estudiantes = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?php echo $nombre_curso; ?> - Gestión_
