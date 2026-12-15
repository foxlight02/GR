<?php

namespace App\Models;

use PDO;

class ProductosModel
{
    private $PDO;

    private int $id_producto;
    private string $nombre;
    private ?string $descripcion;
    private float $precio;
    private ?string $imagen;
    private ?string $created_at;
    private int $estado;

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

    // CONEXIÓN
    public function connect()
    {
        $server = "mysql:host=" . HOST . ";dbname=" . DBNAME . ";charset=" . DBCHARSET;

        $this->PDO = new PDO($server, DBUSER, DBPASS);
    }

    // LISTAR TODOS LOS PRODUCTOS
    public function all()
    {
        $this->connect();

        $stmt = $this->PDO->prepare("
       SELECT
        p.id_producto,
        p.created_at,
        p.imagen,
        p.nombre,
        p.estado,
        c.nombre AS categoria
    FROM productos p
    LEFT JOIN categorizacion cz
        ON p.id_producto = cz.fk_producto
    LEFT JOIN categorias c
        ON cz.fk_categoria = c.id_categoria
        ");
        $stmt->execute();

        $stmt->setFetchMode(PDO::FETCH_CLASS, ProductosModel::class);

        return $stmt->fetchAll();
    }

    public function insert($post)
    {
        $this->connect();

        $this->PDO->beginTransaction();

        try {
            // 1. Insertar producto
            $stmt = $this->PDO->prepare("
            INSERT INTO productos (nombre, estado)
            VALUES (:nombre, :estado)
        ");

            $stmt->execute([
                ":nombre" => $post["nombre"],
                ":estado" => $post["estado"],
            ]);

            // 2. Obtener el ID del producto insertado
            $idProducto = $this->PDO->lastInsertId();

            // 3. Guardar las categorías seleccionadas
            if (!empty($post["categoria"])) {
                $stmt = $this->PDO->prepare("
                INSERT INTO categorizacion (fk_producto, fk_categoria)
                VALUES (:producto, :categoria)
            ");

                foreach ($post["categoria"] as $idCategoria) {
                    $stmt->execute([
                        ":producto" => $idProducto,
                        ":categoria" => $idCategoria,
                    ]);
                }
            }

            $this->PDO->commit();
        } catch (Exception $e) {
            $this->PDO->rollBack();
            throw $e;
        }
    }

    public function find($id)
    {
        $this->connect();

        $stmt = $this->PDO->prepare("SELECT id_producto, nombre FROM productos WHERE id_producto = :id");

        $stmt->execute([":id" => $id]);

        $stmt->setFetchMode(PDO::FETCH_CLASS, ProductosModel::class);

        return $stmt->fetch();
    }

    public function update($post, $id)
    {
        $this->connect();

        $this->PDO->beginTransaction();

        try {
            // 1. Actualizar producto
            $stmt = $this->PDO->prepare("
            UPDATE productos
            SET nombre = :nombre
            WHERE id_producto = :id
        ");

            $stmt->execute([
                ":nombre" => $post["nombre"],
                ":id" => $id,
            ]);

            // 2. Eliminar categorías anteriores
            $stmt = $this->PDO->prepare("
            DELETE FROM categorizacion
            WHERE fk_producto = :id
        ");

            $stmt->execute([
                ":id" => $id,
            ]);

            // 3. Insertar nuevas categorías
            $stmt = $this->PDO->prepare("
            INSERT INTO categorizacion (fk_producto, fk_categoria)
            VALUES (:producto, :categoria)
        ");

            foreach ($post["categoria"] as $idCategoria) {
                $stmt->execute([
                    ":producto" => $id,
                    ":categoria" => $idCategoria,
                ]);
            }

            $this->PDO->commit();
        } catch (Exception $e) {
            $this->PDO->rollBack();

            throw $e;
        }
    }
    public function delete($id)
    {
        $this->connect();

        $stmt = $this->PDO->prepare("DELETE FROM productos WHERE id_producto = :id");

        $stmt->execute(["id" => $id]);
    }
}
