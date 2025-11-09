<?php
session_start();

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "happy_estudiantes";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recibir datos del formulario
$nombre = trim($_POST['nombre']);
$apellido = trim($_POST['apellido']);

// ❶ Buscar al estudiante sin comparar curso
$sql = "SELECT * FROM estudiantes 
        WHERE LOWER(nombre) = LOWER('$nombre') 
        AND LOWER(apellido) = LOWER('$apellido')";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $estudiante = $result->fetch_assoc();

    // Guardar datos del alumno en sesión
    $_SESSION["id_estudiante"] = $estudiante["id"];
    $_SESSION["nombre"] = $estudiante["nombre"];
    $_SESSION["apellido"] = $estudiante["apellido"];
    $_SESSION["curso"] = $estudiante["curso"]; // ← curso REAL de la BD

    // ❷ Redirigir según el curso en la BD
    if ($estudiante["curso"] == "1") {
        header("Location: niveles_juegos1.php");
    } elseif ($estudiante["curso"] == "2") {
        header("Location: niveles_juegos2.php");
    } else {
        echo "Curso no configurado.";
    }

    exit();
    
} else {
    echo "<p style='color:red; text-align:center; font-family:Comic Sans MS;'>
            ⚠️ Estudiante no registrado en el centro infantil.
          </p>";
}

$conn->close();
?>
