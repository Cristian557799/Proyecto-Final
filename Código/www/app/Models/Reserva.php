<?php
declare(strict_types=1);

namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;
use PDO;
use Exception;
use Com\Daw2\Core\DBManager;

class Reserva extends BaseDbModel{

    // Declaramos una propiedad privada de tipo PDO
    // para almacenar la conexión con la base de datos.
    private PDO $db;

    /**
     * Constructor de la clase.
     *
     * Se ejecuta automáticamente al crear una instancia de Reserva
     * y obtiene la conexión con la base de datos.
     */
    public function __construct() {
        $this->db = DBManager::getInstance()->getConnection();
    }

    /**
     * CREA UNA NUEVA RESERVA (CREATE).
     *
     * Inserta una nueva reserva en la base de datos utilizando
     * una transacción PDO.
     *
     * Antes de realizar la inserción, comprueba si ya existe
     * una reserva confirmada para la misma pista, horario y fecha.
     *
     * @param int $usuarioID Identificador del usuario que reserva.
     * @param int $pistaID Identificador de la pista seleccionada.
     * @param int $horarioID Identificador del horario seleccionado.
     * @param string $fechaReserva Fecha de la reserva.
     * @param float $precioTotal Precio total de la reserva.
     *
     * @return bool Devuelve true si la reserva se crea correctamente
     *              o false si ya existe una reserva para ese horario.
     */
    public function crearReserva(int $usuarioID, int $pistaID, int $horarioID, string $fechaReserva, float $precioTotal) : bool {
        try{
            //Iniciamos la transacción
            $this->db->beginTransaction();

            //Comprobamos si ya existe una reserva activa para esa pista, horario y fecha (con bloqueo for UPDATE)
            $sqlCheck = "SELECT id FROM reservas
                        WHERE pista_id = :pista_id
                        AND horario_id = :horario_id
                        AND fecha_reserva = :fecha_reserva
                        AND estado = 'confirmada'
                        FOR UPDATE";
            $stmtCheck = $this->db->prepare($sqlCheck);
            $stmtCheck->execute([
                ':pista_id' => $pistaID,
                ':horario_id' => $horarioID,
                ':fecha_reserva' => $fechaReserva
            ]);

            if($stmtCheck->rowCount() > 0) {
                //La pista ya está reservada en esa franja horaria
                $this->db->rollBack();
                return false;
            }

            //Insertamos la nueva reserva
            $sqlInsert = "INSERT INTO reservas (usuario_id, pista_id, horario_id, fecha_reserva, precio_total, estado
                          VALUES (:usuario_id, :pista_id, :horario_id, :fecha_reserva, :precio_total, 'confirmada')";
            $stmtInsert = $this->db->prepare($sqlInsert);
            $stmtInsert->execute([
                ':usuario_id' => $usuarioID,
                ':pista_id' => $pistaID,
                ':horario_id' => $horarioID,
                ':fecha_reserva' => $fechaReserva,
                ':precio_total' => $precioTotal
            ]);

            //Confirmar la transacción
            $this->db->commit();
            return true;
        }catch(Exception $ex) {
            //Cancelamos los cambios en caso de error
            $this->db->rollBack();
            throw $ex;
        }
    }

    /**
     * OBTIENE TODAS LAS RESERVAS (READ - ALL).
     *
     * Recupera todas las reservas registradas y combina información
     * de diferentes tablas mediante consultas JOIN.
     *
     * Está pensado para mostrar un listado general de reservas
     * en el panel de administración.
     *
     * @return array Devuelve un array con todas las reservas
     *               y los datos relacionados.
     */
    public function obtenerTodas() : array {
        $sql = "SELECT r.id, r.fecha_reserva, r.precio_total, r.estado
                u.nombre AS usuario, u.email
                p.nombre AS pista, p.tipo_deporte
                h.hora_inicio, h.hora_fin
                FROM reservas r
                JOIN usuarios u ON r.usuario_id = u.id
                JOIN pistas p ON r.pista_id = p.id
                JOIN horarios h ON r.horario_id = h.id
                ORDER BY r.fecha_reserva DESC, h.hora_inicio ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * OBTIENE LAS RESERVAS DE UN USUARIO CONCRETO (READ).
     *
     * Recupera el historial de reservas de un cliente utilizando
     * su identificador y combina los datos de las tablas relacionadas.
     *
     * @param int $usuarioID Identificador del usuario.
     *
     * @return array Devuelve un array con las reservas del usuario.
     */
    public function obtenerPorUsuario(int $usuarioID) : array {
        $sql = "SELECT r.id, r.fecha_reserva, r.precio_total, r.estado
                p.nombre AS pista, p.tipo_deporte
                h.hora_inicio, h.hora_fin
                FROM reservas r
                JOIN pistas p ON r.pista_id = p.id
                JOIN horarios h ON r.horario_id = h.id
                WHERE r.usuario_id = :usuario_id
                ORDER BY r.fecha_reserva DESC, h.hora_inicio ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioID]);
        return $stmt->fetchAll();
    }

    /**
     * CAMBIA EL ESTADO DE UNA RESERVA (UPDATE).
     *
     * Actualiza el estado de una reserva concreta.
     *
     * @param int $reservaID Identificador de la reserva.
     * @param string $nuevoEstado Nuevo estado que se desea establecer.
     *
     * @return bool Devuelve true si la consulta se ejecuta correctamente.
     */
    public function cambiarEstado(int $reservaID, string $nuevoEstado) : bool {
        $sql = "UPDATE reservas SET estado = :estado WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $reservaID,
            ':estado' => $nuevoEstado
        ]);
    }

    /**
     * CANCELA UNA RESERVA (CANCELACIÓN LÓGICA).
     *
     * Cambia el estado de una reserva a 'cancelada'
     * sin eliminar físicamente el registro de la base de datos.
     *
     * @param int $reservaID Identificador de la reserva que se cancela.
     *
     * @return bool Devuelve true si la operación se ejecuta correctamente.
     */
    public function cancelar(int $reservaID) : bool {
        return $this->cambiarEstado($reservaID, 'cancelada');
    }
}
?>