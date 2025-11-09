<?php
include("conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiar y normalizar entradas
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);

    if (empty($nombre) || empty($apellido)) {
        echo "<script>alert('Por favor, ingrese nombre y apellido.'); window.history.back();</script>";
        exit;
    }

    // Evitar inyección SQL
    $nombre = mysqli_real_escape_string($conexion, $nombre);
    $apellido = mysqli_real_escape_string($conexion, $apellido);

    // Buscar al docente
    $sql = "SELECT * FROM docentes WHERE nombre = '$nombre' AND apellido = '$apellido' LIMIT 1";
    $resultado = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $docente = mysqli_fetch_assoc($resultado);
        $curso = intval($docente['curso']);

        // Guardar sesión
        $_SESSION['docente_id'] = $docente['id'];
        $_SESSION['nombre'] = $docente['nombre'];
        $_SESSION['apellido'] = $docente['apellido'];
        $_SESSION['curso'] = $curso;

        // Redirección según curso
        if ($curso === 1) {
            header("Location: docentes1.html");
            exit;
        } elseif ($curso === 2) {
            header("Location: docentes2.html");
            exit;
        } else {
            echo "<script>alert('El docente no tiene un curso asignado.'); window.history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('❌ Nombre o apellido incorrecto'); window.history.back();</script>";
        exit;
    }
} else {
    header("Location: acceso2.php");
    exit;
}
?>
