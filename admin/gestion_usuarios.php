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
$id_usuario_logueado = $_SESSION['id_usuario']; // obtener el id del usuario logueado

require_once '../modelos/UsuarioModelo.php';
$usuarioModelo = new UsuarioModelo();

/*
 * =====================================================================
 *  PAGINACIÓN — Cómo funciona paso a paso
 * =====================================================================
 *
 *  1. $limit
 *     Cuántos registros queremos mostrar por página.
 *     Aquí usamos 10.
 *
 *  2. $page
 *     Se obtiene del parámetro GET "page" de la URL.
 *     Ejemplo: gestion_usuarios.php?page=2  →  $page = 2
 *     Si no viene en la URL, se usa la página 1 por defecto.
 *     max(1, ...) evita valores inválidos como page=0 o page=-5.
 *
 *  3. $totalUsuarios
 *     Llamamos a obtenerTotalUsuarios() del modelo, que hace un COUNT(*)
 *     en la BD para saber cuántos usuarios existen en total.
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
 *  7. $usuarios
 *     Llamamos al modelo con $limit y $offset para traer SOLO la data
 *     de la página actual.
 *
 *  8. $desde / $hasta
 *     Números para el texto "Mostrando X-Y de Z usuarios".
 * =====================================================================
 */
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$totalUsuariosObj = $usuarioModelo->obtenerTotalUsuarios();
$totalUsuarios = (int)$totalUsuariosObj->total;
$totalPages = max(1, (int)ceil($totalUsuarios / $limit));
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

$usuarios = $usuarioModelo->obtenerUsuarios($limit, $offset);
$desde = $totalUsuarios === 0 ? 0 : $offset + 1;
$hasta = min($offset + $limit, $totalUsuarios);

$totalUsuariosAdmin = $usuarioModelo->obtenerTotalUsuariosAdmin(); // obtener el total de usuarios admin
$totalUsuariosOperador = $usuarioModelo->obtenerTotalUsuariosOperador(); // obtener el total de usuarios operador

include '../templates/header.php';
?>
<style>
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
        grid-template-columns: repeat(3, 1fr);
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

    /* Tabla de usuarios */
    .table-container {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 25px;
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
        border-bottom: 2px solid rgba(0, 255, 157, 0.3);
    }

    td {
        padding: 15px 10px;
        color: white;
        font-size: 14px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    tr:hover {
        background: rgba(0, 255, 157, 0.05);
    }

    .user-avatar {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        font-weight: 700;
        font-size: 14px;
    }

    .user-info-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-details h4 {
        color: white;
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .user-details span {
        color: #94a3b8;
        font-size: 12px;
    }

    .role-badge {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }

    .role-admin {
        background: rgba(0, 255, 157, 0.2);
        color: #00ff9d;
        border: 1px solid rgba(0, 255, 157, 0.3);
    }

    .role-operator {
        background: rgba(0, 184, 255, 0.2);
        color: #00b8ff;
        border: 1px solid rgba(0, 184, 255, 0.3);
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
    }

    .delete-btn {
        background: rgba(255, 77, 77, 0.1);
        color: #ff4d4d;
        border: 1px solid rgba(255, 77, 77, 0.3);
    }

    .delete-btn:hover {
        background: rgba(255, 77, 77, 0.3);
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

    /* Responsive */
    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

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
    }
</style>
<!-- Barra de acciones -->
<div class="action-bar">
    <div class="action-buttons">
        <a href="../admin/agregar_usuario.php" type="button" class="btn-primary">
            <i class="fas fa-user-plus"></i>
            Nuevo Usuario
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
        <input type="text" placeholder="Buscar usuario..." id="searchInput" onkeyup="searchUsers()">
    </div>
</div>

<!-- Estadísticas rápidas -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo htmlspecialchars($totalUsuarios); ?></h3>
            <p>Total usuarios</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-user-tie"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo htmlspecialchars($totalUsuariosAdmin->total); ?></h3>
            <p>Administradores</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-user-cog"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo htmlspecialchars($totalUsuariosOperador->total); ?></h3>
            <p>Operadores</p>
        </div>
    </div>
</div>

<!-- Tabla de usuarios -->
<div class="table-container">
    <div class="table-header">
        <h2>
            <i class="fas fa-list"></i>
            Lista de Usuarios
        </h2>
        <div class="table-filters">
            <select class="filter-select" onchange="filterByRole(this.value)">
                <option value="all">Todos los roles</option>
                <option value="admin">Administradores</option>
                <option value="operator">Operadores</option>
                <option value="client">Clientes</option>
            </select>
            <select class="filter-select">
                <option value="10">10 por página</option>
                <option value="25">25 por página</option>
                <option value="50">50 por página</option>
            </select>
        </div>
    </div>

    <div class="table-wrapper">
        <table id="usersTable">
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
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (!empty($usuarios)) { ?>
                    <?php foreach ($usuarios as $item) { ?>
                        <tr>
                            <td>USER-<?php echo htmlspecialchars($item->id_usuario); ?></td>
                            <td>
                                <div class="user-info-cell">
                                    <div class="user-avatar" style="background: linear-gradient(135deg, #00ff9d, #00b8ff);">
                                        <?php echo htmlspecialchars(substr($item->nombre, 0, 2)); ?>
                                    </div>
                                    <div class="user-details">
                                        <h4><?php echo htmlspecialchars($item->nombre); ?></h4>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($item->email); ?></td>
                            <td>
                                <?php if ($item->rol == 'admin') { ?>
                                    <span class="role-badge role-admin"><?php echo htmlspecialchars(ucfirst($item->rol)); ?></span>
                                <?php } elseif ($item->rol == 'operador') { ?>
                                    <span class="role-badge role-operator"><?php echo htmlspecialchars(ucfirst($item->rol)); ?></span>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="action-buttons-cell">
                                    <a href="editar_usuario.php?id_usuario=<?php echo urlencode(Crypto::encrypt($item->id_usuario)); ?>" type="button" class="action-btn edit-btn" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($item->id_usuario != $id_usuario_logueado) { ?>
                                        <form method="post" action="../controladores/eliminarUsuarioControlador.php">
                                            <input type="hidden" name="id_usuario" value="<?php echo $item->id_usuario; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <button type="submit" class="action-btn delete-btn" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5">
                            <div style="text-align: center; padding: 50px 0; color: #94a3b8;">
                                <i class="fas fa-users-slash" style="font-size: 48px; margin-bottom: 15px; display: block; background: linear-gradient(135deg, #00ff9d, #00b8ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                                <h3 style="color: white; font-size: 18px; margin-bottom: 10px;">No se encontraron usuarios</h3>
                                <p style="font-size: 14px;">Actualmente no hay registros de usuarios para mostrar.</p>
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
            Mostrando <?php echo $desde; ?>-<?php echo $hasta; ?> de <?php echo $totalUsuarios; ?> usuarios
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
    function searchUsers() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#tableBody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    }

    // Filtro por rol sobre las filas visibles del DOM
    function filterByRole(role) {
        const rows = document.querySelectorAll('#tableBody tr');
        rows.forEach(row => {
            if (role === 'all') {
                row.style.display = '';
            } else {
                const roleMap = {
                    'admin': 'admin',
                    'operator': 'operador',
                    'client': 'cliente'
                };
                // La celda de rol es la 4ª columna (índice 3)
                const cellText = row.cells[3] ? row.cells[3].innerText.toLowerCase() : '';
                row.style.display = cellText.includes(roleMap[role] || role) ? '' : 'none';
            }
        });
    }
</script>
</body>

</html>

<?php include '../templates/footer.php'; ?>