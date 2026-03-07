<?php
require_once '../autorizacion/auth.php';
require_once '../helpers/Crypto.php'; // Importar helper

// Verificar que tenga rol de admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../acceso_denegado.php"); // si no lo mandamos al acceso denegado
    exit();
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Desencriptar el ID recibido por URL
$id_tarifa = isset($_GET['id_tarifa']) ? Crypto::decrypt($_GET['id_tarifa']) : null;

if (!isset($id_tarifa) || !is_numeric($id_tarifa) || empty($id_tarifa)) {
    header("Location: ../admin/gestion_tarifas.php");
    exit();
}

require_once '../modelos/TarifaModelo.php'; // modelo de tarifas
require_once '../modelos/EspaciosModelo.php'; // modelo de espacios

$tarifaModelo = new TarifaModelo();
$espaciosModelo = new EspaciosModelo();

$tiposVehiculos = $espaciosModelo->obtenerTiposVehiculo(); // obtener lisatdo de tipos de vehiculos
$tarifa = $tarifaModelo->obtenerTarifaPorId($id_tarifa); // obtener la tarifa para editar

if(!$tarifa){ // si no existe esa tarifa le regreso a la vista gestion de tarifas
    header("Location: ../admin/gestion_tarifas.php");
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

    /* Fondo con monedas flotantes */
    .coins-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
    }

    .coin {
        position: absolute;
        color: rgba(255, 215, 0, 0.1);
        font-size: 40px;
        animation: coinFloat 20s linear infinite;
    }

    .coin:nth-child(1) {
        top: 20%;
        left: 10%;
        animation-duration: 25s;
        transform: rotate(15deg);
    }

    .coin:nth-child(2) {
        top: 60%;
        right: 15%;
        animation-duration: 30s;
        color: rgba(0, 255, 157, 0.1);
        transform: rotate(-10deg);
    }

    .coin:nth-child(3) {
        bottom: 20%;
        left: 20%;
        animation-duration: 22s;
        transform: rotate(45deg);
    }

    .coin:nth-child(4) {
        top: 40%;
        right: 25%;
        animation-duration: 28s;
        color: rgba(255, 215, 0, 0.1);
        transform: rotate(-20deg);
    }

    @keyframes coinFloat {
        0% {
            transform: translateY(0) translateX(0) rotate(0deg);
        }

        25% {
            transform: translateY(-50px) translateX(30px) rotate(10deg);
        }

        50% {
            transform: translateY(0) translateX(60px) rotate(0deg);
        }

        75% {
            transform: translateY(50px) translateX(30px) rotate(-10deg);
        }

        100% {
            transform: translateY(0) translateX(0) rotate(0deg);
        }
    }

    /* Contenedor principal */
    .form-container {
        max-width: 800px;
        width: 100%;
        margin: 0 auto;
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
        border-radius: 50px;
        padding: 50px;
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
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .form-header p {
        color: #94a3b8;
        font-size: 16px;
    }

    /* Grid del formulario */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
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
        margin-bottom: 12px;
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
    .input-wrapper select {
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

    .input-wrapper select option {
        background: #1e293b;
        color: white;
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
    }

    .input-wrapper input:focus,
    .input-wrapper select:focus {
        outline: none;
        border-color: #ffd700;
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
    }

    /* Tarjetas de precio modulares */
    .price-cards-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        width: 100%;
    }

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
        font-size: 14px;
    }

    .price-header i {
        color: #ffd700;
    }

    .price-input-group {
        position: relative;
    }

    .currency-symbol {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #ffd700;
        font-weight: 700;
        z-index: 1;
    }

    .price-input-group input {
        width: 100%;
        padding: 12px 15px 12px 35px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: white;
        font-size: 16px;
        font-weight: 700;
        transition: all 0.3s ease;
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
        padding: 16px;
        border-radius: 30px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, #ffd700, #ffb800);
        color: #0f172a;
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.1);
        color: white;
    }

    .btn:hover {
        transform: translateY(-3px);
    }

    .btn-primary:hover {
        box-shadow: 0 10px 30px rgba(255, 215, 0, 0.4);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .price-cards-row {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 30px 20px;
            border-radius: 30px;
        }

        .form-buttons {
            flex-direction: column;
        }
    }
</style>

<!-- Fondo animado -->
<div class="coins-bg">
    <div class="coin"><i class="fas fa-coins"></i></div>
    <div class="coin"><i class="fas fa-money-bill-wave"></i></div>
    <div class="coin"><i class="fas fa-coins"></i></div>
    <div class="coin"><i class="fas fa-money-bill-alt"></i></div>
</div>

<div class="form-container">
    <div class="form-card">
        <!-- Header -->
        <div class="form-header">
            <a href="../admin/gestion_tarifas.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Volver a tarifas
            </a>
            <div class="price-icon">
                <i class="fas fa-edit"></i>
            </div>
            <h1>Editar Tarifa</h1>
            <p>Modifica los precios y configuración de la tarifa</p>
        </div>

        <!-- Formulario principal -->
        <div class="edit-form">
            <form action="../controladores/editarTarifaControlador.php" method="POST">
                <?php if (isset($_SESSION['errores'])) : ?>
                    <div class="alert alert-danger" style="background-color: rgba(220, 38, 38, 0.2); color: #fca5a5; padding: 15px; border-radius: 15px; margin-bottom: 25px; border: 1px solid rgba(220, 38, 38, 0.3);">
                        <ul style="margin: 0; padding-left: 20px;">
                            <?php foreach ($_SESSION['errores'] as $error) : ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php unset($_SESSION['errores']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['exito'])) : ?>
                    <div class="alert alert-success" style="background-color: rgba(16, 185, 129, 0.2); color: #6ee7b7; padding: 15px; border-radius: 15px; margin-bottom: 25px; border: 1px solid rgba(16, 185, 129, 0.3);">
                        <i class="fas fa-check-circle"></i> <?= $_SESSION['exito']; ?>
                    </div>
                    <?php unset($_SESSION['exito']); ?>
                <?php endif; ?>

                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="id_tarifa" value="<?php echo htmlspecialchars($id_tarifa); ?>">

                <div class="form-grid">
                    <!-- Tipo de vehículo (Selector) -->
                    <div class="form-group full-width">
                        <label><i class="fas fa-car"></i> Tipo de Vehículo</label>
                        <div class="input-wrapper">
                            <i class="fas fa-car input-icon"></i>
                            <select id="vehicleType" name="tipo_vehiculo" required>
                                <option value="" disabled>Seleccione el tipo de vehículo</option>
                                <?php foreach ($tiposVehiculos as $item): ?>
                                    <option value="<?php echo $item->id_tipo_vehiculo; ?>" <?php echo ($tarifa && $tarifa->tipo_vehiculo_id == $item->id_tipo_vehiculo) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($item->nombre); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <i class="fas fa-chevron-down select-arrow"></i>
                        </div>
                    </div>

                    <!-- Tarifas por Tiempo -->
                    <div class="form-group full-width">
                        <label><i class="fas fa-clock"></i> Tarifas de Estacionamiento</label>
                        <div class="price-cards-row">
                            <!-- Por hora -->
                            <div class="price-card">
                                <div class="price-header">
                                    <i class="fas fa-hourglass-half"></i>
                                    <span>Por Hora</span>
                                </div>
                                <div class="price-input-group">
                                    <span class="currency-symbol">$</span>
                                    <input type="number" name="tarifa_hora" value="<?php echo $tarifa ? htmlspecialchars($tarifa->tarifa_hora) : '0.00'; ?>" step="0.01" min="0" required>
                                </div>
                            </div>
                            <!-- Por día -->
                            <div class="price-card">
                                <div class="price-header">
                                    <i class="fas fa-sun"></i>
                                    <span>Por Día</span>
                                </div>
                                <div class="price-input-group">
                                    <span class="currency-symbol">$</span>
                                    <input type="number" name="tarifa_dia" value="<?php echo $tarifa ? htmlspecialchars($tarifa->tarifa_dia) : '0.00'; ?>" step="0.01" min="0" required>
                                </div>
                            </div>
                            <!-- Por mes -->
                            <div class="price-card">
                                <div class="price-header">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Por Mes</span>
                                </div>
                                <div class="price-input-group">
                                    <span class="currency-symbol">$</span>
                                    <input type="number" name="tarifa_mes" value="<?php echo $tarifa ? htmlspecialchars($tarifa->tarifa_mes) : '0.00'; ?>" step="0.01" min="0" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="form-buttons">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='../admin/gestion_tarifas.php'">
                        <i class="fas fa-times"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>