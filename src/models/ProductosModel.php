<?php

namespace App\Models;

use PDO;
use App\Models\EntityModel;

class ProductosModel extends EntityModel
{
    
    protected $primaryKey = "id_producto";
    protected $PDO;
    protected $table = "productos";

    private int $id_producto;
    private string $nombre;
    private ?string $descripcion;
    public ?float $precio = 0.0;
    private ?string $imagen = null;
    private string $created_at = "";
    private int $estado = 1;

    private ?string $categoria = null;

    public function getCategoria(): ?string
    {
        return $this->categoria;
    }

    // GET y SET de id_producto
    public function getIdProducto(): int
    {
        return $this->id_producto;
    }

    public function setIdProducto(int $id_producto): void
    {
        $this->id_producto = $id_producto;
    }

    // GET y SET de nombre
    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    // GET y SET de descripcion
    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(?string $descripcion): void
    {
        $this->descripcion = $descripcion;
    }

    // GET y SET de precio
    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function setPrecio(float $precio): void
    {
        $this->precio = $precio;
    }

    // GET y SET de imagen
    public function getImagen(): ?string
    {
        return $this->imagen;
    }

    public function setImagen(?string $imagen): void
    {
        $this->imagen = $imagen;
    }

    // GET y SET de created_at
    public function getCreatedAt(): ?string
    {
        return $this->created_at;
    }

    public function setCreatedAt(?string $created_at): void
    {
        $this->created_at = $created_at;
    }

    // GET y SET de estado
    public function getEstado(): int
    {
        return $this->estado;
    }

    public function setEstado(int $estado): void
    {
        $this->estado = $estado;
    }
}
