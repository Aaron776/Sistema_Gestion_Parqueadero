<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/ParqueosModelo.php';
require_once __DIR__ . '/../modelos/NotificacionModelo.php';
require_once __DIR__ . '/../helpers/Crypto.php';


class registrarSalidaVehiculoControlador
{
    public function registrarSalidaVehiculo()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_parqueo']) && isset($_POST['id_operador']) && isset($_POST['estado']) && isset($_POST['hora_entrada']) && isset($_POST['hora_salida']) && isset($_POST['id_espacio'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_parqueo   = trim($_POST['id_parqueo']);
            $id_operador  = trim($_POST['id_operador']);
            $estado       = trim($_POST['estado']);
            $hora_entrada = trim($_POST['hora_entrada']);
            $hora_salida  = trim($_POST['hora_salida']);
            $id_espacio   = trim($_POST['id_espacio']);
            $errores      = [];

            // ── Validaciones básicas ──────────────────────────────────────
            if (empty($id_parqueo) || !is_numeric($id_parqueo) || $id_parqueo <= 0) {
                $errores[] = "El id del parqueo es inválido.";
            }

            if (empty($id_operador) || !is_numeric($id_operador) || $id_operador <= 0) {
                $errores[] = "El id del operador es inválido.";
            }

            if (empty($id_espacio) || !is_numeric($id_espacio) || $id_espacio <= 0) {
                $errores[] = "El id del espacio es inválido.";
            }

            $estadosValidos = ['finalizado', 'cancelado'];
            if (empty($estado) || !in_array($estado, $estadosValidos)) {
                $errores[] = "El estado debe ser 'finalizado' o 'cancelado'.";
            }

            if (empty($hora_entrada)) {
                $errores[] = "La hora de entrada es obligatoria.";
            }

            if (empty($hora_salida)) {
                $errores[] = "La hora de salida es obligatoria.";
            }

            // Validar que la hora de salida sea posterior a la de entrada
            if (!empty($hora_entrada) && !empty($hora_salida) && strtotime($hora_salida) <= strtotime($hora_entrada)) {
                $errores[] = "La hora de salida debe ser posterior a la hora de entrada.";
            }

            // ── Verificar que el parqueo existe, está activo y pertenece al operador ──
            if (empty($errores)) {
                $modelo  = new ParqueosModelo();
                $parqueo = $modelo->obtenerParqueoPorIdYOperadorYActivo($id_parqueo, $id_operador, $id_espacio);
                if (!$parqueo) {
                    $errores[] = "El parqueo no existe, no está activo o no pertenece a este operador.";
                }
            }

            // ── Calcular el total según la tarifa del tipo de vehículo ────
            if (empty($errores)) {
                $modelo  = new ParqueosModelo();
                $datos   = $modelo->obtenerTarifaPorParqueo($id_parqueo);

                if (!$datos) {
                    $errores[] = "No se encontró la tarifa para el tipo de vehículo de este parqueo.";
                }
            }

            // ── Si no hay errores, calcular monto y guardar ──────────────
            if (empty($errores)) {
                /*
                 * LÓGICA DE CÁLCULO
                 * -------------------------------------------------
                 * Calculamos la diferencia real entre hora_entrada
                 * (la que viene del formulario, ya ajustada por el
                 * operador) y hora_salida.
                 *
                 * Reglas:
                 *   • < 30 días completos → se cobra por HORAS
                 *     (se redondea hacia arriba con ceil para no
                 *      cobrar menos de 1 hora aunque sean pocos
                 *      minutos)
                 *   • ≥ 30 días completos → se cobra por DÍAS
                 *     (permite tarifas de larga estadía)
                 *
                 * Si la tarifa no está configurada para el tramo
                 * que corresponde (tarifa_dia = NULL), se usa
                 * tarifa_hora como fallback.
                 */
                /* 
                 * strtotime() es una función de PHP que convierte una cadena de texto 
                 * con formato de fecha/hora (ej: "2024-03-04 10:00:00") en un "Unix Timestamp".
                 * Un Timestamp es el número total de segundos que han pasado desde 
                 * el 1 de enero de 1970. Esto nos permite hacer restas matemáticas 
                 * para calcular la diferencia de tiempo en segundos.
                 */
                $tsEntrada = strtotime($hora_entrada);
                $tsSalida  = strtotime($hora_salida);

                // Duración total en segundos
                $duracionSeg = $tsSalida - $tsEntrada;

                // Convertir a horas y días
                $horas = $duracionSeg / 3600;          // puede tener decimales
                $dias  = $duracionSeg / 86400;          // 86400 seg = 1 día

                $tarifaHora = (float)$datos->tarifa_hora;
                $tarifaDia  = (float)$datos->tarifa_dia;
                $tarifaMes  = (float)$datos->tarifa_mes;

                if ($dias >= 30 && $tarifaMes > 0) {
                    // Cobrar por meses completos + días sobrantes
                    $mesesCompletos = floor($dias / 30);
                    $diasSobrantes  = $dias - ($mesesCompletos * 30);
                    $total = ($mesesCompletos * $tarifaMes)
                        + ceil($diasSobrantes) * ($tarifaDia > 0 ? $tarifaDia : $tarifaHora * 24);
                } elseif ($dias >= 1 && $tarifaDia > 0) {
                    // Cobrar por días completos + horas sobrantes
                    $diasCompletos  = floor($dias);
                    $horasSobrantes = ($diasSobrantes = $dias - $diasCompletos) * 24;
                    $total = ($diasCompletos * $tarifaDia)
                        + ceil($horasSobrantes) * $tarifaHora;
                } else {
                    // Cobrar por horas (mínimo 1 hora)
                    $horasCobradas = max(1, ceil($horas));
                    $total = $horasCobradas * $tarifaHora;
                }

                $total = round($total, 2);

                // Guardar salida del vehiculo en base de datos
                $modelo->registrarSalidaVehiculo($id_parqueo, $hora_salida, $total, $estado);

                // actualizar estado del espacio a libre
                $modelo->actualizarEstadoEspacio($id_espacio, 'libre');

                // Insertar notificación
                $titulo  = "Parqueo Finalizado";
                $mensaje = "El operador " . $_SESSION['nombre'] . " ha registrado la salida del vehículo. Total cobrado: $" . number_format($total, 2);
                $tipo    = "exito";
                $notificacionModelo = new NotificacionModelo();
                $notificacionModelo->insertarNotificacion($id_operador, $titulo, $mensaje, $tipo);

                $_SESSION['exito'] = "Salida registrada exitosamente";
                header("Location: ../operador/registrar_salida.php?id_parqueo=" . Crypto::encrypt($id_parqueo));
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../operador/registrar_salida.php?id_parqueo=" . Crypto::encrypt($id_parqueo));
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envío del formulario."];
            header("Location: ../operador/gestion_salidas_vehiculos.php");
            exit;
        }
    }
}

// Instanciar y ejecutar el controlador
$controlador = new registrarSalidaVehiculoControlador();
$controlador->registrarSalidaVehiculo();
