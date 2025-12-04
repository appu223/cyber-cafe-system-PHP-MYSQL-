<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
// Check if admin is logged in
if (empty($_SESSION['ccmsaid'])) {
  header('location:logout.php');
} else {
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>View User Details</title>
    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/selectFX/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
    
    <!-- Custom CSS for the Session Timer Box -->
    <style>
        .session-timer-box { background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: .25rem; padding: 20px; margin-top: 25px; text-align: center; }
        .session-timer-box h2 { font-size: 1.5rem; font-weight: 600; margin-bottom: 10px; }
        .session-timer-box p { font-size: 0.9rem; color: #6c757d; }
        .session-timer-box #timer { font-size: 2.5rem; font-weight: 700; color: #333; margin: 15px 0; }
        .session-timer-box #bill { font-size: 1.75rem; font-weight: 600; color: #28a745; }
    </style>
</head>
<body>
    <?php include_once('includes/sidebar.php');?>
    <div id="right-panel" class="right-panel">
        <?php include_once('includes/header.php');?>
        <div class="breadcrumbs">
            <div class="col-sm-4"><div class="page-header float-left"><div class="page-title"><h1>View User Details</h1></div></div></div>
            <div class="col-sm-8"><div class="page-header float-right"><div class="page-title"><ol class="breadcrumb text-right"><li><a href="dashboard.php">Dashboard</a></li><li class="active">View Details</li></ol></div></div></div>
        </div>
        <div class="content mt-3">
            <div class="animated fadeIn">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header"><strong class="card-title">User Full Details</strong></div>
                            <div class="card-body">
                                <?php
                                $userID = (int)$_GET['upid'];
                                $ret = mysqli_query($con, "SELECT * FROM tblusers WHERE ID='$userID'");
                                $user = mysqli_fetch_array($ret);
                                
                                if ($user) {
                                ?>
                                <table class="table table-bordered">
                                    <!-- User Details Table -->
                                    <tr><th width="200">Entry ID</th><td><?php echo htmlspecialchars($user['EntryID']); ?></td></tr>
                                    <tr><th>Full Name</th><td><?php echo htmlspecialchars($user['UserName']); ?></td></tr>
                                    <tr><th>Address</th><td><?php echo htmlspecialchars($user['UserAddress']); ?></td></tr>
                                    <tr><th>Mobile Number</th><td><?php echo htmlspecialchars($user['MobileNumber']); ?></td></tr>
                                    <tr><th>Email</th><td><?php echo htmlspecialchars($user['Email']); ?></td></tr>
                                    <tr><th>Status</th>
                                        <td>
                                            <?php 
                                                if($user['Status'] == 'Active') echo '<span class="badge badge-info">Available</span>';
                                                if($user['Status'] == 'In') echo '<span class="badge badge-success">In Session</span>';
                                                if($user['Status'] == 'Pending') echo '<span class="badge badge-warning">Pending Approval</span>';
                                                if($user['Status'] == 'Rejected') echo '<span class="badge badge-danger">Rejected</span>';
                                            ?>
                                        </td>
                                    </tr>
                                    <tr><th>Registration Date</th><td><?php echo htmlspecialchars($user['InTime']); ?></td></tr>
                                </table>

                                <!-- ================================================================= -->
                                <!-- DYNAMIC ACTION SECTION - SHOWS BUTTONS BASED ON USER STATUS       -->
                                <!-- ================================================================= -->

                                <?php // BLOCK 1: If user is PENDING, show APPROVE/REJECT buttons --- ?>
                                <?php if ($user['Status'] == 'Pending'): ?>
                                <div class="text-center mt-4">
                                    <form method="post" action="update-user-status.php" style="display:inline-block; margin-right: 10px;">
                                        <input type="hidden" name="userID" value="<?php echo $user['ID']; ?>">
                                        <button type="submit" name="action" value="approve" class="btn btn-success btn-lg"><i class="fa fa-check"></i> Approve User</button>
                                    </form>
                                    <form method="post" action="update-user-status.php" style="display:inline-block;">
                                        <input type="hidden" name="userID" value="<?php echo $user['ID']; ?>">
                                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-lg"><i class="fa fa-times"></i> Reject User</button>
                                    </form>
                                </div>
                                <?php endif; ?>

                                <?php // BLOCK 2: If user is IN SESSION, show the LIVE TIMER --- ?>
                                <?php if ($user['Status'] == 'In'): ?>
                                <div class="session-timer-box">
                                    <h2>Session Timer</h2>
                                    <p>Start Time: <?php echo htmlspecialchars(date('Y-m-d h:i:s A', strtotime($user['InTime']))); ?></p>
                                    <h3 id="timer">Loading...</h3>
                                    <h4 id="bill">Bill: ₹ 0.00</h4>
                                </div>
                                <div class="text-center mt-3">
                                    <a href="stop-session.php?userid=<?php echo $user['ID']; ?>" class="btn btn-danger btn-lg">Stop Session & Generate Bill</a>
                                </div>
                                <?php endif; ?>

                                <?php // BLOCK 3: If user is AVAILABLE, show the START button --- ?>
                                <?php if ($user['Status'] == 'Active'): ?>
                                <div class="text-center mt-4">
                                    <a href="start-session.php?userid=<?php echo $user['ID']; ?>" class="btn btn-primary btn-lg">Start New Session</a>
                                </div>
                                <?php endif; ?>
                                
                                <?php
                                } else {
                                    echo "<p class='text-danger'>User not found.</p>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- .animated -->
        </div><!-- .content -->
    </div><!-- /#right-panel -->
    
    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>

    <?php // --- JAVASCRIPT: This script will ONLY be added to the page if the user is in a session --- ?>
    <?php if ($user && $user['Status'] == 'In'): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const RATE_PER_HOUR = 50;
        const timerElement = document.getElementById('timer');
        const billElement = document.getElementById('bill');
        const startTime = new Date('<?php echo $user['InTime']; ?>');

        function updateTimer() {
            const now = new Date();
            const elapsedTimeInSeconds = Math.floor((now - startTime) / 1000);
            let hours = Math.floor(elapsedTimeInSeconds / 3600);
            let minutes = Math.floor((elapsedTimeInSeconds % 3600) / 60);
            let seconds = elapsedTimeInSeconds % 60;
            hours = hours < 10 ? '0' + hours : hours;
            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            timerElement.textContent = `${hours}:${minutes}:${seconds}`;
            const costPerSecond = RATE_PER_HOUR / 3600;
            const currentBill = elapsedTimeInSeconds * costPerSecond;
            billElement.textContent = `Bill: ₹ ${currentBill.toFixed(2)}`;
        }
        updateTimer();
        setInterval(updateTimer, 1000);
    });
    </script>
    <?php endif; ?>

</body>
</html>
<?php } ?>