<?php
// Email Center - Ver todos los correos que se generarían
echo "<h1>📧 Centro de Correos - Vista de Desarrollo</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:2rem;} .email-item{border:1px solid #ccc;margin:1rem 0;padding:1rem;border-radius:8px;} .email-header{background:#007bff;color:white;padding:0.5rem;margin:-1rem -1rem 1rem -1rem;border-radius:8px 8px 0 0;} .email-content{background:#f8f9fa;padding:1rem;border-radius:4px;} .btn{background:#28a745;color:white;padding:0.5rem 1rem;border:none;border-radius:4px;cursor:pointer;}</style>";

// Simular diferentes tipos de correos
$emails = [
    [
        'type' => 'OXXO Pre-Confirmación',
        'to' => 'cliente@ejemplo.com',
        'subject' => 'Confirmación de Pago OXXO - Pedido #ORD001',
        'content' => '
        <h2>🛒 ¡Gracias por tu pedido!</h2>
        <p><strong>Estimado/a Cliente,</strong></p>
        
        <p>Tu pedido ha sido recibido exitosamente y está pendiente de pago.</p>
        
        <h3>📋 Detalles del Pedido:</h3>
        <ul>
            <li><strong>Número de orden:</strong> ORD001</li>
            <li><strong>Total:</strong> $999.99</li>
            <li><strong>Método de pago:</strong> Depósito OXXO</li>
        </ul>
        
        <h3>💰 Instrucciones de Pago:</h3>
        <ol>
            <li>📍 Ve a cualquier tienda OXXO</li>
            <li>💳 Solicita realizar un pago</li>
            <li>🔖 Proporciona esta referencia: <strong>OXXO123456</strong></li>
            <li>💰 Entrega la cantidad exacta: $999.99</li>
            <li>📄 Conserva tu comprobante</li>
        </ol>
        
        <p><strong>⏰ Importante:</strong> Tienes 48 horas para realizar el pago.</p>
        <p><strong>📞 Contacto:</strong> Si tienes dudas, contáctanos al (55) 1234-5678</p>
        
        <p>Saludos,<br>Equipo de Mi Tienda Online</p>'
    ],
    [
        'type' => 'Notificación Admin - Nuevo Pedido',
        'to' => 'admin@mitiendaonline.com',
        'subject' => 'NUEVO PEDIDO - ORD001 ($999.99)',
        'content' => '
        <h2>🚨 NUEVO PEDIDO RECIBIDO</h2>
        
        <h3>📊 Resumen del Pedido:</h3>
        <table style="border-collapse:collapse;width:100%;">
            <tr><td><strong>Número:</strong></td><td>ORD001</td></tr>
            <tr><td><strong>Cliente:</strong></td><td>Juan Pérez</td></tr>
            <tr><td><strong>Email:</strong></td><td>cliente@ejemplo.com</td></tr>
            <tr><td><strong>Total:</strong></td><td>$999.99</td></tr>
            <tr><td><strong>Método:</strong></td><td>Depósito OXXO</td></tr>
            <tr><td><strong>Referencia:</strong></td><td>OXXO123456</td></tr>
        </table>
        
        <h3>📦 Productos:</h3>
        <ul>
			<li>iPhone 15 Pro x 1 - $999.99</li>
        </ul>
        
        <h3>📍 Dirección de Envío:</h3>
        <p>Calle Ejemplo 123<br>Ciudad, CP 01234<br>México</p>
        
        <p><strong>⏰ Estado:</strong> Pendiente de pago</p>
        <p><strong>🎯 Acción requerida:</strong> Esperar que el cliente realice el pago en OXXO</p>
        
        <p><a href="' . SITE_URL . '/admin/payments-oxxo.php" style="background:#007bff;color:white;padding:0.5rem 1rem;text-decoration:none;border-radius:4px;">🔗 Ver y Gestionar Pedido</a></p>'
    ],
    [
        'type' => 'Confirmación Pago Verificado',
        'to' => 'cliente@ejemplo.com',
        'subject' => '✅ Pago Confirmado - Pedido #ORD001',
        'content' => '
        <h2>✅ ¡Pago Confirmado Exitosamente!</h2>
        
        <p><strong>Estimado/a Juan Pérez,</strong></p>
        
        <p>¡Excelente noticia! Hemos recibido y confirmado tu pago por depósito OXXO.</p>
        
        <h3>🎉 Tu Pedido Está En Proceso:</h3>
        <ul>
            <li><strong>Número de orden:</strong> ORD001</li>
            <li><strong>Estado actual:</strong> Pagado y en preparación</li>
            <li><strong>Monto pagado:</strong> $999.99</li>
            <li><strong>Fecha de confirmación:</strong> ' . date('Y-m-d H:i:s') . '</li>
        </ul>
        
        <h3>📦 Próximos Pasos:</h3>
        <ol>
            <li>✅ Pago confirmado</li>
            <li>📦 Preparando tu pedido</li>
            <li>🚚 Enviando en las próximas 24-48 horas</li>
            <li>📬 Recibirás código de seguimiento</li>
        </ol>
        
        <h3>📞 Soporte:</h3>
        <p>Si tienes alguna pregunta sobre tu pedido:</p>
        <ul>
            <li>📧 Email: soporte@mitiendaonline.com</li>
            <li>📞 Teléfono: (55) 1234-5678</li>
            <li>💬 Chat en línea disponible</li>
        </ul>
        
        <p><strong>¡Gracias por elegirnos!</strong></p>
        <p>Equipo de Mi Tienda Online</p>'
    ]
];

// Mostrar todos los correos simulados
foreach ($emails as $index => $email) {
    echo "<div class='email-item'>";
    echo "<div class='email-header'>";
    echo "<strong>{$email['type']}</strong> → {$email['to']}";
    echo "</div>";
    
    echo "<h3>📧 Asunto: {$email['subject']}</h3>";
    
    echo "<div class='email-content'>";
    echo $email['content'];
    echo "</div>";
    
    echo "<div style='margin-top:1rem;padding:0.5rem;background:#e9ecef;border-radius:4px;'>";
    echo "<small><strong>📝 Nota:</strong> Este es el correo que recibiría {$email['to']} en el flujo real</small>";
    echo "</div>";
    
    echo "</div>";
}

// Mostrar datos de ejemplo que se generarían
echo "<div style='background:#fff3cd;border:1px solid #ffeaa7;padding:1rem;border-radius:4px;margin:2rem 0;'>";
echo "<h3>🔄 Flujo Completo del Sistema:</h3>";
echo "<ol>";
echo "<li><strong>Cliente completa checkout</strong> → Genera correo pre-confirmación OXXO</li>";
echo "<li><strong>Admin recibe notificación</strong> → Ve nuevo pedido pendiente</li>";
echo "<li><strong>Cliente paga en OXXO</strong> → Reporta confirmación al admin</li>";
echo "<li><strong>Admin verifica pago</strong> → Envía correo de confirmación final</li>";
echo "</ol>";
echo "<p><strong>📱 Resultado:</strong> Cliente recibe 2 correos, admin recibe 2 notificaciones</p>";
echo "</div>";

echo "<div style='text-align:center;margin-top:2rem;'>";
echo "<h3>🧪 ¿Cómo Probar?;</h3>";
echo "<p>Estos correos se generarían automáticamente cuando:</p>";
echo "<ul style='text-align:left;display:inline-block;'>";
echo "<li>🛒 Completes un checkout real</li>";
echo "<li>💳 Verifiques un pago en el admin</li>";
echo "<li>📧 Tienes correos REALES configurados</li>";
echo "</ul>";

echo "<p><strong>🎯 Para configuración real:</strong></p>";
echo "<p>";
echo "<a href='debug-mail-problem.php' class='btn' style='margin:0.25rem;'>🔍 Diagnosticar Problema</a>";
echo "<a href='setup-email.php' class='btn' style='margin:0.25rem;'>⚙️ Configurar Correos</a>";
echo "<a href='checkout.php' class='btn' style='margin:0.25rem;'>💳 Probar Checkout</a>";
echo "</p>";
echo "</div>";
?>

