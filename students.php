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
                        <b style="font-size: 1.2rem;">Lista de Estudiantes</b>
                        <button class="btn btn-yellow btn-sm float-right" id="new_student">
                            <i class="fa fa-plus"></i> Nuevo Estudiante
                        </button>
                    </div>
                    <div class="card-body">
                        <table class="table table-condensed table-bordered table-hover" id="student-table">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Cédula</th>
                                    <th>Nombre Completo</th>
                                    <th>Información de Contacto</th>
                                    <th>Estado</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                // Adaptado a la nueva tabla 'estudiantes'
                                $student = $conn->query("SELECT *, concat(nombre,' ',apellido) as fullname FROM estudiantes order by nombre asc ");
                                while ($row = $student->fetch_assoc()) :
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i++ ?></td>
                                        <td>
                                            <b><?php echo $row['cedula'] ?></b>
                                        </td>
                                        <td>
                                            <?php echo ucwords($row['fullname']) ?>
                                        </td>
                                        <td class="">
                                            <p><small><i class="fa fa-envelope"></i> <?php echo $row['correo'] ?></small></p>
                                            <p><small><i class="fa fa-phone"></i> <?php echo $row['telefono'] ?></small></p>
                                        </td>
                                        <td class="text-center">
                                            <?php if($row['estado_academico'] == 'Activo'): ?>
                                                <span class="badge badge-success">Activo</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger">Retirado</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-primary edit_student" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-edit"></i></button>
                                            <button class="btn btn-sm btn-outline-danger delete_student" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-trash-alt"></i></button>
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
    /* Colores institucionales para botones */
    .btn-yellow {
        background-color: #FFCE00;
        color: #003356;
        font-weight: bold;
        border: none;
    }
    .btn-yellow:hover {
        background-color: #e6b800;
        color: #003356;
    }
    
    td {
        vertical-align: middle !important;
    }
    td p {
        margin: unset;
    }
    .badge {
        padding: 0.5em 0.7em;
        border-radius: 10px;
    }
</style>

<script>
    $(document).ready(function() {
        // Inicializar DataTable (asegúrate de tener la librería cargada en tu footer/header)
        $('#student-table').dataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
            }
        })
    })

    $('#new_student').click(function() {
        uni_modal("Inscribir Nuevo Estudiante", "manage_student.php", "mid-large")
    })

    $('.edit_student').click(function() {
        uni_modal("Editar Información de Estudiante", "manage_student.php?id=" + $(this).attr('data-id'), "mid-large")
    })

    $('.delete_student').click(function() {
        _conf("¿Estás seguro de que deseas eliminar a este estudiante?", "delete_student", [$(this).attr('data-id')])
    })

    function delete_student($id) {
        start_load()
        $.ajax({
            url: 'ajax.php?action=delete_student',
            method: 'POST',
            data: { id: $id },
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Estudiante eliminado correctamente", 'success')
                    setTimeout(function() {
                        location.reload()
                    }, 1500)
                }
            }
        })
    }
</script>