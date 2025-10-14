<?php
require_once '../config/database.php';
require_once '../config/session-manager.php';

// VERIFICACIÓN DE IMPRESOR usando el nuevo sistema
SessionManager::requireRole('impresor');

// Obtener datos específicos del impresor
try {
    $db = Database::getInstance();
    $connection = $db->getConnection();
    
    $impresorId = $_SESSION['user_id'];
    
    // Pedidos asignados al impresor
    $pedidosAsignados = $connection->prepare("
        SELECT p.*, u.nombre, u.apellido, 'Pedido Personalizado' as producto_nombre, 'PLA' as material, 'FDM' as tecnologia
        FROM pedidos p
        JOIN usuarios u ON p.cliente_id = u.id
        WHERE p.impresor_id = ? AND p.estado IN ('pendiente', 'en_impresion')
        ORDER BY p.fecha_creacion DESC
    ");
    $pedidosAsignados->execute([$impresorId]);
    $pedidos = $pedidosAsignados->fetchAll(PDO::FETCH_ASSOC);
    
    // Cotizaciones pendientes
    $cotizacionesPendientes = $connection->prepare("
        SELECT c.*, u.nombre, u.apellido, u.email, 'Pedido Personalizado' as producto_nombre
        FROM cotizaciones c
        JOIN usuarios u ON c.cliente_id = u.id
        WHERE c.impresor_id = ? AND c.estado = 'pendiente'
        ORDER BY c.fecha_creacion DESC
    ");
    $cotizacionesPendientes->execute([$impresorId]);
    $cotizaciones = $cotizacionesPendientes->fetchAll(PDO::FETCH_ASSOC);
    
    // Estadísticas del impresor
    $totalImpresiones = $connection->prepare("
        SELECT COUNT(*) as total FROM pedidos 
        WHERE impresor_id = ? AND estado = 'listo'
    ");
    $totalImpresiones->execute([$impresorId]);
    $totalImpresionesCount = $totalImpresiones->fetch()['total'];
    
    $cotizacionesRealizadas = $connection->prepare("
        SELECT COUNT(*) as total FROM cotizaciones 
        WHERE impresor_id = ? AND estado = 'aceptada'
    ");
    $cotizacionesRealizadas->execute([$impresorId]);
    $cotizacionesRealizadasCount = $cotizacionesRealizadas->fetch()['total'];
    
    $pedidosEnProceso = $connection->prepare("
        SELECT COUNT(*) as total FROM pedidos 
        WHERE impresor_id = ? AND estado = 'en_impresion'
    ");
    $pedidosEnProceso->execute([$impresorId]);
    $pedidosEnProcesoCount = $pedidosEnProceso->fetch()['total'];
    
} catch (PDOException $e) {
    $pedidos = $cotizaciones = [];
    $totalImpresionesCount = $cotizacionesRealizadasCount = $pedidosEnProcesoCount = 0;
    $error_message = "Error al cargar datos: " . $e->getMessage();
}

$impresorName = $_SESSION['user_name'] ?? $_SESSION['first_name'] ?? 'Impresor';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🖨️ Dashboard Impresor - Impresión 3D GDL</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fd7e14 0%, #ffc107 100%);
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
            color: #fd7e14;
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
            color: #fd7e14;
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
            color: #fd7e14;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        
        .order-card, .quote-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #fd7e14;
        }
        
        .order-header, .quote-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .order-id, .quote-id {
            font-weight: bold;
            color: #fd7e14;
            font-size: 1.1rem;
        }
        
        .order-status, .quote-status {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-pendiente { background: #fff3cd; color: #856404; }
        .status-en_impresion { background: #d1ecf1; color: #0c5460; }
        .status-aceptada { background: #d4edda; color: #155724; }
        .status-pendiente { background: #fff3cd; color: #856404; }
        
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
            background: #fd7e14;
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
        
        .btn-warning {
            background: #ffc107;
            color: #333;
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
            <h1><i class="fas fa-print"></i> Dashboard Impresor</h1>
            <p>Bienvenido, <?php echo htmlspecialchars($impresorName); ?> - Impresión 3D GDL</p>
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
                <div class="stat-number"><?php echo $totalImpresionesCount; ?></div>
                <div class="stat-label">Impresiones Completadas</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calculator"></i></div>
                <div class="stat-number"><?php echo $cotizacionesRealizadasCount; ?></div>
                <div class="stat-label">Cotizaciones Aceptadas</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-cog"></i></div>
                <div class="stat-number"><?php echo $pedidosEnProcesoCount; ?></div>
                <div class="stat-label">En Proceso</div>
            </div>
        </div>
        
        <!-- Contenido Principal -->
        <div class="content-grid">
            <!-- Pedidos Asignados -->
            <div class="section">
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
                                    <span class="detail-label">Producto</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($pedido['producto_nombre'] ?? 'N/A'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Material</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($pedido['material'] ?? 'N/A'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Tecnología</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($pedido['tecnologia'] ?? 'N/A'); ?></span>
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
                            
                            <div class="order-actions">
                                <?php if ($pedido['estado'] === 'pendiente'): ?>
                                    <button class="btn btn-primary" onclick="marcarEnImpresion(<?php echo $pedido['id']; ?>)">
                                        <i class="fas fa-play"></i> Iniciar Impresión
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($pedido['estado'] === 'en_impresion'): ?>
                                    <button class="btn btn-success" onclick="marcarListo(<?php echo $pedido['id']; ?>)">
                                        <i class="fas fa-check"></i> Marcar como Listo
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-items">
                        <i class="fas fa-print"></i>
                        <h3>No hay pedidos asignados</h3>
                        <p>No tienes pedidos pendientes de impresión en este momento.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Cotizaciones Pendientes -->
            <div class="section">
                <h3><i class="fas fa-calculator"></i> Cotizaciones Pendientes</h3>
                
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
                                    <span class="detail-label">Cliente</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($cotizacion['nombre'] . ' ' . $cotizacion['apellido']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Email</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($cotizacion['email']); ?></span>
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
                                <button class="btn btn-success" onclick="aceptarCotizacion(<?php echo $cotizacion['id']; ?>)">
                                    <i class="fas fa-check"></i> Aceptar
                                </button>
                                <button class="btn btn-warning" onclick="modificarCotizacion(<?php echo $cotizacion['id']; ?>)">
                                    <i class="fas fa-edit"></i> Modificar
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-items">
                        <i class="fas fa-calculator"></i>
                        <h3>No hay cotizaciones pendientes</h3>
                        <p>No tienes cotizaciones pendientes de revisión.</p>
                    </div>
                <?php endif; ?>
            </div>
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
        function marcarEnImpresion(pedidoId) {
            if (confirm('¿Iniciar impresión de este pedido?')) {
                fetch('update-order-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'pedido_id=' + pedidoId + '&estado=en_impresion'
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
        
        function marcarListo(pedidoId) {
            if (confirm('¿Marcar pedido como listo para entrega?')) {
                fetch('update-order-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'pedido_id=' + pedidoId + '&estado=listo'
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
        
        function modificarCotizacion(cotizacionId) {
            // Aquí podrías abrir un modal o redirigir a una página de edición
            alert('Función de modificación en desarrollo');
        }
    </script>
</body>
</html>
