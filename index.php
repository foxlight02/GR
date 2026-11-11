
<?php

ini_set('display_errors', 1);//La muestra de error prendemela
error_reporting(E_ALL);//Cualquier cosa q dispare un error (advertencia,mensaje,notificacion lo que sea)

// Filtrar entidad
$entidad = $_GET['entidad'] ?? 'productos';//sino tengo entidad  por defecto sera producto;

if (!is_dir('src/views/'.$entidad)) {
    $entidad = 'productos';
}

// Filtrar acción
$accion = $_GET['accion'] ?? 'listar';

if (in_array($accion, ['alta', 'editar'])) {
    $archivo = 'form.php';
} else {
    $archivo = 'listado.php';
}

include('src/views/inc/header.php');
include('src/views/'.$entidad.'/'.$archivo);
include('src/views/inc/footer.php');



// Mi primer cambio utilizando Git



 













































