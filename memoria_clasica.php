<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Juego de Memoria - Sunshine Academy</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fffbea;
      text-align: center;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background-color: #ff9800;
      color: white;
      padding: 10px;
      font-size: 24px;
      font-weight: bold;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .btn-instruccion {
      position: absolute;
      top: 15px;
      right: 15px;
      background: #fff3cd;
      border: 2px solid #ff9800;
      border-radius: 12px;
      font-size: 16px;
      padding: 8px 12px;
      cursor: pointer;
    }

    h1 {
      color: #e65100;
      margin: 20px;
    }

    .tablero {
      display: grid;
      grid-template-columns: repeat(4, 120px);
      grid-gap: 15px;
      justify-content: center;
      margin: 30px auto;
    }

    .carta {
      width: 120px;
      height: 120px;
      background: #ffc107;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
      cursor: pointer;
      position: relative;
      transform-style: preserve-3d;
      transition: transform 0.5s;
    }

    .carta.volteada {
      transform: rotateY(180deg);
    }

    .cara {
      position: absolute;
      width: 100%;
      height: 100%;
      backface-visibility: hidden;
      border-radius: 15px;
    }

    .frente {
      background: #ffcc80;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 40px;
      font-weight: bold;
      color: #fff;
    }

    .atras {
      transform: rotateY(180deg);
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .atras img {
      width: 100px;
      height: 100px;
      border-radius: 10px;
    }

    #resultado {
      font-size: 22px;
      font-weight: bold;
      margin-top: 20px;
    }

    #btnReiniciar {
      margin-top: 20px;
      padding: 10px 20px;
      font-size: 18px;
      border: none;
      background: #ff9800;
      color: white;
      border-radius: 10px;
      cursor: pointer;
    }

    #btnReiniciar:hover {
      background: #e65100;
    }

    /* Cartel temporal de retroalimentación */
    #cartel {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: rgba(255, 255, 255, 0.9);
      border: 4px solid #ff9800;
      border-radius: 20px;
      padding: 30px 50px;
      font-size: 32px;
      font-weight: bold;
      color: #e65100;
      z-index: 2000;
      opacity: 0;
      transition: opacity 0.6s ease-in-out;
      pointer-events: none;
    }

    #cartel.mostrar {
      opacity: 1;
    }

    /* GIF final */
    #gifFinal {
      display: none;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="navbar">Sunshine Academy</div>
  <button class="btn-instruccion" onclick="reproducirInstruccion()">🔈 Repetir instrucción</button>

  <h1>🃏 Juego de Memoria 🐾</h1>
  <p>Encuentra las parejas de animales</p>

  <div class="tablero" id="tablero"></div>

  <p id="resultado"></p>
  <button id="btnReiniciar" onclick="iniciarJuego()">Reiniciar</button>

  <img id="gifFinal" src="imagenes/felicidades.gif" alt="¡Felicidades!">

  <div id="cartel"></div>

  <!-- 🎵 Audios base -->
  <audio id="audioGiro" src="sonidos/pop.mp3"></audio>
  <audio id="audioError" src="sonidos/intenta-otra.mp3"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos.mp4"></audio>
  <audio id="audioFinal" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioFelicitacionFinal" src="sonidos/felicidades.mp3"></audio>

  <!-- 🔊 Bienvenida e introducción -->
  <audio id="audioBienvenida" src="sonidos/animal/bienvenido-animales.mp3"></audio>
  <audio id="audioInstruccionInicio" src="sonidos/animal/introduccion-animales.mp3"></audio>

  <script>
    const animales = [
      { nombre: "perro", img: "imagenes/perro.jpg", sonido: "sonidos/perro.mp3", acierto: "sonidos/animal/muybien_perro.mp3", instruccion: "sonidos/animal/instruccion_perro.mp3" },
      { nombre: "gato", img: "imagenes/gato.jpg", sonido: "sonidos/gato.mp3", acierto: "sonidos/animal/muybien_gato.mp3", instruccion: "sonidos/animal/instruccion_gato.mp3" },
      { nombre: "vaca", img: "imagenes/vaca.png", sonido: "sonidos/vaca.mp3", acierto: "sonidos/animal/muybien_vaca.mp3", instruccion: "sonidos/animal/instruccion_vaca.mp3" },
      { nombre: "gallo", img: "imagenes/gallo.jpg", sonido: "sonidos/gallo.mp3", acierto: "sonidos/animal/muybien_gallo.mp3", instruccion: "sonidos/animal/instruccion_gallo.mp3" }
    ];

    let cartas = [];
    let seleccionadas = [];
    let parejasEncontradas = 0;
    let nivelActual = 0;

    const audioGiro = document.getElementById("audioGiro");
    const audioError = document.getElementById("audioError");
    const audioAplausos = document.getElementById("audioAplausos");
    const audioFinal = document.getElementById("audioFinal");
    const audioFelicitacionFinal = document.getElementById("audioFelicitacionFinal");
    const gifFinal = document.getElementById("gifFinal");
    const cartel = document.getElementById("cartel");

    function mostrarCartel(texto, color = "#e65100") {
      cartel.innerText = texto;
      cartel.style.color = color;
      cartel.classList.add("mostrar");
      setTimeout(() => cartel.classList.remove("mostrar"), 1800);
    }

    function iniciarJuego() {
      const tablero = document.getElementById("tablero");
      const resultado = document.getElementById("resultado");
      tablero.innerHTML = "";
      resultado.innerText = "";
      gifFinal.style.display = "none";
      parejasEncontradas = 0;
      seleccionadas = [];

      cartas = [...animales, ...animales].sort(() => Math.random() - 0.5);

      cartas.forEach((animal, index) => {
        const carta = document.createElement("div");
        carta.classList.add("carta");
        carta.dataset.nombre = animal.nombre;
        carta.dataset.index = index;

        carta.innerHTML = `
          <div class="cara frente">❓</div>
          <div class="cara atras"><img src="${animal.img}" alt="${animal.nombre}"></div>
        `;

        carta.addEventListener("click", () => voltearCarta(carta));
        tablero.appendChild(carta);
      });

      reproducirAudio(document.getElementById("audioBienvenida"), () => {
        reproducirAudio(document.getElementById("audioInstruccionInicio"));
      });
    }

    function voltearCarta(carta) {
      if (carta.classList.contains("volteada") || seleccionadas.length === 2) return;

      carta.classList.add("volteada");
      seleccionadas.push(carta);

      audioGiro.currentTime = 0;
      audioGiro.play();

      if (seleccionadas.length === 2) {
        setTimeout(verificarPareja, 800);
      }
    }

    function verificarPareja() {
      const [c1, c2] = seleccionadas;
      const animal = animales.find(a => a.nombre === c1.dataset.nombre);

      if (c1.dataset.nombre === c2.dataset.nombre) {
        parejasEncontradas++;
        seleccionadas = [];

        mostrarCartel(`🎉 ¡Muy bien! Encontraste al ${animal.nombre}`, "#2e7d32");

        reproducirAudio(animal.sonido, () => {
          reproducirAudio(animal.acierto, () => {
            reproducirAudio(audioAplausos);
          });
        });

        if (parejasEncontradas === animales.length) {
          setTimeout(() => {
            mostrarCartel("🎊 ¡Excelente trabajo! 🎊");
            reproducirAudio(audioFinal, () => {
              reproducirAudio(audioFelicitacionFinal);
              gifFinal.style.display = "block";
              document.getElementById("resultado").innerText = "🎉 ¡Felicidades! Terminaste el juego 🎉";
            });
          }, 1200);
        }

      } else {
        mostrarCartel("❌ Intenta otra vez", "#c62828");
        audioError.currentTime = 0;
        audioError.play();

        const animalErrado = animales.find(a => a.nombre === c1.dataset.nombre);
        setTimeout(() => {
          reproducirAudio(animalErrado.instruccion);
        }, 1500);

        c1.classList.remove("volteada");
        c2.classList.remove("volteada");
        seleccionadas = [];
      }
    }

    function reproducirAudio(audioSrc, callback = null) {
      let audio = (typeof audioSrc === "string") ? new Audio(audioSrc) : audioSrc;
      audio.currentTime = 0;
      audio.play();
      if (callback) audio.onended = callback;
    }

    function reproducirInstruccion() {
      const animal = animales[nivelActual];
      if (animal) reproducirAudio(animal.instruccion);
    }

    window.onload = iniciarJuego;
  </script>
</body>
</html>
