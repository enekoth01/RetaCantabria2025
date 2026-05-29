<?php

// Configuración inicial y sesión
// Incluye funciones comunes (acceso a BD, utilidades)
include_once '../Logica/funciones.php';
 
// Inicia sesión para poder usar variables de usuario
session_start();

// Validación de usuario
// Si no hay sesión activa, redirige al login
if(!isset($_SESSION["usuario"]) || $_SESSION["usuario"]==null ){
    header("Location: login.php");
}

// Variables principales
// Menú dinámico según el rol del usuario
$menu = menuporrol($_SESSION["rol"]);

// Usuario actual (alumno)
$alumno = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mis Clases</title>
      <link rel="stylesheet" href="../Estilo/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">



  </head>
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
        $datos = datosmisclases($_SESSION['usuario']);
        ?>

     <div class="slider-clases">

        <?php foreach ($datos as $dato): ?>
             <div class="contenedor-clases">
            <div class="card">
                <div class="header">
                  <p class="titulo-clase">| <?= $dato->clase ?></p>
                </div>

                <div class="info">
                    
                   <div class="campo"> <p class="text6">- Profesor: </p><p class="text5"><?= $dato->profesor ?></p></div>
                   <div class="campo"> <p class="text6">- Horario: </p><p class="text5"><?= $dato->horario ?></p></div>
                    <br>
                   <p class="text5"><?= $dato->grupo ?></p>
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
