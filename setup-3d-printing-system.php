<?php
/**
 * Script para crear el sistema de roles para impresión 3D
 */

echo "<h1>🔧 Configuración del Sistema de Impresión 3D</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.warning{background:#744210;padding:2rem;border-radius:12px;margin:2rem 0;}
</style>";

// Incluir configuración
require_once 'config/database.php';

try {
    $db = Database::getInstance();
    $connection = $db->getConnection();
    
    echo "<div class='ok'>";
    echo "<h3>✅ CONEXIÓN EXITOSA</h3>";
    echo "<p>Conectado a la base de datos correctamente</p>";
    echo "</div>";
    
    // Crear tabla de usuarios con roles específicos
    $createUsersSQL = "
        CREATE TABLE IF NOT EXISTS usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            nombre VARCHAR(255) NOT NULL,
            apellido VARCHAR(255) NOT NULL,
            telefono VARCHAR(20),
            direccion TEXT,
            role ENUM('admin', 'impresor', 'repartidor', 'cliente') DEFAULT 'cliente',
            especialidad VARCHAR(100),
            activo TINYINT(1) DEFAULT 1,
            fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            ultimo_acceso TIMESTAMP NULL
        ) CHARACTER SET utf8 COLLATE utf8_general_ci
    ";
    
    $connection->exec($createUsersSQL);
    echo "<div class='ok'>";
    echo "<h3>✅ TABLA USUARIOS CREADA</h3>";
    echo "<p>Tabla 'usuarios' con roles específicos para impresión 3D</p>";
    echo "</div>";
    
    // Crear tabla de productos/diseños
    $createProductsSQL = "
        CREATE TABLE IF NOT EXISTS productos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(255) NOT NULL,
            descripcion TEXT,
            precio DECIMAL(10,2) NOT NULL,
            imagen_url VARCHAR(500),
            categoria VARCHAR(100),
            material VARCHAR(100),
            tecnologia VARCHAR(50),
            tiempo_impresion INT,
            complejidad ENUM('baja', 'media', 'alta') DEFAULT 'media',
            archivo_stl VARCHAR(500),
            archivo_obj VARCHAR(500),
            stock INT DEFAULT 0,
            activo TINYINT(1) DEFAULT 1,
            fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8 COLLATE utf8_general_ci
    ";
    
    $connection->exec($createProductsSQL);
    echo "<div class='ok'>";
    echo "<h3>✅ TABLA PRODUCTOS CREADA</h3>";
    echo "<p>Tabla 'productos' para diseños 3D</p>";
    echo "</div>";
    
    // Crear tabla de pedidos
    $createOrdersSQL = "
        CREATE TABLE IF NOT EXISTS pedidos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            cliente_id INT,
            impresor_id INT,
            repartidor_id INT,
            total DECIMAL(10,2) NOT NULL,
            estado ENUM('cotizacion', 'pendiente', 'en_impresion', 'listo', 'enviado', 'entregado', 'cancelado') DEFAULT 'cotizacion',
            fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            fecha_entrega TIMESTAMP NULL,
            direccion_entrega TEXT,
            telefono_contacto VARCHAR(20),
            notas TEXT,
            archivo_cliente VARCHAR(500),
            FOREIGN KEY (cliente_id) REFERENCES usuarios(id),
            FOREIGN KEY (impresor_id) REFERENCES usuarios(id),
            FOREIGN KEY (repartidor_id) REFERENCES usuarios(id)
        ) CHARACTER SET utf8 COLLATE utf8_general_ci
    ";
    
    $connection->exec($createOrdersSQL);
    echo "<div class='ok'>";
    echo "<h3>✅ TABLA PEDIDOS CREADA</h3>";
    echo "<p>Tabla 'pedidos' para gestionar órdenes de impresión</p>";
    echo "</div>";
    
    // Crear tabla de cotizaciones
    $createQuotesSQL = "
        CREATE TABLE IF NOT EXISTS cotizaciones (
            id INT AUTO_INCREMENT PRIMARY KEY,
            pedido_id INT,
            cliente_id INT,
            impresor_id INT,
            precio_material DECIMAL(10,2),
            precio_impresion DECIMAL(10,2),
            precio_mano_obra DECIMAL(10,2),
            precio_total DECIMAL(10,2),
            tiempo_estimado INT,
            material_sugerido VARCHAR(100),
            tecnologia_sugerida VARCHAR(50),
            estado ENUM('pendiente', 'aceptada', 'rechazada', 'modificada') DEFAULT 'pendiente',
            fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            fecha_respuesta TIMESTAMP NULL,
            comentarios TEXT,
            FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
            FOREIGN KEY (cliente_id) REFERENCES usuarios(id),
            FOREIGN KEY (impresor_id) REFERENCES usuarios(id)
        ) CHARACTER SET utf8 COLLATE utf8_general_ci
    ";
    
    $connection->exec($createQuotesSQL);
    echo "<div class='ok'>";
    echo "<h3>✅ TABLA COTIZACIONES CREADA</h3>";
    echo "<p>Tabla 'cotizaciones' para gestionar precios</p>";
    echo "</div>";
    
    // Insertar usuarios de ejemplo
    $adminPasswordHash = password_hash('admin123', PASSWORD_DEFAULT);
    $userPasswordHash = password_hash('user123', PASSWORD_DEFAULT);
    
    $insertUsersSQL = "
        INSERT INTO usuarios (email, password_hash, nombre, apellido, role, especialidad) VALUES
        ('admin@impresion3dgdl.com', '$adminPasswordHash', 'Administrador', 'Sistema', 'admin', 'Gestión General'),
        ('impresor@impresion3dgdl.com', '$userPasswordHash', 'Carlos', 'Mendoza', 'impresor', 'FDM y SLA'),
        ('repartidor@impresion3dgdl.com', '$userPasswordHash', 'Ana', 'García', 'repartidor', 'Entrega Local'),
        ('cliente@impresion3dgdl.com', '$userPasswordHash', 'Juan', 'Pérez', 'cliente', 'Cliente')
    ";
    
    $connection->exec($insertUsersSQL);
    echo "<div class='ok'>";
    echo "<h3>✅ USUARIOS DE EJEMPLO INSERTADOS</h3>";
    echo "<p>Usuarios admin, impresor, repartidor y cliente creados</p>";
    echo "</div>";
    
    // Insertar productos de ejemplo
    $insertProductsSQL = "
        INSERT INTO productos (nombre, descripcion, precio, categoria, material, tecnologia, tiempo_impresion, complejidad) VALUES
        ('Prototipo Automotriz', 'Pieza de prototipo para industria automotriz', 299.99, 'Automotriz', 'ABS', 'FDM', 8, 'alta'),
        ('Carcasa Electrónica', 'Carcasa personalizada para dispositivo electrónico', 89.99, 'Electrónica', 'PLA', 'FDM', 3, 'media'),
        ('Figura Decorativa', 'Figura decorativa de alta resolución', 45.99, 'Decorativo', 'Resina', 'SLA', 2, 'baja'),
        ('Herramienta Industrial', 'Herramienta especializada para manufactura', 199.99, 'Industrial', 'PETG', 'FDM', 6, 'alta'),
        ('Prototipo Médico', 'Prototipo para aplicación médica', 399.99, 'Médico', 'PLA+', 'FDM', 12, 'alta'),
        ('Accesorio Personalizado', 'Accesorio hecho a medida', 79.99, 'Personalizado', 'TPU', 'FDM', 4, 'media')
    ";
    
    $connection->exec($insertProductsSQL);
    echo "<div class='ok'>";
    echo "<h3>✅ PRODUCTOS DE EJEMPLO INSERTADOS</h3>";
    echo "<p>6 productos de impresión 3D agregados</p>";
    echo "</div>";
    
    echo "<div class='ok'>";
    echo "<h3>🎉 SISTEMA DE IMPRESIÓN 3D CONFIGURADO</h3>";
    echo "<p><strong>El sistema está listo con:</strong></p>";
    echo "<ul>";
    echo "<li>✅ 4 roles: Admin, Impresor, Repartidor, Cliente</li>";
    echo "<li>✅ Sistema de productos/diseños</li>";
    echo "<li>✅ Sistema de pedidos</li>";
    echo "<li>✅ Sistema de cotizaciones</li>";
    echo "<li>✅ Usuarios de ejemplo</li>";
    echo "<li>✅ Productos de ejemplo</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div class='info'>";
    echo "<h3>🔗 PRÓXIMOS PASOS:</h3>";
    echo "<a href='index.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>🏠 Ver Página Principal</a>";
    echo "<a href='auth/login.php' style='background:#667eea;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>🔐 Login</a>";
    echo "<a href='admin/dashboard.php' style='background:#ffc107;color:#333;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>👑 Panel Admin</a>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<h3>❌ ERROR DE CONEXIÓN</h3>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}
?>



