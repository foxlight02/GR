<?php
namespace App\Controllers;

use App\Models\ProductosModel;

class ProductosController
{
    public static function listado()
{
    $producto = new ProductosModel();

    $listado =$producto->all();

    return [
        "view" => "productos/listado.php",
        "productos" => $listado
    ];
}

public static function alta()
{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $producto = new ProductosModel();

        $columnas = "
            nombre = :nombre ";

        $reemplazos = [
            ':nombre' => $_POST['nombre']
        ];

        $producto->insert($columnas, $reemplazos);

        header("Location: /GR/productos");
        die();
    }

    return [
        "view" => "productos/form.php",

        "form" => [
            "title" => "Alta producto",
            "button" => "Crear producto",
            "action" => "/GR/productos/new",
        ],
    ];
}

     public static function editar($id)
{
    $productos = new ProductosModel();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $productos->update($_POST, $id);

        header("Location: /GR/productos");
        exit();
    }
 
    // Buscar el producto que se va a editar
    $datos = $productos->find( $id);

 
    return [
        "view" => "productos/form.php",

        "form" => [
            "title" => "EDITANDO producto",
            "button" => "Guardar Cambios",
            "action" => "/GR/productos/" . $id . "/editar",
            "values" => $datos
        ],
    ];
}

  public static function delete($id)
{
    $productos = new ProductosModel();

    $productos->delete($id);

    header("Location: /GR/productos");
    exit();
}
}

