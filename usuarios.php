<?php
require 'Database.php';
require 'Clase.php';

// session_start();

// if (!isset($_SESSION['usuario']) || $_SESSION['rol_id'] != 1) {  
//     header("Location: index.php");
//     exit();
// }

$db = Database::getInstance();
$conn = $db->getConnection();

// Eliminar usuario
if (isset($_POST['delete'])) {
    $id = $_POST['user_id'];
    $query = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Actualizar usuario
if (isset($_POST['update'])) {
    $id = $_POST['user_id'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'] ?? '';
    $id_rol = $_POST['id_rol'];
    
    $query = "UPDATE usuarios SET nombre = ?, correo = ?, id_rol = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssii", $nombre, $correo, $id_rol, $id);
    $stmt->execute();
}

// Obtener todos los usuarios
$query = "SELECT u.*, r.nombre as rol_nombre FROM usuarios u 
          LEFT JOIN roles r ON u.id_rol = r.id 
          ORDER BY u.id DESC";
$result = $conn->query($query);
$usuarios = [];
if ($result) {
    $usuarios = $result->fetch_all(MYSQLI_ASSOC);
}

// Obtener todos los roles disponibles
$query_roles = "SELECT * FROM roles";
$result_roles = $conn->query($query_roles);
$roles = [];
if ($result_roles) {
    $roles = $result_roles->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-50 font-sans">
    <div class="container mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-semibold text-green-900">Gestión de Usuarios</h1>
            <div class="flex space-x-2">
                <a href="admin.php" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-200 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Volver al Programador
                </a>
            </div>
        </div>

        <!-- Lista de Usuarios -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="min-w-full">
                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="py-3 px-4 text-left">ID</th>
                        <th class="py-3 px-4 text-left">Nombre</th>
                        <th class="py-3 px-4 text-left">Correo</th>
                        <th class="py-3 px-4 text-left">Rol</th>
                        <th class="py-3 px-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4"><?php echo htmlspecialchars($usuario['id']); ?></td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($usuario['correo']); ?></td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($usuario['rol_nombre'] ?? 'No asignado'); ?></td>
                            <td class="py-3 px-4 text-center">
                                <button 
                                    onclick="editarUsuario(<?php echo htmlspecialchars(json_encode($usuario)); ?>)"
                                    class="bg-blue-500 hover:bg-blue-600 text-white py-1 px-3 rounded-lg mr-2 transition-colors duration-200">
                                    Editar
                                </button>
                                <button 
                                    onclick="eliminarUsuario(<?php echo $usuario['id']; ?>)"
                                    class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded-lg transition-colors duration-200">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de Edición -->
    <div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Editar Usuario</h3>
                <form id="editForm" method="POST">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <input type="hidden" name="update" value="1">
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="nombre">
                            Nombre
                        </label>
                        <input type="text" name="nombre" id="edit_nombre" 
                               class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="correo">
                            Correo
                        </label>
                        <input type="email" name="correo" id="edit_correo" 
                               class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="id_rol">
                            Rol
                        </label>
                        <select name="id_rol" id="edit_id_rol" 
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <?php foreach ($roles as $rol): ?>
                                <option value="<?php echo $rol['id']; ?>"><?php echo htmlspecialchars($rol['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeModal()"
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmación de Eliminación -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Confirmar Eliminación</h3>
                <p class="text-sm text-gray-500 mb-4">¿Estás seguro de que deseas eliminar este usuario?</p>
                <form method="POST">
                    <input type="hidden" name="user_id" id="delete_user_id">
                    <input type="hidden" name="delete" value="1">
                    
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeDeleteModal()"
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

    <script>
        function editarUsuario(usuario) {
            document.getElementById('edit_user_id').value = usuario.id;
            document.getElementById('edit_nombre').value = usuario.nombre;
            document.getElementById('edit_correo').value = usuario.correo;
            document.getElementById('edit_id_rol').value = usuario.id_rol;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function eliminarUsuario(id) {
            document.getElementById('delete_user_id').value = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
</body>
</html>