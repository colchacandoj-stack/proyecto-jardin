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
  <title>🎲 Juego de Sílabas - Sunshine Academy</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background: linear-gradient(to right, #fff3e0, #ffe0b2);
      margin: 0;
      padding: 0;
      text-align: center;
    }

    /* 🌈 Barra de menú mejorada con varios tonos */
    .navbar {
      background: linear-gradient(90deg, #ff9800, #f44336, #ffeb3b, #4caf50);
      color: white;
      padding: 20px;
      text-align: center;
      font-size: 28px;
      font-weight: bold;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.4);
    }

    h1 { color: #e65100; margin: 15px 0 5px; }
    p { font-size: 18px; color: #444; }

    .contenedor {
      display: flex; align-items: center; justify-content: center;
      margin-top: 40px; gap: 40px;
    }

    .imagen {
      width: 180px; height: 180px; border: 3px solid #ccc; border-radius: 10px;
    }

    .zona-palabra { display: flex; gap: 15px; }

    .slot {
      border: 3px dashed #bbb; width: 100px; height: 80px;
      display: flex; align-items: center; justify-content: center;
      font-size: 20px; font-weight: bold; color: #aaa;
      background: #fff; border-radius: 12px;
    }

    .silabas {
      display: flex; justify-content: center;
      margin-top: 30px; gap: 15px; flex-wrap: wrap;
    }

    .silaba {
      background: #4caf50; color: white; font-size: 26px;
      font-weight: bold; padding: 15px 25px; border-radius: 10px;
      cursor: grab; box-shadow: 0 4px 6px rgba(0,0,0,0.3);
      transition: transform 0.2s;
    }

    .silaba:active { transform: scale(0.9); }

    .retro-contenedor {
      display: flex; align-items: center; justify-content: center;
      gap: 20px; margin-top: 25px; flex-wrap: wrap;
    }

    .resultado {
      text-align: center; font-size: 24px; font-weight: bold;
      min-height: 60px; color: #333;
    }

    #emoji {
      width: 100px; display: none; margin: 10px;
    }

    .btn-siguiente {
      display: none; background-color: #ff9800; color: white;
      border: none; padding: 12px 25px; font-size: 20px;
      border-radius: 10px; cursor: pointer; transition: background 0.3s;
      margin-left: 15px;
    }

    .btn-siguiente:hover { background-color: #e65100; }

    /* 🎧 Botón para repetir el audio de la palabra */
   #btnRepetirAudio {
  position: fixed;
  right: 40px;
  top: 50%;
  transform: translateY(-50%);
  background-color: #ff5722;
  color: white;
  border: none;
  border-radius: 15px; /* 👈 bordes suaves, no circulares */
  padding: 15px 25px; /* 👈 tamaño cómodo */
  font-size: 20px;
  font-weight: bold;
  cursor: pointer;
  box-shadow: 0 4px 10px rgba(0,0,0,0.4);
  animation: brillar 2s infinite alternate;
  transition: background 0.5s;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px; /* 👈 espacio entre el icono y el texto */
}


    @keyframes brillar {
      0% { transform: translateY(-50%) scale(1); }
      100% { transform: translateY(-50%) scale(1.1); }
    }

  </style>
</head>
<body>

  <div class="navbar">🌞 SUNSHINE ACADEMY 🌞</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>

  <h1>🎲 Juego de Sílabas 🎲</h1>
  <p>Escucha y arrastra las sílabas en el orden correcto para formar la palabra</p>

  <div class="contenedor">
    <img id="imagen-palabra" src="imagenes/mano.jpg" alt="Palabra" class="imagen">
    <div class="zona-palabra">
      <div id="slot1" class="slot" ondrop="drop(event)" ondragover="allowDrop(event)"></div>
      <div id="slot2" class="slot" ondrop="drop(event)" ondragover="allowDrop(event)"></div>
    </div>
  </div>

  <div class="silabas" id="zona-silabas"></div>

  <div class="retro-contenedor">
    <div class="resultado" id="resultado"></div>
    <img id="emoji" src="" alt="emoji">
    <button class="btn-siguiente" id="btnSiguiente" onclick="window.location.href='memoria-asociaciones.php'">👉 Siguiente Juego</button>
  </div>

  <!-- 🎵 AUDIOS -->
  <!-- 👇 Aquí van tus audios de bienvenida e instrucciones -->
  <audio id="audioBienvenida" src="sonidos/silabas/bienvenida.mp3"></audio>


  <!-- 👇 Audio rotativo que dirá “La palabra a armar es...” -->
  <audio id="audioPalabra"></audio>

  <!-- 👇 Resto de audios -->
  <audio id="audioDescripcion"></audio>
  <audio id="audioPregunta"></audio>
  <audio id="audioSilaba"></audio>
  <audio id="audioAcierto" src="sonidos/muy-bien.mp3"></audio>
  <audio id="audioError" src="sonidos/repite/intenta-otra.mp3"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos.mp4"></audio>
  <audio id="audioFinal" src="sonidos/felicidades-pasa-juego.mp3"></audio>
  <audio id="audioPop" src="sonidos/pop.mp3"></audio> <!-- 👈 Este es el sonido “pop” -->

  <!-- 🔊 Botón lateral para repetir el audio de la palabra -->
  <button id="btnRepetirAudio" onclick="reproducirAudioPalabra()">🔁 Repetir Palabra </button>

<script>
const estudiante_id = <?php echo $_SESSION["id_estudiante"]; ?>;
const nivelJuego = "Intermedio2";

// Palabras del nivel
const palabras = [
  {
    imagen: "imagenes/mano.jpg",
    descripcion: "sonidos/silabas/desc-mano.mp3",
    pregunta: "sonidos/silabas/pregunta-mano.mp3",
    palabraAudio: "sonidos/silabas/palabra-mano.mp3", // 👈 Aquí va “La palabra a armar es mano”
    correcta: ["MA","NO"],
    silabas: ["MA","NO","NA","MO"],
    sonidos: { "MA": "sonidos/silabas/ma.mp3", "NO": "sonidos/silabas/no.mp3", "NA": "sonidos/silabas/na.mp3", "MO": "sonidos/silabas/mo.mp3" },
    colorBtn: "#ff5722"
  },
  {
    imagen: "imagenes/pato.jpg",
    descripcion: "sonidos/silabas/desc-pato.mp3",
    pregunta: "sonidos/silabas/pregunta-pato.mp3",
    palabraAudio: "sonidos/silabas/palabra-pato.mp3",
    correcta: ["PA","TO"],
    silabas: ["PA","PE","PO","TO"],
    sonidos: { "PA": "sonidos/silabas/pa.mp3", "TO": "sonidos/silabas/to.mp3", "PE": "sonidos/silabas/pe.mp3", "PO": "sonidos/silabas/po.mp3" },
    colorBtn: "#4caf50"
  },
  {
    imagen: "imagenes/toro.jpg",
    descripcion: "sonidos/silabas/desc-toro.mp3",
    pregunta: "sonidos/silabas/pregunta-toro.mp3",
    palabraAudio: "sonidos/silabas/palabra-toro.mp3",
    correcta: ["TO","RO"],
    silabas: ["TO","TA","ZO","RO"],
    sonidos: { "TO": "sonidos/silabas/to.mp3", "RO": "sonidos/silabas/ro.mp3", "TA": "sonidos/silabas/ta.mp3", "ZO": "sonidos/silabas/zo.mp3" },
    colorBtn: "#3f51b5"
  }
];

let nivel = 0;
let seleccion = [];
let intentos = 0;
let tiempoInicio = 0;

function reproducirAudio(audio, callback) {
  audio.currentTime = 0;
  audio.play();
  audio.onended = () => callback && callback();
}

// 🔊 Reproducir el audio de la palabra del nivel actual
function reproducirAudioPalabra() {
  const palabraAudio = document.getElementById("audioPalabra");
  palabraAudio.src = palabras[nivel].palabraAudio;
  reproducirAudio(palabraAudio);
}

window.onload = () => {
  // Primero: reproducir bienvenida → luego instrucciones → luego cargar palabra
  // Reproducir SOLO el audio de bienvenida y luego cargar la palabra.
  const bienvenida = document.getElementById("audioBienvenida");
  // fallback: si autoplay es bloqueado, still carga el nivel
  bienvenida.currentTime = 0;
  bienvenida.play().catch(() => {
    // Si el navegador bloquea autoplay, cargamos el nivel igual
    cargarPalabra();
  });
  bienvenida.onended = () => {
    cargarPalabra();
  };
};

function mezclar(array) {
  for (let i = array.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [array[i], array[j]] = [array[j], array[i]];
  }
  return array;
}

function cargarPalabra() {
  seleccion = [];
  const palabra = palabras[nivel];
  intentos = 0;
  tiempoInicio = Date.now();

  // Cambiar color del botón según el nivel
  document.getElementById("btnRepetirAudio").style.backgroundColor = palabra.colorBtn;

  document.getElementById("imagen-palabra").src = palabra.imagen;
  document.getElementById("resultado").innerText = "";
  document.getElementById("emoji").style.display = "none";
  document.getElementById("btnSiguiente").style.display = "none";

  // Reproducir descripción → pregunta
  const audioDesc = document.getElementById("audioDescripcion");
  const audioPreg = document.getElementById("audioPregunta");
  audioDesc.src = palabra.descripcion;
  audioPreg.src = palabra.pregunta;
  reproducirAudio(audioDesc, () => reproducirAudio(audioPreg));

  const zona = document.getElementById("zona-silabas");
  zona.innerHTML = "";
  const silabasMezcladas = mezclar([...palabra.silabas]);
  silabasMezcladas.forEach(s => {
    let div = document.createElement("div");
    div.className = "silaba";
    div.draggable = true;
    div.id = s;
    div.innerText = s;
    div.ondragstart = drag;
    div.onclick = () => reproducirSilaba(s);
    zona.appendChild(div);
  });

  document.getElementById("slot1").innerHTML = "";
  document.getElementById("slot2").innerHTML = "";
}

function reproducirSilaba(silaba) {
  const audio = document.getElementById("audioSilaba");
  audio.src = palabras[nivel].sonidos[silaba];
  reproducirAudio(audio);
}

function allowDrop(ev) { ev.preventDefault(); }

function drag(ev) {
  ev.dataTransfer.setData("text", ev.target.id);
  reproducirSilaba(ev.target.id);
}

function drop(ev) {
  ev.preventDefault();
  let data = ev.dataTransfer.getData("text");
  let silaba = document.getElementById(data);

  if (ev.target.classList.contains("slot") && ev.target.children.length === 0) {
    ev.target.appendChild(silaba.cloneNode(true));
    seleccion[ev.target.id === "slot1" ? 0 : 1] = silaba.innerText;

    // 👇 Aquí se reproduce el sonido “pop” al soltar la sílaba
    document.getElementById("audioPop").play();
  }

  if (seleccion[0] && seleccion[1]) verificar();
}

// Resto del código (verificar, guardar resultado, finalizar) permanece igual
// ...

// 💾 Guardar resultados en la BD
function guardarResultado(nombreJuego, palabra, respuesta, correcta, tiempoJuego, intentos) {
  fetch("guardar_respuesta.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body:
      `juego=${encodeURIComponent(nombreJuego)}` +
      `&palabra=${encodeURIComponent(palabra)}` +
      `&respuesta=${encodeURIComponent(respuesta)}` +
      `&correcta=${correcta}` +
      `&tiempo_juego=${tiempoJuego}` +
      `&intentos=${intentos}` +
      `&nivel=${encodeURIComponent(nivelJuego)}`
  })
  .then(res => res.json())
  .then(data => console.log("✅ Guardado en BD:", data))
  .catch(err => console.error("❌ Error al guardar:", err));
}

function verificar() {
  const palabra = palabras[nivel];
  const resultado = document.getElementById("resultado");
  const emoji = document.getElementById("emoji");

  intentos++;
  const tiempoTotal = Math.floor((Date.now() - tiempoInicio) / 1000);
  const esCorrecta = JSON.stringify(seleccion) === JSON.stringify(palabra.correcta) ? 1 : 0;
  const respuestaJugador = seleccion.join(",");

  guardarResultado("Juego de Sílabas - Armar palabras", palabra.correcta.join(""), respuestaJugador, esCorrecta, tiempoTotal, intentos);

  if (esCorrecta) {
    resultado.innerHTML = "✅ ¡Muy bien! Has formado la palabra.";
    resultado.style.color = "green";
    emoji.src = "imagenes/carita-feliz.gif";
    emoji.style.display = "block";
    reproducirAudio(document.getElementById("audioAcierto"), () => {
      document.getElementById("audioAplausos").play();
      setTimeout(() => {
        nivel++;
        if (nivel < palabras.length) {
          cargarPalabra();
        } else {
          finalizarJuego();
        }
      }, 2000);
    });
  } else {
    resultado.innerHTML = "❌ Intenta otra vez.";
    resultado.style.color = "red";
    emoji.src = "imagenes/oh-no.png";
    emoji.style.display = "block";
    reproducirAudio(document.getElementById("audioError"), () => setTimeout(cargarPalabra, 2000));
  }
}

function finalizarJuego() {
  const resultado = document.getElementById("resultado");
  const emoji = document.getElementById("emoji");
  resultado.innerHTML = "🎉 ¡Excelente trabajo! Has completado todas las palabras.";
  resultado.style.color = "#2E7D32";
  emoji.src = "imagenes/felicidades.gif";
  emoji.style.display = "block";
  document.getElementById("audioAplausos").play();
  reproducirAudio(document.getElementById("audioFinal"), () => {
    document.getElementById("btnSiguiente").style.display = "inline-block";
  });
}


</script>
</body>
</html>
