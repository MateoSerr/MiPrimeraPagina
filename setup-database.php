<?php
echo "<h1>🔧 Configuración de Base de Datos</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
</style>";

try {
    // Conectar a MySQL sin base de datos específica
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<div class='ok'>";
    echo "<h3>✅ CONEXIÓN MYSQL EXITOSA</h3>";
    echo "<p>Conexión establecida correctamente con MySQL</p>";
    echo "</div>";
    
    // Crear base de datos
    $createDbSQL = "CREATE DATABASE IF NOT EXISTS tienda CHARACTER SET utf8 COLLATE utf8_general_ci";
    $pdo->exec($createDbSQL);
    
    echo "<div class='ok'>";
    echo "<h3>✅ BASE DE DATOS 'TIENDA' CREADA</h3>";
    echo "<p>Base de datos 'tienda' creada exitosamente</p>";
    echo "</div>";
    
    // Conectar a la base de datos recién creada
    $pdo = new PDO('mysql:host=localhost;dbname=tienda', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Crear tabla de productos
    $createProductsSQL = "
        CREATE TABLE IF NOT EXISTS productos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(255) NOT NULL,
            descripcion TEXT,
            precio DECIMAL(10,2) NOT NULL,
            imagen_url VARCHAR(500),
            categoria VARCHAR(100),
            stock INT DEFAULT 0,
            activo TINYINT(1) DEFAULT 1,
            fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8 COLLATE utf8_general_ci
    ";
    
    $pdo->exec($createProductsSQL);
    
    echo "<div class='ok'>";
    echo "<h3>✅ TABLA PRODUCTOS CREADA</h3>";
    echo "<p>Tabla 'productos' creada con todas las columnas necesarias</p>";
    echo "</div>";
    
    // Insertar productos de ejemplo
    $insertProductsSQL = "
        INSERT INTO productos (nombre, descripcion, precio, categoria, stock) VALUES
        ('Camiseta Basica', 'Camiseta de algodon comoda y duradera', 299.99, 'Ropa', 50),
        ('Pantalon Jeans', 'Pantalon de mezclilla clasico', 599.99, 'Ropa', 30),
        ('Lego Creator', 'Juguete de construccion para todas las edades', 899.99, 'Juguetes', 25),
        ('Muneca Barbie', 'Muneca clasica Barbie con accesorios', 399.99, 'Juguetes', 20),
        ('Smartphone', 'Celular inteligente con camara HD', 2999.99, 'Electronica', 15),
        ('Laptop', 'Computadora portatil de alto rendimiento', 8999.99, 'Electronica', 10)
    ";
    
    $pdo->exec($insertProductsSQL);
    
    echo "<div class='ok'>";
    echo "<h3>✅ PRODUCTOS DE EJEMPLO INSERTADOS</h3>";
    echo "<p>6 productos de ejemplo agregados a la base de datos</p>";
    echo "</div>";
    
    // Crear tabla de pedidos
    $createOrdersSQL = "
        CREATE TABLE IF NOT EXISTS pedidos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT,
            total DECIMAL(10,2) NOT NULL,
            estado ENUM('pendiente', 'processando', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
            fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            direccion TEXT,
            telefono VARCHAR(20)
        ) CHARACTER SET utf8 COLLATE utf8_general_ci
    ";
    
    $pdo->exec($createOrdersSQL);
    
    echo "<div class='ok'>";
    echo "<h3>✅ TABLA PEDIDOS CREADA</h3>";
    echo "<p>Tabla 'pedidos' creada para gestionar ordenes</p>";
    echo "</div>";
    
    // Crear tabla de usuarios
    $createUsersSQL = "
        CREATE TABLE IF NOT EXISTS usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) UNIQUE NOT NULL,
            password_hash VARCHAR(255),
            nombre VARCHAR(255),
            apellido VARCHAR(255),
            role ENUM('admin', 'empleado', 'cliente') DEFAULT 'cliente',
            activo TINYINT(1) DEFAULT 1,
            fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8 COLLATE utf8_general_ci
    ";
    
    $pdo->exec($createUsersSQL);
    
    echo "<div class='ok'>";
    echo "<h3>✅ TABLA USUARIOS CREADA</h3>";
    echo "<p>Tabla 'usuarios' creada para gestionar cuentas</p>";
    echo "</div>";
    
    // Insertar usuario administrador
    $adminPasswordHash = password_hash('123456', PASSWORD_DEFAULT);
    $insertAdminSQL = "
        INSERT INTO usuarios (email, password_hash, nombre, apellido, role) VALUES
        ('admin@mitienda.com', '$adminPasswordHash', 'Administrador', 'Sistema', 'admin'),
        ('empleado@mitienda.com', '$adminPasswordHash', 'Empleado', 'Sistema', 'empleado'),
        ('juan@cliente.com', '$adminPasswordHash', 'Juan', 'Perez', 'cliente')
    ";
    
    $pdo->exec($insertAdminSQL);
    
    echo "<div class='ok'>";
    echo "<h3>✅ USUARIOS DE EJEMPLO INSERTADOS</h3>";
    echo "<p>Usuarios admin, empleado y cliente agregados</p>";
    echo "</div>";
    
    echo "<div class='info'>";
    echo "<h3>🎉 BASE DE DATOS COMPLETAMENTE CONFIGURADA</h3>";
    echo "<div style='display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin:2rem 0;'>";
    echo "<div style='background:#28a745;padding:1rem;border-radius:8px;'>";
    echo "<h4>📦 Productos</h4>";
    echo "<p>6 productos de ejemplo</p>";
    echo "</div>";
    echo "<div style='background:#667eea;padding:1rem;border-radius:8px;'>";
    echo "<h4>👥 Usuarios</h4>";
    echo "<p>3 usuarios de ejemplo</p>";
    echo "</div>";
    echo "<div style='background:#ffc107;color:#856404;padding:1rem;border-radius:8px;'>";
    echo "<h4>📋 Pedidos</h4>";
    echo "<p>Tabla lista para uso</p>";
    echo "</div>";
    echo "</div>";
    echo "<p style='text-align:center;margin-top:2rem;'>";
    echo "<strong>¡Ahora puedes usar el sistema completo!</strong>";
    echo "</p>";
    echo "</div>";
    
    echo "<div style='text-align:center;margin-top:2rem;'>";
    echo "<a href='admin/products-simple.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:8px;margin:0 1rem;'>📦 Ver Productos</a>";
    echo "<a href='admin/dashboard.php' style='background:#667eea;color:white;padding:1rem 2rem;text-decoration:none;border-radius:8px;margin:0 1rem;'>👑 Dashboard Admin</a>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<h3>❌ ERROR DE CONEXIÓN</h3>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p><strong>Verifica que:</strong></p>";
    echo "<ul>";
    echo "<li>✅ XAMPP esté ejecutándose</li>";
    echo "<li>✅ MySQL esté activo</li>";
    echo "<li>✅ Usuario 'root' sin contraseña</li>";
    echo "<li>✅ Puerto 3306 disponible</li>";
    echo "</ul>";
    echo "</div>";
}

echo "<div class='info'>";
echo "<h3>🛠️ CREACIÓN DE BASE DE DATOS</h3>";
echo "<p>Este script configura automáticamente:</p>";
echo "<ol>";
echo "<li>✅ Base de datos 'tienda'</li>";
echo "<li>✅ Tabla 'productos'</li>";
echo "<li>✅ Tabla 'pedidos'</li>";
echo "<li>✅ Tabla 'usuarios'</li>";
echo "<li>✅ Datos de ejemplo</li>";
echo "</ol>";
echo "</div>";
?>

