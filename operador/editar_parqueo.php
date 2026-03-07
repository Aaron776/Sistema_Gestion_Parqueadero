<?php
require_once '../modelos/VehiculosModelo.php';
require_once '../modelos/EspaciosModelo.php';
require_once '../modelos/ParqueosModelo.php';
require_once '../helpers/Crypto.php';
require_once '../autorizacion/auth.php';

// Verificar que tenga rol de operador
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'operador') {
    header("Location: ../acceso_denegado.php");
    exit();
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id_parqueo = Crypto::decrypt($_GET['id_parqueo']);
if (!$id_parqueo || !is_numeric($id_parqueo) || $id_parqueo <= 0) {
    header("Location: gestion_entradas_vehiculos.php");
    exit();
}

$id_operador = $_SESSION['id_usuario']; // obtengo el id del usaurio operador que esta logueado actualmente

$parqueoModelo = new ParqueosModelo();
$vehiculosModelo = new VehiculosModelo();
$espaciosModelo = new EspaciosModelo();

// Obtener los datos actuales del parqueo para pre-cargar el formulario
$datosParqueo = $parqueoModelo->obtenerDatosParqueoPorIdYOperador($id_parqueo, $id_operador);

if (!$datosParqueo) {
    header("Location: gestion_entradas_vehiculos.php");
    exit();
}

// Obtener listados para los select
$vehiculos = $vehiculosModelo->obtenerListadoVehiculos();
$espacios = $espaciosModelo->obtenerEspaciosParaEditar($datosParqueo->espacio_id);

include '../templates/header.php';
?>

<style>
    /* Estilos ajustados para integración con Dashboard */
    .form-container {
        max-width: 600px;
        width: 100%;
        margin: 20px auto 40px;
        /* Reducido para que no baje tanto */
        position: relative;
        z-index: 10;
        animation: scaleIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes scaleIn {
        from {
            transform: scale(0.95) translateY(20px);
            opacity: 0;
        }

        to {
            transform: scale(1) translateY(0);
            opacity: 1;
        }
    }

    .form-card {
        background: rgba(255, 255, 255, 0.03);
        /* Más sutil para dashboard */
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 184, 0, 0.2);
        /* Color ámbar para edición */
        border-radius: 35px;
        padding: 40px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        position: relative;
        overflow: hidden;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 184, 0, 0.05), transparent 70%);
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

    .form-header {
        text-align: center;
        margin-bottom: 35px;
        position: relative;
        z-index: 2;
    }

    .back-link {
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        margin-bottom: 25px;
    }

    .back-link:hover {
        color: #ffb800;
        transform: translateX(-5px);
    }

    .edit-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #ffb800, #ff8a00);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 30px;
        color: #1e293b;
        box-shadow: 0 10px 20px rgba(255, 184, 0, 0.3);
        animation: pulse-edit 2s infinite;
    }

    @keyframes pulse-edit {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 10px 20px rgba(255, 184, 0, 0.3);
        }

        50% {
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(255, 184, 0, 0.5);
        }
    }

    .form-header h1 {
        font-size: 26px;
        font-weight: 800;
        background: linear-gradient(135deg, #ffb800, #ff8a00);
        -webkit-background-clip: text;
        background-clip: text;
        /* Corregido advertencia de lint */
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .form-header p {
        color: #94a3b8;
        font-size: 15px;
    }

    .form-group {
        margin-bottom: 25px;
        position: relative;
        z-index: 2;
    }

    .form-group label {
        display: block;
        color: white;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group label i {
        color: #ffb800;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper i.input-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #ffb800;
        font-size: 18px;
        z-index: 1;
    }

    .input-wrapper select,
    .input-wrapper input {
        width: 100%;
        padding: 16px 20px 16px 55px;
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-radius: 18px;
        font-size: 15px;
        color: white;
        font-family: inherit;
        transition: all 0.3s ease;
    }

    .input-wrapper select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ffb800' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 20px center;
        background-size: 16px;
    }

    .input-wrapper select option {
        background-color: #1e293b;
        /* Fondo oscuro para legibilidad */
        color: white;
    }

    .input-wrapper input[type="datetime-local"] {
        color-scheme: dark;
    }

    .input-wrapper select:focus,
    .input-wrapper input:focus {
        outline: none;
        border-color: #ffb800;
        background: rgba(255, 184, 0, 0.03);
        box-shadow: 0 0 20px rgba(255, 184, 0, 0.1);
    }

    .entry-summary {
        background: rgba(255, 184, 0, 0.05);
        border: 1px solid rgba(255, 184, 0, 0.1);
        border-radius: 20px;
        padding: 20px;
        margin: 30px 0;
        position: relative;
        z-index: 2;
    }

    .summary-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #ffb800;
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .summary-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .summary-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .summary-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .summary-value {
        color: white;
        font-weight: 600;
        font-size: 15px;
    }

    .form-buttons {
        display: flex;
        gap: 15px;
        margin-top: 35px;
        position: relative;
        z-index: 2;
    }

    .btn {
        flex: 1;
        padding: 16px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, #ffb800, #ff8a00);
        color: #1e293b;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255, 184, 0, 0.3);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.05);
        color: #94a3b8;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-secondary:hover {
        background: rgba(255, 77, 77, 0.1);
        border-color: #ff4d4d;
        color: #ff4d4d;
    }

    @media (max-width: 600px) {
        .form-card {
            padding: 30px 20px;
        }

        .summary-details {
            grid-template-columns: 1fr;
        }

        .form-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="entry-bg">
    <div class="entry-line" style="bottom: 100px; animation-delay: 1s;"></div>
    <div class="entry-line" style="bottom: 300px; animation-delay: 2s;"></div>
</div>

<div class="form-container">
    <div class="form-card">
        <div class="form-header">
            <a href="gestion_entradas_vehiculos.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
            <div class="edit-icon"><i class="fas fa-edit"></i></div>
            <h1>Editar Parqueo</h1>
            <p>Modifica los datos del registro #<?php echo htmlspecialchars($id_parqueo); ?></p>
        </div>

        <form action="../controladores/editarParqueoControlador.php" method="POST">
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
            <input type="hidden" name="id_parqueo" value="<?php echo $id_parqueo; ?>">
            <input type="hidden" name="id_operador" value="<?php echo $id_operador; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <div class="form-group">
                <label><i class="fas fa-car"></i> Vehículo</label>
                <div class="input-wrapper">
                    <i class="fas fa-car input-icon"></i>
                    <select name="id_vehiculo" required id="vehicle">
                        <option value="" disabled>Seleccionar vehículo</option>
                        <?php foreach ($vehiculos as $item): ?>
                            <option value="<?php echo $item->id_vehiculo; ?>" <?php echo ($item->id_vehiculo == $datosParqueo->vehiculo_id) ? 'selected' : ''; ?>>
                                <?php echo ucfirst($item->marca) . ' - ' . ucfirst($item->tipo_vehiculo) . ' - ' . strtoupper($item->placa); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-parking"></i> Espacio de Parqueo</label>
                <div class="input-wrapper">
                    <i class="fas fa-map-marker-alt input-icon"></i>
                    <select name="id_espacio" required id="space">
                        <option value="" disabled>Seleccionar espacio</option>
                        <?php foreach ($espacios as $item): ?>
                            <option value="<?php echo $item->id_espacio; ?>" <?php echo ($item->id_espacio == $datosParqueo->espacio_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($item->codigo); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-clock"></i> Fecha y Hora de Entrada</label>
                <div class="input-wrapper">
                    <i class="fas fa-calendar-alt input-icon"></i>
                    <input type="datetime-local" name="hora_entrada" required id="entry_time" value="<?php echo date('Y-m-d\TH:i', strtotime($datosParqueo->hora_entrada)); ?>">
                </div>
            </div>

            <div class="entry-summary">
                <div class="summary-title"><i class="fas fa-info-circle"></i> Resumen de Edición</div>
                <div class="summary-details">
                    <div class="summary-item">
                        <span class="summary-label">Vehículo</span>
                        <span class="summary-value" id="sum-vehicle"><?php echo ucfirst($datosParqueo->marca) . " (" . strtoupper($datosParqueo->placa) . ")"; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Espacio</span>
                        <span class="summary-value" id="sum-space"><?php echo htmlspecialchars($datosParqueo->codigo_espacio); ?></span>
                    </div>
                </div>
            </div>

            <div class="form-buttons">
                <button type="button" class="btn btn-secondary" onclick="window.location.href='gestion_entradas_vehiculos.php'">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const vehicleSelect = document.getElementById('vehicle');
        const spaceSelect = document.getElementById('space');
        const sumVehicle = document.getElementById('sum-vehicle');
        const sumSpace = document.getElementById('sum-space');

        const updateSummary = () => {
            sumVehicle.textContent = vehicleSelect.options[vehicleSelect.selectedIndex]?.text || 'No seleccionado';
            sumSpace.textContent = spaceSelect.options[spaceSelect.selectedIndex]?.text || 'No seleccionado';
        };

        vehicleSelect.addEventListener('change', updateSummary);
        spaceSelect.addEventListener('change', updateSummary);

        // Inicializar resumen
        updateSummary();
    });
</script>

<?php include '../templates/footer.php'; ?>