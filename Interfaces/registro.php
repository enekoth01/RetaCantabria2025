<?php
include_once '../Logica/funciones.php';

// Procesamiento del formulario de registro
// Se ejecuta cuando el usuario envía el formulario con el botón "registrar"
if (isset($_POST['registrar']))
{
    // Obtención de datos del formulario
    $nombre  =  $_POST['nombre'];
    $email     = $_POST['email'];
    $password     = $_POST['password'];
    $password2 = $_POST['password2'];
    $rol = $_POST['rol'];
    
    // Validación de contraseñas
    if($password==$password2)
    {
      try
      {
        // Registro del usuario en la base de datos
        if(registrarUsuario($nombre, $password, $email, $rol))
        {
            // Crear notificación de bienvenida
            $usuario = $_POST['nombre'];
            $mensaje = "Bienvenido a la plataforma, $nombre, la administracion revisara
             tu cuenta en las proximas 48 H para asegurar su permanencia.";
            crearnotificacion($usuario, $mensaje);
            
            // Redirigir al login tras registro exitoso
            header("Location: login.php");
            exit;
        }
          
      }catch(Exception $e)
      {
        // Error al registrar (usuario ya existente, etc.)
        $error = "El usuario $nombre ya está registrado<br/>{$e->getMessage()}";
      }
        
    }
    else
        // Contraseñas no coinciden
        $error = "Las contraseñas no coinciden";
}
 
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Registro</title>
    <link rel="stylesheet" href="../Estilo/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

  </head>

  <body class="registro">

    <!-- Mensajes de aviso o error -->
    <?php if(isset($mensaje)) echo "<div class='aviso-linea'>$mensaje</div>"; ?>
    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
    
<nav class="bigform2">
    <!--Formulario de login -->
    <form class="form1" action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>' method='post'>
    <p class="title2">| Registro de usuarios</p>
    <br>
      <label for="usuario" class="text1">Introduce tu nombre completo:</label>
      <br>
    <input placeholder="'John Doe'" class="username input" type="text" name="nombre" required autofocus />
    <br><br>
    <label for="email" class="text1">Introduce tu correo electronico:</label>
      <br>
      <input placeholder="'correo@ejemplo.com'" class="username input" type="text" name="email" required autofocus />
     <br><br>
      <label for="password" class="text1">Introduce tu Contraseña:</label>
      <br>
      <div class="passwords-container">
        <input placeholder="******" class="passwordres input" type="password" name="password" required/>
        <input placeholder="Repite la Contraseña" class="passwordres input" type="password" name="password2" required/>
      </div>
    <br>

      <br>
      <label class="text2">--- Registrarse como ---</label>
      <br>
    <div class="select-inputs">
    <label class="select">
        <input type="radio" name="rol" value="alumno" checked>
        <span class="name">Alumno</span>
    </label>
   
    <label class="select">
        <input type="radio" name="rol" value="visitante">
        <span class="name">Visitante</span>
    </label>
    </div>
    <br>
<button class="boton" type="submit" name="registrar">
    Registrarse
    <div class="arrow-wrapper">
        <div class="arrow"></div>

    </div>
</button>

</form>  
  </body>
</html>