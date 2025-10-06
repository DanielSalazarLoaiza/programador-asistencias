<?php
session_start();

if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 4) {
    header("Location: index.php");
    exit();
}

require_once 'Database.php';
require_once 'Clase.php';

$db = Database::getInstance();
$clase = new Clase();

// Obtener datos para los select
$ambientes = $clase->obtenerAmbientes();
$instructores = $clase->obtenerInstructores();
$grupos = $clase->obtenerGrupos();
$programas = $clase->obtenerProgramas();
$centros = $clase->obtenerCentros();

// Procesar formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Crear programa
    if (isset($_POST['crear_programa'])) {
        $nombre = trim($_POST['nombre_programa']);
        
        if (!empty($nombre)) {
            $stmt = $db->getConnection()->prepare("INSERT INTO programas (nombre) VALUES (?)");
            $stmt->bind_param("s", $nombre);
            if ($stmt->execute()) {
                $mensaje = "Programa creado exitosamente";
                $tipoMensaje = "success";
                header("Refresh:0");
            } else {
                $mensaje = "Error al crear el programa";
                $tipoMensaje = "error";
            }
        }
    }
    
    // Actualizar programa
    if (isset($_POST['actualizar_programa'])) {
        $id = $_POST['id_programa'];
        $nombre = trim($_POST['nombre_programa']);
        
        if (!empty($nombre) && !empty($id)) {
            if ($clase->actualizarPrograma($id, $nombre)) {
                $mensaje = "Programa actualizado exitosamente";
                $tipoMensaje = "success";
                header("Refresh:0");
            } else {
                $mensaje = "Error al actualizar el programa";
                $tipoMensaje = "error";
            }
        }
    }
    
    // Eliminar programa
    if (isset($_GET['eliminar_programa'])) {
        $id = $_GET['eliminar_programa'];
        if ($clase->eliminarPrograma($id)) {
            $mensaje = "Programa eliminado exitosamente";
            $tipoMensaje = "success";
            header("Refresh:0; url=coordinador.php");
        } else {
            $mensaje = "Error al eliminar el programa";
            $tipoMensaje = "error";
        }
    }
    
    // Crear ambiente
    if (isset($_POST['crear_ambiente'])) {
        $nombre = trim($_POST['nombre_ambiente']);
        $centro_id = $_POST['centro_id'];
        
        if (!empty($nombre) && !empty($centro_id)) {
            $stmt = $db->getConnection()->prepare("INSERT INTO ambientes (nombre, id_centro) VALUES (?, ?)");
            $stmt->bind_param("si", $nombre, $centro_id);
            if ($stmt->execute()) {
                $mensaje = "Ambiente creado exitosamente";
                $tipoMensaje = "success";
                header("Refresh:0");
            } else {
                $mensaje = "Error al crear el ambiente";
                $tipoMensaje = "error";
            }
        }
    }
    
    // Actualizar ambiente
    if (isset($_POST['actualizar_ambiente'])) {
        $id = $_POST['id_ambiente'];
        $nombre = trim($_POST['nombre_ambiente']);
        $centro_id = $_POST['centro_id'];
        
        if (!empty($nombre) && !empty($centro_id) && !empty($id)) {
            if ($clase->actualizarAmbiente($id, $nombre, $centro_id)) {
                $mensaje = "Ambiente actualizado exitosamente";
                $tipoMensaje = "success";
                header("Refresh:0");
            } else {
                $mensaje = "Error al actualizar el ambiente";
                $tipoMensaje = "error";
            }
        }
    }
    
    // Eliminar ambiente
    if (isset($_GET['eliminar_ambiente'])) {
        $id = $_GET['eliminar_ambiente'];
        if ($clase->eliminarAmbiente($id)) {
            $mensaje = "Ambiente eliminado exitosamente";
            $tipoMensaje = "success";
            header("Refresh:0; url=coordinador.php");
        } else {
            $mensaje = "Error al eliminar el ambiente";
            $tipoMensaje = "error";
        }
    }
    
    // Crear ficha
    if (isset($_POST['crear_ficha'])) {
        $nombre = trim($_POST['nombre_ficha']);
        $numero = trim($_POST['numero_ficha']);
        $programa_id = $_POST['programa_id'];
        
        if (!empty($nombre) && !empty($numero) && !empty($programa_id)) {
            $stmt = $db->getConnection()->prepare("INSERT INTO grupos (nombre, numero_ficha, id_programa) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $nombre, $numero, $programa_id);
            if ($stmt->execute()) {
                $mensaje = "Ficha creada exitosamente";
                $tipoMensaje = "success";
                header("Refresh:0");
            } else {
                $mensaje = "Error al crear la ficha";
                $tipoMensaje = "error";
            }
        }
    }
    
    // Actualizar ficha
    if (isset($_POST['actualizar_ficha'])) {
        $id = $_POST['id_ficha'];
        $nombre = trim($_POST['nombre_ficha']);
        $numero = trim($_POST['numero_ficha']);
        $programa_id = $_POST['programa_id'];
        
        if (!empty($nombre) && !empty($numero) && !empty($programa_id) && !empty($id)) {
            if ($clase->actualizarFicha($id, $nombre, $numero, $programa_id)) {
                $mensaje = "Ficha actualizada exitosamente";
                $tipoMensaje = "success";
                header("Refresh:0");
            } else {
                $mensaje = "Error al actualizar la ficha";
                $tipoMensaje = "error";
            }
        }
    }
    
    // Eliminar ficha
    if (isset($_GET['eliminar_ficha'])) {
        $id = $_GET['eliminar_ficha'];
        if ($clase->eliminarFicha($id)) {
            $mensaje = "Ficha eliminada exitosamente";
            $tipoMensaje = "success";
            header("Refresh:0; url=coordinador.php");
        } else {
            $mensaje = "Error al eliminar la ficha";
            $tipoMensaje = "error";
        }
    }
    
    // Crear instructor
    if (isset($_POST['crear_instructor'])) {
        $nombre = trim($_POST['nombre_instructor']);
        $correo = trim($_POST['correo_instructor']);
        $centro_id = $_POST['centro_instructor'];
        $password = password_hash($_POST['password_instructor'], PASSWORD_DEFAULT);
        
        if (!empty($nombre) && !empty($correo) && !empty($centro_id)) {
            // Crear instructor
            $stmt = $db->getConnection()->prepare("INSERT INTO instructores (nombre, correo, id_centro, contraseña) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssis", $nombre, $correo, $centro_id, $password);
            
            if ($stmt->execute()) {
                // Crear usuario con rol de instructor (2)
                if ($clase->crearUsuario($nombre, $correo, $password, 2)) {
                    $mensaje = "Instructor creado exitosamente";
                    $tipoMensaje = "success";
                    header("Refresh:0");
                } else {
                    $mensaje = "Instructor creado pero error al crear usuario";
                    $tipoMensaje = "warning";
                }
            } else {
                $mensaje = "Error al crear el instructor";
                $tipoMensaje = "error";
            }
        }
    }
    
    // Actualizar instructor
    if (isset($_POST['actualizar_instructor'])) {
        $id = $_POST['id_instructor'];
        $nombre = trim($_POST['nombre_instructor']);
        $correo = trim($_POST['correo_instructor']);
        $centro_id = $_POST['centro_instructor'];
        
        if (!empty($nombre) && !empty($correo) && !empty($centro_id) && !empty($id)) {
            if ($clase->actualizarInstructor($id, $nombre, $correo, $centro_id)) {
                $mensaje = "Instructor actualizado exitosamente";
                $tipoMensaje = "success";
                header("Refresh:0");
            } else {
                $mensaje = "Error al actualizar el instructor";
                $tipoMensaje = "error";
            }
        }
    }
    
    // Eliminar instructor
    if (isset($_GET['eliminar_instructor'])) {
        $id = $_GET['eliminar_instructor'];
        if ($clase->eliminarInstructor($id)) {
            $mensaje = "Instructor eliminado exitosamente";
            $tipoMensaje = "success";
            header("Refresh:0; url=coordinador.php");
        } else {
            $mensaje = "Error al eliminar el instructor";
            $tipoMensaje = "error";
        }
    }
    
    // Crear aprendiz
    if (isset($_POST['crear_aprendiz'])) {
        $nombre = trim($_POST['nombre_aprendiz']);
        $correo = trim($_POST['correo_aprendiz']);
        $grupo_id = $_POST['ficha_aprendiz'];
        $password = password_hash($_POST['password_aprendiz'], PASSWORD_DEFAULT);
        
        if (!empty($nombre) && !empty($correo) && !empty($grupo_id)) {
            // Crear aprendiz
            $stmt = $db->getConnection()->prepare("INSERT INTO aprendices (nombre, correo, id_grupo, contraseña) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssis", $nombre, $correo, $grupo_id, $password);
            
            if ($stmt->execute()) {
                // Crear usuario con rol de aprendiz (3)
                if ($clase->crearUsuario($nombre, $correo, $password, 3)) {
                    $mensaje = "Aprendiz creado exitosamente";
                    $tipoMensaje = "success";
                    header("Refresh:0");
                } else {
                    $mensaje = "Aprendiz creado pero error al crear usuario";
                    $tipoMensaje = "warning";
                }
            } else {
                $mensaje = "Error al crear el aprendiz";
                $tipoMensaje = "error";
            }
        }
    }
    
    // Actualizar aprendiz
    if (isset($_POST['actualizar_aprendiz'])) {
        $id = $_POST['id_aprendiz'];
        $nombre = trim($_POST['nombre_aprendiz']);
        $correo = trim($_POST['correo_aprendiz']);
        $grupo_id = $_POST['ficha_aprendiz'];
        
        if (!empty($nombre) && !empty($correo) && !empty($grupo_id) && !empty($id)) {
            if ($clase->actualizarAprendiz($id, $nombre, $correo, $grupo_id)) {
                $mensaje = "Aprendiz actualizado exitosamente";
                $tipoMensaje = "success";
                header("Refresh:0");
            } else {
                $mensaje = "Error al actualizar el aprendiz";
                $tipoMensaje = "error";
            }
        }
    }
    
    // Eliminar aprendiz
    if (isset($_GET['eliminar_aprendiz'])) {
        $id = $_GET['eliminar_aprendiz'];
        if ($clase->eliminarAprendiz($id)) {
            $mensaje = "Aprendiz eliminado exitosamente";
            $tipoMensaje = "success";
            header("Refresh:0; url=coordinador.php");
        } else {
            $mensaje = "Error al eliminar el aprendiz";
            $tipoMensaje = "error";
        }
    }
    
    // Crear clase
    if (isset($_POST['crear_clase'])) {
        $fecha = $_POST['fecha'];
        $hora_inicio = $_POST['hora_inicio'];
        $hora_fin = $_POST['hora_fin'];
        $ambiente_id = $_POST['ambiente_id'];
        $instructor_id = $_POST['instructor_id'];
        $grupo_id = $_POST['grupo_id'];
        $dia_semana = $_POST['dia_semana'];

        if (!$clase->haySolapamiento($fecha, $hora_inicio, $hora_fin, $ambiente_id, $dia_semana)) {
            if ($clase->crear($fecha, $hora_inicio, $hora_fin, $ambiente_id, $instructor_id, $grupo_id, $dia_semana)) {
                $mensaje = "Clase creada exitosamente";
                $tipoMensaje = "success";
                header("Refresh:0");
            } else {
                $mensaje = "Error al crear la clase";
                $tipoMensaje = "error";
            }
        } else {
            $mensaje = "El ambiente ya está ocupado en ese horario";
            $tipoMensaje = "error";
        }
    }
    
    // Actualizar clase
    if (isset($_POST['actualizar_clase'])) {
        $id = $_POST['id_clase'];
        $fecha = $_POST['fecha'];
        $hora_inicio = $_POST['hora_inicio'];
        $hora_fin = $_POST['hora_fin'];
        $ambiente_id = $_POST['ambiente_id'];
        $instructor_id = $_POST['instructor_id'];
        $grupo_id = $_POST['grupo_id'];
        $dia_semana = $_POST['dia_semana'];

        // Verificar solapamiento excluyendo la clase actual
        if (!$clase->haySolapamiento($fecha, $hora_inicio, $hora_fin, $ambiente_id, $dia_semana, $id)) {
            if ($clase->actualizar($id, $fecha, $hora_inicio, $hora_fin, $ambiente_id, $instructor_id, $grupo_id, $dia_semana)) {
                $mensaje = "Clase actualizada exitosamente";
                $tipoMensaje = "success";
                header("Refresh:0");
            } else {
                $mensaje = "Error al actualizar la clase";
                $tipoMensaje = "error";
            }
        } else {
            $mensaje = "El ambiente ya está ocupado en ese horario";
            $tipoMensaje = "error";
        }
    }
    
    // Eliminar clase
    if (isset($_GET['eliminar_clase'])) {
        $id = $_GET['eliminar_clase'];
        if ($clase->eliminar($id)) {
            $mensaje = "Clase eliminada exitosamente";
            $tipoMensaje = "success";
            header("Refresh:0; url=coordinador.php");
        } else {
            $mensaje = "Error al eliminar la clase";
            $tipoMensaje = "error";
        }
    }
}

// Obtener todos los datos actualizados después de posibles inserciones
$ambientes = $clase->obtenerAmbientes();
$instructores = $clase->obtenerInstructores();
$grupos = $clase->obtenerGrupos();
$programas = $clase->obtenerProgramas();
$clases = $clase->obtenerTodas();
$aprendices = $clase->obtenerTodosAprendices();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Coordinador</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gradient-to-r from-blue-50 to-purple-50 min-h-screen">

    <!-- Barra de navegación -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold text-gray-800">Panel de Coordinador</div>
                <div class="flex space-x-4">
                    <a href="logout.php" class="text-gray-700 hover:text-blue-600 font-semibold">Cerrar Sesión</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Bienvenido, Coordinador</h1>
        
        <!-- Mostrar mensajes -->
        <?php if (isset($mensaje)): ?>
            <script>
                Swal.fire({
                    icon: '<?php echo $tipoMensaje; ?>',
                    title: '<?php echo $mensaje; ?>',
                    showConfirmButton: false,
                    timer: 2000
                });
            </script>
        <?php endif; ?>

        <!-- Tarjetas de opciones -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Tarjeta: Crear Programas -->
            <div onclick="mostrarSeccion('programas')" class="bg-white rounded-xl shadow-lg hover:shadow-2xl transform transition-transform duration-300 hover:-translate-y-2 cursor-pointer">
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <div class="bg-blue-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Crear Programas</h2>
                    </div>
                </div>
            </div>

            <!-- Tarjeta: Crear Ambientes -->
            <div onclick="mostrarSeccion('ambientes')" class="bg-white rounded-xl shadow-lg hover:shadow-2xl transform transition-transform duration-300 hover:-translate-y-2 cursor-pointer">
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Crear Ambientes</h2>
                    </div>
                </div>
            </div>

            <!-- Tarjeta: Crear Fichas -->
            <div onclick="mostrarSeccion('fichas')" class="bg-white rounded-xl shadow-lg hover:shadow-2xl transform transition-transform duration-300 hover:-translate-y-2 cursor-pointer">
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Crear Fichas</h2>
                    </div>
                </div>
            </div>

            <!-- Tarjeta: Crear Instructores -->
            <div onclick="mostrarSeccion('instructores')" class="bg-white rounded-xl shadow-lg hover:shadow-2xl transform transition-transform duration-300 hover:-translate-y-2 cursor-pointer">
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Crear Instructores</h2>
                    </div>
                </div>
            </div>

            <!-- Tarjeta: Crear Aprendices -->
            <div onclick="mostrarSeccion('aprendices')" class="bg-white rounded-xl shadow-lg hover:shadow-2xl transform transition-transform duration-300 hover:-translate-y-2 cursor-pointer">
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <div class="bg-red-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Crear Aprendices</h2>
                    </div>
                </div>
            </div>

            <!-- Tarjeta: Crear Clase -->
            <div onclick="mostrarSeccion('clases')" class="bg-white rounded-xl shadow-lg hover:shadow-2xl transform transition-transform duration-300 hover:-translate-y-2 cursor-pointer">
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <div class="bg-indigo-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Crear Clase</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de creación de programas -->
        <div id="seccion-programas" class="hidden bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Crear Nuevo Programa</h2>
            <form method="POST" id="formPrograma">
                <input type="hidden" id="id_programa" name="id_programa" value="">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="nombre_programa">
                        Nombre del Programa
                    </label>
                    <input type="text" id="nombre_programa" name="nombre_programa" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="cancelarEdicion('formPrograma')" id="btnCancelarPrograma" class="hidden bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Cancelar
                    </button>
                    <button type="submit" name="crear_programa" id="btnGuardarPrograma"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Guardar Programa
                    </button>
                    <button type="submit" name="actualizar_programa" id="btnActualizarPrograma" class="hidden bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Actualizar Programa
                    </button>
                </div>
            </form>

            <h2 class="text-2xl font-bold text-gray-800 mt-8 mb-4">Programas Existentes</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4 border-b text-left">ID</th>
                            <th class="py-2 px-4 border-b text-left">Nombre</th>
                            <th class="py-2 px-4 border-b text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($programas as $programa): ?>
                            <tr>
                                <td class="py-2 px-4 border-b"><?php echo $programa['id']; ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($programa['nombre']); ?></td>
                                <td class="py-2 px-4 border-b text-center">
                                    <button onclick="editarPrograma(<?php echo $programa['id']; ?>, '<?php echo htmlspecialchars($programa['nombre']); ?>')"
                                        class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Editar
                                    </button>
                                    <button onclick="confirmarEliminar('programa', <?php echo $programa['id']; ?>)"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sección de creación de ambientes -->
        <div id="seccion-ambientes" class="hidden bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Crear Nuevo Ambiente</h2>
            <form method="POST" id="formAmbiente">
                <input type="hidden" id="id_ambiente" name="id_ambiente" value="">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="nombre_ambiente">
                            Nombre del Ambiente
                        </label>
                        <input type="text" id="nombre_ambiente" name="nombre_ambiente" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="centro_id">
                            Centro
                        </label>
                        <select id="centro_id" name="centro_id" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">Seleccione un centro</option>
                            <?php foreach ($centros as $centro): ?>
                                <option value="<?php echo $centro['id']; ?>"><?php echo htmlspecialchars($centro['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="cancelarEdicion('formAmbiente')" id="btnCancelarAmbiente" class="hidden bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Cancelar
                    </button>
                    <button type="submit" name="crear_ambiente" id="btnGuardarAmbiente"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Guardar Ambiente
                    </button>
                    <button type="submit" name="actualizar_ambiente" id="btnActualizarAmbiente" class="hidden bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Actualizar Ambiente
                    </button>
                </div>
            </form>

            <h2 class="text-2xl font-bold text-gray-800 mt-8 mb-4">Ambientes Existentes</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4 border-b text-left">ID</th>
                            <th class="py-2 px-4 border-b text-left">Nombre</th>
                            <th class="py-2 px-4 border-b text-left">Centro</th>
                            <th class="py-2 px-4 border-b text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ambientes as $ambiente): ?>
                            <tr>
                                <td class="py-2 px-4 border-b"><?php echo $ambiente['id']; ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($ambiente['nombre']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($clase->obtenerNombreCentro($ambiente['id_centro'] ?? '')); ?></td>
                                <td class="py-2 px-4 border-b text-center">
                                    <button onclick="editarAmbiente(<?php echo $ambiente['id']; ?>, '<?php echo htmlspecialchars($ambiente['nombre']); ?>', <?php echo $ambiente['id_centro'] ?? ''; ?>)"
                                        class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Editar
                                    </button>
                                    <button onclick="confirmarEliminar('ambiente', <?php echo $ambiente['id']; ?>)"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sección de creación de fichas -->
        <div id="seccion-fichas" class="hidden bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Crear Nueva Ficha</h2>
            <form method="POST" id="formFicha">
                <input type="hidden" id="id_ficha" name="id_ficha" value="">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="nombre_ficha">
                            Nombre de la Ficha
                        </label>
                        <input type="text" id="nombre_ficha" name="nombre_ficha" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="numero_ficha">
                            Número de Ficha
                        </label>
                        <input type="text" id="numero_ficha" name="numero_ficha" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="programa_id">
                            Programa
                        </label>
                        <select id="programa_id" name="programa_id" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">Seleccione un programa</option>
                            <?php foreach ($programas as $programa): ?>
                                <option value="<?php echo $programa['id']; ?>"><?php echo htmlspecialchars($programa['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="cancelarEdicion('formFicha')" id="btnCancelarFicha" class="hidden bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Cancelar
                    </button>
                    <button type="submit" name="crear_ficha" id="btnGuardarFicha"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Guardar Ficha
                    </button>
                    <button type="submit" name="actualizar_ficha" id="btnActualizarFicha" class="hidden bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Actualizar Ficha
                    </button>
                </div>
            </form>

            <h2 class="text-2xl font-bold text-gray-800 mt-8 mb-4">Fichas Existentes</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4 border-b text-left">ID</th>
                            <th class="py-2 px-4 border-b text-left">Nombre</th>
                            <th class="py-2 px-4 border-b text-left">Número</th>
                            <th class="py-2 px-4 border-b text-left">Programa</th>
                            <th class="py-2 px-4 border-b text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($grupos as $grupo): ?>
                            <tr>
                                <td class="py-2 px-4 border-b"><?php echo $grupo['id']; ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($grupo['nombre']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($grupo['numero_ficha']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($clase->obtenerNombrePrograma($grupo['id_programa'] ?? '')); ?></td>
                                <td class="py-2 px-4 border-b text-center">
                                    <button onclick="editarFicha(<?php echo $grupo['id']; ?>, '<?php echo htmlspecialchars($grupo['nombre']); ?>', '<?php echo htmlspecialchars($grupo['numero_ficha']); ?>', <?php echo $grupo['id_programa'] ?? ''; ?>)"
                                        class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Editar
                                    </button>
                                    <button onclick="confirmarEliminar('ficha', <?php echo $grupo['id']; ?>)"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sección de creación de instructores -->
        <div id="seccion-instructores" class="hidden bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Crear Nuevo Instructor</h2>
            <form method="POST" id="formInstructor">
                <input type="hidden" id="id_instructor" name="id_instructor" value="">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="nombre_instructor">
                            Nombre del Instructor
                        </label>
                        <input type="text" id="nombre_instructor" name="nombre_instructor" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="correo_instructor">
                            Correo Electrónico
                        </label>
                        <input type="email" id="correo_instructor" name="correo_instructor" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="centro_instructor">
                            Centro
                        </label>
                        <select id="centro_instructor" name="centro_instructor" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">Seleccione un centro</option>
                            <?php foreach ($centros as $centro): ?>
                                <option value="<?php echo $centro['id']; ?>"><?php echo htmlspecialchars($centro['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="password_instructor">
                            Contraseña
                        </label>
                        <input type="password" id="password_instructor" name="password_instructor" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="cancelarEdicion('formInstructor')" id="btnCancelarInstructor" class="hidden bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Cancelar
                    </button>
                    <button type="submit" name="crear_instructor" id="btnGuardarInstructor"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Guardar Instructor
                    </button>
                    <button type="submit" name="actualizar_instructor" id="btnActualizarInstructor" class="hidden bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Actualizar Instructor
                    </button>
                </div>
            </form>

            <h2 class="text-2xl font-bold text-gray-800 mt-8 mb-4">Instructores Existentes</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4 border-b text-left">ID</th>
                            <th class="py-2 px-4 border-b text-left">Nombre</th>
                            <th class="py-2 px-4 border-b text-left">Correo</th>
                            <th class="py-2 px-4 border-b text-left">Centro</th>
                            <th class="py-2 px-4 border-b text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($instructores as $instructor): ?>
                            <tr>
                                <td class="py-2 px-4 border-b"><?php echo $instructor['id']; ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($instructor['nombre']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($instructor['correo']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($clase->obtenerNombreCentro($instructor['id_centro'] ?? '')); ?></td>
                                <td class="py-2 px-4 border-b text-center">
                                    <button onclick="editarInstructor(<?php echo $instructor['id']; ?>, '<?php echo htmlspecialchars($instructor['nombre']); ?>', '<?php echo htmlspecialchars($instructor['correo']); ?>', <?php echo $instructor['id_centro'] ?? ''; ?>)"
                                        class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Editar
                                    </button>
                                    <button onclick="confirmarEliminar('instructor', <?php echo $instructor['id']; ?>)"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sección de creación de aprendices -->
        <div id="seccion-aprendices" class="hidden bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Crear Nuevo Aprendiz</h2>
            <form method="POST" id="formAprendiz">
                <input type="hidden" id="id_aprendiz" name="id_aprendiz" value="">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="nombre_aprendiz">
                            Nombre del Aprendiz
                        </label>
                        <input type="text" id="nombre_aprendiz" name="nombre_aprendiz" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="correo_aprendiz">
                            Correo Electrónico
                        </label>
                        <input type="email" id="correo_aprendiz" name="correo_aprendiz" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="ficha_aprendiz">
                            Ficha
                        </label>
                        <select id="ficha_aprendiz" name="ficha_aprendiz" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">Seleccione una ficha</option>
                            <?php foreach ($grupos as $grupo): ?>
                                <option value="<?php echo $grupo['id']; ?>"><?php echo htmlspecialchars($grupo['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="password_aprendiz">
                            Contraseña
                        </label>
                        <input type="password" id="password_aprendiz" name="password_aprendiz" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="cancelarEdicion('formAprendiz')" id="btnCancelarAprendiz" class="hidden bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Cancelar
                    </button>
                    <button type="submit" name="crear_aprendiz" id="btnGuardarAprendiz"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Guardar Aprendiz
                    </button>
                    <button type="submit" name="actualizar_aprendiz" id="btnActualizarAprendiz" class="hidden bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Actualizar Aprendiz
                    </button>
                </div>
            </form>

            <h2 class="text-2xl font-bold text-gray-800 mt-8 mb-4">Aprendices Existentes</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4 border-b text-left">ID</th>
                            <th class="py-2 px-4 border-b text-left">Nombre</th>
                            <th class="py-2 px-4 border-b text-left">Correo</th>
                            <th class="py-2 px-4 border-b text-left">Ficha</th>
                            <th class="py-2 px-4 border-b text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aprendices as $aprendiz): ?>
                            <tr>
                                <td class="py-2 px-4 border-b"><?php echo $aprendiz['id']; ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($aprendiz['nombre']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($aprendiz['correo']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($clase->obtenerGrupoNombre($aprendiz['id_grupo'] ?? '')); ?></td>
                                <td class="py-2 px-4 border-b text-center">
                                    <button onclick="editarAprendiz(<?php echo $aprendiz['id']; ?>, '<?php echo htmlspecialchars($aprendiz['nombre']); ?>', '<?php echo htmlspecialchars($aprendiz['correo']); ?>', <?php echo $aprendiz['id_grupo'] ?? ''; ?>)"
                                        class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Editar
                                    </button>
                                    <button onclick="confirmarEliminar('aprendiz', <?php echo $aprendiz['id']; ?>)"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sección de creación de clases (visible por defecto) -->
        <div id="seccion-clases" class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Crear Nueva Clase</h2>
            <form method="POST" id="formClase">
                <input type="hidden" id="id_clase" name="id_clase" value="">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="fecha">
                            Fecha
                        </label>
                        <input type="date" id="fecha" name="fecha" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="dia_semana">
                            Día de la Semana
                        </label>
                        <select id="dia_semana" name="dia_semana" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">Seleccione un día</option>
                            <option value="Lunes">Lunes</option>
                            <option value="Martes">Martes</option>
                            <option value="Miércoles">Miércoles</option>
                            <option value="Jueves">Jueves</option>
                            <option value="Viernes">Viernes</option>
                            <option value="Sábado">Sábado</option>
                            <option value="Domingo">Domingo</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="hora_inicio">
                            Hora de Inicio
                        </label>
                        <input type="time" id="hora_inicio" name="hora_inicio" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="hora_fin">
                            Hora de Fin
                        </label>
                        <input type="time" id="hora_fin" name="hora_fin" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="ambiente_id">
                            Ambiente
                        </label>
                        <select id="ambiente_id" name="ambiente_id" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">Seleccione un ambiente</option>
                            <?php foreach ($ambientes as $ambiente): ?>
                                <option value="<?php echo $ambiente['id']; ?>"><?php echo htmlspecialchars($ambiente['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="instructor_id">
                            Instructor
                        </label>
                        <select id="instructor_id" name="instructor_id" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">Seleccione un instructor</option>
                            <?php foreach ($instructores as $instructor): ?>
                                <option value="<?php echo $instructor['id']; ?>"><?php echo htmlspecialchars($instructor['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="grupo_id">
                            Grupo/Ficha
                        </label>
                        <select id="grupo_id" name="grupo_id" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">Seleccione un grupo</option>
                            <?php foreach ($grupos as $grupo): ?>
                                <option value="<?php echo $grupo['id']; ?>"><?php echo htmlspecialchars($grupo['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="cancelarEdicion('formClase')" id="btnCancelarClase" class="hidden bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Cancelar
                    </button>
                    <button type="submit" name="crear_clase" id="btnGuardarClase"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Crear Clase
                    </button>
                    <button type="submit" name="actualizar_clase" id="btnActualizarClase" class="hidden bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Actualizar Clase
                    </button>
                </div>
            </form>

            <h2 class="text-2xl font-bold text-gray-800 mt-8 mb-4">Clases Programadas</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4 border-b text-left">ID</th>
                            <th class="py-2 px-4 border-b text-left">Fecha</th>
                            <th class="py-2 px-4 border-b text-left">Día</th>
                            <th class="py-2 px-4 border-b text-left">Horario</th>
                            <th class="py-2 px-4 border-b text-left">Ambiente</th>
                            <th class="py-2 px-4 border-b text-left">Instructor</th>
                            <th class="py-2 px-4 border-b text-left">Grupo</th>
                            <th class="py-2 px-4 border-b text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clases as $claseItem): ?>
                            <tr>
                                <td class="py-2 px-4 border-b"><?php echo $claseItem['id']; ?></td>
                                <td class="py-2 px-4 border-b"><?php echo date('d/m/Y', strtotime($claseItem['fecha'])); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($claseItem['dia_semana']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo date('H:i', strtotime($claseItem['hora_inicio'])) . ' - ' . date('H:i', strtotime($claseItem['hora_fin'])); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($claseItem['ambiente_nombre']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($claseItem['instructor_nombre']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($claseItem['grupo_nombre']); ?></td>
                                <td class="py-2 px-4 border-b text-center">
                                    <button onclick="editarClase(<?php echo $claseItem['id']; ?>)"
                                        class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Editar
                                    </button>
                                    <button onclick="confirmarEliminar('clase', <?php echo $claseItem['id']; ?>)"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                        Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Función para mostrar/ocultar secciones
        function mostrarSeccion(seccion) {
            // Ocultar todas las secciones
            document.getElementById('seccion-programas').classList.add('hidden');
            document.getElementById('seccion-ambientes').classList.add('hidden');
            document.getElementById('seccion-fichas').classList.add('hidden');
            document.getElementById('seccion-instructores').classList.add('hidden');
            document.getElementById('seccion-aprendices').classList.add('hidden');
            document.getElementById('seccion-clases').classList.add('hidden');
            
            // Mostrar la sección seleccionada
            document.getElementById('seccion-' + seccion).classList.remove('hidden');
        }

        // Mostrar la sección de clases por defecto
        document.addEventListener('DOMContentLoaded', function() {
            mostrarSeccion('clases');
        });

        // Función para confirmar eliminación
        function confirmarEliminar(tipo, id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `?eliminar_${tipo}=${id}`;
                }
            });
        }

        // Función para cancelar edición
        function cancelarEdicion(formId) {
            const form = document.getElementById(formId);
            form.reset();
            document.getElementById(`${formId.replace('form', 'id_')}`).value = '';
            
            // Mostrar botón de guardar y ocultar actualizar/cancelar
            document.getElementById(`btnGuardar${formId.replace('form', '')}`).classList.remove('hidden');
            document.getElementById(`btnActualizar${formId.replace('form', '')}`).classList.add('hidden');
            document.getElementById(`btnCancelar${formId.replace('form', '')}`).classList.add('hidden');
        }

        // Funciones para editar
        function editarPrograma(id, nombre) {
            document.getElementById('id_programa').value = id;
            document.getElementById('nombre_programa').value = nombre;
            
            // Mostrar botón de actualizar y ocultar guardar
            document.getElementById('btnGuardarPrograma').classList.add('hidden');
            document.getElementById('btnActualizarPrograma').classList.remove('hidden');
            document.getElementById('btnCancelarPrograma').classList.remove('hidden');
            
            // Mostrar sección de programas
            mostrarSeccion('programas');
        }

        function editarAmbiente(id, nombre, centro_id) {
            document.getElementById('id_ambiente').value = id;
            document.getElementById('nombre_ambiente').value = nombre;
            document.getElementById('centro_id').value = centro_id;
            
            // Mostrar botón de actualizar y ocultar guardar
            document.getElementById('btnGuardarAmbiente').classList.add('hidden');
            document.getElementById('btnActualizarAmbiente').classList.remove('hidden');
            document.getElementById('btnCancelarAmbiente').classList.remove('hidden');
            
            // Mostrar sección de ambientes
            mostrarSeccion('ambientes');
        }

        function editarFicha(id, nombre, numero_ficha, programa_id) {
            document.getElementById('id_ficha').value = id;
            document.getElementById('nombre_ficha').value = nombre;
            document.getElementById('numero_ficha').value = numero_ficha;
            document.getElementById('programa_id').value = programa_id;
            
            // Mostrar botón de actualizar y ocultar guardar
            document.getElementById('btnGuardarFicha').classList.add('hidden');
            document.getElementById('btnActualizarFicha').classList.remove('hidden');
            document.getElementById('btnCancelarFicha').classList.remove('hidden');
            
            // Mostrar sección de fichas
            mostrarSeccion('fichas');
        }

        function editarInstructor(id, nombre, correo, centro_id) {
            document.getElementById('id_instructor').value = id;
            document.getElementById('nombre_instructor').value = nombre;
            document.getElementById('correo_instructor').value = correo;
            document.getElementById('centro_instructor').value = centro_id;
            
            // Mostrar botón de actualizar y ocultar guardar
            document.getElementById('btnGuardarInstructor').classList.add('hidden');
            document.getElementById('btnActualizarInstructor').classList.remove('hidden');
            document.getElementById('btnCancelarInstructor').classList.remove('hidden');
            
            // Mostrar sección de instructores
            mostrarSeccion('instructores');
        }

        function editarAprendiz(id, nombre, correo, grupo_id) {
            document.getElementById('id_aprendiz').value = id;
            document.getElementById('nombre_aprendiz').value = nombre;
            document.getElementById('correo_aprendiz').value = correo;
            document.getElementById('ficha_aprendiz').value = grupo_id;
            
            // Mostrar botón de actualizar y ocultar guardar
            document.getElementById('btnGuardarAprendiz').classList.add('hidden');
            document.getElementById('btnActualizarAprendiz').classList.remove('hidden');
            document.getElementById('btnCancelarAprendiz').classList.remove('hidden');
            
            // Mostrar sección de aprendices
            mostrarSeccion('aprendices');
        }

        function editarClase(id) {
            // Obtener los datos de la clase mediante AJAX
            fetch(`obtener_clase.php?id=${id}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error al cargar los datos de la clase');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.error) {
                        throw new Error(data.error);
                    }
                    
                    // Formatear la fecha para el input type="date"
                    const fecha = new Date(data.fecha);
                    const fechaFormateada = fecha.toISOString().split('T')[0];
                    
                    document.getElementById('id_clase').value = data.id;
                    document.getElementById('fecha').value = fechaFormateada;
                    document.getElementById('dia_semana').value = data.dia_semana;
                    document.getElementById('hora_inicio').value = data.hora_inicio;
                    document.getElementById('hora_fin').value = data.hora_fin;
                    document.getElementById('ambiente_id').value = data.id_ambiente;
                    document.getElementById('instructor_id').value = data.id_instructor;
                    document.getElementById('grupo_id').value = data.id_grupo;
                    
                    // Mostrar botón de actualizar y ocultar guardar
                    document.getElementById('btnGuardarClase').classList.add('hidden');
                    document.getElementById('btnActualizarClase').classList.remove('hidden');
                    document.getElementById('btnCancelarClase').classList.remove('hidden');
                    
                    // Mostrar sección de clases
                    mostrarSeccion('clases');
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error', error.message || 'No se pudo cargar la información de la clase', 'error');
                });
        }
    </script>
</body>
</html>