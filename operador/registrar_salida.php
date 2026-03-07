<?php
require_once '../autorizacion/auth.php';
require_once '../modelos/ParqueosModelo.php';
require_once '../modelos/VehiculosModelo.php';
require_once '../modelos/EspaciosModelo.php';
require_once '../helpers/Crypto.php';

// Verificar que tenga rol de operador
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'operador') {
    header("Location: ../acceso_denegado.php");
    exit();
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id_operador    = $_SESSION['id_usuario']; // otengo el id del usaurio operador logueado
$id_parqueo_enc = $_GET['id_parqueo']; // version encriptada para redireccion
$id_parqueo     = Crypto::decrypt($_GET['id_parqueo']);

if (!$id_parqueo || !is_numeric($id_parqueo)) {
    header("Location: gestion_entradas_vehiculos.php");
    exit();
}

$parqueoModelo = new ParqueosModelo();
$datosParqueo  = $parqueoModelo->obtenerDatosParqueoPorIdYOperador($id_parqueo, $id_operador);

if (!$datosParqueo) {
    header("Location: gestion_entradas_vehiculos.php");
    exit();
}

// Obtener datos para el resumen visual
$vehiculosModelo = new VehiculosModelo();
$vehiculo        = $vehiculosModelo->obtenerVehiculoPorId($datosParqueo->vehiculo_id);

$espaciosModelo  = new EspaciosModelo();
$espacio         = $espaciosModelo->obtenerEspacioPorId($datosParqueo->espacio_id);

include '../templates/header.php';
?>

<style>
    /* Estilos Premium para Registro de Salida (Tema Púrpura/Índigo) */
    .form-container {
        max-width: 600px;
        width: 100%;
        margin: 20px auto 40px;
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
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(99, 102, 241, 0.2);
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
        background: radial-gradient(circle, rgba(99, 102, 241, 0.05), transparent 70%);
        animation: rotate 25s linear infinite;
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
        position: relative;
        /* Asegura que esté por encima */
        z-index: 5;
    }

    .back-link:hover {
        color: #6366f1;
        transform: translateX(-5px);
    }

    .exit-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 30px;
        color: white;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
    }

    .form-header h1 {
        font-size: 26px;
        font-weight: 800;
        background: linear-gradient(135deg, #a5b4fc, #6366f1);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .form-header p {
        color: #94a3b8;
        font-size: 15px;
    }

    .info-parqueo {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 30px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        flex-direction: column;
        gap: 12px;
        position: relative;
        z-index: 2;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .info-label {
        color: #94a3b8;
        font-size: 13px;
        font-weight: 600;
    }

    .info-value {
        color: white;
        font-size: 14px;
        font-weight: 700;
    }

    .info-badge {
        padding: 4px 12px;
        border-radius: 10px;
        font-size: 12px;
        background: rgba(99, 102, 241, 0.1);
        color: #a5b4fc;
        border: 1px solid rgba(99, 102, 241, 0.2);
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
        color: #6366f1;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper i.input-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #6366f1;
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

    .input-wrapper select option {
        background-color: #1e293b;
        color: white;
    }

    .input-wrapper select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236366f1' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 20px center;
        background-size: 16px;
    }

    .input-wrapper input[type="datetime-local"] {
        color-scheme: dark;
    }

    .input-wrapper select:focus,
    .input-wrapper input:focus {
        outline: none;
        border-color: #6366f1;
        background: rgba(99, 102, 241, 0.03);
        box-shadow: 0 0 20px rgba(99, 102, 241, 0.1);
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
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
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

        .form-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="form-container">
    <div class="form-card">
        <a href="gestion_entradas_vehiculos.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Volver a Entradas
        </a>
        <div class="form-header">
            <div class="exit-icon">
                <i class="fas fa-sign-out-alt"></i>
            </div>
            <h1>Finalizar Parqueo</h1>
            <p>Registra la salida del vehículo del establecimiento</p>
        </div>

        <div class="info-parqueo">
            <div class="info-item">
                <span class="info-label"><i class="fas fa-car" style="margin-right:6px;"></i>Vehículo</span>
                <span class="info-value"><?php echo $vehiculo ? htmlspecialchars(ucfirst($vehiculo->marca) . ' — ' . strtoupper($vehiculo->placa)) : 'N/D'; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fas fa-tag" style="margin-right:6px;"></i>Tipo</span>
                <span class="info-badge"><?php echo $vehiculo ? htmlspecialchars($vehiculo->tipo_vehiculo) : 'N/D'; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fas fa-parking" style="margin-right:6px;"></i>Espacio</span>
                <span class="info-badge"><?php echo $espacio ? htmlspecialchars($espacio->codigo) : $datosParqueo->espacio_id; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fas fa-clock" style="margin-right:6px;"></i>Entrada</span>
                <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($datosParqueo->hora_entrada)); ?></span>
            </div>
        </div>

        <form action="../controladores/registroSalidaVehiculoControlador.php" method="POST">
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
            <input type="hidden" name="id_parqueo_enc" value="<?php echo htmlspecialchars($id_parqueo_enc); ?>">
            <input type="hidden" name="id_operador" value="<?php echo $id_operador; ?>">
            <input type="hidden" name="id_espacio" value="<?php echo $datosParqueo->espacio_id; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="hora_entrada" value="<?php echo $datosParqueo->hora_entrada; ?>">

            <div class="form-group">
                <label><i class="fas fa-clock"></i> Fecha y Hora de Salida</label>
                <div class="input-wrapper">
                    <i class="fas fa-calendar-alt input-icon"></i>
                    <input type="datetime-local" name="hora_salida" required
                        value="<?php echo date('Y-m-d\TH:i'); ?>">
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-tasks"></i> Nuevo Estado</label>
                <div class="input-wrapper">
                    <i class="fas fa-check-circle input-icon"></i>
                    <select name="estado" required>
                        <option value="">Seleccione un estado</option>
                        <option value="finalizado">Finalizado</option>
                    </select>
                </div>
            </div>

            <div class="form-buttons">
                <button type="button" class="btn btn-secondary" onclick="window.location.href='gestion_entradas_vehiculos.php'">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check-double"></i> Registrar Salida
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../templates/footer.php'; ?>