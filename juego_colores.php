<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>🌈 Encuentra el color correcto - Sunshine Academy</title>
  <style>
    body {
      font-family: 'Comic Sans MS', cursive, sans-serif;
      background: linear-gradient(135deg, #FFFDE7, #E3F2FD);
      margin: 0;
      padding: 0;
      text-align: center;
    }
    .navbar {
      background: linear-gradient(90deg, #FFA726, #FFD54F, #81C784);
      color: white;
      padding: 15px;
      font-size: 28px;
      font-weight: bold;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }
    h1 {
      color: #E65100;
      margin-top: 20px;
    }
    #instruccion {
      font-size: 22px;
      color: #333;
      margin: 10px 0;
    }
    .contenedor {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      margin-top: 20px;
    }
    .colores {
      display: grid;
      grid-template-columns: repeat(3, 160px);
      gap: 20px;
      justify-content: center;
    }
    .color-img {
      width: 140px;
      height: 140px;
      border-radius: 15px;
      cursor: pointer;
      background: white;
      border: 3px solid transparent;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      transition: transform 0.3s, border-color 0.3s;
    }
    .color-img:hover {
      transform: scale(1.05);
      border-color: #4CAF50;
    }
    .retro {
      width: 230px;
      margin-left: 40px;
      text-align: left;
    }
    #resultado {
      font-size: 22px;
      font-weight: bold;
      margin-top: 10px;
      min-height: 40px;
    }
    #emoji {
      width: 150px;
      height: 150px;
      margin-top: 15px;
      display: none;
    }
    #btnRepetir {
      display: none;
      background-color: #2196F3;
      color: white;
      border: none;
      padding: 12px 22px;
      font-size: 16px;
      border-radius: 30px;
      cursor: pointer;
      margin-top: 12px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
      transition: transform 0.2s;
    }
    #btnRepetir:hover {
      transform: scale(1.05);
      background-color: #1976D2;
    }
    .final {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 60vh;
      text-align: center;
    }
    #botonSiguiente {
      display: none;
      position: fixed;
      bottom: 80px;
      right: 40px;
      background-color: #4CAF50;
      color: white;
      padding: 14px 22px;
      font-size: 18px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
      transition: background 0.3s;
    }
    #botonSiguiente:hover {
      background-color: #43A047;
    }
  </style>
</head>
<body>

  <div class="navbar">🌈 SUNSHINE ACADEMY 🌈</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>
  <h1>🎨 Encuentra el color correcto 🎨</h1>
  <p id="instruccion">Escucha la instrucción y selecciona el color correcto de las imágenes</p>

  <div class="contenedor">
    <div class="colores" id="colores"></div>

    <div class="retro">
      <div id="resultado"></div>
      <img id="emoji" src="" alt="emoji">
      <button id="btnRepetir">🔁 Repetir sonido</button>
    </div>
  </div>

  <button id="botonSiguiente" onclick="window.location.href='sonidos_instrumentos.php'">👉 Siguiente Juego</button>

  <!-- Audios -->
  <audio id="audioIntro" src="sonidos/colores/encuentra-color.mp3"></audio>
  <audio id="audioInstruccion"></audio>
  <audio id="audioReaccion"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioAplausosCortos" src="sonidos/aplausos.mp4"></audio>
  <audio id="audioFin" src="sonidos/felicidades-pasa-juego.mp3"></audio>

  <script>
  const colores = [
    { nombre: "amarillo", imagenes: ["imagenes/colores/amarillo.png", "imagenes/colores/banana.png", "imagenes/colores/sol.png"] },
    { nombre: "rojo", imagenes: ["imagenes/colores/manzana.jpg", "imagenes/colores/pimiento-rojo.png", "imagenes/colores/tomate.png"] },
    { nombre: "verde", imagenes: ["imagenes/colores/manzana-verde.png", "imagenes/colores/brocoli.png", "imagenes/colores/tortuga.png"] },
    { nombre: "azul", imagenes: ["imagenes/colores/abrigo.png", "imagenes/colores/agua.png", "imagenes/colores/vestido-azul.png"] },
    { nombre: "morado", imagenes: ["imagenes/colores/uva.png", "imagenes/colores/pulpo.png", "imagenes/colores/pimiento.png"] },
    { nombre: "naranja", imagenes: ["imagenes/colores/naranja.png", "imagenes/colores/regalo.png", "imagenes/colores/jugo.png"] }
  ];

  let indice = 0;
  let audioEnCurso = null;
  let juegoFinalizado = false;
  let intentos = 0;
  let tiempoInicio = 0;
  const nivelJuego = "Avanzado1";
  const nombreJuego = "Juego de Colores y Objetos";

  function reproducirAudio(audio, callback) {
    detenerAudio();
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
    document.getElementById("btnRepetir").style.display = "inline-block";

    const contenedor = document.getElementById("colores");
    contenedor.innerHTML = "";
    document.getElementById("resultado").innerText = "";
    document.getElementById("emoji").style.display = "none";

    const colorActual = colores[indice];
    const imagenCorrecta = colorActual.imagenes[Math.floor(Math.random() * colorActual.imagenes.length)];
    const distractores = colores.filter((_, i) => i !== indice).map(c => c.imagenes[Math.floor(Math.random() * c.imagenes.length)]);
    const opciones = [imagenCorrecta, ...distractores].sort(() => 0.5 - Math.random());

    opciones.forEach(img => {
      const el = document.createElement("img");
      el.src = img;
      el.className = "color-img";
      el.onclick = () => verificar(img, imagenCorrecta);
      contenedor.appendChild(el);
    });

    const audioInstr = document.getElementById("audioInstruccion");
    audioInstr.src = `sonidos/colores/instruccion-${colorActual.nombre}.mp3`;
    reproducirAudio(audioInstr);
    document.getElementById("btnRepetir").onclick = () => reproducirAudio(audioInstr);
    intentos = 0;
    tiempoInicio = Date.now();
  }

  function identificarColorPorImagen(imgRuta) {
    for (const color of colores) {
      if (color.imagenes.includes(imgRuta)) return color.nombre;
    }
    return null;
  }

  function guardarResultado(palabraCorrecta, respuesta, esCorrecta) {
    const tiempoJuego = Math.floor((Date.now() - tiempoInicio) / 1000);
    fetch("guardar_respuesta.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({
        juego: nombreJuego,
        palabra: palabraCorrecta,
        respuesta: respuesta,
        correcta: esCorrecta ? 1 : 0,
        tiempo_juego: tiempoJuego,
        intentos: intentos,
        nivel: nivelJuego
      })
    });
  }

  function verificar(imgSeleccionada, imagenCorrecta) {
    if (juegoFinalizado) return;
    detenerAudio();

    const resultado = document.getElementById("resultado");
    const emoji = document.getElementById("emoji");
    const colorActual = colores[indice].nombre;
    const colorSeleccionado = identificarColorPorImagen(imgSeleccionada);
    const audioReaccion = document.getElementById("audioReaccion");

    if (imgSeleccionada === imagenCorrecta) {
      resultado.innerText = "✅ ¡Muy bien!";
      resultado.style.color = "green";
      emoji.src = "imagenes/carita-feliz.gif";
      emoji.style.display = "block";
      guardarResultado(colorActual, colorSeleccionado, true);

      audioReaccion.src = `sonidos/colores/acierto-${colorActual}.mp3`;
      reproducirAudio(audioReaccion, () => {
        const aplausosCortos = document.getElementById("audioAplausosCortos");
        aplausosCortos.currentTime = 0; 
        aplausosCortos.play();

        aplausosCortos.onended = () =>{
        indice++;
        if (indice < colores.length) {
          setTimeout(cargarRonda, 2000);
        } else {
          finalizarJuego();
        }
      };
      });
       
    } else {
      intentos++;
      resultado.innerText = "❌ Intenta otra vez";
      resultado.style.color = "red";
      emoji.src = "imagenes/oh-no.png";
      emoji.style.display = "block";
      guardarResultado(colorActual, colorSeleccionado, false);

      audioReaccion.src = `sonidos/colores/error-${colorSeleccionado}.mp3`;
      reproducirAudio(audioReaccion);
    }
  }

  function finalizarJuego() {
    juegoFinalizado = true;
    document.getElementById("btnRepetir").style.display = "none";

    const contenedor = document.querySelector(".contenedor");
    contenedor.innerHTML = `
      <div class="final">
        <img src="imagenes/felicidades.gif" alt="Felicidades" style="width:260px; height:auto; margin-bottom:20px;">
        <h2 style="color:#E65100; font-size:28px;">🎉 ¡Felicidades!</h2>
        <p style="font-size:22px; color:#333;">Has terminado todas las rondas</p>
      </div>
    `;
    reproducirAudio(document.getElementById("audioAplausos"), () => {
      reproducirAudio(document.getElementById("audioFin"), () => {
        document.getElementById("botonSiguiente").style.display = "inline-block";
      });
    });
  }

  window.onload = () => {
    const audioIntro = document.getElementById("audioIntro");
    reproducirAudio(audioIntro, () => cargarRonda());
  };
  </script>

</body>
</html>
