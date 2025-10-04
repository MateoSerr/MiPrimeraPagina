<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>🔍 DEBUGGING DE PRECIOS DEL CARRITO</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.debug-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.debug-info{border-color:#007bff;background:#e7f3ff;}
.debug-warning{border-color:#ffc107;background:#fff3cd;}
.debug-error{border-color:#dc3545;background:#ffebee;}
.debug-safe{color:#dc3545;font-weight:bold;}
table{width:100%;border-collapse:collapse;margin-top:1rem;}
th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#f8f9fa;font-weight:bold;}
.product-name{font-weight:bold;color:#007bff;}
.price{color:#28a745;font-weight:bold;}
.total{color:#dc3545;font-weight:bold;font-size:1.1rem;}
</style>";

try {
    $db = getDB();
    
    echo "<div class='debug-box debug-info'>";
    echo "<h2>🔍 INVESTIGANDO PRECIO DE $999</h2>";
    echo "<p>Busco productos que cuesten alrededor de $999:</p>";
    echo "</div>";
    
    // Buscar productos alrededor de $999
    $stmt = $db->prepare("
        SELECT id, name, price, description, image, status 
        FROM products 
        WHERE price BETWEEN 950 AND 1050 
        OR price LIKE '999%' 
        ORDER BY ABS(price - 999.00)
    ");
    $stmt->execute();
    $productsAround999 = $stmt->fetchAll();
    
    if (!empty($productsAround999)) {
        echo "<div class='debug-box debug-info'>";
        echo "<h3>✅ PRODUCTOS ENCONTRADOS ALREDEDOR DE $999:</h3>";
        echo "<table>";
        echo "<thead><tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Estado</th><th>Imagen</th></tr></thead>";
        echo "<tbody>";
        
        foreach ($productsAround999 as $product) {
            $priceColor = $product['price'] == 999 ? 'rgb(220, 53, 69)' : '#28a745';
            echo "<tr>";
            echo "<td>{$product['id']}</td>";
            echo "<td class='product-name'>{$product['name']}</td>";
            echo "<td class='price' style='color:{$priceColor}'>$" . number_format($product['price'], 2) . "</td>";
            echo "<td>{$product['status']}</td>";
            echo "<td>{$product['image'] ?: 'Sin imagen'}</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
        echo "</div>";
    }
    
    // Buscar productos que den $3000 al multiplicarse
    echo "<div class='debug-box debug-warning'>";
    echo "<h3>🔍 ¿CÓMO PUEDE DAR $3000?</h3>";
    echo "<p>Si un producto cuesta $999 y da $3000 en el total, podría ser:</p>";
    echo "<p><strong class='debug-safe'>• Cantidad: 3 unidades ($999 x 3 = $2997)</strong></p>";
    echo "<p><strong class='debug-safe'>• Impuestos o servicios adicionales</strong></p>";
    echo "<p><strong class='debug-safe'>• Error en el cálculo</strong></p>";
    echo "</div>";
    
    // Verificar el carrito actual de la sesión
    echo "<div class='debug-box debug-info'>";
    echo "<h3>🛒 CARRITO ACTUAL DE LA SESIÓN:</h3>";
    
    session_start();
    $cart = getCart();
    
    if (empty($cart)) {
        echo "<p>❌ El carrito está vacío</p>";
        echo "<p>¿Estás logueado? ¿Tienes productos agregados?</p>";
    } else {
        echo "<p>✅ El carrito tiene " . count($cart) . " productos:</p>";
        echo "<table>";
        echo "<thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr></thead>";
        echo "<tbody>";
        
        $totalCalculado = 0;
        foreach ($cart as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $totalCalculado += $subtotal;
            
            echo "<tr>";
            echo "<td class='product-name'>{$item['name']}</td>";
            echo "<td class='price'>$" . number_format($item['price'], 2) . "</td>";
            echo "<td>{$item['quantity']}</td>";
            echo "<td class='price'>$" . number_format($subtotal, 2) . "</td>";
            echo "</tr>";
        }
        
        echo "<tr style='background:#f8f9fa;font-weight:bold;'>";
        echo "<td colspan='3'>TOTAL CALCULADO:</td>";
        echo "<td class='total'>$" . number_format($totalCalculado, 2) . "</td>";
        echo "</tr>";
        echo "</tbody>";
        echo "</table>";
        
        echo "<div style='margin-top:1rem;padding:1rem;background:#fff3cd;border-radius:5px;'>";
        echo "<h4>📊 ANÁLISIS:</h4>";
        
        if ($totalCalculado == 3000) {
            echo "<p class='debug-safe'>✅ El cálculo está correcto</p>";
        } elseif ($totalCalculado == 999) {
            echo "<p style='color:#dc3545;'>⚠️ Solo pagas $999, pero el sistema muestra $3000</p>";
        } elseif ($totalCalculado != 999 && $totalCalculado != 3000) {
            echo "<p style='color:#856404;'>ℹ️ Tu carrito suma $" . number_format($totalCalculado, 2) . "</p>";
        }
        
        echo "</div>";
    }
    
    echo "</div>";
    
    // Buscar errores en pedidos recientes
    echo "<div class='debug-box debug-warning'>";
    echo "<h3>📋 PEDIDOS RECIENTES:</h3>";
    
    $recentOrders = $db->query("
        SELECT order_number, total_amount, customer_name, created_at 
        FROM orders 
        ORDER BY created_at DESC 
        LIMIT 5
    ")->fetchAll();
    
    if (!empty($recentOrders)) {
        echo "<table>";
        echo "<thead><tr><th>Pedido</th><th>Cliente</th><th>Total</th><th>Fecha</th></tr></thead>";
        echo "<tbody>";
        
        foreach ($recentOrders as $order) {
            echo "<tr>";
            echo "<td>{$order['order_number']}</td>";
            echo "<td>{$order['customer_name']}</td>";
            echo "<td class='price'>$" . number_format($order['total_amount'], 2) . "</td>";
            echo "<td>" . date('d/m/Y H:i', strtotime($order['created_at'])) . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>No hay pedidos recientes</p>";
    }
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='debug-box debug-error'>";
    echo "<h2>❌ ERROR</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

