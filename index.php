<?php
include "conexion.php";
$conexion = conexion();

$productos = [];
$ssql = "SELECT id, nombre, descripcion, precio FROM productos WHERE disponible = 1";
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
  <title>RANCHENATO BAR - COMIDAS RAPIDAS</title>
  <link rel="shortcut icon" href="imag\logo.jpg">

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <style>
    
    body { font-family: 'Inter', sans-serif; background-color: #0198fdff; }
    .header-bg { background-color: #ff0000ff; } 
    .btn-primary { background-color: #ff00ffff; border-color: #DC2626; color: white; }
    .btn-primary:hover { background-color: #DC2626; }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <header class="header-bg shadow-md sticky top-0 z-10">
    <div class="container mx-auto p-4 flex justify-between items-center">
      <h1 class="text-3xl font-bold text-white">
    <img src= "imag\logo.jpg" class="h-8 inline mr-2 align-middle">
    RANCHENATO BAR - COMIDAS RAPIDAS
</h1>
      <nav>
        <a href="#menu" class="text-white hover:text-gray-200 mx-2 transition duration-300">Menú</a>
        <a href="#pedido" class="text-white hover:text-gray-200 mx-2 transition duration-300">Hacer Pedido</a>
        <a href="admin_acceso.php" class="bg-white text-red-500 py-1 px-3 rounded-full hover:bg-gray-100 transition duration-300 ml-4 shadow-lg">Admin</a>
      </nav>
    </div>
  </header>

  
  <main class="container mx-auto p-6 flex-grow">
     <link rel="stylesheet" href="imagen.css"> 
    <section id="menu" class="my-10">
       <div class= "imagenlogo" >
        <img src="imag\logo.jpg" alt="blabla" width="200" height="150">
       </div>
      <h2 class="text-4xl font-extrabold text-gray-800 text-center mb-10 border-b-4 border-red-500 pb-2">
            Nuestro Menú de Comidas Rápidas</h2>
             
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (!empty($productos)): ?>
            <?php foreach ($productos as $producto): ?>
                <div class="bg-white rounded-xl shadow-2xl p-6 transform hover:scale-[1.02] transition duration-300 border-t-4 border-red-500">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                        <span class="text-red-600 text-2xl font-extrabold">$<?php echo number_format($producto['precio'], 2); ?></span>
                    </div>
                    <p class="text-gray-600 mb-4 h-16 overflow-hidden"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                    <button 
                        class="w-full btn-primary py-2 rounded-lg font-semibold shadow-md add-to-cart"
                        data-id="<?php echo $producto['id']; ?>"
                        data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>"
                        data-precio="<?php echo $producto['precio']; ?>"
                    >
                        Añadir al Pedido
                    </button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
             <p class="text-center text-xl col-span-full text-gray-500">No hay productos disponibles en el menú. Por favor, contacte al administrador.</p>
        <?php endif; ?>
      </div>
    </section>

    
    <section id="pedido" class="my-16 p-8 bg-white rounded-xl shadow-2xl border border-gray-200">
        <h2 class="text-3xl font-extrabold text-gray-800 text-center mb-8 border-b-2 border-red-300 pb-2">Tu Pedido</h2>
        
        <div id="cart-list" class="space-y-4 mb-6">
           
            <p id="empty-cart-message" class="text-center text-gray-500 italic">Tu carrito está vacío.</p>
        </div>

        <div class="border-t pt-4 flex justify-between items-center font-bold text-2xl text-gray-800">
            <span>TOTAL:</span>
            <span id="cart-total">$0.00</span>
        </div>

        <h3 class="text-xl font-semibold text-gray-700 mt-8 mb-4">Datos para la Entrega</h3>
        <form id="order-form" action="procesar_pedido.php" method="POST" class="space-y-4">
            <input type="hidden" name="cart_data" id="cart_data">

            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                <input type="text" name="nombre" id="nombre" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-3 focus:border-red-500 focus:ring-red-500">
            </div>
            <div>
                <label for="telefono" class="block text-sm font-medium text-gray-700">Teléfono</label>
                <input type="tel" name="telefono" id="telefono" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-3 focus:border-red-500 focus:ring-red-500">
            </div>
            <div>
                <label for="direccion" class="block text-sm font-medium text-gray-700">Dirección de Entrega</label>
                <textarea name="direccion" id="direccion" rows="2" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-3 focus:border-red-500 focus:ring-red-500"></textarea>
            </div>
            <button type="submit" id="submit-order" class="w-full btn-primary py-3 rounded-lg font-bold text-lg shadow-xl disabled:bg-gray-400 disabled:cursor-not-allowed">
                Confirmar Pedido
            </button>
        </form>
    </section>
  </main>

  <footer class="bg-gray-800 text-white text-center p-4 mt-auto">
    &copy; 2025 RANCHENATO BAR | Comidas rapidas
  </footer>

  <script>
    
    let cart = JSON.parse(localStorage.getItem('fastfood_cart')) || [];
    const cartList = document.getElementById('cart-list');
    const cartTotalElement = document.getElementById('cart-total');
    const emptyCartMessage = document.getElementById('empty-cart-message');
    const cartDataInput = document.getElementById('cart_data');
    const submitButton = document.getElementById('submit-order');
    const orderForm = document.getElementById('order-form');

    function saveCart() {
        localStorage.setItem('fastfood_cart', JSON.stringify(cart));
        cartDataInput.value = JSON.stringify(cart);
        updateCartUI();
    }

    function updateCartUI() {
        cartList.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            emptyCartMessage.style.display = 'block';
            submitButton.disabled = true;
        } else {
            emptyCartMessage.style.display = 'none';
            submitButton.disabled = false;

            cart.forEach((item, index) => {
                const subtotal = item.precio * item.cantidad;
                total += subtotal;

                const itemDiv = document.createElement('div');
                itemDiv.className = 'flex justify-between items-center bg-gray-100 p-3 rounded-lg shadow-sm';
                itemDiv.innerHTML = `
                    <span class="text-gray-800 font-medium">${item.nombre}</span>
                    <div class="flex items-center space-x-3">
                        <input type="number" min="1" value="${item.cantidad}" data-index="${index}" class="w-16 text-center border rounded-md p-1 quantity-input">
                        <span class="text-sm text-gray-600">x $${item.precio.toFixed(2)}</span>
                        <span class="font-bold text-red-500 w-20 text-right">$${subtotal.toFixed(2)}</span>
                        <button data-index="${index}" class="text-red-500 hover:text-red-700 remove-item" title="Eliminar">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                `;
                cartList.appendChild(itemDiv);
            });
        }
        
        cartTotalElement.textContent = `$${total.toFixed(2)}`;
        cartDataInput.value = JSON.stringify(cart); 
    }

    
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', (e) => {
            const id = e.target.dataset.id;
            const nombre = e.target.dataset.nombre;
            const precio = parseFloat(e.target.dataset.precio);

            const existingItem = cart.find(item => item.id === id);

            if (existingItem) {
                existingItem.cantidad += 1;
            } else {
                cart.push({ id, nombre, precio, cantidad: 1 });
            }
            saveCart();
            alertMessage('Producto añadido: ' + nombre);
        });
    });

    
    cartList.addEventListener('change', (e) => {
        if (e.target.classList.contains('quantity-input')) {
            const index = e.target.dataset.index;
            const newQuantity = parseInt(e.target.value);
            
            if (newQuantity > 0) {
                cart[index].cantidad = newQuantity;
                saveCart();
            } else {
                
                cart.splice(index, 1);
                saveCart();
            }
        }
    });

    cartList.addEventListener('click', (e) => {
        if (e.target.closest('.remove-item')) {
            const index = e.target.closest('.remove-item').dataset.index;
            const removedItem = cart[index].nombre;
            cart.splice(index, 1);
            saveCart();
            alertMessage('Producto eliminado: ' + removedItem);
        }
    });

    
    function alertMessage(message, type = 'success') {
        let alertDiv = document.getElementById('custom-alert');
        if (!alertDiv) {
            alertDiv = document.createElement('div');
            alertDiv.id = 'custom-alert';
            alertDiv.className = 'fixed top-4 right-4 p-4 rounded-lg shadow-xl text-white font-semibold transform transition-transform duration-500 ease-out z-50';
            document.body.appendChild(alertDiv);
        }

        alertDiv.textContent = message;
        if (type === 'success') {
            alertDiv.style.backgroundColor = '#0bf35cff'; 
        } else {
            alertDiv.style.backgroundColor = '#f80202ff'; 
        }

        
        alertDiv.style.transform = 'translateY(0)';
        setTimeout(() => {
            alertDiv.style.transform = 'translateY(-150%)';
        }, 3000);
    }
    
    
    window.onload = function() {
        updateCartUI();
        
       
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('order_status') === 'success') {
            alertMessage('¡Pedido realizado con éxito! En breve te contactaremos.', 'success');
           
            localStorage.removeItem('fastfood_cart');
            cart = [];
            updateCartUI();
            
           
            history.replaceState({}, document.title, window.location.pathname);
        }
    };
  </script>
</body>
</html>