<?php
// 1. Cargamos la sesión y el modelo necesario
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/NotificacionModelo.php';

// 2. Seguridad: Verificamos que el usuario esté logueado y sea Administrador
// Si no lo es, devolvemos un error en formato JSON y cortamos la ejecución
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

// 3. Instanciamos el modelo y recibimos la acción por la URL (GET)
$notificacionModelo = new NotificacionModelo();
$usuario_id = (int)$_SESSION['id_usuario'];
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';

// --- BLOQUE DE ACCIONES ---

// Si la acción es 'listar', obtenemos los datos para mostrar en el dropdown
if ($accion === 'listar') {
    // Obtenemos las últimas 5 notificaciones
    $notificaciones = $notificacionModelo->listarNotificacionesGlobales(5);
    // Obtenemos el total de pendientes para el contador
    $noLeidas = $notificacionModelo->contarNoLeidasGlobales();

    // Enviamos la respuesta estructurada al JavaScript
    echo json_encode([
        'status' => 'success',
        'data' => $notificaciones,
        'unread_count' => $noLeidas
    ]);
}
// Si la acción es 'marcar_leidas', actualizamos el estado en la base de datos
elseif ($accion === 'marcar_leidas') {
    $result = $notificacionModelo->marcarTodasComoLeidas();
    echo json_encode([
        'status' => $result ? 'success' : 'error'
    ]);
}
