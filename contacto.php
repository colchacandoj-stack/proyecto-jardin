<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Contacto - SunshineAcademic</title>

<!-- Fuentes -->
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
  /* ----------------- Paleta (ajustable) ----------------- */
  :root{
    --accent-yellow: #ff9800;
    --accent-orange: #ff8a00;
    --accent-green: #0fb58a;
    --bg-footer: #0fa58a; /* verde footer */
    --muted: #f9f6ef;
    --card-bg: rgba(255,255,255,0.95);
    --text-dark: #2b2b2b;
    --soft-shadow: 0 6px 18px rgba(15,20,30,0.12);
  }

  /* ---------- Reset / base ---------- */
  *{box-sizing: border-box;}
  body{
    margin:0;
    font-family: "Poppins", sans-serif;
    background: linear-gradient(rgba(255,255,255,0.6), rgba(255,255,255,0.6)), url("imagenes/fondo3.jpg") no-repeat center center fixed;
    background-size: cover;
    color: var(--text-dark);
    -webkit-font-smoothing:antialiased;
    -moz-osx-font-smoothing:grayscale;
  }

  /* ---------- Header ---------- */
  header{
    position: fixed;
    top:0; left:0; right:0;
    height:64px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding: 0 24px;
    background: linear-gradient(90deg, rgba(255,250,235,0.98), rgba(255,255,247,0.98));
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    z-index:1000;
  }

  .brand{
    display:flex;
    align-items:center;
    gap:10px;
    font-family: 'Pacifico', cursive;
    color: #894B0A;
    font-size: 1.45rem;
  }
  .brand .sun{
    font-size:1.5rem;
    transform: translateY(1px);
  }

  nav.topnav{
    display:flex;
    gap:18px;
    align-items:center;
  }
  nav.topnav a{
    text-decoration:none;
    color: #1b8a56;
    font-weight:600;
    letter-spacing:0.4px;
    padding:6px 10px;
    border-radius:8px;
    transition: all .18s;
    font-size: 0.95rem;
  }
  nav.topnav a:hover{
    background: rgba(15,165,138,0.06);
    transform: translateY(-2px);
  }

  /* ---------- Contenedor principal ---------- */
  main{
    max-width:1200px;
    margin: 110px auto 40px; /* separo del header fijo */
    padding: 20px;
  }

  /* Logo grande centrado (imagen) */
  .logo-large{
    display:flex;
    justify-content:center;
    margin-bottom: 20px;
  }
  .logo-large img{
    max-width: 420px;
    width: 70%;
    height: auto;
    object-fit:contain;
    filter: drop-shadow(0 6px 18px rgba(0,0,0,0.08));
  }

  /* Sección principal con imagen niño + cuadro info/mapa */
  .hero{
    display:flex;
    gap: 36px;
    align-items:flex-start;
    flex-wrap:wrap;
    justify-content:center;
    margin-bottom: 36px;
  }
  .hero .contact-img{
    width: 430px;
    border-radius: 16px;
    box-shadow: var(--soft-shadow);
  }

  .info-card{
    background: var(--card-bg);
    border-radius: 16px;
    padding: 18px;
    width: 480px;
    box-shadow: var(--soft-shadow);
    border: 2px solid rgba(255,168,28,0.12);
  }

  .info-card h2{
    font-family:'Pacifico', cursive;
    color: #8D5B4C;
    margin: 6px 0 12px;
    text-align:center;
    font-size:1.6rem;
  }

  .contact-details p{
    margin:8px 0;
    line-height:1.25;
    font-size:0.98rem;
  }
  .contact-details span{ font-weight:600; color: #1b8a56; margin-right:6px; }

  /* Mapa integrado */
  .map-wrap{
    margin-top:12px;
    border-radius:12px;
    overflow:hidden;
    border: 1px solid rgba(15,165,138,0.08);
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
  }
  .map-wrap iframe{
    display:block;
    width:100%;
    height:300px;
    border:0;
  }

  /* ---------- Separador y título ---------- */
  .separator{
    border-top: 2px dashed rgba(0,0,0,0.06);
    margin: 28px 0;
  }

  .section-title{
    text-align:center;
    font-family:'Pacifico', cursive;
    color: var(--accent-orange);
    font-size:1.8rem;
    margin-bottom:12px;
  }

  /* ---------- Carrusel de actividades ---------- */
  .activities{
    position: relative;
    max-width: 1150px;
    margin: 0 auto 28px;
  }
  .carousel-viewport{
    overflow:hidden;
    border-radius:12px;
    background: rgba(255,255,255,0.6);
    padding: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
  }
  .carousel-track{
    display:flex;
    gap:14px;
    transition: transform 0.42s ease;
    will-change: transform;
    padding-bottom:8px;
  }
  .card-activity{
    min-width: 340px;
    height: 230px;
    border-radius:10px;
    background: #fff;
    overflow:hidden;
    box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    display:flex;
    align-items:center;
    justify-content:center;
  }
  .card-activity img{ width:100%; height:100%; object-fit:cover; display:block; }

  /* Flechas */
  .arrow{
    position:absolute;
    top:50%;
    transform: translateY(-50%);
    width:44px; height:44px;
    border-radius:10px;
    background: white;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    cursor:pointer;
    user-select:none;
  }
  .arrow.left{ left:-10px; }
  .arrow.right{ right:-10px; }
  .arrow svg{ width:20px; height:20px; fill:var(--accent-orange); }

  /* Texto pequeño debajo carrusel */
  .activities-desc{
    text-align:center;
    margin-top:10px;
    color: #333;
    font-size:0.98rem;
  }

  /* ---------- Información (4 bloques alternos) ---------- */
  .info-grid{
    display:grid;
    grid-template-columns: 1fr;
    gap: 18px;
    max-width:1000px;
    margin: 18px auto 44px;
  }
  .info-block{
    display:flex;
    gap:14px;
    align-items:center;
    background: rgba(255,255,255,0.82);
    padding:12px;
    border-radius:10px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.06);
  }
  .info-block img{
    width:230px; height:150px; object-fit:cover; border-radius:8px;
  }
  .info-block .text{
    flex:1;
  }
  .info-block h3{ margin:0 0 8px; color:#0277bd; font-size:1.05rem; }
  .info-block p{ margin:0; color:#444; line-height:1.35; }

  /* Invertir orden en desktop si tiene .reverse */
  .info-block.reverse{ flex-direction: row-reverse; }
  .info-block.reverse img{ margin-left:12px; }

  /* ---------- Footer ---------- */
  footer.site-footer{
    background: var(--bg-footer);
    color:#fff;
    padding: 34px 20px;
    margin-top: 40px;
  }
  .footer-inner{
    max-width:1200px;
    margin:0 auto;
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    align-items:flex-start;
    justify-content:space-between;
  }
  .footer-col{
    min-width:200px;
    flex:1;
  }
  .footer-col h4{ margin:0 0 10px; font-family:'Pacifico', cursive; }
  .footer-links{ display:flex; flex-wrap:wrap; gap:14px; color: #e6fff8; }
  .footer-links a{ color:#e6fff8; text-decoration:none; }

  .social-icons{ display:flex; gap:12px; margin-top:8px; }
  .social-icons a{ width:40px; height:40px; border-radius:50%; background: rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; font-weight:600; }

  .copyright{ text-align:center; margin-top:18px; color: rgba(255,255,255,0.9); }

  /* ---------- Responsive ---------- */
  @media (min-width:900px){
    .hero{ justify-content:flex-start; }
    .info-grid{ grid-template-columns: 1fr; }
  }
  @media (min-width:1024px){
    .info-grid{ grid-template-columns: 1fr; } /* keep single column but blocks alternate by reverse */
    .card-activity{ min-width: 300px; height:180px; }
  }
  @media (max-width:720px){
    .info-card{ width: 100%; }
    .hero{ gap:18px; }
    .logo-large img{ width:90%; max-width:320px; }
    .arrow.left{ left:6px; }
    .arrow.right{ right:6px; }
    .info-block img{ width:160px; height:110px; }
    .card-activity{ min-width:260px; height:180px; }

  }

</style>
</head>
<body>

<header>
  <div class="brand">
    <div class="sun">🌞</div>
    <div>Sunshine Academy</div>
  </div>

  <nav class="topnav">
    <a href="index1.html" rel="noopener noreferrer"><img src="imagenes/iniciar-sesion.png" alt="CONTACTO" width="30" height="24" class="d-inline-block align-text-top"> Inicio</a>
    <a href="contacto.php">Contacto</a>
  </nav>
</header>

<main>
  <!-- Logo grande (usa la imagen del logo con texto) -->
  <div class="logo-large">
    <!-- Reemplaza 'imagenes/logo_big.png' por tu logo real (el que contiene el texto/tipografía como imagen) -->
    <img src="imagenes/logo2.png" alt="Logo SunshineAcademic (grande)" />
  </div>

  <!-- HERO: imagen del niño + tarjeta con datos + MAPA integrado -->
  <section class="hero">
    <img src="imagenes/info.jpeg" alt="Niños jugando" class="contact-img" />

    <aside class="info-card">
      <h2>Contáctanos</h2>

      <div class="contact-details">
        <p><span>📍 Dirección:</span> Cdla. 9 de octubre #123, Av. 1D S-E Louis Braille, Guayaquil 090102, Ecuador</p>
        <p><span>📞 Teléfono:</span> +593 98 765 4321</p>
        <p><span>💬 WhatsApp:</span> +593 99 876 5432</p>
        <p><span>✉️ Correo:</span> info@happygrowing.edu.ec</p>
        <p><span>🕒 Horario:</span> Lunes a Viernes, 08h00 - 15h00</p>
      </div>

      <!-- MAPA: integrado dentro del cuadro. 
           Cambia la URL del src por la embed que prefieras (o deja la buscadora con la dirección).
           Ej: https://www.google.com/maps?q=Tu+Direccion+Quito&output=embed
      -->
      <div class="map-wrap" title="Abrir mapa completo en Google Maps">
        <iframe
          src= "https://www.google.com/maps?q=Art+Star+Centro+De+Formación+Artística+Guayaquil&output=embed"
          allowfullscreen
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </aside>
  </section>

  <!-- Separador -->
  <div class="separator"></div>

  <!-- ACTIVIDADES / CARRUSEL -->
  <section class="activities" aria-label="Actividades">
    <h3 class="section-title">Actividades</h3>

    <div class="carousel-viewport" id="carousel-viewport">
      <div class="carousel-track" id="carousel-track">
        <!-- REEMPLAZA estas imágenes por tus actividades
             nombres sugeridos: imagenes/act1.jpg, imagenes/act2.jpg, imagenes/act3.jpg, imagenes/act4.jpg, ...
        -->
        <div class="card-activity"><img src="imagenes/eventos/imagen1.jpeg" alt="Actividad 1"></div>
        <div class="card-activity"><img src="imagenes/eventos/img10.jpeg" alt="Actividad 2"></div>
        <div class="card-activity"><img src="imagenes/eventos/imagen3.jpeg" alt="Actividad 3"></div>
        <div class="card-activity"><img src="imagenes/eventos/imagen4.jpeg" alt="Actividad 4"></div>
        <div class="card-activity"><img src="imagenes/eventos/imagen5.jpeg" alt="Actividad 5"></div>
        <div class="card-activity"><img src="imagenes/eventos/img6.jpeg" alt="Actividad 1"></div>
        <div class="card-activity"><img src="imagenes/eventos/img7.jpeg" alt="Actividad 2"></div>
        <div class="card-activity"><img src="imagenes/eventos/img8.jpeg" alt="Actividad 3"></div>
        <div class="card-activity"><img src="imagenes/eventos/img9.jpeg" alt="Actividad 4"></div>
        <div class="card-activity"><img src="imagenes/eventos/imagen2.jpeg" alt="Actividad 5"></div>
        <div class="card-activity"><img src="imagenes/eventos/img12.jpeg" alt="Actividad 4"></div>
        <div class="card-activity"><img src="imagenes/eventos/img11.jpeg" alt="Actividad 5"></div>
      </div>
    </div>

    <!-- Flechas -->
    <div class="arrow left" id="arrow-left" role="button" aria-label="Anterior">
      <!-- ícono flecha -->
      <svg viewBox="0 0 24 24"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
    </div>
    <div class="arrow right" id="arrow-right" role="button" aria-label="Siguiente">
      <svg viewBox="0 0 24 24"><path d="M8.59 16.59 13.17 12 8.59 7.41 10 6l6 6-6 6z"/></svg>
    </div>

    <p class="activities-desc">Explora nuestros eventos y momentos especiales. Desliza con las flechas para ver más.</p>
  </section>

  <!-- Separador -->
  <div class="separator"></div>

  <!-- INFORMACIÓN (4 bloques alternos) -->
  <section aria-label="Información">
    <h3 class="section-title">Información Institucional</h3>

    <div class="info-grid">

    <!-- BLOQUE 4 (imagen derecha) -->
      <div class="info-block reverse">
        <img src="imagenes/eventos/juego.jpg" alt="Imagen info 4">
        <div class="text">
          <h3>Juegos interactivos para motivar el aprendizaje infantil</h3>
          <p>Nuestra plataforma educativa ha sido diseñada como un espacio interactivo que combina el aprendizaje del lenguaje con actividades lúdicas para niños de 3 a 5 años. 
            Cada juego fomenta la participación, la expresión oral y el reconocimiento de sonidos, permitiendo que los pequeños aprendan mientras se divierten. 
            El diseño intuitivo, los botones visibles, los colores suaves y las instrucciones auditivas facilitan el acceso a todos los niños, 
            incluyendo aquellos con diferentes ritmos y estilos de aprendizaje. 
            Esta metodología favorece el desarrollo del lenguaje de forma natural, respetando las necesidades individuales y promoviendo la autonomía dentro del proceso educativo.
          </p>
        </div>
      </div>

      <!-- BLOQUE 1 (imagen izquierda) -->
      <div class="info-block">
        <img src="imagenes/eventos/img4.jpeg" alt="Imagen info 1">
        <div class="text">
          <h3>Exploración sensorial</h3>
          <p> Actividades diseñadas para estimular los sentidos y la curiosidad. 
            Juegos, texturas y experiencias que desarrollan motricidad y creatividad. 
            Cada niño descubre el mundo a través de sus sentidos. Por eso, este espacio
            incluye experiencias interactivas que despiertan la curiosidad y fortalecen la
            creatividad. A través de sonidos, imágenes, movimientos y retroalimentación
            positiva, los niños conectan conceptos, relacionan lo que escuchan con lo que
            ven y se sienten protagonistas de su propio aprendizaje. ¡El objetivo es que
            exploren, rían y se sorprendan mientras desarrollan habilidades del lenguaje!
            </p>
        </div>
      </div>

      <!-- BLOQUE 2 (imagen derecha) -->
      <div class="info-block reverse">
        <img src="imagenes/eventos/img3.jpeg" alt="Imagen info 2">
        <div class="text">
          <h3>Música y movimiento</h3>
          <p>Clases de música, ritmo y movimiento para fomentar expresión, coordinación y trabajo en grupo. 
            Un entorno lúdico y seguro para aprender. 
            La música inspira, conecta y emociona. En este espacio los niños descubren
            ritmos, melodías y movimientos que los invitan a expresarse con libertad.
            Siguiendo canciones, gestos y acciones coordinadas, fortalecen su motricidad,
            atención y memoria mientras disfrutan de una experiencia divertida e interactiva.
            Cada actividad está diseñada para que puedan explorar su voz, moverse con
            seguridad y sentir la alegría de aprender jugando. ¡Porque cuando la música suena,
            el aprendizaje también baila!
          </p>
        </div>
      </div>

      <!-- BLOQUE 3 (imagen izquierda) -->
      <div class="info-block">
        <img src="imagenes/eventos/img1.jpeg" alt="Imagen info 3">
        <div class="text">
          <h3>Arte y creatividad</h3>
          <p>Talleres artísticos con materiales diversos para que cada niño exprese su mundo interior 
            y desarrolle habilidades manuales y emocionales.
            Aquí los niños dan rienda suelta a su imaginación. A través de colores, formas
            y materiales variados, crean, descubren y se expresan libremente. Cada actividad
            artística fortalece sus habilidades motoras finas y potencia su pensamiento
            creativo, permitiéndoles transformar ideas en pequeñas obras llenas de
            emociones. Pintar, construir, dibujar y explorar es parte de un aprendizaje donde
            la creatividad es la protagonista… ¡y cada creación cuenta una historia única!
          </p>
        </div>
      </div>

      <!-- BLOQUE 4 (imagen derecha) -->
      <div class="info-block reverse">
        <img src="imagenes/eventos/img2.jpeg" alt="Imagen info 4">
        <div class="text">
          <h3>Juego al aire libre</h3>
          <p>Espacios pensados para la exploración en exteriores: motores, equilibrio, actividades grupales y contacto con la naturaleza.
              Los espacios al aire libre invitan a correr, saltar, explorar y sentir la naturaleza de cerca.
              Estas actividades fortalecen la motricidad gruesa, el equilibrio y la coordinación, mientras
              favorecen el trabajo en equipo y el respeto por el entorno. Cada salida al exterior se
              convierte en una aventura que impulsa la autonomía, la curiosidad y el bienestar físico
              de los niños en un entorno seguro y lleno de descubrimientos.
          </p>
        </div>
      </div>
    </div>
  </section>
</main>

<!-- FOOTER ancho y con estilo similar a la imagen de referencia -->
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-col">
      <h4>MÁS INFORMACIÓN:</h4>
      <div class="footer-links">
        <a href="#">Nuestra historia</a>
        <a href="#">Metodología</a>
        <a href="#">Currículo</a>
        <a href="#">Material educativo</a>
        <a href="#">Misión social</a>
        <a href="#">Frases educativas</a>
        <a href="#">Términos y condiciones</a>
        <a href="#">Política de privacidad</a>
      </div>
    </div>

    <div class="footer-col">
      <h4>ESCRÍBENOS:</h4>
      <p>soporte@sunshineacademic.com</p>
    </div>

    <div class="footer-col">
      <h4>SÍGUENOS:</h4>
      <div class="social-icons">
        <a href="#" aria-label="Facebook">f</a>
        <a href="#" aria-label="Instagram">ig</a>
      </div>
    </div>
  </div>

  <div class="copyright">Copyright © 2025 SunshineAcademic - Juegos y aprendizaje. Todos los derechos reservados.</div>
</footer>

<!-- ---------- JavaScript: Carrusel simple con flechas ---------- -->
<script>
  (function(){
    const track = document.getElementById('carousel-track');
    const left = document.getElementById('arrow-left');
    const right = document.getElementById('arrow-right');
    const viewport = document.getElementById('carousel-viewport');

    let idx = 0;
    // cantidad de tarjetas visibles depende del ancho; manejar avance por 1 tarjeta
    const items = track.children;
    const cardWidth = items[0] ? items[0].getBoundingClientRect().width + 14 : 300; // gap = 14px
    // función para actualizar transform
    function update(){
      const maxIndex = Math.max(0, items.length - Math.floor(viewport.offsetWidth / (cardWidth)));
      if(idx < 0) idx = 0;
      if(idx > maxIndex) idx = maxIndex;
      const x = - (idx * cardWidth);
      track.style.transform = 'translateX(' + x + 'px)';
    }

    // botones
    left.addEventListener('click', function(){ idx--; update(); });
    right.addEventListener('click', function(){ idx++; update(); });

    // recalcular en resize
    window.addEventListener('resize', function(){
      // recalcular ancho tarjeta por si cambia
      const newCardWidth = items[0] ? items[0].getBoundingClientRect().width + 14 : cardWidth;
      // tiny debounce
      setTimeout(update, 80);
    });

    // permite navegar con teclado (opcional)
    window.addEventListener('keydown', function(e){
      if(e.key === 'ArrowLeft') left.click();
      if(e.key === 'ArrowRight') right.click();
    });

    // init
    update();
  })();
</script>

</body>
</html>
