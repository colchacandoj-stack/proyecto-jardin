<?php
// 🔊 Submenú de juegos de sonidos
session_start();
$_SESSION["estudiante_id"] = 1;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Juegos de Sonidos</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f8ff;
      margin: 0;
      padding: 0;
      text-align: center;
    }

    /* Barra superior */
    .navbar {
      background-color: #004aad;
      color: white;
      padding: 15px;
      font-size: 24px;
      font-weight: bold;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    h1 {
      color: #007acc;
      margin: 20px 0;
    }

    .menu {
      display: flex;
      justify-content: center;
      gap: 40px;
      margin-top: 50px;
      flex-wrap: wrap;
    }

    .card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
      width: 320px;        /* 🔹 Más ancho */
      height: 380px;       /* 🔹 Más alto */
      padding: 25px;
      text-align: center;
      transition: transform 0.2s;
      cursor: pointer;
    }

    .card:hover {
      transform: scale(1.07);
    }

    .card img {
      width: 150px;        /* 🔹 Imagen más grande */
      height: 150px;
      margin-bottom: 20px;
      border-radius: 10px;
    }

    .card h3 {
      margin: 15px 0;
      color: #004aad;
      font-size: 22px;
    }

    .card p {
      color: #333;
      font-size: 16px;
    }

    /* Colores para distinguir cada juego */
    .animales { background: #ffcccc; }
    .onomatopeyas { background: #ccffcc; }
    .rimas { background: #cce5ff; }
  </style>
</head>
<body>
  <div class="navbar">Sunshine Academy</div>

  <h1>🎵 Juegos de Sonidos 🎵</h1>
  <p>Elige un juego para comenzar</p>

  <div class="menu">
    <!-- Juego 1 -->
    <div class="card animales" onclick="location.href='sonidos_animales.php'">
      <img src="imagenes/animales.jpg" alt="Animales">
      <h3>Sonidos de Animales</h3>
      <p>Escucha y adivina qué animal es.</p>
    </div>

    <!-- Juego 2 -->
    <div class="card onomatopeyas" onclick="location.href='onomatopeyas.php'">
      <img src="imagenes/ono.jpg" alt="Onomatopeyas">
      <h3>Onomatopeyas</h3>
      <p>Relaciona el sonido con su palabra (¡Guau, Miau, Pío!).</p>
    </div>

    <!-- Juego 3 -->
    <div class="card rimas" onclick="location.href='rimas.php'">
      <img src="imagenes/rimas.png" alt="Rimas">
      <h3>Rimas Sonoras</h3>
      <p>Escucha una palabra y elige la que rime.</p>
    </div>
  </div>
</body>
</html>
