<?php
require_once '../config/session.php';
require_once '../config/database.php';

session_start();

// Verificar si el usuario es admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Gestión de Pedidos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - Panel Admin'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .admin-container { max-width: 1400px; margin: 2rem auto; padding: 0 2rem; }
        .admin-card { background: white; border-radius: 10px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn { padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; margin: 0.25rem; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-warning { background: #ffc107; color: black; }
        .btn-info { background: #17a2b8; color: white; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 2rem 0; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1.5rem; border-radius: 10px; text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        .status-badge { padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-processing { background: #cce5ff; color: #004085; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .payment-badge { padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
        .payment-pending { background: #fff3cd; color: #856404; }
        .payment-paid { background: #d4edda; color: #155724; }
        .order-filters { background: white; padding: 1rem; border-radius: 8px; margin: 1rem 0; border: 1px solid #dee2e6; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-card">
            <h1><i class="fas fa-shopping-cart"></i> Gestión de Pedidos</h1>
            <p>Ver y administrar órdenes del sistema</p>
            
            <nav style="margin: 1rem 0;">
                <a href="dashboard.php" class="btn btn-info"><i class="fas fa-home"></i> Panel Principal</a>
                <a href="#orders-table" class="btn btn-primary"><i class="fas fa-list"></i> Ver Pedidos</a>
                <a href="#statistics" class="btn btn-success"><i class="fas fa-chart-bar"></i> Estadísticas</a>
            </nav>
        </div>

        <?php
        try {
            $db = getDB();
            
            // Estadísticas rápidas
            echo "<div class='stats-grid'>";
            
            $totalOrders = $db->query("SELECT COUNT(*) as total FROM orders")->fetchColumn();
            $pendingOrders = $db->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'")->fetchColumn();
            $completedOrders = $db->query("SELECT COUNT(*) as total FROM orders WHERE status = 'completed'")->fetchColumn();
            $totalRevenue = $db->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status = 'completed'")->fetchColumn();
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$totalOrders}</div>";
            echo "<div>Total Pedidos</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$pendingOrders}</div>";
            echo "<div>Pendientes</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$completedOrders}</div>";
            echo "<div>Completados</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>$" . number_format($totalRevenue, 0) . "</div>";
            echo "<div>Ingresos Totales</div>";
            echo "</div>";
            
            echo "</div>";
            
            // Filtros
            echo "<div class='admin-card'>";
            echo "<h2><i class='fas fa-filter'></i> Filtros</h2>";
            echo "<div class='order-filters'>";
            echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;'>";
            echo "<select id='status-filter' onchange='filterOrders()'>";
            echo "<option value=''>Todos los Estados</option>";
            echo "<option value='pending'>Pendientes</option>";
            echo "<option value='processing'>Procesando</option>";
            echo "<option value='completed'>Completados</option>";
            echo "<option value='cancelled'>Cancelados</option>";
            echo "</select>";
            
            echo "<select id='payment-filter' onchange='filterOrders()'>";
            echo "<option value=''>Todos los Pagos</option>";
            echo "<option value='pending'>Pago Pendiente</option>";
            echo "<option value='paid'>Pagado</option>";
            echo "</select>";
            
            echo "<input type='date' id='date-filter' onchange='filterOrders()' placeholder='Filtrar por fecha'>";
            echo "<button class='btn btn-info' onclick='resetFilters()'><i class='fas fa-times'></i> Limpiar Filtros</button>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
            
            // Lista de pedidos
            echo "<div class='admin-card' id='orders-table'>";
            echo "<h2><i class='fas fa-list'></i> Lista de Pedidos</h2>";
            
            $orders = $db->query("
                SELECT o.*, CONCAT(u.first_name, ' ', u.last_name) as username, u.email,
                       COUNT(oi.id) as item_count,
                       GROUP_CONCAT(p.name) as product_names
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                LEFT JOIN order_items oi ON o.id = oi.order_id
                LEFT JOIN products p ON oi.product_id = p.id
                GROUP BY o.id 
                ORDER BY o.created_at DESC
            ")->fetchAll();
            
            if (count($orders) > 0) {
                echo "<div class='table-responsive'>";
                echo "<table id='ordersTable'>";
                echo "<thead>";
                echo "<tr><th>ID</th><th>Cliente</th><th>Productos</th><th>Cantidad</th><th>Total</th><th>Estado</th><th>Pago</th><th>Fecha</th><th>Acciones</th></tr>";
                echo "</thead>";
                echo "<tbody>";
                
                foreach ($orders as $order) {
                    echo "<tr>";
                    echo "<td>#{$order['id']}</td>";
                    echo "<td>";
                    echo "<strong>{$order['username']}</strong><br>";
                    echo "<small>{$order['email']}</small>";
                    echo "</td>";
                    
                    echo "<td>";
                    $productNames = explode(',', $order['product_names']);
                    $uniqueProducts = array_unique($productNames);
                    echo "<span title='" . implode(', ', $uniqueProducts) . "'>";
                    echo count($uniqueProducts) . " productos";
                    echo "</span>";
                    echo "</td>";
                    
                    echo "<td>{$order['item_count']} items</td>";
                    echo "<td>$" . number_format($order['total_amount'], 2) . "</td>";
                    
                    // Estado del pedido
                    $statusClass = 'status-' . $order['status'];
                    $statusText = ucfirst($order['status']);
                    if ($order['status'] === 'pending') $statusText = 'Pendiente';
                    if ($order['status'] === 'completed') $statusText = 'Completado';
                    if ($order['status'] === 'cancelled') $statusText = 'Cancelado';
                    echo "<td><span class='status-badge {$statusClass}'>{$statusText}</span></td>";
                    
                    // Estado del pago
                    $paymentClass = 'payment-' . $order['payment_status'];
                    $paymentText = ucfirst($order['payment_status']);
                    if ($order['payment_status'] === 'pending') $paymentText = 'Pendiente';
                    if ($order['payment_status'] === 'paid') $paymentText = 'Pagado';
                    echo "<td><span class=='payment-badge {$paymentClass}'>{$paymentText}</span></td>";
                    
                    echo "<td>" . date('d/m/Y H:i', strtotime($order['created_at'])) . "</td>";
                    
                    echo "<td>";
                    echo "<button class='btn btn-info' onclick='viewOrder({$order['id']})' title='Ver Detalles'><i class='fas fa-eye'></i></button>";
                    echo "<button class='btn btn-success' onclick='updateStatus({$order['id']}, \"completed\")' title='Marcar Completo'><i class='fas fa-check'></i></button>";
                    echo "<button class='btn btn-warning' onclick='updateStatus({$order['id']}, \"processing\")' title='Procesando'><i class='fas fa-cog'></i></button>";
                    echo "<button class='btn btn-danger' onclick='updateStatus({$order['id']}, \"cancelled\")' title='Cancelar'><i class='fas fa-times'></i></button>";
                    echo "</td>";
                    echo "</tr>";
                }
                
                echo "</tbody>";
                echo "</table>";
                echo "</div>";
            } else {
                echo "<p>No hay pedidos registrados.</p>";
            }
            
            echo "</div>";
            
        } catch (Exception $e) {
            echo "<div class='admin-card'>";
            echo "<h2>❌ Error</h2>";
            echo "<p>{$e->getMessage()}</p>";
            echo "</div>";
        }
        ?>
        
        <!-- Modal para ver detalles del pedido -->
        <div class="modal" id="orderModal" style="display: none;">
            <div class="modal-content" style="background: white; padding: 2rem; border-radius: 10px; max-width: 600px; margin: 2rem auto;">
                <h3>Detalles del Pedido</h3>
                <div id="orderDetails">Cargando...</div>
                <button class="btn btn-secondary" onclick="closeOrderModal()">Cerrar</button>
            </div>
        </div>
    </div>

    <script>
        function viewOrder(orderId) {
            fetch(`order-details.php?id=${orderId}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('orderDetails').innerHTML = html;
                document.getElementById('orderModal').style.display = 'block';
            });
        }
        
        function closeOrderModal() {
            document.getElementById('orderModal').style.display = 'none';
        }
        
        function updateStatus(orderId, newStatus) {
            const statusNames = {
                'pending': 'Pendiente',
                'processing': 'Procesando',
                'completed': 'Completado',
                'cancelled': 'Cancelado'
            };
            
            if (confirm(`¿Cambiar estado a "${statusNames[newStatus]}"?`)) {
                fetch('update-order-status.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({order_id: orderId, status: newStatus})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Estado actualizado correctamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
        
        function filterOrders() {
            const statusFilter = document.getElementById('status-filter').value;
            const paymentFilter = document.getElementById('payment-filter').value;
            const dateFilter = document.getElementById('date-filter').value;
            
            const table = document.getElementById('ordersTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const statusCell = row.cells[5];
                const paymentCell = row.cells[6];
                const dateCell = row.cells[7];
                
                let showRow = true;
                
                if (statusFilter && !statusCell.textContent.toLowerCase().includes(statusFilter)) {
                    showRow = false;
                }
                
                if (paymentFilter && !paymentCell.textContent.toLowerCase().includes(paymentFilter)) {
                    showRow = false;
                }
                
                if (dateFilter) {
                    const rowDate = new Date(dateCell.textContent.split(' ')[0].split('/').reverse().join('-'));
                    const filterDate = new Date(dateFilter);
                    if (rowDate.toDateString() !== filterDate.toDateString()) {
                        showRow = false;
                    }
                }
                
                row.style.display = showRow ? '' : 'none';
            }
        }
        
        function resetFilters() {
            document.getElementById('status-filter').value = '';
            document.getElementById('payment-filter').value = '';
            document.getElementById('date-filter').value = '';
            filterOrders();
        }
    </script>
</body>
</html>
