<?php
include 'db_connect.php';

// Obtener el ID del pago actual
$pid = isset($_GET['id']) ? $_GET['id'] : 0;

// Consulta maestra: Unimos el pago con la matrícula, el estudiante y el curso
$payment_qry = $conn->query("SELECT p.*, m.total_pagar, s.nombre as sname, s.apellido as slastname, s.cedula, c.nombre as curso_nombre, c.costo_inscripcion, c.costo_mensualidad, c.duracion_meses 
    FROM pagos p 
    INNER JOIN matriculas m ON m.id = p.matricula_id 
    INNER JOIN estudiantes s ON s.id = m.estudiante_id 
    INNER JOIN cursos c ON c.id = m.curso_id 
    WHERE p.id = $pid");

foreach ($payment_qry->fetch_array() as $k => $v) {
    $$k = $v;
}

// Obtener todos los pagos realizados hasta la fecha para esta matrícula
$all_payments = $conn->query("SELECT * FROM pagos WHERE matricula_id = $matricula_id ORDER BY fecha_pago ASC, id ASC");
$pay_history = array();
while ($row = $all_payments->fetch_assoc()) {
    $pay_history[] = $row;
}
?>

<style>
    .flex { display: flex; width: 100%; }
    .w-50 { width: 50%; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    table.wborder { width: 100%; border-collapse: collapse; margin-top: 10px; }
    table.wborder tr, table.wborder td, table.wborder th { border: 1px solid #000; padding: 5px; }
    p { margin: 2px 0; }
    hr { border-top: 1px dashed #000; }
</style>

<div class="container-fluid">
    <h4 class="text-center"><b>RECIBO DE PAGO</b></h4>
    <p class="text-center">Sistema de Gestión de Pagos</p>
    <hr>
    
    <div class="flex">
        <div class="w-50">
            <p>Estudiante: <b><?php echo ucwords($sname . ' ' . $slastname) ?></b></p>
            <p>Cédula: <b><?php echo $cedula ?></b></p>
            <p>Curso: <b><?php echo $curso_nombre ?></b></p>
        </div>
        <div class="w-50 text-right">
            <p>No. Recibo: <b><?php echo str_pad($pid, 6, '0', STR_PAD_LEFT) ?></b></p>
            <p>Fecha: <b><?php echo date("d/m/Y", strtotime($fecha_pago)) ?></b></p>
        </div>
    </div>

    <div style="background: #f4f4f4; padding: 10px; margin: 10px 0; border: 1px solid #ddd;">
        <p><b>DETALLE DEL PAGO ACTUAL:</b></p>
        <p>Monto Recibido: <b style="font-size: 1.2rem;">$ <?php echo number_format($monto, 2) ?></b></p>
        <p>Concepto: <i><?php echo $observaciones ?></i></p>
    </div>

    <hr>
    <p><b>RESUMEN FINANCIERO</b></p>
    <table class="wborder">
        <thead>
            <tr>
                <th>Descripción del Plan</th>
                <th class="text-right">Monto Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Costo de Inscripción</td>
                <td class="text-right"><?php echo number_format($costo_inscripcion, 2) ?></td>
            </tr>
            <tr>
                <td>Mensualidades (<?php echo $duracion_meses ?> meses x <?php echo number_format($costo_mensualidad, 2) ?>)</td>
                <td class="text-right"><?php echo number_format($costo_mensualidad * $duracion_meses, 2) ?></td>
            </tr>
            <tr>
                <th>TOTAL A PAGAR POR EL CURSO</th>
                <th class="text-right">$ <?php echo number_format($total_pagar, 2) ?></th>
            </tr>
        </tbody>
    </table>

    <table class="wborder">
        <thead>
            <tr>
                <th colspan="2">HISTORIAL DE ABONOS</th>
            </tr>
            <tr>
                <th>Fecha</th>
                <th class="text-right">Monto</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_abonado = 0;
            foreach($pay_history as $pay): 
                $total_abonado += $pay['monto'];
            ?>
                <tr>
                    <td><?php echo date("d/m/Y", strtotime($pay['fecha_pago'])) ?></td>
                    <td class="text-right"><?php echo number_format($pay['monto'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th>TOTAL ABONADO A LA FECHA</th>
                <th class="text-right">$ <?php echo number_format($total_abonado, 2) ?></th>
            </tr>
            <tr style="background: #eee;">
                <th>SALDO PENDIENTE</th>
                <th class="text-right" style="color: red;">$ <?php echo number_format($total_pagar - $total_abonado, 2) ?></th>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 50px;" class="text-center">
        <div style="display: inline-block; width: 200px; border-top: 1px solid #000;">
            <p>Firma Autorizada</p>
        </div>
    </div>
</div>