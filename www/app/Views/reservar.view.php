
<!-- Contenido Principal: Formulario de Reserva de Pistas -->
<div class="container py-5">

    <!-- Título de la Sección -->
    <div class="text-center mb-5">
        <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-2 rounded-pill fw-semibold">
            <i class="bi bi-calendar-plus-fill me-1"></i> Sistema de Reservas Online
        </span>
        <h1 class="display-5 fw-bold text-dark">Reserva tu Pista</h1>
        <p class="text-muted col-lg-7 mx-auto">
            Selecciona la fecha, la duración y el horario que mejor te convenga para asegurar tu instalación al instante.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">

                <form action="/reservar" method="POST">

                    <!-- Mensaje de error de reserva -->
                    <?php if (!empty($_SESSION['error_reserva'])): ?>
                        <div class="alert alert-danger border-0 rounded-3 mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <?= htmlspecialchars($_SESSION['error_reserva']) ?>
                        </div>
                        <?php unset($_SESSION['error_reserva']); ?>
                    <?php endif; ?>

                    <!-- ID oculto de la pista seleccionada previamente -->
                    <input
                        type="hidden"
                        name="pista"
                        value="<?= htmlspecialchars((string)($pistaSeleccionada ?? 1)) ?>"
                    >

                    <!-- 1. Fecha y Duración -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="fecha" class="form-label text-secondary small fw-semibold">
                                1. Fecha de la Reserva
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted">
                                    <i class="bi bi-calendar-event"></i>
                                </span>

                                <input
                                    type="date"
                                    class="form-control bg-light border-0 py-2"
                                    id="fecha"
                                    name="fecha"
                                    required
                                    min="<?= date('Y-m-d') ?>"
                                    value="<?= date('Y-m-d') ?>"
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="duracion" class="form-label text-secondary small fw-semibold">
                                Duración del Turno
                            </label>

                            <select
                                class="form-select bg-light border-0 py-2"
                                id="duracion"
                                name="duracion"
                            >
                                <option value="1" selected>1 Hora</option>
                                <option value="1.5">1 Hora y Media</option>
                                <option value="2">2 Horas</option>
                            </select>
                        </div>
                    </div>

                    <!-- 2. Franja Horaria -->
                    <div class="mb-4">
                        <label for="horario" class="form-label text-secondary small fw-semibold">
                            2. Franja Horaria Disponible
                        </label>

                        <select
                            class="form-select bg-light border-0 py-2"
                            id="horario"
                            name="horario"
                            required
                        >
                            <option value="" selected disabled>
                                Elige una hora disponible...
                            </option>

                            <optgroup label="Horario Valle (Mañanas)">
                                <option value="09:00">09:00 - 10:30</option>
                                <option value="10:30">10:30 - 12:00</option>
                                <option value="12:00">12:00 - 13:30</option>
                            </optgroup>

                            <optgroup label="Horario Punta (Tardes)">
                                <option value="16:00">16:00 - 17:30 (Punta)</option>
                                <option value="17:30">17:30 - 19:00 (Punta)</option>
                                <option value="19:00">19:00 - 20:30 (Punta)</option>
                                <option value="20:30">20:30 - 22:00 (Punta)</option>
                            </optgroup>
                        </select>
                    </div>

                    <!-- Nota informativa -->
                    <div class="alert alert-info border-0 bg-primary bg-opacity-10 text-primary small d-flex align-items-center mb-4" role="alert">
                        <i class="bi bi-info-circle-fill fs-5 me-2"></i>
                        <div>
                            El pago se realizará directamente en las taquillas del complejo deportivo o de forma online al confirmar.
                        </div>
                    </div>

                    <!-- Botón de Confirmación -->
                    <div class="d-grid">
                        <button
                            type="submit"
                            class="btn btn-primary btn-lg fw-semibold shadow-sm py-3"
                        >
                            Confirmar y Reservar Pista
                            <i class="bi bi-check-circle-fill ms-1"></i>
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</div>