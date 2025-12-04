<?php
session_start();
include('includes/dbconnection.php');
if (empty($_SESSION['ccmsaid'])) {
  header('location:logout.php');
  exit();
}

// Get UserID from URL and fetch their details
$userID = (int)$_GET['sid']; // use 'sid' from session-history.php link
$query = mysqli_query($con, "SELECT tblusers.*, tblcomputers.ComputerName as CompName, tblcomputers.ComputerLocation as CompLoc FROM tblusers LEFT JOIN tblcomputers ON tblusers.ComputerName=tblcomputers.ID WHERE tblusers.ID='$userID'");
$session = mysqli_fetch_array($query);

if (!$session) {
    echo "<script>alert('Session not found'); window.location.href='session-history.php';</script>";
    exit();
}

// Calculate duration
$inTime = new DateTime($session['InTime']);
$outTime = new DateTime($session['OutTime']);
$duration = $outTime->diff($inTime);
$hours = $duration->h + ($duration->days * 24);
$minutes = $duration->i;
$totalMinutes = ($hours * 60) + $minutes;
?>

<!doctype html>
<html>
<head>
    <title>Session Details </title>
    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .print-btn { margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include_once('includes/sidebar.php');?>
    <div id="right-panel" class="right-panel">
        <?php include_once('includes/header.php');?>
        <div class="content mt-3">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-header">
                        <strong>Session Details for <?php echo $session['UserName']; ?></strong>
                        <button class="btn btn-primary btn-sm float-right print-btn" onclick="window.print();">
                            <i class="fa fa-print"></i> Print
                        </button>
                    </div>
                    <div class="card-body card-block">
                        <table class="table table-bordered">
                            <tr><th>User:</th><td><?php echo $session['UserName']; ?></td></tr>
                            <tr><th>Computer:</th><td><?php echo $session['CompName'] . " (" . $session['CompLoc'] . ")"; ?></td></tr>
                            <tr><th>In Time:</th><td><?php echo $session['InTime']; ?></td></tr>
                            <tr><th>Out Time:</th><td><?php echo $session['OutTime']; ?></td></tr>
                            <tr><th>Duration:</th><td><?php echo $duration->format('%h hours, %i minutes'); ?></td></tr>
                            <tr><th>Fees:</th><td><?php echo number_format($session['Fees'],2); ?></td></tr>
                            <tr><th>Remark:</th><td><?php echo htmlentities($session['Remark']); ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
