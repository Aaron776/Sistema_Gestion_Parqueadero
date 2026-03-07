<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/ParqueosModelo.php';
require_once __DIR__ . '/../modelos/NotificacionModelo.php';



class eliminarParqueoControlador
{
    public function eliminarParqueo()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_parqueo']) && isset($_POST['id_operador']) && isset($_POST['id_espacio'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_parqueo = trim($_POST['id_parqueo']);
            $id_operador = trim($_POST['id_operador']);
            $id_espacio = trim($_POST['id_espacio']);
            $errores = [];

            // Validacion y Sanitizacion
            if (empty($id_parqueo)) {
                $errores[] = "El id del parqueo es obligatorio";
            } elseif (!is_numeric($id_parqueo)) {
                $errores[] = "El id del parqueo debe ser un numero";
            } elseif ($id_parqueo < 0) {
                $errores[] = "El id del parqueo debe ser mayor a 0";
            }

            if (empty($id_operador)) {
                $errores[] = "El id del operador es obligatorio";
            } elseif (!is_numeric($id_operador)) {
                $errores[] = "El id del operador debe ser un numero";
            } elseif ($id_operador < 0) {
                $errores[] = "El id del operador debe ser mayor a 0";
            }

            if (empty($id_espacio)) {
                $errores[] = "El id del espacio es obligatorio";
            } elseif (!is_numeric($id_espacio)) {
                $errores[] = "El id del espacio debe ser un numero";
            } elseif ($id_espacio < 0) {
                $errores[] = "El id del espacio debe ser mayor a 0";
            }

            // Verificar si el parque existe y le pertenece al operador
            if (empty($errores)) {
                $modelo = new ParqueosModelo();
                $parqueo = $modelo->obtenerParqueoPorIdYOperador($id_parqueo, $id_operador);
                if (!$parqueo) {
                    $errores[] = "El parqueo no existe o no le pertenece al operador";
                }
            }

            if (empty($errores)) {
                $modelo = new ParqueosModelo();
                $modelo->eliminarParqueo($id_parqueo, $id_operador);

                // Actualizar el espacio a disponible
                $modelo->actualizarEstadoEspacio($id_espacio, "libre");

                //Insertar Notificacion
                $modelo = new NotificacionModelo();
                $titulo = "Parqueo eliminado";
                $mensaje = "El operador " . $_SESSION['nombre'] . " ha eliminado el parqueo con ID: " . $id_parqueo;
                $tipo = "alerta";
                $modelo->insertarNotificacion($id_operador, $titulo, $mensaje, $tipo);

                $_SESSION['exito'] = "Parqueo eliminado exitosamente";
                header("Location: ../operador/gestion_entradas_vehiculos.php");
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../operador/gestion_entradas_vehiculos.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../operador/gestion_entradas_vehiculos.php");
            exit;
        }
    }
}

// Controlador Eliminar Parqueo
$controlador = new eliminarParqueoControlador();
$controlador->eliminarParqueo();
