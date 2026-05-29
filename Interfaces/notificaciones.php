<?php

// Inclusión de funciones y sesión
include_once '../Logica/funciones.php';
session_start();

// Validación de sesión
// Si el usuario no está autenticado, se redirige al login
if(!isset($_SESSION["usuario"]) || $_SESSION["usuario"]==null ){
    header("Location: login.php");
}

// Menú dinámico según rol
$menu = menuporrol($_SESSION["rol"]);

// Creación de notificaciones (solo administradores)
// Se ejecuta cuando se envía el formulario "Crear Notificación"
if (isset($_POST['crear']) && isset($_POST['usuario']) && isset($_POST['mensaje'])) {
    $usuario = $_POST['usuario'];
    $mensaje = $_POST['mensaje'];

    if (crearnotificacion($usuario, $mensaje)) {
        header("Location: notificaciones.php");
        exit();
    } else {
        $error = "Error al crear la notificación";
    }
}

// Marcar notificación como leída
// Se ejecuta cuando el usuario pulsa "Marcar como Leída"
if (isset($_POST['leer'])){

        $mensaje = marcarleida($_POST['notificacion']);

        if ($mensaje){
        header("Location: notificaciones.php");
        exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Notificaciones</title>

     <link rel="stylesheet" href="../Estilo/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <!-- Menú según rol -->

  </head>
  <body class="notificaciones">
    <div class="menu-wrapper">
        <?php include $menu; ?>
    </div>

<!-- Listado de notificaciones  -->
  <div class="radio-inputs">
  <label class="radio">
    <input type="radio" name="radio" checked="" />
    <span class="name">
      <span class="pre-name"></span>
      <span class="pos-name"></span>
      <span> Recientes </span>
    </span>
    <div class="content">
        <div>
            <div>
                <table>
                    <thead>
                        <tr>
                        <th>| Mensaje</th>
                        <th>| Fecha</th>
                        <th class="estado">| Estado</th>
                        </tr>
                    </thead>
            <?php

                // Obtiene todas las notificaciones del usuario autenticado
                    $notificaciones = getnotificacionesnol($_SESSION['usuario']);
                    foreach($notificaciones as $notificacion)
                    {
                        echo "<tbody><tr>\n";
                        echo "<td>{$notificacion->mensaje}</td>";
                        echo "<td>{$notificacion->fecha}</td>";
                            if ($notificacion->leida == 1) {
                                $estado = "Leída";
                            } else {
                                $estado = "No Leída";
                            }
                            echo "<td class='estado'>{$estado}</td>";
                        echo "<td class='boton-leer'><form method='post'>
                            <input type='hidden' name='notificacion' value='{$notificacion->id}'>
                                <button type='submit' name='leer' value='1' class='Btn'>
                                <svg class='svgIcon' viewBox='0 0 52 52' height='1em' xmlns='http://www.w3.org/2000/svg'>
                                    <path fill='none' stroke='currentColor' stroke-width='5' d='M14 27 l10 10 l20 -20'></path>
                                </svg>
                                </button>
                        </form></td>";
                        echo "</tr></tbody>\n";
                    }
                    ?>
                </table>
            </div>
      </div>
    </div>
  </label>
  <label class="radio">
    <input type="radio" name="radio" />
    <span class="name">
      <span class="pre-name"></span>
      <span class="pos-name"></span>
      <span> Todas las notificaciones </span>
    </span>
    <div class="content">
      <div>
        <div>
            <table>
                 <thead>
                    <tr>
                    <th>| Mensaje</th>
                    <th>| Fecha</th>
                    <th class="estado">| Estado</th>
                    </tr>
                </thead>
        <?php
          // Obtiene todas las notificaciones del usuario autenticado
              $notificaciones = getnotificaciones($_SESSION['usuario']);
           
              foreach($notificaciones as $notificacion)
              {
                  echo "<tbody><tr>\n";
                  echo "<td>{$notificacion->mensaje}</td>";
                  echo "<td>{$notificacion->fecha}</td>";
                  if ($notificacion->leida == 1) {
                      $estado = "Leída";
                  } else {
                      $estado = "No Leída";
                  }
                  echo "<td class='estado'>{$estado}</td>";
                  echo "</tr></tbody>\n";
              }
              ?>
              </table>
        </div>
      </div>
    </div>
  </label>

</div>


    <!-- Formulario para crear notificaciones, visible solo para administradores -->
    <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'administrador') : ?>
        <div class="form-noti">
    <!--Formulario de login -->
                <form class="" action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>' method='post'>
                <p class="title4">| Crear Notificación</p>
                <label for="usuario" class="text-notificaciones">Introduce el usuario:</label>
                <br><br>
                <input placeholder="'John Doe' / 'correo@ejemplo.com'" class="username input2" type="text" name="usuario" required autofocus />
                <br><br>

                <label for="mensaje" class="text-notificaciones">Introduce el mensaje:</label>
                <br><br>
                <input placeholder="*Mensaje*" class="username input2" type="text" name="mensaje" required autofocus />
                <br><br><br>
                <button class="boton2" type="submit" name="crear" value="1">
                Mandar Notificación
                <div class="arrow-wrapper">
                    <div class="arrow"></div>

                </div>
            </button>
            </form>
        </div>
    <?php endif; ?>

</body>
</html>





































