<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/ClienteModelo.php';

class cambiarPasswordControlador
{
    public function cambiarPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['password_actual']) && isset($_POST['password_nueva'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            $id_cliente = $_SESSION['id_usuario'];
            $password_actual = trim($_POST['password_actual']);
            $password_nueva = trim($_POST['password_nueva']);
            $errores = [];

            // Validacion
            if (empty($password_actual)) {
                $errores[] = "La contraseña actual es obligatoria";
            }

            if (empty($password_nueva)) {
                $errores[] = "La contraseña nueva es obligatoria";
            } elseif (strlen($password_nueva) < 5) {
                $errores[] = "La contraseña nueva debe tener al menos 5 caracteres";
            }

            if ($password_actual === $password_nueva) {
                $errores[] = "La nueva contraseña no puede ser igual a la actual";
            }

            // Si no hay errores procesar
            if (empty($errores)) {
                $modelo = new ClienteModelo();
                $cliente = $modelo->obtenerPasswordActual($id_cliente);

                if ($cliente && password_verify($password_actual, $cliente->password)) {
                    // Encriptar la nueva contraseña
                    $password_nueva_encriptada = password_hash($password_nueva, PASSWORD_DEFAULT);

                    // Cambiar la contraseña (reutilizamos la instancia del modelo)
                    if ($modelo->cambiarPassword($id_cliente, $password_nueva_encriptada)) {
                        $_SESSION['exito'] = "Contraseña actualizada exitosamente";
                        header("Location: ../cliente/cambiar_password.php");
                        exit;
                    } else {
                        $_SESSION['errores'] = ["Error al actualizar la contraseña en la base de datos"];
                    }
                } else {
                    $_SESSION['errores'] = ["La contraseña actual es incorrecta"];
                }
            } else {
                $_SESSION['errores'] = $errores;
            }
            header("Location: ../cliente/cambiar_password.php");
            exit;
        } else {
            $_SESSION['errores'] = ["Solicitud no válida"];
            header("Location: ../cliente/cambiar_password.php");
            exit;
        }
    }
}

// Controlador Cambiar Password
$controlador = new cambiarPasswordControlador();
$controlador->cambiarPassword();
