<?php
require_once __DIR__ . '/../conexion/bd.php';

class TarifaModelo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

    /**
     * contarTarifas()
     * --------------------------------------------------
     * Necesaria para la paginación: antes de traer los
     * datos tenemos que saber cuántos registros hay en
     * total en la tabla 'tarifas'.
     *
     * Con ese número calculamos en gestion_tarifas.php:
     *   - Cuántas páginas existen:  ceil(total / limite)
     *   - Cuánto texto mostrar:     "Mostrando X-Y de Z"
     *
     * Devuelve un entero, ej: 24
     */
    public function contarTarifas()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM tarifas");
        $sql->execute();
        $resultado = $sql->fetch(PDO::FETCH_OBJ);
        return (int)$resultado->total;
    }

    /**
     * obtenerListadoTarifas($limite, $offset)
     * --------------------------------------------------
     * Trae SOLO los registros de la página actual.
     *
     * Parámetros:
     *   $limite  → cuántas filas mostrar por página (ej: 10)
     *   $offset  → desde qué fila empezar a leer.
     *              Se calcula como:  (página - 1) × límite
     *              Ejemplo página 1: offset = 0  → filas 1-10
     *              Ejemplo página 2: offset = 10 → filas 11-20
     *              Ejemplo página 3: offset = 20 → filas 21-30
     *
     * LIMIT  en SQL → limita cuántas filas devuelve la consulta.
     * OFFSET en SQL → indica desde qué posición empieza.
     *
     * bindParam() se usa en lugar de poner los valores directo
     * en el SQL para evitar inyección SQL (seguridad).
     */
    public function obtenerListadoTarifas($limite = 10, $offset = 0)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT tarifas.id as id_tarifa, tarifas.tipo_vehiculo_id as id_tipo_vehiculo, tipo_vehiculo.nombre as tipo_vehiculo,tarifas.tarifa_hora as tarifa_hora,tarifas.tarifa_dia as tarifa_dia, tarifas.tarifa_mes as tarifa_mes FROM tarifas INNER JOIN tipo_vehiculo ON tarifas.tipo_vehiculo_id=tipo_vehiculo.id ORDER BY tarifas.id DESC LIMIT :limite OFFSET :offset");
        $sql->bindParam(':limite', $limite, PDO::PARAM_INT);
        $sql->bindParam(':offset', $offset, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Funcion obtener total de tipos de vehiculos
    public function contarTiposVehiculos()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM tipo_vehiculo");
        $sql->execute();
        $resultado = $sql->fetch(PDO::FETCH_OBJ);
        return (int)$resultado->total;
    }

    // Funcion para obtener el promedio de tarifa por hora
    public function obtenerPromedioTarifaHora()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT AVG(tarifa_hora) as promedio_tarifa_hora FROM tarifas");
        $sql->execute();
        $resultado = $sql->fetch(PDO::FETCH_OBJ);
        return (float)$resultado->promedio_tarifa_hora;
    }

    // Funcion para obtener el promedio de tarifa por dia
    public function obtenerPromedioTarifaDia()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT AVG(tarifa_dia) as promedio_tarifa_dia FROM tarifas");
        $sql->execute();
        $resultado = $sql->fetch(PDO::FETCH_OBJ);
        return (float)$resultado->promedio_tarifa_dia;
    }


    // Funcion para verificar si existe una tarifa para un tipo de vechiculo
    public function verificarTarifaExiste($tipo_vehiculo)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM tarifas WHERE tipo_vehiculo_id = :tipo_vehiculo LIMIT 1");
        $sql->bindParam(':tipo_vehiculo', $tipo_vehiculo, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para agregar una tarifa
    public function agregarTarifa($tipo_vehiculo, $tarifa_hora, $tarifa_dia, $tarifa_mes)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("INSERT INTO tarifas (tipo_vehiculo_id, tarifa_hora, tarifa_dia, tarifa_mes) VALUES (:tipo_vehiculo, :tarifa_hora, :tarifa_dia, :tarifa_mes)");
        $sql->bindParam(':tipo_vehiculo', $tipo_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':tarifa_hora', $tarifa_hora, PDO::PARAM_STR);
        $sql->bindParam(':tarifa_dia', $tarifa_dia, PDO::PARAM_STR);
        $sql->bindParam(':tarifa_mes', $tarifa_mes, PDO::PARAM_STR);
        $sql->execute();
    }

    // Funcion para eliminar una tarifa
    public function eliminarTarifa($id)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("DELETE FROM tarifas WHERE id = :id");
        $sql->bindParam(':id', $id, PDO::PARAM_INT);
        $sql->execute();
    }

    // Funcion obtener la tarifa para editar mediante id
    public function obtenerTarifaPorId($id_tarifa)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM tarifas WHERE id = :id_tarifa LIMIT 1");
        $sql->bindParam(':id_tarifa', $id_tarifa, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para verificar si existe una tarifa para un tipo de vechiculo excepto la actual para poder editarla
    public function verificarTarifaExisteExcepcionActual($tipo_vehiculo, $id_tarifa)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM tarifas WHERE tipo_vehiculo_id = :tipo_vehiculo AND id != :id_tarifa LIMIT 1");
        $sql->bindParam(':tipo_vehiculo', $tipo_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':id_tarifa', $id_tarifa, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para actualizar una tarifa
    public function editarTarifa($id, $tipo_vehiculo, $tarifa_hora, $tarifa_dia, $tarifa_mes)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE tarifas SET tipo_vehiculo_id = :tipo_vehiculo, tarifa_hora = :tarifa_hora, tarifa_dia = :tarifa_dia, tarifa_mes = :tarifa_mes WHERE id = :id");
        $sql->bindParam(':id', $id, PDO::PARAM_INT);
        $sql->bindParam(':tipo_vehiculo', $tipo_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':tarifa_hora', $tarifa_hora, PDO::PARAM_STR);
        $sql->bindParam(':tarifa_dia', $tarifa_dia, PDO::PARAM_STR);
        $sql->bindParam(':tarifa_mes', $tarifa_mes, PDO::PARAM_STR);
        $sql->execute();
    }
}
