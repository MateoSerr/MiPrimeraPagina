<?php
session_start();

// Si viene del botón "Cerrar sesión y entrar como empleado"
if ($_POST['action'] === 'logout_and_login_employee') {
    // Destruir sesión completa
    session_destroy();
    
    // Crear sesión empleado inmediatamente
    session_start();
    $_SESSION['user_id'] = 2;
    $_SESSION['email'] = 'empreado@mitienda.com';
    $_SESSION['role'] = 'employee';
    $_SESSION['user_role'] = 'employee';
    $_SESSION['first_name'] = 'Empleado';
    $_SESSION['last_name'] = 'Sistema';
    $_SESSION['user_name'] = 'Empleado Sistema';
    $_SESSION['user_email'] = 'empreado@mitienda.com';
    $_SESSION['user_status'] = 'active';
    
    // Redireccionar directamente al dashboard empleado
    header('Location: ../employee/dashboard-working.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>🔄 Cambio de Usuario</title>
    <style>
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #ffc107, #f57c00); margin: 0; padding: 2rem; min-height: 100vh; display: flex; align-items: center; }
        .container { background: white; border-radius: 20px; padding: 3rem; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto; }
        h1 { color: #ffc107; font-size: 2.5rem; margin-bottom: 1rem; }
        .warning { background: #fff3cd; color: #856404; padding: 2rem; border-radius: 10px; margin: 2rem 0; }
        .btn { background: #ffc107; color: #856404; padding: 2rem 3rem; border: none; border-radius: 15px; font-size: 1.5rem; font-weight: bold; cursor: pointer; margin: 2rem 0; transition: all 0.3s ease; }
        .btn:hover { background: #ffb300; transform: scale(1.05); }
        .btn-secondary { background: #6c757d; color: white; padding: 1rem 2rem; margin-top: 1rem; text-decoration: none; border-radius: 10px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔄</h1>
        <h2>CAMBIO DE USUARIO</h2>
        
        <div class="warning">
            <h3>⚠️ Sesión Admin Activa</h3>
            <p>Estás logueado como <strong>Administrador</strong> pero intentas acceder como <strong>Empleado</strong>.</p>
            <p>Para cambiar de usuario, necesitas cerrar la sesión admin primero.</p>
        </div>
        
        <form method="POST">
            <input type="hidden" name="action" value="logout_and_login_employee">
            <button type="submit" class="btn">
                👷 CERRAR ADMIN Y ENTRAR COMO EMPLEADO
            </button>
        </form>
        
        <br>
        
        <a href="../admin/dashboard-clean.php" class="btn btn-secondary">
            👑 Mantener como Admin
        </a>
        
    </div>
</body>
</html>
