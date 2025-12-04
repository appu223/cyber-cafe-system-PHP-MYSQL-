<?php
session_start();
include('includes/dbconnection.php');

// Check if admin is logged in
if (empty($_SESSION['ccmsaid'])) {
    header('location:logout.php');
    exit();
}

// Fetch admin name for navbar
$adminid = $_SESSION['ccmsaid'];
$ret = mysqli_query($con, "SELECT AdminName FROM tbladmin WHERE ID='$adminid'");
$row = mysqli_fetch_array($ret);
$name = $row['AdminName'];

// Handle feedback status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] == 'review') {
        mysqli_query($con, "UPDATE tblfeedback SET Status='Reviewed' WHERE ID='$id'");
        header("Location: Afeedback.php");
        exit();
    } elseif ($_GET['action'] == 'delete') {
        mysqli_query($con, "DELETE FROM tblfeedback WHERE ID='$id'");
        header("Location: Afeedback.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - User Feedbacks</title>
<link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: #f0f3ff;
}
h2 { margin-top: 90px; } /* space below fixed nav */

/* Table Styling */
table th, table td { text-align:center; vertical-align:middle; }
.review-btn {
    background:#28a745; color:#fff; border:none; padding:5px 10px;
    border-radius:5px; text-decoration:none; margin-right:5px;
}
.review-btn:hover { background:#218838; color:#fff; }
.delete-btn {
    background:#dc3545; color:#fff; border:none; padding:5px 10px;
    border-radius:5px; text-decoration:none;
}
.delete-btn:hover { background:#c82333; color:#fff; }
</style>
</head>
<body>

<!-- TOP NAVIGATION BAR -->
<nav style="width:100%; background:#1a1a2e; color:#fff; display:flex; align-items:center; justify-content:space-between; padding:12px 20px; position:fixed; top:0; left:0; z-index:1000; font-family:Arial, sans-serif; box-shadow:0 2px 6px rgba(0,0,0,0.3); flex-wrap:wrap;">

    <!-- BRAND -->
    <a href="dashboard.php" style="color:#fff; font-size:20px; font-weight:bold; text-decoration:none;">
        SIS TECH <?php echo $name; ?>
    </a>

    <!-- Mobile Menu Toggle -->
    <button id="menuToggle" style="background:none; border:none; color:#fff; font-size:22px; cursor:pointer; display:none;">
        ☰
    </button>

    <!-- NAV LINKS -->
    <ul id="navMenu" style="list-style:none; margin:0; padding:0; display:flex; gap:20px; align-items:center; flex-wrap:wrap;">

        <li><a href="dashboard.php" style="color:#fff; text-decoration:none; padding:8px 12px; border-radius:6px; display:block;"><i class="fa fa-dashboard"></i> Dashboard</a></li>

        <!-- Computer Dropdown -->
        <li class="dropdown" style="position:relative;">
            <a href="#" class="drop-btn" style="color:#fff; text-decoration:none; padding:8px 12px; border-radius:6px; display:block;"><i class="fa fa-tasks"></i> Computer ▾</a>
            <ul class="dropdown-menu" style="position:absolute; top:40px; left:0; background:#16213e; list-style:none; padding:10px; margin:0; display:none; min-width:180px; border-radius:6px;">
                <li><a href="add-computer.php" style="color:#fff; display:block; padding:6px; text-decoration:none;">➕ Add Computer</a></li>
                <li><a href="manage-computer.php" style="color:#fff; display:block; padding:6px; text-decoration:none;">⚙ Manage Computer</a></li>
            </ul>
        </li>

        <!-- Users Dropdown -->
        <li class="dropdown" style="position:relative;">
            <a href="#" class="drop-btn" style="color:#fff; text-decoration:none; padding:8px 12px; border-radius:6px; display:block;"><i class="fa fa-user"></i> Users ▾</a>
            <ul class="dropdown-menu" style="position:absolute; top:40px; left:0; background:#16213e; list-style:none; padding:10px; margin:0; display:none; min-width:200px; border-radius:6px;">
                <li><a href="add-users.php" style="color:#fff; display:block; padding:6px; text-decoration:none;">➕ Add User</a></li>
                <li><a href="manage-newusers.php" style="color:#fff; display:block; padding:6px; text-decoration:none;">🆕 Manage New Users</a></li>
                <li><a href="manage-olduser.php" style="color:#fff; display:block; padding:6px; text-decoration:none;">👥 View Old Users</a></li>
                <li><a href="view-allusers.php" style="color:#fff; display:block; padding:6px; text-decoration:none;">📋 All Users</a></li>
                <li><a href="user-filedownload-request.php" style="color:#fff; display:block; padding:6px; text-decoration:none;">📂 User Request</a></li>
                <li><a href="Afeedback.php" style="background:#0f3460; color:#fff; display:block; padding:6px; border-radius:4px; text-decoration:none;">💬 User Feedback</a></li>
            </ul>
        </li>

        <li><a href="search.php" style="color:#fff; text-decoration:none; padding:8px 12px; border-radius:6px; display:block;"><i class="fa fa-search"></i> Search</a></li>

        <!-- Reports Dropdown -->
        <li class="dropdown" style="position:relative;">
            <a href="#" class="drop-btn" style="color:#fff; text-decoration:none; padding:8px 12px; border-radius:6px; display:block;"><i class="fa fa-bar-chart"></i> Reports ▾</a>
            <ul class="dropdown-menu" style="position:absolute; top:40px; left:0; background:#16213e; list-style:none; padding:10px; margin:0; display:none; min-width:200px; border-radius:6px;">
                <li><a href="session-history.php" style="color:#fff; display:block; padding:6px; text-decoration:none;">📊 Billing History</a></li>
                <li><a href="bwdates-report-ds.php" style="color:#fff; display:block; padding:6px; text-decoration:none;">📅 Between Dates Report</a></li>
            </ul>
        </li>
    </ul>
</nav>

<!-- Page Content -->
<div class="container">
    <h2>User Feedbacks</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>User Name</th>
                <th>Feedback</th>
                <th>Submitted On</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $query = mysqli_query($con, "SELECT f.ID, u.UserName, f.Feedback, f.SubmitDate, f.Status 
                                     FROM tblfeedback f
                                     JOIN tblusers u ON f.UserID=u.ID
                                     ORDER BY f.SubmitDate DESC");
        $cnt = 1;
        while ($row = mysqli_fetch_array($query)) {
            echo "<tr>";
            echo "<td>{$cnt}</td>";
            echo "<td>".htmlspecialchars($row['UserName'])."</td>";
            echo "<td>".htmlspecialchars($row['Feedback'])."</td>";
            echo "<td>".htmlspecialchars($row['SubmitDate'])."</td>";
            echo "<td>".htmlspecialchars($row['Status'])."</td>";
            echo "<td>";
            if ($row['Status']=='Pending') {
                echo "<a href='Afeedback.php?action=review&id={$row['ID']}' class='review-btn'>Mark as Reviewed</a>";
            }
            echo "<a href='Afeedback.php?action=delete&id={$row['ID']}' class='delete-btn' onclick=\"return confirm('Are you sure?');\">Delete</a>";
            echo "</td>";
            echo "</tr>";
            $cnt++;
        }
        ?>
        </tbody>
    </table>
</div>

<!-- JS FOR DROPDOWN + RESPONSIVE -->
<script>
document.querySelectorAll(".drop-btn").forEach(function(btn){
    btn.addEventListener("click", function(e){
        e.preventDefault();
        let menu = this.nextElementSibling;
        let isOpen = menu.style.display === "block";
        document.querySelectorAll(".dropdown-menu").forEach(m => m.style.display="none");
        menu.style.display = isOpen ? "none" : "block";
    });
});

// Mobile menu toggle
document.getElementById("menuToggle").addEventListener("click", function(){
    let nav = document.getElementById("navMenu");
    if(nav.style.display === "flex"){ 
        nav.style.display = "none"; 
    } else { 
        nav.style.display = "flex"; 
        nav.style.flexDirection = "column"; 
        nav.style.gap="10px";
    }
});

// Show mobile toggle button if screen < 768px
function checkScreen(){
    if(window.innerWidth < 768){
        document.getElementById("menuToggle").style.display="block";
        document.getElementById("navMenu").style.display="none";
    } else {
        document.getElementById("menuToggle").style.display="none";
        document.getElementById("navMenu").style.display="flex";
        document.getElementById("navMenu").style.flexDirection="row";
    }
}
window.addEventListener("resize", checkScreen);
window.addEventListener("load", checkScreen);
</script>
</body>
</html>
