<?php
require_once __DIR__ . '/../autorizacion/auth.php';
require_once __DIR__ . '/../modelos/ConfiguracionModelo.php';

$modelo = new ConfiguracionModelo();

// Verificar sesión y rol
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: ../acceso_denegado.php");
    exit();
}

// Generar token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id_cliente = $_SESSION['id_usuario'];

// Obtener datos del cliente
$cliente = $modelo->obtenerDatosCliente($id_cliente);
if (!$cliente) {
    header("Location: ../acceso_denegado.php");
    exit();
}
include '../templates/header.php';
?>
<style>
    /* Estilos específicos para la vista de configuración */
    .gears-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        opacity: 0.03;
    }

    .gear {
        position: absolute;
        color: #00ff9d;
        font-size: 100px;
        animation: rotate 20s linear infinite;
    }

    .gear:nth-child(1) {
        top: 10%;
        left: 5%;
        animation-duration: 20s;
    }

    .gear:nth-child(2) {
        bottom: 20%;
        right: 10%;
        animation-duration: 25s;
        color: #00b8ff;
    }

    .gear:nth-child(3) {
        top: 40%;
        right: 15%;
        animation-duration: 30s;
    }

    .gear:nth-child(4) {
        bottom: 30%;
        left: 15%;
        animation-duration: 22s;
        color: #00b8ff;
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    /* Contenedor principal - Ajustado para bajarlo un poco */
    .settings-container {
        max-width: 800px;
        margin: 20px auto 30px;
        padding: 0 30px;
        position: relative;
        z-index: 5;
    }

    /* Tarjeta de configuración */
    .settings-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(0, 255, 157, 0.2);
        border-radius: 40px;
        padding: 40px;
        position: relative;
        overflow: hidden;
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

    /* Header de la tarjeta */
    .settings-header {
        text-align: center;
        margin-bottom: 30px;
        position: relative;
        z-index: 2;
    }

    .settings-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 40px;
        color: #0f172a;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    .settings-header h2 {
        font-size: 28px;
        font-weight: 800;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 5px;
    }

    .settings-header p {
        color: #94a3b8;
        font-size: 15px;
    }

    /* Barra de progreso */
    .setup-progress {
        margin-bottom: 30px;
        position: relative;
        z-index: 2;
    }

    .progress-label {
        display: flex;
        justify-content: space-between;
        color: white;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .progress-bar-bg {
        width: 100%;
        height: 8px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        width: 50%;
        background: linear-gradient(90deg, #00ff9d, #00b8ff);
        border-radius: 10px;
    }

    /* Formulario */
    .settings-form {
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
        z-index: 1;
    }

    .input-wrapper input {
        width: 100%;
        padding: 15px 20px 15px 55px;
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        color: white;
        font-family: inherit;
        transition: all 0.3s ease;
    }

    .input-wrapper input:focus {
        outline: none;
        border-color: #00ff9d;
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 0 20px rgba(0, 255, 157, 0.2);
    }

    /* Botones */
    .form-buttons {
        display: flex;
        gap: 15px;
        margin-top: 25px;
    }

    .btn {
        flex: 1;
        padding: 15px;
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
        box-shadow: 0 10px 20px rgba(0, 255, 157, 0.3);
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

    @media (max-width: 600px) {
        .settings-card {
            padding: 30px 20px;
        }

        .form-buttons {
            flex-direction: column;
        }
    }
</style>

<!-- Engranajes de fondo -->
<div class="gears-bg">
    <div class="gear"><i class="fas fa-cog"></i></div>
    <div class="gear"><i class="fas fa-cog"></i></div>
    <div class="gear"><i class="fas fa-cog"></i></div>
    <div class="gear"><i class="fas fa-cog"></i></div>
</div>

<!-- Contenedor principal -->
<div class="settings-container">
    <div class="settings-card">
        <!-- Header -->
        <div class="settings-header">
            <div class="settings-icon">
                <i class="fas fa-sliders-h"></i>
            </div>
            <h2>Configuración de Cuenta</h2>
            <p>Personaliza los datos de tu perfil</p>
        </div>

        <!-- Formulario principal -->
        <div class="settings-form">
            <form id="configForm" action="../controladores/configuracionControlador.php" method="POST">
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
                <input type="hidden" name="id_usuario" value="<?php echo $_SESSION['id_usuario']; ?>">

                <!-- Nombre Completo -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-user"></i>
                        Nombre Completo
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($cliente->nombre); ?>" placeholder="Tu nombre completo" required minlength="3" maxlength="100">
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-envelope"></i>
                        Correo Electrónico
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($cliente->email); ?>" placeholder="tu@email.com"  required>
                    </div>
                </div>

                <!-- Botones -->
                <div class="form-buttons">
                    <button type="button" class="btn btn-secondary" onclick="window.history.back()">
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