<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página No Encontrada - ParkSmart</title>
    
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

        /* Fondo con efecto de carretera */
        .road-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.1;
        }

        .road-line {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #f59e0b, transparent);
            animation: roadLine 3s linear infinite;
        }

        .road-line:nth-child(2) {
            bottom: 100px;
            animation-delay: 0.5s;
        }

        .road-line:nth-child(3) {
            bottom: 200px;
            animation-delay: 1s;
        }

        .road-line:nth-child(4) {
            bottom: 300px;
            animation-delay: 1.5s;
        }

        @keyframes roadLine {
            0% {
                transform: translateX(-100%) scaleX(0.5);
                opacity: 0;
            }
            50% {
                transform: translateX(0) scaleX(1);
                opacity: 1;
            }
            100% {
                transform: translateX(100%) scaleX(0.5);
                opacity: 0;
            }
        }

        /* Partículas flotantes naranjas */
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
            width: 8px;
            height: 8px;
            background: rgba(245, 158, 11, 0.3);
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

        /* Ondas de fondo naranjas */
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23f59e0b" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,170.7C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
            background-repeat: repeat-x;
            animation: wave 20s linear infinite;
        }

        .wave:nth-child(2) {
            bottom: 20px;
            opacity: 0.5;
            animation: wave 15s linear infinite reverse;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23fbbf24" fill-opacity="1" d="M0,192L48,197.3C96,203,192,213,288,208C384,203,480,181,576,181.3C672,181,768,203,864,208C960,213,1056,203,1152,186.7C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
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
            border: 1px solid rgba(245, 158, 11, 0.2);
            border-radius: 50px;
            padding: 60px;
            box-shadow: 0 25px 50px -12px rgba(245, 158, 11, 0.25);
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
            background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 70%);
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

        /* Icono de señalización animado */
        .sign-icon {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .sign-icon-main {
            width: 150px;
            height: 150px;
            background: rgba(245, 158, 11, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 70px;
            color: #f59e0b;
            animation: signPulse 2s infinite;
            position: relative;
            border: 2px solid rgba(245, 158, 11, 0.3);
        }

        @keyframes signPulse {
            0%, 100% {
                transform: scale(1) rotate(0deg);
                box-shadow: 0 0 30px rgba(245, 158, 11, 0.3);
            }
            50% {
                transform: scale(1.1) rotate(5deg);
                box-shadow: 0 0 60px rgba(245, 158, 11, 0.6);
            }
        }

        .sign-icon-main i {
            animation: signFloat 3s ease-in-out infinite;
        }

        @keyframes signFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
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
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
            text-shadow: 0 10px 30px rgba(245, 158, 11, 0.3);
            animation: glow 3s ease-in-out infinite;
            letter-spacing: -10px;
        }

        @keyframes glow {
            0%, 100% {
                filter: drop-shadow(0 0 20px rgba(245, 158, 11, 0.5));
            }
            50% {
                filter: drop-shadow(0 0 40px rgba(245, 158, 11, 0.8));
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
            color: #f59e0b;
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
            background: linear-gradient(90deg, transparent, #f59e0b, transparent);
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

        /* Vehículo perdido animado */
        .lost-vehicle {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin: 40px 0;
            position: relative;
        }

        .vehicle {
            width: 100px;
            height: 100px;
            background: rgba(245, 158, 11, 0.1);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #f59e0b;
            animation: vehicleDrive 4s ease-in-out infinite;
            border: 2px solid rgba(245, 158, 11, 0.3);
            position: relative;
        }

        @keyframes vehicleDrive {
            0%, 100% {
                transform: translateX(-50px) rotate(0deg);
                opacity: 0.3;
            }
            25% {
                transform: translateX(0) rotate(-5deg);
                opacity: 1;
            }
            50% {
                transform: translateX(50px) rotate(0deg);
                opacity: 0.3;
            }
            75% {
                transform: translateX(0) rotate(5deg);
                opacity: 1;
            }
        }

        .vehicle i {
            animation: wheelSpin 1s linear infinite;
        }

        @keyframes wheelSpin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        .road-signs {
            display: flex;
            gap: 15px;
        }

        .road-sign {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f59e0b;
            font-size: 24px;
            animation: signBounce 2s infinite;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .road-sign:nth-child(2) {
            animation-delay: 0.3s;
        }
        .road-sign:nth-child(3) {
            animation-delay: 0.6s;
        }

        @keyframes signBounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        /* Botones de acción */
        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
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
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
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
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(245, 158, 11, 0.4);
        }

        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(245, 158, 11, 0.3);
            color: white;
        }

        .btn-secondary:hover {
            border-color: #f59e0b;
            background: rgba(245, 158, 11, 0.1);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(245, 158, 11, 0.2);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.1);
            color: white;
        }

        .btn-outline:hover {
            border-color: #f59e0b;
            color: #f59e0b;
            transform: translateY(-5px);
        }

        /* Sugerencias de búsqueda */
        .search-suggestions {
            margin-top: 50px;
            text-align: center;
        }

        .search-suggestions h4 {
            color: white;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .suggestion-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .suggestion-link {
            padding: 12px 24px;
            background: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.2);
            border-radius: 30px;
            color: #f59e0b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .suggestion-link:hover {
            background: rgba(245, 158, 11, 0.2);
            transform: translateY(-3px);
            border-color: #f59e0b;
        }

        .suggestion-link i {
            font-size: 12px;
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
            background: rgba(245, 158, 11, 0.2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f59e0b;
            font-size: 22px;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .logo-text {
            font-size: 20px;
            font-weight: 800;
            color: white;
        }

        .logo-text span {
            color: #f59e0b;
        }

        /* Buscador */
        .search-box {
            max-width: 500px;
            margin: 30px auto 0;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 18px 25px 18px 55px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(245, 158, 11, 0.2);
            border-radius: 50px;
            color: white;
            font-size: 16px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: #f59e0b;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 30px rgba(245, 158, 11, 0.2);
        }

        .search-box i {
            position: absolute;
            left: 25px;
            top: 50%;
            transform: translateY(-50%);
            color: #f59e0b;
            font-size: 18px;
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

            .lost-vehicle {
                flex-direction: column;
            }

            .vehicle {
                width: 80px;
                height: 80px;
                font-size: 30px;
            }

            .road-signs {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .error-code h1 {
                font-size: 100px;
            }

            .error-title h2 {
                font-size: 24px;
            }

            .sign-icon-main {
                width: 120px;
                height: 120px;
                font-size: 50px;
            }

            .suggestion-links {
                flex-direction: column;
                align-items: center;
            }

            .suggestion-link {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Fondo de carretera -->
    <div class="road-background">
        <div class="road-line"></div>
        <div class="road-line"></div>
        <div class="road-line"></div>
        <div class="road-line"></div>
    </div>
    
    <!-- Partículas animadas -->
    <div class="particles">
        <div class="particle" style="top: 20%; left: 10%; animation-duration: 8s;"></div>
        <div class="particle" style="top: 60%; left: 80%; animation-duration: 12s;"></div>
        <div class="particle" style="top: 40%; left: 30%; animation-duration: 10s;"></div>
        <div class="particle" style="top: 70%; left: 20%; animation-duration: 15s;"></div>
        <div class="particle" style="top: 30%; left: 70%; animation-duration: 9s;"></div>
        <div class="particle" style="top: 80%; left: 40%; animation-duration: 11s;"></div>
        <div class="particle" style="top: 50%; left: 60%; animation-duration: 13s;"></div>
    </div>

    <!-- Ondas de fondo -->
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
            <!-- Icono de señalización -->
            <div class="sign-icon">
                <div class="sign-icon-main">
                    <i class="fas fa-map-signs"></i>
                </div>
            </div>

            <!-- Código de error -->
            <div class="error-code">
                <h1>404</h1>
            </div>

            <!-- Título y mensaje -->
            <div class="error-title">
                <h2>
                    <span class="highlight">Página No Encontrada</span>
                </h2>
            </div>

            <div class="error-message">
                <p>Parece que te has perdido en el camino...</p>
                <p style="font-size: 16px;">La página que buscas no existe o ha sido movida a otra ubicación.</p>
            </div>

            <!-- Vehículo perdido animado -->
            <div class="lost-vehicle">
                <div class="vehicle">
                    <i class="fas fa-car-side"></i>
                </div>
                <div class="road-signs">
                    <div class="road-sign">
                        <i class="fas fa-question"></i>
                    </div>
                    <div class="road-sign">
                        <i class="fas fa-exclamation"></i>
                    </div>
                    <div class="road-sign">
                        <i class="fas fa-arrow-left"></i>
                    </div>
                </div>
            </div>

            <!-- Buscador -->
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Buscar en el sitio...">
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
                <a href="parking-map.html" class="btn btn-outline">
                    <i class="fas fa-map"></i>
                    Ver mapa
                </a>
            </div>

            <!-- Sugerencias de búsqueda -->
            <div class="search-suggestions">
                <h4>También puedes visitar:</h4>
                <div class="suggestion-links">
                    <a href="dashboard.html" class="suggestion-link">
                        <i class="fas fa-chart-pie"></i>
                        Dashboard
                    </a>
                    <a href="vehicles.html" class="suggestion-link">
                        <i class="fas fa-car"></i>
                        Vehículos
                    </a>
                    <a href="reports.html" class="suggestion-link">
                        <i class="fas fa-file-alt"></i>
                        Reportes
                    </a>
                    <a href="settings.html" class="suggestion-link">
                        <i class="fas fa-cog"></i>
                        Configuración
                    </a>
                    <a href="help.html" class="suggestion-link">
                        <i class="fas fa-question-circle"></i>
                        Ayuda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Redirigir después de cierto tiempo (opcional)
        // setTimeout(() => {
        //     window.location.href = 'index.html';
        // }, 15000); // 15 segundos

        // Animación para el vehículo
        const vehicle = document.querySelector('.vehicle');
        const signs = document.querySelectorAll('.road-sign');
        
        setInterval(() => {
            vehicle.style.transform = 'translateX(50px)';
            signs.forEach(sign => {
                sign.style.transform = 'translateY(-15px)';
            });
            
            setTimeout(() => {
                vehicle.style.transform = 'translateX(-50px)';
                signs.forEach(sign => {
                    sign.style.transform = 'translateY(0)';
                });
            }, 2000);
            
            setTimeout(() => {
                vehicle.style.transform = 'translateX(0)';
            }, 4000);
        }, 4000);

        // Buscador funcional (simulado)
        const searchInput = document.querySelector('.search-box input');
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                alert(`Buscando: "${searchInput.value}" - Funcionalidad demo`);
            }
        });

        // Efecto de escritura en el título
        const titles = [
            "Página No Encontrada",
            "Extraviado en el parqueadero",
            "Esta vía no existe",
            "Sin ruta disponible"
        ];
        let index = 0;
        const highlight = document.querySelector('.highlight');
        
        setInterval(() => {
            index = (index + 1) % titles.length;
            highlight.style.opacity = '0';
            setTimeout(() => {
                highlight.textContent = titles[index];
                highlight.style.opacity = '1';
            }, 300);
        }, 4000);
    </script>
</body>
</html>