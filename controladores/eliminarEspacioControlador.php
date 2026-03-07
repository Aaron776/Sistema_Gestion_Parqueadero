<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/EspaciosModelo.php';

class eliminarEspacioControlador
{
    public function eliminarEspacio()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_espacio'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_espacio = trim($_POST['id_espacio']);
            $errores = [];

            // Validacion y Sanitizacion
            if (empty($id_espacio)) {
                $errores[] = "El id del espacio es obligatorio";
            } elseif (!is_numeric($id_espacio)) {
                $errores[] = "El id del espacio debe ser un numero";
            } elseif ($id_espacio < 0) {
                $errores[] = "El id del espacio debe ser mayor a 0";
            }

            // Verificar si el espacio existe para poder eliminarlo
            if (empty($errores)) {
                $modelo = new EspaciosModelo();
                $espacio = $modelo->verificarEspacioExiste($id_espacio);
                if (!$espacio) {
                    $errores[] = "El espacio no existe";
                }
            }

            if (empty($errores)) {
                $modelo = new EspaciosModelo();
                $modelo->eliminarEspacio($id_espacio);
                $_SESSION['exito'] = "Espacio eliminado exitosamente";
                header("Location: ../admin/gestion_espacios.php");
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../admin/gestion_espacios.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../admin/gestion_espacios.php");
            exit;
        }
    }
}

// Controlador Eliminar Espacio
$controlador = new eliminarEspacioControlador();
$controlador->eliminarEspacio();
