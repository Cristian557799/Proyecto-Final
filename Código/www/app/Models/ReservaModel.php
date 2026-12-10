<?php
declare(strict_types=1);

namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDBModel;

class ReservaModel extends BaseDBModel {
    
    /**
     * OBTIENE TODAS LAS RESERVAS DE UN USUARIO.
     *
     * Recupera las reservas de un usuario concreto y combina
     * información de las tablas reservas, pistas y horarios
     * mediante consultas JOIN.
     *
     * @param int $usuario_id Identificador del usuario.
     *
     * @return array Devuelve un array con las reservas del usuario.
     */
    public function getReservasByUsuario($usuario_id) {
        $sql = "SELECT r.id, p.nombre AS pista_nombre, p.tipo_deporte, h.hora_inicio, h.hora_fin, 
                       r.fecha_reserva, r.precio_total, r.estado 
                FROM reservas r
                JOIN pistas p ON r.pista_id = p.id
                JOIN horarios h ON r.horario_id = h.id
                WHERE r.usuario_id = :usuario_id
                ORDER BY r.fecha_reserva DESC, h.hora_inicio DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);

        return $stmt->fetchAll();
    }

    /**
     * INSERTA UNA NUEVA RESERVA EN LA BASE DE DATOS (CREATE).
     *
     * Recibe un array con los datos de la reserva y crea
     * un nuevo registro en la tabla reservas.
     *
     * @param array $data Array asociativo con los datos de la reserva.
     *
     * @return bool Devuelve true si la inserción se ejecuta correctamente.
     */
    public function insertarReserva(array $data): bool {
        $sql = "INSERT INTO reservas (usuario_id, pista_id, horario_id, fecha_reserva, precio_total, estado, created_at) 
                VALUES (:usuario_id, :pista_id, :horario_id, :fecha_reserva, :precio_total, :estado, NOW())";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario_id' => $data['usuario_id'],
            'pista_id' => $data['pista_id'],
            'horario_id' => $data['horario_id'],
            'fecha_reserva' => $data['fecha_reserva'],
            'precio_total' => $data['precio_total'],
            'estado' => $data['estado']
        ]);
    }

    /**
     * CANCELA UNA RESERVA.
     *
     * Cambia el estado de una reserva a 'cancelada'
     * sin eliminar físicamente el registro de la base de datos.
     *
     * @param int $idReserva Identificador de la reserva que se cancela.
     *
     * @return bool Devuelve true si la consulta se ejecuta correctamente.
     */
    public function cancelarReserva(int $idReserva) : bool {
        $sql = "UPDATE reservas SET estado = 'cancelada' WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $idReserva]);
    }

    /**
     * ELIMINA UNA RESERVA DE LA BASE DE DATOS (DELETE).
     *
     * Elimina permanentemente el registro de una reserva
     * utilizando su identificador.
     *
     * @param int $idReserva Identificador de la reserva que se elimina.
     *
     * @return bool Devuelve true si la consulta se ejecuta correctamente.
     */
    public function deleteReserva(int $idReserva) : bool {
        $sql = "DELETE FROM reservas WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $idReserva]);
    }

    /**
     * OBTIENE EL IDENTIFICADOR DE UN HORARIO A PARTIR DE SU HORA.
     *
     * Busca en la tabla horarios el ID correspondiente
     * a la hora de inicio seleccionada en el formulario de reserva.
     *
     * @param string $hora Hora de inicio seleccionada (por ejemplo, 09:00).
     *
     * @return ?int Devuelve el ID del horario o null si no existe.
     */
    public function getHorarioIdPorHora(string $hora): ?int {
        $sql = "SELECT id
            FROM horarios
            WHERE hora_inicio = :hora_inicio";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'hora_inicio' => $hora
        ]);

        $resultado = $stmt->fetchColumn();

        return $resultado !== false ? (int)$resultado : null;
    }

    /**
     * COMPRUEBA SI UN USUARIO YA TIENE UNA RESERVA
     * PARA UNA FECHA Y UN HORARIO CONCRETOS.
     *
     * Evita que un mismo usuario pueda reservar dos instalaciones
     * diferentes durante la misma franja horaria y el mismo día.
     *
     * Las reservas canceladas no se tienen en cuenta.
     *
     * @param int $usuario_id Identificador del usuario.
     * @param int $horario_id Identificador del horario seleccionado.
     * @param string $fecha Fecha de la reserva.
     *
     * @return bool Devuelve true si ya existe una reserva
     *              y false si no existe ninguna.
     */
    public function comprobarReservaUsuario(int $usuario_id, int $horario_id, string $fecha): bool
    {
        $sql = "SELECT COUNT(*)
                FROM reservas
                WHERE usuario_id = :usuario_id
                AND horario_id = :horario_id
                AND fecha_reserva = :fecha
                AND estado <> 'cancelada'";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'usuario_id' => $usuario_id,
            'horario_id' => $horario_id,
            'fecha' => $fecha
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }
}