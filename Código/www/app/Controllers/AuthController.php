<?php

declare(strict_types=1);

namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\Usuario;

class AuthController extends BaseController {

    /**
     * Método encargado de mostrar el formulario de inicio de sesión
     * y procesar los datos enviados por el usuario.
     *
     * Comprueba las credenciales introducidas y, si son correctas,
     * crea una sesión con los datos del usuario y lo redirige
     * a la página principal.
     */
    public function login() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Si ya hay sesión iniciada, redirigimos a la página de inicio
        if (isset($_SESSION['usuario'])) {
            header('Location: /');
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Por favor, rellena todos los campos.';
            } else {
                $usuarioModel = new Usuario();
                $usuario = $usuarioModel->obtenerPorEmail($email);

                if ($usuario && $password === $usuario['password']) {
                    $_SESSION['usuario'] = [
                        'id' => $usuario['id'],
                        'nombre' => $usuario['nombre'],
                        'email' => $usuario['email'],
                        'rol' => $usuario['rol']
                    ];

                    $_SESSION['user_nombre'] = $usuario['nombre'];

                    header('Location: /');
                    exit;
                } else {
                    $error = 'Credenciales incorrectas. Comprueba tu email y contraseña';
                }
            }
        }

        $data = [
            'titulo' => 'Iniciar Sesión - SportBooking',
            'error' => $error
        ];

        $this->view->showViews(['auth/login.view.php'], $data);
    }

    /**
     * Método encargado de cerrar la sesión del usuario actual.
     *
     * Elimina los datos almacenados en la sesión, invalida la cookie
     * de sesión y redirige al usuario a la página principal.
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = array();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();

        header('Location: /');
        exit;
    }

    /**
     * Método encargado de mostrar el formulario de registro
     * y procesar el alta de nuevos usuarios.
     *
     * Recoge los datos del formulario, comprueba que los campos
     * obligatorios estén completos y utiliza el modelo Usuario
     * para guardar el nuevo usuario en la base de datos.
     */
    public function registro() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $telefono = trim($_POST['telefono'] ?? '');

            if (empty($nombre) || empty($email) || empty($password)) {
                $error = 'Por favor, rellena todos los campos.';
            } else {
                $usuarioModel = new Usuario();
                $resultado = $usuarioModel->crear($nombre, $email, $password, $telefono, 'cliente');

                if ($resultado) {
                    header('Location: /login');
                    exit;
                } else {
                    $error = 'Error al registrar al usuario en la base de datos';
                }
            }
        }

        $data = [
            'titulo' => 'Registro de Usuario - SportBooking',
            'error' => $error
        ];

        $this->view->showViews(['auth/registro.view.php'], $data);
    }
}