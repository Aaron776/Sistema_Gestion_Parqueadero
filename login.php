<?php require_once 'conexion/session.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ParkSmart - Iniciar Sesión</title>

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
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Fondo animado con partículas */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease-out;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            filter: blur(1px);
            animation: float 15s infinite;
            opacity: 0.3;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) translateX(0);
            }

            25% {
                transform: translateY(-100px) translateX(50px);
            }

            50% {
                transform: translateY(-50px) translateX(100px);
            }

            75% {
                transform: translateY(50px) translateX(50px);
            }
        }

        /* Ondas de fondo */
        .waves {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 200px;
            z-index: 1;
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
        .login-container {
            width: 100%;
            max-width: 440px;
            z-index: 10;
            animation: slideUp 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from {
                transform: translateY(100px) scale(0.8);
                opacity: 0;
            }

            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        /* Tarjeta de login */
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
            padding: 48px 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 157, 0.1), transparent);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% {
                left: -100%;
            }

            20% {
                left: 100%;
            }

            100% {
                left: 100%;
            }
        }

        /* Logo y título */
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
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

        .login-header h1 {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .login-header p {
            color: #94a3b8;
            font-size: 14px;
            font-weight: 500;
        }

        /* Formulario */
        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-group i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #00ff9d;
            font-size: 18px;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .form-group input {
            width: 100%;
            padding: 18px 20px 18px 55px;
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            font-size: 15px;
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #00ff9d;
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 30px rgba(0, 255, 157, 0.2);
        }

        .form-group input:focus+i {
            transform: translateY(-50%) scale(1.1);
            color: #00b8ff;
        }

        .form-group input::placeholder {
            color: #64748b;
            font-weight: 400;
        }

        /* Opciones del formulario */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
            font-size: 14px;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #00ff9d;
            cursor: pointer;
        }

        .forgot-password {
            color: #00ff9d;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        .forgot-password::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            transition: width 0.3s ease;
        }

        .forgot-password:hover {
            color: #00b8ff;
        }

        .forgot-password:hover::after {
            width: 100%;
        }

        /* Botón de login */
        .login-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            border: none;
            border-radius: 20px;
            color: #0f172a;
            font-size: 16px;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .login-btn::before {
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

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 255, 157, 0.4);
        }

        .login-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .login-btn:active {
            transform: translateY(0);
        }

        /* Divisor */
        .divider {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #94a3b8;
            font-size: 14px;
            margin: 25px 0;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        /* Opciones de acceso rápido */
        .quick-access {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }

        .quick-btn {
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            color: white;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quick-btn i {
            color: #00ff9d;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .quick-btn:hover {
            background: rgba(0, 255, 157, 0.1);
            border-color: #00ff9d;
            transform: translateY(-3px);
        }

        .quick-btn:hover i {
            transform: rotate(10deg) scale(1.2);
            color: #00b8ff;
        }

        /* Registro */
        .signup-link {
            text-align: center;
            color: #94a3b8;
            font-size: 15px;
        }

        .signup-link a {
            color: #00ff9d;
            text-decoration: none;
            font-weight: 700;
            margin-left: 5px;
            position: relative;
        }

        .signup-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            transition: width 0.3s ease;
        }

        .signup-link a:hover::after {
            width: 100%;
        }

        /* Footer */
        .login-footer {
            margin-top: 30px;
            text-align: center;
            color: #64748b;
            font-size: 12px;
        }

        .login-footer a {
            color: #94a3b8;
            text-decoration: none;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #00ff9d;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-container {
                padding: 20px;
            }

            .login-card {
                padding: 40px 25px;
            }

            .quick-access {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Partículas animadas -->
    <div class="particles">
        <div class="particle" style="top: 20%; left: 10%; width: 6px; height: 6px; animation-duration: 8s;"></div>
        <div class="particle" style="top: 60%; left: 80%; width: 10px; height: 10px; animation-duration: 12s;"></div>
        <div class="particle" style="top: 40%; left: 30%; width: 4px; height: 4px; animation-duration: 10s;"></div>
        <div class="particle" style="top: 70%; left: 20%; width: 8px; height: 8px; animation-duration: 15s;"></div>
        <div class="particle" style="top: 30%; left: 70%; width: 12px; height: 12px; animation-duration: 9s;"></div>
        <div class="particle" style="top: 80%; left: 40%; width: 5px; height: 5px; animation-duration: 11s;"></div>
        <div class="particle" style="top: 50%; left: 60%; width: 7px; height: 7px; animation-duration: 13s;"></div>
    </div>

    <!-- Ondas de fondo -->
    <div class="waves">
        <div class="wave"></div>
        <div class="wave"></div>
    </div>

    <!-- Contenedor de login -->
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-icon">
                    <i class="fas fa-parking"></i>
                </div>
                <h1>ParkSmart</h1>
                <p>Inicia sesión en tu cuenta</p>
            </div>

            <form id="loginForm" action="controladores/loginControlador.php" method="POST">
                <?php if (isset($_SESSION['errores'])) : ?>
                    <div class="alert alert-danger" style="flex-direction: column; align-items: flex-start;">
                        <?php foreach ($_SESSION['errores'] as $error) : ?>
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                                <i class="fas fa-exclamation-circle"></i>
                                <span><?= htmlspecialchars(is_array($error) ? implode(", ", $error) : $error) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php unset($_SESSION['errores']); ?>
                <?php endif; ?>
                <div class="form-group">
                    <i class="far fa-envelope"></i>
                    <input type="email" name="email" placeholder="Correo electrónico" required>
                </div>

                <div class="form-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Contraseña" required>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox"> Recordarme
                    </label>
                    <a href="recuperar_password.php" class="forgot-password">¿Olvidaste tu contraseña?</a>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                    Iniciar Sesión
                </button>

                <div class="divider">
                    <span class="divider-line"></span>
                    <span>o accede con</span>
                    <span class="divider-line"></span>
                </div>

                <div class="quick-access">
                    <button type="button" class="quick-btn">
                        <i class="fab fa-google"></i>
                        Google
                    </button>
                    <button type="button" class="quick-btn">
                        <i class="fab fa-microsoft"></i>
                        Microsoft
                    </button>
                </div>

                <div class="signup-link">
                    ¿No tienes una cuenta?
                    <a href="registro.php">Regístrate aquí</a>
                </div>
            </form>
        </div>

        <div class="login-footer">
            <a href="#">Términos y condiciones</a>
            <a href="#">Política de privacidad</a>
            <a href="#">Ayuda</a>
            <p style="margin-top: 10px;">© 2024 ParkSmart. Todos los derechos reservados.</p>
        </div>
    </div>

    <script>
        // Animación de entrada para los campos
        const inputs = document.querySelectorAll('.form-group input');
        inputs.forEach((input, index) => {
            input.style.animation = `fadeIn 0.5s ease forwards ${index * 0.1 + 0.5}s`;
            input.style.opacity = '0';
        });

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        // Efecto de escritura en el placeholder (opcional)
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                to { opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>

</html>