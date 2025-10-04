<?php
require_once '../config/session.php';
require_once '../config/database.php';

session_start();

// Verificar si el usuario es admin - COMPATIBLE CON AMBOS SISTEMAS
$isAdmin = false;

// Sistema nuevo
if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $isAdmin = true;
}

// Sistema admin antiguo
if (!$isAdmin && isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    $isAdmin = true;
}

if (!$isAdmin) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Gestión de Productos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - Panel Admin'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .admin-container { max-width: 1200px; margin: 2rem auto; padding: 0 2rem; }
        .admin-card { background: white; border-radius: 10px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .product-item { border: 1px solid #ddd; border-radius: 8px; padding: 1rem; background: white; }
        .product-item img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; margin-bottom: 1rem; }
        .btn { padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; margin: 0.25rem; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-info { background: #17a2b8; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        .status-active { color: #28a745; font-weight: bold; }
        .status-inactive { color: #dc3545; font-weight: bold; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 2rem 0; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1.5rem; border-radius: 10px; text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-card">
            <h1><i class="fas fa-box"></i> Gestión de Productos</h1>
            <p>Administra el inventario y catálogo de productos</p>
            
            <nav style="margin: 1rem 0;">
                <a href="dashboard.php" class="btn btn-info"><i class="fas fa-home"></i> Panel Principal</a>
                <a href="#add-product" class="btn btn-success"><i class="fas fa-plus"></i> Agregar Producto</a>
                <a href="#manage-stock" class="btn btn-primary"><i class="fas fa-warehouse"></i> Gestionar Stock</a>
            </nav>
        </div>

        <?php
        try {
            $db = getDB();
            
            // Estadísticas rápidas
            echo "<div class='stats-grid'>";
            
            $totalProducts = $db->query("SELECT COUNT(*) as total FROM products")->fetchColumn();
            $activeProducts = $db->query("SELECT COUNT(*) as total FROM products WHERE status = 'active'")->fetchColumn();
            $featuredProducts = $db->query("SELECT COUNT(*) as total FROM products WHERE featured = 1")->fetchColumn();
            $totalSales = $db->query("SELECT COUNT(*) as total FROM orders WHERE status = 'completed'")->fetchColumn();
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$totalProducts}</div>";
            echo "<div>Total Productos</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$activeProducts}</div>";
            echo "<div>Productos Activos</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$featuredProducts}</div>";
            echo "<div>Destacados</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$totalSales}</div>";
            echo "<div>Ventas Completadas</div>";
            echo "</div>";
            
            echo "</div>";
            
            // Lista de productos
            echo "<div class='admin-card'>";
            echo "<h2>📦 Lista de Productos</h2>";
            
            $products = $db->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
            
            if (count($products) > 0) {
                echo "<table>";
                echo "<thead>";
                echo "<tr><th>ID</th><th>Imagen</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th><th>Acciones</th></tr>";
                echo "</thead>";
                echo "<tbody>";
                
                foreach ($products as $product) {
                    echo "<tr>";
                    echo "<td>{$product['id']}</td>";
                    echo "<td>";
                    if (!empty($product['image'])) {
                        echo "<img src='../assets/images/{$product['image']}' alt='{$product['name']}' style='width:50px;height:50px;object-fit:cover;border-radius:4px;'>";
                    } else {
                        echo "<i class='fas fa-image' style='font-size:2rem;color:#ccc;'></i>";
                    }
                    echo "</td>";
                    echo "<td><strong>{$product['name']}</strong></td>";
                    echo "<td>{$product['category_name']}</td>";
                    echo "<td>$" . number_format($product['price'], 2) . "</td>";
                    echo "<td>{$product['stock']}</td>";
                    
                    $statusClass = $product['status'] === 'active' ? 'status-active' : 'status-inactive';
                    $statusText = $product['status'] === 'active' ? 'Activo' : 'Inactivo';
                    echo "<td class='{$statusClass}'>{$statusText}</td>";
                    
                    echo "<td>";
                    echo "<a href='../product.php?id={$product['id']}' class='btn btn-info' target='_blank'><i class='fas fa-eye'></i></a>";
                    echo "<button class='btn btn-success' onclick='toggleFeatured({$product['id']})'><i class='fas fa-star'></i></button>";
                    echo "<button class='btn btn-primary' onclick='updateStock({$product['id']})'><i class='fas fa-edit'></i></button>";
                    echo "</td>";
                    echo "</tr>";
                }
                
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p>No hay productos registrados.</p>";
            }
            
            echo "</div>";
            
        } catch (Exception $e) {
            echo "<div class='admin-card'>";
            echo "<h2>❌ Error</h2>";
            echo "<p>{$e->getMessage()}</p>";
            echo "</div>";
        }
        ?>
        
        <!-- Área para agregar productos -->
        <div class="admin-card" id="add-product">
            <h2><i class="fas fa-plus"></i> Agregar Nuevo Producto</h2>
            <form id="addProductForm" style="margin-top: 1rem;" enctype="multipart/form-data">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label for="name">Nombre del Producto:</label>
                        <input type="text" id="name" name="name" required style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;">
                    </div>
                    <div>
                        <label for="price">Precio:</label>
                        <input id="price" name="price" type="number" step="0.01" required style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;">
                    </div>
                    <div>
                        <label for="stock">Stock:</label>
                        <input type="number" id="stock" name="stock" required style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;">
                    </div>
                    <div>
                        <label for="category">Categoría:</label>
                        <select id="category" name="category_id" required style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;">
                            <option value="">Seleccionar categoría</option>
                            <option value="1">Electrónicos</option>
                            <option value="2">Ropa</option>
                            <option value="3">Hogar</option>
                            <option value="4">Deportes</option>
                            <option value="5">Juguetes</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="description">Descripción:</label>
                    <textarea id="description" name="description" rows="3" style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;"></textarea>
                </div>
                
                <!-- Subida de imagen -->
                <div style="margin-top: 1rem;">
                    <label for="product_image">Imagen del Producto:</label>
                    <input type="file" id="product_image" name="product_image" accept="image/*" style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;">
                    <small style="color: #666;">Formatos aceptados: JPG, PNG, GIF, SVG. Tamaño máximo: 2MB</small>
                    <div id="imagePreview" style="margin-top: 1rem; display: none;">
                        <img id="previewImage" src="" alt="Vista previa" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                        <div style="margin-top: 0.5rem;">
                            <button type="button" onclick="removeImage()" class="btn btn-danger btn-small"><i class="fas fa-times"></i> Quitar imagen</button>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-success" style="margin-top: 1rem;"><i class='fas fa-save'></i> Guardar Producto</button>
            </form>
        </div>
    </div>

    <script>
        // Vista previa de imagen
        document.getElementById('product_image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImage').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
        
        function removeImage() {
            document.getElementById('product_image').value = '';
            document.getElementById('imagePreview').style.display = 'none';
        }
        
        // Envío del formulario de nuevo producto
        document.getElementById('addProductForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('create-product.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Producto agregado exitosamente');
                    document.getElementById('addProductForm').reset();
                    document.getElementById('imagePreview').style.display = 'none';
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error al crear el producto: ' + error.message);
            });
        });
        
        function toggleFeatured(productId) {
            fetch('toggle-featured.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({product_id: productId})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Estado destacado actualizado');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }
        
        function updateStock(productId) {
            const newStock = prompt('Ingresa el nuevo stock:');
            if (newStock !== null && !isNaN(newStock)) {
                fetch('update-stock.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({product_id: productId, stock: parseInt(newStock)})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Stock actualizado correctamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
    </script>
</body>
</html>
