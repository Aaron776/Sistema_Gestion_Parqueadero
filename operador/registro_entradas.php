<?php
require_once '../autorizacion/auth.php';
require_once '../modelos/VehiculosModelo.php';
require_once '../modelos/EspaciosModelo.php';

// Verificar que tenga rol de operador
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'operador') {
    header("Location: ../acceso_denegado.php"); // si no lo mandamos al acceso denegado
    exit();
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id_operador = $_SESSION['id_usuario']; // Obtener id del operador

// Crear instancia del modelo
$vehiculosModelo = new VehiculosModelo();
$vehiculos = $vehiculosModelo->obtenerListadoVehiculos(); // Obtener listado de vehiculos
$espaciosModelo = new EspaciosModelo();
$espacios = $espaciosModelo->obtenerEspaciosLibres(); // Obtener listado de espacios libres

include '../templates/header.php';
?>

<style>
    /* Fondo con efecto de entrada */
    .entry-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
    }

    .entry-line {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #00ff9d, transparent);
        animation: entryMove 3s linear infinite;
    }

    .entry-line:nth-child(2) {
        bottom: 100px;
        animation-delay: 1s;
    }

    .entry-line:nth-child(3) {
        bottom: 200px;
        animation-delay: 2s;
    }

    .entry-line:nth-child(4) {
        bottom: 300px;
        animation-delay: 3s;
    }

    @keyframes entryMove {
        0% {
            transform: translateX(-100%) scaleX(0.5);
            opacity: 0;
        }

        50% {
            transform: translateX(0) scaleX(1);
            opacity: 0.5;
        }

        100% {
            transform: translateX(100%) scaleX(0.5);
            opacity: 0;
        }
    }

    /* Partículas */
    .particles {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
    }

    .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(0, 255, 157, 0.2);
        border-radius: 50%;
        animation: float 15s infinite;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0) translateX(0);
        }

        25% {
            transform: translateY(-100px) translateX(50px);
        }

        50% {
            transform: translateY(-50px) translateX(100px);
        }

        75% {
            transform: translateY(50px) translateX(50px);
        }
    }

    /* Contenedor principal centrado */
    .form-container {
        max-width: 550px;
        width: 100%;
        margin: 20px auto 40px;
        position: relative;
        z-index: 10;
        animation: scaleIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes scaleIn {
        from {
            transform: scale(0.8) translateY(50px);
            opacity: 0;
        }

        to {
            transform: scale(1) translateY(0);
            opacity: 1;
        }
    }

    /* Tarjeta principal */
    .form-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(0, 255, 157, 0.2);
        border-radius: 40px;
        padding: 40px;
        box-shadow: 0 25px 50px -12px rgba(0, 255, 157, 0.25);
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
        background: radial-gradient(circle, rgba(0, 255, 157, 0.05), transparent 70%);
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

    /* Header */
    .form-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
        z-index: 2;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
        padding: 8px 16px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        margin-bottom: 25px;
        position: relative;
        z-index: 10;
    }

    .back-link:hover {
        color: #00ff9d;
        background: rgba(0, 255, 157, 0.05);
        border-color: rgba(0, 255, 157, 0.2);
        transform: translateY(-2px);
    }

    .entry-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 32px;
        color: #0f172a;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 0 20px rgba(0, 255, 157, 0.3);
        }

        50% {
            transform: scale(1.05);
            box-shadow: 0 0 40px rgba(0, 255, 157, 0.6);
        }
    }

    .form-header h1 {
        font-size: 28px;
        font-weight: 800;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 8px;
    }

    .form-header p {
        color: #94a3b8;
        font-size: 16px;
    }

    /* Formulario */
    .form-content {
        position: relative;
        z-index: 2;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        color: white;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group label i {
        color: #00ff9d;
        margin-right: 8px;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper i.input-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #00ff9d;
        font-size: 18px;
        transition: all 0.3s ease;
        z-index: 1;
    }

    .input-wrapper select,
    .input-wrapper input {
        width: 100%;
        padding: 18px 20px 18px 55px;
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        font-size: 16px;
        color: white;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s ease;
        appearance: none;
    }

    .input-wrapper select {
        cursor: pointer;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2300ff9d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 20px center;
        background-size: 16px;
    }

    .input-wrapper select option {
        background: #1e293b;
        color: white;
        padding: 10px;
    }

    .input-wrapper input[type="time"] {
        color-scheme: dark;
    }

    .input-wrapper input[type="time"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        opacity: 0.5;
        cursor: pointer;
    }

    .input-wrapper input[type="time"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }

    .input-wrapper select:focus,
    .input-wrapper input:focus {
        outline: none;
        border-color: #00ff9d;
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 0 30px rgba(0, 255, 157, 0.2);
    }

    .input-wrapper select:focus+i.input-icon,
    .input-wrapper input:focus+i.input-icon {
        transform: translateY(-50%) scale(1.1);
    }

    /* Campos de tiempo en línea */
    .time-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    /* Resumen de la entrada */
    .entry-summary {
        margin: 25px 0;
        padding: 20px;
        background: rgba(0, 255, 157, 0.05);
        border-radius: 20px;
        border: 1px solid rgba(0, 255, 157, 0.2);
    }

    .summary-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: white;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .summary-title i {
        color: #00ff9d;
    }

    .summary-details {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .summary-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .summary-label {
        color: #94a3b8;
        font-size: 12px;
    }

    .summary-value {
        color: white;
        font-size: 16px;
        font-weight: 600;
    }

    .summary-value i {
        color: #00ff9d;
        margin-right: 5px;
    }

    /* Botones */
    .form-buttons {
        display: flex;
        gap: 15px;
        margin-top: 40px;
        position: relative;
        z-index: 2;
    }

    .btn {
        flex: 1;
        padding: 18px;
        border-radius: 30px;
        font-size: 16px;
        font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .btn-primary {
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0, 255, 157, 0.4);
    }

    .btn-primary:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.1);
        color: white;
    }

    .btn-secondary:hover {
        border-color: #ff4d4d;
        color: #ff4d4d;
        transform: translateY(-3px);
    }

    .btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Mensaje de éxito */
    .success-message {
        display: none;
        text-align: center;
        padding: 40px;
    }

    .success-message.show {
        display: block;
        animation: fadeIn 0.5s ease;
    }

    .success-icon {
        width: 100px;
        height: 100px;
        background: rgba(0, 255, 157, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        font-size: 50px;
        color: #00ff9d;
        border: 2px solid #00ff9d;
        animation: successPulse 2s infinite;
    }

    @keyframes successPulse {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 0 20px rgba(0, 255, 157, 0.3);
        }

        50% {
            transform: scale(1.1);
            box-shadow: 0 0 40px rgba(0, 255, 157, 0.6);
        }
    }

    .success-message h2 {
        color: white;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .success-message p {
        color: #94a3b8;
        font-size: 16px;
        margin-bottom: 30px;
    }

    /* Responsive */
    @media (max-width: 600px) {
        .form-card {
            padding: 30px 20px;
        }

        .back-link {
            width: 100%;
            justify-content: center;
        }

        .time-row {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .summary-details {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .form-buttons {
            flex-direction: column;
        }
    }
</style>

<!-- Líneas de entrada -->
<div class="entry-bg">
    <div class="entry-line"></div>
    <div class="entry-line"></div>
    <div class="entry-line"></div>
    <div class="entry-line"></div>
</div>

<!-- Partículas -->
<div class="particles">
    <div class="particle" style="top: 20%; left: 10%; animation-duration: 8s;"></div>
    <div class="particle" style="top: 60%; left: 80%; animation-duration: 12s;"></div>
    <div class="particle" style="top: 40%; left: 30%; animation-duration: 10s;"></div>
    <div class="particle" style="top: 70%; left: 20%; animation-duration: 15s;"></div>
</div>
<div class="form-container">
    <div class="form-card">
        <a href="gestion_entradas_vehiculos.php" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Volver a la Gestión de Entradas
        </a>
        <div class="form-header">
            <div class="entry-icon">
                <i class="fas fa-sign-in-alt"></i>
            </div>
            <h1>Registrar Entrada</h1>
            <p>Ingresa los datos del vehículo que ingresa</p>
        </div>

        <!-- Formulario -->
        <div class="form-content" id="formContent">
            <form id="entryForm" action="../controladores/registrarEntradaVehiculoControlador.php" method="POST">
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
                <input type="hidden" name="id_operador" value="<?php echo $id_operador; ?>">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="form-group">
                    <label>
                        <i class="fas fa-car"></i>
                        Vehículo
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-car input-icon"></i>
                        <select id="vehicle" name="id_vehiculo" required>
                            <option value="" disabled selected>Seleccionar vehículo</option>
                            <?php foreach ($vehiculos as $item): ?>
                                <option value="<?php echo $item->id_vehiculo; ?>"><?php echo ucfirst($item->marca) . ' - ' . ucfirst($item->tipo_vehiculo) . ' - ' . strtoupper($item->placa); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Espacio (Select) -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-parking"></i>
                        Espacio
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-map-pin input-icon"></i>
                        <select id="space" name="id_espacio" required>
                            <option value="" disabled selected>Seleccionar espacio</option>
                            <?php foreach ($espacios as $item): ?>
                                <option value="<?php echo $item->id_espacio; ?>"><?php echo htmlspecialchars($item->codigo); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>


                <!-- Resumen de la entrada -->
                <div class="entry-summary">
                    <div class="summary-title">
                        <i class="fas fa-info-circle"></i>
                        Resumen de la entrada
                    </div>
                    <div class="summary-details">
                        <div class="summary-item">
                            <span class="summary-label">Vehículo seleccionado</span>
                            <span class="summary-value" id="summaryVehicle">No seleccionado</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Espacio</span>
                            <span class="summary-value" id="summarySpace">No seleccionado</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Fecha y Hora de entrada</span>
                            <span class="summary-value" id="summaryTime"><?php echo date('d/m/Y H:i'); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="form-buttons">
                    <button type="button" class="btn btn-secondary" onclick="cancelForm()">
                        <i class="fas fa-times"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        <i class="fas fa-sign-in-alt"></i>
                        Registrar Entrada
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const vehicleSelect = document.getElementById('vehicle');
        const spaceSelect = document.getElementById('space');
        const summaryVehicle = document.getElementById('summaryVehicle');
        const summarySpace = document.getElementById('summarySpace');

        // Actualizar resumen del vehículo
        vehicleSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex].text;
            summaryVehicle.textContent = selectedOption;
            summaryVehicle.style.color = "#00ff9d";
        });

        // Actualizar resumen del espacio
        spaceSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex].text;
            summarySpace.textContent = selectedOption;
            summarySpace.style.color = "#00ff9d";
        });

        // Actualizar hora cada minuto para que el resumen sea preciso
        setInterval(() => {
            const now = new Date();
            const timeStr = now.toLocaleDateString() + ' ' + now.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
            document.getElementById('summaryTime').textContent = timeStr;
        }, 60000);
    });

    // Función para cancelar y volver
    function cancelForm() {
        if (confirm('¿Estás seguro de cancelar el registro? Los cambios se perderán.')) {
            window.location.href = 'gestion_entradas_vehiculos.php';
        }
    }
</script>

<?php include '../templates/footer.php'; ?>