<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Cuento: Los tres amigos y la manzana 🍎</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background: linear-gradient(135deg, #d1c4e9, #c8e6c9);
      margin: 0;
      padding: 0;
      text-align: center;
      color: #4a148c;
    }

    .navbar {
      background: linear-gradient(to right, #8e24aa, #7b1fa2);
      color: white;
      padding: 18px;
      font-size: 26px;
      font-weight: bold;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
      position: relative;
    }

    .back-btn {
      position: absolute;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
      background-color: #f3e5f5;
      color: #6a1b9a;
      border: none;
      padding: 10px 18px;
      border-radius: 25px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .back-btn:hover {
      background-color: #d1c4e9;
    }

    h1 {
      margin-top: 20px;
      color: #4a148c;
    }

    .video-container {
      display: none;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      margin-top: 30px;
    }

    video {
      width: 80%;
      max-width: 700px;
      border-radius: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .btn {
      background-color: #8e24aa;
      color: white;
      border: none;
      padding: 12px 25px;
      font-size: 18px;
      border-radius: 10px;
      cursor: pointer;
      transition: background 0.3s;
      margin: 10px auto;
    }

    .btn:hover {
      background-color: #6a1b9a;
    }

    .preguntas {
      display: none;
      margin-top: 40px;
    }

    .pregunta {
      margin-bottom: 30px;
      font-size: 22px;
      color: #4a148c;
    }

    .opcion {
      display: inline-block;
      background: #ede7f6;
      border: 2px solid #6a1b9a;
      border-radius: 15px;
      padding: 10px 20px;
      margin: 8px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .opcion:hover {
      background: #d1c4e9;
      transform: scale(1.05);
    }

    #mensaje {
      font-size: 24px;
      font-weight: bold;
      margin-top: 20px;
      display: none;
    }

    #emoji {
      width: 90px;
      height: 90px;
      display: none;
      margin: 10px auto;
    }

    #final {
      display: none;
      font-size: 28px;
      margin-top: 40px;
      color: #2e7d32;
      font-weight: bold;
      text-align: center;
      animation: fadeIn 1.5s ease-in;
    }

    #gifFinal {
      width: 250px;
      display: none;
      margin: 25px auto 40px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }
  </style>
</head>
<body>

  <div class="navbar">
    <button class="back-btn" onclick="window.location.href='canciones_rimas.php'">⬅️ Volver</button>
    Sunshine Academy
  </div>

  <h1>📖 Los tres amigos y la manzana 🍎</h1>

  <button id="btnInicio" class="btn" onclick="iniciarCuento()">🎬 Iniciar cuento</button>

  <div class="video-container" id="videoContainer">
    <video id="videoCuento" controls>
      <source src="videos/cuento-manzana.mp4" type="video/mp4">
      Tu navegador no soporta videos.
    </video>
    <button class="btn" id="btnPausa" onclick="pausarVideo()">⏸️ Pausar / Reanudar</button>
  </div>

  <div class="preguntas" id="preguntas">
    <div class="pregunta" id="pregunta1">
      <p>1️⃣ ¿Qué querían comer los tres animales?</p>
      <audio id="audioPregunta1" src="videos/pregunta1.mp3"></audio>
      <div>
        <span class="opcion" onclick="verificarRespuesta(1, 'manzana')">🍎 Manzana</span>
        <span class="opcion" onclick="verificarRespuesta(1, 'zanahoria')">🥕 Zanahoria</span>
        <span class="opcion" onclick="verificarRespuesta(1, 'queso')">🧀 Queso</span>
      </div>
    </div>

    <div class="pregunta" id="pregunta2">
      <p>2️⃣ ¿Cómo lograron alcanzar la manzana?</p>
      <audio id="audioPregunta2" src="videos/pregunta2.mp3"></audio>
      <div>
        <span class="opcion" onclick="verificarRespuesta(2, 'equipo')">🤝 Trabajando en equipo</span>
        <span class="opcion" onclick="verificarRespuesta(2, 'volando')">🪽 Volando</span>
        <span class="opcion" onclick="verificarRespuesta(2, 'saltando')">🐇 Saltando</span>
      </div>
    </div>
  </div>

  <div id="mensaje"></div>
  <img id="emoji" src="">
  
  <div id="final">🎉 ¡Excelente! Has terminado el cuento 👏</div>
  <img id="gifFinal" src="imagenes/panda.gif" alt="Felicitaciones">

  <!-- 🎵 Audios -->
  <audio id="audioBienvenida" src="videos/bienvenida.mp3"></audio>
  <audio id="audioCorrecto" src="videos/correcto.mp3"></audio>
  <audio id="audioError" src="videos/error.mp3"></audio>
  <audio id="audioFin" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioAdios" src="videos/final.mp3"></audio>

  <script>
    const videoContainer = document.getElementById('videoContainer');
    const video = document.getElementById('videoCuento');
    const btnInicio = document.getElementById('btnInicio');
    const preguntas = document.getElementById('preguntas');
    const mensaje = document.getElementById('mensaje');
    const emoji = document.getElementById('emoji');
    const final = document.getElementById('final');
    const gifFinal = document.getElementById('gifFinal');
    let audioActual = null;

    function reproducirAudio(audio, callback) {
      if (audioActual) {
        audioActual.pause();
        audioActual.currentTime = 0;
      }
      audioActual = audio;
      audio.play().catch(err => console.log("⚠️ Bloqueo de audio:", err));
      audio.onended = () => {
        audioActual = null;
        if (callback) callback();
      };
    }

    function iniciarCuento() {
      btnInicio.style.display = "none";
      const audioBienvenida = document.getElementById('audioBienvenida');
      reproducirAudio(audioBienvenida, () => {
        videoContainer.style.display = "flex";
        video.play().catch(err => console.log("⚠️ El usuario debe iniciar el video manualmente:", err));
      });
    }

    function pausarVideo() {
      if (video.paused) video.play();
      else video.pause();
    }

    video.onended = () => {
      videoContainer.style.display = "none";
      preguntas.style.display = "block";
      reproducirAudio(document.getElementById('audioPregunta1'));
    };

    function verificarRespuesta(num, respuesta) {
      const audioCorrecto = document.getElementById('audioCorrecto');
      const audioError = document.getElementById('audioError');
      const correctas = { 1: "manzana", 2: "equipo" };

      if (respuesta === correctas[num]) {
        mensaje.textContent = num === 1 ? "✅ ¡Muy bien! Es la manzana 🍎" : "✅ ¡Excelente! Trabajaron en grupo 🤝";
        mensaje.style.color = "green";
        emoji.src = "imagenes/carita-feliz.gif";
        mensaje.style.display = "block";
        emoji.style.display = "block";

        reproducirAudio(audioCorrecto, () => {
          mensaje.style.display = "none";
          emoji.style.display = "none";
          if (num === 1) reproducirAudio(document.getElementById('audioPregunta2'));
          if (num === 2) finalizarCuento();
        });
      } else {
        mensaje.textContent = "❌ Intenta otra vez";
        mensaje.style.color = "red";
        emoji.src = "imagenes/oh-no.png";
        mensaje.style.display = "block";
        emoji.style.display = "block";
        reproducirAudio(audioError, () => {
          mensaje.style.display = "none";
          emoji.style.display = "none";
        });
      }
    }

    function finalizarCuento() {
      preguntas.style.display = "none";
      final.style.display = "block";
      gifFinal.style.display = "block";

      const audioFin = document.getElementById('audioFin');
      const audioAdios = document.getElementById('audioAdios');

      reproducirAudio(audioFin, () => {
        reproducirAudio(audioAdios);
      });
    }
  </script>

</body>
</html>
