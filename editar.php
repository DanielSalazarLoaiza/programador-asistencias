<?php
require 'Database.php';
require 'Clase.php';

$clase = new Clase();

// Obtener todos los ambientes
$ambientes = $clase->obtenerAmbientes();  // Método para obtener la lista de ambientes

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Actualizar la clase con el ambiente seleccionado
    $clase->actualizar(
        $_POST['id'],
        $_POST['institucion'],
        $_POST['ficha'],
        $_POST['competencia'],
        $_POST['instructor'],
        $_POST['hora_inicio'],
        $_POST['hora_fin'],
        $_POST['dia_semana'],
        $_POST['ambiente'] // Ambiente seleccionado
    );
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];
$claseActual = $clase->obtenerPorId($id);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Clase</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Editar Clase</h1>
        <form method="POST" class="bg-white p-4 rounded shadow">
            <input type="hidden" name="id" value="<?php echo $claseActual['id']; ?>">

            <!-- Campos de clase -->
            <div class="mb-4">
                <label class="block text-gray-700">Institución</label>
                <input type="text" name="institucion" value="<?php echo $claseActual['institucion']; ?>"
                    class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Ficha</label>
                <input type="text" name="ficha" value="<?php echo $claseActual['ficha']; ?>"
                    class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Competencia</label>
                <input type="text" name="competencia" value="<?php echo $claseActual['competencia']; ?>"
                    class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Instructor</label>
                <input type="text" name="instructor" value="<?php echo $claseActual['instructor']; ?>"
                    class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Hora Inicio</label>
                <input type="time" name="hora_inicio" value="<?php echo $claseActual['hora_inicio']; ?>"
                    class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Hora Fin</label>
                <input type="time" name="hora_fin" value="<?php echo $claseActual['hora_fin']; ?>"
                    class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Día de la Semana</label>
                <select name="dia_semana" class="w-full p-2 border rounded">
                    <option value="Lunes" <?php echo ($claseActual['dia_semana'] == 'Lunes') ? 'selected' : ''; ?>>Lunes
                    </option>
                    <option value="Martes" <?php echo ($claseActual['dia_semana'] == 'Martes') ? 'selected' : ''; ?>>Martes
                    </option>
                    <option value="Miércoles" <?php echo ($claseActual['dia_semana'] == 'Miércoles') ? 'selected' : ''; ?>>Miércoles
                    </option>
                    <option value="Jueves" <?php echo ($claseActual['dia_semana'] == 'Jueves') ? 'selected' : ''; ?>>Jueves
                    </option>
                    <option value="Viernes" <?php echo ($claseActual['dia_semana'] == 'Viernes') ? 'selected' : ''; ?>>Viernes
                    </option>
                </select>
            </div>

            <!-- Campo para seleccionar el ambiente -->
            <div class="mb-4">
                <label class="block text-gray-700">Ambiente</label>
                <select name="ambiente" class="w-full p-2 border rounded">
                    <option value="">Seleccione un ambiente</option>
                    <?php
                    // Mostrar la lista de ambientes disponibles
                    foreach ($ambientes as $ambiente) {
                        $selected = ($claseActual['ambiente_id'] == $ambiente['id']) ? 'selected' : ''; // Seleccionar el ambiente actual
                        echo "<option value='{$ambiente['id']}' {$selected}>{$ambiente['nombre']}</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" class="bg-blue-500 text-white p-2 rounded">Guardar Cambios</button>
        </form>
    </div>
</body>

</html>
