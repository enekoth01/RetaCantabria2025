<?php
// Configuración inicial
// Incluye funciones comunes (acceso a BD, utilidades, notificaciones)

include_once '../Logica/funciones.php';

// Inicia sesión para poder usar $_SESSION
session_start();

// Validación de usuario
// Si no existe sesión activa, redirige al login
if(!isset($_SESSION["usuario"]) || $_SESSION["usuario"]==null ){
    header("Location: login.php");

}
// Obtiene el menú dinámico según el rol del usuario
$menu = menuporrol($_SESSION["rol"]);


// Determinar si se quiere agregar un alumno
// Variable booleana que indica si se está en modo "agregar alumno"
$agregar = isset($_GET['agregar']) || isset($_POST['agregar']);

// Procesamiento del formulario de agregar alumno
// Si se envió el formulario de agregar alumno
  if (isset($_POST['agregar_alumno'])){

    $nombre  =  $_POST['grupo']; // Nombre del grupo
    $alumno  = $_POST['alumno']; // Usuario del alumno

      try
      {
        // Llama a la función que agrega el alumno al grupo
        if(agregaralumnogrupo($nombre, $alumno))
        {
            // Crea una notificación para el alumno
            $usuario = $alumno;
            $mensaje = "Has sido agregado al grupo $nombre de la clase $dato->clase.";
            crearnotificacion($usuario, $mensaje);
            echo "Alumno agregado con éxito.";

            // Redirige a la vista de grupos
            header("Location: grupos.php");
        }
          
      }catch(Exception $e)
      {
        // Captura errores al agregar el alumno
        $error = "Error al agregar el alumno<br/>{$e->getMessage()}";
      } 
}

if (isset($_POST['borrar'])){

    $id = $_POST['id_clase'];

    $resultado = borrarclase($id);

if ($resultado == 1) {
    echo "<p>borrado hecho</p>";
    header("Location: admin_clases.php");
}

}
?>

<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mis Grupos</title>
       <link rel="stylesheet" href="../Estilo/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

        <?php include $menu; ?>

</head>
  <body class="grupos">


<?php

// Selección de clase a mostrar
// Si se pasa por GET el parámetro 'clase', se guarda en sesión

if (!isset($_GET['clase'])){

$clase = null;
$usuario = $_SESSION['usuario'];

} else {
  $clase = $_GET['clase'];
  $usuario = null;
  echo "$clase";
}

$datos = datosgrupo($usuario, $clase);

$grupo_actual = "";

$clases = [];

foreach ($datos as $fila) {
    $clases[$fila->clase]
           [$fila->id_grupo]['nombre_grupo'] = $fila->grupo;

    $clases[$fila->clase]
           [$fila->id_grupo]['alumnos'][] = $fila->alumno;
}

?>
<div class="contenedor-grupos">
<?php foreach ($clases as $nombreClase => $grupos): ?>

<div class="card-clase">

    <p class="text-grupos">| <?= htmlspecialchars($nombreClase) ?></p>

    <div class="radio-inputs2">

    <?php foreach ($grupos as $idGrupo => $grupo): ?>
      <div class="grupo-align">
        <label class="radio">

            <input type="checkbox" name="radio"/>

            <span class="name">
                <span class="pre-name"></span>
                <span class="pos-name"></span>
                <span ><?= htmlspecialchars($grupo['nombre_grupo']) ?></span>
            </span>

            <div class="content">
                <div>
                    <ul class="lista-alumnos">

                        <?php if (!empty($grupo['alumnos'])): ?>
                            <?php foreach ($grupo['alumnos'] as $alumno): ?>
                                <li>
                                    <a href="notas.php?alumno=<?= urlencode($alumno) ?>&clase=<?= urlencode($nombreClase) ?>">
                                        <?= htmlspecialchars($alumno) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="vacio">Sin alumnos</li>
                        <?php endif; ?>

                    </ul>
                </div>
            </div>

        </label>
                        </div>
        <?php endforeach; ?>
    </div>

              </div>



<?php endforeach; ?>

                        </div>
<br>
</div>
    <?php if($agregar) : ?>

<div class="formularios-grupos">
<div class="radio-inputs-usu">
  <label class="radio">
    <input type="radio" name="radio" checked="" />
    <span class="name">
      <span class="pre-name"></span>
      <span class="pos-name"></span>
      <span> Modificar Usuarios </span>
    </span>
    <div class="content-usu">
      <div>
          <div>
              <!--Formulario de regiSstro -->
              <form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>' method='post'>
                  <p class="title5">|  Administracion de alumnos</p>

                  <label for="alumno" class="text-notificaciones">Alumno (usuario):</label>
                  <input placeholder="Nombre completo" class="input3" type="text" name="alumno" required autofocus />
                  <br><br><br>

                  <label for="grupo" class="text-notificaciones">Grupo:</label>

                  <input placeholder="'Grupo A'" class="input3" type="text" name="grupo" required />
        
                  <br><br><br>
                <div class="passwords-container">
                  <button class="boton3" type="submit" name="agregar_alumno" value="1">
                      + Agregar Alumno
                  </button>
                  <button class="boton5" type="submit" name="borrar_alumno" value="1">
                      - Borrar Alumno
                  </button>
    </div>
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
                <span> Borrar Grupos </span>
              </span>
              <div class="content-usu">
                <div>
                  <div>
              <!--Formulario de registro -->
              <form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>' method='post'>
                  <p class="title5">| Borrado de Grupos</p>

                    <select name="id_grupo" required>
                        <option value="">Seleccione un grupo</option>
                        <?php
                        $datos = datosgrupo($usuario, $clase);
                        foreach ($datos as $dato) {
                            echo "<option value='{$dato->id_grupo}'>{$dato->grupo}</option>";
                        }
                        ?>
                        </select>

                  <button class="boton3" type="submit" name="borrar_grupo" onclick="return confirm('¿Seguro que quieres borrar el grupo?');">
                      Borrar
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
                <span> Crear Grupos </span>
              </span>
              <div class="content-usu">
                <div>
                  <div>
              <!--Formulario de registro -->
              <form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>' method='post'>
                  <p class="title5">| Creacion de Grupos</p>

                    <select name="id_grupo" required>
                        <option value="">Seleccione un grupo</option>
                        <?php
                        $datos = datosgrupo($usuario, $clase);
                        foreach ($datos as $dato) {
                            echo "<option value='{$dato->id_grupo}'>{$dato->grupo}</option>";
                        }
                        ?>
                        </select>

                  <button class="boton3" type="submit" name="nuevo_grupo" onclick="return confirm('¿Seguro que quieres borrar el grupo?');">
                      Borrar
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
<?php endif; ?> 

        <form action="" method="get">
                      <button class="boton4" type="submit" name="agregar" value="1">
                      Administrar grupos
                      <div class="arrow-wrapper">
                      <div class="arrow"></div>
                      </div>
                  </button>
        </form>

</body>
</html>