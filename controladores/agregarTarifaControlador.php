<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/TarifaModelo.php';

class crearTarifaControlador
{
    public function insertarTarifa()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tipo_vehiculo']) && isset($_POST['tarifa_hora']) && isset($_POST['tarifa_dia']) && isset($_POST['tarifa_mes'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $tipo_vehiculo = trim($_POST['tipo_vehiculo']);
            $tarifa_hora = trim($_POST['tarifa_hora']);
            $tarifa_dia = trim($_POST['tarifa_dia']);
            $tarifa_mes = trim($_POST['tarifa_mes']);
            $errores = [];

            // Validacion y Sanitizacion
            if (empty($tipo_vehiculo)) {
                $errores[] = "El tipo de vehiculo es obligatorio";
            }

            if (empty($tarifa_hora)) {
                $errores[] = "La tarifa por hora es obligatoria";
            } elseif (!is_numeric($tarifa_hora)) {
                $errores[] = "La tarifa por hora debe ser un numero";
            } elseif ($tarifa_hora < 0) {
                $errores[] = "La tarifa por hora debe ser mayor a 0";
            }

            if (empty($tarifa_dia)) {
                $errores[] = "La tarifa por dia es obligatoria";
            } elseif (!is_numeric($tarifa_dia)) {
                $errores[] = "La tarifa por dia debe ser un numero";
            } elseif ($tarifa_dia < 0) {
                $errores[] = "La tarifa por dia debe ser mayor a 0";
            }

            if (empty($tarifa_mes)) {
                $errores[] = "La tarifa por mes es obligatoria";
            } elseif (!is_numeric($tarifa_mes)) {
                $errores[] = "La tarifa por mes debe ser un numero";
            } elseif ($tarifa_mes < 0) {
                $errores[] = "La tarifa por mes debe ser mayor a 0";
            }


            // Verificar si ya existe una tarifa para ese tipo de vehiculo
            if (empty($errores)) {
                $modelo = new TarifaModelo();
                $existe = $modelo->verificarTarifaExiste($tipo_vehiculo);
                if ($existe) {
                    $errores[] = "Ya existe una tarifa para ese tipo de vehiculo.";
                }
            }

            // Si no hay errores guardar en la base de datos
            if (empty($errores)) {
                $modelo = new TarifaModelo();
                $modelo->agregarTarifa($tipo_vehiculo, $tarifa_hora, $tarifa_dia, $tarifa_mes);
                $_SESSION['exito'] = "Tarifa registrada exitosamente";
                header("Location: ../admin/agregar_tarifa.php");
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../admin/agregar_tarifa.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../admin/gestion_espacios.php");
            exit;
        }
    }
}

// Controlador Insertar Usuario
$controlador = new crearTarifaControlador();
$controlador->insertarTarifa();
