<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

class crearUsuarioControlador
{
    public function insertarUsuario()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nombre']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['rol'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $nombre = trim($_POST['nombre']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            $rol = trim($_POST['rol']);
            $errores = [];

            // Validacion y Sanitizacion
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

            if (empty($password)) {
                $errores[] = "El password es obligatorio";
            } elseif (strlen($password) < 5) {
                $errores[] = "El password debe tener al menos 5 caracteres";
            } elseif (strlen($password) > 100) {
                $errores[] = "El password debe tener menos de 100 caracteres";
            }

            $roles = ['admin', 'operador'];
            if (empty($rol)) {
                $errores[] = "El rol es obligatorio";
            } elseif (!in_array($rol, $roles)) {
                $errores[] = "El rol debe ser admin u operador";
            }

            // Verificar si existe un usuario con el mismo email 
            if (empty($errores)) {
                $modelo = new UsuarioModelo();
                $usuario = $modelo->verificarUsuarioRepetidoEmail($email);
                if ($usuario) {
                    $errores[] = "Ya existe un usuario con ese email";
                }
            }

            if (empty($errores)) {
                $password_hasheada = password_hash($password, PASSWORD_DEFAULT);
                $modelo = new UsuarioModelo();
                $modelo->insertarUsuario($nombre, $email, $password_hasheada, $rol);
                $_SESSION['exito'] = "Usuario registrado exitosamente";
                header("Location: ../admin/agregar_usuario.php");
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../admin/agregar_usuario.php");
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
