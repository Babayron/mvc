<?php 

require_once "modelos/Venta.php";

class VentaControlador{
    public $modelo;

    public function __CONSTRUCT(){
        $this->modelo = new venta();
    }

    public function mostrartodo(){
        $ventas = $this->modelo->TraerTodo();
        require "vistas/plantilla/encabezado.php";
        require "vistas/ventas/listado.php";
        require "vistas/plantilla/pie.php";
    }
    public function Formulario(){
        require "vistas/plantilla/encabezado.php";
        require "vistas/ventas/formulario.php";
        require "vistas/plantilla/pie.php";
    }

}


?>