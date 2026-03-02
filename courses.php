<?php include('db_connect.php'); ?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="row mb-4 mt-4">
            <div class="col-md-12">
                </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header" style="background: #003356; color: white;">
                        <b style="font-size: 1.2rem;">Gestión de Cursos y Oferta Académica</b>
                        <button class="btn btn-yellow btn-sm float-right" id="new_course">
                            <i class="fa fa-plus"></i> Nuevo Curso
                        </button>
                    </div>
                    <div class="card-body">
                        <table class="table table-condensed table-bordered table-hover" id="course-table">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Nombre del Curso</th>
                                    <th class="text-center">Cupos</th>
                                    <th class="text-right">Inscripción</th>
                                    <th class="text-right">Mensualidad</th>
                                    <th class="text-center">Duración</th>
                                    <th class="text-center">Estado</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                // Usamos la nueva tabla 'cursos'
                                $course = $conn->query("SELECT * FROM cursos ORDER BY nombre ASC");
                                while ($row = $course->fetch_assoc()) :
                                    // Consultamos cuántos inscritos hay actualmente para comparar con el límite
                                    $enrollments = $conn->query("SELECT count(id) as total FROM matriculas WHERE curso_id = ".$row['id'])->fetch_array()['total'];
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i++ ?></td>
                                        <td>
                                            <p><b><?php echo ucwords($row['nombre']) ?></b></p>
                                        </td>
                                        <td class="text-center">
                                            <small>Ocupados: <b><?php echo $enrollments ?></b> / <?php echo $row['limite_cupos'] ?></small>
                                            <div class="progress progress-sm">
                                                <?php 
                                                    $percent = ($enrollments / $row['limite_cupos']) * 100;
                                                    $p_color = ($percent >= 90) ? "bg-danger" : (($percent >= 70) ? "bg-warning" : "bg-success");
                                                ?>
                                                <div class="progress-bar <?php echo $p_color ?>" role="progressbar" style="width: <?php echo $percent ?>%"></div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <?php echo number_format($row['costo_inscripcion'], 2) ?>
                                        </td>
                                        <td class="text-right">
                                            <?php echo number_format($row['costo_mensualidad'], 2) ?>
                                        </td>
                                        <td class="text-center">
                                            <?php echo $row['duracion_meses'] ?> Meses
                                        </td>
                                        <td class="text-center">
                                            <?php if($row['estado'] == 'Activo'): ?>
                                                <span class="badge badge-success">Activo</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inactivo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-primary edit_course" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-edit"></i></button>
                                            <button class="btn btn-sm btn-outline-danger delete_course" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-trash-alt"></i></button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-yellow { background-color: #FFCE00; color: #003356; font-weight: bold; border: none; }
    .btn-yellow:hover { background-color: #e6b800; }
    td { vertical-align: middle !important; }
    .progress-sm { height: 8px; margin-top: 5px; }
</style>

<script>
    $(document).ready(function() {
        $('#course-table').dataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" }
        })
    })

    $('#new_course').click(function() {
        uni_modal("Configurar Nuevo Curso", "manage_course.php", "mid-large")
    })

    $('.edit_course').click(function() {
        uni_modal("Editar Detalles del Curso", "manage_course.php?id=" + $(this).attr('data-id'), "mid-large")
    })

    $('.delete_course').click(function() {
        _conf("¿Deseas eliminar este curso? Se borrarán los registros asociados.", "delete_course", [$(this).attr('data-id')])
    })

    function delete_course($id) {
        start_load()
        $.ajax({
            url: 'ajax.php?action=delete_course',
            method: 'POST',
            data: { id: $id },
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Curso eliminado correctamente", 'success')
                    setTimeout(function() { location.reload() }, 1500)
                }
            }
        })
    }
</script>