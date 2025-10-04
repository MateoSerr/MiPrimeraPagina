<?php
require_once '../config/session.php';
require_once '../config/database.php';

session_start();

// Verificar si el usuario es admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Gestión de Usuarios';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - Panel Admin'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .admin-container { max-width: 1200px; margin: 2rem auto; padding: 0 2rem; }
        .admin-card { background: white; border-radius: 10px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn { padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; margin: 0.25rem; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-info { background: #17a2b8; color: white; }
        .btn-warning { background: #ffc107; color: black; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        .role-badge { padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
        .role-customer { background: #17a2b8; color: white; }
        .role-employee { background: #ffc107; color: black; }
        .role-admin { background: #dc3545; color: white; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 2rem 0; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1.5rem; border-radius: 10px; text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; }
    </style>
</heart>
</head>
<body>
    <div class="admin-container">
        <div class="admin-card">
            <h1><i class="fas fa-users"></i> Gestión de Usuarios</h1>
            <p>Administra cuentas de usuarios y sus permisos</p>
            
            <nav style="margin: 1rem 0;">
                <a href="dashboard.php" class="btn btn-info"><i class="fas fa-home"></i> Panel Principal</a>
                <a href="#add-user" class="btn btn-success"><i class="fas fa-user-plus"></i> Agregar Usuario</a>
                <a href="#manage-roles" class="btn btn-primary"><i class="fas fa-user-cog"></i> Gestionar Roles</a>
            </nav>
        </div>

        <?php
        try {
            $db = getDB();
            
            // Estadísticas rápidas
            echo "<div class='stats-grid'>";
            
            $totalUsers = $db->query("SELECT COUNT(*) as total FROM users")->fetchColumn();
            $adminCount = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'admin'")->fetchColumn();
            $employeeCount = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'employee'")->fetchColumn();
            $customerCount = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'customer'")->fetchColumn();
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$totalUsers}</div>";
            echo "<div>Total Usuarios</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$adminCount}</div>";
            echo "<div>Admins</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$employeeCount}</div>";
            echo "<div>Empleados</div>";
            echo "</div>";
            
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>{$customerCount}</div>";
            echo "<div>Clientes</div>";
            echo "</div>";
            
            echo "</div>";
            
            // Lista de usuarios
            echo "<div class='admin-card'>";
            echo "<h2>👥 Lista de Usuarios</h2>";
            
            $users = $db->query("SELECT id, first_name, last_name, email, role, created_at, last_login FROM users ORDER BY created_at DESC")->fetchAll();
            
            if (count($users) > 0) {
                echo "<table>";
                echo "<thead>";
                echo "<tr><th>ID</th><th>Usuario</th><th>Email</th><th>Rol</th><th>Registrado</th><th>Último Login</th><th>Acciones</th></tr>";
                echo "</thead>";
                echo "<tbody>";
                
                foreach ($users as $user) {
                    echo "<tr>";
                    echo "<td>{$user['id']}</td>";
                    echo "<td><strong>{$user['first_name']} {$user['last_name']}</strong></td>";
                    echo "<td>{$user['email']}</td>";
                    
                    $roleClass = 'role-' . $user['role'];
                    $roleText = ucfirst($user['role']);
                    echo "<td><span class='role-badge {$roleClass}'>{$roleText}</span></td>";
                    
                    echo "<td>" . date('d/m/Y H:i', strtotime($user['created_at'])) . "</td>";
                    echo "<td>" . ($user['last_login'] ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Nunca') . "</td>";
                    
                    echo "<td>";
                    
                    // No permitir cambiar el rol del admin actual
                    if ($user['id'] != $_SESSION['user_id']) {
                        echo "<button class='btn btn-warning' onclick='changeRole({$user['id']}, \"customer\")' title='Cambiar a Cliente'><i class='fas fa-user'></i></button>";
                        echo "<button class='btn btn-info' onclick='changeRole({$user['id']}, \"employee\")' title='Cambiar a Empleado'><i class='fas fa-user-tie'></i></button>";
                        echo "<button class='btn btn-danger' onclick='changeRole({$user['id']}, \"admin\")' title='Cambiar a Admin'><i class='fas fa-user-shield'></i></button>";
                    } else {
                        echo "<span style='color:#666'>Mi cuenta</span>";
                    }
                    
                    echo "</td>";
                    echo "</tr>";
                }
                
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p>No hay usuarios registrados.</p>";
            }
            
            echo "</div>";
            
        } catch (Exception $e) {
            echo "<div class='admin-card'>";
            echo "<h2>❌ Error</h2>";
            echo "<p>{$e->getMessage()}</p>";
            echo "</div>";
        }
        ?>
        
        <!-- Área para crear usuarios -->
        <div class="admin-card" id="add-user">
            <h2><i class="fas fa-user-plus"></i> Crear Nuevo Usuario</h2>
            <form id="createUserForm" style="margin-top: 1rem;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label for="first_name">Nombre:</label>
                        <input type="text" id="first_name" required style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;">
                    </div>
                    <div>
                        <label for="last_name">Apellido:</label>
                        <input type="text" id="last_name" required style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;">
                    </div>
                    <div>
                        <label for="email">Email:</label>
                        <input type="email" id="email" required style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;">
                    </div>
                    <div>
                        <label for="password">Contraseña:</label>
                        <input type="password" id="password" required style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;">
                    </div>
                    <div>
                        <label for="role">Rol:</label>
                        <select id="role" required style="width: 100%; padding: 0.5rem; margin-top: 0.5rem;">
                            <option value="customer">Cliente</option>
                            <option value="employee">Empleado</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Crear Usuario</button>
            </form>
        </div>
        
        <!-- Roles y Permisos -->
        <div class="admin-card" id="manage-roles">
            <h2><i class="fas fa-user-cog"></i> Roles y Permisos</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem; margin-top: 1rem;">
                <div style="border: 2px solid #17a2b8; padding: 1rem; border-radius: 8px;">
                    <h3 style="color: #17a2b8;"><i class="fas fa-user"></i> Cliente</h3>
                    <ul>
                        <li>Comprar productos</li>
                        <li>Ver su historial</li>
                        <li>Gestionar cuenta</li>
                        <li>Accesso público</li>
                    </ul>
                </div>
                
                <div style="border: 2px solid #ffc107; padding: 1rem; border-radius: 8px;">
                    <h3 style="color: #ffc107;"><i class="fas fa-user-tie"></i> Empleado</h3>
                    <ul>
                        <li>Gestionar pedidos</li>
                        <li>Ver clientes</li>
                        <li>Generar reportes</li>
                        <li>Panel empleado</li>
                    </ul>
                </div>
                
                <div style="border: 2px solid #dc3545; padding: 1rem; border-radius: 8px;">
                    <h3 style="color: #dc3545;"><i class="fas fa-user-shield"></i> Administrador</h3>
                    <ul>
                        <li>Todo el acceso</li>
                        <li>Gestionar usuarios</li>
                        <li>Administrar productos</li>
                        <li>Configurar sistema</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Cambiar rol de usuario
        function changeRole(userId, newRole) {
            const roleNames = {
                'customer': 'Cliente',
                'employee': 'Empleado', 
                'admin': 'Administrador'
            };
            
            if (confirm(`¿Cambiar rol a ${roleNames[newRole]}?`)) {
                fetch('change-user-role.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({user_id: userId, role: newRole})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Rol cambiado correctamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
        
        // Crear nuevo usuario
        document.getElementById('createUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                first_name: document.getElementById('first_name').value,
                last_name: document.getElementById('last_name').value,
                email: document.getElementById('email').value,
                password: document.getElementById('password').value,
                role: document.getElementById('role').value
            };
            
            fetch('create-user.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Usuario creado correctamente');
                    document.getElementById('createUserForm').reset();
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        });
    </script>
</body>
</html>
