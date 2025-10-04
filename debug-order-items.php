<?php
require_once 'config/database.php';

echo "<h1>🔍 DEBUGGING ORDER ITEMS</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.debug-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.debug-info{border-color:#007bff;background:#e7f3ff;}
.debug-error{border-color:#dc3545;background:#ffebee;}
table{width:100%;border-collapse:collapse;margin-top:1rem;}
th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#f8f9fa;font-weight:bold;}
.red{color:#dc3545;font-weight:bold;}
.green{color:#28a745;font-weight:bold;}
</style>";

try {
    $db = getDB();
    
    echo "<div class='debug-box debug-info'>";
    echo "<h3>🔍 REVISANDO ORDER ITEMS DEL ÚLTIMO PEDIDO:</h3>";
    
    // Buscar el pedido específico mencionado
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_number LIKE 'ORD-20251004-5%' ORDER BY created_at DESC LIMIT 1");
    $stmt->execute();
    $order = $stmt->fetch();
    
    if ($order) {
        echo "<p><strong>Pedido encontrado:</strong> {$order['order_number']}</p>";
        
        // Obtener los items de este pedido
        $stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$order['id']]);
        $items = $stmt->fetchAll();
        
        echo "<table>";
        echo "<thead><tr><th>ID Item</th><th>Producto</th><th>Precio Unitario</th><th>Cantidad</th><th>Total Price</th><th>Cálculo Manual</th><th>¿Correcto?</th></tr></thead>";
        echo "<tbody>";
        
        $totalManual = 0;
        foreach ($items as $item) {
            $calculadoManual = $item['product_price'] * $item['quantity'];
            $totalManual += $calculadoManual;
            
            $esCorrecto = $item['total_price'] == $calculadoManual ? '✅' : '❌ ROTO';
            $color = $item['total_price'] == $calculadoManual ? 'green' : 'red';
            
            echo "<tr>";
            echo "<td>{$item['id']}</td>";
            echo "<td>{$item['product_name']}</td>";
            echo "<td class='green'>$" . number_format($item['product_price'], 2) . "</td>";
            echo "<td>{$item['quantity']}</td>";
            echo "<td class='{$color}'>$" . number_format($item['total_price'], 2) . "</td>";
            echo "<td class='green'>$" . number_format($calculadoManual, 2) . "</td>";
            echo "<td class='{$color}'>{$esCorrecto}</td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
        
        echo "<div style='margin-top:1rem;padding:1rem;background:#fff3cd;border-radius:5px;'>";
        echo "<h4>📊 ANÁLISIS:</h4>";
        echo "<p><strong>Total del pedido en BD:</strong> <span class='green'>$" . number_format($order['total_amount'], 2) . "</span></p>";
        echo "<p><strong>Total calculado manualmente:</strong> <span class='green'>$" . number_format($totalManual, 2) . "</span></p>";
        echo "</div>";
        
    } else {
        echo "<p>No se encontró el pedido mencionado</p>";
    }
    echo "</div>";
    
    // Mostrar otros pedidos recientes
    echo "<div class='debug-box debug-info'>";
    echo "<h3>📋 ÚLTIMOS 5 PEDIDOS:</h3>";
    
    $stmt = $db->prepare("SELECT o.order_number, o.total_amount, COUNT(oi.id) as item_count FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id GROUP BY o.id ORDER BY o.created_at DESC LIMIT 5");
    $stmt->execute();
    $orders = $stmt->fetchAll();
    
    echo "<table>";
    echo "<thead><tr><th>Pedido</th><th>Total BD</th><th>Items</th></tr></thead>";
    echo "<tbody>";
    
    foreach ($orders as $o) {
        echo "<tr>";
        echo "<td>{$o['order_number']}</td>";
        echo "<td class='green'>$" . number_format($o['total_amount'], 2) . "</td>";
        echo "<td>{$o['item_count']}</td>";
        echo "</tr>";
    }
    
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='debug-box debug-error'>";
    echo "<h2>❌ ERROR</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

