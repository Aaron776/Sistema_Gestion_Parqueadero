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
$anio_filtro = isset($_GET['anio']) ? $_GET['anio'] : null;
$mes_filtro = isset($_GET['mes']) ? $_GET['mes'] : null;

$es_detalle = ($anio_filtro && $mes_filtro);
$datos = $es_detalle ?
    $reportesModelo->obtenerDetalleIngresosMes($anio_filtro, $mes_filtro) :
    $reportesModelo->obtenerIngresosMensuales();

// 3. Configurar Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// 4. Traducción de meses
$meses = [
    '01' => 'Enero',
    '02' => 'Febrero',
    '03' => 'Marzo',
    '04' => 'Abril',
    '05' => 'Mayo',
    '06' => 'Junio',
    '07' => 'Julio',
    '08' => 'Agosto',
    '09' => 'Septiembre',
    '10' => 'Octubre',
    '11' => 'Noviembre',
    '12' => 'Diciembre'
];

// 5. Construir HTML
$titulo = $es_detalle ? "Detalle de Ingresos - " . $meses[$mes_filtro] . " " . $anio_filtro : "Resumen de Ingresos Mensuales";

$html = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: "Helvetica", "Arial", sans-serif; color: #1e293b; margin: 0; padding: 20px; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #00ff9d; padding-bottom: 20px; }
        .header h1 { color: #0f172a; margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { color: #64748b; margin: 5px 0 0; font-size: 14px; }
        
        .report-info { margin-bottom: 20px; font-size: 12px; color: #64748b; display: flex; justify-content: space-between; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f8fafc; color: #475569; font-weight: 700; text-align: left; padding: 12px 15px; border-bottom: 2px solid #e2e8f0; text-transform: uppercase; font-size: 11px; }
        td { padding: 12px 15px; border-bottom: 1px solid #f1f5f9; font-size: 12px; color: #334155; }
        tr:nth-child(even) { background-color: #fcfcfc; }
        
        .amount { text-align: right; font-weight: 700; color: #0f172a; }
        .status { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .status-efectivo { background: #ecfdf5; color: #059669; }
        .status-tarjeta { background: #eff6ff; color: #2563eb; }
        
        .total-row { background-color: #f0fdf4 !important; }
        .total-row td { font-weight: 800; color: #166534; font-size: 14px; border-top: 2px solid #bbf7d0; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMART PARKING</h1>
        <p>' . $titulo . '</p>
    </div>

    <div class="report-info">
        <span>Fecha de generación: ' . date('d/m/Y H:i') . '</span>
        <span style="float: right;">Generado por: Administrador</span>
    </div>

    <table>
        <thead>
            <tr>';
if ($es_detalle) {
    $html .= '
                <th>Fecha</th>
                <th>Placa</th>
                <th>Tipo</th>
                <th>Método</th>
                <th class="amount">Monto</th>';
} else {
    $html .= '
                <th>Año</th>
                <th>Mes</th>
                <th class="amount">Total Ingresos</th>';
}
$html .= '
            </tr>
        </thead>
        <tbody>';

$gran_total = 0;
if (empty($datos)) {
    $html .= '<tr><td colspan="' . ($es_detalle ? 5 : 3) . '" style="text-align: center;">No se encontraron registros de ingresos.</td></tr>';
} else {
    foreach ($datos as $fila) {
        if ($es_detalle) {
            $gran_total += $fila->monto;
            $metodo_class = (strtolower($fila->metodo) == 'efectivo') ? 'status-efectivo' : 'status-tarjeta';
            $html .= '
                    <tr>
                        <td>' . date('d/m/Y H:i', strtotime($fila->fecha_pago)) . '</td>
                        <td>' . strtoupper($fila->placa) . '</td>
                        <td>' . strtoupper($fila->tipo_vehiculo) . '</td>
                        <td><span class="status ' . $metodo_class . '">' . ($fila->metodo ?: 'EFECTIVO') . '</span></td>
                        <td class="amount">$' . number_format($fila->monto, 2) . '</td>
                    </tr>';
        } else {
            $gran_total += $fila->total;
            $html .= '
                    <tr>
                        <td>' . $fila->anio . '</td>
                        <td>' . ($meses[$fila->mes_numero] ?? $fila->mes_nombre) . '</td>
                        <td class="amount">$' . number_format($fila->total, 2) . '</td>
                    </tr>';
        }
    }
}

$html .= '
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="' . ($es_detalle ? 4 : 2) . '" style="text-align: right;">TOTAL GENERAL:</td>
                <td class="amount">$' . number_format($gran_total, 2) . '</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Sistema de Gestión de Parqueaderos "Smart Parking" &copy; ' . date('Y') . '</p>
        <p>Documento confidencial para uso administrativo exclusivo.</p>
    </div>
</body>
</html>';

// 6. Generar PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// 7. Salida
$filename = $es_detalle ? "Reporte_Detalle_" . $anio_filtro . "_" . $mes_filtro : "Reporte_Ingresos_Mensuales";
$dompdf->stream($filename . ".pdf", ["Attachment" => false]);
