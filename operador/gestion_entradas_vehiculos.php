<?php
require_once '../autorizacion/auth.php';
require_once '../modelos/ParqueosModelo.php';
require_once '../helpers/Crypto.php';

// Verificar que tenga rol de operador
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'operador') {
    header("Location: ../acceso_denegado.php"); // si no lo mandamos al acceso denegado
    exit();
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id_operador = $_SESSION['id_usuario']; // obtengo el id del usaurio operador que esta logueado actualmente

$modelo = new ParqueosModelo();

// Lógica de Paginación
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$totalParqueosObj = $modelo->obtenerTotalParqueosOperadorActivos($id_operador); // obtengo el total de parqueos del operador
$totalParqueos = (int)$totalParqueosObj->total;
$totalPages = max(1, (int)ceil($totalParqueos / $limit));
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

$listado_parqueos = $modelo->obtenerHistorialParqueosVehiculosActivosOperador($id_operador, $limit, $offset); // obtengo el listado de parqueos del operador
$listadoParqueosHoyOperador = $modelo->obtenerTotalParqueosHoyOperador($id_operador); // obtengo el total de parqueos del operador hoy
$listadoParqueosActivosOperador = $modelo->obtenerTotalParqueosActivosOperador($id_operador); // obtengo el total de parqueos activos del operador
$listadoParqueosFinalizadosOperador = $modelo->obtenerTotalParqueosFinalizadosOperador($id_operador); // obtengo el total de parqueos finalizados del operador
$ingresosHoyOperador = $modelo->obtenerIngresosHoyOperador($id_operador); // obtengo el total de ingresos del operador hoy
$desde = $totalParqueos === 0 ? 0 : $offset + 1;
$hasta = min($offset + $limit, $totalParqueos);

include '../templates/header.php';
?>
<style>
    /* ===== Estilos Específicos de la Vista ===== */
    /* (Se eliminó el reset global y estilos ya presentes en header.php) */

    /* Contenedor principal */
    .dashboard-container {
        max-width: 1600px;
        margin: 20px auto 30px;
        padding: 0 30px;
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

    /* Barra de acciones */
    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        padding: 20px 30px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        flex-wrap: wrap;
        gap: 20px;
    }

    .action-bar:hover {
        border-color: rgba(0, 255, 157, 0.3);
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .action-buttons {
        display: flex;
        gap: 12px;
    }

    .btn-primary {
        padding: 12px 24px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border: none;
        border-radius: 14px;
        color: #0f172a;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: inherit;
        box-shadow: 0 4px 15px rgba(0, 255, 157, 0.2);
    }

    .btn-primary:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 25px rgba(0, 255, 157, 0.4);
    }

    .btn-secondary {
        padding: 12px 24px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        color: white;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        border-color: #00ff9d;
        background: rgba(0, 255, 157, 0.1);
        transform: translateY(-3px);
        color: #00ff9d;
    }

    .filter-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-select {
        padding: 12px 20px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        color: #94a3b8;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        outline: none;
        min-width: 160px;
    }

    .filter-select:focus {
        border-color: #00ff9d;
        color: white;
        background: rgba(255, 255, 255, 0.08);
    }

    .filter-select option {
        background: #0f172a;
        color: white;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        padding: 4px 20px;
        transition: all 0.3s ease;
    }

    .search-box:focus-within {
        border-color: #00ff9d;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 0 15px rgba(0, 255, 157, 0.1);
    }

    .search-box i {
        color: #00ff9d;
        font-size: 16px;
    }

    .search-box input {
        background: transparent;
        border: none;
        padding: 10px 0;
        color: white;
        font-size: 14px;
        width: 220px;
        outline: none;
    }

    .search-box input::placeholder {
        color: #64748b;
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

    /* Tabla principal */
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

    .status-badge {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .status-active {
        background: rgba(0, 255, 157, 0.2);
        color: #00ff9d;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .status-completed {
        background: rgba(0, 255, 157, 0.2);
        color: #00ff9d;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .status-warning {
        background: rgba(255, 184, 0, 0.2);
        color: #ffb800;
        border: 1px solid rgba(255, 184, 0, 0.3);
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

    .view-btn {
        background: rgba(0, 255, 157, 0.1);
        color: #00ff9d;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .status-btn {
        background: rgba(0, 255, 157, 0.1);
        color: #00ff9d;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .status-btn:hover {
        background: rgba(0, 255, 157, 0.3);
        transform: translateY(-3px);
    }

    .edit-btn {
        background: rgba(255, 184, 0, 0.1);
        color: #ffb800;
        border: 1px solid rgba(255, 184, 0, 0.3);
    }

    .edit-btn:hover {
        background: rgba(255, 184, 0, 0.3);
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

    .print-btn {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .print-btn:hover {
        background: rgba(255, 255, 255, 0.3);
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
    }

    .modal-btn.print {
        background: rgba(0, 255, 157, 0.1);
        color: #00ff9d;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .modal-btn.print:hover {
        background: rgba(0, 255, 157, 0.2);
        transform: translateY(-3px);
    }

    .modal-btn.close {
        background: rgba(255, 77, 77, 0.1);
        color: #ff4d4d;
        border: 1px solid rgba(255, 77, 77, 0.3);
    }

    .modal-btn.close:hover {
        background: rgba(255, 77, 77, 0.2);
        transform: translateY(-3px);
    }

    /* Responsive */
    @media (max-width: 1400px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 1200px) {
        .action-bar {
            flex-direction: column;
            align-items: stretch;
            padding: 20px;
        }

        .action-buttons {
            justify-content: center;
            width: 100%;
        }

        .filter-group {
            width: 100%;
            justify-content: center;
        }

        .btn-primary,
        .btn-secondary {
            flex: 1;
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
            width: 100%;
        }

        .btn-primary,
        .btn-secondary {
            width: 100%;
        }

        .filter-group {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-select {
            width: 100%;
        }

        .search-box {
            width: 100%;
        }

        .search-box input {
            width: 100%;
        }

        .pagination {
            justify-content: center;
            flex-wrap: wrap;
        }
    }
</style>

<div class="dashboard-container">

    <!-- Barra de acciones -->
    <div class="action-bar">
        <div class="action-buttons">
            <button class="btn-primary" onclick="window.location.href='registro_entradas.php'">
                <i class="fas fa-plus-circle"></i>
                Nueva Entrada
            </button>
            <button class="btn-secondary">
                <i class="fas fa-download"></i>
                Exportar
            </button>
            <button class="btn-secondary">
                <i class="fas fa-filter"></i>
                Filtros
            </button>
        </div>

        <div class="filter-group">
            <select class="filter-select" id="statusFilter" onchange="applyFilters()">
                <option value="all">Todos los estados</option>
                <option value="active">Activos</option>
                <option value="completed">Completados</option>
                <option value="warning">Por vencer</option>
            </select>

            <select class="filter-select" id="dateFilter" onchange="applyFilters()">
                <option value="today">Hoy</option>
                <option value="week">Esta semana</option>
                <option value="month">Este mes</option>
                <option value="all">Todo el historial</option>
            </select>

            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Buscar placa o espacio..." id="searchInput" onkeyup="applyFilters()">
            </div>
        </div>
    </div>

    <!-- Estadísticas rápidas -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo htmlspecialchars($listadoParqueosHoyOperador->total); ?></h3>
                <p>Entradas hoy</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-car"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo htmlspecialchars($listadoParqueosActivosOperador->total); ?></h3>
                <p>Activos ahora</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo htmlspecialchars($listadoParqueosFinalizadosOperador->total); ?></h3>
                <p>Finalizados hoy</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-info">
                <h3>$<?php echo number_format($ingresosHoyOperador->total, 2); ?></h3>
                <p>Recaudación hoy</p>
            </div>
        </div>
    </div>

    <!-- Tabla de registros -->
    <div class="table-container">
        <div class="table-header">
            <h2>
                <i class="fas fa-list"></i>
                Registros de Entrada
            </h2>
            <span style="color: #94a3b8;">Total: <?php echo htmlspecialchars($totalParqueos); ?> registros</span>
        </div>

        <div class="table-wrapper">
            <table id="entriesTable">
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
                        <th>Vehículo</th>
                        <th>Placa</th>
                        <th>Espacio</th>
                        <th>Entrada</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if (!empty($listado_parqueos)) { ?>
                        <?php foreach ($listado_parqueos as $item) { ?>
                            <tr>
                                <td><strong style="color: #00ff9d;">#<?php echo htmlspecialchars($item->id_parqueo) ?></strong></td>
                                <td>
                                    <div class="vehicle-info">
                                        <div class="vehicle-icon"><i class="fas fa-car"></i></div><span><?php echo htmlspecialchars(ucfirst($item->marca)) ?></span>
                                    </div>
                                </td>
                                <td><strong style="color: #00ff9d;"><?php echo htmlspecialchars($item->placa) ?></strong></td>
                                <td><?php echo htmlspecialchars($item->codigo_espacio) ?></td>
                                <td><?php echo date('d/m/Y', strtotime($item->hora_entrada)) . ' - ' . date('h:i A', strtotime($item->hora_entrada)); ?></td>
                                <td>
                                    <span class="status-badge status-active">Activo</span>
                                </td>
                                <td>
                                    <div class="action-buttons-cell">
                                        <a href="registrar_salida.php?id_parqueo=<?php echo Crypto::encrypt($item->id_parqueo); ?>" class="action-btn status-btn" title="Finalizar Parqueo">
                                            <i class="fas fa-check-circle"></i>
                                        </a>
                                        <a href="editar_parqueo.php?id_parqueo=<?php echo Crypto::encrypt($item->id_parqueo); ?>" type="button" class="action-btn edit-btn" title="Editar"><i class="fas fa-edit"></i></a>
                                        <form action="../controladores/eliminarParqueoControlador.php" method="POST">
                                            <input type="hidden" name="id_parqueo" value="<?php echo $item->id_parqueo; ?>">
                                            <input type="hidden" name="id_operador" value="<?php echo $id_operador; ?>">
                                            <input type="hidden" name="id_espacio" value="<?php echo $item->id_espacio; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <button type="submit" class="action-btn delete-btn" title="Eliminar"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="9">
                                <div style="text-align: center; padding: 50px 0; color: #94a3b8;">
                                    <i class="fas fa-search-minus" style="font-size: 48px; margin-bottom: 15px; display: block; background: linear-gradient(135deg, #00ff9d, #00b8ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                                    <h3 style="color: white; font-size: 18px; margin-bottom: 10px;">No se encontraron registros</h3>
                                    <p style="font-size: 14px;">Actualmente no tienes parqueos registrados en el sistema.</p>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- Paginación Dinámica -->
        <div class="pagination">
            <span class="pagination-info">Mostrando <?php echo $desde; ?>-<?php echo $hasta; ?> de <?php echo $totalParqueos; ?> registros</span>

            <?php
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
            $rango = 2;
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
</div> <!-- Cierre de dashboard-container -->

<script>
    // Aplicar filtros
    function applyFilters() {
        const status = document.getElementById('statusFilter').value;
        const search = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#tableBody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const statusBadge = row.querySelector('.status-badge');
            let matchesStatus = status === 'all';

            if (!matchesStatus) {
                if (status === 'active' && statusBadge.classList.contains('status-active')) matchesStatus = true;
                if (status === 'completed' && statusBadge.classList.contains('status-completed')) matchesStatus = true;
                if (status === 'warning' && statusBadge.classList.contains('status-warning')) matchesStatus = true;
            }

            const matchesSearch = text.includes(search);

            if (matchesStatus && matchesSearch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
<?php include '../templates/footer.php'; ?>