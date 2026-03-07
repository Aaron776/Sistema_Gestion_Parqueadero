<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/TarifaModelo.php';

class eliminarTarifaControlador
{
    public function eliminarTarifa()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_tarifa'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_tarifa = trim($_POST['id_tarifa']);
            $errores = [];

            // Validacion y Sanitizacion
            if (empty($id_tarifa)) {
                $errores[] = "El id de la tarifa es obligatorio";
            } elseif (!is_numeric($id_tarifa)) {
                $errores[] = "El id de la tarifa debe ser un numero";
            } elseif ($id_tarifa < 0) {
                $errores[] = "El id de la tarifa debe ser mayor a 0";
            }

            // Verificar si la tarifa existe para poder eliminarla
            if (empty($errores)) {
                $modelo = new TarifaModelo();
                $tarifa = $modelo->obtenerTarifaPorId($id_tarifa);
                if (!$tarifa) {
                    $errores[] = "La tarifa no existe";
                }
            }

            if (empty($errores)) {
                $modelo = new TarifaModelo();
                $modelo->eliminarTarifa($id_tarifa);
                $_SESSION['exito'] = "Tarifa eliminada exitosamente";
                header("Location: ../admin/gestion_tarifas.php");
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../admin/gestion_tarifas.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../admin/gestion_tarifas.php");
            exit;
        }
    }
}

// Controlador Eliminar Tarifa
$controlador = new eliminarTarifaControlador();
$controlador->eliminarTarifa();
