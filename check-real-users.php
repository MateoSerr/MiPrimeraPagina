<?php
require_once 'config/database.php';

echo "<h1>👥 VERIFICANDO USUARIOS REALES</h1>";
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
    
    echo "<div class='status-box status-success'>";
    echo "<h2>👤 USUARIOS REGISTRADOS EN EL SISTEMA</h2>";
    
    $users = $db->query("SELECT id, first_name, last_name, email, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();
    
    if (count($users) > 0) {
        echo "<table>";
        echo "<thead>";
        echo "<tr><th>ID</th><th>Nombre Completo</th><th>Email</th><th>Rol</th><th>Registrado</th></tr>";
        echo "</thead>";
        echo "<tbody>";
        
        foreach ($users as $user) {
            $roleColor = $user['role'] === 'admin' ? 'red' : 'blue';
            echo "<tr>";
            echo "<td>{$user['id']}</td>";
            echo "<td><strong>{$user['first_name']} {$user['last_name']}</strong></td>";
            echo "<td>{$user['email']}</td>";
            echo "<td style='color:{$roleColor}'><strong>{$user['role']}</strong></td>";
            echo "<td>" . date('d/m/Y', strtotime($user['created_at'])) . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>❌ NO HAY USUARIOS REGISTRADOS</p>";
        echo "<p>Por eso uso datos inventados. Necesitas registrar usuarios reales primero.</p>";
    }
    
    echo "</div>";
    
    echo "<div class='status-box status-warning'>";
    echo "<h2>📋 PEDIDOS ACTUALES (con datos ficticios)</h2>";
    
    $currentOrders = $db->query("SELECT id, order_number, customer_name, customer_email, payment_method, status, total_amount, created_at FROM orders ORDER BY created_at DESC")->fetchAll();
    
    if (count($currentOrders) > 0) {
        echo "<table>";
        echo "<thead>";
        echo "<tr><th>ID</th><th>Pedido</th><th>Cliente</th><th>Email</th><th>Método</th><th>Estado</th><th>Total</th></tr>";
        echo "</thead>";
        echo "<tbody>";
        
        foreach ($currentOrders as $order) {
            $methodColor = $order['payment_method'] === 'oxxo_deposit' ? 'orange' : 'blue';
            $statusColor = $order['status'] === 'pending' ? 'red' : 'green';
            
            echo "<tr>";
            echo "<td>{$order['id']}</td>";
            echo "<td>{$order['order_number']}</td>";
            echo "<td>{$order['customer_name']}</td>";
            echo "<td>{$order['customer_email']}</td>";
            echo "<td style='color:{$methodColor}'>{$order['payment_method']}</td>";
            echo "<td style='color:{$statusColor}'>{$order['status']}</td>";
            echo "<td>$" . number_format($order['total_amount'], 2) . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>No hay pedidos registrados</p>";
    }
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='status-box status-error'>";
    echo "<h2>❌ ERROR</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

