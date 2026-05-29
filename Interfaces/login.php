<?php

// Configuración inicial
// Incluye funciones comunes (acceso a BD, utilidades)
include_once '../Logica/funciones.php';

// Login como visitante
// Si se accede con ?rol=visitante, se inicia una sesión temporal
if (isset($_GET['rol']) && $_GET['rol'] === 'visitante') {
    // Limpiar sesión anterior
    session_unset();
    session_destroy();
    session_start();

    // Se crea una sesión con rol "visitante"
    $_SESSION['usuario'] = "Visitante";
    $_SESSION['rol'] = "visitante";

    // Redirige al inicio
    header("Location: inicio.php");
    exit();
}

// Procesamiento del formulario de login
if (isset($_POST['login'])) {
    $usuario = $_POST['usuario']; // Usuario ingresado
    $password = $_POST['password']; // Contraseña ingresada
    $rol = $_POST['rol']; // Rol seleccionado en el formulario

    // Validación básica: campos vacíos
    if (empty($usuario) || empty($password))
        $error = "Debes introducir un nombre de usuario y una contraseña";
    else 
    {
        // Comprobamos las credenciales con la base de datos
        if(usuarioCorrecto($usuario, $password, $rol))
        {
            // Si son correctas, inicia sesión
            session_start();
            $_SESSION['usuario'] = $usuario;
            $_SESSION['rol'] = $rol;

            // Redirige al inicio
            header("Location: inicio.php");
        }
        else
        {
            // Si las credenciales no son válidas, se vuelven a pedir
            $error = "¡Usuario o contraseña no válidos!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login</title>
    <link rel="stylesheet" href="../Estilo/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  </head>

  <body class="login">
        
    <!--Mensaje de error-->
<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
<nav class="bigform">
    <!--Formulario de login -->
    <form class="form1" action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>' method='post'>
    <p class="title">| Bienvenido</p>
    <br><br>
      <label for="usuario" class="text1">Introduce tu nombre o email:</label>
      <br>
    <input placeholder="'John Doe' / 'correo@ejemplo.com'" class="username input" type="text" name="usuario" required autofocus />
    <br><br>
     <label for="password" class="text1">Introduce tu Contraseña:</label>
     <br>
    <input placeholder="'Contraseña1234'" class="password input" type="password" name="password" required/>
    <br>
      <br>
      <br>
      <br>
      <label class="text2">--- Acceder como ---</label>
      <br><br>
    <div class="select-inputs">
    <label class="select">
        <input type="radio" name="rol" value="alumno" checked>
        <span class="name">Alumno</span>
    </label>

    <label class="select">
        <input type="radio" name="rol" value="maestro">
        <span class="name">Maestro</span>
    </label>

    <label class="select">
        <input type="radio" name="rol" value="administrador">
        <span class="name">Administrador</span>
    </label>
   
    <label class="select">
        <input type="radio" name="rol" value="visitante">
        <span class="name">Visitante</span>
    </label>
    </div>
    <br>
<button class="boton" type="submit" name="login">
    Acceder
    <div class="arrow-wrapper">
        <div class="arrow"></div>
    </div>
</button>

</form>

    <!-- Opciones adicionales -->
    <p class="text3">¿Aún no tienes cuenta?  
    <a class="link1" href="registro.php">Registrarse</a> |
    <a class="link1" href="login.php?rol=visitante">Entrar como visitante</a>
    </p>
</nav>   
</body>
</html>