<?php
/**
 * Script para verificar y limpiar bases de datos
 */

echo "<h1>🔍 Verificación de Bases de Datos</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.warning{background:#744210;padding:2rem;border-radius:12px;margin:2rem 0;}
</style>";

// Incluir configuración
require_once 'config/database.php';

echo "<div class='info'>";
echo "<h3>📋 Configuración Actual:</h3>";
echo "<ul>";
echo "<li><strong>Host:</strong> " . DB_HOST . "</li>";
echo "<li><strong>Base de datos configurada:</strong> " . DB_NAME . "</li>";
echo "<li><strong>Usuario:</strong> " . DB_USER . "</li>";
echo "</ul>";
echo "</div>";

try {
    $db = Database::getInstance();
    $connection = $db->getConnection();
    
    echo "<div class='ok'>";
    echo "<h3>✅ CONEXIÓN EXITOSA</h3>";
    echo "<p>Conectado a la base de datos: <strong>" . DB_NAME . "</strong></p>";
    echo "</div>";
    
    // Verificar tablas en la base de datos actual
    $stmt = $connection->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<div class='info'>";
    echo "<h3>📊 Tablas en " . DB_NAME . ":</h3>";
    if (!empty($tables)) {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>✅ $table</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>❌ No hay tablas en esta base de datos</p>";
    }
    echo "</div>";
    
    // Verificar si hay productos
    if (in_array('productos', $tables)) {
        $stmt = $connection->query("SELECT COUNT(*) as total FROM productos");
        $count = $stmt->fetch()['total'];
        echo "<div class='ok'>";
        echo "<h3>📦 Productos en la base de datos:</h3>";
        echo "<p><strong>$count productos</strong> encontrados</p>";
        echo "</div>";
    }
    
    // Verificar si hay usuarios
    if (in_array('usuarios', $tables)) {
        $stmt = $connection->query("SELECT COUNT(*) as total FROM usuarios");
        $count = $stmt->fetch()['total'];
        echo "<div class='ok'>";
        echo "<h3>👥 Usuarios en la base de datos:</h3>";
        echo "<p><strong>$count usuarios</strong> encontrados</p>";
        echo "</div>";
    }
    
} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<h3>❌ ERROR DE CONEXIÓN</h3>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<div class='warning'>";
echo "<h3>🔍 BASES DE DATOS EN XAMPP:</h3>";
echo "<p>Para ver todas las bases de datos en XAMPP:</p>";
echo "<ol>";
echo "<li>Abre <strong>phpMyAdmin</strong> en tu navegador</li>";
echo "<li>Ve a <strong>http://localhost/phpmyadmin</strong></li>";
echo "<li>En el panel izquierdo verás todas las bases de datos</li>";
echo "<li>La base de datos correcta es: <strong>" . DB_NAME . "</strong></li>";
echo "</ol>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>🗑️ PARA ELIMINAR BASES DE DATOS INNECESARIAS:</h3>";
echo "<p>En phpMyAdmin:</p>";
echo "<ol>";
echo "<li>Selecciona la base de datos que quieres eliminar</li>";
echo "<li>Haz clic en <strong>'Eliminar'</strong> o <strong>'Drop'</strong></li>";
echo "<li>Confirma la eliminación</li>";
echo "</ol>";
echo "<p><strong>⚠️ Solo elimina bases de datos que NO sean:</strong></p>";
echo "<ul>";
echo "<li>information_schema</li>";
echo "<li>mysql</li>";
echo "<li>performance_schema</li>";
echo "<li>phpmyadmin</li>";
echo "<li><strong>" . DB_NAME . "</strong> (la que estamos usando)</li>";
echo "</ul>";
echo "</div>";

echo "<div class='ok'>";
echo "<h3>🔗 ENLACES ÚTILES:</h3>";
echo "<a href='http://localhost/phpmyadmin' target='_blank' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>🗄️ phpMyAdmin</a>";
echo "<a href='index.php' style='background:#667eea;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>🏠 Página Principal</a>";
echo "<a href='setup-3d-printing-system.php' style='background:#ffc107;color:#333;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>🔧 Reconfigurar</a>";
echo "</div>";
?>



