<?php
require_once __DIR__ . '/../conexion/bd.php';

class NotificacionModelo
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion();
    }

    /**
     * Obtiene las últimas notificaciones de forma global (para el Administrador).
     * No filtramos por usuario_id porque el admin debe supervisar todo lo que ocurre.
     */
    public function listarNotificacionesGlobales($limit = 5)
    {
        // 1. Convertimos el límite a entero por seguridad
        $limit = (int)$limit;
        $pdo = $this->conexion->obtenerConexion();

        // 2. Seleccionamos todo de la tabla, ordenando por ID descendente (la más reciente primero)
        $sql = $pdo->prepare("SELECT * FROM notificaciones ORDER BY id DESC LIMIT $limit");
        $sql->execute();

        // 3. Devolvemos los resultados como una lista de objetos
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Cuenta cuántas notificaciones hay sin leer en todo el sistema.
     */
    public function contarNoLeidasGlobales()
    {
        $pdo = $this->conexion->obtenerConexion();

        // 1. Buscamos aquellas donde la columna 'leida' sea estrictamente 'No'
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM notificaciones WHERE leida = 'No'");
        $sql->execute();

        // 2. Extraemos el valor del conteo
        $resultado = $sql->fetch(PDO::FETCH_OBJ);
        return $resultado->total;
    }

    /**
     * Marca todas las notificaciones pendientes como leídas.
     */
    public function marcarTodasComoLeidas()
    {
        $pdo = $this->conexion->obtenerConexion();

        // 1. Actualizamos el estado a 'Si' para todas las que estaban en 'No'
        $sql = $pdo->prepare("UPDATE notificaciones SET leida = 'Si' WHERE leida = 'No'");
        return $sql->execute();
    }

    // Función Insertar Notificacion
    public function insertarNotificacion($usuario_id, $titulo, $mensaje, $tipo)
    {
        $usuario_id = (int)$usuario_id;
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("INSERT INTO notificaciones (usuario_id, titulo, mensaje, tipo) VALUES (:usuario_id, :titulo, :mensaje, :tipo)");
        $sql->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $sql->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $sql->bindParam(':mensaje', $mensaje, PDO::PARAM_STR);
        $sql->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        return $sql->execute();
    }

    // Función Listar TODAS las Notificaciones de un usuario (para depuración)
    public function listarTodasPorUsuario($usuario_id, $limit = 5)
    {
        $usuario_id = (int)$usuario_id;
        $limit = (int)$limit;
        $pdo = $this->conexion->obtenerConexion();
        // Usamos el límite directamente en la consulta para evitar problemas de tipos en algunos drivers de PGSQL
        $sql = $pdo->prepare("SELECT * FROM notificaciones WHERE usuario_id = :usuario_id ORDER BY id DESC LIMIT $limit");
        $sql->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Función Listar Notificaciones filtradas por usuario
    public function listarNotificacionesPorUsuario($usuario_id, $limit = 5)
    {
        $usuario_id = (int)$usuario_id;
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT * FROM notificaciones WHERE usuario_id = :usuario_id ORDER BY fecha_creacion DESC LIMIT :limit");
        $sql->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $sql->bindParam(':limit', $limit, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_OBJ);
    }

    // Función Obtener total de notificaciones no leídas
    public function contarNoLeidas($usuario_id)
    {
        $usuario_id = (int)$usuario_id;
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("SELECT COUNT(*) as total FROM notificaciones WHERE usuario_id = :usuario_id AND leida = 'No'");
        $sql->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $sql->execute();
        $resultado = $sql->fetch(PDO::FETCH_OBJ);
        return $resultado->total;
    }

    // Función Marcar notificaciones como leídas
    public function marcarComoLeidas($usuario_id)
    {
        $pdo = $this->conexion->obtenerConexion();
        $sql = $pdo->prepare("UPDATE notificaciones SET leida = 'Si' WHERE usuario_id = :usuario_id AND leida = 'No'");
        $sql->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        return $sql->execute();
    }
}
