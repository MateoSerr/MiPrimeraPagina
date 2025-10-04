<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📧 Simulador Completo de Correos - Mi Tienda Online</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; text-align: center; }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .flow-step { background: white; margin: 1rem 0; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden; }
        .step-header { background: #007bff; color: white; padding: 1rem; font-size: 1.1rem; font-weight: bold; }
        .step-content { padding: 1.5rem; }
        .email-simulation { border: 2px dashed #28a745; background: #f8f9fa; padding: 1rem; margin: 1rem 0; border-radius: 8px; }
        .email-header { background: #28a745; color: white; padding: 0.5rem; margin: -1rem -1rem 1rem -1rem; border-radius: 6px 6px 0 0; }
        .email-body { background: white; padding: 1rem; border-radius: 0 0 6px 6px; }
        .btn { background: #28a745; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem; margin: 0.25rem; }
        .btn:hover { background: #1e7e34; transform: translateY(-1px); }
        .btn-blue { background: #007bff; }
        .btn-blue:hover { background: #0056b3; }
        .btn-orange { background: #fd7e14; }
        .btn-orange:hover { background: #e55d00; }
        .timeline { position: relative; padding-left: 30px; }
        .timeline::before { content: ''; position: absolute; left: 15px; top: 0; bottom: 0; width: 2px; background: #007bff; }
        .timeline-item { position: relative; margin: 1rem 0; padding: 1rem; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .timeline-item::before { content: ''; position: absolute; left: -24px; top: 20px; width: 8px; height: 8px; background: #28a745; border-radius: 50%; }
        .status { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .status-pending { background: #ffc107; color: #333; }
        .status-success { background: #28a745; color: white; }
        .status-info { background: #17a2b8; color: white; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 1rem 0; }
        .stat-card { background: white; padding: 1rem; border-radius: 8px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .stat-number { font-size: 2rem; font-weight: bold; color: #007bff; }
        .interactive-demo { background: white; padding: 1rem; border-radius: 8px; margin: 1rem 0; }
        .form-group { margin: 1rem 0; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 0.5rem; }
        .form-group input, .form-group select { width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📧 Simulador Completo de Correos</h1>
        <p>Ve exactamente qué correos se generan en cada paso del proceso de tu tienda</p>
    </div>

    <div class="container">
        <!-- Estadísticas rápidas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">3</div>
                <div>Tipos de Correos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">2</div>
                <div>Destinatarios</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">100%</div>
                <div>Automatizado</div>
            </div>
        </div>

        <!-- Flujo paso a paso -->
        <h2>🔄 Flujo Completo del Sistema</h2>

        <!-- Paso 1: Cliente hace checkout -->
        <div class="flow-step">
            <div class="step-header">
                1️⃣ Cliente Completa Checkout (Pedido #ORD001)
            </div>
            <div class="step-content">
                <p><strong>👤 Cliente:</strong> Juan Pérez (juan@ejemplo.com)</p>
                <p><strong>💰 Total:</strong> $999.99</p>
                <p><strong>📦 Productos:</strong> iPhone 15 Pro x 1</p>
                
                <h3>📧 Correos que se generan automáticamente:</h3>
                
                <!-- Correo al cliente -->
                <div class="email-simulation">
                    <div class="email-header">
                        📬 Correo al Cliente: juan@ejemplo.com
                    </div>
                    <div class="email-body">
                        <h4>🛒 Confirmación de Pago OXXO - Pedido #ORD001</h4>
                        <p><strong>Hola Juan,</strong></p>
                        <p>¡Tu pedido ha sido recibido exitosamente!</p>
                        
                        <h5>📋 Detalles:</h5>
                        <ul>
                            <li><strong>Pedido:</strong> ORD001</li>
                            <li><strong>Total:</strong> $999.99</li>
                            <li><strong>Fecha:</strong> <?php echo date('Y-m-d H:i:s'); ?></li>
                        </ul>
                        
                        <h5>💰 Para Pagar en OXXO:</h5>
                        <div style="background: #e9ecef; padding: 1rem; border-radius: 4px; margin: 1rem 0;">
                            <p><strong>🔖 Referencia:</strong> <span style="font-size: 1.2rem; color: #dc3545;">OXXO123456</span></p>
                            <p><strong>💰 Cantidad:</strong> $999.99</p>
                            <p><strong>⏰ Válido por:</strong> 48 horas</p>
                        </div>
                        
                        <h5>📋 Pasos:</h5>
                        <ol>
                            <li>📍 Ve a cualquier tienda OXXO</li>
                            <li>💳 Solicita realizar un pago</li>
                            <li>🔖 Proporciona la referencia: <strong>OXXO123456</strong></li>
                            <li>💰 Entrega exactamente $999.99</li>
                            <li>📄 Conserva tu comprobante</li>
                        </ol>
                        
                        <p><strong>✨ Estado del pedido:</strong> <span class="status status-pending">Pendiente de Pago</span></p>
                    </div>
                </div>

                <!-- Correo al admin -->
                <div class="email-simulation">
                    <div class="email-header">
                        🔔 Notificación al Admin: admin@mitiendaonline.com
                    </div>
                    <div class="email-body">
                        <h4>🚨 NUEVO PEDIDO RECIBIDO - ORD001</h4>
                        <p><strong>Se ha recibido un nuevo pedido que requiere tu atención:</strong></p>
                        
                        <table style="width:100%; border-collapse: collapse;">
                            <tr><td><strong>Cliente:</strong></td><td>Juan Pérez</td></tr>
                            <tr><td><strong>Email:</strong></td><td>juan@ejemplo.com</td></tr>
                            <tr><td><strong>Total:</strong></td><td>$999.99</td></tr>
                            <tr><td><strong>Método:</strong></td><td>Depósito OXXO</td></tr>
                            <tr><td><strong>Referencia:</strong></td><td>OXXO123456</td></tr>
                            <tr><td><strong>Estado:</strong></td><td><span class="status status-pending">Pendiente de Pago</span></td></tr>
                        </table>
                        
                        <div style="background: #fff3cd; padding: 1rem; margin: 1rem 0; border-radius: 4px;">
                            <p><strong>⚠️ Acción Requerida:</strong></p>
                            <p>Mantente atento a este pedido. El cliente tiene 48 horas para pagar en OXXO antes de que expire la referencia.</p>
                        </div>
                        
                        <p><a href="#" style="background: #007bff; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px;">🔗 Ver en Panel de Admin</a></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paso 2: Cliente paga -->
        <div class="flow-step">
            <div class="step-header">
                2️⃣ Cliente Va a OXXO y Paga
            </div>
            <div class="step-content">
                <p><strong>🏪 Ubicación:</strong> OXXO Avenida Principal</p>
                <p><strong>💰 Cantidad pagada:</strong> $999.99</p>
                <p><strong>🔖 Referencia usada:</strong> OXXO123456</p>
                <p><strong>📄 El cliente conserva su comprobante</strong></p>
                
                <div class="timeline">
                    <div class="timeline-item">
                        <h4>📞 El cliente se pone en contacto</h4>
                        <p>"Hola, ya pagué mi pedido ORD001 en OXXO con la referencia OXXO123456"</p>
                    </div>
                    <div class="timeline-item">
                        <h4>🔍 Administrador verifica el pago</h4>
                        <p>El admin accede al sistema para confirmar el pago</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paso 3: Admin verifica pago -->
        <div class="flow-step">
            <div class="step-header">
                3️⃣ Admin Verifica el Pago y Confirma
            </div>
            <div class="step-content">
                <p><strong>👨‍💼 Admin:</strong> Accede al panel de administración</p>
                <p><strong>✅ Acción:</strong> Cambia estado de "Pendiente" a "Pagado"</p>
                
                <h3>📧 Correo que se genera automáticamente:</h3>
                
                <!-- Correo de confirmación final -->
                <div class="email-simulation">
                    <div class="email-header">
                        ✅ Confirmación Final: juan@ejemplo.com
                    </div>
                    <div class="email-body">
                        <h4>🎉 ¡Pago Confirmado Exitosamente!</h4>
                        
                        <p><strong>Estimado/a Juan Pérez,</strong></p>
                        
                        <p>¡Excelente noticia! Hemos recibido y confirmado tu pago por depósito OXXO.</p>
                        
                        <h5>🎯 Tu Pedido Está En Proceso:</h5>
                        <ul>
                            <li><strong>Número:</strong> ORD001</li>
                            <li><strong>Estado:</strong> <span class="status status-success">Pagado ✓</span></li>
                            <li><strong>Motal pagado:</strong> $999.99</li>
                            <li><strong>Confirmado:</strong> <?php echo date('Y-m-d H:i:s'); ?></li>
                        </ul>
                        
                        <h5>📦 Próximos Pasos:</h5>
                        <div class="timeline">
                            <div class="timeline-item">
                                <strong>✅ Pago confirmado</strong> <span class="status status-success">COMPLETADO</span>
                            </div>
                            <div class="timeline-item">
                                <strong>📦 Preparando tu pedido</strong> <span class="status status-info">EN PROCESO</span>
                            </div>
                            <div class="timeline-item">
                                <strong>🚚 Enviando en 24-48 horas</strong> <span class="status status-pending">PRÓXIMO</span>
                            </div>
                            <div class="timeline-item">
                                <strong>📬 Recibirás código de seguimiento</strong> <span class="status status-pending">PRÓXIMO</span>
                            </div>
                        </div>
                        
                        <h5>📞 Contacto y Soporte:</h5>
                        <ul>
                            <li>📧 <strong>Email:</strong> soporte@mitiendaonline.com</li>
                            <li>📞 <strong>Teléfono:</strong> (55) 1234-5678</li>
                            <li>💬 <strong>Chat en línea:</strong> Disponible 24/7</li>
                        </ul>
                        
                        <p style="background: #d4edda; padding: 1rem; border-radius: 4px; margin: 1rem 0;">
                            <strong>🙏 ¡Gracias por tu compra!</strong><br>
                            Apreciamos tu preferencia y nos aseguraremos de que recibas tu pedido pronto.
                        </p>
                        
                        <p><strong>Saludos cordiales,</strong><br>Equipo de Mi Tienda Online</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Simulador interactivo -->
        <div class="flow-step">
            <div class="step-header">
                🧪 Simulador Interactivo - Prueba tu Propio Flujo
            </div>
            <div class="step-content">
                <div class="interactive-demo">
                    <h3>Crea tu propio pedido de prueba:</h3>
                    
                    <form id="simulator-form">
                        <div class="form-group">
                            <label>👤 Nombre del Cliente:</label>
                            <input type="text" id="customer-name" placeholder="Juan Pérez" value="Juan Pérez">
                        </div>
                        
                        <div class="form-group">
                            <label>📧 Email del Cliente:</label>
                            <input type="email" id="customer-email" placeholder="juan@ejemplo.com" value="juan@ejemplo.com">
                        </div>
                        
                        <div class="form-group">
                            <label>📦 Producto:</label>
                            <select id="product">
                                <option value="iPhone 15 Pro - $999.99">iPhone 15 Pro - $999.99</option>
                                <option value="Samsung Galaxy - $799.99">Samsung Galaxy - $799.99</option>
                                <option value="MacBook Pro - $1,999.99">MacBook Pro - $1,999.99</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>💰 Total:</label>
                            <input type="text" id="total" placeholder="$999.99" value="$999.99">
                        </div>
                        
                        <button type="button" class="btn btn-blue" onclick="simulateCheckout()">🛒 Simular Checkout</button>
                        <button type="button" class="btn btn-orange" onclick="simulatePayment()">💳 Simular Pago en OXXO</button>
                        <button type="button" class="btn" onclick="simulateVerification()">✅ Simular Verificación Admin</button>
                    </form>
                    
                    <div id="simulation-results" style="margin-top: 1rem;"></div>
                </div>
            </div>
        </div>

        <!-- Resumen del sistema -->
        <div class="flow-step">
            <div class="step-header">
                📊 Resumen del Sistema de Correos
            </div>
            <div class="step-content">
                <h3>🎯 Lo que tienes implementado:</h3>
                
                <div style="background: #d4edda; padding: 1rem; border-radius: 4px; margin: 1rem 0;">
                    <h4>✅ Sistema Completamente Funcional</h4>
                    <ul>
                        <li><strong>📧 Templates de correo:</strong> HTML profesionales</li>
                        <li><strong>🔄 Flujo automatizado:</strong> Se activan en checkout y verificación</li>
                        <li><strong>💾 Logs del sistema:</strong> Guardados para revisión</li>
                        <li><strong>🎨 Diseño responsive:</strong> Se ven perfectos en móvil</li>
                        <li><strong>📱 100% automático:</strong> Sin intervención manual</li>
                    </ul>
                </div>
                
                <h3>🔄 Flujo de Trabajo:</h3>
                <table style="width:100%; border-collapse: collapse; margin: 1rem 0;">
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 0.5rem; text-align: left;">Momento</th>
                        <th style="padding: 0.5rem; text-align: left;">Correo</th>
                        <th style="padding: 0.5rem; text-align: left;">Destinatario</th>
                        <th style="padding: 0.5rem; text-align: left;">Estado</th>
                    </tr>
                    <tr>
                        <td style="padding: 0.5rem; border-bottom: 1px solid #dee2e6;">Orden creada</td>
                        <td style="padding: 0.5rem; border-bottom: 1px solid #dee2e6;">Confirmación OXXO</td>
                        <td style="padding: 0.5rem; border-bottom: 1px solid #dee2e6;">Cliente</td>
                        <td style="padding: 0.5rem; border-bottom: 1px solid #dee2e6;"><span class="status status-success">✅ Listo</span></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.5rem; border-bottom: 1px solid #dee2e6;">Orden creada</td>
                        <td style="padding: 0.5rem; border-bottom: 1px solid #dee2e6;">Notificación Admin</td>
                        <td style="padding: 0.5rem; border-bottom: 1px solid #dee2e6;">Admin</td>
                        <td style="padding: 0.5rem; border-bottom: 1px solid #dee2e6;"><span class="status status-success">✅ Listo</span></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.5rem;">Pago verificado</td>
                        <td style="padding: 0.5rem;">Confirmación Final</td>
                        <td style="padding: 0.5rem;">Cliente</td>
                        <td style="padding: 0.5rem;"><span class="status status-success">✅ Listo</span></td>
                    </tr>
                </table>
                
                <h3>🚀 Próximos Pasos:</h3>
                <p>Tu sistema está <strong>100% listo</strong>. Puedes:</p>
                <ol>
                    <li><strong>📝 Mantenerlo como simulador:</strong> Para desarrollo y testing</li>
                    <li><strong>📧 Configure correos reales:</strong> Cuando necesites envío real</li>
                    <li><strong>🔄 Probar el flujo completo:</strong> Desde agregar productos hasta checkout</li>
                </ol>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <h3>🎮 ¿Qué quieres hacer ahora?</h3>
                    <a href="products.php" class="btn btn-blue">🛒 Probar Checkout Real</a>
                    <a href="email-center.php" class="btn">📧 Ver Centro de Correos</a>
                    <a href="debug-mail-problem.php" class="btn btn-orange">⚙️ Configurar Correos Reales</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function simulateCheckout() {
            const customerName = document.getElementById('customer-name').value;
            const customerEmail = document.getElementById('customer-email').value;
            const product = document.getElementById('product').value;
            const total = document.getElementById('total').value;
            
            const results = document.getElementById('simulation-results');
            results.innerHTML = `
                <div class="email-simulation">
                    <div class="email-header">📧 Checkout Simulado - ${customerEmail}</div>
                    <div class="email-body">
                        <h4>¡Pedido creado exitosamente!</h4>
                        <p><strong>Cliente:</strong> ${customerName}</p>
                        <p><strong>Email:</strong> ${customerEmail}</p>
                        <p><strong>Producto:</strong> ${product}</p>
                        <p><strong>Total:</strong> ${total}</p>
                        <p><strong>Estado:</strong> <span class="status status-pending">Pendiente de Pago</span></p>
                        <div style="background: #e1f5fe; padding: 1rem; border-radius: 4px; margin: 1rem 0;">
                            <p>📧 <strong>Correos que se enviarían:</strong></p>
                            <ul>
                                <li>Confirmación OXXO → ${customerEmail}</li>
                                <li>Notificación Admin → admin@mitiendaonline.com</li>
                            </ul>
                        </div>
                    </div>
                </div>
            `;
        }
        
        function simulatePayment() {
            const customerName = document.getElementById('customer-name').value;
            const customerEmail = document.getElementById('customer-email').value;
            
            const results = document.getElementById('simulation-results');
            results.innerHTML += `
                <div class="email-simulation">
                    <div class="email-header">💳 Pago OXXO Simulado</div>
                    <div class="email-body">
                        <h4>¡Pago realizado en OXXO!</h4>
                        <p><strong>Cliente:</strong> ${customerName}</p>
                        <p><strong>Referencia:</strong> OXXO123XY</p>
                        <p><strong>Ubicación:</strong> OXXO Centro</p>
                        <p><strong>Próximo paso:</strong> Admin debe verificar el pago</p>
                        <div style="background: #fff3cd; padding: 1rem; border-radius: 4px; margin: 1rem 0;">
                            <p>⚠️ <strong>El cliente debería contactar al admin para reportar el pago</strong></p>
                        </div>
                    </div>
                </div>
            `;
        }
        
        function simulateVerification() {
            const customerName = document.getElementById('customer-name').value;
            const customerEmail = document.getElementById('customer-email').value;
            
            const results = document.getElementById('simulation-results');
            results.innerHTML += `
                <div class="email-simulation">
                    <div class="email-header">✅ Verificación Admin Simulada</div>
                    <div class="email-body">
                        <h4>¡Pago confirmado por admin!</h4>
                        <p><strong>Acción:</strong> Admin cambió estado a "Pagado"</p>
                        <p><strong>Cliente:</strong> ${customerName}</p>
                        <div style="background: #d4edda; padding: 1rem; border-radius: 4px; margin: 1rem 0;">
                            <p>📧 <strong>Correo automático enviado a:</strong> ${customerEmail}</p>
                            <p><strong>Contenido:</strong> "¡Pago confirmado! Tu pedido está en proceso"</p>
                            <p><strong>Estado nuevo:</strong> <span class="status status-success">Pagado ✓</span></p>
                        </div>
                    </div>
                </div>
            `;
        }
    </script>
</body>
</html>
