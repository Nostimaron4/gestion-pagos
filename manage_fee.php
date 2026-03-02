<?php include 'db_connect.php' ?>
<?php
if (isset($_GET['id'])) {
    // Consultamos la nueva tabla matriculas
    $qry = $conn->query("SELECT * FROM matriculas where id = {$_GET['id']} ");
    foreach ($qry->fetch_array() as $k => $v) {
        $$k = $v;
    }
}
?>
<div class="container-fluid">
    <form id="manage-fees">
        <div id="msg"></div>
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        
        <div class="form-group">
            <label class="control-label">Estudiante</label>
            <select name="estudiante_id" id="estudiante_id" class="custom-select select2" required>
                <option value=""></option>
                <?php
                $student = $conn->query("SELECT * FROM estudiantes order by nombre asc ");
                while ($row = $student->fetch_assoc()) :
                ?>
                    <option value="<?php echo $row['id'] ?>" <?php echo isset($estudiante_id) && $estudiante_id == $row['id'] ? 'selected' : '' ?>>
                        <?php echo ucwords($row['nombre'].' '.$row['apellido']) ?> | Ced: <?php echo $row['cedula'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label class="control-label">Curso a Inscribir</label>
            <select name="curso_id" id="curso_id" class="custom-select select2" required>
                <option value=""></option>
                <?php
                $courses = $conn->query("SELECT * FROM cursos WHERE estado = 'Activo' order by nombre asc ");
                while ($row = $courses->fetch_assoc()) :
                    // Cálculo de cupos en tiempo real
                    $enrolled = $conn->query("SELECT count(id) as total FROM matriculas WHERE curso_id = ".$row['id'])->fetch_array()['total'];
                    $available = $row['limite_cupos'] - $enrolled;
                    
                    // Solo permitimos seleccionar si hay cupo o si es una edición
                    $disabled = ($available <= 0 && !isset($id)) ? 'disabled' : '';
                ?>
                    <option value="<?php echo $row['id'] ?>" 
                            data-ins="<?php echo $row['costo_inscripcion'] ?>" 
                            data-mes="<?php echo $row['costo_mensualidad'] ?>"
                            data-dur="<?php echo $row['duracion_meses'] ?>"
                            data-cupos="<?php echo $available ?>"
                            <?php echo isset($curso_id) && $curso_id == $row['id'] ? 'selected' : '' ?> 
                            <?php echo $disabled ?>>
                        <?php echo $row['nombre'] ?> (Cupos: <?php echo $available ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="card bg-light mb-3">
            <div class="card-body">
                <h6 class="card-title text-muted">Resumen Financiero del Curso</h6>
                <div class="row">
                    <div class="col-md-6">
                        <small>Inscripción: <b id="lbl_ins">0.00</b></small><br>
                        <small>Mensualidad: <b id="lbl_mes">0.00</b></small>
                    </div>
                    <div class="col-md-6">
                        <small>Duración: <b id="lbl_dur">0</b> meses</small><br>
                        <small>Disponibilidad: <b id="lbl_cupo">0</b> cupos</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="control-label text-primary font-weight-bold">Total a Pagar (Plan Completo)</label>
            <input type="number" step="any" class="form-control form-control-lg text-right" name="total_pagar" value="<?php echo isset($total_pagar) ? $total_pagar : '' ?>" required readonly>
            <small class="text-muted text-info italic">*Incluye inscripción + cuotas mensuales.</small>
        </div>
    </form>
</div>

<script>
    $('.select2').select2({
        placeholder: 'Seleccione una opción',
        width: '100%'
    })

    $('#curso_id').change(function() {
        var opt = $(this).find('option:selected');
        var ins = parseFloat(opt.data('ins')) || 0;
        var mes = parseFloat(opt.data('mes')) || 0;
        var dur = parseInt(opt.data('dur')) || 0;
        var cupos = opt.data('cupos');

        // Mostrar desglose visual
        $('#lbl_ins').text(ins.toLocaleString('en-US', {minimumFractionDigits: 2}));
        $('#lbl_mes').text(mes.toLocaleString('en-US', {minimumFractionDigits: 2}));
        $('#lbl_dur').text(dur);
        $('#lbl_cupo').text(cupos);

        // Calcular el Total General: Inscripción + (Mensualidad * Meses)
        var total_general = ins + (mes * dur);
        $('[name="total_pagar"]').val(total_general.toFixed(2));
        
        if(cupos <= 0 && !$("input[name='id']").val()){
            alert_toast("Este curso no tiene cupos disponibles.", "warning");
        }
    })

    $('#manage-fees').submit(function(e) {
        e.preventDefault()
        start_load()
        $.ajax({
            url: 'ajax.php?action=save_fees',
            method: 'POST',
            data: $(this).serialize(),
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Inscripción procesada con éxito", 'success')
                    setTimeout(function() {
                        location.reload()
                    }, 1000)
                } else if (resp == 2) {
                    $('#msg').html('<div class="alert alert-danger">El estudiante ya está inscrito en este curso.</div>')
                    end_load()
                } else {
                    alert_toast("Ocurrió un error: " + resp, 'danger')
                    end_load()
                }
            }
        })
    })
</script>