<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();

// Verificar sesión de administrador
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Carritos de Todos los Usuarios';

try {
    $db = getDB();
    
    // Obtener usuarios con pedidos recientes
    $stmt = $db->prepare("
        SELECT DISTINCT u.id, u.first_name, u.last_name, u.email,
               COUNT(o.id) as order_count,
               MAX(o.created_at) as last_order_date,
               SUM(o.total_amount) as total_spent
        FROM users u
        LEFT JOIN orders o ON u.id = o.user_id
        WHERE u.role = 'customer'
        GROUP BY u.id
        HAVING order_count > 0
        ORDER BY last_order_date DESC
    ");
    $stmt->execute();
    $usersWithOrders = $stmt->fetchAll();
    
    // Obtener últimos pedidos para mostrar actividad reciente
    $stmt = $db->prepare("
        SELECT o.*, u.first_name, u.last_name
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC
        LIMIT 10
    ");
    $stmt->execute();
    $recentOrders = $stmt->fetchAll();

} catch (Exception $e) {
    header('Location: dashboard.php?error=Error al cargar datos: ' . urlencode($e->getMessage()));
    exit;
}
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
        .admin-page { padding: 2rem; max-width: 1400px; margin: 0 auto; }
        .users-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 1.5rem; margin: 2rem 0; }
        .user-card { background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .user-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem; }
        .user-avatar { width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; }
        .user-info h3 { margin: 0; color: #333; }
        .user-email { color: #666; font-size: 0.9rem; }
        .stats-row { display: flex; justify-content: space-between; margin: 1rem 0; padding: 0.5rem 0; border-top: 1px solid #eee; }
        .stat-label { color: #666; font-size: 0.9rem; }
        .stat-value { font-weight: bold; color: #28a745; }
        .action-buttons { display: flex; gap: 0.5rem; margin-top: 1rem; }
        .btn-cart { background: #28a745; color: white; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-size: 0.9rem; }
        .btn-orders { background: #007bff; color: white; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-size: 0.9rem; }
        .recent-section { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin: 2rem 0; }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-page">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-shopping-cart"></i>
                Carritos de Usuarios
            </h1>
            <p>Gestiona y revisa los carritos y pedidos de todos los clientes</p>
        </div>
        
        <div class="recent-section">
            <h2><i class="fas fa-clock"></i> Actividad Reciente</h2>
            <p>Últimos 10 pedidos registrados en el sistema:</p>
            
            <div style="display: grid; gap: 1rem; margin-top: 1rem;">
                <?php foreach ($recentOrders as $order): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                    <div>
                        <strong><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></strong>
                        <span style="color: #666;">- <?php echo htmlspecialchars($order['order_number']); ?></span>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-weight: bold; color: #28a745;">$<?php echo number_format($order['total_amount'], 2); ?></div>
                        <small style="color: #666;"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="users-grid">
            <?php foreach ($usersWithOrders as $user): ?>
                <div class="user-card">
                    <div class="user-header">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($user['first_name'], 0, 1)); ?>
                        </div>
                        <div class="user-info">
                            <h3><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h3>
                            <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                        </div>
                    </div>
                    
                    <div class="stats-row">
                        <span class="stat-label">Pedidos realizados:</span>
                        <span class="stat-value"><?php echo $user['order_count']; ?></span>
                    </div>
                    
                    <div class="stats-row">
                        <span class="stat-label">Total gastado:</span>
                        <span class="stat-value">$<?php echo number_format($user['total_spent'], 2); ?></span>
                    </div>
                    
                    <div class="stats-row">
                        <span class="stat-label">Último pedido:</span>
                        <span style="font-size: 0.9rem;"><?php echo date('d/m/Y', strtotime($user['last_order_date'])); ?></span>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="view-user-cart.php?user_id=<?php echo $user['id']; ?>" class="btn-cart">
                            <i class="fas fa-shopping-cart"></i>
                            Ver Carrito
                        </a>
                        
                        <a href="orders.php?user_id=<?php echo $user['id']; ?>" class="btn-orders">
                            <i class="fas fa-list"></i>
                            Ver Pedidos
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($usersWithOrders)): ?>
            <div style="text-align: center; padding: 3rem; color: #6c757d;">
                <i class="fas fa-users" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                <h3>No hay usuarios con pedidos</h3>
                <p>Los usuarios que realicen pedidos aparecerán aquí</p>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 3rem; text-align: center;">
            <a href="payments-oxxo.php" style="background: #6c757d; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 6px;">
                <i class="fas fa-arrow-left"></i>
                Volver a Pagos OXXO
            </a>
        </div>
    </div>
</body>
</html>





