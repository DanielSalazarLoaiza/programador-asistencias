<?php
require 'Database.php';
require 'Clase.php';

session_start();

if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: index.php");
    exit();
}

$dia_seleccionado = isset($_GET['dia']) ? $_GET['dia'] : 'Lunes';
$ambiente_seleccionado = isset($_GET['ambiente']) ? (int)$_GET['ambiente'] : null;

$clase = new Clase();
$clases = $clase->obtenerPorDia($dia_seleccionado);
$todos_ambientes = $clase->obtenerAmbientes();

// Filtrar por ambiente si está seleccionado
if ($ambiente_seleccionado) {
    $clases = array_filter($clases, function($clase) use ($ambiente_seleccionado) {
        return $clase['id_ambiente'] == $ambiente_seleccionado;
    });
}

// Obtener ambientes con clases
$ambientes_con_clases = [];
$ambientes_ids = [];

foreach ($clases as $clase_item) {
    if (!in_array($clase_item['id_ambiente'], $ambientes_ids)) {
        $ambientes_ids[] = $clase_item['id_ambiente'];
        $ambiente_detalle = $clase->obtenerAmbientePorId($clase_item['id_ambiente']);
        if ($ambiente_detalle) {
            $ambientes_con_clases[] = $ambiente_detalle;
        }
    }
}

$hay_clases_dia = !empty($clases);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programador Semanal - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-50 font-sans">

    <div class="container mx-auto p-6">
        <!-- Encabezado -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-semibold text-green-900">Programador Semanal - Administrador</h1>
            <div class="flex space-x-4">
                        <a href="logout.php" class="text-gray-700 hover:text-blue-600 font-semibold">Cerrar Sesión</a>
                    </div>
            <a href="dashboard_super_admin.php" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-200 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <line x1="19" y1="8" x2="19" y2="14"></line>
                    <line x1="22" y1="11" x2="16" y2="11"></line>
                </svg>
                Gestionar
            </a>
        </div>

        <!-- Filtros -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <!-- Selector de día -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Día de la semana</label>
                <form method="GET" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                    <input type="hidden" name="ambiente" value="<?php echo $ambiente_seleccionado; ?>">
                    <select name="dia" onchange="this.form.submit()" class="w-full bg-green-600 text-white p-2 rounded-md">
                        <?php
                        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                        foreach ($dias as $dia) {
                            echo "<option value='{$dia}'" . ($dia == $dia_seleccionado ? " selected" : "") . ">{$dia}</option>";
                        }
                        ?>
                    </select>
                </form>
            </div>

            <!-- Selector de ambiente -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Filtrar por ambiente</label>
                <form method="GET" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                    <input type="hidden" name="dia" value="<?php echo $dia_seleccionado; ?>">
                    <select name="ambiente" onchange="this.form.submit()" class="w-full bg-green-600 text-white p-2 rounded-md">
                        <option value="">Todos los ambientes</option>
                        <?php foreach ($todos_ambientes as $ambiente): ?>
                            <option value="<?php echo $ambiente['id']; ?>" <?php echo $ambiente_seleccionado == $ambiente['id'] ? 'selected' : ''; ?>>
                                <?php echo $ambiente['nombre']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>

        <?php if (!$hay_clases_dia): ?>
        <!-- Mensaje cuando no hay clases -->
        <div class="bg-white p-8 rounded-lg shadow-lg text-center">
            <h2 class="text-2xl font-semibold text-green-800 mb-4">
                <?php if ($ambiente_seleccionado): ?>
                    No hay clases programadas para el <?php echo $dia_seleccionado; ?> en este ambiente
                <?php else: ?>
                    No hay clases programadas para el <?php echo $dia_seleccionado; ?>
                <?php endif; ?>
            </h2>
            <p class="text-gray-600">Seleccione otro día, ambiente o agregue clases.</p>
        </div>
        <?php else: ?>
        <!-- Programador Semanal -->
        <div class="grid grid-cols-<?php echo count($ambientes_con_clases) + 1; ?> gap-4 text-center mb-4">
            <div class="bg-green-200 p-4 rounded-lg shadow-lg text-green-800 font-semibold">Hora</div>
            <?php foreach ($ambientes_con_clases as $ambiente): ?>
                <div class="bg-green-100 p-4 rounded-lg shadow-lg text-green-800 font-semibold"><?php echo $ambiente['nombre']; ?></div>
            <?php endforeach; ?>
        </div>

        <!-- Contenedor de horas y programación -->
        <div class="grid grid-cols-<?php echo count($ambientes_con_clases) + 1; ?> gap-4">
            <!-- Columna de horas -->
            <div class="bg-green-200 rounded-lg">
                <?php for ($hora = 7; $hora <= 22; $hora++): ?>
                    <div class="h-10 flex items-center justify-center text-gray-700 border-b border-green-300"><?php echo $hora; ?>:00</div>
                    <div class="h-10 flex items-center justify-center text-gray-700 border-b border-green-300"><?php echo $hora; ?>:30</div>
                <?php endfor; ?>
            </div>

            <!-- Columnas de ambientes -->
            <?php foreach ($ambientes_con_clases as $ambiente): ?>
                <div class="bg-white rounded-lg shadow-lg relative" style="height: 64rem;">
                    <?php foreach ($clases as $clase_item): ?>
                        <?php if ($clase_item['id_ambiente'] == $ambiente['id']): ?>
                            <?php
                            $hora_inicio = strtotime($clase_item['hora_inicio']);
                            $hora_fin = strtotime($clase_item['hora_fin']);
                            
                            // Calcular posición y altura
                            $hora_inicio_index = (date('G', $hora_inicio) - 7) * 2;
                            $minutos_inicio = date('i', $hora_inicio);
                            if ($minutos_inicio >= 30) $hora_inicio_index += 1;
                            
                            $hora_fin_index = (date('G', $hora_fin) - 7) * 2;
                            $minutos_fin = date('i', $hora_fin);
                            if ($minutos_fin >= 30) $hora_fin_index += 1;
                            if ($minutos_fin == 0 && $hora_fin_index > 0) $hora_fin_index -= 1;
                            
                            $duracion = $hora_fin_index - $hora_inicio_index;
                            $top = $hora_inicio_index * 2.5; // 2.5rem por cada media hora
                            $height = $duracion * 2.5; // Altura en rem
                            
                            // Obtener información
                            $grupo_nombre = $clase->obtenerGrupoNombre($clase_item['id_grupo']);
                            $instructor_nombre = $clase->obtenerNombreInstructor($clase_item['id_instructor']);
                            ?>
                            
                            <!-- Tarjeta de clase -->
                            <div class="absolute w-full left-0 bg-green-200 border border-green-400 rounded-lg p-2 shadow-sm hover:shadow-lg transition-all duration-200" style="top: <?php echo $top; ?>rem; height: <?php echo $height; ?>rem;">
                                <p class="text-xs font-medium truncate"><?php echo $grupo_nombre; ?></p>
                                <p class="text-xs truncate"><?php echo $instructor_nombre; ?></p>
                                <p class="text-xs"><?php echo $clase_item['hora_inicio']; ?> - <?php echo $clase_item['hora_fin']; ?></p>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

</body>
</html>