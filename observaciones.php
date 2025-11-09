<?php
include("conexion.php");
session_start();

// 🔐 Verificar sesión activa
if (!isset($_SESSION['docente_id'])) {
  header("Location: acceso2.php");
  exit();
}

$docente_id = $_SESSION['docente_id'];

// 🔹 Obtener lista de estudiantes del docente logueado
$sql = "SELECT id, CONCAT(nombre, ' ', apellido) AS estudiante, curso 
        FROM estudiantes 
        WHERE id_docente = $docente_id
        ORDER BY curso, nombre;";
$resultado = mysqli_query($conexion, $sql);
$estudiantes = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
  $estudiantes[] = $fila;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>📝 Observaciones Personalizadas - Sunshine Academy</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #fffde7, #f1f8e9);
      margin: 0;
      padding: 0;
      color: #2e4624;
    }
    .navbar {
      background: linear-gradient(90deg, #aed581, #81c784, #fff176);
      padding: 18px;
      text-align: center;
      color: #2e4624;
      font-size: 26px;
      font-weight: bold;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      position: relative;
    }
    .btn-volver {
      position: absolute;
      right: 30px;
      top: 14px;
      background: #37BC7D;
      color: white;
      border: none;
      border-radius: 10px;
      padding: 10px 18px;
      cursor: pointer;
      font-size: 16px;
    }
    .btn-volver:hover {
      opacity: 0.9;
      transform: scale(1.05);
    }
    .contenedor {
      width: 90%;
      max-width: 1100px;
      margin: 30px auto;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
      padding: 30px;
    }
    h1 {
      text-align: center;
      color: #33691e;
      margin-bottom: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      text-align: left;
      padding: 10px;
      border-bottom: 1px solid #c8e6c9;
      vertical-align: top;
    }
    th {
      background: #a5d6a7;
      color: #1b5e20;
      text-align: center;
    }
    textarea {
      width: 95%;
      height: 70px;
      border-radius: 10px;
      border: 1px solid #c8e6c9;
      padding: 8px;
      font-size: 14px;
      resize: none;
    }
    button.guardar {
      background: #81c784;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 15px;
      margin-top: 8px;
      transition: 0.3s;
    }
    button.guardar:hover {
      background: #66bb6a;
      transform: scale(1.05);
    }
    .mensaje {
      text-align: center;
      color: #2e7d32;
      font-weight: bold;
      margin-top: 20px;
      display: none;
    }
  </style>
</head>
<body>

  <div class="navbar">
    🌞 Sunshine Academy | Observaciones Personalizadas
    <button class="btn-volver" onclick="window.location.href='docentes1.html'">🏠 Volver al inicio</button>
  </div>

  <div class="contenedor">
    <h1>📝 Observaciones Personalizadas</h1>
    <p style="text-align:center;">Aquí puedes redactar observaciones individuales para tus estudiantes según su progreso en los juegos educativos.</p>

    <table>
      <thead>
        <tr>
          <th>Estudiante</th>
          <th>Curso</th>
          <th>Observación</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($estudiantes as $e): ?>
          <tr>
            <td><strong><?= htmlspecialchars($e['estudiante']) ?></strong></td>
            <td><?= htmlspecialchars($e['curso']) ?></td>
            <td>
              <textarea id="obs_<?= $e['id'] ?>" placeholder="Escribe tu observación aquí..."></textarea>
            </td>
            <td>
              <button class="guardar" onclick="guardarTemporal(<?= $e['id'] ?>)">Guardar</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div id="mensaje" class="mensaje">✅ Observaciones guardadas temporalmente</div>
  </div>

  <script>
    function guardarTemporal(id) {
      const textarea = document.getElementById('obs_' + id);
      const texto = textarea.value.trim();
      if (texto === '') {
        alert('Por favor, escribe una observación antes de guardar.');
        return;
      }

      // Guardado temporal en el navegador
      sessionStorage.setItem('observacion_' + id, texto);

      // Mostrar mensaje
      const msg = document.getElementById('mensaje');
      msg.style.display = 'block';
      msg.textContent = "✅ Observación para el estudiante " + id + " registrada temporalmente.";

      setTimeout(() => { msg.style.display = 'none'; }, 3000);
    }
  </script>

</body>
</html>
