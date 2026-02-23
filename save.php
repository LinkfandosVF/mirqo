<?php
if (isset($_POST['content']) && isset($_POST['filename'])) {
    $name = $_POST['filename'];
    $text = $_POST['content'];

    // On utilise la variable $name pour créer le fichier
    $file = fopen($name, "w");
    fwrite($file, $text);
    fclose($file);

    echo "Le fichier " . $name . " a été enregistré !";
}
?>