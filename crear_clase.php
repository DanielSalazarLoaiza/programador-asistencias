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

// Obtener los ambientes disponibles
$ambientes_query = "SELECT * FROM ambientes";
$ambientes_result = $conn->query($ambientes_query);
$ambientes = [];
while ($ambiente = $ambientes_result->fetch_assoc()) {
    $ambientes[] = $ambiente;
}

// Obtener los grupos disponibles
$grupos_query = "SELECT * FROM grupos";
$grupos_result = $conn->query($grupos_query);
$grupos = [];
while ($grupo = $grupos_result->fetch_assoc()) {
    $grupos[] = $grupo;
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = $_POST['fecha'] ?? '';
    $hora_inicio = $_POST['hora_inicio'] ?? '';
    $hora_fin = $_POST['hora_fin'] ?? '';
    $ambiente_id = $_POST['ambiente_id'] ?? '';
    $grupo_id = $_POST['grupo_id'] ?? '';
    
    // Determinar automáticamente el día de la semana a partir de la fecha
    $dias_semana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
    $dia_numero = date('w', strtotime($fecha));
    $dia_semana = $dias_semana[$dia_numero];
    
    // Verificar si es domingo
    if ($dia_numero == 0) {
        $error = "No se pueden programar clases los domingos.";
    } else {
        // Validar que los campos no estén vacíos
        if (!empty($fecha) && !empty($hora_inicio) && !empty($hora_fin) && !empty($ambiente_id) && !empty($grupo_id)) {
            // Crear una nueva instancia de Clase
            $clase = new Clase();
            
            // Verificar si hay solapamiento
            if ($clase->haySolapamiento($fecha, $hora_inicio, $hora_fin, $ambiente_id, $dia_semana)) {
                $error = "Ya existe una clase programada en ese ambiente, día y horario.";
            } else {
                // Insertar la nueva clase
                $resultado = $clase->crear($fecha, $hora_inicio, $hora_fin, $ambiente_id, $instructor_id, $grupo_id, $dia_semana);

                if ($resultado) {
                    // Redirigir a la página del instructor después de crear la clase
                    header("Location: instructor.php");
                    exit();
                } else {
                    $error = "Error al crear la clase.";
                }
            }
        } else {
            $error = "Todos los campos son obligatorios.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Nueva Clase</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-green-50 font-sans">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-semibold mb-6 text-green-900 text-center">Crear Nueva Clase</h1>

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
                        <option value="<?= $grupo['id'] ?>"><?= $grupo['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label for="fecha" class="block text-gray-700 font-medium mb-2">Fecha:</label>
                <input type="date" id="fecha" name="fecha" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="hora_inicio" class="block text-gray-700 font-medium mb-2">Hora de inicio:</label>
                <input type="time" id="hora_inicio" name="hora_inicio" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="hora_fin" class="block text-gray-700 font-medium mb-2">Hora de fin:</label>
                <input type="time" id="hora_fin" name="hora_fin" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-6">
                <label for="ambiente_id" class="block text-gray-700 font-medium mb-2">Ambiente:</label>
                <select id="ambiente_id" name="ambiente_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                    <option value="">Seleccione un ambiente</option>
                    <?php foreach ($ambientes as $ambiente): ?>
                        <option value="<?= $ambiente['id'] ?>"><?= $ambiente['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex justify-between">
                <a href="instructor.php" class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition-colors">Cancelar</a>
                <button type="submit" class="bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">Crear Clase</button>
            </div>
        </form>
    </div>

</body>

</html>