<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/user-management.php';

// Verificar autenticación y rol
requireAuth(['employee']);

$user = UserManager::getCurrentUser();
$pageTitle = 'Panel de Empleado';

// Manejar acciones de empleado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'Token de seguridad inválido';
    } else {
        $action = $_POST['action'];
        
        if ($action === 'update_order_status') {
            $orderId = (int)$_POST['order_id'];
            $newStatus = sanitizeInput($_POST['new_status']);
            
            try {
                $db = getDB();
                $stmt = $db->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$newStatus, $orderId]);
                $success = 'Estado del pedido actualizado exitosamente';
            } catch (Exception $e) {
                $error = 'Error al actualizar el pedido: ' . $e->getMessage();
            }
        }
        
        if ($action === 'delete_order') {
            $orderId = (int)$_POST['order_id'];
            
            try {
                $db = getDB();
                
                // Iniciar transacción para eliminar en cascada
                $db->beginTransaction();
                
                // Primero eliminar items del pedido (por foreign key)
                $stmt = $db->prepare("DELETE FROM order_items WHERE order_id = ?");
                $stmt->execute([$orderId]);
                
                // Luego eliminar el pedido
                $stmt = $db->prepare("DELETE FROM orders WHERE id = ?");
                $stmt->execute([$orderId]);
                
                // Confirmar transacción
                $db->commit();
                $success = 'Pedido eliminado exitosamente';
            } catch (Exception $e) {
                // Rollback en caso de error
                $db->rollBack();
                $error = 'Error al eliminar el pedido: ' . $e->getMessage();
            }
        }
    }
}

// Obtener estadísticas para empleados
$db = getDB();

// Pedidos pendientes
$stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
$stmt->execute();
$pendingOrders = $stmt->fetchColumn();

// Pedidos procesando
$stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE status = 'processing'");
$stmt->execute();
$processingOrders = $stmt->fetchColumn();

// Ventas del día
$stmt = $db->prepare("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE DATE(created_at) = CURDATE() AND payment_status = 'paid'");
$stmt->execute();
$todaySales = $stmt->fetchColumn();

// Productos con poco stock
$stmt = $db->prepare("SELECT COUNT(*) FROM products WHERE stock < 10 AND status = 'active'");
$stmt->execute();
$lowStockProducts = $stmt->fetchColumn();

// Obtener pedidos recientes
$stmt = $db->prepare("
    SELECT o.*, u.first_name, u.last_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 20
");
$stmt->execute();
$recentOrders = $stmt->fetchAll();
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
        .employee-dashboard {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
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
            margin-bottom: 1rem;
        }
        
        .dashboard-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .section-header {
            background: linear-gradient(135deg, #6f42c1, #e83e8c);
            color: white;
            padding: 1.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
        
        .stat-card-1 { background: linear-gradient(135deg, #dc3545, #c82333); }
        .stat-card-2 { background: linear-gradient(135deg, #17a2b8, #138496); }
        .stat-card-3 { background: linear-gradient(135deg, #28a745, #1e7e34); }
        .stat-card-4 { background: linear-gradient(135deg, #ffc107, #e0a800); }
        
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
        
        .orders-table {
            padding: 0;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th {
            background: #f8f9fa;
            padding: 1rem;
            text-align: left;
            font-weight: bold;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        
        .table td {
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
        }
        
        .table tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            text-align: center;
            display: inline-block;
            min-width: 100px;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #d1ecf1; color: #0c5460; }
        .status-shipped { background: #d4edda; color: #155724; }
        .status-delivered { background: #e2e3e5; color: #495057; }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        
        .btn-primary { background: #007bff; color: white; }
        .btn-primary:hover { background: #0056b3; }
        
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #1e7e34; }
        
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-warning:hover { background: #e0a800; }
        
        .order-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .quick-actions {
            padding: 2rem;
            text-align: center;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .action-card {
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 10px;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s;
            border-left: 4px solid #6f42c1;
        }
        
        .action-card:hover {
            background: #6f42c1;
            color: white;
            text-decoration: none;
            transform: translateY(-5px);
        }
        
        .action-card i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: inherit;
        }
        
        .error, .success {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .order-actions {
                flex-direction: column;
            }
            
            .table {
                font-size: 0.9rem;
            }
            
            .table th, .table td {
                padding: 0.5rem;
            }
        }
        
        /* Estilos para el modal de eliminación */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 2rem;
            border-radius: 12px;
            width: 80%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .modal-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .modal-header i {
            font-size: 4rem;
            color: #dc3545;
            margin-bottom: 1rem;
        }
        
        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .modal-content {
                width: 95%;
                margin: 20% auto;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="employee-dashboard">
        <div class="dashboard-header">
            <div class="welcome-avatar">
                <i class="fas fa-user-tie"></i>
            </div>
            <h1>Dashboard de Empleado</h1>
            <p>Bienvenido, <?php echo htmlspecialchars($user['name']); ?></p>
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
            <div class="stat-card stat-card-1">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-number"><?php echo $pendingOrders; ?></div>
                <div class="stat-label">Pedidos Pendientes</div>
            </div>
            
            <div class="stat-card stat-card-2">
                <div class="stat-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <div class="stat-number"><?php echo $processingOrders; ?></div>
                <div class="stat-label">En Procesamiento</div>
            </div>
            
            <div class="stat-card stat-card-3">
                <div class="stat-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-number">$<?php echo number_format($todaySales, 0); ?></div>
                <div class="stat-label">Ventas Hoy</div>
            </div>
            
            <div class="stat-card stat-card-4">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-number"><?php echo $lowStockProducts; ?></div>
                <div class="stat-label">Bajo Stock</div>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2 class="section-header">
                <i class="fas fa-clipboard-list"></i> Gestión de Pedidos
            </h2>
            <div class="orders-table">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>
                                    <strong><?php echo $order['order_number']; ?></strong><br>
                                    <small><?php echo $order['customer_email']; ?></small>
                                </td>
                                <td>
                                    <?php if ($order['first_name']): ?>
                                        <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?>
                                    <?php else: ?>
                                        <?php echo htmlspecialchars($order['customer_name']); ?>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php 
                                        $statusLabels = [
                                            'pending' => 'Pendiente',
                                            'processing' => 'Procesando',
                                            'shipped' => 'Enviado',
                                            'delivered' => 'Entregado',
                                            'cancelled' => 'Cancelado'
                                        ];
                                        echo $statusLabels[$order['status']] ?? ucfirst($order['status']);
                                        ?>
                                    </span>
                                </td>
                                <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                                <td>
                                    <div class="order-actions">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                            <input type="hidden" name="action" value="update_order_status">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <select name="new_status" onchange="this.form.submit()" class="btn-sm">
                                                <option value="">Cambiar...</option>
                                                <option value="processing" <?php echo $order['status'] === 'processing' ? 'disabled' : ''; ?>>
                                                    Marcar como Procesando
                                                </option>
                                                <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'disabled' : ''; ?>>
                                                    Marcar como Enviado
                                                </option>
                                                <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'disabled' : ''; ?>>
                                                    Marcar como Entregado
                                                </option>
                                            </select>
                                        </form>
                                        <a href="../order-details.php?id=<?php echo $order['id']; ?>" class="btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                        
                                        <button onclick="deleteOrder(<?php echo $order['id']; ?>,'<?php echo htmlspecialchars($order['order_number']); ?>')" class="btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2 class="section-header">
                <i class="fas fa-tools"></i> Herramientas de Trabajo
            </h2>
            <div class="quick-actions">
                <div class="actions-grid">
                    <a href="../products.php" class="action-card">
                        <i class="fas fa-box"></i>
                        <h3>Productos</h3>
                        <p>Ver catálogo completo</p>
                    </a>
                    
                    <a href="../admin/payments.php" class="action-card">
                        <i class="fas fa-university"></i>
                        <h3>Pagos</h3>
                        <p>Gestionar pagos pendientes</p>
                    </a>
                    
                    <a href="customers.php" class="action-card">
                        <i class="fas fa-users"></i>
                        <h3>Clientes</h3>
                        <p>Ver clientes registrados</p>
                    </a>
                    
                    <a href="reports.php" class="action-card">
                        <i class="fas fa-chart-bar"></i>
                        <h3>Reportes</h3>
                        <p>Ventas y estadísticas</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal de confirmación para eliminar pedidos -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Confirmar Eliminación</h3>
            </div>
            <div>
                <p><strong>¿Estás seguro de que quieres eliminar el pedido <span id="orderNumber"></span>?</strong></p>
                <p style="color: #dc3545;">⚠️ Esta acción es irreversible y eliminará:</p>
                <ul style="color: #dc3545;">
                    <li>El pedido junto con todos sus items</li>
                    <li>El historial de este pedido</li>
                    <li>Todos los datos asociados</li>
                </ul>
            </div>
            <div class="modal-buttons">
                <button onclick="closeModal()" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="action" value="delete_order">
                    <input type="hidden" name="order_id" id="orderId" value="">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Sí, Eliminar Pedido
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        let modal = document.getElementById('deleteModal');
        
        function deleteOrder(orderId, orderNumber) {
            document.getElementById('orderId').value = orderId;
            document.getElementById('orderNumber').textContent = orderNumber;
            modal.style.display = 'block';
        }
        
        function closeModal() {
            modal.style.display = 'none';
        }
        
        // Cerrar modal al hacer click fuera de él
        window.onclick = function(event) {
            if (event.target === modal) {
                closeModal();
            }
        }
        
        // Cerrar modal con tecla ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && modal.style.display === 'block') {
                closeModal();
            }
        });
    </script>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
