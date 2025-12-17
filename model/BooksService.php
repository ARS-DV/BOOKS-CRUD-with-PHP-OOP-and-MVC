<?php

require_once 'BooksGateway.php';
require_once 'ValidationException.php';
require_once 'Database.php';

class BooksService extends BooksGateway
{

    private $booksGateway = null;

    public function __construct()
    {
        $this->booksGateway = new BooksGateway();
    }

    public function getAllBooks($order, $page = 1, $itemsPerPage = 10)
    {
        try {
            self::connect();
           $offset = ($page - 1) * $itemsPerPage;

            // Obtener los libros (Limitados a 10)
            $books = $this->booksGateway->selectAll($order, $itemsPerPage, $offset);
            
            // Obtener el total para saber cuántas páginas hay
            $totalBooks = $this->booksGateway->countAll();
            
            self::disconnect();
            
            // Retornamos un array con todo lo necesario para el controlador
            return array(
                'books' => $books,
                'totalBooks' => $totalBooks,
                'totalPages' => ceil($totalBooks / $itemsPerPage)
            );

        } catch (Exception $e) {
            self::disconnect();
            throw $e;
        }
    }

    public function getBook($id)
    {
        try {
            self::connect();
            $result = $this->booksGateway->selectById($id);
            self::disconnect();
            return $result;
        } catch (Exception $e) {
            self::disconnect();
            throw $e;
        }
        return $this->booksGateway->selectById($id);
    }

    private function validateBookParams($isbn, $title, $author, $publisher, $pages)
    {
        $errors = array();
        if (!isset($isbn) || empty($isbn)) {
            $errors[] = 'ISBN is required';
        }
        if (!isset($title) || empty($title)) {
            $errors[] = 'Title is required';
        }
        if (!isset($author) || empty($author)) {
            $errors[] = 'Author is required';
        }
        if (!isset($publisher) || empty($publisher)) {
            $errors[] = 'Publisher is required';
        }
        if (!isset($pages) || empty($pages)) {
            $errors[] = 'Pages count is required';
        }
        if (empty($errors)) {
            return;
        }
        throw new ValidationException($errors);
    }

    public function createNewBook($isbn, $title, $author, $publisher, $pages)
    {
        try {
            self::connect();
            $this->validateBookParams($isbn, $title, $author, $publisher, $pages);
            $result = $this->booksGateway->insert($isbn, $title, $author, $publisher, $pages);
            self::disconnect();
            return $result;
        } catch (Exception $e) {
            self::disconnect();
            throw $e;

        }
    }

    public function editBook($isbn, $title, $author, $publisher, $pages, $id)
    {
        try {
            self::connect();
            $query = "UPDATE books SET isbn = ?, title = ?, author = ?, publisher = ?, pages = ? WHERE id = ?";
            
            $stmt = $this->pdo->prepare($query);
            
            $stmt->execute([
                $isbn,      
                $title,    
                $author,    
                $publisher, 
                $pages,     
                $id         
            ]);
            self::disconnect();
        } catch (Exception $e) {
            self::disconnect();
            throw $e;
        }
    }

    public function deleteBook($id)
    {
        try {
            self::connect();
            $result = $this->booksGateway->delete($id);
            self::disconnect();
        } catch (Exception $e) {
            self::disconnect();
            throw $e;
        }
    }
}

?>
