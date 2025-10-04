-- Base de datos para tienda online
-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS tienda_online CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_online;

-- Tabla de categorías
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de productos
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2) DEFAULT 0,
    sku VARCHAR(100) UNIQUE,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    gallery JSON,
    category_id INT,
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive', 'draft') DEFAULT 'active',
    meta_title VARCHAR(255),
    meta_description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_featured (featured),
    INDEX idx_category (category_id),
    INDEX idx_price (price)
);

-- Tabla de usuarios
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    zip_code VARCHAR(20),
    country VARCHAR(100),
    role ENUM('customer', 'admin', 'moderator') DEFAULT 'customer',
    status ENUM('active', 'inactive', 'banned') DEFAULT 'active',
    email_verified BOOLEAN DEFAULT FALSE,
    email_verification_token VARCHAR(255),
    password_reset_token VARCHAR(255),
    password_reset_expires TIMESTAMP NULL,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
);

-- Tabla de pedidos
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    user_id INT,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20),
    shipping_address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    zip_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) DEFAULT 'México',
    billing_address TEXT,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_cost DECIMAL(10,2) DEFAULT 0,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded') DEFAULT 'pending',
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    payment_reference VARCHAR(255),
    notes TEXT,
    shipped_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_order_number (order_number),
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- Tabla de items del pedido
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(255) NOT NULL,
    product_sku VARCHAR(100),
    product_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id)
);

-- Tabla de cupones de descuento
CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    type ENUM('percentage', 'fixed') NOT NULL,
    value DECIMAL(10,2) NOT NULL,
    minimum_amount DECIMAL(10,2) DEFAULT 0,
    maximum_discount DECIMAL(10,2),
    usage_limit INT,
    used_count INT DEFAULT 0,
    valid_from TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    valid_until TIMESTAMP NOT NULL DEFAULT '2030-12-31 23:59:59',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_code (code),
    INDEX idx_status (status),
    INDEX idx_valid_dates (valid_from, valid_until)
);

-- Tabla de uso de cupones
CREATE TABLE coupon_usage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coupon_id INT NOT NULL,
    user_id INT,
    order_id INT NOT NULL,
    discount_amount DECIMAL(10,2) NOT NULL,
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_coupon (coupon_id),
    INDEX idx_user (user_id),
    INDEX idx_order (order_id)
);

-- Tabla de reseñas de productos
CREATE TABLE product_reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255),
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    title VARCHAR(255),
    comment TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    helpful_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_product (product_id),
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_rating (rating)
);

-- Tabla de wishlist
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, product_id),
    INDEX idx_user (user_id),
    INDEX idx_product (product_id)
);

-- Tabla de configuración del sitio
CREATE TABLE site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type ENUM('text', 'number', 'boolean', 'json') DEFAULT 'text',
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertar datos iniciales

-- Categorías
INSERT INTO categories (name, slug, description) VALUES
('Electrónicos', 'electronicos', 'Dispositivos electrónicos y tecnología'),
('Ropa', 'ropa', 'Ropa para hombre, mujer y niños'),
('Hogar', 'hogar', 'Artículos para el hogar y decoración'),
('Deportes', 'deportes', 'Equipamiento deportivo y fitness'),
('Libros', 'libros', 'Libros y material educativo'),
('Juguetes', 'juguetes', 'Juguetes para niños y bebés');

-- Productos de ejemplo
INSERT INTO products (name, slug, description, short_description, price, old_price, sku, stock, image, category_id, featured, status) VALUES
('iPhone 15 Pro', 'iphone-15-pro', 'El iPhone 15 Pro cuenta con el chip A17 Pro, cámara de 48MP y pantalla Super Retina XDR de 6.1 pulgadas.', 'iPhone 15 Pro con chip A17 Pro', 999.99, 1099.99, 'IPH15PRO', 50, 'iphone15pro.jpg', 1, TRUE, 'active'),
('Samsung Galaxy S24', 'samsung-galaxy-s24', 'Samsung Galaxy S24 con pantalla Dynamic AMOLED 2X de 6.2 pulgadas y cámara de 50MP.', 'Galaxy S24 con IA integrada', 799.99, 899.99, 'SGS24', 30, 'galaxy-s24.jpg', 1, TRUE, 'active'),
('MacBook Air M2', 'macbook-air-m2', 'MacBook Air con chip M2, pantalla Liquid Retina de 13.6 pulgadas y hasta 18 horas de batería.', 'MacBook Air con chip M2', 1199.99, 1299.99, 'MBA-M2', 25, 'macbook-air-m2.jpg', 1, TRUE, 'active'),
('Camiseta Básica', 'camiseta-basica', 'Camiseta de algodón 100% orgánico, disponible en múltiples colores y tallas.', 'Camiseta básica de algodón', 19.99, 24.99, 'CAM-BAS', 100, 'camiseta-basica.jpg', 2, FALSE, 'active'),
('Pantalón Jeans', 'pantalon-jeans', 'Pantalón de mezclilla clásico, corte regular, disponible en varios colores.', 'Jeans clásicos de mezclilla', 49.99, 59.99, 'PAN-JEANS', 75, 'pantalon-jeans.jpg', 2, FALSE, 'active'),
('Sofá 3 Plazas', 'sofa-3-plazas', 'Sofá moderno de 3 plazas, tapizado en tela gris, perfecto para sala de estar.', 'Sofá moderno 3 plazas', 599.99, 699.99, 'SOF-3PL', 10, 'sofa-3plazas.jpg', 3, TRUE, 'active'),
('Mesa de Centro', 'mesa-de-centro', 'Mesa de centro de madera de roble, diseño minimalista y elegante.', 'Mesa de centro de roble', 199.99, 249.99, 'MES-CENT', 15, 'mesa-centro.jpg', 3, FALSE, 'active'),
('Pelota de Fútbol', 'pelota-futbol', 'Pelota de fútbol oficial, tamaño 5, ideal para partidos y entrenamientos.', 'Pelota de fútbol oficial', 29.99, 39.99, 'PEL-FUT', 50, 'pelota-futbol.jpg', 4, FALSE, 'active'),
('Zapatillas Running', 'zapatillas-running', 'Zapatillas deportivas para running, tecnología de amortiguación avanzada.', 'Zapatillas para correr', 89.99, 109.99, 'ZAP-RUN', 40, 'zapatillas-running.jpg', 4, TRUE, 'active'),
('Libro de Programación', 'libro-programacion', 'Libro completo de programación web con PHP y MySQL, edición actualizada.', 'Guía completa de PHP', 39.99, 49.99, 'LIB-PHP', 20, 'libro-php.jpg', 5, FALSE, 'active'),
('Lego Creator', 'lego-creator', 'Set de construcción LEGO Creator, incluye 500 piezas para crear múltiples modelos.', 'Set LEGO Creator 500 piezas', 79.99, 99.99, 'LEG-CRE', 30, 'lego-creator.jpg', 6, FALSE, 'active'),
('Muñeca Barbie', 'muneca-barbie', 'Muñeca Barbie con vestido elegante y accesorios, ideal para niñas de 3+ años.', 'Muñeca Barbie con accesorios', 24.99, 34.99, 'BAR-ACC', 60, 'barbie-muneca.jpg', 6, FALSE, 'active');

-- Usuario administrador por defecto
INSERT INTO users (first_name, last_name, email, password, role, status, email_verified) VALUES
('Admin', 'Sistema', 'admin@mitienda.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', TRUE);

-- Configuraciones del sitio
INSERT INTO site_settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'Mi Tienda Online', 'text', 'Nombre del sitio web'),
('site_description', 'Tu tienda online de confianza', 'text', 'Descripción del sitio'),
('currency', 'USD', 'text', 'Moneda principal'),
('currency_symbol', '$', 'text', 'Símbolo de la moneda'),
('shipping_cost', '0', 'number', 'Costo de envío (0 = gratis)'),
('free_shipping_minimum', '100', 'number', 'Monto mínimo para envío gratis'),
('tax_rate', '16', 'number', 'Tasa de impuestos (%)'),
('email_notifications', 'true', 'boolean', 'Habilitar notificaciones por email'),
('maintenance_mode', 'false', 'boolean', 'Modo mantenimiento'),
('max_cart_items', '50', 'number', 'Máximo de items en el carrito'),
('products_per_page', '12', 'number', 'Productos por página'),
('featured_products_limit', '6', 'number', 'Límite de productos destacados');

-- Cupones de ejemplo
INSERT INTO coupons (code, description, type, value, minimum_amount, usage_limit, valid_from, valid_until) VALUES
('BIENVENIDO10', 'Descuento de bienvenida del 10%', 'percentage', 10, 50, 100, NOW(), DATE_ADD(NOW(), INTERVAL 1 YEAR)),
('ENVIOGRATIS', 'Envío gratis en compras mayores a $100', 'fixed', 15, 100, 500, NOW(), DATE_ADD(NOW(), INTERVAL 1 YEAR)),
('NAVIDAD20', 'Descuento navideño del 20%', 'percentage', 20, 100, 200, NOW(), DATE_ADD(NOW(), INTERVAL 2 MONTH));

-- Crear índices adicionales para optimización
CREATE INDEX idx_products_name ON products(name);
CREATE INDEX idx_products_price_range ON products(price, status);
CREATE INDEX idx_orders_customer ON orders(customer_email, created_at);
CREATE INDEX idx_order_items_product ON order_items(product_id, order_id);

-- Crear vista para productos con categorías
CREATE VIEW products_with_categories AS
SELECT 
    p.*,
    c.name as category_name,
    c.slug as category_slug
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
WHERE p.status = 'active';

-- Crear vista para estadísticas de pedidos
CREATE VIEW order_stats AS
SELECT 
    DATE(created_at) as order_date,
    COUNT(*) as total_orders,
    SUM(total_amount) as total_revenue,
    AVG(total_amount) as average_order_value
FROM orders 
WHERE status != 'cancelled'
GROUP BY DATE(created_at)
ORDER BY order_date DESC;

-- Procedimiento almacenado para actualizar stock
DELIMITER //
CREATE PROCEDURE UpdateProductStock(IN product_id INT, IN quantity_change INT)
BEGIN
    UPDATE products 
    SET stock = stock + quantity_change 
    WHERE id = product_id AND status = 'active';
END //
DELIMITER ;

-- Trigger para actualizar stock al crear pedido
DELIMITER //
CREATE TRIGGER update_stock_on_order
AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    CALL UpdateProductStock(NEW.product_id, -NEW.quantity);
END //
DELIMITER ;

-- Trigger para restaurar stock al cancelar pedido
DELIMITER //
CREATE TRIGGER restore_stock_on_cancel
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF OLD.status != 'cancelled' AND NEW.status = 'cancelled' THEN
        UPDATE products p
        JOIN order_items oi ON p.id = oi.product_id
        SET p.stock = p.stock + oi.quantity
        WHERE oi.order_id = NEW.id;
    END IF;
END //
DELIMITER ;
