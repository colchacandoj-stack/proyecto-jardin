<?php
session_start();

// 🟡 Verificar si el alumno está logueado
if (!isset($_SESSION["id_estudiante"])) {
    header("Location: verificar.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Juego de Descripción de Imágenes - Sunshine Academy</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background-color: #fef6ff;
      text-align: center;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background-color: #6a1b9a;
      color: white;
      padding: 9px;
      font-size: 26px;
      font-weight: bold;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    h1 {
      color: #4a148c;
      margin-top: 9px;
    }

    #contenedor-principal {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 75vh;
    }

    #imagenPrincipal {
      width: 300px;
      height: 300px;
      border-radius: 20px;
      margin: 20px auto;
      display: none;
      opacity: 0;
      transition: opacity 0.6s ease;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      object-fit: contain;
    }

    .opciones {
      display: flex;
      justify-content: center;
      gap: 40px;
      margin-top: 40px;
      flex-wrap: wrap;
      min-height: 220px;
      position: relative;
    }

    .opcion {
      background: #ede7f6;
      border: 3px solid #4a148c;
      border-radius: 20px;
      padding: 10px;
      width: 180px;
      height: 180px;
      cursor: pointer;
      transition: transform 0.3s, background 0.3s;
    }

    .opcion:hover {
      transform: scale(1.1);
      background: #f3e5f5;
    }

    .opcion img {
      width: 100%;
      height: 100%;
      border-radius: 15px;
      object-fit: cover;
    }

    #retroalimentacion {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      margin-top: 30px;
    }

    #mensaje {
      font-size: 24px;
      font-weight: bold;
      color: #4a148c;
      display: none;
    }

    #emoji {
      width: 100px;
      height: 100px;
      display: none;
    }

    #siguiente {
      display: none;
      margin-top: 40px;
      background-color: #7b1fa2;
      color: white;
      padding: 12px 25px;
      font-size: 20px;
      border-radius: 12px;
      border: none;
      cursor: pointer;
    }

    #siguiente:hover {
      background-color: #4a148c;
    }

    #contenedorRepetir {
      display: flex;
      justify-content: center;
      margin-bottom: 15px;
      width: 100%;
    }

    #btnRepetirPregunta {
      display: none;
      background-color: #ffb300;
      color: white;
      border: none;
      padding: 10px 18px;
      border-radius: 10px;
      cursor: pointer;
      font-size: 16px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    }

    #btnRepetirPregunta:hover {
      background-color: #ffa000;
    }

  </style>
</head>
<body>

  <div class="navbar">Sunshine Academy</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>
  <h1>🎨 Juego de Descripción de Imágenes 🎧</h1>
  <p>Escucha y elige la imagen correcta</p>

  <div id="contenedor-principal">
    <img id="imagenPrincipal" src="" alt="Imagen descriptiva">

    <div id="contenedorRepetir">
      <button id="btnRepetirPregunta" onclick="reproducirPreguntaNueva()">🔊 Repetir pregunta</button>
    </div>

    <div class="opciones" id="opciones"></div>

    <div id="retroalimentacion">
      <div id="mensaje"></div>
      <img id="emoji" src="">
    </div>

    <button id="siguiente" onclick="siguiente()">➡️ Siguiente</button>
  </div>

  <!-- 🎵 Audios -->
  <audio id="audioBienvenida" src="sonidos/describe/bienvenida.mp3"></audio>
  <audio id="audioInstruccion" src="sonidos/describe/introduccion.mp3"></audio>
  <audio id="audioDescripcion"></audio>
  <audio id="audioPregunta"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioCorrecto" src="sonidos/muy-bien.mp3"></audio>
  <audio id="audioError" src="sonidos/repite/intenta-otra.mp3"></audio>
  <audio id="audioFin" src="sonidos/seguir-imagen.mp3"></audio>
  <audio id="audioPreguntaExtra" src="sonidos/describe/bus-repetir.mp3"></audio>

  <script>
    const estudiante_id = <?php echo $_SESSION["id_estudiante"]; ?>;

    const elementos = [
      {
        nombre: "bus",
        img: "imagenes/describe/bus.jpg",
        descripcion: "sonidos/describe/des-bus.mp3",
        pregunta: "sonidos/describe/pregunta-bus.mp3",
        opciones: ["carro1.jpg", "bus.jpg", "camioneta1.png"],
        correcta: "bus.jpg"
      }
    ];

    let indice = 0;
    let audioActual = null;
    let intentos = 0;
    let tiempoInicio = 0;
    let respuestaBloqueada = false; // ✅ Nueva variable
    const nivelJuego = "Avanzado1";

    function reproducirAudio(audioElement, callback) {
      if (audioActual) {
        audioActual.pause();
        audioActual.currentTime = 0;
      }
      audioActual = audioElement;
      audioElement.play();
      audioElement.onended = () => {
        audioActual = null;
        if (callback) callback();
      };
    }

    function iniciarJuego() {
      tiempoInicio = Date.now();
      const bienvenida = document.getElementById("audioBienvenida");
      const instruccion = document.getElementById("audioInstruccion");
      reproducirAudio(bienvenida, () => reproducirAudio(instruccion, mostrarDescripcion));
    }

    function mostrarDescripcion() {
      const actual = elementos[indice];
      const img = document.getElementById("imagenPrincipal");
      const audioDesc = document.getElementById("audioDescripcion");

      img.src = actual.img;
      img.style.display = "block";
      requestAnimationFrame(() => { img.style.opacity = "1"; });

      audioDesc.src = actual.descripcion;
      reproducirAudio(audioDesc, () => {
        img.style.opacity = "0";
        setTimeout(() => {
          img.style.display = "none";
          mostrarOpciones();
        }, 500);
      });
    }

    function mostrarOpciones() {
      const actual = elementos[indice];
      const contenedor = document.getElementById("opciones");
      const audioPregunta = document.getElementById("audioPregunta");
      const btnRepetir = document.getElementById("btnRepetirPregunta");

      contenedor.innerHTML = "";
      document.getElementById("mensaje").style.display = "none";
      document.getElementById("emoji").style.display = "none";
      document.getElementById("siguiente").style.display = "none";

      respuestaBloqueada = false; // ✅ Rehabilitar para nueva pregunta

      audioPregunta.src = actual.pregunta;
      reproducirAudio(audioPregunta, () => {
        btnRepetir.style.display = "inline-block";
      });

      actual.opciones.sort(() => Math.random() - 0.5).forEach(op => {
        const div = document.createElement("div");
        div.className = "opcion";
        div.innerHTML = `<img src="imagenes/${op}" alt="${op}">`;
        div.onclick = () => verificarRespuesta(op);
        contenedor.appendChild(div);
      });
    }

    function reproducirPreguntaNueva() {
      const audioExtra = document.getElementById("audioPreguntaExtra");
      reproducirAudio(audioExtra);
    }

    function verificarRespuesta(opcion) {
      if (respuestaBloqueada) return; // 🚫 Evita doble clic o doble guardado
      respuestaBloqueada = true;      // ✅ Bloquea temporalmente

      const actual = elementos[indice];
      const mensaje = document.getElementById("mensaje");
      const emoji = document.getElementById("emoji");
      const audioError = document.getElementById("audioError");

      if (audioActual) {
        audioActual.pause();
        audioActual.currentTime = 0;
      }

      const nombreOpcion = opcion.split("/").pop();
      const nombreCorrecta = actual.correcta.split("/").pop();
      const tiempoFinal = Date.now();
      const tiempoTotal = Math.floor((tiempoFinal - tiempoInicio) / 1000);
      const esCorrecta = nombreOpcion === nombreCorrecta ? 1 : 0;

      intentos++;

      // ✅ SOLO UNA VEZ GUARDA POR CLIC
      fetch("guardar_respuesta.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body:
          `juego=${encodeURIComponent("Describe la Imagen")}` +
          `&palabra=${encodeURIComponent(actual.nombre)}` +
          `&respuesta=${encodeURIComponent(nombreOpcion)}` +
          `&correcta=${esCorrecta}` +
          `&tiempo_juego=${tiempoTotal}` +
          `&intentos=${intentos}` +
          `&nivel=${encodeURIComponent(nivelJuego)}`
      });

      if (esCorrecta) {
        mensaje.textContent = "✅ ¡Muy bien!";
        mensaje.style.color = "green";
        emoji.src = "imagenes/carita-feliz.gif";
        mensaje.style.display = "block";
        emoji.style.display = "block";

        const audioAplausos = document.getElementById("audioAplausos");
        const audioMuyBien = document.getElementById("audioCorrecto");
        const audioFin = document.getElementById("audioFin");

        reproducirAudio(audioAplausos, () => {
          reproducirAudio(audioMuyBien, () => {
            reproducirAudio(audioFin, () => {
              mensaje.style.display = "none";
              emoji.style.display = "none";
              document.getElementById("siguiente").style.display = "inline-block";
            });
          });
        });

      } else {
        mensaje.textContent = "❌ Intenta otra vez";
        mensaje.style.color = "red";
        emoji.src = "imagenes/oh-no.png";
        mensaje.style.display = "block";
        emoji.style.display = "block";


          // 1) Reproduce sonido de error
  reproducirAudio(audioError, () => {
      // 2) Cuando termine el error, repetir automáticamente la pregunta
      reproducirPreguntaNueva();
  });

        // 🔓 Permitir nuevo intento
        setTimeout(() => { respuestaBloqueada = false; }, 1500);
      }
    }

    function siguiente() {
      window.location.href = "manzana.php";
    }

    window.onload = iniciarJuego;
  </script>
</body>
</html>
