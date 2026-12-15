<?php

namespace App\Models;

use PDO;
class CategoriasModel
{
    private $PDO;
    private int $id_categoria;
    private string $nombre;
    private int $estado;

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

    // CONEXIÓN

    public function connect()
    {
        $server = "mysql:host=" . HOST . ";dbname=" . DBNAME . ";charset=" . DBCHARSET;

        $this->PDO = new PDO($server, DBUSER, DBPASS);
    }

    // TRAER TODAS LAS CATEGORÍAS

    public function all()
    {
        $this->connect();
        $stmt = $this->PDO->prepare("SELECT * FROM categorias");
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, CategoriasModel::class);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $this->connect();

        $stmt = $this->PDO->prepare("SELECT id_categoria, nombre FROM categorias WHERE id_categoria= :id");

        $stmt->execute([":id" => $id]);

        $stmt->setFetchMode(PDO::FETCH_CLASS, CategoriasModel::class);

        return $stmt->fetch();
    }

    public function insert($post)
    {
        $this->connect();
        $stmt = $this->PDO->prepare("INSERT INTO categorias SET NOMBRE= :cat");
        $stmt->execute([":cat" => $post["nombre"]]);
    }

    public function update($post, $id)
    {
        $this->connect();

        $stmt = $this->PDO->prepare(
            "UPDATE categorias 
         SET nombre = :cat 
         WHERE id_categoria = :id"
        );

        $stmt->execute([
            ":cat" => $post["nombre"],
            ":id" => $id,
        ]);
    }

    public function delete($id)
    {
        $this->connect();

        $stmt = $this->PDO->prepare("DELETE FROM categorias WHERE id_categoria = :id");

        $stmt->execute(["id" => $id]);
    }
}
