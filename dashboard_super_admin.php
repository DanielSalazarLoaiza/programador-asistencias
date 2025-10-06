<?php
session_start();
require_once 'Database.php';

// Initialize database connection
$db = Database::getInstance();
$conn = $db->getConnection();

// Handle regional operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new coordinator
    if (isset($_POST['add_coordinator'])) {
        $nombre = trim($_POST['coordinator_nombre']);
        $correo = trim($_POST['coordinator_correo']);
        $password = password_hash($_POST['coordinator_password'], PASSWORD_DEFAULT);
        $id_centro = $_POST['id_centro'];

        if (!empty($nombre) && !empty($correo) && !empty($id_centro)) {
            // Insert into usuarios table with coordinador role
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, contraseña, id_rol) VALUES (?, ?, ?, 4)");
            $stmt->bind_param("sss", $nombre, $correo, $password);
            $stmt->execute();
            
            // Insert into instructores table
            $stmt = $conn->prepare("INSERT INTO instructores (nombre, correo, id_centro, contraseña) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssis", $nombre, $correo, $id_centro, $password);
            $stmt->execute();
            
            header("Location: dashboard_super_admin.php?success=coordinator_added");
            exit();
        }
    }

    // Add new regional
    if (isset($_POST['add_regional'])) {
        $name = trim($_POST['regional_name']);
        if (!empty($name)) {
            $stmt = $conn->prepare("INSERT INTO regionales (nombre) VALUES (?)");
            $stmt->bind_param("s", $name);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=regional_added");
            exit();
        }
    }

    // Update regional
    if (isset($_POST['update_regional'])) {
        $id = $_POST['regional_id'];
        $name = trim($_POST['regional_name']);
        if (!empty($name)) {
            $stmt = $conn->prepare("UPDATE regionales SET nombre = ? WHERE id = ?");
            $stmt->bind_param("si", $name, $id);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=regional_updated");
            exit();
        }
    }

    // Delete regional
    if (isset($_POST['delete_regional'])) {
        $id = $_POST['regional_id'];
        // Check if regional has centers
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM centros WHERE id_regional = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row['count'] > 0) {
            header("Location: dashboard_super_admin.php?error=regional_has_centers");
            exit();
        } else {
            $stmt = $conn->prepare("DELETE FROM regionales WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=regional_deleted");
            exit();
        }
    }

    // Add new centro
    if (isset($_POST['add_centro'])) {
        $nombre = trim($_POST['centro_nombre']);
        $id_regional = $_POST['id_regional'];

        if (!empty($nombre) && !empty($id_regional)) {
            $stmt = $conn->prepare("INSERT INTO centros (nombre, id_regional) VALUES (?, ?)");
            $stmt->bind_param("si", $nombre, $id_regional);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=centro_added");
            exit();
        }
    }

    // Update centro
    if (isset($_POST['update_centro'])) {
        $id = $_POST['centro_id'];
        $nombre = trim($_POST['centro_nombre']);
        $id_regional = $_POST['id_regional'];

        if (!empty($nombre) && !empty($id_regional)) {
            $stmt = $conn->prepare("UPDATE centros SET nombre = ?, id_regional = ? WHERE id = ?");
            $stmt->bind_param("sii", $nombre, $id_regional, $id);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=centro_updated");
            exit();
        }
    }

    // Delete centro
    if (isset($_POST['delete_centro'])) {
        $id = $_POST['centro_id'];
        // Check if centro has instructores or ambientes
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM instructores WHERE id_centro = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row['count'] > 0) {
            header("Location: dashboard_super_admin.php?error=centro_has_instructores");
            exit();
        } else {
            $stmt = $conn->prepare("DELETE FROM centros WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=centro_deleted");
            exit();
        }
    }

    // Add new programa
    if (isset($_POST['add_programa'])) {
        $nombre = trim($_POST['programa_nombre']);

        if (!empty($nombre)) {
            $stmt = $conn->prepare("INSERT INTO programas (nombre) VALUES (?)");
            $stmt->bind_param("s", $nombre);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=programa_added");
            exit();
        }
    }

    // Update programa
    if (isset($_POST['update_programa'])) {
        $id = $_POST['programa_id'];
        $nombre = trim($_POST['programa_nombre']);

        if (!empty($nombre)) {
            $stmt = $conn->prepare("UPDATE programas SET nombre = ? WHERE id = ?");
            $stmt->bind_param("si", $nombre, $id);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=programa_updated");
            exit();
        }
    }

    // Delete programa
    if (isset($_POST['delete_programa'])) {
        $id = $_POST['programa_id'];
        // Check if programa has grupos
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM grupos WHERE id_programa = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row['count'] > 0) {
            header("Location: dashboard_super_admin.php?error=programa_has_grupos");
            exit();
        } else {
            $stmt = $conn->prepare("DELETE FROM programas WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=programa_deleted");
            exit();
        }
    }

    // Add new instructor
    if (isset($_POST['add_instructor'])) {
        $nombre = trim($_POST['instructor_nombre']);
        $correo = trim($_POST['instructor_correo']);
        $id_centro = $_POST['id_centro'];

        if (!empty($nombre) && !empty($correo) && !empty($id_centro)) {
            $stmt = $conn->prepare("INSERT INTO instructores (nombre, correo, id_centro) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $nombre, $correo, $id_centro);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=instructor_added");
            exit();
        }
    }

    // Update instructor
    if (isset($_POST['update_instructor'])) {
        $id = $_POST['instructor_id'];
        $nombre = trim($_POST['instructor_nombre']);
        $correo = trim($_POST['instructor_correo']);
        $id_centro = $_POST['id_centro'];

        if (!empty($nombre) && !empty($correo) && !empty($id_centro)) {
            $stmt = $conn->prepare("UPDATE instructores SET nombre = ?, correo = ?, id_centro = ? WHERE id = ?");
            $stmt->bind_param("ssii", $nombre, $correo, $id_centro, $id);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=instructor_updated");
            exit();
        }
    }

    // Delete instructor
    if (isset($_POST['delete_instructor'])) {
        $id = $_POST['instructor_id'];
        // Check if instructor has clases
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM clases WHERE id_instructor = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row['count'] > 0) {
            header("Location: dashboard_super_admin.php?error=instructor_has_clases");
            exit();
        } else {
            $stmt = $conn->prepare("DELETE FROM instructores WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            header("Location: dashboard_super_admin.php?success=instructor_deleted");
            exit();
        }
    }
}

// Get all coordinators
$coordinators = [];
$result = $conn->query("SELECT u.*, c.nombre as centro_nombre 
                        FROM usuarios u 
                        LEFT JOIN instructores i ON u.correo = i.correo 
                        LEFT JOIN centros c ON i.id_centro = c.id 
                        WHERE u.id_rol = 4");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $coordinators[] = $row;
    }
}

// Get all regionals
$regionals = [];
$result = $conn->query("SELECT * FROM regionales ORDER BY nombre");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $regionals[] = $row;
    }
}

// Get all centros with regional names
$centros = [];
$result = $conn->query("SELECT c.*, r.nombre as regional_nombre FROM centros c 
                        LEFT JOIN regionales r ON c.id_regional = r.id 
                        ORDER BY c.nombre");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $centros[] = $row;
    }
}

// Get all programas
$programas = [];
$result = $conn->query("SELECT * FROM programas ORDER BY nombre");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $programas[] = $row;
    }
}

// Get all instructores with centro names
$instructores = [];
$result = $conn->query("SELECT i.*, c.nombre as centro_nombre FROM instructores i 
                        LEFT JOIN centros c ON i.id_centro = c.id 
                        ORDER BY i.nombre");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $instructores[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-to-r from-blue-50 to-purple-50 min-h-screen">

    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold text-gray-800">Panel de Super Admin</div>
                <div class="flex space-x-4">
                <a href="admin.php" class="text-gray-700 hover:text-blue-600 font-semibold flex items-center gap-2">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                        Volver al Programador
                    </a>
                    <a href="usuarios.php" class="text-gray-700 hover:text-blue-600 font-semibold flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <line x1="19" y1="8" x2="19" y2="14"></line>
                            <line x1="22" y1="11" x2="16" y2="11"></line>
                        </svg>
                        Gestionar Usuarios
                    </a>

                    <a href="logout.php" class="text-gray-700 hover:text-blue-600 font-semibold">Cerrar Sesión</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Bienvenido, Super Admin</h1>

        <!-- Mensajes de alerta -->
        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                <?php
                $message = '';
                switch ($_GET['success']) {
                    case 'regional_added':
                        $message = 'Regional agregada correctamente.';
                        break;
                    case 'regional_updated':
                        $message = 'Regional actualizada correctamente.';
                        break;
                    case 'regional_deleted':
                        $message = 'Regional eliminada correctamente.';
                        break;
                    case 'centro_added':
                        $message = 'Centro agregado correctamente.';
                        break;
                    case 'centro_updated':
                        $message = 'Centro actualizado correctamente.';
                        break;
                    case 'centro_deleted':
                        $message = 'Centro eliminado correctamente.';
                        break;
                    // case 'programa_added':
                    //     $message = 'Programa agregado correctamente.';
                    //     break;
                    // case 'programa_updated':
                    //     $message = 'Programa actualizado correctamente.';
                    //     break;
                    // case 'programa_deleted':
                    //     $message = 'Programa eliminado correctamente.';
                    //     break;
                    // case 'instructor_added':
                    //     $message = 'Instructor agregado correctamente.';
                    //     break;
                    // case 'instructor_updated':
                    //     $message = 'Instructor actualizado correctamente.';
                    //     break;
                    // case 'instructor_deleted':
                    //     $message = 'Instructor eliminado correctamente.';
                    //     break;
                    case 'coordinator_added':
                        $message = 'Coordinador agregado correctamente.';
                        break;
                }
                echo $message;
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <?php
                $message = '';
                switch ($_GET['error']) {
                    case 'regional_has_centers':
                        $message = 'No se puede eliminar la regional porque tiene centros asociados.';
                        break;
                    case 'centro_has_instructores':
                        $message = 'No se puede eliminar el centro porque tiene instructores asociados.';
                        break;
                    case 'programa_has_grupos':
                        $message = 'No se puede eliminar el programa porque tiene grupos asociados.';
                        break;
                    case 'instructor_has_clases':
                        $message = 'No se puede eliminar el instructor porque tiene clases asociadas.';
                        break;
                }
                echo $message;
                ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Panel izquierdo: Menú de opciones -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Opciones</h2>
                <ul class="space-y-2">
                    <li>
                        <a href="#regionales" class="text-blue-600 hover:text-blue-800 font-medium">
                            Gestionar Regionales
                        </a>
                    </li>
                    <li>
                        <a href="#centros" class="text-blue-600 hover:text-blue-800 font-medium">
                            Gestionar Centros
                        </a>
                    </li>
                    <!-- <li>
                        <a href="#programas" class="text-blue-600 hover:text-blue-800 font-medium">
                            Gestionar Programas
                        </a>
                    </li> -->
                    <!-- <li>
                        <a href="#instructores" class="text-blue-600 hover:text-blue-800 font-medium">
                            Gestionar Instructores
                        </a>
                    </li> -->
                    <li>
                        <a href="#coordinadores" class="text-blue-600 hover:text-blue-800 font-medium">
                            Gestionar Coordinadores
                        </a>
                    </li>
                    <li>
                        <a href="usuarios.php" class="text-blue-600 hover:text-blue-800 font-medium">
                            Gestionar Usuarios
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Panel central y derecho: Contenido principal -->
            <div class="md:col-span-2">
                <!-- Gestión de Coordinadores -->
                <div id="coordinadores" class="bg-white rounded-xl shadow-lg p-6 mb-6" >
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Gestión de Coordinadores</h2>

                    <!-- Formulario para agregar coordinador -->
                    <form method="POST" class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <input type="text" name="coordinator_nombre" placeholder="Nombre del coordinador" required
                                    class="w-full shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                            <div>
                                <input type="email" name="coordinator_correo" placeholder="Correo electrónico" required
                                    class="w-full shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                            <div>
                                <input type="password" name="coordinator_password" placeholder="Contraseña" required
                                    class="w-full shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                            <div class="md:col-span-3">
                                <select name="id_centro" required
                                    class="w-full shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                    <option value="">Seleccione un centro</option>
                                    <?php foreach ($centros as $centro): ?>
                                        <option value="<?php echo $centro['id']; ?>"><?php echo htmlspecialchars($centro['nombre']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" name="add_coordinator"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Agregar Coordinador
                            </button>
                        </div>
                    </form>

                    <!-- Tabla de coordinadores -->
                    <div class="overflow-x-auto" >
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
                                <?php foreach ($coordinators as $coordinator): ?>
                                    <tr>
                                        <td class="py-2 px-4 border-b"><?php echo $coordinator['id']; ?></td>
                                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($coordinator['nombre']); ?></td>
                                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($coordinator['correo']); ?></td>
                                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($coordinator['centro_nombre'] ?? 'No asignado'); ?></td>
                                        <td class="py-2 px-4 border-b text-center">
                                            <button onclick="deleteCoordinator(<?php echo $coordinator['id']; ?>, '<?php echo htmlspecialchars($coordinator['nombre']); ?>')"
                                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                                Eliminar
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($coordinators)): ?>
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-gray-500">No hay coordinadores registrados</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Gestión de Regionales -->
                <div id="regionales" class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Gestión de Regionales</h2>

                    <!-- Formulario para agregar regional -->
                    <form method="POST" class="mb-6">
                        <div class="flex items-center space-x-2">
                            <input type="text" name="regional_name" placeholder="Nombre de la regional" required
                                class="flex-1 shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <button type="submit" name="add_regional"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Agregar
                            </button>
                        </div>
                    </form>

                    <!-- Tabla de regionales -->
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
                                <?php foreach ($regionals as $regional): ?>
                                    <tr>
                                        <td class="py-2 px-4 border-b"><?php echo $regional['id']; ?></td>
                                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($regional['nombre']); ?></td>
                                        <td class="py-2 px-4 border-b text-center">
                                            <button onclick="editRegional(<?php echo $regional['id']; ?>, '<?php echo htmlspecialchars($regional['nombre']); ?>')"
                                                class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded text-xs">
                                                Editar
                                            </button>
                                            <button onclick="deleteRegional(<?php echo $regional['id']; ?>, '<?php echo htmlspecialchars($regional['nombre']); ?>')"
                                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                                Eliminar
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($regionals)): ?>
                                    <tr>
                                        <td colspan="3" class="py-4 text-center text-gray-500">No hay regionales registradas</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Gestión de Centros -->
                <div id="centros" class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Gestión de Centros</h2>

                    <!-- Formulario para agregar centro -->
                    <form method="POST" class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <input type="text" name="centro_nombre" placeholder="Nombre del centro" required
                                    class="w-full shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                            <div>
                                <select name="id_regional" required
                                    class="w-full shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                    <option value="">Seleccione una regional</option>
                                    <?php foreach ($regionals as $regional): ?>
                                        <option value="<?php echo $regional['id']; ?>"><?php echo htmlspecialchars($regional['nombre']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" name="add_centro"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Agregar Centro
                            </button>
                        </div>
                    </form>

                    <!-- Tabla de centros -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="py-2 px-4 border-b text-left">ID</th>
                                    <th class="py-2 px-4 border-b text-left">Nombre</th>
                                    <th class="py-2 px-4 border-b text-left">Regional</th>
                                    <th class="py-2 px-4 border-b text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($centros as $centro): ?>
                                    <tr>
                                        <td class="py-2 px-4 border-b"><?php echo $centro['id']; ?></td>
                                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($centro['nombre']); ?></td>
                                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($centro['regional_nombre']); ?></td>
                                        <td class="py-2 px-4 border-b text-center">
                                            <button onclick="editCentro(<?php echo $centro['id']; ?>, '<?php echo htmlspecialchars($centro['nombre']); ?>', <?php echo $centro['id_regional']; ?>)"
                                                class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded text-xs">
                                                Editar
                                            </button>
                                            <button onclick="deleteCentro(<?php echo $centro['id']; ?>, '<?php echo htmlspecialchars($centro['nombre']); ?>')"
                                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                                Eliminar
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($centros)): ?>
                                    <tr>
                                        <td colspan="4" class="py-4 text-center text-gray-500">No hay centros registrados</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Gestión de Programas
                <div id="programas" class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Gestión de Programas</h2>

                    
                    <form method="POST" class="mb-6">
                        <div class="flex items-center space-x-2">
                            <input type="text" name="programa_nombre" placeholder="Nombre del programa" required
                                class="flex-1 shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <button type="submit" name="add_programa"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Agregar
                            </button>
                        </div>
                    </form>

                    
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
                                            <button onclick="editPrograma(<?php echo $programa['id']; ?>, '<?php echo htmlspecialchars($programa['nombre']); ?>')"
                                                class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded text-xs">
                                                Editar
                                            </button>
                                            <button onclick="deletePrograma(<?php echo $programa['id']; ?>, '<?php echo htmlspecialchars($programa['nombre']); ?>')"
                                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                                Eliminar
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($programas)): ?>
                                    <tr>
                                        <td colspan="3" class="py-4 text-center text-gray-500">No hay programas registrados</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div> -->

                <!-- Gestión de Instructores
                <div id="instructores" class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Gestión de Instructores</h2>

                   
                    <form method="POST" class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <input type="text" name="instructor_nombre" placeholder="Nombre del instructor" required
                                    class="w-full shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                            <div>
                                <input type="email" name="instructor_correo" placeholder="Correo electrónico" required
                                    class="w-full shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                            <div>
                                <select name="id_centro" required
                                    class="w-full shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                    <option value="">Seleccione un centro</option>
                                    <?php foreach ($centros as $centro): ?>
                                        <option value="<?php echo $centro['id']; ?>"><?php echo htmlspecialchars($centro['nombre']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" name="add_instructor"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Agregar Instructor
                            </button>
                        </div>
                    </form>

                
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
                                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($instructor['centro_nombre']); ?></td>
                                        <td class="py-2 px-4 border-b text-center">
                                            <button onclick="editInstructor(<?php echo $instructor['id']; ?>, '<?php echo htmlspecialchars($instructor['nombre']); ?>', '<?php echo htmlspecialchars($instructor['correo']); ?>', <?php echo $instructor['id_centro']; ?>)"
                                                class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded text-xs">
                                                Editar
                                            </button>
                                            <button onclick="deleteInstructor(<?php echo $instructor['id']; ?>, '<?php echo htmlspecialchars($instructor['nombre']); ?>')"
                                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">
                                                Eliminar
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($instructores)): ?>
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-gray-500">No hay instructores registrados</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div> -->
            </div>
        </div>
    </div>

    <!-- Modal de confirmación de eliminación de coordinador -->
    <div id="deleteCoordinatorModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-2">Confirmar Eliminación</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-gray-700 mb-4">¿Está seguro que desea eliminar al coordinador <span id="delete_coordinator_name" class="font-bold"></span>?</p>
                    <form id="deleteCoordinatorForm" method="POST">
                        <input type="hidden" name="coordinator_id" id="delete_coordinator_id">
                        <input type="hidden" name="delete_coordinator" value="1">
                        <div class="flex justify-center gap-2">
                            <button type="button" onclick="closeDeleteCoordinatorModal()"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Cancelar
                            </button>
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Eliminar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de edición de regional -->
    <div id="editRegionalModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Editar Regional</h3>
                <form id="editRegionalForm" method="POST">
                    <input type="hidden" name="regional_id" id="edit_regional_id">
                    <input type="hidden" name="update_regional" value="1">

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="regional_name">
                            Nombre
                        </label>
                        <input type="text" name="regional_name" id="edit_regional_name" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeEditRegionalModal()"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmación de eliminación de regional -->
    <div id="deleteRegionalModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-2">Confirmar Eliminación</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-gray-700 mb-4">¿Está seguro que desea eliminar la regional <span id="delete_regional_name" class="font-bold"></span>?</p>
                    <form id="deleteRegionalForm" method="POST">
                        <input type="hidden" name="regional_id" id="delete_regional_id">
                        <input type="hidden" name="delete_regional" value="1">
                        <div class="flex justify-center gap-2">
                            <button type="button" onclick="closeDeleteRegionalModal()"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Cancelar
                            </button>
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Eliminar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de edición de centro -->
    <div id="editCentroModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Editar Centro</h3>
                <form id="editCentroForm" method="POST">
                    <input type="hidden" name="centro_id" id="edit_centro_id">
                    <input type="hidden" name="update_centro" value="1">

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="centro_nombre">
                            Nombre
                        </label>
                        <input type="text" name="centro_nombre" id="edit_centro_nombre" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="id_regional">
                            Regional
                        </label>
                        <select name="id_regional" id="edit_id_regional" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <?php foreach ($regionals as $regional): ?>
                                <option value="<?php echo $regional['id']; ?>"><?php echo htmlspecialchars($regional['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeEditCentroModal()"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmación de eliminación de centro -->
    <div id="deleteCentroModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-2">Confirmar Eliminación</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-gray-700 mb-4">¿Está seguro que desea eliminar el centro <span id="delete_centro_name" class="font-bold"></span>?</p>
                    <form id="deleteCentroForm" method="POST">
                        <input type="hidden" name="centro_id" id="delete_centro_id">
                        <input type="hidden" name="delete_centro" value="1">
                        <div class="flex justify-center gap-2">
                            <button type="button" onclick="closeDeleteCentroModal()"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Cancelar
                            </button>
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Eliminar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<!-- 
    <div id="editProgramaModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Editar Programa</h3>
                <form id="editProgramaForm" method="POST">
                    <input type="hidden" name="programa_id" id="edit_programa_id">
                    <input type="hidden" name="update_programa" value="1">

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="programa_nombre">
                            Nombre
                        </label>
                        <input type="text" name="programa_nombre" id="edit_programa_nombre" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeEditProgramaModal()"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div id="deleteProgramaModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-2">Confirmar Eliminación</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-gray-700 mb-4">¿Está seguro que desea eliminar el programa <span id="delete_programa_name" class="font-bold"></span>?</p>
                    <form id="deleteProgramaForm" method="POST">
                        <input type="hidden" name="programa_id" id="delete_programa_id">
                        <input type="hidden" name="delete_programa" value="1">
                        <div class="flex justify-center gap-2">
                            <button type="button" onclick="closeDeleteProgramaModal()"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Cancelar
                            </button>
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Eliminar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div id="editInstructorModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Editar Instructor</h3>
                <form id="editInstructorForm" method="POST">
                    <input type="hidden" name="instructor_id" id="edit_instructor_id">
                    <input type="hidden" name="update_instructor" value="1">

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="instructor_nombre">
                            Nombre
                        </label>
                        <input type="text" name="instructor_nombre" id="edit_instructor_nombre" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="instructor_correo">
                            Correo
                        </label>
                        <input type="email" name="instructor_correo" id="edit_instructor_correo" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="id_centro">
                            Centro
                        </label>
                        <select name="id_centro" id="edit_instructor_centro" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <?php foreach ($centros as $centro): ?>
                                <option value="<?php echo $centro['id']; ?>"><?php echo htmlspecialchars($centro['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeEditInstructorModal()"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

   
    <div id="deleteInstructorModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-2">Confirmar Eliminación</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-gray-700 mb-4">¿Está seguro que desea eliminar al instructor <span id="delete_instructor_name" class="font-bold"></span>?</p>
                    <form id="deleteInstructorForm" method="POST">
                        <input type="hidden" name="instructor_id" id="delete_instructor_id">
                        <input type="hidden" name="delete_instructor" value="1">
                        <div class="flex justify-center gap-2">
                            <button type="button" onclick="closeDeleteInstructorModal()"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Cancelar
                            </button>
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Eliminar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div> -->
    </div>

    <script>
        // Funciones para gestionar coordinadores
        function deleteCoordinator(id, nombre) {
            document.getElementById('delete_coordinator_id').value = id;
            document.getElementById('delete_coordinator_name').textContent = nombre;
            document.getElementById('deleteCoordinatorModal').classList.remove('hidden');
        }

        function closeDeleteCoordinatorModal() {
            document.getElementById('deleteCoordinatorModal').classList.add('hidden');
        }

        // Funciones para gestionar regionales
        function editRegional(id, nombre) {
            document.getElementById('edit_regional_id').value = id;
            document.getElementById('edit_regional_name').value = nombre;
            document.getElementById('editRegionalModal').classList.remove('hidden');
        }

        function closeEditRegionalModal() {
            document.getElementById('editRegionalModal').classList.add('hidden');
        }

        function deleteRegional(id, nombre) {
            document.getElementById('delete_regional_id').value = id;
            document.getElementById('delete_regional_name').textContent = nombre;
            document.getElementById('deleteRegionalModal').classList.remove('hidden');
        }

        function closeDeleteRegionalModal() {
            document.getElementById('deleteRegionalModal').classList.add('hidden');
        }

        // Funciones para gestionar centros
        function editCentro(id, nombre, id_regional) {
            document.getElementById('edit_centro_id').value = id;
            document.getElementById('edit_centro_nombre').value = nombre;
            document.getElementById('edit_id_regional').value = id_regional;
            document.getElementById('editCentroModal').classList.remove('hidden');
        }

        function closeEditCentroModal() {
            document.getElementById('editCentroModal').classList.add('hidden');
        }

        function deleteCentro(id, nombre) {
            document.getElementById('delete_centro_id').value = id;
            document.getElementById('delete_centro_name').textContent = nombre;
            document.getElementById('deleteCentroModal').classList.remove('hidden');
        }

        function closeDeleteCentroModal() {
            document.getElementById('deleteCentroModal').classList.add('hidden');
        }

        // Funciones para gestionar programas
        function editPrograma(id, nombre) {
            document.getElementById('edit_programa_id').value = id;
            document.getElementById('edit_programa_nombre').value = nombre;
            document.getElementById('editProgramaModal').classList.remove('hidden');
        }

        function closeEditProgramaModal() {
            document.getElementById('editProgramaModal').classList.add('hidden');
        }

        function deletePrograma(id, nombre) {
            document.getElementById('delete_programa_id').value = id;
            document.getElementById('delete_programa_name').textContent = nombre;
            document.getElementById('deleteProgramaModal').classList.remove('hidden');
        }

        function closeDeleteProgramaModal() {
            document.getElementById('deleteProgramaModal').classList.add('hidden');
        }

        // Funciones para gestionar instructores
        function editInstructor(id, nombre, correo, id_centro) {
            document.getElementById('edit_instructor_id').value = id;
            document.getElementById('edit_instructor_nombre').value = nombre;
            document.getElementById('edit_instructor_correo').value = correo;
            document.getElementById('edit_instructor_centro').value = id_centro;
            document.getElementById('editInstructorModal').classList.remove('hidden');
        }

        function closeEditInstructorModal() {
            document.getElementById('editInstructorModal').classList.add('hidden');
        }

        function deleteInstructor(id, nombre) {
            document.getElementById('delete_instructor_id').value = id;
            document.getElementById('delete_instructor_name').textContent = nombre;
            document.getElementById('deleteInstructorModal').classList.remove('hidden');
        }

        function closeDeleteInstructorModal() {
            document.getElementById('deleteInstructorModal').classList.add('hidden');
        }
    </script>
</body>
</html>