<?php
require 'Database.php';
require 'Clase.php';

// Iniciar sesión y verificar que el usuario es un instructor
session_start();

if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {  // Verifica que el usuario esté logueado y sea un instructor
    header("Location: login.php");  // Redirige si no está logueado o no es instructor
    exit();
}

$clase = new Clase();
$clases = $clase->obtenerTodas();

// Filtrar clases para mostrar solo las del instructor que ha iniciado sesión
$instructor_id = $_SESSION['instructor_id'] ?? 0;
$clases_instructor = array_filter($clases, function ($clase) use ($instructor_id) {
    return $clase['id_instructor'] == $instructor_id;  // Filtra las clases por ID del instructor
});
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
        <!-- <h1 class="text-3xl font-semibold mb-6 text-green-900 text-center">Programador Semanal - Instructor</h1>
        Barra de navegación -->
        <nav class="bg-white shadow-lg">
            <div class="container mx-auto px-6 py-4">
                <div class="flex justify-between items-center">
                    <div class="text-2xl font-bold text-gray-800">Bienvenido, Instructor
                        <strong><?php echo $_SESSION['nombre']; ?></div>
                    <div class="flex space-x-4">
                        <a href="logout.php" class="text-gray-700 hover:text-blue-600 font-semibold">Cerrar Sesión</a>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container mx-auto p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <!-- Tarjeta: Tomar Lista -->
                <a href="asistencias.php"
                    class="bg-white rounded-xl shadow-lg hover:shadow-2xl transform transition-transform duration-300 hover:-translate-y-2">
                    <div class="p-6">
                        <div class="flex items-center space-x-4">
                            <div class="bg-blue-100 p-3 rounded-full">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                    </path>
                                </svg>
                            </div>
                            <h2 class="text-xl font-semibold text-gray-800">Tomar Lista</h2>
                        </div>
                    </div>
                </a>

                <!-- Tarjeta: Ver Reportes -->
                <a href="reportes.php"
                    class="bg-white rounded-xl shadow-lg hover:shadow-2xl transform transition-transform duration-300 hover:-translate-y-2">
                    <div class="p-6">
                        <div class="flex items-center space-x-4">
                            <div class="bg-purple-100 p-3 rounded-full">
                                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </div>
                            <h2 class="text-xl font-semibold text-gray-800">Ver Reportes</h2>
                        </div>
                    </div>
                </a>

                <!-- <a href="crear_clase.php?instructor_id=<?php echo $instructor_id; ?>"
                    class="bg-white rounded-xl shadow-lg hover:shadow-2xl transform transition-transform duration-300 hover:-translate-y-2">
                    <div class="p-6">
                        <div class="flex items-center space-x-4">
                            <div class="bg-purple-100 p-3 rounded-full">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                            </div>
                            <h2 class="text-xl font-semibold text-gray-800">Crear
                                Nueva Clase</h2>
                        </div>
                    </div>
                </a> -->
            </div>
        </div>

        <!-- Días de la semana -->
        <div class="grid grid-cols-7 gap-4 text-center mb-4">
            <div></div>
            <?php
            $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']; // Incluir Sábado
            foreach ($dias as $dia) {
                echo "<div class='bg-green-100 p-4 rounded-lg shadow-lg text-green-800 font-semibold'>{$dia}</div>";
            }
            ?>
        </div>

        <!-- Contenedor de horas y programador -->
        <div class="grid grid-cols-7 gap-4 text-center">
            <!-- Columna de horas -->
            <div class="bg-green-200 ">
                <?php
                for ($hora = 7; $hora <= 23; $hora++) {
                    echo "<div class='h-10 flex items-center justify-end pr-24 text-gray-700 border-b border-green-300'>{$hora}:00</div>";
                    echo "<div class='h-10 flex items-center justify-end pr-24 text-gray-700 border-b border-green-300'>{$hora}:30</div>";
                }
                ?>
            </div>

            <!-- Programador -->
            <div class="grid grid-cols-6 gap-4 col-span-6 relative">
                <?php
                foreach ($dias as $dia) {
                    echo "<div class='bg-white p-4 rounded-lg shadow-lg relative'>";
                    foreach ($clases_instructor as $clase) {
                        if ($clase['dia_semana'] == $dia) {
                            $hora_inicio = strtotime($clase['hora_inicio']);
                            $hora_fin = strtotime($clase['hora_fin']);
                            $hora_inicio_index = (date('G', $hora_inicio) - 7) * 2 + (date('i', $hora_inicio) / 30);
                            $hora_fin_index = (date('G', $hora_fin) - 7) * 2.1 + (date('i', $hora_fin) / 30);
                            $duracion = $hora_fin_index - $hora_inicio_index;
                            $top = $hora_inicio_index * 2.5; // Ajuste de altura (más pequeño)
                            $height = $duracion * 2.5; // Ajuste de altura (más pequeño)
                
                            // Arreglamos el caso donde el final de la clase es justo en la hora
                            if ($hora_fin_index == $hora_inicio_index) {
                                $height = 1; // Para evitar que se colapse en caso de que la clase tenga una duración mínima.
                            }

                            // Corrección para clases de larga duración (por ejemplo, 7 a 11 AM)
                            if ($hora_fin_index > 30) {
                                $height = max($height, 10); // Aseguramos que las clases largas lleguen hasta el final.
                            }

                            echo "<div class='absolute w-full left-0 bg-green-200 border border-green-400 rounded-lg p-2 shadow-sm hover:shadow-lg transition-shadow' style='top: {$top}rem; height: {$height}rem;'>";
                            echo "<p class='text-xs text-green-700'><strong>Grupo:</strong> " . ($clase['grupo_nombre'] ?? 'No asignado') . "</p>";
                            echo "<p class='text-xs text-green-700'><strong>Fecha:</strong> " . ($clase['fecha'] ?? 'No asignada') . "</p>";
                            echo "<p class='text-xs text-green-700'><strong>Hora:</strong> {$clase['hora_inicio']} - {$clase['hora_fin']}</p>";
                            echo "<p class='text-xs text-green-700'><strong>Ambiente:</strong> " . ($clase['ambiente_nombre'] ?? 'No asignado') . "</p>";
                            echo "<div class='mt-2'>";
                            echo "<a href='editar_clase.php?id={$clase['id']}' class='text-xs text-white hover:text-white transition-colors mt-2 inline-block bg-green-600 rounded-lg py-2 px-4 '>Editar</a> | ";
                            echo "<a href='eliminar_clase.php?id={$clase['id']}' class='text-xs text-white hover:text-white transition-colors mt-2 inline-block bg-red-600 rounded-lg py-2 px-4'>Eliminar</a>";
                            echo "</div>";
                            echo "</div>";
                        }
                    }
                    echo "</div>";
                }
                ?>
            </div>
        </div>

        <!-- Botón para crear nueva clase
        <a href="crear_clase.php?instructor_id=<?php echo $instructor_id; ?>"
            class="mt-6 inline-block bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">Crear
            Nueva Clase</a> -->
    </div>

</body>

</html>