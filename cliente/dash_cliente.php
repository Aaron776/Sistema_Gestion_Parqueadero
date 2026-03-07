<?php
require_once '../autorizacion/auth.php';

// Verificar que tenga rol de cliente
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: ../acceso_denegado.php"); // si no lo mandamos al login
    exit();
}

include '../templates/header.php';
?>

<style>
    /* Contenedor principal */
    .dashboard-container {
        width: 100%;
        padding: 0;
        animation: fadeIn 0.8s ease;
    }

    /* Sección de bienvenida */
    .welcome-section {
        background: linear-gradient(135deg, rgba(0, 255, 157, 0.1), rgba(0, 184, 255, 0.1));
        border: 1px solid rgba(0, 255, 157, 0.2);
        border-radius: 30px;
        padding: 40px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
        animation: fadeIn 1s ease;
    }

    .welcome-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0, 255, 157, 0.2), transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .welcome-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .welcome-text h2 {
        font-size: 36px;
        font-weight: 800;
        color: white;
        margin-bottom: 10px;
    }

    .welcome-text h2 span {
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .welcome-text p {
        color: #94a3b8;
        font-size: 16px;
    }

    .welcome-badge {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(0, 255, 157, 0.3);
        border-radius: 30px;
        padding: 15px 25px;
        text-align: center;
    }

    .badge-number {
        font-size: 32px;
        font-weight: 800;
        color: #00ff9d;
        line-height: 1;
    }

    .badge-text {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 5px;
    }

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 25px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #00ff9d;
        box-shadow: 0 10px 30px rgba(0, 255, 157, 0.2);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        background: rgba(0, 255, 157, 0.1);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00ff9d;
        font-size: 28px;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: rotate(360deg) scale(1.1);
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
    }

    .stat-info h3 {
        color: white;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .stat-info p {
        color: #94a3b8;
        font-size: 14px;
    }

    /* Grid principal */
    .client-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    /* Vehículo activo */
    .active-vehicle {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 30px;
        padding: 30px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .section-header h3 {
        color: white;
        font-size: 20px;
        font-weight: 700;
    }

    .section-header h3 i {
        color: #00ff9d;
        margin-right: 10px;
    }

    .vehicle-card {
        background: linear-gradient(135deg, rgba(0, 255, 157, 0.1), rgba(0, 184, 255, 0.1));
        border-radius: 25px;
        padding: 30px;
        border: 1px solid rgba(0, 255, 157, 0.2);
    }

    .vehicle-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .vehicle-plate {
        font-size: 32px;
        font-weight: 800;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: 2px;
    }

    .vehicle-status {
        padding: 8px 16px;
        background: rgba(0, 255, 157, 0.2);
        border: 1px solid rgba(0, 255, 157, 0.3);
        border-radius: 30px;
        color: #00ff9d;
        font-weight: 600;
        font-size: 14px;
    }

    .vehicle-details {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .detail-item {
        text-align: center;
    }

    .detail-label {
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .detail-value {
        color: white;
        font-size: 18px;
        font-weight: 700;
    }

    .detail-value i {
        color: #00ff9d;
        margin-right: 5px;
    }

    .progress-timer {
        margin-bottom: 25px;
    }

    .timer-header {
        display: flex;
        justify-content: space-between;
        color: white;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .progress-bar {
        width: 100%;
        height: 10px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        width: 65%;
        background: linear-gradient(90deg, #00ff9d, #00b8ff);
        border-radius: 10px;
        animation: progressPulse 2s infinite;
    }

    @keyframes progressPulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.8;
        }
    }

    .vehicle-actions {
        display: flex;
        gap: 15px;
    }

    .action-btn {
        flex: 1;
        padding: 15px;
        border-radius: 15px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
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
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
    }

    .action-btn.secondary:hover {
        border-color: #00ff9d;
        background: rgba(0, 255, 157, 0.1);
        transform: translateY(-3px);
    }

    /* Próximas reservas */
    .upcoming-bookings {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 30px;
        padding: 30px;
    }

    .booking-list {
        margin-top: 20px;
    }

    .booking-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        margin-bottom: 10px;
        transition: all 0.3s ease;
    }

    .booking-item:hover {
        background: rgba(0, 255, 157, 0.05);
        transform: translateX(5px);
    }

    .booking-date {
        width: 60px;
        height: 60px;
        background: rgba(0, 255, 157, 0.1);
        border-radius: 15px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #00ff9d;
        font-weight: 700;
    }

    .booking-date .day {
        font-size: 20px;
        line-height: 1;
    }

    .booking-date .month {
        font-size: 12px;
    }

    .booking-info {
        flex: 1;
    }

    .booking-info h4 {
        color: white;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .booking-info p {
        color: #94a3b8;
        font-size: 13px;
    }

    .booking-info p i {
        color: #00ff9d;
        margin-right: 5px;
        font-size: 12px;
    }

    .booking-status {
        padding: 5px 12px;
        background: rgba(0, 255, 157, 0.2);
        border: 1px solid rgba(0, 255, 157, 0.3);
        border-radius: 20px;
        color: #00ff9d;
        font-size: 12px;
        font-weight: 600;
    }

    /* Mapa del parqueadero */
    .parking-map {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 30px;
        padding: 30px;
        margin-bottom: 30px;
    }

    .map-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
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

    .legend-color.your-spot {
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
    }

    .map-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }

    .map-row {
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        padding: 15px;
    }

    .row-label {
        color: #00ff9d;
        font-weight: 700;
        margin-bottom: 10px;
        padding-left: 5px;
    }

    .row-spots {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
    }

    .spot {
        aspect-ratio: 1;
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .spot.available {
        border-color: rgba(0, 255, 157, 0.3);
    }

    .spot.available:hover {
        background: rgba(0, 255, 157, 0.1);
        border-color: #00ff9d;
        transform: scale(1.05);
    }

    .spot.occupied {
        border-color: rgba(255, 77, 77, 0.3);
        cursor: not-allowed;
    }

    .spot.your-spot {
        background: linear-gradient(135deg, rgba(0, 255, 157, 0.2), rgba(0, 184, 255, 0.2));
        border-color: #00ff9d;
        animation: spotPulse 2s infinite;
    }

    @keyframes spotPulse {

        0%,
        100% {
            box-shadow: 0 0 10px rgba(0, 255, 157, 0.5);
        }

        50% {
            box-shadow: 0 0 20px rgba(0, 255, 157, 0.8);
        }
    }

    .spot i {
        font-size: 18px;
        margin-bottom: 2px;
    }

    .spot.available i {
        color: #00ff9d;
    }

    .spot.occupied i {
        color: #ff4d4d;
    }

    .spot.your-spot i {
        color: #00ff9d;
    }

    .spot-number {
        font-size: 10px;
        font-weight: 700;
        color: white;
    }

    /* Historial y servicios */
    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    .history-section {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 30px;
        padding: 30px;
    }

    .history-list {
        margin-top: 20px;
    }

    .history-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 15px;
        margin-bottom: 10px;
        transition: all 0.3s ease;
    }

    .history-item:hover {
        background: rgba(0, 255, 157, 0.05);
        transform: translateX(5px);
    }

    .history-icon {
        width: 45px;
        height: 45px;
        background: rgba(0, 255, 157, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00ff9d;
        font-size: 20px;
    }

    .history-details {
        flex: 1;
    }

    .history-details h4 {
        color: white;
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .history-details p {
        color: #94a3b8;
        font-size: 12px;
    }

    .history-cost {
        font-weight: 700;
        color: #00ff9d;
        font-size: 16px;
    }

    /* Servicios */
    .services-section {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 30px;
        padding: 30px;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-top: 20px;
    }

    .service-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .service-card:hover {
        background: rgba(0, 255, 157, 0.1);
        border-color: #00ff9d;
        transform: translateY(-5px);
    }

    .service-icon {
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

    .service-card:hover .service-icon {
        transform: rotate(360deg);
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
    }

    .service-card h4 {
        color: white;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .service-card p {
        color: #94a3b8;
        font-size: 12px;
    }

    /* Beneficios */
    .benefits-section {
        background: linear-gradient(135deg, rgba(0, 255, 157, 0.05), rgba(0, 184, 255, 0.05));
        border: 1px solid rgba(0, 255, 157, 0.2);
        border-radius: 30px;
        padding: 30px;
        margin-bottom: 30px;
    }

    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 20px;
    }

    .benefit-card {
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .benefit-card:hover {
        background: rgba(0, 255, 157, 0.1);
        transform: translateY(-5px);
    }

    .benefit-icon {
        width: 50px;
        height: 50px;
        background: rgba(0, 255, 157, 0.2);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        color: #00ff9d;
        font-size: 24px;
    }

    .benefit-card h4 {
        color: white;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .benefit-card p {
        color: #94a3b8;
        font-size: 13px;
    }

    /* Responsive */
    @media (max-width: 1200px) {

        .client-grid,
        .bottom-grid {
            grid-template-columns: 1fr;
        }

        .map-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .benefits-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .welcome-content {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .vehicle-details {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .vehicle-actions {
            flex-direction: column;
        }

        .map-grid {
            grid-template-columns: 1fr;
        }

        .services-grid {
            grid-template-columns: 1fr;
        }

        .benefits-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<div class="dashboard-container">
    <!-- Sección de bienvenida -->
    <div class="welcome-section">
        <div class="welcome-content">
            <div class="welcome-text">
                <h2>¡Hola, <span><?php echo htmlspecialchars($_SESSION['nombre']); ?></span>!</h2>
                <p>Bienvenido de vuelta. Tu espacio de estacionamiento te espera.</p>
            </div>
            <div class="welcome-badge">
                <div class="badge-number">1,250</div>
                <div class="badge-text">Puntos acumulados</div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>2h 15m</h3>
                <p>Tiempo actual</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-info">
                <h3>$45.00</h3>
                <p>Gasto hoy</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h3>12</h3>
                <p>Visitas este mes</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-gem"></i>
            </div>
            <div class="stat-info">
                <h3>VIP</h3>
                <p>Membresía</p>
            </div>
        </div>
    </div>

    <!-- Grid principal -->
    <div class="client-grid">
        <!-- Vehículo activo -->
        <div class="active-vehicle">
            <div class="section-header">
                <h3><i class="fas fa-car"></i> Vehículo Activo</h3>
                <span class="vehicle-status">Estacionado</span>
            </div>
            <div class="vehicle-card">
                <div class="vehicle-header">
                    <div class="vehicle-plate">ABC-123</div>
                </div>
                <div class="vehicle-details">
                    <div class="detail-item">
                        <div class="detail-label">Espacio</div>
                        <div class="detail-value"><i class="fas fa-map-pin"></i> A-12</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Ingreso</div>
                        <div class="detail-value"><i class="fas fa-clock"></i> 08:30</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Tarifa</div>
                        <div class="detail-value"><i class="fas fa-dollar-sign"></i> $2.50/h</div>
                    </div>
                </div>
                <div class="progress-timer">
                    <div class="timer-header">
                        <span>Tiempo restante</span>
                        <span>1h 45m</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 65%;"></div>
                    </div>
                </div>
                <div class="vehicle-actions">
                    <button class="action-btn primary">
                        <i class="fas fa-plus-circle"></i>
                        Extender tiempo
                    </button>
                    <button class="action-btn secondary">
                        <i class="fas fa-credit-card"></i>
                        Pagar ahora
                    </button>
                </div>
            </div>
        </div>

        <!-- Próximas reservas -->
        <div class="upcoming-bookings">
            <div class="section-header">
                <h3><i class="fas fa-calendar-alt"></i> Próximas Reservas</h3>
                <a href="#" style="color: #00ff9d; font-size: 14px;">Ver todas</a>
            </div>
            <div class="booking-list">
                <div class="booking-item">
                    <div class="booking-date">
                        <span class="day">15</span>
                        <span class="month">MAR</span>
                    </div>
                    <div class="booking-info">
                        <h4>Estacionamiento Centro</h4>
                        <p><i class="fas fa-clock"></i> 10:00 - 14:00</p>
                        <p><i class="fas fa-map-pin"></i> Espacio C-08</p>
                    </div>
                    <div class="booking-status">Confirmada</div>
                </div>
                <div class="booking-item">
                    <div class="booking-date">
                        <span class="day">18</span>
                        <span class="month">MAR</span>
                    </div>
                    <div class="booking-info">
                        <h4>Estacionamiento Norte</h4>
                        <p><i class="fas fa-clock"></i> 09:00 - 13:00</p>
                        <p><i class="fas fa-map-pin"></i> Espacio B-03</p>
                    </div>
                    <div class="booking-status">Pendiente</div>
                </div>
                <div class="booking-item">
                    <div class="booking-date">
                        <span class="day">20</span>
                        <span class="month">MAR</span>
                    </div>
                    <div class="booking-info">
                        <h4>Estacionamiento Sur</h4>
                        <p><i class="fas fa-clock"></i> 15:00 - 19:00</p>
                        <p><i class="fas fa-map-pin"></i> Espacio D-12</p>
                    </div>
                    <div class="booking-status">Confirmada</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mapa del parqueadero -->
    <div class="parking-map">
        <div class="map-header">
            <h3><i class="fas fa-map-marked-alt" style="color: #00ff9d; margin-right: 10px;"></i> Disponibilidad en Tiempo Real</h3>
            <div class="map-legend">
                <span class="legend-item">
                    <span class="legend-color available"></span>
                    Libre
                </span>
                <span class="legend-item">
                    <span class="legend-color occupied"></span>
                    Ocupado
                </span>
                <span class="legend-item">
                    <span class="legend-color your-spot"></span>
                    Tu espacio
                </span>
            </div>
        </div>
        <div class="map-grid">
            <!-- Fila A -->
            <div class="map-row">
                <div class="row-label">A</div>
                <div class="row-spots">
                    <div class="spot occupied">
                        <i class="fas fa-car"></i>
                        <span class="spot-number">1</span>
                    </div>
                    <div class="spot occupied">
                        <i class="fas fa-car"></i>
                        <span class="spot-number">2</span>
                    </div>
                    <div class="spot your-spot">
                        <i class="fas fa-check-circle"></i>
                        <span class="spot-number">3</span>
                    </div>
                    <div class="spot available">
                        <i class="fas fa-parking"></i>
                        <span class="spot-number">4</span>
                    </div>
                </div>
            </div>
            <!-- Fila B -->
            <div class="map-row">
                <div class="row-label">B</div>
                <div class="row-spots">
                    <div class="spot available">
                        <i class="fas fa-parking"></i>
                        <span class="spot-number">1</span>
                    </div>
                    <div class="spot occupied">
                        <i class="fas fa-car"></i>
                        <span class="spot-number">2</span>
                    </div>
                    <div class="spot available">
                        <i class="fas fa-parking"></i>
                        <span class="spot-number">3</span>
                    </div>
                    <div class="spot occupied">
                        <i class="fas fa-car"></i>
                        <span class="spot-number">4</span>
                    </div>
                </div>
            </div>
            <!-- Fila C -->
            <div class="map-row">
                <div class="row-label">C</div>
                <div class="row-spots">
                    <div class="spot occupied">
                        <i class="fas fa-car"></i>
                        <span class="spot-number">1</span>
                    </div>
                    <div class="spot available">
                        <i class="fas fa-parking"></i>
                        <span class="spot-number">2</span>
                    </div>
                    <div class="spot available">
                        <i class="fas fa-parking"></i>
                        <span class="spot-number">3</span>
                    </div>
                    <div class="spot occupied">
                        <i class="fas fa-car"></i>
                        <span class="spot-number">4</span>
                    </div>
                </div>
            </div>
            <!-- Fila D -->
            <div class="map-row">
                <div class="row-label">D</div>
                <div class="row-spots">
                    <div class="spot available">
                        <i class="fas fa-parking"></i>
                        <span class="spot-number">1</span>
                    </div>
                    <div class="spot available">
                        <i class="fas fa-parking"></i>
                        <span class="spot-number">2</span>
                    </div>
                    <div class="spot occupied">
                        <i class="fas fa-car"></i>
                        <span class="spot-number">3</span>
                    </div>
                    <div class="spot occupied">
                        <i class="fas fa-car"></i>
                        <span class="spot-number">4</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historial y Servicios -->
    <div class="bottom-grid">
        <!-- Historial reciente -->
        <div class="history-section">
            <div class="section-header">
                <h3><i class="fas fa-history"></i> Historial Reciente</h3>
                <a href="#" style="color: #00ff9d; font-size: 14px;">Ver todo</a>
            </div>
            <div class="history-list">
                <div class="history-item">
                    <div class="history-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="history-details">
                        <h4>Estacionamiento completado</h4>
                        <p>Hoy 14:30 - Espacio B-08</p>
                    </div>
                    <div class="history-cost">$32.50</div>
                </div>
                <div class="history-item">
                    <div class="history-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="history-details">
                        <h4>Tiempo extendido</h4>
                        <p>Ayer 18:45 - +2 horas</p>
                    </div>
                    <div class="history-cost">$15.00</div>
                </div>
                <div class="history-item">
                    <div class="history-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="history-details">
                        <h4>Ingreso al parqueadero</h4>
                        <p>Ayer 09:15 - Espacio C-03</p>
                    </div>
                    <div class="history-cost">$28.00</div>
                </div>
            </div>
        </div>

        <!-- Servicios adicionales -->
        <div class="services-section">
            <div class="section-header">
                <h3><i class="fas fa-concierge-bell"></i> Servicios</h3>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-car-wash"></i>
                    </div>
                    <h4>Lavado de autos</h4>
                    <p>Desde $8.000</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-charging-station"></i>
                    </div>
                    <h4>Carga eléctrica</h4>
                    <p>$2.500/hora</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-oil-can"></i>
                    </div>
                    <h4>Cambio de aceite</h4>
                    <p>$25.000</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Seguro incluido</h4>
                    <p>Gratis</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Beneficios VIP -->
    <div class="benefits-section">
        <div class="section-header">
            <h3><i class="fas fa-gem"></i> Beneficios VIP</h3>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-percent"></i>
                </div>
                <h4>15% Descuento</h4>
                <p>En todas tus estadías</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h4>Reserva prioritaria</h4>
                <p>Acceso preferencial</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-gift"></i>
                </div>
                <h4>Lavado gratis</h4>
                <p>Cada 10 estadías</p>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    // Interacciones con el mapa
    document.querySelectorAll('.spot.available').forEach(spot => {
        spot.addEventListener('click', () => {
            const spotNumber = spot.querySelector('.spot-number').textContent;
            const rowLabel = spot.closest('.map-row').querySelector('.row-label').textContent;
            alert(`¿Deseas reservar el espacio ${rowLabel}${spotNumber}?`);
        });
    });

    // Botón de extender tiempo
    document.querySelector('.action-btn.primary').addEventListener('click', () => {
        alert('Funcionalidad de extensión de tiempo.\n¿Deseas extender 1 hora más por $2.50?');
    });

    // Botón de pagar
    document.querySelector('.action-btn.secondary').addEventListener('click', () => {
        alert('Procesando pago por $45.00');
    });

    // Servicios
    document.querySelectorAll('.service-card').forEach(card => {
        card.addEventListener('click', () => {
            const serviceName = card.querySelector('h4').textContent;
            alert(`Has solicitado el servicio: ${serviceName}\nUn asistente te contactará.`);
        });
    });

    // Notificaciones
    document.querySelector('.notification').addEventListener('click', () => {
        alert('Tienes 3 notificaciones:\n• Tiempo restante: 1h 45m\n• Oferta especial VIP\n• Recordatorio de pago');
    });

    // Perfil de usuario
    document.querySelector('.user-profile').addEventListener('click', () => {
        alert('Menú de perfil de usuario');
    });
</script>

<?php include '../templates/footer.php'; ?>