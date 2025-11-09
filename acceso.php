<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Acceso Estudiantes</title>
  <link rel="stylesheet" href="acceso.css"> <!-- Archivo CSS -->
</head>
<body>
  <!-- ======= BARRA DE MENÚ SUPERIOR ======= -->
  <header class="navbar">
    <a href="index1.html" class="logo">
  <img src="imagenes/logo1.jpg" alt="Logo Happy Growing" class="logo-img">
  <span class="brand">HAPPY GROWING</span>
</a>

    <nav class="menu">
      <a href="index1.html" rel="noopener noreferrer">
        <img src="imagenes/iniciar-sesion.png" alt="CONTACTO" width="30" height="24" class="d-inline-block align-text-top"> INICIO</a>
      <a href="contacto.php" rel="noopener noreferrer">
      <img src="imagenes/datos-de-contacto.png" alt="CONTACTO" width="30" height="24" class="d-inline-block align-text-top"> CONTACTO</a>
    </nav>
  </header>

  <!-- ======= CONTENIDO PRINCIPAL ======= -->
  <main>
    <h1 class="titulo-bienvenida">Bienvenido Estudiante</h1>

    <div class="login-container">
      <h2>Acceso a Plataforma de Estudiantes</h2>
      <h3>Ingrese sus datos para continuar</h3>

      <?php
      // Capturamos el curso desde la URL (?curso=1 o ?curso=2)
      $curso = isset($_GET['curso']) ? $_GET['curso'] : '';
      ?>

      <form action="verificar.php" method="POST">
        <input type="hidden" name="curso" value="<?php echo $curso; ?>">

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" required>

        <label for="apellido">Apellido:</label>
        <input type="text" name="apellido" required>

        <button type="submit">Ingresar</button>
      </form>
    </div>
  </main>
</body>
</html>
