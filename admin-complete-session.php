<?php
// CONFIGURACIÓN COMPLETA DE SESIÓN ADMIN
session_start();

// Crear sesión completa de admin
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_email'] = 'admin@mitienda.com';
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';
$_SESSION['username'] = 'admin';
$_SESSION['first_name'] = 'Administrador';
$_SESSION['last_name'] = 'Sistema';

// Variables para UserManager
$_SESSION['user_email'] = 'admin@mitienda.com';
$_SESSION['user_name'] = 'Administrador Sistema';
$_SESSION['user_role'] = 'admin';
$_SESSION['user_status'] = 'active';

// Redirigir automáticamente al inicio
header('Location: index.php');
exit;
?>

