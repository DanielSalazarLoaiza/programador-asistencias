<?php
require 'Database.php';
require 'Clase.php';

// Iniciar sesión y verificar que el usuario es un instructor
session_start();

if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: login.php");
    exit();
}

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

// Procesar la confirmación de eliminación
if (isset($_POST['confirmar']) && $_POST['confirmar'] == 'si') {
    // Eliminar la clase
    $resultado = $clase->eliminar($clase_id);
    
    if ($resultado) {
        // Redirigir a la página del instructor después de eliminar la clase
        header("Location: instructor.php");
        exit();
    } else {
        $error = "Error al eliminar la clase.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Clase</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-green-50 font-sans">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-semibold mb-6 text-green-900 text-center">Eliminar Clase</h1>

        <?php if (isset($error)): ?>
            <div class="bg-red-100 text-red-700 p-4 mb-6 rounded-lg">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="bg-white p-8 rounded-lg shadow-lg max-w-md mx-auto">
            <p class="text-gray-700 mb-6">¿Está seguro de que desea eliminar esta clase?</p>
            
            <div class="bg-gray-100 p-4 rounded-lg mb-6">
                <p><strong>Grupo:</strong> <?= $clase_info['grupo_nombre'] ?? 'No asignado' ?></p>
                <p><strong>Fecha:</strong> <?= $clase_info['fecha'] ?></p>
                <p><strong>Horario:</strong> <?= $clase_info['hora_inicio'] ?> - <?= $clase_info['hora_fin'] ?></p>
                <p><strong>Día:</strong> <?= $clase_info['dia_semana'] ?></p>
                <p><strong>Ambiente:</strong> <?= $clase_info['ambiente_nombre'] ?? 'No asignado' ?></p>
            </div>
            
            <form action="" method="POST" class="flex justify-between">
                <input type="hidden" name="confirmar" value="si">
                <a href="instructor.php" class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition-colors">Cancelar</a>
                <button type="submit" class="bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition-colors">Eliminar</button>
            </form>
        </div>
    </div>

</body>

</html>