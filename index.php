<?php
require 'Database.php'; // Conexión a la base de datos

session_start(); // Iniciar sesión para manejar la sesión del usuario

// Obtener la conexión a la base de datos
$db = Database::getInstance();
$conn = $db->getConnection();

// Verificar si hay roles en la tabla
$checkRoles = "SELECT COUNT(*) as count FROM roles";
$result = $conn->query($checkRoles);
$row = $result->fetch_assoc();

// Si no hay roles, insertar los roles básicos
if ($row['count'] == 0) {
    $insertRoles = "INSERT INTO roles (id, nombre) VALUES 
                    (1, 'Administrador'), 
                    (2, 'Instructor'), 
                    (3, 'Aprendiz')
                    (4, 'Coordinador')";
    $conn->query($insertRoles);
}

// Obtener todos los roles para el dropdown
$rolesQuery = "SELECT * FROM roles";
$rolesResult = $conn->query($rolesQuery);
$roles = [];
while ($role = $rolesResult->fetch_assoc()) {
    $roles[] = $role;
}

// Procesamiento del formulario de login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    $rol_id = $_POST['rol_id'];

    // Verificar credenciales según el rol seleccionado
    if ($rol_id == 1) { // Administrador
        $query = "SELECT * FROM usuarios WHERE correo = ? AND id_rol = 1";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario = $result->fetch_assoc();
        
        if ($usuario && password_verify($contraseña, $usuario['contraseña'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol_id'] = 1;
            $_SESSION['rol_nombre'] = 'Administrador';
            $_SESSION['correo'] = $usuario['correo'];
            
            header('Location: admin.php');
            exit;
        } else {
            $error = "Credenciales incorrectas para Administrador.";
        }
    } 
    elseif ($rol_id == 2) { // Instructor
        // Verificar directamente en la tabla instructores
        $query = "SELECT i.*, u.contraseña, u.id as usuario_id 
                  FROM instructores i 
                  JOIN usuarios u ON i.correo = u.correo 
                  WHERE i.correo = ? AND u.id_rol = 2";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        $instructor = $result->fetch_assoc();
        
        if ($instructor && password_verify($contraseña, $instructor['contraseña'])) {
            $_SESSION['usuario_id'] = $instructor['usuario_id'];
            $_SESSION['nombre'] = $instructor['nombre'];
            $_SESSION['instructor_id'] = $instructor['id'];
            $_SESSION['rol_id'] = 2;
            $_SESSION['rol_nombre'] = 'Instructor';
            $_SESSION['correo'] = $instructor['correo'];
            $_SESSION['centro_id'] = $instructor['id_centro'];
            
            header('Location: instructor.php');
            exit;
        } else {
            $error = "Credenciales incorrectas para Instructor.";
        }
    } 
    elseif ($rol_id == 3) { // Aprendiz
        // Verificar directamente en la tabla aprendices
        $query = "SELECT a.*, u.contraseña, u.id as usuario_id 
                  FROM aprendices a 
                  JOIN usuarios u ON a.correo = u.correo 
                  WHERE a.correo = ? AND u.id_rol = 3";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        $aprendiz = $result->fetch_assoc();
        
        if ($aprendiz && password_verify($contraseña, $aprendiz['contraseña'])) {
            $_SESSION['usuario_id'] = $aprendiz['usuario_id'];
            $_SESSION['nombre'] = $aprendiz['nombre'];
            $_SESSION['aprendiz_id'] = $aprendiz['id'];
            $_SESSION['rol_id'] = 3;
            $_SESSION['rol_nombre'] = 'Aprendiz';
            $_SESSION['correo'] = $aprendiz['correo'];
            $_SESSION['grupo_id'] = $aprendiz['id_grupo'];
            
            header('Location: aprendices.php');
            exit;
        }
         else {
            $error = "Credenciales incorrectas para Aprendiz.";
        }
    } elseif ($rol_id == 4) { // Administrador
        $query = "SELECT * FROM usuarios WHERE correo = ? AND id_rol = 4";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario = $result->fetch_assoc();
        
        if ($usuario && password_verify($contraseña, $usuario['contraseña'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol_id'] = 4;
            $_SESSION['rol_nombre'] = 'Coordinador';
            $_SESSION['correo'] = $usuario['correo'];
            
            header('Location: coordinador.php');
            exit;
        } else {
            $error = "Credenciales incorrectas para Administrador.";
        }
}
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Programación y Asistencias</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-green-50 font-sans">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-semibold mb-6 text-green-900 text-center">Sistema de Programación y Asistencias</h1>

        <?php if (isset($error)): ?>
            <div class="bg-red-100 text-red-700 p-4 mb-6 rounded-lg">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="bg-white p-8 rounded-lg shadow-lg max-w-md mx-auto">
            <div class="mb-4">
                <label for="rol_id" class="block text-gray-700 font-medium mb-2">Seleccione su rol:</label>
                <select id="rol_id" name="rol_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    <?php foreach ($roles as $rol): ?>
                        <option value="<?= $rol['id'] ?>"><?= $rol['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-4">
                <label for="correo" class="block text-gray-700 font-medium mb-2">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            
            <div class="mb-6">
                <label for="contraseña" class="block text-gray-700 font-medium mb-2">Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>

            <button type="submit" class="w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 transition-colors font-medium">Iniciar Sesión</button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">¿No tienes una cuenta? <a href="register.php" class="text-green-600 hover:underline font-medium">Regístrate aquí</a></p>
        </div>
    </div>

</body>

</html>
