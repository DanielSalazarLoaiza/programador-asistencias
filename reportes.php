<?php
session_start();
require_once 'Database.php';
require_once 'Clase.php';

if (!isset($_SESSION['rol_id'])) {
    header('Location: login.php');
    exit();
}

$clase = new Clase();
$grupos = $clase->obtenerGrupos();

// Filtrar por grupo si se selecciona uno
$id_grupo_seleccionado = isset($_GET['id_grupo']) ? (int)$_GET['id_grupo'] : 0;
$aprendices_con_faltas = [];

if ($id_grupo_seleccionado > 0) {
    // Obtener todos los aprendices del grupo seleccionado
    $aprendices = $clase->obtenerAprendicesPorGrupo($id_grupo_seleccionado);

    // Calcular las faltas de cada aprendiz
    foreach ($aprendices as $aprendiz) {
        $faltas = $clase->obtenerFaltasPorAprendiz($aprendiz['id']);
        if ($faltas >= 3) {
            $aprendices_con_faltas[] = [
                'id' => $aprendiz['id'],
                'nombre' => $aprendiz['nombre'],
                'faltas' => $faltas
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - SENA Asistencias</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script>
        function mostrarDetalles(idAprendiz) {
            fetch(`obtener_detalles_faltas.php?aprendiz_id=${idAprendiz}`)
                .then(respuesta => respuesta.json())
                .then(datos => {
                    const modal = document.getElementById('modal-detalles');
                    const contenidoModal = document.getElementById('contenido-detalles');
                    contenidoModal.innerHTML = '';

                    if (datos.length > 0) {
                        datos.forEach(falta => {
                            const elementoFalta = document.createElement('div');
                            elementoFalta.className = 'mb-2 p-2 bg-gray-100 rounded-lg';
                            elementoFalta.textContent = `Fecha: ${falta.fecha} (${falta.hora_inicio} - ${falta.hora_fin})`;
                            contenidoModal.appendChild(elementoFalta);
                        });
                    } else {
                        contenidoModal.textContent = 'No hay detalles de faltas.';
                    }

                    modal.classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function cerrarModal() {
            document.getElementById('modal-detalles').classList.add('hidden');
        }
    </script>
</head>
<body class="bg-gradient-to-r from-blue-50 to-purple-50 min-h-screen">
    <!-- Modal para detalles de faltas -->
    <div id="modal-detalles" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow-lg w-96">
            <h2 class="text-xl font-bold mb-4">Detalles de Faltas</h2>
            <div id="contenido-detalles" class="mb-4"></div>
            <button onclick="cerrarModal()" class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition duration-300">
                Cerrar
            </button>
        </div>
    </div>

    <!-- Botón de regreso -->
    <a href="instructor.php" class="absolute top-4 left-4 p-2 bg-white rounded-full shadow-lg hover:bg-gray-100 transition duration-300">
        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
    </a>

    <!-- Contenido principal -->
    <div class="container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6 text-center">Reportes de Faltas</h1>

        <!-- Selector de grupo -->
        <form method="GET" class="mb-8">
            <label class="block text-gray-700 text-lg font-semibold mb-2">Selecciona un Grupo</label>
            <select name="id_grupo" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                <option value="0">-- Selecciona un grupo --</option>
                <?php foreach ($grupos as $grupo): ?>
                    <option value="<?= $grupo['id'] ?>" <?= $id_grupo_seleccionado == $grupo['id'] ? 'selected' : '' ?>>
                        <?= $grupo['nombre'] ?> (<?= $grupo['numero_ficha'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition duration-300 shadow-lg mt-4">
                Filtrar
            </button>
        </form>

        <!-- Lista de aprendices con 3 o más faltas -->
        <?php if ($id_grupo_seleccionado > 0): ?>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-semibold mb-4">Aprendices con 3 o más faltas</h2>
                <div class="space-y-4">
                    <!-- Encabezados -->
                    <div class="grid grid-cols-3 gap-4 bg-gray-100 p-4 rounded-lg">
                        <div class="font-semibold">Nombre del Aprendiz</div>
                        <div class="font-semibold">Faltas</div>
                        <div class="font-semibold">Acciones</div>
                    </div>

                    <!-- Aprendices -->
                    <?php if (!empty($aprendices_con_faltas)): ?>
                        <?php foreach ($aprendices_con_faltas as $aprendiz): ?>
                            <div class="grid grid-cols-3 gap-4 p-4 border-b border-gray-200">
                                <div><?= $aprendiz['nombre'] ?></div>
                                <div><?= $aprendiz['faltas'] ?></div>
                                <div>
                                    <button onclick="mostrarDetalles(<?= $aprendiz['id'] ?>)" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300">
                                        Detalles
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center p-4">No hay aprendices con 3 o más faltas en este grupo.</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>