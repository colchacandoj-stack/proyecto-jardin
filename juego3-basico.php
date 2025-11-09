<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>🎙️ Escucha y Repite - Sunshine Academy</title>
<style>
  body {
    font-family: "Comic Sans MS", cursive, sans-serif;
    background: linear-gradient(135deg, #FFF8E1, #E3F2FD);
    text-align: center;
    margin: 0;
    padding: 0;
    overflow: hidden;
  }

  .navbar {
    background: linear-gradient(90deg, #81C784, #FFD54F, #4FC3F7);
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

  p#instruccion {
    font-size: 20px;
    color: #333;
    margin-bottom: 20px;
  }

  .contenedor {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 50px;
  }

  .imagen-palabra {
    width: 200px;
    height: 200px;
    border-radius: 20px;
    background: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
  }

  #microfono {
    width: 120px;
    transition: transform 0.3s, filter 0.3s;
  }

  .escuchando {
    animation: parpadeo 1s infinite alternate;
    filter: drop-shadow(0 0 10px #FF5252);
  }

  @keyframes parpadeo {
    from { opacity: 0.6; transform: scale(1); }
    to { opacity: 1; transform: scale(1.15); }
  }

  #resultado {
    font-size: 22px;
    font-weight: bold;
    margin-top: 15px;
    min-height: 40px;
  }

  #emoji {
    width: 100px;
    display: none;
    margin-top: 10px;
  }

  #btnSiguiente {
    display: none;
    margin-top: 30px;
    background-color: #4CAF50;
    color: white;
    border: none;
    padding: 14px 24px;
    font-size: 18px;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.3s;
  }

  #btnSiguiente:hover {
    background-color: #43A047;
  }
</style>
</head>
<body>

<div class="navbar">🌞 Sunshine Academy 🌞</div>
<h1>🎙️ Escucha y repite 🎙️</h1>
<p id="instruccion">Escucha la palabra y repítela cuando se active el micrófono</p>

<div class="contenedor">
  <img id="imagenPalabra" class="imagen-palabra" src="imagenes/repite/gato1.jpg" alt="imagen-palabra">
  
  <div>
    <img id="microfono" src="imagenes/repite/microfono.jpg" alt="microfono">
    <div id="resultado"></div>
    <img id="emoji" src="" alt="emoji">
  </div>
</div>

<button id="btnSiguiente" onclick="window.location.href='niveles_juegos2.php'">👉 Siguiente Nivel</button>

<!-- 🎵 Audios -->
<audio id="audioIntro" src="sonidos/repite/introduccion.mp3"></audio>
<audio id="audioPalabra"></audio>
<audio id="audioAcierto" src="sonidos/repite/acierto.mp3"></audio>
<audio id="audioError" src="sonidos/repite/intenta-otra.mp3"></audio>
<audio id="audioFinal" src="sonidos/pares/avance-de-nivel.mp3"></audio>
<audio id="audioBeep" src="sonidos/repite/beep.mp3"></audio>

<script>
  const palabras = [
    { nombre: "gato", imagen: "imagenes/repite/gato1.jpg", audio: "sonidos/repite/gato.mp3" },
    { nombre: "pelota", imagen: "imagenes/repite/pelota.jpg", audio: "sonidos/repite/pelota.mp3" },
    { nombre: "casa", imagen: "imagenes/repite/casa.jpg", audio: "sonidos/repite/casa.mp3" },
    { nombre: "flor", imagen: "imagenes/repite/flor2.jpg", audio: "sonidos/repite/flor.mp3" },
    { nombre: "sol", imagen: "imagenes/repite/logo.jpg", audio: "sonidos/repite/sol.mp3" },
    { nombre: "mesa", imagen: "imagenes/repite/mesa.jpg", audio: "sonidos/repite/mesa.mp3" }
  ];

  let indice = 0;
  let reconocimiento;
  const audioIntro = document.getElementById("audioIntro");
  const audioPalabra = document.getElementById("audioPalabra");
  const audioBeep = document.getElementById("audioBeep");
  const microfono = document.getElementById("microfono");
  const resultado = document.getElementById("resultado");
  const emoji = document.getElementById("emoji");

  const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (SpeechRecognition) {
    reconocimiento = new SpeechRecognition();
    reconocimiento.lang = "es-ES";
    reconocimiento.interimResults = false;
    reconocimiento.maxAlternatives = 1;
  } else {
    alert("Tu navegador no soporta reconocimiento de voz. Usa Google Chrome o Edge.");
  }

  // 🔊 Inicia con la introducción
  window.onload = () => {
    reproducirAudio(audioIntro, () => reproducirPalabra());
  };

  function reproducirAudio(audio, callback) {
    audio.currentTime = 0;
    audio.play();
    audio.onended = () => callback && callback();
  }

  function reproducirPalabra() {
    const actual = palabras[indice];
    document.getElementById("imagenPalabra").src = actual.imagen;
    audioPalabra.src = actual.audio;
    reproducirAudio(audioPalabra, () => activarMicrofono());
  }

  function activarMicrofono() {
    if (!reconocimiento) return;

    audioBeep.play();
    audioBeep.onended = () => {
      resultado.textContent = "🎤 Escuchando...";
      resultado.style.color = "#0288D1";
      microfono.classList.add("escuchando");
      reconocimiento.start();
    };

    reconocimiento.onresult = (event) => {
      const dicho = event.results[0][0].transcript.toLowerCase().trim();
      microfono.classList.remove("escuchando");
      evaluar(dicho);
    };

    reconocimiento.onerror = () => {
      // 🛠️ Si hay error (niño no dice nada, ruido, etc.), reiniciar el micrófono
      setTimeout(() => activarMicrofono(), 1500);
    };

    reconocimiento.onend = () => {
      microfono.classList.remove("escuchando");
    };
  }

  // 🧠 Evaluar la palabra dicha (más tolerante)
  function evaluar(palabraDicha) {
    const actual = palabras[indice];
    const esperado = actual.nombre.toLowerCase().trim();
    const dicho = palabraDicha.normalize("NFD").replace(/[\u0300-\u036f]/g, "");

    console.log("Palabra dicha:", dicho);

    const variantes = {
      flor: ["flor", "florita", "flo", "fló", "lor", "floor"],
      gato: ["gato", "gatu", "gatoo", "gatto"],
      pelota: ["pelota", "pelotita", "pelotaa"],
      casa: ["casa", "caza", "casita"],
      sol: ["sol", "sool", "zon"],
      mesa: ["mesa", "meza", "mesita"]
    };

    const posibles = variantes[esperado] || [esperado];
    const esCorrecto = posibles.some(v => dicho.includes(v));

    if (esCorrecto) {
      resultado.textContent = "✅ ¡Muy bien!";
      resultado.style.color = "green";
      emoji.src = "imagenes/carita-feliz.gif";
      emoji.style.display = "block";
      reproducirAudio(document.getElementById("audioAcierto"), () => siguiente());
    } else {
      resultado.textContent = "❌ Intenta otra vez.";
      resultado.style.color = "red";
      emoji.src = "imagenes/oh-no.png";
      emoji.style.display = "block";

      setTimeout(() => {
        reproducirAudio(document.getElementById("audioError"), () => activarMicrofono());
      }, 1500);
    }
  }

  function siguiente() {
    indice++;
    if (indice < palabras.length) {
      setTimeout(() => {
        emoji.style.display = "none";
        resultado.textContent = "";
        reproducirPalabra();
      }, 2000);
    } else {
      finalizarJuego();
    }
  }

  function finalizarJuego() {
    resultado.textContent = "🎉 ¡Completaste todas las palabras!";
    resultado.style.color = "#2E7D32";
    emoji.src = "imagenes/felicidades.gif";
    emoji.style.display = "block";
    reproducirAudio(document.getElementById("audioFinal"), () => {
      document.getElementById("btnSiguiente").style.display = "inline-block";
    });
  }
</script>

</body>
</html>
