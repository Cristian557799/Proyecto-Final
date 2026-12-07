<?php
namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;
use Com\Daw2\Core\DBManager;
use PDO;

class Usuario extends BaseDbModel{

    // Declaramos una propiedad privada de tipo PDO.
    // En ella almacenaremos la conexión con la base de datos.
    // Al ser privada, solamente podrá utilizarse desde esta clase.
    private PDO $db;

    // Constructor de la clase.
    // Se ejecuta automáticamente cuando creamos un objeto Usuario.
    public function __construct() {
        $this->db = DBManager::getInstance()->getConnection();
    }

    /**
     * Creamos un nuevo Usuario (Register / Create).
     *
     * Este método registra un nuevo usuario en la plataforma,
     * almacenando sus datos personales y sus credenciales de acceso.
     *
     * @param string $nombre Nombre completo del usuario.
     * @param string $email Dirección de correo electrónico.
     * @param string $password Contraseña del usuario.
     * @param string $telefono Número de teléfono del usuario.
     * @param string $rol Rol asignado al usuario. Por defecto, Cliente.
     * @return bool Devuelve true si la ejecución de la inserción tiene éxito.
     */
    public function crear(string $nombre, string $email, string $password, string $telefono, string $rol = 'Cliente') : bool {

        $sql = "INSERT INTO usuarios (nombre, email, password, telefono, rol)
                VALUES (:nombre, :email, :password, :telefono, :rol)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $nombre,
            ':email' => $email,
            ':password' => $password,
            ':telefono' => $telefono,
            ':rol' => $rol
        ]);
    }

    /**
     * Obtenemos todos los Usuarios (Read - ALL).
     *
     * Este método recupera los usuarios registrados en la plataforma,
     * ordenándolos desde el identificador más reciente hasta el más antiguo.
     *
     * @return array Devuelve un array con los usuarios encontrados.
     */
    public function obtenerTodos() : array {
        $sql = "SELECT id, nombre, email, telefono, rol, created_at FROM usuarios ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtenemos un Usuario por su ID (Read - Single).
     *
     * Este método permite recuperar la información de un usuario
     * concreto utilizando su identificador único.
     *
     * @param int $id Identificador del usuario que queremos consultar.
     * @return ?array Devuelve los datos del usuario o null si no existe.
     */
    public function obtenerPorId(int $id) : ?array {
        $sql = "SELECT id, nombre, email, telefono, rol, created_at FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $usuario = $stmt->fetch();
        return $usuario ?: null;
    }

    /**
     * Buscamos un Usuario por el email (Necesario para el Login).
     *
     * Este método permite localizar una cuenta mediante su correo electrónico.
     * Se utiliza principalmente durante el proceso de inicio de sesión,
     * para comprobar si existe un usuario registrado con ese email.
     *
     * @param string $email Correo electrónico que queremos buscar.
     * @return ?array Devuelve los datos del usuario o null si no existe.
     */
    public function obtenerPorEmail(string $email) : ?array {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();
        return $usuario ?: null;
    }

    /**
     * Actualizamos los datos de un Usuario (Update).
     *
     * Este método permite modificar la información de un usuario
     * que ya se encuentra registrado en la base de datos.
     *
     * @param int $id Identificador del usuario que queremos actualizar.
     * @param string $nombre Nuevo nombre del usuario.
     * @param string $email Nueva dirección de correo electrónico.
     * @param string $telefono Nuevo número de teléfono.
     * @param string $rol Nuevo rol asignado al usuario.
     * @return bool Devuelve true si la ejecución de la actualización tiene éxito.
     */
    public function actualizar(int $id, string $nombre, string $email, string $telefono, string $rol) : bool {
        $sql = "UPDATE usuarios
                SET nombre = :nombre, email = :email, telefono = :telefono, rol = :rol
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':nombre' => $nombre,
            ':email' => $email,
            ':telefono' => $telefono,
            ':rol' => $rol
        ]);
    }

    /**
     * Eliminamos un Usuario (Delete).
     *
     * Este método elimina un usuario de la base de datos
     * utilizando su identificador único.
     *
     * @param int $id Identificador del usuario que queremos eliminar.
     * @return bool Devuelve true si la ejecución de la eliminación tiene éxito.
     */
    public function eliminar(int $id) : bool {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>