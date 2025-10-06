<?php
require_once 'Database.php';
require_once 'Clase.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar que todos los campos estén presentes
    if (
        isset($_POST['institution']) &&
        isset($_POST['ficha']) &&
        isset($_POST['competence']) &&
        isset($_POST['instructor']) &&
        isset($_POST['startTime']) &&
        isset($_POST['endTime']) &&
        isset($_POST['dia_semana'])
    ) {
        $institucion = $_POST['institution'];
        $ficha = $_POST['ficha'];
        $competencia = $_POST['competence'];
        $instructor = $_POST['instructor'];
        $hora_inicio = $_POST['startTime'];
        $hora_fin = $_POST['endTime'];
        $dia_semana = $_POST['dia_semana'];

        // Validar que la hora de inicio sea menor que la hora de fin
        if (strtotime($hora_inicio) >= strtotime($hora_fin)) {
            echo "La hora de inicio debe ser menor que la hora de fin.";
            exit();
        }

        // Validar que no haya superposición de horarios
        $db = Database::getInstance()->getConnection();
        $query = "SELECT * FROM clases WHERE dia_semana = ? AND (
            (hora_inicio <= ? AND hora_fin >= ?) OR
            (hora_inicio <= ? AND hora_fin >= ?) OR
            (hora_inicio >= ? AND hora_fin <= ?)
        )";
        $stmt = $db->prepare($query);
        $stmt->bind_param("sssssss", $dia_semana, $hora_inicio, $hora_inicio, $hora_fin, $hora_fin, $hora_inicio, $hora_fin);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "El horario se superpone con otra clase.";
            exit();
        }

        // Guardar la clase si no hay superposición
        $clase = new Clase();
        $success = $clase->create($institucion, $ficha, $competencia, $instructor, $hora_inicio, $hora_fin, $dia_semana);

        if ($success) {
            header('Location: index.php'); // Redirigir al programador
            exit();
        } else {
            echo "Error al guardar la clase.";
        }
    } else {
        echo "Todos los campos son obligatorios.";
    }
} else {
    echo "Método de solicitud no permitido.";
}
?>