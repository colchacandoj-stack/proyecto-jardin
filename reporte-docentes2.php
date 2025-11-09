<?php
include("conexion.php");
session_start();

// 🔐 Verificar sesión activa
if (!isset($_SESSION['docente_id'])) {
  header("Location: acceso2.php");
  exit();
}

$docente_id = $_SESSION['docente_id'];

// =====================================
// 📊 CONSULTA PRINCIPAL
// =====================================
$sql = "
SELECT 
    e.id AS estudiante_id,
    CONCAT(e.nombre, ' ', e.apellido) AS estudiante,
    e.curso,
    r.juego,
    COUNT(r.id) AS intentos,
    SUM(r.correcta) AS aciertos,
    ROUND((SUM(r.correcta)/COUNT(r.id))*100,1) AS promedio
FROM resultado_juego r
JOIN estudiantes e ON e.id = r.estudiante_id
WHERE e.id_docente = $docente_id
GROUP BY e.id, r.juego
ORDER BY e.curso, estudiante;
";
$resultado = mysqli_query($conexion, $sql);

$datos = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
  $datos[] = $fila;
}

// ==============================
// 📈 CÁLCULOS ESTADÍSTICOS
// ==============================
$promediosPorEstudiante = [];
$promediosPorJuego = [];

foreach ($datos as $fila) {
  $promediosPorEstudiante[$fila['estudiante']][] = $fila['promedio'];
  $promediosPorJuego[$fila['juego']][] = $fila['promedio'];
}

// Calcular promedios globales
$promediosFinales = [];
foreach ($promediosPorEstudiante as $nombre => $valores) {
  $promediosFinales[$nombre] = round(array_sum($valores) / count($valores), 1);
}

$mejor_estudiante = array_keys($promediosFinales, max($promediosFinales))[0] ?? "N/A";
$peor_estudiante = array_keys($promediosFinales, min($promediosFinales))[0] ?? "N/A";
$promedio_maximo = max($promediosFinales) ?: 0;
$promedio_minimo = min($promediosFinales) ?: 0;

$promediosJuegosFinales = [];
foreach ($promediosPorJuego as $juego => $valores) {
  $promediosJuegosFinales[$juego] = round(array_sum($valores) / count($valores), 1);
}
$mejor_juego = array_keys($promediosJuegosFinales, max($promediosJuegosFinales))[0] ?? "N/A";
$peor_juego = array_keys($promediosJuegosFinales, min($promediosJuegosFinales))[0] ?? "N/A";
$promedio_juego_max = max($promediosJuegosFinales) ?: 0;
$promedio_juego_min = min($promediosJuegosFinales) ?: 0;

// 📅 Fecha actual
$fecha_actual = date("d/m/Y H:i");

// 📊 Promedio general del grupo
$promedio_grupal = round(array_sum($promediosFinales) / (count($promediosFinales) ?: 1), 1);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>📊 Reporte Docente - Sunshine Academy</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #fffde7, #f1f8e9);
      color: #2e4624;
      margin: 0;
    }
    .navbar {
      background: linear-gradient(90deg, #aed581, #81c784, #fff176);
      padding: 20px;
      text-align: center;
      font-size: 28px;
      font-weight: bold;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .contenedor {
      width: 95%;
      max-width: 1300px;
      margin: 30px auto;
      background: #ffffff;
      border-radius: 15px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
      padding: 30px;
    }
    h1, h2 { text-align: center; color: #33691e; }
    p { text-align: center; font-size: 16px; color: #3e4e32; }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      font-size: 16px;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #c8e6c9;
      text-align: center;
    }
    th { background-color: #a5d6a7; color: #1b5e20; }
    tr:hover { background-color: #f1f8e9; }
    .btn-exportar {
      display: block;
      margin: 20px auto;
      padding: 12px 25px;
      font-size: 18px;
      color: white;
      background: linear-gradient(90deg, #81c784, #aed581);
      border: none;
      border-radius: 25px;
      cursor: pointer;
    }
    .graficos { margin-top: 40px; display: flex; flex-direction: column; align-items: center; gap: 60px; }
    canvas { width: 100% !important; max-width: 900px; height: 450px !important; }
    .analisis {
      background: #f9fbe7;
      border-left: 5px solid #8bc34a;
      padding: 15px;
      margin-top: 30px;
      border-radius: 10px;
      font-size: 16px;
      color: #2e4624;
    }
    .ranking {
      width: 90%;
      margin: 30px auto;
    }
    .ranking table {
      width: 100%;
      border-collapse: collapse;
      font-size: 16px;
    }
    .ranking th {
      background: #ffe082;
      color: #4e342e;
    }
    .ranking td {
      background: #fffde7;
      padding: 10px;
    }
    .ranking tr:hover {
      background: #fff9c4;
    }
    footer { text-align: center; margin-top: 40px; font-size: 14px; color: #555; }
  </style>
</head>
<body>

<div class="navbar">🌞 Sunshine Academy | Reporte Docente</div>

<div class="contenedor">
  <h1>📊 Seguimiento Académico de los Estudiantes</h1>
  <p><strong>Última actualización:</strong> <?= $fecha_actual ?></p>

  <p>Este informe muestra los resultados más recientes obtenidos por los estudiantes en los juegos educativos de Sunshine Academy. Los gráficos y análisis permiten al docente observar el progreso, identificar fortalezas y detectar áreas de refuerzo.</p>

  <!-- 📋 TABLA -->
  <table>
    <thead>
      <tr>
        <th>Curso</th>
        <th>Estudiante</th>
        <th>Juego</th>
        <th>Intentos</th>
        <th>Aciertos</th>
        <th>Promedio (%)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($datos as $fila): ?>
        <tr>
          <td><?= htmlspecialchars($fila['curso']) ?></td>
          <td><?= htmlspecialchars($fila['estudiante']) ?></td>
          <td><?= htmlspecialchars($fila['juego']) ?></td>
          <td><?= htmlspecialchars($fila['intentos']) ?></td>
          <td><?= htmlspecialchars($fila['aciertos']) ?></td>
          <td><?= htmlspecialchars($fila['promedio']) ?>%</td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <button class="btn-exportar" onclick="exportarExcel()">📥 Exportar a Excel</button>

  <div class="graficos">
    <!-- 🧮 PROMEDIO POR ESTUDIANTE -->
    <h2>📘 Promedio General por Estudiante</h2>
    <p>Representa el rendimiento promedio obtenido por cada estudiante en todos los juegos. Es útil para identificar a quienes requieren mayor refuerzo académico.</p>
    <canvas id="graficoEstudiantes"></canvas>
    <div class="analisis">
      📍 <strong><?= $mejor_estudiante ?></strong> tiene el mejor promedio general con <strong><?= $promedio_maximo ?>%</strong>.  
      En contraste, <strong><?= $peor_estudiante ?></strong> alcanza el promedio más bajo con <strong><?= $promedio_minimo ?>%</strong>.
    </div>

    <!-- 🎮 PROMEDIO POR JUEGO -->
    <h2>🎮 Promedio por Juego</h2>
    <p>Muestra el promedio global alcanzado en cada tipo de juego. Permite detectar qué actividades son más comprensibles para los niños y cuáles requieren ajustes.</p>
    <canvas id="graficoJuegos"></canvas>
    <div class="analisis">
      🧩 El juego con mejor rendimiento fue <strong><?= $mejor_juego ?></strong> (<strong><?= $promedio_juego_max ?>%</strong>),  
      mientras que el más desafiante fue <strong><?= $peor_juego ?></strong> (<strong><?= $promedio_juego_min ?>%</strong>).
    </div>

    <!-- 🏆 RANKING DE RENDIMIENTO -->
    <h2>🏆 Ranking de Rendimiento</h2>
    <p>Este ranking muestra a los estudiantes ordenados por su promedio general en los juegos. Sirve para reconocer a los que destacan y brindar apoyo a quienes tienen un desempeño menor.</p>
    <div class="ranking">
      <table>
        <thead>
          <tr>
            <th>Puesto</th>
            <th>Estudiante</th>
            <th>Promedio General (%)</th>
          </tr>
        </thead>
        <tbody id="tablaRanking"></tbody>
      </table>
    </div>
    <div class="analisis">
      🏅 Se observa que <strong><?= $mejor_estudiante ?></strong> lidera el grupo con <strong><?= $promedio_maximo ?>%</strong>,  
      mientras que <strong><?= $peor_estudiante ?></strong> necesita más refuerzo, alcanzando <strong><?= $promedio_minimo ?>%</strong>.
    </div>

    <!-- 🎯 ACIERTOS VS INTENTOS -->
    <h2>🎯 Comparación de Aciertos vs Intentos Totales</h2>
    <p>Permite visualizar el nivel de precisión de cada estudiante comparando la cantidad de intentos realizados con los aciertos obtenidos.</p>
    <canvas id="graficoAciertosIntentos"></canvas>

    <!-- 📊 CONCLUSIÓN GLOBAL -->
    <div class="analisis">
      🌱 En general, el grupo presenta un promedio de rendimiento del <strong><?= $promedio_grupal ?>%</strong>.  
      Este resultado indica que la mayoría de los estudiantes muestran un desempeño <strong><?= $promedio_grupal >= 80 ? "alto" : ($promedio_grupal >= 60 ? "moderado" : "bajo") ?></strong>, 
      lo que permite orientar las estrategias pedagógicas hacia el refuerzo de los aprendizajes más complejos.
    </div>
  </div>
</div>

<footer>© Sunshine Academy - Sistema de Seguimiento Docente</footer>

<script>
const datos = <?php echo json_encode($datos); ?>;

// 📘 Gráfico por estudiante
const estudiantes = [...new Set(datos.map(d => d.estudiante))];
const promediosPorEstudiante = estudiantes.map(nombre => {
  const juegos = datos.filter(d => d.estudiante === nombre);
  const total = juegos.reduce((s, d) => s + parseFloat(d.promedio), 0);
  return (total / juegos.length).toFixed(1);
});
new Chart(document.getElementById('graficoEstudiantes'), {
  type: 'bar',
  data: { labels: estudiantes, datasets: [{ label: 'Promedio (%)', data: promediosPorEstudiante, backgroundColor: '#81c784' }] },
  options: { scales: { y: { beginAtZero: true, max: 100 } }, plugins: { legend: { display: false } } }
});

// 🎮 Gráfico por juego
const juegos = [...new Set(datos.map(d => d.juego))];
const promediosPorJuego = juegos.map(j => {
  const grupo = datos.filter(d => d.juego === j);
  const total = grupo.reduce((s, d) => s + parseFloat(d.promedio), 0);
  return (total / grupo.length).toFixed(1);
});
new Chart(document.getElementById('graficoJuegos'), {
  type: 'bar',
  data: { labels: juegos, datasets: [{ label: 'Promedio (%)', data: promediosPorJuego, backgroundColor: ['#aed581','#fff176','#ffb74d','#4fc3f7','#ba68c8'] }] },
  options: { indexAxis: 'y', scales: { x: { beginAtZero: true, max: 100 } }, plugins: { legend: { display: false } } }
});

// 🏆 Tabla de ranking
const ranking = estudiantes.map((n, i) => ({ nombre: n, promedio: promediosPorEstudiante[i] }))
  .sort((a, b) => b.promedio - a.promedio);
const tablaRanking = document.getElementById('tablaRanking');
ranking.forEach((r, i) => {
  const fila = document.createElement('tr');
  fila.innerHTML = `<td>${i + 1}</td><td>${r.nombre}</td><td>${r.promedio}%</td>`;
  tablaRanking.appendChild(fila);
});

// 🎯 Gráfico aciertos vs intentos
const intentosPorEstudiante = estudiantes.map(n => datos.filter(d => d.estudiante === n).reduce((s, d) => s + parseInt(d.intentos), 0));
const aciertosPorEstudiante = estudiantes.map(n => datos.filter(d => d.estudiante === n).reduce((s, d) => s + parseInt(d.aciertos), 0));
new Chart(document.getElementById('graficoAciertosIntentos'), {
  type: 'bar',
  data: {
    labels: estudiantes,
    datasets: [
      { label: 'Aciertos', data: aciertosPorEstudiante, backgroundColor: '#81c784' },
      { label: 'Intentos Totales', data: intentosPorEstudiante, backgroundColor: '#ffb74d' }
    ]
  },
  options: { scales: { y: { beginAtZero: true } } }
});

// 📤 Exportar Excel
function exportarExcel() {
  let csv = "Curso,Estudiante,Juego,Intentos,Aciertos,Promedio (%)\n";
  datos.forEach(d => { csv += `${d.curso},${d.estudiante},${d.juego},${d.intentos},${d.aciertos},${d.promedio}\n`; });
  const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = "reporte_docente_sunshine.csv";
  link.click();
}
</script>
</body>
</html>
