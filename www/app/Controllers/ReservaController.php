<?php
declare(strict_types=1);

namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\ReservaModel;

class ReservaController extends BaseController {
    
    /**
     * Método encargado de mostrar la página "Mis Reservas".
     *
     * Recupera las reservas asociadas al usuario actual y envía
     * la información a la vista para mostrar su historial.
     */
    public function misReservas() {
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $usuario_id = $_SESSION['user_id'] ?? 1;

        $reservaModel = new ReservaModel();
        $reservas = $reservaModel->getReservasByUsuario($usuario_id);

        $data = array(
            'titulo' => 'Mis Reservas - SportBooking',
            'breadcrumb' => ['Inicio', 'Mis Reservas'],
            'reservas' => $reservas
        );

        $this->view->showViews(
            array('templates/header.view.php', 'reservas/misReservas.view.php', 'templates/footer.view.php'),
            $data
        );
    }

    /**
     * Método encargado de mostrar el formulario de reserva
     * y procesar los datos enviados por el usuario.
     *
     * Si recibe una solicitud POST, procesa la reserva y la guarda
     * en la base de datos.
     *
     * Si recibe una solicitud GET, muestra el formulario de reserva.
     */
    public function reservar() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $reservaModel = new ReservaModel();

        // Si el usuario envía el formulario por POST
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario_id = $_SESSION['user_id'] ?? 1;

            // CAPTURA INTELIGENTE DE LA PISTA:
            // Comprobamos si lo que llega por POST es un número o un texto ("padel", "tenis", etc.)
            $pistaInput = $_POST['pista'] ?? 1;
            
            if (is_numeric($pistaInput)) {
                $pista_id = intval($pistaInput);
            } else {
                // Mapa por si el formulario envía texto en lugar de ID numérico
                $mapPistas = [
                    'padel' => 1,      // ID 1: Pista Central Pádel
                    'tenis' => 3,      // ID 3: Pista Tenis Tierra Batida
                    'futbol' => 5,     // ID 5: Campo Fútbol 7
                    'baloncesto' => 6  // ID 6: Pista Polideportiva
                ];
                $pista_id = $mapPistas[strtolower($pistaInput)] ?? 1;
            }

            $fecha = $_POST['fecha'] ?? date('Y-m-d');

            // Recogemos la hora seleccionada en el formulario
            $horaSeleccionada = $_POST['horario'] ?? '';

        // Buscamos su ID correspondiente en la tabla horarios
        $horario_id = $reservaModel->getHorarioIdPorHora($horaSeleccionada);

        // Comprobamos que el horario existe
        if ($horario_id === null) {
            $_SESSION['error_reserva'] = 'El horario seleccionado no existe. Por favor, selecciona otra hora.';

            header('Location: /reservar?pista=' . urlencode((string)$pista_id));
            exit;
        }


        // COMPROBACIÓN DE RESERVAS DEL USUARIO:
            // Consultamos si el usuario ya tiene una reserva
            // para la misma fecha y el mismo horario.
            //
            // Esta comprobación impide que un usuario reserve
            // dos pistas diferentes en la misma franja horaria
            // durante un mismo día.
        if ($reservaModel->comprobarReservaUsuario($usuario_id, $horario_id, $fecha)) {

            $_SESSION['error_reserva'] = 'Ya tienes una reserva para ese día y horario. Por favor, selecciona otra hora.';

            header('Location: /reservar?pista=' . urlencode((string)$pista_id));
            exit;
        }

            // Precios asociados reales según el ID de la pista en tu base de datos
            $preciosPistas = [
                1 => 20.00, // Pista Central Pádel
                2 => 16.50, // Pista 2 Pádel Outdoor
                3 => 25.00, // Pista Tenis Tierra Batida
                4 => 22.00, // Pista Tenis Dura
                5 => 50.00, // Campo Fútbol 7 Municipal
                6 => 30.00  // Pista Polideportiva Baloncesto
            ];
            $precio_total = $preciosPistas[$pista_id] ?? 20.00;

            $nuevaReserva = [
                'usuario_id' => $usuario_id,
                'pista_id' => $pista_id,
                'horario_id' => $horario_id,
                'fecha_reserva' => $fecha,
                'precio_total' => $precio_total,
                'estado' => 'confirmada'
            ];

            // Insertamos en la base de datos
            $reservaModel->insertarReserva($nuevaReserva);

            // Redirigimos a la ruta limpia de Mis Reservas
            header('Location: /reservas');
            exit;
        }

        // Petición GET: Mostramos el formulario pasando la pista seleccionada
        $pistaID = $_GET['pista'] ?? null;

        $data = array(
            'titulo' => 'Reservar Pista - SportBooking',
            'breadcrumb' => ['Inicio', 'Reservar Pista'],
            'pistaSeleccionada' => $pistaID
        );

        $this->view->showViews(
            array('templates/header.view.php', 'reservar.view.php', 'templates/footer.view.php'),
            $data
        );
    }

    /**
     * Método encargado de cancelar una reserva existente.
     *
     * Recupera el identificador de la reserva y solicita al modelo
     * que actualice su estado para marcarla como cancelada.
     */
    public function cancelarReserva() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $idReserva = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if($idReserva > 0) {
            $reservaModel = new ReservaModel();
            $reservaModel->cancelarReserva($idReserva);
        }

        //Redirigimos de vuelta a la página de Mis Reservas
        header('Location: /reservas');
        exit;
    }

    /**
     * Método encargado de eliminar permanentemente una reserva.
     *
     * Recupera el identificador de la reserva desde la URL
     * y utiliza el modelo ReservaModel para eliminar el registro
     * correspondiente de la base de datos.
     */
    public function eliminarReserva() {
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $idReserva = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if($idReserva > 0) {
            $reservaModel = new ReservaModel();
            $reservaModel->deleteReserva($idReserva);
        }

        //Redirigimos de vuelta a la página de Mis Reservas
        header('Location: /reservas');
        exit;
    }
}