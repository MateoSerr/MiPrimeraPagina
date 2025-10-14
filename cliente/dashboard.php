<?php
require_once '../config/database.php';
require_once '../config/session-manager.php';

// VERIFICACIÓN DE CLIENTE usando el nuevo sistema
SessionManager::requireRole('cliente');

// Obtener datos específicos del cliente
try {
    $db = Database::getInstance();
    $connection = $db->getConnection();
    
    $clienteId = $_SESSION['user_id'];
    
    // Pedidos del cliente
    $pedidosCliente = $connection->prepare("
        SELECT p.*, 'Pedido Personalizado' as producto_nombre, 'PLA' as material, 'FDM' as tecnologia
        FROM pedidos p
        WHERE p.cliente_id = ?
        ORDER BY p.fecha_creacion DESC
    ");
    $pedidosCliente->execute([$clienteId]);
    $pedidos = $pedidosCliente->fetchAll(PDO::FETCH_ASSOC);
    
    // Cotizaciones del cliente
    $cotizacionesCliente = $connection->prepare("
        SELECT c.*, u.nombre as impresor_nombre, u.apellido as impresor_apellido
        FROM cotizaciones c
        LEFT JOIN usuarios u ON c.impresor_id = u.id
        WHERE c.cliente_id = ?
        ORDER BY c.fecha_creacion DESC
    ");
    $cotizacionesCliente->execute([$clienteId]);
    $cotizaciones = $cotizacionesCliente->fetchAll(PDO::FETCH_ASSOC);
    
    // Estadísticas del cliente
    $totalPedidos = $connection->prepare("
        SELECT COUNT(*) as total FROM pedidos 
        WHERE cliente_id = ?
    ");
    $totalPedidos->execute([$clienteId]);
    $totalPedidosCount = $totalPedidos->fetch()['total'];
    
    $pedidosEntregados = $connection->prepare("
        SELECT COUNT(*) as total FROM pedidos 
        WHERE cliente_id = ? AND estado = 'entregado'
    ");
    $pedidosEntregados->execute([$clienteId]);
    $pedidosEntregadosCount = $pedidosEntregados->fetch()['total'];
    
    $pedidosEnProceso = $connection->prepare("
        SELECT COUNT(*) as total FROM pedidos 
        WHERE cliente_id = ? AND estado IN ('pendiente', 'en_impresion', 'listo', 'enviado')
    ");
    $pedidosEnProceso->execute([$clienteId]);
    $pedidosEnProcesoCount = $pedidosEnProceso->fetch()['total'];
    
} catch (PDOException $e) {
    $pedidos = $cotizaciones = [];
    $totalPedidosCount = $pedidosEntregadosCount = $pedidosEnProcesoCount = 0;
    $error_message = "Error al cargar datos: " . $e->getMessage();
}

$clienteName = $_SESSION['user_name'] ?? $_SESSION['first_name'] ?? 'Cliente';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>👤 Dashboard Cliente - Impresión 3D GDL</title>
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
        
        .section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .section h3 {
            color: #667eea;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        
        .order-card, .quote-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }
        
        .order-header, .quote-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .order-id, .quote-id {
            font-weight: bold;
            color: #667eea;
            font-size: 1.1rem;
        }
        
        .order-status, .quote-status {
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
        .status-cancelado { background: #f8d7da; color: #721c24; }
        .status-aceptada { background: #d4edda; color: #155724; }
        .status-rechazada { background: #f8d7da; color: #721c24; }
        
        .order-details, .quote-details {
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
        
        .product-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 1rem;
        }
        
        .product-info {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .order-actions, .quote-actions {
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
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .no-items .btn i {
            margin-right: 0.8rem !important;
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
        
        .no-items {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .no-items i {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 1rem;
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
            <h1><i class="fas fa-user"></i> Mi Cuenta</h1>
            <p>Bienvenido, <?php echo htmlspecialchars($clienteName); ?> - Impresión 3D GDL</p>
        </div>
        
        <?php if (isset($error_message)): ?>
            <div class="error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-number"><?php echo $totalPedidosCount; ?></div>
                <div class="stat-label">Total Pedidos</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number"><?php echo $pedidosEntregadosCount; ?></div>
                <div class="stat-label">Pedidos Entregados</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-number"><?php echo $pedidosEnProcesoCount; ?></div>
                <div class="stat-label">En Proceso</div>
            </div>
        </div>
        
        <!-- Contenido Principal -->
        <div class="content-grid">
            <!-- Mis Pedidos -->
            <div class="section">
                <h3><i class="fas fa-list"></i> Mis Pedidos</h3>
                
                <?php if (!empty($pedidos)): ?>
                    <?php foreach ($pedidos as $pedido): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <span class="order-id">Pedido #<?php echo $pedido['id']; ?></span>
                                <span class="order-status status-<?php echo $pedido['estado']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $pedido['estado'])); ?>
                                </span>
                            </div>
                            
                            <?php if (!empty($pedido['producto_nombre'])): ?>
                                <div class="product-info">
                                    <?php if (!empty($pedido['imagen_url'])): ?>
                                        <img src="<?php echo htmlspecialchars($pedido['imagen_url']); ?>" alt="<?php echo htmlspecialchars($pedido['producto_nombre']); ?>" class="product-image">
                                    <?php else: ?>
                                        <div class="product-image" style="background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #666;">
                                            <i class="fas fa-cube"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="detail-value"><?php echo htmlspecialchars($pedido['producto_nombre']); ?></div>
                                        <div class="detail-label"><?php echo htmlspecialchars($pedido['material'] . ' - ' . $pedido['tecnologia']); ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="order-details">
                                <div class="detail-item">
                                    <span class="detail-label">Total</span>
                                    <span class="detail-value">$<?php echo number_format($pedido['total'], 2); ?> MXN</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Fecha</span>
                                    <span class="detail-value"><?php echo date('d/m/Y H:i', strtotime($pedido['fecha_creacion'])); ?></span>
                                </div>
                                <?php if ($pedido['fecha_entrega']): ?>
                                    <div class="detail-item">
                                        <span class="detail-label">Fecha Entrega</span>
                                        <span class="detail-value"><?php echo date('d/m/Y H:i', strtotime($pedido['fecha_entrega'])); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="order-actions">
                                <?php if ($pedido['estado'] === 'cotizacion'): ?>
                                    <button class="btn btn-primary" onclick="verCotizacion(<?php echo $pedido['id']; ?>)">
                                        <i class="fas fa-eye" style="margin-right: 0.5rem;"></i> Ver Cotización
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($pedido['estado'] === 'pendiente'): ?>
                                    <button class="btn btn-secondary" onclick="contactarImpresor(<?php echo $pedido['id']; ?>)">
                                        <i class="fas fa-phone" style="margin-right: 0.5rem;"></i> Contactar
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($pedido['estado'] === 'entregado'): ?>
                                    <button class="btn btn-success" onclick="calificarPedido(<?php echo $pedido['id']; ?>)">
                                        <i class="fas fa-star" style="margin-right: 0.5rem;"></i> Calificar
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-items">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>No tienes pedidos</h3>
                        <p>Aún no has realizado ningún pedido.</p>
                        <a href="../index.php" class="btn btn-primary" style="margin-top: 1rem;">
                            <i class="fas fa-plus" style="margin-right: 0.8rem;"></i> Hacer Pedido
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Mis Cotizaciones -->
            <div class="section">
                <h3><i class="fas fa-calculator"></i> Mis Cotizaciones</h3>
                
                <?php if (!empty($cotizaciones)): ?>
                    <?php foreach ($cotizaciones as $cotizacion): ?>
                        <div class="quote-card">
                            <div class="quote-header">
                                <span class="quote-id">Cotización #<?php echo $cotizacion['id']; ?></span>
                                <span class="quote-status status-<?php echo $cotizacion['estado']; ?>">
                                    <?php echo ucfirst($cotizacion['estado']); ?>
                                </span>
                            </div>
                            
                            <div class="quote-details">
                                <div class="detail-item">
                                    <span class="detail-label">Impresor</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($cotizacion['impresor_nombre'] . ' ' . $cotizacion['impresor_apellido']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Precio Total</span>
                                    <span class="detail-value">$<?php echo number_format($cotizacion['precio_total'], 2); ?> MXN</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Tiempo Estimado</span>
                                    <span class="detail-value"><?php echo $cotizacion['tiempo_estimado']; ?> horas</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Material</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($cotizacion['material_sugerido']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Fecha</span>
                                    <span class="detail-value"><?php echo date('d/m/Y H:i', strtotime($cotizacion['fecha_creacion'])); ?></span>
                                </div>
                            </div>
                            
                            <?php if (!empty($cotizacion['comentarios'])): ?>
                                <div class="detail-item" style="margin-bottom: 1rem;">
                                    <span class="detail-label">Comentarios</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($cotizacion['comentarios']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="quote-actions">
                                <?php if ($cotizacion['estado'] === 'pendiente'): ?>
                                    <button class="btn btn-success" onclick="aceptarCotizacion(<?php echo $cotizacion['id']; ?>)">
                                        <i class="fas fa-check" style="margin-right: 0.5rem;"></i> Aceptar
                                    </button>
                                    <button class="btn btn-danger" onclick="rechazarCotizacion(<?php echo $cotizacion['id']; ?>)">
                                        <i class="fas fa-times" style="margin-right: 0.5rem;"></i> Rechazar
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($cotizacion['estado'] === 'aceptada'): ?>
                                    <span class="btn btn-success" style="cursor: default;">
                                        <i class="fas fa-check" style="margin-right: 0.5rem;"></i> Cotización Aceptada
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-items">
                        <i class="fas fa-calculator"></i>
                        <h3>No tienes cotizaciones</h3>
                        <p>No tienes cotizaciones pendientes.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Acciones -->
        <div class="actions">
            <a href="../index.php" class="btn btn-primary">
                <i class="fas fa-home" style="margin-right: 0.5rem;"></i> Ir al Sitio
            </a>
            <a href="nuevo-pedido.php" class="btn btn-success">
                <i class="fas fa-plus" style="margin-right: 0.5rem;"></i> Nuevo Pedido
            </a>
            <a href="../logout.php" class="btn btn-secondary">
                <i class="fas fa-sign-out-alt" style="margin-right: 0.5rem;"></i> Cerrar Sesión
            </a>
        </div>
    </div>
    
    <script>
        function verCotizacion(pedidoId) {
            alert('Función de ver cotización en desarrollo');
        }
        
        function contactarImpresor(pedidoId) {
            alert('Función de contacto en desarrollo');
        }
        
        function calificarPedido(pedidoId) {
            alert('Función de calificación en desarrollo');
        }
        
        function aceptarCotizacion(cotizacionId) {
            if (confirm('¿Aceptar esta cotización?')) {
                fetch('update-quote-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'cotizacion_id=' + cotizacionId + '&estado=aceptada'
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
        
        function rechazarCotizacion(cotizacionId) {
            if (confirm('¿Rechazar esta cotización?')) {
                fetch('update-quote-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'cotizacion_id=' + cotizacionId + '&estado=rechazada'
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
