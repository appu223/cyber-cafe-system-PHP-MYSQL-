<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['user_id'])) {
    header("location:user-login.php");
    exit();
}

$userID = $_SESSION['user_id'];

// Handle file upload
$requestMsg = '';
if (isset($_POST['submit'])) {
    $filename = $_FILES['userfile']['name'];
    $tmpname = $_FILES['userfile']['tmp_name'];

    $uploadDir = "uploads/";

    // Create the folder if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $folder = $uploadDir . basename($filename);

    if(move_uploaded_file($tmpname, $folder)) {
        mysqli_query($con, "INSERT INTO tblfilerequests(UserID, FileName, RequestDate, Status) 
                            VALUES('$userID', '$filename', NOW(), 'Pending')");
        $requestMsg = "File request sent successfully!";
    } else {
        $requestMsg = "Failed to upload file. Please check folder permissions.";
    }
}

// Fetch user info
$stmt = $con->prepare("SELECT * FROM tblusers WHERE ID = ?");
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Print Request</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #6a11cb, #2575fc);
    --secondary-gradient: linear-gradient(135deg, #ff416c, #ff4b2b);
    --card-gradient: linear-gradient(145deg, #f5f7fa, #c3cfe2);
    --dark-bg: #ffffffff;
    --text-color: #000000ff;
}

body {
    font-family: 'Inter', sans-serif;
    background: var(--dark-bg);
    color: var(--text-color);
    margin: 0;
    padding: 0;
}

/* Top Navbar */
.navbar {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--primary-gradient);
    padding: 15px 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    position: sticky;
    top: 0;
    z-index: 100;
    border-radius: 0 0 20px 20px;
}
.navbar .logo { font-size: 24px; font-weight: 700; color: #fff; }
.navbar .nav-links { display: flex; gap: 20px; }
.navbar .nav-links a {
    color: #fff; text-decoration: none;
    padding: 8px 18px; border-radius: 12px;
    background: rgba(255,255,255,0.1);
    transition: 0.3s; font-weight: 500;
}
.navbar .nav-links a:hover { background: var(--secondary-gradient); }

/* Main Content */
.main { padding: 40px 30px; max-width: 800px; margin: auto; }

/* Header Welcome */
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
.header h2 { font-size: 28px; }
.logout-btn { background: var(--secondary-gradient); color: #fff; padding: 8px 15px; border-radius: 8px; text-decoration: none; font-weight: 600; }
.logout-btn:hover { opacity: 0.9; }

/* Form Card */
.card {
    background: var(--card-gradient); border-radius: 18px; padding: 25px;
    box-shadow: 8px 8px 20px rgba(0,0,0,0.25), -6px -6px 15px rgba(255,255,255,0.2);
}
.card h3 { font-size: 20px; margin-bottom: 20px; color:#222; }
.card form { display: flex; flex-direction: column; gap: 15px; }
.card form input[type=file] { padding: 10px; border-radius: 8px; border:1px solid #ccc; }
.card form input[type=submit] {
    background: var(--primary-gradient); color:#fff; border:none; padding:12px; border-radius:8px;
    cursor:pointer; font-weight:600;
}
.card form input[type=submit]:hover { background: var(--secondary-gradient); }

.feedback-msg { margin-top: 15px; font-size: 15px; color: yellow; text-align:center; }

/* Back Button */
.back-btn {
    display:inline-block; margin-bottom:20px; background:#6c757d; color:#fff; padding:8px 15px;
    border-radius:5px; text-decoration:none;
}
.back-btn:hover { background:#5a6268; color:#fff; }

</style>
</head>
<body>

<!-- Top Navbar -->
<div class="navbar">
    <div class="logo">Dashboard</div>
    <div class="nav-links">
        <a href="user-dashboard.php">Home</a>
        <a href="payment-history.php">Payments</a>
        <a href="print-request.php">Print Req.</a>
        <a href="feedback.php">Feedback</a>
        <a href="user-logout.php">Logout</a>
    </div>
</div>

<!-- Main Content -->
<div class="main">
    <div class="header">
        <h2>Print Request</h2>

    </div>

    

    <div class="card">
        <h3>Send a Print Request</h3>
        <form method="post" enctype="multipart/form-data">
            <input type="file" name="userfile" required>
            <input type="submit" name="submit" value="Send Request">
        </form>
        <?php if($requestMsg) { echo '<div class="feedback-msg">'.$requestMsg.'</div>'; } ?>
    </div>
</div>

</body>
</html>
