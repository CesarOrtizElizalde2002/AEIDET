<?php
        // Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../MODELO/conexion.php');
include_once("../VISTA/encabezados/encabezado_pie_admin_local.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVENTOS</title>

    <!-- Estilos -->
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" 
          integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" 
          crossorigin="anonymous" />
    <link href="https://framework-gb.cdn.gob.mx/assets/styles/main.css" rel="stylesheet">
    <link rel="stylesheet" href="../fullcalendar/lib/main.min.css">
    <link rel="stylesheet" href="../ESTILO/estilo_mostrar_calendario.css">
</head>

<body>
<br><br><br><br>
<h1 class="text-center">Eventos registrados en el sistema</h1>

<div class="container py-5" id="page-container">
    <div class="row">
        <div class="col-md-9">
            <div id="calendar"></div>
        </div>

        <div class="col-md-3">
            <div class="card rounded-0 shadow">
                <div class="card-header bg-gradient bg-custom-green text-light">
                    <h5 class="card-title mb-0">Crear Evento</h5>
                </div>

                <div class="card-body">
                    <div class="container-fluid">
                        <form action="save_schedule.php" method="post" id="schedule-form">
                            <input type="hidden" name="id" value="">

                            <div class="form-group mb-2">
                                <label for="title" class="control-label">Nombre</label>
                                <input type="text" class="form-control form-control-sm rounded-0" name="title" id="title" required>
                            </div>

                            <div class="form-group mb-2">
                                <label for="description" class="control-label">Descripción</label>
                                <textarea rows="3" class="form-control form-control-sm rounded-0" name="description" id="description" required></textarea>
                            </div>

                            <div class="form-group mb-2">
                                <label for="start_datetime" class="control-label">Inicio</label>
                                <input type="datetime-local" class="form-control form-control-sm rounded-0" name="start_datetime" id="start_datetime" required>
                            </div>

                            <div class="form-group mb-2">
                                <label for="end_datetime" class="control-label">Fin</label>
                                <input type="datetime-local" class="form-control form-control-sm rounded-0" name="end_datetime" id="end_datetime" required>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card-footer text-center">
                    <button class="btn btn-primary btn-sm rounded-0" type="submit" form="schedule-form">
                        <i class="fa fa-save"></i> Guardar
                    </button>
                    <button class="btn btn-secondary btn-sm rounded-0" type="reset" form="schedule-form">
                        <i class="fa fa-undo"></i> Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$sched_res = [];
if ($schedules = $conexion->query("SELECT * FROM `schedule_list`")) {
    foreach ($schedules->fetch_all(MYSQLI_ASSOC) as $row) {
        $row['sdate'] = date("F d, Y h:i A", strtotime($row['start_datetime']));
        $row['edate'] = date("F d, Y h:i A", strtotime($row['end_datetime']));
        $sched_res[$row['id']] = $row;
    }
}
if (isset($conn)) $conn->close();
?>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../fullcalendar/lib/main.min.js"></script>
<script src="../js/es.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/script.js"></script>

<script>
    var scheds = <?= json_encode($sched_res, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>

<!-- Modal de Detalles de Evento -->
<div class="modal fade" tabindex="-1" data-bs-backdrop="static" id="event-details-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-0">
            <div class="modal-header rounded-0">
                <h2 class="modal-title">Detalles de evento</h2>
            </div>

            <div class="modal-body rounded-0">
                <div class="container-fluid">
                    <dl>
                        <dt class="text-muted">Nombre</dt>
                        <dd id="title" class="fw-bold fs-4"></dd>

                        <dt class="text-muted">Descripción</dt>
                        <dd id="description" class=""></dd>

                        <dt class="text-muted">Inicio</dt>
                        <dd id="start" class=""></dd>

                        <dt class="text-muted">Fin</dt>
                        <dd id="end" class=""></dd>
                    </dl>
                </div>
            </div>

            <div class="modal-footer rounded-0">
                <div class="text-end">
                    <button type="button" class="btn btn-primary btn-sm rounded-0" id="edit" data-id="">
                        Editar
                    </button>
                    <button type="button" class="btn btn-danger btn-sm rounded-0" id="delete" data-id="">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<br><br>
</body>
</html>
