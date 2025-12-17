<?php
echo "<h2>Mirando dentro de la carpeta 'controller':</h2>";

// Intentamos escanear la carpeta 'controller'
if (is_dir('controller')) {
    $archivos = scandir('controller');
    
    foreach ($archivos as $archivo) {
        // Ignorar los puntos . y ..
        if ($archivo != '.' && $archivo != '..') {
            echo "Archivo encontrado: <b>" . $archivo . "</b><br>";
        }
    }
} else {
    echo "¡Error! No encuentro la carpeta 'controller'. Revisa si está escrita en minúsculas.";
}
?>