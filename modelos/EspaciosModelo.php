<?php
require_once __DIR__ . '/../conexion/bd.php';

class EspaciosModelo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

    // funcion para obtener lista de espacios con paginación
    public function obtenerListadoEspacios($limit, $offset)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT espacios.id as id_espacio, espacios.codigo as codigo, espacios.estado as estado, espacios.tipo_vehiculo_id as id_tipo_vehiculo, tipo_vehiculo.nombre as tipo_vehiculo FROM espacios INNER JOIN tipo_vehiculo ON espacios.tipo_vehiculo_id=tipo_vehiculo.id ORDER BY espacios.id DESC LIMIT :limit OFFSET :offset");
        $sql->bindParam(':limit', $limit, PDO::PARAM_INT);
        $sql->bindParam(':offset', $offset, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // funcion para obtener el total de espacios
    public function obtenerTotalEspacios()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM espacios");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // funcion para obtener el total de espacios reservados
    public function obtenerTotalEspaciosReservados()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM espacios WHERE estado = 'reservado'");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // funcion para obtener el total de espacios libres
    public function obtenerTotalEspaciosLibres()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM espacios WHERE estado = 'libre'");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // funcion para obtener el total de espacios ocupados
    public function obtenerTotalEspaciosOcupados()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM espacios WHERE estado = 'ocupado'");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // funcion para verificar si el espacio existe por ID
    public function verificarEspacioExistePorId($id_espacio)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM espacios WHERE id = :id_espacio LIMIT 1");
        $sql->bindParam(':id_espacio', $id_espacio, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // funcion para eliminar un espacio
    public function eliminarEspacio($id_espacio)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("DELETE FROM espacios WHERE id = :id_espacio");
        $sql->bindParam(':id_espacio', $id_espacio, PDO::PARAM_INT);
        return $sql->execute();
    }

    // Obtener tipos de vehiculo
    public function obtenerTiposVehiculo()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id as id_tipo_vehiculo, nombre FROM tipo_vehiculo");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // funcion para agregar un espacio
    public function agregarEspacio($codigo, $tipo_vehiculo_id)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("INSERT INTO espacios (codigo, tipo_vehiculo_id) VALUES (:codigo, :tipo_vehiculo_id)");
        $sql->bindParam(':codigo', $codigo, PDO::PARAM_STR);
        $sql->bindParam(':tipo_vehiculo_id', $tipo_vehiculo_id, PDO::PARAM_INT);
        return $sql->execute();
    }

    // funcion para verificar si el espacio existe (el codigo debe ser unico en todo el parqueadero)
    public function verificarEspacioExiste($codigo)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM espacios WHERE codigo = :codigo LIMIT 1");
        $sql->bindParam(':codigo', $codigo, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // funcion para obtener datos del espacio para editar por ID 
    public function obtenerEspacioPorId($id_espacio)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id as id_espacio, codigo, tipo_vehiculo_id FROM espacios WHERE id = :id_espacio");
        $sql->bindParam(':id_espacio', $id_espacio, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // funcion para verificar si el espacio existe (el codigo debe ser unico en todo el parqueadero) excepto la actual para poder editarla
    public function verificarEspacioExisteExcepcionActual($codigo, $id_espacio)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM espacios WHERE codigo = :codigo AND id != :id_espacio LIMIT 1");
        $sql->bindParam(':codigo', $codigo, PDO::PARAM_STR);
        $sql->bindParam(':id_espacio', $id_espacio, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // funcion para editar un espacio
    public function editarEspacio($codigo, $tipo_vehiculo_id, $id_espacio)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE espacios SET codigo = :codigo, tipo_vehiculo_id = :tipo_vehiculo_id WHERE id = :id_espacio");
        $sql->bindParam(':codigo', $codigo, PDO::PARAM_STR);
        $sql->bindParam(':tipo_vehiculo_id', $tipo_vehiculo_id, PDO::PARAM_INT);
        $sql->bindParam(':id_espacio', $id_espacio, PDO::PARAM_INT);
        return $sql->execute();
    }

    // Funcion obtener listado de espacios libres
    public function obtenerEspaciosLibres()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id as id_espacio, codigo FROM espacios WHERE estado = 'libre' ORDER BY codigo ASC");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Funcion para obtener espacios libres + el espacio actual del parqueo (para edición)
    public function obtenerEspaciosParaEditar($id_espacio_actual)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id as id_espacio, codigo FROM espacios WHERE estado = 'libre' OR id = :id_espacio_actual ORDER BY codigo ASC");
        $sql->bindParam(':id_espacio_actual', $id_espacio_actual, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }
}
