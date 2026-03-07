<?php
require_once '../autorizacion/auth.php';

// Verificar que tenga rol de admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../acceso_denegado.php"); // si no lo mandamos al acceso denegado
    exit();
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once '../helpers/Crypto.php'; // Importar helper de encriptación
require_once '../modelos/TarifaModelo.php';
$tarifaModelo = new TarifaModelo();

/*
 * =====================================================================
 *  PAGINACIÓN — Cómo funciona paso a paso
 * =====================================================================
 *
 *  1. $limite
 *     Cuántos registros queremos mostrar por página.
 *     Aquí usamos 10. Si quieres 25, solo cambia este valor.
 *
 *  2. $paginaActual
 *     Se obtiene del parámetro GET "pagina" de la URL.
 *     Ejemplo: gestion_tarifas.php?pagina=3  →  $paginaActual = 3
 *     Si no viene en la URL, se usa la página 1 por defecto.
 *     max(1, ...) evita valores inválidos como pagina=0 o pagina=-5.
 *
 *  3. $totalRegistros
 *     Llamamos a contarTarifas() del modelo, que hace un COUNT(*)
 *     en la BD para saber cuántas tarifas existen en total.
 *     Necesitamos este número para los cálculos siguientes.
 *
 *  4. $totalPaginas
 *     Se calcula dividiendo el total entre el límite y redondeando
 *     hacia arriba con ceil(). Ejemplo:
 *       24 registros ÷ 10 por página = 2.4  →  ceil()  →  3 páginas
 *     max(1, ...) garantiza al menos 1 página aunque la tabla esté vacía.
 *
 *  5. Corrección de $paginaActual
 *     Si alguien pone ?pagina=99 pero solo hay 3 páginas, lo
 *     corregimos a la última página válida con min().
 *
 *  6. $offset
 *     Indica cuántos registros saltar antes de empezar a leer.
 *     Fórmula: (página - 1) × límite
 *       Página 1  →  offset =  0  →  lee registros  1-10
 *       Página 2  →  offset = 10  →  lee registros 11-20
 *       Página 3  →  offset = 20  →  lee registros 21-30
 *     Este valor se pasa a SQL como OFFSET.
 *
 *  7. $tarifas
 *     Llamamos al modelo con $limite y $offset para que la BD
 *     devuelva SOLO los registros de la página actual.
 *
 *  8. $desde / $hasta
 *     Números para el texto "Mostrando X-Y de Z tarifas".
 *     $desde = primer registro visible  = $offset + 1
 *     $hasta = último registro visible  = min($offset + $limite, $totalRegistros)
 *     El ternario evita mostrar "Mostrando 1-0 de 0" si la tabla está vacía.
 * =====================================================================
 */
$limite         = 10;
$paginaActual   = isset($_GET['pagina']) ? max(1, (int)$_GET['pagina']) : 1;
$totalRegistros = $tarifaModelo->contarTarifas(); // obtener total de tarifas que hay en la base de datos
$totalPaginas   = max(1, (int)ceil($totalRegistros / $limite));
$paginaActual   = min($paginaActual, $totalPaginas);
$offset         = ($paginaActual - 1) * $limite;
$tarifas        = $tarifaModelo->obtenerListadoTarifas($limite, $offset);
$desde          = $totalRegistros === 0 ? 0 : $offset + 1;
$hasta          = min($offset + $limite, $totalRegistros);

$totalTiposVehiculos = $tarifaModelo->contarTiposVehiculos(); // obtener total de tipos de vehiculos que hay en la base de datos
$totalPromedioTarifaHora = $tarifaModelo->obtenerPromedioTarifaHora(); // obtener el promedio de tarifa por hora
$totalPromedioTarifaDia = $tarifaModelo->obtenerPromedioTarifaDia(); // obtener el promedio de tarifa por dia


include '../templates/header.php';
?>
<style>
    /* Estilos específicos para gestión de tarifas - NO duplicados del header */

    /* Fondo con efecto de monedas */
    .coins-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
    }

    .coin {
        position: absolute;
        color: rgba(255, 215, 0, 0.03);
        font-size: 60px;
        animation: coinFloat 25s linear infinite;
    }

    .coin:nth-child(1) {
        top: 10%;
        left: 5%;
        animation-duration: 30s;
    }

    .coin:nth-child(2) {
        top: 30%;
        right: 10%;
        animation-duration: 35s;
    }

    .coin:nth-child(3) {
        bottom: 20%;
        left: 15%;
        animation-duration: 28s;
    }

    .coin:nth-child(4) {
        bottom: 40%;
        right: 20%;
        animation-duration: 32s;
    }

    .coin:nth-child(5) {
        top: 60%;
        left: 25%;
        animation-duration: 40s;
    }

    @keyframes coinFloat {
        0% {
            transform: translateY(0) rotate(0deg);
        }

        50% {
            transform: translateY(-100px) rotate(180deg);
        }

        100% {
            transform: translateY(0) rotate(360deg);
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
        border-bottom: 2px solid #f59e0b;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 100;
        animation: slideDown 0.5s ease;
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
        background: linear-gradient(135deg, #f59e0b, #fbbf24);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        font-size: 22px;
        animation: pulse 2s infinite;
    }

    .logo-text h1 {
        font-size: 22px;
        font-weight: 800;
        color: #f59e0b;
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

    .header-right {
        display: flex;
        align-items: center;
        gap: 20px;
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
    }

    .user-profile:hover {
        border-color: #f59e0b;
    }

    .user-info .name {
        font-weight: 700;
        color: white;
        font-size: 14px;
    }

    /* Contenedor principal */
    .dashboard-container {
        max-width: 1400px;
        margin: 100px auto 30px;
        padding: 0 30px;
    }

    /* Barra de acciones */
    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        padding: 15px 25px;
        border: 1px solid rgba(245, 158, 11, 0.2);
        animation: slideUp 0.6s ease;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
    }

    .btn-primary {
        padding: 12px 25px;
        background: linear-gradient(135deg, #f59e0b, #fbbf24);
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
        text-decoration: none;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
    }

    .btn-secondary {
        padding: 12px 25px;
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
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-decoration: none;
    }

    .btn-secondary:hover {
        border-color: #f59e0b;
        background: rgba(245, 158, 11, 0.1);
        transform: translateY(-3px);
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
        color: #f59e0b;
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

    /* Estadísticas rápidas */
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
        border-color: #f59e0b;
        box-shadow: 0 10px 30px rgba(245, 158, 11, 0.2);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        background: rgba(245, 158, 11, 0.1);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #f59e0b;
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

    /* Tabla de tarifas */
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
        color: #f59e0b;
        margin-right: 10px;
    }

    .table-filters {
        display: flex;
        gap: 10px;
    }

    .filter-select {
        padding: 8px 15px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        color: white;
        font-size: 13px;
        cursor: pointer;
        outline: none;
    }

    .filter-select option {
        background: #1e293b;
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
        border-bottom: 2px solid rgba(245, 158, 11, 0.3);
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
        background: rgba(245, 158, 11, 0.05);
        transform: scale(1.01);
    }

    .vehicle-type {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .vehicle-icon {
        width: 35px;
        height: 35px;
        background: rgba(245, 158, 11, 0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #f59e0b;
        font-size: 18px;
    }

    .price-cell {
        font-weight: 700;
        color: #f59e0b;
    }

    .action-buttons-cell {
        display: flex;
        gap: 8px;
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .edit-btn {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .edit-btn:hover {
        background: rgba(245, 158, 11, 0.3);
        transform: translateY(-3px);
    }

    .delete-btn {
        background: rgba(255, 77, 77, 0.1);
        color: #ff4d4d;
        border: 1px solid rgba(255, 77, 77, 0.3);
    }

    .delete-btn:hover {
        background: rgba(255, 77, 77, 0.3);
        transform: translateY(-3px);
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
        text-decoration: none;
    }

    .pagination-btn:hover {
        background: rgba(245, 158, 11, 0.2);
        border-color: #f59e0b;
    }

    .pagination-btn.active {
        background: linear-gradient(135deg, #f59e0b, #fbbf24);
        color: #0f172a;
        border: none;
    }

    .pagination-info {
        color: #94a3b8;
        font-size: 14px;
        margin-right: 15px;
    }

    /* Modal para agregar/editar tarifa */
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
        max-width: 600px;
        padding: 40px;
        position: relative;
        border: 1px solid rgba(245, 158, 11, 0.3);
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
        color: #f59e0b;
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

    .modal-form .form-group {
        margin-bottom: 20px;
    }

    .modal-form label {
        display: block;
        color: white;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .modal-form label i {
        color: #f59e0b;
        margin-right: 5px;
    }

    .modal-form input,
    .modal-form select {
        width: 100%;
        padding: 15px 20px;
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-radius: 15px;
        color: white;
        font-size: 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s ease;
    }

    .modal-form input:focus,
    .modal-form select:focus {
        outline: none;
        border-color: #f59e0b;
        background: rgba(255, 255, 255, 0.05);
    }

    .modal-form select option {
        background: #1e293b;
    }

    .modal-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .modal-buttons button {
        flex: 1;
        padding: 15px;
        border-radius: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .btn-save {
        background: linear-gradient(135deg, #f59e0b, #fbbf24);
        border: none;
        color: #0f172a;
    }

    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
    }

    .btn-cancel {
        background: transparent;
        border: 2px solid rgba(255, 255, 255, 0.1);
        color: white;
    }

    .btn-cancel:hover {
        border-color: #ff4d4d;
        color: #ff4d4d;
    }

    /* Modal de confirmación */
    .confirm-modal {
        max-width: 400px;
    }

    .confirm-icon {
        text-align: center;
        margin: 20px 0;
    }

    .confirm-icon i {
        font-size: 60px;
        color: #ff4d4d;
    }

    .confirm-text {
        text-align: center;
        color: white;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .confirm-subtext {
        text-align: center;
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 30px;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .stats-grid {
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

        .action-bar {
            flex-direction: column;
            gap: 15px;
        }

        .action-buttons {
            flex-direction: column;
            width: 100%;
        }

        .action-buttons .btn-primary,
        .action-buttons .btn-secondary {
            width: 100%;
            justify-content: center;
        }

        .search-box input {
            width: 150px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .table-filters {
            display: none;
        }

        .pagination {
            justify-content: center;
        }

        .modal-content {
            padding: 30px 20px;
        }
    }

    /* Animación slideUp - ya definida en header */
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
</style>
<!-- Barra de acciones -->
<div class="action-bar">
    <div class="action-buttons">
        <a href="agregar_tarifa.php" type="button" class="btn-primary">
            <i class="fas fa-plus-circle"></i>
            Nueva Tarifa
        </a>
        <button class="btn-secondary">
            <i class="fas fa-download"></i>
            Exportar
        </button>
        <button class="btn-secondary">
            <i class="fas fa-history"></i>
            Historial
        </button>
    </div>
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Buscar tarifa..." id="searchInput" onkeyup="searchRates()">
    </div>
</div>

<!-- Estadísticas rápidas -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-tags"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo htmlspecialchars($totalRegistros); ?></h3>
            <p>Tarifas activas</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-car"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo htmlspecialchars($totalTiposVehiculos); ?></h3>
            <p>Tipos de vehículo</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>$<?php echo htmlspecialchars(number_format($totalPromedioTarifaHora, 2)); ?></h3>
            <p>Tarifa hora promedio</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <h3>$<?php echo htmlspecialchars(number_format($totalPromedioTarifaDia, 2)); ?></h3>
            <p>Tarifa dia promedio</p>
        </div>
    </div>
</div>

<!-- Tabla de tarifas -->
<div class="table-container">
    <div class="table-header">
        <h2>
            <i class="fas fa-list"></i>
            Lista de Tarifas
        </h2>
        <div class="table-filters">
            <select class="filter-select" onchange="filterByType(this.value)">
                <option value="all">Todos los tipos</option>
                <option value="car">Automóviles</option>
                <option value="motorcycle">Motos</option>
                <option value="truck">Camionetas</option>
                <option value="electric">Eléctricos</option>
            </select>
            <select class="filter-select">
                <option value="10">10 por página</option>
                <option value="25">25 por página</option>
                <option value="50">50 por página</option>
            </select>
        </div>
    </div>

    <div class="table-wrapper">
        <table id="ratesTable">
            <?php if (isset($_SESSION['errores'])) : ?>
                <div class=" alert alert-danger">
                    <ul>
                        <?php foreach ($_SESSION['errores'] as $error) : ?>
                            <li><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php unset($_SESSION['errores']); ?>
            <?php endif; ?>


            <?php if (isset($_SESSION['exito'])) : ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $_SESSION['exito']; ?>
                </div>
                <?php unset($_SESSION['exito']); ?>
            <?php endif; ?>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipo de Vehículo</th>
                    <th>Tarifa por Hora</th>
                    <th>Tarifa por Día</th>
                    <th>Tarifa por Mes</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php foreach ($tarifas as $item) { ?>
                    <tr>
                        <td><strong style="color: #f59e0b;">#<?php echo htmlspecialchars($item->id_tarifa); ?></strong></td>
                        <td>
                            <div class="vehicle-type">
                                <?php echo htmlspecialchars($item->tipo_vehiculo); ?>
                            </div>
                        </td>
                        <td class="price-cell">$<?php echo htmlspecialchars($item->tarifa_hora); ?></td>
                        <td class="price-cell">$<?php echo htmlspecialchars($item->tarifa_dia); ?></td>
                        <td class="price-cell">$<?php echo htmlspecialchars($item->tarifa_mes); ?></td>
                        <td>
                            <div class="action-buttons-cell">
                                <a type="button" class="action-btn edit-btn" href="editar_tarifa.php?id_tarifa=<?php echo urlencode(Crypto::encrypt($item->id_tarifa)); ?>">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="../controladores/eliminarTarifaControlador.php" method="POST">
                                    <input type="hidden" name="id_tarifa" value="<?php echo htmlspecialchars($item->id_tarifa); ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <button type="submit" class="action-btn delete-btn">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="pagination">
        <span class="pagination-info">
            Mostrando <?php echo $desde; ?>-<?php echo $hasta; ?> de <?php echo $totalRegistros; ?> tarifas
        </span>

        <?php
        // Construir URL base conservando otros parámetros GET
        $urlBase = '?' . http_build_query(array_merge($_GET, ['pagina' => '__PAGE__']));
        ?>

        <!-- Botón anterior -->
        <?php if ($paginaActual > 1): ?>
            <a href="<?php echo str_replace('__PAGE__', $paginaActual - 1, $urlBase); ?>" class="pagination-btn" title="Anterior">
                <i class="fas fa-chevron-left"></i>
            </a>
        <?php else: ?>
            <span class="pagination-btn" style="opacity:0.3;cursor:not-allowed;">
                <i class="fas fa-chevron-left"></i>
            </span>
        <?php endif; ?>

        <!-- Números de página -->
        <?php
        $rango = 2; // páginas a mostrar a cada lado
        $inicio = max(1, $paginaActual - $rango);
        $fin    = min($totalPaginas, $paginaActual + $rango);

        if ($inicio > 1): ?>
            <a href="<?php echo str_replace('__PAGE__', 1, $urlBase); ?>" class="pagination-btn">1</a>
            <?php if ($inicio > 2): ?><span class="pagination-info">…</span><?php endif; ?>
        <?php endif; ?>

        <?php for ($p = $inicio; $p <= $fin; $p++): ?>
            <a href="<?php echo str_replace('__PAGE__', $p, $urlBase); ?>"
                class="pagination-btn <?php echo $p === $paginaActual ? 'active' : ''; ?>">
                <?php echo $p; ?>
            </a>
        <?php endfor; ?>

        <?php if ($fin < $totalPaginas): ?>
            <?php if ($fin < $totalPaginas - 1): ?><span class="pagination-info">…</span><?php endif; ?>
            <a href="<?php echo str_replace('__PAGE__', $totalPaginas, $urlBase); ?>" class="pagination-btn"><?php echo $totalPaginas; ?></a>
        <?php endif; ?>

        <!-- Botón siguiente -->
        <?php if ($paginaActual < $totalPaginas): ?>
            <a href="<?php echo str_replace('__PAGE__', $paginaActual + 1, $urlBase); ?>" class="pagination-btn" title="Siguiente">
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php else: ?>
            <span class="pagination-btn" style="opacity:0.3;cursor:not-allowed;">
                <i class="fas fa-chevron-right"></i>
            </span>
        <?php endif; ?>
    </div>
</div>
</div>
<script>
    // Búsqueda sobre las filas visibles del DOM
    function searchRates() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#tableBody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    }

    // Filtro por tipo sobre las filas visibles del DOM
    function filterByType(type) {
        const rows = document.querySelectorAll('#tableBody tr');
        rows.forEach(row => {
            if (type === 'all') {
                row.style.display = '';
            } else {
                const typeMap = {
                    'car': 'automóvil',
                    'motorcycle': 'moto',
                    'truck': 'camioneta',
                    'electric': 'eléctrico'
                };
                const cellText = row.cells[1] ? row.cells[1].innerText.toLowerCase() : '';
                row.style.display = cellText.includes(typeMap[type] || type) ? '' : 'none';
            }
        });
    }
</script>

<?php include '../templates/footer.php'; ?>