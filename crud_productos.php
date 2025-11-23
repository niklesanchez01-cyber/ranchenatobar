<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_acceso.php');
    exit();
}
include "conexion.php";
$conexion = conexion();
$mensaje = '';
$productos = [];
$producto_a_editar = null;

// Manejo de mensajes de la URL
if (isset($_GET['msg'])) {
    $mensaje = htmlspecialchars($_GET['msg']);
}

// --- Lógica de CRUD ---

// 1. ELIMINAR (DELETE)
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $conexion->real_escape_string($_GET['id']);
    $ssql = "DELETE FROM productos WHERE id = '$id'";
    if ($conexion->query($ssql)) {
        $mensaje = '<p class="text-green-600 font-semibold">Producto eliminado con éxito.</p>';
    } else {
        $mensaje = '<p class="text-red-600 font-semibold">Error al eliminar: ' . $conexion->error . '</p>';
    }
    header('Location: crud_productos.php?msg=' . urlencode(strip_tags($mensaje)));
    exit();
}

// 2. PROCESAR FORMULARIO (CREATE/UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $disponible = isset($_POST['disponible']) ? 1 : 0;
    $id = intval($_POST['id'] ?? 0);

    if ($id > 0) {
        // ACTUALIZAR (UPDATE)
        $ssql = "UPDATE productos SET nombre = '$nombre', descripcion = '$descripcion', precio = '$precio', disponible = '$disponible' WHERE id = '$id'";
        if ($conexion->query($ssql)) {
            $mensaje = '<p class="text-green-600 font-semibold">Producto actualizado con éxito.</p>';
        } else {
            $mensaje = '<p class="text-red-600 font-semibold">Error al actualizar: ' . $conexion->error . '</p>';
        }
    } else {
        // CREAR (CREATE)
        $ssql = "INSERT INTO productos (nombre, descripcion, precio, disponible) VALUES ('$nombre', '$descripcion', '$precio', '$disponible')";
        if ($conexion->query($ssql)) {
            $mensaje = '<p class="text-green-600 font-semibold">Producto añadido con éxito.</p>';
        } else {
            $mensaje = '<p class="text-red-600 font-semibold">Error al añadir: ' . $conexion->error . '</p>';
        }
    }
    // Redirigir para evitar reenvío de formulario
    header('Location: crud_productos.php?msg=' . urlencode(strip_tags($mensaje)));
    exit();
}

// 3. OBTENER DATOS DE EDICIÓN (READ para UPDATE)
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = $conexion->real_escape_string($_GET['id']);
    $ssql = "SELECT * FROM productos WHERE id = '$id' LIMIT 1";
    $result = $conexion->query($ssql);
    if ($result && $result->num_rows === 1) {
        $producto_a_editar = $result->fetch_assoc();
        $result->free();
    }
}

// 4. LEER TODOS LOS PRODUCTOS (READ ALL)
$ssql = "SELECT * FROM productos ORDER BY id DESC";
$result = $conexion->query($ssql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $productos[] = $row;
    }
    $result->free();
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <style>
        body { background-color: #087ff6ff; font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex">
    
    <?php include 'barra_lateral.php'; ?>

    <main class="flex-1 p-8">
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Gestión de Productos</h1>
            <?php echo $mensaje; ?>
        </header>

        <!-- Formulario de Creación/Edición -->
        <div class="bg-white p-6 rounded-xl shadow-xl mb-8">
            <h2 class="text-xl font-semibold text-gray-700 mb-4"><?php echo $producto_a_editar ? 'Editar Producto' : 'Añadir Nuevo Producto'; ?></h2>
            <form method="POST" action="crud_productos.php" class="space-y-4">
                
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto_a_editar['id'] ?? ''); ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre del Producto</label>
                        <input type="text" name="nombre" id="nombre" required 
                               value="<?php echo htmlspecialchars($producto_a_editar['nombre'] ?? ''); ?>"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label for="precio" class="block text-sm font-medium text-gray-700">Precio ($)</label>
                        <input type="number" name="precio" id="precio" required step="0.01" min="0"
                               value="<?php echo htmlspecialchars($producto_a_editar['precio'] ?? ''); ?>"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                </div>

                <div>
                    <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="2" 
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 focus:ring-red-500 focus:border-red-500"><?php echo htmlspecialchars($producto_a_editar['descripcion'] ?? ''); ?></textarea>
                </div>
                
                <div class="flex items-center">
                    <input id="disponible" name="disponible" type="checkbox" 
                           <?php echo (isset($producto_a_editar['disponible']) && $producto_a_editar['disponible'] == 1) ? 'checked' : ''; ?>
                           class="h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                    <label for="disponible" class="ml-2 block text-sm text-gray-900">Disponible para Venta</label>
                </div>

                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
                    <i class="fas fa-save mr-2"></i> <?php echo $producto_a_editar ? 'Actualizar Producto' : 'Añadir Producto'; ?>
                </button>
            </form>
        </div>

        <!-- Tabla de Productos -->
        <div class="bg-white p-6 rounded-xl shadow-xl overflow-x-auto w-full">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Listado de Productos</h2>
            <?php if (!empty($productos)): ?>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Disponible</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($producto['id']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                <td class="px-6 py-4 max-w-xs text-sm text-gray-500"><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 70)) . (strlen($producto['descripcion']) > 70 ? '...' : ''); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">$<?php echo number_format($producto['precio'], 2); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <?php if ($producto['disponible'] == 1): ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Sí</span>
                                    <?php else: ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center space-x-2">
                                    <a href="crud_productos.php?action=edit&id=<?php echo $producto['id']; ?>" class="text-indigo-600 hover:text-indigo-900" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="crud_productos.php?action=delete&id=<?php echo $producto['id']; ?>" 
                                       onclick="return confirm('¿Estás seguro de que quieres eliminar el producto: <?php echo htmlspecialchars($producto['nombre']); ?>?');"
                                       class="text-red-600 hover:text-red-900" title="Eliminar">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center text-gray-500 p-8">No hay productos registrados.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>