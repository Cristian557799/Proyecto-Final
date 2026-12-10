<?php
declare(strict_types=1);

namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDBModel;

class PistaModel extends BaseDBModel {
    
    /**
     * OBTIENE TODAS LAS PISTAS DE LA BASE DE DATOS.
     *
     * Recupera todos los registros almacenados en la tabla pistas,
     * independientemente de su estado.
     *
     * @return array Devuelve un array con todas las pistas registradas.
     */
    public function getAllPistas() : array {
        $stmt = $this->pdo->query('SELECT * FROM pistas');
        return $stmt->fetchAll();
    }

    /**
     * COMPRUEBA SI UNA PISTA TIENE ALGUNA RESERVA ACTIVA.
     *
     * Comprueba si existe alguna reserva confirmada asociada
     * a la pista indicada cuya fecha sea igual o posterior
     * a la fecha actual.
     *
     * @param int $idPista Identificador de la pista que se desea comprobar.
     *
     * @return bool Devuelve true si encuentra alguna reserva
     *              y false si no encuentra ninguna.
     */
    public function estaReservada(int $idPista) : bool {
        $sql = "SELECT COUNT(*) as total FROM reservas WHERE pista_id = :pista_id AND estado = 'confirmada' AND fecha_reserva >= CURDATE()";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['pista_id' => $idPista]);
        $resultado = $stmt->fetch();

        return($resultado['total'] ?? 0) > 0;
    }
}