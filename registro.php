<?php
require_once 'conexion/session.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario - ParkSmart</title>

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* Fondo con efecto de burbujas */
        .bubbles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bubble {
            position: absolute;
            background: rgba(0, 255, 157, 0.1);
            border-radius: 50%;
            animation: bubbleFloat 20s infinite;
        }

        @keyframes bubbleFloat {

            0%,
            100% {
                transform: translateY(0) translateX(0) scale(1);
            }

            25% {
                transform: translateY(-100px) translateX(50px) scale(1.2);
            }

            50% {
                transform: translateY(-50px) translateX(100px) scale(1);
            }

            75% {
                transform: translateY(50px) translateX(50px) scale(0.8);
            }
        }

        /* Ondas de fondo */
        .waves {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 200px;
            z-index: -1;
            opacity: 0.2;
        }

        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%2300ff9d" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,170.7C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
            background-repeat: repeat-x;
            animation: wave 20s linear infinite;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid var(--success);
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid var(--danger);
        }

        .wave:nth-child(2) {
            bottom: 20px;
            opacity: 0.5;
            animation: wave 15s linear infinite reverse;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%2300b8ff" fill-opacity="1" d="M0,192L48,197.3C96,203,192,213,288,208C384,203,480,181,576,181.3C672,181,768,203,864,208C960,213,1056,203,1152,186.7C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
        }

        @keyframes wave {
            0% {
                transform: translateX(0);
            }

            50% {
                transform: translateX(-25%);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* Contenedor principal */
        .register-container {
            max-width: 1100px;
            width: 95%;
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

        /* Tarjeta de registro */
        .register-card {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 255, 157, 0.2);
            border-radius: 50px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 255, 157, 0.25);
        }

        /* Lado izquierdo - Formulario */
        .form-side {
            padding: 50px 45px;
            background: rgba(15, 23, 42, 0.8);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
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

        .logo-text h2 {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo-text p {
            font-size: 12px;
            color: #94a3b8;
        }

        .form-header {
            margin-bottom: 30px;
        }

        .form-header h3 {
            font-size: 28px;
            font-weight: 800;
            color: white;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #94a3b8;
            font-size: 14px;
        }

        .form-header p a {
            color: #00ff9d;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .form-header p a:hover {
            color: #00b8ff;
        }

        /* Barra de progreso */
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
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
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
            border: 2px solid rgba(255, 255, 255, 0.1);
        }

        .step.active {
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            color: #0f172a;
            border-color: #00ff9d;
            animation: stepPulse 2s infinite;
        }

        @keyframes stepPulse {

            0%,
            100% {
                box-shadow: 0 0 10px rgba(0, 255, 157, 0.5);
            }

            50% {
                box-shadow: 0 0 20px rgba(0, 255, 157, 0.8);
            }
        }

        .step.completed {
            background: #00ff9d;
            color: #0f172a;
            border-color: #00ff9d;
        }

        /* Formulario */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group {
            position: relative;
            margin-bottom: 5px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-group label {
            display: block;
            color: white;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group label i {
            color: #00ff9d;
            margin-right: 5px;
            font-size: 12px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px 20px 15px 45px;
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            font-size: 14px;
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.3s ease;
        }

        .form-group select {
            appearance: none;
            cursor: pointer;
        }

        .form-group select option {
            background: #1e293b;
            color: white;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #00ff9d;
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 30px rgba(0, 255, 157, 0.2);
        }

        .input-icon {
            position: absolute;
            left: 20px;
            top: 45px;
            transform: translateY(-50%);
            color: #00ff9d;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus+.input-icon,
        .form-group select:focus+.input-icon {
            transform: translateY(-50%) scale(1.1);
            color: #00b8ff;
        }

        .password-strength {
            margin-top: 10px;
        }

        .strength-bar {
            display: flex;
            gap: 5px;
            margin-bottom: 5px;
        }

        .strength-segment {
            height: 5px;
            flex: 1;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .strength-segment.active {
            background: linear-gradient(90deg, #ff4d4d, #ffb800, #00ff9d);
        }

        .strength-text {
            font-size: 11px;
            color: #94a3b8;
        }

        /* Términos y condiciones */
        .terms-group {
            margin: 25px 0;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #94a3b8;
            font-size: 14px;
            cursor: pointer;
        }

        .checkbox-container input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #00ff9d;
            cursor: pointer;
        }

        .checkbox-container a {
            color: #00ff9d;
            text-decoration: none;
            font-weight: 600;
        }

        .checkbox-container a:hover {
            color: #00b8ff;
        }

        /* Botón de registro */
        .register-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            border: none;
            border-radius: 30px;
            color: #0f172a;
            font-size: 16px;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .register-btn::before {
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

        .register-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 255, 157, 0.4);
        }

        .register-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .register-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Lado derecho - Beneficios */
        .benefits-side {
            padding: 50px 40px;
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.05), rgba(0, 184, 255, 0.05));
            display: flex;
            flex-direction: column;
        }

        .benefits-header {
            margin-bottom: 40px;
        }

        .benefits-header h3 {
            font-size: 28px;
            font-weight: 800;
            color: white;
            margin-bottom: 10px;
        }

        .benefits-header p {
            color: #94a3b8;
            font-size: 14px;
        }

        .benefits-list {
            display: flex;
            flex-direction: column;
            gap: 25px;
            margin-bottom: 40px;
            flex: 1;
        }

        .benefit-item {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            animation: slideIn 0.5s ease forwards;
            opacity: 0;
        }

        .benefit-item:nth-child(1) {
            animation-delay: 0.2s;
        }

        .benefit-item:nth-child(2) {
            animation-delay: 0.4s;
        }

        .benefit-item:nth-child(3) {
            animation-delay: 0.6s;
        }

        .benefit-item:nth-child(4) {
            animation-delay: 0.8s;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .benefit-icon {
            width: 50px;
            height: 50px;
            background: rgba(0, 255, 157, 0.1);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #00ff9d;
            font-size: 22px;
            transition: all 0.3s ease;
        }

        .benefit-item:hover .benefit-icon {
            transform: rotate(360deg) scale(1.1);
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            color: #0f172a;
        }

        .benefit-content h4 {
            color: white;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .benefit-content p {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.5;
        }

        /* Testimonial */
        .testimonial {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(0, 255, 157, 0.2);
            border-radius: 25px;
            padding: 25px;
            margin-top: auto;
        }

        .testimonial-text {
            color: white;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
            font-style: italic;
        }

        .testimonial-text i {
            color: #00ff9d;
            margin-right: 5px;
            font-size: 12px;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0f172a;
            font-weight: 700;
            font-size: 18px;
        }

        .author-info h5 {
            color: white;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .author-info p {
            color: #94a3b8;
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .register-card {
                grid-template-columns: 1fr;
            }

            .form-side {
                padding: 40px 30px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: span 1;
            }

            .benefits-side {
                padding: 40px 30px;
            }
        }

        @media (max-width: 480px) {
            .form-side {
                padding: 30px 20px;
            }

            .progress-steps {
                margin-bottom: 30px;
            }

            .form-header h3 {
                font-size: 24px;
            }

            .checkbox-container {
                font-size: 12px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>
    <!-- Burbujas animadas -->
    <div class="bubbles">
        <div class="bubble" style="top: 20%; left: 10%; width: 200px; height: 200px; animation-duration: 15s;"></div>
        <div class="bubble" style="top: 60%; right: 10%; width: 300px; height: 300px; animation-duration: 20s;"></div>
        <div class="bubble" style="bottom: 20%; left: 20%; width: 150px; height: 150px; animation-duration: 12s;"></div>
    </div>

    <!-- Ondas de fondo -->
    <div class="waves">
        <div class="wave"></div>
        <div class="wave"></div>
    </div>

    <!-- Contenedor principal -->
    <div class="register-container">
        <div class="register-card">
            <!-- Lado izquierdo - Formulario -->
            <div class="form-side">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-parking"></i>
                    </div>
                    <div class="logo-text">
                        <h2>ParkSmart</h2>
                        <p>Sistema Inteligente de Parqueaderos</p>
                    </div>
                </div>

                <div class="form-header">
                    <h3>Crear cuenta gratuita</h3>
                    <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a></p>
                </div>


                <!-- Formulario -->
                <form id="registerForm" action="controladores/registroControlador.php" method="post">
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
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label><i class="fas fa-user"></i> Nombre Completo</label>
                            <input type="text" id="firstName" name="nombre" placeholder="Tu nombre" required>
                            <i class="fas fa-user input-icon"></i>
                        </div>
                        <div class="form-group full-width">
                            <label><i class="fas fa-envelope"></i> Correo electrónico</label>
                            <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" required>
                            <i class="fas fa-envelope input-icon"></i>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Contraseña</label>
                            <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" required onkeyup="checkPasswordStrength()">
                            <i class="fas fa-lock input-icon"></i>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-check-circle"></i> Confirmar contraseña</label>
                            <input type="password" id="confirmPassword" name="repetir_password" placeholder="Repite tu contraseña" required>
                            <i class="fas fa-check-circle input-icon"></i>
                        </div>
                    </div>

                    <!-- Indicador de fortaleza de contraseña -->
                    <div class="password-strength" id="passwordStrength">
                        <div class="strength-bar">
                            <div class="strength-segment"></div>
                            <div class="strength-segment"></div>
                            <div class="strength-segment"></div>
                            <div class="strength-segment"></div>
                        </div>
                        <span class="strength-text">Ingresa una contraseña segura</span>
                    </div>

                    <!-- Términos y condiciones -->
                    <div class="terms-group">
                        <label class="checkbox-container">
                            <input type="checkbox" id="terms" required>
                            Acepto los <a href="#">Términos y condiciones</a> y la <a href="#">Política de privacidad</a>
                        </label>
                    </div>

                    <!-- Botón de registro -->
                    <button type="submit" class="register-btn" id="registerBtn">
                        <i class="fas fa-user-plus"></i>
                        Crear cuenta gratuita
                    </button>
                </form>

                <div class="login-footer" style="text-align: center; margin-top: 20px;">
                    <p style="color: #94a3b8; font-size: 14px;">¿Ya tienes una cuenta? <a href="login.php" style="color: #00ff9d; text-decoration: none; font-weight: 700;">Inicia sesión aquí</a></p>
                </div>
            </div>

            <!-- Lado derecho - Beneficios -->
            <div class="benefits-side">
                <div class="benefits-header">
                    <h3>¿Por qué elegirnos?</h3>
                    <p>Descubre todos los beneficios de ser miembro ParkSmart</p>
                </div>

                <div class="benefits-list">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Reservas anticipadas</h4>
                            <p>Asegura tu espacio con hasta 24 horas de anticipación sin costo adicional</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-percent"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Descuentos exclusivos</h4>
                            <p>Hasta 15% de descuento en tarifas para miembros registrados</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Programa VIP</h4>
                            <p>Acumula puntos por cada estacionamiento y canjea por servicios gratuitos</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Seguro incluido</h4>
                            <p>Tu vehículo está protegido con nuestro seguro contra robo y daños</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial -->
                <div class="testimonial">
                    <div class="testimonial-text">
                        <i class="fas fa-quote-left"></i>
                        Desde que uso ParkSmart, nunca he tenido problemas para encontrar estacionamiento. El sistema de reservas es increíblemente útil y los descuentos para miembros son excelentes.
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <span>MC</span>
                        </div>
                        <div class="author-info">
                            <h5>María Contreras</h5>
                            <p>Cliente VIP desde 2023</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Función para verificar fortaleza de contraseña
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const segments = document.querySelectorAll('.strength-segment');
            const strengthText = document.querySelector('.strength-text');

            let strength = 0;

            // Criterios de fortaleza
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;

            // Actualizar barras
            segments.forEach((segment, index) => {
                if (index < strength) {
                    segment.classList.add('active');
                } else {
                    segment.classList.remove('active');
                }
            });

            // Actualizar texto
            const messages = [
                'Contraseña muy débil',
                'Contraseña débil',
                'Contraseña moderada',
                'Contraseña fuerte',
                'Contraseña muy fuerte'
            ];
            strengthText.textContent = messages[strength];
        }

        // Animación de entrada para los beneficios
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateX(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.benefit-item').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>

</html>