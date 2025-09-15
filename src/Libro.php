<?php
namespace Equipo\Bibliotech;

class Libro {
    private $id;
    private $title;
    private $author;
    private $category;
    private $disponibility;

    public function __construct($id, $title, $author, $category, $disponibility = true) {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->category = $category;
        $this->disponibility = $disponibility;
    }

     // Getters
    public function getId() { 
        return $this->id; 
    }

    public function getTittle() { 
        return $this->title; 
    }

    public function getAuthor() { return $this->author; }
    public function getCategory() { return $this->category; }
    public function getDisponibility() { return $this->disponibility; }

    // Setters
    public function setTitle($title) { $this->title = $title; }
    public function setAuthor($author) { $this->author = $author; }
    public function setCategory($category) { $this->category = $category; }
    public function setDisponibility($estate) { $this->disponibility = $estate; }
}

?>