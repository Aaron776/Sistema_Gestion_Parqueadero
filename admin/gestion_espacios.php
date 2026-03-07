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
require_once '../modelos/EspaciosModelo.php';
$espaciosModelo = new EspaciosModelo();

/*
 * =====================================================================
 *  PAGINACIÓN — Cómo funciona paso a paso
 * =====================================================================
 *
 *  1. $limit
 *     Cuántos registros queremos mostrar por página.
 *     Aquí usamos 8.
 *
 *  2. $page
 *     Se obtiene del parámetro GET "page" de la URL.
 *     Ejemplo: gestion_espacios.php?page=2  →  $page = 2
 *     Si no viene en la URL, se usa la página 1 por defecto.
 *     max(1, ...) evita valores inválidos como page=0 o page=-5.
 *
 *  3. $totalEspacios
 *     Llamamos a obtenerTotalEspacios() del modelo, que hace un COUNT(*)
 *     en la BD para saber cuántos espacios existen en total.
 *
 *  4. $totalPages
 *     Se calcula dividiendo el total entre el límite y redondeando
 *     hacia arriba con ceil().
 *
 *  5. Corrección de $page
 *     Si alguien pone ?page=99 pero solo hay 5 páginas, lo
 *     corregimos a la última página válida con min().
 *
 *  6. $offset
 *     Indica cuántos registros saltar antes de empezar a leer en SQL.
 *     Fórmula: (página - 1) × límite.
 *
 *  7. $espacios
 *     Llamamos al modelo con $limit y $offset para traer SOLO la data
 *     de la página actual.
 * =====================================================================
 */
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$totalEspaciosObj = $espaciosModelo->obtenerTotalEspacios(); // obtener total de espacios
$totalEspacios = (int)$totalEspaciosObj->total;
$totalPages = max(1, (int)ceil($totalEspacios / $limit));
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

$espacios = $espaciosModelo->obtenerListadoEspacios($limit, $offset);
$desde = $totalEspacios === 0 ? 0 : $offset + 1;
$hasta = min($offset + $limit, $totalEspacios);

$espaciosDisponibles = $espaciosModelo->obtenerTotalEspaciosLibres(); // obtener cantidad de espacios disponibles

$espaciosOcupados = $espaciosModelo->obtenerTotalEspaciosOcupados(); // obtener cantidad de espacios ocupados

$espaciosReservados = $espaciosModelo->obtenerTotalEspaciosReservados(); // obtener cantidad de espacios reservados

include '../templates/header.php';
?>
<style>
    /* Fondo con cuadrícula */
    .grid-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image:
            linear-gradient(rgba(0, 255, 157, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 157, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        z-index: -1;
        animation: gridMove 30s linear infinite;
    }

    @keyframes gridMove {
        0% {
            transform: translateY(0) translateX(0);
        }

        100% {
            transform: translateY(50px) translateX(50px);
        }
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

    /* Barra superior gradient de stat-card */
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, #00ff9d, #00b8ff);
    }

    /* Contenedor de tabla */
    .table-container {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 30px;
        padding: 25px;
        overflow: hidden;
    }

    .table-header h2 {
        color: white;
        font-size: 22px;
        font-weight: 700;
    }

    .table-header h2 i {
        color: #00ff9d;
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

    /* --- Badges Estilizados --- */
    .status-badge,
    .vehicle-badge {
        padding: 6px 14px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        border: 1px solid transparent;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        white-space: nowrap;
    }

    .status-badge:hover,
    .vehicle-badge:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    }

    /* Indicador de punto para estados */
    .status-badge::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        box-shadow: 0 0 8px currentColor;
    }

    /* Estados */
    .status-libre,
    .status-disponible {
        background: rgba(0, 255, 162, 0.1);
        color: #00ffa2;
        border: 1px solid rgba(0, 255, 162, 0.3);
    }

    .status-ocupado {
        background: rgba(255, 61, 0, 0.1);
        color: #ff3d00;
        border: 1px solid rgba(255, 61, 0, 0.3);
    }

    .status-reservado {
        background: rgba(255, 234, 0, 0.1);
        color: #ffea00;
        border: 1px solid rgba(255, 234, 0, 0.3);
    }

    /* Tipos de vehículo */
    .v-automovil {
        background: rgba(0, 184, 255, 0.1);
        color: #00b8ff;
        border: 1px solid rgba(0, 184, 255, 0.3);
    }

    .v-motocicleta {
        background: rgba(255, 184, 0, 0.1);
        color: #ffb800;
        border: 1px solid rgba(255, 184, 0, 0.3);
    }

    .v-camioneta {
        background: rgba(255, 64, 129, 0.1);
        color: #ff4081;
        border: 1px solid rgba(255, 64, 129, 0.3);
    }

    .v-camion {
        background: rgba(255, 77, 77, 0.1);
        color: #ff4d4d;
        border: 1px solid rgba(255, 77, 77, 0.3);
    }

    .v-bus {
        background: rgba(255, 110, 64, 0.1);
        color: #ff6e40;
        border: 1px solid rgba(255, 110, 64, 0.3);
    }

    .v-furgoneta {
        background: rgba(0, 230, 118, 0.1);
        color: #00e676;
        border: 1px solid rgba(0, 230, 118, 0.3);
    }

    .v-minivan {
        background: rgba(198, 255, 0, 0.1);
        color: #c6ff00;
        border: 1px solid rgba(198, 255, 0, 0.3);
    }

    .v-electrico {
        background: rgba(213, 0, 249, 0.1);
        color: #d500f9;
        border: 1px solid rgba(213, 0, 249, 0.3);
    }

    .v-bici-electrica {
        background: rgba(0, 229, 255, 0.1);
        color: #00e5ff;
        border: 1px solid rgba(0, 229, 255, 0.3);
    }

    .v-tricimoto {
        background: rgba(83, 109, 254, 0.1);
        color: #536dfe;
        border: 1px solid rgba(83, 109, 254, 0.3);
    }

    .v-maquinaria {
        background: rgba(255, 143, 0, 0.1);
        color: #ff8f00;
        border: 1px solid rgba(255, 143, 0, 0.3);
    }

    /* Botones de acción */
    .action-buttons-cell {
        display: flex;
        gap: 10px;
    }

    .action-btn {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 16px;
        text-decoration: none;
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
        font-weight: 600;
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

    /* Responsive */
    @media (max-width: 768px) {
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

        .table-filters {
            display: none;
        }

        .pagination {
            justify-content: center;
        }

        .action-buttons-cell {
            flex-direction: column;
        }
    }
</style>
<!-- Fondo de cuadrícula -->
<div class="grid-background"></div>
<!-- Barra de acciones -->
<div class="action-bar">
    <div class="action-buttons">
        <a href="agregar_espacio.php" type="button" class="btn-primary">
            <i class="fas fa-plus-circle"></i>
            Nuevo Espacio
        </a>
        <button class="btn-secondary">
            <i class="fas fa-download"></i>
            Exportar
        </button>
        <button class="btn-secondary">
            <i class="fas fa-filter"></i>
            Filtrar
        </button>
    </div>
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Buscar por código..." id="searchInput" onkeyup="searchSpaces()">
    </div>
</div>

<!-- Tarjetas estadísticas -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Total Espacios</span>
            <div class="stat-icon">
                <i class="fas fa-layer-group"></i>
            </div>
        </div>
        <div class="stat-value"><?php echo htmlspecialchars($totalEspacios); ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Disponibles</span>
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-value"><?php echo htmlspecialchars($espaciosDisponibles->total); ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Ocupados</span>
            <div class="stat-icon">
                <i class="fas fa-car"></i>
            </div>
        </div>
        <div class="stat-value"><?php echo htmlspecialchars($espaciosOcupados->total); ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Reservados</span>
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>
        <div class="stat-value"><?php echo htmlspecialchars($espaciosReservados->total); ?></div>
    </div>
</div>

<!-- Tabla de espacios -->
<div class="table-container">
    <div class="table-header">
        <h2>
            <i class="fas fa-list"></i>
            Lista de Espacios
        </h2>
        <div class="table-filters">
            <select class="filter-select" onchange="filterByStatus(this.value)">
                <option value="all">Todos los estados</option>
                <option value="disponible">Disponibles</option>
                <option value="ocupado">Ocupados</option>
                <option value="reservado">Reservados</option>
            </select>
            <select class="filter-select" onchange="filterByVehicle(this.value)">
                <option value="all">Todos los tipos</option>
                <option value="auto">Automóvil</option>
                <option value="camioneta">Camioneta</option>
                <option value="bici">Bicicleta</option>
                <option value="electrico">Eléctrico</option>
                <option value="furgoneta">Furgoneta</option>
                <option value="motocicleta">Motocicleta</option>
                <option value="bicicleta">Bicicleta</option>
                <option value="camion">Camión</option>
                <option value="bus">Bus</option>
            </select>
        </div>
    </div>

    <div class="table-wrapper">
        <table id="spacesTable">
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
                    <th>Código</th>
                    <th>Tipo de Vehículo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (!empty($espacios)): ?>
                    <?php foreach ($espacios as $item):
                        $tipo = $item->tipo_vehiculo;
                        $vehicleClass = "v-automovil"; // Default

                        // Mapeo exacto según SQL
                        if ($tipo == 'Automóvil' || $tipo == 'Automovil') {
                            $vehicleClass = "v-automovil";
                        } elseif ($tipo == 'Motocicleta' || $tipo == 'Moto') {
                            $vehicleClass = "v-motocicleta";
                        } elseif ($tipo == 'Camioneta') {
                            $vehicleClass = "v-camioneta";
                        } elseif ($tipo == 'Camión' || $tipo == 'Camion') {
                            $vehicleClass = "v-camion";
                        } elseif ($tipo == 'Bus') {
                            $vehicleClass = "v-bus";
                        } elseif ($tipo == 'Furgoneta') {
                            $vehicleClass = "v-furgoneta";
                        } elseif ($tipo == 'Minivan') {
                            $vehicleClass = "v-minivan";
                        } elseif ($tipo == 'Vehículo eléctrico' || $tipo == 'Electrico') {
                            $vehicleClass = "v-electrico";
                        } elseif ($tipo == 'Bicicleta eléctrica' || $tipo == 'Bicicleta') {
                            $vehicleClass = "v-bici-electrica";
                        } elseif ($tipo == 'Tricimoto') {
                            $vehicleClass = "v-tricimoto";
                        } elseif (strpos($tipo, 'Maquinaria') !== false || strpos($tipo, 'maquinaria') !== false) {
                            $vehicleClass = "v-maquinaria";
                        }

                        // Lógica para badge de estado
                        $estado = $item->estado;
                        $statusClass = "status-libre"; // Default
                        if ($estado == 'Ocupado' || $estado == 'ocupado') {
                            $statusClass = "status-ocupado";
                        } elseif ($estado == 'Reservado' || $estado == 'reservado') {
                            $statusClass = "status-reservado";
                        } elseif ($estado == 'Libre' || $estado == 'libre' || $estado == 'Disponible' || $estado == 'disponible') {
                            $statusClass = "status-libre";
                        }
                    ?>
                        <tr>
                            <td><strong style="color: #00ff9d;"><?php echo htmlspecialchars($item->codigo); ?></strong></td>
                            <td><span class="vehicle-badge <?php echo $vehicleClass; ?>"><?php echo htmlspecialchars($item->tipo_vehiculo); ?></span></td>
                            <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars(ucfirst($item->estado)); ?></span></td>
                            <td>
                                <div class="action-buttons-cell">
                                    <a href="editar_espacio.php?id_espacio=<?php echo urlencode(Crypto::encrypt($item->id_espacio)); ?>" type="button" class="action-btn edit-btn">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="../controladores/eliminar_espacio.php" method="post">
                                        <input type="hidden" name="id_espacio" value="<?php echo htmlspecialchars($item->id_espacio); ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <button type="submit" class="action-btn delete-btn">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 50px 20px;">
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 15px; color: #94a3b8;">
                                <i class="fas fa-parking" style="font-size: 48px; color: rgba(0, 255, 157, 0.3);"></i>
                                <p style="font-size: 18px; font-weight: 600; color: #cbd5e1;">No hay espacios registrados</p>
                                <p style="font-size: 14px;">Aún no se han agregado espacios al sistema. Haz clic en <strong style="color: #00ff9d;">Nuevo Espacio</strong> para comenzar.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="pagination">
        <span class="pagination-info">
            Mostrando <?php echo $desde; ?>-<?php echo $hasta; ?> de <?php echo $totalEspacios; ?> espacios
        </span>

        <?php
        // Construir URL base conservando otros parámetros GET
        $urlBase = '?' . http_build_query(array_merge($_GET, ['page' => '__PAGE__']));
        ?>

        <!-- Botón anterior -->
        <?php if ($page > 1): ?>
            <a href="<?php echo str_replace('__PAGE__', $page - 1, $urlBase); ?>" class="pagination-btn" title="Anterior">
                <i class="fas fa-chevron-left"></i>
            </a>
        <?php else: ?>
            <span class="pagination-btn" style="opacity:0.3;cursor:not-allowed;">
                <i class="fas fa-chevron-left"></i>
            </span>
        <?php endif; ?>

        <!-- Números de página con elipsis -->
        <?php
        $rango  = 2;
        $inicio = max(1, $page - $rango);
        $fin    = min($totalPages, $page + $rango);

        if ($inicio > 1): ?>
            <a href="<?php echo str_replace('__PAGE__', 1, $urlBase); ?>" class="pagination-btn">1</a>
            <?php if ($inicio > 2): ?><span class="pagination-info">…</span><?php endif; ?>
        <?php endif; ?>

        <?php for ($i = $inicio; $i <= $fin; $i++): ?>
            <a href="<?php echo str_replace('__PAGE__', $i, $urlBase); ?>"
                class="pagination-btn <?php echo ($i == $page) ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($fin < $totalPages): ?>
            <?php if ($fin < $totalPages - 1): ?><span class="pagination-info">…</span><?php endif; ?>
            <a href="<?php echo str_replace('__PAGE__', $totalPages, $urlBase); ?>" class="pagination-btn"><?php echo $totalPages; ?></a>
        <?php endif; ?>

        <!-- Botón siguiente -->
        <?php if ($page < $totalPages): ?>
            <a href="<?php echo str_replace('__PAGE__', $page + 1, $urlBase); ?>" class="pagination-btn" title="Siguiente">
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
    function searchSpaces() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#tableBody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    }

    // Filtro por estado sobre las filas visibles del DOM
    function filterByStatus(status) {
        const rows = document.querySelectorAll('#tableBody tr');
        rows.forEach(row => {
            if (status === 'all') {
                row.style.display = '';
            } else {
                // La celda de estado es la 3ª columna (índice 2)
                const cellText = row.cells[2] ? row.cells[2].innerText.toLowerCase() : '';
                row.style.display = cellText.includes(status.toLowerCase()) ? '' : 'none';
            }
        });
    }

    // Filtro por tipo de vehículo sobre las filas visibles del DOM
    function filterByVehicle(vehicleType) {
        const rows = document.querySelectorAll('#tableBody tr');
        rows.forEach(row => {
            if (vehicleType === 'all') {
                row.style.display = '';
            } else {
                // La celda de vehículo es la 2ª columna (índice 1)
                const cellText = row.cells[1] ? row.cells[1].innerText.toLowerCase() : '';
                // Mapeo simple para que coincida con el texto del badge
                const typeMap = {
                    'auto': 'automóvil',
                    'bici': 'bicicleta',
                    'electrico': 'eléctrico'
                };
                const searchFor = typeMap[vehicleType] || vehicleType;
                row.style.display = cellText.includes(searchFor.toLowerCase()) ? '' : 'none';
            }
        });
    }
</script>
<?php include '../templates/footer.php'; ?>