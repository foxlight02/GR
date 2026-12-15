<?php
namespace App\Controllers;

use App\Models\CategoriasModel;

class CategoriasController
{
    public static function listado()
    {
        $categoria = new CategoriasModel();
        $listado = $categoria->all();

        return ["view" => "categorias/listado.php", "categorias" => $listado];
    }

    public static function alta()
    {
        var_dump($_POST);

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $categoria = new CategoriasModel();
            $categoria->insert($_POST);

            header("Location: /GR/categorias");
            die();
        }

        return [
            "view" => "categorias/form.php",

            "form" => [
                "title" => "Alta categoria",
                "button" => "Crear categoria",
                "action" => "/GR/categorias/new"
            ],
        ];
    }

    public static function editar()
    {
       $id = $_GET["id"];
 
        $categoria = new CategoriasModel();

        // Si se envió el formulario
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $categoria->update($_POST, $id);

            header("Location: /GR/categorias");
            exit();
        }

        // Buscar la categoría que se va a editar
        $actual = $categoria->find($id);

        return [
            "view" => "categorias/form.php",

            "form" => [
                "title" => "Editar categoría",
                "button" => "Guardar cambios",
                "action" => "/GR/categorias/" . $id . "/editar",
                "values" => $actual
            ],
        ];
    }

    public static function delete($id)
    {
        $id = $_GET["id"];
        $categoria = new CategoriasModel();
        $categoria->delete($id);
        header("Location: /GR/categorias");
    }
}
