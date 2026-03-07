<?php
require_once '../autorizacion/auth.php';
require_once '../modelos/ParqueosModelo.php';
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

$id_parqueo = Crypto::decrypt($_GET['id_parqueo']);
if (empty($id_parqueo) || !is_numeric($id_parqueo) || $id_parqueo <= 0) {
    header("Location: gestion_salidas_vehiculos.php");
    exit();
}

$modelo = new ParqueosModelo();
$parqueo = $modelo->obtenerParqueoPorIdParaPagar($id_parqueo);
if (!$parqueo) {
    header("Location: gestion_salidas_vehiculos.php");
    exit();
}


include '../templates/header.php';
?>

<style>
    /* Estilos Premium para el Formulario de Pago */
    .payment-container {
        max-width: 500px;
        margin: 40px auto;
        padding: 0 20px;
        animation: fadeInDown 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .payment-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(0, 255, 157, 0.2);
        border-radius: 40px;
        padding: 40px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        position: relative;
        overflow: hidden;
    }

    .payment-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0, 255, 157, 0.05), transparent 70%);
        pointer-events: none;
    }

    .payment-header {
        text-align: center;
        margin-bottom: 35px;
    }

    .payment-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 35px;
        color: #0f172a;
        box-shadow: 0 10px 20px rgba(0, 255, 157, 0.3);
    }

    .payment-header h1 {
        font-size: 28px;
        font-weight: 800;
        background: linear-gradient(135deg, #00ff9d, #00b8ff);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .payment-header p {
        color: #94a3b8;
        font-size: 16px;
    }

    .form-group {
        margin-bottom: 25px;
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
        color: #00ff9d;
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

    .form-control {
        width: 100%;
        padding: 16px 20px 16px 55px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 18px;
        color: white;
        font-size: 16px;
        transition: all 0.3s ease;
        outline: none;
    }

    .form-control:focus {
        border-color: #00ff9d;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 0 20px rgba(0, 255, 157, 0.1);
    }

    .form-control:disabled,
    .form-control[readonly] {
        background: rgba(255, 255, 255, 0.02);
        color: #94a3b8;
        border-color: rgba(255, 255, 255, 0.05);
        cursor: not-allowed;
    }

    select.form-control {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2300ff9d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 20px center;
        background-size: 16px;
    }

    /* Fix para visibilidad de opciones en navegadores con tema claro/oscuro */
    select.form-control option {
        background-color: #1e293b;
        color: white;
        padding: 10px;
    }

    .total-display {
        background: rgba(0, 255, 157, 0.05);
        border: 2px dashed rgba(0, 255, 157, 0.3);
        padding: 20px;
        border-radius: 20px;
        text-align: center;
        margin-top: 30px;
    }

    .total-label {
        color: #94a3b8;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .total-amount {
        color: #00ff9d;
        font-size: 36px;
        font-weight: 800;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 35px;
    }

    .btn {
        flex: 1;
        padding: 16px;
        border-radius: 20px;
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
        box-shadow: 0 10px 25px rgba(0, 255, 157, 0.3);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.05);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.1);
        text-decoration: none;
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: #ff4d4d;
        color: #ff4d4d;
    }

    @media (max-width: 480px) {
        .form-actions {
            flex-direction: column;
            gap: 15px;
        }

        .btn {
            width: 100%;
        }
    }
</style>

<div class="payment-container">
    <div class="payment-card">
        <div class="payment-header">
            <div class="payment-icon">
                <i class="fas fa-receipt"></i>
            </div>
            <h1>Registrar Pago</h1>
            <p>Finaliza la transacción del parqueo #<?php echo $id_parqueo ? htmlspecialchars($id_parqueo) : '---'; ?></p>
        </div>

        <form action="../controladores/registroPagoControlador.php" method="POST">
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
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <div class="form-group">
                <label>
                    <i class="fas fa-wallet"></i>
                    Método de Pago
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-credit-card input-icon"></i>
                    <select name="metodo_pago" class="form-control" required>
                        <option value="" disabled selected>Selecciona un método</option>
                        <option value="efectivo">Efectivo</option>
                        <option value="transferencia">Transferencia</option>
                        <option value="tarjeta">Tarjeta (Débito/Crédito)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>
                    <i class="fas fa-money-bill-wave"></i>
                    Total a Pagar
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-dollar-sign input-icon"></i>
                    <input type="text" class="form-control" name="monto" value="<?php echo $parqueo->total; ?>" readonly>
                </div>
            </div>

            <div class="total-display">
                <div class="total-label">Monto total de la transacción</div>
                <div class="total-amount">$<?php echo $parqueo->total; ?></div>
            </div>

            <div class="form-actions">
                <a href="gestion_salidas_vehiculos.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check-circle"></i>
                    Confirmar Pago
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../templates/footer.php'; ?>