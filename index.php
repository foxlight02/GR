
<?php
ini_set("display_errors", 1); //La muestra de error prendela.
error_reporting(E_ALL); //Cualquier cosa q dispare un error (advertencia,mensaje,notificacion lo que sea).

use App\Controllers\ProductosController; //permite utilizar el nombre corto de la clase.
include "src/controllers/ProductosController.php"; //carga el archivo donde está declarada la clase.

// Filtrar entidad
$e = $_GET["e"] ?? "productos"; //sino tengo entidad  por defecto sera producto;
$a = $_GET["a"] ?? "listado";
$id = $_GET["id"] ?? null;



switch ($e) {
    case "productos":
        switch ($a) {
            case "listado":
                
                // Código para listar productos
                break;

            case "alta":
                 echo "";
                // Código para agregar productos
                break;

            case "editar":
                // Código para editar productos
                break;

            case "eliminar":
                // Código para eliminar productos
                break;

            default:
                echo "Acción no válida";
                break;
        }

        break;

    case "categorias":
        switch ($a) {
            case "listado":
                // Código para listar categorías
                break;

            case "alta":
                echo "Acción no válida";
                // Código para agregar categorías
                break;

            case "editar":
                // Código para editar categorías
                break;

            case "eliminar":
                // Código para eliminar categorías
                break;

            default:
                echo "Acción no válida";
                break;
        }

        break;

    default:
        echo "Entidad no válida";
        break;
}
if (!is_dir("src/views/" . $e)) {
    $e = "productos";
}


// Filtrar acción

if (in_array($a, ["alta", "editar"])) {
    $a = "form.php";
} else {
    $a = "listado.php";
}

//var_dump($a);die();
include "src/views/inc/header.php";
include "src/views/" . $e . "/" . $a;

include "src/views/inc/footer.php";