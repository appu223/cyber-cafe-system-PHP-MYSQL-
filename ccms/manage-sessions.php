<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (empty($_SESSION['ccmsaid'])) {
  header('location:logout.php');
} else {
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Manage User Sessions</title>
    <!-- (Include all your usual CSS links here) -->
    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
</head>
<body>
    <?php include_once('includes/sidebar.php');?>
    <div id="right-panel" class="right-panel">
        <?php include_once('includes/header.php');?>
        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Manage All User Sessions</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="content mt-3">
            <div class="animated fadeIn">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header"><strong class="card-title">All Available and Active Users</strong></div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                          <th>S.No</th>
                                          <th>Full Name</th>
                                          <th>Email</th>
                                          <th>Current Status</th>
                                          <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    // =================================================================
                                    // THIS IS THE CORRECTED AND UNIFIED SQL QUERY
                                    // It selects ALL users who are either available ('Active') or already in a session ('In').
                                    // This works for both new and old users.
                                    $ret = mysqli_query($con, "SELECT * FROM tblusers WHERE Status='Active' OR Status='In'");
                                    // =================================================================
                                    
                                    $cnt = 1;
                                    if(mysqli_num_rows($ret) > 0) {
                                        while ($row = mysqli_fetch_array($ret)) {
                                    ?>
                                        <tr>
                                          <td><?php echo $cnt;?></td>
                                          <td><?php echo htmlspecialchars($row['UserName']);?></td>
                                          <td><?php echo htmlspecialchars($row['Email']);?></td>
                                          <td>
                                            <?php 
                                            if($row['Status'] == 'In'){
                                                echo '<span class="badge badge-success">In Session</span>';
                                            } else {
                                                echo '<span class="badge badge-info">Available</span>';
                                            }
                                            ?>
                                          </td>
                                          <td>
                                            <?php if($row['Status'] == 'Active'): ?>
                                                <!-- If user is 'Active' (Available), show Start Session button -->
                                                <a href="start-session.php?userid=<?php echo $row['ID'];?>" class="btn btn-primary btn-sm">Start Session</a>
                                            <?php elseif($row['Status'] == 'In'): ?>
                                                <!-- If user is 'In', show Stop Session button -->
                                                <a href="stop-session.php?userid=<?php echo $row['ID'];?>" class="btn btn-danger btn-sm">Stop Session & Bill</a>
                                            <?php endif; ?>
                                          </td>
                                        </tr>
                                    <?php 
                                        $cnt = $cnt + 1;
                                        }
                                    } else { ?>
                                        <tr>
                                            <td colspan="5" style="text-align:center; color:red;">No users are currently available or in a session.</td>
                                        </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- (Include all your usual JS script tags here) -->
    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
<?php } ?>