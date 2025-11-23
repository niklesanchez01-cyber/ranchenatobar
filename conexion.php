<?php
function conexion() {
    // Parámetros de conexión - ¡Cámbialos si son diferentes en tu entorno!
    $server   = "localhost";
    $user     = "root"; 
    $password = "12345678"; 
    $database = "comidas_rapidas_db";

    // Creamos la conexión
    $mysqli_conexion = new mysqli($server, $user, $password, $database);
    
    // Configuración para codificación UTF-8
    $mysqli_conexion->set_charset("utf8");

    // Verificamos si la conexión falló
    if($mysqli_conexion->connect_errno) {
        // Usamos die() para detener la ejecución y reportar el error
        die("Error de conexión con la base de datos: " . $mysqli_conexion->connect_error);
    }
    
    return $mysqli_conexion;
}
?>