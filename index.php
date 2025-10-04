<?php
require_once 'config/session.php';
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Inicio';
$pageDescription = 'Bienvenido a nuestra tienda online con los mejores productos al mejor precio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="hero">
        <!-- Fondo con imágenes de productos desplegándose -->
        <div class="hero-product-slideshow">
            <?php
            require_once 'config/database.php';
            require_once 'includes/functions.php';
            
            try {
                $db = getDB();
                $products = $db->query("SELECT id, name, image FROM products WHERE status = 'active' ORDER BY RAND() LIMIT 8")->fetchAll();
                
                foreach ($products as $index => $product) {
                    $delay = $index * 0.5; // Escalonado cada 0.5 segundos
                    echo "<div class='hero-product-bg' style='animation-delay: {$delay}s;'>";
                    echo "<img src='" . getProductImage($product['image']) . "' alt='" . $product['name'] . "'>";
                    echo "</div>";
                }
            } catch (Exception $e) {
                // Fallback si hay error en la DB
                echo "<div class='hero-product-bg'><img src='" . SITE_URL . "/assets/images/placeholder.svg' alt='Producto'></div>";
                echo "<div class='hero-product-bg' style='animation-delay: 0.5s;'><img src='" . SITE_URL . "/assets/images/placeholder.svg' alt='Producto'></div>";
                echo "<div class='hero-product-bg' style='animation-delay: 1s;'><img src='" . SITE_URL . "/assets/images/placeholder.svg' alt='Producto'></div>";
            }
            ?>
        </div>
        
        <div class="hero-content">
            <h1>Bienvenido a <?php echo SITE_NAME; ?></h1>
            <p>Descubre los mejores productos al mejor precio</p>
            <button onclick="toggleProductGallery()" class="btn btn-primary" id="btn-ver-productos">
                <i class="fas fa-eye"></i> Ver Todos los Productos
            </button>
        </div>
    </section>

    <!-- Galería desplegable de productos -->
    <section class="product-gallery-expandable" id="product-gallery" style="display: none;">
        <div class="container">
            <div class="gallery-header">
                <h2><i class="fas fa-gift"></i> Catálogo Completo</h2>
                <button onclick="toggleProductGallery()" class="btn-close-gallery">
                    <i class="fas fa-times"></i> Cerrar
                </button>
            </div>
            
            <div class="gallery-controls">
                <button onclick="pauseSlideshow()" class="btn btn-secondary" id="btn-pause">
                    <i class="fas fa-pause"></i> Pausar
                </button>
                <button onclick="resumeSlideshow()" class="btn btn-secondary" id="btn-play" style="display: none;">
                    <i class="fas fa-play"></i> Continuar
                </button>
                <span class="product-counter" id="product-counter">1 de 12</span>
            </div>

            <div class="product-showcase" id="product-showcase">
                <div class="product-display">
                    <div class="product-main-image">
                        <img id="current-product-image" src="" alt="">
                        <div class="product-overlay-info">
                            <div class="product-main-info">
                                <h3 id="current-product-name"></h3>
                                <p class="price" id="current-product-price"></p>
                                <div class="product-actions">
                                    <button onclick="addToCartFromGallery()" class="btn btn-success btn-small">
                                        <i class="fas fa-cart-plus"></i> Agregar al Carrito
                                    </button>
                                    <a href="" id="current-product-link" class="btn btn-primary btn-small">
                                        <i class="fas fa-eye"></i> Ver Detalles
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="product-thumbnails" id="product-thumbnails">
                    <!-- Se llena dinámicamente -->
                </div>
            </div>

            <div class="gallery-info">
                <p><i class="fas fa-info-circle"></i> La galería cambia automáticamente cada 3 segundos, o puedes usar los controles</p>
            </div>
        </div>
    </section>
    
    <section class="featured-products">
        <div class="container">
            <h2>Productos Destacados</h2>
            <div class="products-grid">
                <?php
                try {
                    $products = getFeaturedProducts();
                    if (empty($products)) {
                        echo '<p>No hay productos destacados disponibles en este momento.</p>';
                    } else {
                        foreach ($products as $product) {
                            echo '<div class="product-card featured-product-card">';
                            // Imagen clickeable que lleva a detalles
                            echo '<a href="' . SITE_URL . '/product.php?id=' . $product['id'] . '" class="product-image-link">';
                            echo '<img src="' . getProductImage($product['image']) . '" alt="' . $product['name'] . '">';
                            echo '</a>';
                            echo '<div class="product-info">';
                            echo '<h3>' . $product['name'] . '</h3>';
                            echo '<p class="price">' . formatPrice($product['price']) . '</p>';
                            // Botón para agregar al carrito
                            echo '<form method="POST" action="add-to-cart-simple.php" class="featured-add-to-cart-form">';
                            echo '<input type="hidden" name="product_id" value="' . $product['id'] . '">';
                            echo '<input type="hidden" name="quantity" value="1">';
                            echo '<button type="submit" class="btn btn-primary">';
                            echo '<i class="fas fa-cart-plus"></i> Agregar al Carrito';
                            echo '</button>';
                            echo '</form>';
                            echo '</div>';
                            echo '</div>';
                        }
                    }
                } catch (Exception $e) {
                    echo '<p>Error al cargar los productos. Por favor, inténtalo más tarde.</p>';
                }
                ?>
            </div>
        </div>
    </section>
    
    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fas fa-shipping-fast"></i>
                    <h3>Envío Rápido</h3>
                    <p>Recibe tus productos en 24-48 horas</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Compra Segura</h3>
                    <p>Pagos 100% seguros y protegidos</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-undo"></i>
                    <h3>Devoluciones</h3>
                    <p>30 días para devolver sin problemas</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-headset"></i>
                    <h3>Soporte 24/7</h3>
                    <p>Atención al cliente siempre disponible</p>
                </div>
            </div>
        </div>
    </section>
    
    <style>
        /* Estilos para productos destacados */
        .featured-product-card {
            position: relative;
            transition: transform 0.3s ease;
        }
        
        .featured-product-card:hover {
            transform: translateY(-5px);
        }
        
        .product-image-link {
            display: block;
            overflow: hidden;
            border-radius: 8px;
        }
        
        .product-image-link img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .product-image-link:hover img {
            transform: scale(1.05);
        }
        
        .product-info {
            padding: 1rem;
            text-align: center;
        }
        
        .featured-add-to-cart-form {
            margin-top: 1rem;
        }
        
        .btn {
            width: 100%;
            padding: 0.75rem;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        /* Feedback para agregar al carrito */
        .cart-feedback-homepage {
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 1rem 1.5rem;
            background: #28a745;
            color: white;
            border-radius: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 1000;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            font-weight: bold;
            max-width: 300px;
        }
        
        .cart-feedback-homepage.show {
            transform: translateX(0);
        }
        
        .cart-feedback-homepage.error {
            background: #dc3545;
        }
        
        .cart-feedback-homepage.success {
            background: #28a745;
        }

        /* ===========================
           ESTILOS PARA GALERÍA DESPLEGABLE
           =========================== */
        
        .product-gallery-expandable {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 3rem 0;
            margin: 2rem 0;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .gallery-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            color: white;
        }

        .gallery-header h2 {
            font-size: 2rem;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .btn-close-gallery {
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .btn-close-gallery:hover {
            background: white;
            color: #667eea;
            transform: scale(1.05);
        }

        .gallery-controls {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .gallery-controls .btn {
            margin: 0 0.5rem;
            border-radius: 25px;
            transition: all 0.3s;
        }

        .product-counter {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        .product-showcase {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .product-display {
            margin-bottom: 2rem;
        }

        .product-main-image {
            position: relative;
            height: 400px;
            background: #f8f9fa;
            border-radius: 15px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-main-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s;
        }

        .product-overlay-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 2rem;
            padding-top: 4rem;
        }

        .product-main-info h3 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .product-main-info .price {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: #28a745;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .product-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .product-thumbnails {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
            max-height: 300px;
            overflow-y: auto;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 15px;
        }

        .product-thumbnail {
            text-align: center;
            cursor: pointer;
            padding: 1rem;
            border-radius: 10px;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .product-thumbnail:hover {
            transform: translateY(-5px);
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .product-thumbnail.active {
            border-color: #667eea;
            background: white;
            box-shadow: 0 5px 15px rgba(102,126,234,0.3);
        }

        .product-thumbnail img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }

        .product-thumbnail span {
            font-size: 0.8rem;
            font-weight: 500;
            color: #333;
            display: block;
        }

        .gallery-info {
            text-align: center;
            margin-top: 1rem;
            color: rgba(255,255,255,0.8);
            font-style: italic;
        }

        .gallery-info i {
            margin-right: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .product-gallery-expandable {
                padding: 2rem 1rem;
                margin: 1rem 0;
            }
            
            .gallery-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .gallery-header h2 {
                font-size: 1.5rem;
            }
            
            .product-main-image {
                height: 250px;
            }
            
            .product-main-info h3 {
                font-size: 1.5rem;
            }
            
            .product-actions {
                flex-direction: column;
            }
            
            .product-thumbnails {
                grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            }
        }

        /* ===============================
           ESTILOS PARA FONDO DE PRODUCTOS EN HERO
           =============================== */
        
        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-product-slideshow {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .hero-product-bg {
            position: absolute;
            opacity: 0;
            transform: translateY(50px) scale(0.8);
            animation: productSlideIn 8s ease-out forwards infinite;
            animation-iteration-count: infinite;
            pointer-events: none;
        }

        .hero-product-bg img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: 3px solid rgba(255,255,255,0.3);
            transition: all 0.3s ease;
        }

        .hero-product-bg:hover img {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
        }

        /* Posicionamiento aleatorio de las imágenes */
        .hero-product-bg:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-duration: 12s;
        }
        
        .hero-product-bg:nth-child(2) {
            top: 15%;
            right: 15%;
            animation-duration: 10s;
            animation-delay: 2s;
        }
        
        .hero-product-bg:nth-child(3) {
            bottom: 25%;
            left: 20%;
            animation-duration: 14s;
            animation-delay: 1s;
        }
        
        .hero-product-bg:nth-child(4) {
            top: 35%;
            right: 25%;
            animation-duration: 11s;
            animation-delay: 3s;
        }
        
        .hero-product-bg:nth-child(5) {
            bottom: 40%;
            left: 5%;
            animation-duration: 13s;
            animation-delay: 4s;
        }
        
        .hero-product-bg:nth-child(6) {
            top: 60%;
            right: 10%;
            animation-duration: 9s;
            animation-delay: 5s;
        }
        
        .hero-product-bg:nth-child(7) {
            top: 45%;
            left: 15%;
            animation-duration: 15s;
            animation-delay: 6s;
        }
        
        .hero-product-bg:nth-child(8) {
            bottom: 15%;
            right: 20%;
            animation-duration: 16s;
            animation-delay: 7s;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            color: white;
            padding: 2rem;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease-out;
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .hero-content .btn {
            animation: fadeInUp 1s ease-out 0.6s both;
            font-size: 1.2rem;
            padding: 1rem 2rem;
            border-radius: 50px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }

        .hero-content .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.4);
        }

        /* Animaciones */
        @keyframes productSlideIn {
            0% {
                opacity: 0;
                transform: translateY(50px) scale(0.8);
            }
            20% {
                opacity: 0.8;
                transform: translateY(0) scale(1);
            }
            80% {
                opacity: 0.8;
                transform: translateY(0) scale(1);
            }
            100% {
                opacity: 0;
                transform: translateY(-20px) scale(0.9);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Modo móvil */
        @media (max-width: 768px) {
            .hero {
                min-height: 70vh;
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .hero-content p {
                font-size: 1.1rem;
            }
            
            .hero-product-bg img {
                width: 80px;
                height: 80px;
            }
            
            .hero-product-bg:nth-child(n) {
                /* Reducir posicionamiento en móvil */
                left: auto !important;
                right: auto !important;
                top: auto !important;
                bottom: auto !important;
                
                /* Posiciones más centradas para móvil */
                left: 5% !important;
                top: 10% !important;
            }
            
            .hero-product-bg:nth-child(even) {
                right: 5% !important;
                left: auto !important;
            }
            
            .hero-product-bg:nth-child(3n) {
                top: 60% !important;
            }
            
            .hero-product-bg:nth-child(4n) {
                top: 40% !important;
            }
        }
    </style>
    
    <?php include 'includes/footer.php'; ?>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <script>
        // Función para mostrar feedback en la página principal
        function showCartFeedbackHomepage(message, type = 'success') {
            // Remover feedback anterior si existe
            const existingFeedback = document.querySelector('.cart-feedback-homepage');
            if (existingFeedback) {
                existingFeedback.remove();
            }
            
            const feedback = document.createElement('div');
            feedback.className = `cart-feedback-homepage ${type}`;
            feedback.innerHTML = message;
            document.body.appendChild(feedback);
            
            // Mostrar feedback
            setTimeout(() => {
                feedback.classList.add('show');
            }, 100);
            
            // Ocultar después de 3 segundos
            setTimeout(() => {
                feedback.classList.remove('show');
                setTimeout(() => {
                    if (feedback.parentNode) {
                        feedback.parentNode.removeChild(feedback);
                    }
                }, 300);
            }, 3000);
        }
        
        // Manejar formularios de agregar al carrito en productos destacados
        document.addEventListener('DOMContentLoaded', function() {
            const cartForms = document.querySelectorAll('.featured-add-to-cart-form');
            
            cartForms.forEach(form => {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const button = form.querySelector('button');
                    const originalText = button.innerHTML;
                    
                    // Deshabilitar botón y mostrar loading
                    button.disabled = true;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Agregando...';
                    
                    try {
                        const formData = new FormData(form);
                        
                        const response = await fetch('add-to-cart-simple.php', {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: formData
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            showCartFeedbackHomepage(
                                `✓ ¡Producto agregado al carrito!<br>Tienes ${data.cart_count} productos en total`,
                                'success'
                            );
                            
                            // Actualizar contador si existe
                            const cartCount = document.querySelector('.cart-count');
                            if (cartCount) {
                                cartCount.textContent = data.cart_count;
                            }
                        } else {
                            showCartFeedbackHomepage(
                                `✗ ${data.message}`,
                                'error'
                            );
                        }
                        
                    } catch (error) {
                        console.error('Error:', error);
                        showCartFeedbackHomepage(
                            `✗ Error al conectar con el servidor`,
                            'error'
                        );
                    } finally {
                        // Restaurar botón
                        button.disabled = false;
                        button.innerHTML = originalText;
                    }
                });
            });
        });

        // ===============================
        // GALERÍA DESPLEGABLE DE PRODUCTOS
        // ===============================
        
        let allProducts = [];
        let currentProductIndex = 0;
        let slideshowInterval;
        let isPlaying = true;

        // Función para obtener todos los productos
        async function loadAllProducts() {
            try {
                const response = await fetch('<?php echo SITE_URL; ?>/api/products.php');
                if (!response.ok) throw new Error('Error al cargar productos');
                allProducts = await response.json();
                
                // Si no hay API, usar productos estáticos
                if (!allProducts.length) {
                    allProducts = [
                        <?php
                        $products = getAllProducts();
                        $productList = [];
                        foreach ($products as $product) {
                            $productList[] = [
                                'id' => $product['id'],
                                'name' => $product['name'],
                                'price' => $product['price'],
                                'image' => $product['image'],
                                'short_description' => $product['short_description']
                            ];
                        }
                        echo substr(json_encode($productList), 1, -1);
                        ?>
                    ];
                }
                
                console.log('Productos cargados:', allProducts.length);
                
            } catch (error) {
                console.error('Error:', error);
                // Fallback: usar datos estáticos desde PHP
                allProducts = [
                    <?php
                    $products = getAllProducts();
                    $productList = [];
                    foreach ($products as $product) {
                        $productList[] = [
                            'id' => $product['id'],
                            'name' => $product['name'],
                            'price' => $product['price'],
                            'image' => $product['image'],
                            'short_description' => $product['short_description']
                        ];
                    }
                    echo substr(json_encode($productList), 1, -1);
                    ?>
                ];
            }
        }

        // Función para mostrar/ocultar la galería
        function toggleProductGallery() {
            const gallery = document.getElementById('product-gallery');
            const btnVerProductos = document.getElementById('btn-ver-productos');
            
            if (gallery.style.display === 'none' || gallery.style.display === '') {
                // Mostrar galería
                gallery.style.display = 'block';
                btnVerProductos.innerHTML = '<i class="fas fa-eye-slash"></i> Ocultar Productos';
                
                // Cargar productos si no están cargados
                if (allProducts.length === 0) {
                    loadAllProducts().then(() => {
                        initializeGallery();
                    });
                } else {
                    initializeGallery();
                }
                
                // Scroll suave hacia la galería
                gallery.scrollIntoView({ behavior: 'smooth' });
                
            } else {
                // Ocultar galería
                gallery.style.display = 'none';
                btnVerProductos.innerHTML = '<i class="fas fa-eye"></i> Ver Todos los Productos';
                pauseSlideshow();
            }
        }

        // Inicializar la galería
        function initializeGallery() {
            createThumbnails();
            showProduct(currentProductIndex);
            startSlideshow();
        }

        // Crear miniaturas de productos
        function createThumbnails() {
            const thumbnailsContainer = document.getElementById('product-thumbnails');
            thumbnailsContainer.innerHTML = '';
            
            allProducts.forEach((product, index) => {
                const thumbnail = document.createElement('div');
                thumbnail.className = 'product-thumbnail';
                thumbnail.onclick = () => goToProduct(index);
                
                const img = document.createElement('img');
                img.src = getProductImageUrl(product.image);
                img.alt = product.name;
                
                const name = document.createElement('span');
                name.textContent = product.name;
                
                thumbnail.appendChild(img);
                thumbnail.appendChild(name);
                thumbnailsContainer.appendChild(thumbnail);
            });
        }

        // Mostrar producto actual
        function showProduct(index) {
            if (!allProducts[index]) return;
            
            const product = allProducts[index];
            currentProductIndex = index;
            
            // Actualizar imagen principal
            document.getElementById('current-product-image').src = getProductImageUrl(product.image);
            document.getElementById('current-product-image').alt = product.name;
            
            // Actualizar información
            document.getElementById('current-product-name').textContent = product.name;
            document.getElementById('current-product-price').innerHTML = formatPrice(product.price);
            document.getElementById('current-product-link').href = '<?php echo SITE_URL; ?>/product.php?id=' + product.id;
            
            // Actualizar contador
            document.getElementById('product-counter').textContent = `${index + 1} de ${allProducts.length}`;
            
            // Actualizar miniatura activa
            const thumbnails = document.querySelectorAll('.product-thumbnail');
            thumbnails.forEach((thumb, thumbIndex) => {
                thumb.classList.toggle('active', thumbIndex === index);
            });
        }

        // Obtener URL de imagen del producto
        function getProductImageUrl(imageName) {
            return '<?php echo SITE_URL; ?>/assets/images/' + imageName;
        }

        // Ir a producto específico
        function goToProduct(index) {
            showProduct(index);
            pauseSlideshow();
        }

        // Iniciar slideshow
        function startSlideshow() {
            pauseSlideshow(); // Limpiar cualquier slideshow anterior
            if (isPlaying) {
                slideshowInterval = setInterval(() => {
                    currentProductIndex = (currentProductIndex + 1) % allProducts.length;
                    showProduct(currentProductIndex);
                }, 3000); // Cambia cada 3 segundos
            }
        }

        // Pausar slideshow
        function pauseSlideshow() {
            clearInterval(slideshowInterval);
            isPlaying = false;
            document.getElementById('btn-pause').style.display = 'none';
            document.getElementById('btn-play').style.display = 'inline-block';
        }

        // Reanudar slideshow
        function resumeSlideshow() {
            isPlaying = true;
            document.getElementById('btn-pause').style.display = 'inline-block';
            document.getElementById('btn-play').style.display = 'none';
            startSlideshow();
        }

        // Agregar al carrito desde la galería
        function addToCartFromGallery() {
            const product = allProducts[currentProductIndex];
            
            // Crear y enviar formulario
            const formData = new FormData();
            formData.append('product_id', product.id);
            formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');
            
            fetch('<?php echo SITE_URL; ?>/add-to-cart-simple.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showCartFeedbackHomepage(`${product.name} agregado al carrito!`);
                    updateCartCount();
                } else {
                    showCartFeedbackHomepage('Error al agregar producto', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showCartFeedbackHomepage('Error al conectar con el servidor', 'error');
            });
        }

        // Cargar productos al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            loadAllProducts();
        });
    </script>
</body>
</html>
