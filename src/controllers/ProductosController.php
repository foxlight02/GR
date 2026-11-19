<?php
namespace App\Controllers;

class ProductosController
{
    public static function list()
    {
        echo "Listando Productos";
    }

    public static function new()
    {
        echo "Creando nuevo producto";
    }

    public static function update()
    {
        echo "Actualizando producto existente";
    }

  public static function delete($id)
{
    echo "Eliminando producto con " . $id;
}
}
