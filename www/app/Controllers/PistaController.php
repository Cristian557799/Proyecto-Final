<?php
declare(strict_types=1);

namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\PistaModel;

class PistaController extends BaseController {

    /**
     * Método encargado de mostrar el listado de instalaciones deportivas.
     *
     * Recupera todas las pistas registradas en la base de datos
     * y comprueba el estado de reserva de cada una de ellas.
     * Finalmente, envía los datos a la vista para mostrarlos.
     */
    public function index() {
        //Instanciamos el modelo para poder conectar con la base de datos
        $pistaModel = new PistaModel();
        $instalaciones = $pistaModel->getAllPistas();

        //Comprobamos la disponibilidad de cada pista en tiempo real
        foreach($instalaciones as &$pista) {
            $idPista = $pista['id'] ?? $pista['id_pista'] ?? 0;
            //Guardamos un booleano o estado en el array de pistas
            $pista['reservada'] = $pistaModel->estaReservada($idPista);
        }
        unset($pista);

        $data = array(
            'titulo' => 'Instalaciones Deportivas - SportBooking',
            'breadcrumb' => ['Inicio', 'Instalaciones'],
            'instalaciones' => $instalaciones
        );

        //Renderizamos la cabecera, la vista de instalaciones y el pie de página
        $this->view->showViews(
            array('templates/header.view.php', 'pistas/index.view.php', 'templates/footer.view.php'),
            $data
        );
    }
}