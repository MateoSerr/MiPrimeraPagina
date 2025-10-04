<?php
echo "<h1>🔍 VERIFICADOR DE ERRORES PHP</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status{background:white;padding:1rem;margin:1rem 0;border-radius:8px;border-left:4px solid #007bff;}
.red{border-left-color:#dc3545;background:#ffebee;}
.green{border-left-color:#28a745;background:#e8f5e8;}
.yellow{border-left-color:#ffc107;background:#fff3cd;}
</style>";

// Habilitar todos los errores para diagnóstico
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<div class='status green'>";
echo "<h3>✅ ERRORES PHP HABILITADOS</h3>";
echo "<p>Ahora cualquier error se mostrará correctamente</p>";
echo "</div>";

echo "<div class='status'>";
echo "<h3>📋 VERIFICACIÓN DE ARCHIVOS DEL PANEL ADMIN:</h3>";

$adminFiles = [
    'admin/dashboard.php',
    'admin/products.php', 
    'admin/orders.php',
    'admin/users.php',
    'admin/reports.php',
    'admin/payments-oxxo.php'
];

foreach ($adminFiles as $file) {
    echo "<h4>🔍 Probando {$file}:</h4>";
    
    if (file_exists($file)) {
        echo "<p>✅ Archivo existe</p>";
        
        // Intentar incluir el archivo para detectar errores de sintaxis
        echo "<p>🧪 Verificando sintaxis...</p>";
        
        // Verificar si hay errores de sintaxis sin ejecutar el código
        $syntaxCheck = shell_exec("php -l {$file} 2>&1");
        
        if (strpos($syntaxCheck, 'No syntax errors') !== false) {
            echo "<p style='color:green;'>✅ Sintaxis correcta</p>";
        } else {
            echo "<p style='color:red;'>❌ Error de sintaxis detectado:</p>";
            echo "<pre style='background:#f8f9fa;padding:1rem;border-radius:5px;border:1px solid #ddd;'>";
            echo htmlspecialchars($syntaxCheck);
            echo "</pre>";
        }
        
    } else {
        echo "<p style='color:red;'>❌ Archivo NO existe</p>";
    }
    
    echo "<hr>";
}

echo "</div>";

echo "<div class='status yellow'>";
echo "<h3>🧪 PRUEBAS MANUALES:</h3>";
echo "<p><strong>Ahora prueba estos enlaces uno por uno y reporta cuáles causan problemas:</strong></p>";

foreach ($adminFiles as $file) {
    if (file_exists($file)) {
        echo "<p><a href='{$file}' target='_blank' style='color:#007bff;'>🔗 {$file}</a></p>";
    }
}

echo "</div>";

echo "<div class='status'>";
echo "<h3>🚪 DIAGNÓSTICO DE LOGOUT:</h3>";
echo "<p><a href='admin/logout.php' target='_blank' style='background:#dc3545;color:white;padding:1rem;text-decoration:none;border-radius:5px;'>🚪 Probar Logout Admin</a></p>";
echo "</div>";
?>
