<?php
    require '../incld/verify.php';
    require '../assoc/check_auth.php';
    require '../incld/autoload.php';
    $sess = json_decode(json_encode($_SESSION));
    $rqst = json_decode(json_encode($_GET));
    $util = new Model\Util();
   
    $query = "select * from assets where asset_id = 1";
    $param = array();//$rqst->staff_id);
    $asset = $util->execQuery($query,$param,1);
    
    
    include('../incld/header.php');
?>        
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4">
            </div>
            <div class="col-md-4">
                <div class="card card-primary">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-sm-8">
                                <h3 class="card-title">Asset Details</h3>
                            </div>
                        </div>
                    </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <?php include('../incld/messages.php'); ?>
                        </div>
                    </div>
                    <table width="100%" class="table table-bordered table-striped">
                        <tr>
                            <td style="width:30%;"><?php echo $asset->asset_no ; ?></td>
                            <td style="width:30%;" colspan="3"><?php echo $asset->asset_name ; ?></td>
                            
                        </tr>
                    </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
    include('../incld/jslib.php');
    // include('../incld/footer.php');
?>
