<?php

// Inclusión de funciones y sesión
include_once '../Logica/funciones.php';
session_start();

// Validación de usuario
// Si no hay sesión activa, redirige al login
if(!isset($_SESSION["usuario"]) || $_SESSION["usuario"]==null ){
    header("Location: login.php");

}

// Variables de alumno y clase
// Se toman de GET si existen, o de la sesión si ya fueron definidas
$alumno = $_GET['alumno'] ?? null;
$clase  = $_GET['clase'] ?? $_SESSION['clase'] ?? null;

// Si hay alumno y clase, se guardan en sesión
if ($alumno && $clase) {
    $_SESSION['alumno'] = $alumno;
    $_SESSION['clase'] = $clase;
}

// Menú dinámico según rol
$menu = menuporrol($_SESSION["rol"]);

// Determina si se está en modo "agregar tarea"
$agregar = isset($_GET['agregar']);

// Procesamiento del formulario para agregar tarea
  if (isset($_POST['agregar_tarea'])){

    $clase  =  $_POST['clase'];
    $alumno     = $_POST['alumno'];
    $nombre  =  $_POST['tarea'];
    $nota     = $_POST['nota'];

    // Llama a la función que agrega la tarea
    if(agregartarea($clase, $alumno, $nombre, $nota))
        {
          // Crea notificación al alumno
          $usuario = $alumno;
          $mensaje = "Se ha agregado una nueva tarea $nombre en la clase $clase con nota $nota.";
          crearnotificacion($usuario, $mensaje);

          // Redirige a la misma página para refrescar listado  
          header("Location: notas.php");  
          exit;
        }else{
            $error = "Error al agregar la nota";
        }
      }

?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mis Notas</title>
    <link rel="stylesheet" href="../Estilo/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <!-- Menú según rol -->

  </head>
  <body class="notas">

  <div class="menu-wrapper">
        <?php include $menu; ?>
    </div>
    <!--Título de la sección -->
    
    <div class="columna">
    <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'alumno') : ?>
        <h3 class="title-adminusu">| <?php echo "Mis Notas de $clase"; ?></h3>
         <div class="adminusu-wrapper">
           <table class="tabla-adminusu">
          <thead>
           <tr>
            <th>Titulo</th>
            <th>Fecha de entrega:</th>
            <th>Nota</th>
	</tr>
  </thead>


<?php

    // Obtiene las tareas del alumno en la clase seleccionada
    $datos = datostareas($alumno, $clase);
    foreach($datos as $dato)
    {
        echo "<tbody><tr>\n";
        echo "<td>{$dato->titulo}</td>";
        echo "<td>{$dato->fecha_entrega}</td>";
        echo "<td>{$dato->nota}</td>";
        echo "</tbody></tr>\n";
    }
    ?>
    </table>
    </div>
    <br>

    <?php endif; ?> 



    <!-- Botón para agregar tarea solo visible para maestro y administradores -->
    <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'maestro') : ?>
         <!-- Título de la sección -->

    <h3 class="title-adminusu">| <?php echo "Notas en $clase"; ?></h3>
         <div class="adminusu-wrapper">
           <table class="tabla-adminusu">
          <thead>
            <tr>
            <th>Titulo</th>
            <th>Fecha de entrega:</th>
            <th>Alumnos</th>
            </tr>
    </thead>

            <?php

            // Obtiene las tareas del alumno en la clase seleccionada
            $datos = datostareasprof($clase);
            foreach($datos as $dato)
            {
                echo "<tbody><tr>\n";
                echo "<td>{$dato->titulo}</td>";
                echo "<td>{$dato->fecha_entrega}</td>";
                echo "<td>{$dato->alumno}</td>";
                echo "</tr>\n";
            }
            ?>
            </table>
          </div>
            <br>
    <form action="notas.php" method="get">
        <button class="boton4"type="submit" name="agregar" value="1">+ Agregar Tarea</button>
    </form>
    <?php endif; ?> 
    <br>
    <br>
          </div>
          <div class="columna">


    <!-- Formulario de agregar tarea visible si se ha presionado -->
    <?php if($agregar) : ?>
      <div class="form-material">

      <form class="" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
    <p class="title4">| Agregar Tarea</p>

    <!-- Mantener clase -->
    <input type="hidden" name="clase" value="<?php echo htmlspecialchars($clase); ?>">
    

    <?php if(!$alumno) : ?>
    <label for="alumno" class="text-notificaciones">Alumno:</label>
    <br><br>
    <input
        placeholder="'John Doe' / 'correo@ejemplo.com'"
        class="username input2"
        type="text"
        id="alumno"
        name="alumno"
        required
        autofocus
    />
    <br><br>
    <?php else: ?>
      <input type="hidden" name="alumno" value="<?php echo htmlspecialchars($alumno); ?>">
  <?php endif; ?> 


    <label for="tarea" class="text-notificaciones">Tarea:</label>
    <br><br>
    <input
        placeholder="Nombre de la tarea"
        class="username input2"
        type="text"
        id="tarea"
        name="tarea"
        required
    />
    <br><br>

    <label for="nota" class="text-notificaciones">Nota:</label>
    <br><br>
    <input
        placeholder="Nota (opcional)"
        class="username input2"
        type="number"
        id="nota"
        name="nota"
        min="0"
        max="10"
    />
    <br><br><br>

    <button class="boton2" type="submit" name="agregar_tarea" value="1">
        Agregar Tarea
        <div class="arrow-wrapper">
            <div class="arrow"></div>
        </div>
    </button>
</form>

    </div>
    <?php endif; ?> 
    <br>
    </div>


</body>
</html>