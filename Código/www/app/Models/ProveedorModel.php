<?php

declare(strict_types=1);

namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;

class ProveedorModel extends BaseDBModel {
    
    /**
     * OBTIENE TODOS LOS PROVEEDORES DE LA BASE DE DATOS.
     *
     * Recupera la información de todos los proveedores registrados,
     * incluyendo su nombre, categoría, material, datos de contacto,
     * teléfono y estado.
     *
     * Los resultados se ordenan alfabéticamente por el nombre
     * del proveedor.
     *
     * @return array Devuelve un array con todos los proveedores.
     */
    public function getAllProveedores() : array {
        $sql = "SELECT id, nombre, categoria, material, contacto, telefono, estado FROM proveedores ORDER BY nombre ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}