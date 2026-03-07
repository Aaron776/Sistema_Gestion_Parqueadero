<?php
require_once __DIR__ . '/../conexion/bd.php';

class ReportesModelo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

    /**
     * Obtiene los ingresos totales agrupados por año y mes.
     * 
     * Se utiliza la función TO_CHAR de PostgreSQL para:
     * 1. Extraer el número del mes ('MM') para ordenar cronológicamente.
     * 2. Obtener el nombre del mes ('Month') para mostrarlo en el reporte.
     * 3. Extraer el año ('YYYY') para segmentar la información.
     * 
     * Se usa SUM(monto) para consolidar todas las transacciones del período y
     * GROUP BY para colapsar los registros en filas únicas por mes/año.
     */
    public function obtenerIngresosMensuales()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("
            SELECT 
                TO_CHAR(fecha_pago, 'MM') as mes_numero,
                TO_CHAR(fecha_pago, 'Month') as mes_nombre,
                TO_CHAR(fecha_pago, 'YYYY') as anio,
                SUM(monto) as total
            FROM pagos 
            GROUP BY anio, mes_numero, mes_nombre
            ORDER BY anio DESC, mes_numero DESC
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene el listado detallado de transacciones para un mes y año específicos.
     * 
     * Esta función realiza múltiples JOINs para enriquecer la información:
     * - JOIN parqueo: Para vincular el pago con el registro de estacionamiento.
     * - JOIN vehiculos: Para obtener la placa y marca del vehículo.
     * - JOIN tipo_vehiculo: Para saber si es auto, moto, etc.
     * 
     * El filtro se aplica convirtiendo la fecha_pago a texto con TO_CHAR y 
     * comparándola con los parámetros :anio y :mes recibidos.
     */
    public function obtenerDetalleIngresosMes($anio, $mes)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("
            SELECT 
                p.fecha_pago,
                p.monto,
                p.metodo,
                v.placa,
                tv.nombre as tipo_vehiculo
            FROM pagos p
            JOIN parqueo pr ON p.parqueo_id = pr.id
            JOIN vehiculos v ON pr.vehiculo_id = v.id
            JOIN tipo_vehiculo tv ON v.tipo_vehiculo_id = tv.id
            WHERE TO_CHAR(p.fecha_pago, 'YYYY') = :anio 
            AND TO_CHAR(p.fecha_pago, 'MM') = :mes
            ORDER BY p.fecha_pago DESC
        ");
        $sql->bindParam(':anio', $anio);
        $sql->bindParam(':mes', $mes);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene los ingresos totales por cada día calendario.
     * 
     * Se utiliza DATE(fecha_pago) para eliminar la parte de la hora y 
     * quedarse solo con la fecha YYYY-MM-DD. Esto permite que el GROUP BY 
     * junte todos los pagos realizados en el mismo día y sume sus montos.
     * Se ordena por fecha de la más reciente a la más antigua.
     */
    public function obtenerIngresosDiarios()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("
           SELECT DATE(fecha_pago) AS fecha,
           SUM(monto) AS total_ingresos
           FROM pagos
           GROUP BY DATE(fecha_pago)
           ORDER BY fecha DESC
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene el desglose de transacciones de un día en particular.
     * 
     * A diferencia de obtenerIngresosDiarios, aquí no se agrupa, sino que 
     * se listan todos los campos relevantes de cada pago individual 
     * (placa, tipo de vehículo, método de pago, etc.) que coincidan 
     * con la fecha exacta proporcionada en el parámetro :fecha.
     */
    public function obtenerDetalleIngresosDia($fecha)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("
            SELECT 
                p.fecha_pago,
                p.monto,
                p.metodo,
                v.placa,
                tv.nombre as tipo_vehiculo
            FROM pagos p
            JOIN parqueo pr ON p.parqueo_id = pr.id
            JOIN vehiculos v ON pr.vehiculo_id = v.id
            JOIN tipo_vehiculo tv ON v.tipo_vehiculo_id = tv.id
            WHERE DATE(p.fecha_pago) = :fecha
            ORDER BY p.fecha_pago DESC
        ");
        $sql->bindParam(':fecha', $fecha);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }
    /**
     * Obtiene el Top 10 de vehículos que más han utilizado el parqueadero.
     * 
     * Esta consulta es vital para programas de fidelización (CRM).
     * 1. Contamos cuántas veces aparece cada vehículo en la tabla 'parqueo' usando COUNT().
     * 2. Calculamos el tiempo promedio de estancia usando la diferencia entre 
     *    hora_salida y hora_entrada. 
     * 3. EXTRACT(EPOCH FROM ...) nos da la diferencia en segundos, que luego 
     *    dividimos para obtenerlo en horas o minutos más legibles.
     * 4. Realizamos JOINs para saber la placa, marca y tipo del vehículo.
     * 5. Agrupamos por los datos del vehículo y ordenamos por frecuencia descendente.
     * 6. LIMIT 10 restringe el resultado a los mejores clientes.
     */
    public function obtenerTopVehiculosFrecuentes()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("
            SELECT 
                v.placa, 
                v.marca, 
                tv.nombre as tipo, 
                COUNT(p.id) as frecuencia,
                AVG(EXTRACT(EPOCH FROM (p.hora_salida - p.hora_entrada))/3600) as horas_promedio
            FROM parqueo p
            JOIN vehiculos v ON p.vehiculo_id = v.id
            JOIN tipo_vehiculo tv ON v.tipo_vehiculo_id = tv.id
            WHERE p.estado = 'finalizado'
            GROUP BY v.placa, v.marca, tv.nombre
            ORDER BY frecuencia DESC
            LIMIT 10
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene los ingresos totales segmentados por tipo de vehículo.
     * 
     * Esta consulta permite ver qué categoría de vehículo (Autos, Motos, etc.) 
     * es la más rentable para el negocio.
     * 1. Realizamos JOINs desde la tabla 'pagos' hacia 'parqueo', 'vehiculos' 
     *    y finalmente 'tipo_vehiculo'.
     * 2. SUM(p.monto) suma todo el dinero generado por cada tipo.
     * 3. COUNT(p.id) nos dice cuántos servicios se prestaron a ese tipo.
     * 4. Agrupamos por el nombre del tipo de vehículo.
     */
    public function obtenerIngresosPorTipoVehiculo()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("
            SELECT 
                tv.nombre as tipo, 
                SUM(p.monto) as total_ingresos,
                COUNT(p.id) as cantidad_servicios
            FROM pagos p
            JOIN parqueo pr ON p.parqueo_id = pr.id
            JOIN vehiculos v ON pr.vehiculo_id = v.id
            JOIN tipo_vehiculo tv ON v.tipo_vehiculo_id = tv.id
            GROUP BY tv.nombre
            ORDER BY total_ingresos DESC
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene el tiempo promedio de estancia segmentado por tipo de vehículo.
     * 
     * Análisis operativo para entender el comportamiento de los espacios:
     * 1. Usamos AVG() sobre la diferencia de tiempo entre salida y entrada.
     * 2. EXTRACT(EPOCH FROM ...) nos da la duración total en segundos.
     * 3. Dividimos entre 60 para presentar el promedio en minutos.
     * 4. Solo se consideran registros con estado 'finalizado'.
     */
    public function obtenerTiempoPromedioEstacionamiento()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("
            SELECT 
                tv.nombre as tipo,
                AVG(EXTRACT(EPOCH FROM (p.hora_salida - p.hora_entrada))/60) as minutos_promedio,
                MAX(EXTRACT(EPOCH FROM (p.hora_salida - p.hora_entrada))/60) as tiempo_maximo,
                MIN(EXTRACT(EPOCH FROM (p.hora_salida - p.hora_entrada))/60) as tiempo_minimo
            FROM parqueo p
            JOIN vehiculos v ON p.vehiculo_id = v.id
            JOIN tipo_vehiculo tv ON v.tipo_vehiculo_id = tv.id
            WHERE p.estado = 'finalizado'
            GROUP BY tv.nombre
            ORDER BY minutos_promedio DESC
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene los ingresos totales consolidados por año.
     * 
     * Este reporte es útil para la planificación financiera a largo plazo.
     * 1. Extraemos el año usando TO_CHAR(..., 'YYYY').
     * 2. Sumamos todos los montos de la tabla pagos.
     * 3. Agrupamos por año para tener una fila por cada gestión anual.
     */
    public function obtenerIngresosAnuales()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("
            SELECT 
                TO_CHAR(fecha_pago, 'YYYY') as anio, 
                SUM(monto) as total_ingresos,
                COUNT(id) as total_pagos
            FROM pagos
            GROUP BY anio
            ORDER BY anio DESC
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene el listado completo de usuarios registrados en el sistema.
     * 
     * Reporte administrativo para control de cuentas:
     * 1. Selecciona nombre, email, rol y fecha de registro.
     * 2. Filtra por estado TRUE para mostrar solo usuarios activos.
     * 3. Ordena por fecha de registro, los más recientes primero.
     */
    public function obtenerUsuariosRegistrados()
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("
            SELECT nombre, email, rol, fecha_registro, estado 
            FROM usuarios 
            ORDER BY fecha_registro DESC
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }
}
