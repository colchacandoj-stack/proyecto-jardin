<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Secuencia Mariposa - Sunshine Academy</title>
  <style>
    body {
      font-family: "Verdana", sans-serif;
      background-color: #f3e5f5;
      margin: 0;
      padding: 0;
      text-align: center;
    }
    .navbar {
      background-color: #8e24aa;
      color: white;
      padding: 18px;
      font-size: 26px;
      font-weight: bold;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    h1 {
      margin: 20px;
      color: #6a1b9a;
      font-size: 34px;
    }
    p {
      font-size: 18px;
      color: #333;
    }
    .contenedor {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin: 30px;
      flex-wrap: wrap;
    }
    .tarjeta {
      width: 150px;
      height: 150px;
      background-color: white;
      border: 3px dashed #ab47bc;
      border-radius: 15px;
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: grab;
      transition: transform 0.2s;
    }
    .tarjeta img {
      width: 120px;
      height: 120px;
    }
    .tarjeta:hover {
      transform: scale(1.05);
    }
    .dropzone {
      width: 160px;
      height: 160px;
      border: 3px solid #ce93d8;
      border-radius: 15px;
      display: inline-flex;
      justify-content: center;
      align-items: center;
      margin: 10px;
      background: #f8bbd0;
    }
    .boton {
      margin: 15px;
      padding: 12px 25px;
      background-color: #ab47bc;
      color: white;
      font-size: 18px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
    }
    .boton:hover {
      background-color: #6a1b9a;
    }
    #resultado {
      margin-top: 20px;
      font-size: 20px;
      font-weight: bold;
      color: #6a1b9a;
    }
  </style>
</head>
<body>

  <div class="navbar">Sunshine Academy</div>

  <h1>🐛🦋 Juego de Secuencias Lógicas 🌸</h1>
  <p>Arrastra las imágenes en el orden correcto: <b>Oruga → Crisálida → Mariposa</b></p>

  <!-- Contenedor inicial con las cartas -->
  <div id="contenedor-cartas" class="contenedor">
    <div class="tarjeta" draggable="true" id="oruga">
      <img src="imagenes/oruga.jpg" alt="Oruga">
    </div>
    <div class="tarjeta" draggable="true" id="crisalida">
      <img src="imagenes/crisalida.jpg" alt="Crisálida">
    </div>
    <div class="tarjeta" draggable="true" id="mariposa">
      <img src="imagenes/mariposa.jpg" alt="Mariposa">
    </div>
  </div>

  <h2>📥 Arrastra aquí en el orden correcto</h2>
  <div id="secuencia" class="contenedor">
    <div class="dropzone"></div>
    <div class="dropzone"></div>
    <div class="dropzone"></div>
  </div>

  <button class="boton" onclick="comprobar()">Comprobar</button>
  <button class="boton" style="background-color:#e53935;" onclick="reiniciar()">🔄 Reiniciar</button>

  <!-- Navegación entre juegos -->
  <div>
    <a href="secuencia_gallina.php"><button class="boton" style="background-color:#039be5;">⬅️ Anterior</button></a>
    <a href="secuencia_arbol.php"><button class="boton" style="background-color:#fbc02d;">➡️ Siguiente</button></a>
  </div>

  <div id="resultado"></div>

  <!-- 🎵 Audios -->
  <audio id="sonidoColocar" src="sonidos/pop.mp3"></audio>
  <audio id="sonidoAcierto" src="sonidos/acierto.mp3"></audio>
  <audio id="sonidoError" src="sonidos/errado.mp3"></audio>

  <script>
    const tarjetas = document.querySelectorAll(".tarjeta");
    const zonas = document.querySelectorAll(".dropzone");
    const contenedorInicial = document.getElementById("contenedor-cartas");

    let tarjetaArrastrada = null;

    // --- DRAG & DROP ---
    tarjetas.forEach(t => {
      t.addEventListener("dragstart", () => {
        tarjetaArrastrada = t;
      });
      t.addEventListener("dragend", () => {
        tarjetaArrastrada = null;
      });
    });

    zonas.forEach(z => {
      z.addEventListener("dragover", e => {
        e.preventDefault();
      });
      z.addEventListener("drop", () => {
        if (tarjetaArrastrada && z.children.length === 0) {
          z.appendChild(tarjetaArrastrada);
          document.getElementById("sonidoColocar").play(); // 🔊 sonido al colocar
        }
      });
    });

    // --- FUNCIÓN COMPROBAR ---
    function comprobar() {
      const ordenCorrecto = ["oruga", "crisalida", "mariposa"];
      const zonas = document.querySelectorAll(".dropzone");

      let ordenUsuario = [];
      zonas.forEach(z => {
        if (z.children.length > 0) {
          ordenUsuario.push(z.children[0].id);
        }
      });

      if (JSON.stringify(ordenUsuario) === JSON.stringify(ordenCorrecto)) {
        document.getElementById("resultado").innerHTML = "✅ ¡Correcto! La mariposa nació 🦋";
        document.getElementById("resultado").style.color = "green";
        document.getElementById("sonidoAcierto").play();
      } else {
        document.getElementById("resultado").innerHTML = "❌ Intenta otra vez...";
        document.getElementById("resultado").style.color = "red";
        document.getElementById("sonidoError").play();
        reiniciar(); // 🔄 reinicia si es incorrecto
      }
    }

    // --- FUNCIÓN REINICIAR ---
    function reiniciar() {
      zonas.forEach(z => {
        if (z.children.length > 0) {
          contenedorInicial.appendChild(z.children[0]);
        }
      });
      document.getElementById("resultado").innerHTML = "";
    }
  </script>
</body>
</html>
