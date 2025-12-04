<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ccmsaid']==0)) {
  header('location:logout.php');
} else{

if(isset($_POST['download_xls']))
{
    $fdate=$_POST['fromdate'];
    $tdate=$_POST['todate'];

    header("Content-Type: application/xls");    
    header("Content-Disposition: attachment; filename=report-{$fdate}-to-{$tdate}.xls");  
    header("Pragma: no-cache"); 
    header("Expires: 0");

    $ret=mysqli_query($con,"select * from tblusers where date(InTime) between '$fdate' and '$tdate'");

    echo '<table border="1">';
    echo '<tr>';
    echo '<th>S.NO</th>';
    echo '<th>Entry ID</th>';
    echo '<th>Full Name</th>';
    echo '<th>In Time</th>';
    echo '</tr>';
    $cnt=1;
    while ($row=mysqli_fetch_array($ret)) {
        echo '<tr>';
        echo '<td>'.$cnt.'</td>';
        echo '<td>'.$row['EntryID'].'</td>';
        echo '<td>'.$row['UserName'].'</td>';
        echo '<td>'.$row['InTime'].'</td>';
        echo '</tr>';
        $cnt++;
    }
    echo '</table>';
    exit;
}

?>

<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Reports</title>

    <link rel="apple-touch-icon" href="apple-icon.png">

    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/selectFX/css/cs-skin-elastic.css">

    <link rel="stylesheet" href="assets/css/style.css">

    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>

    <style>
        /* Print-specific styles */
        @media print {
            body * {
                visibility: hidden;
            }
            #printableArea, #printableArea * {
                visibility: visible;
            }
            #printableArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            table, th, td {
                border: 1px solid #999;
            }
            th, td {
                padding: 8px;
                text-align: left;
            }
        }
    </style>
</head>

<body>
    <!-- Left Panel -->
    <?php include_once('includes/sidebar.php');?>

    <div id="right-panel" class="right-panel">

        <!-- Header-->
        <?php include_once('includes/header.php');?>

        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>B/w Dates Report Details</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="bwdates-report-ds.php">Between Dates Reports</a></li>
                            <li class="active">B/w Dates Report Details</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content mt-3">
            <div class="animated fadeIn">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card" id="printableArea">
                            <div class="card-header">
                                <strong class="card-title">Report Details</strong>
                            </div>
                            <div class="card-body">
                                <?php
                                $fdate=$_POST['fromdate'];
                                $tdate=$_POST['todate'];
                                ?>
                                <h5 align="center" style="color:blue">Report from <?php echo $fdate?> to <?php echo $tdate?></h5>
                                <hr />

                                <!-- Print and Download Buttons -->
                                <div class="text-center no-print mb-3">
                                    <button class="btn btn-success btn-sm" onclick="printReport()">
                                        <i class="fa fa-print"></i> Print Report
                                    </button>
                                    <form method="post" style="display: inline;">
                                        <input type="hidden" name="fromdate" value="<?php echo $fdate; ?>">
                                        <input type="hidden" name="todate" value="<?php echo $tdate; ?>">
                                        <button type="submit" name="download_xls" class="btn btn-primary btn-sm">
                                            <i class="fa fa-download"></i> Download as XLS
                                        </button>
                                    </form>
                                </div>

                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>S.NO</th>
                                            <th>Entry ID</th>
                                            <th>Full Name</th> 
                                            <th>In Time</th>   
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $ret=mysqli_query($con,"select * from tblusers where date(InTime) between '$fdate' and '$tdate'");
                                    $cnt=1;
                                    while ($row=mysqli_fetch_array($ret)) {
                                    ?>
                                        <tr>
                                            <td><?php echo $cnt;?></td>
                                            <td><?php echo $row['EntryID'];?></td>
                                            <td><?php echo $row['UserName'];?></td>
                                            <td><?php echo $row['InTime'];?></td>
                                            <td><a href="view-user-detail.php?upid=<?php echo $row['ID'];?>" class="btn btn-primary btn-sm">View</a></td>
                                        </tr>
                                    <?php 
                                    $cnt++;
                                    }?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div><!-- .animated -->
        </div><!-- .content -->

    </div><!-- /#right-panel -->

    <!-- Scripts -->
    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
        function printReport() {
            window.print();
        }
    </script>

</body>
</html>
<?php }  ?>