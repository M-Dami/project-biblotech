<?php
namespace Equipo\Bibliotech;
require 'vendor/autoload.php';

$historial = new HistorialTransacciones();
$user = new Usuario(1, "juan.perez", "Juan", "Perez");

$libro1 = new Libro(1, "Cien años de soledad", "Gabriel García Márquez", "Novela");
$libro2 = new Libro(2, "El Principito", "Antoine de Saint-Exupéry", "Fábula");
$libro3 = new Libro(3, "1984", "George Orwell", "Otra");

$biblioteca = new Biblioteca();
$biblioteca->addBook($libro1);
$biblioteca->addBook($libro2);
$biblioteca->addBook($libro3);

// Buscar por autor
$resultados = $biblioteca->searchByAuthor("Orwell");
echo "Busqueda por autor:\n";
foreach ($resultados as $libro) {
    echo "- " . $libro->getTittle() . " por " . $libro->getAuthor() . "\n";
}

// Prestar un libro
$lendBook = $biblioteca->lendBook(3, $user);
if($lendBook){
    $transactionLend = new Transaccion("[{$user->getUsername()}] {$user->getFullName()}", "Prestamo", $libro3->getTittle(), date('Y-m-d H:i:s'));
    $historial->registrar($transactionLend);
}


// Ver disponibilidad
echo "\nEstado del libro '1984': ";
echo $libro3->getDisponibility() ? "Disponible" : "Prestado";

// Listado de libros
echo "\n\nListado de libros en la biblioteca:\n";
foreach ($biblioteca->listBooks() as $libro) {
    $estado = $libro->getDisponibility() ? "Disponible" : "Prestado";
    echo "- {$libro->getTittle()}  :: {$libro->getAuthor()}  [ $estado ]\n";
}

// Devolver libro
$isReturnBook = $biblioteca->retunrBook(3, $user);
if($isReturnBook){
    $transactionReturn = new Transaccion("[{$user->getUsername()}] {$user->getFullName()}", "Devolucion", $libro3->getTittle(), date('Y-m-d H:i:s'));
    $historial->registrar($transactionReturn);
}
// Devolucion
echo "\nEstado despues de la devolucion: ";
echo $libro3->getDisponibility() ? "Disponible" : "Prestado";

// Mostrar transacciones
echo "\nHistorial de transacciones:\n";
foreach ($biblioteca->getTransactions() as $transaccion) {
    echo "- [{$transaccion['fecha']}] {$transaccion['usuario']} realizo un {$transaccion['accion']} del libro '{$transaccion['libro']}'\n";
}

echo "\nHISTORIAL DE TRANSACCIONES:\n";
$historial->mostrarHistorial();



?>