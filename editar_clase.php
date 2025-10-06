<?php
require 'Database.php';
require 'Clase.php';

// Iniciar sesión y verificar que el usuario es un instructor
session_start();

if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: login.php");
    exit();
}

$db = Database::getInstance();
$conn = $db->getConnection();

// Obtener el ID del instructor de la sesión
$instructor_id = $_SESSION['instructor_id'] ?? 0;

// Verificar que se ha proporcionado un ID de clase
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: instructor.php");
    exit();
}

$clase_id = $_GET['id'];

// Obtener la información de la clase
$clase = new Clase();
$clase_info = $clase->obtenerPorId($clase_id);

// Verificar que la clase existe y pertenece al instructor
if (!$clase_info || $clase_info['id_instructor'] != $instructor_id) {
    header("Location: instructor.php");
    exit();
}

// Obtener los ambientes disponibles
$ambientes = $clase->obtenerAmbientes();

// Obtener los grupos disponibles
$grupos = $clase->obtenerGrupos();

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = $_POST['fecha'] ?? '';
    $hora_inicio = $_POST['hora_inicio'] ?? '';
    $hora_fin = $_POST['hora_fin'] ?? '';
    $ambiente_id = $_POST['ambiente_id'] ?? '';
    $grupo_id = $_POST['grupo_id'] ?? '';
    $dia_semana = $_POST['dia_semana'] ?? '';

    // Validar que los campos no estén vacíos
    if (!empty($fecha) && !empty($hora_inicio) && !empty($hora_fin) && !empty($ambiente_id) && !empty($grupo_id) && !empty($dia_semana)) {
        // Verificar si hay solapamiento con otras clases (excluyendo la actual)
        $solapamiento = false;
        if ($clase_info['id_ambiente'] != $ambiente_id || $clase_info['hora_inicio'] != $hora_inicio || $clase_info['hora_fin'] != $hora_fin || $clase_info['dia_semana'] != $dia_semana) {
            $solapamiento = $clase->haySolapamiento($fecha, $hora_inicio, $hora_fin, $ambiente_id, $dia_semana);
        }

        if ($solapamiento) {
            $error = "Ya existe una clase programada en ese ambiente, día y horario.";
        } else {
            // Actualizar la clase
            $resultado = $clase->actualizar($clase_id, $fecha, $hora_inicio, $hora_fin, $ambiente_id, $instructor_id, $grupo_id, $dia_semana);

            if ($resultado) {
                // Redirigir a la página del instructor después de actualizar la clase
                header("Location: instructor.php");
                exit();
            } else {
                $error = "Error al actualizar la clase.";
            }
        }
    } else {
        $error = "Todos los campos son obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Clase</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-green-50 font-sans">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-semibold mb-6 text-green-900 text-center">Editar Clase</h1>

        <?php if (isset($error)): ?>
            <div class="bg-red-100 text-red-700 p-4 mb-6 rounded-lg">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="bg-white p-8 rounded-lg shadow-lg max-w-md mx-auto">
            <div class="mb-4">
                <label for="grupo_id" class="block text-gray-700 font-medium mb-2">Grupo:</label>
                <select id="grupo_id" name="grupo_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                    <option value="">Seleccione un grupo</option>
                    <?php foreach ($grupos as $grupo): ?>
                        <option value="<?= $grupo['id'] ?>" <?= ($grupo['id'] == $clase_info['id_grupo']) ? 'selected' : '' ?>>
                            <?= $grupo['nombre'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label for="fecha" class="block text-gray-700 font-medium mb-2">Fecha:</label>
                <input type="date" id="fecha" name="fecha" value="<?= $clase_info['fecha'] ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="hora_inicio" class="block text-gray-700 font-medium mb-2">Hora de inicio:</label>
                <input type="time" id="hora_inicio" name="hora_inicio" value="<?= $clase_info['hora_inicio'] ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="hora_fin" class="block text-gray-700 font-medium mb-2">Hora de fin:</label>
                <input type="time" id="hora_fin" name="hora_fin" value="<?= $clase_info['hora_fin'] ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="dia_semana" class="block text-gray-700 font-medium mb-2">Día de la semana:</label>
                <select id="dia_semana" name="dia_semana" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                    <option value="">Seleccione un día</option>
                    <?php 
                    $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                    foreach ($dias as $dia): 
                    ?>
                        <option value="<?= $dia ?>" <?= ($dia == $clase_info['dia_semana']) ? 'selected' : '' ?>>
                            <?= $dia ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-6">
                <label for="ambiente_id" class="block text-gray-700 font-medium mb-2">Ambiente:</label>
                <select id="ambiente_id" name="ambiente_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                    <option value="">Seleccione un ambiente</option>
                    <?php foreach ($ambientes as $ambiente): ?>
                        <option value="<?= $ambiente['id'] ?>" <?= ($ambiente['id'] == $clase_info['id_ambiente']) ? 'selected' : '' ?>>
                            <?= $ambiente['nombre'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex justify-between">
                <a href="instructor.php" class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition-colors">Cancelar</a>
                <button type="submit" class="bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">Guardar Cambios</button>
            </div>
        </form>
    </div>

</body>

</html>