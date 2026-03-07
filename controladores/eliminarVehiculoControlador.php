<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/VehiculosModelo.php';

class eliminarVehiculoControlador
{
    public function eliminarVehiculo()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_vehiculo']) && isset($_POST['placa'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_vehiculo = trim($_POST['id_vehiculo']);
            $placa = trim($_POST['placa']);
            $errores = [];

            // Validacion y Sanitizacion
            if (empty($id_vehiculo)) {
                $errores[] = "El id del vehiculo es obligatorio";
            } elseif (!is_numeric($id_vehiculo)) {
                $errores[] = "El id del vehiculo debe ser un numero";
            } elseif ($id_vehiculo < 0) {
                $errores[] = "El id del vehiculo debe ser mayor a 0";
            }

            if (empty($placa)) {
                $errores[] = "La placa del vehiculo es obligatoria";
            }

            // Verificar si existe ese vehiculo con esa placa
            if (empty($errores)) {
                $modelo = new VehiculosModelo();
                $vehiculo = $modelo->obtenerVehiculoPorIdyPlaca($id_vehiculo, $placa);
                if (!$vehiculo) {
                    $errores[] = "El vehiculo no existe";
                }
            }

            if (empty($errores)) {
                $modelo = new VehiculosModelo();
                $modelo->eliminarVehiculo($id_vehiculo, $placa);
                $_SESSION['exito'] = "Vehiculo eliminado exitosamente";
                header("Location: ../cliente/gestion_vehiculos.php");
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../cliente/gestion_vehiculos.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../cliente/gestion_vehiculos.php");
            exit;
        }
    }
}

// Controlador Eliminar Tarifa
$controlador = new eliminarVehiculoControlador();
$controlador->eliminarVehiculo();
