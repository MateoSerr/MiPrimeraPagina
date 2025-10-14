<?php
require_once 'config/database.php';
session_start();

// Verificar si hay un usuario logueado
$userLoggedIn = isset($_SESSION['user_id']);
$userName = $userLoggedIn ? $_SESSION['nombre'] . ' ' . $_SESSION['apellido'] : '';
$userRole = $userLoggedIn ? $_SESSION['role'] : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotizar Proyecto - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .quote-card {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .quote-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .quote-header h1 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .quote-header p {
            color: #666;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #333;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #ffd700;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .submit-btn {
            background: #ffd700;
            color: #333;
            border: none;
            padding: 1.2rem 3rem;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .submit-btn:hover {
            background: #ffed4e;
            transform: translateY(-2px);
        }

        .back-btn {
            background: transparent;
            color: white;
            border: 2px solid white;
            padding: 0.8rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .back-btn:hover {
            background: white;
            color: #333;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid #28a745;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid #dc3545;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .quote-card {
                padding: 2rem;
                margin: 1rem;
            }
            
            .quote-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Volver al Inicio
        </a>

        <div class="quote-card">
            <div class="quote-header">
                <h1><i class="fas fa-calculator"></i> Cotizar tu Proyecto</h1>
                <p>Cuéntanos sobre tu proyecto y te enviaremos una cotización personalizada</p>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    ¡Gracias! Tu solicitud de cotización ha sido enviada. Te contactaremos pronto.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    Hubo un error al enviar tu solicitud. Por favor, inténtalo de nuevo.
                </div>
            <?php endif; ?>

            <form method="POST" action="procesar-cotizacion.php">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre *</label>
                        <input type="text" id="nombre" name="nombre" required 
                               value="<?php echo $userLoggedIn ? htmlspecialchars($userName) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="telefono">Teléfono *</label>
                        <input type="tel" id="telefono" name="telefono" required>
                    </div>
                    <div class="form-group">
                        <label for="empresa">Empresa</label>
                        <input type="text" id="empresa" name="empresa">
                    </div>
                </div>

                <div class="form-group">
                    <label for="tipo_proyecto">Tipo de Proyecto *</label>
                    <select id="tipo_proyecto" name="tipo_proyecto" required>
                        <option value="">Selecciona el tipo de proyecto</option>
                        <option value="prototipo">Prototipo</option>
                        <option value="pieza_funcional">Pieza Funcional</option>
                        <option value="maqueta">Maqueta</option>
                        <option value="arte_escultural">Arte Escultural</option>
                        <option value="pieza_automotriz">Pieza Automotriz</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="material">Material Preferido</label>
                        <select id="material" name="material">
                            <option value="">Selecciona un material</option>
                            <option value="PLA">PLA</option>
                            <option value="ABS">ABS</option value="PETG">PETG</option>
                            <option value="TPU">TPU</option>
                            <option value="Resina SLA">Resina SLA</option>
                            <option value="No estoy seguro">No estoy seguro</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="cantidad">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad" min="1" value="1">
                    </div>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción del Proyecto *</label>
                    <textarea id="descripcion" name="descripcion" 
                              placeholder="Describe detalladamente tu proyecto, incluyendo dimensiones aproximadas, uso previsto, y cualquier requerimiento especial..." 
                              required></textarea>
                </div>

                <div class="form-group">
                    <label for="archivos">Archivos (Opcional)</label>
                    <input type="file" id="archivos" name="archivos[]" multiple accept=".stl,.obj,.3ds,.fbx,.step,.iges">
                    <small style="color: #666; margin-top: 0.5rem; display: block;">
                        Formatos aceptados: STL, OBJ, 3DS, FBX, STEP, IGES
                    </small>
                </div>

                <div class="form-group">
                    <label for="fecha_requerida">Fecha Requerida</label>
                    <input type="date" id="fecha_requerida" name="fecha_requerida" 
                           min="<?php echo date('Y-m-d'); ?>">
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Enviar Solicitud de Cotización
                </button>
            </form>
        </div>
    </div>
</body>
</html>



