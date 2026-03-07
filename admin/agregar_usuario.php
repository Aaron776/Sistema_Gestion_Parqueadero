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

include '../templates/header.php';
?>

<style>
    /* Contenedor principal centrado y con ancho optimizado */
    .dashboard-container {
        max-width: 650px;
        width: 100%;
        margin: 20px auto 40px;
        padding: 0 20px;
        animation: scaleInLeft 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes slideInLeft {
        from {
            transform: translateX(-30px);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Fondo con efecto de cuadrícula */
    .grid-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image:
            linear-gradient(rgba(0, 255, 157, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 157, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        z-index: -1;
        animation: gridMove 30s linear infinite;
    }

    @keyframes gridMove {
        0% {
            transform: translateY(0) translateX(0);
        }

        100% {
            transform: translateY(50px) translateX(50px);
        }
    }

    /* Tarjeta del formulario */
    .form-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        padding: 40px;
        position: relative;
        overflow: hidden;
        animation: scaleIn 0.5s ease;
    }

    @keyframes scaleIn {
        from {
            transform: scale(0.95);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* Header del formulario */
    .form-header {
        text-align: center;
        margin-bottom: 30px;
        position: relative;
        z-index: 2;
    }

    .logo-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 30px;
        color: #0f172a;
        animation: float 3s ease-in-out infinite;
    }

    .form-header h1 {
        font-size: 24px;
        font-weight: 800;
        color: white;
        margin-bottom: 5px;
    }

    .form-header p {
        color: #94a3b8;
        font-size: 14px;
    }

    /* Indicador de fortaleza de contraseña */
    .password-strength {
        margin-top: 10px;
        padding: 10px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .strength-bar {
        display: flex;
        gap: 3px;
        margin-bottom: 5px;
    }

    .strength-segment {
        height: 4px;
        flex: 1;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    .strength-segment.active:nth-child(1) {
        background: #ff4d4d;
    }

    .strength-segment.active:nth-child(2) {
        background: #ffb800;
    }

    .strength-segment.active:nth-child(3) {
        background: #00ff9d;
    }

    .strength-segment.active:nth-child(4) {
        background: #00b8ff;
    }

    .strength-text {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .strength-text span {
        color: #00ff9d;
        font-weight: 600;
    }

    /* Requisitos de contraseña */
    .password-requirements {
        margin-top: 10px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 5px;
    }

    .requirement {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        color: #94a3b8;
    }

    .requirement i {
        font-size: 10px;
    }

    .requirement.met {
        color: #00ff9d;
    }

    .requirement.met i {
        color: #00ff9d;
    }

    /* Términos y condiciones */
    .terms-group {
        margin: 20px 0;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #94a3b8;
        font-size: 13px;
        cursor: pointer;
    }

    .checkbox-container input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #00ff9d;
        cursor: pointer;
    }

    .checkbox-container a {
        color: #00ff9d;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .checkbox-container a:hover {
        color: #00b8ff;
    }

    /* Formulario */
    .form-group {
        margin-bottom: 20px;
        position: relative;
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
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #00ff9d;
        font-size: 16px;
        transition: all 0.3s ease;
        z-index: 1;
    }

    .input-wrapper input,
    .input-wrapper select {
        width: 100%;
        padding: 12px 15px 12px 45px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        font-size: 14px;
        color: white;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s ease;
        appearance: none;
    }

    .input-wrapper select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        padding-right: 40px;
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
        box-shadow: 0 0 15px rgba(0, 255, 157, 0.1);
    }

    .input-wrapper input:focus+i.input-icon,
    .input-wrapper select:focus+i.input-icon {
        color: #00b8ff;
    }

    /* Botones */
    .form-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .btn {
        flex: 1;
        padding: 12px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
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
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 255, 157, 0.3);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
    }

    .btn-secondary:hover {
        border-color: #ff4d4d;
        color: #ff4d4d;
        background: rgba(255, 77, 77, 0.05);
        transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 0 15px;
            margin-top: 80px;
        }

        .form-card {
            padding: 25px;
        }

        .form-buttons {
            flex-direction: column;
        }

        .password-requirements {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Fondo Grid -->
<div class="grid-background"></div>

<!-- Contenedor principal -->
<div class="dashboard-container">
    <div class="form-card">
        <!-- Header -->
        <div class="form-header">
            <div class="logo-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1>Crear Nuevo Usuario</h1>
            <p>Ingresa la información del usuario para registrarlo en el sistema</p>
        </div>

        <!-- Formulario de registro -->
        <div class="form-content" id="formContent">
            <form id="userForm" action="../controladores/crearUsuarioControlador.php" method="post">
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
                <!-- Nombre Completo -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-user"></i>
                        Nombre Completo
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input
                            type="text"
                            name="nombre"
                            id="fullName"
                            placeholder="Ej: Juan Carlos Pérez González"
                            required
                            minlength="5"
                            maxlength="100">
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
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="ejemplo@correo.com"
                            required
                            pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                    </div>
                </div>

                <!-- Contraseña -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-lock"></i>
                        Contraseña
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Mínimo 8 caracteres"
                            required
                            minlength="5"
                            onkeyup="checkPasswordStrength()">
                    </div>

                    <!-- Indicador de fortaleza -->
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-segment" id="seg1"></div>
                            <div class="strength-segment" id="seg2"></div>
                            <div class="strength-segment" id="seg3"></div>
                            <div class="strength-segment" id="seg4"></div>
                        </div>
                        <div class="strength-text">
                            <span id="strengthLabel">Fortaleza de la contraseña</span>
                            <span id="strengthValue">Débil</span>
                        </div>
                    </div>

                    <!-- Requisitos de contraseña -->
                    <div class="password-requirements">
                        <div class="requirement" id="req-length">
                            <i class="far fa-circle"></i>
                            Mínimo 5 caracteres
                        </div>
                        <div class="requirement" id="req-number">
                            <i class="far fa-circle"></i>
                            Al menos un número
                        </div>
                        <div class="requirement" id="req-uppercase">
                            <i class="far fa-circle"></i>
                            Una mayúscula
                        </div>
                        <div class="requirement" id="req-special">
                            <i class="far fa-circle"></i>
                            Un carácter especial
                        </div>
                    </div>
                </div>

                <!-- Rol (Select con dos opciones) -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-tag"></i>
                        Rol de Usuario
                    </label>
                    <div class="input-wrapper">
                        <!-- El icono de flecha ya esta en el background del select en css -->
                        <select id="role" required name="rol">
                            <option value="" disabled selected>Seleccionar rol</option>
                            <option value="admin">Administrador</option>
                            <option value="operador">Operador</option>
                        </select>
                        <i class="fas fa-tag input-icon"></i>
                    </div>
                </div>

                <!-- Términos y condiciones -->
                <div class="terms-group">
                    <label class="checkbox-container">
                        <input type="checkbox" id="terms" required>
                        <span>
                            Acepto los <a href="#">términos y condiciones</a> y la
                            <a href="#">política de privacidad</a> del sistema
                        </span>
                    </label>
                </div>

                <!-- Botones -->
                <div class="form-buttons">
                    <a href="gestion_usuarios.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Volver
                    </a>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i>
                        Guardar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>