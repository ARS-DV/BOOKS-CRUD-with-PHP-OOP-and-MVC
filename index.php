<?php
// Activar errores por si acaso
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Definir la ruta base
$rutaBase = __DIR__ . '/';

// Intentos de ruta (probamos las combinaciones más comunes)
$ruta1 = $rutaBase . 'controller/BooksController.php'; // Todo minúscula
$ruta2 = $rutaBase . 'Controller/BooksController.php'; // Carpeta con Mayúscula
$ruta3 = $rutaBase . 'controllers/BooksController.php'; // Plural

if (file_exists($ruta1)) {
    require_once $ruta1;
} elseif (file_exists($ruta2)) {
    require_once $ruta2;
} elseif (file_exists($ruta3)) {
    require_once $ruta3;
} else {
    // Si llega aquí, es que no encuentra el archivo en ninguna parte
    die("<h1>ERROR CRÍTICO DE RUTAS</h1>
         <p>El sistema está buscando en:</p>
         <ul>
            <li>$ruta1</li>
            <li>$ruta2</li>
         </ul>
         <p><b>SOLUCIÓN:</b> Ve a tu File Manager y asegúrate de que:</p>
         <ol>
            <li>La carpeta se llame <b>controller</b> (o Controller)</li>
            <li>El archivo DENTRO se llame <b>BooksController.php</b> (Ojo a las mayúsculas B y C)</li>
         </ol>");
}

// Si el archivo cargó, intentamos iniciar el controlador
if (class_exists('BooksController')) {
    $controller = new BooksController();
    $controller->handleRequest();
} else {
    die("<h1>ARCHIVO ENCONTRADO PERO CLASE NO DEFINIDA</h1>
         <p>Se encontró el archivo PHP, pero dentro no hay una clase llamada <b>BooksController</b>.</p>
         <p>Abre el archivo BooksController.php y revisa que diga: <code>class BooksController { ... }</code></p>");
}
?>