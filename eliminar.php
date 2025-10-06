<?php
require 'Database.php';
require 'Clase.php';

if (isset($_GET['id'])) {
    $clase = new Clase();
    $clase->eliminar($_GET['id']);
    header('Location: index.php');
    exit;
}
?>