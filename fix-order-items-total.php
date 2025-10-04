<?php
require_once 'config/database.php';

echo "<h1>🔧 CORRIGIENDO TOTAL_PRICE EN ORDER_ITEMS</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.status-error{border-color:#dc3545;background:#ffebee;}
table{width:100%;border-collapse:collapse;margin-top:1rem;}
th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#f8f9fa;font-weight:bold;}
</style>";

try {
    $db = getDB();
    
    echo "<div class='status-box status-warning'>";
    echo "<h3>🔍 ENCONTRANDO ITEMS CON TOTAL_PRICE INCORRECTO:</h3>";
    
    // Buscar items donde total_price no coincida con el cálculo manual
    $stmt = $db->prepare("
        SELECT id, product_name, product_price, quantity, total_price,
               (product_price * quantity) as calculated_total
        FROM order_items 
        WHERE ABS(total_price - (product_price * quantity)) > 0.01
        ORDER BY created_at DESC
    ");
    $stmt->execute();
    $incorrectItems = $stmt->fetchAll();
    
    if (!empty($incorrectItems)) {
        echo "<p><strong>Se encontraron " . count($incorrectItems) . " items con total_price incorrecto:</strong></p>";
        
        echo "<table>";
        echo "<thead><tr><th>ID</th><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Total Actual</th><th>Total Correcto</th></tr></thead>";
        echo "<tbody>";
        
        foreach ($incorrectItems as $item) {
            echo "<tr>";
            echo "<td>{$item['id']}</td>";
            echo "<td>{$item['product_name']}</td>";
            echo "<td>$" . number_format($item['product_price'], 2) . "</td>";
            echo "<td>{$item['quantity']}</td>";
            echo "<td style='color:#dc3545;'>$" . number_format($item['total_price'], 2) . "</td>";
            echo "<td style='color:#28a745;'>$" . number_format($item['calculated_total'], 2) . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
        
        echo "<div class='status-box status-success'>";
        echo "<h3>🔧 CORRIGIENDO LOS ITEMS:</h3>";
        
        // Corregir cada item
        $correctedCount = 0;
        foreach ($incorrectItems as $item) {
            $correctTotal = $item['product_price'] * $item['quantity'];
            
            $updateStmt = $db->prepare("UPDATE order_items SET total_price = ? WHERE id = ?");
            $updateStmt->execute([$correctTotal, $item['id']]);
            
            if ($updateStmt->rowCount() > 0) {
                echo "<p>✅ Corregido Item {$item['id']}: {$item['product_name']} - $" . number_format($correctTotal, 2) . "</p>";
                $correctedCount++;
            }
        }
        
        echo "<p><strong>Total de items corregidos: {$correctedCount}</strong></p>";
        echo "</div>";
        
        // Actualizar totales de pedidos si es necesario
        echo "<div class='status-box status-warning'>";
        echo "<h3>🔍 VERIFICANDO TOTALES DE PEDIDOS:</h3>";
        
        // Recalcular totales de pedidos
        $stmt = $db->query("SELECT DISTINCT order_id FROM order_items WHERE order_id IS NOT NULL");
        $orderIds = $stmt->fetchAll();
        
        foreach ($orderIds as $row) {
            $orderId = $row['order_id'];
            
            // Calcular nuevo total
            $stmt = $db->prepare("SELECT SUM(total_price) FROM order_items WHERE order_id = ?");
            $stmt->execute([$orderId]);
            $newTotal = $stmt->fetchColumn();
            
            if ($newTotal) {
                // Actualizar total del pedido
                $stmt = $db->prepare("UPDATE orders SET total_amount = ? WHERE id = ?");
                $stmt->execute([$newTotal, $orderId]);
                
                echo "<p>✅ Actualizado Pedido {$orderId}: $" . number_format($newTotal, 2) . "</p>";
            }
        }
        
        echo "</div>";
        
    } else {
        echo "<p>✅ ¡Todos los items ya tienen total_price correcto!</p>";
    }
    
    echo "</div>";
    
    // Verificar que todo esté correcto ahora
    echo "<div class='status-box status-success'>";
    echo "<h3>✅ VERIFICACIÓN FINAL:</h3>";
    
    $stmt = $db->prepare("
        SELECT COUNT(*) as total_items,
               COUNT(CASE WHEN ABS(total_price - (product_price * quantity)) <= 0.01 THEN 1 END) as correct_items
        FROM order_items
    ");
    $stmt->execute();
    $stats = $stmt->fetch();
    
    echo "<p><strong>Total de items:</strong> {$stats['total_items']}</p>";
    echo "<p><strong>Items con total correcto:</strong> {$stats['correct_items']}</p>";
    
    if ($stats['total_items'] == $stats['correct_items']) {
        echo "<p style='color:#28a745;font-weight:bold;'>🎉 ¡PERFECTO! Todos los items están correctos ahora.</p>";
    } else {
        echo "<p style='color:#dc3545;font-weight:bold;'>⚠️ Aún hay algunos items pendientes</p>";
    }
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='status-box status-error'>";
    echo "<h2>❌ ERROR</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>
