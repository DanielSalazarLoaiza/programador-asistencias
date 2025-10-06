<?php
require 'Database.php';

// Verificar si hay roles en la base de datos, si no, crearlos
$db = Database::getInstance();
$conn = $db->getConnection();

// Obtener los grupos disponibles para aprendices
$grupos_query = "SELECT * FROM grupos";
$grupos_result = $conn->query($grupos_query);
$grupos = [];
if ($grupos_result) {
    while ($grupo = $grupos_result->fetch_assoc()) {
        $grupos[] = $grupo;
    }
}

// Verificar si hay roles en la tabla
$checkRoles = "SELECT COUNT(*) as count FROM roles";
$result = $conn->query($checkRoles);
$row = $result->fetch_assoc();

// Si no hay roles, insertar los roles básicos
if ($row['count'] == 0) {
    $insertRoles = "INSERT INTO roles (id, nombre) VALUES 
                    (1, 'Administrador'), 
                    (2, 'Instructor'), 
                    (3, 'Aprendiz')";
    $conn->query($insertRoles);
}

// Verificar si se está creando un administrador específicamente
$isAdmin = isset($_GET['admin']) && $_GET['admin'] === 'true';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibir los datos del formulario
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';
    $rol_id = $_POST['rol_id'] ?? 1; // Usar el operador de fusión de null para asignar valor por defecto
    $grupo_id = $_POST['grupo_id'] ?? 1; // Grupo seleccionado para aprendices
    
    // Si es una creación de administrador forzada, establecer rol_id a 1
    if ($isAdmin) {
        $rol_id = 1;
    }

    // Validar que los campos no estén vacíos
    if (!empty($nombre) && !empty($correo) && !empty($contraseña)) {
        // Encriptar la contraseña antes de almacenarla
        $contraseña_hashed = password_hash($contraseña, PASSWORD_DEFAULT);

        // Conectar a la base de datos
        $db = Database::getInstance();
        $conn = $db->getConnection();

        // Verificar si el correo ya está registrado
        $query = "SELECT * FROM usuarios WHERE correo = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "El correo electrónico ya está registrado.";
        } else {
            // Insertar el nuevo usuario en la base de datos
            $insert_query = "INSERT INTO usuarios (nombre, correo, contraseña, id_rol) VALUES (?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_query);
            $insert_stmt->bind_param('sssi', $nombre, $correo, $contraseña_hashed, $rol_id);
            
            if ($insert_stmt->execute()) {
                $success_message = "Usuario registrado exitosamente!";
                
                // Si el rol es Instructor o Aprendiz, también registrar en la tabla correspondiente
                $usuario_id = $conn->insert_id;
                
                if ($rol_id == 2) { // Instructor
                    // Obtener un centro por defecto (el primero)
                    $centro_query = "SELECT id FROM centros LIMIT 1";
                    $centro_result = $conn->query($centro_query);
                    $centro_id = 1; // Valor por defecto
                    
                    if ($centro_result && $centro_result->num_rows > 0) {
                        $centro_row = $centro_result->fetch_assoc();
                        $centro_id = $centro_row['id'];
                    }
                    
                    // Insertar en la tabla instructores con un ID diferente
                    $instructor_query = "INSERT INTO instructores (nombre, correo, id_centro, contraseña) VALUES (?, ?, ?, ?)";
                    $instructor_stmt = $conn->prepare($instructor_query);
                    $instructor_stmt->bind_param('ssis', $nombre, $correo, $centro_id, $contraseña_hashed);
                    $instructor_stmt->execute();
                } 
                elseif ($rol_id == 3) { // Aprendiz
                    // Usar el grupo seleccionado por el usuario
                    // Insertar en la tabla aprendices con un ID diferente
                    $aprendiz_query = "INSERT INTO aprendices (nombre, correo, id_grupo, contraseña) VALUES (?, ?, ?, ?)";
                    $aprendiz_stmt = $conn->prepare($aprendiz_query);
                    $aprendiz_stmt->bind_param('ssis', $nombre, $correo, $grupo_id, $contraseña_hashed);
                    $aprendiz_stmt->execute();
                }
                
                // Redirigir al login después de un registro exitoso
                if (!$isAdmin) {
                    header("Location: login.php");
                    exit;
                } else {
                    header("Location: login.php?admin_created=true");
                    exit;
                }
            } else {
                $error = "Error al registrar el usuario: " . $conn->error;
            }
        }
    } else {
        $error = "Todos los campos son obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-green-50 font-sans">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-semibold mb-6 text-green-900 text-center">
            <?php echo $isAdmin ? 'Crear Cuenta de Administrador' : 'Registro de Usuario'; ?>
        </h1>

        <?php if (isset($error)): ?>
            <div class="bg-red-100 text-red-700 p-4 mb-6 rounded-lg">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if (isset($success_message)): ?>
            <div class="bg-green-100 text-green-700 p-4 mb-6 rounded-lg">
                <?= $success_message ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="bg-white p-8 rounded-lg shadow-lg max-w-md mx-auto">
            <div class="mb-4">
                <label for="nombre" class="block text-gray-700">Nombre:</label>
                <input type="text" id="nombre" name="nombre" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="correo" class="block text-gray-700">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="contraseña" class="block text-gray-700">Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <?php if (!$isAdmin): ?>
            <div class="mb-4">
                <label for="rol_id" class="block text-gray-700">Rol:</label>
                <select id="rol_id" name="rol_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required onchange="toggleGrupoSelect()">
                    <option value="1">Administrador</option>
                    <option value="2">Instructor</option>
                    <option value="3">Aprendiz</option>
                </select>
            </div>

        
            <div id="grupo_select" class="mb-4" style="display: none;">
                <label for="grupo_id" class="block text-gray-700 font-medium mb-2">Grupo:</label>
                <select id="grupo_id" name="grupo_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                    <option value="">Seleccione un grupo</option>
                    <?php foreach ($grupos as $grupo): ?>
                        <option value="<?= $grupo['id'] ?>"><?= $grupo['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

          
            <script>
                function toggleGrupoSelect() {
                    const rolSelect = document.getElementById('rol_id');
                    const grupoSelect = document.getElementById('grupo_select');
                    
                    if (rolSelect.value === '3') { // Si es Aprendiz
                        grupoSelect.style.display = 'block';
                        document.getElementById('grupo_id').setAttribute('required', 'required');
                    } else {
                        grupoSelect.style.display = 'none';
                        document.getElementById('grupo_id').removeAttribute('required');
                    }
                }
                
                // Ejecutar al cargar la página para establecer el estado inicial
                document.addEventListener('DOMContentLoaded', toggleGrupoSelect);
            </script>
            <?php endif; ?>

            <button type="submit" class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                <?php echo $isAdmin ? 'Crear Administrador' : 'Registrar'; ?>
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm">¿Ya tienes una cuenta? <a href="index.php" class="text-green-600 hover:underline">Inicia sesión aquí</a></p>
        </div>
    </div>

</body>

</html>
