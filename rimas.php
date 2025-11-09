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
  <title>🎶 Juego de Rimas - Sunshine Academy</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background: linear-gradient(to bottom right, #fff8e1, #ffe0b2);
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    .navbar {
      background: linear-gradient(90deg, #2196f3, #4caf50, #ff9800);
      color: white;
      padding: 13px;
      font-size: 24px;
      font-weight: bold;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    p {
      text-align: center;
      margin: 8px 0;
    }
    h3{
      text-align: center;
      margin: 1px 0;
      color: blue;
    }

    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 10px 30px;
      gap: 30px;
    }

    /* 🎨 Panel Izquierdo */
    .panel-izquierda {
      background: rgba(255,255,255,0.85);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 850px;
      height: 500px;
    }

    h1 {
      color: #e65100;
      font-size: 30px;
      margin-bottom: 12px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    .contenedor-juego {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      gap: 40px;
    }

    /* Imagen base */
    #palabra {
      background: #fff3e0;
      border: 3px solid #e65100;
      border-radius: 15px;
      padding: 20px;
      width: 320px;
      height: 300px;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    #palabra img {
      width: 180px;
      height: 150px;
      object-fit: contain;
      margin-bottom: 10px;
    }

    #palabra span {
      display: block;
      font-size: 24px;
      font-weight: bold;
      color: #e65100;
    }

    /* Opciones a la derecha */
    .opciones {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 25px;
      justify-items: center;
      flex: 1;
    }

    .opcion-btn {
      background: #fff8e1;
      border: 3px solid #ff9800;
      border-radius: 15px;
      width: 170px;
      height: 170px;
      cursor: pointer;
      transition: 0.3s;
      text-align: center;
      font-size: 18px;
      font-weight: bold;
      color: #e65100;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .opcion-btn img {
      width: 100px;
      height: 90px;
      object-fit: contain;
      margin-bottom: 5px;
    }

    .opcion-btn:hover {
      background: #ffe0b2;
      transform: scale(1.05);
    }

    .opcion-destello {
      box-shadow: 0 0 18px 6px rgba(255,152,0,0.35);
      transform: scale(1.03);
    }

    .texto-instruccion {
      margin-bottom: 20px;
      display: flex;
      justify-content: center;
    }

    #btnPista {
      background: #ffb74d;
      border: none;
      color: white;
      padding: 10px 20px;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.3);
      transition: 0.3s;
    }

    #btnPista:hover {
      background: #f57c00;
      transform: scale(1.05);
    }

    /* Panel derecho (resultados) */
    .panel-derecha {
      width: 280px;
      height: 500px;
      background: rgba(255,255,255,0.6);
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    #resultado {
      font-size: 20px;
      font-weight: bold;
      min-height: 40px;
    }

    #emoji {
      width: 90px;
      display: none;
      margin-top: 10px;
    }

    #btnSiguienteJuego {
      display: none;
      margin-top: 20px;
      padding: 10px 20px;
      font-size: 18px;
      background: #2196f3;
      color: white;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-weight: bold;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
      transition: 0.3s;
    }

    #btnSiguienteJuego:hover {
      background: #1976d2;
      transform: scale(1.05);
    }

    footer {
      text-align: center;
      font-size: 14px;
      color: #555;
      margin-bottom: 8px;
    }
  </style>
</head>
<body>

  <div class="navbar">🌞 Sunshine Academy 🌞</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>
  <h3> Escucha y elige la palabra que rima con la palabra principal</h3>
  <main>
    <!-- 🟠 Panel izquierdo reorganizado -->
    <section class="panel-izquierda">
      <h1>🎶 Juego de Rimas 🎶</h1>
      <div class="texto-instruccion">
        <button id="btnPista">🔊 Escuchar Pregunta</button>
      </div>

      <div class="contenedor-juego">
        <div id="palabra"></div>
        <div class="opciones" id="opciones"></div>
      </div>
    </section>

    <!-- 🟢 Panel derecho -->
    <aside class="panel-derecha">
      <div id="resultado"></div>
      <img id="emoji" src="" alt="emoji refuerzo">
      <button id="btnSiguienteJuego" onclick="window.location.href='trabalenguas.php'">➡️ Pasar al siguiente juego</button>
    </aside>
  </main>

  <footer>© Sunshine Academy | Juego de Rimas</footer>

  <!-- 🎵 Audios -->
  <audio id="audioIntro" src="sonidos/rimas/bienvenido.mp3"></audio>
  <audio id="audioDescripcion"></audio>
  <audio id="audioPregunta"></audio>
  <audio id="audioCorrecto" src="sonidos/muy-bien.mp3"></audio>
  <audio id="audioError" src="sonidos/repite/intenta-otra.mp3"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioAplausosCorto" src="sonidos/aplausos.mp4"></audio>
  <audio id="audioFinal" src="sonidos/felicidades-pasa-juego.mp3"></audio>
  <audio id="audioRefuerzo"></audio>

 <script>
  const estudiante_id = <?php echo $_SESSION["id_estudiante"]; ?>;
  const nombreJuego = "Juego de Rimas";
  const nivelJuego = "Avanzado2";

  const rondas = [
    { base: "flor", img: "imagenes/flor1.jpg", descripcion: "sonidos/rimas/desc-flor.mp3", pregunta: "sonidos/rimas/pregunta-flor.mp3", pista: "sonidos/rimas/pista-flor.mp3", refuerzo: "sonidos/rimas/refuerzo-flor.mp3", opciones: [
        { palabra: "amor", img: "imagenes/amor.jpg", audio: "sonidos/palabras/amor.mp4" },
        { palabra: "sol", img: "imagenes/sol1.jpg", audio: "sonidos/palabras/sol.mp4" },
        { palabra: "cielo", img: "imagenes/cielo.jpg", audio: "sonidos/palabras/cielo.mp4" },
        { palabra: "mar", img: "imagenes/mar.jpg", audio: "sonidos/palabras/mar.mp4" }
      ], correcta: "amor" },
    { base: "gato", img: "imagenes/gato1.jpg", descripcion: "sonidos/rimas/desc-gato.mp3", pregunta: "sonidos/rimas/pregunta-gato.mp3", pista: "sonidos/rimas/pista-gato.mp3", refuerzo: "sonidos/rimas/refuerzo-gato.mp3", opciones: [
        { palabra: "pato", img: "imagenes/pato.jpg", audio: "sonidos/palabras/pato.mp4" },
        { palabra: "perro", img: "imagenes/perro1.jpg", audio: "sonidos/palabras/perro.mp4" },
        { palabra: "cama", img: "imagenes/cama.jpg", audio: "sonidos/palabras/cama.mp4" },
        { palabra: "luz", img: "imagenes/luz.jpg", audio: "sonidos/palabras/luz.mp4" }
      ], correcta: "pato" },
    { base: "sol", img: "imagenes/sol1.jpg", descripcion: "sonidos/rimas/desc-sol.mp3", pregunta: "sonidos/rimas/pregunta-sol.mp3", pista: "sonidos/rimas/pista-sol.mp3", refuerzo: "sonidos/rimas/refuerzo-sol.mp3", opciones: [
        { palabra: "col", img: "imagenes/col.png", audio: "sonidos/palabras/col.mp4" },
        { palabra: "mar", img: "imagenes/mar.jpg", audio: "sonidos/palabras/mar.mp4" },
        { palabra: "casa", img: "imagenes/casa.jpg", audio: "sonidos/palabras/casa.mp4" },
        { palabra: "tren", img: "imagenes/tren.jpg", audio: "sonidos/palabras/tren.mp4" }
      ], correcta: "col" }
  ];

  let rondaActual = 0;
  let intentos = 0;
  let errores = 0;
  const tiempoInicioGlobal = Date.now();
  let audioEnCurso = null;      // controla el audio que está sonando
  let presentando = false;
  let opcionesActuales = [];
  let tiempoInicioRonda = 0;

  // ---------- NUEVAS / MEJORADAS funciones de audio (control de solapamiento) ----------
  function reproducirAudioElemento(el, callback) {
    if (!el) { if (callback) callback(); return; }
    // si hay un audio en curso, lo detenemos (evita solapamiento)
    if (audioEnCurso && audioEnCurso !== el) {
      try { audioEnCurso.pause(); audioEnCurso.currentTime = 0; } catch(e) {}
    }
    audioEnCurso = el;
    el.currentTime = 0;
    el.play();
    el.onended = () => {
      audioEnCurso = null;
      if (callback) callback();
    };
  }

  // Reproduce un archivo externo (url) respetando audioEnCurso.
  // Usado para los audios de presentación de cada opción (antes se hacía new Audio(...) sin control).
  function reproducirAudioArchivo(url, callback) {
    if (!url) { if (callback) callback(); return; }
    // crear elemento audio temporal y asignarlo a audioEnCurso para control
    const a = new Audio(url);
    if (audioEnCurso && audioEnCurso !== a) {
      try { audioEnCurso.pause(); audioEnCurso.currentTime = 0; } catch(e) {}
    }
    audioEnCurso = a;
    a.currentTime = 0;
    a.play();
    a.onended = () => {
      // limpiar referencia solo si sigue siendo el mismo
      if (audioEnCurso === a) audioEnCurso = null;
      if (callback) callback();
    };
  }
  // --------------------------------------------------------------------------------------

  function guardarResultado(palabra, respuesta, correcta) {
    const tiempo = Math.floor((Date.now() - tiempoInicioRonda) / 1000);
    fetch("guardar_respuesta.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `juego=${encodeURIComponent(nombreJuego)}&palabra=${encodeURIComponent(palabra)}&respuesta=${encodeURIComponent(respuesta)}&correcta=${correcta}&tiempo_juego=${tiempo}&intentos=${intentos}&errores=${errores}&nivel=${encodeURIComponent(nivelJuego)}`
    });
  }

  function iniciarJuego() {
    reproducirAudioElemento(document.getElementById("audioIntro"), nuevaRonda);
  }

  // Reproduce descripción y luego la presentación (destellos + audio de cada opción) y finalmente la pregunta.
  function reproducirInstruccionYPresentacion(callbackAfterPresentation) {
    const juego = rondas[rondaActual];
    const audioDesc = document.getElementById("audioDescripcion");
    const audioPreg = document.getElementById("audioPregunta");

    audioDesc.src = juego.descripcion;
    audioPreg.src = juego.pregunta;

    reproducirAudioElemento(audioDesc, () => {
      // después de la descripción presentamos en secuencia opciones + sus audios
      presentarOpcionesConDestello(() => {
        // cuando termina la presentación, reproducimos la pregunta (siempre)
        reproducirAudioElemento(audioPreg, () => {
          if (callbackAfterPresentation) callbackAfterPresentation();
        });
      });
    });
  }

  // ---------- CORRECCIÓN PRINCIPAL ----------
  // Antes se usaba new Audio(...) sin control --> provocaba solapamiento. Aquí usamos reproducirAudioArchivo()
  function presentarOpcionesConDestello(done) {
    const opcionesDiv = document.getElementById("opciones");
    // reconstruimos lista de elementos actuales si está vacía
    if (opcionesActuales.length === 0) {
      opcionesActuales = Array.from(opcionesDiv.querySelectorAll(".opcion-btn")).map(b => ({
        palabra: b.dataset.palabra,
        img: b.dataset.img,
        element: b
      }));
    }

    presentando = true;
    opcionesActuales.forEach(o => o.element.classList.remove("opcion-destello"));

    let i = 0;
    function next() {
      if (i > 0) {
        opcionesActuales[i - 1].element.classList.remove("opcion-destello");
      }
      if (i >= opcionesActuales.length) {
        presentando = false;
        if (done) done();
        return;
      }

      const actual = opcionesActuales[i];
      const opcionData = rondas[rondaActual].opciones.find(op => op.palabra === actual.palabra);

      // aplicar efecto visual
      actual.element.classList.add("opcion-destello");

      // REEMPLAZO: en lugar de new Audio(...) reproducimos con reproducirAudioArchivo()
      reproducirAudioArchivo(opcionData.audio, () => {
        // quitar destello después del audio
        actual.element.classList.remove("opcion-destello");
        i++;
        // pequeña pausa visual entre items
        setTimeout(next, 250);
      });
    }
    next();
  }
  // --------------------------------------------------------------------------------------

  function nuevaRonda() {
    const resultado = document.getElementById("resultado");
    const emoji = document.getElementById("emoji");
    resultado.innerText = "";
    emoji.style.display = "none";
    document.getElementById("btnSiguienteJuego").style.display = "none";

    if (rondaActual >= rondas.length) return finalizarJuego();

    intentos = 0;
    errores = 0;
    tiempoInicioRonda = Date.now();

    const juego = rondas[rondaActual];
    document.getElementById("palabra").innerHTML = `<img src="${juego.img}"><span>${juego.base}</span>`;

    const opcionesDiv = document.getElementById("opciones");
    opcionesDiv.innerHTML = "";
    opcionesActuales = [];
    const optCopy = [...juego.opciones].sort(() => Math.random() - 0.5);
    optCopy.forEach(opcion => {
      const btn = document.createElement("button");
      btn.className = "opcion-btn";
      btn.dataset.palabra = opcion.palabra;
      btn.dataset.img = opcion.img;
      btn.innerHTML = `<img src="${opcion.img}"><span>${opcion.palabra}</span>`;
      btn.onclick = () => { if (!presentando) verificarRespuesta(opcion.palabra, juego.correcta); };
      opcionesDiv.appendChild(btn);
      opcionesActuales.push({ palabra: opcion.palabra, img: opcion.img, element: btn });
    });

    // botón pista repetirá la pregunta (misma ruta que ya tienes)
    document.getElementById("btnPista").onclick = () => {
      const audioPreg = document.getElementById("audioPregunta");
      audioPreg.src = juego.pregunta;
      reproducirAudioElemento(audioPreg);
    };

    // Reproducir descripción → presentar opciones (con audios sincronizados) → pregunta
    reproducirInstruccionYPresentacion(() => {});
  }

  function verificarRespuesta(opcion, correcta) {
    if (presentando) return;
    intentos++;

    const resultado = document.getElementById("resultado");
    const emoji = document.getElementById("emoji");
    const refuerzo = document.getElementById("audioRefuerzo");
    const juego = rondas[rondaActual];

    // Si hay audio en curso lo detenemos para darle prioridad a la retroalimentación
    if (audioEnCurso) {
      try { audioEnCurso.pause(); audioEnCurso.currentTime = 0; } catch(e) {}
      audioEnCurso = null;
    }

    if (opcion === correcta) {
      resultado.innerText = "✅ ¡Muy bien! Encontraste la rima correcta.";
      resultado.style.color = "green";
      emoji.src = "imagenes/carita-feliz.gif";
      emoji.style.display = "block";
      refuerzo.src = juego.refuerzo;
      guardarResultado(juego.base, opcion, 1);

      reproducirAudioElemento(document.getElementById("audioAplausosCorto"), () => {
        reproducirAudioElemento(document.getElementById("audioCorrecto"), () => {
          reproducirAudioElemento(refuerzo, () => {
            rondaActual++;
            setTimeout(nuevaRonda, 1000);
          });
        });
      });
    } else {
      errores++;
      resultado.innerText = "❌ Inténtalo otra vez.";
      resultado.style.color = "red";
      emoji.src = "imagenes/oh-no.png";
      emoji.style.display = "block";
      guardarResultado(juego.base, opcion, 0);

      const audioErr = document.getElementById("audioError");
      reproducirAudioElemento(audioErr, () => {
        setTimeout(() => {
          // re-presentamos las opciones (efecto + audios) y luego la pregunta
          presentarOpcionesConDestello(() => {
            const audioPreg = document.getElementById("audioPregunta");
            const juegoLocal = rondas[rondaActual];
            audioPreg.src = juegoLocal.pregunta;
            reproducirAudioElemento(audioPreg);
          });
        }, 350);
      });
    }
  }

  function finalizarJuego() {
    const resultado = document.getElementById("resultado");
    const emoji = document.getElementById("emoji");
    resultado.innerHTML = "🎉 ¡Excelente trabajo! Has completado todas las rimas.";
    resultado.style.color = "#2E7D32";
    emoji.src = "imagenes/felicidades.gif";
    emoji.style.display = "block";
    reproducirAudioElemento(document.getElementById("audioAplausos"), () => {
      reproducirAudioElemento(document.getElementById("audioFinal"), () => {
        document.getElementById("btnSiguienteJuego").style.display = "inline-block";
      });
    });
  }

  window.onload = iniciarJuego;
</script>

</body>
</html>
