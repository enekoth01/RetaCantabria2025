<?php

// Configuración inicial y sesión
// Incluye funciones comunes (acceso a BD, utilidades)
include_once '../Logica/funciones.php';

// Inicia sesión
session_start();

// Validación de usuario
// Si no hay sesión activa, redirige al login
if(!isset($_SESSION["usuario"]) || $_SESSION["usuario"]==null ){
    header("Location: login.php");

}

// Variables principales
// Clase actual pasada por GET


$clase = $_GET['clase'] ?? $_POST['clase'] ?? null;

// Menú según rol
$menu = menuporrol($_SESSION["rol"]);

// Determina si se está en modo "agregar material"
$agregar = isset($_GET['agregar']) || isset($_POST['agregar']);



// Procesamiento del formulario de agregar material
  if (isset($_POST['guardar_material']))
{
    $clase = $_POST['clase'];
    $nombre  =  $_POST['nombre'];             // Nombre del material
    $descripcion     = $_POST['descripcion']; // Descripción del material
    $cantidad     = $_POST['cantidad'];       // Cantidad a agregar
    
      try
      {
        // Llama a la función que agrega el material a la base de datos
        if(agregarMaterial($clase, $nombre, $descripcion, $cantidad))
        {
          $clase = $_POST['clase'];
            // Redirige a la misma página para refrescar la lista
            header("Location: materiales.php?clase=" . urlencode($clase));
        }
          
      }catch(Exception $e)
      {
        // Captura errores al agregar el material
        $error = "Error al agregar el material<br/>{$e->getMessage()}";
      }
        
    
}

?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Inventario de Materiales</title>
    <link rel="stylesheet" href="../Estilo/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <!-- Menú según rol -->

  </head>
  <body class="materiales">

  <div class="menu-wrapper">
        <?php include $menu; ?>
    </div>
    <!--Título de la sección -->
    
    <div class="columna">
        <h3 class="title-adminusu">| <?php echo "Materiales necesarios de $clase"; ?></h3>
         <div class="adminusu-wrapper">
           <table class="tabla-adminusu">
          <thead>
           <tr>
              <th>Nombre</th> 
              <th>Descripción</th>
              <th>Cantidad</th>
            </tr>
          </thead>

<?php

    // Obtiene los materiales de la clase actual y genera filas
    $datos = datosmateriales($clase);
    foreach($datos as $dato)
    {
      echo "<tbody><tr>\n";
        echo "<td>{$dato->nombre}</td>";
        echo "<td>{$dato->descripcion}</td>";
        echo "<td>{$dato->cantidad}</td>";
        echo "</tr></tbody>\n";
    }

    ?>
    </table>
  </div>
<br>

      <!-- Botón de agregar material y enlace de regreso -->
      <?php
      if("{$_SESSION['rol']}"=="maestro") : ?>
      <form action="" method="get">
      <input type="hidden" name="clase" value="<?php echo $clase; ?>">
        <button class="boton4" type="submit" name="agregar" value="1" method="get">
       + Agregar Material
    </button>
      </form>
    <?php endif; ?>
    </div>
    <div class="columna">
    <!-- Formulario de agregar material (solo visible si $agregar es true) -->
    <?php if($agregar) : ?>
      <div class="form-material">
      <form class="" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
      <input type="hidden" name="clase" value="<?php echo $clase; ?>">

    <p class="title4">| Agregar Material</p>

    <label for="nombre" class="text-notificaciones">Nombre:</label>
    <br><br>
    <input placeholder="Nombre del material"
           class="username input2"
           type="text"
           id="nombre"
           name="nombre"
           required
           autofocus />
    <br><br>

    <label for="descripcion" class="text-notificaciones">Descripción:</label>
    <br><br>
    <input placeholder="Descripción del material"
           class="username input2"
           type="text"
           id="descripcion"
           name="descripcion"
           required />
    <br><br>

    <label for="cantidad" class="text-notificaciones">Cantidad:</label>
    <br><br>
    <input placeholder="Cantidad"
           class="username input2"
           type="number"
           id="cantidad"
           name="cantidad"
           required />
    <br><br><br>
    <input type="hidden" name="clase" value="<?php echo $clase; ?>">

    <button class="boton2" type="submit" name="guardar_material" value="1">
        Guardar Material
        <div class="arrow-wrapper">
            <div class="arrow"></div>
        </div>
    </button>
</form>
    </div>

    <?php endif; ?>  
    </div>



    <br>




</body>
</html>