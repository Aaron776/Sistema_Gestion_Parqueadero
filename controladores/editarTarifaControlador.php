<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/TarifaModelo.php';
require_once __DIR__ . '/../helpers/Crypto.php';

class editarTarifaControlador
{
    public function editarTarifa()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_tarifa']) && isset($_POST['tarifa_hora']) && isset($_POST['tipo_vehiculo']) && isset($_POST['tarifa_dia']) && isset($_POST['tarifa_mes'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_tarifa = trim($_POST['id_tarifa']);
            $tarifa_hora = trim($_POST['tarifa_hora']);
            $tipo_vehiculo = trim($_POST['tipo_vehiculo']);
            $tarifa_dia = trim($_POST['tarifa_dia']);
            $tarifa_mes = trim($_POST['tarifa_mes']);
            $errores = [];


            // Validacion y Sanitizacion
            if (empty($id_tarifa)) {
                $errores[] = "El id de la tarifa es obligatorio";
            } elseif (!is_numeric($id_tarifa)) {
                $errores[] = "El id de la tarifa debe ser un numero";
            } elseif ($id_tarifa <= 0) {
                $errores[] = "El id de la tarifa debe ser un numero positivo";
            }

            if (empty($tarifa_hora)) {
                $errores[] = "La tarifa por hora es obligatoria";
            } elseif (!is_numeric($tarifa_hora)) {
                $errores[] = "La tarifa por hora debe ser un numero";
            } elseif ($tarifa_hora <= 0) {
                $errores[] = "La tarifa por hora debe ser un numero positivo";
            }

            if (empty($tipo_vehiculo)) {
                $errores[] = "El tipo de vehiculo es obligatorio";
            }

            if (empty($tarifa_dia)) {
                $errores[] = "La tarifa por dia es obligatoria";
            } elseif (!is_numeric($tarifa_dia)) {
                $errores[] = "La tarifa por dia debe ser un numero";
            } elseif ($tarifa_dia <= 0) {
                $errores[] = "La tarifa por dia debe ser un numero positivo";
            }

            if (empty($tarifa_mes)) {
                $errores[] = "La tarifa por mes es obligatoria";
            } elseif (!is_numeric($tarifa_mes)) {
                $errores[] = "La tarifa por mes debe ser un numero";
            } elseif ($tarifa_mes <= 0) {
                $errores[] = "La tarifa por mes debe ser un numero positivo";
            }

            // Verificar si la tarifa que se va a editar existe
            $modelo = new TarifaModelo();
            $existe = $modelo->obtenerTarifaPorId($id_tarifa);
            if (!$existe) {
                $errores[] = "La tarifa que se va a editar no existe";
            }

            // Verificar si ya existe el tarifa para ese tipo de vehiculo 
            if (empty($errores)) {
                $modelo = new TarifaModelo();
                $existe = $modelo->verificarTarifaExisteExcepcionActual($tipo_vehiculo, $id_tarifa);
                if ($existe) {
                    $errores[] = "La tarifa para ese tipo de vehiculo ya existe.";
                }
            }

            

            // Si no hay errores guardar en la base de datos
            if (empty($errores)) {
                $modelo = new TarifaModelo();
                $modelo->editarTarifa($id_tarifa, $tipo_vehiculo, $tarifa_hora, $tarifa_dia, $tarifa_mes);
                $_SESSION['exito'] = "Tarifa editada exitosamente";
                header("Location: ../admin/editar_tarifa.php?id_tarifa=" . Crypto::encrypt($id_tarifa));
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../admin/editar_tarifa.php?id_tarifa=" . Crypto::encrypt($id_tarifa));
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../admin/gestion_tarifas.php");
            exit;
        }
    }
}

// Controlador Insertar Usuario
$controlador = new editarTarifaControlador();
$controlador->editarTarifa();
