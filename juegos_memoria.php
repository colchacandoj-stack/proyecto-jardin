<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>🧠 Juego de Memoria - Sunshine Academy</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background-color: #fef6ff;
      text-align: center;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background-color: #6a1b9a;
      color: white;
      padding: 18px;
      font-size: 26px;
      font-weight: bold;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    h1 {
      margin: 20px;
      color: #4a148c;
      font-size: 34px;
      position: relative;
    }

    /* 🔹 Muevo el botón de repetir a la esquina superior derecha */
    #btnRepetirInstruccion {
      position: absolute;
      right: 40px;
      top: 50%;
      transform: translateY(-50%);
      background: #6a1b9a;
      color: white;
      border: none;
      padding: 10px 18px;
      font-size: 16px;
      border-radius: 12px;
      cursor: pointer;
      transition: 0.3s;
    }

    #btnRepetirInstruccion:hover {
      background: #4a148c;
      transform: translateY(-50%) scale(1.05);
    }

    p {
      font-size: 18px;
      color: #333;
    }

    .contenedor {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      gap: 60px;
      margin-top: 30px;
    }

    .tablero {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      grid-gap: 15px;
      justify-content: center;
      max-width: 500px;
    }

    .carta {
      width: 120px;
      height: 120px;
      background: #ce93d8;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
      cursor: pointer;
      position: relative;
      transform-style: preserve-3d;
      transition: transform 0.5s ease-in-out;
    }

    .carta.volteada {
      transform: rotateY(180deg) scale(1.05);
    }

    .cara {
      position: absolute;
      width: 100%;
      height: 100%;
      backface-visibility: hidden;
      border-radius: 15px;
    }

    .frente {
      background: #ba68c8;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 40px;
      color: white;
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

    .carta.acertada {
      animation: brillar 0.6s ease-in-out;
    }

    @keyframes brillar {
      0% { box-shadow: 0 0 0px yellow; }
      50% { box-shadow: 0 0 25px yellow; }
      100% { box-shadow: 0 0 0px yellow; }
    }

    #mensaje {
      font-size: 22px;
      font-weight: bold;
      color: #4a148c;
      margin: 20px 0;
      animation: rebotar 0.6s ease;
    }

    @keyframes rebotar {
      0% { transform: scale(0.8); opacity: 0; }
      50% { transform: scale(1.1); opacity: 1; }
      100% { transform: scale(1); }
    }

    .panel-caritas {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      width: 180px;
      min-height: 250px;
    }

    .panel-caritas img {
      width: 100px;
      height: 100px;
      display: none;
      animation: aparecer 0.3s ease-in;
    }

    #texto-carita {
      font-size: 18px;
      font-weight: bold;
      text-align: center;
      min-height: 40px;
    }

    @keyframes aparecer {
      from { opacity: 0; transform: scale(0.5); }
      to { opacity: 1; transform: scale(1); }
    }

    #btnSiguiente {
      background: #7b1fa2;
      display: none;
      position: fixed;
      bottom: 20px;
      right: 20px;
      padding: 10px 25px;
      font-size: 18px;
      border: none;
      border-radius: 15px;
      cursor: pointer;
      color: white;
      transition: 0.3s;
    }

    #btnSiguiente:hover {
      background: #4a148c;
    }
  </style>
</head>
<body>

  <div class="navbar">🌈 Sunshine Academy 🌈</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>

  <h1>
    🧠 Juego de Memoria 🧩
    <!-- 🔹 Muevo el botón aquí dentro -->
    <button id="btnRepetirInstruccion">🔊 Repetir Instrucción</button>
  </h1>
  <p>Encuentra las parejas correctas</p>

  <div class="contenedor">
    <div class="tablero" id="tablero"></div>

    <div class="panel-caritas">
      <img id="caritaFeliz" src="imagenes/carita-feliz.gif" alt="Carita feliz">
      <img id="caritaTriste" src="imagenes/oh-no.png" alt="Carita triste">
      <img id="caritaFinal" src="imagenes/ositos.gif" alt="Carita final">
      <div id="texto-carita"></div>
    </div>
  </div>

  <p id="mensaje"></p>

  <!-- 🔹 Botón de reiniciar eliminado -->
  <!-- <button id="btnReiniciar" onclick="iniciarNivel()">Reiniciar</button> -->

  <button id="btnSiguiente" onclick="window.location.href='secuencia_semilla.php'">➡️ Siguiente Juego</button>

  <!-- 🎵 Audios -->
  <audio id="audioInicio" src="sonidos/pares/introduccion-parejas-de-pares.mp3"></audio>
  <audio id="audioAcierto" src="sonidos/pares/encontraste.mp3"></audio>
  <audio id="audioError" src="sonidos/pares/oh-no.mp3"></audio>
  <audio id="audioNivel" src="sonidos/pares/avance-de-nivel.mp3"></audio>
  <audio id="audioFinal" src="sonidos/pares/avance.mp3"></audio>
  <audio id="audioPop" src="sonidos/pop.mp3"></audio>
  <audio id="audioInstruccion" src="sonidos/voltea-carta.mp3"></audio>
  <audio id="audioTic" src="sonidos/acierto.mp3"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio>

  <script>
  const animalesBase = [
    { nombre: "perro", img: "imagenes/perro.jpg" },
    { nombre: "gato", img: "imagenes/gato.jpg" },
    { nombre: "vaca", img: "imagenes/vaca.png" },
    { nombre: "gallo", img: "imagenes/gallo.jpg" }
  ];

  let nivel = 1;
  let seleccionadas = [];
  let parejasEncontradas = 0;
  let intentos = 0;
  let tiempoInicio = 0;

  const nivelJuego = "Avanzado1";

  const audioInicio = document.getElementById("audioInicio");
  const audioInstruccion = document.getElementById("audioInstruccion");
  const audioAcierto = document.getElementById("audioAcierto");
  const audioError = document.getElementById("audioError");
  const audioNivel = document.getElementById("audioNivel");
  const audioFinal = document.getElementById("audioFinal");
  const audioTic = document.getElementById("audioTic");
  const audioAplausos = document.getElementById("audioAplausos");
  const audioPop = document.getElementById("audioPop");

  let activeAudios = [];

  function stopAllAudio() {
    activeAudios.forEach(a => { a.pause(); a.currentTime = 0; });
    activeAudios = [];
  }

  function playAudio(audioElement, callback = null) {
    stopAllAudio();
    activeAudios.push(audioElement);
    audioElement.currentTime = 0;
    if (callback) {
      audioElement.onended = () => {
        callback();
        audioElement.onended = null;
      };
    }
    audioElement.play().catch(() => {});
  }

  const caritaFeliz = document.getElementById("caritaFeliz");
  const caritaTriste = document.getElementById("caritaTriste");
  const caritaFinal = document.getElementById("caritaFinal");
  const textoCarita = document.getElementById("texto-carita");

  window.onload = () => {
    playAudio(audioInicio, () => audioInstruccion.play());
    iniciarNivel();
  };

  document.getElementById("btnRepetirInstruccion").addEventListener("click", () => {
    playAudio(audioInstruccion);
  });

  function iniciarNivel() {
    const tablero = document.getElementById("tablero");
    const mensaje = document.getElementById("mensaje");
    tablero.innerHTML = "";
    mensaje.innerText = "";
    seleccionadas = [];
    parejasEncontradas = 0;
    intentos = 0;
    ocultarCaritas();
    textoCarita.innerText = "";
    document.getElementById("btnSiguiente").style.display = "none";
    tiempoInicio = Date.now();

    let cantidadPares = nivel === 1 ? 2 : nivel === 2 ? 3 : 4;
    let cartas = animalesBase.slice(0, cantidadPares);
    cartas = [...cartas, ...cartas].sort(() => Math.random() - 0.5);

    cartas.forEach(animal => {
      const carta = document.createElement("div");
      carta.classList.add("carta");
      carta.dataset.nombre = animal.nombre;
      carta.innerHTML = `
        <div class="cara frente">❓</div>
        <div class="cara atras"><img src="${animal.img}" alt="${animal.nombre}"></div>
      `;
      carta.addEventListener("click", () => voltearCarta(carta));
      tablero.appendChild(carta);
    });
  }

  function voltearCarta(carta) {
    if (carta.classList.contains("volteada") || seleccionadas.length === 2) return;
    carta.classList.add("volteada");
    audioPop.volume = 0.5;
    playAudio(audioPop);
    seleccionadas.push(carta);
    if (seleccionadas.length === 2) {
      intentos++;
      setTimeout(verificarPareja, 700);
    }
  }

  function verificarPareja() {
    const [c1, c2] = seleccionadas;

    if (c1.dataset.nombre === c2.dataset.nombre) {
      parejasEncontradas++;
      c1.classList.add("acertada");
      c2.classList.add("acertada");
      mostrarCarita("feliz");

      playAudio(audioTic, () => {
        playAudio(audioAcierto, () => {
          const audioAnimal = new Audio(`sonidos/animales/${c1.dataset.nombre}.mp3`);
          audioAnimal.play().catch(() => {});
        });
      });

      seleccionadas = [];

      if (parejasEncontradas === (nivel === 1 ? 2 : nivel === 2 ? 3 : 4)) {
        if (nivel < 3) {
          document.getElementById("mensaje").innerText = "🎉 ¡Nivel completado! 🎉";
          playAudio(audioNivel);
          nivel++;
          setTimeout(iniciarNivel, 3000);
        } else {
          document.getElementById("mensaje").innerText = "🏆 ¡Completaste todos los niveles! 🏆";
          mostrarCarita("final");
          playAudio(audioFinal, () => audioAplausos.play());
          document.getElementById("btnSiguiente").style.display = "inline-block";
          // 🔹 Ocultamos el botón de repetir al completar el juego
          document.getElementById("btnRepetirInstruccion").style.display = "none";
        }
      }
    } else {
      mostrarCarita("triste");
      playAudio(audioError);
      setTimeout(() => {
        c1.classList.remove("volteada");
        c2.classList.remove("volteada");
        seleccionadas = [];
      }, 800);
    }
  }

  function mostrarCarita(tipo) {
    ocultarCaritas();
    textoCarita.innerText = "";
    let img;
    if (tipo === "feliz") {
      img = caritaFeliz;
      textoCarita.style.color = "green";
      textoCarita.innerText = "✅ ¡Muy bien! Encontraste los pares.";
    }
    if (tipo === "triste") {
      img = caritaTriste;
      textoCarita.style.color = "red";
      textoCarita.innerText = "❌ ¡Oh no! Intenta otra vez.";
    }
    if (tipo === "final") {
      img = caritaFinal;
      textoCarita.style.color = "#2E7D32";
      textoCarita.innerText = "🎉 ¡Excelente! Completaste el juego.";
    }
    img.style.display = "block";
    if (tipo !== "final") setTimeout(() => ocultarCaritas(), 1800);
  }

  function ocultarCaritas() {
    caritaFeliz.style.display = "none";
    caritaTriste.style.display = "none";
    caritaFinal.style.display = "none";
  }
  </script>
</body>
</html>
