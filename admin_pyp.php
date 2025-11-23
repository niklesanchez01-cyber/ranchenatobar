<?php
session_start();
// Si no está logeado, redirige a la página de acceso
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_acceso.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <style>
        body { background-color: #2865a2ff; font-family: 'Inter', sans-serif; }
        .card-bg { background-color: #6e4545ff; }
    </style>
</head>
<body class="min-h-screen flex">
    
    <?php include 'barra_lateral.php'; ?>

    <main class="flex-1 p-8">
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard de Administración</h1>
            <p class="text-gray-600">Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_user'] ?? 'Administrador'); ?>. Gestiona tus productos y pedidos.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Tarjeta de Productos -->
            <div class="card-bg p-6 rounded-xl shadow-xl transition transform hover:scale-[1.01] border-l-8 border-red-500">
                <div class="flex items-center">
                    <div class="p-4 bg-red-100 rounded-full text-red-500 mr-4">
                        <i class="fas fa-utensils fa-2x"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">Gestión de Productos</h3>
                        <p class="text-gray-600">Añade, edita o elimina elementos del menú.</p>
                        <a href="crud_productos.php" class="mt-3 inline-block text-red-500 hover:text-red-700 font-medium">Ir a Productos &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Pedidos -->
            <div class="card-bg p-6 rounded-xl shadow-xl transition transform hover:scale-[1.01] border-l-8 border-blue-500">
                <div class="flex items-center">
                    <div class="p-4 bg-blue-100 rounded-full text-blue-500 mr-4">
                        <i class="fas fa-receipt fa-2x"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">Gestión de Pedidos</h3>
                        <p class="text-gray-600">Revisa y actualiza el estado de las órdenes de los clientes.</p>
                        <a href="admin_pedidos.php" class="mt-3 inline-block text-blue-500 hover:text-blue-700 font-medium">Ir a Pedidos &rarr;</a>
                    </div>
                </div>
            </div>

        </div>
    </main>
</body>
</html>