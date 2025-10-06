<?php
require_once 'Database.php';
require_once 'Clase.php';

header('Content-Type: application/json');

$id_clase = isset($_GET['id_clase']) ? (int)$_GET['id_clase'] : 0;

if ($id_clase <= 0) {
    echo json_encode([]);
    exit();
}

$clase = new Clase();
$detalle_clase = $clase->obtenerPorId($id_clase);

if (!$detalle_clase || !isset($detalle_clase['id_grupo'])) {
    echo json_encode([]);
    exit();
}

$aprendices = $clase->obtenerAprendicesPorGrupo($detalle_clase['id_grupo']);

echo json_encode($aprendices);
?>