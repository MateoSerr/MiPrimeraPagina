<?php
require_once 'config/database.php';

echo "<h1>🔍 DIAGNÓSTICO DE PEDIDOS</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-error{border-color:#dc3545;background:#ffebee;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
table{width:100%;border-collapse:collapse;margin-top:1rem;}
th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#f8f9fa;font-weight:bold;}
</style>";

try {
    $db = getDB();
    
    // Verificar conexión
    echo "<div class='status-box status-success'>";
    echo "<h2>✅ CONEXIÓN A BASE DE DATOS</h2>";
    echo "<p>Conexión exitosa a la base de datos</p>";
    echo "</div>";
    
    // Contar todos los pedidos por estado
    echo "<div class='status-box status-success'>";
    echo "<h2>📊 CONTEO GENERAL DE PEDIDOS</h2>";
    
    $totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    echo "<p><strong>Total de pedidos:</strong> {$totalOrders}</p>";
    
    $pendingOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
    echo "<p><strong>Pedidos pendientes:</strong> {$pendingOrders}</p>";
    
    $completedOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn();
    echo "<p><strong>Pedidos completados:</strong> {$completedOrders}</p>";
    
    $processingOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'processing'")->fetchColumn();
    echo "<p><strong>Pedidos procesando:</strong> {$processingOrders}</p>";
    
    $cancelledOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'cancelled'")->fetchColumn();
    echo "<p><strong>Pedidos cancelados:</strong> {$cancelledOrders}</p>";
    
    echo "</div>";
    
    // Contar por estado de pago
    echo "<div class='status-box status-success'>";
    echo "<h2>💰 ESTADO DE PAGOS</h2>";
    
    $pendingPayments = $db->query("SELECT COUNT(*) FROM orders WHERE payment_status = 'pending'")->fetchColumn();
    echo "<p><strong>Pagos pendientes:</strong> {$pendingPayments}</p>";
    
    $paidPayments = $db->query("SELECT COUNT(*) FROM orders WHERE payment_status = 'paid'")->fetchColumn();
    echo "<p><strong>Pagos completados:</strong> {$paidPayments}</p>";
    
    echo "</div>";
    
    // Mostrar todos los pedidos
    echo "<div class='status-box status-success'>";
    echo "<h2>📋 LISTA COMPLETA DE PEDIDOS</h2>";
    
    $allOrders = $db->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
    
    if (count($allOrders) > 0) {
        echo "<table>";
        echo "<thead>";
        echo "<tr><th>ID</th><th>Usuario</th><th>Total</th><th>Estado Pedido</th><th>Estado Pago</th><th>Método Pago</th><th>Fecha Creación</th></tr>";
        echo "</thead>";
        echo "<tbody>";
        
        foreach ($allOrders as $order) {
            echo "<tr>";
            echo "<td>#{$order['id']}</td>";
            echo "<td>ID Usuario: {$order['user_id']}</td>";
            echo "<td>$" . number_format($order['total_amount'], 2) . "</td>";
            echo "<td><strong>{$order['status']}</strong></td>";
            echo "<td><strong>{$order['payment_status']}</strong></td>";
            echo "<td>{$order['payment_method']}</td>";
            echo "<td>" . date('Y-m-d H:i:s', strtotime($order['created_at'])) . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>❌ NO HAY PEDIDOS EN LA BASE DE DATOS</p>";
        echo "<p>Esto explica por qué dice '0 pagos pendientes'</p>";
    }
    
    echo "</div>";
    
    // Verificar si hay usuarios
    echo "<div class='status-box status-success'>";
    echo "<h2>👥 USUARIOS REGISTRADOS</h2>";
    
    $totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    echo "<p><strong>Total usuarios:</strong> {$totalUsers}</p>";
    
    if ($totalUsers > 0) {
        $users = $db->query("SELECT id, username, role FROM users")->fetchAll();
        echo "<table>";
        echo "<thead>";
        echo "<tr><th>ID</th><th>Usuario</th><th>Rol</th></tr>";
        echo "</thead>";
        echo "<tbody>";
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>{$user['id']}</td>";
            echo "<td>{$user['username']}</td>";
            echo "<td>{$user['role']}</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>❌ NO HAY USUARIOS REGISTRADOS</p>";
    }
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='status-box status-error'>";
    echo "<h2>❌ ERROR</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}

echo "<div class='status-box status-warning'>";
echo "<h2>🎯 CONCLUSIÓN</h2>";
echo "<p>Si ves '0 pagos pendientes' pero has hecho pedidos, posibles causas:</p>";
echo "<ul>";
echo "<li>Los pedidos se están creando con estado 'completed' en lugar de 'pending'</li>";
echo "<li>Los pedidos se están creando con status 'paid' en lugar de 'pending'</li>";
echo "<li>Los pedidos no se están guardando en la base de datos correctamente</li>";
echo "<li>El código está contando incorrectamente los estados</li>";
echo "</ul>";
echo "</div>";
?>

