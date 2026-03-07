<?php
require_once __DIR__ . '/../conexion/bd.php';

class VehiculosModelo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

    // Funcion para obtener todos los vehiculos del usuario (sin paginación - por compatibilidad)
    public function obtenerVehiculosCliente($id_usuario)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT vehiculos.id as id_vehiculo, vehiculos.marca as marca, vehiculos.color as color, tipo_vehiculo.nombre as tipo_vehiculo, vehiculos.placa as placa FROM vehiculos INNER JOIN tipo_vehiculo ON vehiculos.tipo_vehiculo_id = tipo_vehiculo.id WHERE vehiculos.usuario_id = :id_usuario ORDER BY vehiculos.id DESC");
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Funcion para obtener vehículos paginados
    public function obtenerVehiculosClientePaginados($id_usuario, $limite, $offset)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT vehiculos.id as id_vehiculo, vehiculos.marca as marca, vehiculos.color as color, tipo_vehiculo.nombre as tipo_vehiculo, vehiculos.placa as placa FROM vehiculos INNER JOIN tipo_vehiculo ON vehiculos.tipo_vehiculo_id = tipo_vehiculo.id WHERE vehiculos.usuario_id = :id_usuario ORDER BY vehiculos.id DESC LIMIT :limite OFFSET :offset");
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sql->bindParam(':limite', $limite, PDO::PARAM_INT);
        $sql->bindParam(':offset', $offset, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Funcion para contar el total de vehículos de un cliente
    public function contarVehiculosCliente($id_usuario)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM vehiculos WHERE usuario_id = :id_usuario");
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sql->execute();
        return (int)$sql->fetch(PDO::FETCH_OBJ)->total;
    }

    // Funcion para verificar si existe un vehiculo con la placa
    public function verificarPlacaExiste($placa)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id FROM vehiculos WHERE placa = :placa");
        $sql->bindParam(':placa', $placa, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para agregar un vehiculo
    public function agregarVehiculo($id_cliente, $tipo_vehiculo, $marca, $placa, $color)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("INSERT INTO vehiculos (usuario_id, tipo_vehiculo_id, marca, placa, color) VALUES (:id_cliente, :tipo_vehiculo, :marca, :placa, :color)");
        $sql->bindParam(':id_cliente', $id_cliente, PDO::PARAM_INT);
        $sql->bindParam(':tipo_vehiculo', $tipo_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':marca', $marca, PDO::PARAM_STR);
        $sql->bindParam(':placa', $placa, PDO::PARAM_STR);
        $sql->bindParam(':color', $color, PDO::PARAM_STR);
        return $sql->execute();
    }

    // Funcion para obtener un vehiculo por id y placa
    public function obtenerVehiculoPorIdyPlaca($id_vehiculo, $placa)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id FROM vehiculos WHERE id = :id_vehiculo AND placa = :placa LIMIT 1");
        $sql->bindParam(':id_vehiculo', $id_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':placa', $placa, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para eliminar un vehiculo
    public function eliminarVehiculo($id_vehiculo, $placa)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("DELETE FROM vehiculos WHERE id = :id_vehiculo AND placa = :placa");
        $sql->bindParam(':id_vehiculo', $id_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':placa', $placa, PDO::PARAM_STR);
        return $sql->execute();
    }

    // Funcion para obtener un vehiculo por id
    public function obtenerVehiculoPorId($id_vehiculo)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT vehiculos.marca as marca, vehiculos.color as color, tipo_vehiculo.nombre as tipo_vehiculo, tipo_vehiculo.id as tipo_vehiculo_id, vehiculos.placa as placa FROM vehiculos INNER JOIN tipo_vehiculo ON vehiculos.tipo_vehiculo_id = tipo_vehiculo.id WHERE vehiculos.id = :id_vehiculo LIMIT 1");
        $sql->bindParam(':id_vehiculo', $id_vehiculo, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para verificar si ya existe un vehiculo con esa misma placa excepto el que se esta editando
    public function verificarVehiculoExisteExcepcionActual($id_vehiculo, $placa)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id FROM vehiculos WHERE placa = :placa AND id != :id_vehiculo LIMIT 1");
        $sql->bindParam(':id_vehiculo', $id_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':placa', $placa, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para editar un vehiculo
    public function editarVehiculo($id_vehiculo, $tipo_vehiculo, $marca, $placa, $color)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE vehiculos SET tipo_vehiculo_id = :tipo_vehiculo, marca = :marca, placa = :placa, color = :color WHERE id = :id_vehiculo");
        $sql->bindParam(':id_vehiculo', $id_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':tipo_vehiculo', $tipo_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':marca', $marca, PDO::PARAM_STR);
        $sql->bindParam(':placa', $placa, PDO::PARAM_STR);
        $sql->bindParam(':color', $color, PDO::PARAM_STR);
        return $sql->execute();
    }

    // Funcion Obtener listado de vehiculos
    public function obtenerListadoVehiculos()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT vehiculos.id as id_vehiculo, vehiculos.marca as marca, tipo_vehiculo.nombre as tipo_vehiculo, vehiculos.placa as placa FROM vehiculos INNER JOIN tipo_vehiculo ON vehiculos.tipo_vehiculo_id = tipo_vehiculo.id ORDER BY vehiculos.id DESC");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }
}
