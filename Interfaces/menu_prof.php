<?php

// Inclusión de funciones comunes
// Se incluyen funciones generales (utilidades, manejo de sesión, conexión a BD)
include_once '../Logica/funciones.php';
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <link rel="stylesheet" href="../Estilo/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

  </head>
  <body>
    <!-- Menú principal para alumnos -->
      <input type="checkbox" id="menu" class="checkbox">
      <span class="button-menu profesor"></span>
      <p class="option nombre">Usuario: <br><?php echo $_SESSION['usuario']; ?></p>
      <button class="option option-a">
        <a href="notificaciones.php">| Mis Notificaciones</a>
      </button>
      <button class="option option-b">
        <a href="misclases_prof.php">| Mis Clases</a>
      </button>
      <button class="option option-c-prof">
        <a href="grupos.php">| Mis Grupos</a>
      </button>
      <button class="option option-d-prof">
        <a href="perfil.php">| Perfil</a>
      </button>

      <form action="logoff.php" method="post">
        <button type="submit" class="option option-d-logoff">
          Desconectar
        </button>
      </form>
</body>
</html>