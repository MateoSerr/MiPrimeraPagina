<?php
/**
 * Script para consolidar bases de datos
 */

echo "<h1>🗄️ Consolidación de Bases de Datos</h1>";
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
echo "<h3>📋 CONFIGURACIÓN ACTUAL:</h3>";
echo "<ul>";
echo "<li><strong>Base de datos principal:</strong> " . DB_NAME . "</li>";
echo "<li><strong>Host:</strong> " . DB_HOST . "</li>";
echo "<li><strong>Usuario:</strong> " . DB_USER . "</li>";
echo "</ul>";
echo "</div>";

try {
    $db = Database::getInstance();
    $connection = $db->getConnection();
    
    echo "<div class='ok'>";
    echo "<h3>✅ CONEXIÓN EXITOSA</h3>";
    echo "<p>Conectado a la base de datos principal: <strong>" . DB_NAME . "</strong></p>";
    echo "</div>";
    
    // Lista de bases de datos a consolidar
    $databasesToConsolidate = ['tienda_online', 'tienda'];
    $consolidatedData = [];
    
    echo "<div class='warning'>";
    echo "<h3>🔍 BUSCANDO BASES DE DATOS PARA CONSOLIDAR...</h3>";
    echo "</div>";
    
    foreach ($databasesToConsolidate as $dbName) {
        try {
            // Intentar conectar a cada base de datos
            $tempConnection = new PDO("mysql:host=" . DB_HOST . ";dbname=$dbName", DB_USER, DB_PASS);
            $tempConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            echo "<div class='info'>";
            echo "<h3>📊 CONSOLIDANDO DATOS DE: $dbName</h3>";
            echo "</div>";
            
            // Obtener todas las tablas
            $tables = $tempConnection->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
            
            foreach ($tables as $table) {
                // Verificar si la tabla existe en la base principal
                $checkTable = $connection->query("SHOW TABLES LIKE '$table'")->fetch();
                
                if (!$checkTable) {
                    // Crear la tabla en la base principal
                    $createTableSQL = $tempConnection->query("SHOW CREATE TABLE $table")->fetch();
                    $connection->exec($createTableSQL['Create Table']);
                    echo "<p style='color:#28a745;'>✅ Tabla '$table' creada en " . DB_NAME . "</p>";
                }
                
                // Migrar datos
                $data = $tempConnection->query("SELECT * FROM $table")->fetchAll(PDO::FETCH_ASSOC);
                
                if (!empty($data)) {
                    // Obtener estructura de la tabla
                    $columns = array_keys($data[0]);
                    $columnsStr = implode(', ', $columns);
                    $placeholders = ':' . implode(', :', $columns);
                    
                    $insertSQL = "INSERT INTO $table ($columnsStr) VALUES ($placeholders)";
                    $stmt = $connection->prepare($insertSQL);
                    
                    $insertedCount = 0;
                    foreach ($data as $row) {
                        try {
                            $stmt->execute($row);
                            $insertedCount++;
                        } catch (PDOException $e) {
                            // Ignorar errores de duplicados
                            if (strpos($e->getMessage(), 'Duplicate entry') === false) {
                                echo "<p style='color:#ffc107;'>⚠️ Error insertando en $table: " . $e->getMessage() . "</p>";
                            }
                        }
                    }
                    
                    echo "<p style='color:#28a745;'>✅ $insertedCount registros migrados de '$table'</p>";
                }
            }
            
            $consolidatedData[$dbName] = $tables;
            
        } catch (PDOException $e) {
            echo "<div class='info'>";
            echo "<p>ℹ️ Base de datos '$dbName' no existe o no es accesible</p>";
            echo "</div>";
        }
    }
    
    echo "<div class='ok'>";
    echo "<h3>🎉 CONSOLIDACIÓN COMPLETADA</h3>";
    echo "<p><strong>Datos consolidados en:</strong> " . DB_NAME . "</p>";
    echo "</div>";
    
    // Mostrar resumen de la base de datos principal
    $tables = $connection->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<div class='info'>";
    echo "<h3>📊 RESUMEN DE LA BASE DE DATOS PRINCIPAL:</h3>";
    echo "<p><strong>Tablas en " . DB_NAME . ":</strong></p>";
    echo "<ul>";
    foreach ($tables as $table) {
        $count = $connection->query("SELECT COUNT(*) as total FROM $table")->fetch()['total'];
        echo "<li>✅ $table: $count registros</li>";
    }
    echo "</ul>";
    echo "</div>";
    
    echo "<div class='warning'>";
    echo "<h3>🗑️ PRÓXIMO PASO: ELIMINAR BASES DE DATOS INNECESARIAS</h3>";
    echo "<p>Ahora puedes eliminar las bases de datos:</p>";
    echo "<ul>";
    foreach ($databasesToConsolidate as $dbName) {
        if (isset($consolidatedData[$dbName])) {
            echo "<li><strong>$dbName</strong> - Datos migrados ✅</li>";
        }
    }
    echo "</ul>";
    echo "<p><strong>En phpMyAdmin:</strong></p>";
    echo "<ol>";
    echo "<li>Ve a <strong>http://localhost/phpmyadmin</strong></li>";
    echo "<li>Selecciona cada base de datos innecesaria</li>";
    echo "<li>Haz clic en <strong>'Eliminar'</strong> o <strong>'Drop'</strong></li>";
    echo "<li>Confirma la eliminación</li>";
    echo "</ol>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<h3>❌ ERROR DE CONEXIÓN</h3>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<div class='info'>";
echo "<h3>🔗 ENLACES ÚTILES:</h3>";
echo "<a href='http://localhost/phpmyadmin' target='_blank' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>🗄️ phpMyAdmin</a>";
echo "<a href='index.php' style='background:#667eea;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>🏠 Página Principal</a>";
echo "<a href='admin/dashboard.php' style='background:#ffc107;color:#333;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>👑 Dashboard Admin</a>";
echo "</div>";
?>



