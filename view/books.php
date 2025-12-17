<!DOCTYPE HTML>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Books</title>
    <style type="text/css">
        table.books { width: 100%; }
        table.books thead { background-color: #eee; 
                                text-align: left; }
        table.books thead th { border: solid 1px #fff; 
            padding: 3px; }
        table.books tbody td { border: solid 1px #eee; 
            padding: 3px; }
        a, a:hover, a:active, a:visited { color: blue; 
            text-decoration: underline; }
            .pagination { margin-top: 15px; text-align: center; }
        .pagination a { padding: 5px 10px; border: 1px solid #ccc; text-decoration: none; background: #f9f9f9; }
        .pagination span { padding: 5px 10px; font-weight: bold; }
    </style>
</head>
<body>
<h3>Books CRUD OOP with MVC</h3>
<div><a href="index.php?op=new">Add new book</a></div>
<br>
<table class="books">
    <thead>
    <tr>
        <th><a href="?orderby=isbn">ISBN</a></th>
        <th><a href="?orderby=title">Title</a></th>
        <th><a href="?orderby=author">Author</a></th>
        <th><a href="?orderby=publisher">Publisher</a></th>
        <th><a href="?orderby=pages">Pages</a></th>
        <th>&nbsp;</th>
        <th>&nbsp;</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($books as $book) : ?>
        <tr>
            <td>
                <a href="index.php?op=show&id=<?php echo $book->id; ?>"><?php echo htmlentities($book->isbn); ?></a>
            </td>
            <td><?php echo htmlentities($book->title); ?></td>
            <td><?php echo htmlentities($book->author); ?></td>
            <td><?php echo htmlentities($book->publisher); ?></td>
            <td><?php echo htmlentities($book->pages); ?></td>
            <td><a href="index.php?op=edit&id=<?php echo $book->id; ?>">edit</a></td>
            <td><a href="index.php?op=delete&id=<?php echo $book->id; ?>"
                   onclick="return confirm('Are you sure you want to delete?');">delete</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="pagination">
    <?php 
        // Mantener el orden actual en los enlaces de paginación
        $orderParam = isset($_GET['orderby']) ? '&orderby=' . $_GET['orderby'] : ''; 
    ?>

    <?php if ($currentPage > 1): ?>
        <a href="index.php?op=list&page=<?php echo ($currentPage - 1) . $orderParam; ?>">&laquo; Previous</a>
    <?php endif; ?>

    <span>Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?></span>

    <?php if ($currentPage < $totalPages): ?>
        <a href="index.php?op=list&page=<?php echo ($currentPage + 1) . $orderParam; ?>">Next &raquo;</a>
    <?php endif; ?>
</div>
</body>
</html>