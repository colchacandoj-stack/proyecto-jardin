<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>🧍‍♀️ Identifica la parte del cuerpo - Sunshine Academy</title>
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

  h1 {
    color: #E65100;
    margin: 15px 0 5px;
    display: inline-block;
  }

  #btnRepetirInstruccion {
    background-color: #64B5F6;
    color: white;
    border: none;
    border-radius: 25px;
    padding: 10px 18px;
    font-size: 16px;
    cursor: pointer;
    margin-left: 20px;
    transition: transform 0.2s, background 0.3s;
  }

  #btnRepetirInstruccion:hover {
    background-color: #42A5F5;
    transform: scale(1.05);
  }

  #instruccion {
    font-size: 20px;
    color: #333;
    margin-bottom: 20px;
  }

  .contenedor {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 40px;
  }

  .imagenes {
    display: grid;
    grid-template-columns: repeat(3, 160px);
    gap: 25px;
  }

  .imagenes img {
    width: 150px;
    height: 150px;
    border-radius: 15px;
    cursor: pointer;
    background: white;
    border: 3px solid transparent;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    transition: transform 0.3s, border-color 0.3s;
  }

  .imagenes img:hover {
    transform: scale(1.05);
    border-color: #4CAF50;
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
  <h1>🧠 Identifica la parte del cuerpo 🦵</h1>

  <div style="display:flex; justify-content:center; align-items:center;gap: 200px;">
    <button id="btnRepetirInstruccion">🔊 Repetir instrucción</button>
  </div>

  <p id="instruccion">Escucha el audio y selecciona la parte correcta</p>

  <div class="contenedor">
    <div class="imagenes" id="opciones"></div>

    <div class="retro">
      <div id="resultado"></div>
      <img id="emoji" src="" alt="emoji">
      <button id="btnSiguiente" onclick="window.location.href='memoria_sonidos.php'">👉 Siguiente Juego</button>
    </div>
  </div>

  <!-- 🎵 Audios -->
  <audio id="audioIntro" src="sonidos/cuerpo/instruccion-general.mp3"></audio>
  <audio id="audioInstruccion"></audio>
  <audio id="audioReaccion"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio> <!-- 👏 Largos (solo al final) -->
  <audio id="audioAplausosCortos" src="sonidos/aplausos.mp4"></audio> <!-- 👏 Cortos (cada acierto) -->
  <audio id="audioFin" src="sonidos/felicidades-pasa-juego.mp3"></audio>

  <script>
    const partesCuerpo = [
      { nombre: "cabeza", imagen: "imagenes/cuerpo/cabeza.png", audioInstruccion: "sonidos/cuerpo/instruccion-cabeza.mp3", audioAcierto: "sonidos/cuerpo/acierto-cabeza.mp3", audioError: "sonidos/cuerpo/error-cabeza.mp3" },
      { nombre: "labios", imagen: "imagenes/cuerpo/labios.png", audioInstruccion: "sonidos/cuerpo/instruccion-labios.mp3", audioAcierto: "sonidos/cuerpo/acierto-labios.mp3", audioError: "sonidos/cuerpo/error-labios.mp3" },
      { nombre: "piernas", imagen: "imagenes/cuerpo/piernas.png", audioInstruccion: "sonidos/cuerpo/instruccion-piernas.mp3", audioAcierto: "sonidos/cuerpo/acierto-piernas.mp3", audioError: "sonidos/cuerpo/error-piernas.mp3" },
      { nombre: "oido", imagen: "imagenes/cuerpo/oido.png", audioInstruccion: "sonidos/cuerpo/instruccion-oido.mp3", audioAcierto: "sonidos/cuerpo/acierto-oido.mp3", audioError: "sonidos/cuerpo/error-oido.mp3" },
      { nombre: "nariz", imagen: "imagenes/cuerpo/nariz.png", audioInstruccion: "sonidos/cuerpo/instruccion-nariz.mp3", audioAcierto: "sonidos/cuerpo/acierto-nariz.mp3", audioError: "sonidos/cuerpo/error-nariz.mp3" },
      { nombre: "ojo", imagen: "imagenes/cuerpo/ojo.png", audioInstruccion: "sonidos/cuerpo/instruccion-ojo.mp3", audioAcierto: "sonidos/cuerpo/acierto-ojo.mp3", audioError: "sonidos/cuerpo/error-ojo.mp3" }
    ];

    let indice = 0;
    let audioEnCurso = null;
    let juegoFinalizado = false;
    let intentos = 0;
    let tiempoInicio = 0;
    const nivelJuego = "Basico2";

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

    function cargarRonda() {
      if (juegoFinalizado) return;
      const contenedor = document.getElementById("opciones");
      contenedor.innerHTML = "";
      document.getElementById("resultado").innerText = "";
      document.getElementById("emoji").style.display = "none";

      const actual = partesCuerpo[indice];
      const opciones = [...partesCuerpo].sort(() => 0.5 - Math.random()).slice(0, 4);
      if (!opciones.includes(actual)) opciones[Math.floor(Math.random() * 4)] = actual;

      opciones.forEach(el => {
        const img = document.createElement("img");
        img.src = el.imagen;
        img.alt = el.nombre;
        img.onclick = () => verificar(el, actual);
        contenedor.appendChild(img);
      });

      const audioInstr = document.getElementById("audioInstruccion");
      audioInstr.src = actual.audioInstruccion;
      reproducirAudio(audioInstr);
      tiempoInicio = Date.now();
      intentos = 0;

      document.getElementById("btnRepetirInstruccion").onclick = () => {
        detenerAudio();
        reproducirAudio(audioInstr);
      };
    }

    function verificar(seleccionado, actual) {
      if (juegoFinalizado) return;
      detenerAudio();
      const resultado = document.getElementById("resultado");
      const emoji = document.getElementById("emoji");
      const audioReaccion = document.getElementById("audioReaccion");
      const aplausosCortos = document.getElementById("audioAplausosCortos");

      intentos++;
      const tiempoTotal = Math.floor((Date.now() - tiempoInicio) / 1000);
      const esCorrecta = seleccionado.nombre === actual.nombre ? 1 : 0;

      fetch("guardar_respuesta.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body:
          `juego=${encodeURIComponent('Identificación del cuerpo')}` +
          `&palabra=${encodeURIComponent(actual.nombre)}` +
          `&respuesta=${encodeURIComponent(seleccionado.nombre)}` +
          `&correcta=${esCorrecta}` +
          `&tiempo_juego=${tiempoTotal}` +
          `&intentos=${intentos}` +
          `&nivel=${encodeURIComponent(nivelJuego)}`
      }).catch(err => console.warn("❌ Error al guardar:", err));

      if (esCorrecta) {
        resultado.innerText = "✅ ¡Muy bien! Esa es la parte " + actual.nombre + ".";
        resultado.style.color = "green";
        emoji.src = "imagenes/carita-feliz.gif";
        emoji.style.display = "block";

        audioReaccion.src = actual.audioAcierto;
        reproducirAudio(audioReaccion, () => {
          aplausosCortos.play();
          aplausosCortos.onended = () => {
            indice++;
            if (indice < partesCuerpo.length) {
              setTimeout(cargarRonda, 2000);
            } else {
              finalizarJuego();
            }
          };
        });
      } else {
        resultado.innerText = "❌ Intenta otra vez.";
        resultado.style.color = "red";
        emoji.src = "imagenes/oh-no.png";
        emoji.style.display = "block";
        audioReaccion.src = seleccionado.audioError;
        reproducirAudio(audioReaccion);
      }
    }

    function finalizarJuego() {
      juegoFinalizado = true;
      const contenedor = document.getElementById("opciones");
      contenedor.innerHTML = "";
      const resultado = document.getElementById("resultado");
      const emoji = document.getElementById("emoji");
      resultado.innerText = "🎉 ¡Has identificado todas las partes del cuerpo!";
      resultado.style.color = "#2E7D32";
      emoji.src = "imagenes/felicidades.gif";
      emoji.style.display = "block";

      reproducirAudio(document.getElementById("audioAplausos"), () => {
        reproducirAudio(document.getElementById("audioFin"), () => {
          document.getElementById("btnSiguiente").style.display = "inline-block";
        });
      });
    }

    window.onload = () => {
      reproducirAudio(document.getElementById("audioIntro"), () => cargarRonda());
    };
  </script>
</body>
</html>
