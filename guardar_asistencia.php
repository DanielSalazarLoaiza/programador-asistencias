<?php
require_once 'Database.php';
require_once 'Clase.php';

header('Content-Type: application/json');

session_start();

if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    echo json_encode(['exito' => false, 'mensaje' => 'Acceso no autorizado']);
    exit();
}

$id_clase = isset($_GET['id_clase']) ? (int)$_GET['id_clase'] : 0;
$asistencias = isset($_POST['asistencia']) ? $_POST['asistencia'] : [];
$horas_asistencia = isset($_POST['horas_asistencia']) ? $_POST['horas_asistencia'] : [];

if ($id_clase <= 0 || empty($asistencias)) {
    echo json_encode(['exito' => false, 'mensaje' => 'Datos inválidos']);
    exit();
}

$clase = new Clase();
$exito = true;

foreach ($asistencias as $id_aprendiz => $valor) {
    $horas = isset($horas_asistencia[$id_aprendiz]) ? (int)$horas_asistencia[$id_aprendiz] : 0;
    $resultado = $clase->registrarAsistencia($id_clase, $id_aprendiz, $valor ? 1 : 0, $horas);
    
    if (!$resultado) {
        $exito = false;
    }
}

echo json_encode(['exito' => $exito]);
?>