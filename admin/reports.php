<?php
require_once '../config/session.php';
require_once '../config/database.php';

session_start();

// Verificar si el usuario es admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Reportes';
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
        .admin-container { max-width: 1200px; margin: 2rem auto; padding: 0 2rem; }
        .admin-card { background: white; border-radius: 10px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin: 2rem 0; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1.5rem; border-radius: 10px; text-align: center; }
        .stat-number { font-size: 2.5rem; font-weight: bold; margin-bottom: 0.5rem; }
        .chart-container { background: white; padding: 1rem; border-radius: 8px; margin: 1rem 0; }
        .report-section { border-top: 2px solid #eee; margin-top: 2rem; padding-top: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        .btn { padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; margin: 0.25rem; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-info { background: #17a2b8; color: white; }
        .revenue { color: #28a745; font-weight: bold; }
        .pending { color: #ffc107; font-weight: bold; }
        .completed { color: #28a745; font-weight: bold; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-card">
            <h1><i class="fas fa-chart-line"></i> Reportes y Análisis</h1>
            <p>Análisis y estadísticas del negocio</p>
            
            <nav style="margin: 1rem 0;">
                <a href="dashboard.php" class="btn btn-info"><i class="fas fa-home"></i> Panel Principal</a>
                <a href="#sales-report" class="btn btn-success"><i class="fas fa-chart-bar"></i> Ventas</a>
                <a href="#products-report" class="btn btn-primary"><i class="fas fa-box"></i> Productos</a>
                <a href="#download-report" class="btn btn-info"><i class="fas fa-download"></i> Exportar</a>
            </nav>
        </div>

        <?php
        try {
            $db = getDB();
            
            // Estadísticas principales
            echo "<div class='stats-grid'>";
            
            // Ventas totales
            $totalSales = $db->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed'")->fetchColumn();
            $totalSales = $totalSales ?: 0;
            
            // Pedidos por estado
            $pendingOrders = $db->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'")->fetchColumn();
            $completedOrders = $db->query("SELECT COUNT(*) as total FROM orders WHERE status = 'completed'")->fetchColumn();
            $totalOrders = $db->query("SELECT COUNT(*) as total FROM orders")->fetchColumn();
            
            // Productos más vendidos
            $topProduct = $db->query("SELECT COUNT(*) as sells FROM order_items")->fetchColumn();
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>$" . number_format($totalSales, 2) . "</div>";
            echo "<div>Ventas Total</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$totalOrders}</div>";
            echo "<div>Total Pedidos</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$completedOrders}</div>";
            echo "<div>Pedidos Completados</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$pendingOrders}</div>";
            echo "<div>Pendientes</div>";
            echo "</div>";
            
            echo "</div>";
            
            // Reporte de pedidos recientes
            echo "<div class='admin-card'>";
            echo "<h2><i class='fas fa-shopping-cart'></i> Pedidos Recientes</h2>";
            echo "<div class='report-section'>";
            
            $recentOrders = $db->query("SELECT o.*, CONCAT(u.first_name, ' ', u.last_name) as username FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 10")->fetchAll();
            
            if (count($recentOrders) > 0) {
                echo "<table>";
                echo "<thead>";
                echo "<tr><th>ID</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Fecha</th><th>Método Pago</th></tr>";
                echo "</thead>";
                echo "<tbody>";
                
                foreach ($recentOrders as $order) {
                    echo "<tr>";
                    echo "<td>#{$order['id']}</td>";
                    echo "<td>{$order['username']}</td>";
                    echo "<td>$" . number_format($order['total_amount'], 2) . "</td>";
                    
                    $statusClass = $order['status'] === 'completed' ? 'completed' : 'pending';
                    $statusText = $order['status'] === 'completed' ? 'Completado' : 'Pendiente';
                    echo "<td class='{$statusClass}'>{$statusText}</td>";
                    
                    echo "<td>" . date('d/m/Y H:i', strtotime($order['created_at'])) . "</td>";
                    echo "<td>{$order['payment_method']}</td>";
                    echo "</tr>";
                }
                
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p>No hay pedidos registrados.</p>";
            }
            
            echo "</div>";
            echo "</div>";
            
            // Reporte de productos más vendidos
            echo "<div class='admin-card' id='products-report'>";
            echo "<h2><i class='fas fa-star'></i> Productos Más Vendidos</h2>";
            echo "<div class='report-section'>";
            
            $topProducts = $db->query("
                SELECT p.name, COUNT(oi.product_id) as sells, SUM(oi.quantity) as total_quantity
                FROM products p 
                LEFT JOIN order_items oi ON p.id = oi.product_id 
                LEFT JOIN orders o ON oi.order_id = o.id 
                WHERE o.status = 'completed'
                GROUP BY p.id 
                ORDER BY sells DESC 
                LIMIT 10
            ")->fetchAll();
            
            if (count($topProducts) > 0) {
                echo "<table>";
                echo "<thead>";
                echo "<tr><th>Producto</th><th>Veces Vendido</th><th>Cantidad Total</th><th>Rendimiento</th></tr>";
                echo "</thead>";
                echo "<tbody>";
                
                foreach ($topProducts as $product) {
                    $quantity = $product['total_quantity'] ?: 0;
                    $sells = $product['sells'] ?: 0;
                    $performance = $sells > 0 ? round(($quantity / $sells), 2) : 0;
                    
                    echo "<tr>";
                    echo "<td><strong>{$product['name']}</strong></td>";
                    echo "<td>{$sells} veces</td>";
                    echo "<td>{$quantity} unidades</td>";
                    echo "<td>📈 Promedio: {$performance}</td>";
                    echo "</tr>";
                }
                
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p>No hay datos de productos vendidos aún.</p>";
            }
            
            echo "</div>";
            echo "</div>";
            
            // Resumen de usuarios
            echo "<div class='admin-card'>";
            echo "<h2><i class='fas fa-users'></i> Resumen de Usuarios</h2>";
            echo "<div class='report-section'>";
            
            $userCounts = $db->query("SELECT role, COUNT(*) as total FROM users GROUP BY role")->fetchAll();
            
            if (count($userCounts) > 0) {
                echo "<table>";
                echo "<thead>";
                echo "<tr><th>Rol</th><th>Cantidad</th><th>Porcentaje</th></tr>";
                echo "</thead>";
                echo "<tbody>";
                
                $totalUsers = array_sum(array_column($userCounts, 'total'));
                
                foreach ($userCounts as $role) {
                    $percentage = $totalUsers > 0 ? round(($role['total'] / $totalUsers) * 100, 1) : 0;
                    $roleName = ucfirst($role['role']);
                    
                    echo "<tr>";
                    echo "<td>{$roleName}</td>";
                    echo "<td>{$role['total']}</td>";
                    echo "<td>{$percentage}%</td>";
                    echo "</tr>";
                }
                
                echo "</tbody>";
                echo "</table>";
            }
            
            echo "</div>";
            echo "</div>";
            
            // Métricas diarias
            echo "<div class='admin-card' id='sales-report'>";
            echo "<h2><i class='fas fa-calendar'></i> Ventas de Últimos 7 Días</h2>";
            echo "<div class='report-section'>";
            
            $dailySales = $db->query("
                SELECT DATE(created_at) as date, COUNT(*) as orders, SUM(total_amount) as revenue 
                FROM orders 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
                AND status = 'completed'
                GROUP BY DATE(created_at) 
                ORDER BY date DESC
            ")->fetchAll();
            
            if (count($dailySales) > 0) {
                echo "<table>";
                echo "<thead>";
                echo "<tr><th>Fecha</th><th>Pedidos</th><th>Ingresos</th><th>Promedio</th></tr>";
                echo "</thead>";
                echo "<tbody>";
                
                foreach ($dailySales as $day) {
                    $avgOrder = $day['orders'] > 0 ? round($day['revenue'] / $day['orders'], 2) : 0;
                    
                    echo "<tr>";
                    echo "<td>" . date('d/m/Y', strtotime($day['date'])) . "</td>";
                    echo "<td>{$day['orders']}</td>";
                    echo "<td class='revenue'>$" . number_format($day['revenue'], 2) . "</td>";
                    echo "<td>$" . number_format($avgOrder, 2) . "</td>";
                    echo "</tr>";
                }
                
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p>No hay ventas en los últimos 7 días.</p>";
            }
            
            echo "</div>";
            echo "</div>";
            
        } catch (Exception $e) {
            echo "<div class='admin-card'>";
            echo "<h2>❌ Error</h2>";
            echo "<p>{$e->getMessage()}</p>";
            echo "</div>";
        }
        ?>
        
        <!-- Área de exportación -->
        <div class="admin-card" id="download-report">
            <h2><i class="fas fa-download"></i> Exportar Reportes</h2>
            <div style="margin-top: 1rem;">
                <p>Exporta los datos en diferentes formatos:</p>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem;">
                    <button class="btn btn-success" onclick="exportReport('sales')">
                        <i class="fas fa-file-excel"></i> Ventas Excel
                    </button>
                    <button class="btn btn-primary" onclick="exportReport('products')">
                        <i class="fas fa-file-csv"></i> Productos CSV
                    </button>
                    <button class="btn btn-info" onclick="exportReport('orders')">
                        <i class="fas fa-file-pdf"></i> Pedidos PDF
                    </button>
                    <button class="btn btn-warning" onclick="exportReport('users')">
                        <i class="fas fa-file-alt"></i> Usuarios TXT
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function exportReport(type) {
            // Simular exportación
            switch(type) {
                case 'sales':
                    alert('Generando reporte de ventas en Excel...\nFuncionalidad en desarrollo.');
                    break;
                case 'products':
                    alert('Generando reporte de productos en CSV...\nFuncionalidad en desarrollo.');
                    break;
                case 'orders':
                    alert('Generando reporte de pedidos en PDF...\nFuncionalidad en desarrollo.');
                    break;
                case 'users':
                    alert('Generando reporte de usuarios en TXT...\nFuncionalidad en desarrollo.');
                    break;
            }
        }
    </script>
</body>
</html>
