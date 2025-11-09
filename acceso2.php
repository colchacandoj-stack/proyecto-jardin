<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acceso Inicial 2</title>
  <link rel="stylesheet" href="acceso2.css"> <!-- Aquí llamamos al CSS -->

</head>

 <!-- BARRA DE MENÚ (IGUALITA A CONTACTO.PHP) -->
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

<body>
    <div class="login-container">
  <h2>Acceso a Plataforma de Docentes</h2>
    <h3>Ingrese Credenciales<h3>
  <form action="verificar-docentes.php" method="POST">
    <input type="hidden" name="curso" value="2">
    
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" required><br><br>

    <label for="apellido">Apellido:</label>
    <input type="text" name="apellido" required><br><br>

    <button type="submit">Ingresar</button>
  </form>
</div>
</body>
</html>
