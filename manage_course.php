<?php
include 'db_connect.php';
if (isset($_GET['id'])) {
    // Consultamos la nueva tabla 'cursos'
    $qry = $conn->query("SELECT * FROM cursos where id= " . $_GET['id']);
    foreach ($qry->fetch_array() as $k => $val) {
        $$k = $val;
    }
}
?>
<div class="container-fluid">
    <form action="" id="manage-course">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        <div id="msg" class="form-group"></div>
        
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="control-label">Nombre del Curso</label>
                    <input type="text" class="form-control" name="nombre" value="<?php echo isset($nombre) ? $nombre : '' ?>" required>
                </div>
                <div class="form-group">
                    <label class="control-label">Descripción Breve</label>
                    <textarea name="descripcion" cols="30" rows="2" class="form-control" required><?php echo isset($descripcion) ? $descripcion : '' ?></textarea>
                </div>
            </div>
        </div>

        <hr>
        <h5><b>Configuración de Cupos y Tiempo</b></h5>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">Límite de Cupos</label>
                    <input type="number" class="form-control text-right" name="limite_cupos" value="<?php echo isset($limite_cupos) ? $limite_cupos : '' ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">Duración (Meses)</label>
                    <input type="number" class="form-control text-right" name="duracion_meses" value="<?php echo isset($duracion_meses) ? $duracion_meses : '' ?>" required>
                    <small class="text-muted">Esto generará automáticamente el número de cuotas.</small>
                </div>
            </div>
        </div>

        <hr>
        <h5><b>Estructura de Costos</b></h5>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">Costo de Inscripción</label>
                    <input type="number" step="any" class="form-control text-right" name="costo_inscripcion" value="<?php echo isset($costo_inscripcion) ? $costo_inscripcion : '' ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">Costo de Mensualidad</label>
                    <input type="number" step="any" class="form-control text-right" name="costo_mensualidad" value="<?php echo isset($costo_mensualidad) ? $costo_mensualidad : '' ?>" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">Estado del Curso</label>
                    <select name="estado" class="custom-select">
                        <option value="Activo" <?php echo isset($estado) && $estado == 'Activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="Inactivo" <?php echo isset($estado) && $estado == 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    $('#manage-course').submit(function(e) {
        e.preventDefault()
        start_load()
        $('#msg').html('')
        
        $.ajax({
            url: 'ajax.php?action=save_course',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Curso guardado con éxito.", 'success')
                    setTimeout(function() {
                        location.reload()
                    }, 1000)
                } else if (resp == 2) {
                    $('#msg').html('<div class="alert alert-danger">Ese nombre de curso ya está registrado.</div>')
                    end_load()
                } else {
                    alert_toast("Error al guardar los datos: " + resp, 'error')
                    end_load()
                }
            }
        })
    })
</script>