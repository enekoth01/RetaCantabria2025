<!DOCTYPE html>
<html>
<head>
    <title>Creación de tablas</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Estilos básicos para centrar el contenido -->
    <style>
        body{
            text-align: center;
        }
        #menu{
            display: inline-block;
            text-align: left;
        }
        #menu li{
            margin-top: 2em;
        }
    </style>
</head>
<body>

    <!-- Mensaje de bienvenida visible al cargar la página -->
    <h1>Bienvenido</h1>

</body>
</html>

<?php

// Configuración inicial del entorno PHP
// Muestra errores en pantalla (solo recomendable en desarrollo)
ini_set("display_errors", true);

// Inclusión de archivos necesarios
// funciones.php: lógica de base de datos y utilidades
// constantes.php: constantes de configuración (host, usuario, etc.)
include_once './Logica/funciones.php';
include_once './Logica/constantes.php';

// Creación de base de datos y tablas
// Nombre de la base de datos
$basedatos = DATABASE;

// Intento de creación de la base de datos
// crearBBDD devuelve:
//   0 -> la base de datos no existía y se ha creado
//   1 -> la base de datos ya existía
$bbdd = crearBBDD($basedatos);

// Lógica según el resultado de la creación de la BD
if ($bbdd == 0) {

    // Si la base de datos se acaba de crear,
    // se procede a crear las tablas necesarias
    if (crearTablas($basedatos) == 1) {

        // Si las tablas se crean correctamente,
        // se redirige al formulario de login
        header("Location: ./Interfaces/login.php");
        exit;
    }

} else if ($bbdd == 1) {

    // Si la base de datos ya existía,
    // se redirige directamente al login
    header("Location: ./Interfaces/login.php");
    exit;
}
?>
