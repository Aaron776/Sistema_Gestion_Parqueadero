<?php
// Comprobar el estado actual de la sesión
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../conexion/session.php';
}

// Si no hay sesión iniciada, redirigir al login
if (!isset($_SESSION['rol'])) {
    header("Location: ../index.php");
    exit;
}

// Calcular la ruta base relativa hacia la raíz del proyecto
// Obtenemos el archivo que incluye este header
$backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1);
$including_file = isset($backtrace[0]['file']) ? $backtrace[0]['file'] : __FILE__;
$including_dir = dirname($including_file);
$root_dir = dirname(__DIR__); // Directorio raíz del proyecto

// Normalizar las rutas para que funcionen en Windows y Linux
$including_dir = str_replace('\\', '/', $including_dir);
$root_dir = str_replace('\\', '/', $root_dir);

// Calcular la ruta relativa desde el directorio del archivo que incluye el header hacia la raíz
$relative_path = str_replace($root_dir, '', $including_dir);
$relative_path = trim($relative_path, '/');
$depth = !empty($relative_path) ? substr_count($relative_path, '/') + 1 : 0;

// Construir la ruta base: si está en mecanico/ o recepcionista/ o admin/, necesitamos "../", si está en la raíz, ""
$base_url = $depth > 0 ? str_repeat('../', $depth) : '';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ParkSmart - Dashboard Moderno</title>

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            position: relative;
            overflow-x: hidden;
        }

        /* Fondo con efecto de ondas */
        .waves-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.3;
        }

        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%2300ff9d" fill-opacity="0.3" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,170.7C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
            background-repeat: repeat-x;
            animation: wave 15s linear infinite;
        }

        .wave:nth-child(2) {
            bottom: 20px;
            opacity: 0.5;
            animation: wave 20s linear infinite reverse;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%233b82f6" fill-opacity="0.3" d="M0,192L48,197.3C96,203,192,213,288,208C384,203,480,181,576,181.3C672,181,768,203,864,208C960,213,1056,203,1152,186.7C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
        }

        .wave:nth-child(3) {
            bottom: 40px;
            opacity: 0.7;
            animation: wave 18s linear infinite;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23f59e0b" fill-opacity="0.2" d="M0,64L48,74.7C96,85,192,107,288,112C384,117,480,107,576,112C672,117,768,139,864,138.7C960,139,1056,117,1152,112C1248,107,1344,117,1392,122.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
        }

        @keyframes wave {
            0% {
                transform: translateX(0) translateZ(0) scaleY(1);
            }

            50% {
                transform: translateX(-25%) translateZ(0) scaleY(0.8);
            }

            100% {
                transform: translateX(-50%) translateZ(0) scaleY(1);
            }
        }

        /* Contenedor principal */
        .dashboard {
            max-width: 1440px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
        }

        /* Header */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            margin-bottom: 30px;
            animation: slideDown 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            z-index: 1000;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100px) rotateX(-30deg);
                opacity: 0;
            }

            to {
                transform: translateY(0) rotateX(0);
                opacity: 1;
            }
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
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

        .brand-text h1 {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .brand-text p {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 500;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-container {
            position: relative;
        }

        .search-container i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #00ff9d;
            font-size: 14px;
        }

        .search-container input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 12px 20px 12px 45px;
            width: 280px;
            color: white;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .search-container input:focus {
            outline: none;
            border-color: #00ff9d;
            width: 320px;
            background: rgba(255, 255, 255, 0.1);
        }

        .search-container input::placeholder {
            color: #64748b;
        }

        .notification-badge {
            position: relative;
            cursor: pointer;
        }

        .notification-badge i {
            font-size: 22px;
            color: #94a3b8;
            transition: all 0.3s ease;
        }

        .notification-badge:hover i {
            color: #00ff9d;
            transform: rotate(15deg);
        }

        .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            color: #0f172a;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 6px;
            border-radius: 10px;
            min-width: 18px;
            text-align: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.05);
            padding: 8px 16px 8px 8px;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .user-profile:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: #00ff9d;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0f172a;
            font-weight: 700;
        }

        .user-info {
            line-height: 1.4;
        }

        .user-info .name {
            font-weight: 600;
            color: white;
            font-size: 14px;
        }

        .user-info .role {
            font-size: 12px;
            color: #94a3b8;
        }

        /* Layout principal */
        .main-grid {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 24px;
        }

        /* Sidebar */
        .sidebar {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 30px;
            padding: 24px 16px;
            animation: slideRight 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideRight {
            from {
                transform: translateX(-100px) rotateY(30deg);
                opacity: 0;
            }

            to {
                transform: translateX(0) rotateY(0);
                opacity: 1;
            }
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            margin: 4px 0;
            border-radius: 18px;
            color: #94a3b8;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 157, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .nav-item:hover::before {
            left: 100%;
        }

        .nav-item i {
            font-size: 20px;
            width: 24px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .nav-item a {
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            color: inherit;
            width: 100%;
        }

        .nav-item:hover {
            color: #00ff9d;
            background: rgba(0, 255, 157, 0.1);
            transform: translateX(5px);
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.2), rgba(0, 184, 255, 0.2));
            color: #00ff9d;
            border-left: 3px solid #00ff9d;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 24px;
            animation: fadeScale 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeScale {
            from {
                transform: scale(0.9);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 24px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 0%, rgba(0, 255, 157, 0.2), transparent 70%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: 0 20px 40px rgba(0, 255, 157, 0.2);
        }

        .stat-card:hover::after {
            opacity: 1;
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .stat-title {
            color: #94a3b8;
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.2), rgba(0, 184, 255, 0.2));
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #00ff9d;
            font-size: 24px;
            transition: all 0.3s ease;
        }

        .stat-card:hover .stat-icon {
            transform: rotate(360deg) scale(1.1);
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            color: #0f172a;
        }

        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: white;
            margin-bottom: 8px;
            line-height: 1;
            letter-spacing: -1px;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }

        .trend-up {
            color: #00ff9d;
            background: rgba(0, 255, 157, 0.1);
            padding: 4px 8px;
            border-radius: 20px;
        }

        .trend-down {
            color: #ff4d4d;
            background: rgba(255, 77, 77, 0.1);
            padding: 4px 8px;
            border-radius: 20px;
        }

        .trend-neutral {
            color: #f59e0b;
            background: rgba(245, 158, 11, 0.1);
            padding: 4px 8px;
            border-radius: 20px;
        }

        /* Charts Row */
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        .chart-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 30px;
            padding: 24px;
            transition: all 0.3s ease;
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from {
                transform: translateY(100px) rotateX(30deg);
                opacity: 0;
            }

            to {
                transform: translateY(0) rotateX(0);
                opacity: 1;
            }
        }

        .chart-card:hover {
            border-color: rgba(0, 255, 157, 0.3);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 255, 157, 0.15);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-header h3 {
            color: white;
            font-size: 18px;
            font-weight: 600;
        }

        .chart-actions {
            display: flex;
            gap: 8px;
        }

        .chart-btn {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .chart-btn:hover {
            background: rgba(0, 255, 157, 0.1);
            color: #00ff9d;
            border-color: #00ff9d;
            transform: rotate(90deg);
        }

        /* Tabla */
        .table-section {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 30px;
            padding: 24px;
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .table-header h3 {
            color: white;
            font-size: 18px;
            font-weight: 600;
        }

        .add-button {
            background: linear-gradient(135deg, #00ff9d, #00b8ff);
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            color: #0f172a;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .add-button:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 255, 157, 0.3);
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 16px 12px;
            color: #94a3b8;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        td {
            padding: 16px 12px;
            color: #e2e8f0;
            font-weight: 500;
            font-size: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        tr {
            transition: all 0.3s ease;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.02);
            transform: scale(1.01);
        }

        .status {
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-occupied {
            background: rgba(255, 77, 77, 0.2);
            color: #ff4d4d;
            border: 1px solid rgba(255, 77, 77, 0.3);
        }

        .status-available {
            background: rgba(0, 255, 157, 0.2);
            color: #00ff9d;
            border: 1px solid rgba(0, 255, 157, 0.3);
        }

        .status-reserved {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .action-group {
            display: flex;
            gap: 8px;
        }

        .table-action {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .table-action:hover {
            background: #00ff9d;
            color: #0f172a;
            border-color: #00ff9d;
            transform: translateY(-3px);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }

            .main-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .top-bar {
                flex-direction: column;
                gap: 16px;
            }

            .search-container input {
                width: 200px;
            }

            .search-container input:focus {
                width: 240px;
            }
        }

        /* Estilos Dropdown Notificaciones */
        .notification-dropdown {
            position: absolute;
            top: calc(100% + 15px);
            right: 0;
            width: 350px;
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            display: none;
            flex-direction: column;
            z-index: 1100;
            overflow: hidden;
            animation: fadeInScale 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-10px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .notification-dropdown.active {
            display: flex;
        }

        .notif-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notif-header h4 {
            color: white;
            font-size: 15px;
            font-weight: 700;
        }

        .notif-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .notif-item {
            padding: 16px 20px;
            display: flex;
            gap: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            text-decoration: none;
        }

        .notif-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .notif-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .notif-icon.info {
            background: rgba(0, 184, 255, 0.1);
            color: #00b8ff;
        }

        .notif-icon.alerta {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .notif-icon.exito {
            background: rgba(0, 255, 157, 0.1);
            color: #00ff9d;
        }

        .notif-icon.error {
            background: rgba(255, 77, 77, 0.1);
            color: #ff4d4d;
        }

        .notif-content {
            flex: 1;
        }

        .notif-title {
            color: white;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .notif-msg {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.4;
        }

        .notif-time {
            color: #64748b;
            font-size: 10px;
            margin-top: 6px;
        }

        .notif-footer {
            padding: 12px 20px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .notif-footer a {
            color: #00ff9d;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .notif-empty {
            padding: 30px 20px;
            text-align: center;
            color: #64748b;
        }

        .notif-empty i {
            font-size: 30px;
            margin-bottom: 10px;
            display: block;
        }

        /* ===== Alertas globales ===== */
        .alert {
            padding: 16px 20px;
            border-radius: 16px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 14px;
            font-weight: 600;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid transparent;
            animation: alertSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            z-index: 100;
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            border-radius: 16px 0 0 16px;
        }

        .alert i {
            font-size: 20px;
            flex-shrink: 0;
        }

        .alert-success {
            background: rgba(0, 255, 157, 0.08);
            color: #00ff9d;
            border-color: rgba(0, 255, 157, 0.25);
        }

        .alert-success::before {
            background: linear-gradient(180deg, #00ff9d, #00b8ff);
        }

        .alert-danger {
            background: rgba(255, 77, 77, 0.08);
            color: #ff6b6b;
            border-color: rgba(255, 77, 77, 0.25);
        }

        .alert-danger::before {
            background: linear-gradient(180deg, #ff4d4d, #ff6b6b);
        }

        .alert-warning {
            background: rgba(255, 234, 0, 0.08);
            color: #ffea00;
            border-color: rgba(255, 234, 0, 0.25);
        }

        .alert-warning::before {
            background: linear-gradient(180deg, #ffea00, #ffb800);
        }

        .alert-info {
            background: rgba(0, 184, 255, 0.08);
            color: #00b8ff;
            border-color: rgba(0, 184, 255, 0.25);
        }

        .alert-info::before {
            background: linear-gradient(180deg, #00b8ff, #00ff9d);
        }

        @keyframes alertSlideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <!-- Ondas de fondo animadas -->
    <div class="waves-bg">
        <div class="wave"></div>
        <div class="wave"></div>
        <div class="wave"></div>
    </div>

    <div class="dashboard">
        <!-- Top Bar -->
        <?php include 'sidebar.php'; ?>

        <!-- Main Grid -->
        <div class="main-grid">
            <!-- Sidebar -->
            <aside class="sidebar">
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') { ?>
                    <div class="nav-item">
                        <i class="fas fa-chart-pie"></i>
                        <a href="<?php echo $base_url ?>admin/dash_admin.php">Dashboard</a>
                    </div>
                    <div class="nav-item">
                        <i class="fas fa-users"></i>
                        <a href="<?php echo $base_url ?>admin/gestion_usuarios.php">Usuarios</a>
                    </div>
                    <div class="nav-item">
                        <i class="fas fa-parking"></i>
                        <a href="<?php echo $base_url ?>admin/gestion_espacios.php">Espacios</a>
                    </div>
                    <div class="nav-item">
                        <i class="fas fa-tags"></i>
                        <a href="<?php echo $base_url ?>admin/gestion_tarifas.php">Tarifas</a>
                    </div>
                    <div class="nav-item">
                        <i class="fas fa-chart-pie"></i>
                        <a href="<?php echo $base_url ?>admin/reportes.php">Reportes</a>
                    </div>
                <?php } elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'cliente') { ?>
                    <div class="nav-item">
                        <i class="fas fa-chart-pie"></i>
                        <a href="<?php echo $base_url ?>cliente/dash_cliente.php">Dashboard</a>
                    </div>
                    <div class="nav-item">
                        <i class="fas fa-car"></i>
                        <a href="<?php echo $base_url ?>cliente/gestion_vehiculos.php">Vehículos</a>
                    </div>
                    <div class="nav-item">
                        <i class="fas fa-history"></i>
                        <a href="<?php echo $base_url ?>cliente/historial_parqueos.php">Historial Parqueos</a>
                    </div>
                    <div class="nav-item">
                        <i class="fas fa-cog"></i>
                        <a href="<?php echo $base_url ?>cliente/configuracion.php">Configuración</a>
                    </div>
                    <div class="nav-item">
                        <i class="fas fa-key"></i>
                        <a href="<?php echo $base_url ?>cliente/cambiar_password.php">Cambiar Contraseña</a>
                    </div>
                <?php } elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'operador') { ?>
                    <div class="nav-item">
                        <i class="fas fa-chart-pie"></i>
                        <a href="<?php echo $base_url ?>operador/dash_operador.php">Dashboard</a>
                    </div>
                    <div class="nav-item">
                        <i class="fas fa-users"></i>
                        <a href="<?php echo $base_url ?>operador/gestion_entradas_vehiculos.php">Gestion Entradas</a>
                    </div>
                    <div class="nav-item">
                        <i class="fas fa-users"></i>
                        <a href="<?php echo $base_url ?>operador/gestion_salidas_vehiculos.php">Gestion Salidas</a>
                    </div>
                <?php } ?>
                <div class="nav-item" style="margin-top: 40px;">
                    <i class="fas fa-question-circle"></i>
                    <a href="ayuda.php">Ayuda</a>
                </div>
                <div class="nav-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <a href="<?php echo $base_url ?>controladores/logout.php">Salir</a>
                </div>
            </aside>

            <!-- Content -->
            <main class="content">