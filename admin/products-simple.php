<?php
session_start();

// VERIFICACIÓN SIMPLE DE ADMIN
$isAdmin = (
    (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ||
    (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') ||
    (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true)
);

if (!$isAdmin) {
    echo "<div style='text-align:center;padding:3rem;background:#dc3545;color:white;border-radius:12px;margin:2rem;'>";
    echo "<h2>❌ ACCESO DENEGADO</h2>";
    echo "<p>Necesitas ser administrador para ver productos</p>";
    echo "<a href='../auth/login.php' style='background:#b02a37;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>👑 Login Admin</a>";
    echo "</div>";
    exit;
}

// Conectar a la base de datos
try {
    $pdo = new PDO('mysql:host=66.225.201.137;dbname=qwsuvdzd_impresion3dGDL', 'qwsuvdzd_impresion3dGDL', 'G4dalaja02554*');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Obtener productos
    $stmt = $pdo->query("SELECT * FROM productos ORDER BY id DESC LIMIT 20");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $totalProductos = $pdo->query("SELECT COUNT(*) as total FROM productos")->fetch()['total'];
    
} catch (PDOException $e) {
    $error = "Error de conexión: " . $e->getMessage();
    $productos = [];
    $totalProductos = 0;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📦 Gestión de Productos - Sin Doble Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .header {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }
        
        .header h1 {
            color: #667eea;
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 0.5rem;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 3rem;
        }
        
        .product-name {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .product-price {
            font-size: 1.8rem;
            color: #28a745;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .actions {
            display: flex;
            gap: 1rem;
        }
        
        .btn {
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn:hover {
            transform: scale(1.05);
        }
        
        .footer {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 3rem;
        }
        
        .footer a {
            color: #667eea;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        
        .footer a:hover {
            background: #f8f9fa;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1><i class="fas fa-boxes"></i> Gestión de Productos</h1>
            <p>✅ Acceso directo sin doble login</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- ESTADÍSTICAS -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalProductos; ?></div>
                <div>Total Productos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($productos); ?></div>
                <div>Desplegados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">📦</div>
                <div>Inventario</div>
            </div>
        </div>
        
        <!-- PRODUCTOS -->
        <div class="products-grid">
            <?php if (empty($productos)): ?>
                <div class="stat-card">
                    <i class="fas fa-box-open" style="font-size: 4rem; color: #ccc; margin-bottom: 1rem;"></i>
                    <h3 style="color: #666;">No hay productos disponibles</h3>
                    <p>Agrega productos desde el panel de administración.</p>
                </div>
            <?php else: ?>
                <?php foreach ($productos as $producto): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if (!empty($producto['imagen_url'])): ?>
                                <img src="<?php echo htmlspecialchars($producto['imagen_url']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                            <?php else: ?>
                                <i class="fas fa-box"></i>
                            <?php endif; ?>
                        </div>
                        <div class="product-name"><?php echo htmlspecialchars($producto['nombre']); ?></div>
                        <div class="product-price">$<?php echo number_format($producto['precio'], 2); ?> MXN</div>
                        <p style="color: #666; margin-bottom: 1rem;"><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 100)); ?>...</p>
                        <div class="actions">
                            <button class="btn btn-primary">✏️ Editar</button>
                            <button class="btn btn-secondary">🗑️ Eliminar</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            <a href="dashboard.php">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="orders.php">
                <i class="fas fa-shopping-cart"></i> Pedidos
            </a>
            <a href="users.php">
                <i class="fas fa-users"></i> Usuarios
            </a>
            <a href="../logout-and-login-employee.php">
                <i class="fas fa-user-tie"></i> Cambiar a Empleado
            </a>
        </div>
    </div>
</body>
</html>


