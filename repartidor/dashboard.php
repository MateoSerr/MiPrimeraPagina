<?php
require_once '../config/database.php';
require_once '../config/session-manager.php';

// VERIFICACIÓN DE REPARTIDOR usando el nuevo sistema
SessionManager::requireRole('repartidor');

// Obtener datos específicos del repartidor
try {
    $db = Database::getInstance();
    $connection = $db->getConnection();
    
    $repartidorId = $_SESSION['user_id'];
    
    // Pedidos asignados al repartidor
    $pedidosAsignados = $connection->prepare("
        SELECT p.*, u.nombre, u.apellido, u.telefono, u.direccion
        FROM pedidos p
        JOIN usuarios u ON p.cliente_id = u.id
        WHERE p.repartidor_id = ? AND p.estado IN ('listo', 'enviado')
        ORDER BY p.fecha_creacion DESC
    ");
    $pedidosAsignados->execute([$repartidorId]);
    $pedidos = $pedidosAsignados->fetchAll(PDO::FETCH_ASSOC);
    
    // Estadísticas del repartidor
    $totalEntregas = $connection->prepare("
        SELECT COUNT(*) as total FROM pedidos 
        WHERE repartidor_id = ? AND estado = 'entregado'
    ");
    $totalEntregas->execute([$repartidorId]);
    $totalEntregasCount = $totalEntregas->fetch()['total'];
    
    $entregasHoy = $connection->prepare("
        SELECT COUNT(*) as total FROM pedidos 
        WHERE repartidor_id = ? AND estado = 'entregado' 
        AND DATE(fecha_entrega) = CURDATE()
    ");
    $entregasHoy->execute([$repartidorId]);
    $entregasHoyCount = $entregasHoy->fetch()['total'];
    
    $pedidosPendientes = $connection->prepare("
        SELECT COUNT(*) as total FROM pedidos 
        WHERE repartidor_id = ? AND estado IN ('listo', 'enviado')
    ");
    $pedidosPendientes->execute([$repartidorId]);
    $pedidosPendientesCount = $pedidosPendientes->fetch()['total'];
    
} catch (PDOException $e) {
    $pedidos = [];
    $totalEntregasCount = $entregasHoyCount = $pedidosPendientesCount = 0;
    $error_message = "Error al cargar datos: " . $e->getMessage();
}

$repartidorName = $_SESSION['user_name'] ?? $_SESSION['first_name'] ?? 'Repartidor';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🚚 Dashboard Repartidor - Impresión 3D GDL</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            color: #28a745;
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
            color: #28a745;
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
        
        .orders-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .orders-section h3 {
            color: #28a745;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        
        .order-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #28a745;
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .order-id {
            font-weight: bold;
            color: #28a745;
            font-size: 1.1rem;
        }
        
        .order-status {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-listo { background: #d4edda; color: #155724; }
        .status-enviado { background: #cce5ff; color: #004085; }
        
        .order-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .detail-item {
            display: flex;
            flex-direction: column;
        }
        
        .detail-label {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 0.2rem;
        }
        
        .detail-value {
            font-weight: 500;
            color: #333;
        }
        
        .order-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .btn-primary {
            background: #28a745;
            color: white;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-success {
            background: #20c997;
            color: white;
        }
        
        .btn:hover {
            transform: scale(1.05);
        }
        
        .actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .no-orders {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .no-orders i {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .order-details {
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
            <h1><i class="fas fa-truck"></i> Dashboard Repartidor</h1>
            <p>Bienvenido, <?php echo htmlspecialchars($repartidorName); ?> - Impresión 3D GDL</p>
        </div>
        
        <?php if (isset($error_message)): ?>
            <div class="error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number"><?php echo $totalEntregasCount; ?></div>
                <div class="stat-label">Total Entregas</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
                <div class="stat-number"><?php echo $entregasHoyCount; ?></div>
                <div class="stat-label">Entregas Hoy</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-number"><?php echo $pedidosPendientesCount; ?></div>
                <div class="stat-label">Pendientes</div>
            </div>
        </div>
        
        <!-- Pedidos Asignados -->
        <div class="orders-section">
            <h3><i class="fas fa-list"></i> Pedidos Asignados</h3>
            
            <?php if (!empty($pedidos)): ?>
                <?php foreach ($pedidos as $pedido): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <span class="order-id">Pedido #<?php echo $pedido['id']; ?></span>
                            <span class="order-status status-<?php echo $pedido['estado']; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $pedido['estado'])); ?>
                            </span>
                        </div>
                        
                        <div class="order-details">
                            <div class="detail-item">
                                <span class="detail-label">Cliente</span>
                                <span class="detail-value"><?php echo htmlspecialchars($pedido['nombre'] . ' ' . $pedido['apellido']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Teléfono</span>
                                <span class="detail-value"><?php echo htmlspecialchars($pedido['telefono']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Total</span>
                                <span class="detail-value">$<?php echo number_format($pedido['total'], 2); ?> MXN</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Fecha</span>
                                <span class="detail-value"><?php echo date('d/m/Y H:i', strtotime($pedido['fecha_creacion'])); ?></span>
                            </div>
                        </div>
                        
                        <?php if (!empty($pedido['direccion_entrega'])): ?>
                            <div class="detail-item" style="margin-bottom: 1rem;">
                                <span class="detail-label">Dirección de Entrega</span>
                                <span class="detail-value"><?php echo htmlspecialchars($pedido['direccion_entrega']); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="order-actions">
                            <?php if ($pedido['estado'] === 'listo'): ?>
                                <button class="btn btn-primary" onclick="marcarEnviado(<?php echo $pedido['id']; ?>)">
                                    <i class="fas fa-truck"></i> Marcar como Enviado
                                </button>
                            <?php endif; ?>
                            
                            <?php if ($pedido['estado'] === 'enviado'): ?>
                                <button class="btn btn-success" onclick="marcarEntregado(<?php echo $pedido['id']; ?>)">
                                    <i class="fas fa-check"></i> Marcar como Entregado
                                </button>
                            <?php endif; ?>
                            
                            <a href="tel:<?php echo $pedido['telefono']; ?>" class="btn btn-secondary">
                                <i class="fas fa-phone"></i> Llamar Cliente
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-orders">
                    <i class="fas fa-truck"></i>
                    <h3>No hay pedidos asignados</h3>
                    <p>No tienes pedidos pendientes de entrega en este momento.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Acciones -->
        <div class="actions">
            <a href="../index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Ir al Sitio
            </a>
            <a href="../logout.php" class="btn btn-secondary">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>
    </div>
    
    <script>
        function marcarEnviado(pedidoId) {
            if (confirm('¿Marcar pedido como enviado?')) {
                fetch('update-order-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'pedido_id=' + pedidoId + '&estado=enviado'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
        
        function marcarEntregado(pedidoId) {
            if (confirm('¿Marcar pedido como entregado?')) {
                fetch('update-order-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'pedido_id=' + pedidoId + '&estado=entregado'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
    </script>
</body>
</html>
