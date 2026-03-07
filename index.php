<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ParkSmart - Bienvenido</title>
    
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
            background: #0f172a;
            min-height: 100vh;
            overflow-x: hidden;
            color: white;
        }

        /* Fondo con animación de cuadrícula */
        .grid-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 255, 157, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 157, 0.05) 1px, transparent 1px);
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

        /* Partículas flotantes */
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
            background: rgba(0, 255, 157, 0.3);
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

        /* Ondas de fondo */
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

        .wave:nth-child(3) {
            bottom: 40px;
            opacity: 0.3;
            animation: wave 18s linear infinite;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23f59e0b" fill-opacity="1" d="M0,64L48,74.7C96,85,192,107,288,112C384,117,480,107,576,112C672,117,768,139,864,138.7C960,139,1056,117,1152,112C1248,107,1344,117,1392,122.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
        }

        @keyframes wave {
            0% { transform: translateX(0); }
            50% { transform: translateX(-25%); }
            100% { transform: translateX(-50%); }
        }

        /* Header/Navegación */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 100;
            backdrop-filter: blur(10px);
            background: rgba(15, 23, 42, 0.8);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            animation: slideDown 1s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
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
            animation: rotate 10s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        .logo-text {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 40px;
        }

        .nav-links a {
            color: #94a3b8;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: #00ff9d;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-outline {
            padding: 12px 28px;
            border: 2px solid rgba(0, 255, 157, 0.3);
            border-radius: 30px;
            background: transparent;
            color: #00ff9d;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline:hover {
            border-color: #00ff9d;
            background: rgba(0, 255, 157, 0.1);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 255, 157, 0.2);
        }

        .btn-primary {
            padding: 12px 28px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            border: none;
            border-radius: 30px;
            color: #0f172a;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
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

        /* Contenedor principal */
        .hero-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 50px;
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
        }

        /* Contenido izquierdo */
        .hero-content {
            flex: 1;
            max-width: 600px;
            animation: slideRight 1s ease;
        }

        @keyframes slideRight {
            from {
                transform: translateX(-100px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .badge {
            display: inline-block;
            padding: 10px 20px;
            background: rgba(0, 255, 157, 0.1);
            border: 1px solid rgba(0, 255, 157, 0.3);
            border-radius: 30px;
            color: #00ff9d;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 30px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .hero-content h1 {
            font-size: 64px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .hero-content h1 span {
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            animation: glow 3s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% {
                filter: drop-shadow(0 0 5px rgba(0, 255, 157, 0.5));
            }
            50% {
                filter: drop-shadow(0 0 20px rgba(0, 255, 157, 0.8));
            }
        }

        .hero-content p {
            font-size: 18px;
            color: #94a3b8;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            margin-bottom: 50px;
        }

        .cta-button {
            padding: 18px 40px;
            font-size: 18px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .cta-button.primary {
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            color: #0f172a;
        }

        .cta-button.primary::before {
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

        .cta-button.primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .cta-button.primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 255, 157, 0.4);
        }

        .cta-button.secondary {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            color: white;
        }

        .cta-button.secondary:hover {
            border-color: #00ff9d;
            background: rgba(0, 255, 157, 0.1);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 255, 157, 0.2);
        }

        .stats {
            display: flex;
            gap: 50px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 36px;
            font-weight: 800;
            color: #00ff9d;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #94a3b8;
            font-size: 14px;
            font-weight: 500;
        }

        /* Contenido derecho (ilustración) */
        .hero-illustration {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: slideLeft 1s ease;
            position: relative;
        }

        @keyframes slideLeft {
            from {
                transform: translateX(100px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .illustration-container {
            position: relative;
            width: 500px;
            height: 500px;
        }

        .floating-card {
            position: absolute;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            padding: 20px;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(2deg);
            }
        }

        .card-1 {
            top: 50px;
            left: 50px;
            width: 200px;
            animation-delay: 0s;
        }

        .card-2 {
            top: 200px;
            right: 30px;
            width: 220px;
            animation-delay: 2s;
        }

        .card-3 {
            bottom: 50px;
            left: 100px;
            width: 180px;
            animation-delay: 1s;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .card-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #00ff9d;
        }

        .card-dot.red {
            background: #ff4d4d;
        }

        .card-dot.orange {
            background: #f59e0b;
        }

        .card-line {
            height: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            margin: 8px 0;
        }

        .card-line.small {
            width: 60%;
        }

        .parking-icon {
            font-size: 40px;
            color: #00ff9d;
            margin: 10px 0;
        }

        /* Características */
        .features {
            padding: 100px 50px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .section-title h2 span {
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-title p {
            color: #94a3b8;
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 50px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 30px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s ease;
            animation: fadeIn 0.8s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: 0 20px 40px rgba(0, 255, 157, 0.15);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: rgba(0, 255, 157, 0.1);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 36px;
            color: #00ff9d;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: rotate(360deg) scale(1.1);
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            color: #0f172a;
        }

        .feature-card h3 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #94a3b8;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 60px 50px 30px;
            margin-top: 50px;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 50px;
            margin-bottom: 50px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .footer-logo .logo-icon {
            width: 40px;
            height: 40px;
            font-size: 18px;
        }

        .footer-logo span {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .footer-description {
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #00ff9d;
            color: #0f172a;
            transform: translateY(-5px);
        }

        .footer-column h4 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 10px;
        }

        .footer-column ul li a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-column ul li a:hover {
            color: #00ff9d;
            padding-left: 5px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            color: #94a3b8;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero-container {
                flex-direction: column;
                text-align: center;
                padding-top: 100px;
            }

            .hero-content h1 {
                font-size: 48px;
            }

            .cta-buttons {
                justify-content: center;
            }

            .stats {
                justify-content: center;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 20px;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                display: none;
            }

            .hero-content h1 {
                font-size: 36px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .cta-buttons {
                flex-direction: column;
            }

            .stats {
                flex-direction: column;
                gap: 20px;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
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
    </style>
</head>
<body>
    <!-- Fondo animado -->
    <div class="grid-background"></div>
    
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
        <div class="wave"></div>
    </div>

    <!-- Navegación -->
    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-parking"></i>
            </div>
            <span class="logo-text">ParkSmart</span>
        </div>
        <div class="nav-links">
            <a href="#">Inicio</a>
            <a href="#">Características</a>
            <a href="#">Cómo funciona</a>
            <a href="#">Precios</a>
            <a href="#">Contacto</a>
        </div>
        <div class="nav-buttons">
            <a href="login.php" class="btn-outline">Iniciar Sesión</a>
            <a href="registro.php" class="btn-primary">Registrarse</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-container">
        <div class="hero-content">
            <div class="badge">
                <i class="fas fa-star" style="margin-right: 8px;"></i>
                Gestión Inteligente de Parqueaderos
            </div>
            <h1>
                La forma más <span>inteligente</span><br>
                de gestionar tu parqueadero
            </h1>
            <p>
                Optimiza la ocupación, reduce tiempos de espera y maximiza tus ingresos 
                con nuestro sistema de gestión de parqueaderos en tiempo real.
            </p>
            <div class="cta-buttons">
                <a href="registro.html" class="cta-button primary">
                    <i class="fas fa-rocket"></i>
                    Comenzar ahora
                </a>
                <a href="login.html" class="cta-button secondary">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar sesión
                </a>
            </div>
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number">+10k</div>
                    <div class="stat-label">Usuarios activos</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">+500</div>
                    <div class="stat-label">Parqueaderos</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Satisfacción</div>
                </div>
            </div>
        </div>
        <div class="hero-illustration">
            <div class="illustration-container">
                <!-- Tarjetas flotantes -->
                <div class="floating-card card-1">
                    <div class="card-header">
                        <div class="card-dot"></div>
                        <div class="card-dot red"></div>
                        <div class="card-dot orange"></div>
                    </div>
                    <div class="parking-icon">
                        <i class="fas fa-parking"></i>
                    </div>
                    <div class="card-line" style="width: 100%;"></div>
                    <div class="card-line" style="width: 80%;"></div>
                    <div class="card-line small"></div>
                </div>

                <div class="floating-card card-2">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span style="color: #00ff9d; font-weight: 700;">Ocupación</span>
                        <span style="color: white; font-weight: 700;">78%</span>
                    </div>
                    <div style="width: 100%; height: 10px; background: rgba(255,255,255,0.1); border-radius: 10px; overflow: hidden;">
                        <div style="width: 78%; height: 100%; background: linear-gradient(135deg, #00ff9d, #00b8ff); border-radius: 10px;"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 15px;">
                        <span style="color: #94a3b8;">Disponible</span>
                        <span style="color: white;">22%</span>
                    </div>
                </div>

                <div class="floating-card card-3">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-car" style="color: #00ff9d;"></i>
                        <div style="flex: 1;">
                            <div style="color: white; font-weight: 700;">ABC-123</div>
                            <div style="color: #94a3b8; font-size: 12px;">Toyota Corolla</div>
                        </div>
                        <div style="color: #00ff9d;">2h</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Características -->
    <section class="features">
        <div class="section-title">
            <h2>Todo lo que necesitas en <span>un solo lugar</span></h2>
            <p>Gestiona tu parqueadero de manera eficiente con nuestras herramientas avanzadas</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Monitoreo en Tiempo Real</h3>
                <p>Visualiza la ocupación de tu parqueadero en tiempo real desde cualquier dispositivo.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Reportes Avanzados</h3>
                <p>Genera informes detallados de ingresos, ocupación y tendencias de uso.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>App Móvil</h3>
                <p>Gestiona tu parqueadero desde cualquier lugar con nuestra app móvil.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Seguridad Garantizada</h3>
                <p>Tus datos están protegidos con los más altos estándares de seguridad.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3>Pagos Integrados</h3>
                <p>Acepta múltiples métodos de pago de forma segura y automatizada.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Gestión de Usuarios</h3>
                <p>Administra clientes, empleados y roles con permisos personalizados.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div>
                <div class="footer-logo">
                    <div class="logo-icon">
                        <i class="fas fa-parking"></i>
                    </div>
                    <span>ParkSmart</span>
                </div>
                <p class="footer-description">
                    Transformando la gestión de parqueaderos con tecnología inteligente y soluciones innovadoras.
                </p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Producto</h4>
                <ul>
                    <li><a href="#">Características</a></li>
                    <li><a href="#">Precios</a></li>
                    <li><a href="#">Integraciones</a></li>
                    <li><a href="#">Actualizaciones</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Compañía</h4>
                <ul>
                    <li><a href="#">Sobre nosotros</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Carreras</a></li>
                    <li><a href="#">Contacto</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Soporte</h4>
                <ul>
                    <li><a href="#">Centro de ayuda</a></li>
                    <li><a href="#">Documentación</a></li>
                    <li><a href="#">Términos y condiciones</a></li>
                    <li><a href="#">Política de privacidad</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 ParkSmart. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script>
        // Animación de entrada para las tarjetas de características
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
            observer.observe(el);
        });

        // Smooth scroll para los enlaces de navegación
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>