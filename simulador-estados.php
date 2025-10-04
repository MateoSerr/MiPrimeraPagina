<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔄 Simulador de Estados - Mi Tienda Online</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .state-flow { display: flex; justify-content: space-between; align-items: center; margin: 2rem 0; }
        .state-box { flex: 1; text-align: center; margin: 0 1rem; padding: 1rem; border-radius: 8px; border: 3px solid #ccc; background: white; }
        .state-box.active { border-color: #28a745; background: #d4edda; }
        .state-box.completed { border-color: #6c757d; background: #e9ecef; }
        .state-title { font-weight: bold; font-size: 1.1rem; margin-bottom: 0.5rem; }
        .state-icon { font-size: 2rem; margin-bottom: 0.5rem; }
        .order-demo { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin: 2rem 0; }
        .order-header { background: #007bff; color: white; padding: 1rem; margin: -2rem -2rem 1rem -2rem; border-radius: 12px 12px 0 0; }
        .btn { background: #28a745; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem; margin: 0.25rem; }
        .btn:hover { background: #1e7e34; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #545b62; }
        .timeline { position: relative; padding: 2rem 0; }
        .timeline-item { position: relative; margin: 2rem 0; padding-left: 40px; }
        .timeline-item::before { content: ''; position: absolute; left: 0; top: 0; bottom: -2rem; width: 2px; background: #007bff; }
        .timeline-item::after { content: ''; position: absolute; left: -6px; top: 6px; width: 14px; height: 14px; background: white; border: 2px solid #007b745; border-radius: 50%; }
        .timeline-item.active::after { background: #28a745; }
        .timeline-item.completed::after { background: #28a745; }
        .timeline-content { background: white; padding: 1rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .email-preview { background: #f8f9fa; border: 1px dashed #28a745; padding: 1rem; margin: 1rem 0; border-radius: 4px; }
        .status-badge { padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: bold; } 
        .status-pending { background: #ffc107; color: #333; }
        .status-success { background: #28a745; color: white; }
        .status-info { background: #17a2b8; color: white; }
        .action-buttons { text-align: center; margin: 2rem 0; }
        .log-section { background: #f8f9fa; padding: 1rem; border-radius: 8px; margin: 1rem 0; }
        .log-entry { padding: 0.5rem; border-bottom: 1px solid #dee2e6; font-family: monospace; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔄 Simulador de Estados de Pedidos</h1>
        
        <!-- Estado actual visual -->
        <div class="state-flow">
            <div class="state-box completed" id="state-new">
                <div class="state-icon">🎯</div>
                <div class="state-title">Nuevo Pedido</div>
                <div>Cliente crea pedido</div>
            </div>
            <div class="state-box active" id="state-pending">
                <div class="state-icon">⏳</div>
                <div class="state-title">Pendiente Pago</div>
                <div>Esperando pago OXXO</div>
            </div>
            <div class="state-box completed" id="state-paid">
                <div class="state-icon">✅</div>
                <div class="state-title">Pagado</div>
                <div>Pago confirmado</div>
            </div>
            <div class="state-box completed" id="state-processing">
                <div class="state-icon">📦</div>
                <div class="state-title">En Proceso</div>
                <div>Preparando pedido</div>
            </div>
            <div class="state-box completed" id="state-shipped">
                <div class="state-icon">🚚</div>
                <div class="state-title">Enviado</div>
                <div>En camino al cliente</div>
            </div>
        </div>

        <!-- Demo de orden -->
        <div class="order-demo">
            <div class="order-header">
                <h2>📋 Orden #ORD001 - iPhone 15 Pro</h2>
                <p>Cliente: Juan Pérez | Total: $999.99</p>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Panel izquierdo: Estados -->
                <div>
                    <h3>🔄 Estados Detallados:</h3>
                    
                    <div class="timeline">
                        <div class="timeline-item completed">
                            <div class="timeline-content">
                                <h4>🎯 Pedido Creado</h4>
                                <p><strong>Momento:</strong> Cliente completa checkout</p>
                                <p><strong>Estado:</strong> <span class="status-badge status-info">Nuevo</span></p>
                                <div class="email-preview">
                                    <strong>📧 Correos enviados:</strong><br>
                                    • Confirmación OXXO → Cliente<br>
                                    • Notificación → Admin
                                </div>
                            </div>
                        </div>
                        
                        <div class="timeline-item active">
                            <div class="timeline-content">
                                <h4>⏳ Pendiente de Pago</h4>
                                <p><strong>Duración:</strong> Máximo 48 horas</p>
                                <p><strong>Estado:</strong> <span class="status-badge status-pending">Esperando Pago</span></p>
                                <p><strong>Referencia OXXO:</strong> <code>OXXO123456</code></p>
                                <div class="email-preview">
                                    <strong>👤 Cliente debe:</strong><br>
                                    • Ir a OXXO<br>
                                    • Pagar $999.99<br>
                                    • Usar referencia OXXO123456
                                </div>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <h4>✅ Pago Confirmado</h4>
                                <p><strong>Trigger:</strong> Admin verifica el pago</p>
                                <p><strong>Estado:</strong> <span class="status-badge status-success">Pagado</span></p>
                                <div class="email-preview">
                                    <strong>📧 Correo automático:</strong><br>
                                    "¡Pago confirmado! Tu pedido está en proceso"
                                </div>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <h4>📦 En Preparación</h4>
                                <p><strong>Duración:</strong> 24 horas</p>
                                <p><strong>Estado:</strong> <span class="status-badge status-info">Procesando</span></p>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <h4>🚚 Enviado</h4>
                                <p><strong>Tracking:</strong> Disponible</p>
                                <p><strong>Estado:</strong> <span class="status-badge status-info">En Tránsito</span></p>
                                <p><strong>ETA:</strong> 2-3 días hábiles</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Panel derecho: Simulación -->
                <div>
                    <h3>🎮 Simulador de Acciones:</h3>
                    
                    <div class="action-buttons">
                        <button class="btn" onclick="simulatePayment()">💳 Simular Pago OXXO</button>
                        <button class="btn btn-secondary" onclick="simulateVerification()">🔍 Admin Verifica Pago</button>
                        <button class="btn btn-secondary" onclick="simulateShipping()">📦 Simular Envío</button>
                        <button class="btn btn-secondary" onclick="simulateDelivered()">🏠 Marcar Entregado</button>
                    </div>
                    
                    <div class="log-section">
                        <h4>📝 Log de Actividades:</h4>
                        <div id="activity-log" style="max-height: 300px; overflow-y: auto;">
                            <div class="log-entry">
                                <strong>[2024-01-15 10:30:00]</strong> Pedido #ORD001 creado por Juan Pérez<br>
                                <strong>Estado:</strong> Nuevo → Pendiente Pago
                            </div>
                            <div class="log-entry">
                                <strong>[2024-01-15 10:30:01]</strong> Correos enviados ✓<br>
                                • Confirmación OXXO → juan@ejemplo.com<br>
                                • Notificación Admin → admin@mitiendaonline.com
                            </div>
                            <div class="log-entry">
                                <strong>[2024-01-15 10:30:02]</strong> Referencia OXXO generada: OXXO123456<br>
                                <strong>Válida por:</strong> 48 horas
                            </div>
                        </div>
                    </div>
                    
                    <div class="email-preview">
                        <h4>📊 Estadísticas de Pedido:</h4>
                        <ul>
                            <li><strong>👤 Cliente:</strong> Juan Pérez (juan@ejemplo.com)</li>
                            <li><strong>📦 Producto:</strong> iPhone 15 Pro</li>
                            <li><strong>💰 Total:</strong> $999.99</li>
                            <li><strong>📅 Creado:</strong> 2024-01-15 10:30:00</li>
                            <li><strong>⏱️ Tiempo transcurrido:</strong> <span id="time-elapsed">5 minutos</span></li>
                            <li><strong>🔖 Referencia:</strong> OXXO123456</li>
                            <li><strong>📍 Ubicación:</strong> OXXO disponible más cercano</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Centro de control admin -->
        <div class="order-demo">
            <div class="order-header">
                <h2>🎛️ Panel de Control Admin</h2>
                <p>Gestiona el estado de los pedidos pendientes</p>
            </div>
            
            <h3>📋 Lista de Pedidos Pendientes:</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 0.75rem; text-align: left;">Pedido</th>
                        <th style="padding: 0.75rem; text-align: left;">Cliente</th>
                        <th style="padding: 0.75rem; text-align: left;">Total</th>
                        <th style="padding: 0.75rem; text-align: left;">Estado</th>
                        <th style="padding: 0.75rem; text-align: left;">Tiempo</th>
                        <th style="padding: 0.75rem; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 0.75rem;">ORD001</td>
                        <td style="padding: 0.75rem;">Juan Pérez</td>
                        <td style="padding: 0.75rem;">$999.99</td>
                        <td style="padding: 0.75rem;"><span class="status-badge status-pending">Pendiente</span></td>
                        <td style="padding: 0.75rem;">Hace 5 min</td>
                        <td style="padding: 0.75rem; text-align: center;">
                            <button class="btn" style="padding: 0.5rem; font-size: 0.9rem;" onclick="markAsPaid('ORD001')">✅ Confirmar Pago</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <div style="margin-top: 2rem;">
                <h3>🔍 Actividades Recientes:</h3>
                <div class="log-section">
                    <div class="log-entry">
                        <strong>[10:35:00]</strong> Admin revisó pedido ORD001<br>
                        <strong>Acción:</strong> Estado visible en panel
                    </div>
                    <div class="log-entry">
                        <strong>[10:32:00]</strong> Sistema envió notificación admin<br>
                        <strong>Correo:</strong> "NUEVO PEDIDO - ORD001"
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Enlaces útiles -->
        <div style="text-align: center; margin-top: 2rem;">
            <h3>🔗 Enlaces Útiles:</h3>
            <a href="simulador-correos.php" class="btn">📧 Simulador de Correos</a>
            <a href="email-center.php" class="btn">📮 Centro de Correos</a>
            <a href="cart.php" class="btn">🛒 Probar Checkout Real</a>
            <a href="admin/payments-oxxo.php" class="btn">🎛️ Panel Admin Real</a>
        </div>
    </div>

    <script>
        function simulatePayment() {
            const log = document.getElementById('activity-log');
            const now = new Date().toLocaleString();
            log.innerHTML += `
                <div class="log-entry">
                    <strong>[${now}]</strong> Cliente pagó en OXXO ✓<br>
                    <strong>Referencia:</strong> OXXO123456 | <strong>Monto:</strong> $999.99
                </div>
            `;
            
            // Cambiar estado visual
            document.getElementById('state-pending').className = 'state-box completed';
            document.getElementById('state-paid').className = 'state-box active';
            
            alert('💳 ¡Cliente pagó en OXXO! Ahora el admin debe verificar.');
        }
        
        function simulateVerification() {
            const log = document.getElementById('activity-log');
            const now = new Date().toLocaleString();
            log.innerHTML += `
                <div class="log-entry">
                    <strong>[${now}]</strong> Admin verificó pago ✓<br>
                    <strong>Estado nuevo:</strong> Pagado → En Proceso
                </div>
                <div class="log-entry">
                    <strong>[${now}]</strong> Correo confirmación enviado ✓<br>
                    <strong>Para:</strong> juan@ejemplo.com
                </div>
            `;
            
            // Cambiar estado visual
            document.getElementById('state-paid').className = 'state-box completed';
            document.getElementById('state-processing').className = 'state-box active';
            
            alert('✅ ¡Pago confirmado! Cliente recibirá email de confirmación.');
        }
        
        function simulateShipping() {
            const log = document.getElementById('activity-log');
            const now = new Date().toLocaleString();
            log.innerHTML += `
                <div class="log-entry">
                    <strong>[${now}]</strong> Pedido preparado y enviado 🚚<br>
                    <strong>Tracking:</strong> MEX123456789 | <strong>ETA:</strong> 2-3 días
                </div>
            `;
            
            document.getElementById('state-processing').className = 'state-box completed';
            document.getElementById('state-shipped').className = 'state-box active';
            
            alert('📦 ¡Pedido enviado! Cliente recibirá código de seguimiento.');
        }
        
        function simulateDelivered() {
            const log = document.getElementById('activity-log');
            const now = new Date().toLocaleString();
            log.innerHTML += `
                <div class="log-entry">
                    <strong>[${now}]</strong> Pedido entregado exitosamente 🏠<br>
                    <strong>Entrega:</strong> Firmada por Juan Pérez
                </div>
            `;
            
            document.getElementById('state-shipped').className = 'state-box completed';
            alert('🏠 ¡Pedido entregado! Proceso completado completamente.');
        }
        
        function markAsPaid(orderNumber) {
            if (confirm(`¿Confirmar que el pedido ${orderNumber} fue pagado?`)) {
                simulateVerification();
            }
        }
        
        // Actualizar tiempo transcurrido cada minuto
        setInterval(() => {
            const elapsed = document.getElementById('time-elapsed');
            const currentTime = new Date().getMinutes() % 60;
            elapsed.textContent = `${currentTime} minutos`;
        }, 60000);
    </script>
</body>
</html>
