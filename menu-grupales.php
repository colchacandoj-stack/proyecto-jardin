<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>🌟 Actividades Grupales - Sunshine Academy 🌟</title>
  <style>
    body {
      font-family: "Comic Sans MS", cursive, sans-serif;
      background: linear-gradient(to right, #fff8e1, #ffe0b2);
      margin: 0;
      padding: 0;
      text-align: center;
      overflow: hidden;
    }

    .navbar {
      background: linear-gradient(90deg, #d7bde2, #f5b7b1);
      color: white;
      padding: 15px;
      text-align: center;
      font-size: 24px;
      font-weight: bold;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.4);
    }

    h1 {
      color: #e65100;
      margin: 15px 0;
      font-size: 26px;
    }

    .menu {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      margin-top: 40px;
    }

    .btn-menu {
      background: #ffffffcc;
      border: 4px solid #ff9800;
      border-radius: 20px;
      width: 220px;
      height: 180px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      font-size: 20px;
      font-weight: bold;
      color: #e65100;
      text-decoration: none;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      transition: transform 0.2s, background 0.3s;
    }

    .btn-menu:hover {
      background: #ffe0b2;
      transform: scale(1.05);
    }

    .btn-menu span {
      font-size: 45px;
      margin-bottom: 10px;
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

  <h1>🟡 Actividades Grupales 🟡</h1>
  <p>Selecciona la actividad grupal que realizarán juntos 👧🧒🎶</p>

  <div class="menu">
    <a href="canciones_rimas.php" class="btn-menu">
      <span>🎶</span>
      Canciones o Rimas
    </a>

    <a href="cuentos.php" class="btn-menu">
      <span>📖</span>
      Narración de Cuentos
    </a>
  </div>
 <!-- ✅ Botón de Volver al inicio -->
  <a href="index1.html" class="boton-inicio">🏠 Volver al Inicio</a>
</body>
</html>
