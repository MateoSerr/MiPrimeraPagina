<?php
require_once 'config/session.php';
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Productos';
$pageDescription = 'Explora nuestra amplia gama de productos de calidad';

// Parámetros de paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Búsqueda
$searchQuery = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';

// Obtener productos
if (!empty($searchQuery)) {
    $products = searchProducts($searchQuery, $limit);
    $totalProducts = count(searchProducts($searchQuery, 1000)); // Aproximación
} else {
    $products = getAllProducts($limit, $offset);
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) FROM products WHERE status = 'active'");
    $stmt->execute();
    $totalProducts = $stmt->fetchColumn();
}

$totalPages = ceil($totalProducts / $limit);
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
    <style>
        .product-info h3 a {
            color: #2c3e50;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .product-info h3 a:hover {
            color: #007bff;
        }
        
        .product-image img {
            transition: transform 0.3s;
        }
        
        .product-image:hover img {
            transform: scale(1.05);
        }
        
        /* Overlay buttons styling */
        .overlay-buttons {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-small {
            padding: 0.5rem 0.75rem;
            font-size: 0.8rem;
            min-width: auto;
            white-space: nowrap;
        }
        
        .quick-add-form {
            display: inline-block;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
            border: none;
            text-decoration: none;
        }
        
        .btn-success:hover {
            background: #1e7e34;
            transform: translateY(-1px);
        }
        
        /* Ensure buttons are responsive */
        @media (max-width: 768px) {
            .overlay-buttons {
                flex-direction: column;
                gap: 0.25rem;
            }
            
            .btn-small {
                font-size: 0.7rem;
                padding: 0.4rem 0.6rem;
            }
        }
        
        /* Feedback para agregar al carrito */
        .cart-feedback {
            position: fixed;
            top: 20px;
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
        }
        
        .cart-feedback.show {
            transform: translateX(0);
        }
        
        .cart-feedback.error {
            background: #dc3545;
        }
        
        .cart-feedback.success {
            background: #28a745;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Productos</h1>
            <p>Explora nuestra amplia gama de productos</p>
        </div>
        
        <!-- Filtros y búsqueda -->
        <div class="filters-section">
            <form method="GET" class="filters-form">
                <div class="search-box">
                    <input type="text" name="search" placeholder="Buscar productos..." value="<?php echo $searchQuery; ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </div>
                <div class="filter-group">
                    <select name="category">
                        <option value="">Todas las categorías</option>
                        <option value="electronicos" <?php echo $category === 'electronicos' ? 'selected' : ''; ?>>Electrónicos</option>
                        <option value="ropa" <?php echo $category === 'ropa' ? 'selected' : ''; ?>>Ropa</option>
                        <option value="hogar" <?php echo $category === 'hogar' ? 'selected' : ''; ?>>Hogar</option>
                        <option value="deportes" <?php echo $category === 'deportes' ? 'selected' : ''; ?>>Deportes</option>
                        <option value="libros" <?php echo $category === 'libros' ? 'selected' : ''; ?>>Libros</option>
                        <option value="juguetes" <?php echo $category === 'juguetes' ? 'selected' : ''; ?>>Juguetes</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                </div>
            </form>
        </div>
        
        <!-- Lista de productos -->
        <div class="products-section">
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <i class="fas fa-search"></i>
                    <h3>No se encontraron productos</h3>
                    <p>Intenta con otros términos de búsqueda o explora nuestras categorías</p>
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Ver Todos los Productos</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>">
                                    <img src="<?php echo getProductImage($product['image']); ?>" alt="<?php echo $product['name']; ?>">
                                </a>
                                <div class="product-overlay">
                                    <div class="overlay-buttons">
                                        <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-small">
                                            <i class="fas fa-eye"></i> Ver Detalles
                                        </a>
                                        <form method="POST" action="<?php echo SITE_URL; ?>/add-to-cart.php" class="quick-add-form">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                            <button type="submit" class="btn btn-success btn-small">
                                                <i class="fas fa-cart-plus"></i> Agregar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3><a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a></h3>
                                <p class="product-description"><?php 
                                    $shortDesc = $product['short_description'] ?: $product['description'];
                                    echo mb_substr(strip_tags($shortDesc), 0, 80, 'UTF-8') . '...'; 
                                ?></p>
                                <div class="product-price">
                                    <span class="price"><?php echo formatPrice($product['price']); ?></span>
                                    <?php if ($product['old_price'] > 0): ?>
                                        <span class="old-price"><?php echo formatPrice($product['old_price']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-actions">
                                    <form method="POST" action="<?php echo SITE_URL; ?>/add-to-cart.php" class="add-to-cart-form">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <button type="submit" class="btn btn-secondary">
                                            <i class="fas fa-cart-plus"></i> Agregar al Carrito
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Paginación -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($searchQuery); ?>&category=<?php echo urlencode($category); ?>" class="btn btn-outline">
                                <i class="fas fa-chevron-left"></i> Anterior
                            </a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($searchQuery); ?>&category=<?php echo urlencode($category); ?>" 
                               class="btn <?php echo $i === $page ? 'btn-primary' : 'btn-outline'; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($searchQuery); ?>&category=<?php echo urlencode($category); ?>" class="btn btn-outline">
                                Siguiente <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <script>
        // Crear elemento de feedback para agregar al carrito
        function createCartFeedback() {
            const feedback = document.createElement('div');
            feedback.className = 'cart-feedback';
            document.body.appendChild(feedback);
            return feedback;
        }
        
        function showCartFeedback(message, type = 'success') {
            const feedback = createCartFeedback();
            feedback.textContent = message;
            feedback.className = `cart-feedback ${type}`;
            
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
        
        // Función para manejar agregar al carrito desde overlay
        function handleQuickAddToCart(event) {
            event.preventDefault();
            
            const form = event.target.closest('form');
            const button = event.target;
            const originalText = button.innerHTML;
            
            // Deshabilitar botón y mostrar loading
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Agregando...';
            
            const formData = new FormData(form);
            
            // Debug: mostrar qué se está enviando
            console.log('FormData contents:');
            for (let [key, value] of formData.entries()) {
                console.log(key + ': ' + value);
            }
            
            fetch('test-simple.php', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response ok:', response.ok);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                return response.text();
            })
            .then(text => {
                console.log('Raw response:', text);
                try {
                    const data = JSON.parse(text);
                    console.log('Parsed JSON:', data);
                    
                    if (data.success) {
                        showCartFeedback(`✓ ${data.message} (${data.cart_count} en carrito)`);
                        
                        // Opcional: Actualizar contador si existe
                        const cartCount = document.querySelector('.cart-count');
                        if (cartCount) {
                            cartCount.textContent = data.cart_count;
                        }
                    } else {
                        showCartFeedback(`✗ ${data.message}`, 'error');
                    }
                } catch (e) {
                    console.error('JSON parse error:', e);
                    console.error('Response text:', text);
                    showCartFeedback('✗ Error procesando respuesta del servidor', 'error');
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                showCartFeedback(`✗ Error: ${error.message}`, 'error');
            })
            .finally(() => {
                // Restaurar botón
                button.disabled = false;
                button.innerHTML = originalText;
            });
        }
        
        // Agregar event listeners a todos los formularios de agregar rápido al carrito
        document.addEventListener('DOMContentLoaded', function() {
            const quickAddForms = document.querySelectorAll('.quick-add-form');
            
            quickAddForms.forEach(form => {
                const button = form.querySelector('button[type="submit"]');
                if (button) {
                    button.addEventListener('click', handleQuickAddToCart);
                }
            });
        });
        
        // Mejorar hover effects para productos
        document.addEventListener('DOMContentLoaded', function() {
            const productCards = document.querySelectorAll('.product-card');
            
            productCards.forEach(card => {
                const overlay = card.querySelector('.product-overlay');
                
                card.addEventListener('mouseenter', () => {
                    overlay.style.opacity = '1';
                    overlay.style.visibility = 'visible';
                });
                
                card.addEventListener('mouseleave', () => {
                    overlay.style.opacity = '0';
                    overlay.style.visibility = 'hidden';
                });
            });
        });
    </script>
</body>
</html>
