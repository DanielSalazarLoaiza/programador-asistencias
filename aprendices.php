<?php
require 'Database.php';
require 'Clase.php';

session_start();

if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 3) {  // Verifica que el usuario esté logueado y sea un aprendiz
    header("Location: login.php");  // Redirige si no está logueado o no es instructor
    exit();
}

// Obtener el ID del aprendiz y su grupo
$db = Database::getInstance();
$conn = $db->getConnection();

// Obtener información del aprendiz usando el correo de la sesión
$correo = $_SESSION['correo'] ?? '';

if (!empty($correo)) {
    $query = "SELECT a.id, a.id_grupo, g.nombre as grupo_nombre, g.numero_ficha 
              FROM aprendices a 
              JOIN grupos g ON a.id_grupo = g.id 
              WHERE a.correo = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $correo);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $aprendiz = $result->fetch_assoc();
        $aprendiz_id = $aprendiz['id'];
        $grupo_id = $aprendiz['id_grupo'];
        $grupo_nombre = $aprendiz['grupo_nombre'];
        $numero_ficha = $aprendiz['numero_ficha'];
        
        // Guardar en sesión
        $_SESSION['aprendiz_id'] = $aprendiz_id;
        $_SESSION['grupo_id'] = $grupo_id;
        $_SESSION['grupo_nombre'] = $grupo_nombre;
        $_SESSION['ficha'] = $numero_ficha;
    }
}

// Si aún no tenemos el ID del aprendiz o grupo, mostrar error
if (!isset($aprendiz_id) || $aprendiz_id == 0) {
    echo "Error: No se pudo identificar al aprendiz. Por favor, inicie sesión nuevamente.";
    exit();
}

$grupo_id = $_SESSION['grupo_id'] ?? 0;
$grupo_nombre = $_SESSION['grupo_nombre'] ?? 'No asignado';
$numero_ficha = $_SESSION['ficha'] ?? 'No asignado';

// Obtener las clases del grupo
$clase = new Clase();
$clasesAprendiz = $clase->obtenerPorGrupo($grupo_id);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programador Semanal - Aprendiz</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-50 font-sans">

    <div class="container mx-auto p-6">
        <!-- Información del aprendiz -->
        <div class="bg-white p-4 rounded-lg shadow-lg mb-6">
            <p class="text-lg text-green-800">Bienvenido, <strong><?php echo $_SESSION['nombre'] ?? 'Aprendiz'; ?></strong></p>
            <p class="text-sm text-gray-600">Grupo: <?php echo $grupo_nombre; ?></p>
            <p class="text-sm text-gray-600">Ficha: <?php echo $numero_ficha; ?></p>
            <a href="logout.php" class="text-red-600 hover:underline text-sm">Cerrar sesión</a>
        </div>

        <!-- Título que muestra la ficha del aprendiz -->
        <h1 class="text-3xl font-semibold mb-6 text-green-900 text-center">Programador Semanal - Grupo: <?php echo $grupo_nombre; ?></h1>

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
                    foreach ($clasesAprendiz as $clase) {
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
                            echo "<p class='text-xs text-green-700'><strong>Instructor:</strong> " . ($clase['instructor_nombre'] ?? $clase['instructor']) . "</p>";
                            echo "<p class='text-xs text-green-700'><strong>Ambiente:</strong> " . ($clase['ambiente_nombre'] ?? 'No asignado') . "</p>";
                            echo "<p class='text-xs text-green-700'><strong>Hora:</strong> {$clase['hora_inicio']} - {$clase['hora_fin']}</p>";
                            echo "<p class='text-xs text-green-700'><strong>Fecha:</strong> " . ($clase['fecha'] ?? 'No asignada') . "</p>";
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