<?php
// Aquí puedes poner validaciones de sesión si quieres
// session_start();
// if(!isset($_SESSION['estudiante_id'])) {
//     header("Location: login.php");
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Selecciona tu nivel</title>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background-color: #fff8e1;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Barra superior */
        .navbar {
            background-color: #f57c00;
            padding: 25px;
            text-align: center;
            color: white;
            font-size: 32px;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            position: relative; /* Necesario para posicionar el botón dentro */
        }

        /* 🟡 Botón de volver */
        .back-btn {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: #ffcc80;
            color: #4e342e;
            border: 2px solid #ffb74d;
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: bold;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
            transition: background 0.2s, transform 0.2s;
        }

        .back-btn:hover {
            background: #ffa726;
            color: white;
            transform: translateY(-50%) scale(1.05);
        }

        /* Contenedor principal */
        .container {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .titulo {
            font-size: 32px;
            margin-bottom: 40px;
            color: #e65100;
            font-weight: bold;
            text-align: center;
        }

        .juegos {
            display: flex;
            gap: 60px;
            flex-wrap: wrap;
            justify-content: center;
        }

        /* Estilo general de las tarjetas */
        .juego {
            border-radius: 20px;
            padding: 30px;
            width: 240px;
            height: 280px;
            text-align: center;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            text-decoration: none;
            color: black;
        }

        .juego:hover {
            transform: scale(1.07);
            box-shadow: 0 12px 20px rgba(0,0,0,0.25);
        }

        .juego img {
            width: 120px;
            margin-bottom: 20px;
        }

        .juego h3 {
            font-size: 22px;
            margin: 0;
        }

        /* Colores individuales */
        .basico {
            background-color: #c8e6c9; /* Verde claro */
            color: #1b5e20;
        }

        .avanzado {
            background-color: #ffcdd2; /* Rosado claro */
            color: #b71c1c;
        }

        /* 📱 Responsivo */
        @media (max-width: 768px) {
            .juegos {
                flex-direction: column;
                gap: 25px;
            }

            .juego {
                width: 90%;
                height: auto;
                padding: 25px;
            }

            .juego img {
                width: 100px;
            }

            .juego h3 {
                font-size: 20px;
            }

            .back-btn {
                font-size: 16px;
                padding: 8px 14px;
            }
        }
    </style>
</head>
<body>
    <!-- Barra superior -->
    <div class="navbar">
        🌞 Sunshine Academy
        <button class="back-btn" onclick="window.location.href='index1.html'">🏠 Volver</button>
    </div>

    <!-- Contenido central -->
    <div class="container">
        <div class="titulo">📚 Bienvenido, elige tu nivel 📚</div>
        <div class="juegos">
            <!-- Nivel Básico -->
            <a href="basico/menu_basico.php" class="juego basico">
                <img src="imagenes/basico.png" alt="Nivel Básico">
                <h3>Nivel Básico</h3>
            </a>

            <!-- Nivel Avanzado -->
            <a href="menu_juegos.php" class="juego avanzado">
                <img src="imagenes/avanzado.png" alt="Nivel Avanzado">
                <h3>Nivel Avanzado</h3>
            </a>
        </div>
    </div>
</body>
</html>
