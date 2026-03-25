<?php
if (isset($_POST['submit'])) {
    $file = $_FILES['picture'];

    $fileName = $_FILES['picture']['name'];
    $fileTmpName = $_FILES['picture']['tmp_name'];
    $fileDestination = '../uploads/' . $fileName;

    if (move_uploaded_file($fileTmpName, $fileDestination)) {
        echo "Datei erfolgreich hochgeladen: $fileName";
    } else {
        echo "Fehler beim Hochladen!";
    }
}
?>