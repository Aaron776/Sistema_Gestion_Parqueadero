<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/PagosModelo.php';
require_once __DIR__ . '/../modelos/NotificacionModelo.php';
require_once __DIR__ . '/../modelos/ParqueosModelo.php';
require_once __DIR__ . '/../helpers/Crypto.php';


class registroPagoControlador
{
    public function registroPago()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_parqueo']) && isset($_POST['metodo_pago']) && isset($_POST['monto'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_parqueo = trim($_POST['id_parqueo']);
            $metodo_pago = trim($_POST['metodo_pago']);
            $monto = trim($_POST['monto']);
            $errores = [];

            // Validacion y Sanitizacion
            if (empty($id_parqueo)) {
                $errores[] = "El id del parqueo es obligatorio";
            } elseif (!is_numeric($id_parqueo)) {
                $errores[] = "El id del parqueo debe ser un numero";
            } elseif ($id_parqueo < 0) {
                $errores[] = "El id del parqueo debe ser mayor a 0";
            }

            $metodo_pagos = ['efectivo', 'tarjeta', 'transferencia'];
            if (empty($metodo_pago)) {
                $errores[] = "El metodo de pago es obligatorio";
            } elseif (!in_array($metodo_pago, $metodo_pagos)) {
                $errores[] = "El metodo de pago no es valido";
            }

            if (empty($monto)) {
                $errores[] = "El monto es obligatorio";
            } elseif (!is_numeric($monto)) {
                $errores[] = "El monto debe ser un numero";
            } elseif ($monto < 0) {
                $errores[] = "El monto debe ser mayor a 0";
            }

            // Verificar si el parqueo existe
            if (empty($errores)) {
                $modelo = new ParqueosModelo();
                $parqueo = $modelo->obtenerParqueoPorId($id_parqueo);
                if (!$parqueo) {
                    $errores[] = "El parqueo no existe";
                }
            }

            if (empty($errores)) {
                $modelo = new PagosModelo();
                $modelo->registrarPago($id_parqueo, $monto, $metodo_pago);

                // Insertar Notificacion
                $modelo = new NotificacionModelo();
                $id_operador = $_SESSION['id_usuario'];
                $titulo = "Pago registrado exitosamente";
                $tipo = "exito";
                $mensaje = "El operador " . $_SESSION['nombre'] . " ha registrado el pago del parqueo " . $id_parqueo . " exitosamente";
                $modelo->insertarNotificacion($id_operador, $titulo, $mensaje, $tipo);

                $_SESSION['exito'] = "Pago registrado exitosamente";
                header("Location: ../operador/registrar_pago.php?id_parqueo=" . Crypto::encrypt($id_parqueo));
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../operador/registrar_pago.php?id_parqueo=" . Crypto::encrypt($id_parqueo));
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../operador/gestion_salidas_vehiculos.php");
            exit;
        }
    }
}

// Controlador registroPago
$controlador = new registroPagoControlador();
$controlador->registroPago();
