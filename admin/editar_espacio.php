<?php
require_once '../autorizacion/auth.php';
require_once '../helpers/Crypto.php'; // Importar helper
require_once '../modelos/EspaciosModelo.php';

// Verificar que tenga rol de admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../acceso_denegado.php");
    exit();
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id_espacio = isset($_GET['id_espacio']) ? Crypto::decrypt($_GET['id_espacio']) : null;

if (!isset($id_espacio) || !is_numeric($id_espacio) || $id_espacio <= 0) {
    header("Location: gestion_espacios.php");
    exit();
}

// Obtener datos del espacio que se va a editar
$espacios_modelo = new EspaciosModelo();
$espacio = $espacios_modelo->obtenerEspacioPorId($id_espacio);

if (!$espacio) {
    header("Location: gestion_espacios.php");
    exit();
}

// Obtener tipos de vehiculo
$espacios_modelo = new EspaciosModelo();
$tipos_vehiculo = $espacios_modelo->obtenerTiposVehiculo();

include '../templates/header.php';
?>
<style>
    /* Fondo con cuadrícula de parqueadero */
    .parking-grid-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image:
            linear-gradient(rgba(0, 255, 157, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 157, 0.03) 1px, transparent 1px);
        background-size: 60px 60px;
        z-index: -1;
        animation: gridMove 30s linear infinite;
    }

    @keyframes gridMove {
        0% {
            transform: translateY(0) translateX(0);
        }

        100% {
            transform: translateY(30px) translateX(30px);
        }
    }

    /* Vehículos flotantes (decoración) */
    .floating-cars {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        pointer-events: none;
    }

    .car-icon {
        position: absolute;
        color: rgba(0, 255, 157, 0.1);
        font-size: 40px;
        animation: carFloat 20s linear infinite;
    }

    .car-icon:nth-child(1) {
        top: 20%;
        left: 10%;
        animation-duration: 25s;
    }

    .car-icon:nth-child(2) {
        top: 60%;
        right: 15%;
        animation-duration: 30s;
        color: rgba(0, 184, 255, 0.1);
    }

    .car-icon:nth-child(3) {
        bottom: 20%;
        left: 20%;
        animation-duration: 22s;
    }

    .car-icon:nth-child(4) {
        top: 40%;
        right: 25%;
        animation-duration: 28s;
        color: rgba(0, 184, 255, 0.1);
    }

    @keyframes carFloat {
        0% {
            transform: translateY(0) translateX(0) rotate(0deg);
        }

        25% {
            transform: translateY(-50px) translateX(30px) rotate(5deg);
        }

        50% {
            transform: translateY(0) translateX(60px) rotate(0deg);
        }

        75% {
            transform: translateY(50px) translateX(30px) rotate(-5deg);
        }

        100% {
            transform: translateY(0) translateX(0) rotate(0deg);
        }
    }

    /* Contenedor principal centrado */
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
        color: #00ff9d;
        transform: translateX(-5px);
    }

    .parking-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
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
            box-shadow: 0 0 20px rgba(0, 255, 157, 0.3);
        }

        50% {
            transform: scale(1.05);
            box-shadow: 0 0 40px rgba(0, 255, 157, 0.6);
        }
    }

    .form-header h1 {
        font-size: 32px;
        font-weight: 800;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        -webkit-background-clip: text;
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
        grid-template-columns: 1fr;
        gap: 25px;
        position: relative;
        z-index: 2;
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
        color: #00ff9d;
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
        padding-right: 45px;
    }

    .select-chevron {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
        pointer-events: none;
        transition: all 0.3s ease;
    }

    .input-wrapper select:focus~.select-chevron {
        color: #00ff9d;
        transform: translateY(-50%) rotate(180deg);
    }

    .input-wrapper select option {
        background: #1e293b;
        color: white;
        padding: 10px;
    }

    .input-wrapper input:focus,
    .input-wrapper select:focus,
    .input-wrapper textarea:focus {
        outline: none;
        border-color: #00ff9d;
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 0 30px rgba(0, 255, 157, 0.2);
    }

    /* Vista previa */
    .preview-section {
        margin-top: 30px;
        padding: 25px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 25px;
        border: 1px dashed rgba(0, 255, 157, 0.3);
        z-index: 2;
        position: relative;
    }

    .preview-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: white;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .preview-content {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .preview-space {
        width: 110px;
        height: 110px;
        background: rgba(0, 255, 157, 0.1);
        border: 3px solid #00ff9d;
        border-radius: 25px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #00ff9d;
        font-size: 35px;
    }

    .preview-space span {
        font-size: 16px;
        font-weight: 700;
        margin-top: 5px;
    }

    .preview-details {
        flex: 1;
    }

    .preview-detail {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        color: white;
        font-size: 16px;
    }

    .preview-detail i {
        color: #00ff9d;
        width: 20px;
        font-size: 18px;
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
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0, 255, 157, 0.4);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.1);
        color: white;
        text-decoration: none;
    }

    .btn-secondary:hover {
        border-color: #ff4d4d;
        color: #ff4d4d;
        transform: translateY(-3px);
    }

    /* Responsive */
    @media (max-width: 700px) {
        .form-container {
            margin: 0 auto;
        }

        .form-card {
            padding: 30px 20px;
        }

        .preview-content {
            flex-direction: column;
            text-align: center;
        }

        .form-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="parking-grid-bg"></div>

<div class="floating-cars">
    <div class="car-icon"><i class="fas fa-car-side"></i></div>
    <div class="car-icon"><i class="fas fa-truck"></i></div>
    <div class="car-icon"><i class="fas fa-motorcycle"></i></div>
    <div class="car-icon"><i class="fas fa-caravan"></i></div>
</div>

<div class="form-container">
    <div class="form-card">
        <div class="form-header">
            <a href="gestion_espacios.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Volver a espacios
            </a>
            <div class="parking-icon">
                <i class="fas fa-parking"></i>
            </div>
            <h1>Editar Espacio</h1>
            <p>Modifica la información del espacio de estacionamiento</p>
        </div>

        <div class="edit-form" id="editForm">
            <form action="../controladores/editarEspacioControlador.php" method="post">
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

                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="id_espacio" value="<?php echo htmlspecialchars($espacio->id_espacio); ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Identificador</label>
                        <div class="input-wrapper">
                            <i class="fas fa-hashtag input-icon"></i>
                            <input type="text" id="spaceId" name="codigo" placeholder="Ej: A-12, B-05, C-08" required value="<?php echo htmlspecialchars($espacio->codigo); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-car"></i> Tipo de espacio</label>
                        <div class="input-wrapper">
                            <i class="fas fa-car input-icon"></i>
                            <select id="vehicleType" name="tipo_vehiculo" required>
                                <option value="" disabled selected>Selecciona un tipo de vehículo</option>
                                <?php foreach ($tipos_vehiculo as $tipo): ?>
                                    <option value="<?php echo $tipo->id_tipo_vehiculo; ?>" <?php echo $tipo->id_tipo_vehiculo == $espacio->tipo_vehiculo_id ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($tipo->nombre); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <i class="fas fa-chevron-down select-chevron"></i>
                        </div>
                    </div>
                </div>

                <!-- Vista previa -->
                <div class="preview-section">
                    <div class="preview-title"><i class="fas fa-eye"></i> Vista previa del espacio</div>
                    <div class="preview-content">
                        <div class="preview-space" id="previewSpace">
                            <i class="fas fa-car" id="previewIcon"></i>
                            <span id="previewId_text">...</span>
                        </div>
                        <div class="preview-details">
                            <div class="preview-detail">
                                <i class="fas fa-tag"></i>
                                <span id="previewType">Selecciona un tipo</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-buttons">
                    <a href="gestion_espacios.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const spaceIdInput = document.getElementById('spaceId');
    const vehicleTypeSelect = document.getElementById('vehicleType');

    const previewIdLabel = document.getElementById('previewId_text');
    const previewTypeLabel = document.getElementById('previewType');
    const previewSpaceBox = document.getElementById('previewSpace');

    function updatePreview() {
        if (!spaceIdInput || !vehicleTypeSelect) return;

        previewIdLabel.textContent = spaceIdInput.value || '...';
        previewTypeLabel.textContent = vehicleTypeSelect.selectedIndex > 0 ?
            vehicleTypeSelect.options[vehicleTypeSelect.selectedIndex].text : 'Selecciona un tipo';
    }

    spaceIdInput?.addEventListener('input', updatePreview);
    vehicleTypeSelect?.addEventListener('change', updatePreview);

    // Inicializar
    updatePreview();
</script>
<?php include '../templates/footer.php'; ?>