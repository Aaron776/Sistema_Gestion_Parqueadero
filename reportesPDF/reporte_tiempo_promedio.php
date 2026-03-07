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
$datos = $reportesModelo->obtenerTiempoPromedioEstacionamiento();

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
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #8b5cf6; padding-bottom: 20px; }
        .header h1 { color: #0f172a; margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { color: #64748b; margin: 5px 0 0; font-size: 14px; }
        
        .report-info { margin-bottom: 20px; font-size: 12px; color: #64748b; display: flex; justify-content: space-between; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f8fafc; color: #475569; font-weight: 700; text-align: left; padding: 12px 15px; border-bottom: 2px solid #e2e8f0; text-transform: uppercase; font-size: 11px; }
        td { padding: 12px 15px; border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #334155; }
        tr:nth-child(even) { background-color: #fcfcfc; }
        
        .time { text-align: right; font-weight: 600; color: #0f172a; }
        .highlight { color: #8b5cf6; font-weight: 800; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMART PARKING</h1>
        <p>Tiempo Promedio de Estacionamiento</p>
    </div>

    <div class="report-info">
        <span>Fecha de generación: ' . date('d/m/Y H:i') . '</span>
        <span style="float: right;">Unidad: Minutos</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tipo de Vehículo</th>
                <th class="time">Mínimo (Min)</th>
                <th class="time">Promedio (Min)</th>
                <th class="time">Máximo (Min)</th>
            </tr>
        </thead>
        <tbody>';

if (empty($datos)) {
    $html .= '<tr><td colspan="4" style="text-align: center;">No hay datos de tiempos registrados.</td></tr>';
} else {
    foreach ($datos as $fila) {
        $html .= '
                <tr>
                    <td><strong>' . strtoupper($fila->tipo) . '</strong></td>
                    <td class="time">' . number_format($fila->tiempo_minimo, 1) . '</td>
                    <td class="time highlight">' . number_format($fila->minutos_promedio, 1) . '</td>
                    <td class="time">' . number_format($fila->tiempo_maximo, 1) . '</td>
                </tr>';
    }
}

$html .= '
        </tbody>
    </table>

    <div class="footer">
        <p>Sistema de Gestión de Parqueaderos "Smart Parking" &copy; ' . date('Y') . '</p>
        <p>Este análisis es crucial para optimizar la rotación de los espacios de parqueo.</p>
    </div>
</body>
</html>';

// 6. Generar PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// 7. Salida
$dompdf->stream("Reporte_Tiempo_Promedio.pdf", ["Attachment" => false]);
