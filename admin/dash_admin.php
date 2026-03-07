<?php
require_once '../autorizacion/auth.php';

// Verificar que tenga rol de admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../acceso_denegado.php"); // si no lo mandamos al login
    exit();
}
require_once '../modelos/EspaciosModelo.php';
require_once '../modelos/PagosModelo.php';
$espaciosModelo = new EspaciosModelo();
$pagosModelo = new PagosModelo();

$espaciosDisponibles = $espaciosModelo->obtenerTotalEspaciosLibres(); // obtener cantidad de espacios disponibles
$espaciosOcupados = $espaciosModelo->obtenerTotalEspaciosOcupados(); // obtener cantidad de espacios ocupados
$espaciosReservados = $espaciosModelo->obtenerTotalEspaciosReservados(); // obtener cantidad de espacios reservados
$totalEspaciosObj = $espaciosModelo->obtenerTotalEspacios(); // obtener total de espacios

$ingresosHoy = $pagosModelo->obtenerIngresosHoy(); // obtener ingresos del día
$ingresosSemana = $pagosModelo->obtenerIngresosUltimos7Dias(); // obtener ingresos de los últimos 7 días

// Preparar datos para la gráfica de ingresos (Semana)
$labelsSemana = [];
$dataSemana = [];
foreach ($ingresosSemana as $dia) {
    $labelsSemana[] = $dia->dia;
    $dataSemana[] = $dia->total;
}


include '../templates/header.php';
?>
<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Espacios Totales</span>
            <div class="stat-icon">
                <i class="fas fa-layer-group"></i>
            </div>
        </div>
        <div class="stat-value"><?php echo $totalEspaciosObj->total; ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Ocupados</span>
            <div class="stat-icon">
                <i class="fas fa-car"></i>
            </div>
        </div>
        <div class="stat-value"><?php echo $espaciosOcupados->total; ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Disponibles</span>
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-value"><?php echo $espaciosDisponibles->total; ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Ingresos Hoy</span>
            <div class="stat-icon">
                <i class="fas fa-coin"></i>
            </div>
        </div>
        <div class="stat-value">$<?php echo number_format($ingresosHoy->total, 2); ?></div>
    </div>
</div>

<!-- Charts -->
<div class="charts-grid">
    <div class="chart-card">
        <div class="chart-header">
            <h3>Ingresos de la Semana</h3>
            <div class="chart-actions">
                <button class="chart-btn" title="Descargar"><i class="fas fa-download"></i></button>
            </div>
        </div>
        <canvas id="weeklyIncomeChart" style="width:100%; height:250px;"></canvas>
    </div>

    <div class="chart-card">
        <div class="chart-header">
            <h3>Distribución de Espacios</h3>
            <div class="chart-actions">
                <button class="chart-btn" title="Ver detalles"><i class="fas fa-chart-pie"></i></button>
            </div>
        </div>
        <canvas id="occupancyChart" style="width:100%; height:250px;"></canvas>
    </div>
</div>

<!-- Table -->
<div class="table-section">
    <div class="table-header">
        <h3>Movimientos Recientes</h3>
        <button class="add-button">
            <i class="fas fa-plus"></i>
            Nuevo Ingreso
        </button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Espacio</th>
                    <th>Placa</th>
                    <th>Vehículo</th>
                    <th>Ingreso</th>
                    <th>Tiempo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong style="color: #00ff9d;">A-12</strong></td>
                    <td>ABC-123</td>
                    <td>Toyota Corolla</td>
                    <td>08:30 AM</td>
                    <td>2h 15m</td>
                    <td><span class="status status-occupied">Ocupado</span></td>
                    <td>
                        <div class="action-group">
                            <button class="table-action"><i class="fas fa-eye"></i></button>
                            <button class="table-action"><i class="fas fa-edit"></i></button>
                            <button class="table-action"><i class="fas fa-print"></i></button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td><strong style="color: #00ff9d;">B-05</strong></td>
                    <td>XYZ-789</td>
                    <td>Honda Civic</td>
                    <td>09:15 AM</td>
                    <td>1h 30m</td>
                    <td><span class="status status-occupied">Ocupado</span></td>
                    <td>
                        <div class="action-group">
                            <button class="table-action"><i class="fas fa-eye"></i></button>
                            <button class="table-action"><i class="fas fa-edit"></i></button>
                            <button class="table-action"><i class="fas fa-print"></i></button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td><strong style="color: #00ff9d;">C-08</strong></td>
                    <td>DEF-456</td>
                    <td>Nissan Versa</td>
                    <td>10:00 AM</td>
                    <td>45m</td>
                    <td><span class="status status-reserved">Reservado</span></td>
                    <td>
                        <div class="action-group">
                            <button class="table-action"><i class="fas fa-eye"></i></button>
                            <button class="table-action"><i class="fas fa-edit"></i></button>
                            <button class="table-action"><i class="fas fa-print"></i></button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td><strong style="color: #00ff9d;">A-03</strong></td>
                    <td>GHI-789</td>
                    <td>Mazda 3</td>
                    <td>--:-- --</td>
                    <td>--</td>
                    <td><span class="status status-available">Disponible</span></td>
                    <td>
                        <div class="action-group">
                            <button class="table-action"><i class="fas fa-eye"></i></button>
                            <button class="table-action"><i class="fas fa-edit"></i></button>
                            <button class="table-action"><i class="fas fa-print"></i></button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td><strong style="color: #00ff9d;">D-15</strong></td>
                    <td>JKL-012</td>
                    <td>Renault Kwid</td>
                    <td>10:45 AM</td>
                    <td>15m</td>
                    <td><span class="status status-occupied">Ocupado</span></td>
                    <td>
                        <div class="action-group">
                            <button class="table-action"><i class="fas fa-eye"></i></button>
                            <button class="table-action"><i class="fas fa-edit"></i></button>
                            <button class="table-action"><i class="fas fa-print"></i></button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<script>
    // Gráfica de Ingresos Semanales (Line Chart)
    const ctxWeekly = document.getElementById('weeklyIncomeChart').getContext('2d');
    new Chart(ctxWeekly, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labelsSemana); ?>,
            datasets: [{
                label: 'Ingresos ($)',
                data: <?php echo json_encode($dataSemana); ?>,
                borderColor: '#00ff9d',
                backgroundColor: 'rgba(0, 255, 157, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#00ff9d',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    },
                    ticks: {
                        color: '#94a3b8'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#94a3b8'
                    }
                }
            }
        }
    });

    // Gráfica de Ocupación (Doughnut Chart)
    const ctxOccupancy = document.getElementById('occupancyChart').getContext('2d');
    new Chart(ctxOccupancy, {
        type: 'doughnut',
        data: {
            labels: ['Libres', 'Ocupados', 'Reservados'],
            datasets: [{
                data: [
                    <?php echo $espaciosDisponibles->total; ?>,
                    <?php echo $espaciosOcupados->total; ?>,
                    <?php echo $espaciosReservados->total; ?>
                ],
                backgroundColor: ['#00ff9d', '#ff4d4d', '#f59e0b'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#94a3b8',
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            family: 'Plus Jakarta Sans',
                            size: 12
                        }
                    }
                }
            }
        }
    });
</script>
<?php include_once '../templates/footer.php'; ?>