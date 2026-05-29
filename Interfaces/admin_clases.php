<?php
// Incluye el archivo de funciones comunes (acceso a BD, utilidades, etc.)
include_once '../Logica/funciones.php';

// Inicia la sesión para poder usar $_SESSION
session_start();

// Verifica si el usuario NO está autenticado
// Si no existe la sesión o es nula, redirige al login
if(!isset($_SESSION["usuario"]) || $_SESSION["usuario"]==null ){
    header("Location: login.php");

}

// Obtiene el menú correspondiente según el rol del usuario
$menu = menuporrol($_SESSION["rol"]);
$usuario = ($_SESSION["usuario"]);

if (!isset($nueva_clase)){
    $nueva_clase = null;
}
if (!isset($clase)){
    $clase = null;
}
if (!isset($id)){
    $id = null;
}

// Verifica si se ha pulsado el botón "Modificar" (envío por GET)
if (isset($_GET['modificar'])){
    // Obtiene el ID de la clase seleccionada desde el formulario
    $id = $_GET['id_clase'];
    // Obtiene los datos de la clase seleccionada
    $claseselect = claseselecionada($id);
    // Si la clase existe, guarda el objeto en $clase y muestra sus datos
    if (!empty($claseselect)){
    $clase = $claseselect[0];

    }
}



if (isset($_POST['guardar'])) {

    $id = $_POST['id_clase'];
    $nombre = $_POST['nombre'];
    $profesor = $_POST['profesor'];
    $horario = $_POST['horario'];

    if (modificarclase($id, $nombre, $profesor, $horario)) {
        $mensaje = "Clase modificada correctamente.";
        $clase = claseselecionada($id)[0]; // refrescar datos
    } else {
        $error = "Error al modificar la clase.";
    }
}
if (isset($_GET['nueva_clase'])) $nueva_clase = true;

if (isset($_POST['crear'])) {

    $nombre = $_POST['nombre'];
    $profesor = $_POST['profesor'];
    $horario = $_POST['horario'];

    if (crearclase($nombre, $profesor, $horario)) {
        $mensaje = "Clase creada correctamente.";
    } else {
        $error = "Error al crear la clase.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Administracion de Clases </title>
    <link rel="stylesheet" href="../Estilo/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  </head>
  <body class="adminclases">
    <div class="menu-wrapper">
        <?php include $menu; ?>
    </div>
<div class="columna">
    <h3 class="title-adminusu">| Clases</h3>
         <div class="adminusu-wrapper">
           <table class="tabla-adminusu">
             <thead>
           <tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Profesor</th>
    <th>Horario</th>
    <th>Grupos</th>
</tr>
</thead>
<?php

// Obtiene todas las clases y genera filas de la tabla
$datos = datosclases();

foreach ($datos as $dato) {
    echo "<tbody><tr>";
    echo "<td class='id'>{$dato->id_clase}</td>";
    echo "<td>{$dato->nombre}</td>";
    echo "<td>{$dato->profesor}</td>";
    echo "<td>{$dato->horario}</td>";
    echo "<td>{$dato->grupo}</td>";
    echo "</tr></tbody>";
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
      <span> Modificar Clases </span>
    </span>
    <div class="content-usu">
      <div>
          <div>
              <!--Formulario de regiSstro -->


                <form action="" method="get">
                <p class="title5">| Modificar Clases</p>
                        <select name="id_clase" class="select-clase" required>
                        <option value="">Seleccione una clase</option>
                        <?php

                        // Rellena el select con todos los IDs de clase

                        $datos = datosclases();
                        foreach ($datos as $dato) {
                            echo "<option value='{$dato->id_clase}'>{$dato->nombre}</option>";
                        }
                        ?>
                        </select>
                        <button class="boton3" type="submit" name="modificar">
                                
                                <div class="arrow-wrapper">
                                    <div class="arrow"></div>
                                </div>
                            </button>
                    </form>
                    <?php if ($id): ?>

                        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">

                                    <p class="title5">| Editar clase</p>

                                    <input type="hidden" name="id_clase" value="<?php echo $clase->id_clase ?>">

                                    <!-- Nombre de la clase -->
                                    <label class="text-notificaciones">Clase:</label>
                                    <input 
                                        class="input3"
                                        type="text"
                                        name="nombre"
                                        placeholder="<?php echo $clase->nombre ?>"
                                        value="<?php echo $clase->nombre ?>"
                                        required
                                    />
                                    <br><br><br>

                                    <!-- Horario -->
                                    <label class="text-notificaciones">Horario:</label>
                                    <input 
                                        class="input3"
                                        type="text"
                                        name="horario"
                                        placeholder="<?php echo $clase->horario ?>"
                                        value="<?php echo $clase->horario ?>"
                                        required
                                    />
                                    <br><br><br>

                                    <!-- Profesor -->
                                    <label class="text-notificaciones">Profesor:</label>
                                    <br><br>
                                    <select name="profesor" class="input3" required>
                                        <?php
                                            $profesores = datosprofesores();
                                            foreach ($profesores as $prof) {
                                                $selected = ($prof->nombre == $clase->profesor) ? 'selected' : '';
                                                echo "<option value='{$prof->id_usuario}' $selected>{$prof->nombre}</option>";
                                            }
                                        ?>
                                    </select>
                                    <br><br><br>

                                    <!-- Grupos -->
                                     
                                    <label class="text-notificaciones">Grupos:</label>
                                    <br><br>
                                    <div class="adminusu-wrapper">
                                    <table class="tabla-grupos">
                                        <thead>
                                        <tr>
                                            <th>Grupo</th>
                                            <th>Alumnos</th>
                                        </tr>
                                        </thead>

                                        <?php
                                            $datos = datosgrupo($usuario, $clase->nombre);
                                            $grupo_actual = "";

                                            foreach ($datos as $dato) {

                                                if ($grupo_actual !== $dato->grupo) {

                                                    if ($grupo_actual !== "") {
                                                        echo "</td></tr>";
                                                    }

                                                    echo "<tbody><tr>";
                                                    echo "<td>{$dato->grupo}</td>";
                                                    echo "<td>";
                                                    $grupo_actual = $dato->grupo;
                                                }

                                                echo "<a href='notas.php?alumno={$dato->alumno}&clase={$dato->clase}'>
                                                        {$dato->alumno}
                                                    </a><br>";
                                            }

                                            if ($grupo_actual !== "") {
                                                echo "</td></tr></tbody>";
                                            }
                                        ?>
                                    </table>
                                        </div>

                                    <br>
                                    <a href="grupos.php?clase=<?php echo $clase->nombre ?>" class="text-notificaciones">
                                        Modificar grupos ->
                                    </a>

                                    <br><br><br>

                                    <!-- Botón -->
                                    <button class="boton3" type="submit" name="guardar">
                                        Guardar cambios
                                        <div class="arrow-wrapper">
                                            <div class="arrow"></div>
                                        </div>
                                    </button>

                                    </form>

                        <?php endif; ?>
                                
                                </div>
                                </div>
                            </div>
                        </label>
        <label class="radio">
              <input type="radio" name="radio" />
              <span class="name">
                <span class="pre-name"></span>
                <span class="pos-name"></span>
                <span> Crear Clase </span>
              </span>
              <div class="content-usu">
                <div>
                  <div>
                  <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">

                    <p class="title5">| Crear clase</p>

                    <!-- Nombre de la clase -->
                    <label class="text-notificaciones">Nombre de la clase:</label>
                    <input 
                        class="input3"
                        type="text"
                        name="nombre"
                        placeholder="Escribe el nombre"
                        required
                    />
                    <br><br><br>

                    <!-- Profesor -->
                    <label class="text-notificaciones">Profesor:</label>
                    <br><br>
                    <select name="profesor" class="input3" required>
                        <?php
                            $profesores = datosprofesores();
                            foreach ($profesores as $prof) {
                                echo "<option value='{$prof->id_usuario}'>{$prof->nombre}</option>";
                            }
                        ?>
                    </select>
                    <br><br><br>

                    <!-- Horario -->
                    <label class="text-notificaciones">Horario:</label>
                    <input 
                        class="input3"
                        type="text"
                        name="horario"
                        placeholder="Día, hora-hora"
                        required
                    />
                    <br><br><br>

                    <!-- Botón -->
                    <button class="boton3" type="submit" name="crear">
                        Guardar clase
                        <div class="arrow-wrapper">
                            <div class="arrow"></div>
                        </div>
                    </button>

                    </form>
    </div>
    </div>
</label>
 
</div>
    </body>   
</html>