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

$pageTitle = 'Gestión de Pagos OXXO';

// Obtener estados de mensajes
$successMessage = $_GET['success'] ?? '';
$errorMessage = $_GET['error'] ?? '';

// Obtener todas las órdenes OXXO pendientes
$db = getDB();
$stmt = $db->prepare("
    SELECT 
        o.*,
        COUNT(oi.id) as item_count,
        GROUP_CONCAT(oi.product_name SEPARATOR ', ') as products_summary
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.payment_method = 'oxxo_deposit' 
    AND o.status IN ('pending', 'completed')
    GROUP BY o.id
    ORDER BY o.created_at DESC
");
$stmt->execute();
$orders = $stmt->fetchAll();

// Funciones para determinar colores y estados
function getStatusColor($status) {
    switch ($status) {
        case 'pending': return 'warning';
        case 'completed': return 'success';
        case 'cancelled': return 'danger';
        default: return 'secondary';
    }
}

function getStatusText($status) {
    switch ($status) {
        case 'pending': return 'Pendiente Verificación';
        case 'completed': return 'Pagado';
        case 'cancelled': return 'Cancelado';
        default: return 'Desconocido';
    }
}

function getStatusIcon($status) {
    switch ($status) {
        case 'pending': return 'fa-hourglass-half';
        case 'completed': return 'fa-check-circle';
        case 'cancelled': return 'fa-times-circle';
        default: return 'fa-question';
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
        .admin-page {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            min-height: 80vh;
        }
        
        .page-header {
            background: linear-gradient(135deg, #ff6b35, #f7931e);
            color: white;
            padding: 3rem;
            border-radius: 20px;
            margin-bottom: 3rem;
            text-align: center;
        }
        
        .page-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }
        
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .orders-table {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-header {
            background: #f8f9fa;
            padding: 1.5rem;
            border-bottom: 2px solid #dee2e6;
        }
        
        .table-header h3 {
            margin: 0;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .orders-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .orders-table th {
            background: #f8f9fa;
            padding: 1rem;
            text-align: left;
            font-weight: bold;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        
        .orders-table td {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
            vertical-align: top;
        }
        
        .orders-table tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .status-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .reference-card {
            background: #f8f9fa;
            padding: 0.5rem;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #e74c3c;
            border-left: 3px solid #e74c3c;
        }
        
        .customer-info {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 0.25rem;
        }
        
        .customer-details {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .products-summary {
            font-size: 0.9rem;
            color: #495057;
            line-height: 1.3;
        }
        
        .amount-cell {
            font-weight: bold;
            font-size: 1.1rem;
            color: #28a745;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 0.25rem;
            border: none;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            transition: all 0.3s;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #1e7e34;
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-1px);
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        
        .btn-info:hover {
            background: #138496;
            transform: translateY(-1px);
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 5px solid #17a2b8;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #17a2b8;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-weight: bold;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            position: relative;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e9ecef;
        }
        
        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: #000;
        }
        
        .modal-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #17a2b8;
        }
        
        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }
        
        @media (max-width: 768px) {
            .orders-table th,
            .orders-table td {
                padding: 0.75rem 0.5rem;
                font-size: 0.9rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-page">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-store"></i>
                Gestión de Pagos OXXO
            </h1>
            <p>Monitorea y verifica los pagos realizados en tiendas OXXO</p>
        </div>
        
        <?php if ($successMessage): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($successMessage); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php endif; ?>
        
        <?php 
        // Calcular estadísticas
        $totalOrders = count($orders);
        $pendingVerification = count(array_filter($orders, fn($o) => $o['status'] === 'pending'));
        $totalAmount = array_sum(array_column($orders, 'total_amount'));
        ?>
        
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalOrders; ?></div>
                <div class="stat-label">Total Órdenes OXXO</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $pendingVerification; ?></div>
                <div class="stat-label">Pendientes de Verificación</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">$<?php echo number_format($totalAmount, 0); ?></div>
                <div class="stat-label">Monto Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalOrders > 0 ? round((($totalOrders - $pendingVerification) / $totalOrders) * 100): 0; ?>%</div>
                <div class="stat-label">Procesadas</div>
            </div>
        </div>
        
        <div class="orders-table">
            <div class="table-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">
                    <i class="fas fa-list-alt"></i>
                    Órdenes de Pago OXXO (<?php echo $totalOrders; ?>)
                </h3>
                
                <?php if ($totalOrders > 0): ?>
                <div style="display: flex; gap: 1rem;">
                    <button onclick="deleteAllOrders()" class="btn-sm btn-danger" title="Eliminar todos los pedidos">
                        <i class="fas fa-trash-alt"></i>
                        Eliminar Todos
                    </button>
                
                    <?php if ($pendingVerification > 0): ?>
                    <button onclick="deleteAllPending()" class="btn-sm btn-warning" title="Eliminar solo los pendientes">
                        <i class="fas fa-hourglass-half"></i>
                        Limpiar Pendientes (<?php echo $pendingVerification; ?>)
                    </button>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID/Referencia</th>
                            <th>Cliente</th>
                            <th>Productos</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 3rem; color: #6c757d;">
                                    <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                                    <h3>No hay pagos OXXO pendientes</h3>
                                    <p>Los pagos OXXO aparecerán aquí cuando los clientes completen sus pedidos</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>
                                        <div style="margin-bottom: 0.5rem; font-weight: bold;">#<?php echo $order['order_number']; ?></div>
                                        <?php if ($order['reference_number']): ?>
                                            <div class="reference-card">
                                                <?php echo $order['reference_number']; ?>
                                            </div>
                                        <?php else: ?>
                                            <div style="color: #6c757d; font-size: 0.85rem;">Sin referencia</div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="customer-info"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                                        <div class="customer-details">
                                            <?php echo htmlspecialchars($order['customer_email']); ?><br>
                                            <?php echo $order['customer_phone'] ?? 'Sin teléfono'; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="products-summary">
                                            <?php echo htmlspecialchars(substr($order['products_summary'], 0, 50)) . (strlen($order['products_summary']) > 50 ? '...' : ''); ?>
                                            <br>
                                            <span style="color: #17a2b8; font-weight: bold;">
                                                <?php echo $order['item_count']; ?> producto<?php echo $order['item_count'] != 1 ? 's' : ''; ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="amount-cell">
                                        $<?php echo number_format($order['total_amount'], 2); ?>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo getStatusColor($order['status']); ?>">
                                            <i class="fas <?php echo getStatusIcon($order['status']); ?>"></i>
                                            <?php echo getStatusText($order['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-weight: bold;"><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></div>
                                        <div style="font-size: 0.85rem; color: #6c757d;"><?php echo date('H:i', strtotime($order['created_at'])); ?></div>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="../oxxo-payment-confirmation.php?order=<?php echo $order['order_number']; ?>" class="btn-sm btn-info" target="_blank">
                                                <i class="fas fa-eye"></i>
                                                Ver Slip
                                            </a>
                                            
                                            <?php if ($order['user_id']): ?>
                                            <a href="view-user-cart.php?user_id=<?php echo $order['user_id']; ?>&order_id=<?php echo $order['id']; ?>" class="btn-sm btn-secondary">
                                                <i class="fas fa-shopping-cart"></i>
                                                Ver Carrito
                                            </a>
                                            <?php endif; ?>
                                            
                                            <?php if ($order['status'] === 'pending'): ?>
                                                <button onclick="acceptPayment('<?php echo $order['order_number']; ?>')" class="btn-sm btn-success">
                                                    <i class="fas fa-check"></i>
                                                    Verificar
                                                </button>
                                                <button onclick="rejectPayment('<?php echo $order['order_number']; ?>')" class="btn-sm btn-warning">
                                                    <i class="fas fa-times"></i>
                                                    Rechazar
                                                </button>
                                                <button onclick="deleteOrder('<?php echo $order['order_number']; ?>')" class="btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                    Eliminar
                                                </button>
                                            <?php elseif ($order['status'] === 'completed'): ?>
                                                <span style="color: #28a745; font-weight: bold;">✓ Verificado</span>
                                                <button onclick="deleteOrder('<?php echo $order['order_number']; ?>')" class="btn-sm btn-danger" style="margin-left: 0.5rem;">
                                                    <i class="fas fa-trash"></i>
                                                    Eliminar
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Modal para mostrar detalles -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Gestionar Pago OXXO</h3>
                <span class="close">&times;</span>
            </div>
            
            <div id="modalBody">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>
    
    <script>
        const modal = document.getElementById('orderModal');
        const closeBtn = document.querySelector('.close');
        
        // Cerrar modal al hacer clic en X
        closeBtn.onclick = function() {
            modal.style.display = 'none';
        }
        
        // Cerrar modal al hacer clic fuera
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        
        function acceptPayment(orderNumber) {
            const modalBody = document.getElementById('modalBody');
            
            modalBody.innerHTML = `
                <div style="text-align: center; padding: 2rem 0;">
                    <i class="fas fa-check-circle" style="font-size: 4rem; color: #28a745; margin-bottom: 1rem;"></i>
                    <h3>¿Verificar este pago?</h3>
                    <p>Este pago será marcado como verificado y se enviarán notificaciones automáticas al cliente.</p>
                    
                    <form method="POST" action="verify-payment.php">
                        <input type="hidden" name="order_number" value="${orderNumber}">
                        <input type="hidden" name="action" value="accept">
                        
                        <div class="modal-buttons">
                            <button type="button" onclick="closeModal()" class="btn-sm btn-danger">
                                <i class="fas fa-times"></i>
                                Cancelar
                            </button>
                            <button type="submit" class="btn-sm btn-success">
                                <i class="fas fa-check"></i>
                                Sí, Verificar Pago
                            </button>
                        </div>
                    </form>
                </div>
            `;
            
            modal.style.display = 'block';
        }
        
        function rejectPayment(orderNumber) {
            const modalBody = document.getElementById('modalBody');
            
            modalBody.innerHTML = `
                <form method="POST" action="verify-payment.php">
                    <input type="hidden" name="order_number" value="${orderNumber}">
                    <input type="hidden" name="action" value="reject">
                    
                    <div class="modal-form">
                        <div class="form-group">
                            <label>Razón del rechazo:</label>
                            <textarea name="rejection_reason" rows="4" placeholder="Explica por qué rechazas este pago..." required></textarea>
                        </div>
                        
                        <div class="modal-buttons">
                            <button type="button" onclick="closeModal()" class="btn-sm btn-info">
                                <i class="fas fa-arrow-left"></i>
                                Cancelar
                            </button>
                            <button type="submit" class="btn-sm btn-danger">
                                <i class="fas fa-times"></i>
                                Rechazar Pago
                            </button>
                        </div>
                    </div>
                </form>
            `;
            
            modal.style.display = 'block';
        }
        
        function closeModal() {
            modal.style.display = 'none';
        }
        
        function deleteOrder(orderNumber) {
            const modalBody = document.getElementById('modalBody');
            
            modalBody.innerHTML = `
                <div style="text-align: center; padding: 2rem 0;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 4rem; color: #dc3545; margin-bottom: 1rem;"></i>
                    <h3>¿Eliminar este pedido?</h3>
                    <p><strong>⚠️ ADVERTENCIA:</strong> Esta acción eliminará permanentemente el pedido <strong>${orderNumber}</strong></p>
                    <p>Esta acción no se puede deshacer.</p>
                    
                    <form method="POST" action="delete-order.php">
                        <input type="hidden" name="order_number" value="${orderNumber}">
                        <input type="hidden" name="confirm_action" value="delete">
                        
                        <div class="modal-buttons">
                            <button type="button" onclick="closeModal()" class="btn-sm btn-info">
                                <i class="fas fa-arrow-left"></i>
                                Cancelar
                            </button>
                            <button type="submit" class="btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                                Sí, Eliminar Pedido
                            </button>
                        </div>
                    </form>
                </div>
            `;
            
            modal.style.display = 'block';
        }
        
        function deleteAllOrders() {
            const modalBody = document.getElementById('modalBody');
            const totalOrders = <?php echo $totalOrders; ?>;
            
            modalBody.innerHTML = `
                <div style="text-align: center; padding: 2rem 0;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 4rem; color: #dc3545; margin-bottom: 1rem;"></i>
                    <h3>⚠️ ELIMINAR TODOS LOS PEDIDOS</h3>
                    <p><strong>ADVERTENCIA CRÍTICA:</strong> Esta acción eliminará permanentemente todos los ${totalOrders} pedidos OXXO</p>
                    <p style="color: #dc3545; font-weight: bold;">Esta acción no se puede deshacer y eliminará TODOS los datos.</p>
                    
                    <form method="POST" action="delete-order.php">
                        <input type="hidden" name="action" value="delete_all">
                        <input type="hidden" name="confirm_action" value="delete_all">
                        
                        <div class="modal-buttons">
                            <button type="button" onclick="closeModal()" class="btn-sm btn-info">
                                <i class="fas fa-arrow-left"></i>
                                Cancelar
                            </button>
                            <button type="submit" class="btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                                Sí, Eliminar TODOS
                            </button>
                        </div>
                    </form>
                </div>
            `;
            
            modal.style.display = 'block';
        }
        
        function deleteAllPending() {
            const modalBody = document.getElementById('modalBody');
            const pendingCount = <?php echo $pendingVerification; ?>;
            
            modalBody.innerHTML = `
                <div style="text-align: center; padding: 2rem 0;">
                    <i class="fas fa-hourglass" style="font-size: 4rem; color: #ffc107; margin-bottom: 1rem;"></i>
                    <h3>Limpiar Pendientes</h3>
                    <p><strong>Eliminar en lota:</strong> Esta acción eliminará los ${pendingCount} pedidos pendientes de verificación</p>
                    <p style="color: #856404;">Solo se eliminarán los pedidos con estado "Pendiente"</p>
                    
                    <form method="POST" action="delete-order.php">
                        <input type="hidden" name="action" value="delete_pending">
                        <input type="hidden" name="confirm_action" value="delete_pending">
                        
                        <div class="modal-buttons">
                            <button type="button" onclick="closeModal()" class="btn-sm btn-info">
                                <i class="fas fa-arrow-left"></i>
                                Cancelar
                            </button>
                            <button type="submit" class="btn-sm btn-warning">
                                <i class="fas fa-broom"></i>
                                Limpiar Pendientes
                            </button>
                        </div>
                    </form>
                </div>
            `;
            
            modal.style.display = 'block';
        }
        
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
        });
    </script>
</body>
</html>
