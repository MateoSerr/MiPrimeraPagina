<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/user-management.php';

// Verificar autenticación y rol
requireAuth(['employee', 'admin']);

$user = UserManager::getCurrentUser();
$pageTitle = 'Reportes Empleado';

// Parámetros de filtro (por defecto último mes)
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

$db = getDB();

// Estadísticas del período
$stmt = $db->prepare("
    SELECT 
        COUNT(*) as total_orders,
        COALESCE(SUM(total_amount), 0) as total_revenue,
        AVG(total_amount) as avg_order_value,
        COUNT(CASE WHEN payment_status = 'paid' THEN 1 END) as paid_orders
    FROM orders 
    WHERE DATE(created_at) BETWEEN ? AND ?
");
$stmt->execute([$startDate, $endDate]);
$stats = $stmt->fetch();

// Pedidos por día
$stmt = $db->prepare("
    SELECT 
        DATE(created_at) as order_date,
        COUNT(*) as orders_count,
        SUM(total_amount) as daily_revenue
    FROM orders 
    WHERE DATE(created_at) BETWEEN ? AND ?
    GROUP BY DATE(created_at)
    ORDER BY order_date DESC
");
$stmt->execute([$startDate, $endDate]);
$dailyOrders = $stmt->fetchAll();

// Top productos vendidos
$stmt = $db->prepare("
    SELECT 
        oi.product_name,
        SUM(oi.quantity) as total_sold,
        SUM(oi.total_price) as revenue,
        oi.product_price as avg_price
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY oi.product_id, oi.product_name
    ORDER BY total_sold DESC
    LIMIT 10
");
$stmt->execute([$startDate, $endDate]);
$topProducts = $stmt->fetchAll();

// Pedidos por estado
$stmt = $db->prepare("
    SELECT 
        status,
        COUNT(*) as count,
        SUM(total_amount) as revenue
    FROM orders 
    WHERE DATE(created_at) BETWEEN ? AND ?
    GROUP BY status
    ORDER BY count DESC
");
$stmt->execute([$startDate, $endDate]);
$ordersByStatus = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .reports-dashboard {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, #17a2b8, #138496);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }
        
        .dashboard-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .section-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 1.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-form {
            padding: 2rem;
            border-bottom: 1px solid #dee2e6;
        }
        
        .filter-row {
            display: grid;
            grid-template-columns: auto auto 1fr auto;
            gap: 1rem;
            align-items: center;
        }
        
        .filter-row input, .filter-row button {
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
        }
        
        .filter-row input:focus, .filter-row button:focus {
            outline: none;
            border-color: #007bff;
        }
        
        .btn-filter {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-filter:hover {
            background: #0056b3;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
        }
        
        .stat-card {
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.1);
            z-index: 1;
        }
        
        .stat-card > * {
            position: relative;
            z-index: 2;
        }
        
        .stat-card-1 { background: linear-gradient(135deg, #28a745, #1e7e34); }
        .stat-card-2 { background: linear-gradient(135deg, #007bff, #0056b3); }
        .stat-card-3 { background: linear-gradient(135deg, #ffc107, #e0a800); }
        .stat-card-4 { background: linear-gradient(135deg, #17a2b8, #138496); }
        
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 1.1rem;
            font-weight: bold;
        }
        
        .reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            padding: 2rem;
        }
        
        .report-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            border-left: 4px solid #17a2b8;
        }
        
        .report-card h3 {
            margin:<｜tool▁calls▁begin｜> 0 1rem 0;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .report-card h3 i {
            color: #17a2b8;
        }
        
        .daily-orders {
            max-height: 300px;
            overflow-y: auto;
        }
        
        .daily-order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            background: white;
            border-radius: 5px;
            margin-bottom: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .product-stat {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            background: white;
            border-radius: 5px;
            margin-bottom: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .back-nav {
            margin-bottom: 2rem;
        }
        
        .back-nav a {
            color: #007bff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s;
        }
        
        .back-nav a:hover {
            color: #0056b3;
        }
        
        @media (max-width: 768px) {
            .filter-row {
                grid-template-columns: 1fr;
            }
            
            .reports-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="reports-dashboard">
        <div class="back-nav">
            <a href="dashboard.php">
                <i class="fas fa-arrow-left"></i>
                Volver al Dashboard
            </a>
        </div>
        
        <div class="dashboard-header">
            <h1><i class="fas fa-chart-bar"></i> Reportes y Análisis</h1>
            <p>Análisis de ventas y rendimiento del período seleccionado</p>
        </div>
        
        <div class="dashboard-section">
            <div class="filter-form">
                <form method="GET" class="filter-row">
                    <label>Desde:</label>
                    <input type="date" name="start_date" value="<?php echo $startDate; ?>">
                    <label>Hasta:</label>
                    <input type="date" name="end_date" value="<?php echo $endDate; ?>">
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter"></i> Filtrar
                    </button>
                </form>
            </div>
            
            <h2 class="section-header">
                <i class="fas fa-chart-line"></i> Estadísticas del Período
            </h2>
            
            <div class="stats-grid">
                <div class="stat-card stat-card-1">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['total_orders']; ?></div>
                    <div class="stat-label">Pedidos Total</div>
                </div>
                
                <div class="stat-card stat-card-2">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-number">$<?php echo number_format($stats['total_revenue'], 0); ?></div>
                    <div class="stat-label">Ingresos Totales</div>
                </div>
                
                <div class="stat-card stat-card-3">
                    <div class="stat-icon">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <div class="stat-number">$<?php echo number_format($stats['avg_order_value'], 0); ?></div>
                    <div class="stat-label">Valor Promedio</div>
                </div>
                
                <div class="stat-card stat-card-4">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['paid_orders']; ?></div>
                    <div class="stat-label">Pedidos Pagados</div>
                </div>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2 class="section-header">
                <i class="fas fa-chart-pie"></i> Análisis Detallado
            </h2>
            
            <div class="reports-grid">
                <div class="report-card">
                    <h3><i class="fas fa-calendar-day"></i> Pedidos por Día</h3>
                    <div class="daily-orders">
                        <?php foreach ($dailyOrders as $day): ?>
                            <div class="daily-order-item">
                                <div>
                                    <strong><?php echo date('d/m/Y', strtotime($day['order_date'])); ?></strong>
                                    <div style="color: #6c757d; font-size: 0.9rem;">
                                        <?php echo $day['orders_count']; ?> pedidos
                                    </div>
                                </div>
                                <div style="font-weight: bold; color: #28a745;">
                                    $<?php echo number_format($day['daily_revenue'], 0); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="report-card">
                    <h3><i class="fas fa-box"></i> Top Productos</h3>
                    <?php foreach ($topProducts as $product): ?>
                        <div class="product-stat">
                            <div>
                                <strong><?php echo htmlspecialchars($product['product_name']); ?></strong>
                                <div style="color: #6c757d; font-size: 0.9rem;">
                                    <?php echo $product['total_sold']; ?> vendidos
                                </div>
                            </div>
                            <div style="font-weight: bold; color: #007bff;">
                                $<?php echo number_format($product['revenue'], 0); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="report-card">
                    <h3><i class="fas fa-check-square"></i> Por Estado de Pedido</h3>
                    <?php foreach ($ordersByStatus as $status): ?>
                        <div class="product-stat">
                            <div>
                                <strong><?php echo ucfirst($status['status']); ?></strong>
                            </div>
                            <div>
                                <?php echo $status['count']; ?> pedidos
                                <br>
                                <span style="font-size: 0.9rem; color: #28a745;">
                                    $<?php echo number_format($status['revenue'], 0); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
