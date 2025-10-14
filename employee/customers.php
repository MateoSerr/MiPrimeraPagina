<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/user-management.php';

// Verificar autenticación y rol
requireAuth(['employee', 'admin']);

$user = UserManager::getCurrentUser();
$pageTitle = 'Gestión de Clientes';

// Obtener lista de clientes
$db = getDB();
$stmt = $db->prepare("
    SELECT 
        u.*,
        COUNT(o.id) as total_orders,
        COALESCE(SUM(o.total_amount), 0) as total_spent,
        MAX(o.created_at) as last_order
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    WHERE u.role = 'customer' AND u.status = 'active'
    GROUP BY u.id
    ORDER BY u.created_at DESC
");
$stmt->execute();
$customers = $stmt->fetchAll();

// Estadísticas básicas
$stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE role = 'customer'");
$stmt->execute();
$totalCustomers = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT COUNT(*) AS active_customers FROM users WHERE role = 'customer' AND status = 'active'");
$stmt->execute();
$activeCustomers = $stmt->fetch();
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
        .customers-dashboard {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, #6f42c1, #e83e8c);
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
        }
        
        .stat-card {
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            color: white;
            background: linear-gradient(135deg, #17a2b8, #138496);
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
        
        .customers-table {
            padding: 0;
            overflow-x: auto;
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
        
        .customer-avatar {
            width: 40px;
            height: 40px;
            background: #6f42c1;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 1rem;
        }
        
        .customer-info {
            display: flex;
            align-items: center;
        }
        
        .customer-name {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .customer-email {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .customer-stats {
            font-size: 0.9rem;
            color: #495057;
        }
        
        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .badge-active {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .no-customers {
            padding: 3rem;
            text-align: center;
            color: #6c757d;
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
            .table {
                font-size: 0.9rem;
            }
            
            .customer-info {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="customers-dashboard">
        <div class="back-nav">
            <a href="dashboard.php">
                <i class="fas fa-arrow-left"></i>
                Volver al Dashboard
            </a>
        </div>
        
        <div class="dashboard-header">
            <h1><i class="fas fa-users"></i> Gestión de Clientes</h1>
            <p>Administra los clientes registrados en la plataforma</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalCustomers; ?></div>
                <div class="stat-label">Clientes Registrados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $activeCustomers['active_customers']; ?></div>
                <div class="stat-label">Clientes Activos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($customers); ?></div>
                <div class="stat-label">En Lista</div>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2 class="section-header">
                <i class="fas fa-list"></i> Lista de Clientes
            </h2>
            
            <div class="customers-table">S
                <?php if (empty($customers)): ?>
                    <div class="no-customers">
                        <i class="fas fa-user-slash" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h3>No hay clientes registrados</h3>
                        <p>Los clientes aparecerán aquí cuando se registren en el sistema</p>
                    </div>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Contacto</th>
                                <th>Estadísticas</th>
                                <th>Último Pedido</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td>
                                        <div class="customer-info">
                                            <div class="customer-avatar">
                                                <?php echo strtoupper(substr($customer['first_name'], 0, 1) . substr($customer['last_name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <div class="customer-name">
                                                    <?php echo $customer['first_name'] . ' ' . $customer['last_name']; ?>
                                                </div>
                                                <div class="customer-stats">
                                                    Cliente desde <?php echo date('d/m/Y', strtotime($customer['created_at'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div><?php echo $customer['email']; ?></div>
                                        <?php if ($customer['phone']): ?>
                                            <div style="color: #6c757d; font-size: 0.9rem;">
                                                <i class="fas fa-phone"></i> <?php echo $customer['phone']; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="customer-stats">
                                            <strong><?php echo $customer['total_orders']; ?></strong> pedidos<br>
                                            <strong><?php echo formatPrice($customer['total_spent']); ?></strong> gastado
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($customer['last_order']): ?>
                                            <div class="customer-stats">
                                                <?php echo date('d/m/Y', strtotime($customer['last_order'])); ?>
                                            </div>
                                        <?php else: ?>
                                            <span style="color: #6c757d;">Sin pedidos</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo $customer['status']; ?>">
                                            <?php echo $customer['status'] === 'active' ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
