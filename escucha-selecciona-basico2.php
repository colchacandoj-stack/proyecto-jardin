<?php
session_start();

// 🟡 Verificar sesión activa
if (!isset($_SESSION["id_estudiante"])) {
    header("Location: verificar.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>🎧 Escucha y Selecciona - Sunshine Academy</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background: linear-gradient(135deg, #FFF8E1, #E3F2FD);
      margin: 0;
      padding: 0;
      text-align: center;
      overflow: hidden;
    }

    .navbar {
      background: linear-gradient(90deg, #81C784, #FFEB3B, #4FC3F7);
      color: white;
      padding: 15px;
      font-size: 28px;
      font-weight: bold;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }

    h1 {
      color: #2E7D32;
      margin: 15px 0 5px;
    }

    .instruccion-container {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-bottom: 15px;
    }

    #instruccion {
      font-size: 20px;
      color: #333;
      margin: 0;
    }

    #btnPista {
      background-color: #A1887F; /* ☕ Color cafecito */
      color: white;
      font-weight: bold;
      border: none;
      padding: 10px 18px;
      border-radius: 10px;
      font-size: 18px;
      cursor: pointer;
      box-shadow: 0 3px 6px rgba(0,0,0,0.25);
      transition: transform 0.3s, background 0.3s;
    }

    #btnPista:hover {
      transform: scale(1.05);
      background-color: #8D6E63;
    }

    .contenedor {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 40px;
    }

    .imagenes {
      display: grid;
      grid-template-columns: repeat(2, 180px);
      gap: 25px;
    }

    .imagenes img {
      width: 160px;
      height: 160px;
      border-radius: 15px;
      cursor: pointer;
      background: white;
      border: 3px solid transparent;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      transition: transform 0.4s, border-color 0.3s;
    }

    .imagenes img:hover {
      transform: scale(1.05);
      border-color: #81C784;
    }

    .retro {
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 250px;
      text-align: center;
    }

    #resultado {
      font-size: 22px;
      font-weight: bold;
      min-height: 40px;
      margin-top: 10px;
    }

    #emoji {
      width: 100px;
      height: 100px;
      display: none;
      margin-top: 10px;
    }

    #btnSiguiente {
      display: none;
      background-color: #4CAF50;
      color: white;
      border: none;
      padding: 12px 22px;
      border-radius: 10px;
      font-size: 18px;
      cursor: pointer;
      margin-top: 20px;
      transition: background 0.3s;
    }

    #btnSiguiente:hover {
      background-color: #43A047;
    }
  </style>
</head>
<body>

  <div class="navbar">🌞 Sunshine Academy 🌞</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>
  <h1>🎧 Escucha y selecciona 🎧</h1>

  <!-- 🟡 Texto + botón de pista juntos -->
  <div class="instruccion-container">
    <p id="instruccion">Escucha el audio y selecciona la imagen correcta</p>
    <button id="btnPista">🎤 Escuchar pista</button>
  </div>

  <div class="contenedor">
    <div class="imagenes" id="opciones"></div>

    <div class="retro">
      <div id="resultado"></div>
      <img id="emoji" src="" alt="emoji">
      <button id="btnSiguiente" onclick="window.location.href='juego2-basico.php'">👉 Siguiente Juego</button>
    </div>
  </div>

  <!-- 🔊 Audios -->
  <audio id="audioIntro" src="sonidos/sonido-juego1/introduccion.mp3"></audio>
  <audio id="audioInstruccion"></audio>
  <audio id="audioReaccion"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioFin" src="sonidos/felicidades-pasa-juego.mp3"></audio>
  <audio id="audioPista" src=""></audio>

  <!-- 🎉 NUEVO: Aplausos cortos para cada acierto -->
  <audio id="audioAplausosCortos" src="sonidos/aplausos.mp4"></audio>

  <script>
const estudiante_id = <?php echo $_SESSION["id_estudiante"]; ?>;
const nivelJuego = "Básico2";

const elementos = [
  { nombre: "manzana", imagen: "imagenes/escucha/manzana1.jpg", audioInstruccion: "sonidos/escucha/instruccion-manzana.mp3", audioAcierto: "sonidos/escucha/correcto-manzana.mp3", audioError: "sonidos/escucha/error-manzana.mp3" },
  { nombre: "pelota", imagen: "imagenes/escucha/pelota1.jpg", audioInstruccion: "sonidos/escucha/instruccion-pelota.mp3", audioAcierto: "sonidos/escucha/correcto-pelota.mp3", audioError: "sonidos/escucha/error-pelota.mp3" },
  { nombre: "perro", imagen: "imagenes/escucha/perro.jpg", audioInstruccion: "sonidos/escucha/instruccion-perro.mp3", audioAcierto: "sonidos/escucha/correcto-perro.mp3", audioError: "sonidos/escucha/error-perro.mp3" },
  { nombre: "zapato", imagen: "imagenes/escucha/zapatos1.jpg", audioInstruccion: "sonidos/escucha/instruccion-zapatos.mp3", audioAcierto: "sonidos/escucha/correcto-zapatos.mp3", audioError: "sonidos/escucha/error-zapato.mp3" }
];

const imagenIncognita = "imagenes/escucha/signo.jpg";

let indice = 0;
let audioEnCurso = null;
let juegoFinalizado = false;
let intentos = 0;
let tiempoInicio = 0;
const volumenFondo = 0.25;

function reproducirAudio(audio, callback) {
  detenerAudio();
  audio.volume = volumenFondo;
  audio.currentTime = 0;
  audio.play();
  audioEnCurso = audio;
  audio.onended = () => {
    audioEnCurso = null;
    if (callback) callback();
  };
}

function detenerAudio() {
  if (audioEnCurso) {
    audioEnCurso.pause();
    audioEnCurso.currentTime = 0;
    audioEnCurso = null;
  }
}

function cargarRonda() {
  if (juegoFinalizado) return;
  const contenedor = document.getElementById("opciones");
  contenedor.innerHTML = "";
  document.getElementById("resultado").innerText = "";
  document.getElementById("emoji").style.display = "none";
  tiempoInicio = Date.now();

  const actual = elementos[indice];
  const distractores = elementos.filter(el => el.nombre !== actual.nombre).sort(() => 0.5 - Math.random()).slice(0, 3);
  let opciones = [...distractores, actual].sort(() => 0.5 - Math.random());

  opciones.forEach(el => {
    const img = document.createElement("img");
    img.src = el.imagen;
    img.alt = el.nombre;
    contenedor.appendChild(img);
  });

  setTimeout(() => {
    contenedor.innerHTML = "";
    opciones.forEach(el => {
      const img = document.createElement("img");
      img.src = imagenIncognita;
      img.alt = el.nombre;
      img.onclick = () => verificar(el, actual, img);
      contenedor.appendChild(img);
    });

    const audioInstr = document.getElementById("audioInstruccion");
    audioInstr.src = actual.audioInstruccion;
    reproducirAudio(audioInstr);
  }, 3000);
}

function verificar(seleccionado, actual, imgElemento) {
  if (juegoFinalizado) return;
  detenerAudio();
  const resultado = document.getElementById("resultado");
  const emoji = document.getElementById("emoji");
  const audioReaccion = document.getElementById("audioReaccion");

  const tiempoFinal = Date.now();
  const tiempoTotal = Math.floor((tiempoFinal - tiempoInicio) / 1000);
  const esCorrecta = seleccionado.nombre === actual.nombre ? 1 : 0;
  intentos++;

  // 🧩 Guardar respuesta
  fetch("guardar_respuesta.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body:
      `juego=${encodeURIComponent("Escucha y Selecciona")}` +
      `&palabra=${encodeURIComponent(actual.nombre)}` +
      `&respuesta=${encodeURIComponent(seleccionado.nombre)}` +
      `&correcta=${esCorrecta}` +
      `&tiempo_juego=${tiempoTotal}` +
      `&intentos=${intentos}` +
      `&nivel=${encodeURIComponent(nivelJuego)}`
  });

  if (esCorrecta) {
    imgElemento.src = seleccionado.imagen;
    resultado.innerText = "✅ ¡Muy bien!";
    resultado.style.color = "green";
    emoji.src = "imagenes/carita-feliz.gif";
    emoji.style.display = "block";
    audioReaccion.src = actual.audioAcierto;

    // 🎵 Se reproduce felicitación + aplausos cortos antes de pasar a la siguiente ronda
    reproducirAudio(audioReaccion, () => {
      const aplausosCortos = document.getElementById("audioAplausosCortos");
      aplausosCortos.play();
      aplausosCortos.onended = () => {
        indice++;
        if (indice < elementos.length) setTimeout(cargarRonda, 2000);
        else finalizarJuego();
      };
    });

  } else {
    imgElemento.src = seleccionado.imagen;
    resultado.innerText = "❌ Intenta otra vez.";
    resultado.style.color = "red";
    emoji.src = "imagenes/oh-no.png";
    emoji.style.display = "block";
    audioReaccion.src = seleccionado.audioError;
    reproducirAudio(audioReaccion, () => {
      imgElemento.src = imagenIncognita;
    });
  }
}

function finalizarJuego() {
  juegoFinalizado = true;
  const contenedor = document.getElementById("opciones");
  contenedor.innerHTML = "";
  const resultado = document.getElementById("resultado");
  const emoji = document.getElementById("emoji");
  resultado.innerText = "🎉 ¡Completaste todas las rondas!";
  resultado.style.color = "#2E7D32";
  emoji.src = "imagenes/felicidades.gif";
  emoji.style.display = "block";

  // 🥳 Aquí sí se usan los aplausos largos y luego el audio final
  reproducirAudio(document.getElementById("audioAplausos"), () => {
    reproducirAudio(document.getElementById("audioFin"), () => {
      document.getElementById("btnSiguiente").style.display = "inline-block";
    });
  });
}

// 🟤 Botón de pista: reproduce el audio actual de la ronda
document.getElementById("btnPista").addEventListener("click", () => {
  if (juegoFinalizado) return;
  const actual = elementos[indice];
  const audioPista = document.getElementById("audioPista");
  audioPista.src = actual.audioInstruccion;
  reproducirAudio(audioPista);
});

window.onload = () => {
  reproducirAudio(document.getElementById("audioIntro"), () => cargarRonda());
};
</script>

</body>
</html>
