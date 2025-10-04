<?php
require_once 'config/database.php';

echo "<h1>🏪 CREANDO PEDIDOS OXXO DE PRUEBA</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.status-error{border-color:#dc3545;background:#ffebee;}
</style>";

try {
    $db = getDB();
    
    echo "<div class='-status-box status-warning'>";
    echo "<h2>⚡ CREANDO DATOS DE PRUEBA</h2>";
    echo "<p>Esto creará 3 pedidos OXXO de ejemplo para que veas cómo funciona el sistema</p>";
    echo "</div>";
    
    // Crear pedidos OXXO de prueba
    $testOrders = [
        [
            'order_number' => 'ORD-' . date('Ymd') . '-0001',
            'customer_name' => 'Ana García',
            'customer_email' => 'ana.garcia@email.com',
            'customer_phone' => '555-0123',
            'shipping_address' => 'Calle Principal 123, Ciudad, México 12345',
            'city' => 'Ciudad de México',
            'state' => 'CDMX',
            'zip_code' => '12345',
            'total_amount' => 1250.50,
            'status' => 'pending',
            'payment_method' => 'oxxo_deposit',
            'reference_number' => 'OX-' . rand(10000, 99999)
        ],
        [
            'order_number' => 'ORD-' . date('Ymd') . '-0002',
            'customer_name' => 'Carlos López',
            'customer_email' => 'carlos.lopez@email.com',
            'customer_phone' => '555-0456',
            'shipping_address' => 'Avenida Secundaria 456, Ciudad, México 67890',
            'city' => 'Guadalajara',
            'state' => 'Jalisco',
            'zip_code' => '67890',
            'total_amount' => 2890.00,
            'status' => 'completed',
            'payment_method' => 'oxxo_deposit',
            'reference_number' => 'OX-' . rand(10000, 99999)
        ],
        [
            'order_number' => 'ORD-' . date('Ymd') . '-0003',
            'customer_name' => 'María Rodríguez',
            'customer_email' => 'maria.rodriguez@email.com',
            'customer_phone' => '555-0789',
            'shipping_address' => 'Plaza Central 789, Ciudad, México 54321',
            'city' => 'Monterrey',
            'state' => 'Nuevo León',
            'zip_code' => '54321',
            'total_amount' => 1875.25,
            'status' => 'pending',
            'payment_method' => 'oxxo_deposit',
            'reference_number' => 'OX-' . rand(10000, 99999)
        ]
    ];
    
    $createdOrders = [];
    
    foreach ($testOrders as $orderData) {
        // Categorias de ejemplo
        $stmt = $db->prepare("
            INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, 
                              shipping_address, city, state, zip_code, total_amount, status, 
                              payment_method, reference_number, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        
        $stmt->execute([
            $orderData['order_number'],
            $orderData['customer_name'],
            $orderData['customer_email'],
            $orderData['customer_phone'],
            $orderData['shipping_address'],
            $orderData['city'],
            $orderData['state'],
            $orderData['zip_code'],
            $orderData['total_amount'],
            $orderData['status'],
            $orderData['payment_method'],
            $orderData['reference_number']
        ]);
        
        $orderId = $db->lastInsertId();
        $createdOrders[] = ['id' => $orderId, 'data' => $orderData];
        
        // Agregar items del pedido (productos de ejemplo)
        $stmt = $db->prepare("
            INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([$orderId, 1, 'Producto de ejemplo', $orderData['total_amount'], 1]);
    }
    
    echo "<div class='status-box status-success'>";
    echo "<h2>✅ PEDIDOS OXXO CREADOS EXITOSAMENTE</h2>";
    echo "<ul>";
    
    foreach ($createdOrders as $orderInfo) {
        $order = $orderInfo['data'];
        $statusColor = $order['status'] === 'pending' ? '🔴' : '🟢';
        echo "<li>{$statusColor} <strong>{$order['order_number']}</strong> - {$order['customer_name']} - $" . number_format($order['total_amount'], 2) . " - <strong>{$order['status']}</strong></li>";
    }
    
    echo "</ul>";
    echo "</div>";
    
    // Mostrar estadísticas actualizadas
    echo "<div class='status-box status-success'>";
    echo "<h2>📊 ESTADÍSTICAS ACTUALIZADAS</h2>";
    
    $totalOxxo = $db->query("SELECT COUNT(*) FROM orders WHERE payment_method = 'oxxo_deposit'")->fetchColumn();
    $pendingOxxo = $db->query("SELECT COUNT(*) FROM orders WHERE payment_method = 'oxxo_deposit' AND status = 'pending'")->fetchColumn();
    $completedOxxo = $db->query("SELECT COUNT(*) FROM orders WHERE payment_method = 'oxxo_deposit' AND status = 'completed'")->fetchColumn();
    $totalAmount = $db->query("SELECT SUM(total_amount) FROM orders WHERE payment_method = 'oxxo_deposit'")->fetchColumn();
    
    echo "<p><strong>Total Pedidos OXXO:</strong> {$totalOxxo}</p>";
    echo "<p><strong>Pendientes:</strong> {$pendingOxxo}</p>";
    echo "<p><strong>Completados:</strong> {$completedOxxo}</p>";
    echo "<p><strong>Monto Total:</strong> $" . number_format($totalAmount, 2) . "</p>";
    
    echo "</div>";
    
    echo "<div class='status-box status-success'>";
    echo "<h2>🎯 AHORA VE A PAGOS OXXO</h2>";
    echo "<p>Los números ya no estarán en cero. Ve a:</p>";
    echo "<p><a href='admin/payments-oxxo.php' style='background:#007bff;color:white;padding:1rem;text-decoration:none;border-radius:5px;'>🏪 Pagos OXXO</a></p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='status-box status-error'>";
    echo "<h2>❌ ERROR</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

