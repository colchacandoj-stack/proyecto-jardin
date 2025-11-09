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
<title>🧠 Memoria de Parejas - Sunshine Academy</title>
<style>
  body {
    font-family: "Comic Sans MS", cursive, sans-serif;
    background: linear-gradient(135deg, #FFFDE7, #E3F2FD);
    margin: 0;
    padding: 0;
    text-align: center;
    overflow: hidden;
  }

  .navbar {
    background: linear-gradient(90deg, #FFD54F, #81C784, #64B5F6);
    color: white;
    padding: 15px;
    font-size: 28px;
    font-weight: bold;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
  }

  h1 { color: #E65100; margin: 15px 0 5px; }

  #instruccion {
    font-size: 20px;
    color: #333;
    margin-bottom: 10px;
    display: inline-block;
  }

  #btnPista {
    background-color: #A9744F;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    margin-left: 15px;
  }
  #btnPista:hover { background-color: #8D6E63; }

  .contenedor { display: flex; justify-content: center; align-items: flex-start; gap: 60px; margin-top: 10px; }

  .tablero { display: grid; grid-template-columns: repeat(4, 140px); gap: 20px; justify-content: center; }

  .carta {
    width: 140px; height: 140px; perspective: 600px;
    cursor: pointer; position: relative;
  }

  .cara {
    width: 100%; height: 100%;
    position: absolute; backface-visibility: hidden;
    border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  }

  .frente { transform: rotateY(180deg); background: white; }
  .dorso { background: #FFECB3 url('imagenes/memoria/dorso.png') center/80% no-repeat; }
  .carta.volteada .frente { transform: rotateY(0deg); }
  .carta.volteada .dorso { transform: rotateY(180deg); }
  .carta .frente, .carta .dorso { transition: transform 0.6s; }

  .retro {
    width: 240px; display: flex; flex-direction: column;
    align-items: center; text-align: center;
  }

  #resultado { font-size: 22px; font-weight: bold; min-height: 50px; margin-top: 10px; }

  #emoji { width: 100px; display: none; margin-top: 10px; }
  #emoji.mostrar { display: block; animation: rebote 0.6s ease; }

  @keyframes rebote {
    0% { transform: scale(0.6); opacity: 0.5; }
    60% { transform: scale(1.1); opacity: 1; }
    100% { transform: scale(1); }
  }

  #btnSiguiente {
    display: none; background-color: #4CAF50; color: white;
    border: none; padding: 12px 22px; border-radius: 10px;
    font-size: 18px; cursor: pointer; margin-top: 25px;
  }

  #btnSiguiente:hover { background-color: #43A047; }
  .carta.emparejada { pointer-events: none; opacity: 0.85; }
</style>
</head>
<body>

  <div class="navbar">🌞 Sunshine Academy 🌞</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>

  <h1>🧠 Memoria de Parejas (Asociaciones)</h1>

  <div>
    <p id="instruccion">Escucha y encuentra la pareja correcta</p>
    <button id="btnPista" onclick="reproducirPista()">🔊 Escuchar pista</button>
  </div>

  <div class="contenedor">
    <div class="tablero" id="tablero"></div>

    <div class="retro">
      <div id="resultado"></div>
      <img id="emoji" src="" alt="emoji">
      <button id="btnSiguiente" onclick="window.location.href='niveles_juegos2.php'">👉 Siguiente Nivel</button>
    </div>
  </div>

  <!-- 🎵 Audios -->
  <audio id="audioIntro" src="sonidos/memoria/introduccion-memoria.mp3"></audio>
  <audio id="audioPop" src="sonidos/pop.mp3"></audio>
  <audio id="audioInstruccion"></audio>
  <audio id="audioReaccion"></audio>
  <audio id="audioAplausosNuevo" src="sonidos/aplausos.mp4"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioFin" src="sonidos/pares/avance-nivel-avanzado.mp3"></audio>

<script>
const estudiante_id = <?php echo $_SESSION["id_estudiante"]; ?>;
const nombreJuego = "Memoria de Parejas - Asociaciones";
const nivelJuego = "Intermedio2-Asociaciones";

/* 🆕 Audios de pista por ronda */
const pistasPorRonda = [
  "sonidos/pistas/pista-perro.mp3",
  "sonidos/pistas/pista-nino.mp3",
  "sonidos/pistas/pista-gato.mp3",
  "sonidos/pistas/pista-nina.mp3"
];

/* 🧩 Pares del juego */
const pares = [
  { id: "perro", img: "imagenes/memoria/perro.jpg", pareja: "hueso" },
  { id: "hueso", img: "imagenes/memoria/hueso.jpg", pareja: "perro" },
  { id: "nino", img: "imagenes/memoria/nino.jpg", pareja: "pelota" },
  { id: "pelota", img: "imagenes/memoria/pelota1.jpg", pareja: "nino" },
  { id: "gato", img: "imagenes/memoria/gato.jpg", pareja: "ovillo" },
  { id: "ovillo", img: "imagenes/memoria/lana.jpg", pareja: "gato" },
  { id: "nina", img: "imagenes/memoria/nina1.jpg", pareja: "manzana" },
  { id: "manzana", img: "imagenes/memoria/manzana.jpg", pareja: "nina" }
];

let primera = null;
let segunda = null;
let bloqueado = false;
let parejasEncontradas = 0;
let audioEnCurso = null;
let rondaActual = 0;
let intentos = 0;
let tiempoInicio = Date.now();

function guardarResultado(parCorrecta, respuesta, correcta, tiempo, intentos) {
  fetch("guardar_respuesta.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body:
      `juego=${encodeURIComponent(nombreJuego)}` +
      `&palabra=${encodeURIComponent(parCorrecta)}` +
      `&respuesta=${encodeURIComponent(respuesta)}` +
      `&correcta=${correcta}` +
      `&tiempo_juego=${tiempo}` +
      `&intentos=${intentos}` +
      `&nivel=${encodeURIComponent(nivelJuego)}`
  })
  .then(res => res.json())
  .then(data => console.log("✅ Guardado:", data))
  .catch(err => console.error("❌ Error:", err));
}

function reproducirPista() {
  const audioInstr = document.getElementById("audioInstruccion");
  audioInstr.src = pistasPorRonda[rondaActual];
  reproducirAudio(audioInstr);
}

function reproducirAudio(audio, callback) {
  detenerAudio();
  audio.currentTime = 0;
  audio.play();
  audioEnCurso = audio;
  audio.onended = () => { audioEnCurso = null; if (callback) callback(); };
}

function detenerAudio() {
  if (audioEnCurso) {
    audioEnCurso.pause();
    audioEnCurso.currentTime = 0;
    audioEnCurso = null;
  }
}

function mezclar(array) { return array.sort(() => Math.random() - 0.5); }

function crearTablero() {
  const tablero = document.getElementById("tablero");
  tablero.innerHTML = "";
  const cartas = mezclar([...pares]);
  cartas.forEach(c => {
    const div = document.createElement("div");
    div.classList.add("carta");
    div.dataset.id = c.id;
    div.innerHTML = `
      <div class="cara frente"><img src="${c.img}" width="100%" height="100%" style="border-radius:15px"></div>
      <div class="cara dorso"></div>`;
    div.addEventListener("click", () => voltearCarta(div));
    tablero.appendChild(div);
  });
  reproducirPista();
}

function voltearCarta(carta) {
  if (bloqueado || carta.classList.contains("volteada")) return;
  reproducirAudio(document.getElementById("audioPop"));
  carta.classList.add("volteada");
  if (!primera) primera = carta;
  else {
    segunda = carta;
    intentos++;
    bloquear();
    verificarPareja();
  }
}

function bloquear() { bloqueado = true; }
function desbloquear() { bloqueado = false; }

/* 🧠 Verificación con orden por ronda */
function verificarPareja() {
  const id1 = primera.dataset.id;
  const id2 = segunda.dataset.id;
  const resultado = document.getElementById("resultado");
  const emoji = document.getElementById("emoji");
  const audioReaccion = document.getElementById("audioReaccion");
  const tiempo = Math.floor((Date.now() - tiempoInicio) / 1000);

  // 🔹 Orden correcto por ronda
  const paresPorRonda = [
    ["perro","hueso"],
    ["nino","pelota"],
    ["gato","ovillo"],
    ["nina","manzana"]
  ];
  const actual = paresPorRonda[rondaActual];
  const parCorrecta = `${actual[0]}-${actual[1]}`;
  const respuesta = `${id1},${id2}`;

  const esCorrecta =
    (id1 === actual[0] && id2 === actual[1]) ||
    (id1 === actual[1] && id2 === actual[0]);

  if (esCorrecta) {
    parejasEncontradas++;
    resultado.innerText = "✅ ¡Muy bien!";
    resultado.style.color = "green";
    emoji.src = "imagenes/carita-feliz.gif";
    emoji.classList.add("mostrar");

    guardarResultado(parCorrecta, respuesta, 1, tiempo, intentos);

    reproducirAudio(document.getElementById("audioAplausosNuevo"), () => {
      audioReaccion.src = "sonidos/muy-bien.mp3";
      reproducirAudio(audioReaccion, () => {
        primera.classList.add("emparejada");
        segunda.classList.add("emparejada");
        primera = null;
        segunda = null;
        desbloquear();
        rondaActual++;
        if (rondaActual < 4) reproducirPista();
        if (parejasEncontradas === 4) finalizarJuego();
      });
    });
  } else {
    resultado.innerText = "❌ Intenta otra vez.";
    resultado.style.color = "red";
    emoji.src = "imagenes/oh-no.png";
    emoji.classList.add("mostrar");

    guardarResultado(parCorrecta, respuesta, 0, tiempo, intentos);

    audioReaccion.src = "sonidos/repite/intenta-otra.mp3";
    reproducirAudio(audioReaccion, () => {
      setTimeout(() => {
        primera.classList.remove("volteada");
        segunda.classList.remove("volteada");
        primera = null;
        segunda = null;
        desbloquear();
      }, 900);
    });
  }
}

function finalizarJuego() {
  const resultado = document.getElementById("resultado");
  const emoji = document.getElementById("emoji");
  resultado.innerText = "🎉 ¡Completaste todas las parejas!";
  resultado.style.color = "#2E7D32";
  emoji.src = "imagenes/felicidades.gif";
  emoji.classList.add("mostrar");
  reproducirAudio(document.getElementById("audioAplausos"), () => {
    reproducirAudio(document.getElementById("audioFin"), () => {
      document.getElementById("btnSiguiente").style.display = "inline-block";
    });
  });
}

window.onload = () => reproducirAudio(document.getElementById("audioIntro"), crearTablero);
</script>
</body>
</html>
