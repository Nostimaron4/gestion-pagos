<?php
include 'db_connect.php';
if (isset($_GET['id'])) {
    // Cambiado a la tabla 'estudiantes'
    $qry = $conn->query("SELECT * FROM estudiantes where id= " . $_GET['id']);
    foreach ($qry->fetch_array() as $k => $val) {
        $$k = $val;
    }
}
?>
<div class="container-fluid">
    <form action="" id="manage-student">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        <div id="msg" class="form-group"></div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="cedula" class="control-label">Cédula</label>
                    <input type="text" class="form-control" name="cedula" value="<?php echo isset($cedula) ? $cedula : '' ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="estado_academico" class="control-label">Estado</label>
                    <select name="estado_academico" class="custom-select">
                        <option value="Activo" <?php echo isset($estado_academico) && $estado_academico == 'Activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="Retirado" <?php echo isset($estado_academico) && $estado_academico == 'Retirado' ? 'selected' : '' ?>>Retirado</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="nombre" class="control-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" value="<?php echo isset($nombre) ? $nombre : '' ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="apellido" class="control-label">Apellido</label>
                    <input type="text" class="form-control" name="apellido" value="<?php echo isset($apellido) ? $apellido : '' ?>" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="telefono" class="control-label">Teléfono / Móvil</label>
                    <input type="text" class="form-control" name="telefono" value="<?php echo isset($telefono) ? $telefono : '' ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="correo" class="control-label">Correo Electrónico</label>
                    <input type="email" class="form-control" name="correo" value="<?php echo isset($correo) ? $correo : '' ?>" required>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    $('#manage-student').submit(function(e) {
        e.preventDefault()
        start_load()
        $('#msg').html('')
        $.ajax({
            url: 'ajax.php?action=save_student',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Datos guardados exitósamente", 'success')
                    setTimeout(function() {
                        location.reload()
                    }, 1000)
                } else if (resp == 2) {
                    $('#msg').html('<div class="alert alert-danger mx-2">La Cédula ya existe actualmente en el sistema.</div>')
                    end_load()
                } else {
                    console.log(resp)
                    alert_toast("Ocurrió un error al guardar los datos", 'error')
                    end_load()
                }
            }
        })
    })
</script>