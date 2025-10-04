<?php
require_once "config/database.php";

echo "<h1>🔧 CREAR USUARIOS DE PRUEBA</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.success{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;text-align:center;}
</style>";

try {
    $db = getDB();
    
    // Verificar si ya existen usuarios
    $existingUsers = $db->query("SELECT COUNT(*) as count FROM users")->fetch(PDO::FETCH_ASSOC);
    
    if ($existingUsers['count'] > 0) {
        echo "<div class='info'>";
        echo "<h3>📊 USUARIOS EXISTENTES EN LA BASE DE DATOS:</h3>";
        
        $users = $db->query("SELECT id, first_name, last_name, email, role, status FROM users ORDER BY id")->fetchAll();
        
        echo "<table style='width:100%;border-collapse:collapse;margin:2rem 0;background:#4a5568;border-radius:8px;overflow:hidden;'>";
        echo "<tr><th style='padding:1rem;background:#2d3748;'>ID</th><th style='padding:1rem;background:#2d3748;'>Nombre</th><th style='padding:1.rem;background:#2d3748;'>Email</th><th style='padding:1rem;background:#2d3748;'>Rol</th><th style='padding:1rem;background:#2d3748;'>Estado</th></tr>";
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td style='padding:1rem;border-bottom:1px solid #4a5568;'>{$user['id']}</td>";
            echo "<td style='padding:1rem;border-bottom:1px solid #4a5568;'>{$user['first_name']} {$user['last_name']}</td>";
            echo "<td style='padding:1rem;border-bottom:1px solid #4a5568;'>{$user['email']}</td>";
            echo "<td style='padding:1rem;border-bottom:1px solid #4a5568;'>{$user['role']}</td>";
            echo "<td style='padding:1rem;border-bottom:1px solid #4a5568;'>{$user['status']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_users'])) {
        
        echo "<div class='success'>";
        echo "<h3>🔧 CREANDO USUARIOS DE PRUEBA...</h3>";
        
        // Contraseña simple para todos: '123456'
        $passwordHash = password_hash('123456', PASSWORD_DEFAULT);
        
        $testUsers = [
            [
                'first_name' => 'Juan',
                'last_name' => 'Pérez',
                'email' => 'juan@cliente.com',
                'password' => $passwordHash,
                'role' => 'customer',
                'status' => 'active',
                'email_verified' => 1
            ],
            [
                'first_name' => 'María',
                'last_name' => 'González',
                'email' => 'maria@cliente.com',
                'password' => $passwordHash,
                'role' => 'customer',
                'status' => 'active',
                'email_verified' => 1
            ],
            [
                'first_name' => 'Carlos',
                'last_name' => 'Rodríguez',
                'email' => 'carlos@cliente.com',
                'password' => $passwordHash,
                'role' => 'customer',
                'status' => 'active',
                'email_verified' => 1
            ],
            [
                'first_name' => 'Admin',
                'last_name' => 'Sistema',
                'email' => 'admin@mitienda.com',
                'password' => $passwordHash,
                'role' => 'admin',
                'status' => 'active',
                'email_verified' => 1
            ],
            [
                'first_name' => 'Empleado',
                'last_name' => 'Ventas',
                'email' => 'empleado@mitienda.com',
                'password' => $passwordHash,
                'role' => 'customer', // Temporalmente como customer para que funcione el login
                'status' => 'active',
                'email_verified' => 1
            ]
        ];
        
        $createdCount = 0;
        
        foreach ($testUsers as $userData) {
            try {
                // Verificar si el usuario ya existe
                $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$userData['email']]);
                
                if ($stmt->fetch()) {
                    echo "<p>⚠️ Usuario {$userData['email']} ya existe</p>";
                    continue;
                }
                
                // Crear usuario
                $stmt = $db->prepare("
                    INSERT INTO users (first_name, last_name, email, password, role, status, email_verified, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                
                $stmt->execute([
                    $userData['first_name'],
                    $userData['last_name'],
                    $userData['email'],
                    $userData['password'],
                    $userData['role'],
                    $userData['status'],
                    $userData['email_verified']
                ]);
                
                echo "<p>✅ Usuario {$userData['email']} creado exitosamente</p>";
                $createdCount++;
                
            } catch (Exception $e) {
                echo "<p>❌ Error creando {$userData['email']}: " . $e->getMessage() . "</p>";
            }
        }
        
        echo "<h4>🎉 RESUMEN:</h4>";
        echo "<p><strong>{$createdCount} usuarios creados exitosamente</strong></p>";
        echo "<p><strong>Contraseña para todos:</strong> 123456</p>";
        
        echo "<div class='info'>";
        echo "<h4>📋 USUARIOS DE PRUEBA DISPONIBLES:</h4>";
        echo "<ul style='text-align:left;'>";
        echo "<li><strong>Cliente Juan:</strong> juan@cliente.com / 123456</li>";
        echo "<li><strong>Cliente María:</strong> maria@cliente.com / 123456</li>";
        echo "<li><strong>Cliente Carlos:</strong> carlos@cliente.com / 123456</li>";
        echo "<li><strong>Admin:</strong> admin@mitienda.com / 123456</li>";
        echo "<li><strong>Empleado:</strong> empleado@mitienda.com / 123456</li>";
        echo "</ul>";
        
        echo "<p><strong>🚀 Ahora puedes probar el login con estos usuarios:</strong></p>";
        echo "<a href='auth/login-fixed.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;'>🔑 PROBAR LOGIN</a>";
        echo "</div>";
        
        echo "</div>";
        
    } else {
        
        echo "<div class='info'>";
        echo "<h3>📝 PREPARAR USUARIOS DE PRUEBA</h3>";
        echo "<p>Se van a crear usuarios con contraseñas conocidas para facilitar las pruebas</p>";
        echo "<p><strong>Contraseña estándar:</strong> 123456</p>";
        
        echo "<form method='POST' style='margin:2rem 0;text-align:center;'>";
        echo "<input type='hidden' name='create_users' value='1'>";
        echo "<button type='submit' style='background:#28a745;color:white;padding:1.5rem 3rem;border:none;border-radius:8px;cursor:pointer;font-size:1.2rem;'>";
        echo "🔧 CREAR USUARIOS DE PRUEBA";
        echo "</button>";
        echo "</form>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<h3>❌ ERROR DE BASE DE DATOS:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}
?>
