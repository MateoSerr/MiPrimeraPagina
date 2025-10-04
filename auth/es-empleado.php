<?php
session_start();

// SI VIENE DE POST, HACER LOGIN INMEDIATAMENTE
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['auto'])) {
    // Limpiar sesión completamente
    $_SESSION = array();
    
    // Crear sesión empleado completa INMEDIATAMENTE
    $_SESSION['user_id'] = 2;
    $_SESSION['email'] = 'empreado@mitienda.com';
    $_SESSION['role'] = 'employee';
    $_SESSION['user_role'] = 'employee';
    $_SESSION['first_name'] = 'Empleado';
    $_SESSION['last_name'] = 'Sistema';
    $_SESSION['user_name'] = 'Empleado Sistema';
    $_SESSION['user_email'] = 'empreado@mitienda.com';
    $_SESSION['user_status'] = 'active';
    
    // REDIRIGIR DIRECTAMENTE AL DASHBOARD QUE FUNCIONA
    header('Location: ../employee/dashboard-working.php');
    exit;
}

// SI ES UNA PETICIÓN GET NORMAL, MOSTRAR PÁGINA SIMPLE
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>👷 ES EMPLEADO - UN CLIC</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ffc107 0%, #f57c00 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 4rem;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 500px;
            margin: 2rem;
        }
        h1 { color: #333; margin-bottom: 1rem; font-size: 3rem; }
        h2 { color: #666; margin-bottom: 2rem; }
        .btn-iniciar {
            background: #ffc107;
            color: #856404;
            border: none;
            padding: 2rem 3rem;
            font-size: 2.5rem;
            border-radius: 15px;
            cursor: pointer;
            font-weight: bold;
            margin: 2rem 0;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-iniciar:hover {
            background: #ffb300;
            transform: scale(1.1);
            box-shadow: 0 10px 30px rgba(255, 193, 7, 0.4);
        }
        .info {
            background: #e3f2fd;
            padding: 1.5rem;
            border-radius: 10px;
            margin: 2rem 0;
            color: #1976d2;
        }
        .auto-link {
            background: #4CAF50;
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 10px;
            margin: 1rem;
            display: inline-block;
            font-weight: bold;
        }
        .auto-link:hover { background: #45a049; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>👷</h1>
        <h2>SOY EMPLEADO</h2>
        
        <div class="info">
            <strong>🚀 SOLO UNA VEZ:</strong><br>
            Haz clic y acceso inmediato como empleado
        </div>
        
        <!-- BOTÓN PRINCIPAL DE LOGIN EMPLEADO -->
        <form method="POST" style="margin: 2rem 0;">
            <button type="submit" class="btn-iniciar">
                🚀 INICIAR SESIÓN EMPLEADO
            </button>
        </form>
        
        <!-- ENLACE AUTOMÁTICO -->
        <a href="?auto=1" class="auto-link">
            ⚡ ACCESO AUTOMÁTICO (Sin formulario)
        </a>
        
        <br><br>
        
        <a href="../index.php" style="color: #667eea;">🏠 Volver al Inicio</a>
        
    </div>
</body>
</html>
