<?php
session_start();
include('includes/dbconnection.php');
if (empty($_SESSION['ccmsaid'])) {
    header('location:logout.php');
    exit();
}
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Session History</title>
    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
<?php include_once('includes/sidebar.php'); ?>
<div id="right-panel" class="right-panel">
    <?php include_once('includes/header.php'); ?>

    <div class="breadcrumbs no-print">
        <div class="col-sm-12">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>Session History</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content mt-3">
        <div class="animated fadeIn">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-header no-print"><strong class="card-title">Completed Sessions</strong></div>
                        <div class="card-body">
                            <!-- Filter Form -->
                            <form method="GET" action="" class="form-inline mb-3 no-print">
                                <div class="form-group mr-2">
                                    <label for="computer_filter" class="mr-2">Filter by Computer:</label>
                                    <select name="computer_filter" id="computer_filter" class="form-control">
                                        <option value="">All Computers</option>
                                        <?php
                                        $computer_query = mysqli_query($con, "SELECT ID, ComputerName, ComputerLocation FROM tblcomputers ORDER BY ComputerName");
                                        while ($comp_row = mysqli_fetch_array($computer_query)) {
                                            $selected = (isset($_GET['computer_filter']) && $_GET['computer_filter'] == $comp_row['ID']) ? 'selected' : '';
                                            echo "<option value='" . htmlentities($comp_row['ID']) . "' " . $selected . ">" . htmlentities($comp_row['ComputerName']) . " (" . htmlentities($comp_row['ComputerLocation']) . ")</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary mr-2">Apply Filter</button>
                                <button type="button" class="btn btn-success" onclick="window.print();">Print Filtered</button>
                                <a href="session-history.php" class="btn btn-secondary ml-2">Clear Filter</a>
                            </form>
                            <!-- End Filter Form -->

                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Computer</th>
                                        <th>In Time</th>
                                        <th>Out Time</th>
                                        <th>Duration</th>
                                        <th>Fees</th>
                                        <th>Remark</th>
                                        <th class="no-print">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
<?php
$computerFilter = '';
if (isset($_GET['computer_filter']) && $_GET['computer_filter'] != '') {
    $computerFilter = " AND tblcomputers.ID = " . mysqli_real_escape_string($con, $_GET['computer_filter']);
}

$ret = mysqli_query($con, "
    SELECT tblusers.*, tblcomputers.ComputerName, tblcomputers.ComputerLocation
    FROM tblusers
    LEFT JOIN tblcomputers ON tblusers.ComputerName = tblcomputers.ID
    WHERE tblusers.OutTime IS NOT NULL
    " . $computerFilter . "
    ORDER BY tblusers.OutTime DESC
");

$cnt = 1;
while ($row = mysqli_fetch_array($ret)) {
    $inTime = new DateTime($row['InTime']);
    $outTime = new DateTime($row['OutTime']);
    $duration = $outTime->diff($inTime);
    $durationStr = $duration->format('%h hours %i minutes %s seconds'); // Added seconds for more precision
?>
    <tr>
        <td><?php echo $cnt; ?></td>
        <td><?php echo htmlentities($row['UserName']); ?></td>
        <td><?php echo htmlentities($row['ComputerName'])." (".htmlentities($row['ComputerLocation']).")"; ?></td>
        <td><?php echo htmlentities($row['InTime']); ?></td>
        <td><?php echo htmlentities($row['OutTime']); ?></td>
        <td><?php echo $durationStr; ?></td>
        <td><?php echo number_format($row['Fees'],2); ?></td>
        <td><?php echo htmlentities($row['Remark']); ?></td>
        <td class="no-print">
            <a href="session-details-viewer.php?sid=<?php echo $row['ID']; ?>" class="btn btn-info btn-sm">
                <i class="fa fa-eye"></i> View & Print
            </a>
        </td>
    </tr>
<?php
$cnt++;
}
?>
                                </tbody>
                            </table>
                        </div>
                    </div><!-- card -->

                </div>
            </div><!-- row -->
        </div>
    </div>
</div><!-- right-panel -->

<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>