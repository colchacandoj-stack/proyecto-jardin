
<?php
session_start();
if (!isset($_SESSION['id_estudiante'])) {
  header("Location: verificar.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Trabalenguas - Sunshine Academy</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background-color: #fff8e1;
      margin: 0;
      padding: 0;
      overflow: hidden;
    }
    .navbar {
      background-color: #E1712B;
      color: white;
      padding: 18px;
      font-size: 26px;
      font-weight: bold;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    h1 {
      margin: 10px 0;
      color: #e65100;
      font-size: 32px;
      text-align: center;
    }
    .contenedor {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      gap: 25px;
      margin-top: 10px;
      height: calc(100vh - 160px);
    }
    .col-texto {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .trabalengua {
      background: #fff3e0;
      border-radius: 20px;
      padding: 30px;
      width: 70%;
      font-size: 24px;
      color: #000;
      font-weight: bold;
      box-shadow: 0 4px 6px rgba(0,0,0,0.2);
      display: none;
      text-align: center;
    }

    /* 🔹 Video + retroalimentación ahora están lado a lado */
    .col-video {
      flex: 1.3;
      display: flex;
      flex-direction: row;
      justify-content: center;
      align-items: center;
      gap: 20px;
    }

    .retro {
      display: none;
      text-align: center;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      width: 220px;
    }
    .retro p {
      color: #2e7d32;
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 8px;
    }
    .retro img {
      width: 140px;
      height: auto;
    }

    video {
      width: 95%;
      max-width: 720px;
      border-radius: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      background: black;
    }
    .col-botones {
      flex: 0.6;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    button {
      width: 180px;
      padding: 12px 0;
      border: none;
      border-radius: 12px;
      font-size: 18px;
      cursor: pointer;
      transition: 0.3s;
    }
    .record { background: #ef5350; color: white; }
    .stop { background: #fbc02d; color: white; }
    .play { background: #43a047; color: white; }
    .next { background: #42a5f5; color: white; }
    button:hover { opacity: 0.85; transform: scale(1.05); }
    #audioPlayback {
      display: none !important;
      visibility: hidden !important;
      height: 0;
    }
    .boton-menu {
      position: absolute;
      bottom: 20px;
      right: 30px;
      display: none;
      background-color: #37BC7D;
      color: white;
      border: none;
      border-radius: 12px;
      padding: 10px 20px;
      font-size: 18px;
      cursor: pointer;
    }
    .boton-menu:hover {
      opacity: 0.9;
      transform: scale(1.05);
    }

    p {
      text-align: center;
      margin: 8px 0;
    }
  </style>
</head>
<body>

  <div class="navbar">🎤 Juegos de Letras - Trabalenguas</div>
  <h1>¡Repite este trabalenguas!</h1>
   <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p> 
  <div class="contenedor">
    <!-- Texto -->
    <div class="col-texto">
      <div class="trabalengua" id="trabalengua">
        <p id="textoTrabalenguas"></p>
      </div>
    </div>

    <!-- 🔹 Retroalimentación a la izquierda + video -->
    <div class="col-video">
      <div class="retro" id="retro">
        <p id="mensajeRetro"></p>
        <img id="gifRetro" src="" alt="">
      </div>
      <video id="videoTrabalenguas" controls></video>
    </div>

    <!-- Botones -->
    <div class="col-botones">
      <button class="record" id="btnRecord" disabled>🔴 Grabar</button>
      <button class="stop" id="btnStop" disabled>⏹️ Detener</button>
      <button class="play" id="btnPlay" disabled>▶️ Escuchar mi voz</button>
      <button class="next" id="btnNext" disabled>⏭️ Siguiente</button>
    </div>
  </div>

  <!-- Audios -->
  <audio id="audioPlayback"></audio>
  <audio id="audioBienvenida" src="sonidos/traba/bienvenida.mp3"></audio>
  <audio id="audioInstruccion" src="sonidos/traba/instruccion-general.mp3"></audio>
  <audio id="audioInstruccionTigres" src="sonidos/traba/tu-turno.mp3"></audio>
  <audio id="audioAplausosCortos" src="sonidos/traba/aplausos.mp4"></audio>
  <audio id="audioMuyBien" src="sonidos/traba/muy-bien.mp3"></audio>
  <audio id="audioAplausosLargos" src="sonidos/traba/aplausos1.mp4"></audio>
  <audio id="audioFinal" src="sonidos/traba/adios.mp3"></audio>

  <button id="btnMenu" class="boton-menu" onclick="window.location.href='acceso.php'">🏠 Volver al menú</button>

  <script>
    const video = document.getElementById("videoTrabalenguas");
    const textoTrabalenguas = document.getElementById("textoTrabalenguas");
    const divTrabalengua = document.getElementById("trabalengua");
    const retro = document.getElementById("retro");
    const mensajeRetro = document.getElementById("mensajeRetro");
    const gifRetro = document.getElementById("gifRetro");
    const btnMenu = document.getElementById("btnMenu");

    const btnRecord = document.getElementById("btnRecord");
    const btnStop = document.getElementById("btnStop");
    const btnPlay = document.getElementById("btnPlay");
    const btnNext = document.getElementById("btnNext");

    const audioPlayback = document.getElementById("audioPlayback");
    const audioBienvenida = document.getElementById("audioBienvenida");
    const audioInstruccion = document.getElementById("audioInstruccion");
    const audioInstruccionTigres = document.getElementById("audioInstruccionTigres");
    const audioAplausosCortos = document.getElementById("audioAplausosCortos");
    const audioMuyBien = document.getElementById("audioMuyBien");
    const audioAplausosLargos = document.getElementById("audioAplausosLargos");
    const audioFinal = document.getElementById("audioFinal");

    let mediaRecorder;
    let audioChunks = [];
    let actual = 0;
    let inicioTiempo = Date.now();

    const trabalenguas = [
      { palabra: "tigre", video: "sonidos/videos/tigres.mp4", texto: "Tres tristes tigres tragaban trigo en un trigal.En un trigal tragan trigo tres tristes tigres", conInstruccion: true },
      { palabra: "loro", video: "sonidos/videos/traba1.mp4", texto: "La cara del loro se aclara con cloro, claro, con cloro se aclara la cara del loro.", conInstruccion: false }
    ];

    function guardarResultado(palabra, respuesta, correcta) {
      const tiempo_juego = Math.floor((Date.now() - inicioTiempo) / 1000);
      fetch("guardar_respuesta.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
          juego: "Trabalenguas",
          palabra: palabra,
          respuesta: respuesta,
          correcta: correcta ? 1 : 0,
          tiempo_juego: tiempo_juego,
          intentos: 1,
          nivel: "Avanzado2"
        })
      });
    }

    window.addEventListener("load", () => {
      audioBienvenida.play();
      audioBienvenida.onended = () => setTimeout(() => audioInstruccion.play(), 800);
      audioInstruccion.onended = () => cargarTrabalenguas(actual);
    });

    function cargarTrabalenguas(i) {
      const data = trabalenguas[i];
      divTrabalengua.style.display = "none";
      retro.style.display = "none";
      video.src = data.video;
      video.style.display = "block";
      video.play();

      video.onended = () => {
        if (data.conInstruccion) {
          audioInstruccionTigres.play();
          audioInstruccionTigres.onended = mostrarTextoYActivarGrabacion;
        } else {
          mostrarTextoYActivarGrabacion();
        }
      };

      btnRecord.disabled = true;
      btnStop.disabled = true;
      btnPlay.disabled = true;
      btnNext.disabled = true;
      btnMenu.style.display = "none";
    }

    function mostrarTextoYActivarGrabacion() {
      divTrabalengua.style.display = "block";
      textoTrabalenguas.innerText = trabalenguas[actual].texto;
      btnRecord.disabled = false;
    }

    btnRecord.addEventListener("click", async () => {
      let stream = await navigator.mediaDevices.getUserMedia({ audio: true });
      mediaRecorder = new MediaRecorder(stream);
      audioChunks = [];

      mediaRecorder.ondataavailable = e => audioChunks.push(e.data);
      mediaRecorder.onstop = () => {
        const audioBlob = new Blob(audioChunks, { type: "audio/webm" });
        const audioUrl = URL.createObjectURL(audioBlob);
        audioPlayback.src = audioUrl;
        btnPlay.disabled = false;

        const palabra = trabalenguas[actual].palabra;
        guardarResultado(palabra, "participó", true);

        retro.style.display = "flex";
        gifRetro.src = "imagenes/carita-feliz.gif";
        mensajeRetro.innerText = "¡Muy bien! Has completado el trabalenguas 🎉";

        audioAplausosCortos.play();
        audioAplausosCortos.onended = () => {
          audioMuyBien.play();
          audioMuyBien.onended = () => {
            btnNext.disabled = actual < trabalenguas.length - 1 ? false : true;
            if (actual >= trabalenguas.length - 1) {
              finalizarJuego();
            }
          };
        };
      };

      mediaRecorder.start();
      btnRecord.disabled = true;
      btnStop.disabled = false;
      retro.style.display = "none";
    });

    btnStop.addEventListener("click", () => {
      mediaRecorder.stop();
      btnStop.disabled = true;
    });

    btnPlay.addEventListener("click", () => audioPlayback.play());

    btnNext.addEventListener("click", () => {
      actual++;
      if (actual < trabalenguas.length) {
        cargarTrabalenguas(actual);
      } else {
        guardarResultado(trabalenguas[actual - 1].palabra, "no participó", false);
      }
    });

    function finalizarJuego() {
      retro.style.display = "flex";
      mensajeRetro.innerText = "🎊 ¡Felicidades! Has completado todos los trabalenguas 🎊";
      gifRetro.src = "imagenes/felicidades.gif";

      audioAplausosLargos.play();
      audioAplausosLargos.onended = () => {
        audioFinal.play();
        audioFinal.onended = () => btnMenu.style.display = "block";
      };
    }
  </script>
</body>
</html>
