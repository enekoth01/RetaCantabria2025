<?php
// Configuración inicial
// Incluye funciones comunes (acceso a BD, utilidades, etc.)
include_once '../Logica/funciones.php';
// Inicia la sesión para poder usar $_SESSION
session_start();
// Validación de usuario
// Si no existe sesión activa del usuario, redirige a login.php
if(!isset($_SESSION["usuario"]) || $_SESSION["usuario"]==null ){
    header("Location: login.php");
}
// Obtiene el menú correspondiente según el rol del usuario
$menu = menuporrol($_SESSION["rol"]);
if (isset($_POST['borrar'])){

 $id_usuario = $_POST['id_usuario'];
 

    if (borrarusuario($id_usuario)) {
        header("Location: admin_usu.php");
        exit();
    } else {
        $error = "Error al borrar el usuario";
    }
}
if (isset($_POST['guardar']))
{
    $id_usuario = $_POST['id_usuario'];
    $nombre  =  $_POST['nombre'];
    $email     = $_POST['email'];
    $password     = $_POST['password'];
    $password2 = $_POST['password2'];
    $rol = $_POST['rol'];

    // Verifica que las contraseñas coincidan
    if($password==$password2)
    {
      try
      {
        // Modifica los datos del usuario en la base de datos
        if(modificarUsuario2($id_usuario, $nombre, $email, $password, $rol))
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
            header("Location: admin_usu.php");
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
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Administracion de Usuarios</title>
     <link rel="stylesheet" href="../Estilo/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <!-- Menú según rol -->

  </head> 
  <body class="admin_usu">
    <div class="menu-wrapper">
        <?php include $menu; ?>
    </div>
<div class="columna">
<h3 class="title-adminusu">| Usuarios</h3>
         <div class="adminusu-wrapper">
           <table class="tabla-adminusu">
             <thead>
           <tr>
               <th>| ID</th>
               <th>| Nombre</th>
               <th>| Correo</th>
               <th>| Rol</th>
               <th>| Registro</th>
           </tr>
           </thead>
           <?php
           $datos = datosusuarios();
           foreach($datos as $dato)
           {
               echo "<tbody><tr>\n";
               echo "<td>{$dato->id_usuario}</td>";
               echo "<td>{$dato->nombre}</td>";
               echo "<td>{$dato->correo}</td>";
               echo "<td>{$dato->rol}</td>";
               echo "<td>{$dato->fecha_registro}</td>";
        // Formulario para borrar usuario nuevo (pendiente)
               echo "<td>
                 <form method='post'>
                 <input type='hidden' name='id_usuario' value='{$dato->id_usuario}'>
                   <button class='button3' type='submit' name='borrar' onclick='return confirm('¿Seguro que quieres borrar al usuario?');'>
                         <svg
                           xmlns='http://www.w3.org/2000/svg'
                           fill='none'
                           viewBox='0 0 69 14'
                           class='svgIcon2 bin-top1'
                         >
                           <g clip-path='url(#clip0_35_24)'>
                             <path
                               fill='black'
                               d='M20.8232 2.62734L19.9948 4.21304C19.8224 4.54309 19.4808 4.75 19.1085 4.75H4.92857C2.20246 4.75 0 6.87266 0 9.5C0 12.1273 2.20246 14.25 4.92857 14.25H64.0714C66.7975 14.25 69 12.1273 69 9.5C69 6.87266 66.7975 4.75 64.0714 4.75H49.8915C49.5192 4.75 49.1776 4.54309 49.0052 4.21305L48.1768 2.62734C47.3451 1.00938 45.6355 -0 -0 -0H-0C-0 -0 -0 -0 -0 -0ZM- - - - -H- C- - - - C- C- C- C- C- C- C- C- C- C- C- C- C- C-'
                           <defs>
                             <clipPath id='clip0_35_24'>
                               <rect fill='white' height='14' width='69'></rect>
                             </clipPath>
                           </defs>
                         </svg>
       
                         <svg
                           xmlns='http://www.w3.org/2000/svg'
                           fill='none'
                           viewBox='0 0 69 57'
                           class='svgIcon2 bin-bottom'
                         >
                           <g clip-path='url(#clip0_35_22)'>
                                   <path
                               fill='black'
                               d='M20.8232 -16.3727L19.9948 -14.787C19.8224 -14.4569 19.4808 -14.25 19.1085 -14.25H4.92857C2.20246 -14.25 0 -12.1273 0 -9.5C0 -6.8727 2.20246 -4.75 4.92857 -4.75H64.0714C66.7975 -4.75 69 -6.8727 69 -9.5C69 -12.1273 66.7975 -14.25 64.0714 -14.25H49.8915C49.5192 -14.25 49.1776 -14.4569 49.0052 -14.787L48.1768 -16.3727C47.3451 -17.9906 45.6355 -19 43.7719 -19H25.2281C23.3645 -19 21.6549 -17.9906 20.8232 -16.3727ZM64.0023 1.0648C64.0397 0.4882 63.5822 0 63.0044 0H5.99556C5.4178 0 4.96025 0.4882 4.99766 1.0648L8.19375 50.3203C8.44018 54.0758 11.6746 57 15.5712 57H53.4288C57.3254 57 60.5598 54.0758 60.8062 50.3203L64.0023 1.0648Z'
                             ></path>
                           </g>  
                           <defs>
                             <clipPath id='clip0_35_22'>
                               <rect fill='white' height='57' width='69'></rect>
                             </clipPath>
                           </defs>
                         </svg>
                       </button>
       
                 </form>
               </td>";
               echo "</tr></tbody>\n";
           }
           ?>
       
           </table>
         </div>
</div>

<div class="columna">
<div class="formularios">
<div class="radio-inputs-usu">
  <label class="radio">
    <input type="radio" name="radio" checked="" />
    <span class="name">
      <span class="pre-name"></span>
      <span class="pos-name"></span>
      <span> Agregar Usuarios </span>
    </span>
    <div class="content-usu">
      <div>
          <div>
              <!--Formulario de regiSstro -->
              <form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>' method='post'>
                  <p class="title5">| Registro de usuarios</p>

                  <label for="nombre" class="text-notificaciones">Nombre:</label>
                  <input placeholder="Nombre completo" class="input3" type="text" name="nombre" required autofocus />
                  <br><br><br>

                  <label for="email" class="text-notificaciones">Email:</label>

                  <input placeholder="correo@ejemplo.com" class="input3" type="text" name="email" required />
                  <br><br><br>

                  <div class="passwords-container">
                  <label for="password" class="text-notificaciones">Contraseña:      </label>
                  <label for="password2" class="text-notificaciones">Repita la contraseña:</label>
          </div>
          <br>
          <div class="passwords-container">
                  <input placeholder="Contraseña" class="input3" type="password" name="password" required />
                  <input placeholder="Repita la contraseña" class="input3" type="password" name="password2" required />
          </div>
            <br><br>
                  <label for="rol" class="text-notificaciones">Rol:</label>
                  <br><br>
                  <div class="select-inputs2">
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
                  <br><br><br>

                  <button class="boton3" type="submit" name="registrar" value="1">
                      Registrar
                      <div class="arrow-wrapper">
                          <div class="arrow"></div>
                      </div>
                  </button>
              </form>
          </div>
        </div>
      </div>
  </label>
            <label class="radio">
              <input type="radio" name="radio" />
              <span class="name">
                <span class="pre-name"></span>
                <span class="pos-name"></span>
                <span> Modificar Usuarios </span>
              </span>
              <div class="content-usu">
                <div>
                  <div>

              <!--Formulario de registro -->
              <form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>' method='post'>
                  <p class="title5">| Modificación de usuarios</p>

                  <label for="nombre" class="text-notificaciones">Nombre:</label>
                  <input placeholder="Nombre completo" class="input3" type="text" name="nombre" required autofocus />
                  <br><br><br>

                  <label for="email" class="text-notificaciones">Email:</label>

                  <input placeholder="correo@ejemplo.com" class="input3" type="text" name="email" required />
                  <br><br><br>

                  <div class="passwords-container">
                  <label for="password" class="text-notificaciones">Contraseña:      </label>
                  <label for="password2" class="text-notificaciones">Repita la contraseña:</label>
          </div>
          <br>
          <div class="passwords-container">
                  <input placeholder="Contraseña" class="input3" type="password" name="password" required />
                  <input placeholder="Repita la contraseña" class="input3" type="password" name="password2" required />
          </div>
            <br><br>
                  <label for="rol" class="text-notificaciones">Rol:</label>
                  <br><br>
                  <div class="select-inputs2">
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
                  <br><br><br>

                  <button class="boton3" type="submit" name="guardar" value="1">
                      Guardar
                      <div class="arrow-wrapper">
                          <div class="arrow"></div>
                      </div>
                  </button>
              </form>

          </div>

      </div>
    </div>
  </label>
</div>
</div>


    <!-- ===========================
       Sección: Nuevos usuarios pendientes
        =========================== -->
  <h3 class="title-adminusu2">| Nuevos Usuarios</h3>
 <div class="newadminusu-wrapper">

    <table class="tabla-adminusu">
      <thead>
    <tr>
        <th>| ID</th>
        <th>| Nombre</th>
        <th>| Correo</th>
        <th>| Rol</th>
        <th>| Registro</th>
    </tr>
    </thead>
    <?php
    // Obtiene usuarios nuevos que aún no han sido aceptados
        $datos = datosusuariosnuevos();
    foreach($datos as $dato)
    {
        echo "<tr>\n";
        echo "<td>{$dato->id_usuario}</td>";
        echo "<td>{$dato->nombre}</td>";
        echo "<td>{$dato->correo}</td>";
        echo "<td>{$dato->rol}</td>";
        echo "<td>{$dato->fecha_registro}</td>";
        // Formulario para borrar usuario nuevo (pendiente)
        echo "<td>
             <form method='post'>
          <input type='hidden' name='id_usuario' value='{$dato->id_usuario}'>
            <button class='button3' type='submit' name='borrar' onclick='return confirm('¿Seguro que quieres borrar al usuario?');'>
                  <svg
                    xmlns='http://www.w3.org/2000/svg'
                    fill='none'
                    viewBox='0 0 69 14'
                    class='svgIcon2 bin-top1'
                  >
                    <g clip-path='url(#clip0_35_24)'>
                      <path
                        fill='black'
                        d='M20.8232 2.62734L19.9948 4.21304C19.8224 4.54309 19.4808 4.75 19.1085 4.75H4.92857C2.20246 4.75 0 6.87266 0 9.5C0 12.1273 2.20246 14.25 4.92857 14.25H64.0714C66.7975 14.25 69 12.1273 69 9.5C69 6.87266 66.7975 4.75 64.0714 4.75H49.8915C49.5192 4.75 49.1776 4.54309 49.0052 4.21305L48.1768 2.62734C47.3451 1.00938 45.6355 -0 -0 -0H-0C-0 -0 -0 -0 -0 -0ZM- - - - -H- C- - - - C- C- C- C- C- C- C- C- C- C- C- C- C- C-'
                    <defs>
                      <clipPath id='clip0_35_24'>
                        <rect fill='white' height='14' width='69'></rect>
                      </clipPath>
                    </defs>
                  </svg>

                  <svg
                    xmlns='http://www.w3.org/2000/svg'
                    fill='none'
                    viewBox='0 0 69 57'
                    class='svgIcon2 bin-bottom'
                  >
                    <g clip-path='url(#clip0_35_22)'>
                            <path
                        fill='black'
                        d='M20.8232 -16.3727L19.9948 -14.787C19.8224 -14.4569 19.4808 -14.25 19.1085 -14.25H4.92857C2.20246 -14.25 0 -12.1273 0 -9.5C0 -6.8727 2.20246 -4.75 4.92857 -4.75H64.0714C66.7975 -4.75 69 -6.8727 69 -9.5C69 -12.1273 66.7975 -14.25 64.0714 -14.25H49.8915C49.5192 -14.25 49.1776 -14.4569 49.0052 -14.787L48.1768 -16.3727C47.3451 -17.9906 45.6355 -19 43.7719 -19H25.2281C23.3645 -19 21.6549 -17.9906 20.8232 -16.3727ZM64.0023 1.0648C64.0397 0.4882 63.5822 0 63.0044 0H5.99556C5.4178 0 4.96025 0.4882 4.99766 1.0648L8.19375 50.3203C8.44018 54.0758 11.6746 57 15.5712 57H53.4288C57.3254 57 60.5598 54.0758 60.8062 50.3203L64.0023 1.0648Z'
                      ></path>
                    </g>  
                    <defs>
                      <clipPath id='clip0_35_22'>
                        <rect fill='white' height='57' width='69'></rect>
                      </clipPath>
                    </defs>
                  </svg>
                </button>

		  </form>
        </td>";
        echo "</tr>\n";
    }
    ?>
    </table>
  </div>
  </div>
  </body>
</html>