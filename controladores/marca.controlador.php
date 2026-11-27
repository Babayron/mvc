<?php
require_once "modelos/Marca.php";

class MarcaControlador
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Marca();
    }

    public function Inicio()
    {
        $this->MostrarTodo();
    }

    public function MostrarTodo()
    {
        $marcas = $this->modelo->TraerMarcas();
        require "vistas/plantilla/encabezado.php";
        require "vistas/marcas/listado.php";
        require "vistas/plantilla/pie.php";
    }

    public function Formulario()
    {
        if (isset($_GET['id']) && intval($_GET['id']) > 0) {
            $marca = $this->modelo->TraerPorId(intval($_GET['id']));
        } else {
            $marca = null;
        }
        require "vistas/plantilla/encabezado.php";
        require "vistas/marcas/formulario.php";
        require "vistas/plantilla/pie.php";
    }

    public function Guardar()
    {
        $datos = array(
            'id'          => intval($_POST['id'] ?? 0),
            'nombre'      => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
        );

        if ($datos['nombre'] === '') {
            header("location:?c=marca&a=formulario");
            exit;
        }

        if ($datos['id'] > 0) {
            $this->modelo->Actualizar($datos);
        } else {
            $this->modelo->Insertar($datos);
        }
        header("location:?c=marca&a=mostrartodo");
        exit;
    }

    public function Borrar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelo->Eliminar(intval($_POST['id'] ?? 0));
        }
        header("location:?c=marca&a=mostrartodo");
        exit;
    }
}
