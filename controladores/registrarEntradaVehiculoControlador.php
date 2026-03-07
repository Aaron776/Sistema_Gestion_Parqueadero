<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/ParqueosModelo.php';
require_once __DIR__ . '/../modelos/NotificacionModelo.php';


class registrarEntradaVehiculoControlador
{
    public function registrarEntradaVehiculo()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_vehiculo']) && isset($_POST['id_espacio']) && isset($_POST['id_operador'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_vehiculo = trim($_POST['id_vehiculo']);
            $id_espacio = trim($_POST['id_espacio']);
            $id_operador = trim($_POST['id_operador']);
            $errores = [];

            // Validacion y Sanitizacion
            if (empty($id_vehiculo)) {
                $errores[] = "El id del vehiculo es obligatorio";
            }elseif(!is_numeric($id_vehiculo)){
                $errores[] = "El id del vehiculo debe ser numerico";
            }elseif($id_vehiculo <= 0){
                $errores[] = "El id del vehiculo debe ser mayor a 0";
            }

            if (empty($id_espacio)) {
                $errores[] = "El id del espacio es obligatorio";
            }elseif(!is_numeric($id_espacio)){
                $errores[] = "El id del espacio debe ser numerico";
            }elseif($id_espacio <= 0){
                $errores[] = "El id del espacio debe ser mayor a 0";
            }

            if (empty($id_operador)) {
                $errores[] = "El id del operador es obligatorio";
            }elseif(!is_numeric($id_operador)){
                $errores[] = "El id del operador debe ser numerico";
            }elseif($id_operador <= 0){
                $errores[] = "El id del operador debe ser mayor a 0";
            }

            
            // Si no hay errores guardar en la base de datos
            if (empty($errores)) {
                $modelo = new ParqueosModelo();
                $modelo->registrarEntradaVehiculo($id_vehiculo, $id_espacio, $id_operador);

                // Actualizar el estado del espacio a ocupado
                $modelo->actualizarEstadoEspacio($id_espacio, 'ocupado');

                // Insertar Notificacion
                $titulo = "Vehiculo Ingresado";
                $mensaje = "El operador " . $_SESSION['nombre'] . " ha registrado la entrada del vehiculo con ID: " . $id_vehiculo . " al parqueadero";
                $tipo = "exito";
                $notificacionModelo = new NotificacionModelo();
                $notificacionModelo->insertarNotificacion($id_operador, $titulo, $mensaje, $tipo);
                
                $_SESSION['exito'] = "Entrada registrada exitosamente";
                header("Location: ../operador/registro_entradas.php");
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../operador/registro_entradas.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../operador/registro_entradas.php");
            exit;
        }
    }
}

// Controlador Registrar Entrada Vehiculo
$controlador = new registrarEntradaVehiculoControlador();
$controlador->registrarEntradaVehiculo();
