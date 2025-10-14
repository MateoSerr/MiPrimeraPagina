<?php
require_once '../config/database.php';
require_once '../config/session-manager.php';

// VERIFICACIÓN DE ADMIN usando el nuevo sistema
SessionManager::requireRole('admin');

// Obtener datos reales desde la base de datos
try {
    $db = Database::getInstance();
    $connection = $db->getConnection();
    
    // Estadísticas generales
    $totalProductos = $connection->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1")->fetch()['total'];
    $totalUsuarios = $connection->query("SELECT COUNT(*) as total FROM usuarios WHERE activo = 1")->fetch()['total'];
    $totalPedidos = $connection->query("SELECT COUNT(*) as total FROM pedidos")->fetch()['total'];
    $totalCotizaciones = $connection->query("SELECT COUNT(*) as total FROM cotizaciones")->fetch()['total'];
    
    // Estadísticas por rol
    $usuariosPorRol = $connection->query("
        SELECT role, COUNT(*) as total 
        FROM usuarios 
        WHERE activo = 1 
        GROUP BY role
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Productos por categoría
    $productosPorCategoria = $connection->query("
        SELECT categoria, COUNT(*) as total 
        FROM productos 
        WHERE activo = 1 AND categoria IS NOT NULL 
        GROUP BY categoria
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Pedidos por estado
    $pedidosPorEstado = $connection->query("
        SELECT estado, COUNT(*) as total 
        FROM pedidos 
        GROUP BY estado
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Productos más populares (basado en pedidos personalizados)
    $productosPopulares = $connection->query("
        SELECT 'Pedidos Personalizados' as nombre, 'Variable' as precio, 'PLA' as material, 'FDM' as tecnologia, COUNT(*) as veces_pedido
        FROM pedidos
        WHERE estado != 'cancelado'
        GROUP BY 'Pedidos Personalizados'
        ORDER BY veces_pedido DESC
        LIMIT 5
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Usuarios recientes
    $usuariosRecientes = $connection->query("
        SELECT nombre, apellido, email, role, fecha_creacion
        FROM usuarios
        WHERE activo = 1
        ORDER BY fecha_creacion DESC
        LIMIT 5
    ")->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $totalProductos = $totalUsuarios = $totalPedidos = $totalCotizaciones = 0;
    $usuariosPorRol = $productosPorCategoria = $pedidosPorEstado = [];
    $productosPopulares = $usuariosRecientes = [];
    $error_message = "Error al cargar datos: " . $e->getMessage();
}

$adminName = $_SESSION['user_name'] ?? $_SESSION['first_name'] ?? 'Administrador';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>👑 Dashboard Admin - Impresión 3D GDL</title>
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
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            color: #667eea;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .header p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 1.1rem;
        }
        
        .stat-icon {
            font-size: 2rem;
            color: #ffd700;
            margin-bottom: 1rem;
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .card h3 {
            color: #667eea;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        
        .list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .list-item:last-child {
            border-bottom: none;
        }
        
        .list-item .name {
            font-weight: 500;
            color: #333;
        }
        
        .list-item .value {
            color: #667eea;
            font-weight: bold;
        }
        
        .role-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .role-admin { background: #e3f2fd; color: #1976d2; }
        .role-impresor { background: #f3e5f5; color: #7b1fa2; }
        .role-repartidor { background: #e8f5e8; color: #2e7d32; }
        .role-cliente { background: #fff3e0; color: #f57c00; }
        
        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-cotizacion { background: #fff3cd; color: #856404; }
        .status-pendiente { background: #d1ecf1; color: #0c5460; }
        .status-en_impresion { background: #d4edda; color: #155724; }
        .status-listo { background: #cce5ff; color: #004085; }
        .status-enviado { background: #e2e3e5; color: #383d41; }
        .status-entregado { background: #d1ecf1; color: #0c5460; }
        
        .actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn:hover {
            transform: scale(1.05);
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-crown"></i> Dashboard Administrativo</h1>
            <p>Bienvenido, <?php echo htmlspecialchars($adminName); ?> - Impresión 3D GDL</p>
        </div>
        
        <?php if (isset($error_message)): ?>
            <div class="error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Estadísticas Principales -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-cube"></i></div>
                <div class="stat-number"><?php echo $totalProductos; ?></div>
                <div class="stat-label">Productos Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-number"><?php echo $totalUsuarios; ?></div>
                <div class="stat-label">Usuarios Registrados</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-number"><?php echo $totalPedidos; ?></div>
                <div class="stat-label">Pedidos Procesados</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calculator"></i></div>
                <div class="stat-number"><?php echo $totalCotizaciones; ?></div>
                <div class="stat-label">Cotizaciones</div>
            </div>
        </div>
        
        <!-- Contenido Principal -->
        <div class="content-grid">
            <!-- Usuarios por Rol -->
            <div class="card">
                <h3><i class="fas fa-user-tag"></i> Usuarios por Rol</h3>
                <?php if (!empty($usuariosPorRol)): ?>
                    <?php foreach ($usuariosPorRol as $rol): ?>
                        <div class="list-item">
                            <span class="name">
                                <span class="role-badge role-<?php echo $rol['role']; ?>">
                                    <?php echo ucfirst($rol['role']); ?>
                                </span>
                            </span>
                            <span class="value"><?php echo $rol['total']; ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No hay usuarios registrados</p>
                <?php endif; ?>
            </div>
            
            <!-- Productos por Categoría -->
            <div class="card">
                <h3><i class="fas fa-tags"></i> Productos por Categoría</h3>
                <?php if (!empty($productosPorCategoria)): ?>
                    <?php foreach ($productosPorCategoria as $categoria): ?>
                        <div class="list-item">
                            <span class="name"><?php echo htmlspecialchars($categoria['categoria']); ?></span>
                            <span class="value"><?php echo $categoria['total']; ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No hay categorías disponibles</p>
                <?php endif; ?>
            </div>
            
            <!-- Pedidos por Estado -->
            <div class="card">
                <h3><i class="fas fa-clipboard-list"></i> Pedidos por Estado</h3>
                <?php if (!empty($pedidosPorEstado)): ?>
                    <?php foreach ($pedidosPorEstado as $estado): ?>
                        <div class="list-item">
                            <span class="name">
                                <span class="status-badge status-<?php echo $estado['estado']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $estado['estado'])); ?>
                                </span>
                            </span>
                            <span class="value"><?php echo $estado['total']; ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No hay pedidos registrados</p>
                <?php endif; ?>
            </div>
            
            <!-- Usuarios Recientes -->
            <div class="card">
                <h3><i class="fas fa-user-plus"></i> Usuarios Recientes</h3>
                <?php if (!empty($usuariosRecientes)): ?>
                    <?php foreach ($usuariosRecientes as $usuario): ?>
                        <div class="list-item">
                            <span class="name">
                                <?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']); ?>
                                <br>
                                <small style="color: #666;"><?php echo htmlspecialchars($usuario['email']); ?></small>
                            </span>
                            <span class="value">
                                <span class="role-badge role-<?php echo $usuario['role']; ?>">
                                    <?php echo ucfirst($usuario['role']); ?>
                                </span>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No hay usuarios recientes</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Acciones -->
        <div class="actions">
            <a href="products.php" class="btn btn-primary">
                <i class="fas fa-cube"></i> Gestionar Productos
            </a>
            <a href="users.php" class="btn btn-secondary">
                <i class="fas fa-users"></i> Gestionar Usuarios
            </a>
            <a href="orders.php" class="btn btn-success">
                <i class="fas fa-shopping-cart"></i> Ver Pedidos
            </a>
            <a href="../index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Ir al Sitio
            </a>
            <a href="../logout.php" class="btn btn-secondary">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>
    </div>
</body>
</html>