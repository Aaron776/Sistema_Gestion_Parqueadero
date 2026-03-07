<?php
require_once '../autorizacion/auth.php';
require_once '../helpers/Crypto.php'; // Importar helper
require_once '../modelos/VehiculosModelo.php'; // Importar modelo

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

$vehiculos_modelo = new VehiculosModelo();

// Lógica de Paginación
$limite         = 10;
$paginaActual   = isset($_GET['pagina']) ? max(1, (int)$_GET['pagina']) : 1;
$totalRegistros = $vehiculos_modelo->contarVehiculosCliente($id_cliente); // obtener el total de vehiculos del cliente
$totalPaginas   = max(1, (int)ceil($totalRegistros / $limite));
$paginaActual   = min($paginaActual, $totalPaginas);
$offset         = ($paginaActual - 1) * $limite;
$vehiculos      = $vehiculos_modelo->obtenerVehiculosClientePaginados($id_cliente, $limite, $offset);
$desde          = $totalRegistros === 0 ? 0 : $offset + 1;
$hasta          = min($offset + $limite, $totalRegistros);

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

    /* Fondo con siluetas de autos */
    .car-silhouettes {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        opacity: 0.03;
    }

    .car-silhouette {
        position: absolute;
        color: #00ff9d;
        font-size: 100px;
        transform: rotate(90deg);
    }

    .car-silhouette:nth-child(1) {
        top: 10%;
        left: 5%;
    }

    .car-silhouette:nth-child(2) {
        bottom: 20%;
        right: 10%;
    }

    .car-silhouette:nth-child(3) {
        top: 40%;
        right: 15%;
    }

    .car-silhouette:nth-child(4) {
        bottom: 30%;
        left: 15%;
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

    @media (max-width: 768px) {
        .pagination {
            justify-content: center;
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
    .vehicles-container {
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
        border: 1px solid rgba(0, 255, 157, 0.2);
        animation: slideUp 0.6s ease;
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

    .action-buttons {
        display: flex;
        gap: 15px;
    }

    .btn-primary {
        padding: 12px 25px;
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
        text-decoration: none;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 255, 157, 0.3);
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
        border-color: #00ff9d;
        background: rgba(0, 255, 157, 0.1);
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

    /* Tabla de vehículos */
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

    .color-badge {
        display: inline-block;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        margin-right: 8px;
        vertical-align: middle;
        border: 2px solid rgba(255, 255, 255, 0.2);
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
        background: rgba(0, 255, 157, 0.1);
        color: #00ff9d;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .edit-btn:hover {
        background: rgba(0, 255, 157, 0.3);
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

    /* Vehículo activo */
    .active-vehicle {
        margin-top: 25px;
        background: linear-gradient(135deg, rgba(0, 255, 157, 0.1), rgba(0, 184, 255, 0.1));
        border-radius: 20px;
        padding: 20px;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .active-vehicle h3 {
        color: white;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .active-vehicle h3 i {
        color: #00ff9d;
        margin-right: 8px;
    }

    .active-vehicle-content {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .active-vehicle-icon {
        width: 60px;
        height: 60px;
        background: rgba(0, 255, 157, 0.2);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00ff9d;
        font-size: 30px;
    }

    .active-vehicle-info {
        flex: 1;
        display: flex;
        gap: 30px;
    }

    .active-vehicle-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .active-vehicle-item .label {
        color: #94a3b8;
        font-size: 12px;
    }

    .active-vehicle-item .value {
        color: white;
        font-size: 18px;
        font-weight: 700;
    }

    .active-vehicle-item .value i {
        color: #00ff9d;
        margin-right: 5px;
    }

    /* Modal */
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
        color: #00ff9d;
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
        border-color: #00ff9d;
        background: rgba(255, 255, 255, 0.05);
    }

    .modal-form select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2300ff9d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 15px;
    }

    .modal-form select option {
        background: #1e293b;
        color: white;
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
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border: none;
        color: #0f172a;
    }

    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 255, 157, 0.3);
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
        text-align: center;
    }

    .confirm-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 77, 77, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 40px;
        color: #ff4d4d;
        border: 2px solid rgba(255, 77, 77, 0.3);
    }

    .confirm-message {
        color: white;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .confirm-submessage {
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 30px;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .active-vehicle-content {
            flex-direction: column;
            align-items: flex-start;
        }

        .active-vehicle-info {
            flex-wrap: wrap;
            gap: 15px;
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

        .active-vehicle-info {
            flex-direction: column;
            gap: 10px;
        }

        .modal-content {
            padding: 30px 20px;
        }
    }
</style>
<!-- Siluetas de autos de fondo -->
<div class="car-silhouettes">
    <div class="car-silhouette"><i class="fas fa-car-side"></i></div>
    <div class="car-silhouette"><i class="fas fa-truck"></i></div>
    <div class="car-silhouette"><i class="fas fa-motorcycle"></i></div>
    <div class="car-silhouette"><i class="fas fa-caravan"></i></div>
</div>

<!-- Barra de acciones -->
<div class="action-bar">
    <div class="action-buttons">
        <a href="agregar_nuevo_vehiculo.php" type="button" class="btn-primary">
            <i class="fas fa-plus-circle"></i>
            Agregar Vehículo
        </a>
        <button class="btn-secondary">
            <i class="fas fa-download"></i>
            Exportar
        </button>
    </div>
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Buscar vehículo..." id="searchInput" onkeyup="searchVehicles()">
    </div>
</div>

<!-- Estadísticas rápidas -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-car"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo htmlspecialchars($totalRegistros); ?></h3>
            <p>Total vehículos</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>1</h3>
            <p>Activo ahora</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>2</h3>
            <p>Estacionados hoy</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-star"></i>
        </div>
        <div class="stat-info">
            <h3>VIP</h3>
            <p>Membresía</p>
        </div>
    </div>
</div>

<!-- Tabla de vehículos -->
<div class="table-container">
    <div class="table-header">
        <h2>
            <i class="fas fa-list"></i>
            Mis Vehículos Registrados
        </h2>
    </div>

    <div class="table-wrapper">
        <table id="vehiclesTable">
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
                    <th>Marca</th>
                    <th>Tipo de Vehículo</th>
                    <th>Placa</th>
                    <th>Color</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php
                if (empty($vehiculos)) {
                ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 50px 20px;">
                            <div style="color: #94a3b8; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 15px;">
                                <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-car" style="font-size: 32px; color: #64748b; opacity: 0.5;"></i>
                                </div>
                                <h4 style="color: white; font-size: 18px; margin: 0;">No hay vehículos registrados</h4>
                                <p style="font-size: 14px; margin: 0; max-width: 300px; text-align: center;">Todavía no has agregado ningún vehículo. Haz clic en "Agregar Vehículo" para comenzar.</p>
                            </div>
                        </td>
                    </tr>
                    <?php
                } else {
                    // Mapeo de tipos de vehículo a iconos de FontAwesome
                    $iconos_vehiculos = [
                        'Automóvil' => 'fa-car',
                        'Motocicleta' => 'fa-motorcycle',
                        'Camioneta' => 'fa-truck-pickup',
                        'Camión' => 'fa-truck-moving',
                        'Bus' => 'fa-bus',
                        'Furgoneta' => 'fa-shuttle-van',
                        'Minivan' => 'fa-van-shuttle',
                        'Vehículo eléctrico' => 'fa-bolt', // o fa-car-battery
                        'Bicicleta eléctrica' => 'fa-bicycle',
                        'Tricimoto' => 'fa-motorcycle', // FontAwesome no tiene un triciclo exacto, motocicleta es lo más cercano
                        'Maquinaria liviana' => 'fa-tractor'
                    ];

                    foreach ($vehiculos as $item) {
                        // Obtener el icono correspondiente, si no existe el tipo en el array, usar fa-car por defecto
                        $tipo = $item->tipo_vehiculo;
                        $icono_clase = isset($iconos_vehiculos[$tipo]) ? $iconos_vehiculos[$tipo] : 'fa-car';

                        // Mapeo de colores a códigos Hexadecimales
                        $mapa_colores = [
                            'rojo' => '#ff4d4d',
                            'azul' => '#00b8ff',
                            'verde' => '#00ff9d',
                            'negro' => '#1a1a1a',
                            'blanco' => '#ffffff',
                            'gris' => '#94a3b8',
                            'plata' => '#cbd5e1',
                            'amarillo' => '#ffb800',
                            'naranja' => '#ff8c42',
                            'marron' => '#8b4513',
                            'marrón' => '#8b4513', // por si viene con tilde
                            'beige' => '#f5f5dc',
                            'dorado' => '#ffd700',
                            'morado' => '#8a2be2' // Añadido morado
                        ];

                        // Normalizar el color (convertir a minúsculas) para buscar en el array
                        $color_db = strtolower(trim($item->color));
                        $color_hex = isset($mapa_colores[$color_db]) ? $mapa_colores[$color_db] : '#94a3b8'; // Gris por defecto
                    ?>
                        <tr data-id="<?php echo $item->id_vehiculo; ?>">
                            <td>
                                <div class="vehicle-info">
                                    <div class="vehicle-icon"><i class="fas <?php echo $icono_clase; ?>"></i></div>
                                    <div class="vehicle-details">
                                        <h4><?php echo htmlspecialchars(ucfirst($item->marca)); ?></h4>
                                        <span><?php echo htmlspecialchars(ucfirst($item->tipo_vehiculo)); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars(ucfirst($item->tipo_vehiculo)); ?></td>
                            <td><strong style="color: #00ff9d;"><?php echo htmlspecialchars($item->placa); ?></strong></td>
                            <td>
                                <span class="color-badge" style="background: <?php echo $color_hex; ?>;"></span>
                                <?php echo htmlspecialchars(ucfirst($item->color)); ?>
                            </td>
                            <td>
                                <div class="action-buttons-cell">
                                    <a href="editar_vehiculo.php?id_vehiculo=<?php echo urlencode(Crypto::encrypt($item->id_vehiculo)); ?>" class="action-btn edit-btn" style="text-decoration:none;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="../controladores/eliminarVehiculoControlador.php" method="post" style="margin:0;">
                                        <input type="hidden" name="id_vehiculo" value="<?php echo htmlspecialchars($item->id_vehiculo); ?>">
                                        <input type="hidden" name="placa" value="<?php echo htmlspecialchars($item->placa); ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                        <button type="submit" class="action-btn delete-btn">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                <?php }
                } // Final del if empty($vehiculos)
                ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <?php if ($totalRegistros > 0): ?>
        <div class="pagination">
            <span class="pagination-info">
                Mostrando <?php echo $desde; ?>-<?php echo $hasta; ?> de <?php echo $totalRegistros; ?> vehículos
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
    <?php endif; // Fin if totalRegistros > 0 
    ?>

</div>
</div>

<!-- Siluetas de autos de fondo -->
<div class="car-silhouettes">
    <div class="car-silhouette"><i class="fas fa-car-side"></i></div>
    <div class="car-silhouette"><i class="fas fa-truck"></i></div>
    <div class="car-silhouette"><i class="fas fa-motorcycle"></i></div>
    <div class="car-silhouette"><i class="fas fa-caravan"></i></div>
</div>

<script>
    // Colores y sus representaciones visuales
    const colorMap = {
        'Rojo': '#ff4d4d',
        'Azul': '#00b8ff',
        'Verde': '#00ff9d',
        'Negro': '#1a1a1a',
        'Blanco': '#ffffff',
        'Gris': '#94a3b8',
        'Plata': '#cbd5e1',
        'Amarillo': '#ffb800',
        'Naranja': '#ff8c42',
        'Marrón': '#8b4513',
        'Beige': '#f5f5dc',
        'Dorado': '#ffd700'
    };

    // Cargar tabla al iniciar
    document.addEventListener('DOMContentLoaded', function() {
        renderTable(vehicles);
    });

    // Renderizar tabla
    function renderTable(data) {
        const tbody = document.getElementById('tableBody');
        tbody.innerHTML = '';

        data.forEach(vehicle => {
            const row = document.createElement('tr');

            // Determinar icono según tipo
            let icon = 'fa-car';
            if (vehicle.type.toLowerCase().includes('moto')) icon = 'fa-motorcycle';
            else if (vehicle.type.toLowerCase().includes('camioneta')) icon = 'fa-truck';
            else if (vehicle.type.toLowerCase().includes('suv')) icon = 'fa-car';
            else if (vehicle.type.toLowerCase().includes('furgoneta')) icon = 'fa-shuttle-van';

            // Color para el badge
            const colorHex = colorMap[vehicle.color] || '#94a3b8';

            row.innerHTML = `
                    <td>
                        <div class="vehicle-info">
                            <div class="vehicle-icon">
                                <i class="fas ${icon}"></i>
                            </div>
                            <div class="vehicle-details">
                                <h4>${vehicle.brand}</h4>
                                <span>${vehicle.type}</span>
                            </div>
                        </div>
                    </td>
                    <td>${vehicle.type}</td>
                    <td><strong style="color: #00ff9d;">${vehicle.plate}</strong></td>
                    <td>
                        <span class="color-badge" style="background: ${colorHex};"></span>
                        ${vehicle.color}
                    </td>
                    <td>
                        <div class="action-buttons-cell">
                            <button class="action-btn edit-btn" onclick="openEditModal(${vehicle.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn delete-btn" onclick="openDeleteModal(${vehicle.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
            tbody.appendChild(row);
        });
    }

    // Búsqueda de vehículos
    function searchVehicles() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const filtered = vehicles.filter(vehicle =>
            vehicle.brand.toLowerCase().includes(searchTerm) ||
            vehicle.type.toLowerCase().includes(searchTerm) ||
            vehicle.plate.toLowerCase().includes(searchTerm) ||
            vehicle.color.toLowerCase().includes(searchTerm)
        );
        renderTable(filtered);
    }

    // Modal functions
    function openAddModal() {
        document.getElementById('modalTitleText').textContent = 'Agregar Vehículo';
        document.getElementById('vehicleId').value = '';
        document.getElementById('brand').value = '';
        document.getElementById('vehicleType').value = '';
        document.getElementById('plate').value = '';
        document.getElementById('color').value = '';
        document.getElementById('vehicleModal').classList.add('active');
    }

    function openEditModal(id) {
        const vehicle = vehicles.find(v => v.id === id);
        if (vehicle) {
            document.getElementById('modalTitleText').textContent = 'Editar Vehículo';
            document.getElementById('vehicleId').value = vehicle.id;
            document.getElementById('brand').value = vehicle.brand;
            document.getElementById('vehicleType').value = vehicle.type;
            document.getElementById('plate').value = vehicle.plate;
            document.getElementById('color').value = vehicle.color;
            document.getElementById('vehicleModal').classList.add('active');
        }
    }

    function closeModal() {
        document.getElementById('vehicleModal').classList.remove('active');
    }

    function openDeleteModal(id) {
        deleteId = id;
        document.getElementById('deleteModal').classList.add('active');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
        deleteId = null;
    }

    function confirmDelete() {
        if (deleteId) {
            vehicles = vehicles.filter(v => v.id !== deleteId);
            renderTable(vehicles);
            closeDeleteModal();
            showNotification('Vehículo eliminado correctamente', 'success');
        }
    }

    // Guardar vehículo (editar o agregar)
    function saveVehicle() {
        const id = document.getElementById('vehicleId').value;
        const brand = document.getElementById('brand').value;
        const type = document.getElementById('vehicleType').value;
        const plate = document.getElementById('plate').value.toUpperCase();
        const color = document.getElementById('color').value;

        // Validaciones
        if (!brand || !type || !plate || !color) {
            showNotification('Por favor completa todos los campos', 'error');
            return;
        }

        // Validar formato de placa (ejemplo simple)
        if (plate.length < 5) {
            showNotification('La placa debe tener al menos 5 caracteres', 'error');
            return;
        }

        if (id) {
            // Editar
            const index = vehicles.findIndex(v => v.id === parseInt(id));
            if (index !== -1) {
                vehicles[index] = {
                    ...vehicles[index],
                    brand: brand,
                    type: type,
                    plate: plate,
                    color: color
                };
            }
            showNotification('Vehículo actualizado correctamente', 'success');
        } else {
            // Agregar nuevo
            const newVehicle = {
                id: vehicles.length + 1,
                brand: brand,
                type: type,
                plate: plate,
                color: color,
                active: false
            };
            vehicles.push(newVehicle);
            showNotification('Vehículo agregado correctamente', 'success');
        }

        renderTable(vehicles);
        closeModal();
    }

    // Notificación temporal
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#00ff9d' : '#ff4d4d'};
                color: ${type === 'success' ? '#0f172a' : 'white'};
                padding: 15px 25px;
                border-radius: 10px;
                font-weight: 600;
                z-index: 2000;
                animation: slideIn 0.3s ease;
                box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            `;
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Tecla ESC para cerrar modales
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
            closeDeleteModal();
        }
    });

    // Clic fuera del modal para cerrar
    window.onclick = function(event) {
        const modal = document.getElementById('vehicleModal');
        const deleteModal = document.getElementById('deleteModal');
        if (event.target === modal) {
            closeModal();
        }
        if (event.target === deleteModal) {
            closeDeleteModal();
        }
    };
</script>
<?php include '../templates/footer.php'; ?>