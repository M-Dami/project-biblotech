<?php
namespace Equipo\Bibliotech;

class Biblioteca {
    private $books = [];
    private $transactions = [];

    public function addBook(Libro $book) {
        $this->books[$book->getId()] = $book;
    }

    public function listBooks() {
        return $this->books;
    }

    public function deleteBook($id) {
        if (isset($this->books[$id])) {
            unset($this->books[$id]);
        }
    }

    public function searchByTitle($title) {
        return array_filter($this->books, function($book) use ($title) {
            return stripos($book->getTittle(), $title) !== false;
        });
    }

    public function searchByAuthor($author) {
        return array_filter($this->books, function($book) use ($author) {
            return stripos($book->getAuthor(), $author) !== false;
        });
    }

    public function searchByCategory($category) {
        return array_filter($this->books, function($book) use ($category) {
            return stripos($book->getCategory(), $category) !== false;
        });
    }

    // Prestar libro
    public function lendBook($id, Usuario $user) {
        if (isset($this->books[$id]) && $this->books[$id]->getDisponibility()) {
            $this->books[$id]->setDisponibility(false);
            return true;
        }
        return false;
    }

    // Devolver libro
    public function retunrBook($id, Usuario $username) {
        if (isset($this->books[$id]) && !$this->books[$id]->getDisponibility()) {
            $this->books[$id]->setDisponibility(true);
            return true;
        }
        return false;
    }

    public function getTransactions() {
        return $this->transactions;
    }


}

?>