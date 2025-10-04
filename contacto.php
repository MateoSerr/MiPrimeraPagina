<?php
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Contacto';

// Procesar envío del formulario de contacto
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = sanitizeInput($_POST['nombre'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $asunto = sanitizeInput($_POST['asunto'] ?? '');
    $mensaje = sanitizeInput($_POST['mensaje'] ?? '');
    
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        $error = 'Todos los campos son requeridos';
    } elseif (!validateEmail($email)) {
        $error = 'Por favor ingresa un email válido';
    } else {
        // Aquí puedes agregar lógica para enviar por email o guardar en BD
        $success = 'Mensaje enviado exitosamente. Te responderemos pronto.';
        
        // Opcional: Enviar email
        // mail($email, $asunto, $mensaje);
        
        // Limpiar campos después del envío exitoso
        $nombre = $email = $asunto = $mensaje = '';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .contact-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            min-height: 70vh;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .page-title {
            font-size: 3rem;
            color: #2c3e50;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .page-subtitle {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        .contact-info {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .contact-info h3 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: white;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        
        .contact-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }
        
        .contact-item i {
            font-size: 1.5rem;
            color: #667eea;
            margin-right: 1rem;
            width: 40px;
        }
        
        .contact-item div h4 {
            margin: 0 0 0.5rem 0;
            color: #2c3e50;
        }
        
        .contact-item div p {
            margin: 0;
            color: #666;
        }
        
        .contact-form {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-group textarea {
            height: 120px;
            resize: vertical;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: bold;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .faq-section {
            background: #f8f9fa;
            padding: 3rem;
            border-radius: 15px;
            margin-top: 3rem;
        }
        
        .faq-section h3 {
            color: #2c3e50;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .faq-item {
            background: white;
            margin-bottom: 1rem;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .faq-question {
            padding: 1.5rem;
            background: #667eea;
            color: white;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .faq-question:hover {
            background: #5a6fd8;
        }
        
        .faq-answer {
            padding: 1.5rem;
            background: white;
            color: #666;
            border-top: 1px solid #e9ecef;
            display: none;




        }
        
        .faq-answer.show {
            display: block;
        }
        
        @media (max-width: 768px) {
            .contact-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="contact-page">
        <div class="page-header">
            <h1 class="page-title">Contacto</h1>
            <p class="page-subtitle">
                ¿Tienes alguna pregunta? ¿Necesitas ayuda con tu pedido? 
                Estamos aquí para ayudarte. Contáctanos y te responderemos pronto.
            </p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <div class="contact-content">
            <div class="contact-info">
                <h3><i class="fas fa-info-circle"></i> Información de Contacto</h3>
                
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Dirección</h4>
                        <p>Av. Principal 123, Ciudad, México<br>CP 12345</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Teléfono</h4>
                        <p>+52 55 1234 5678<br>Lunes a Viernes: 9:00 - 18:00</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p>ventas@mitiendaonline.com<br>soporte@mitiendaonline.com</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Horarios de Atención</h4>
                        <p>Lunes a Viernes: 9:00 - 18:00<br>Sábados: 10:00 - 14:00</p>
                    </div>


</div>
            </div>
            
            <div class="contact-form">
                <h3><i class="fas fa-paper-plane"></i> Envíanos un Mensaje</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nombre">Nombre completo *</label>
                        <input type="text" id="nombre" name="nombre" required 
                               value="<?php echo htmlspecialchars($nombre ?? ""); ?>"
                               placeholder="Tu nombre completo">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required
                               value="<?php echo htmlspecialchars($email ?? ""); ?>"
                               placeholder="tu@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="asunto">Asunto</label>
                        <select id="asunto" name="asunto">
                            <option value="Consulta General">Consulta General</option>
                            <option value="Información de Producto">Información de Producto</option>
                            <option value="Soporte Técnico">Soporte Técnico</option>
                            <option value="Consulta de Pedido">Consulta de Pedido</option>
                            <option value="Devolución">Devolución</option>
                            <option value="Reclamo">Reclamo</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="mensaje">Mensaje *</label>
                        <textarea id="mensaje" name="mensaje" required 
                                  placeholder="Escribe tu mensaje aquí..."><?php echo htmlspecialchars($mensaje ?? ""); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i>
                        Enviar Mensaje
                    </button>
                </form>
            </div>
        </div>
        
        <div class="faq-section">
            <h3><i class="fas fa-question-circle"></i> Preguntas Frecuentes</h3>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    ¿Cómo puedo realizar un pedido?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Es muy fácil. Simplemente:</p>
                    <ul>
                        <li>Navega por nuestros productos</li>
                        <li>Agrega los productos deseados al carrito</li>
                        <li>Procede al checkout</li>
                        <li>Completa tus datos de envío y pago por transferencia bancaria</li>
                        <li>¡Tu pedido estará listo!</li>
                    </ul>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    ¿Cuánto tiempo tardan los envíos?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Los envíos se realizan de 1 a 3 días hábiles después de confirmarse el pago. 
                    Puedes realizar un seguimiento de tu envío con el código que te proporcionamos.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    ¿Aceptan devoluciones?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Sí, aceptamos devoluciones dentro de los 30 días posteriores a la recepción del 
                    producto, siempre que se encuentre en su estado original. Contáctanos para iniciar 
                    el proceso de devolución.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    ¿Los precios incluyen IVA?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Sí, todos los precios mostrados incluyen el IVA correspondiente. 
                    No hay costos ocultos ni sorpresas al momento del pago.</p>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        function toggleFaq(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('i');
            
            if (answer.classList.contains('show')) {
                answer.classList.remove(' show');
                icon.style.transform = 'rotate(0deg)';
            } else {
                // Cerrar todos los otros FAQ
                document.querySelectorAll('.faq-answer.show').forEach(item => {
                    item.classList.remove(' show');
                    item.previousElementSibling.querySelector('i').style.transform = 'rotate(0deg)';
                });
                
                // Abrir el actual
                answer.classList.add(' show');
                icon.style.transform = 'rotate(180deg)';
            }
        }
        
        // Smooth scroll para los FAQ
        document.querySelectorAll('.faq-question').forEach(question => {
            question.style.transition = 'all 0.3s';
        });
        
        document.querySelectorAll('.faq-question i').forEach(icon => {
            icon.style.transition = 'transform 0.3s';
        });
    </script>
</body>
</html>

