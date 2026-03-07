<?php
require_once '../autorizacion/auth.php';
require_once '../modelos/ParqueosModelo.php';
require_once '../helpers/Crypto.php';

// Verificar que tenga rol de cliente
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: ../acceso_denegado.php"); // si no lo mandamos al acceso denegado
    exit();
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id_cliente = $_SESSION['id_usuario']; // id del usuario tipo cliente que esta logueado

$modelo = new ParqueosModelo();

// Lógica de Paginación
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$totalParqueosObj = $modelo->obtenerTotalParqueosCliente($id_cliente);
$totalParqueos = (int)$totalParqueosObj->total;
$totalPages = max(1, (int)ceil($totalParqueos / $limit));
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

$historial_parqueos = $modelo->obtenerHistorialParqueosVehiculosCliente($id_cliente, $limit, $offset); // obtengo el historial de parqueos del cliente con paginación

$desde = $totalParqueos === 0 ? 0 : $offset + 1;
$hasta = min($offset + $limit, $totalParqueos);


include '../templates/header.php';
?>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%);
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
    }

    /* Fondo con líneas de tiempo */
    .timeline-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        opacity: 0.03;
    }

    .timeline-line {
        position: absolute;
        left: 50%;
        width: 2px;
        height: 100%;
        background: linear-gradient(180deg, transparent, #00ff9d, transparent);
        animation: timelinePulse 3s ease-in-out infinite;
    }

    @keyframes timelinePulse {

        0%,
        100% {
            opacity: 0.3;
            transform: scaleY(0.8);
        }

        50% {
            opacity: 1;
            transform: scaleY(1);
        }
    }

    /* Header */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 30px;
        background: rgba(15, 23, 42, 0.95);
        backdrop-filter: blur(20px);
        border-bottom: 2px solid #00ff9d;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 100;
        animation: slideDown 0.5s ease;
    }

    @keyframes slideDown {
        from {
            transform: translateY(-100%);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .logo-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        font-size: 22px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    .logo-text h1 {
        font-size: 22px;
        font-weight: 800;
        color: #00ff9d;
    }

    .logo-text p {
        font-size: 11px;
        color: #94a3b8;
    }

    .page-title {
        color: white;
        font-size: 18px;
        font-weight: 600;
        padding-left: 20px;
        border-left: 2px solid rgba(255, 255, 255, 0.1);
    }

    .page-title i {
        color: #00ff9d;
        margin-right: 8px;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 25px;
    }

    .notification {
        position: relative;
        cursor: pointer;
    }

    .notification i {
        font-size: 22px;
        color: #94a3b8;
        transition: all 0.3s ease;
    }

    .notification:hover i {
        color: #00ff9d;
        transform: rotate(15deg);
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 6px;
        border-radius: 10px;
        min-width: 18px;
        text-align: center;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 5px 15px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 40px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .user-profile:hover {
        border-color: #00ff9d;
        background: rgba(0, 255, 157, 0.1);
    }

    .avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        font-weight: 700;
    }

    .user-info .name {
        font-weight: 700;
        color: white;
        font-size: 14px;
    }

    .user-info .role {
        font-size: 11px;
        color: #00ff9d;
    }

    /* Contenedor principal */
    .history-container {
        max-width: 1400px;
        margin: 100px auto 30px;
        padding: 0 30px;
    }

    /* Barra de filtros */
    .filters-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        padding: 15px 25px;
        border: 1px solid rgba(0, 255, 157, 0.2);
        animation: slideUp 0.6s ease;
        flex-wrap: wrap;
        gap: 15px;
    }

    @keyframes slideUp {
        from {
            transform: translateY(30px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .filter-group {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .filter-select {
        padding: 10px 20px;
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
        padding: 10px 15px;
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

    .search-box {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 5px 15px;
    }

    .search-box i {
        color: #00ff9d;
        font-size: 14px;
    }

    .search-box input {
        background: transparent;
        border: none;
        padding: 10px 0;
        color: white;
        font-size: 14px;
        width: 200px;
        outline: none;
    }

    .search-box input::placeholder {
        color: #94a3b8;
    }

    /* Estadísticas del historial */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #00ff9d;
        box-shadow: 0 10px 30px rgba(0, 255, 157, 0.2);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        background: rgba(0, 255, 157, 0.1);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00ff9d;
        font-size: 24px;
    }

    .stat-info h3 {
        color: white;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .stat-info p {
        color: #94a3b8;
        font-size: 13px;
    }

    /* Gráfico de actividad */
    .chart-section {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .chart-header h3 {
        color: white;
        font-size: 18px;
        font-weight: 700;
    }

    .chart-header h3 i {
        color: #00ff9d;
        margin-right: 10px;
    }

    .chart-container {
        height: 250px;
        position: relative;
    }

    /* Tabla de historial */
    .table-container {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 25px;
        overflow: hidden;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .table-header h2 {
        color: white;
        font-size: 20px;
        font-weight: 700;
    }

    .table-header h2 i {
        color: #00ff9d;
        margin-right: 10px;
    }

    .export-btn {
        padding: 10px 20px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: white;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .export-btn:hover {
        border-color: #00ff9d;
        background: rgba(0, 255, 157, 0.1);
        transform: translateY(-3px);
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        padding: 15px 10px;
        color: #94a3b8;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid rgba(0, 255, 157, 0.3);
    }

    td {
        padding: 15px 10px;
        color: white;
        font-size: 14px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    tr {
        transition: all 0.3s ease;
    }

    tr:hover {
        background: rgba(0, 255, 157, 0.05);
        transform: scale(1.01);
    }

    .vehicle-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .vehicle-icon {
        width: 40px;
        height: 40px;
        background: rgba(0, 255, 157, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00ff9d;
        font-size: 20px;
    }

    .vehicle-details h4 {
        color: white;
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .vehicle-details span {
        color: #94a3b8;
        font-size: 12px;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .status-entrada {
        background: rgba(0, 255, 157, 0.2);
        color: #00ff9d;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .status-salida {
        background: rgba(255, 77, 77, 0.2);
        color: #ff4d4d;
        border: 1px solid rgba(255, 77, 77, 0.3);
    }

    .badge-success {
        background: rgba(0, 255, 157, 0.2);
        color: #00ff9d;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
    }

    .badge-warning {
        background: rgba(255, 184, 0, 0.2);
        color: #ffb800;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
    }

    .cost-value {
        font-weight: 700;
        color: #00ff9d;
    }

    .btn-comprobante {
        padding: 8px 15px;
        background: rgba(0, 255, 157, 0.1);
        border: 1px solid rgba(0, 255, 157, 0.3);
        border-radius: 10px;
        color: #00ff9d;
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-comprobante:hover {
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 255, 157, 0.3);
        border-color: transparent;
    }

    .btn-comprobante i {
        font-size: 14px;
    }

    /* Paginación */
    .pagination {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
    }

    .pagination-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .pagination-btn:hover {
        background: rgba(0, 255, 157, 0.2);
        border-color: #00ff9d;
    }

    .pagination-btn.active {
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
        border: none;
    }

    .pagination-info {
        color: #94a3b8;
        font-size: 14px;
        margin-right: 15px;
    }

    /* Modal de detalles */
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
        max-width: 500px;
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

    .detail-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .detail-icon {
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

    .detail-content {
        flex: 1;
    }

    .detail-label {
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .detail-value {
        color: white;
        font-size: 16px;
        font-weight: 600;
    }

    .receipt-btn {
        width: 100%;
        margin-top: 25px;
        padding: 15px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border: none;
        border-radius: 15px;
        color: #0f172a;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .receipt-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 255, 157, 0.3);
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .filters-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-group {
            justify-content: space-between;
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

        .filter-group {
            flex-direction: column;
        }

        .date-range {
            flex-direction: column;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .search-box input {
            width: 150px;
        }

        .pagination {
            justify-content: center;
        }

        .table-header {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }

        .export-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<!-- Línea de tiempo de fondo -->
<div class="timeline-bg">
    <div class="timeline-line"></div>
</div>
<!-- Barra de filtros -->
<div class="filters-bar">
    <div class="filter-group">
        <select class="filter-select" id="vehicleFilter" onchange="applyFilters()">
            <option value="all">Todos los vehículos</option>
            <option value="ABC-123">Toyota Corolla (ABC-123)</option>
            <option value="XYZ-789">Honda CB190 (XYZ-789)</option>
            <option value="DEF-456">Chevrolet Silverado (DEF-456)</option>
        </select>

        <select class="filter-select" id="typeFilter" onchange="applyFilters()">
            <option value="all">Todos los tipos</option>
            <option value="entrada">Solo entradas</option>
            <option value="salida">Solo salidas</option>
        </select>

        <div class="date-range">
            <input type="date" class="date-input" id="dateFrom" value="2024-03-01">
            <span style="color: #94a3b8;">a</span>
            <input type="date" class="date-input" id="dateTo" value="2024-03-31">
        </div>
    </div>

    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Buscar en historial..." id="searchInput" onkeyup="applyFilters()">
    </div>
</div>

<!-- Estadísticas del historial -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>48</h3>
            <p>Total estacionamientos</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-car"></i>
        </div>
        <div class="stat-info">
            <h3>32</h3>
            <p>Vehículos diferentes</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>2.5h</h3>
            <p>Tiempo promedio</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-info">
            <h3>$1,250</h3>
            <p>Gasto total</p>
        </div>
    </div>
</div>

<!-- Gráfico de actividad -->
<div class="chart-section">
    <div class="chart-header">
        <h3>
            <i class="fas fa-chart-line"></i>
            Actividad Mensual
        </h3>
        <div style="display: flex; gap: 15px;">
            <span style="color: #00ff9d;"><i class="fas fa-circle"></i> Entradas</span>
            <span style="color: #ff4d4d;"><i class="fas fa-circle"></i> Salidas</span>
        </div>
    </div>
    <div class="chart-container">
        <canvas id="activityChart"></canvas>
    </div>
</div>

<!-- Tabla de historial -->
<div class="table-container">
    <div class="table-header">
        <h2>
            <i class="fas fa-list"></i>
            Registro de Entradas y Salidas
        </h2>
        <button class="export-btn" onclick="exportHistory()">
            <i class="fas fa-download"></i>
            Exportar Historial
        </button>
    </div>

    <div class="table-wrapper">
        <table id="historyTable">
            <thead>
                <tr>
                    <th>Hora Entrada</th>
                    <th>Vehículo</th>
                    <th>Placa</th>
                    <th>Estado</th>
                    <th>Espacio</th>
                    <th>Hora Salida</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php
                if (empty($historial_parqueos)) {
                ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 50px 20px;">
                            <div style="color: #94a3b8; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 15px;">
                                <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-history" style="font-size: 32px; color: #64748b; opacity: 0.5;"></i>
                                </div>
                                <h4 style="color: white; font-size: 18px; margin: 0;">No hay historial de parqueos</h4>
                                <p style="font-size: 14px; margin: 0; max-width: 300px; text-align: center;">Tus vehículos no han registrado ninguna entrada o salida en nuestras instalaciones todavía.</p>
                            </div>
                        </td>
                    </tr>
                    <?php
                } else {
                    foreach ($historial_parqueos as $item) {
                    ?>
                        <tr>
                            <td>
                                <div style="display: flex; flex-direction: column;">
                                    <span style="color: #94a3b8; font-size: 12px;"><?= date('d/m/Y', strtotime($item->hora_entrada)) . ' - ' . date('h:i A', strtotime($item->hora_entrada)) ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="vehicle-info">
                                    <div class="vehicle-icon">
                                        <i class="fas fa-car"></i>
                                    </div>
                                    <div class="vehicle-details">
                                        <h4><?= htmlspecialchars(ucfirst($item->marca)) ?></h4>
                                    </div>
                                </div>
                            </td>
                            <td><strong style="color: #00ff9d;"><?= htmlspecialchars($item->placa) ?></strong></td>
                            <td>
                                <span class="status-badge status-entrada"><?= htmlspecialchars(ucfirst($item->estado)) ?></span>
                            </td>
                            <td><?= htmlspecialchars($item->codigo_espacio) ?></td>
                            <td>
                                <?php if ($item->hora_salida != ""): ?>
                                    <span style="color: white;"><?= date('d/m/Y - h:i A', strtotime($item->hora_salida)) ?></span>
                                <?php else: ?>
                                    <span style="color: #64748b; font-style: italic;">En curso...</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($item->total > 0): ?>
                                    <span class="cost-value">$<?= number_format($item->total, 2) ?></span>
                                <?php else: ?>
                                    <span style="color: #00ff9d; font-weight: 600;">Calculando...</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($item->estado === 'finalizado') { ?>
                                    <a href="../comprobantesPDF/cliente/generar_comprobante_pdf.php?id_parqueo=<?= Crypto::encrypt($item->id_parqueo) ?>" class="btn-comprobante" target="_blank">
                                        <i class="fas fa-file-pdf"></i>
                                        Descargar Comprobante
                                    </a>
                                <?php } ?>
                            </td>
                        </tr>
                <?php
                    }
                } // Fin de empty
                ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación Dinámica -->
    <div class="pagination">
        <span class="pagination-info">Mostrando <?php echo $desde; ?>-<?php echo $hasta; ?> de <?php echo $totalParqueos; ?> registros</span>

        <?php
        // Construimos la URL base manteniendo otros parámetros si los hubiera
        $urlBase = '?' . http_build_query(array_merge($_GET, ['page' => '__PAGE__']));
        ?>

        <!-- Botón anterior -->
        <?php if ($page > 1): ?>
            <a href="<?php echo str_replace('__PAGE__', $page - 1, $urlBase); ?>" class="pagination-btn">
                <i class="fas fa-chevron-left"></i>
            </a>
        <?php else: ?>
            <span class="pagination-btn" style="opacity:0.3;cursor:not-allowed;"><i class="fas fa-chevron-left"></i></span>
        <?php endif; ?>

        <!-- Números de página -->
        <?php
        $rango = 2; // Cantidad de páginas a mostrar a los lados de la actual
        $inicio = max(1, $page - $rango);
        $fin = min($totalPages, $page + $rango);

        if ($inicio > 1): ?>
            <a href="<?php echo str_replace('__PAGE__', 1, $urlBase); ?>" class="pagination-btn">1</a>
            <?php if ($inicio > 2): ?><span style="color: #94a3b8;">...</span><?php endif; ?>
        <?php endif; ?>

        <?php for ($i = $inicio; $i <= $fin; $i++): ?>
            <a href="<?php echo str_replace('__PAGE__', $i, $urlBase); ?>" class="pagination-btn <?php echo ($i == $page) ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($fin < $totalPages): ?>
            <?php if ($fin < $totalPages - 1): ?><span style="color: #94a3b8;">...</span><?php endif; ?>
            <a href="<?php echo str_replace('__PAGE__', $totalPages, $urlBase); ?>" class="pagination-btn"><?php echo $totalPages; ?></a>
        <?php endif; ?>

        <!-- Botón siguiente -->
        <?php if ($page < $totalPages): ?>
            <a href="<?php echo str_replace('__PAGE__', $page + 1, $urlBase); ?>" class="pagination-btn">
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php else: ?>
            <span class="pagination-btn" style="opacity:0.3;cursor:not-allowed;"><i class="fas fa-chevron-right"></i></span>
        <?php endif; ?>
    </div>
</div>

<script>
    // Funciones auxiliares mantenidas por compatibilidad (o futuras implementaciones)

    // Descargar comprobante
    function downloadReceipt(id) {
        alert('Generando comprobante para el registro #' + id + '...');
    }

    // Gráfico de actividad
    const ctx = document.getElementById('activityChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Semana 1', 'Semana 2', 'Semana 3', 'Semana 4'],
            datasets: [{
                    label: 'Entradas',
                    data: [12, 19, 15, 17],
                    borderColor: '#00ff9d',
                    backgroundColor: 'rgba(0, 255, 157, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#00ff9d'
                },
                {
                    label: 'Salidas',
                    data: [10, 18, 14, 16],
                    borderColor: '#ff4d4d',
                    backgroundColor: 'rgba(255, 77, 77, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#ff4d4d'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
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

    // Aplicar filtros
    function applyFilters() {
        const vehicle = document.getElementById('vehicleFilter').value;
        const type = document.getElementById('typeFilter').value;
        const search = document.getElementById('searchInput').value.toLowerCase();
        const dateFrom = document.getElementById('dateFrom').value;
        const dateTo = document.getElementById('dateTo').value;

        let filtered = historyData;

        if (vehicle !== 'all') {
            filtered = filtered.filter(item => item.plate === vehicle);
        }

        if (type !== 'all') {
            filtered = filtered.filter(item => item.type === type);
        }

        if (search) {
            filtered = filtered.filter(item =>
                item.vehicle.toLowerCase().includes(search) ||
                item.plate.toLowerCase().includes(search) ||
                item.space.toLowerCase().includes(search)
            );
        }

        if (dateFrom && dateTo) {
            filtered = filtered.filter(item =>
                item.date >= dateFrom && item.date <= dateTo
            );
        }

        renderTable(filtered);
    }
</script>
<?php include '../templates/footer.php'; ?>