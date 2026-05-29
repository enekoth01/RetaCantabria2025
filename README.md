# Aplicacion Administrativa para Paleta en Mano

Por: IES Alisal Grupo 1

## Descripcion

Esta es la aplicacion desarrollada por el grupo 1, compuesto por Aitana Sierra, Manuel Ramos, Eneko Tellaeche y Jairo Temoche. La aplicacion simula la administración de una academia de arte, la cual ofrece distintos tipos de clases y aprendizaje.

La aplicacion se compone de varias interfaces que permiten la creacion, edicion y borrado de usuarios, clases, grupos, notas, un inventario de materiales y un sistema de notificaciones tanto manual como automatico.


### Interfaces

La aplicacion se compone de las siguientes interfaces distinguidas por el tipo de usuario que puede acceder a ellas.

 **Administradores**

 - Administracion de Usuarios

    Archivo: admin_usu.php

    Contenido:
        - Lista de todos los usuarios con sus datos.
        - Formulario para agregar nuevos usuarios.
        - Formulario para modificar usuarios existentes.
        - Lista de "Nuevos Usuarios" (Usuarios creados las ultimas 48h)

- Administracion de Clases

    Archivo: admin_clases.php

    Contenido:
        - 
- Notificaciones

    Archivo: notificaciones.php

    Contenido:
        - Formulario para Mandar notificaciones a todos los usuarios.
        - Lista de notificaciones no leidas.
        - Lista de notificaciones leidas.

- Perfil

    Archivo: perfil.php

    Contenido:
        - Formulario para la edicion de sus propios datos.


**Profesores**

- Notificaciones

    Archivo: notificaciones.php

    Contenido:
        - Lista de notificaciones no leidas.
        - Lista de notificaciones leidas.


- Perfil

    Archivo: perfil.php

    Contenido:
        - Formulario para la edicion de sus propios datos.

- Mis Clases

    Archivo: misclases_prof.php

    Contenido:
        - Lista de todas las clases a las que el usuario pertenece.
        - Enlace por clase a notas y inventario de materiales.

- Mis Grupos

    Archivo:


  ## Scripts

  ### nuevosUsers.sh

  Este script crea un usuario con el nombre que el usuario le pasa al script como parametro de entrada y le crea un par de claves para que pueda conectarse por SSH.

  ### backupsBaseDatos

  Este script se conecta a la base de datos y le hace un volcado con mysqldump, con el fin de tener una copia de seguridad de la base de datos.
  Este script se ejecuta como tarea cron en el sistema de forma diaria.

  
