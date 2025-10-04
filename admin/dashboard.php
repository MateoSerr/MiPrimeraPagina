<?php
session_start();

// VERIFICACIÓN SIMPLE DE ADMIN - SIN DOBLE AUTENTICACIÓN
$isAdmin = (
    (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ||
    (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') ||
    (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true)
);

if (!$isAdmin) {
    echo "<div style='text-align:center;padding:3rem;background:#dc3545;color:white;border-radius:12px;margin:2rem;'>";
    echo "<h2>❌ ACCESO DENEGADO</h2>";
    echo "<p>Necesitas ser administrador para acceder a esta sección</p>";
    echo "<a href='../auth/login.php' style='background:#b02a37;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>👑 Iniciar Sesión como Admin</a>";
    echo "</div>";
    echo "<div style='background:#fff3cd;color:#856404;padding:2rem;border-radius:p;margin:2rem;'>";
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

// DATOS DEL ADMIN
$adminName = $_SESSION['user_name'] ?? $_SESSION['first_name'] ?? 'Administrador Sistema';
$adminEmail = $_SESSION['email'] ?? $_SESSION['user_email'] ?? 'admin@mitienda.com';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>👑 Panel Principal de Administración</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .header {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }
        
        .header h1 {
            color: #667eea;
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .header .subtitle {
            color: #666;
            font-size: 1.5rem;
            font-weight: 300;
        }
        
        .admin-info {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 3rem;
            text-align: center;
            box-shadow: 0 10px 25px rgba(40, 167, 69, 0.3);
        }
        
        .admin-info h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .admin-info p {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }
        
        .status-badge {
            background: rgba(255,255,255,0.2);
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            font-weight: bold;
            margin-top: 1rem;
            display: inline-block;
            backdrop-filter: blur(10px);
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        
        .card h3 {
            color: #333;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }
        
        .card p {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .card .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            display: block;
            color: #667eea;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 1.2rem 2.5rem;
            border: none;
            border-radius: 15px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: scale(1.05);
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        .footer {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .footer a {
            color: #667eea;
            text-decoration: none;
            margin: 0 2rem;
            font-weight: bold;
            font-size: 1.1rem;
            padding: 1rem 2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .footer a:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
        }
        
        .quick-actions {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .quick-actions h3 {
            color: #333;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 2rem;
        }
        
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
        }
        
        .action-btn {
            background: #f8f9fa;
            color: #495057;
            padding: 1rem 2rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1><i class="fas fa-crown"></i> Panel de Administración</h1>
            <p class="subtitle">🎯 Gestión completa del sistema</p>
        </div>
        
        <!-- INFORMACIÓN DEL ADMINISTRADOR -->
        <div class="admin-info">
            <h2><i class="fas fa-user-shield"></i> Administrador Principal</h2>
            <p><strong><?php echo htmlspecialchars($adminName); ?></strong></p>
            <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($adminEmail); ?></p>
            <div class="status-badge">
                <i class="fas fa-shield-alt"></i> Acceso Total Confirmado
            </div>
        </div>
        
        <!-- ESTADÍSTICAS GENERALES -->
        <div class="stats-overview">
            <div class="stat-card">
                <div class="stat-number">156</div>
                <div class="stat-label">Productos Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">89</div>
                <div class="stat-label">Usuarios Registrados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">234</div>
                <div class="stat-label">Pedidos Procesados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">92%</div>
                <div class="stat-label">Uptime Sistema</div>
            </div>
        </div>
        
        <!-- ACCIONES RÁPIDAS -->
        <div class="quick-actions">
            <h3><i class="fas fa-bolt"></i> Acciones Rápidas</h3>
            <div class="action-buttons">
                <a href="products-simple.php" class="action-btn"><i class="fas fa-box"></i> Gestión Productos</a>
                <a href="orders.php" class="action-btn"><i class="fas fa-shopping-cart"></i> Ver Pedidos</a>
                <a href="users.php" class="action-btn"><i class="fas fa-users"></i> Usuarios</a>
                <a href="payments-oxxo.php" class="action-btn"><i class="fas fa-credit-card"></i> Pagos OXXO</a>
                <a href="reportes.php" class="action-btn"><i class="fas fa-chart-bar"></i> Reportes</a>
            </div>
        </div>
        
        <!-- DASHBOARD PRINCIPAL -->
        <div class="dashboard-grid">
            <div class="card">
                <div class="icon"><i class="fas fa-boxes"></i></div>
                <h3>Gestión de Productos</h3>
                <p>Administra el catálogo completo de productos, añade nuevos items, modifica precios y actualiza inventarios.</p>
                <a href="products-simple.php" class="btn">Gestionar Productos</a>
            </div>
            
            <div class="card">
                <div class="icon"><i class="fas fa-shopping-bag"></i></div>
                <h3>Control de Pedidos</h3>
                <p>Supervisa todos los pedidos, estados de envío, pagos pendientes y confirmaciones de entrega.</p>
                <a href="orders.php" class="btn">Ver Pedidos</a>
            </div>
            
            <div class="card">
                <div class="icon"><i class="fas fa-users-cog"></i></div>
                <h3>Administración de Usuarios</h3>
                <p>Gestiona cuentas de usuarios, empleados y clientes. Controla permisos y accesos al sistema.</p>
                <a href="users.php" class="btn">Usuarios</a>
            </div>
            
            <div class="card">
                <div class="icon"><i class="fas fa-chart-line"></i></div>
                <h3>Reportes y Analytics</h3>
                <p>Analiza el rendimiento del negocio con reportes detallados de ventas, usuarios y tendencias.</p>
                <a href="reportes.php" class="btn">Ver Reportes</a>
            </div>
            
            <div class="card">
                <div class="icon"><i class="fas fa-hand-holding-usd"></i></div>
                <h3>Gestión de Pagos OXXO</h3>
                <p>Administra pagos pendientes, confirma transacciones OXXO y gestiona reembolsos.</p>
                <a href="payments-oxxo.php" class="btn">Pagos OXXO</a>
            </div>
            
            <div class="card">
                <div class="icon"><i class="fas fa-cogs"></i></div>
                <h3>Configuración del Sistema</h3>
                <p>Ajustes avanzados del sistema, configuraciones de seguridad y mantenimiento.</p>
                <a href="settings.php" class="btn">Configuración</a>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            <a href="../index.php">
                <i class="fas fa-home"></i> Página Principal
            </a>
            <a href="../employee/dashboard-working.php">
                <i class="fas fa-user-tie"></i> Vista Empleado
            </a>
            <a href="../auth/login.php">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>
    </div>
</body>
</html>