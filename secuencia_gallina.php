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
  <title>Secuencia - Gallina 🐓</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{
      --bg:#fff3e0;
      --accent:#f57c00;
      --card-border:#ffb74d;
      --zone-bg:#fff8e1;
      --text:#333;
    }
    * { box-sizing: border-box; }
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background-color: var(--bg);
      margin: 0;
      padding: 0;
      color: var(--text);
    }

    .navbar {
      background-color: var(--accent);
      color: white;
      padding: 10px 14px;
      font-size: 24px;
      font-weight: bold;
      width: 100%;
      text-align: center;
      box-shadow: 0 3px 7px rgba(0,0,0,0.12);
    }

    .container {
      max-width: 1150px;
      margin: 12px auto;
      padding: 12px;
    }

    h1 {
      margin: 8px 0 6px;
      color: #e65100;
      font-size: 30px;
      text-align: center;
    }

    p#instrucciones {
      font-size: 16px;
      margin: 6px 0 14px;
      text-align: center;
    }

    #btnRepetir {
      background-color: #ffcc80;
      border: none;
      border-radius: 8px;
      padding: 8px 12px;
      cursor: pointer;
      font-size: 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.12);
    }
    #btnRepetir:hover { background-color: #ffb74d; transform: scale(1.03); }

    .main-area {
      display: flex;
      gap: 18px;
      align-items: flex-start;
      justify-content: center;
      flex-direction: column;
      margin-top: 6px;
    }

    .left {
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
    }

    .contenedor {
  display: flex;
  justify-content: center;
  gap: 20px;
  flex-wrap: wrap;
  max-width: 850px; /* más espacio horizontal */
}


    .tarjeta {
  width: 180px;   /* antes 140px */
  height: 180px;  /* antes 140px */
  background-color: white;
  border: 3px dashed var(--card-border);
  border-radius: 12px;
  display: flex;
  justify-content: center;
  align-items: center;
  cursor: grab;
  transition: transform 0.14s;
  box-shadow: 0 3px 8px rgba(0,0,0,0.06);
}
    .tarjeta:active { cursor: grabbing; }
    .tarjeta img {
  width: auto;
  max-width: 160px;   /* antes 120px */
  max-height: 160px;  /* antes 120px */
  object-fit: contain;
  border-radius: 8px;
}

    .dropzone {
  width: 190px;   /* antes 150px */
  height: 190px;  /* antes 150px */
  border: 3px solid #ffe0b2;
  border-radius: 14px;
  display: inline-flex;
  justify-content: center;
  align-items: center;
  margin: 8px;
  background: var(--zone-bg);
}

   /* 🔹 Panel derecho más translúcido y sin texto */
    .panel-derecha {
      width: 260px;
      min-width: 200px;
      background: rgba(255,255,255,0.7);
      border-radius: 12px;
      padding: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.06);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      position: relative;
    }

    #resultadoPanel {
      font-weight:700;
      font-size:16px;
      text-align:center;
      visibility: hidden; /* Oculto hasta mostrar resultado */
    }

    .emoji-img {
      width: 120px;
      height: 120px;
      object-fit: contain;
      display: none;
      border-radius: 10px;
    }

    /* 💛 GIF final centrado y texto más fuerte */
    #finalJuego {
      display: none;
      margin-top: 18px;
      flex-direction: column;
      align-items: center;
      gap: 10px;
    }
    #finalJuego img {
      width: 320px;
      max-width: 90vw;
      height: auto;
      border-radius: 10px;
    }
    #felicitacionesTexto {
      font-size: 18px;
      font-weight: bold;
      color: #4e342e; /* texto más fuerte */
    }

    /* ☕ Botón cafecito */
    #botonInicio {
      display: none;
      margin-top: 6px;
      padding: 10px 18px;
      background-color: #a0522d;
      color: white;
      font-size: 15px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
    }
    #botonInicio:hover {
      background-color: #8b4513;
      transform: scale(1.03);
    }

    @media(min-width: 900px) {
      .main-area { flex-direction: row; align-items: flex-start; }
      .left { width: 68%; align-items: center; }
      .panel-derecha { width: 28%; position: sticky; top: 90px; }
      #btnRepetir { position: absolute; right: 40px; top: 74px; }
    }

    @media(max-width: 899px) {
      .panel-derecha { width: 100%; order: 3; }
      #btnRepetir { position: fixed; right: 12px; bottom: 14px; z-index: 90; }
      .tarjeta { width: 120px; height: 120px; }
      .dropzone { width: 120px; height: 120px; }
    }
  </style>
</head>
<body>

  <div class="navbar">Sunshine Academy</div>

  <div class="container">
    <h1>🥚🐥 Juego de Secuencias Lógicas 🐓</h1>
    <p id="instrucciones">👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>
    <p id="instrucciones">Arrastra las imágenes en el orden correcto: <b>Huevo → Pollito → Gallina</b></p>

    <button id="btnRepetir">🔊 Repetir Secuencia</button>

    <div class="main-area">
      <div class="left">
        <div id="contenedor-cartas" class="contenedor"></div>

        <h2 style="margin:10px 0; font-size:18px;">📥 Arrastra aquí en el orden correcto</h2>
        <div id="secuencia" class="contenedor" style="justify-content:center; margin-top: 40px;">
          <div class="dropzone" data-index="0"></div>
          <div class="dropzone" data-index="1"></div>
          <div class="dropzone" data-index="2"></div>
        </div>
      </div>

      <aside class="panel-derecha">
  <div id="resultadoPanel">Aquí verás tu retroalimentación</div>
  <div id="textoError" style="color:#c62828; font-weight:bold; font-size:16px; display:none; text-align:center;"></div>
  <img id="emojiImg" class="emoji-img" src="" alt="Emoji de refuerzo">
  <div id="finalJuego">
    <img src="imagenes/felicidades.gif" alt="Felicitaciones">
    <div id="felicitacionesTexto">¡Excelente trabajo, lo lograste! 🎉</div>
  </div>
  <button id="botonInicio" onclick="location.href='describe-imagenes.php'">👉 Siguiente Juego</button>
</aside>

    </div>
  </div>

  <!-- Audios -->
  <audio id="audioIntro" src="sonidos/secuencia-gallina1.mp3"></audio>
  <audio id="sonidoColocar" src="sonidos/pop.mp3"></audio>
  <audio id="sonidoAcierto" src="sonidos/muy-bien.mp3"></audio>
  <audio id="sonidoAplausos" src="sonidos/aplausos1.mp4"></audio>
  <audio id="sonidoFelicidades" src="sonidos/felicidades-pasa-juego.mp3"></audio>
  <audio id="sonidoError" src="sonidos/pares/oh-no.mp3"></audio>

  <script>
const estudiante_id = <?php echo $_SESSION["id_estudiante"]; ?>;
const contenedor = document.getElementById("contenedor-cartas");
const zonas = document.querySelectorAll(".dropzone");
const resultadoPanel = document.getElementById("resultadoPanel");
const emojiImg = document.getElementById("emojiImg");
const botonInicio = document.getElementById("botonInicio");
const finalJuego = document.getElementById("finalJuego");
const juegoContenedor = document.querySelector(".left");
const btnRepetir = document.getElementById("btnRepetir");
const textoError = document.getElementById("textoError");

const ordenCorrecto = ["huevo", "pollito", "gallina"];
const cartas = [
  { id: "huevo", img: "imagenes/huevo.jpg" },
  { id: "pollito", img: "imagenes/pollito.jpg" },
  { id: "gallina", img: "imagenes/gallina.jpg" }
];

let tarjetaArrastrada = null;
let intentos = 0;
let tiempoInicio = 0;
const nivelJuego = "Avanzado1";

function detenerAudios() {
  document.querySelectorAll("audio").forEach(a => { a.pause(); a.currentTime = 0; });
}

btnRepetir.addEventListener("click", () => {
  detenerAudios();
  document.getElementById("audioIntro").play();
});

zonas.forEach(z => {
  z.addEventListener("dragover", e => e.preventDefault());
  z.addEventListener("drop", () => {
    if (tarjetaArrastrada && z.children.length === 0) {
      detenerAudios();
      z.appendChild(tarjetaArrastrada);
      document.getElementById("sonidoColocar").play();
      verificarAutomaticamente();
    }
  });
});

function cargarCartas() {
  contenedor.innerHTML = "";
  const mezcladas = [...cartas].sort(() => Math.random() - 0.5);
  mezcladas.forEach(c => {
    const div = document.createElement("div");
    div.className = "tarjeta";
    div.id = c.id;
    div.draggable = true;
    div.innerHTML = `<img src="${c.img}" alt="${c.id}">`;
    div.addEventListener("dragstart", () => tarjetaArrastrada = div);
    div.addEventListener("dragend", () => tarjetaArrastrada = null);
    contenedor.appendChild(div);
  });
  zonas.forEach(z => z.innerHTML = "");
  resultadoPanel.textContent = "Aquí verás tu retroalimentación";
  emojiImg.style.display = "none";
  botonInicio.style.display = "none";
  finalJuego.style.display = "none";
  intentos = 0;
  tiempoInicio = Date.now();
}

function verificarAutomaticamente() {
  const ordenUsuario = Array.from(zonas).map(z => z.children[0]?.id || "");
  if (ordenUsuario.every(id => id !== "")) {
    detenerAudios();
    const correcto = JSON.stringify(ordenUsuario) === JSON.stringify(ordenCorrecto);
    const tiempoActual = Math.floor((Date.now() - tiempoInicio) / 1000);

    if (correcto) {
      // 💾 Guarda intento correcto
      fetch("guardar_respuesta.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body:
          `juego=${encodeURIComponent("Secuencia de la Gallina")}` +
          `&palabra=${encodeURIComponent("Huevo-Pollito-Gallina")}` +
          `&respuesta=${encodeURIComponent(ordenUsuario.join("-"))}` +
          `&correcta=1` +
          `&tiempo_juego=${tiempoActual}` +
          `&intentos=${intentos}` +
          `&nivel=${encodeURIComponent(nivelJuego)}`
      });

      resultadoPanel.textContent = "✅ ¡Correcto! Muy bien";
      emojiImg.style.display = "none";
      juegoContenedor.style.display = "none";
      finalJuego.style.display = "flex";
      document.getElementById("sonidoAplausos").play();

      document.getElementById("sonidoAplausos").onended = () => {
        document.getElementById("sonidoFelicidades").play();
        setTimeout(() => { botonInicio.style.display = "inline-block"; }, 2000);
      };

    } else {
      intentos++;
      // 💾 Guarda intento incorrecto
      fetch("guardar_respuesta.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body:
          `juego=${encodeURIComponent("Secuencia de la Gallina")}` +
          `&palabra=${encodeURIComponent("Huevo-Pollito-Gallina")}` +
          `&respuesta=${encodeURIComponent(ordenUsuario.join("-"))}` +
          `&correcta=0` +
          `&tiempo_juego=${tiempoActual}` +
          `&intentos=${intentos}` +
          `&nivel=${encodeURIComponent(nivelJuego)}`
      });

      resultadoPanel.textContent = "";
      textoError.textContent = "❌ Intenta de nuevo, revisa el orden.";
      textoError.style.display = "block";
      emojiImg.src = "imagenes/oh-no.png";
      emojiImg.style.display = "block";
      document.getElementById("sonidoError").play();

      setTimeout(() => {
        textoError.style.display = "none";
        cargarCartas();
        document.getElementById("audioIntro").play();
      }, 2200);
    }
  }
}

window.onload = () => {
  cargarCartas();
  document.getElementById("audioIntro").play();
};
</script>

</body>
</html>
