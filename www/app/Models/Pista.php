<?php
declare(strict_types=1);

namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;
use Com\Daw2\Core\DBManager;
use PDO;

class Pista extends BaseDbModel{

    // Declaramos una propiedad privada para almacenar
    // la conexión PDO con la base de datos.
    // Al ser privada, solamente se puede acceder a ella
    // desde los métodos de esta clase.
    private PDO $db;

    /**
     * Constructor de la clase.
     *
     * Se ejecuta automáticamente al crear una instancia de Pista.
     * Su función es obtener la conexión con la base de datos.
     */
    public function __construct() {
        $this->db = DBManager::getInstance()->getConnection();
    }

    /**
     * CREA UNA NUEVA PISTA (CREATE).
     *
     * Recibe los datos de una instalación deportiva
     * y los inserta en la tabla pistas.
     *
     * @param string $nombre Nombre de la pista.
     * @param string $tipoDeporte Deporte al que está destinada.
     * @param string $tipoSuperficie Tipo de superficie de la pista.
     * @param bool $cubierta Indica si la pista está cubierta.
     * @param float $precioPorHora Precio por hora de utilización.
     *
     * @return bool Devuelve true si la operación se ejecuta correctamente.
     */
    public function crear(string $nombre, string $tipoDeporte, string $tipoSuperficie, bool $cubierta, float $precioPorHora) : bool {
        $sql = "INSERT INTO pistas (nombre, tipo_deporte, tipo_superficie, cubierta, precio_por_hora)
                VALUES (:nombre, :tipo_deporte, :tipo_superficie, :cubierta, :precio_por_hora";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $nombre,
            ':tipo_deporte' => $tipoDeporte,
            ':tipo_superficie' => $tipoSuperficie,
            ':cubierta' => $cubierta ? 1 : 0,
            ':precio_por_hora' => $precioPorHora
        ]);
    }

    /**
     * OBTIENE TODAS LAS PISTAS REGISTRADAS (READ - ALL).
     *
     * Recupera todos los registros de la tabla pistas,
     * independientemente de su estado.
     *
     * @return array Devuelve un array con todas las pistas.
     */
    public function obtenerTodas() : array {
    $sql = "SELECT * FROM pistas ORDER BY tipo_deporte, nombre";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
    }

    /**
     * OBTIENE ÚNICAMENTE LAS PISTAS ACTIVAS.
     *
     * Recupera las instalaciones que tienen el estado 'activa'.
     * Las pistas en mantenimiento o inactivas no se incluyen.
     *
     * @return array Devuelve un array con las pistas activas.
     */
    public function obtenerActivas() : array {
        $sql = "SELECT * FROM pistas WHERE estado = 'activa' ORDER BY nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * OBTIENE UNA PISTA POR SU IDENTIFICADOR (READ - SINGLE).
     *
     * Busca una instalación deportiva concreta utilizando su ID.
     *
     * @param int $id Identificador de la pista que se desea consultar.
     *
     * @return ?array Devuelve los datos de la pista o null si no existe.
     */
    public function obtenerPorID(int $id) : ?array {
        $sql = "SELECT * FROM pistas WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $pista = $stmt->fetch();
        return $pista ?: null;
    }

    /**
     * ACTUALIZA LOS DATOS DE UNA PISTA (UPDATE).
     *
     * Modifica la información de una instalación deportiva
     * a partir de su identificador.
     *
     * @param int $id Identificador de la pista que se va a modificar.
     * @param string $nombre Nuevo nombre de la pista.
     * @param string $tipoDeporte Nuevo tipo de deporte.
     * @param string $tipoSuperficie Nueva superficie.
     * @param bool $cubierta Indica si la pista está cubierta.
     * @param float $precioPorHora Nuevo precio por hora.
     * @param string $estado Nuevo estado de la instalación.
     *
     * @return bool Devuelve true si la consulta se ejecuta correctamente.
     */
    public function actualizar(int $id, string $nombre, string $tipoDeporte, string $tipoSuperficie, bool $cubierta, float $precioPorHora, string $estado) : bool {
        $sql = "UPDATE pistas
                SET nombre = :nombre, tipo_deporte = :tipo_deporte, tipo_superficie = :tipo_superficie,
                cubierta = :cubierta, precio_por_hora = :precio_por_hora, estado = :estado
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':nombre' => $nombre,
            ':tipo_deporte' => $tipoDeporte,
            ':tipo_superficie' => $tipoSuperficie,
            ':cubierta' => $cubierta ? 1 : 0,
            ':precio_por_hora' => $precioPorHora,
            ':estado' => $estado
        ]);
    }

    /**
     * ELIMINA UNA PISTA (DELETE).
     *
     * Elimina permanentemente de la tabla pistas
     * el registro correspondiente al identificador recibido.
     *
     * @param int $id Identificador de la pista que se desea eliminar.
     *
     * @return bool Devuelve true si la consulta se ejecuta correctamente.
     */
    public function eliminar(int $id) : bool {
        $sql = "DELETE FROM pistas WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>