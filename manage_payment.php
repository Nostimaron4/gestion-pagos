<?php include 'db_connect.php' ?>
<?php
if (isset($_GET['id'])) {
    $qry = $conn->query("SELECT * FROM pagos where id = {$_GET['id']} ");
    foreach ($qry->fetch_array() as $k => $v) {
        $$k = $v;
    }
}
?>
<div class="container-fluid">
    <form id="manage-payment">
        <div id="msg"></div>
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        
        <div class="form-group">
            <label for="" class="control-label">Estudiante / Curso</label>
            <select name="matricula_id" id="matricula_id" class="custom-select input-sm select2" required>
                <option value=""></option>
                <?php
                // Buscamos matriculas activas uniendo con estudiantes y cursos
                $enrollments = $conn->query("SELECT m.id, m.total_pagar, s.nombre, s.apellido, c.nombre as curso 
                                            FROM matriculas m 
                                            inner join estudiantes s on s.id = m.estudiante_id 
                                            inner join cursos c on c.id = m.curso_id 
                                            order by s.nombre asc ");
                while ($row = $enrollments->fetch_assoc()) :
                    // Calculamos el pagado acumulado (excluyendo el pago actual si estamos editando)
                    $paid = $conn->query("SELECT sum(monto) as paid FROM pagos where matricula_id=" . $row['id'] . (isset($id) ? " and id != $id " : ''));
                    $paid_amount = $paid->num_rows > 0 ? $paid->fetch_array()['paid'] : 0;
                    $balance = $row['total_pagar'] - $paid_amount;
                ?>
                    <option value="<?php echo $row['id'] ?>" 
                            data-balance="<?php echo $balance ?>" 
                            <?php echo isset($matricula_id) && $matricula_id == $row['id'] ? 'selected' : '' ?>>
                        <?php echo ucwords($row['nombre'].' '.$row['apellido']) ?> | Curso: <?php echo $row['curso'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="" class="control-label">Saldo Pendiente</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">$</span>
                        </div>
                        <input type="text" class="form-control text-right" id="balance" value="0.00" readonly>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="" class="control-label">Monto a Pagar</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">$</span>
                        </div>
                        <input type="number" step="any" class="form-control text-right" name="monto" value="<?php echo isset($monto) ? $monto : '' ?>" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="" class="control-label">Referencia / Observaciones</label>
            <textarea name="observaciones" cols="30" rows="3" class="form-control" placeholder="Ej: Pago mensualidad de Marzo - Efectivo" required><?php echo isset($observaciones) ? $observaciones : '' ?></textarea>
        </div>
    </form>
</div>

<script>
    $('.select2').select2({
        placeholder: 'Busque estudiante o curso',
        width: '100%'
    })

    // Al cambiar la matrícula, actualizamos el saldo pendiente mostrado
    $('#matricula_id').change(function() {
        var balance = $('#matricula_id option[value="' + $(this).val() + '"]').attr('data-balance')
        if(balance){
            $('#balance').val(parseFloat(balance).toLocaleString('en-US', {
                fixedFractionDigits: 2
            }))
        }
    })

    // Si estamos editando, disparar el cambio para mostrar el balance inicial
    if('<?php echo isset($id) ?>' == 1){
        $('#matricula_id').trigger('change')
    }

    $('#manage-payment').submit(function(e) {
        e.preventDefault()
        start_load()
        
        // Validación básica: no pagar más de lo que se debe
        var current_balance = parseFloat($('#matricula_id option:selected').attr('data-balance'));
        var paying = parseFloat($('[name="monto"]').val());
        
        if(paying > current_balance && '<?php echo !isset($id) ?>'){
             if(!confirm("El monto ingresado es mayor al saldo pendiente. ¿Desea continuar?")){
                 end_load();
                 return false;
             }
        }

        $.ajax({
            url: 'ajax.php?action=save_payment',
            method: 'POST',
            data: $(this).serialize(),
            success: function(resp) {
                if (resp) {
                    resp = JSON.parse(resp)
                    if (resp.status == 1) {
                        alert_toast("Pago registrado con éxito.", 'success')
                        setTimeout(function() {
                            // Abrir recibo
                            var nw = window.open('receipt.php?id=' + resp.id, "_blank", "width=900,height=600")
                            setTimeout(function() {
                                nw.print()
                                setTimeout(function() {
                                    nw.close()
                                    location.reload()
                                }, 500)
                            }, 500)
                        }, 500)
                    }
                }
            }
        })
    })
</script>