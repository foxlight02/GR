<?php

namespace App\Models;

use PDO;


class EntityModel
{
    protected $PDO;
    protected $primaryKey;

 
    public function connect()
    {
        $server = "mysql:host=" . HOST . ";dbname=" . DBNAME . ";charset=" . DBCHARSET;

        $this->PDO = new PDO($server, DBUSER, DBPASS);
    }


    
    
    public function allWithCategory()
{
    $this->connect();

    $query = "SELECT p.*, c.nombre AS categoria
              FROM productos p
              INNER JOIN categorizacion cz
                  ON p.id_producto = cz.fk_producto
              INNER JOIN categorias c
                  ON cz.fk_categoria = c.id_categoria";

    $clase = get_class($this);

    $stmt = $this->PDO->prepare($query);
    $stmt->execute();

    $stmt->setFetchMode(PDO::FETCH_CLASS, $clase);

    return $stmt->fetchAll();
}
    
    
    
    public function all( $columns = '*')
    {
        $this->connect();
 
       $query = "SELECT {$columns} FROM {$this->table}";
        
        $clase= get_class($this);
   
        

        $stmt = $this->PDO->prepare($query);
        $stmt->execute();

        $stmt->setFetchMode(PDO::FETCH_CLASS,$clase);

        return $stmt->fetchAll();
    }
    
    
    
    
    
    
    
    
    
public function insert($columns, $replaces)
{
    $this->connect();

    $query = "INSERT INTO {$this->table} SET {$columns}";

    $stmt = $this->PDO->prepare($query);

    return $stmt->execute($replaces);
}


    
    
    
    
    
    
    
    
    
    
    
    
    
    
public function find($id)
{
    $this->connect();

    $query = "SELECT * FROM {$this->table}
              WHERE {$this->primaryKey} = :id";

    $clase = get_class($this);

    $stmt = $this->PDO->prepare($query);

    $stmt->setFetchMode(PDO::FETCH_CLASS, $clase);

    $stmt->execute([":id" => $id]);

    $resultado = $stmt->fetch();

    return $resultado;
}


public function update($post, $id)
{
    $this->connect();

    $query = "UPDATE {$this->table} 
              SET nombre = :cat 
               WHERE {$this->primaryKey} = :id";

    $stmt = $this->PDO->prepare($query);

    $stmt->execute([
        ":cat" => $post["nombre"],
        ":id" => $id
    ]);
}

public function delete($id)
{
    $this->connect();

    $query = "DELETE FROM {$this->table}  WHERE {$this->primaryKey} = :id";

    $stmt = $this->PDO->prepare($query);
    $stmt->execute([":id" => $id]);
}
}
