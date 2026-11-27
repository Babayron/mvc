<?php

class Marca
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = BasedeDatos::Conectar();
    }

    public function TraerMarcas()
    {
        try {
            $consulta = $this->pdo->prepare("SELECT * FROM marcas ORDER BY id");
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function TraerPorId($id)
    {
        try {
            $consulta = $this->pdo->prepare("SELECT * FROM marcas WHERE id = ?");
            $consulta->execute(array($id));
            return $consulta->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function Insertar($datos)
    {
        try {
            $sql = "INSERT INTO marcas (nombre, descripcion) VALUES (?, ?)";
            return $this->pdo->prepare($sql)->execute(array(
                $datos['nombre'],
                $datos['descripcion']
            ));
        } catch (Exception $e) {
            die("No se pudo insertar la marca: " . $e->getMessage());
        }
    }

    public function Actualizar($datos)
    {
        try {
            $sql = "UPDATE marcas SET nombre = ?, descripcion = ? WHERE id = ?";
            return $this->pdo->prepare($sql)->execute(array(
                $datos['nombre'],
                $datos['descripcion'],
                $datos['id']
            ));
        } catch (Exception $e) {
            die("No se pudo actualizar la marca: " . $e->getMessage());
        }
    }

    public function Eliminar($id)
    {
        try {
            $this->pdo->prepare("DELETE FROM marcas WHERE id = ?")->execute(array($id));
        } catch (Exception $e) {
            die("No se pudo eliminar la marca: " . $e->getMessage());
        }
    }
}
