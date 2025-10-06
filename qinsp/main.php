<!-- Content Wrapper. Contains page content -->
<?php     
    include('../incld/dbconn.php');
    $dash = new stdClass;
    if(isset($_SESSION['supp_id'])) {
        $lifnr = $_SESSION['supp_id'];
        $rset  = $conn->query("select count(*) as count from veh_data where cstat = 'VP'");
        $item  = json_decode(json_encode($rset->fetch_assoc()));
        $dash->cnt1 = $item->count;
        $rset  = $conn->query("select count(*) as count from veh_data where cstat = 'VA'");
        $item  = json_decode(json_encode($rset->fetch_assoc()));
        $dash->cnt2 = $item->count;
        $rset  = $conn->query("select count(*) as count from veh_data where cstat = 'QA'");
        $item  = json_decode(json_encode($rset->fetch_assoc()));
        $dash->cnt3 = $item->count;
        $rset  = $conn->query("select count(*) as count from veh_data where cstat = 'VR'");
        $item  = json_decode(json_encode($rset->fetch_assoc()));
        $dash->cnt4 = $item->count;
        $conn->close();
    } else {
        $dash->cnt1 = 0;
        $dash->cnt2 = 0;
        $dash->cnt3 = 0;
        $dash->cnt4 = 0;
    }
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Security Gate Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Security Gate</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <?php include('../incld/messages.php'); ?>
            </div>
        </div>
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php echo $dash->cnt1; ?></h3>

                <p>Expected Vehicles </p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="list_pass.php?cstat=VP" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?php echo $dash->cnt2; ?></h3>

                <p>Vehicles for Check-IN</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="list_pass.php?cstat=QA" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?php echo $dash->cnt3; ?></h3>

                <p>Rejected Vehicles</p>
              </div>
              <div class="icon">
                <i class="ion ion-person-add"></i>
              </div>
              <a href="list_pass.php?cstat=QR" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3><?php echo $dash->cnt4; ?></h3>

                <p>Vehicles for Check-Out</p>
              </div>
              <div class="icon">
                <i class="ion ion-pie-graph"></i>
              </div>
              <a href="list_pass.php?cstat=GR" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
        <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>