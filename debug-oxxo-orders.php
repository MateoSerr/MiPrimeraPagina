<?php
require_once 'config/database.php';

echo "<h1>🔍 DIAGNÓSTICO DE PEDIDOS OXXO</h1>";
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
    
    echo "<h2>📊 ESTADÍSTICAS GENERALES</h2>";
    
    // Total de pedidos
    $totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    echo "<p><strong>Total de pedidos:</strong> {$totalOrders}</p>";
    
    // Pedidos OXXO específicos
    $oxxoOrders = $db->query("SELECT COUNT(*) FROM orders WHERE payment_method = 'oxxo_deposit'")->fetchColumn();
    echo "<p><strong>Pedidos OXXO:</strong> {$oxxoOrders}</p>";
    
    // Estados de pedidos OXXO
    $oxxoPending = $db->query("SELECT COUNT(*) FROM orders WHERE payment_method = 'oxxo_deposit' AND status = 'pending'")->fetchColumn();
    echo "<p><strong>Pedidos OXXO pendientes:</strong> {$oxxoPending}</p>";
    
    $oxxoCompleted = $db->query("SELECT COUNT(*) FROM orders WHERE payment_method = 'oxxo_deposit' AND status = 'completed'")->fetchColumn();
    echo "<p><strong>Pedidos OXXO completados:</strong> {$oxxoCompleted}</p>";
    
    echo "</div>";
    
    echo "<div class='status-box status-warning'>";
    echo "<h2>🏪 TODOS LOS PEDIDOS POR MÉTODO DE PAGO</h2>";
    
    $paymentMethods = $db->query("SELECT payment_method, COUNT(*) as count FROM orders GROUP BY payment_method")->fetchAll();
    
    if (count($paymentMethods) > 0) {
        echo "<table>";
        echo "<thead><tr><th>Método de Pago</th><th>Cantidad</th></tr></thead>";
        echo "<tbody>";
        
        foreach ($paymentMethods as $method) {
            $methodName = $method['payment_method'] ?: 'Sin especificar';
            echo "<tr>";
            echo "<td>{$methodName}</td>";
            echo "<td>{$method['count']}</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>No hay pedidos con métodos de pago registrados</p>";
    }
    
    echo "</div>";
    
    echo "<div class='status-box status-success'>";
    echo "<h2>🛒 TODOS LOS PEDIDOS EXISTENTES</h2>";
    
    $allOrders = $db->query("SELECT id, order_number, payment_method, status, total_amount, created_at FROM orders ORDER BY created_at DESC LIMIT 10")->fetchAll();
    
    if (count($allOrders) > 0) {
        echo "<table>";
        echo "<thead>";
        echo "<tr><th>ID</th><th>Número</th><th>Método de Pago</th><th>Estado</th><th>Total</th><th>Fecha</th></tr>";
        echo "</thead>";
        echo "<tbody>";
        
        foreach ($allOrders as $order) {
            $paymentMethod = $order['payment_method'] ?: 'Sin especificar';
            echo "<tr>";
            echo "<td>{$order['id']}</td>";
            echo "<td>{$order['order_number']}</td>";
            echo "<td><strong>{$paymentMethod}</strong></td>";
            echo "<td>{$order['status']}</td>";
            echo "<td>$" . number_format($order['total_amount'], 2) . "</td>";
            echo "<td>" . date('d/m/Y H:i', strtotime($order['created_at'])) . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>❌ NO HAY PEDIDOS EN LA BASE DE DATOS</p>";
        echo "<p>Esto explica por qué todo aparece en cero</p>";
    }
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='status-box status-error'>";
    echo "<h2>❌ ERROR</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}

echo "<div class='status-box status-warning'>";
echo "<h2>🎯 CAUSAS POSIBLES DEL CERO</h2>";
echo "<ol>";
echo "<li><strong>No has hecho pedidos:</strong> Ve a la tienda, agrega productos al carrito y haz checkout</li>";
echo "<li><strong>Pedidos sin método OXXO:</strong> Los pedidos se crearon con otro método de pago</li>";
echo "<li><strong>Consulta incorrecta:</strong> La consulta buscar pedidos con payment_method = 'oxxo_deposit'</li>";
echo "</ol>";
echo "</div>";

echo "<div class='status-box status-success'>";
echo "<h2>🚀 PARA PROBAR:</h2>";
echo "<p><a href='checkout.php'>1. Hacer un pedido completo</a></p>";
echo "<p><a href='admin/payments-oxxo.php'>2. Ver si aparece en Pagos OXXO</a></p>";
echo "</div>";
?>

