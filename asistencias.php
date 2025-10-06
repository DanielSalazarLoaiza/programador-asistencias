<?php
session_start();
require_once 'Database.php';
require_once 'Clase.php';

if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    header('Location: login.php');
    exit();
}

$clase = new Clase();
$clases = $clase->obtenerPorInstructor($_SESSION['instructor_id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tomar Asistencia - SENA Asistencias</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script>
        function mostrarAlerta(mensaje) {
            const modal = document.getElementById('modal-alerta');
            const mensajeModal = document.getElementById('mensaje-alerta');
            mensajeModal.textContent = mensaje;
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 1000);
        }
    </script>
</head>
<body class="bg-gradient-to-r from-blue-50 to-purple-50 min-h-screen">
    <!-- Modal para alertas -->
    <div id="modal-alerta" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <p id="mensaje-alerta" class="text-lg font-semibold"></p>
        </div>
    </div>

    <!-- Modal para ingresar horas -->
    <div id="modal-horas" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <p class="text-lg font-semibold mb-4">Ingresa las horas de asistencia para todos los aprendices:</p>
            <input type="number" id="input-horas" class="w-full px-3 py-2 border rounded-lg mb-4" placeholder="Horas" min="0">
            <div class="flex justify-end">
                <button id="cancelar-modal" class="bg-gray-500 text-white px-4 py-2 rounded-lg mr-2 hover:bg-gray-600 transition duration-300">Cancelar</button>
                <button id="confirmar-modal" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300">Confirmar</button>
            </div>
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
        <h1 class="text-2xl font-bold mb-6 text-center">Tomar Asistencia</h1>

        <!-- Formulario para seleccionar la clase -->
        <div class="mb-8">
            <label class="block text-gray-700 text-lg font-semibold mb-2">Selecciona una Clase</label>
            <select id="selector-clase" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                <option value="0">-- Selecciona una clase --</option>
                <?php foreach ($clases as $clase): ?>
                    <option value="<?= $clase['id'] ?>">
                        <?= $clase['fecha'] ?> (<?= $clase['hora_inicio'] ?> - <?= $clase['hora_fin'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Contenedor para mostrar los aprendices -->
        <div id="contenedor-aprendices" class="hidden bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Aprendices</h2>
            <button id="marcar-todos" class="bg-green-500 text-white px-4 py-2 rounded-lg mb-4 hover:bg-green-600 transition duration-300">
                Todos asistieron
            </button>
            <form id="formulario-asistencia" method="POST">
                <table class="w-full bg-white border rounded-lg">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 text-left">Nombre del Aprendiz</th>
                            <th class="px-4 py-2 text-left">Asistencia</th>
                            <th class="px-4 py-2 text-left">Horas de Asistencia</th>
                        </tr>
                    </thead>
                    <tbody id="lista-aprendices">
                        <!-- Los aprendices se cargarán aquí dinámicamente -->
                    </tbody>
                </table>
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition duration-300 shadow-lg mt-4">
                    Guardar Asistencia
                </button>
            </form>
        </div>
    </div>

    <!-- Script para cargar aprendices dinámicamente -->
    <script>
        document.getElementById('selector-clase').addEventListener('change', function () {
            const idClase = this.value;
            const contenedor = document.getElementById('contenedor-aprendices');
            const lista = document.getElementById('lista-aprendices');

            if (idClase > 0) {
                // Ocultar el contenedor y limpiar la lista mientras se carga
                contenedor.classList.add('hidden');
                lista.innerHTML = '';

                // Hacer una solicitud AJAX para obtener los aprendices
                fetch(`obtener_aprendices.php?id_clase=${idClase}`)
                    .then(respuesta => respuesta.json())
                    .then(datos => {
                        if (datos.length > 0) {
                            // Mostrar los aprendices
                            datos.forEach(aprendiz => {
                                const fila = document.createElement('tr');
                                fila.innerHTML = `
                                    <td class="px-4 py-2">${aprendiz.nombre}</td>
                                    <td class="px-4 py-2">
                                        <input type="checkbox" name="asistencia[${aprendiz.id}]" class="checkbox-asistencia">
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" name="horas_asistencia[${aprendiz.id}]" class="input-horas-asistencia w-full px-3 py-2 border rounded-lg" disabled>
                                    </td>
                                `;
                                lista.appendChild(fila);
                            });
                            contenedor.classList.remove('hidden');
                        } else {
                            mostrarAlerta('No hay aprendices en esta clase.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        mostrarAlerta('Error al cargar los aprendices.');
                    });
            } else {
                contenedor.classList.add('hidden');
            }
        });

        // Habilitar campo de horas si el checkbox está marcado
        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('checkbox-asistencia')) {
                const inputHoras = e.target.closest('tr').querySelector('.input-horas-asistencia');
                inputHoras.disabled = !e.target.checked;
                if (!e.target.checked) {
                    inputHoras.value = ''; // Limpiar el campo si no está marcado
                }
            }
        });

        // Mostrar el modal al hacer clic en "Todos asistieron"
        document.getElementById('marcar-todos').addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('modal-horas').classList.remove('hidden');
        });

        // Manejar la confirmación del modal
        document.getElementById('confirmar-modal').addEventListener('click', function () {
            const horas = document.getElementById('input-horas').value;

            if (horas !== '' && !isNaN(horas)) {
                const checkboxes = document.querySelectorAll('.checkbox-asistencia');
                const inputsHoras = document.querySelectorAll('.input-horas-asistencia');
                checkboxes.forEach(checkbox => checkbox.checked = true);
                inputsHoras.forEach(input => {
                    input.disabled = false;
                    input.value = horas;
                });
                document.getElementById('modal-horas').classList.add('hidden');
            } else {
                mostrarAlerta('Por favor, ingresa un número válido de horas.');
            }
        });

        // Manejar la cancelación del modal
        document.getElementById('cancelar-modal').addEventListener('click', function () {
            document.getElementById('modal-horas').classList.add('hidden');
        });

        // Manejar el envío del formulario de asistencia
        document.getElementById('formulario-asistencia').addEventListener('submit', function (e) {
            e.preventDefault();
            const datosFormulario = new FormData(this);
            const idClase = document.getElementById('selector-clase').value;

            fetch('guardar_asistencia.php?id_clase=' + idClase, {
                method: 'POST',
                body: datosFormulario
            })
            .then(respuesta => respuesta.json())
            .then(datos => {
                if (datos.exito) {
                    mostrarAlerta('Asistencia guardada exitosamente.');
                } else {
                    mostrarAlerta('Error al guardar la asistencia.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarAlerta('Error al guardar la asistencia.');
            });
        });
    </script>
</body>
</html>