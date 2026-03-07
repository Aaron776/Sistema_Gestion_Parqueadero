<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/ReportesModelo.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// 1. Verificar sesión de admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    die("Acceso denegado.");
}

// 2. Obtener datos
$reportesModelo = new ReportesModelo();
$datos = $reportesModelo->obtenerIngresosPorTipoVehiculo();

// 3. Configurar Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// 4. Construir HTML
$html = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: "Helvetica", "Arial", sans-serif; color: #1e293b; margin: 0; padding: 20px; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #f59e0b; padding-bottom: 20px; }
        .header h1 { color: #0f172a; margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { color: #64748b; margin: 5px 0 0; font-size: 14px; }
        
        .report-info { margin-bottom: 20px; font-size: 12px; color: #64748b; display: flex; justify-content: space-between; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f8fafc; color: #475569; font-weight: 700; text-align: left; padding: 12px 15px; border-bottom: 2px solid #e2e8f0; text-transform: uppercase; font-size: 11px; }
        td { padding: 12px 15px; border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; }
        tr:nth-child(even) { background-color: #fcfcfc; }
        
        .amount { text-align: right; font-weight: 700; color: #0f172a; }
        .qty { text-align: center; }
        
        .type-badge { padding: 4px 10px; border-radius: 20px; background: #fffbeb; color: #92400e; font-weight: 700; border: 1px solid #fef3c7; }
        
        .total-row { background-color: #fffbeb !important; }
        .total-row td { font-weight: 800; color: #92400e; font-size: 14px; border-top: 2px solid #fde68a; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMART PARKING</h1>
        <p>Ingresos por Tipo de Vehículo</p>
    </div>

    <div class="report-info">
        <span>Fecha de generación: ' . date('d/m/Y H:i') . '</span>
        <span style="float: right;">Periodo: Histórico Total</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tipo de Vehículo</th>
                <th class="qty">Servicios Realizados</th>
                <th class="amount">Total Recaudado</th>
            </tr>
        </thead>
        <tbody>';

$gran_total = 0;
$total_servicios = 0;
if (empty($datos)) {
    $html .= '<tr><td colspan="3" style="text-align: center;">No hay datos de ingresos registrados.</td></tr>';
} else {
    foreach ($datos as $fila) {
        $gran_total += $fila->total_ingresos;
        $total_servicios += $fila->cantidad_servicios;
        $html .= '
                <tr>
                    <td><span class="type-badge">' . strtoupper($fila->tipo) . '</span></td>
                    <td class="qty">' . $fila->cantidad_servicios . '</td>
                    <td class="amount">$' . number_format($fila->total_ingresos, 2) . '</td>
                </tr>';
    }
}

$html .= '
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td>TOTAL GENERAL:</td>
                <td class="qty">' . $total_servicios . '</td>
                <td class="amount">$' . number_format($gran_total, 2) . '</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Sistema de Gestión de Parqueaderos "Smart Parking" &copy; ' . date('Y') . '</p>
        <p>Este reporte ayuda a identificar la rentabilidad por categoría de transporte.</p>
    </div>
</body>
</html>';

// 6. Generar PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// 7. Salida
$dompdf->stream("Reporte_Ingresos_Tipo_Vehiculo.pdf", ["Attachment" => false]);
