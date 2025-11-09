<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>🎵 Adivina el Instrumento - Sunshine Academy</title>
  <style>
    body {
      font-family: 'Comic Sans MS', cursive, sans-serif;
      background: linear-gradient(135deg, #E3F2FD, #FFFDE7);
      margin: 0;
      padding: 0;
      text-align: center;
    }
    .navbar {
      background: linear-gradient(90deg, #42A5F5, #FFCA28);
      color: white;
      padding: 15px;
      font-size: 28px;
      font-weight: bold;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    }
    h1 {
      margin-top: 20px;
      color: #1565C0;
    }
    .contenedor {
      margin-top: 30px;
    }
    #btnSonido {
      background-color: #4CAF50;
      color: white;
      border: none;
      padding: 12px 30px;
      font-size: 20px;
      border-radius: 25px;
      cursor: pointer;
      margin-bottom: 25px;
      transition: 0.3s;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    #btnSonido:hover {
      background-color: #43A047;
      transform: scale(1.05);
    }
    .opciones {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 25px;
      margin-top: 20px;
    }
    .instrumento-btn {
      background: white;
      border: 3px solid #42A5F5;
      border-radius: 15px;
      padding: 10px;
      width: 180px;
      height: 180px;
      cursor: pointer;
      transition: 0.3s;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .instrumento-btn:hover {
      transform: scale(1.07);
      background: #E3F2FD;
    }
    .instrumento-btn img {
      width: 150px;
      height: 150px;
      object-fit: contain;
    }
    #resultado {
      font-size: 22px;
      font-weight: bold;
      margin-top: 20px;
    }
    .emoji {
      width: 95px;
      display: none;
      margin: 10px auto 0 auto;
      transition: opacity 0.5s ease;
    }
    #siguienteBtn {
      display: none;
      position: fixed;
      bottom: 30px;
      right: 40px;
      background: #4CAF50;
      color: white;
      font-size: 20px;
      padding: 14px 25px;
      border: none;
      border-radius: 30px;
      cursor: pointer;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    #siguienteBtn:hover {
      background: #43A047;
    }
  </style>
</head>
<body>

  <div class="navbar">🎶 Sunshine Academy - Instrumentos Musicales 🎶</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>
  <h1>🎵 Escucha y adivina el instrumento 🎵</h1>
  <h3>Escucha atentamente</h3>

  <div class="contenedor">
    <button id="btnSonido" onclick="reproducirInstrumento()">🎧 Volver a escuchar</button>

    <div id="resultado"></div>
    <img id="emoji" class="emoji" src="imagenes/carita-feliz.gif" alt="emoji">

    <div class="opciones" id="opciones"></div>

    <button id="siguienteBtn" onclick="window.location.href='menu_juegos.php'">➡️ Siguiente juego</button>
  </div>

  <!-- 🎧 Audios base -->
  <audio id="audioDescripcion" src="sonidos/escucha-elije.mp3"></audio>
  <audio id="audioInstrumento"></audio>
  <audio id="audioPregunta" src="sonidos/que-instrumento-es.mp3"></audio>
  
  <!-- 🎉 Audios finales -->
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioFinalJuego" src="sonidos/felicidades-pasa-juego-memoria.mp3"></audio>

  <!-- 🔊 NUEVO audio corto para cada acierto -->
  <audio id="audioAplausosCorto" src="sonidos/aplausos.mp4"></audio>

  <script>
    const instrumentos = ["piano", "campana", "tambor", "guitarra","saxofon", "violin","triangulo"];

    const imagenes = {
      piano: ["imagenes/instrumentos/piano.jpg","imagenes/instrumentos/piano2.jpg","imagenes/instrumentos/piano3.jpg"],
      campana: ["imagenes/instrumentos/campana.jpg","imagenes/instrumentos/campana1.jpg","imagenes/instrumentos/campana3.jpg"],
      tambor: ["imagenes/instrumentos/tambor.jpg","imagenes/instrumentos/tambor2.jpg","imagenes/instrumentos/tambor3.jpg"],
      guitarra: ["imagenes/instrumentos/guitarra.jpg","imagenes/instrumentos/guitarra2.jpg","imagenes/instrumentos/guitarra3.jpg"],
      saxofon: ["imagenes/instrumentos/saxofon.jpg","imagenes/instrumentos/saxofon2.jpg","imagenes/instrumentos/saxofon3.jpg"],
      violin: ["imagenes/instrumentos/violin.jpg","imagenes/instrumentos/violin2.jpg","imagenes/instrumentos/violin3.jpg"],
      triangulo: ["imagenes/instrumentos/triangulo.jpg","imagenes/instrumentos/triangulo2.jpg","imagenes/instrumentos/triangulo3.jpg"]
    };

    const sonidos = {
      piano: "sonidos/piano1.mp4",
      campana: "sonidos/campana1.mp4",
      tambor: "sonidos/tambor1.mp4"
    };

    const felicitaciones = {
      piano: "sonidos/es-piano.mp3",
      campana: "sonidos/es-campana.mp3",
      tambor: "sonidos/es-tambor.mp3",
    };

    const correcciones = {
      piano: "sonidos/es-un-piano.mp3",
      campana: "sonidos/es-un-campana.mp3",
      tambor: "sonidos/es-un-tambor.mp3",
      guitarra: "sonidos/es-un-guitarra.mp3",
      saxofon: "sonidos/es-un-saxofon.mp3",
      violin: "sonidos/es-un-violin.mp3",
      triangulo: "sonidos/es-un-triangulo.mp3"
    };

    let indice = 0;
    let instrumentoCorrecto = "";
    let audioActual = null;
    let intentos = 0;
    let tiempoInicio = 0;
    let nivelJuego = "Avanzado1";

    const opcionesDiv = document.getElementById("opciones");
    const resultado = document.getElementById("resultado");
    const emoji = document.getElementById("emoji");
    const audioInstrumento = document.getElementById("audioInstrumento");

    window.onload = () => {
      mezclarArray(instrumentos);
      reproducirRonda();
    };

    function mezclarArray(array) {
      for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
      }
      return array;
    }

    function reproducirRonda() {
      if (indice >= 3) { // 🔹 solo los 3 instrumentos principales
        finalizarJuego();
        return;
      }

      instrumentoCorrecto = ["piano", "campana", "tambor"][indice];
      resultado.innerText = "";
      emoji.style.display = "none";

      generarOpciones();
      detenerAudio();

      const audioDescripcion = document.getElementById("audioDescripcion");
      audioInstrumento.src = sonidos[instrumentoCorrecto];

      audioDescripcion.play();
      audioDescripcion.onended = () => {
        audioInstrumento.play();
        tiempoInicio = Date.now();
        audioInstrumento.onended = () => {
          document.getElementById("audioPregunta").play();
        };
      };
    }

    function generarOpciones() {
      opcionesDiv.innerHTML = "";
      const distractores = instrumentos.filter(i => i !== instrumentoCorrecto);
      const distractorSeleccionados = mezclarArray(distractores).slice(0, 2);
      const opcionesTotales = mezclarArray([instrumentoCorrecto, ...distractorSeleccionados]);

      opcionesTotales.forEach(inst => {
        const imgAleatoria = imagenes[inst][Math.floor(Math.random() * imagenes[inst].length)];
        const div = document.createElement("div");
        div.classList.add("instrumento-btn");
        div.onclick = () => verificarRespuesta(inst);
        div.innerHTML = `<img src="${imgAleatoria}" alt="${inst}">`;
        opcionesDiv.appendChild(div);
      });
    }

    function detenerAudio() {
      document.querySelectorAll("audio").forEach(a => {
        a.pause();
        a.currentTime = 0;
      });
      if (audioActual) {
        audioActual.pause();
        audioActual.currentTime = 0;
      }
    }

    function reproducirInstrumento() {
      detenerAudio();
      audioActual = audioInstrumento;
      audioInstrumento.currentTime = 0;
      audioInstrumento.play();
    }

    function verificarRespuesta(respuesta) {
      detenerAudio();

      const tiempoFinal = Date.now();
      const tiempoTotal = Math.floor((tiempoFinal - tiempoInicio) / 1000);
      const esCorrecta = respuesta === instrumentoCorrecto ? 1 : 0;

      fetch('guardar_respuesta.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:
          `juego=${encodeURIComponent('Juego de Instrumentos')}` +
          `&palabra=${encodeURIComponent(instrumentoCorrecto)}` +
          `&respuesta=${encodeURIComponent(respuesta)}` +
          `&correcta=${esCorrecta}` +
          `&tiempo_juego=${tiempoTotal}` +
          `&intentos=${intentos}` +
          `&nivel=${encodeURIComponent(nivelJuego)}`
      })
      .then(res => res.json())
      .then(data => console.log("✅ Guardado en BD:", data))
      .catch(err => console.error("❌ Error al guardar:", err));

      if (esCorrecta === 1) {
        resultado.innerText = `✅ ¡Muy bien! Es un ${respuesta}`;
        resultado.style.color = "green";
        emoji.src = "imagenes/carita-feliz.gif";
        emoji.style.display = "block";

        setTimeout(() => { emoji.style.display = "none"; }, 1500);

        detenerAudio();

        const audioBien = new Audio(felicitaciones[respuesta]);
        const audioAplausosCorto = document.getElementById("audioAplausosCorto"); // 👈 usamos el nuevo audio

        audioBien.play();
        audioBien.onended = () => {
          audioAplausosCorto.play(); // 🔊 reproducir aplausos cortos
          audioAplausosCorto.onended = () => {
            indice++;
            intentos = 0;
            setTimeout(reproducirRonda, 1000);
          };
        };

      } else {
        intentos++;
        resultado.innerText = `❌ Inténtalo otra vez`;
        resultado.style.color = "red";
        emoji.src = "imagenes/oh-no.png";
        emoji.style.display = "block";

        setTimeout(() => { emoji.style.display = "none"; }, 1500);

        detenerAudio();

        const audioError = new Audio(correcciones[respuesta]);
        audioError.play();
        audioError.onended = () => {
          tiempoInicio = Date.now();
          audioInstrumento.play();
          audioInstrumento.onended = () => {
            document.getElementById("audioPregunta").play();
          };
        };
      }
    }

    function finalizarJuego() {
      resultado.innerText = "🎉 ¡Felicidades! Terminaste todas las rondas.";
      resultado.style.color = "#2E7D32";
      emoji.src = "imagenes/felicidades.gif";
      emoji.style.display = "block";

      detenerAudio();

      const audioAplausos = document.getElementById("audioAplausos");
      const audioFinalJuego = document.getElementById("audioFinalJuego");

      audioAplausos.play();
      audioAplausos.onended = () => {
        audioFinalJuego.play();
        audioFinalJuego.onended = () => {
          document.getElementById("siguienteBtn").style.display = "inline-block";
        };
      };
    }
  </script>
</body>
</html>
