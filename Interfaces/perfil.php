<?php

// Inclusión de funciones y sesión
include_once '../Logica/funciones.php';
session_start();

// Validación de usuario
// Redirige al login si no hay sesión activa
if(!isset($_SESSION["usuario"]) || $_SESSION["usuario"]==null ){
    header("Location: login.php");
}

// Variables principales
$menu = menuporrol($_SESSION["rol"]); // Menú dinámico según rol
$usuario = $_SESSION['usuario'];     // Usuario actual

// Determina si se está en modo edición
$editar = isset($_GET['editar']) || isset($_POST['editar']);


// Procesamiento del formulario de edición
if (isset($_POST['guardar']))
{
    $id_usuario = $_POST['id_usuario'];
    $nombre  =  $_POST['nombre'];
    $email     = $_POST['email'];
    $password     = $_POST['password'];
    $password2 = $_POST['password2'];

        echo "id_usuario: " . $id_usuario . "<br>";
    echo "nombre: " . $nombre . "<br>";
    echo "email: " . $email . "<br>";
    echo "password: " . $password . "<br>";
    echo "password2: " . $password2 . "<br>";
    // Verifica que las contraseñas coincidan
    if($password==$password2)
    {
      try
      {
        // Modifica los datos del usuario en la base de datos
        if(modificarUsuario($id_usuario, $nombre, $email, $password))
        {
            // Limpia la sesión y redirige al login para reautenticación
            session_unset();
            header("Location: login.php");
        }
          
      }catch(Exception $e)
      {
        $error = "El usuario $nombre ya está registrado<br/>{$e->getMessage()}";
      }
        
    }
    else
        $error = "Las contraseñas no coinciden";
}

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
    <body class="perfil">
    <div class="menu-wrapper">
        <?php include $menu; ?>
    </div>

    <?php

    // Mostrar datos del perfil
    $datos = datosperfil($_SESSION['usuario']);
    foreach($datos as $dato) :
    ?>
     <nav class="bigform">
    <form class="form2" action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>' method="<?= $editar ? 'post' : 'get' ?>">
    <p class="title">| Datos del <?php echo $_SESSION['rol']?></p>
    <br>
      <input type="hidden" name="id_usuario" value="<?= $dato->id_usuario ?>">
      <label for="inputname" class="text1">Nombre:</label>
      <br>
      <input type="text" name="nombre" class="username input" placeholder= "<?php echo $dato->nombre ?>" value= "<?= $dato->nombre ?>"
     <?= $editar ? "" : "disabled" ?> >
     <br>

      <label for="inputEmail" class="text1">Email:</label>
      <br>
      <input type="text" name="email" class="email input" placeholder="<?php echo $dato->email ?>" value= "<?= $dato->email ?>"
     <?= $editar ? "" : "disabled" ?> >
      <br>
      <label for="inputPassword" class="text1">Contraseña:</label>
      <br>
      <input type="password" name="password" class="psswd input" placeholder="******"
     <?= $editar ? "" : "disabled" ?> >

      

      <?php if (!$editar): ?>
        <p class="text1">Usted se unio en: <?php echo $dato->fecha_registro ?> </p>
        <button class="boton" type="submit" name="editar" value="1">
                Editar
            <div class="arrow-wrapper">
                <div class="arrow"></div>
            </div>
        </button>
        <!-- Botón para pasar a modo edición -->
        <?php else: ?>

        <!-- Campos y botón para guardar cambios -->
        <input type="hidden" name="editar" value="1">
        <input type="hidden" name="id_usuario" value="<?= $dato->id_usuario ?>">
        <br>
        <label for="inputPassword" class="text1">Repita la contraseña</label>
        <br>
        <input type="password" name="password2" class="psswd input" placeholder="Repita la contraseña" required>
        <p class="text1">Usted se unio en: <?php echo $dato->fecha_registro ?> </p>
         <button class="boton" type="submit" name="guardar" onclick="alert('Vuelve a iniciar conexion con las nuevas credenciales');">
                Guardar cambios
            <div class="arrow-wrapper">
                <div class="arrow"></div>
            </div>
        </button>
        
        <?php endif; ?>

        <!-- Información adicional -->
    </form>
    <?php endforeach; ?>

</body>
</html>