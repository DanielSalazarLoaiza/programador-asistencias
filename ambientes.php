<?php
require 'Database.php';
require 'Clase.php';

// Obtener todos los ambientes disponibles
$clase = new Clase();
$ambientes = $clase->obtenerAmbientes(); // Nuevo método para obtener ambientes

// Obtener el ambiente desde el formulario o la URL
$ambiente = $_GET['ambiente'] ?? '';

$clasesAmbiente = $ambiente ? $clase->obtenerPorAmbiente($ambiente) : [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programador Semanal - Ambiente</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-50 font-sans">

    <div class="container mx-auto p-6">
        <!-- Botón para regresar al index -->
        <a href="index.php" class="bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition-colors mb-4 inline-block">Regresar al Inicio</a>

        <!-- Selector de ambiente (dropdown) -->
        <form method="GET" action="ambientes.php" class="mb-6">
            <label class="block text-gray-700">Seleccionar Ambiente:</label>
            <div class="flex">
                <select name="ambiente" class="w-full p-2 border rounded-l-lg">
                    <option value="">Seleccione un ambiente</option>
                    <?php foreach ($ambientes as $amb): ?>
                        <option value="<?php echo $amb['ambiente']; ?>" <?php echo ($ambiente == $amb['ambiente']) ? 'selected' : ''; ?>>
                            <?php echo $amb['ambiente']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="bg-green-500 text-white p-2 rounded-r-lg hover:bg-green-600 transition-colors">Ver</button>
            </div>
        </form>

        <h1 class="text-3xl font-semibold mb-6 text-green-900 text-center">Programador Semanal - Ambiente: <?php echo $ambiente; ?></h1>

        <!-- Días de la semana -->
        <div class="grid grid-cols-7 gap-4 text-center mb-4"> <!-- Cambiar a 7 columnas -->
    <!-- Columna de horas vacía -->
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
            <div class="bg-green-200">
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
                    foreach ($clasesAmbiente as $clase) {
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
                            echo "<p class='text-xs text-green-700'><strong>Institución:</strong> {$clase['institucion']}</p>";
                            echo "<p class='text-xs text-green-700'><strong>Ficha:</strong> {$clase['ficha']}</p>";
                            echo "<p class='text-xs text-green-700'><strong>Competencia:</strong> {$clase['competencia']}</p>";
                            echo "<p class='text-xs text-green-700'><strong>Instructor:</strong> {$clase['instructor']}</p>";
                            echo "<p class='text-xs text-green-700'><strong>Hora:</strong> {$clase['hora_inicio']} - {$clase['hora_fin']}</p>";
                            echo "</div>";
                        }
                    }
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>

</body>
</html>