<?php
session_start();

echo "<h1>🔍 DIAGNÓSTICO FORMULARIO DE LOGIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.test-box{background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;}
pre{background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;overflow-x:auto;}
</style>";

echo "<div class='error'>";
echo "<h3>🚨 PROBLEMA IDENTIFICADO:</h3>";
echo "<p><strong>El botón 'Iniciar Sesión' en general ya no funciona</strong></p>";
echo "<p><strong>Razón:</strong> Probablemente hay un error en el formulario o JavaScript</p>";
echo "</div>";

// Verificar si el archivo login.php existe y tiene contenido
if (file_exists('auth/login.php')) {
    echo "<div class='info'>";
    echo "<h3>📄 VERIFICACIÓN DEL ARCHIVO LOGIN.PHP:</h3>";
    
    $fileSize = filesize('auth/login.php');
    echo "<p><strong>Tamaño del archivo:</strong> {$fileSize} bytes</p>";
    
    if ($fileSize > 0) {
        echo "<p>✅ El archivo existe y tiene contenido</p>";
        
        // Leer primeras líneas para verificar estructura PHP
        $lines = file('auth/login.php', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $phpOpen = false;
        $formFound = false;
        
        foreach (array_slice($lines, 0, 20) as $i => $line) {
            $line = trim($line);
            if (strpos($line, '<?php') !== false || strpos($line, '?>') !== false || strpos($line, '<!DOCTYPE') !== false) {
                echo "<p><strong>Línea " . ($i+1) . ":</strong> <code>" . htmlspecialchars($line) . "</code></p>";
            }
            if (strpos($line, '<form') !== false) {
                $formFound = true;
                echo "<p>✅ <strong>Formulario encontrado en línea " . ($i+1) . "</strong></p>";
            }
        }
        
        if (!$formFound) {
            echo "<p>❌ <strong>No se encontró formulario en las primeras líneas</strong></p>";
        }
    } else {
        echo "<p>❌ El archivo existe 하지만 está vacío</p>";
    }
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "<p>❌ El archivo auth/login.php NO existe</p>";
    echo "</div>";
}

// Crear un test simple de login
echo "<div class='test-box'>";
echo "<h3>🧪 TEST SIMPLE DE LOGIN:</h3>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $userType = $_POST['user_type'] ?? '';
    
    echo "<div class='info'>";
    echo "<h4>📤 DATOS RECIBIDOS:</h4>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
    echo "<p><strong>Contraseña:</strong> " . htmlspecialchars($password) . "</p>";
    echo "<p><strong>Tipo:</strong> " . htmlspecialchars($userType) . "</p>";
    echo "<p><strong>Método:</strong> " . $_SERVER['REQUEST_METHOD'] . "</p>";
    
    if (empty($email) || empty($password)) {
        echo "<p class='error'>❌ Email o contraseña vacíos</p>";
    } else {
        // Simular login
        switch ($userType) {
            case 'admin':
                if ($email === 'admin@mitienda.com' && $password === '123456') {
                    echo "<p class='ok'>✅ Login ADMIN exitoso</p>";
                    $_SESSION['user_id'] = 1;
                    $_SESSION['role'] = 'admin';
                    echo "<p><a href='admin/dashboard-simple.php' target='_blank' style='color:#28a745;'>🔗 Ir al Dashboard Admin</a></p>";
                } else {
                    echo "<p class='error'>❌ Credenciales admin incorrectas</p>";
                }
                break;
            case 'employee':
                if ($email === 'empleado@mitienda.com' && $password === '123456') {
                    echo "<p class='ok'>✅ Login EMPLEADO exitoso</p>";
                    $_SESSION['user_id'] = 2;
                    $_SESSION['role'] = 'employee';
                    echo "<p><a href='employee/dashboard-simple.php' target='_blank' style='color:#28a745;'>🔗 Ir al Dashboard Empleado</a></p>";
                } else {
                    echo "<p class='error'>❌ Credenciales empleado incorrectas</p>";
                }
                break;
            case 'customer':
                if ($email === 'juan@cliente.com' && $password === '123456') {
                    echo "<p class='ok'>✅ Login CLIENTE exitoso</p>";
                    $_SESSION['user_id'] = 100;
                    $_SESSION['role'] = 'customer';
                    echo "<p><a href='index.php' target='_blank' style='color:#28a745;'>🔗 Ir al Inicio</a></p>";
                } else {
                    echo "<p class='error'>❌ Credenciales cliente incorrectas</p>";
                }
                break;
            default:
                echo "<p class='error'>❌ Tipo de usuario no definido</p>";
        }
    }
    echo "</div>";
}

echo "<form method='POST' style='background:#4a5568;padding:2rem;border-radius:8px;'>";
echo "<h4>🔑 TIPO DE USUARIO:</h4>";
echo "<select name='user_type' style='width:100%;padding:0.5rem;margin:0.5rem 0;'>";
echo "<option value='admin'>Admin</option>";
echo "<option value='employee'>Empleado</option>";
echo "<option value='customer'>Cliente</option>";
echo "</select>";

echo "<h4>📧 EMAIL:</h4>";
echo "<input type='email' name='email' placeholder='email@ejemplo.com' style='width:100%;padding:0.5rem;margin:0.5rem 0;'>";

echo "<h4>🔒 CONTRASEÑA:</h4>";
echo "<input type='password' name='password' placeholder='Contraseña' style='width:100%;padding:0.5rem;margin:0.5rem 0;'>";

echo "<br><button type='submit' style='background:#28a745;color:white;padding:1rem 2rem;border:none;border-radius:5px;cursor:pointer;font-size:1.1rem;'>🚀 PROBAR LOGIN</button>";
echo "</form>";
echo "</div>";

echo "<div class='warning'>";
echo "<h3>🔧 HERRAMIENTAS DE REPARACIÓN:</h3>";
echo "<p><a href='auth/login-direct.php' style='color:#ffc107;'>🔗 Login Directo (Backup)</a></p>";
echo "<p><a href='auth/login-simple.php' style='color:#ffc107;'>🔗 Login Simple (Alternativo)</a></p>";
echo "<p><a href='auth/login.php' style='color:#667eea;'>🔗 Login Original</a></p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📋 INSTRUCCIONES:</h3>";
echo "<ol>";
echo "<li><strong>Probar este formulario:</strong> Usa el formulario de arriba</li>";
echo "<li><strong>Si funciona:</strong> El problema está en el login original</li>";
echo "<li><strong>Si no funciona:</strong> Hay un problema de configuración PHP</li>";
echo "<li><strong>Backup:</strong> Usa los enlaces de herramientas de reparación</li>";
echo "</ol>";
echo "</div>";
?>

