<?php
namespace Equipo\Bibliotech;

class Transaccion {
    private $usuario;
    private $accion;
    private $libro;
    private $fecha;

    private $transactions = [];

    public function __construct($usuario, $accion, $libro, $fecha) {
        $this->usuario = $usuario;
        $this->accion = $accion;
        $this->libro = $libro;
        $this->fecha = $fecha;
    }

    public function getUsuario() {
        return $this->usuario;
    }

    public function getAccion() {
        return $this->accion;
    }

    public function getLibro() {
        return $this->libro;
    }

    public function getFecha() {
        return $this->fecha;
    }
}

?>