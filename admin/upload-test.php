<?php
require_once '../config/session.php';
require_once '../config/database.php';

session_start();

// Verificar sesión de admin
if (!isset($_SESSION['admin_logged_in']) && (!isset($SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

echo "<h1>🧪 PRUEBA DE SUBIDA DE IMÁGENES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.status-error{border-color:#dc3545;background:#ffebee;}
.form-test{background:white;padding:2rem;border-radius:8px;margin:1rem 0;}
input, select, textarea{width:100%;padding:0.5rem;margin:0.5rem 0;border-radius:4px;border:1px solid #ddd;}
.btn{padding:0.5rem 1rem;border:none;border-radius:4px;cursor:pointer;background:#007bff;color:white;}
.preview{max-width:200px;margin-top:1rem;}
</style>";

echo "<div class='status-box status-success'>";
echo "<h2>📂 FUNCIONALIDADES AGREGADAS AL PANEL DE PRODUCTOS</h2>";
echo "<ul>";
echo "<li>✅ Campo de subida de imagen</li>";
echo "<li>✅ Vista previa de imagen</li>";
echo "<li>✅ Validación de tipos de archivo (JPG, PNG, GIF, SVG, WebP)</li>";
echo "<li>✅ Validación de tamaño máximo (2MB)</li>";
echo "<li>✅ Nombres únicos para evitar conflictos</li>";
echo "<li>✅ Subida automática a assets/images/</li>";
echo "<li>✅ Actualización de base de datos</li>";
echo "</ul>";
echo "</div>";

// Mostrar imágenes existentes
echo "<div class='status-box status-success'>";
echo "<h2>🖼️ IMÁGENES EXISTENTES EN ASSETS/IMAGES/</h2>";

$imagesDir = '../assets/images/';
if (is_dir($imagesDir)) {
    $images = glob($imagesDir . '*');
    $count = count($images);
    
    echo "<p><strong>Total de imágenes encontradas:</strong> {$count}</p>";
    
    if ($count > 0) {
        echo "<div style='display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem; margin-top: 1rem;'>";
        
        foreach ($images as $image) {
            $filename = basename($image);
            $size = filesize($image);
            $sizeKB = round($size / 1024, 1);
            
            echo "<div style='text-align: center; padding: 1rem; background: white; border-radius: 8px;'>";
            echo "<img src='../assets/images/{$filename}' style='width: 100px; height: 100px; object-fit: cover; border-radius: 4px; margin-bottom: 0.5rem;'>";
            echo "<p style='font-size: 0.8rem; margin: 0; word-break: break-all;'>{$filename}</p>";
            echo "<p style='font-size: 0.7rem; color: #666; margin: 0;'>{$sizeKB} KB</p>";
            echo "</div>";
        }
        
        echo "</div>";
    } else {
        echo "<p>No hay imágenes en el directorio.</p>";
    }
} else {
    echo "<p>El directorio assets/images/ no existe.</p>";
}

echo "</div>";

echo "<div class='status-box status-success'>";
echo "<h2>✅ CÓMO USAR LA NUEVA FUNCIONALIDAD</h2>";
echo "<ol>";
echo "<li>Ve a <strong>admin/products.php</strong></li>";
echo "<li>En la sección 'Agregar Nuevo Producto' completa todos los campos</li>";
echo "<li>En el campo <strong>'Imagen del Producto'</strong> selecciona una imagen</li>";
echo "<li>Verás una <strong>vista previa</strong> de la imagen inmediatamente</li>";
echo "<li>Completa los demás campos y da clic en <strong>'Guardar Producto'</strong></li>";
echo "<li>La imagen se subirá automáticamente a assets/images/ y se guardará en la BD</li>";
echo "<li>El producto aparecerá inmediatamente en la lista con su imagen</li>";
echo "</ol>";
echo "</div>";

echo "<div class='form-test'>";
echo "<h2>🎯 VINCÁRATE A PROBAR</h2>";
echo "<a href='products.php' class='btn'>📦 Ir a Gestión de Productos</a>";
echo "</div>";
?>





