<?php
require 'Database.php';
require 'Clase.php';

// Iniciar sesión y verificar que el usuario es un instructor
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol_id'] != 2) {  // Verifica que el usuario esté logueado y sea un instructor
    header("Location: index.php");  // Redirige si no está logueado o no es instructor
    exit();
}


$clase = new Clase();
$clases = $clase->obtenerTodas();

// Filtrar clases para mostrar solo las del instructor que ha iniciado sesión
$instructor_nombre = $_SESSION['nombre'];
$clases_instructor = array_filter($clases, function($clase) use ($instructor_nombre) {
    return $clase['instructor'] == $instructor_nombre;  // Filtra las clases que coincidan con el nombre del instructor
});

// Obtener todos los ambientes
$ambientes = $clase->obtenerAmbientes();

if (isset($_GET['error']) && $_GET['error'] == 'conflicto_horario') {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4' role='alert'>";
    echo "<strong>Error:</strong> Ya existe una clase en ese horario.";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programador Semanal - Instructor</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-green-50 font-sans">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-semibold mb-6 text-green-900 text-center">Programador Semanal - Instructor</h1>

        <!-- Formulario para crear una nueva clase -->
        <form action="crear_clase.php" method="POST">
            <div class="mb-4">
                <label for="institucion" class="block text-green-700 font-semibold">Institución:</label>
                <input type="text" id="institucion" name="institucion" class="w-full p-2 border border-green-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="ficha" class="block text-green-700 font-semibold">Ficha:</label>
                <input type="text" id="ficha" name="ficha" class="w-full p-2 border border-green-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="competencia" class="block text-green-700 font-semibold">Competencia:</label>
                <input type="text" id="competencia" name="competencia" class="w-full p-2 border border-green-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="hora_inicio" class="block text-green-700 font-semibold">Hora Inicio:</label>
                <input type="time" id="hora_inicio" name="hora_inicio" class="w-full p-2 border border-green-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="hora_fin" class="block text-green-700 font-semibold">Hora Fin:</label>
                <input type="time" id="hora_fin" name="hora_fin" class="w-full p-2 border border-green-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="dia_semana" class="block text-green-700 font-semibold">Día de la Semana:</label>
                <select id="dia_semana" name="dia_semana" class="w-full p-2 border border-green-300 rounded-lg" required>
                    <option value="Lunes">Lunes</option>
                    <option value="Martes">Martes</option>
                    <option value="Miércoles">Miércoles</option>
                    <option value="Jueves">Jueves</option>
                    <option value="Viernes">Viernes</option>
                    <option value="Sábado">Sábado</option>
                </select>
            </div>

            <!-- Lista desplegable para seleccionar ambiente -->
            <div class="mb-4">
                <label for="ambiente" class="block text-green-700 font-semibold">Ambiente:</label>
                <select id="ambiente" name="ambiente_id" class="w-full p-2 border border-green-300 rounded-lg">
                    <option value="">Seleccione un ambiente</option>
                    <?php
                    foreach ($ambientes as $ambiente) {
                        echo "<option value='{$ambiente['id']}'>{$ambiente['nombre']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="text-center">
                <button type="submit" class="bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700">Crear Clase</button>
            </div>
        </form>
    </div>

</body>

</html>
