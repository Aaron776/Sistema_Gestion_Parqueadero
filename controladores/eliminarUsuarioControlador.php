<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

class eliminarUsuarioControlador
{
    public function eliminarUsuario()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_usuario'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_usuario = trim($_POST['id_usuario']);
            $errores = [];
            $id_usuario_logueado = $_SESSION['id_usuario'];

            // Validacion y Sanitizacion
            if (empty($id_usuario)) {
                $errores[] = "El id es obligatorio";
            } elseif (!is_numeric($id_usuario)) {
                $errores[] = "El id debe ser un numero";
            } elseif ($id_usuario == $id_usuario_logueado) {
                $errores[] = "No puedes eliminar tu propia cuenta";
            } elseif ($id_usuario < 0) {
                $errores[] = "El id debe ser mayor a 0";
            }

            // Verificar si el usuario existe para poder eliminarlo
            if (empty($errores)) {
                $modelo = new UsuarioModelo();
                $usuario = $modelo->verificarUsuarioExiste($id_usuario);
                if (!$usuario) {
                    $errores[] = "El usuario no existe";
                }
            }

            if (empty($errores)) {
                $modelo = new UsuarioModelo();
                $modelo->eliminarUsuario($id_usuario);
                $_SESSION['exito'] = "Usuario eliminado exitosamente";
                header("Location: ../admin/gestion_usuarios.php");
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../admin/gestion_usuarios.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../admin/gestion_usuarios.php");
            exit;
        }
    }
}

// Controlador Eliminar Usuario
$controlador = new eliminarUsuarioControlador();
$controlador->eliminarUsuario();
