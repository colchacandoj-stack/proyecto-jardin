<?php
// Puedes dejar la validación si la necesitas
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
    <title>Menú de Juegos</title>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background-color: #eaf6ff;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Barra superior */
        .navbar {
            background-color: #4a90e2;
            padding: 25px;
            text-align: center;
            color: white;
            font-size: 32px;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            position: relative;
        }

        /* Botón volver */
        .back-btn {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            background-color: #ffffff;
            color: #4a90e2;
            border: 2px solid #4a90e2;
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .back-btn:hover {
            background-color: #4a90e2;
            color: #ffffff;
            transform: scale(1.05);
        }

        /* Botón de silenciar */
        .mute-btn {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background-color: #81C784;
            border: none;
            color: white;
            font-size: 20px;
            border-radius: 25px;
            padding: 10px 15px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }

        .mute-btn:hover {
            background-color: #66BB6A;
        }

        /* Contenedor general (gif a la izquierda y juegos a la derecha) */
        .container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 50px;
            padding: 40px;
        }

        /* Gif del lado izquierdo */
        .gif-lateral {
            flex: 0 0 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .gif-lateral img {
            width: 250px;
            height: auto;
            border-radius: 20px;
        }

        /* Título encima de los juegos */
        .titulo {
            font-size: 32px;
            margin-bottom: 40px;
            color: #0077cc;
            font-weight: bold;
            text-align: center;
        }

        /* Contenedor de juegos */
        .juegos {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .juego {
            border-radius: 20px;
            padding: 30px;
            width: 240px;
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
            width: 110px;
            margin-bottom: 15px;
        }

        .juego h3 {
            font-size: 22px;
            margin: 0 0 10px;
        }

        .descripcion {
            font-size: 14px;
            line-height: 1.4;
            color: #fffde7;
            background: rgba(0, 0, 0, 0.15);
            padding: 8px;
            border-radius: 10px;
            margin-top: 5px;
        }

        /* Colores individuales */
        .sonidos { background-color: #ff7675; }
        .memoria { background-color: #55efc4; }
        .letras { background-color: #74b9ff; }

        /* Responsivo */
        @media (max-width: 900px) {
            .container {
                flex-direction: column;
                gap: 20px;
            }

            .gif-lateral img {
                width: 180px;
            }

            .juego {
                width: 90%;
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <!-- 🌟 Barra superior con botón de audio -->
    <div class="navbar">
        <button class="back-btn" onclick="window.location.href='niveles_juegos1.php'">🏠 Volver</button>
        Sunshine Academy
        <button class="mute-btn" id="muteBtn" onclick="toggleAudio()">🔊</button>
    </div>

    <!-- 🎵 Contenido principal con gif lateral -->
    <div class="container">
        <!-- GIF animado a la izquierda -->
        <div class="gif-lateral">
            <img src="imagenes/panda.gif" alt="Bienvenida">
        </div>

        <!-- Juegos a la derecha -->
        <div class="contenido-juegos">
            <div class="titulo">🎮 Bienvenido a los Juegos de Lenguaje 🎵</div>
            <div class="juegos">
                <a href="onomatopeyas.php" class="juego sonidos">
                    <img src="imagenes/vocina2.png" alt="Sonidos">
                    <h3>Juego de Sonidos</h3>
                    <div class="descripcion">
                        🧠 Onomatopeyas<br>
                        ✨ Identifica los colores<br>
                        🎸 Reconoce el sonido 
                    </div>
                </a>

                <a href="juegos_memoria.php" class="juego memoria">
                    <img src="imagenes/memoria-simbolo.png" alt="Memoria">
                    <h3>Juego de Memoria</h3>
                    <div class="descripcion">
                        ✨ Memoria Clásica<br>
                        🃏 Secuencias lógicas<br>
                        ✨ Descripcion de Imagenes 
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- 🎧 Audios -->
    <audio id="audio_bienvenida" src="sonidos/hola1.mp3"></audio> <!-- Audio descriptivo -->
    <audio id="audio_fondo" src="sonidos/musica-fondo.mp3" loop></audio>

    <script>
        let audioActivo = true;

        // 🔊 Controlar reproducción de audio
        function toggleAudio() {
            const fondo = document.getElementById('audio_fondo');
            const bienvenida = document.getElementById('audio_bienvenida');
            const btn = document.getElementById('muteBtn');

            audioActivo = !audioActivo;

            if (!audioActivo) {
                fondo.pause();
                bienvenida.pause();
                btn.textContent = "🔇";
            } else {
                fondo.play();
                btn.textContent = "🔊";
            }
        }

        // 🎶 Reproducir audio de bienvenida y luego música de fondo
        window.addEventListener('DOMContentLoaded', () => {
            const bienvenida = document.getElementById('audio_bienvenida');
            const fondo = document.getElementById('audio_fondo');

            if (bienvenida) {
                bienvenida.play().catch(() => {
                    console.log("El navegador requiere interacción del usuario para reproducir audio.");
                });

                bienvenida.addEventListener('ended', () => {
                    if (fondo && audioActivo) {
                        fondo.volume = 0.5;
                        fondo.play();
                    }
                });
            }
        });
    </script>
</body>
</html>
