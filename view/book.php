<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title><?php echo $contact->name; ?></title>
</head>
<body>
<h1><?php echo htmlentities($book->title); ?></h1>
<div>
    <span class="label">ISBN:</span>
    <?php echo htmlentities($book->isbn); ?>
</div>
<div>
    <span class="label">Author:</span>
    <?php echo htmlentities($book->author); ?>
</div>
<div>
    <span class="label">Publisher:</span>
    <?php echo htmlentities($book->publisher); ?>
</div>
<div>
    <span class="label">Pages:</span>
    <?php echo htmlentities($book->pages); ?>
</div>
<br>
<a href="index.php">Go Back</a>
</body>
</html>
