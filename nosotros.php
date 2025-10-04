<?php
require_once 'config/session.php';
require_once 'includes/functions.php';

$pageTitle = 'Nosotros';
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
        .about-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            min-height: 70vh;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 4rem;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 4rem 2rem;
            border-radius: 20px;
            margin-top: 2rem;
        }
        
        .page-title {
            font-size: 3.5rem;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .page-subtitle {
            font-size: 1.3rem;
            color: #666;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }
        
        .section {
			margin-bottom: 4rem;
		}
		
        .section-title {
            font-size: 2.5rem;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        
        .hero-section {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 4rem;
            text-align: center;
        }
        
        .hero-section h2 {
            color: #2c3e50;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .hero-section p {
            font-size: 1.1rem;
            color: #666;
            line-height: 1.8;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .value-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .value-card i {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .value-card h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        
        .value-card p {
            color: #666;
            line-height: 1.6;
        }
        
        .team-section {
            background: #f8f9fa;
            padding: 4rem 2rem;
            border-radius: 20px;
            margin-bottom: 4rem;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .team-member {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .team-member:hover {
            transform: translateY(-5px);
        }
        
        .member-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: bold;
        }
        
        .member-name {
            color: #2c3e50;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        
        .member-position {
            color: #667eea;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .member-bio {
            color: #666;
            line-height: 1.5;
        }
        
        .stats-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .stat-item {
            padding: 1.5rem;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .mission-vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-bottom: 4rem;
        }
        
        .mission-card, .vision-card {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .mission-card h3, .vision-card h3 {
            color: #2c3e50;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .mission-card p, .vision-card p {
            color: #666;
            line-height: 1.7;
            font-size: 1.1rem;
        }
        
        .cta-section {
            background: #f8f9fa;
            padding: 4rem 2rem;
            border-radius: 20px;
            text-align: center;
            margin-top: 4rem;
        }
        
        .cta-section h3 {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }
        
        .cta-section p {
            color: #666;
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: white;
            color: #667eea;
            padding: 1rem 2rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #667eea;
            transition: all 0.3s;
        }
        
        .btn-secondary:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px);
        }
        
        @media (max-width: 768px) {
            .mission-vision {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 2.5rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="about-page">
        <div class="page-header">
            <h1 class="page-title">Nosotros</h1>
            <p class="page-subtitle">
                Descubre la historia detrás de nuestra empresa, nuestros valores y el equipo 
                que hace posible brindarte la mejor experiencia de compra online.
            </p>
        </div>
        
        <section class="hero-section">
            <h2>Nuestra Historia</h2>
            <p>
                Mi Tienda Online nació en 2023 con la visión de revolucionar la experiencia de compra digital 
                en México. Somos una empresa moderna y dinámica que combina tecnología de vanguardia con 
                un servicio al cliente excepcional, brindando a nuestros clientes acceso a productos de 
                calidad a precios competitivos, respaldados por nuestras políticas de calidad y atención al cliente. 
                Fundada por un equipo de expertos en tecnología y comercio electrónico.
            </p>
        </section>
        
        <section class="mission-vision">
            <div class="mission-card">
                <h3><i class="fas fa-target"></i> Nuestra Misión</h3>
                <p>
                    Somos una empresa mexicana de comercio electrónico compromiso con el éxito y el desarrollo 
                    de nuestros clientes, empleados y comunidad. Brindamos acceso a productos de calidad 
                    a través de una plataforma fácil de usar, segura y confiable. Trabajamos para generar 
                    confianza y generar experiencias de compra positivas y memorables que superen las 
                    expectativas de nuestros clientes.
                </p>
            </div>
            
            <div class="vision-card">
                <h3><i class="fas fa-eye"></i> Nuestra Visión</h3>
                <p>
                    Ser la primera opción de comercio electrónico en México, reconocida por la excelencia 
                    en nuestro servicio, la calidad de nuestros productos y la innovación en nuestra 
                    plataforma tecnológica. Aspiramos a generar un futuro digital inclusivo y accesible, 
                    donde todas las personas puedan disfrutar de una experiencia de compra online 
                    excepcional respaldada por la confianza y el profesionalismo de nuestro equipo.
                </p>
            </div>
        </section>
        
        <section class="stats-section">
            <h2 class="section-title" style="color: white; margin-bottom: 1rem;">Nuestros Números</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">500+</span>
                    <span class="stat-label">Productos Disponibles</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">1000+</span>
                    <span class="stat-label">Clientes Satisfechos</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Ciudades de Envío</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Soporte al Cliente</span>
                </div>
            </div>
        </section>
        
        <section class="team-section">
            <h2 class="section-title">Nuestro Equipo</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-avatar">JS</div>
                    <div class="member-name">Juan Sánchez</div>
                    <div class="member-position">CEO & Fundador</div>
                    <div class="member-bio">
                        Apasionado por la tecnología y el comercio electrónico. Con más de  años de experiencia 
                        en la industria digital, lidera la estrategia empresarial y la visión de crecimiento.
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-avatar">AM</div>
                    <div class="member-name">Ana Martínez</div>
                    <div class="member-position">Directora de Desarrollo</div>
                    <div class="member-bio">
                        Especialista en transformación digital y desarrollo de productos. Se encarga de 
                        garantizar que nuestra plataforma mantenga los más altos estándares de calidad.
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-avatar">CL</div>
                    <div class="member-name">Carlos López</div>
                    <div class="member-position">Director de Tecnología</div>
                    <div class="member-bio">
                        Experto en arquitectura de sistemas y seguridad digital. Asegura que nuestra 
                        plataforma sea rápida, segura y escalable para todos nuestros usuarios.
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-avatar">MP</div>
                    <div class="member-name">María Pérez</div>
                    <div class="member-position">Directora de Atención al Cliente</div>
                    <div class="member-bio">
                        Comprometida con la excelencia en servicio al cliente. Su experiencia en relaciones 
                        públicas garantiza una experiencia positiva para cada usuario.
                    </div>
                </div>
            </div>
        </section>
        
        <section id="values-section">
            <h2 class="section-title">Nuestros Valores</h2>
            
            <div class="values-grid">
                <div class="value-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Confianza</h3>
                    <p>
                        Construimos relaciones duraderas basadas en la transparencia, la integridad 
                        y la honestidad en cada interacción con nuestros clientes y socios de negocio.
                    </p>
                </div>
                
                <div class="value-card">
                    <i class="fas fa-star"></i>
                    <h3>Excelencia</h3>
                    <p>
                        Nos comprometemos a superar las expectativas y entregar productos y 
                        servicios de la más alta calidad, siempre buscando la mejora continua.
                    </p>
                </div>
                
                <div class="value-card">
                    <i class="fas fa-users"></i>
                    <h3>Servicio al Cliente</h3>
                    <p>
                        Nuestros clientes son nuestra prioridad.                         Ofrecemos atención personalizada, servicio 
                        rápido y soluciones efectivas para garantizar una experiencia excepcional.
                    </p>
                </div>
                
                <div class="value-card">
                    <i class="fas fa-lightbulb"></i>
                    <h3>Innovación</h3>
                    <p>
                        Abrazamos el cambio y adoptamos nuevas tecnologías para estar siempre 
                        en la vanguardia del comercio electrónico y los servicios digitales.
                    </p>
                </div>
                
                <div class="value-card">
                    <i class="fas fa-leaf"></i>
                    <h3>Sostenibilidad</h3>
                    <p>
                        Promovemos prácticas empresariales responsables y ambientalmente 
                        conscientes para crear un impacto positivo en nuestras comunidades.
                    </p>
                </div>
                
                <div class="value-card">
                    <i class="fas fa-handshake"></i>
                    <h3>Trabajo en Equipo</h3>
                    <p>
                        Creemos en el poder colaborativo y fomentamos un ambiente donde 
                        cada miembro del equipo puede contribuir al éxito colectivo.
                    </p>
                </div>
            </div>
        </section>
        
        <section class="cta-section">
            <h3>¿Listo para formar parte de nuestra historia?</h3>
            <p>
                Únete a miles de clientes satisfechos que ya disfrutan de nuestra plataforma. 
                Descubre productos increíbles con la garantía de una empresa confiable y comprometida.
            </p>
            <div class="cta-buttons">
                <a href="products.php" class="btn-primary">
                    <i class="fas fa-shopping-cart"></i>
                    Ver Productos
                </a>
                <a href="contacto.php" class="btn-secondary">
                    <i class="fas fa-envelope"></i>
                    Contáctanos
                </a>
            </div>
        </section>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Animaciones suaves al scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Aplicar animaciones a los elementos
        document.querySelectorAll('.value-card, .team-member, .stat-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s, transform 0.6s';
            observer.observe(el);
        });
        
        // Smooth scroll para navegación interna
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
