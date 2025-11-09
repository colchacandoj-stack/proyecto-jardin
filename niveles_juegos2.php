<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Selecciona tu nivel</title>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #FFF8F9, #E8F5FE);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* 🌈 Barra superior */
        .navbar {
            background: linear-gradient(90deg, #81C784, #4FC3F7, #BA68C8);
            padding: 25px;
            text-align: center;
            color: white;
            font-size: 32px;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            position: relative;
        }

        /* 🏠 Botón de volver */
        .back-btn {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: #FFF59D;
            color: #5D4037;
            border: 2px solid #FBC02D;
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
            background: #FDD835;
            color: white;
            transform: translateY(-50%) scale(1.05);
        }

        /* 🔈 Botón de música */
        .music-btn {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: #ffffffa6;
            border: 2px solid #81C784;
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 18px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
            transition: background 0.2s, transform 0.2s;
        }

        .music-btn:hover {
            background: #81C784;
            color: white;
            transform: translateY(-50%) scale(1.05);
        }

        /* 🟢 Contenedor principal dividido en dos columnas */
        .container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            gap: 40px;
        }

        /* 🌟 Columna izquierda con GIF */
        .gif-bienvenida {
            flex: 0 0 280px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .gif-bienvenida img {
            width: 250px;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        /* 🌟 Columna derecha con los niveles */
        .niveles {
            flex: 1;
            text-align: center;
        }

        .titulo {
            font-size: 32px;
            margin-bottom: 40px;
            color: #283593;
            font-weight: bold;
        }

        .juegos {
            display: flex;
            gap: 60px;
            flex-wrap: wrap;
            justify-content: center;
        }

        /* 🎨 Tarjetas de nivel */
        .juego {
            border-radius: 20px;
            padding: 30px;
            width: 240px;
            min-height: 300px;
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
            margin: 0 0 10px;
        }

        /* ✅ Listas de juegos */
        .juego ul {
            list-style: none;
            padding: 0;
            margin: 0;
            text-align: left;
            display: inline-block;
        }

        .juego li {
            font-size: 18px;
            margin: 5px 0;
            font-weight: bold;
        }

        /* Colores */
        .basico li { color: #2E7D32; }
        .intermedio li { color: #1565C0; }
        .avanzado li { color: #AD1457; }

        .basico { background: linear-gradient(135deg, #C8E6C9, #A5D6A7); }
        .intermedio { background: linear-gradient(135deg, #BBDEFB, #90CAF9); }
        .avanzado { background: linear-gradient(135deg, #F8BBD0, #F48FB1); }

        /* 📱 Responsivo */
        @media (max-width: 900px) {
            .container { flex-direction: column; }
            .gif-bienvenida { margin-bottom: 30px; }
        }
    </style>
</head>
<body>
    <!--Barra superior -->
    <div class="navbar">
        🌈 Sunshine Academy
        <button class="back-btn" onclick="window.location.href='index1.html'">🏠 Volver</button>
        <button class="music-btn" id="toggleMusic">🔈 Música</button>
    </div>

    <!-- Audios -->
    <audio id="backgroundMusic" src="sonidos/musica-fondo.mp3" loop autoplay></audio>
    <audio id="audioBienvenida" src="sonidos/hola.mp3"></audio>

    <!-- Contenido central -->
    <div class="container">
        <!-- GIF de bienvenida -->
        <div class="gif-bienvenida">
            <img src="imagenes/oso2.gif" alt="Bienvenida">
        </div>

        <!-- Niveles -->
        <div class="niveles">
            <div class="titulo">✨ Bienvenido, elige tu nivel ✨</div>
            <div class="juegos">
                <a href="escucha-selecciona-basico2.php" class="juego basico">
                    <img src="imagenes/basico.png" alt="Nivel Básico">
                    <h3>Nivel Básico</h3>
                    <ul>
                        <li>🐾 Escucha y selecciona</li>
                        <li>🦵 Señala Partes del cuerpo</li>
                        <li>🧠 Memoria clásica</li>
                    </ul>
                </a>

                <a href="juego5-ordenar.php" class="juego intermedio">
                    <img src="imagenes/avanzado.png" alt="Nivel Intermedio">
                    <h3>Nivel Intermedio</h3>
                    <ul>
                        <li>📚 Ordena la historia</li>
                        <li>🔤 Armar palabras</li>
                        <li>🧠 Asociaciones de parejas</li>
                    </ul>
                </a>

                <a href="completar_palabras.php" class="juego avanzado">
                    <img src="imagenes/level.png" alt="Nivel Avanzado">
                    <h3>Nivel Avanzado</h3>
                    <ul>
                        <li>✏️ Completar palabras</li>
                        <li>🎶 Rimas</li>
                        <li>🗣️ Trabalenguas</li>
                    </ul>
                </a>
            </div>
        </div>
    </div>

   <script>
        const music = document.getElementById("backgroundMusic");
        const toggleMusicBtn = document.getElementById("toggleMusic");
        const audioBienvenida = document.getElementById("audioBienvenida");

         // Ajustar volumen
             music.volume = 0.05;           // música de fondo suave
             audioBienvenida.volume = 0.3; // audio de bienvenida un poco más audible

            //Controlar música
         toggleMusicBtn.addEventListener("click", () => {
             if (music.paused) {
            music.play();
            toggleMusicBtn.textContent = "🔈 Música";
             } else {
            music.pause();
            toggleMusicBtn.textContent = "🔇 Música";
             }
            });

    // 🎤 Reproducir audio de bienvenida al cargar
    window.onload = () => {
        setTimeout(() => {
            audioBienvenida.play();
        }, 1000);
    };
</script>

</body>
</html>
