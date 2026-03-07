<?php
require_once '../autorizacion/auth.php';
require_once '../modelos/EspaciosModelo.php';

// Verificar que tenga rol de admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../acceso_denegado.php"); // si no lo mandamos al acceso denegado
    exit();
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$modelo = new EspaciosModelo();
$tiposVehiculos = $modelo->obtenerTiposVehiculo();
include '../templates/header.php';
?>
<style>
    /* Contenedor principal */
    .form-container {
        max-width: 550px;
        width: 100%;
        margin: 40px auto;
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
        border: 1px solid rgba(255, 215, 0, 0.2);
        border-radius: 40px;
        padding: 40px;
        box-shadow: 0 25px 50px -12px rgba(255, 215, 0, 0.25);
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
        background: radial-gradient(circle, rgba(255, 215, 0, 0.05), transparent 70%);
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
        position: absolute;
        left: 0;
        top: 0;
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s ease;
    }

    .back-link:hover {
        color: #ffd700;
        transform: translateX(-5px);
    }

    .price-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #ffd700, #ffb800);
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 40px;
        color: #0f172a;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
        }

        50% {
            transform: scale(1.05);
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.6);
        }
    }

    .form-header h1 {
        font-size: 32px;
        font-weight: 800;
        background: linear-gradient(135deg, #ffd700, #ffb800);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .form-header p {
        color: #94a3b8;
        font-size: 16px;
    }

    /* Barra de progreso */
    .progress-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 40px;
        position: relative;
        z-index: 2;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    .progress-steps::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 0;
        width: 100%;
        height: 2px;
        background: rgba(255, 255, 255, 0.1);
        z-index: 1;
    }

    .step {
        position: relative;
        z-index: 2;
        background: #1e293b;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 15px;
        border: 2px solid rgba(255, 255, 255, 0.1);
    }

    .step.active {
        background: linear-gradient(135deg, #ffd700, #ffb800);
        color: #0f172a;
        border-color: #ffd700;
        animation: stepPulse 2s infinite;
    }

    @keyframes stepPulse {

        0%,
        100% {
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }

        50% {
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.8);
        }
    }

    .step.completed {
        background: #ffd700;
        color: #0f172a;
        border-color: #ffd700;
    }

    .step-label {
        position: absolute;
        top: 40px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 11px;
        color: #94a3b8;
        white-space: nowrap;
    }

    /* Grid del formulario */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        position: relative;
        z-index: 2;
    }

    .form-group {
        margin-bottom: 5px;
    }

    .form-group.full-width {
        grid-column: span 2;
    }

    .form-group label {
        display: block;
        color: white;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group label i {
        color: #ffd700;
        margin-right: 8px;
        font-size: 14px;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper i.input-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #ffd700;
        font-size: 18px;
        transition: all 0.3s ease;
        z-index: 1;
    }

    .input-wrapper input,
    .input-wrapper select,
    .input-wrapper textarea {
        width: 100%;
        padding: 15px 20px 15px 55px;
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        font-size: 15px;
        color: white;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s ease;
    }

    .input-wrapper select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
    }

    .select-arrow {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #ffd700;
        pointer-events: none;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .input-wrapper select:focus~.select-arrow {
        transform: translateY(-50%) rotate(180deg);
        color: #ffb800;
    }

    .input-wrapper select option {
        background: #1e293b;
        color: white;
    }

    .input-wrapper input:focus,
    .input-wrapper select:focus {
        outline: none;
        border-color: #ffd700;
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
    }

    .input-wrapper input:focus+i.input-icon,
    .input-wrapper select:focus+i.input-icon {
        transform: translateY(-50%) scale(1.1);
        color: #ffb800;
    }

    /* Tarjetas de precio */
    .price-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 215, 0, 0.1);
        border-radius: 20px;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .price-card:hover {
        border-color: rgba(255, 215, 0, 0.3);
        box-shadow: 0 5px 20px rgba(255, 215, 0, 0.1);
    }

    .price-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        color: white;
        font-weight: 600;
    }

    .price-header i {
        color: #ffd700;
        font-size: 20px;
    }

    .price-input {
        position: relative;
    }

    .price-input .currency {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #ffd700;
        font-weight: 700;
        z-index: 1;
    }

    .price-input input {
        width: 100%;
        padding: 12px 15px 12px 35px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: white;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .price-input input:focus {
        outline: none;
        border-color: #ffd700;
        background: rgba(255, 255, 255, 0.05);
    }

    /* Información adicional */
    .info-box {
        background: rgba(255, 215, 0, 0.05);
        border-left: 4px solid #ffd700;
        border-radius: 15px;
        padding: 20px;
        margin: 25px 0;
    }

    .info-box h4 {
        color: white;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .info-box h4 i {
        color: #ffd700;
        margin-right: 8px;
    }

    .info-box p {
        color: #94a3b8;
        font-size: 13px;
        line-height: 1.6;
    }

    /* Botones */
    .form-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        position: relative;
        z-index: 2;
    }

    .btn {
        flex: 1;
        padding: 16px;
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
        background: linear-gradient(135deg, #ffd700, #ffb800);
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
        box-shadow: 0 10px 30px rgba(255, 215, 0, 0.4);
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
        background: rgba(255, 215, 0, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        font-size: 50px;
        color: #ffd700;
        border: 2px solid #ffd700;
        animation: successPulse 2s infinite;
    }

    @keyframes successPulse {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
        }

        50% {
            transform: scale(1.1);
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.6);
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

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full-width {
            grid-column: span 1;
        }

        .vehicle-type-selector {
            grid-template-columns: 1fr;
        }

        .form-buttons {
            flex-direction: column;
        }

        .back-link {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }
    }
</style>
<div class="form-container">
    <div class="form-card">
        <!-- Header -->
        <div class="form-header">
            <a href="../admin/gestion_tarifas.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Volver a tarifas
            </a>
            <div class="price-icon">
                <i class="fas fa-tags"></i>
            </div>
            <h1>Nueva Tarifa</h1>
            <p>Agrega una nueva tarifa de estacionamiento al sistema</p>
        </div>

        <!-- Formulario principal -->
        <div class="edit-form" id="editForm">
            <form action="../controladores/agregarTarifaControlador.php" method="POST">
                <?php if (isset($_SESSION['errores'])) : ?>
                    <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24;">
                        <ul style="margin: 0; padding-left: 20px;">
                            <?php foreach ($_SESSION['errores'] as $error) : ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php unset($_SESSION['errores']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['exito'])) : ?>
                    <div class="alert alert-success" style="background-color: #d4edda; color: #155724;">
                        <i class="fas fa-check-circle"></i> <?= $_SESSION['exito']; ?>
                    </div>
                    <?php unset($_SESSION['exito']); ?>
                <?php endif; ?>
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="form-grid">
                    <!-- Tipo de vehículo (Selector) -->
                    <div class="form-group full-width">
                        <label><i class="fas fa-car"></i> Tipo de Vehículo</label>
                        <div class="input-wrapper">
                            <i class="fas fa-car input-icon"></i>
                            <select id="vehicleType" name="tipo_vehiculo" required>
                                <option value="" disabled selected>Seleccione el tipo de vehículo</option>
                                <?php foreach ($tiposVehiculos as $item): ?>
                                    <option value="<?php echo $item->id_tipo_vehiculo; ?>"><?php echo htmlspecialchars($item->nombre); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <i class="fas fa-chevron-down select-arrow"></i>
                        </div>
                    </div>

                    <!-- Tarifas -->
                    <div class="form-group full-width">
                        <label><i class="fas fa-clock"></i> Tarifas</label>
                        <div class="form-grid" style="gap: 15px;">
                            <!-- Por hora -->
                            <div class="price-card">
                                <div class="price-header">
                                    <i class="fas fa-hourglass-half"></i>
                                    <span>Por Hora</span>
                                </div>
                                <div class="price-input">
                                    <span class="currency">$</span>
                                    <input type="number" id="priceHour" value="2.50" step="0.5" min="0" name="tarifa_hora" required>
                                </div>
                            </div>

                            <!-- Por día -->
                            <div class="price-card">
                                <div class="price-header">
                                    <i class="fas fa-sun"></i>
                                    <span>Por Día</span>
                                </div>
                                <div class="price-input">
                                    <span class="currency">$</span>
                                    <input type="number" id="priceDay" value="15.00" step="0.5" min="0" name="tarifa_dia" required>
                                </div>
                            </div>

                            <!-- Por mes -->
                            <div class="price-card">
                                <div class="price-header">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Por Mes</span>
                                </div>
                                <div class="price-input">
                                    <span class="currency">$</span>
                                    <input type="number" id="priceMonth" value="250.00" step="0.5" min="0" name="tarifa_mes" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información adicional -->
                <div class="info-box">
                    <h4><i class="fas fa-info-circle"></i> Información importante</h4>
                    <p>Las tarifas se aplicarán automáticamente según el tipo de vehículo al momento del ingreso. Puedes configurar tarifas especiales para días festivos o eventos desde la sección de "Tarifas especiales".</p>
                </div>

                <!-- Botones de acción -->
                <div class="form-buttons">
                    <button type="button" class="btn btn-secondary" onclick="cancelForm()">
                        <i class="fas fa-times"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        <i class="fas fa-save"></i>
                        Guardar Tarifa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once '../templates/footer.php';
