<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/user-management.php';

// Verificar autenticación y rol
requireAuth(['customer']);

$user = UserManager::getCurrentUser();
$pageTitle = 'Mi Cuenta';

// Obtener información del usuario completo
$db = getDB();
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
$userData = $stmt->fetch();

// Obtener pedidos del usuario
$stmt = $db->prepare("
    SELECT * FROM orders 
    WHERE user_id = ? OR customer_email = ?
    ORDER BY created_at DESC 
    LIMIT 10
");
$stmt->execute([$user['id'], $user['email']]);
$recentOrders = $stmt->fetchAll();

// Obtener estadísticas básicas
$stmt = $db->prepare("
    SELECT 
        COUNT(*) as total_orders,
        COALESCE(SUM(total_amount), 0) as total_spent,
        COUNT(CASE WHEN payment_status = 'paid' THEN 1 END) as completed_orders
    FROM orders 
    WHERE user_id = ? OR customer_email = ?
");
$stmt->execute([$_SESSION['user_id'], $_SESSION['user_email']]);
$stats = $stmt->fetch();

// Manejar actualización de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'Token de seguridad inválido';
    } else {
        $action = $_POST['action'];
        
        if ($action === 'update_profile') {
            $firstName = sanitizeInput($_POST['first_name']);
            $lastName = sanitizeInput($_POST['last_name']);
            $phone = sanitizeInput($_POST['phone']);
            $address = sanitizeInput($_POST['address']);
            $city = sanitizeInput($_POST['city']);
            $state = sanitizeInput($_POST['state']);
            $zipCode = sanitizeInput($_POST['zip_code']);
            
            $result = UserManager::updateProfile($user['id'], $firstName, $lastName, $phone, $address, $city, $state, $zipCode);
            
            if ($result['success']) {
                $success = $result['message'];
                // Actualizar datos del usuario actual
                $_SESSION['user_name'] = $firstName . ' ' . $lastName;
                header('Refresh: 2');
            } else {
                $error = $result['message'];
            }
        }
    }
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
        .customer-dashboard {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .welcome-avatar {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1rem;
        }
        
        .dashboard-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .section-header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 1.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            padding: 2rem;
        }
        
        .stat-card {
            text-align: center;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #007bff;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #6c757d;
            font-weight: bold;
        }
        
        .recent-orders {
            padding: 0;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            border-bottom: 1px solid #dee2e6;
            transition: background 0.3s;
        }
        
        .order-item:hover {
            background: #f8f9fa;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .order-number {
            font-weight: bold;
            color: #007bff;
        }
        
        .order-date {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .order-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #d1ecf1; color: #0c5460; }
        .status-shipped { background: #d4edda; color: #155724; }
        .status-delivered { background: #e2e3e5; color: #495057; }
        
        .order-total {
            font-weight: bold;
            color: #28a745;
        }
        
        .profile-form {
            padding: 2rem;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .form-group label {
            font-weight: bold;
            color: #495057;
        }
        
        .form-group input {
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #007bff;
        }
        
        .btn-update {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .btn-update:hover {
            transform: translateY(-2px);
        }
        
        .quick-actions {
            padding: 2rem;
            text-align: center;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .action-card {
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
        }
        
        .action-card:hover {
            background: #007bff;
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
        }
        
        .action-card i {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: inherit;
        }
        
        .error, .success {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        @media (max-width: 768px) {
            .order-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="customer-dashboard">
        <div class="dashboard-header">
            <div class="welcome-avatar">
                <i class="fas fa-user"></i>
            </div>
            <h1>Bienvenido, <?php echo htmlspecialchars($user['name']); ?></h1>
            <p><?php echo htmlspecialchars($user['email']); ?></p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_orders']; ?></div>
                <div class="stat-label">Pedidos Totales</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">$<?php echo number_format($stats['total_spent'], 0); ?></div>
                <div class="stat-label">Total Gastado</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['completed_orders']; ?></div>
                <div class="stat-label">Pedidos Completados</div>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2 class="section-header">
                <i class="fas fa-clipboard-list"></i> Pedidos Recientes
            </h2>
            <div class="recent-orders">
                <?php if (empty($recentOrders)): ?>
                    <div style="padding: 3rem; text-align: center; color: #6c757d;">
                        <i class="fas fa-shopping-cart" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h3>No tienes pedidos aún</h3>
                        <p>¡Empieza a comprar ahora!</p>
                        <a href="../products.php" class="btn" style="background: #007bff; color: white; padding: 1rem 2rem; border-radius: 8px; text-decoration: none;">
                            Ver Productos
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($recentOrders as $order): ?>
                        <div class="order-item">
                            <div class="order-info">
                                <div>
                                    <div class="order-number"><?php echo $order['order_number']; ?></div>
                                    <div class="order-date"><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></div>
                                </div>
                            </div>
                            <div class="order-status status-<?php echo $order['status']; ?>">
                                <?php 
                                $statusLabels = [
                                    'pending' => 'Pendiente',
                                    'processing' => 'Procesando',
                                    'shipped' => 'Enviado',
                                    'delivered' => 'Entregado',
                                    'cancelled' => 'Cancelado',
                                    'refunded' => 'Reembolsado'
                                ];
                                echo $statusLabels[$order['status']] ?? ucfirst($order['status']);
                                ?>
                            </div>
                            <div class="order-total"><?php echo formatPrice($order['total_amount']); ?></div>
                        </div>
                    <?php endforeach; ?>
                    <div style="padding: 1rem 2rem; text-align: center; background: #f8f9fa;">
                        <a href="../orders.php" style="color: #007bff; text-decoration: none;">
                            Ver Todos los Pedidos
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2 class="section-header">
                <i class="fas fa-user-edit"></i> Mi Perfil
            </h2>
            <div class="profile-form">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="first_name">Nombre</label>
                            <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($userData['first_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Apellido</label>
                            <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($userData['last_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Teléfono</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($userData['phone'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Dirección</label>
                        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($userData['address'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="city">Ciudad</label>
                            <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($userData['city'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="state">Estado</label>
                            <input type="text" id="state" name="state" value="<?php echo htmlspecialchars($userData['state'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="zip_code">Código Postal</label>
                            <input type="text" id="zip_code" name="zip_code" value="<?php echo htmlspecialchars($userData['zip_code'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-update">
                        <i class="fas fa-save"></i> Actualizar Perfil
                    </button>
                </form>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2 class="section-header">
                <i class="fas fa-bolt"></i> Acciones Rápidas
            </h2>
            <div class="quick-actions">
                <div class="actions-grid">
                    <a href="../products.php" class="action-card">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>Comprar</h3>
                        <p>Ver productos disponiblles</p>
                    </a>
                    <a href="../cart.php" class="action-card">
                        <i class="fas fa-cart-plus"></i>
                        <h3>Carrito</h3>
                        <p>Revisar tus productos</p>
                    </a>
                    <a href="../wishlist.php" class="action-card">
                        <i class="fas fa-heart"></i>
                        <h3>Lista de Deseos</h3>
                        <p>Productos favoritos</p>
                    </a>
                    <a href="logout.php" class="action-card">
                        <i class="fas fa-sign-out-alt"></i>
                        <h3>Cerrar Sesión</h3>
                        <p>Salir de tu cuenta</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
