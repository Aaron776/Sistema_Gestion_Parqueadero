<?php
require_once __DIR__ . '/../autorizacion/auth.php';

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

include '../templates/header.php';
?>
<style>
    /* Estilos específicos para cambiar contraseña */

    /* Fondo con candados animados */
    .locks-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        opacity: 0.03;
    }

    .lock {
        position: absolute;
        color: #00ff9d;
        font-size: 80px;
        animation: float 15s infinite;
    }

    .lock:nth-child(1) {
        top: 20%;
        left: 10%;
        animation-duration: 18s;
    }

    .lock:nth-child(2) {
        bottom: 20%;
        right: 15%;
        animation-duration: 22s;
        color: #00b8ff;
    }

    .lock:nth-child(3) {
        top: 40%;
        right: 20%;
        animation-duration: 20s;
    }

    .lock:nth-child(4) {
        bottom: 30%;
        left: 15%;
        animation-duration: 25s;
        color: #00b8ff;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0) rotate(0deg);
        }

        25% {
            transform: translateY(-20px) rotate(5deg);
        }

        50% {
            transform: translateY(0) rotate(0deg);
        }

        75% {
            transform: translateY(20px) rotate(-5deg);
        }
    }

    /* Contenedor principal - Ancho reducido a 480px */
    .password-container {
        max-width: 480px;
        width: 100%;
        margin: 20px auto;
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
    .password-card {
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

    .password-card::before {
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
    .password-header {
        text-align: center;
        margin-bottom: 30px;
        position: relative;
        z-index: 2;
    }

    .lock-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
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

    .password-header h2 {
        font-size: 26px;
        font-weight: 800;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .password-header p {
        color: #94a3b8;
        font-size: 14px;
    }

    /* Formulario */
    .password-form {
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

    .input-wrapper input {
        width: 100%;
        padding: 15px 20px 15px 55px;
        background: rgba(255, 255, 255, 0.03);
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        font-size: 15px;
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

    /* Requisitos de contraseña */
    .password-requirements {
        margin: 20px 0;
        padding: 15px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .requirements-title {
        color: white;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .requirement-list {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .requirement-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #94a3b8;
        font-size: 12px;
    }

    /* Alertas */
    .alert {
        padding: 15px;
        border-radius: 15px;
        margin-bottom: 20px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-danger {
        background: rgba(255, 77, 77, 0.1);
        border: 1px solid rgba(255, 77, 77, 0.2);
        color: #ff4d4d;
    }

    .alert-success {
        background: rgba(0, 255, 157, 0.1);
        border: 1px solid rgba(0, 255, 157, 0.2);
        color: #00ff9d;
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
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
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

    @media (max-width: 500px) {
        .password-card {
            padding: 30px 20px;
        }

        .form-buttons {
            flex-direction: column;
        }
    }
</style>

<!-- Candados de fondo -->
<div class="locks-bg">
    <div class="lock"><i class="fas fa-lock"></i></div>
    <div class="lock"><i class="fas fa-lock"></i></div>
    <div class="lock"><i class="fas fa-lock"></i></div>
    <div class="lock"><i class="fas fa-lock"></i></div>
</div>

<div class="password-container">
    <div class="password-card">
        <!-- Header -->
        <div class="password-header">
            <div class="lock-icon"><i class="fas fa-key"></i></div>
            <h2>Cambiar Contraseña</h2>
            <p>Actualiza tu contraseña de acceso</p>
        </div>

        <?php if (isset($_SESSION['errores'])) : ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <?php foreach ($_SESSION['errores'] as $error) echo htmlspecialchars($error) . "<br>";
                    unset($_SESSION['errores']); ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['exito'])) : ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $_SESSION['exito'];
                unset($_SESSION['exito']); ?>
            </div>
        <?php endif; ?>

        <!-- Formulario principal -->
        <div class="password-form">
            <form id="changePasswordForm" action="../controladores/cambiarPasswordControlador.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <!-- Contraseña Actual -->
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Contraseña Actual</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password_actual" placeholder="Contraseña actual" required>
                    </div>
                </div>

                <!-- Contraseña Nueva -->
                <div class="form-group">
                    <label><i class="fas fa-lock-open"></i> Contraseña Nueva</label>
                    <div class="input-wrapper">
                        <i class="fas fa-key input-icon"></i>
                        <input type="password" name="password_nueva" id="newPassword" placeholder="Nueva contraseña" required minlength="5" onkeyup="checkPasswordStrength()">
                    </div>
                </div>

                <!-- Requisitos -->
                <div class="password-requirements">
                    <div class="requirement-list">
                        <div class="requirement-item" id="req-length"><i class="far fa-circle"></i> Mínimo 5 caracteres</div>
                        <div class="requirement-item" id="req-number"><i class="far fa-circle"></i> Al menos un número</div>
                        <div class="requirement-item" id="req-uppercase"><i class="far fa-circle"></i> Una letra mayúscula</div>
                        <div class="requirement-item" id="req-special"><i class="far fa-circle"></i> Un carácter especial</div>
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="button" class="btn btn-secondary" onclick="window.history.back()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>