<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/VehiculosModelo.php';
require_once __DIR__ . '/../helpers/Crypto.php';
require_once __DIR__ . '/../modelos/NotificacionModelo.php';

class editarVehiculoControlador
{
    public function editarVehiculo()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_vehiculo']) && isset($_POST['placa']) && isset($_POST['tipo_vehiculo']) && isset($_POST['marca']) && isset($_POST['color']) && isset($_POST['id_cliente'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_vehiculo = trim($_POST['id_vehiculo']);
            $placa = trim($_POST['placa']);
            $tipo_vehiculo = trim($_POST['tipo_vehiculo']);
            $marca = trim($_POST['marca']);
            $color = trim($_POST['color']);
            $id_cliente = trim($_POST['id_cliente']);
            $errores = [];


            // Validacion y Sanitizacion
            if (empty($tipo_vehiculo)) {
                $errores[] = "El tipo de vehiculo es obligatorio";
            } elseif (!is_numeric($tipo_vehiculo)) {
                $errores[] = "El tipo de vehiculo no es valido";
            } elseif ($tipo_vehiculo <= 0) {
                $errores[] = "El tipo de vehiculo no es valido";
            }

            $marcas = ['toyota', 'nissan', 'chevrolet', 'ford', 'honda', 'hyundai', 'kia', 'mazda', 'bmw', 'mercedes-benz', 'audi', 'volkswagen', 'renault', 'peugeot', 'fiat', 'suzuki', 'mitsubishi', 'subaru', 'chery', 'jac', 'citroen', 'otro'];
            if (empty($marca)) {
                $errores[] = "La marca es obligatoria";
            } elseif (!in_array($marca, $marcas)) {
                $errores[] = "La marca no es valida";
            }

            if (empty($placa)) {
                $errores[] = "La placa es obligatoria";
            } elseif (!preg_match('/^[A-Z]{3}[0-9]{3}$/', $placa)) {
                $errores[] = "La placa no es valida";
            } elseif (strlen($placa) != 6) {
                $errores[] = "La placa debe tener 6 caracteres";
            }

            $colores = ['rojo', 'azul', 'verde', 'amarillo', 'negro', 'blanco', 'gris', 'naranja', 'beige', 'dorado', 'plata', 'marron', 'morado'];
            if (empty($color)) {
                $errores[] = "El color es obligatorio";
            } elseif (!in_array($color, $colores)) {
                $errores[] = "El color no es valido";
            }

            if (empty($id_cliente)) {
                $errores[] = "El cliente es obligatorio";
            } elseif (!is_numeric($id_cliente)) {
                $errores[] = "El cliente no es valido";
            } elseif ($id_cliente <= 0) {
                $errores[] = "El cliente no es valido";
            }

            // Verificar si ese auto existe mediante id
            if (empty($errores)) {
                $modelo = new VehiculosModelo();
                $existe = $modelo->obtenerVehiculoPorId($id_vehiculo);
                if (!$existe) {
                    $errores[] = "El vehiculo que se va a editar no existe";
                }
            }

            // Verificar si si ya existe un vehiculo con esa misma placa excepto el que se esta editando
            if (empty($errores)) {
                $modelo = new VehiculosModelo();
                $existe = $modelo->verificarVehiculoExisteExcepcionActual($id_vehiculo, $placa);
                if ($existe) {
                    $errores[] = "Ya existe un vehiculo con esa placa.";
                }
            }



            // Si no hay errores guardar en la base de datos
            if (empty($errores)) {
                $modelo = new VehiculosModelo();
                $modelo->editarVehiculo($id_vehiculo, $tipo_vehiculo, $marca, $placa, $color);

                // Insertar Notificacion
                $titulo = "Vehículo editado";
                $mensaje = "El cliente " . $_SESSION['nombre'] . " ha editado información del vehículo con placa " . $placa;
                $tipo = "alerta";
                $notificacion = new NotificacionModelo();
                $notificacion->insertarNotificacion($id_cliente, $titulo, $mensaje, $tipo);

                $_SESSION['exito'] = "Vehiculo editado exitosamente";
                header("Location: ../cliente/editar_vehiculo.php?id_vehiculo=" . Crypto::encrypt($id_vehiculo));
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../cliente/editar_vehiculo.php?id_vehiculo=" . Crypto::encrypt($id_vehiculo));
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../cliente/gestion_vehiculos.php");
            exit;
        }
    }
}

// Controlador Insertar Usuario
$controlador = new editarVehiculoControlador();
$controlador->editarVehiculo();
