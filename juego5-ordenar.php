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
<title>📖 Ordena la historia - Sunshine Academy</title>
<style>
  body {
    font-family: "Comic Sans MS", cursive, sans-serif;
    background: linear-gradient(135deg, #FFFDE7, #E3F2FD);
    text-align: center;
    margin: 0;
    padding: 0;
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

  h1 {
    color: #E65100;
    margin: 15px 0 5px;
  }

  #instruccion {
    font-size: 20px;
    color: #333;
    margin-bottom: 10px;
  }

  #ordenTexto {
    font-size: 16px;
    color: #555;
    margin-bottom: 15px;
    font-style: italic;
  }

  .contenedor {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 40px;
  }

  .zona-imagenes {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
  }

  .imagen {
    width: 180px;
    height: 180px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    cursor: grab;
  }

  .zona-orden {
    display: flex;
    gap: 20px;
    justify-content: center;
    min-height: 180px;
    margin-top: 20px;
  }

  .slot {
    width: 180px;
    height: 180px;
    border: 3px dashed #BDBDBD;
    border-radius: 15px;
    background-color: #F5F5F5;
  }

  .retro {
    width: 260px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background-color: #ffffffc9;
    border-radius: 20px;
    padding: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    margin-right: 50px;
  }

  #resultado {
    font-size: 22px;
    font-weight: bold;
    min-height: 40px;
    margin-top: 10px;
  }

  #emoji {
    width: 110px;
    display: none;
    margin: 15px auto;
  }

  /* 🎵 Nuevo botón para repetir la instrucción */
  #btnRepetir {
    background-color: #81C784;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 15px;
    transition: background 0.3s;
  }

  #btnRepetir:hover {
    background-color: #66BB6A;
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
    margin-top: 25px;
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
  <h1>📖 Ordena la historia</h1>
  <p id="instruccion">Escucha y ordena las imágenes en el orden correcto</p>
  <div id="ordenTexto"></div>

  <div class="contenedor">
    <div style="flex:1;">
      <div class="zona-imagenes" id="imagenes"></div>
      <div class="zona-orden" id="zonaOrden"></div>
    </div>

    <div class="retro">
      <div id="resultado"></div>
      <img id="emoji" src="" alt="emoji">
      <!-- 🔁 Nuevo botón de repetir orden -->
      <button id="btnRepetir" onclick="repetirOrden()">🔁 Repetir orden</button>
      <button id="btnSiguiente" onclick="window.location.href='armar_palabras.php'">👉 Siguiente Juego</button>
    </div>
  </div>

  <!-- 🎵 Audios -->
  <audio id="audioIntro" src="sonidos/orden/introduccion.mp3"></audio>
  <audio id="audioHistoria"></audio>
  <audio id="audioAcierto" src="sonidos/muy-bien.mp3"></audio>
  <audio id="audioAplausosCorto" src="sonidos/aplausos.mp4"></audio>
  <audio id="audioError" src="sonidos/repite/intenta-otra.mp3"></audio>
  <audio id="audioFinal" src="sonidos/felicidades-pasa-juego.mp3"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio>

<script>
const estudiante_id = <?php echo $_SESSION["id_estudiante"]; ?>;
const nivelJuego = "Intermedio2";

// 🎯 Datos de los niveles
const niveles = [
  {
    audio: "sonidos/orden/introduccion-nino.mp3",
    ordenCorrecto: ["levanta", "lava", "desayuna"],
    ordenTexto: "📝 levanta → lava → desayuna",
    imagenes: [
      { id: "levanta", src: "imagenes/orden/levanta1.png" },
      { id: "lava", src: "imagenes/orden/lava1.jpg" },
      { id: "desayuna", src: "imagenes/orden/come1.jpg" }
    ]
  },
  {
    audio: "sonidos/orden/introduccion-dia-noche.mp3",
    ordenCorrecto: ["sol", "juega", "duerme"],
    ordenTexto: "☀️ sol → juega → duerme 🌙",
    imagenes: [
      { id: "sol", src: "imagenes/orden/sale.jpg" },
      { id: "juega", src: "imagenes/orden/juega.jpg" },
      { id: "duerme", src: "imagenes/orden/duerme.jpg" }
    ]
  },
  {
    audio: "sonidos/orden/introduccion-escolar.mp3",
    ordenCorrecto: ["escuela", "lee", "regresa"],
    ordenTexto: "🏫 escuela → lee → regresa 🏡",
    imagenes: [
      { id: "escuela", src: "imagenes/orden/escuela.jpg" },
      { id: "lee", src: "imagenes/orden/lee.jpg" },
      { id: "regresa", src: "imagenes/orden/regresa1.jpg" }
    ]
  }
];

let nivelActual = 0;
let arrastrando = null;
let intentos = 0;
let tiempoInicio = 0;

function reproducirAudio(audio, callback) {
  audio.currentTime = 0;
  audio.play();
  audio.onended = () => callback && callback();
}

// 🔁 Función del botón "Repetir orden"
function repetirOrden() {
  const nivel = niveles[nivelActual];
  const audioHistoria = document.getElementById("audioHistoria");
  audioHistoria.src = nivel.audio;
  reproducirAudio(audioHistoria);
}

// 🧩 Cargar nivel
function cargarNivel() {
  const zonaImg = document.getElementById("imagenes");
  const zonaOrden = document.getElementById("zonaOrden");
  zonaImg.innerHTML = "";
  zonaOrden.innerHTML = "";
  document.getElementById("resultado").innerText = "";
  document.getElementById("emoji").style.display = "none";
  document.getElementById("btnRepetir").style.display = "inline-block";
  tiempoInicio = Date.now();

  const nivel = niveles[nivelActual];
  document.getElementById("ordenTexto").innerText = nivel.ordenTexto;

  const imgsMezcladas = [...nivel.imagenes].sort(() => Math.random() - 0.5);
  imgsMezcladas.forEach(imgData => {
    const img = document.createElement("img");
    img.src = imgData.src;
    img.className = "imagen";
    img.draggable = true;
    img.dataset.id = imgData.id;
    img.ondragstart = e => (arrastrando = e.target);
    zonaImg.appendChild(img);
  });

  nivel.ordenCorrecto.forEach(() => {
    const slot = document.createElement("div");
    slot.className = "slot";
    slot.ondragover = e => e.preventDefault();
    slot.ondrop = () => soltar(slot);
    zonaOrden.appendChild(slot);
  });

  const audioHistoria = document.getElementById("audioHistoria");
  audioHistoria.src = nivel.audio;
  reproducirAudio(audioHistoria);
}

function soltar(slot) {
  if (!arrastrando || slot.hasChildNodes()) return;
  slot.appendChild(arrastrando);
   // 🔊 Reproducir sonido "pop" al colocar la imagen
  new Audio("sonidos/pop.mp3").play();
  arrastrando = null;
  verificarOrden();
}

function guardarResultado(juego, palabra, respuesta, correcta, tiempo, intentos) {
  fetch("guardar_respuesta.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body:
      `juego=${encodeURIComponent(juego)}` +
      `&palabra=${encodeURIComponent(palabra)}` +
      `&respuesta=${encodeURIComponent(respuesta)}` +
      `&correcta=${correcta}` +
      `&tiempo_juego=${tiempo}` +
      `&intentos=${intentos}` +
      `&nivel=${encodeURIComponent(nivelJuego)}`
  })
  .then(res => res.json())
  .then(data => console.log("✅ Guardado:", data))
  .catch(err => console.error("❌ Error al guardar:", err));
}

// ✅ Verificar si el orden es correcto
function verificarOrden() {
  const zonaOrden = document.getElementById("zonaOrden");
  const nivel = niveles[nivelActual];
  const ordenJugador = Array.from(zonaOrden.children).map(slot =>
    slot.firstChild ? slot.firstChild.dataset.id : null
  );

  if (ordenJugador.includes(null)) return;

  const tiempoFinal = Date.now();
  const tiempoTotal = Math.floor((tiempoFinal - tiempoInicio) / 1000);
  intentos++;

  const resultado = document.getElementById("resultado");
  const emoji = document.getElementById("emoji");

  const esCorrecto = JSON.stringify(ordenJugador) === JSON.stringify(nivel.ordenCorrecto);

  guardarResultado("Ordena la historia", nivel.ordenCorrecto.join("-"), ordenJugador.join("-"), esCorrecto ? 1 : 0, tiempoTotal, intentos);

  if (esCorrecto) {
    resultado.innerText = "✅ ¡Muy bien!";
    resultado.style.color = "green";
    emoji.src = "imagenes/carita-feliz.gif";
    emoji.style.display = "block";

     // 🔊 Primero suena el audio "muy bien", luego los aplausos cortos
  const audioAcierto = document.getElementById("audioAcierto");
  const aplausosCorto = document.getElementById("audioAplausosCorto");

  reproducirAudio(audioAcierto, () => {
    reproducirAudio(aplausosCorto, () => {
      nivelActual++;
      if (nivelActual < niveles.length) {
        setTimeout(() => cargarNivel(), 2000);
      } else {
        finalizarJuego();
      }
    });
  });
  
  } else {
    resultado.innerText = "❌ Intenta otra vez.";
    resultado.style.color = "red";
    emoji.src = "imagenes/oh-no.png";
    emoji.style.display = "block";

    // ❌ Ya no se repite de inmediato el audio de instrucción,
    // solo después de reacomodar las imágenes.
    reproducirAudio(document.getElementById("audioError"), () => {
      setTimeout(() => cargarNivel(), 1500);
    });
  }
}

// 🎉 Juego completado
function finalizarJuego() {
  const resultado = document.getElementById("resultado");
  const emoji = document.getElementById("emoji");
  resultado.innerText = "🎉 ¡Completaste todas las historias!";
  resultado.style.color = "#2E7D32";
  emoji.src = "imagenes/felicidades.gif";
  emoji.style.display = "block";
  document.getElementById("btnRepetir").style.display = "none";

  const aplausos = document.getElementById("audioAplausos");
  reproducirAudio(aplausos, () => {
    reproducirAudio(document.getElementById("audioFinal"), () => {
      document.getElementById("btnSiguiente").style.display = "inline-block";
    });
  });
}

// ▶️ Inicio del juego
window.onload = () => {
  reproducirAudio(document.getElementById("audioIntro"), () => cargarNivel());
};
</script>
</body>
</html>
