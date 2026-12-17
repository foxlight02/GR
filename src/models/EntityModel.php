<?php

namespace App\Models;

use PDO;

class EntityModel
{
    protected $PDO;
 
    public function connect()
    {
        $server = "mysql:host=" . HOST . ";dbname=" . DBNAME . ";charset=" . DBCHARSET;

        $this->PDO = new PDO($server, DBUSER, DBPASS);
    }


    public function all( $columns = '*')
    {
        $this->connect();

       $query = "SELECT {$columns} FROM {$this->table}";
        
        $clase= get_class($this);
        var_dump($clase);
        echo $query;
        echo "<hr>";

        $stmt = $this->PDO->prepare($query);
        $stmt->execute();

        $stmt->setFetchMode(PDO::FETCH_CLASS,$clase);

        return $stmt->fetchAll();
    }

    public function insert($post)
    {
        $this->connect();

        $query = "INSERT INTO {$this->table} SET NOMBRE= :cat";
        $stmt = $this->PDO->prepare($query);
        $stmt->execute([":cat" => $post["nombre"]]);
    }

  
public function find($id)
{
    $this->connect();

    $query = "SELECT id_categoria, nombre FROM {$this->table} WHERE id_categoria = :id";

    $stmt = $this->PDO->prepare($query);
    $stmt->execute([":id" => $id]);

    $stmt->setFetchMode(PDO::FETCH_CLASS, CategoriasModel::class);

    return $stmt->fetch();
}

public function update($post, $id)
{
    $this->connect();

    $query = "UPDATE {$this->table} 
              SET nombre = :cat 
              WHERE id_categoria = :id";

    $stmt = $this->PDO->prepare($query);

    $stmt->execute([
        ":cat" => $post["nombre"],
        ":id" => $id
    ]);
}

public function delete($id)
{
    $this->connect();

    $query = "DELETE FROM {$this->table} WHERE id_categoria = :id";

    $stmt = $this->PDO->prepare($query);
    $stmt->execute([":id" => $id]);
}
}
