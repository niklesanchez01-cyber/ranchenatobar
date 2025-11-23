<?php
include "conexion.php";
$conexion = conexion();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conexion = conexion();
    
    // Sanitizar y obtener datos del formulario
    $cliente_nombre = $conexion->real_escape_string($_POST['nombre']);
    $cliente_telefono = $conexion->real_escape_string($_POST['telefono']);
    $direccion = $conexion->real_escape_string($_POST['direccion']);
    $cart_data_json = $_POST['cart_data'];
    $cart = json_decode($cart_data_json, true);

    if (empty($cart) || !is_array($cart)) {
        header('Location: index.php?order_status=error&message=Carrito vacío.');
        exit();
    }

    $total_pedido = 0;
    $detalle_items = [];

    // Calcular el total y preparar el detalle
    foreach ($cart as $item) {
        $precio = floatval($item['precio']);
        $cantidad = intval($item['cantidad']);
        $subtotal = $precio * $cantidad;
        $total_pedido += $subtotal;

        $detalle_items[] = [
            'producto_id' => intval($item['id']),
            'cantidad' => $cantidad,
            'subtotal' => $subtotal
        ];
    }

    // Iniciar Transacción
    $conexion->begin_transaction();
    $pedido_exitoso = true;
    $pedido_id = null;

    try {
        // 1. Insertar el Pedido principal
        $ssql_pedido = "INSERT INTO pedidos (cliente_nombre, cliente_telefono, direccion, total) 
                        VALUES ('$cliente_nombre', '$cliente_telefono', '$direccion', $total_pedido)";
        
        if (!$conexion->query($ssql_pedido)) {
            throw new Exception("Error al insertar el pedido: " . $conexion->error);
        }

        // Obtener el ID del pedido recién insertado
        $pedido_id = $conexion->insert_id;

        // 2. Insertar los detalles del pedido
        foreach ($detalle_items as $detalle) {
            $prod_id = $detalle['producto_id'];
            $cant = $detalle['cantidad'];
            $subt = $detalle['subtotal'];
            
            $ssql_detalle = "INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, subtotal)
                             VALUES ($pedido_id, $prod_id, $cant, $subt)";
                             
            if (!$conexion->query($ssql_detalle)) {
                throw new Exception("Error al insertar detalle del pedido: " . $conexion->error);
            }
        }

        
        $conexion->commit();
        
    } catch (Exception $e) {
       
        $conexion->rollback();
        error_log($e->getMessage());
        $pedido_exitoso = false;

        die ("Error al procesar el pedido (DEBUG):" . $e->getMessage());
    }

    $conexion->close();

    // Redireccionar según el resultado
    if ($pedido_exitoso) {
        header('Location: index.php?order_status=success');
    } else {
        header('Location: index.php?order_status=error&message=Error al procesar el pedido.');
    }
    exit();

} else {
    // Si no es un método POST, redirigir
    header('Location: index.php');
    exit();
}
?>