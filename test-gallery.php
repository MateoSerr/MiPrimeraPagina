<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Galería de Productos</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .hero {
            text-align: center;
            color: white;
            padding: 4rem 0;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .btn {
            padding: 1rem 2rem;
            font-size: 1.2rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
            color: #667eea;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        
        .product-gallery-expandable {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem 0;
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
            color: #333;
        }
        
        .gallery-header h2 {
            font-size: 2rem;
            margin: 0;
        }
        
        .btn-close-gallery {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-close-gallery:hover {
            background: #c82333;
            transform: scale(1.05);
        }
        
        .product-showcase {
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 15px;
        }
        
        .product-main-image {
            height: 300px;
            background: white;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .product-main-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .product-main-info h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .product-main-info .price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 2rem;
        }
        
        .product-action-test {
            background: #28a745;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .gallery-info {
            text-align: center;
            margin-top: 1rem;
            color: #666;
            font-style: italic;
        }
        
        .test-status {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 10px;
            margin: 1rem 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="hero">
        <h1>🎉 Test de Galería de Productos</h1>
        <p>Ahora vamos a probar la galería desplegable</p>
        <button onclick="toggleProductGallery()" class="btn" id="btn-ver-productos">
            <i class="fas fa-eye"></i> Ver Todos los Productos - TEST
        </button>
    </div>
    
    <!-- Galería desplegable de productos -->
    <section class="product-gallery-expandable" id="product-gallery" style="display: none;">
        <div class="test-status">
            <h3>✅ ¡GALERÍA FUNCIONANDO!</h3>
            <p>La galería se desplegó correctamente con animación</p>
        </div>
        
        <div class="gallery-header">
            <h2><i class="fas fa-gift"></i> Catálogo Completo</h2>
            <button onclick="toggleProductGallery()" class="btn-close-gallery">
                <i class="fas fa-times"></i> Cerrar
            </button>
        </div>
        
        <div class="product-showcase">
            <div class="product-main-image">
                <img src="assets/images/iphone15pro.jpg" alt="iPhone 15 Pro">
            </div>
            
            <div class="product-main-info">
                <h3>iPhone 15 Pro</h3>
                <p class="price">$1,199.00</p>
                <button class="product-action-test" onclick="alert('¡Producto agregado!')">
                    <i class="fas fa-cart-plus"></i> Agregar al Carrito
                </button>
            </div>
        </div>
        
        <div class="gallery-info">
            <p><i class="fas fa-info-circle"></i> Esta es una galería de prueba con productos mostrándose automáticamente</p>
        </div>
    </section>

    <script>
        function toggleProductGallery() {
            const gallery = document.getElementById('product-gallery');
            const btnVerProductos = document.getElementById('btn-ver-productos');
            
            console.log('toggleProductGallery llamado');
            
            if (gallery.style.display === 'none' || gallery.style.display === '') {
                console.log('Mostrando galería...');
                gallery.style.display = 'block';
                btnVerProductos.innerHTML = '<i class="fas fa-eye-slash"></i> Ocultar Productos - TEST';
                
                // Scroll suave hacia la galería
                gallery.scrollIntoView({ behavior: 'smooth' });
                
            } else {
                console.log('Ocultando galería...');
                gallery.style.display = 'none';
                btnVerProductos.innerHTML = '<i class="fas fa-eye"></i> Ver Todos los Productos - TEST';
            }
        }
        
        // Test de carga
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Página cargada correctamente');
            alert('¡Test de galería listo! Haz clic en el botón para probar la galería desplegable.');
        });
    </script>
</body>
</html>

