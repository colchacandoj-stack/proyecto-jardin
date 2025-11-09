<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Canciones, Rimas Cantadas y Cuentos</title>
  <style>
    body {
      font-family: "Comic Sans MS", sans-serif;
      background: linear-gradient(to bottom, #b3e5fc, #e1f5fe);
      margin: 0;
      padding: 0;
      text-align: center;
    }

    .navbar {
      background: linear-gradient(90deg, #d7bde2, #f5b7b1););
      color: white;
      padding: 15px;
      font-size: 26px;
      font-weight: bold;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    h1 {
      margin-top: 20px;
      color: #01579b;
    }

    h2 {
      color: #0277bd;
      margin-top: 30px;
      margin-bottom: 15px;
    }

    .contenedor-videos {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: nowrap;
      overflow-x: auto;
      padding: 10px 0;
    }

    .video-card {
      width: 180px;
      min-width: 180px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      cursor: pointer;
      transition: transform 0.3s, box-shadow 0.3s;
      flex-shrink: 0;
    }

    .video-card img {
      width: 100%;
      height: 120px;
      object-fit: cover;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }

    .video-card p {
      margin: 10px 0;
      font-weight: bold;
      color: #01579b;
    }

    .video-card:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 14px rgba(0,0,0,0.25);
    }

    .proximamente {
      opacity: 0.5;
      cursor: not-allowed;
    }

     /* ✅ Estilo del botón Volver al inicio */
    .boton-inicio {
      margin: 40px auto 30px;
      display: inline-block;
      background: #0288d1;
      color: white;
      padding: 12px 25px;
      border-radius: 30px;
      font-size: 18px;
      font-weight: bold;
      text-decoration: none;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      transition: background 0.3s, transform 0.2s;
    }

    .boton-inicio:hover {
      background: #0277bd;
      transform: scale(1.05);
    }



  </style>
</head>
<body>

  <div class="navbar">🌞 SUNSHINE ACADEMY 🌞</div>

  <h1>🎶 Canciones, Rimas Cantadas y Cuentos 🎶</h1>
  <p>Selecciona una canción, un cuento o rima para disfrutarla 👧🧒</p>

  <!-- Sección de Canciones -->
  <h2>🎵 Canciones Infantiles</h2>
  <div class="contenedor-videos">
    <!-- Canción 1 -->
    <div class="video-card" onclick="location.href='canciones-rimas/cancion1.php'">
      <img src="imagenes/cancion/raton.jpg" alt="Canción 1">
      <p>Canción 1</p>
    </div>

    <!-- Canción 2 -->
    <div class="video-card" onclick="location.href='canciones-rimas/cancion2.php'">
      <img src="imagenes/cancion/pollitos.jpg" alt="Canción 2">
      <p>Canción 2</p>
    </div>

    <!-- Próximamente -->
    <div class="video-card proximamente">
      <img src="imagenes/cancion/cancion.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>

    <div class="video-card proximamente">
      <img src="imagenes/cancion/cancion2.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>

    <!-- Próximamente -->
    <div class="video-card proximamente">
      <img src="imagenes/cancion/cancion3.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>

    <div class="video-card proximamente">
      <img src="imagenes/cancion/cancion4.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>
  </div>

  

  <!-- Sección de Rimas -->
  <h2>📝 Rimas Cantadas</h2>
  <div class="contenedor-videos">
    <!-- Rima 1 -->
    <div class="video-card" onclick="location.href='canciones-rimas/rima1.php'">
      <img src="imagenes/cancion/rimas.png" alt="Rima 1">
      <p>Rima 1</p>
    </div>

    <!-- Rima 2 -->
    <div class="video-card" onclick="location.href='canciones-rimas/rima2.php'">
      <img src="imagenes/cancion/rimas2.png" alt="Rima 2">
      <p>Rima 2</p>
    </div>

    <!-- Próximamente -->
    <div class="video-card proximamente">
      <img src="imagenes/cancion/rimas3.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>

    <div class="video-card proximamente">
      <img src="imagenes/cancion/rimas4.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>

    <!-- Próximamente -->
    <div class="video-card proximamente">
      <img src="imagenes/cancion/rimas5.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>

    <div class="video-card proximamente">
      <img src="imagenes/cancion/rimas6.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>
  </div>



      <!--CUENTOS-->

      
  <!-- Sección de Rimas -->
  <h2>📝 Cuentos Infantiles </h2>
  <div class="contenedor-videos">
    <!-- Cuento 1 -->
    <div class="video-card" onclick="location.href='cuentos.php'">
      <img src="imagenes/cancion/cuento.png" alt="Cuento 1">
      <p>TEMA: Trabajo en Equipo </p>
    </div>

    <!-- Cuento 2 -->
    <div class="video-card" onclick="location.href='cuentos2.php'">
      <img src="imagenes/cancion/cuento2.png" alt="Cuento 2">
      <p>TEMA: El Tigrillo Desobediente</p>
    </div>

    <!-- Próximamente -->
    <div class="video-card proximamente">
      <img src="imagenes/cancion/cuento3.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>

    <div class="video-card proximamente">
      <img src="imagenes/cancion/cuento4.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>

    <!-- Próximamente -->
    <div class="video-card proximamente">
      <img src="imagenes/cancion/cuento5.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>

    <div class="video-card proximamente">
      <img src="imagenes/cancion/cuento6.jpg" alt="Próximamente">
      <p>Próximamente</p>
    </div>
  </div>










   <!-- ✅ Botón de Volver al inicio -->
  <a href="index1.html" class="boton-inicio">🏠 Volver al Inicio</a>

</body>
</html>
