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
  <title>🎵 Juego de Memoria - Sunshine Academy</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background-color: #fff8e1;
      text-align: center;
      margin: 0;
      padding: 0;
      overflow-x: hidden;
    }

    .navbar {
      background: linear-gradient(90deg, #FFD54F, #81C784, #64B5F6);
      color: white;
      padding: 7px;
      font-size: 26px;
      font-weight: bold;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    h1 {
      margin: 12px;
      color: #e65100;
      font-size: 20px;
    }

    .tablero {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-top: 30px;
      gap: 25px;
    }

    .fila {
      display: grid;
      grid-template-columns: repeat(4, 150px);
      gap: 15px;
    }

    .carta {
      width: 150px;
      height: 150px;
      background-color: #ffd54f;
      border-radius: 15px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 40px;
      font-weight: bold;
      cursor: pointer;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
      transition: transform 0.3s;
    }

    .carta:hover { transform: scale(1.05); }

    .carta img {
      width: 100px;
      height: 100px;
      display: none;
    }

    .carta.volteada img { display: block; }
    .carta.volteada span { display: none; }

    #retroalimentacion {
      margin-top: 25px;
      font-size: 24px;
      font-weight: bold;
      min-height: 40px;
    }

    #retroImagen {
      width: 120px;
      height: 120px;
      display: none;
      margin: 10px auto;
    }

    .retro-bien { color: #2e7d32; }
    .retro-mal { color: #c62828; }
    .retro-final { color: #ff6f00; }

    #btnRepetir {
      position: absolute;
      top: 120px;
      right: 40px;
      background-color: #ffb300;
      border: none;
      padding: 10px 20px;
      border-radius: 10px;
      font-size: 18px;
      cursor: pointer;
      font-weight: bold;
      color: white;
      box-shadow: 0 3px 6px rgba(0,0,0,0.2);
      transition: background-color 0.3s;
    }

    #btnRepetir:hover { background-color: #ffa000; }

    .btn-siguiente {
      position: fixed;
      bottom: 30px;
      right: 40px;
      background-color: #4caf50;
      border: none;
      padding: 12px 25px;
      border-radius: 10px;
      font-size: 18px;
      color: white;
      font-weight: bold;
      box-shadow: 0 3px 8px rgba(0,0,0,0.3);
      cursor: pointer;
    }

    .btn-siguiente:hover { background-color: #43a047; }
  </style>
</head>
<body>

  <div class="navbar">🌞 SUNSHINE ACADEMY</div>
  <p>👋 Bienvenido(a), <strong><?php echo $_SESSION["nombre"] . " " . $_SESSION["apellido"]; ?></strong></p>
  <h1>🎶 Juego de Memoria: Imágenes y Sonidos 🐴🦁🦆🐑</h1>
  <p>Observa, recuerda y empareja cada animal con su sonido correcto</p>

  <!-- Audios generales -->
  <audio id="audioBienvenida" src="sonidos/memoria1/bienvenida.mp3"></audio>
  <audio id="audioInstruccionGeneral" src="sonidos/memoria1/instruccion.mp3"></audio>
  <audio id="audioPop" src="sonidos/pop.mp3"></audio>
  <audio id="audioIntenta" src="sonidos/intenta-otra.mp3"></audio>
  <audio id="audioAplausos" src="sonidos/aplausos.mp4"></audio>
  <audio id="audioAplausosFinales" src="sonidos/aplausos1.mp4"></audio>
  <audio id="audioFelicitaciones" src="sonidos/memoria1/felicidades.mp3"></audio>

  <div class="tablero">
    <div class="fila" id="filaSonidos"></div>
    <div class="fila" id="filaImagenes"></div>
  </div>

  <div id="retroalimentacion"></div>
  <img id="retroImagen" src="" alt="retro">
  <button id="btnRepetir">🔁 Repetir instrucción</button>

  <!--jk-->

  <script>
  // 👉 Lista principal de animales con imagen y sonido (NO tocar rutas)
  const animales = [
    { nombre: "oveja",  img: "imagenes/oveja.jpg",  sonido: "sonidos/sheep-352668.mp3" },
    { nombre: "pato",   img: "imagenes/pato.jpg",   sonido: "sonidos/pato.mp3" },
    { nombre: "caballo",img: "imagenes/caballo.png",sonido: "sonidos/caballo-ajedrez-95114.mp3" },
    { nombre: "leon",   img: "imagenes/leon.jpg",   sonido: "sonidos/roar.mp3" }
  ];

  // 👉 Referencias DOM
  const filaSonidos = document.getElementById("filaSonidos");
  const filaImagenes = document.getElementById("filaImagenes");
  const retroText = document.getElementById("retroalimentacion");
  const retroImg = document.getElementById("retroImagen");
  const btnRepetir = document.getElementById("btnRepetir");

  // 👉 Audios
  const audioBienv = document.getElementById("audioBienvenida");
  const audioInstrGen = document.getElementById("audioInstruccionGeneral");
  const audioPop = document.getElementById("audioPop");
  const audioIntenta = document.getElementById("audioIntenta");
  const audioAplausos = document.getElementById("audioAplausos");
  const audioAplausosFinales = document.getElementById("audioAplausosFinales");
  const audioFelicitaciones = document.getElementById("audioFelicitaciones");

  // 👉 Estado del juego
  let audioEnCurso = null;
  let seleccion = [];
  let bloqueo = false;
  let parejas = 0;
  let nivelActual = 0;
  let intentos = 0;                  // cuenta intentos (por pareja) - ya tenías esto
  let intentoInicio = null;          // 💡 NUEVO: tiempo de inicio del intento actual (en ms)

  // 👉 Función playAudio: reproduce un audio y ejecuta callback al terminar
  function playAudio(item, cb) {
    if (audioEnCurso) {
      audioEnCurso.pause();
      audioEnCurso.currentTime = 0;
    }
    let el = typeof item === "string" ? new Audio(item) : item;
    audioEnCurso = el;
    el.play().catch(()=>{});
    el.onended = () => {
      audioEnCurso = null;
      if (cb) cb();
    };
  }

  // 💡 FUNCIÓN MEJORADA: mezcla garantizando que no coincidan por columna
  function mezclarSinCoincidencia(base) {
    let copia = [...base];
    do { copia.sort(() => Math.random() - 0.5); }
    while (copia.some((a, i) => a.nombre === base[i].nombre));
    return copia;
  }

  // 💡 NUEVO ORDEN: barajo sonidos e imágenes asegurando no coincidencia vertical
  const sonidos = [...animales].sort(() => Math.random() - 0.5);
  const imagenes = mezclarSinCoincidencia(sonidos);

  // 👉 crearCarta: genera dinámicamente las cartas de sonido o imagen
  function crearCarta(contenedor, animal, tipo) {
    const div = document.createElement("div");
    div.classList.add("carta");
    div.dataset.tipo = tipo;           // "sonido" o "imagen"
    div.dataset.nombre = animal.nombre;

    if (tipo === "imagen") {
      const img = document.createElement("img");
      img.src = animal.img;           // NO tocar
      div.appendChild(img);
      const span = document.createElement("span");
      span.textContent = "🎴";
      div.appendChild(span);
    } else {
      const span = document.createElement("span");
      span.textContent = "🔊";
      div.appendChild(span);
    }

    div.addEventListener("click", () => manejarClick(div, animal));
    contenedor.appendChild(div);
  }

  sonidos.forEach(a => crearCarta(filaSonidos, a, "sonido"));
  imagenes.forEach(a => crearCarta(filaImagenes, a, "imagen"));

  // 👉 reproducirInstruccionNivel: da la instrucción del animal del nivel actual
  function reproducirInstruccionNivel() {
    const animal = animales[nivelActual];
    if (!animal) return;
    const ruta = `audios/instruccion-${animal.nombre}.mp3`; // NO tocar ruta
    playAudio(ruta);
  }

  // 👉 Botón para repetir la instrucción del nivel actual
  btnRepetir.addEventListener("click", () => reproducirInstruccionNivel());

  // 👉 Secuencia inicial
  window.addEventListener("load", () => {
    playAudio(audioBienv, () => {
      playAudio(audioInstrGen, () => {
        setTimeout(() => reproducirInstruccionNivel(), 400);
      });
    });
  });

  // 👉 manejarClick: controla la selección de cartas
  function manejarClick(div, animal) {
    if (bloqueo || div.classList.contains("volteada")) return;
    div.classList.add("volteada");
    retroText.textContent = "";
    retroImg.style.display = "none";

    // 💡 Si es la PRIMERA carta del intento, registrar inicio del intento
    if (seleccion.length === 0) {
      intentoInicio = Date.now(); // tiempo de inicio del intento actual (ms)
    }

    playAudio(audioPop, () => {
      if (div.dataset.tipo === "sonido") playAudio(animal.sonido);
    });

    seleccion.push({ div, animal });

    if (seleccion.length === 2) {
      bloqueo = true;
      intentos++; // incrementa intentos por cada par seleccionado (ya lo tenías así)
      setTimeout(() => comprobarPareja(), 900);
    }
  }

  // 🟢 FUNCION NUEVA/MEJORADA: guardarResultado
  // Envía datos al archivo PHP "guardar_respuesta.php" usando fetch POST
  // 📌 Recibe: palabraNivel (animal objetivo), respuestaStr (formato: sonido_oveja, imagen_leon),
  // correcta (boolean), tiempoSegundos (entero), intentos (entero), nivel (string)
  function guardarResultado(palabraNivel, respuestaStr, correcta, tiempoSegundos, intentosEnviar) {
    // 💡 Datos exactos que esperamos en la tabla resultado_juego:
    // juego = "Memoria de sonidos"
    // palabra = palabraNivel
    // respuesta = respuestaStr  (ej: "sonido_oveja, imagen_leon")
    // correcta = 1 o 0
    // tiempo_juego = tiempoSegundos
    // intentos = intentosEnviar
    // nivel = "Basico2"

    fetch("guardar_respuesta.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({
        juego: "Memoria de sonidos",
        palabra: palabraNivel,
        respuesta: respuestaStr,
        correcta: correcta ? 1 : 0,
        tiempo_juego: tiempoSegundos,
        intentos: intentosEnviar,
        nivel: "Basico2"
      })
    })
    .then(res => res.json().catch(()=>{}))
    .then(data => {
      // opcional: mostrar en consola la respuesta del servidor para debug
      console.log("guardar_respuesta:", data);
    })
    .catch(err => {
      console.error("Error al guardar resultado:", err);
    });
  }

  // 👉 comprobarPareja: ahora construye la respuesta compuesta y guarda cada intento
  function comprobarPareja() {
    const [a, b] = seleccion;
    const acierto = (a.animal.nombre === b.animal.nombre) && (a.div.dataset.tipo !== b.div.dataset.tipo);
    const animalNivel = animales[nivelActual].nombre;

    // 🟢 Construir la string de RESPUESTA en formato: "sonido_X, imagen_Y"
    // Queremos siempre guardar sonido primero y luego imagen, independientemente del orden de selección.
    let sonidoCard = null;
    let imagenCard = null;

    if (a.div.dataset.tipo === "sonido") sonidoCard = a;
    else if (a.div.dataset.tipo === "imagen") imagenCard = a;

    if (b.div.dataset.tipo === "sonido") sonidoCard = b;
    else if (b.div.dataset.tipo === "imagen") imagenCard = b;

    // Si por alguna razón no se detecta uno de los tipos, guardamos según lo que haya
    const sonidoParte = sonidoCard ? `sonido_${sonidoCard.animal.nombre}` : "";
    const imagenParte = imagenCard ? `imagen_${imagenCard.animal.nombre}` : "";

    // Componer la respuesta final (si falta un tipo, no agrega comas innecesarias)
    const respuestaCompuesta = [sonidoParte, imagenParte].filter(Boolean).join(", ");

    // 💡 Calcular tiempo del intento en segundos (desde que se volteó la primera carta)
    const tiempoSegundos = intentoInicio ? Math.floor((Date.now() - intentoInicio) / 1000) : 0;

    // Validación: qué consideramos "la respuesta elegida" del niño
    // Guardamos la combinación real que hizo (sonido_*, imagen_*) en RESPUESTA.
    // Y si acierta Y corresponde al nivel actual, correcta = true.
    const esCorrectoParaNivel = acierto && (sonidoCard && sonidoCard.animal.nombre === animalNivel);

    // 🟢 Guardamos siempre cada intento (correcto o incorrecto)
    guardarResultado(animalNivel, respuestaCompuesta, esCorrectoParaNivel, tiempoSegundos, intentos);

    // Ahora la retroalimentación visual/auditiva que ya tenías:
    if (esCorrectoParaNivel) {
      retroText.textContent = `✅ ¡Muy bien! Has encontrado al ${a.animal.nombre}! 🎉`;
      retroText.className = "retro-bien";
      retroImg.src = "imagenes/carita-feliz.gif";
      retroImg.style.display = "block";

      const rutaBien = `audios/muybien-${a.animal.nombre}.mp3`;

      playAudio(a.animal.sonido, () => {
        playAudio(audioAplausos, () => {
          playAudio(rutaBien, () => {
            parejas++;
            seleccion = [];
            bloqueo = false;
            intentoInicio = null; // reset inicio del intento
            if (parejas < animales.length) {
              nivelActual = parejas;
              setTimeout(() => reproducirInstruccionNivel(), 1000);
            } else {
              setTimeout(mostrarFinal, 1000);
            }
          });
        });
      });

    } else {
      retroText.textContent = "❌ Oh no, intenta otra vez...";
      retroText.className = "retro-mal";
      retroImg.src = "imagenes/oh-no.png";
      retroImg.style.display = "block";
      playAudio(audioIntenta, () => {
        setTimeout(() => {
          a.div.classList.remove("volteada");
          b.div.classList.remove("volteada");
          seleccion = [];
          bloqueo = false;
          intentoInicio = null; // reset inicio del intento
        }, 400);
      });
    }
  }

  // 👉 mostrarFinal: muestra la retroalimentación al completar todo el juego
  function mostrarFinal() {
    retroText.textContent = "🎉 ¡Excelente trabajo! Has completado todas las parejas.";
    retroText.className = "retro-final";
    retroImg.src = "imagenes/felicidades.gif";
    retroImg.style.display = "block";
    playAudio(audioAplausosFinales, () => {
      playAudio(audioFelicitaciones, () => {
        const btn = document.createElement("button");
        btn.textContent = "➡️ Siguiente nivel";
        btn.className = "btn-siguiente";
        btn.onclick = () => window.location.href = 'niveles_juegos2.php';
        document.body.appendChild(btn);
      });
    });
  }
  </script>

  <!--jk-->
</body>
</html>
