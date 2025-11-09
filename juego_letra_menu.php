<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Juegos de Letras - Sunshine Academy</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background-color: #fffde7; /* amarillo claro */
      text-align: center;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background-color: #ff7043; /* naranja fuerte */
      color: white;
      padding: 20px;
      font-size: 28px;
      font-weight: bold;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    h1 {
      margin: 20px;
      color: #2e7d32; /* verde oscuro */
      font-size: 34px;
    }

    p {
      font-size: 18px;
      margin-bottom: 30px;
      color: #444;
    }

    .contenedor {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
      margin: 40px auto;
      max-width: 1200px;
    }

    .tarjeta {
      border-radius: 25px;
      box-shadow: 0 6px 10px rgba(0,0,0,0.25);
      padding: 25px;
      width: 280px;
      text-align: center;
      transition: transform 0.3s, background 0.3s;
      cursor: pointer;
    }

    .tarjeta:hover {
      transform: scale(1.08);
    }

    .tarjeta img {
      width: 180px;
      height: 180px;
      border-radius: 20px;
      margin-bottom: 15px;
      border: 4px solid white;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .tarjeta h2 {
      margin: 10px 0;
      font-size: 22px;
      font-weight: bold;
    }

    .tarjeta p {
      font-size: 16px;
      color: #333;
    }

    /* Colores distintos */
    .tarjeta.rojo { background: #ffebee; color: #c62828; }
    .tarjeta.azul { background: #e3f2fd; color: #1565c0; }
    .tarjeta.verde { background: #e8f5e9; color: #2e7d32; }

    a {
      text-decoration: none;
      color: inherit;
    }
  </style>
</head>
<body>

  <div class="navbar">🌞 Sunshine Academy</div>

  <h1>🔠 Juegos de Letras</h1>
  <p>Elige un juego para comenzar</p>

  <div class="contenedor">
    <!-- Trabalenguas -->
    <a href="trabalenguas.php">
      <div class="tarjeta rojo">
        <img src="imagenes/traba.png" alt="Trabalenguas">
        <h2>🔤 Trabalenguas</h2>
        <p>Practica la pronunciación con divertidos retos.</p>
      </div>
    </a>

    <!-- Armar palabras -->
    <a href="armar_palabras.php">
      <div class="tarjeta azul">
        <img src="imagenes/armar.png" alt="Armar Palabras">
        <h2>✏️ Armar Palabras</h2>
        <p>Ordena las silabas y forma la palabra correcta.</p>
      </div>
    </a>

    <!-- Completar palabras -->
    <a href="completar_palabras.php">
      <div class="tarjeta verde">
        <img src="imagenes/completar1.png" alt="Completar Palabras">
        <h2>🧩 Completar Palabras</h2>
        <p>Escribe la letra que falta en cada palabra.</p>
      </div>
    </a>
  </div>

</body>
</html>
