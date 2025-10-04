<?php
require_once 'config/database.php';

echo "<h1>👥 CREANDO USUARIOS REALES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.btn{padding:1rem 2rem;background:#007bff;color:white;border:none;border-radius:5px;text-decoration:none;display:inline-block;margin:0.5rem;}
</style>";

try {
    $db = getDB();
    
    // Crear usuarios reales de ejemplo
    $realUsers = [
        [
            'first_name' => 'Miguel',
            'last_name' => 'Rodríguez',
            'email' => 'miguel.rodriguez@email.com',
            'password' => password_hash('123456', PASSWORD_DEFAULT),
            'role' => 'customer',
            'phone' => '555-1001',
            'city' => 'Ciudad de México'
        ],
        [
            'first_name' => 'Carmen',
            'last_name' => 'González',
            'email' => 'carmen.gonzalez@email.com',
            'password' => password_hash('123456', PASSWORD_DEFAULT),
            'role' => 'customer',
            'phone' => '555-2002',
            'city' => 'Guadalajara'
        ],
        [
            'first_name' => 'Roberto',
            'last_name' => 'Martínez',
            'email' => 'roberto.martinez@email.com',
            'password' => password_hash('123456', PASSWORD_DEFAULT),
            'role' => 'customer',
            'phone' => '555-3003',
            'city' => 'Monterrey'
        ],
        [
            'first_name' => 'Patricia',
            'last_name' => 'López',
            'email' => 'patricia.lopez@email.com',
            'password' => password_hash('123456', PASSWORD_DEFAULT),
            'role' => 'customer',
            'phone' => '555-4004',
            'city' => 'Tijuana'
        ],
        [
            'first_name' => 'Alejandro',
            'last_name' => 'Hernández',
            'email' => 'alejandro.hernandez@email.com',
            'password' => password_hash('123456', PASSWORD_DEFAULT),
            'role' => 'customer',
            'phone' => '555-5005',
            'city' => 'Puebla'
        ]
    ];
    
    echo "<div class='status-box status-success'>";
    echo "<h2>✅ CREANDO USUARIOS REALES</h2>";
    echo "<p>Creando usuarios con información real que luego podrán hacer pedidos:</p>";
    echo "</div>";
    
    $createdUsers = [];
    
    foreach ($realUsers as $userData) {
        try {
            // Verificar si el usuario ya existe
            $checkStmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $checkStmt->execute([$userData['email']]);
            
            if (!$checkStmt->fetch()) {
                // Crear usuario
                $stmt = $db->prepare("
                    INSERT INTO users (first_name, last_name, email, password, role, status, email_verified, phone, city, created_at)
                    VALUES (?, ?, ?, ?, ?, 'active', TRUE, ?, ?, NOW())
                ");
                
                $stmt->execute([
                    $userData['first_name'],
                    $userData['last_name'],
                    $userData['email'],
                    $userData['password'],
                    $userData['role'],
                    $userData['phone'],
                    $userData['city']
                ]);
                
                $userId = $db->lastInsertId();
                $createdUsers[] = array_merge($userData, ['id' => $userId]);
                
                echo "<p>✅ Creado: <strong>{$userData['first_name']} {$userData['last_name']}</strong> ({$userData['email']})</p>";
            } else {
                echo "<p>⚠️ Ya existe: <strong>{$userData['email']}</strong></p>";
            }
        } catch (Exception $e) {
            echo "<p>❌ Error creando {$userData['email']}: {$e->getMessage()}</p>";
        }
    }
    
    echo "</div>";
    
    // Ahora crear pedidos usando usuarios reales
    echo "<div class='status-box status-success'>";
    echo "<h2>🛒 CREANDO PEDIDOS CON USUARIOS REALES</h2>";
    echo "<p>Ahora voy a crear pedidos OXXO usando estos usuarios reales:</p>";
    echo "</div>";
    
    // Obtener algunos usuarios para hacer pedidos
    $userStmt = $db->query("SELECT id, first_name, last_name, email, phone FROM users WHERE role = 'customer' ORDER BY RAND() LIMIT 3");
    $usersForOrders = $userStmt->fetchAll();
    
    $orderCounts = [1, 2, 3];
    $cities = ['Ciudad de México', 'Guadalajara', 'Monterrey'];
    $states = ['CDMX', 'Jalisco', 'Nuevo León'];
    
    foreach ($usersForOrders as $index => $user) {
        $orderCount = $orderCounts[$index];
        
        // Crear pedido OXXO usando datos del usuario real
        $stmt = $db->prepare("
            INSERT INTO orders (order_number, user_id, customer_name, customer_email, customer_phone, 
                              shipping_address, city, state, zip_code, total_amount, status, 
                              payment_method, reference_number, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'oxxo_deposit', ?, NOW())
        ");
        
        $customerName = $user['first_name'] . ' ' . $user['last_name'];
        $totalAmount = rand(800, 2500) + (rand(0, 99) / 100); // Entre $800 y $2500
        $referenceNumber = 'OX-' . rand(10000, 99999);
        $shippingAddress = "Calle " . rand(1, 999) . ", " . $cities[$index] . ", " . $states[$index] . " " . rand(10000, 99999);
        
        $stmt->execute([
            'ORD-' . date('Ymd') . '-' . sprintf('%04d', $orderCount),
            $user['id'],
            $customerName,
            $user['email'],
            $user['phone'],
            $shippingAddress,
            $cities[$index],
            $states[$index],
            rand(10000, 99999),
            $totalAmount,
            $referenceNumber
        ]);
        
        $orderId = $db->lastInsertId();
        
        // Agregar item del pedido
        $itemStmt = $db->prepare("
            INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, total_price)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $productNames = ['Laptop Gaming', 'Smartphone Samsung', 'Audífonos Bluetooth', 'Tablet iPad'];
        $productName = $productNames[array_rand($productNames)];
        
        $itemStmt->execute([$orderId, rand(1, 10), $productName, $totalAmount, 1, $totalAmount]);
        
        echo "<p>🛒 Pedido OXXO creado para <strong>{$customerName}</strong> - $" . number_format($totalAmount, 2) . " - Referencia: {$referenceNumber}</p>";
    }
    
    echo "</div>";
    
    echo "<div class='status-box status-success'>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='status-box status-error'>";
    echo "<h2>❌ ERROR</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}

echo "<div class='status-box status-success'>";
echo "<h2>🎯 VERIFICACIÓN</h2>";
echo "<p>Ahora ve a Pagos OXXO para ver pedidos con usuarios reales:</p>";
echo "<p><a href='admin/payments-oxxo.php' class='btn'>🏪 Ver Pagos OXXO</a></p>";
echo "<p><a href='check-real-users.php' class='btn'>👥 Ver Usuarios Creados</a></p>";
echo "</div>";
?>

