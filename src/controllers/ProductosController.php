<?php
namespace App\Controllers;

use App\Models\ProductosModel;

class ProductosController
{
    public static function listado()
{
    $producto = new ProductosModel();

    $listado = $producto->all();

    return [
        "view" => "productos/listado.php",
        "productos" => $listado
    ];
}

    public static function alta()
    {
         
  
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            
            $categoria = new ProductosModel();
            $categoria->insert($_POST);

            header("Location: /GR/productos");
       
           
         }
        
        return [
            "view" => "productos/form.php",

            "form" => [
                "title" => "Alta de producto",
                "button" => "Guardar cambios",
                "action" => "/GR/productos/new"
            ]
        ];
    }

     public static function editar($id)
    {
         
         $id = $_GET["id"];
 
        $productos = new ProductosModel();

         if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $productos->update($_POST, $id);

            header("Location: /GR/productos");
            exit();
        }
         
           // Buscar la categoría que se va a editar
        $actual = $productos->find($id);

         
        return [
            "view" => "productos/form.php",

            "form" => [
                "title" => "EDITANDO producto",
                "button" => "Guardar Cambios",
                "action" => "/GR/productos/" . $id . "/editar",
                "values" => $actual
            ],
        ];
    }

  public static function delete($id)
    {
        $id = $_GET["id"];
        $categoria = new ProductosModel();
        $categoria->delete($id);
        header("Location: /GR/productos");
    }
}
