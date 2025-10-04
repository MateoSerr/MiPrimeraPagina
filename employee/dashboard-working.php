<?php
session_start();

// VERIFICACIÓN SIMPLE DE EMPLEADO
$isEmployee = (
    (isset($_SESSION['role']) && $_SESSION['role'] === 'employee') ||
    (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'employee') ||
    (isset($_SESSION['user_id']) && $_SESSION['user_id'] == 2)
);

if (!$isEmployee) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>❌ Acceso Denegado</title>
        <style>
            body { font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 2rem; }
            .error-card { background: #dc3545; color: white; padding: 3rem; border-radius: 12px; text-align: center; max-width: 600px; margin: 0 auto; }
            .btn { background: #b02a37; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 1rem; }
            .debug { background: #fff3cd; color: #856404; padding: 2rem; border-radius: 8px; margin: 2rem auto; max-width: 600px; }
        </style>
    </head>
    <body>
        <div class="error-card">
            <h2>❌ ACCESO DENEGADO</h2>
            <p>Necesitas ser empleado para acceder a esta sección</p>
            <a href="../logout-and-login-employee.php" class="btn">🔄 Cambiar a Empleado</a>
        </div>
        
        <div class="debug">
            <h3>🔍 DEBUG - Variables de sesión actuales:</h3>
            <pre style="background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;">
    <?php 
    if (empty($_SESSION)) {
        echo "❌ SESIÓN VACÍA";
    } else {
        print_r($_SESSION);
    }
    ?>
            </pre>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// DATOS DEL EMPLEADO
$employeeName = $_SESSION['user_name'] ?? $_SESSION['first_name'] ?? 'Empleado Sistema';
$employeeEmail = $_SESSION['email'] ?? $_SESSION['user_email'] ?? 'empreado@mitienda.com';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>👷 Panel de Empleado - Funcionando</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffc107 0%, #f57c00 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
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
            color: #ffc107;
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .header .subtitle {
            color: #666;
            font-size: 1.5rem;
        }
        
        .user-info {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 3rem;
            text-align: center;
        }
        
        .user-info h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .user-info p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card h3 {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .card p {
            color: #666;
            margin-bottom: 1.5rem;
        }
        
        .card .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }
        
        .btn {
            background: #ffc107;
            color: #856404;
            padding: 1rem 2rem;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            background: #ffb300;
            transform: scale(1.05);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #ffc107;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 1.1rem;
        }
        
        .footer {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .footer a {
            color: #667eea;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
        }
        
        .footer a:hover {
            text-decoration: underline;
        }
        
        .status-badge {
            background: #28a745;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            margin-top: 1rem;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1><i class="fas fa-user-tie"></i> Panel de Empleado</h1>
            <p class="subtitle">✅ Sistema de gestión empresarial</p>
        </div>
        
        <!-- INFORMACIÓN DEL USUARIO -->
        <div class="user-info">
            <h2><i class="fas fa-id-card"></i> Bienvenido, <?php echo htmlspecialchars($employeeName); ?></h2>
            <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($employeeEmail); ?></p>
            <div class="status-badge">
                <i class="fas fa-check-circle"></i> Sesión Activa
            </div>
        </div>
        
        <!-- ESTADÍSTICAS RÁPIDAS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">12</div>
                <div class="stat-label">Pedidos Pendientes</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">48</div>
                <div class="stat-label">Clientes Atendidos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">156</div>
                <div class="stat-label">Productos en Stock</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">89%</div>
                <div class="stat-label">Satisfacción</div>
            </div>
        </div>
        
        <!-- DASHBOARD GRID -->
        <div class="dashboard-grid">
            <div class="card">
                <div class="icon">👥</div>
                <h3>Gestión de Clientes</h3>
                <p>Administrar clientes y sus pedidos</p>
                <a href="customers.php" class="btn">Ver Clientes</a>
            </div>
            
            <div class="card">
                <div class="icon">📦</div>
                <h3>Gestación de Productos</h3>
                <p>Ver y editar productos disponibles</p>
                <a href="../admin/products.php" class="btn">Ver Productos</a>
            </div>
            
            <div class="card">
                <div class="icon">📋</div>
                <h3>Pedidos</h3>
                <p>Gestionar pedidos y seguimiento</p>
                <a href="../admin/orders.php" class="btn">Ver Pedidos</a>
            </div>
            
            <div class="card">
                <div class="icon">📊</div>
                <h3>Reportes</h3>
                <p>Ver estadísticas y reportes diarios</p>
                <a href="../admin/reportes.php" class="btn">Ver Reportes</a>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            <a href="../index.php">
                <i class="fas fa-home"></i> Volver al Inicio
            </a>
            <a href="../auth/login.php">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
            <a href="../admin/dashboard.php">
                <i class="fas fa-crown"></i> Vista Admin
            </a>
        </div>
    </div>
</body>
</html>
