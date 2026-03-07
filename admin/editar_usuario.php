<?php
require_once '../autorizacion/auth.php';

// Verificar que tenga rol de admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../acceso_denegado.php");
    exit();
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once '../helpers/Crypto.php'; // Importar helper

$id_usuario = isset($_GET['id_usuario']) ? Crypto::decrypt($_GET['id_usuario']) : null;

if (!isset($id_usuario) || !is_numeric($id_usuario) || empty($id_usuario)) {
    header("Location: gestion_usuarios.php");
    exit();
}

require_once '../modelos/UsuarioModelo.php';

$usuarioModelo = new UsuarioModelo();
$usuario = $usuarioModelo->obtenerDatosUsuario($id_usuario);

if (!$usuario) {
    header("Location: gestion_usuarios.php");
    exit();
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

    @keyframes scaleInLeft {
        from {
            transform: scale(0.95) translateY(20px);
            opacity: 0;
        }

        to {
            transform: scale(1) translateY(0);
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

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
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

    /* Switch toggle styles */
    .switch-container {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
        background: rgba(255, 255, 255, 0.02);
        padding: 15px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 26px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(255, 255, 255, 0.1);
        transition: .4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked+.slider {
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
    }

    input:checked+.slider:before {
        transform: translateX(24px);
    }

    .switch-label {
        color: #94a3b8;
        font-size: 14px;
        font-weight: 500;
    }

    /* Inputs y Grupos */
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
        text-decoration: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        color: #0f172a;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 184, 255, 0.3);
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
                <i class="fas fa-user-edit"></i>
            </div>
            <h1>Editar Usuario</h1>
            <p>Modifica la información del usuario en el sistema</p>
        </div>

        <!-- Formulario -->
        <div class="form-content">
            <form id="editUserForm" action="../controladores/actualizarUsuarioControlador.php" method="post">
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
                <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($usuario->id_usuario); ?>">

                <!-- ID Badge (Solo visual) -->
                <div style="text-align: center; margin-bottom: 20px;">
                    <span style="background: rgba(0, 255, 157, 0.1); border: 1px solid rgba(0, 255, 157, 0.3); border-radius: 20px; padding: 5px 15px; color: #00ff9d; font-size: 13px; font-weight: 600;">
                        <i class="fas fa-hashtag"></i> USER-<?= htmlspecialchars($usuario->id_usuario) ?>
                    </span>
                </div>

                <!-- Nombre Completo -->
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nombre Completo</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario->nombre); ?>" required minlength="5" maxlength="100" placeholder="Nombre completo">
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Correo Electrónico</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($usuario->email); ?>" required placeholder="correo@ejemplo.com">
                    </div>
                </div>

                <!-- Rol -->
                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Rol de Usuario</label>
                    <div class="input-wrapper">
                        <select name="rol" required>
                            <option value="admin" <?php echo ($usuario->rol == 'admin') ? 'selected' : ''; ?>>Administrador</option>
                            <option value="operador" <?php echo ($usuario->rol == 'operador') ? 'selected' : ''; ?>>Operador</option>
                        </select>
                        <i class="fas fa-tag input-icon"></i>
                    </div>
                </div>

                <div id="passwordFields" style="display: none;">
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Nueva Contraseña</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" placeholder="Nueva contraseña">
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="form-buttons">
                    <a href="gestion_usuarios.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Script simple para mostrar/ocultar campos de contraseña
    document.getElementById('changePassword').addEventListener('change', function() {
        const passwordFields = document.getElementById('passwordFields');
        if (this.checked) {
            passwordFields.style.display = 'block';
            passwordFields.classList.add('fade-in');
        } else {
            passwordFields.style.display = 'none';
        }
    });
</script>

<?php include '../templates/footer.php'; ?>