<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

class registroControlador
{
    public function registroUsuario()
    {
        // Recibir datos del formulario
        $nombre = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $repetir_password = trim($_POST['repetir_password']);
        $errores = [];

        // Validacion y Sanitizacion
        if (empty($nombre)) {
            $errores[] = "El nombre es obligatorio";
        } elseif (strlen($nombre) < 5) {
            $errores[] = "El nombre debe tener al menos 5 caracteres";
        } elseif (strlen($nombre) > 100) {
            $errores[] = "El nombre debe tener menos de 100 caracteres";
        }

        if (empty($email)) {
            $errores[] = "El email es obligatorio";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El email no es valido";
        }

        if (empty($password)) {
            $errores[] = "La contraseña es obligatoria";
        } elseif (strlen($password) < 5) {
            $errores[] = "La contraseña debe tener al menos 5 caracteres";
        }

        if (empty($repetir_password)) {
            $errores[] = "La confirmacion de contraseña es obligatoria";
        } elseif ($password !== $repetir_password) {
            $errores[] = "Las contraseñas no coinciden";
        }

        // Verificar si el usuario ya existe con el mismo email
        if (empty($errores)) {
            $modelo = new UsuarioModelo();
            $usuario = $modelo->verificarUsuarioRepetido($email);
            if ($usuario) {
                $errores[] = "El email ya esta registrado";
            }
        }

        if (empty($errores)) {
            $password_hasheada = password_hash($password, PASSWORD_DEFAULT);
            $modelo = new UsuarioModelo();
            $modelo->registrarUsuario($nombre, $email, $password_hasheada);  // Insertar usuario en la base de datos
            $usuario = $modelo->obtenerUltimoIdUsuarioInsertado();  // Obtener el ultimo id del ultimo usuario insertado
            if ($usuario && $usuario->rol == 'cliente') { // Verificar si el usuario es cliente
                // Establecer variables de sesión para inicio de sesión automático
                $_SESSION['logueado'] = true;
                $_SESSION['id_usuario'] = $usuario->id_usuario;
                $_SESSION['nombre'] = $nombre;
                $_SESSION['rol'] = $usuario->rol;

                header("Location: ../cliente/dash_cliente.php");
                exit;
            } else {
                header("Location: ../registro.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = $errores;
            header("Location: ../registro.php");
            exit;
        }
    }
}

// Controlador Registro
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nombre']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['repetir_password'])) {
    $registro = new registroControlador();
    $registro->registroUsuario();
} else {
    $_SESSION['errores'] = ["Acceso no autorizado"];
    header("Location: ../registro.php");
    exit;
}
