<?php
require_once '../autorizacion/auth.php';
require_once '../helpers/Crypto.php'; // Importar helper
require_once '../modelos/EspaciosModelo.php'; // Importar modelo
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

// Desencriptar el ID recibido por URL
$id_vehiculo = isset($_GET['id_vehiculo']) ? Crypto::decrypt($_GET['id_vehiculo']) : null;

if (!isset($id_vehiculo) || !is_numeric($id_vehiculo) || empty($id_vehiculo)) {
    header("Location: ../cliente/gestion_vehiculos.php");
    exit();
}

$vehiculosModelo = new VehiculosModelo();
$vehiculo = $vehiculosModelo->obtenerVehiculoPorId($id_vehiculo);

if (!$vehiculo) {
    header("Location: ../cliente/gestion_vehiculos.php");
    exit();
}

$espaciosModelo = new EspaciosModelo();
$tipos_vehiculos = $espaciosModelo->obtenerTiposVehiculo(); // Obtener los tipos de vehículos

include '../templates/header.php';
?>

<style>
    /* Contenedor principal */
    .form-container {
        max-width: 700px;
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
        border: 1px solid rgba(0, 255, 157, 0.2);
        border-radius: 50px;
        padding: 50px;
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

    .car-icon {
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

    .input-wrapper input,
    .input-wrapper select {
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

    .input-wrapper input:focus,
    .input-wrapper select:focus {
        outline: none;
        border-color: #00ff9d;
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 0 30px rgba(0, 255, 157, 0.2);
    }

    .input-wrapper input:focus+i.input-icon,
    .input-wrapper select:focus+i.input-icon {
        transform: translateY(-50%) scale(1.1);
        color: #00b8ff;
    }

    .input-wrapper input::placeholder {
        color: #64748b;
        font-weight: 400;
    }

    /* Vista previa del vehículo */
    .preview-section {
        margin: 30px 0;
        padding: 25px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 25px;
        border: 1px dashed rgba(0, 255, 157, 0.3);
    }

    .preview-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: white;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .preview-title i {
        color: #00ff9d;
    }

    .preview-content {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .preview-car {
        width: 120px;
        height: 120px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 30px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        border: 2px solid rgba(0, 255, 157, 0.3);
    }

    .preview-car i {
        font-size: 50px;
        color: #00ff9d;
        margin-bottom: 10px;
    }

    .preview-car .preview-plate {
        font-size: 14px;
        font-weight: 700;
        color: white;
        background: rgba(0, 255, 157, 0.2);
        padding: 5px 10px;
        border-radius: 8px;
        letter-spacing: 1px;
    }

    .preview-details {
        flex: 1;
    }

    .preview-detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        color: white;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .preview-detail-item i {
        color: #00ff9d;
        width: 20px;
    }

    .preview-detail-item span {
        color: #94a3b8;
        margin-left: 5px;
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

    /* Badge de color */
    .color-badge {
        display: inline-block;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        margin-right: 8px;
        vertical-align: middle;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    /* Responsive */
    @media (max-width: 600px) {
        .form-card {
            padding: 30px 20px;
        }

        .back-link {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }

        .color-selector {
            grid-template-columns: repeat(2, 1fr);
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

<!-- Contenedor principal -->
<div class="form-container">
    <div class="form-card">
        <!-- Header -->
        <div class="form-header">
            <a href="gestion_vehiculos.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Volver a mis vehículos
            </a>
            <div class="car-icon" style="position: relative;">
                <i class="fas fa-car"></i>
                <i class="fas fa-edit" style="font-size: 16px; position: absolute; top: -5px; right: -5px; background: #00b8ff; color: #0f172a; border-radius: 50%; width: 25px; height: 25px; display: flex; align-items: center; justify-content: center; border: 3px solid #1e293b;"></i>
            </div>
            <h1>Editar Vehículo</h1>
            <p>Modifica los datos y características del vehículo</p>
        </div>

        <!-- Formulario -->
        <div class="form-content" id="formContent">
            <form id="vehicleForm" action="../controladores/EditarVehiculoControlador.php" method="POST">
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
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="id_cliente" value="<?= htmlspecialchars($id_cliente) ?>">
                <input type="hidden" name="id_vehiculo" value="<?= htmlspecialchars($id_vehiculo) ?>">

                <div class="form-group">
                    <label>
                        <i class="fas fa-tag"></i>
                        Marca
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-industry input-icon"></i>
                        <select id="brand" name="marca" required>
                            <option value="" disabled selected>Selecciona la marca</option>
                            <option value="toyota" <?php echo $vehiculo->marca == 'toyota' ? 'selected' : ''; ?>>Toyota</option>
                            <option value="honda" <?php echo $vehiculo->marca == 'honda' ? 'selected' : ''; ?>>Honda</option>
                            <option value="nissan" <?php echo $vehiculo->marca == 'nissan' ? 'selected' : ''; ?>>Nissan</option>
                            <option value="chevrolet" <?php echo $vehiculo->marca == 'chevrolet' ? 'selected' : ''; ?>>Chevrolet</option>
                            <option value="ford" <?php echo $vehiculo->marca == 'ford' ? 'selected' : ''; ?>>Ford</option>
                            <option value="mazda" <?php echo $vehiculo->marca == 'mazda' ? 'selected' : ''; ?>>Mazda</option>
                            <option value="hyundai" <?php echo $vehiculo->marca == 'hyundai' ? 'selected' : ''; ?>>Hyundai</option>
                            <option value="kia" <?php echo $vehiculo->marca == 'kia' ? 'selected' : ''; ?>>Kia</option>
                            <option value="volkswagen" <?php echo $vehiculo->marca == 'volkswagen' ? 'selected' : ''; ?>>Volkswagen</option>
                            <option value="renault" <?php echo $vehiculo->marca == 'renault' ? 'selected' : ''; ?>>Renault</option>
                            <option value="peugeot" <?php echo $vehiculo->marca == 'peugeot' ? 'selected' : ''; ?>>Peugeot</option>
                            <option value="citroen" <?php echo $vehiculo->marca == 'citroen' ? 'selected' : ''; ?>>Citroën</option>
                            <option value="fiat" <?php echo $vehiculo->marca == 'fiat' ? 'selected' : ''; ?>>Fiat</option>
                            <option value="bmw" <?php echo $vehiculo->marca == 'bmw' ? 'selected' : ''; ?>>BMW</option>
                            <option value="mercedes-benz" <?php echo $vehiculo->marca == 'mercedes-benz' ? 'selected' : ''; ?>>Mercedes-Benz</option>
                            <option value="audi" <?php echo $vehiculo->marca == 'audi' ? 'selected' : ''; ?>>Audi</option>
                            <option value="suzuki" <?php echo $vehiculo->marca == 'suzuki' ? 'selected' : ''; ?>>Suzuki</option>
                            <option value="mitsubishi" <?php echo $vehiculo->marca == 'mitsubishi' ? 'selected' : ''; ?>>Mitsubishi</option>
                            <option value="subaru" <?php echo $vehiculo->marca == 'subaru' ? 'selected' : ''; ?>>Subaru</option>
                            <option value="chery" <?php echo $vehiculo->marca == 'chery' ? 'selected' : ''; ?>>Chery</option>
                            <option value="jac" <?php echo $vehiculo->marca == 'jac' ? 'selected' : ''; ?>>JAC</option>
                            <option value="otro" <?php echo $vehiculo->marca == 'otro' ? 'selected' : ''; ?>>Otra marca</option>
                        </select>
                    </div>
                </div>

                <!-- Tipo de Vehículo -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-car-side"></i>
                        Tipo de Vehículo
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-car input-icon"></i>
                        <select id="vehicleType" name="tipo_vehiculo" required>
                            <option value="" disabled selected>Selecciona el tipo</option>
                            <?php foreach ($tipos_vehiculos as $item): ?>
                                <option value="<?php echo $item->id_tipo_vehiculo; ?>" <?php echo $item->id_tipo_vehiculo == $vehiculo->tipo_vehiculo_id ? 'selected' : ''; ?>><?php echo htmlspecialchars($item->nombre); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Placa -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-hashtag"></i>
                        Placa
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-id-card input-icon"></i>
                        <input
                            type="text"
                            id="plate"
                            name="placa"
                            placeholder="Ej: ABC-123"
                            maxlength="6"
                            value="<?= htmlspecialchars($vehiculo->placa) ?>"
                            required
                            oninput="this.value = this.value.toUpperCase()">
                    </div>
                </div>

                <!-- Color -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-palette"></i>
                        Color
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-eye-dropper input-icon"></i>
                        <select id="color" name="color" required onchange="updatePreview()">
                            <option value="" disabled selected>Selecciona el color</option>
                            <option value="rojo" <?php echo $vehiculo->color == 'rojo' ? 'selected' : ''; ?>>🔴 Rojo</option>
                            <option value="azul" <?php echo $vehiculo->color == 'azul' ? 'selected' : ''; ?>>🔵 Azul</option>
                            <option value="verde" <?php echo $vehiculo->color == 'verde' ? 'selected' : ''; ?>>🟢 Verde</option>
                            <option value="negro" <?php echo $vehiculo->color == 'negro' ? 'selected' : ''; ?>>⚫ Negro</option>
                            <option value="blanco" <?php echo $vehiculo->color == 'blanco' ? 'selected' : ''; ?>>⚪ Blanco</option>
                            <option value="gris" <?php echo $vehiculo->color == 'gris' ? 'selected' : ''; ?>>🔘 Gris</option>
                            <option value="plata" <?php echo $vehiculo->color == 'plata' ? 'selected' : ''; ?>>🥈 Plata</option>
                            <option value="amarillo" <?php echo $vehiculo->color == 'amarillo' ? 'selected' : ''; ?>>🟡 Amarillo</option>
                            <option value="naranja" <?php echo $vehiculo->color == 'naranja' ? 'selected' : ''; ?>>🟠 Naranja</option>
                            <option value="marron" <?php echo $vehiculo->color == 'marron' ? 'selected' : ''; ?>>🟤 Marrón</option>
                            <option value="beige" <?php echo $vehiculo->color == 'beige' ? 'selected' : ''; ?>>📜 Beige</option>
                            <option value="dorado" <?php echo $vehiculo->color == 'dorado' ? 'selected' : ''; ?>>🥇 Dorado</option>
                            <option value="morado" <?php echo $vehiculo->color == 'morado' ? 'selected' : ''; ?>>🟣 Morado</option>
                        </select>
                    </div>
                </div>

                <!-- Vista previa en tiempo real -->
                <div class="preview-section" id="previewSection">
                    <div class="preview-title">
                        <i class="fas fa-eye"></i>
                        Vista previa del vehículo a editar
                    </div>
                    <div class="preview-content">
                        <div class="preview-car" id="previewCar">
                            <i class="fas fa-car" id="previewIcon"></i>
                            <div class="preview-plate" id="previewPlate">PLAT-000</div>
                        </div>
                        <div class="preview-details">
                            <div class="preview-detail-item">
                                <i class="fas fa-tag"></i>
                                Marca: <span id="previewBrand">---</span>
                            </div>
                            <div class="preview-detail-item">
                                <i class="fas fa-car-side"></i>
                                Tipo: <span id="previewType">---</span>
                            </div>
                            <div class="preview-detail-item">
                                <i class="fas fa-palette"></i>
                                Color:
                                <span class="color-badge" id="previewColorBadge" style="background: transparent;"></span>
                                <span id="previewColor">---</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="form-buttons">
                    <a href="gestion_vehiculos.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        <i class="fas fa-save"></i>
                        Actualizar Vehículo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const colorMap = {
        'rojo': '#ff4d4d',
        'azul': '#00b8ff',
        'verde': '#00ff9d',
        'negro': '#1a1a1a',
        'blanco': '#ffffff',
        'gris': '#94a3b8',
        'plata': '#cbd5e1',
        'amarillo': '#ffb800',
        'naranja': '#ff8c42',
        'marron': '#8b4513',
        'beige': '#f5f5dc',
        'dorado': '#ffd700',
        'morado': '#800080'
    };

    const typeIcons = {
        'Automóvil': 'fa-car',
        'Moto': 'fa-motorcycle',
        'Camioneta': 'fa-truck',
        'SUV': 'fa-car',
        'Furgoneta': 'fa-shuttle-van',
        'Camión': 'fa-truck-moving',
        'Eléctrico': 'fa-bolt',
        'Híbrido': 'fa-leaf'
    };

    function updatePreview() {
        const brand = document.getElementById('brand').value || '---';
        const typeSelect = document.getElementById('vehicleType');
        const typeText = typeSelect.options[typeSelect.selectedIndex]?.text || '---';
        const plate = document.getElementById('plate').value || 'PLAT-000';
        const colorName = document.getElementById('color').value || '---';

        // Actualizar textos
        document.getElementById('previewBrand').textContent = brand;
        document.getElementById('previewType').textContent = typeText;
        document.getElementById('previewPlate').textContent = plate.toUpperCase();
        document.getElementById('previewColor').textContent = colorName;

        // Limpiar el texto de tipo para mapeo
        const cleanTypeText = typeText.replace(/[^\w\sáéíóúÁÉÍÓÚ]/g, '').trim();

        // Actualizar icono
        const icon = typeIcons[cleanTypeText] || 'fa-car';
        const previewIcon = document.getElementById('previewIcon');
        previewIcon.className = `fas ${icon}`;

        // Actualizar color
        const colorHex = colorMap[colorName.toLowerCase()] || 'transparent';
        document.getElementById('previewColorBadge').style.background = colorHex;
        document.getElementById('previewCar').style.borderColor = colorHex === 'transparent' ? 'rgba(0, 255, 157, 0.3)' : colorHex;
        previewIcon.style.color = colorHex === 'transparent' ? '#00ff9d' : colorHex;
    }

    // Listeners para actualización en tiempo real
    document.getElementById('brand').addEventListener('change', updatePreview);
    document.getElementById('vehicleType').addEventListener('change', updatePreview);
    document.getElementById('plate').addEventListener('input', updatePreview);
    document.getElementById('color').addEventListener('change', updatePreview);

    // Inicializar vista previa al cargar
    document.addEventListener('DOMContentLoaded', updatePreview);
</script>
<?php include '../templates/footer.php'; ?>