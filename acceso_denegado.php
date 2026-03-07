<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso No Autorizado - ParkSmart</title>
    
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
            overflow: hidden;
        }

        /* Fondo con efecto de rejilla */
        .grid-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(255, 77, 77, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 77, 77, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: -1;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% {
                transform: translateY(0) translateX(0);
            }
            100% {
                transform: translateY(50px) translateX(50px);
            }
        }

        /* Partículas rojas animadas */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: rgba(255, 77, 77, 0.3);
            border-radius: 50%;
            animation: particleFloat 15s infinite;
        }

        @keyframes particleFloat {
            0%, 100% {
                transform: translateY(0) translateX(0);
                opacity: 0.3;
            }
            25% {
                transform: translateY(-100px) translateX(50px);
                opacity: 0.8;
            }
            50% {
                transform: translateY(-50px) translateX(100px);
                opacity: 0.3;
            }
            75% {
                transform: translateY(50px) translateX(50px);
                opacity: 0.8;
            }
        }

        /* Ondas de fondo rojas */
        .waves {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 200px;
            z-index: -1;
            opacity: 0.1;
        }

        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ff4d4d" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,170.7C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
            background-repeat: repeat-x;
            animation: wave 20s linear infinite;
        }

        .wave:nth-child(2) {
            bottom: 20px;
            opacity: 0.5;
            animation: wave 15s linear infinite reverse;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ff6b6b" fill-opacity="1" d="M0,192L48,197.3C96,203,192,213,288,208C384,203,480,181,576,181.3C672,181,768,203,864,208C960,213,1056,203,1152,186.7C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
        }

        @keyframes wave {
            0% { transform: translateX(0); }
            50% { transform: translateX(-25%); }
            100% { transform: translateX(-50%); }
        }

        /* Contenedor principal */
        .error-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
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

        /* Tarjeta de error */
        .error-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 77, 77, 0.2);
            border-radius: 50px;
            padding: 60px;
            box-shadow: 0 25px 50px -12px rgba(255, 77, 77, 0.25);
            position: relative;
            overflow: hidden;
        }

        .error-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 77, 77, 0.1) 0%, transparent 70%);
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

        /* Icono de candado animado */
        .lock-icon {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .lock-icon-main {
            width: 150px;
            height: 150px;
            background: rgba(255, 77, 77, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 70px;
            color: #ff4d4d;
            animation: lockPulse 2s infinite;
            position: relative;
            border: 2px solid rgba(255, 77, 77, 0.3);
        }

        @keyframes lockPulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 30px rgba(255, 77, 77, 0.3);
            }
            50% {
                transform: scale(1.1);
                box-shadow: 0 0 60px rgba(255, 77, 77, 0.6);
            }
        }

        .lock-icon-main i {
            animation: lockShake 3s infinite;
        }

        @keyframes lockShake {
            0%, 100% {
                transform: rotate(0deg);
            }
            5%, 15% {
                transform: rotate(-10deg);
            }
            10%, 20% {
                transform: rotate(10deg);
            }
        }

        /* Código de error */
        .error-code {
            text-align: center;
            margin-bottom: 20px;
            position: relative;
        }

        .error-code h1 {
            font-size: 180px;
            font-weight: 900;
            background: linear-gradient(135deg, #ff4d4d, #ff9f4d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
            text-shadow: 0 10px 30px rgba(255, 77, 77, 0.3);
            animation: glow 3s ease-in-out infinite;
            letter-spacing: -10px;
        }

        @keyframes glow {
            0%, 100% {
                filter: drop-shadow(0 0 20px rgba(255, 77, 77, 0.5));
            }
            50% {
                filter: drop-shadow(0 0 40px rgba(255, 77, 77, 0.8));
            }
        }

        /* Título y mensaje */
        .error-title {
            text-align: center;
            margin-bottom: 20px;
        }

        .error-title h2 {
            font-size: 48px;
            font-weight: 800;
            color: white;
            margin-bottom: 15px;
        }

        .error-title .highlight {
            color: #ff4d4d;
            position: relative;
            display: inline-block;
        }

        .error-title .highlight::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent, #ff4d4d, transparent);
            animation: lineWidth 2s infinite;
        }

        @keyframes lineWidth {
            0%, 100% {
                transform: scaleX(0.5);
                opacity: 0.5;
            }
            50% {
                transform: scaleX(1);
                opacity: 1;
            }
        }

        .error-message {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 40px;
        }

        .error-message p {
            color: #94a3b8;
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        /* Barrera de seguridad animada */
        .security-barrier {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin: 40px 0;
        }

        .barrier-line {
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, transparent, #ff4d4d, transparent);
            animation: barrierPulse 1.5s infinite;
        }

        .barrier-line:nth-child(2) {
            animation-delay: 0.5s;
        }
        .barrier-line:nth-child(3) {
            animation-delay: 1s;
        }
        .barrier-line:nth-child(4) {
            animation-delay: 1.5s;
        }

        @keyframes barrierPulse {
            0%, 100% {
                opacity: 0.3;
                transform: scaleX(0.8);
            }
            50% {
                opacity: 1;
                transform: scaleX(1.2);
            }
        }

        .barrier-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 77, 77, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff4d4d;
            font-size: 24px;
            animation: barrierRotate 3s infinite;
        }

        @keyframes barrierRotate {
            0%, 100% {
                transform: rotate(0deg);
            }
            50% {
                transform: rotate(180deg);
            }
        }

        /* Botones de acción */
        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 40px;
        }

        .btn {
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            border: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff4d4d, #ff9f4d);
            color: white;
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
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(255, 77, 77, 0.4);
        }

        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 77, 77, 0.3);
            color: white;
        }

        .btn-secondary:hover {
            border-color: #ff4d4d;
            background: rgba(255, 77, 77, 0.1);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(255, 77, 77, 0.2);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.1);
            color: white;
        }

        .btn-outline:hover {
            border-color: #ff4d4d;
            color: #ff4d4d;
            transform: translateY(-5px);
        }

        /* Información adicional */
        .info-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 60px;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 77, 77, 0.2);
        }

        .info-item {
            text-align: center;
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
        }

        .info-item:nth-child(1) { animation-delay: 0.2s; }
        .info-item:nth-child(2) { animation-delay: 0.4s; }
        .info-item:nth-child(3) { animation-delay: 0.6s; }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .info-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 77, 77, 0.1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
            color: #ff4d4d;
            transition: all 0.3s ease;
        }

        .info-item:hover .info-icon {
            transform: rotate(360deg) scale(1.1);
            background: rgba(255, 77, 77, 0.2);
        }

        .info-item h4 {
            color: white;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .info-item p {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.6;
        }

        .info-link {
            color: #ff4d4d;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-top: 10px;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .info-link:hover {
            color: #ff9f4d;
            transform: translateX(5px);
        }

        /* Logo flotante */
        .floating-logo {
            position: absolute;
            top: 30px;
            left: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 20;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: rgba(255, 77, 77, 0.2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff4d4d;
            font-size: 22px;
            border: 1px solid rgba(255, 77, 77, 0.3);
        }

        .logo-text {
            font-size: 20px;
            font-weight: 800;
            color: white;
        }

        .logo-text span {
            color: #ff4d4d;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .error-card {
                padding: 30px 20px;
            }

            .error-code h1 {
                font-size: 120px;
                letter-spacing: -5px;
            }

            .error-title h2 {
                font-size: 32px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .info-section {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .security-barrier {
                flex-wrap: wrap;
            }

            .barrier-line {
                width: 50px;
            }
        }

        @media (max-width: 480px) {
            .error-code h1 {
                font-size: 100px;
            }

            .error-title h2 {
                font-size: 24px;
            }

            .lock-icon-main {
                width: 120px;
                height: 120px;
                font-size: 50px;
            }
        }
    </style>
</head>
<body>
    <!-- Fondo animado -->
    <div class="grid-overlay"></div>
    
    <div class="particles">
        <div class="particle" style="top: 20%; left: 10%; animation-duration: 8s;"></div>
        <div class="particle" style="top: 60%; left: 80%; animation-duration: 12s;"></div>
        <div class="particle" style="top: 40%; left: 30%; animation-duration: 10s;"></div>
        <div class="particle" style="top: 70%; left: 20%; animation-duration: 15s;"></div>
        <div class="particle" style="top: 30%; left: 70%; animation-duration: 9s;"></div>
        <div class="particle" style="top: 80%; left: 40%; animation-duration: 11s;"></div>
        <div class="particle" style="top: 50%; left: 60%; animation-duration: 13s;"></div>
    </div>

    <div class="waves">
        <div class="wave"></div>
        <div class="wave"></div>
    </div>

    <!-- Logo flotante -->
    <div class="floating-logo">
        <div class="logo-icon">
            <i class="fas fa-parking"></i>
        </div>
        <div class="logo-text">Park<span>Smart</span></div>
    </div>

    <!-- Contenedor principal -->
    <div class="error-container">
        <div class="error-card">
            <!-- Icono de candado animado -->
            <div class="lock-icon">
                <div class="lock-icon-main">
                    <i class="fas fa-lock"></i>
                </div>
            </div>

            <!-- Código de error -->
            <div class="error-code">
                <h1>403</h1>
            </div>

            <!-- Título y mensaje -->
            <div class="error-title">
                <h2>
                    <span class="highlight">Acceso No Autorizado</span>
                </h2>
            </div>

            <div class="error-message">
                <p>Lo sentimos, no tienes permisos para acceder a esta página.</p>
                <p style="font-size: 16px;">Esta área está restringida y requiere privilegios especiales.</p>
            </div>

            <!-- Barrera de seguridad animada -->
            <div class="security-barrier">
                <div class="barrier-line"></div>
                <div class="barrier-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="barrier-line"></div>
                <div class="barrier-icon">
                    <i class="fas fa-ban"></i>
                </div>
                <div class="barrier-line"></div>
            </div>

            <!-- Botones de acción -->
            <div class="action-buttons">
                <button class="btn btn-primary" onclick="history.back()">
                    <i class="fas fa-arrow-left"></i>
                    Volver atrás
                </button>
                <a href="index.html" class="btn btn-secondary">
                    <i class="fas fa-home"></i>
                    Ir al inicio
                </a>
                <a href="login.html" class="btn btn-outline">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar sesión
                </a>
            </div>

            <!-- Información adicional -->
            <div class="info-section">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h4>¿Necesitas acceso?</h4>
                    <p>Contacta al administrador del sistema para solicitar permisos adicionales.</p>
                    <a href="#" class="info-link">Solicitar acceso <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <h4>¿Qué pasó?</h4>
                    <p>Tu cuenta no tiene los permisos necesarios para ver esta página.</p>
                    <a href="#" class="info-link">Más información <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4>Soporte</h4>
                    <p>Si crees que esto es un error, contacta a nuestro equipo de soporte.</p>
                    <a href="#" class="info-link">Contactar soporte <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Redirigir después de cierto tiempo (opcional)
        // setTimeout(() => {
        //     window.location.href = 'index.html';
        // }, 10000); // 10 segundos

        // Animación adicional para el candado
        const lock = document.querySelector('.lock-icon-main');
        setInterval(() => {
            lock.style.transform = 'scale(1.1)';
            setTimeout(() => {
                lock.style.transform = 'scale(1)';
            }, 200);
        }, 3000);

        // Efecto de escritura en el mensaje (opcional)
        const messages = [
            "Acceso restringido",
            "Permisos insuficientes",
            "Área prohibida"
        ];
        let index = 0;
        const highlight = document.querySelector('.highlight');
        
        setInterval(() => {
            index = (index + 1) % messages.length;
            highlight.style.opacity = '0';
            setTimeout(() => {
                highlight.textContent = messages[index];
                highlight.style.opacity = '1';
            }, 300);
        }, 3000);
    </script>
</body>
</html>