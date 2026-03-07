<?php
require_once '../autorizacion/auth.php';

// Verificar que tenga rol de admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../acceso_denegado.php"); // si no lo mandamos al acceso denegado
    exit();
}

include '../templates/header.php';
?>
<style>
    /* Fondo con gráficos animados - Único de esta vista */
    .charts-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        opacity: 0.03;
        pointer-events: none;
    }

    .chart-line-bg {
        position: absolute;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #00b8ff, #00ff9d, #00b8ff, transparent);
        animation: chartMove 8s linear infinite;
    }

    .chart-line-bg:nth-child(1) {
        top: 20%;
        animation-delay: 0s;
    }

    .chart-line-bg:nth-child(2) {
        top: 40%;
        animation-delay: 2s;
    }

    .chart-line-bg:nth-child(3) {
        top: 60%;
        animation-delay: 4s;
    }

    .chart-line-bg:nth-child(4) {
        top: 80%;
        animation-delay: 6s;
    }

    @keyframes chartMove {
        0% {
            transform: translateX(-100%) scaleX(0.5);
            opacity: 0;
        }

        50% {
            transform: translateX(0) scaleX(1);
            opacity: 0.5;
        }

        100% {
            transform: translateX(100%) scaleX(0.5);
            opacity: 0;
        }
    }

    /* Contenedor principal de reportes */
    .reports-view {
        padding: 20px;
        animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Contenedor principal */
    .reports-container {
        max-width: 1400px;
        margin: 0 auto 30px;
        padding: 0 30px;
    }

    /* Barra de filtros */
    .filters-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        padding: 20px 30px;
        border: 1px solid rgba(0, 255, 157, 0.2);
        animation: slideUp 0.6s ease;
        flex-wrap: wrap;
        gap: 20px;
    }

    .filter-group {
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-select {
        padding: 12px 25px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: white;
        font-size: 14px;
        cursor: pointer;
        outline: none;
        min-width: 150px;
    }

    .filter-select option {
        background: #1e293b;
    }

    .date-range {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .date-input {
        padding: 12px 15px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: white;
        font-size: 14px;
        outline: none;
    }

    .date-input:focus {
        border-color: #00ff9d;
    }

    .btn-export {
        padding: 12px 30px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border: none;
        border-radius: 12px;
        color: #0f172a;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .btn-export:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 255, 157, 0.3);
    }

    /* Grid de reportes */
    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .report-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 25px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .report-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #00ff9d, #00b8ff);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .report-card:hover {
        transform: translateY(-5px);
        border-color: #00ff9d;
        box-shadow: 0 15px 40px rgba(0, 255, 157, 0.2);
    }

    .report-card:hover::before {
        opacity: 1;
    }

    .report-icon {
        width: 60px;
        height: 60px;
        background: rgba(0, 255, 157, 0.1);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        color: #00ff9d;
        font-size: 28px;
        transition: all 0.3s ease;
    }

    .report-card:hover .report-icon {
        transform: rotate(360deg) scale(1.1);
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
    }

    .report-category {
        display: inline-block;
        padding: 4px 12px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 30px;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 10px;
        align-self: flex-start;
    }

    .report-title {
        color: white;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .report-description {
        color: #94a3b8;
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 20px;
        flex: 1;
    }

    .report-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        font-size: 12px;
    }

    .report-date {
        color: #94a3b8;
    }

    .report-date i {
        color: #00ff9d;
        margin-right: 5px;
    }

    .report-size {
        color: #00ff9d;
        font-weight: 600;
    }

    .report-actions {
        display: flex;
        gap: 10px;
    }

    .btn-generate {
        flex: 1;
        padding: 12px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border: none;
        border-radius: 12px;
        color: #0f172a;
        font-weight: 700;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-decoration: none;
    }

    .btn-generate:hover,
    .btn-generate:visited,
    .btn-generate:active {
        color: #0f172a;
        text-decoration: none;
    }

    .btn-generate:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 255, 157, 0.3);
    }

    .btn-preview {
        width: 45px;
        height: 45px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-preview:hover {
        border-color: #00ff9d;
        color: #00ff9d;
        transform: translateY(-3px);
    }

    /* Reportes rápidos */
    .quick-reports {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(0, 255, 157, 0.2);
        border-radius: 25px;
        padding: 30px;
        margin-bottom: 30px;
    }

    .quick-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .quick-header h3 {
        color: white;
        font-size: 18px;
        font-weight: 700;
    }

    .quick-header h3 i {
        color: #00ff9d;
        margin-right: 10px;
    }

    .quick-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .quick-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .quick-item:hover {
        background: rgba(0, 255, 157, 0.1);
        border-color: #00ff9d;
        transform: translateX(5px);
    }

    .quick-icon {
        width: 40px;
        height: 40px;
        background: rgba(0, 255, 157, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00ff9d;
        font-size: 18px;
    }

    .quick-info h4 {
        color: white;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .quick-info p {
        color: #94a3b8;
        font-size: 11px;
    }

    /* Modal de generación */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(5px);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }

    .modal.active {
        display: flex;
    }

    .modal-content {
        background: #1e293b;
        border-radius: 30px;
        width: 90%;
        max-width: 450px;
        padding: 40px;
        position: relative;
        border: 1px solid rgba(0, 255, 157, 0.3);
        animation: slideUpModal 0.5s ease;
    }

    @keyframes slideUpModal {
        from {
            transform: translateY(50px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .modal-header h3 {
        color: white;
        font-size: 24px;
        font-weight: 700;
    }

    .modal-header h3 i {
        color: #00ff9d;
        margin-right: 10px;
    }

    .close-modal {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .close-modal:hover {
        background: #ff4d4d;
        border-color: #ff4d4d;
    }

    .progress-container {
        text-align: center;
        margin: 30px 0;
    }

    .progress-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: conic-gradient(#00ff9d 0deg, #00b8ff 0deg);
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .progress-circle::before {
        content: '';
        position: absolute;
        width: 100px;
        height: 100px;
        background: #1e293b;
        border-radius: 50%;
    }

    .progress-value {
        position: relative;
        z-index: 1;
        color: white;
        font-size: 24px;
        font-weight: 800;
    }

    .progress-text {
        color: white;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .progress-subtext {
        color: #94a3b8;
        font-size: 14px;
    }

    .modal-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .modal-btn {
        flex: 1;
        padding: 15px;
        border-radius: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .modal-btn.download {
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
    }

    .modal-btn.download:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 255, 157, 0.3);
    }

    .modal-btn.cancel {
        background: rgba(255, 77, 77, 0.1);
        color: #ff4d4d;
        border: 1px solid rgba(255, 77, 77, 0.3);
    }

    .modal-btn.cancel:hover {
        background: rgba(255, 77, 77, 0.2);
        transform: translateY(-3px);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .quick-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .header {
            flex-direction: column;
            gap: 10px;
            padding: 10px;
        }

        .header-left {
            width: 100%;
            justify-content: space-between;
        }

        .page-title {
            display: none;
        }

        .filters-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-group {
            flex-direction: column;
        }

        .date-range {
            flex-direction: column;
        }

        .reports-grid {
            grid-template-columns: 1fr;
        }

        .quick-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Fondo de gráficos -->
<div class="charts-bg">
    <div class="chart-line-bg"></div>
    <div class="chart-line-bg"></div>
    <div class="chart-line-bg"></div>
    <div class="chart-line-bg"></div>
</div>

<div class="reports-container">
    <!-- Barra de filtros -->
    <div class="filters-bar">
        <div class="filter-group">
            <select class="filter-select">
                <option value="all">Todos los períodos</option>
                <option value="today">Hoy</option>
                <option value="week">Esta semana</option>
                <option value="month">Este mes</option>
                <option value="year">Este año</option>
                <option value="custom">Personalizado</option>
            </select>
            <div class="date-range">
                <input type="date" class="date-input" value="2024-03-01">
                <span style="color: #94a3b8;">a</span>
                <input type="date" class="date-input" value="2024-03-31">
            </div>
            <select class="filter-select">
                <option value="pdf">PDF</option>
                <option value="excel">Excel</option>
                <option value="csv">CSV</option>
                <option value="html">HTML</option>
            </select>
        </div>
        <button class="btn-export">
            <i class="fas fa-file-export"></i> Exportar Todo
        </button>
    </div>

    <!-- Grid de reportes (10 tarjetas) -->
    <div class="reports-grid">
        <!-- Tarjeta 1 - Ingresos Mensuales -->
        <div class="report-card">
            <div class="report-icon"><i class="fas fa-dollar-sign"></i></div>
            <span class="report-category">FINANCIERO</span>
            <h3 class="report-title">Ingresos Mensuales</h3>
            <p class="report-description">Resumen detallado de ingresos por mes, incluyendo pagos en efectivo, tarjeta y suscripciones.</p>
            <div class="report-meta">
                <span class="report-date"><i class="fas fa-calendar"></i> Actualizado: Hoy</span>
                <span class="report-size">PDF · 2.4 MB</span>
            </div>
            <div class="report-actions">
                <a href="../reportesPDF/reporte_ingresos_mensuales.php" type="button" class="btn-generate">
                    <i class="fas fa-file-pdf"></i> Generar
                </a>
                <button class="btn-preview" onclick="previewReport('Ingresos Mensuales')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <!-- Tarjeta 2 - Ocupación por Hora -->
        <div class="report-card">
            <div class="report-icon"><i class="fas fa-chart-line"></i></div>
            <span class="report-category">ESTADÍSTICAS</span>
            <h3 class="report-title">Ingresos por Dia</h3>
            <p class="report-description">Análisis de ingresos del parqueadero por dia.</p>
            <div class="report-meta">
                <span class="report-date"><i class="fas fa-calendar"></i> Actualizado: Ayer</span>
                <span class="report-size">PDF · 1.8 MB</span>
            </div>
            <div class="report-actions">
                <a href="../reportesPDF/reporte_ingresos_diarios.php" type="button" class="btn-generate">
                    <i class="fas fa-file-pdf"></i> Generar
                </a>
                <button class="btn-preview" onclick="previewReport('Ingresos por Dia')"><i class="fas fa-eye"></i></button>
            </div>
        </div>

        <!-- Tarjeta 3 - Top 10 Vehículos Frecuentes -->
        <div class="report-card">
            <div class="report-icon"><i class="fas fa-trophy"></i></div>
            <span class="report-category">CLIENTES</span>
            <h3 class="report-title">Top 10 Vehículos Frecuentes</h3>
            <p class="report-description">Listado de los vehículos que más utilizan el servicio, con frecuencia y tiempo promedio.</p>
            <div class="report-meta">
                <span class="report-date"><i class="fas fa-calendar"></i> Actualizado: Semanal</span>
                <span class="report-size">PDF · 1.2 MB</span>
            </div>
            <div class="report-actions">
                <a href="../reportesPDF/reporte_top_vehiculos.php" type="button" class="btn-generate">
                    <i class="fas fa-file-pdf"></i> Generar
                </a>
                <button class="btn-preview" onclick="previewReport('Top 10 Vehículos Frecuentes')"><i class="fas fa-eye"></i></button>
            </div>
        </div>

        <!-- Tarjeta 4 - Ingresos por Tipo de Vehículo -->
        <div class="report-card">
            <div class="report-icon"><i class="fas fa-chart-pie"></i></div>
            <span class="report-category">FINANCIERO</span>
            <h3 class="report-title">Ingresos por Tipo de Vehículo</h3>
            <p class="report-description">Distribución de ingresos según tipo de vehículo: automóviles, motos, camionetas, etc.</p>
            <div class="report-meta">
                <span class="report-date"><i class="fas fa-calendar"></i> Actualizado: Hoy</span>
                <span class="report-size">PDF · 1.5 MB</span>
            </div>
            <div class="report-actions">
                <a href="../reportesPDF/reporte_ingresos_tipo_vehiculo.php" type="button" class="btn-generate">
                    <i class="fas fa-file-pdf"></i> Generar
                </a>
                <button class="btn-preview" onclick="previewReport('Ingresos por Tipo de Vehículo')"><i class="fas fa-eye"></i></button>
            </div>
        </div>

        <!-- Tarjeta 5 - Tiempo Promedio de Estacionamiento -->
        <div class="report-card">
            <div class="report-icon"><i class="fas fa-hourglass-half"></i></div>
            <span class="report-category">ANÁLISIS</span>
            <h3 class="report-title">Tiempo Promedio de Estacionamiento</h3>
            <p class="report-description">Estadísticas de duración de estacionamiento por día de la semana y hora del día.</p>
            <div class="report-meta">
                <span class="report-date"><i class="fas fa-calendar"></i> Actualizado: Ayer</span>
                <span class="report-size">PDF · 2.1 MB</span>
            </div>
            <div class="report-actions">
                <a href="../reportesPDF/reporte_tiempo_promedio.php" type="button" class="btn-generate">
                    <i class="fas fa-file-pdf"></i> Generar
                </a>
                <button class="btn-preview" onclick="previewReport('Tiempo Promedio')"><i class="fas fa-eye"></i></button>
            </div>
        </div>

        <!-- Tarjeta 6 - Ingresos por Día de la Semana -->
        <div class="report-card">
            <div class="report-icon"><i class="fas fa-calendar-week"></i></div>
            <span class="report-category">FINANCIERO</span>
            <h3 class="report-title">Ingresos Anuales</h3>
            <p class="report-description">Análisis de ingresos anuales.</p>
            <div class="report-meta">
                <span class="report-date"><i class="fas fa-calendar"></i> Actualizado: Anual</span>
                <span class="report-size">PDF · 1.3 MB</span>
            </div>
            <div class="report-actions">
                <a href="../reportesPDF/reporte_ingresos_anuales.php" type="button" class="btn-generate">
                    <i class="fas fa-file-pdf"></i> Generar
                </a>
                <button class="btn-preview" onclick="previewReport('Ingresos Anuales')"><i class="fas fa-eye"></i></button>
            </div>
        </div>

        <!-- Tarjeta 7 - Reporte de Usuarios Registrados -->
        <div class="report-card">
            <div class="report-icon"><i class="fas fa-users"></i></div>
            <span class="report-category">USUARIOS</span>
            <h3 class="report-title">Usuarios Registrados</h3>
            <p class="report-description">Listado completo de usuarios con sus datos de contacto y fecha de registro.</p>
            <div class="report-meta">
                <span class="report-date"><i class="fas fa-calendar"></i> Actualizado: Hoy</span>
                <span class="report-size">PDF · 3.2 MB</span>
            </div>
            <div class="report-actions">
                <a href="../reportesPDF/reporte_usuarios.php" type="button" class="btn-generate">
                    <i class="fas fa-file-pdf"></i> Generar
                </a>
                <button class="btn-preview" onclick="previewReport('Usuarios Registrados')"><i class="fas fa-eye"></i></button>
            </div>
        </div>
    </div>

    <!-- Reportes rápidos predefinidos -->
    <div class="quick-reports">
        <div class="quick-header">
            <h3><i class="fas fa-bolt"></i> Reportes Rápidos</h3>
            <span style="color: #94a3b8;">Generación instantánea</span>
        </div>
        <div class="quick-grid">
            <div class="quick-item" onclick="quickReport('Resumen del Día')">
                <div class="quick-icon"><i class="fas fa-sun"></i></div>
                <div class="quick-info">
                    <h4>Resumen del Día</h4>
                    <p>Ingresos, ocupación, salidas</p>
                </div>
            </div>
            <div class="quick-item" onclick="quickReport('Semanal')">
                <div class="quick-icon"><i class="fas fa-calendar-week"></i></div>
                <div class="quick-info">
                    <h4>Reporte Semanal</h4>
                    <p>Comparativa vs semana anterior</p>
                </div>
            </div>
            <div class="quick-item" onclick="quickReport('Mensual')">
                <div class="quick-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="quick-info">
                    <h4>Reporte Mensual</h4>
                    <p>Resumen ejecutivo</p>
                </div>
            </div>
            <div class="quick-item" onclick="quickReport('Anual')">
                <div class="quick-icon"><i class="fas fa-calendar"></i></div>
                <div class="quick-info">
                    <h4>Reporte Anual</h4>
                    <p>Estadísticas completas</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de generación -->
<div id="reportModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle"><i class="fas fa-file-pdf"></i> Generando Reporte</h3>
            <div class="close-modal" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </div>
        </div>
        <div class="progress-container">
            <div class="progress-circle">
                <div class="progress-value" id="progressValue">0%</div>
            </div>
            <div class="progress-text" id="progressStatus">Preparando datos...</div>
            <div class="progress-subtext">Por favor espere un momento</div>
        </div>
        <div class="modal-actions" id="modalActions" style="display: none;">
            <button class="modal-btn download" onclick="downloadReport()">
                <i class="fas fa-download"></i> Descargar
            </button>
            <button class="modal-btn cancel" onclick="closeModal()">
                Cerrar
            </button>
        </div>
    </div>
</div>

<script>
    function generateReport(reportName) {
        const modal = document.getElementById('reportModal');
        const title = document.getElementById('modalTitle');
        const progressValue = document.getElementById('progressValue');
        const progressStatus = document.getElementById('progressStatus');
        const modalActions = document.getElementById('modalActions');
        const progressCircle = document.querySelector('.progress-circle');

        modal.classList.add('active');
        title.innerHTML = `<i class="fas fa-file-pdf"></i> Generando: ${reportName}`;
        modalActions.style.display = 'none';

        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 15;
            if (progress >= 100) {
                progress = 100;
                clearInterval(interval);
                progressStatus.innerText = '¡Reporte listo!';
                modalActions.style.display = 'flex';

                Swal.fire({
                    icon: 'success',
                    title: 'Reporte Generado',
                    text: `El reporte "${reportName}" se ha generado correctamente.`,
                    background: '#1e293b',
                    color: '#fff',
                    confirmButtonColor: '#00ff9d'
                });
            } else if (progress > 70) {
                progressStatus.innerText = 'Finalizando formato...';
            } else if (progress > 30) {
                progressStatus.innerText = 'Procesando registros...';
            }

            progressValue.innerText = Math.round(progress) + '%';
            progressCircle.style.background = `conic-gradient(#00ff9d ${progress * 3.6}deg, rgba(255,255,255,0.1) 0deg)`;
        }, 300);
    }

    function previewReport(reportName) {
        Swal.fire({
            title: 'Vista Previa',
            text: `Abriendo vista previa de: ${reportName}`,
            icon: 'info',
            background: '#1e293b',
            color: '#fff',
            confirmButtonColor: '#00ff9d'
        });
    }

    function quickReport(type) {
        Swal.fire({
            title: 'Reporte Rápido',
            text: `Generando resumen ${type}...`,
            icon: 'success',
            background: '#1e293b',
            color: '#fff',
            confirmButtonColor: '#00ff9d'
        });
    }

    function closeModal() {
        document.getElementById('reportModal').classList.remove('active');
    }

    function downloadReport() {
        Swal.fire({
            title: 'Descarga Iniciada',
            text: 'Su archivo se descargará en unos segundos.',
            icon: 'success',
            background: '#1e293b',
            color: '#fff',
            timer: 2000,
            showConfirmButton: false
        });
        closeModal();
    }
</script>

<?php include '../templates/footer.php'; ?>