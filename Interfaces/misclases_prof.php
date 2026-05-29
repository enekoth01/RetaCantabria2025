<?php

// Configuración inicial y sesión
// Incluye funciones comunes (acceso a BD, utilidades)
include_once '../Logica/funciones.php';

// Inicia sesión para manejar variables de usuario
session_start();

// Validación de usuario
// Si no hay sesión activa, redirige al login
if(!isset($_SESSION["usuario"]) || $_SESSION["usuario"]==null ){
    header("Location: login.php");
}

// Menú según el rol del usuario
$menu = menuporrol($_SESSION["rol"]);


?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mis Clases</title>

    <!-- Incluye menú dinámico según rol -->
  <body class="misclases-alum">
   <!-- Incluye el menú correspondiente al rol -->
  <div class="menu-wrapper">
    <?php include $menu; ?>
  </div>

    <h1 class="title1">.</h1>
    <!-- Título de la sección -->
     <div class="title-wrapper">
        <h2 class="title3">--- Mis Clases ---</h2>
    </div>
<?php 
    // Obtiene las clases del profesor actual
    $datos = datosmisclases_prof($_SESSION['usuario']);


// Selección de clase a mostrar
// Si se pasa por GET el parámetro 'clase', se guarda en sesión



?>
    <div class="slider-clases">

        <?php foreach ($datos as $dato): ?>
             <div class="contenedor-clases">
            <div class="card">
                <div class="header">
                  <p class="titulo-clase">| <?= $dato->clase ?></p>
                </div>

                <div class="info">
                    <br>
                   <div class="campo"> <p class="text4">Horario: </p><p class="text5"><?= $dato->horario ?></p></div>
                    <br>
                    
                   <p class="text4">Grupos: </p><br>
                   <?php
                   if (!isset($_GET['clase'])){

                      $clase = $dato->clase;
                      $usuario = null;

                      }

                      $datos2 = datosgrupo($usuario, $clase);
                    ?>
                   <?php foreach ($datos2 as $dato2): ?>
                    <p class="text5">- <?= $dato2->grupo ?></p>
                   <?php endforeach; ?>
                </div>
                
                <div class="footer">
                    <button class="action">
                        <a href="notas.php?alumno=<?= $_SESSION['usuario'] ?>&clase=<?= $dato->clase ?>">Notas</a>
                    </button>

                    <button class="action">
                        <a href="materiales.php?clase=<?= $dato->clase ?>">Materiales</a>
                    </button>
                </div>
            </div>

        </div>
        <?php endforeach; ?>
      </div>

</body>
</html>