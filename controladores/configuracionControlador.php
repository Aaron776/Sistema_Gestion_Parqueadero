<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/ConfiguracionModelo.php';


class editarConfiguracionControlador
{
    public function editarConfiguracion()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_usuario']) &&isset($_POST['nombre']) && isset($_POST['email'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $id_usuario = trim($_POST['id_usuario']);
            $nombre = trim($_POST['nombre']);
            $email = trim($_POST['email']);
            $errores = [];

        
            // Validacion y Sanitizacion
            if (empty($id_usuario)) {
                $errores[] = "El id del usuario es obligatorio";
            } elseif (!is_numeric($id_usuario)) {
                $errores[] = "El id del usuario debe ser un numero";
            }elseif ($id_usuario <= 0) {
                $errores[] = "El id del usuario debe ser un numero positivo";
            }

            if (empty($email)) {
                $errores[] = "El email es obligatorio";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = "El email debe ser un email valido";
            }

            if (empty($nombre)) {
                $errores[] = "El nombre es obligatorio";
            } elseif (strlen($nombre) < 2) {
                $errores[] = "El nombre debe tener al menos 2 caracteres";
            }elseif (strlen($nombre) > 100) {
                $errores[] = "El nombre debe tener menos de 100 caracteres";
            }

            // Verificar si el espacion que se va a editar existe
            $modelo = new ConfiguracionModelo();
            $existe = $modelo->verificarUsuarioExiste($id_usuario);
            if (!$existe) {
                $errores[] = "El usuario que se va a editar no existe";
            }

            // Validar que el email no se repita en otro usuario
            $modelo = new ConfiguracionModelo();
            $existeEmail = $modelo->verificarEmailExiste($email);
            if ($existeEmail) {
                $errores[] = "Este email ya se encuentra registrado en otro usuario";
            }

            // Si no hay errores guardar en la base de datos
            if (empty($errores)) {
                $modelo = new ConfiguracionModelo();
                $modelo->actualizarDatosCliente($id_usuario, $nombre, $email);
                $_SESSION['exito'] = "Datos del cliente editados exitosamente";
                header("Location: ../cliente/configuracion.php");
                exit;
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../cliente/configuracion.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../cliente/configuracion.php");
            exit;
        }
    }
}

// Controlador Editar Configuracion
$controlador = new editarConfiguracionControlador();
$controlador->editarConfiguracion();
?>
