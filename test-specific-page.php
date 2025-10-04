<?php
session_start();

echo "<h1>🧪 TEST PÁGINA ESPECÍFICA</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748; padding:2rem;border-radius:8px;margin:2rem 0;}
.btn{background:#667eea;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
form{background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;}
select,input{padding:0.5rem;margin:0.5rem;border:1px solid #ccc;border-radius:5px;}
button{background:#28a745;color:white;padding:0.5rem 1rem;border:none;border-radius:5px;cursor:pointer;}
</style>";

echo "<div class='info'>";
echo "<h3>📋 ESTADO DE SESIÓN:</h3>";
if (empty($_SESSION)) {
    echo "<p>❌ NO HAY SESIÓN ACTIVA</p>";
} else {
    $role = $_SESSION['role'] ?? 'NO TIENE';
    $userRole = $_SESSION['user_role'] ?? 'NO TIENE';
    $userId = $_SESSION['user_id'] ?? 'NO TIENE';
    echo "<p><strong>role:</strong> {$role}</p>";
    echo "<p><strong>user_role:</strong> {$userRole}</p>";
    echo "<p><strong>user_id:</strong<｜Assistant｜>{$userId}</p>";
}
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pageToTest = $_POST['page'] ?? '';
    
    echo "<div class='info'>";
    echo "<h3>🔗 PROBANDO: {$pageToTest}</h3>";
    echo "<p><a href='{$pageToTest}' target='_blank' style='color:#28a745;font-size:1.2rem;'>🔗 ABRIR: {$pageToTest}</a></p>";
    
    // Verificar si la página existe
    if (file_exists($pageToTest)) {
        echo "<p>✅ El archivo existe</p>";
        
        // Verificar si es PDF o PHP
        $extension = pathinfo($pageToTest, PATHINFO_EXTENSION);
        if ($extension === 'php') {
            echo "<p>✅ Es un archivo PHP</p>";
            
            // Leer las primeras líneas para ver verificaciones
            $lines = file($pageToTest, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $verificationLines = [];
            
            foreach ($lines as $i => $line) {
                if (strpos(strtolower($line), 'session') !== false || 
                    strpos(strtolower($line), 'auth') !== false ||
                    strpos(strtolower($line), 'login') !== false) {
                    $verificationLines[] = "Línea " . ($i+1) . ": " . trim($line);
                }
            }
            
            if (!empty($verificationLines)) {
                echo "<div style='background:#ffc107;color:#856404;padding:1rem;border-radius:5px;margin:1rem 0;'>";
                echo "<h4>🔒 VERIFICACIONES ENCONTRADAS:</h4>";
                foreach (array_slice(self::$verificationLines, 0, 10) as $line) {
                    echo "<p><code>{$line}</code></p>";
                }
                if (count($verificationLines) > 10) {
                    echo "<p>... y " . (count($verificationLines) - 10) . " más</p>";
                }
                echo "</div>";
            } else {
                echo "<p>ℹ️ No se encontraron verificaciones obvias</p>";
            }
        } else {
            echo "<p>ℹ️ No es un archivo PHP</p>";
        }
    } else {
        echo "<p>❌ El archivo NO existe</p>";

        // Sugerir archivos similares
        $dir = dirname($pageToTest);
        if (is_dir($dir)) {
            $files = scandir($dir);
            $phpFiles = array_filter($files, function($file) {
                return pathinfo($file, PATHINFO_EXTENSION) === 'php';
            });
            
            if (!empty($phpFiles)) {
                echo "<div style='background:#4a5568;padding:1rem;border-radius:5px;margin:1rem 0;'>";
                echo "<h4>📁 ARCHIVOS PHP DISPONIBLES EN EL DIRECTORIO:</h4>";
                foreach (array_slice($phpFiles, 0, 10) as $file) {
                    echo "<p>• <a href='" . $pageToTest . "' style='color:#667eea;'>" . basename($pageToTest) . "</a></p>";
                }
                echo "</div>";
            }
        }
    }
    echo "</div>";
}

echo "<div class='info'>";
echo "<h3>🧪 SELECCIONAR PÁGINA PARA PROBAR:</h3>";
echo "<form method='POST'>";
echo "<select name='page' style='width:400px;'>";
echo "<option value=''>Seleccionar página...</option>";

echo "<optgroup label='📊 Admin'>";
echo "<option value='admin/dashboard-minimal.php'>Dashboard Minimal</option>";
echo "<option value='admin/dashboard-simple.php'>Dashboard Simple</option>";
echo "<option value='admin/dashboard.php'>Dashboard Principal</option>";
echo "<option value='admin/products.php'>Gestión de Productos</option>";
echo "<option value='admin/users.php'>Gestión de Usuarios</option>";
echo "<option value='admin/orders.php'>Gestión de Pedidos</option>";
echo "<option value='admin/payments-oxxo.php'>Pagos OXXO</option>";
echo "</optgroup>";

echo "<optgroup label='👷 Empleado'>";
echo "<option value='employee/dashboard.php'>Dashboard Empleado</option>";
echo "<option value='employee/customers.php'>Gestión Clientes</option>";
echo "</optgroup>";

echo "<optgroup label='🛒 Cliente'>";
echo "<option value='index.php'>Página Principal</option>";
echo "<option value='products.php'>Lista Productos</option>";
echo "<option value='product.php'>Detalle Producto</option>";
echo "<option value='cart.php'>Carrito</option>";
echo "</optgroup>";

echo "</select>";
echo "<br><button type='submit'>🔍 PROBAR ESTA PÁGINA</button>";
echo "</form>";
echo "</div>";

echo "<div class='warning'>";
echo "<h3>💡 INSTRUCCIONES:</h3>";
echo "<ol>";
echo "<li>Primero verifica el estado de sesión arriba</li>";
echo "<li>Selecciona la página que está fallando</li>";
echo "<li>Haz clic en 'PROBAR ESTA PÁGINA'</li>";
echo "<li>Verifica las verificaciones encontradas</li>";
echo "<li>Haz clic en el enlace para abrir la página en una nueva pestaña</li>";
echo "<li>Reporta qué tipo de error ves (login pedido, pantalla blanca, error 404, etc.)</li>";
echo "</ol>";
echo "</div>";
?>

