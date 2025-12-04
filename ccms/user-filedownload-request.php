<?php
session_start();
include('includes/dbconnection.php');

if (empty($_SESSION['ccmsaid'])) {
    header('location:logout.php');
    exit();
}

// Get admin name
$adminid = $_SESSION['ccmsaid'];
$ret = mysqli_query($con, "SELECT AdminName FROM tbladmin WHERE ID='$adminid'");
$row = mysqli_fetch_array($ret);
$name = $row['AdminName'];

// Handle file download directly
if (isset($_GET['download'])) {
    $fileID = (int)$_GET['download'];
    $fileQuery = mysqli_query($con, "SELECT FileName FROM tblfilerequests WHERE ID='$fileID'");
    $fileRow = mysqli_fetch_assoc($fileQuery);

    if ($fileRow) {
        $filePath = 'uploads/' . $fileRow['FileName'];
        if (file_exists($filePath)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="'.basename($filePath).'"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);
            exit;
        } else {
            echo "<script>alert('File not found on server.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - File Requests</title>
    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { margin:0; font-family: Arial, sans-serif; background:#f4f6f9; }
        /* Top navigation from your code */
        nav { width:100%; background:#1a1a2e; color:#fff; display:flex; align-items:center; justify-content:space-between; padding:12px 20px; position:fixed; top:0; left:0; z-index:1000; font-family:Arial, sans-serif; box-shadow:0 2px 6px rgba(0,0,0,0.3); flex-wrap:wrap; }
        nav a { color:#fff; text-decoration:none; }
        nav ul { list-style:none; margin:0; padding:0; display:flex; gap:20px; align-items:center; flex-wrap:wrap; }
        nav li { position:relative; }
        nav li a { padding:8px 12px; border-radius:6px; display:block; transition:0.3s; }
        nav li a:hover { background:#0f3460; }
        .dropdown-menu { position:absolute; top:40px; left:0; background:#16213e; list-style:none; padding:10px; margin:0; display:none; min-width:200px; border-radius:6px; }
        .dropdown-menu li a { padding:6px; color:#fff; display:block; text-decoration:none; }
        .dropdown-menu li a:hover { background:#0f3460; }

        /* Content */
        .content {
            margin-top:80px;
            padding:20px;
        }
        .card {
            background:#fff; 
            border-radius:10px; 
            padding:20px; 
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }
        table th, table td { text-align:center; vertical-align:middle; }
        .download-btn {
            background:#28a745;
            color:#fff;
            padding:6px 14px;
            border-radius:6px;
            text-decoration:none;
        }
        .download-btn:hover {
            background:#218838;
            color:#fff;
        }
    </style>
</head>
<body>

<!-- TOP NAV BAR (from your provided code) -->
<nav>
    <a href="dashboard.php" style="font-size:20px; font-weight:bold;">SIS TECH <?php echo $name; ?></a>
    <button id="menuToggle" style="background:none; border:none; color:#fff; font-size:22px; cursor:pointer; display:none;">☰</button>
    <ul id="navMenu">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li class="dropdown">
            <a href="#" class="drop-btn"><i class="fa fa-tasks"></i> Computer ▾</a>
            <ul class="dropdown-menu">
                <li><a href="add-computer.php">➕ Add Computer</a></li>
                <li><a href="manage-computer.php">⚙ Manage Computer</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#" class="drop-btn"><i class="fa fa-user"></i> Users ▾</a>
            <ul class="dropdown-menu">
                <li><a href="add-users.php">➕ Add User</a></li>
                <li><a href="manage-newusers.php">🆕 Manage New Users</a></li>
                <li><a href="manage-olduser.php">👥 View Old Users</a></li>
                <li><a href="view-allusers.php">📋 All Users</a></li>
                <li><a href="user-filedownload-request.php">📂 User Request</a></li>
                <li><a href="Afeedback.php">💬 User Feedback</a></li>
            </ul>
        </li>
        <li><a href="search.php"><i class="fa fa-search"></i> Search</a></li>
        <li class="dropdown">
            <a href="#" class="drop-btn"><i class="fa fa-bar-chart"></i> Reports ▾</a>
            <ul class="dropdown-menu">
                <li><a href="session-history.php">📊 Billing History</a></li>
                <li><a href="bwdates-report-ds.php">📅 Between Dates Report</a></li>
            </ul>
        </li>
    </ul>
</nav>

<!-- PAGE CONTENT -->
<div class="content">
    <div class="card">
        <h3>User File Download Requests</h3>
        <table class="table table-bordered table-striped mt-3">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>User Name</th>
                    <th>File Name</th>
                    <th>Request Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $query = mysqli_query($con, "SELECT r.ID, u.UserName, r.FileName, r.RequestDate, r.Status 
                                         FROM tblfilerequests r
                                         JOIN tblusers u ON r.UserID=u.ID
                                         ORDER BY r.RequestDate DESC");
            $cnt=1;
            while($row = mysqli_fetch_array($query)) {
                echo "<tr>";
                echo "<td>{$cnt}</td>";
                echo "<td>".htmlspecialchars($row['UserName'])."</td>";
                echo "<td>".htmlspecialchars($row['FileName'])."</td>";
                echo "<td>".htmlspecialchars($row['RequestDate'])."</td>";
                echo "<td>".htmlspecialchars($row['Status'])."</td>";
                echo "<td>";
                if($row['Status']=='Pending'){
                    echo "<a href='user-filedownload-request.php?download={$row['ID']}' class='download-btn'>Download</a>";
                } else {
                    echo "<span>Completed</span>";
                }
                echo "</td>";
                echo "</tr>";
                $cnt++;
            }
            ?>
            </tbody>
        </table>
    </div>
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
