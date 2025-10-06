<?php
require_once 'Database.php';
require_once 'Clase.php';

header('Content-Type: application/json');

$id_aprendiz = isset($_GET['aprendiz_id']) ? (int)$_GET['aprendiz_id'] : 0;

if ($id_aprendiz <= 0) {
    echo json_encode([]);
    exit();
}

$clase = new Clase();
$detalles_faltas = $clase->obtenerDetallesFaltasPorAprendiz($id_aprendiz);

echo json_encode($detalles_faltas);
?>