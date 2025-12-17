<?php
require_once dirname(__DIR__) . '/model/Autoloader.php';
require_once dirname(__DIR__) . '/model/BooksService.php';

class BooksController
{
    private $booksService = null;

    public function __construct()
    {
        $this->booksService = new BooksService();
    }

    public function redirect($location)
    {
        header('Location: ' . $location);
    }

    public function handleRequest()
    {
        $op = isset($_GET['op']) ? $_GET['op'] : null;

        try {

            if (!$op || $op == 'list') {
                $this->listBooks();
            } elseif ($op == 'new') {
                $this->saveBook();
            } elseif ($op == 'edit') {
                $this->editBook();
            } elseif ($op == 'delete') {
                $this->deleteBook();
            } elseif ($op == 'show') {
                $this->showBook();
            } else {
                $this->showError("Page not found", "Page for operation " . $op . " was not found!");
            }
        } catch (Exception $e) {
            $this->showError("Application error", $e->getMessage());
        }
    }

    public function listBooks()
    {
        $orderby = isset($_GET['orderby']) ? $_GET['orderby'] : 'title';
        
        // 1. Obtener número de página actual (por defecto 1)
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;

        $itemsPerPage = 10;

        // 2. Llamar al servicio con los datos de paginación
        // Nota: Corregí "getAllbooks" a "getAllBooks" (la B mayúscula importa)
        $data = $this->booksService->getAllBooks($orderby, $page, $itemsPerPage);
        
        // 3. Extraer variables para la vista
        $books = $data['books'];
        $totalPages = $data['totalPages'];
        $currentPage = $page; // Necesario para saber qué botones mostrar

        include dirname(__DIR__) . '/view/books.php';
    }

    public function saveBook()
    {
        $titleOp = 'Add New Book';
        $isbn = '';
        $titleInput = '';
        $author = '';
        $publisher = '';
        $pages = '';

        $errors = array();

        if (isset($_POST['form-submitted'])) {

            $isbn = isset($_POST['isbn']) ? $_POST['isbn'] : null;
            $titleInput = isset($_POST['title']) ? $_POST['title'] : null;
            $author = isset($_POST['author']) ? $_POST['author'] : null;
            $publisher = isset($_POST['publisher']) ? $_POST['publisher'] : null;
            $pages = isset($_POST['pages']) ? $_POST['pages'] : null;

            try {
                $this->booksService->createNewBook($isbn, $titleInput, $author, $publisher, $pages);
                $this->redirect('index.php');
                return;
            } catch (ValidationException $e) {
                $errors = $e->getErrors();
            }
        }
        // include 'view/Book-form.php';
        include dirname(__DIR__) . '/view/book-form.php';
    }

    public function editBook()
    {
        $titleOp = 'Edit Book';
        $isbn = '';
        $titleInput = '';
        $author = '';
        $publisher = '';
        $pages = '';
        $id = isset($_GET['id']) ? $_GET['id'] : null;

        $errors = array();

        if (!$id) {
            throw new Exception('Internal error.');
        }

        $Book = $this->booksService->getBook($id);

            if (isset($_POST['form-submitted'])) {
            $isbn = isset($_POST['isbn']) ? $_POST['isbn'] : null;
            $titleInput = isset($_POST['title']) ? $_POST['title'] : null;
            $author = isset($_POST['author']) ? $_POST['author'] : null;
            $publisher = isset($_POST['publisher']) ? $_POST['publisher'] : null;
            $pages = isset($_POST['pages']) ? $_POST['pages'] : null;

            try {
                $this->booksService->editBook($isbn, $titleInput, $author, $publisher, $pages, $id);
                $this->redirect('index.php');
                return;
            } catch (ValidationException $e) {
                $errors = $e->getErrors();
            }
        }
        // Include in the view of the edit form
        include dirname(__DIR__) . '/view/books-form-edit.php';
    }


    public function deleteBook()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if (!$id) {
            throw new Exception('Internal error');
        }
        $this->booksService->deleteBook($id);

        $this->redirect('index.php');
    }

    public function showBook()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;

        $errors = array();

        if (!$id) {
            throw new Exception('Internal error');
        }
        $book = $this->booksService->getBook($id);

        include dirname(__DIR__) . '/view/book.php';
    }

    public function showError($title, $message)
    {
        include dirname(__DIR__) . '/view/error.php';
    }
}