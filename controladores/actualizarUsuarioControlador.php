<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/UsuarioModelo.php';
require_once __DIR__ . '/../helpers/Crypto.php';

class crearUsuarioControlador
{
    public function insertarUsuario()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_usuario']) && isset($_POST['nombre']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['rol'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_usuario = trim($_POST['id_usuario']);
            $nombre = trim($_POST['nombre']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            $rol = trim($_POST['rol']);
            $errores = [];

            // Validacion y Sanitizacion
            if (empty($id_usuario)) {
                $errores[] = "El id es obligatorio";
            } elseif (!is_numeric($id_usuario)) {
                $errores[] = "El id debe ser un numero";
            } elseif ($id_usuario < 1) {
                $errores[] = "El id debe ser mayor a 0";
            }

            if (empty($nombre)) {
                $errores[] = "El nombre es obligatorio";
            } elseif (strlen($nombre) < 3) {
                $errores[] = "El nombre debe tener al menos 3 caracteres";
            } elseif (strlen($nombre) > 100) {
                $errores[] = "El nombre debe tener menos de 100 caracteres";
            }

            if (empty($email)) {
                $errores[] = "El email es obligatorio";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = "El email debe ser un email valido";
            }

            if (!empty($password)) {
                if (strlen($password) < 5) {
                    $errores[] = "El password debe tener al menos 5 caracteres";
                } elseif (strlen($password) > 100) {
                    $errores[] = "El password debe tener menos de 100 caracteres";
                }
            }

            $roles = ['admin', 'operador'];
            if (empty($rol)) {
                $errores[] = "El rol es obligatorio";
            } elseif (!in_array($rol, $roles)) {
                $errores[] = "El rol debe ser admin u operador";
            }

            // Verificar si el usuario existe en la base de datos
            if (empty($errores)) {
                $modelo = new UsuarioModelo();
                $usuario = $modelo->verificarUsuarioExiste($id_usuario);
                if (!$usuario) {
                    $errores[] = "No existe el usuario que intenta actualizar";
                }
            }

            // verificar si existe un usuario con mismo email excepto el usuario que se va a editar
            if (empty($errores)) {
                $modelo = new UsuarioModelo();
                $existe = $modelo->verificarUsuarioExisteExcepcionActual($email, $id_usuario);
                if ($existe) {
                    $errores[] = "Ya existe otro usuario con el mismo correo electrónico.";
                }
            }

            if (empty($errores)) {
                $modelo = new UsuarioModelo();
                if (!empty($password)) {
                    $password_hasheada = password_hash($password, PASSWORD_DEFAULT);
                    $modelo->actualizarUsuario($id_usuario, $nombre, $email, $rol, $password_hasheada);
                } else {
                    $modelo->actualizarUsuarioSinPassword($id_usuario, $nombre, $email, $rol);
                }
                $_SESSION['exito'] = "Usuario actualizado exitosamente";
                header("Location: ../admin/editar_usuario.php?id_usuario=" . Crypto::encrypt($id_usuario));
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../admin/editar_usuario.php?id_usuario=" . Crypto::encrypt($id_usuario));
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../admin/gestion_usuarios.php");
            exit;
        }
    }
}

// Controlador Insertar Usuario
$controlador = new crearUsuarioControlador();
$controlador->insertarUsuario();
