<?php
include 'db_connect.php';
// Obtenemos el mes seleccionado o, por defecto, el mes actual
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
?>
<div class="container-fluid">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body"> <div class="row justify-content-center pt-4">
                    <label for="" class="mt-2">Filtrar por Mes y Año:</label>
                    <div class="col-sm-3">
                        <input type="month" name="month" id="month" value="<?php echo $month ?>" class="form-control">
                    </div>
                </div>
                <hr>
                <div class="col-md-12">
                    <table class="table table-bordered table-striped" id='report-list'>
                        <thead class="thead-dark"> <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Fecha de Pago</th>
                                <th class="text-center">Recibo No.</th>
                                <th>Cédula</th>
                                <th>Estudiante</th>
                                <th>Curso</th>
                                <th class="text-right">Monto Pagado</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $total = 0;
                            // Nueva consulta adaptada a las tablas: pagos, matriculas, estudiantes, cursos
                            $payments = $conn->query("SELECT p.*, s.nombre as sname, s.apellido as slastname, s.cedula, c.nombre as curso_nombre 
                                                      FROM pagos p 
                                                      INNER JOIN matriculas m ON m.id = p.matricula_id 
                                                      INNER JOIN estudiantes s ON s.id = m.estudiante_id 
                                                      INNER JOIN cursos c ON c.id = m.curso_id 
                                                      WHERE date_format(p.fecha_pago,'%Y-%m') = '$month' 
                                                      ORDER BY p.fecha_pago ASC, p.id ASC");
                            
                            if ($payments->num_rows > 0) :
                                while ($row = $payments->fetch_array()) :
                                    $total += $row['monto'];
                            ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i++ ?></td>
                                        <td class="text-center">
                                            <p><?php echo date("d/m/Y", strtotime($row['fecha_pago'])) ?></p>
                                        </td>
                                        <td class="text-center">
                                            <p><?php echo str_pad($row['id'], 6, '0', STR_PAD_LEFT) ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo $row['cedula'] ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo ucwords($row['sname'] . ' ' . $row['slastname']) ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo $row['curso_nombre'] ?></p>
                                        </td>
                                        <td class="text-right">
                                            <p>$ <?php echo number_format($row['monto'], 2) ?></p>
                                        </td>
                                        <td>
                                            <p><?php echo $row['observaciones'] ?></p>
                                        </td>
                                    </tr>
                                <?php
                                endwhile;
                            else :
                                ?>
                                <tr>
                                    <th class="text-center" colspan="8">No hay pagos registrados en este mes.</th>
                                </tr>
                            <?php
                            endif;
                            ?>
                        </tbody>

                        <tfoot>
                            <tr class="bg-light">
                                <th colspan="6" class="text-right">Total Ingresos del Mes:</th>
                                <th class="text-right text-success" style="font-size: 1.1em;">$ <?php echo number_format($total, 2) ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                    <hr>
                    <div class="col-md-12 mb-4">
                        <center>
                            <button class="btn btn-success col-sm-3 col-md-2" type="button" id="print"><i class="fa fa-print"></i> Imprimir Reporte</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<noscript>
    <style>
        table#report-list {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }
        table#report-list td,
        table#report-list th {
            border: 1px solid #ddd;
            padding: 8px;
        }
        table#report-list th {
            background-color: #f2f2f2;
            text-align: left;
        }
        p {
            margin: unset;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .bg-light {
            background-color: #f8f9fa;
        }
        .text-success {
            color: #28a745;
        }
    </style>
</noscript>

<script>
    // Filtrar por mes
    $('#month').change(function() {
        // Asegúrate de que la variable page corresponda al nombre de este módulo en tu menú (ej: payments_report)
        location.replace('index.php?page=payments_report&month=' + $(this).val())
    })

    // Función de impresión
    $('#print').click(function() {
        var _c = $('#report-list').clone();
        var ns = $('noscript').clone();
        ns.append(_c)
        
        // Formatear el mes en español (opcional, pero se ve mejor)
        var dateObj = new Date('<?php echo $month ?>-01T00:00:00');
        var monthName = dateObj.toLocaleString('es-ES', { month: 'long', year: 'numeric' });
        monthName = monthName.charAt(0).toUpperCase() + monthName.slice(1); // Capitalizar

        var nw = window.open('', '_blank', 'width=900,height=600')
        nw.document.write('<html><head><title>Reporte de Pagos</title></head><body>');
        nw.document.write('<div style="text-align:center; margin-bottom: 20px;">');
        nw.document.write('<h2>REPORTE DE INGRESOS</h2>');
        nw.document.write('<p><b>Correspondiente a: ' + monthName + '</b></p>');
        nw.document.write('</div>');
        nw.document.write(ns.html())
        nw.document.write('</body></html>');
        nw.document.close()
        nw.print()
        setTimeout(() => {
            nw.close()
        }, 500);
    })
</script>