<?php
require_once '../autorizacion/auth.php';

// Verificar que tenga rol de operador
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'operador') {
    header("Location: ../acceso_denegado.php"); // si no lo mandamos al acceso denegado
    exit();
}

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

    /* Fondo con cuadrícula técnica */
    .grid-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image:
            linear-gradient(rgba(0, 255, 157, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 157, 0.03) 1px, transparent 1px);
        background-size: 40px 40px;
        z-index: -1;
        animation: gridMove 30s linear infinite;
    }

    @keyframes gridMove {
        0% {
            transform: translateY(0) translateX(0);
        }

        100% {
            transform: translateY(40px) translateX(40px);
        }
    }

    /* Partículas de datos */
    .data-particles {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
    }

    .data-particle {
        position: absolute;
        width: 2px;
        height: 2px;
        background: rgba(0, 255, 157, 0.3);
        box-shadow: 0 0 10px #00ff9d;
        animation: dataFloat 15s infinite;
    }

    @keyframes dataFloat {

        0%,
        100% {
            transform: translateY(0) translateX(0);
            opacity: 0;
        }

        10%,
        90% {
            opacity: 1;
        }

        50% {
            transform: translateY(-200px) translateX(100px);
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
        gap: 30px;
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
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        font-size: 22px;
        animation: rotate 10s linear infinite;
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

    .shift-info {
        display: flex;
        align-items: center;
        gap: 15px;
        background: rgba(0, 255, 157, 0.1);
        padding: 8px 20px;
        border-radius: 40px;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .shift-badge {
        background: #00ff9d;
        color: #0f172a;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12px;
    }

    .shift-time {
        color: white;
        font-weight: 600;
        font-size: 14px;
    }

    .shift-time i {
        color: #00ff9d;
        margin-right: 5px;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .quick-stats {
        display: flex;
        gap: 20px;
    }

    .header-stat {
        display: flex;
        align-items: center;
        gap: 8px;
        color: white;
        font-size: 14px;
        font-weight: 600;
    }

    .header-stat i {
        color: #00ff9d;
        font-size: 18px;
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
    .dashboard-container {
        max-width: 1600px;
        margin: 90px auto 30px;
        padding: 0 30px;
    }

    /* Barra de acciones rápidas */
    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        padding: 15px 25px;
        border: 1px solid rgba(0, 255, 157, 0.2);
        animation: slideUp 0.6s ease;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
    }

    .action-btn {
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .action-btn.primary {
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
    }

    .action-btn.primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 255, 157, 0.3);
    }

    .action-btn.secondary {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
    }

    .action-btn.secondary:hover {
        border-color: #00ff9d;
        background: rgba(0, 255, 157, 0.1);
        transform: translateY(-3px);
    }

    .action-btn.warning {
        background: rgba(255, 77, 77, 0.1);
        border: 1px solid rgba(255, 77, 77, 0.3);
        color: #ff4d4d;
    }

    .action-btn.warning:hover {
        background: rgba(255, 77, 77, 0.2);
        transform: translateY(-3px);
    }

    .date-display {
        display: flex;
        align-items: center;
        gap: 15px;
        color: white;
    }

    .date-box {
        background: rgba(0, 255, 157, 0.1);
        padding: 8px 20px;
        border-radius: 12px;
        font-weight: 600;
    }

    .date-box i {
        color: #00ff9d;
        margin-right: 8px;
    }

    /* Grid de estadísticas */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 20px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, #00ff9d, #00b8ff);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #00ff9d;
        box-shadow: 0 10px 30px rgba(0, 255, 157, 0.2);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .stat-title {
        color: #94a3b8;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stat-icon {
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

    .stat-value {
        font-size: 28px;
        font-weight: 800;
        color: white;
        margin-bottom: 5px;
    }

    .stat-trend {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
    }

    .trend-up {
        color: #00ff9d;
    }

    .trend-down {
        color: #ff4d4d;
    }

    /* Grid principal */
    .main-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 25px;
        margin-bottom: 25px;
    }

    /* Tabla de ingresos activos */
    .active-entries {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 25px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .section-header h3 {
        color: white;
        font-size: 18px;
        font-weight: 700;
    }

    .section-header h3 i {
        color: #00ff9d;
        margin-right: 10px;
    }

    .view-all {
        color: #00ff9d;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .view-all:hover {
        color: #00b8ff;
    }

    .entries-table {
        width: 100%;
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
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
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
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .status-active {
        background: rgba(0, 255, 157, 0.2);
        color: #00ff9d;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .status-warning {
        background: rgba(255, 184, 0, 0.2);
        color: #ffb800;
        border: 1px solid rgba(255, 184, 0, 0.3);
    }

    .action-icons {
        display: flex;
        gap: 8px;
    }

    .icon-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .icon-btn:hover {
        background: rgba(0, 255, 157, 0.2);
        color: #00ff9d;
        border-color: #00ff9d;
    }

    /* Panel de control rápido */
    .quick-control {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 25px;
    }

    .control-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-top: 20px;
    }

    .control-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 18px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .control-card:hover {
        background: rgba(0, 255, 157, 0.1);
        border-color: #00ff9d;
        transform: translateY(-5px);
    }

    .control-icon {
        width: 50px;
        height: 50px;
        background: rgba(0, 255, 157, 0.1);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        color: #00ff9d;
        font-size: 24px;
        transition: all 0.3s ease;
    }

    .control-card:hover .control-icon {
        transform: rotate(360deg);
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
    }

    .control-card h4 {
        color: white;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .control-card p {
        color: #94a3b8;
        font-size: 12px;
    }

    /* Mapa de ocupación */
    .occupancy-map {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .map-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .map-legend {
        display: flex;
        gap: 20px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #94a3b8;
        font-size: 13px;
    }

    .legend-color {
        width: 15px;
        height: 15px;
        border-radius: 5px;
    }

    .legend-color.available {
        background: rgba(0, 255, 157, 0.3);
        border: 1px solid #00ff9d;
    }

    .legend-color.occupied {
        background: rgba(255, 77, 77, 0.3);
        border: 1px solid #ff4d4d;
    }

    .legend-color.reserved {
        background: rgba(255, 184, 0, 0.3);
        border: 1px solid #ffb800;
    }

    .parking-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 10px;
    }

    .parking-spot {
        aspect-ratio: 1;
        background: rgba(255, 255, 255, 0.02);
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 12px;
        color: #94a3b8;
        position: relative;
    }

    .parking-spot.available {
        border-color: rgba(0, 255, 157, 0.3);
        color: #00ff9d;
    }

    .parking-spot.available:hover {
        background: rgba(0, 255, 157, 0.1);
        border-color: #00ff9d;
        transform: scale(1.05);
    }

    .parking-spot.occupied {
        border-color: rgba(255, 77, 77, 0.3);
        color: #ff4d4d;
    }

    .parking-spot.occupied:hover {
        background: rgba(255, 77, 77, 0.1);
        border-color: #ff4d4d;
    }

    .parking-spot.reserved {
        border-color: rgba(255, 184, 0, 0.3);
        color: #ffb800;
    }

    .parking-spot.reserved:hover {
        background: rgba(255, 184, 0, 0.1);
        border-color: #ffb800;
    }

    .spot-number {
        font-weight: 700;
        font-size: 14px;
        margin-top: 2px;
    }

    .spot-icon {
        font-size: 18px;
    }

    /* Gráficos */
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
        margin-bottom: 25px;
    }

    .chart-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 25px;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .chart-header h4 {
        color: white;
        font-size: 16px;
        font-weight: 600;
    }

    .chart-header i {
        color: #00ff9d;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .chart-header i:hover {
        transform: rotate(90deg);
    }

    .chart-container {
        height: 200px;
    }

    /* Alertas recientes */
    .alerts-section {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .alerts-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .alert-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 15px;
        transition: all 0.3s ease;
    }

    .alert-item:hover {
        background: rgba(0, 184, 255, 0.05);
        transform: translateX(5px);
    }

    .alert-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .alert-item.warning .alert-icon {
        background: rgba(255, 184, 0, 0.2);
        color: #ffb800;
    }

    .alert-item.danger .alert-icon {
        background: rgba(255, 77, 77, 0.2);
        color: #ff4d4d;
    }

    .alert-item.info .alert-icon {
        background: rgba(0, 184, 255, 0.2);
        color: #00b8ff;
    }

    .alert-content {
        flex: 1;
    }

    .alert-title {
        color: white;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 3px;
    }

    .alert-time {
        color: #94a3b8;
        font-size: 11px;
    }

    .alert-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .alert-item.warning .alert-status {
        background: rgba(255, 184, 0, 0.2);
        color: #ffb800;
    }

    .alert-item.danger .alert-status {
        background: rgba(255, 77, 77, 0.2);
        color: #ff4d4d;
    }

    .alert-item.info .alert-status {
        background: rgba(0, 184, 255, 0.2);
        color: #00b8ff;
    }

    /* Responsive */
    @media (max-width: 1400px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .parking-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    @media (max-width: 1200px) {

        .main-grid,
        .charts-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .quick-stats {
            display: none;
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

        .shift-info {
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

        .action-buttons .action-btn {
            width: 100%;
            justify-content: center;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .control-grid {
            grid-template-columns: 1fr;
        }

        .parking-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .map-legend {
            display: none;
        }
    }
</style>
<!-- Fondo técnico -->
<div class="grid-background"></div>

<div class="data-particles">
    <div class="data-particle" style="top: 20%; left: 10%; animation-duration: 8s;"></div>
    <div class="data-particle" style="top: 60%; left: 80%; animation-duration: 12s;"></div>
    <div class="data-particle" style="top: 40%; left: 30%; animation-duration: 10s;"></div>
    <div class="data-particle" style="top: 70%; left: 20%; animation-duration: 15s;"></div>
</div>
<!-- Barra de acciones -->
<div class="action-bar">
    <div class="action-buttons">
        <a type="button" href="registro_entradas.php" class="action-btn primary">
            <i class="fas fa-plus-circle"></i>
            Nuevo Ingreso
        </a>
        <a type="button" href="registro_salidas.php" class="action-btn secondary">
            <i class="fas fa-sign-out-alt"></i>
            Registrar Salida
        </a>
        <a type="button" href="pago_manual.php" class="action-btn secondary">
            <i class="fas fa-credit-card"></i>
            Pago Manual
        </a>
        <a type="button" href="reportar_incidentes.php" class="action-btn warning">
            <i class="fas fa-exclamation-triangle"></i>
            Reportar Incidente
        </a>
    </div>
    <div class="date-display">
        <div class="date-box">
            <i class="fas fa-calendar"></i>
            15 Mar 2024
        </div>
        <div class="date-box">
            <i class="fas fa-clock"></i>
            09:45 AM
        </div>
    </div>
</div>

<!-- Estadísticas -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Ocupación Actual</span>
            <div class="stat-icon">
                <i class="fas fa-parking"></i>
            </div>
        </div>
        <div class="stat-value">77%</div>
        <div class="stat-trend">
            <span class="trend-up"><i class="fas fa-arrow-up"></i> +5%</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Ingresos Hoy</span>
            <div class="stat-icon">
                <i class="fas fa-sign-in-alt"></i>
            </div>
        </div>
        <div class="stat-value">156</div>
        <div class="stat-trend">
            <span class="trend-up"><i class="fas fa-arrow-up"></i> +12</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Salidas Hoy</span>
            <div class="stat-icon">
                <i class="fas fa-sign-out-alt"></i>
            </div>
        </div>
        <div class="stat-value">142</div>
        <div class="stat-trend">
            <span class="trend-up"><i class="fas fa-arrow-up"></i> +8</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Recaudación</span>
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>
        <div class="stat-value">$3,280</div>
        <div class="stat-trend">
            <span class="trend-up"><i class="fas fa-arrow-up"></i> +15%</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Disponibles</span>
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-value">73</div>
        <div class="stat-trend">
            <span class="trend-down"><i class="fas fa-arrow-down"></i> 23%</span>
        </div>
    </div>
</div>

<!-- Grid principal -->
<div class="main-grid">
    <!-- Ingresos activos -->
    <div class="active-entries">
        <div class="section-header">
            <h3><i class="fas fa-car"></i> Ingresos Activos</h3>
            <a href="#" class="view-all">Ver todos <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="entries-table">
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
                        <td><strong style="color: #00b8ff;">A12</strong></td>
                        <td>ABC-123</td>
                        <td>Toyota Corolla</td>
                        <td>08:30</td>
                        <td>1h 15m</td>
                        <td><span class="status-badge status-active">Activo</span></td>
                        <td>
                            <div class="action-icons">
                                <div class="icon-btn"><i class="fas fa-eye"></i></div>
                                <div class="icon-btn"><i class="fas fa-edit"></i></div>
                                <div class="icon-btn"><i class="fas fa-print"></i></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong style="color: #00b8ff;">B05</strong></td>
                        <td>XYZ-789</td>
                        <td>Honda Civic</td>
                        <td>09:15</td>
                        <td>30m</td>
                        <td><span class="status-badge status-active">Activo</span></td>
                        <td>
                            <div class="action-icons">
                                <div class="icon-btn"><i class="fas fa-eye"></i></div>
                                <div class="icon-btn"><i class="fas fa-edit"></i></div>
                                <div class="icon-btn"><i class="fas fa-print"></i></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong style="color: #00b8ff;">C08</strong></td>
                        <td>DEF-456</td>
                        <td>Nissan Versa</td>
                        <td>09:30</td>
                        <td>15m</td>
                        <td><span class="status-badge status-active">Activo</span></td>
                        <td>
                            <div class="action-icons">
                                <div class="icon-btn"><i class="fas fa-eye"></i></div>
                                <div class="icon-btn"><i class="fas fa-edit"></i></div>
                                <div class="icon-btn"><i class="fas fa-print"></i></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong style="color: #00b8ff;">A03</strong></td>
                        <td>GHI-789</td>
                        <td>Mazda 3</td>
                        <td>07:55</td>
                        <td>1h 50m</td>
                        <td><span class="status-badge status-warning">Por vencer</span></td>
                        <td>
                            <div class="action-icons">
                                <div class="icon-btn"><i class="fas fa-eye"></i></div>
                                <div class="icon-btn"><i class="fas fa-edit"></i></div>
                                <div class="icon-btn"><i class="fas fa-print"></i></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong style="color: #00b8ff;">D15</strong></td>
                        <td>JKL-012</td>
                        <td>Renault Kwid</td>
                        <td>09:40</td>
                        <td>5m</td>
                        <td><span class="status-badge status-active">Activo</span></td>
                        <td>
                            <div class="action-icons">
                                <div class="icon-btn"><i class="fas fa-eye"></i></div>
                                <div class="icon-btn"><i class="fas fa-edit"></i></div>
                                <div class="icon-btn"><i class="fas fa-print"></i></div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Control rápido -->
    <div class="quick-control">
        <div class="section-header">
            <h3><i class="fas fa-bolt"></i> Control Rápido</h3>
        </div>
        <div class="control-grid">
            <div class="control-card">
                <div class="control-icon">
                    <i class="fas fa-barrier"></i>
                </div>
                <h4>Abrir Barrera</h4>
                <p>Entrada principal</p>
            </div>
            <div class="control-card">
                <div class="control-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h4>Buscar Vehículo</h4>
                <p>Por placa o espacio</p>
            </div>
            <div class="control-card">
                <div class="control-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <h4>Reimprimir Ticket</h4>
                <p>Ticket de ingreso</p>
            </div>
            <div class="control-card">
                <div class="control-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h4>Cámaras</h4>
                <p>Vista en vivo</p>
            </div>
        </div>
        <div style="margin-top: 20px; padding: 15px; background: rgba(0, 184, 255, 0.05); border-radius: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="color: #00b8ff; font-size: 12px;">Próxima salida</div>
                    <div style="color: white; font-size: 18px; font-weight: 700;">ABC-123</div>
                    <div style="color: #94a3b8; font-size: 12px;">Espacio A12 · 10:45</div>
                </div>
                <div class="icon-btn" style="width: 45px; height: 45px;">
                    <i class="fas fa-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mapa de ocupación -->
<div class="occupancy-map">
    <div class="map-header">
        <h3><i class="fas fa-map-marked-alt"></i> Mapa de Ocupación</h3>
        <div class="map-legend">
            <span class="legend-item">
                <span class="legend-color available"></span>
                Disponible
            </span>
            <span class="legend-item">
                <span class="legend-color occupied"></span>
                Ocupado
            </span>
            <span class="legend-item">
                <span class="legend-color reserved"></span>
                Reservado
            </span>
        </div>
    </div>
    <div class="parking-grid">
        <!-- Fila 1 -->
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">A1</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">A2</span>
        </div>
        <div class="parking-spot available">
            <i class="fas fa-parking spot-icon"></i>
            <span class="spot-number">A3</span>
        </div>
        <div class="parking-spot available">
            <i class="fas fa-parking spot-icon"></i>
            <span class="spot-number">A4</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">A5</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">A6</span>
        </div>
        <div class="parking-spot reserved">
            <i class="fas fa-clock spot-icon"></i>
            <span class="spot-number">A7</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">A8</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">B1</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">B2</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">B3</span>
        </div>
        <div class="parking-spot available">
            <i class="fas fa-parking spot-icon"></i>
            <span class="spot-number">B4</span>
        </div>
        <div class="parking-spot available">
            <i class="fas fa-parking spot-icon"></i>
            <span class="spot-number">B5</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">B6</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">B7</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">B8</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">C1</span>
        </div>
        <div class="parking-spot available">
            <i class="fas fa-parking spot-icon"></i>
            <span class="spot-number">C2</span>
        </div>
        <div class="parking-spot available">
            <i class="fas fa-parking spot-icon"></i>
            <span class="spot-number">C3</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">C4</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">C5</span>
        </div>
        <div class="parking-spot occupied">
            <i class="fas fa-car spot-icon"></i>
            <span class="spot-number">C6</span>
        </div>
        <div class="parking-spot reserved">
            <i class="fas fa-clock spot-icon"></i>
            <span class="spot-number">C7</span>
        </div>
        <div class="parking-spot available">
            <i class="fas fa-parking spot-icon"></i>
            <span class="spot-number">C8</span>
        </div>
    </div>
</div>

<!-- Gráficos -->
<div class="charts-grid">
    <div class="chart-card">
        <div class="chart-header">
            <h4><i class="fas fa-chart-line"></i> Flujo por Hora</h4>
            <i class="fas fa-ellipsis-h"></i>
        </div>
        <div class="chart-container">
            <canvas id="flowChart"></canvas>
        </div>
    </div>
    <div class="chart-card">
        <div class="chart-header">
            <h4><i class="fas fa-chart-pie"></i> Tipo de Vehículos</h4>
            <i class="fas fa-ellipsis-h"></i>
        </div>
        <div class="chart-container">
            <canvas id="typeChart"></canvas>
        </div>
    </div>
</div>

<!-- Alertas recientes -->
<div class="alerts-section">
    <div class="section-header">
        <h3><i class="fas fa-exclamation-triangle"></i> Alertas Recientes</h3>
        <a href="#" class="view-all">Ver todas <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="alerts-list">
        <div class="alert-item warning">
            <div class="alert-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">Tiempo próximo a expirar - Espacio B12</div>
                <div class="alert-time">Hace 2 minutos</div>
            </div>
            <div class="alert-status">Pendiente</div>
        </div>
        <div class="alert-item danger">
            <div class="alert-icon">
                <i class="fas fa-exclamation"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">Acceso no autorizado - Puerta 2</div>
                <div class="alert-time">Hace 5 minutos</div>
            </div>
            <div class="alert-status">Crítico</div>
        </div>
        <div class="alert-item info">
            <div class="alert-icon">
                <i class="fas fa-car"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">Vehículo sospechoso - Zona C</div>
                <div class="alert-time">Hace 8 minutos</div>
            </div>
            <div class="alert-status">Revisar</div>
        </div>
    </div>
</div>
</div>

<script>
    // Gráfico de flujo
    const ctxFlow = document.getElementById('flowChart').getContext('2d');
    new Chart(ctxFlow, {
        type: 'line',
        data: {
            labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00', '23:59'],
            datasets: [{
                label: 'Ingresos',
                data: [12, 8, 45, 78, 92, 65, 28],
                borderColor: '#00ff9d',
                backgroundColor: 'rgba(0, 255, 157, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#00ff9d'
            }, {
                label: 'Salidas',
                data: [8, 5, 32, 56, 71, 48, 22],
                borderColor: '#00b8ff',
                backgroundColor: 'rgba(0, 184, 255, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#00b8ff'
            }]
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
                        color: 'rgba(255,255,255,0.05)'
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

    // Gráfico de tipos de vehículos
    const ctxType = document.getElementById('typeChart').getContext('2d');
    new Chart(ctxType, {
        type: 'doughnut',
        data: {
            labels: ['Automóviles', 'Motos', 'Camionetas', 'Eléctricos'],
            datasets: [{
                data: [145, 52, 28, 22],
                backgroundColor: ['#00ff9d', '#00b8ff', '#009dff', '#ffb800'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#94a3b8',
                        font: {
                            size: 11
                        }
                    }
                }
            },
            cutout: '70%'
        }
    });

    // Simulación de actualización de tiempo
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });
        document.querySelector('.date-box:last-child').innerHTML = `<i class="fas fa-clock"></i> ${timeString}`;
    }
    setInterval(updateTime, 1000);

    // Interacciones
    document.querySelectorAll('.control-card').forEach(card => {
        card.addEventListener('click', function() {
            const action = this.querySelector('h4').textContent;
            alert(`Acción: ${action}\nFuncionalidad del operador`);
        });
    });

    document.querySelectorAll('.icon-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            alert('Acción sobre el registro');
        });
    });

    document.querySelectorAll('.parking-spot.available').forEach(spot => {
        spot.addEventListener('click', () => {
            const spotNumber = spot.querySelector('.spot-number').textContent;
            alert(`Espacio ${spotNumber} disponible. ¿Deseas asignarlo?`);
        });
    });
</script>
<?php
include '../templates/footer.php';
?>