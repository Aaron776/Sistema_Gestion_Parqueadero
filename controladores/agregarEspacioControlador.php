<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/EspaciosModelo.php';

class crearEspacioControlador
{
    public function insertarEspacio()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['codigo']) && isset($_POST['tipo_vehiculo'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $codigo = trim($_POST['codigo']);
            $tipo_vehiculo = trim($_POST['tipo_vehiculo']);
            $errores = [];

            // Validacion y Sanitizacion
            if (empty($codigo)) {
                $errores[] = "El codigo del espacio es obligatorio";
            } elseif (strlen($codigo) < 2) {
                $errores[] = "El codigo del espacio debe tener al menos 2 caracteres";
            } elseif (strlen($codigo) > 100) {
                $errores[] = "El codigo del espacio debe tener menos de 100 caracteres";
            }

            if (empty($tipo_vehiculo)) {
                $errores[] = "El tipo de vehiculo es obligatorio";
            }

            // Verificar si el codigo de espacio ya esta registrado (debe ser unico)
            if (empty($errores)) {
                $modelo = new EspaciosModelo();
                $existe = $modelo->verificarEspacioExiste($codigo);
                if ($existe) {
                    $errores[] = "El código de espacio ya está registrado. Por favor, usa un identificador único.";
                }
            }

            // Si no hay errores guardar en la base de datos
            if (empty($errores)) {
                $modelo = new EspaciosModelo();
                $modelo->agregarEspacio($codigo, $tipo_vehiculo);
                $_SESSION['exito'] = "Espacio registrado exitosamente";
                header("Location: ../admin/agregar_espacio.php");
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../admin/agregar_espacio.php");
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
$controlador = new crearEspacioControlador();
$controlador->insertarEspacio();
