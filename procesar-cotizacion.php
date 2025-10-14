<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = Database::getInstance();
        $connection = $db->getConnection();

        // Obtener datos del formulario
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $empresa = trim($_POST['empresa'] ?? '');
        $tipo_proyecto = trim($_POST['tipo_proyecto'] ?? '');
        $material = trim($_POST['material'] ?? '');
        $cantidad = intval($_POST['cantidad'] ?? 1);
        $descripcion = trim($_POST['descripcion'] ?? '');
        $fecha_requerida = $_POST['fecha_requerida'] ?? null;

        // Validaciones básicas
        if (empty($nombre) || empty($email) || empty($telefono) || empty($tipo_proyecto) || empty($descripcion)) {
            header('Location: cotizar.php?error=campos_requeridos');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: cotizar.php?error=email_invalido');
            exit;
        }

        // Verificar si el usuario está logueado
        session_start();
        $cliente_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

        // Insertar cotización en la base de datos
        $sql = "INSERT INTO cotizaciones (
            cliente_id, 
            nombre_cliente, 
            email_cliente, 
            telefono_cliente, 
            empresa_cliente,
            tipo_proyecto, 
            material_solicitado, 
            cantidad, 
            descripcion, 
            fecha_requerida,
            estado, 
            fecha_creacion
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente', NOW())";

        $stmt = $connection->prepare($sql);
        $stmt->execute([
            $cliente_id,
            $nombre,
            $email,
            $telefono,
            $empresa,
            $tipo_proyecto,
            $material,
            $cantidad,
            $descripcion,
            $fecha_requerida
        ]);

        // Obtener el ID de la cotización creada
        $cotizacion_id = $connection->lastInsertId();

        // Enviar email de confirmación (opcional)
        // Aquí podrías agregar lógica para enviar un email de confirmación

        // Redirigir con mensaje de éxito
        header('Location: cotizar.php?success=1&id=' . $cotizacion_id);
        exit;

    } catch (PDOException $e) {
        error_log("Error al procesar cotización: " . $e->getMessage());
        header('Location: cotizar.php?error=base_datos');
        exit;
    }
} else {
    header('Location: cotizar.php');
    exit;
}
?>



