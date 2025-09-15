<?php
namespace Equipo\Bibliotech;

class Usuario extends Persona {
    private $id;
    private $username;

    public function __construct($id, $username, $name, $lastname) {
        parent::__construct($name, $lastname);
        $this->id = $id;
        $this->username = $username;
    }

    public function getId() {
        return $this->id;
    }

    public function getUsername() {
        return $this->username;
    }
}
 
?>