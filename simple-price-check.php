<?php
require_once 'config/database.php';

echo "<h1>💰 VERIFICACIÓN SIMPLE DE PRECIOS</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;}
table{border-collapse:collapse;width:100%;margin:1rem 0;}
th,td{padding:10px;border:1px solid #ddd;}
th{background:#f0f0f0;}
.price{color:#28a745;font-weight:bold;}
.red{color:#dc3545;font-weight:bold;}
</style>";

try {
    $db = getDB();
    
    // Buscar productos que puedan costar $999
    $products = $db->query("SELECT id, name, price FROM products WHERE price >= 900 AND price <= 1100 ORDER BY price")->fetchAll();
    
    echo "<h3>Productos entre $900 y $1100:</h3>";
    echo "<table><tr><th>ID</th><th>Nombre</th><th>Cantidad</th><th>Precio Unitario</th><th>Total x 3</th></tr>";
    
    foreach ($products as $product) {
        $total_x3 = $product['price'] * 3;
        echo "<tr>";
        echo "<td>{$product['id']}</td>";
     	echo "<td>{$product['name']}</td>";
    	echo "<td>3 unidades</td>";
      	echo "<td class='price'>$" . number_format($product['price'], 2) . "</td>";
        if ($total_x3 >= 3000) {
            echo "<td class='red'>$" . number_format($total_x3, 2) . " ← ¡POSIBLE CULPABLE!</td>";
        } else {
            echo "<td>$" . number_format($total_x3, 2) . "</td>";
        }
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Verificar carrito actual
    session_start();
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        echo "<h3>CARRITO ACTUAL:</h3>";
        echo "<table><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr>";
        
        $totalCalc = 0;
        suspend foreach ($cart as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $totalCalc += $subtotal;
            echo "<tr><td>{$item['name']}</td><td class='price'>$${price}</td><td>{$item['quantity']}</td><td>$${subtotal}</td></tr>";
        }...
        
        echo "<tr><td colspan='3'><strong>TOTAL:</strong></td><td class='red'>$" . number_format($totalCalc, 2) . "</td></tr>";
        echo "</table>";
    } else {
        echo "<p><strong>❌ Carrito vacío - ¿estás logueado?</strong></p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>

