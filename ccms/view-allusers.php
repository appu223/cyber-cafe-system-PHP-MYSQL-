<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// ✅ Check if admin is logged in
if (strlen($_SESSION['ccmsaid']) == 0) {
    header('location:logout.php');
    exit();
}

// ✅ Handle user deletion securely
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $uid = intval($_GET['id']);

    $stmt = $con->prepare("DELETE FROM tblusers WHERE ID = ?");
    $stmt->bind_param("i", $uid);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "User deleted successfully!";
    } else {
        $_SESSION['msg'] = "Error! Could not delete user.";
    }
    $stmt->close();

    // Redirect back to the same module page without GET parameters
    header("Location: view-allusers.php");
    exit();
}
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Manage Users</title>
    <link rel="apple-touch-icon" href="apple-icon.png">
    <link rel="shortcut icon" href="favicon.ico">

    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/selectFX/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
    
    <!-- Modernizr and other scripts can be here -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>

    <style>
        :root {
            --primary-color: #4A90E2;
            --primary-dark: #357ABD;
            --secondary-color: #50E3C2;
            --accent-color: #FF7043;
            --bg-light: #F4F7F6;
            --bg-dark: #2C3E50;
            --text-dark: #2F3640;
            --text-light: #ECF0F1;
            --card-bg: #FFFFFF;
            --shadow-light: rgba(0, 0, 0, 0.08);
            --shadow-medium: rgba(0, 0, 0, 0.15);
            --border-radius-lg: 15px;
            --border-radius-md: 10px;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .card {
            border-radius: var(--border-radius-lg);
            box-shadow: 0 8px 25px var(--shadow-light);
            transition: all 0.3s ease;
            border: none;
        }
        .card:hover {
            box-shadow: 0 12px 30px var(--shadow-medium);
        }

        .card-header {
            background-color: var(--primary-color);
            color: var(--text-light);
            border-top-left-radius: var(--border-radius-lg);
            border-top-right-radius: var(--border-radius-lg);
            padding: 20px;
            font-size: 1.2em;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-header .fa {
            font-size: 1.2em;
        }


        .table th, .table td {
            vertical-align: middle;
            font-size: 0.95em;
            padding: 12px 15px;
        }
        .table thead th {
            background-color: #e9ecef;
            color: var(--text-dark);
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .table tbody tr:hover {
            background-color: #e2f7ff;
        }

        .action-btns a {
            padding: 8px 12px;
            border-radius: var(--border-radius-md);
            text-decoration: none;
            font-weight: 500;
            margin-right: 5px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }

        .view-btn {
            background-color: var(--primary-color);
            color: var(--text-light);
        }
        .view-btn:hover {
            background-color: var(--primary-dark);
            color: var(--text-light);
        }

        .delete-btn {
            background-color: #dc3545; /* Bootstrap danger red */
            color: var(--text-light);
        }
        .delete-btn:hover {
            background-color: #c82333;
            color: var(--text-light);
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
            padding: 15px;
            border-radius: var(--border-radius-md);
            margin-bottom: 20px;
        }
        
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
                        <h1><i class="fa fa-users"></i> Manage Users</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li class="active">Manage Users</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content mt-3">
            <div class="animated fadeIn">
                <?php if(isset($_SESSION['msg'])) { ?>
                    <div class="alert alert-success mt-3">
                        <i class="fa fa-check-circle"></i> <?php echo $_SESSION['msg']; ?>
                        <?php unset($_SESSION['msg']); ?>
                    </div>
                <?php } ?>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <i class="fa fa-list"></i> <strong class="card-title">All Users List</strong>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>S.NO</th>
                                                <th>EntryID</th>
                                                <th>Full Name</th>
                                                <th>In Time</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $ret = mysqli_query($con, "SELECT * FROM tblusers ORDER BY InTime DESC");
                                        $cnt = 1;
                                        if (mysqli_num_rows($ret) > 0) {
                                            while ($row = mysqli_fetch_array($ret)) {
                                        ?>
                                            <tr>
                                                <td><?php echo $cnt; ?></td>
                                                <td><?php echo htmlspecialchars($row['EntryID']); ?></td>
                                                <td><?php echo htmlspecialchars($row['UserName']); ?></td>
                                                <td><?php echo htmlspecialchars($row['InTime']); ?></td>
                                                <td class="action-btns">
                                                    <a href="view-user-detail.php?upid=<?php echo $row['ID']; ?>" class="view-btn" title="View Details">
                                                        <i class="fa fa-eye"></i> View
                                                    </a>
                                                    <a href="view-allusers.php?action=delete&id=<?php echo $row['ID']; ?>" 
                                                       class="delete-btn" 
                                                       onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');"
                                                       title="Delete User">
                                                       <i class="fa fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php 
                                        $cnt++;
                                            }
                                        } else {
                                            echo '<tr><td colspan="5" class="text-center">No users found.</td></tr>';
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>