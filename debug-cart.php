<?php
session_start();
require_once 'includes/functions.php';

echo "<h2>🐛 Debug del Carrito</h2>";

echo "<h3>1. Estado de la Sesión:</h3>";
echo "Session ID: " . session_id() . "<br>";
echo "Session status: " . session_status() . "<br>";

echo "<h3>2. Carrito Actual:</h3>";
echo "<pre>" . print_r($_SESSION['cart'] ?? [], true) . "</pre>";

echo "<h3>3. Probar agregar producto:</h3>";
if (isset($_GET['test_add'])) {
    $productId = (int)$_GET['productId'] ?? 1;
    echo "Intentando agregar producto ID: $productId<br>";
    
    addToCart($productId, 1);
    echo "✅ Producto agregado<br>";
}

echo "<h3>4. Carrito después de agregar:</h3>";
echo "<pre>" . print_r($_SESSION['cart'] ?? [], true) . "</pre>";

echo "<h3>5. Función getCart():</h3>";
$cart = getCart();
echo "<pre>" . print_r($cart, true) . "</pre>";

echo "<h3>6. Total de productos:</h3>";
echo "Total: " . array_sum($_SESSION['cart'] ?? []) . "<br>";

echo "<hr>";
echo '<p><a href="debug-cart.php?test_add=1&productId=1">🧪 Probar Agregar Producto 1</a></p>';
echo '<p><a href="debug-cart.php?test_add=1&productId=2">🧪 Probar Agregar Producto 2</a></p>';
echo '<p><a href="debug-cart.php">🔄 Reset Debug</a></p>';
echo '<p><a href="products.php">🛍️ Ir a Productos</a></p>';
?>

