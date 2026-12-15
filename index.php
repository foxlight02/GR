
<?php
include "src/utils/config.php";
include "src/utils/autoload.php";

ini_set("display_errors", 1); //La muestra de error prendela.
error_reporting(E_ALL); //Cualquier cosa q dispare un error (advertencia,mensaje,notificacion lo que sea).

//use App\Controllers\CategoriasController;
//use App\Controllers\ProductosController; //permite utilizar el nombre corto de la clase.

// Filtrar entidad
$e = $_GET["e"] ?? "productos"; //sino tengo entidad  por defecto sera producto;
$a = $_GET["a"] ?? "listado";
$id = $_GET["id"] ?? null;

// Relacionar entidades con sus controladores

$clase = "App\\Controllers\\" . $e . "Controller";

// Verificar que exista La clase

if (!class_exists($clase)) {
    die("No existe la clasessss: " . $clase);
}

// Verificar que exista el método
if (!method_exists($clase, $a)) {
    "No existe el métodos: " . $a . " en la clase: " . $clase;
}


$respuesta = $clase::$a($id);
$archivo = $respuesta["view"];

include (VIEWS . "/inc/header.php");
include (VIEWS . "/" . $archivo);
include (VIEWS . "/inc/footer.php");

