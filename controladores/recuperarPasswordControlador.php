<?php
require_once __DIR__ . '/../conexion/session.php';
require_once __DIR__ . '/../modelos/ClienteModelo.php';
require_once '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class recuperarPasswordControlador
{
    public function recuperarPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header("Location: ../acceso_denegado.php");
                exit;
            }

            // Recibir datos del formulario
            $email = trim($_POST['email']);
            $errores = [];

            // Validacion y Sanitizacion
            if (empty($email)) {
                $errores[] = "El email es obligatorio";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = "El email debe ser un email valido";
            }



            // Verificar si el cliente existe con ese email
            if (empty($errores)) {
                $modelo = new ClienteModelo();
                try{
                    $cliente = $modelo->verificarExistenciaEmail($email);
                    if (!$cliente) {
                        $errores[] = "No existe un cliente con ese email";
                    }
                } catch (Exception $e) {
                    error_log("Error al verificar el cliente: " . $e->getMessage());
                    $errores[] = "Error al verificar el cliente";
                }
            }

            if (empty($errores)) {
                $modelo = new ClienteModelo();
                $cliente= $modelo->obtenerDatosClienteEmailRol($email);
                if ($cliente->rol == 'cliente') {
                    $nuevaPassword = substr(bin2hex(random_bytes(4)), 0, 8);
                    $password_hasheada = password_hash($nuevaPassword, PASSWORD_DEFAULT);
                    $modelo->recuperarPasswordCliente($email, $password_hasheada);

                    // Enviar correo con PHPMailer
                    $mail = new PHPMailer(true);

                    try {
                        $mail->isSMTP();
                        $mail->Host       = 'smtp.gmail.com';
                        $mail->SMTPAuth   = true;
                        $mail->Username   = 'aronortiz759@gmail.com'; // Tu correo
                        $mail->Password   = 'swtqxrzc fvcs pspz';    // Contraseña o App Password
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                        $mail->Port       = 465;
                        $mail->CharSet    = 'UTF-8';

                        $mail->setFrom('aronortiz759@gmail.com', 'PARKSMART');
                        $mail->addAddress($cliente->email);

                        $mail->isHTML(true);
                        $mail->Subject = 'Recuperación de contraseña - PARKSMART';
                        $mail->Body    = "
                                <h2>Recuperación de contraseña</h2>
                                <p>Hola, has solicitado recuperar tu contraseña.</p>
                                <p>Tu nueva contraseña es: <b>{$nuevaPassword}</b></p>
                                <p>Te recomendamos cambiarla después de iniciar sesión.</p>
                            ";

                        $mail->send();
                        $_SESSION['exito'] = "¡Correo enviado! Por favor revisa tu bandeja de entrada.";
                        header("Location: ../recuperar_password.php");
                        exit();
                    } catch (Exception $e) {
                        $_SESSION['errores'] = ["Error al enviar el correo: {$mail->ErrorInfo}"];
                        header("Location: ../recuperar_password.php");
                        exit();
                    }
                } else {
                    $_SESSION['errores'] = ['Esta funcion esta permitida solo para el cliente, si eres operador o admin no puedes recuperar tu contraseña por este medio'];
                    header("Location: ../recuperar_password.php");
                    exit();
                }
            } else {
                $_SESSION['errores'] = $errores;
                header("Location: ../recuperar_password.php");
                exit;
            }
        } else {
            $_SESSION['errores'] = ["Error en el envio del formulario"];
            header("Location: ../recuperar_password.php");
            exit;
        }
    }
}

// Controlador Insertar Usuario
$controlador = new recuperarPasswordControlador();
$controlador->recuperarPassword();
