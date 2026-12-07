<?php

declare(strict_types=1);

namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\TrabajadorModel;
use Com\Daw2\Models\ProveedorModel;

class HomeController extends BaseController {

    /**
     * Método encargado de mostrar la página de tarifas y horarios
     * de las instalaciones deportivas.
     *
     * Inicia la sesión si todavía no está activa y carga la vista
     * correspondiente junto con el título de la página.
     */
    public function tarifas() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $data = [
            'titulo' => 'Tarifas y Horarios - SportBooking'
        ];

        $this->view->showViews(
            array('templates/header.view.php', 'tarifas.view.php', 'templates/footer.view.php'),
            $data
        );
    }

    /**
     * Método encargado de mostrar la página de contacto y ayuda.
     *
     * Permite al usuario acceder a la información y al formulario
     * de contacto de la plataforma.
     */
    public function contacto() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $data = [
            'titulo' => 'Contacto y Ayuda - SportBooking'
        ];

        $this->view->showViews(
            array('templates/header.view.php', 'contacto.view.php', 'templates/footer.view.php'),
            $data
        );
    }

    /**
     * Método encargado de procesar el envío del formulario de contacto.
     *
     * Recupera los datos introducidos por el usuario y, si el formulario
     * se ha enviado mediante POST, redirige a la página de contacto
     * indicando que el envío se ha realizado.
     */
    public function enviarContacto() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $asunto = $_POST['asunto'] ?? '';
            $mensaje = $_POST['mensaje'] ?? '';

            //Redirigimos a la página de contacto añadiendo el indicador de éxito
            header('Location: /contacto?enviado=true');
            exit;
        }
    }

    /**
     * Método encargado de mostrar la página para realizar
     * una reserva de instalación deportiva.
     *
     * Carga el formulario de reserva junto con la cabecera
     * y el pie de página de la aplicación.
     */
    public function reservar() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $data = [
            'titulo' => 'Reservar Pista - SportBooking'
        ];

        $this->view->showViews(
            array('templates/header.view.php', 'reservar.view.php', 'templates/footer.view.php'),
            $data
        );
    }

    /**
     * Método encargado de mostrar el listado de trabajadores.
     *
     * Esta sección está restringida a los usuarios que hayan iniciado
     * sesión y tengan asignado el rol de administrador.
     *
     * Recupera los trabajadores almacenados en la base de datos
     * y los envía a la vista para mostrarlos.
     */
    public function trabajadores() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        //Seguridad: Si no está logueado o no es admin
        if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            $_SESSION['error'] = 'No tienes permisos para poder acceder a esta sección.';
            header('Location: /reservar');
            exit;
        }

        //Instanciamos el modelo para poder obtener los trabajadores de la base de datos
        $trabajadorModel = new TrabajadorModel();
        $trabajadores = $trabajadorModel->getAllTrabajadores();

        $data = [
            'titulo' => 'Gestión de Trabajadores - SportBooking',
            'trabajadores' => $trabajadores
        ];

        //Cargamos las vistas correspondientes
        $this->view->showViews(
            array('templates/header.view.php', 'trabajadores.view.php', 'templates/footer.view.php'),
            $data
        );
    }

    /**
     * Método encargado de mostrar el formulario de edición
     * de un trabajador existente.
     *
     * Recupera el identificador del trabajador desde la URL
     * y consulta sus datos en la base de datos para mostrarlos
     * en el formulario.
     */
    public function editarTrabajador() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        //Recogemos el ID que viene por la URL
        $idTrabajador = isset($_GET['id']) ? intval($_GET['id']) : 0;

        //Instanciamos el modelo y buscamos el trabajador por el ID
        $trabajadorModel = new TrabajadorModel();
        $trabajadores = $trabajadorModel->getTrabajadorById($idTrabajador);

        //Si no existe el trabajador, redirigimos al listado
        if(!$trabajadores) {
            header('Location: /trabajadores');
            exit;
        }

        $data = [
            'titulo' => 'Editar Trabajador - SportBooking',
            'trabajador' => $trabajadores
        ];

        $this->view->showViews(
            array('templates/header.view.php', 'editar_trabajador.view.php', 'templates/footer.view.php'),
            $data
        );
    }

    /**
     * Método encargado de procesar la actualización de los datos
     * de un trabajador existente.
     *
     * Recupera los nuevos valores enviados desde el formulario
     * y utiliza el modelo TrabajadorModel para actualizar
     * el registro correspondiente en la base de datos.
     */
    public function actualizarTrabajador() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dataUpdate = [
                'id' => isset($_POST['id']) ? intval($_POST['id']) : 0,
                'nombre' => $_POST['nombre'] ?? '',
                'email' => $_POST['email'] ?? '',
                'rol' => $_POST['rol'] ?? '',
                'turno' => $_POST['turno'] ?? 'Mañana',
                'estado' => $_POST['estado'] ?? 'Activo'
            ];

            $trabajadorModel = new TrabajadorModel();
            $trabajadorModel->updateTrabajador($dataUpdate);

            //Redirigimos de vuelta a la lista de trabajadores
            header('Location: /trabajadores');
            exit;
        }
    }

    /**
     * Método encargado de mostrar el formulario para añadir
     * un nuevo trabajador a la plataforma.
     *
     * Prepara los datos necesarios y carga la vista correspondiente.
     */
    public function nuevoTrabajador() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $data = [
            'titulo' => 'Añadir Nuevo Trabajador - SportBooking',
            'breadcrumb' => ['Inicio', 'Trabajadores', 'Nuevo']
        ];

        $this->view->showViews(
            array('templates/header.view.php', 'nuevo_trabajador.view.php', 'templates/footer.view.php'),
            $data
        );
    }

    /**
     * Método encargado de procesar la inserción de un nuevo trabajador.
     *
     * Recupera los datos enviados desde el formulario y utiliza
     * el modelo TrabajadorModel para guardar el nuevo registro
     * en la base de datos.
     */
    public function guardarTrabajador() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dataNew = [
                'nombre' => $_POST['nombre'] ?? '',
                'email' => $_POST['email'] ?? '',
                'rol' => $_POST['rol'] ?? '',
                'turno' => $_POST['turno'] ?? 'Mañana',
                'estado' => $_POST['estado'] ?? 'Activo'
            ];

            $trabajadorModel = new TrabajadorModel();
            $trabajadorModel->insertTrabajador($dataNew);

            //Redirigimos la vuelta a la lista de trabajadores
            header('Location: /trabajadores');
            exit;
        }
    }

    /**
     * Método encargado de eliminar un trabajador de la base de datos.
     *
     * Recupera su identificador desde la URL y, si es válido,
     * solicita al modelo TrabajadorModel que elimine el registro.
     */
    public function eliminarTrabajador() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        //Recogemos el ID que viene por la URL
        $idTrabajador = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if($idTrabajador > 0) {
            $trabajadorModel = new TrabajadorModel();
            $trabajadorModel->deleteTrabajador($idTrabajador);
        }

        //Redirigimos de vuelta a la lista de trabajadores
        header('Location: /trabajadores');
        exit;
    }

    /**
     * Método encargado de mostrar el listado de proveedores.
     *
     * Esta sección está restringida a usuarios que hayan iniciado
     * sesión y tengan asignado el rol de administrador.
     *
     * Recupera los proveedores almacenados en la base de datos
     * y los envía a la vista para mostrarlos.
     */
    public function proveedores() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        //Seguridad: Si no está logueado o no es admin
        if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            $_SESSION['error'] = 'No tienes permisos para poder acceder a esta sección.';
            header('Location: /reservar');
            exit;
        }

        //Instanciamos el modelo para poder obtener los proveedores de la base de datos
        $proveedorModel = new ProveedorModel();
        $proveedores = $proveedorModel->getAllProveedores();

        $data = [
            'titulo' => 'Gestión de Proveedores - SportBooking',
            'proveedores' => $proveedores
        ];

        //Cargamos la vista
        $this->view->showViews(
            array('templates/header.view.php', 'proveedores.view.php', 'templates/footer.view.php'),
            $data
        );
    }
}