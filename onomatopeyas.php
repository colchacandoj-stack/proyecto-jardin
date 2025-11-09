<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Onomatopeyas - Sunshine Academy</title>
  <style>
    /* ---------- Estilos generales (sin cambios de layout) ---------- */
    body {
      font-family: 'Comic Sans MS', cursive, sans-serif;
      background: linear-gradient(135deg, #E1F5FE, #FFF3E0);
      margin: 0;
      padding: 0;
      text-align: center;
    }

    .navbar {
      background: linear-gradient(90deg, #42A5F5, #FFB300);
      color: white;
      padding: 15px;
      font-size: 26px;
      font-weight: bold;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }

    h1 { color: #1976D2; margin-top: 20px; }

    #onomatopeya {
      font-size: 40px;
      font-weight: bold;
      color: #E65100;
      margin: 20px auto;
      padding: 12px 25px;
      border: 3px solid #E65100;
      border-radius: 15px;
      background: #FFF8E1;
      display: inline-block;
    }

    .resultado-contenedor {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 20px;
      margin-top: 20px;
    }

    #resultado {
      font-size: 22px;
      font-weight: bold;
    }

    .emoji { width: 90px; height: 90px; display: none; }

    .opciones {
      margin-top: 30px;
      display: flex;
      justify-content: center;
      gap: 25px;
      flex-wrap: wrap;
    }

    .animal-btn {
      background: white;
      border: 3px solid #0288D1;
      border-radius: 15px;
      padding: 10px;
      width: 170px;
      height: 190px;
      cursor: pointer;
      transition: 0.3s;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .animal-btn:hover { background: #E1F5FE; transform: scale(1.08); }

    .animal-btn img {
      width: 120px;
      height: 110px;
      object-fit: cover;
      border-radius: 12px;
    }

    .animal-btn span {
      display: block;
      margin-top: 10px;
      font-size: 17px;
      font-weight: bold;
      color: #01579B;
    }

    #btnSiguiente {
      display: none;
      margin-top: 25px;
      padding: 12px 25px;
      font-size: 18px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
    }

    #btnSiguiente:hover { background-color: #45A049; }

    /* ---------- NUEVO: Botón repetir (estilo azul, a la derecha) ---------- */
    #btnRepetir {
      position: fixed;
      top: 110px;            /* ajusta si quieres otra posición */
      right: 40px;           /* aparece en el área derecha, como pediste */
      padding: 12px 18px;
      background-color: #1976D2; /* azul acorde al diseño */
      color: white;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
      transition: background 0.2s, transform 0.12s;
      box-shadow: 0 6px 14px rgba(0,0,0,0.15);
      display: none; /* se muestra cuando empieza la primera onomatopeya */
      z-index: 2000;
    }

    #btnRepetir:hover { background-color: #0D47A1; transform: translateY(-2px); }

    /* pantalla responsiva pequeña: mover botón al top center */
    @media (max-width: 700px) {
      #btnRepetir {
        position: fixed;
        top: 20px;
        right: 50%;
        transform: translateX(50%);
      }
    }

  </style>
</head>
<body>

  <div class="navbar">🌈 SUNSHINE ACADEMY 🌈</div>

  <h1>🔊 Onomatopeyas 🔊</h1>
  <p>👋 Bienvenido(a), <strong><?php echo htmlspecialchars($_SESSION["nombre"] ?? ""); ?> <?php echo htmlspecialchars($_SESSION["apellido"] ?? ""); ?></strong></p>
  <p>Escucha la onomatopeya y elige el animal correcto</p>

  <!-- ---------- BOTÓN "Repetir sonido" (NUEVO) ---------- -->
  <!-- Al pulsarlo repite la pregunta actual (archivo que-ANIMAL.mp4) -->
  <button id="btnRepetir" title="Repetir la pregunta">🔁 Repetir sonido</button>

  <div id="onomatopeya">...</div>

  <div class="resultado-contenedor">
    <div id="resultado"></div>
    <img id="emoji" class="emoji" alt="emoji">
  </div>

  <div class="opciones" id="opcionesAnimales"></div>

  <button id="btnSiguiente" onclick="location.href='juego_colores.php'">👉 Siguiente juego</button>

  <!-- 🎧 Audios: descriptivo (se reproduce al cargar), audioPregunta se maneja por JS -->
  <audio id="audioDescriptivo" src="sonidos/muybien-animales/ono.mp3"></audio>
  <audio id="audioPregunta"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioAplausosCortos" src="sonidos/aplausos.mp4"></audio>
  <audio id="audioFin" src="sonidos/felicidades-pasa-juego.mp3"></audio>

  <script>
    /* ===========================
       Datos del juego (tu original)
       Cambia las rutas si tus archivos están en otra carpeta.
       =========================== */
    const animales = ["perro", "gato", "vaca", "gallo", "oveja", "caballo"];

    const onomatopeyas = {
      perro: "Guau",
      gato: "Miau",
      vaca: "Muu",
      gallo: "Kikirikí",
      oveja: "Bee",
      caballo: "Hiii"
    };

    const imagenes = {
      perro: "imagenes/perro.jpg",
      gato: "imagenes/gato.jpg",
      vaca: "imagenes/vaca.png",
      gallo: "imagenes/gallo.jpg",
      oveja: "imagenes/oveja.jpg",
      caballo: "imagenes/caballo.png"
    };

    const preguntas = {
      perro: "sonidos/muybien-animales/que-perro.mp4",
      gato: "sonidos/muybien-animales/que-gato.mp4",
      vaca: "sonidos/muybien-animales/que-vaca.mp4",
      gallo: "sonidos/muybien-animales/que-gallo.mp4",
      oveja: "sonidos/muybien-animales/que-oveja.mp4",
      caballo: "sonidos/muybien-animales/que-caballo.mp4"
    };

    const felicitaciones = {
      perro: "sonidos/muybien-animales/bien-perro.mp3",
      gato: "sonidos/muybien-animales/bien-gato.mp3",
      vaca: "sonidos/muybien-animales/bien-vaca.mp3",
      gallo: "sonidos/muybien-animales/bien-gallo.mp3",
      oveja: "sonidos/muybien-animales/bien-oveja.mp3",
      caballo: "sonidos/muybien-animales/bien-caballo.mp3"
    };

    const errores = {
      perro: "sonidos/muybien-animales/intenta-perro.mp3",
      gato: "sonidos/muybien-animales/intenta-gato.mp3",
      vaca: "sonidos/muybien-animales/intenta-vaca.mp3",
      gallo: "sonidos/muybien-animales/intenta-gallo.mp3",
      oveja: "sonidos/muybien-animales/intenta-oveja.mp3",
      caballo: "sonidos/muybien-animales/intenta-caballo.mp3"
    };

    /* ===========================
       Estado y variables globales
       =========================== */
    let indice = 0;
    let animalCorrecto = "";
    let audioActual = null;         // audio actualmente en reproducción (Audio object)
    let nivelJuego = "Avanzado1";
    let intentos = 0;
    let tiempoInicio = 0;

    const btnRepetir = document.getElementById('btnRepetir');

    /* ---------------------------
       Funciones para manejo de audio
       - detenerTodosLosAudios(): para evitar superposición
       - reproducirAudio(src, callback): reproduce y asigna audioActual
       --------------------------- */

    function detenerTodosLosAudios() {
      // Si hay audioActual deténlo
      if (audioActual) {
        try { audioActual.pause(); audioActual.currentTime = 0; } catch(e) {}
        audioActual = null;
      }
      // Además asegúrate de pausar cualquier elemento <audio> del DOM
      document.querySelectorAll("audio").forEach(a => {
        try { a.pause(); a.currentTime = 0; } catch(e) {}
      });
    }

    function reproducirAudio(src, callback = null) {
      // corta cualquier otro audio antes de reproducir
      detenerTodosLosAudios();

      // crea un nuevo objeto Audio y lo asocia a audioActual
      audioActual = new Audio(src);
      audioActual.play().catch(err => {
        // Si hay error por autoplay, lo capturamos (normalmente requiere interacción)
        console.warn('No se pudo reproducir audio automáticamente:', err);
      });

      // llama al callback cuando termine el audio
      audioActual.onended = () => {
        audioActual = null;
        if (typeof callback === 'function') callback();
      };
    }

    /* ---------------------------
       Utility: mezcla array (Fisher-Yates)
       --------------------------- */
    function mezclarArray(array) {
      for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
      }
      return array;
    }

    /* ---------------------------
       Genera las 3 opciones visuales (1 correcta + 2 distractores)
       --------------------------- */
    function generarOpciones(animalCorrectoParam) {
      const contenedor = document.getElementById("opcionesAnimales");
      contenedor.innerHTML = "";

      let animalesDisponibles = animales.filter(a => a !== animalCorrectoParam);
      animalesDisponibles = mezclarArray(animalesDisponibles);
      let opciones = [animalCorrectoParam, animalesDisponibles[0], animalesDisponibles[1]];
      opciones = mezclarArray(opciones);

      opciones.forEach(animal => {
        const div = document.createElement("div");
        div.className = "animal-btn";
        div.onclick = () => verificarRespuesta(animal);
        div.innerHTML = `
          <img src="${imagenes[animal]}" alt="${animal}">
          <span>${animal.charAt(0).toUpperCase() + animal.slice(1)}</span>
        `;
        contenedor.appendChild(div);
      });
    }

    /* ---------------------------
       Nueva onomatopeya (inicia cada ronda)
       - muestra botón repetir
       - reproduce audio pregunta (que-ANIMAL.mp4)
       --------------------------- */
    function nuevaOnomatopeya() {
      // Mostrar el botón repetir para accesibilidad
      btnRepetir.style.display = "inline-block";

      if (indice >= animales.length) {
        finalizarJuego();
        return;
      }
      animalCorrecto = animales[indice];
      document.getElementById("onomatopeya").innerText = onomatopeyas[animalCorrecto];
      document.getElementById("resultado").innerText = "";
      document.getElementById("emoji").style.display = "none";

      generarOpciones(animalCorrecto);

      // reproducir pregunta (que-ANIMAL.mp4)
      reproducirAudio(preguntas[animalCorrecto]);

      intentos = 0;
      tiempoInicio = Date.now();
    }

    /* ===========================
       Manejo del botón "Repetir sonido"
       - Reproducirá la pregunta actual (preguntas[animalCorrecto])
       - corta cualquier audio anterior con reproducirAudio()
       =========================== */
    btnRepetir.addEventListener('click', () => {
      if (!animalCorrecto) return;
      reproducirAudio(preguntas[animalCorrecto]);
    });

    /* ---------------------------
       Verificar respuesta:
       - guarda en BD (siempre)
       - muestra retroalimentación visual y sonora
       --------------------------- */
    function verificarRespuesta(respuesta) {
      // corta cualquier audio en reproducción
      detenerTodosLosAudios();

      const resultado = document.getElementById("resultado");
      const emoji = document.getElementById("emoji");

      const tiempoFinal = Date.now();
      const tiempoTotal = Math.floor((tiempoFinal - tiempoInicio) / 1000); // segundos
      const esCorrecta = (respuesta === animalCorrecto) ? 1 : 0;

      // Guardar siempre (correcto o incorrecto). Ajusta ruta si tu guardar_respuesta.php está en otra carpeta.
      fetch('guardar_respuesta.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:
          `juego=${encodeURIComponent('Juego de Onomatopeyas')}` +
          `&palabra=${encodeURIComponent(animalCorrecto)}` +
          `&respuesta=${encodeURIComponent(respuesta)}` +     // <-- lo que el niño realmente seleccionó
          `&correcta=${esCorrecta}` +
          `&tiempo_juego=${tiempoTotal}` +
          `&intentos=${intentos}` +
          `&nivel=${encodeURIComponent(nivelJuego)}`
      })
      .then(res => res.json())
      .then(data => console.log("✅ Guardado en BD:", data))
      .catch(err => console.error("❌ Error al guardar:", err));

      // --------- lógica visual y sonora según acierto/error ----------
      if (esCorrecta === 1) {
        resultado.innerText = "✅ ¡Muy bien! Es un " + animalCorrecto + ".";
        resultado.style.color = "green";
        emoji.src = "imagenes/carita-feliz.gif";
        emoji.style.display = "block";

         // 🟢 Reproduce felicitación → aplausos cortos → siguiente onomatopeya
         const aplausosCortos = document.getElementById("audioAplausosCortos");

        // reproducir felicitación, avanzar ronda cuando termine
        reproducirAudio(felicitaciones[animalCorrecto], () => {
            reproducirAudio(aplausosCortos.src, () => {
              indice++;
            setTimeout(nuevaOnomatopeya, 800);
             });
        });

      } else {
        // error: aumenta intentos y reproduce audio de error específico
        intentos++;
        resultado.innerText = "❌ Intenta otra vez.";
        resultado.style.color = "red";
        emoji.src = "imagenes/oh-no.png";
        emoji.style.display = "block";

        // reproducir audio de error para la opción elegida si existe; luego repetir la pregunta
        const audioErrorSrc = errores[respuesta] || errores['perro']; // fallback por si falta
        reproducirAudio(audioErrorSrc, () => {
          // cuando termine el audio de error, volver a reproducir la pregunta
          reproducirAudio(preguntas[animalCorrecto]);
        });
      }
    }

    /* ---------------------------
       Final del juego
       --------------------------- */
    function finalizarJuego() {
      detenerTodosLosAudios();
      document.getElementById("resultado").innerText = "🏆 ¡Has completado todos los sonidos!";
      document.getElementById("resultado").style.color = "#2E7D32";
      document.getElementById("emoji").src = "imagenes/felicidades.gif";
      document.getElementById("emoji").style.display = "block";
      document.getElementById("opcionesAnimales").style.display = "none";
      btnRepetir.style.display = "none";

      const aplausos = document.getElementById("audioAplausos");
      const fin = document.getElementById("audioFin");

      // Reproducir aplausos y luego audio final
      aplausos.play();
      aplausos.onended = () => {
        fin.play();
        fin.onended = () => {
          document.getElementById("btnSiguiente").style.display = "inline-block";
        };
      };
    }

    /* ---------------------------
       Inicio: reproducir audio descriptivo y arrancar primera ronda
       - audioDescriptivo: 'sonidos/muybien-animales/ono.mp3'
       --------------------------- */
    window.onload = () => {
      const audioDesc = document.getElementById("audioDescriptivo");
      // Intentar reproducir; si no se permite autoplay, el niño debe hacer interacción (click)
      audioDesc.play().catch(() => {
        // si falla autoplay: muestra el botón repetir para que puedan iniciar manualmente
        btnRepetir.style.display = "inline-block";
      });
      audioDesc.onended = () => nuevaOnomatopeya();
    };
  </script>
</body>
</html>
