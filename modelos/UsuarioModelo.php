<?php
require_once __DIR__ . '/../conexion/bd.php';

class UsuarioModelo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

    // Función exclusiva para insertar en la BD
    public function registrarUsuario($nombre, $email, $password_encriptada)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nombre, :email, :password, 'cliente')");
        $sql->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->bindParam(':password', $password_encriptada, PDO::PARAM_STR);
        return $sql->execute();
    }

    // Funcion Verificar Usuario Repetido
    public function verificarUsuarioRepetido($email)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->execute();
        $usuario = $sql->fetch(PDO::FETCH_OBJ);
        return $usuario;
    }

    // Función Login
    public function login($email)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id,nombre,password,email,rol,estado FROM usuarios WHERE email = :email");
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->execute();
        $usuario = $sql->fetch(PDO::FETCH_OBJ);
        return $usuario;
    }

    // Función listar usuarios
    public function obtenerUsuarios($limit, $offset)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id as id_usuario,nombre,email,rol,estado FROM usuarios WHERE estado='true' AND rol!='cliente' ORDER BY id DESC LIMIT :limit OFFSET :offset");
        $sql->bindParam(':limit', $limit, PDO::PARAM_INT);
        $sql->bindParam(':offset', $offset, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Funcion Obtener total de usuarios
    public function obtenerTotalUsuarios()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM usuarios WHERE estado='true' AND rol!='cliente'");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion Obtener total de usuarios de acuerdo al rol de ADMIN
    public function obtenerTotalUsuariosAdmin()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM usuarios WHERE estado='true' AND rol='admin'");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion Obtener total de usuarios de acuerdo al rol de Operador
    public function obtenerTotalUsuariosOperador()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM usuarios WHERE estado='true' AND rol='operador'");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion verificar usuario existe
    public function verificarUsuarioExiste($id_usuario)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id_usuario LIMIT 1");
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion Eliminar usuario
    public function eliminarUsuario($id_usuario)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE usuarios SET estado = 'false' WHERE id = :id_usuario");
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        return $sql->execute();
    }

    // Funcion Insertar usuario
    public function insertarUsuario($nombre, $email, $password_encriptada, $rol)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nombre, :email, :password, :rol)");
        $sql->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->bindParam(':password', $password_encriptada, PDO::PARAM_STR);
        $sql->bindParam(':rol', $rol, PDO::PARAM_STR);
        return $sql->execute();
    }

    // Funcion Verificar si existe usuario con el mismo email
    public function verificarUsuarioRepetidoEmail($email)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion obtener datos de usuario para editar
    public function obtenerDatosUsuario($id_usuario)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id as id_usuario,nombre,email,rol FROM usuarios WHERE id = :id_usuario LIMIT 1");
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion actualizar usuario
    public function actualizarUsuario($id_usuario, $nombre, $email, $rol, $password_encriptada)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE usuarios SET nombre = :nombre, email = :email, password = :password, rol = :rol WHERE id = :id_usuario");
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sql->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->bindParam(':rol', $rol, PDO::PARAM_STR);
        $sql->bindParam(':password', $password_encriptada, PDO::PARAM_STR);
        return $sql->execute();
    }

    // Funcion verificar si existe usuario con el mismo email excepto el usuario que se va a editar
    public function verificarUsuarioExisteExcepcionActual($email, $id_usuario)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email AND id != :id_usuario LIMIT 1");
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion actualizar usuario sin password
    public function actualizarUsuarioSinPassword($id_usuario, $nombre, $email, $rol)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE usuarios SET nombre = :nombre, email = :email, rol = :rol WHERE id = :id_usuario");
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sql->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->bindParam(':rol', $rol, PDO::PARAM_STR);
        return $sql->execute();
    }

    // Obtener todos los IDs de los usuarios administradores
    public function obtenerIdsAdmins()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id FROM usuarios WHERE rol = 'admin' AND estado = 'true'");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_COLUMN);
    }

    //Funcion obtener el id del ultimo usuario registrado
    public function obtenerUltimoIdUsuarioInsertado()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id as id_usuario,rol FROM usuarios ORDER BY id DESC LIMIT 1");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }
}
