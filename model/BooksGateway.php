<?php
require_once 'Database.php';

class BooksGateway extends Database
{

    public function selectAll($order, $limit = 100, $offset = 0)
    {
        $allowedColumns = ['isbn', 'title', 'author', 'publisher', 'pages'];
        if (!in_array($order, $allowedColumns)) {
            $order = "title";
        }

        $pdo = self::connect();
        
        // 2. Consulta con LIMIT y OFFSET
        // Forzamos (int) para seguridad en la paginación
        $limit = (int)$limit;
        $offset = (int)$offset;

        $query = "SELECT * FROM books ORDER BY $order LIMIT $limit OFFSET $offset";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Añade esta NUEVA función para contar el total de libros
    public function countAll()
    {
        $pdo = $this->connect();
        $query = "SELECT COUNT(*) as total FROM books";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function selectById($id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("SELECT * FROM books WHERE id = ?");
        $sql->bindValue(1, $id);
        $sql->execute();
        $result = $sql->fetch(PDO::FETCH_OBJ);

        return $result;
    }

    public function insert($isbn, $title, $author, $publisher, $pages)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("INSERT INTO books (isbn, title, author, publisher, pages) VALUES (?, ?, ?, ?, ?)");
        $result = $sql->execute(array($isbn, $title, $author, $publisher, $pages));
    }

    public function edit($isbn, $title, $author, $publisher, $pages)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("UPDATE books set isbn = ?, title = ?, author = ?, publisher = ?, pages = ? WHERE id = ? LIMIT 1");
        $result = $sql->execute(array($isbn, $title, $author, $publisher, $pages));
    }

    public function delete($id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $sql->execute(array($id));
    }
}

?>
