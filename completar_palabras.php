<?php
session_start();
if (!isset($_SESSION["id_estudiante"])) {
  header("Location: verificar.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>🔤 Juego de Letras Faltantes - Sunshine Academy</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background: linear-gradient(to right, #e1f5fe, #b3e5fc);
      margin: 0;
      padding: 0;
      text-align: center;
      overflow: hidden;
    }

    .navbar {
      background: linear-gradient(90deg, #2196f3, #4caf50, #ff9800);
      color: white;
      padding: 15px;
      text-align: center;
      font-size: 22px;
      font-weight: bold;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.4);
    }

    h1 {
      color: #01579b;
      margin: 8px 0;
      font-size: 22px;
    }

    p { font-size: 16px; color: #333; margin-top: 0; }

    /* 🔹 Contenedor ahora con dos columnas: izquierda (juego) y derecha (retro) */
    .contenedor {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      gap: 40px;
      height: calc(100vh - 160px);
    }

    .zona-juego {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .imagen {
      width: 230px;
      height: 230px;
      border: 3px solid #ccc;
      border-radius: 20px;
      margin-bottom: 15px;
      object-fit: contain;
      background-color: #fff;
    }

    .palabra {
      font-size: 34px;
      font-weight: bold;
      letter-spacing: 8px;
      margin-bottom: 15px;
      color: #0277bd;
    }

    .opciones {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      justify-content: center;
      max-width: 300px;
    }

    .letra {
      background: #ff5722;
      color: white;
      font-size: 24px;
      font-weight: bold;
      padding: 10px 18px;
      border-radius: 10px;
      cursor: pointer;
      box-shadow: 0 4px 6px rgba(0,0,0,0.3);
      transition: transform 0.2s;
    }

    .letra:hover { transform: scale(1.1); background: #e64a19; }

    /* 🔹 Retroalimentación movida a la derecha */
    .retro {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      text-align: center;
      width: 220px;
      margin-top: 60px;
    }

    .resultado {
      margin-top: 10px;
      text-align: center;
      font-size: 20px;
      font-weight: bold;
      min-height: 40px;
    }

    #emoji {
      width: 80px;
      display: none;
      margin: 10px auto;
    }

    .btn-pregunta {
      background-color: #0288d1;
      color: white;
      border: none;
      padding: 10px 20px;
      font-size: 16px;
      border-radius: 10px;
      cursor: pointer;
      margin-bottom: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.3);
      transition: background 0.3s;
    }
    .btn-pregunta:hover { background-color: #0277bd; }

    .btn-siguiente {
      display: none;
      background-color: #4caf50;
      color: white;
      border: none;
      padding: 10px 20px;
      font-size: 18px;
      border-radius: 10px;
      margin-top: 10px;
      cursor: pointer;
      position: absolute;
      bottom: 20px;
      right: 20px;
    }

    .btn-siguiente:hover { background-color: #388e3c; }
  </style>
</head>
<body>

  <div class="navbar">🌞 SUNSHINE ACADEMY 🌞</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>
  <h1>🔤 Juego de Letras Faltantes 🔤</h1>
  <p>Escucha y selecciona la letra correcta para completar la palabra</p>

  <div class="contenedor">
    <!-- 🧩 Zona izquierda del juego -->
    <div class="zona-juego">
      <button class="btn-pregunta" id="btnPregunta">🔊 Escuchar pregunta</button>
      <img id="imagen-palabra" src="imagenes/gato.jpg" alt="Palabra" class="imagen">
      <div class="palabra" id="palabra">G _ T O</div>
      <div class="opciones" id="opciones"></div>
    </div>

    <!-- 😊 Retroalimentación a la derecha -->
    <div class="retro">
      <div class="resultado" id="resultado"></div>
      <img id="emoji" src="" alt="emoji">
    </div>
  </div>

  <button class="btn-siguiente" id="btnSiguiente" onclick="window.location.href='rimas.php'">👉 Siguiente Juego</button>

  <!-- 🎵 Audios -->
  <audio id="audioIntro" src="sonidos/letras/bienvenida.mp3"></audio>
  <audio id="audioDescripcion"></audio>
  <audio id="audioPregunta"></audio>
  <audio id="audioLetra"></audio>
  <audio id="audioRefuerzo"></audio>
  <audio id="audioAcierto" src="sonidos/muy-bien.mp3"></audio>
  <audio id="audioError" src="sonidos/repite/intenta-otra.mp3"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos.mp4"></audio>
  <audio id="audioAplausosFinal" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioFinal" src="sonidos/felicidades-pasa-juego.mp3"></audio>

  <script>
    const estudiante_id = <?php echo $_SESSION["id_estudiante"]; ?>;
    const nombreJuego = "Juego de Letras Faltantes";
    const nivelJuego = "Avanzado2";

    const palabras = [
      { imagen: "imagenes/gato.jpg", incompleta: "G _ T O", descripcion: "sonidos/letras/desc-gato.mp3", pregunta: "sonidos/letras/pregunta-gato.mp3", refuerzo: "sonidos/letras/refuerzo-gato.mp3", correcta: "A", opciones: ["A","E","I","O"], sonidos: { "A":"sonidos/letras/a.mp3", "E":"sonidos/letras/e.mp3", "I":"sonidos/letras/i.mp3", "O":"sonidos/letras/o.mp3" } },
      { imagen: "imagenes/pez.jpg", incompleta: "P _ Z", descripcion: "sonidos/letras/desc-pez.mp3", pregunta: "sonidos/letras/pregunta-pez.mp3", refuerzo: "sonidos/letras/refuerzo-pez.mp3", correcta: "E", opciones: ["A","E","I","O"], sonidos: { "A":"sonidos/letras/a.mp3", "E":"sonidos/letras/e.mp3", "I":"sonidos/letras/i.mp3", "O":"sonidos/letras/o.mp3" } },
      { imagen: "imagenes/leon.jpg", incompleta: "L E _ N", descripcion: "sonidos/letras/desc-leon.mp3", pregunta: "sonidos/letras/pregunta-leon.mp3", refuerzo: "sonidos/letras/refuerzo-leon.mp3", correcta: "O", opciones: ["A","O","E","U"], sonidos: { "A":"sonidos/letras/a.mp3", "O":"sonidos/letras/o.mp3", "E":"sonidos/letras/e.mp3", "U":"sonidos/letras/u.mp3" } },
      { imagen: "imagenes/vaca.png", incompleta: "V _ C A", descripcion: "sonidos/letras/desc-vaca.mp3", pregunta: "sonidos/letras/pregunta-vaca.mp3", refuerzo: "sonidos/letras/refuerzo-vaca.mp3", correcta: "A", opciones: ["A","E","I","O"], sonidos: { "A":"sonidos/letras/a.mp3", "E":"sonidos/letras/e.mp3", "I":"sonidos/letras/i.mp3", "O":"sonidos/letras/o.mp3" } }
    ];

    const audios = ["audioIntro","audioDescripcion","audioPregunta","audioLetra","audioRefuerzo","audioAcierto","audioError","audioAplausos","audioAplausosFinal","audioFinal"]
      .map(id => document.getElementById(id));

    let nivel = 0;
    let intentos = 0;
    const tiempoInicio = Date.now();

    function detenerTodos() {
      audios.forEach(a => { if (a) { try { a.pause(); a.currentTime = 0; } catch(e){} } });
    }

    function reproducir(audio, callback) {
      if (!audio) { if (callback) callback(); return; }
      detenerTodos();
      audio.currentTime = 0;
      audio.play();
      audio.onended = () => callback && callback();
    }

    window.onload = () => reproducir(document.getElementById("audioIntro"), cargarPalabra);

    document.getElementById("btnPregunta").addEventListener("click", () => {
      const audioPregunta = document.getElementById("audioPregunta");
      reproducir(audioPregunta);
    });

    function cargarPalabra() {
      const palabra = palabras[nivel];
      const resultado = document.getElementById("resultado");
      const emoji = document.getElementById("emoji");
      resultado.innerText = "";
      emoji.style.display = "none";

      document.getElementById("imagen-palabra").src = palabra.imagen;
      document.getElementById("palabra").innerText = palabra.incompleta;

      const audioDesc = document.getElementById("audioDescripcion");
      const audioPreg = document.getElementById("audioPregunta");
      audioDesc.src = palabra.descripcion;
      audioPreg.src = palabra.pregunta;
      reproducir(audioDesc, () => reproducir(audioPreg));

      const cont = document.getElementById("opciones");
      cont.innerHTML = "";
      palabra.opciones.forEach(letra => {
        const div = document.createElement("div");
        div.className = "letra";
        div.innerText = letra;
        div.onclick = () => {
          intentos++;
          reproducirLetra(letra);
          setTimeout(() => verificar(letra), 600);
        };
        cont.appendChild(div);
      });
    }

    function reproducirLetra(letra) {
      detenerTodos();
      const audioLetra = document.getElementById("audioLetra");
      audioLetra.src = palabras[nivel].sonidos[letra];
      audioLetra.play();
    }

    function guardarResultado(palabraIn, respuesta, correcta) {
      const tiempo = Math.floor((Date.now() - tiempoInicio) / 1000);
      fetch("guardar_respuesta.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body:
          `juego=${encodeURIComponent(nombreJuego)}` +
          `&palabra=${encodeURIComponent(palabraIn)}` +
          `&respuesta=${encodeURIComponent(respuesta)}` +
          `&correcta=${correcta}` +
          `&tiempo_juego=${tiempo}` +
          `&intentos=${intentos}` +
          `&nivel=${encodeURIComponent(nivelJuego)}`
      });
    }

    function verificar(letra) {
      detenerTodos();
      const palabra = palabras[nivel];
      const resultado = document.getElementById("resultado");
      const emoji = document.getElementById("emoji");

      resultado.innerText = "";
      emoji.style.display = "none";

      intentos++;
      const esCorrecta = letra === palabra.correcta ? 1 : 0;
      guardarResultado(palabra.incompleta, letra, esCorrecta);

      if (esCorrecta) {
        resultado.innerHTML = "✅ ¡Muy bien! Has formado la palabra.";
        resultado.style.color = "green";
        emoji.src = "imagenes/carita-feliz.gif";
        emoji.style.display = "block";

        const audioAcierto = document.getElementById("audioAcierto");
        const audioRefuerzo = document.getElementById("audioRefuerzo");
        audioRefuerzo.src = palabra.refuerzo;

        reproducir(audioAcierto, () => {
          reproducir(audioRefuerzo, () => {
            document.getElementById("audioAplausos").play();
            setTimeout(() => {
              nivel++;
              if (nivel < palabras.length) cargarPalabra();
              else finalizarJuego();
            }, 2000);
          });
        });

      } else {
        resultado.innerHTML = "❌ Intenta otra vez.";
        resultado.style.color = "red";
        emoji.src = "imagenes/oh-no.png";
        emoji.style.display = "block";
        reproducir(document.getElementById("audioError"));
      }
    }

    function finalizarJuego() {
      const resultado = document.getElementById("resultado");
      const emoji = document.getElementById("emoji");
      resultado.innerHTML = "🎉 ¡Excelente trabajo!";
      resultado.style.color = "#2E7D32";
      emoji.src = "imagenes/felicidades.gif";
      emoji.style.display = "block";
      document.getElementById("audioAplausosFinal").play();
      reproducir(document.getElementById("audioFinal"), () => {
        document.getElementById("btnSiguiente").style.display = "inline-block";
      });
    }
  </script>
</body>
</html>
