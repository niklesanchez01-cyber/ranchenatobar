<?php

session_start();
// 1. Control de Acceso: Mejorar la seguridad y redirección
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}
// 2. Conexión: Solo se necesita una vez
include "conexion.php";
$conexion = conexion();

$mensaje = '';

// 3. Definición de Clases de Estado: Mapeo de estados a clases de Tailwind CSS
// ¡Esta variable faltaba en tu código original!
$clases_estado_map = [
    'Pendiente' => 'bg-yellow-100 text-yellow-800',
    'Preparando' => 'bg-blue-100 text-blue-800',
    'Entregado' => 'bg-green-100 text-green-800',
    'Cancelado' => 'bg-red-100 text-red-800',
    // Puedes añadir más estados si es necesario
];


// --- Lógica de Actualización de Estado ---
// 4. Seguridad: Usar consultas preparadas es MUY recomendado para evitar inyección SQL.
if (isset($_POST['action']) && $_POST['action'] == 'update_status' && isset($_POST['pedido_id']) && isset($_POST['nuevo_estado'])) {
    $pedido_id = (int)$_POST['pedido_id']; // Convertir a entero, aunque el real_escape_string también ayuda
    $nuevo_estado = $_POST['nuevo_estado'];

    // Validación básica para asegurar que el estado es uno permitido
    if (!array_key_exists($nuevo_estado, $clases_estado_map)) {
        $mensaje = '<p class="text-red-600 font-semibold">Error: Estado no válido.</p>';
    } else {
        // Usando real_escape_string como alternativa a Prepared Statements (si no se usa PDO o mysqli::prepare)
        $nuevo_estado_esc = $conexion->real_escape_string($nuevo_estado);

        $ssql = "UPDATE pedidos SET estado = '$nuevo_estado_esc' WHERE id = '$pedido_id'";
        if ($conexion->query($ssql)) {
            $mensaje = '<p class="text-green-600 font-semibold">Estado del pedido #' . $pedido_id . ' actualizado a: ' . htmlspecialchars($nuevo_estado) . '.</p>';
        } else {
            $mensaje = '<p class="text-red-600 font-semibold">Error al actualizar el estado: ' . $conexion->error . '</p>';
        }
    }
}

// --- Obtener Pedidos con Detalles ---
$pedidos = [];
$ssql_pedidos = "SELECT p.id, p.cliente_nombre, p.cliente_telefono, p.direccion, p.fecha_pedido, p.total, p.estado,
                        GROUP_CONCAT(CONCAT(dp.cantidad, 'x ', pr.nombre) SEPARATOR ' | ') AS items
                 FROM pedidos p
                 JOIN detalle_pedido dp ON p.id = dp.pedido_id
                 JOIN productos pr ON dp.producto_id = pr.id
                 GROUP BY p.id
                 ORDER BY p.fecha_pedido DESC";
                 
$result = $conexion->query($ssql_pedidos);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $pedidos[] = $row;
    }
    $result->free();
}

// 5. Cerrar Conexión: Mejor al final del script PHP, antes de la salida HTML
$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pedidos - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <style>
        body { background-color: #253c53ff; font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex">
    <?php include 'admin_sidebar.php'; // Incluimos la barra lateral para no repetir código ?>

    <main class="flex-grow p-8">
        <h1 class="text-4xl font-extrabold text-gray-800 mb-6">Gestión de Pedidos</h1>
        <?php echo $mensaje; // Mostrar mensajes de éxito/error ?>

        <div class="bg-white p-6 rounded-xl shadow-xl overflow-x-auto">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Listado de Órdenes Recibidas</h2>
            <?php if (!empty($pedidos)): ?>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente / Contacto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Detalle del Pedido</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($pedidos as $pedido): ?>
<?php
    // 6. Lógica de Estilo Unificada: Usar el mapa definido al inicio.
    // Esto reemplaza tu lógica duplicada (el 'match' y el uso de $clase_estado)
    $clase_estado = $clases_estado_map[$pedido['estado']] ?? 'bg-gray-100 text-gray-800';
?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?php echo $pedido['id']; ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <p class="font-bold"><?php echo htmlspecialchars($pedido['cliente_nombre']); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo htmlspecialchars($pedido['cliente_telefono']); ?></p>
                                    <address class="text-xs text-gray-500 italic not-italic"><?php echo htmlspecialchars($pedido['direccion']); ?></address>
                                    <p class="text-xs text-gray-400 mt-1"><?php echo (new DateTime($pedido['fecha_pedido']))->format('d/m/Y H:i'); ?></p>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 break-words"><?php echo nl2br(htmlspecialchars($pedido['items'])); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-red-500">$<?php echo number_format($pedido['total'], 2); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $clase_estado; ?>">
                                        <?php echo htmlspecialchars($pedido['estado']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <form method="POST" action="admin_pedidos.php" class="space-y-1">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="pedido_id" value="<?php echo $pedido['id']; ?>">
                                        <select name="nuevo_estado" class="border rounded-md text-sm p-1 focus:ring-red-500 focus:border-red-500">
                                            <?php foreach ($clases_estado_map as $estado => $clase): ?>
                                                <option value="<?php echo $estado; ?>" <?php echo ($pedido['estado'] == $estado) ? 'selected' : ''; ?>>
                                                    <?php echo $estado; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white p-1 rounded-md text-xs font-semibold">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center text-gray-500">No hay pedidos pendientes actualmente.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>