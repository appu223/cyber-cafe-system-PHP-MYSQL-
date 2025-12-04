<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ccmsaid']==0)) {
  header('location:logout.php');
} else {

// --- START: DATA QUERIES FOR DASHBOARD WIDGETS ---

// 1. Total Sessions: Counts every entry in the user log.
$query_sessions = mysqli_query($con, "SELECT ID FROM tblusers");
$total_sessions = mysqli_num_rows($query_sessions);

// 2. Total Visitors: Assuming each session is a visitor.
// For a unique visitor count, a more complex table structure would be needed.
$total_visitors = $total_sessions;

// 3. Total Time Spent (in Hours)
// This query assumes you have an 'OutTime' column that is updated when a user's status becomes 'Out'.
$query_time = mysqli_query($con, "SELECT SUM(TIMESTAMPDIFF(SECOND, InTime, OutTime)) as total_duration FROM tblusers WHERE Status='Out' AND OutTime IS NOT NULL");
$time_row = mysqli_fetch_assoc($query_time);
$total_seconds = $time_row['total_duration'] ?? 0; // Using null coalescing operator for safety
$total_hours_spent = round($total_seconds / 3600, 2); // Convert seconds to hours

// 4. Currently Active Users: Counts users who are currently inside the cafe.
// This is the same as the "Total New Users (In Cafe)" card below, providing consistency.
$query_active = mysqli_query($con, "SELECT ID FROM tblusers WHERE Status IS NULL OR Status=''");
$currently_active_users = mysqli_num_rows($query_active);

// --- END: DATA QUERIES ---
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    
    <title>vadivalen- Admin-Dashboard</title>
   
    <link rel="apple-touch-icon" href="apple-icon.png">
    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/selectFX/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="vendors/jqvmap/dist/jqvmap.min.css">

    <link rel="stylesheet" href="assets/css/style.css"> 
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Poppins:400,500,600,700' rel='stylesheet' type='text/css'>

    <style>
    /* Your existing CSS styles remain unchanged */
    /* ================================
       FUTURISTIC DARK DASHBOARD THEME (Expert Version)
       ================================ */
    body { font-family: 'Poppins', 'Open Sans', sans-serif; background: #4f5784ff; color: #0e0e0eff; }
    #right-panel { background: #383e5eff; padding: 20px; }
    .card { border-radius: 14px; background: #14172b !important; border: 1px solid #1f2238; box-shadow: 0 4px 15px rgba(0,0,0,0.7); transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1); position: relative; overflow: hidden; margin-bottom: 25px; }
    .card:hover { transform: translateY(-8px); box-shadow: 0 10px 30px rgba(41, 217, 255, 0.2); border-color: #29d9ff; }
    .title { font-size: 1.3rem; font-weight: 600; color: #d6c1c1ff; }
    .top-stat-card { height: 120px; display: flex; flex-direction: column; justify-content: center; padding: 15px 25px; }
    .top-stat-card .value { font-size: 2.5rem; font-weight: 700; color: #f7f7f7; line-height: 1; }
    .top-stat-card .label { font-size: 0.9rem; color: #b5b5b5; text-transform: uppercase; letter-spacing: 0.5px; }
    .active-sessions-card { min-height: 400px; }
    .active-sessions-card .card-header { background: transparent; border-bottom: 1px solid #1f2238; }
    .table-dark-custom { color: #e0e0e0; background-color: #14172b; }
    .table-dark-custom thead th { border-bottom: 1px solid #2a2f4d; color: #29d9ff; font-weight: 600; }
    .table-dark-custom tbody tr:hover { background-color: #1f2238; }
    .elapsed-time { font-weight: 700; color: #1de9b6; }
    canvas { filter: drop-shadow(0px 0px 4px rgba(41,217,255,0.2)); }
    .stat-panel-card { padding: 20px; min-height: 300px; }
    .ccms-card { padding: 20px; text-align: center; }
    .ccms-card .count { font-size: 2.5rem; color: #fff7f7ff; }
    .ccms-card p { color: #b5b5b5; }
    </style>
</head>

<body>
    <?php include_once('includes/sidebar.php');?>
    <div id="right-panel" class="right-panel">
        <?php include_once('includes/header.php');?>
        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Expert Dashboard</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li class="active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content mt-3">
            
            <!-- 1. TOP STATS ROW - NOW DYNAMIC -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="card top-stat-card">
                        <span class="value"><?php echo number_format($total_sessions); ?></span>
                        <span class="label">Total Sessions</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card top-stat-card">
                        <span class="value"><?php echo number_format($total_visitors); ?></span>
                        <span class="label">Total Visitors</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card top-stat-card">
                        <span class="value"><?php echo $total_hours_spent; ?></span>
                        <span class="label">Total Time Spent (Hours)</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card top-stat-card">
                        <span class="value"><?php echo number_format($currently_active_users); ?></span>
                        <span class="label">Currently Active Users</span>
                    </div>
                </div>
            </div>

            <!-- 2. MAIN BODY: REALTIME ACTIVE SESSIONS & BROWSER VIEWS -->
            <div class="row">
                <!-- Realtime Active Sessions (Left - col-lg-8) -->
                <div class="col-lg-8">
                    <div class="card active-sessions-card">
                        <div class="card-header">
                            <h4 class="title"><i class="fa fa-dot-circle-o text-success mr-2"></i> Realtime Active Sessions (Status: In)</h4>
                        </div>
                        <div class="card-body p-0" id="activeSessionsTableContainer">
                            <!-- Content will be loaded and refreshed by AJAX -->
                            <?php include('includes/get_active_sessions_table.php'); // Include initial load ?>
                        </div>
                    </div>
                </div>

                <!-- Views by Browser (Radar Chart) & Statistics (Right - col-lg-4) -->
                <div class="col-lg-4">
                    <!-- Views by Browser Card (Simplified Radar Chart) -->
                    <div class="card stat-panel-card mb-4">
                        <h4 class="title mb-4">Views by browser</h4>
                        <div class="chart-wrapper">
                            <canvas id="browserRadarChart" height="200"></canvas>
                        </div>
                    </div>

                    <!-- Statistics Card -->
                    <div class="card stat-panel-card">
                        <h4 class="title mb-4">Statistics</h4>
                        <div class="stat-item d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #1f2238;">
                            <span class="text-label" style="font-size: 1rem; font-weight: 500; color: #b5b5b5;">Online Visitors</span>
                            <span class="value" style="font-size: 1.8rem; font-weight: 700; color: #f7f7f7;">312</span>
                        </div>
                        <div class="stat-item d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #1f2238;">
                            <span class="text-label" style="font-size: 1rem; font-weight: 500; color: #b5b5b5;">New Visitors</span>
                            <span class="value" style="font-size: 1.8rem; font-weight: 700; color: #f7f7f7;">136</span>
                        </div>
                        <div class="stat-item d-flex justify-content-between align-items-center">
                            <span class="text-label" style="font-size: 1rem; font-weight: 500; color: #b5b5b5;">Average Revenue</span>
                            <div>
                                <span class="value" style="font-size: 1.8rem; font-weight: 700; color: #1de9b6;">3076.25</span>
                                <span class="percentage" style="font-size: 0.8rem; color: #1de9b6; font-weight: 600;">+21%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 3. BOTTOM STATS ROW (CCMS Specific Data) - ALREADY DYNAMIC -->
            <div class="row">
                <a href="view-allusers.php" target="_blank" class="col-sm-6 col-lg-3">
                    <div class="card ccms-card">
                        <?php $query=mysqli_query($con,"Select * from tblusers");
                        $usercounts=mysqli_num_rows($query);
                        ?>
                        <div class="card-body pb-0">
                            <span class="count"><?php echo $usercounts;?></span>
                            <p class="text-light">Total Users Registered</p>
                        </div>
                    </div>
                </a>

                <a href="manage-computer.php" target="_blank" class="col-sm-6 col-lg-3">
                    <div class="card ccms-card">
                        <?php $query1=mysqli_query($con,"Select * from tblcomputers");
                        $totalcomp=mysqli_num_rows($query1);
                        ?>
                        <div class="card-body pb-0">
                            <span class="count"><?php echo $totalcomp;?></span>
                            <p class="text-light">Total Computers</p>
                        </div>
                    </div>
                </a>

                <a href="manage-newusers.php" target="_blank" class="col-sm-6 col-lg-3">
                    <div class="card ccms-card">
                        <?php //This query is the same as $currently_active_users calculated at the top
                        ?>
                        <div class="card-body pb-0">
                            <span class="count"><?php echo $currently_active_users;?></span>
                            <p class="text-light">Total New Users (In Cafe)</p>
                        </div>
                    </div>
                </a>
                
                <a href="manage-olduser.php" target="_blank" class="col-sm-6 col-lg-3">
                    <div class="card ccms-card">
                        <?php $query=mysqli_query($con,"Select * from tblusers where Status='Out'");
                        $outusers=mysqli_num_rows($query);
                        ?>
                        <div class="card-body pb-0">
                            <span class="count"><?php echo $outusers;?></span>
                            <p class="text-light">Old Users (Out from Cafe)</p>
                        </div>
                    </div>
                </a>
            </div>

        </div> <!-- .content -->
    </div><!-- /#right-panel -->

    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>
    
    <script src="vendors/chart.js/dist/Chart.bundle.min.js"></script>
    
    <script>
        (function($) {
            "use strict";

            // --- 1. Realtime Active Sessions Tracker (AJAX) ---
            function updateActiveSessions() {
                $("#activeSessionsTableContainer").load("includes/get_active_sessions_table.php", function(response, status, xhr) {
                    if (status == "error") {
                        console.log("Error loading active sessions: " + xhr.status + " " + xhr.statusText);
                    }
                });
            }
            setInterval(updateActiveSessions, 5000); 

            // --- 2. Views by Browser Radar Chart ---
            var radarCtx = document.getElementById( "browserRadarChart" );
            if(radarCtx) {
                radarCtx.height = 200; 
                var browserRadarChart = new Chart( radarCtx, {
                    type: 'radar',
                    data: {
                        labels: [ 'Firefox', 'Explorer', 'Chrome', 'Safari' ],
                        datasets: [
                            {
                                label: 'Views',
                                data: [ 35, 25, 45, 18 ], 
                                fill: true,
                                backgroundColor: 'rgba(41, 217, 255, 0.2)', 
                                borderColor: 'rgba(41, 217, 255, 1)',
                                pointBackgroundColor: 'rgba(41, 217, 255, 1)',
                                pointBorderColor: '#fff',
                                pointHoverBackgroundColor: '#fff',
                                pointHoverBorderColor: 'rgba(41, 217, 255, 1)'
                            }
                        ]
                    },
                    options: {
                        animation: { duration: 1500, easing: 'easeInOutQuart' },
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: { display: false },
                        elements: { line: { borderWidth: 3 } },
                        scales: {
                            r: {
                                angleLines: { color: '#1f2238' },
                                gridLines: { color: '#1f2238' }, 
                                pointLabels: { color: '#b5b5b5' }, 
                                ticks: { 
                                    backdropColor: '#14172b', 
                                    color: '#b5b5b5', 
                                    max: 50,
                                    min: 0,
                                    stepSize: 10
                                }
                            }
                        }
                    }
                });
            }

        })(jQuery);
    </script>

</body>
</html>
<?php } ?>