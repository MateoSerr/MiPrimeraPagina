<?php
session_start();

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>🚀 Login Empleado DIRECT</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ffc107, #e0a800);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            text-align: center;
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            max-width: 500px;
        }
        .btn {
            background: #ffc107;
            color: #856404;
            padding: 2rem 4rem;
            border: none;
            border-radius: 15px;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            margin: 2rem 0;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn:hover {
            background: #ffb300;
            transform: scale(1.05);
        }
        .info {
            background: #e3f2fd;
            padding: 2rem;
            border-radius: 10px;
            margin: 2rem 0;
            color: #1976d2;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>👷 LOGIN EMPLEADO DIRECT</h1>
        <h2>🚀 SIN AL TRÁMITES - CLIC Y LISTO</h2>
        
        <div class='info'>
            <h3>✨ CARACTERÍSTICAS:</h3>
            <p>✅ Un solo clic</p>
            <p>✅ Sin formularios</p>
            <p>✅ Sin verificación</p>
            <p>✅ Acceso inmediato</p>
        </div>
        
        <a href='#' onclick='loginEmployee()' class='btn'>
            👷 INICIAR SESIÓN EMPLEADO
        </a>
        
        <br><br>
        
        <a href='../index.php' style='color: #667eea;'>🏠 Volver al Inicio</a>
        
    </div>
</body>
<script>
function loginEmployee() {
    console.log('🚀 INICIANDO LOGIN EMPLEADO...');
    
    // Mostrar mensaje de carga
    document.body.innerHTML = `
        <div style='text-align:center;padding:3rem;font-family:Arial;background:#ffc107;color:#856404;min-height:100vh;display:flex;align-items:center;justify-content:center;'>
            <div>
                <h1>👷 PROCESANDO LOGIN EMPLEADO...</h1>
                <p style='font-size:1.5rem;'>⚙️ Configurando sesión...</p>
                <p style='font-size:1.2rem;'>⏳ Redirigiendo al dashboard...</p>
            </div>
        </div>
    `;
    
    // Enviar login por AJAX para mantener la página
    fetch(window.location.href, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=login_employee'
    })
    .then(response => {
        console.log('✅ Redirigiendo al dashboard...');
        window.location.href = '../employee/dashboard-simple.php';
    })
    .catch(error => {
        console.error('❌ Error:', error);
        // Si hay error, también redirigir
        window.location.href = '../employee/dashboard-simple.php';
    });
}
</script>
</html>";

// PROCESAR LOGIN EMPLEADO DIRECTO
if ($_POST['action'] === 'login_employee') {
    // Limpiar sesión completamente
    $_SESSION = array();
    
    // Crear sesión empleado completa DE UNA VEZ
    $_SESSION['user_id'] = 2;
    $_SESSION['email'] = 'empreado@mitienda.com';
    $_SESSION['role'] = 'employee';
    $_SESSION['user_role'] = 'employee';
    $_SESSION['first_name'] = 'Empleado';
    $_SESSION['last_name'] = 'Sistema';
    $_SESSION['user_name'] = 'Empleado Sistema';
    $_SESSION['user_email'] = 'empreado@mitienda.com';
    $_SESSION['user_status'] = 'active';
    
    // Responder con mensaje de éxito
    echo "<script>console.log('✅ SESIÓN EMPLEADO CREADA');</script>";
    
    // Redireccionar directamente al dashboard que funciona
    header('Location: ../employee/dashboard-working.php');
    exit;
}
?>
