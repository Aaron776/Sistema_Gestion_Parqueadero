<?php
require_once __DIR__ . '/../../conexion/session.php';
require_once __DIR__ . '/../../helpers/Crypto.php';
require_once __DIR__ . '/../../modelos/PagosModelo.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// 1. Verificar sesión de cliente
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    die("Acceso denegado.");
}

$id_cliente_sesion = $_SESSION['id_usuario'];

// 2. Obtener y desencriptar el ID del parqueo
if (!isset($_GET['id_parqueo'])) {
    die("ID de parqueo no proporcionado.");
}

try {
    $id_parqueo = Crypto::decrypt($_GET['id_parqueo']);
} catch (Exception $e) {
    die("Error al procesar el identificador.");
}

// 3. Obtener datos detallados para el recibo
$modelo = new PagosModelo();
$datos = $modelo->obtenerDetallePagoParaRecibo($id_parqueo);

if (!$datos) {
    die("No se encontraron registros para este parqueo.");
}

// 4. Validar que el parqueo pertenezca al cliente logueado
if ($datos->id_cliente != $id_cliente_sesion) {
    die("No tiene permiso para ver este comprobante.");
}

// 5. Configurar Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

// 6. Construir el HTML del recibo (Estilo similar al del operador pero para cliente)
$html = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: "Helvetica", "Arial", sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 0; line-height: 1.4; }
        .receipt-container { width: 100%; max-width: 320px; margin: 0 auto; padding: 15px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 1px dashed #cbd5e1; padding-bottom: 15px; }
        .header h1 { font-size: 16px; font-weight: 800; margin: 0; color: #020617; text-transform: uppercase; }
        .header p { margin: 4px 0 0; color: #64748b; font-size: 9px; }
        
        .section { margin-bottom: 15px; }
        .section-title { font-weight: 700; font-size: 10px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; border-bottom: 1px solid #f1f5f9; padding-bottom: 3px; }
        
        .row { display: block; clear: both; padding: 3px 0; }
        .label { float: left; color: #64748b; width: 45%; }
        .value { float: right; text-align: right; width: 55%; font-weight: 600; color: #0f172a; }
        
        .divider { border-top: 1px dashed #cbd5e1; margin: 15px 0; }
        
        .total-box { background: #f0fdf4; border-radius: 12px; padding: 20px 15px; text-align: center; border: 1px solid #bbf7d0; margin-top: 5px; }
        .total-label { font-size: 11px; font-weight: 700; color: #166534; text-transform: uppercase; margin-bottom: 5px; }
        .total-amount { font-size: 28px; font-weight: 900; color: #14532d; letter-spacing: -0.02em; }
        
        .footer { text-align: center; margin-top: 25px; color: #94a3b8; font-size: 9px; }
        .footer strong { color: #475569; }
        
        .clearfix::after { content: ""; clear: both; display: table; }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <h1>SMART PARKING</h1>
            <p>Comprobante de Pago Electrónico</p>
            <p>RUC: 1726543291001</p>
        </div>

        <div class="section">
            <div class="section-title">Información del Cliente</div>
            <div class="row clearfix"><span class="label">Cliente:</span> <span class="value">' . htmlspecialchars(strtoupper($datos->nombre_cliente)) . '</span></div>
            <div class="row clearfix"><span class="label">Nro. Registro:</span> <span class="value">#' . str_pad($id_parqueo, 6, "0", STR_PAD_LEFT) . '</span></div>
        </div>

        <div class="section">
            <div class="section-title">Detalles del Vehículo</div>
            <div class="row clearfix"><span class="label">Placa:</span> <span class="value">' . strtoupper($datos->placa) . '</span></div>
            <div class="row clearfix"><span class="label">Marca:</span> <span class="value">' . strtoupper($datos->marca) . '</span></div>
            <div class="row clearfix"><span class="label">Tipo:</span> <span class="value">' . strtoupper($datos->tipo_vehiculo) . '</span></div>
            <div class="row clearfix"><span class="label">Ubicación:</span> <span class="value">' . strtoupper($datos->codigo_espacio) . '</span></div>
        </div>

        <div class="section">
            <div class="section-title">Tiempos de Estancia</div>
            <div class="row clearfix"><span class="label">Entrada:</span> <span class="value">' . date('d/m/Y H:i', strtotime($datos->hora_entrada)) . '</span></div>
            <div class="row clearfix"><span class="label">Salida:</span> <span class="value">' . date('d/m/Y H:i', strtotime($datos->hora_salida)) . '</span></div>
        </div>

        <div class="section">
            <div class="section-title">Método de Pago</div>
            <div class="row clearfix"><span class="label">Forma:</span> <span class="value">' . ($datos->metodo_pago ? strtoupper($datos->metodo_pago) : "EFECTIVO") . '</span></div>
        </div>

        <div class="total-box">
            <div class="total-label">Total Pagado</div>
            <div class="total-amount">$' . number_format($datos->total_parqueo, 2) . '</div>
        </div>

        <div class="footer">
            <p><strong>¡GRACIAS POR SU PREFERENCIA!</strong></p>
            <p>Comprobante generado automáticamente el ' . date('d/m/Y H:i') . '</p>
        </div>
    </div>
</body>
</html>
';

// 7. Cargar HTML y generar PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A5', 'portrait');
$dompdf->render();

// 8. Enviar al navegador
$dompdf->stream("Recibo_Park_" . $id_parqueo . ".pdf", ["Attachment" => false]);
