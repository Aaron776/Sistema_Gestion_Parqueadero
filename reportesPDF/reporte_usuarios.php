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
$datos = $reportesModelo->obtenerUsuariosRegistrados();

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
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #00b8ff; padding-bottom: 20px; }
        .header h1 { color: #0f172a; margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { color: #64748b; margin: 5px 0 0; font-size: 14px; }
        
        .report-info { margin-bottom: 20px; font-size: 12px; color: #64748b; display: flex; justify-content: space-between; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f8fafc; color: #475569; font-weight: 700; text-align: left; padding: 12px 15px; border-bottom: 2px solid #e2e8f0; text-transform: uppercase; font-size: 11px; }
        td { padding: 12px 15px; border-bottom: 1px solid #f1f5f9; font-size: 12px; color: #334155; }
        tr:nth-child(even) { background-color: #fcfcfc; }
        
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .badge-admin { background: #fee2e2; color: #991b1b; }
        .badge-operador { background: #e0f2fe; color: #075985; }
        .badge-cliente { background: #f0fdf4; color: #166534; }
        
        .status-dot { height: 8px; width: 8px; border-radius: 50%; display: inline-block; margin-right: 5px; }
        .active { background-color: #10b981; }
        .inactive { background-color: #ef4444; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMART PARKING</h1>
        <p>Listado de Usuarios del Sistema</p>
    </div>

    <div class="report-info">
        <span>Fecha de generación: ' . date('d/m/Y H:i') . '</span>
        <span style="float: right;">Total Usuarios: ' . count($datos) . '</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre Completo</th>
                <th>Correo Electrónico</th>
                <th>Rol</th>
                <th>Registro</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>';

if (empty($datos)) {
    $html .= '<tr><td colspan="5" style="text-align: center;">No hay usuarios registrados en el sistema.</td></tr>';
} else {
    foreach ($datos as $fila) {
        $badge_class = 'badge-' . strtolower($fila->rol);
        $status_class = $fila->estado ? 'active' : 'inactive';
        $status_text = $fila->estado ? 'Activo' : 'Inactivo';

        $html .= '
                <tr>
                    <td><strong>' . htmlspecialchars($fila->nombre) . '</strong></td>
                    <td>' . htmlspecialchars($fila->email) . '</td>
                    <td><span class="badge ' . $badge_class . '">' . strtoupper($fila->rol) . '</span></td>
                    <td>' . date('d/m/Y', strtotime($fila->fecha_registro)) . '</td>
                    <td><span class="status-dot ' . $status_class . '"></span> ' . $status_text . '</td>
                </tr>';
    }
}

$html .= '
        </tbody>
    </table>

    <div class="footer">
        <p>Sistema de Gestión de Parqueaderos "Smart Parking" &copy; ' . date('Y') . '</p>
    </div>
</body>
</html>';

// 6. Generar PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// 7. Salida
$dompdf->stream("Reporte_Usuarios_Registrados.pdf", ["Attachment" => false]);
