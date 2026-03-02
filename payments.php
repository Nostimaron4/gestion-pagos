<?php include 'db_connect.php'; ?>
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
                        <b style="font-size: 1.2rem;">Historial de Pagos Recibidos</b>
                        <span class="float:right">
                            <button class="btn btn-yellow btn-sm float-right" id="new_payment">
                                <i class="fa fa-plus"></i> Registrar Nuevo Pago
                            </button>
                        </span>
                    </div>
                    <div class="card-body">
                        <table class="table table-condensed table-bordered table-hover" id="payments-table">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Fecha de Pago</th>
                                    <th>Cédula</th>
                                    <th>Estudiante</th>
                                    <th>Curso</th>
                                    <th class="text-right">Monto</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                // JOIN entre pagos -> matriculas -> estudiantes y cursos
                                $sql = "SELECT p.*, s.nombre as sname, s.apellido as slastname, s.cedula, c.nombre as cname 
                                        FROM pagos p 
                                        INNER JOIN matriculas m ON m.id = p.matricula_id 
                                        INNER JOIN estudiantes s ON s.id = m.estudiante_id 
                                        INNER JOIN cursos c ON c.id = m.curso_id 
                                        ORDER BY p.fecha_pago DESC";
                                $payments = $conn->query($sql);
                                
                                if ($payments->num_rows > 0) :
                                    while ($row = $payments->fetch_assoc()) :
                                ?>
                                        <tr>
                                            <td class="text-center"><?php echo $i++ ?></td>
                                            <td>
                                                <p><b><?php echo date("d/m/Y", strtotime($row['fecha_pago'])) ?></b></p>
                                            </td>
                                            <td><p><?php echo $row['cedula'] ?></p></td>
                                            <td>
                                                <p><?php echo ucwords($row['sname'] . " " . $row['slastname']) ?></p>
                                            </td>
                                            <td><p><?php echo $row['cname'] ?></p></td>
                                            <td class="text-right text-success">
                                                <p><b>$ <?php echo number_format($row['monto'], 2) ?></b></p>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-outline-primary view_payment" type="button" data-id="<?php echo $row['id'] ?>" data-mid="<?php echo $row['matricula_id'] ?>"><i class="fa fa-print"></i> Recibo</button>
                                                <button class="btn btn-sm btn-outline-danger delete_payment" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-trash-alt"></i></button>
                                            </td>
                                        </tr>
                                <?php
                                    endwhile;
                                else :
                                ?>
                                    <tr>
                                        <th class="text-center" colspan="7">No se han registrado pagos todavía.</th>
                                    </tr>
                                <?php endif; ?>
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
    td p { margin: unset; }
</style>

<script>
    $(document).ready(function() {
        $('#payments-table').dataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" }
        })
    })

    $('#new_payment').click(function() {
        uni_modal("Registrar Cobro", "manage_payment.php", "mid-large")
    })

    $('.view_payment').click(function() {
        // Redirigimos a una vista de impresión de recibo
        uni_modal("Recibo de Pago", "view_payment.php?id=" + $(this).attr('data-id'), "mid-large")
    })

    $('.delete_payment').click(function() {
        _conf("¿Deseas eliminar este registro de pago? Esto afectará el balance del estudiante.", "delete_payment", [$(this).attr('data-id')])
    })

    function delete_payment($id) {
        start_load()
        $.ajax({
            url: 'ajax.php?action=delete_payment',
            method: 'POST',
            data: { id: $id },
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Pago eliminado correctamente", 'success')
                    setTimeout(function() { location.reload() }, 1500)
                }
            }
        })
    }
</script>