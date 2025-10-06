<div class="card ">
        <div class="card-header">
            <?php include('../incld/messages.php'); ?>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            
            <table id="list_pass" class="table table-bordered table-striped">
                <thead>
                    <tr class="bg-primary">
                        <th>QR</th>
                        <th>VP Status</th>
                        <th>VehPass</th>
                        <th>Vehicle No</th>
                        <th>Transporter</th>
                        <th>Driver Name</th>
                        <th>Mobile</th>
                        <th>GatePass</th>
                        <th>Insp Status</th>
                    </tr>
                </thead>
                <tbody>
            <?php 
                if(isset($items)) {
                    foreach($items as $item) { ?>
                        <tr>
                            <td><a href="<?php echo 'qrcd_pass.php?pass_id='.$item->pass_id;?>" target=_blank><i class="fas fa-qrcode"></i></a></td>
                            <td class="<?php echo $item->cscol; ?>"><?php echo $item->ntask;  ?></td>
                            <td><a href="<?php echo 'disp_pass.php?pass_id='.$item->pass_id;?>" ><?php echo $item->pass_id; ?></a></td>
                            <td><?php echo $item->zvehn;  ?></td>
                            <td><?php echo $item->ztnam;  ?></td>
                            <td><?php echo $item->zdnam;  ?></td>
                            <td><?php echo $item->zmbno;  ?></td>
                            <td><?php echo $item->zvpno;  ?></td>
                            <td class="<?php echo $item->vccol; ?>"><?php echo "{$item->zzins} : {$item->idesc}"; ?></td>
                            
                        </tr>
            <?php   }
                } 
            ?>
                </tbody> 
            </table>
        </div>
    </div>
</div>
</div>
<?php
    include('../incld/jslib.php'); ?>
    <script>
        $(function () {
            $("#list_pass").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#dtbl_wrapper .col-md-6:eq(0)');

        });
    </script>
<?php
    include('../incld/footer.php');
?>