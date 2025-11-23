<?php
session_start();
include "conexion.php";
$conexion = conexion();
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conexion = conexion();
    $usuario = $conexion->real_escape_string($_POST['usuario']);
    $clave = $conexion->real_escape_string($_POST['clave']); 

    
    $ssql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND clave = '$clave' LIMIT 1";
    $result = $conexion->query($ssql);

    if ($result && $result->num_rows === 1) {
        // Credenciales correctas
        $user = $result->fetch_assoc();
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $user['usuario'];
        $conexion->close();
        header('Location: admin_pyp.php');
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
    $conexion->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #2b5464ff; font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-2xl border-t-4 border-red-500">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Acceso de Administrador</h2>
        <form method="POST" action="admin_acceso.php" class="space-y-6">
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md relative" role="alert">
                    <span class="block sm:inline"><?php echo $error; ?></span>
                </div>
            <?php endif; ?>
            
            <div>
                <label for="usuario" class="block text-sm font-medium text-gray-700">Usuario</label>
                <input type="text" name="usuario" id="usuario" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-3 focus:border-red-500 focus:ring-red-500">
            </div>
            
            <div>
                <label for="clave" class="block text-sm font-medium text-gray-700">Contraseña</label>
                <input type="password" name="clave" id="clave" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-3 focus:border-red-500 focus:ring-red-500">
            </div>
            
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg transition duration-200 shadow-lg">
                Ingresar
            </button>
        </form>
        <p class="text-center mt-4 text-sm text-gray-500">
            <a href="index.php" class="text-red-500 hover:text-red-700">Volver a la tienda</a>
        </p>
    </div>
</body>
</html>