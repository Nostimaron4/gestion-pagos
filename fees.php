<?php include('db_connect.php'); ?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="row mb-4 mt-4">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header" style="background: #003356; color: white;">
                        <b style="font-size: 1.2rem;">Matrículas Académicas</b>
                        <span class="float:right">
                            <button class="btn btn-yellow btn-sm float-right" id="new_fees">
                                <i class="fa fa-plus"></i> Nueva Inscripción
                            </button>
                        </span>
                    </div>
                    <div class="card-body">
                        <table class="table table-condensed table-bordered table-hover" id="enrollment-table">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Cédula</th>
                                    <th>Estudiante</th>
                                    <th>Curso</th>
                                    <th class="text-right">Costo Total</th>
                                    <th class="text-right">Pagado</th>
                                    <th class="text-right">Balance</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
    <?php
    $i = 1;
    // Nueva consulta uniendo matriculas con estudiantes y cursos
    $fees = $conn->query("SELECT m.*, s.nombre as sname, s.apellido as slastname, s.cedula, c.nombre as curso 
                          FROM matriculas m 
                          inner join estudiantes s on s.id = m.estudiante_id 
                          inner join cursos c on c.id = m.curso_id 
                          order by s.nombre asc");
    while ($row = $fees->fetch_assoc()) :
        // Calculamos cuánto ha pagado ya el alumno
        $paid = $conn->query("SELECT sum(monto) as paid FROM pagos where matricula_id=" . $row['id']);
        $paid = $paid->num_rows > 0 ? $paid->fetch_array()['paid'] : 0;
        $balance = $row['total_pagar'] - $paid;
    ?>
        <tr>
            <td class="text-center"><?php echo $i++ ?></td>
            <td><p><b><?php echo $row['cedula'] ?></b></p></td>
            <td><p><b><?php echo ucwords($row['sname'] . " " . $row['slastname']) ?></b></p></td>
            <td><p><b><?php echo $row['curso'] ?></b></p></td>
            <td class="text-right"><p><?php echo number_format($row['total_pagar'], 2) ?></p></td>
            <td class="text-right"><p><?php echo number_format($paid, 2) ?></p></td>
            <td class="text-right"><p><b><?php echo number_format($balance, 2) ?></b></p></td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-primary edit_fee" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-edit"></i></button>
                <button class="btn btn-sm btn-outline-danger delete_fee" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-trash-alt"></i></button>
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
    td p { margin: unset; }
    td { vertical-align: middle !important; }
</style>

<script>
    $(document).ready(function() {
        $('#enrollment-table').dataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" }
        })
    })

    $('.view_payment').click(function() {
        // Enviaremos a una vista que detalle el estado de cuenta
        uni_modal("Estado de Cuenta y Pagos", "view_payment.php?id=" + $(this).attr('data-id'), "mid-large")
    })

    $('#new_fees').click(function() {
        uni_modal("Nueva Matrícula Académica", "manage_fee.php", "mid-large")
    })

    $('.edit_fees').click(function() {
        uni_modal("Editar Detalles de Matrícula", "manage_fee.php?id=" + $(this).attr('data-id'), "mid-large")
    })

    $('.delete_fees').click(function() {
        _conf("¿Deseas eliminar esta matrícula? Se perderán los registros de pagos asociados.", "delete_fees", [$(this).attr('data-id')])
    })

    function delete_fees($id) {
        start_load()
        $.ajax({
            url: 'ajax.php?action=delete_fees',
            method: 'POST',
            data: { id: $id },
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Matrícula eliminada exitósamente", 'success')
                    setTimeout(function() { location.reload() }, 1500)
                }
            }
        })
    }
</script>