<?php

namespace App\Models;

use PDO;

class CategoriasModel extends EntityModel
{
    protected $PDO;
    protected $table = "categorias";
    protected $primaryKey = "id_categoria";
    protected $estado;
    
    
    private int $id_categoria;
    private string $nombre;


    // GETTERS

    public function getIdCategoria(): int
    {
        return $this->id_categoria;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    // SETTERS

    public function setIdCategoria(int $id_categoria): void
    {
        $this->id_categoria = $id_categoria;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }
}
