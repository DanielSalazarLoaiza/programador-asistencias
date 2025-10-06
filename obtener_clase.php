<?php
require_once 'Database.php';
require_once 'Clase.php';

$clase = new Clase();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $claseData = $clase->obtenerPorId($id);
    
    if ($claseData) {
        // Formatear los datos para la respuesta JSON
        $response = [
            'id' => $claseData['id'],
            'fecha' => $claseData['fecha'],
            'dia_semana' => $claseData['dia_semana'],
            'hora_inicio' => substr($claseData['hora_inicio'], 0, 5),
            'hora_fin' => substr($claseData['hora_fin'], 0, 5),
            'id_ambiente' => $claseData['id_ambiente'],
            'id_instructor' => $claseData['id_instructor'],
            'id_grupo' => $claseData['id_grupo']
        ];
        
        header('Content-Type: application/json');
        echo json_encode($response);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Clase no encontrada']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'ID no proporcionado']);
}
?>