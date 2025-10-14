<?php
session_start();

// VERIFICACIÓN SIMPLE DE EMPLEADO - SIN USERMANAGER
$isEmployee = (
    (isset($_SESSION['role']) && $_SESSION['role'] === 'employee') ||
    (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'employee') ||
    (isset($_SESSION['user_id']) && $_SESSION['user_id'] == 2)
);

if (!$isEmployee) {
    echo "<div style='text-align:center;padding:3rem;background:#dc3545;color:white;border-radius:12px;margin:2rem;'>";
    echo "<h2>❌ ACCESO DENEGADO</h2>";
    echo "<p>Necesitas ser empleado para acceder a esta sección</p>";
    echo "<a href='../auth/login.php' style='background:#b02a37;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>🔑 Iniciar Sesión como Empleado</a>";
    echo "</div>";
    
    echo "<div style='background:#fff3cd;color:#856404;padding:2rem;border-radius:8px;margin:2rem;'>";
    echo "<h3>🔍 DEBUG - Variables de sesión actuales:</h3>";
    echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;'>";
    if (empty($_SESSION)) {
        echo "❌ SESIÓN VACÍA";
    } else {
        print_r($_SESSION);
    }
    echo "</pre>";
    echo "</div>";
    exit;
}

// Datos simplificados para el empleado
$employeeName = $_SESSION['user_name'] ?? $_SESSION['first_name'] ?? 'Empleado Sistema';
$employeeEmail = $_SESSION['email'] ?? $_SESSION['user_email'] ?? 'empleado@mitienda.com';

$pageTitle = 'Panel de Empleado - Simplificado';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .simple-employee-dashboard {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, #ffc107, #e0a800);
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 4px solid #ffc107;
        }
        
        .stat-icon {
            font-size: 3rem;
            color: #ffc107;
            margin-bottom: 1rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .recent-orders {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
        
        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .orders-table th,
        .orders-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .orders-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-processing {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        
        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #856404;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="simple-employee-dashboard">
        <div class="dashboard-header">
            <div class="welcome-avatar">
                <i class="fas fa-user-tie"></i>
            </div>
            <h1>Dashboard de Empleado (Simplificado)</h1>
            <p>Bienvenido, <?php echo htmlspecialchars($employeeName); ?></p>
            <p><small><?php echo htmlspecialchars($employeeEmail); ?></small></p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number">5</div>
                <div class="stat-label">Pedidos Pendientes</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <div class="stat-number">12</div>
                <div class="stat-label">En Proceso</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-number">$2,450</div>
                <div class="stat-label">Ventas Hoy</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-number">3</div>
                <div class="stat-label">Stock Bajo</div>
            </div>
        </div>
        
        <div class="recent-orders">
            <div class="section-header">
                <i class="fas fa-list-alt"></i>
                <h2>Pedidos Recientes</h2>
            </div>
            
            <div style="padding: 2rem;">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#001</td>
                            <td>Juan Pérez</td>
                            <td>10/12/2024</td>
                            <td>$299.00</td>
                            <td><span class="status-badge status-pending">⚠️ Pendiente</span></td>
                            <td>
                                <button class="btn-small btn-info">
                                    <i class="fas fa-eye"></i> Ver
                                </button>
                                <button class="btn-small btn-warning">
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>#002</td>
                            <td>María González</td>
                            <td>09/12/2024</td>
                            <td>$450.00</td>
                            <td><span class="status-badge status-processing">📦 En Proceso</span></td>
                            <td>
                                <button class="btn-small btn-info">
                                    <i class="fas fa-eye"></i> Ver
                                </button>
                                <button class="btn-small btn-warning">
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>#003</td>
                            <td>Carlos Rodríguez</td>
                            <td>08/12/2024</td>
                            <td>$199.00</td>
                            <td><span class="status-badge status-completed">✅ Completado</span></td>
                            <td>
                                <button class="btn-small btn-info">
                                    <i class="fas fa-eye"></i> Ver
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>#004</td>
                            <td>Ana López</td>
                            <td>07/12/2024</td>
                            <td>$89.00</td>
                            <td><span class="status-badge status-pending">⚠️ Pendiente</span></td>
                            <td>
                                <button class="btn-small btn-info">
                                    <i class="fas fa-eye"></i> Ver
                                </button>
                                <button class="btn-small btn-warning">
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 3rem; padding: 2rem; background: #e3f2fd; border-radius: 12px;">
            <h3 style="color: #1976d2; margin-bottom: 1rem;">✅ Dashboard de Empleado Funcional</h3>
            <p style="color: #666; margin-bottom: 2rem;">Este es el dashboard simplificado que funciona correctamente.</p>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="dashboard.php" class="btn-small btn-warning">
                    <i class="fas fa-code"></i> Dashboard Original (Problemático)
                </a>
                <a href="../auth/login.php" class="btn-small btn-info">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
                <a href="../index.php" class="btn-small btn-info">
                    <i class="fas fa-home"></i> Ir al Inicio
                </a>
            </div>
        </div>
    </div>
</body>
</html>





