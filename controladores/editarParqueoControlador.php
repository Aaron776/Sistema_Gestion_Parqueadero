<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/ParqueosModelo.php';
require_once __DIR__ . '/../helpers/Crypto.php';
require_once __DIR__ . '/../modelos/NotificacionModelo.php';


class editarParqueoControlador
{
    public function editarParqueo()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_parqueo']) && isset($_POST['id_operador']) && isset($_POST['id_espacio']) && isset($_POST['id_vehiculo']) && isset($_POST['hora_entrada'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_parqueo = trim($_POST['id_parqueo']);
            $id_operador = trim($_POST['id_operador']);
            $id_espacio = trim($_POST['id_espacio']);
            $id_vehiculo = trim($_POST['id_vehiculo']);
            $hora_entrada = trim($_POST['hora_entrada']);
            $errores = [];


            // Validacion y Sanitizacion
            if (empty($id_parqueo)) {
                $errores[] = "El id del parqueo es obligatorio";
            } elseif (!is_numeric($id_parqueo)) {
                $errores[] = "El id del parqueo debe ser un numero";
            } elseif ($id_parqueo <= 0) {
                $errores[] = "El id del parqueo debe ser un numero positivo";
            }

            if (empty($id_operador)) {
                $errores[] = "El id del operador es obligatorio";
            } elseif (!is_numeric($id_operador)) {
                $errores[] = "El id del operador debe ser un numero";
            } elseif ($id_operador <= 0) {
                $errores[] = "El id del operador debe ser un numero positivo";
            }

            if (empty($id_espacio)) {
                $errores[] = "El id del espacio es obligatorio";
            } elseif (!is_numeric($id_espacio)) {
                $errores[] = "El id del espacio debe ser un numero";
            } elseif ($id_espacio <= 0) {
                $errores[] = "El id del espacio debe ser un numero positivo";
            }

            if (empty($id_vehiculo)) {
                $errores[] = "El id del vehiculo es obligatorio";
            } elseif (!is_numeric($id_vehiculo)) {
                $errores[] = "El id del vehiculo debe ser un numero";
            } elseif ($id_vehiculo <= 0) {
                $errores[] = "El id del vehiculo debe ser un numero positivo";
            }

            if (empty($hora_entrada)) {
                $errores[] = "La hora de entrada es obligatoria";
            }

            // Verificar si el parqueo que se va a editar existe y le pertenece al operador
            if (empty($errores)) {
                $modelo = new ParqueosModelo();
                $datosActuales = $modelo->obtenerDatosParqueoPorIdYOperador($id_parqueo, $id_operador);

                if (!$datosActuales) {
                    $errores[] = "El parqueo que se va a editar no existe o no tienes permisos.";
                }
            }

            // Verificar si ya existe otro parqueo activo para ese espacio (excepto el actual)
            if (empty($errores)) {
                $existeOtro = $modelo->verificarParqueoExisteExcepcionActual($id_espacio, $id_parqueo);
                if ($existeOtro) {
                    $errores[] = "El espacio seleccionado ya se encuentra ocupado por otro vehículo.";
                }
            }

            // Si no hay errores guardar en la base de datos
            if (empty($errores)) {
                $modelo->editarParqueo($id_parqueo, $id_espacio, $id_vehiculo, $hora_entrada);

                // Si el espacio cambió, liberar el anterior
                if ($datosActuales->espacio_id != $id_espacio) {
                    $modelo->actualizarEstadoEspacio($datosActuales->espacio_id, 'libre');
                    // Ocupamos el nuevo espacio
                    $modelo->actualizarEstadoEspacio($id_espacio, 'ocupado');
                } else {
                    // Si es el mismo espacio, simplemente aseguramos que esté como ocupado (por si acaso)
                    $modelo->actualizarEstadoEspacio($id_espacio, 'ocupado');
                }

                // Insertar Notificacion
                $notificacionModelo = new NotificacionModelo();
                $titulo = "Parqueo editado exitosamente";
                $mensaje = "El Operador " . $_SESSION['nombre'] . " ha editado el parqueo con ID: " . $id_parqueo . " (Espacio: " . $id_espacio . ")";
                $tipo = "alerta";
                $notificacionModelo->insertarNotificacion($id_operador, $titulo, $mensaje, $tipo);

                $_SESSION['exito'] = "Parqueo editado exitosamente.";
                header("Location: ../operador/editar_parqueo.php?id_parqueo=" . Crypto::encrypt($id_parqueo));
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../operador/editar_parqueo.php?id_parqueo=" . Crypto::encrypt($id_parqueo));
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../operador/gestion_entradas_vehiculos.php");
            exit;
        }
    }
}

// Controlador Editar Parqueo
$controlador = new editarParqueoControlador();
$controlador->editarParqueo();
