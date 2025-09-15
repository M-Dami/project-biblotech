<?php
namespace Equipo\Bibliotech;

class HistorialTransacciones {
    private $transacciones = [];

    public function registrar(Transaccion $transaccion) {
        $this->transacciones[] = $transaccion;
    }

    public function obtenerTodas() {
        return $this->transacciones;
    }

    public function mostrarHistorial() {
        if (empty($this->transacciones)) {
            echo "No hay transacciones registradas.\n";
            return;
        }

        foreach ($this->transacciones as $transaccion) {
            echo "- {$transaccion->getFecha()} {$transaccion->getUsuario()} realizo: {$transaccion->getAccion()} del libro {$transaccion->getLibro()}\n";
        }
    }
}
