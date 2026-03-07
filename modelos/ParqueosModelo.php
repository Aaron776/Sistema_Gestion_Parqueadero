<?php
require_once __DIR__ . '/../conexion/bd.php';

class ParqueosModelo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

    // Funcion para obtener todos los parqueos del usuario con soporte para paginación
    public function obtenerHistorialParqueosVehiculosCliente($id_usuario, $limit = 10, $offset = 0)
    {
        $limit = (int)$limit;
        $offset = (int)$offset;
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT parqueo.id as id_parqueo, parqueo.hora_entrada as hora_entrada, parqueo.hora_salida as hora_salida, parqueo.estado as estado, parqueo.total as total, operador.nombre as nombre_operador, vehiculos.placa as placa, vehiculos.marca as marca, tipo_vehiculo.nombre as tipo_vehiculo, espacios.codigo as codigo_espacio FROM parqueo INNER JOIN vehiculos ON parqueo.vehiculo_id = vehiculos.id INNER JOIN tipo_vehiculo ON vehiculos.tipo_vehiculo_id = tipo_vehiculo.id INNER JOIN usuarios as cliente ON vehiculos.usuario_id = cliente.id INNER JOIN usuarios as operador ON parqueo.operador_id = operador.id INNER JOIN espacios ON parqueo.espacio_id = espacios.id WHERE cliente.id = :id_usuario ORDER BY parqueo.hora_entrada DESC LIMIT $limit OFFSET $offset");
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Funcion para obtener el total de parqueos de un cliente
    public function obtenerTotalParqueosCliente($id_usuario)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM parqueo INNER JOIN vehiculos ON parqueo.vehiculo_id = vehiculos.id WHERE vehiculos.usuario_id = :id_usuario");
        $sql->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para obtener todos los parqueos que realiza el operador con soporte para paginación y cálculo de duración pero que esten en estado activo
    public function obtenerHistorialParqueosVehiculosActivosOperador($id_operador, $limit = 10, $offset = 0)
    {
        // Aseguramos que los valores de paginación sean enteros para evitar errores en la consulta
        $limit = (int)$limit;
        $offset = (int)$offset;

        $pdo = $this->conexion->obtenerConexion();

        // Preparamos la consulta SQL
        $sql = $pdo->prepare("SELECT 
            parqueo.id as id_parqueo, 
            parqueo.hora_entrada as hora_entrada, 
            parqueo.hora_salida as hora_salida, 
            parqueo.estado as estado, 
            parqueo.total as total, 
            operador.nombre as nombre_operador, 
            vehiculos.placa as placa, 
            vehiculos.marca as marca, 
            tipo_vehiculo.nombre as tipo_vehiculo, 
            espacios.codigo as codigo_espacio,
            espacios.id as id_espacio,
            /* Lógica para calcular la Duración en segundos */
            CASE 
                /* Si el vehículo YA SALIÓ (hora_salida no es nulo) */
                WHEN parqueo.hora_salida IS NOT NULL THEN 
                    /* EXTRACT(EPOCH FROM ...) convierte un intervalo de tiempo a segundos en PostgreSQL */
                    /* Restamos: Hora de Salida - Hora de Entrada */
                    EXTRACT(EPOCH FROM (parqueo.hora_salida - parqueo.hora_entrada))
                
                /* Si el vehículo AÚN ESTÁ en el parqueo (hora_salida es nulo) */
                ELSE 
                    /* Restamos: Tiempo Actual (CURRENT_TIMESTAMP) - Hora de Entrada */
                    EXTRACT(EPOCH FROM (CURRENT_TIMESTAMP - parqueo.hora_entrada))
            END as duracion_segundos /* Guardamos el resultado como 'duracion_segundos' */

            FROM parqueo 
            INNER JOIN vehiculos ON parqueo.vehiculo_id = vehiculos.id 
            INNER JOIN tipo_vehiculo ON vehiculos.tipo_vehiculo_id = tipo_vehiculo.id 
            INNER JOIN usuarios as cliente ON vehiculos.usuario_id = cliente.id 
            INNER JOIN usuarios as operador ON parqueo.operador_id = operador.id 
            INNER JOIN espacios ON parqueo.espacio_id = espacios.id 
            WHERE operador.id = :id_operador AND parqueo.estado = 'activo' 
            ORDER BY parqueo.hora_entrada DESC 
            LIMIT $limit OFFSET $offset");

        // bindParam vincula la variable PHP al parámetro :id_operador de forma segura (previene SQL Injection)
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);

        // Ejecutamos la consulta
        $sql->execute();

        // Retornamos todos los resultados como una lista de OBJETOS (para usar $item->placa en la vista)
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Funcion para obtener todos los parqueos que realiza el operador con soporte para paginación y cálculo de duración pero que esten en estado finalizado
    public function obtenerHistorialParqueosVehiculosFinalizadosOperador($id_operador, $limit = 10, $offset = 0)
    {
        // Aseguramos que los valores de paginación sean enteros para evitar errores en la consulta
        $limit = (int)$limit;
        $offset = (int)$offset;

        $pdo = $this->conexion->obtenerConexion();

        // Preparamos la consulta SQL
        $sql = $pdo->prepare("SELECT 
            parqueo.id as id_parqueo, 
            parqueo.hora_entrada as hora_entrada, 
            parqueo.hora_salida as hora_salida, 
            parqueo.estado as estado, 
            parqueo.total as total, 
            operador.nombre as nombre_operador, 
            vehiculos.placa as placa, 
            vehiculos.marca as marca, 
            tipo_vehiculo.nombre as tipo_vehiculo, 
            espacios.codigo as codigo_espacio,
            espacios.id as id_espacio,
            /* Lógica para calcular la Duración en segundos */
            CASE 
                /* Si el vehículo YA SALIÓ (hora_salida no es nulo) */
                WHEN parqueo.hora_salida IS NOT NULL THEN 
                    /* EXTRACT(EPOCH FROM ...) convierte un intervalo de tiempo a segundos en PostgreSQL */
                    /* Restamos: Hora de Salida - Hora de Entrada */
                    EXTRACT(EPOCH FROM (parqueo.hora_salida - parqueo.hora_entrada))
                
                /* Si el vehículo AÚN ESTÁ en el parqueo (hora_salida es nulo) */
                ELSE 
                    /* Restamos: Tiempo Actual (CURRENT_TIMESTAMP) - Hora de Entrada */
                    EXTRACT(EPOCH FROM (CURRENT_TIMESTAMP - parqueo.hora_entrada))
            END as duracion_segundos /* Guardamos el resultado como 'duracion_segundos' */

            FROM parqueo 
            INNER JOIN vehiculos ON parqueo.vehiculo_id = vehiculos.id 
            INNER JOIN tipo_vehiculo ON vehiculos.tipo_vehiculo_id = tipo_vehiculo.id 
            INNER JOIN usuarios as cliente ON vehiculos.usuario_id = cliente.id 
            INNER JOIN usuarios as operador ON parqueo.operador_id = operador.id 
            INNER JOIN espacios ON parqueo.espacio_id = espacios.id 
            WHERE operador.id = :id_operador AND parqueo.estado = 'finalizado' 
            ORDER BY parqueo.hora_entrada DESC 
            LIMIT $limit OFFSET $offset");

        // bindParam vincula la variable PHP al parámetro :id_operador de forma segura (previene SQL Injection)
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);

        // Ejecutamos la consulta
        $sql->execute();

        // Retornamos todos los resultados como una lista de OBJETOS (para usar $item->placa en la vista)
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Funcion para obtener el total de parqueos realizados por un operador
    public function obtenerTotalParqueosOperadorActivos($id_operador)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM parqueo WHERE operador_id = :id_operador AND estado = 'activo'");
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para obtener el total de parqueos realizados por un operador
    public function obtenerTotalParqueosOperadorFinalizados($id_operador)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM parqueo WHERE operador_id = :id_operador AND estado = 'finalizado'");
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para obtener el total de parqueos de hoy por aprte del operador
    public function obtenerTotalParqueosHoyOperador($id_operador)
    {
        $pdo = $this->conexion->obtenerConexion();
        // DATE() y CURDATE() son MySQL. Para PostgreSQL usamos ::date y CURRENT_DATE
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM parqueo WHERE operador_id = :id_operador AND hora_entrada::date = CURRENT_DATE");
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para obtener el total de parqueos que tienen estado activo de este operador
    public function obtenerTotalParqueosActivosOperador($id_operador)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM parqueo WHERE operador_id = :id_operador AND estado = 'activo'");
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para obtener el total de parqueos que tienen estado finalizado de este operador
    public function obtenerTotalParqueosFinalizadosOperador($id_operador)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM parqueo WHERE operador_id = :id_operador AND estado = 'finalizado'");
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para obtener el total de ingresos generados hoy por el operador
    public function obtenerIngresosHoyOperador($id_operador)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COALESCE(SUM(total), 0) as total FROM parqueo WHERE operador_id = :id_operador AND hora_salida::date = CURRENT_DATE AND estado = 'finalizado'");
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para registrar la entrada de un vehiculo
    public function registrarEntradaVehiculo($id_vehiculo, $id_espacio, $id_operador)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("INSERT INTO parqueo (vehiculo_id, espacio_id, operador_id) VALUES (:id_vehiculo, :id_espacio, :id_operador)");
        $sql->bindParam(':id_vehiculo', $id_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':id_espacio', $id_espacio, PDO::PARAM_INT);
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->execute();
    }

    // Funcion para actualizar el estado de un espacio
    public function actualizarEstadoEspacio($id_espacio, $estado)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE espacios SET estado = :estado WHERE id = :id_espacio");
        $sql->bindParam(':id_espacio', $id_espacio, PDO::PARAM_INT);
        $sql->bindParam(':estado', $estado, PDO::PARAM_STR);
        $sql->execute();
    }

    // Funcion para obtener un parqueo por id y operador
    public function obtenerParqueoPorIdYOperador($id_parqueo, $id_operador)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id FROM parqueo WHERE id = :id_parqueo AND operador_id=:id_operador limit 1");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para eliminar un parqueo
    public function eliminarParqueo($id_parqueo, $id_operador)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("DELETE FROM parqueo WHERE id = :id_parqueo AND operador_id=:id_operador");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->execute();
    }

    // Funcion para obtener datos del parqueo para editar mediante el id
    public function obtenerParqueoPorId($id_parqueo)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM parqueo WHERE id = :id_parqueo limit 1");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para obtener datos del parqueo para editar mediante el id
    public function obtenerDatosParqueoPorIdYOperador($id_parqueo, $id_operador)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT vehiculo_id, espacio_id, hora_entrada FROM parqueo WHERE id = :id_parqueo AND operador_id=:id_operador limit 1");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para verificar si existe un parqueo para ese espacio y vehiculo excepto el actual para poder editarlo
    public function verificarParqueoExisteExcepcionActual($id_espacio, $id_parqueo)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id FROM parqueo WHERE espacio_id = :id_espacio AND id != :id_parqueo limit 1");
        $sql->bindParam(':id_espacio', $id_espacio, PDO::PARAM_INT);
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para editar un parqueo
    public function editarParqueo($id_parqueo, $id_espacio, $id_vehiculo, $hora_entrada)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE parqueo SET vehiculo_id = :id_vehiculo, espacio_id = :id_espacio, hora_entrada = :hora_entrada WHERE id = :id_parqueo");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->bindParam(':id_vehiculo', $id_vehiculo, PDO::PARAM_INT);
        $sql->bindParam(':id_espacio', $id_espacio, PDO::PARAM_INT);
        $sql->bindParam(':hora_entrada', $hora_entrada, PDO::PARAM_STR);
        $sql->execute();
    }

    // Funcion para obtener un parqueo por id y operador y que este activo
    public function obtenerParqueoPorIdYOperadorYActivo($id_parqueo, $id_operador, $id_espacio)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT id FROM parqueo WHERE id = :id_parqueo AND operador_id=:id_operador AND estado='activo' AND espacio_id=:id_espacio limit 1");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->bindParam(':id_operador', $id_operador, PDO::PARAM_INT);
        $sql->bindParam(':id_espacio', $id_espacio, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Funcion para registrar la salida de un vehiculo
    public function registrarSalidaVehiculo($id_parqueo, $hora_salida, $total, $estado)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE parqueo SET hora_salida = :hora_salida, total = :total, estado = :estado WHERE id = :id_parqueo");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->bindParam(':hora_salida', $hora_salida, PDO::PARAM_STR);
        $sql->bindParam(':total', $total, PDO::PARAM_STR);
        $sql->bindParam(':estado', $estado, PDO::PARAM_STR);
        $sql->execute();
    }

    // Funcion para obtener un parqueo por id para pagar
    public function obtenerParqueoPorIdParaPagar($id_parqueo)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT total FROM parqueo WHERE id = :id_parqueo AND estado='finalizado' limit 1");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    /**
     * obtenerTarifaPorParqueo($id_parqueo)
     * --------------------------------------------------
     * Une las tablas: parqueo → vehiculos → tarifas
     * para obtener la tarifa que corresponde al tipo
     * de vehículo de ese parqueo.
     *
     * Devuelve un objeto con:
     *   - hora_entrada  : timestamp de entrada
     *   - tarifa_hora   : precio por hora
     *   - tarifa_dia    : precio por día (24h)
     *   - tarifa_mes    : precio por mes (30 días)
     */
    public function obtenerTarifaPorParqueo($id_parqueo)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("
            SELECT
                p.hora_entrada,
                t.tarifa_hora,
                t.tarifa_dia,
                t.tarifa_mes
            FROM parqueo p
            INNER JOIN vehiculos v ON p.vehiculo_id = v.id
            INNER JOIN tarifas t ON v.tipo_vehiculo_id = t.tipo_vehiculo_id
            WHERE p.id = :id_parqueo
            LIMIT 1
        ");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }
}
