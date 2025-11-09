<?php
session_start();

// 🟢 Verificar si el alumno está logueado
if (!isset($_SESSION["id_estudiante"])) {
    header("Location: verificar.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Secuencia - Semilla 🌱</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background: linear-gradient(180deg, #dcedc8, #f1f8e9);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      overflow-x: hidden;
    }

    .navbar {
      background: linear-gradient(90deg, #66bb6a, #43a047);
      color: white;
      padding: 9px;
      font-size: 26px;
      font-weight: bold;
      width: 100%;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    h1 {
      margin: 5px;
      color: #2e7d32;
      font-size: 30px;
    }

    p {
      font-size: 15px;
      color: #333;
    }

    /* 🔹 Contenedor principal del juego y el resultado */
    .juego-contenedor {
      display: flex;
      align-items: flex-start;
      justify-content: center;
      gap: 40px;
      width: 100%;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .contenedor {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
      max-width: 600px;
    }

    .tarjeta {
      width: 150px;
      height: 150px;
      background-color: #ffffff;
      border: 3px dashed #81c784;
      border-radius: 15px;
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: grab;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .tarjeta:hover {
      transform: scale(1.05);
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .tarjeta img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 10px;
    }

    .dropzone {
      width: 160px;
      height: 160px;
      border: 3px solid #aed581;
      border-radius: 15px;
      display: inline-flex;
      justify-content: center;
      align-items: center;
      margin: 10px;
      background: #f9fbe7;
      transition: background 0.3s;
    }

    .dropzone:hover {
      background: #dcedc8;
    }

    /* 🔹 Contenedor combinado del texto + emoji */
    .resultado-contenedor {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      min-width: 180px;
      text-align: center;
    }

    #resultado {
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 10px;
      min-height: 30px;
    }

    #carita {
      font-size: 70px;
      display: none;
      transition: opacity 0.5s;
    }

    /* 🔁 Botón para repetir instrucción */
    #btnRepetir {
      background: linear-gradient(90deg, #81c784, #66bb6a);
      color: white;
      border: none;
      border-radius: 10px;
      padding: 12px 20px;
      font-size: 18px;
      cursor: pointer;
      margin-top: 10px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.3);
      transition: transform 0.2s;
    }

    #btnRepetir:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body>

  <div class="navbar">Sunshine Academy 🌞</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>

  <h1>🌱 Juego de Secuencias Lógicas 🌸</h1>
  <p id="instrucciones">Arrastra las imágenes en el orden correcto: <b>Semilla → Planta → Flor</b></p>

  <audio id="audioIntro" src="sonidos/secuencia-semilla.mp3"></audio>
  <audio id="sonidoColocar" src="sonidos/pop.mp3"></audio>
  <audio id="sonidoAcierto" src="sonidos/muy-bien.mp3"></audio>
  <audio id="sonidoError" src="sonidos/pares/oh-no.mp3"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioFelicidades" src="sonidos/pasas-secuencia.mp3"></audio>
   <!-- 🔹 NUEVO AUDIO para el botón de repetir -->
  <audio id="audioRepetir" src="sonidos/repetir-secuencia-semilla.mp3"></audio>

  <button id="btnRepetir">🔁 Repetir instrucción</button>

  <div class="juego-contenedor">
    <div>
      <div id="contenedor-cartas" class="contenedor"></div>
      <h2>📥 Arrastra aquí en el orden correcto</h2>
      <div id="secuencia" class="contenedor">
        <div class="dropzone"></div>
        <div class="dropzone"></div>
        <div class="dropzone"></div>
      </div>
    </div>

    <!-- ✅ NUEVO contenedor a la derecha -->
    <div class="resultado-contenedor">
      <div id="resultado"></div>
      <div id="carita"></div>
    </div>
  </div>

  <script>
    const estudiante_id = <?php echo $_SESSION["id_estudiante"]; ?>;
    const contenedor = document.getElementById("contenedor-cartas");
    const zonas = document.querySelectorAll(".dropzone");
    const resultado = document.getElementById("resultado");
    const carita = document.getElementById("carita");

    const ordenCorrecto = ["semilla", "planta", "flor"];
    const cartas = [
      { id: "semilla", img: "imagenes/semilla.jpg" },
      { id: "planta", img: "imagenes/planta.jpg" },
      { id: "flor", img: "imagenes/flor2.jpg" }
    ];

    let tarjetaArrastrada = null;
    let intentos = 0;
    let tiempoInicio = 0;
    const nivelJuego = "Avanzado1";

    const audios = [
      document.getElementById("audioIntro"),
      document.getElementById("sonidoColocar"),
      document.getElementById("sonidoAcierto"),
      document.getElementById("sonidoError"),
      document.getElementById("audioAplausos"),
      document.getElementById("audioFelicidades")
    ];

    function stopAllAudio() {
      audios.forEach(a => { a.pause(); a.currentTime = 0; });
    }

    document.getElementById("btnRepetir").addEventListener("click", () => {
      stopAllAudio();
      document.getElementById("audioRepetir").play();
    });

    zonas.forEach(z => {
      z.addEventListener("dragover", e => e.preventDefault());
      z.addEventListener("drop", () => {
        if (tarjetaArrastrada && z.children.length === 0) {
          z.appendChild(tarjetaArrastrada);
          stopAllAudio();
          document.getElementById("sonidoColocar").play();

          const lleno = Array.from(zonas).every(z => z.children.length === 1);
          if (lleno) setTimeout(verificarOrden, 400);
        }
      });
    });

    function cargarCartas() {
      contenedor.innerHTML = "";
      const mezcladas = cartas.sort(() => Math.random() - 0.5);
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
      resultado.innerHTML = "";
      carita.style.display = "none";
      intentos = 0;
      tiempoInicio = Date.now();
    }

    function verificarOrden() {
  const ordenUsuario = Array.from(zonas).map(z => z.children[0]?.id || "");
  const correcto = JSON.stringify(ordenUsuario) === JSON.stringify(ordenCorrecto);
  const tiempoActual = Math.floor((Date.now() - tiempoInicio) / 1000);

  if (correcto) {
    // 💾 Guarda intento correcto
    fetch("guardar_respuesta.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body:
        `juego=${encodeURIComponent("Secuencia de la Semilla")}` +
        `&palabra=${encodeURIComponent("Semilla-Planta-Flor")}` +
        `&respuesta=${encodeURIComponent(ordenUsuario.join("-"))}` +
        `&correcta=1` +
        `&tiempo_juego=${tiempoActual}` +
        `&intentos=${intentos}` +
        `&nivel=${encodeURIComponent(nivelJuego)}`
    });

    resultado.style.color = "green";
    resultado.innerHTML = "✅ ¡Excelente trabajo!";
    carita.innerHTML = "😄";
    carita.style.display = "block";
    setTimeout(() => { carita.style.display = "none"; }, 3000);

    stopAllAudio();
    document.getElementById("audioAplausos").play();

    document.getElementById("audioAplausos").onended = () => {
      document.getElementById("audioFelicidades").play();
      setTimeout(() => { window.location.href = "secuencia_gallina.php"; }, 5000);
    };

  } else {
    intentos++;

    // 💾 Guarda intento incorrecto también
    fetch("guardar_respuesta.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body:
        `juego=${encodeURIComponent("Secuencia de la Semilla")}` +
        `&palabra=${encodeURIComponent("Semilla-Planta-Flor")}` +
        `&respuesta=${encodeURIComponent(ordenUsuario.join("-"))}` +
        `&correcta=0` +
        `&tiempo_juego=${tiempoActual}` +
        `&intentos=${intentos}` +
        `&nivel=${encodeURIComponent(nivelJuego)}`
    });

    resultado.style.color = "red";
    resultado.innerHTML = "❌ Intenta de nuevo...";
    carita.innerHTML = "😔";
    carita.style.display = "block";
    setTimeout(() => { carita.style.display = "none"; }, 2500);

    stopAllAudio();
    document.getElementById("sonidoError").play();

    document.getElementById("sonidoError").onended = () => {
      zonas.forEach(z => {
        if (z.children.length > 0) contenedor.appendChild(z.children[0]);
      });
      stopAllAudio();
      document.getElementById("audioIntro").play();
    };
  }
}


    window.onload = () => {
      stopAllAudio();
      document.getElementById("audioIntro").play();
      cargarCartas();
    };
  </script>

</body>
</html>
