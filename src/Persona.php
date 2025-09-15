<?php
namespace Equipo\Bibliotech;

class Persona {
    protected $name;
    protected $lastname;

    public function __construct($name, $lastname) {
        $this->name = $name;
        $this->lastname = $lastname;
    }

    public function getName() {
        return $this->name;
    }

    public function getLastname() {
        return $this->lastname;
    }

    public function getFullName() {
        return "{$this->name} {$this->lastname}";
    }
}

?>