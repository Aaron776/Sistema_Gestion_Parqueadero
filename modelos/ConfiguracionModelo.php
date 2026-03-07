<?php
require_once __DIR__ . '/../conexion/bd.php';

class ConfiguracionModelo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

     // Funcion para recuperar los datos del usuario cliente para poder actualizarlo
     public function obtenerDatosCliente($id_usuario)
     {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT nombre, email FROM usuarios WHERE id = :id AND rol='cliente' LIMIT 1");
        $sql->bindParam(':id', $id_usuario, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
     }

     // Funcion verificar si ese usuario cliente existe en la base de datos
     public function verificarUsuarioExiste($id_usuario)
     {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id FROM usuarios WHERE id = :id AND rol='cliente' LIMIT 1");
        $sql->bindParam(':id', $id_usuario, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
     }

     // Funcion verificar si ese email cliente existe en la base de datos
     public function verificarEmailExiste($email)
     {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email AND rol='cliente' LIMIT 1");
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
     }

     // Funcion para actualizar los datos del usuario cliente
     public function actualizarDatosCliente($id_usuario, $nombre, $email)
     {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id AND rol='cliente'");
        $sql->bindParam(':id', $id_usuario, PDO::PARAM_INT);
        $sql->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        return $sql->execute();
     }
}
