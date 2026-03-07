<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/EspaciosModelo.php';
require_once __DIR__ . '/../helpers/Crypto.php';

class editarEspacioControlador
{
    public function editarEspacio()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_espacio']) &&isset($_POST['codigo']) && isset($_POST['tipo_vehiculo'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $codigo = trim($_POST['codigo']);
            $id_espacio = trim($_POST['id_espacio']);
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

            if (empty($id_espacio)) {
                $errores[] = "El id del espacio es obligatorio";
            } elseif (!is_numeric($id_espacio)) {
                $errores[] = "El id del espacio debe ser un numero";
            }elseif ($id_espacio <= 0) {
                $errores[] = "El id del espacio debe ser un numero positivo";
            }

            if (empty($tipo_vehiculo)) {
                $errores[] = "El tipo de vehiculo es obligatorio";
            }

            // Verificar si el espacion que se va a editar existe
            $modelo = new EspaciosModelo();
            $existe = $modelo->verificarEspacioExistePorId($id_espacio);
            if (!$existe) {
                $errores[] = "El espacio que se va a editar no existe";
            }

            // Verificar si ya existe el espacio 
            if (empty($errores)) {
                $modelo = new EspaciosModelo();
                $existe = $modelo->verificarEspacioExisteExcepcionActual($codigo, $id_espacio);
                if ($existe) {
                    $errores[] = "El código de espacio ya está registrado. Por favor, usa un identificador único.";
                }
            }

            // Si no hay errores guardar en la base de datos
            if (empty($errores)) {
                $modelo = new EspaciosModelo();
                $modelo->editarEspacio($codigo, $tipo_vehiculo, $id_espacio);
                $_SESSION['exito'] = "Espacio editado exitosamente";
                header("Location: ../admin/editar_espacio.php?id_espacio=" . Crypto::encrypt($id_espacio));
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../admin/editar_espacio.php?id_espacio=" . Crypto::encrypt($id_espacio));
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
$controlador = new editarEspacioControlador();
$controlador->editarEspacio();
