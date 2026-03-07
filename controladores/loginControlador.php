<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

class usuarioControlador
{
    // Funcion del Controlador para el Login
    public function login()
    {
        // Recibir datos del formulario
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $errores = [];

        // Validacion y Sanitizacion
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

        // Validar intentos fallidos
        if ($_SESSION['intentos'] >= 5) {
            if (!isset($_SESSION['bloqueado_tiempo'])) {
                $_SESSION['bloqueado_tiempo'] = time();
            }
            $tiempo_transcurrido = time() - $_SESSION['bloqueado_tiempo'];
            $tiempo_espera = 60;

            if ($tiempo_transcurrido < $tiempo_espera) {
                $restante = $tiempo_espera - $tiempo_transcurrido;
                $_SESSION['errores'] = ["Demasiados intentos. Intenta en $restante segundos."];
                header("Location: ../login.php");
                exit();
            } else {
                $_SESSION['intentos'] = 0;
                unset($_SESSION['bloqueado_tiempo']);
            }
        }

        if (empty($errores)) {
            $modelo = new UsuarioModelo();
            $usuario = $modelo->login($email);

            if ($usuario && (password_verify($password, $usuario->password) || $password === $usuario->password)) {
                $_SESSION['id_usuario'] = $usuario->id;
                $_SESSION['nombre'] = $usuario->nombre;
                $_SESSION['email'] = $usuario->email;
                $_SESSION['rol'] = $usuario->rol;
                $_SESSION['estado'] = $usuario->estado;
                $_SESSION['logueado'] = true;

                $rol = strtolower($usuario->rol);
                switch ($rol) {
                    case 'admin':
                        header("Location: ../admin/dash_admin.php");
                        exit;
                    case 'operador':
                        header("Location: ../operador/dash_operador.php");
                        exit;
                    case 'cliente':
                        header("Location: ../cliente/dash_cliente.php");
                        exit;
                    default:
                        header("Location: ../login.php");
                        exit;
                }
            } else {
                $_SESSION['intentos']++;
                if ($_SESSION['intentos'] >= 5) {
                    $_SESSION['bloqueado_tiempo'] = time();
                    $errores[] = "Demasiados intentos fallidos. Intenta nuevamente en 1 minuto.";
                }
                $_SESSION['errores'] = ["Email o contraseña incorrectos"];
                header("Location: ../login.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = $errores;
            header("Location: ../login.php");
            exit;
        }
    }
}

// Controlador Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email']) && isset($_POST['password'])) {
    $logueo = new usuarioControlador();
    $logueo->login();
} else {
    $_SESSION['errores'] = ["Error en el formulario"];
    header("Location: ../login.php");
    exit;
}
