<?php
require_once 'config/session.php';

echo "<h1>🛒 MI CARRITO EXACTO</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;}
.item{background:#f8f9fa;padding:1rem;margin:1rem 0;border-radius:8px;border:1px solid #ddd;}
.red{color:#dc3545;font-weight:bold;}
.green{color:#28a745;font-weight:bold;}
</style>";

session_start();

echo "<div class='item'>";
echo "<h3>📋 INFORMACIÓN DE SESIÓN:</h3>";
echo "<p><strong>¿Estás logueado?</strong> " . (isset($_SESSION['user_id']) ? 'SÍ' : 'NO') . "</p>";
echo "<p><strong>ID de Usuario:</strong> " . ($_SESSION['user_id'] ?? 'Ninguno') . "</p>";
echo "</div>";

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    echo "<div class='item'>";
    echo "<h3>🔍 CARRITO RAW (Datos originales):</h3>";
    echo "<pre>" . print_r($_SESSION['cart'], true) . "</pre>";
    echo "</div>";
} else {
    echo "<div class='item'>";
    echo "<h3>❌ CARRITO VACÍO</h3>";
    echo "<p>Tu carrito no tiene productos.</p>";
    echo "<p><a href='products.php'>Ir a productos para agregar algo</a></p>";
    echo "</div>";
}

// Calcular el carrito procesado
require_once 'config/database+s';
require_once 'includes/functions.php';

$cartItems = getCart();
$cartTotal = getCartTotal();

echo "<div class='item'>";
echo "<h3>💰 CARRITO PROCESADO (con precios de BD):</h3>";

if (empty($cartItems)) {
    echo "<p>❌ No hay items en el carrito</p>";
} else {
    $totalCalculado = 0;
    foreach ($cartItems as $item) {
        $product = $item['product'];
        $quantity = $item['quantity'];
        $itemTotal = $product['price'] * $quantity;
        $totalCalculado += $itemTotal;
        
        echo "<div style='background:white;padding:1rem;margin:0.5rem;border-radius:5px;'>";
        echo "<p><strong>Producto:</strong> {$product['name']} (ID: {$product['id']})</p>";
        echo "<p><strong>Precio Unitario:</strong> <span class='green'>$" . number_format($product['price'], 2) . "</span></p>";
        echo "<p><strong>Cantidad:</strong> {$quantity}</p>";
        echo "<p><strong>Subtotal:</strong> <span class='red'>$" . number_format($itemTotal, 2) . "</span></p>";
        echo "</div>";
    }
    
    echo "<div style='background:#fff3cd;padding:1rem;margin-top:1rem;border-radius:5px;'>";
    echo "<h4>TOTALES:</h4>";
    echo "<p><strong>Total calculado manualmente:</strong> <span class='red'>$" . number_format($totalCalculado, 2) . "</span></p>";
    echo "<p><strong>Total de función getCartTotal():</strong> <span class='red'>$" . number_format($cartTotal, 2) . "</span></p>";
    
    if ($totalCalculado !== $cartTotal) {
        echo "<p style='color:#dc3545;font-weight:bold;'>⚠️ ¡LOS TOTALES NO COINCIDEN!</p>";
    } else {
        echo "<p style='color:#28a745;'>✅ Los totales coinciden</p>";
    }
    echo "</div>";
}

echo "</div>";
?>

<script>
console.log('Datos de carrito:', <?php echo json_encode($_SESSION['cart'] ?? []); ?>);
console.log('Carrito procesado:', <?php echo json_encode($cartItems); ?>);
</script>

