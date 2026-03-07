<?php
require_once __DIR__ . '/../conexion/bd.php';

class ClienteModelo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

     // Funcion Verificar si existe un cliente con ese mismo email
    public function verificarExistenciaEmail($email)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email AND rol='cliente' LIMIT 1");
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);   
    }

    // Funcion obtener datos del cliente (email y rol) para cambiar la contraseña en caso de haberla olvidado
    public function obtenerDatosClienteEmailRol($email)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT email,rol FROM usuarios WHERE email = :email AND rol='cliente' LIMIT 1");
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion recuperar password
    public function recuperarPasswordCliente($email, $password_encriptada)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE usuarios SET password = :password WHERE email = :email AND rol='cliente'");
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->bindParam(':password', $password_encriptada, PDO::PARAM_STR);
        return $sql->execute();
    }

    // Funcion cambiar password
    public function cambiarPassword($id_cliente, $password_nueva)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE usuarios SET password = :password WHERE id = :id AND rol='cliente'");
        $sql->bindParam(':id', $id_cliente, PDO::PARAM_INT);
        $sql->bindParam(':password', $password_nueva, PDO::PARAM_STR);
        return $sql->execute();
    }

    // Funcion para obtener password actual del cliente
    public function obtenerPasswordActual($id_cliente)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT password FROM usuarios WHERE id = :id AND rol='cliente' LIMIT 1");
        $sql->bindParam(':id', $id_cliente, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }
}
