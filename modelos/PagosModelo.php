<?php
require_once __DIR__ . '/../conexion/bd.php';

class PagosModelo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

    // Función para obtener el total de ingresos del día de hoy (PostgreSQL)
    public function obtenerIngresosHoy()
    {
        $pdo = $this->conexion->obtenerConexion();
        // Usamos ::date para comparar solo la parte de la fecha en PostgreSQL y COALESCE para evitar nulos
        $sql = $pdo->prepare("SELECT COALESCE(SUM(monto), 0) as total FROM pagos WHERE fecha_pago::date = CURRENT_DATE");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }

    // Función para obtener los ingresos de los últimos 7 días (PostgreSQL)
    public function obtenerIngresosUltimos7Dias()
    {
        $pdo = $this->conexion->obtenerConexion();
        // Usamos generate_series para asegurar que aparezcan los 7 días aunque no haya pagos
        $sql = $pdo->prepare("
            SELECT 
                to_char(d, 'DD Mon') as dia,
                COALESCE(SUM(p.monto), 0) as total
            FROM 
                generate_series(CURRENT_DATE - INTERVAL '6 days', CURRENT_DATE, '1 day') d
            LEFT JOIN 
                pagos p ON p.fecha_pago::date = d::date
            GROUP BY 
                d
            ORDER BY 
                d ASC
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Funcion para Registrar el pago
    public function registrarPago($id_parqueo, $monto, $metodo_pago)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("INSERT INTO pagos (parqueo_id, monto, metodo) VALUES (:id_parqueo, :monto, :metodo)");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->bindParam(':monto', $monto, PDO::PARAM_STR);
        $sql->bindParam(':metodo', $metodo_pago, PDO::PARAM_STR);
        $sql->execute();
    }

    /**
     * obtenerDetallePagoParaRecibo($id_parqueo)
     * --------------------------------------------------
     * Obtiene toda la información necesaria para generar un recibo PDF.
     * Une: pagos, parqueo, vehiculos, tipo_vehiculo, usuarios (cliente y operador) y espacios.
     */
    public function obtenerDetallePagoParaRecibo($id_parqueo)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT 
            p.id as id_pago,
            p.monto as monto_pagado,
            p.metodo as metodo_pago,
            p.fecha_pago as fecha_pago,
            pa.hora_entrada,
            pa.hora_salida,
            pa.total as total_parqueo,
            v.placa,
            v.marca,
            tv.nombre as tipo_vehiculo,
            e.codigo as codigo_espacio,
            u_op.nombre as nombre_operador,
            u_cli.id as id_cliente,
            u_cli.nombre as nombre_cliente
            FROM parqueo pa
            LEFT JOIN pagos p ON pa.id = p.parqueo_id
            INNER JOIN vehiculos v ON pa.vehiculo_id = v.id
            INNER JOIN tipo_vehiculo tv ON v.tipo_vehiculo_id = tv.id
            INNER JOIN usuarios u_cli ON v.usuario_id = u_cli.id
            INNER JOIN usuarios u_op ON pa.operador_id = u_op.id
            INNER JOIN espacios e ON pa.espacio_id = e.id
            WHERE pa.id = :id_parqueo
            LIMIT 1");
        $sql->bindParam(':id_parqueo', $id_parqueo, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_OBJ);
    }
}

/*
  ==================================================================================
  DETALLE PROFUNDO DE LAS FUNCIONES POSTGRESQL USADAS:
  ==================================================================================

  1. COALESCE(valor, reemplazo):
     - ¿Qué es?: Es una función de control de nulos.
     - ¿Para qué sirve?: En SQL, cuando sumas (SUM) algo que no existe, el resultado 
       es NULL. NULL no es 0, es "vacío". Si PHP recibe NULL e intenta sumarlo o 
       graficarlo, puede dar error. COALESCE detecta si el valor es NULL y lo 
       cambia automáticamente por un 0.
     - Uso aquí: COALESCE(SUM(monto), 0) -> "Si no hay pagos, dime que es 0".

  2. EL OPERADOR DOBLE DOS PUNTOS (::date):
     - ¿Qué es?: Es el operador de "Casting" o conversión de tipo de PostgreSQL.
     - ¿Para qué sirve?: La columna 'fecha_pago' es de tipo TIMESTAMP (guarda fecha, 
       hora, minutos y segundos). Si comparas "2024-02-26 15:30" con "2024-02-26", 
       no son iguales. Al usar '::date', cortas la hora y te quedas solo con el 
       día, permitiendo comparar fechas de forma exacta.

  3. GENERATE_SERIES(inicio, fin, intervalo):
     - ¿Qué es?: Una función generadora de conjuntos.
     - ¿Para qué sirve?: Imagina que quieres una gráfica de los últimos 7 días, pero 
       el lunes y martes no hubo ventas. Si consultas solo la tabla 'pagos', esos 
       días no aparecen y tu gráfica tendría "huecos" o saltos. 
       generate_series fabrica una lista de 7 fechas artificiales para que la 
       gráfica siempre tenga su estructura completa de lunes a domingo.

  4. LEFT JOIN con la Serie:
     - ¿Para qué sirve?: Es la técnica para "rellenar huecos". Usamos la serie de 
       fechas del paso anterior como base y le "intentamos pegar" los pagos reales. 
       Si un día de la serie no tiene un pago real, gracias al LEFT JOIN, el día 
       se mantiene en la lista pero con valor NULL (que luego COALESCE vuelve 0).
  ==================================================================================
*/
