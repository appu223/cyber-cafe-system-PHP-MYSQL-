<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['user_id'])) {
    header("location:user-login.php");
    exit();
}

$userID = $_SESSION['user_id'];
$feedbackMsg = '';

// Handle feedback submission
if (isset($_POST['submit'])) {
    $feedback = mysqli_real_escape_string($con, $_POST['feedback']);

    if (!empty($feedback)) {
        $query = "INSERT INTO tblfeedback(UserID, Feedback, SubmitDate, Status) 
                  VALUES('$userID', '$feedback', NOW(), 'Pending')";
        if (mysqli_query($con, $query)) {
            $feedbackMsg = "Thank you! Your feedback has been submitted.";
        } else {
            $feedbackMsg = "Failed to submit feedback. Please try again.";
        }
    } else {
        $feedbackMsg = "Please enter your feedback.";
    }
}

// Fetch user info (optional)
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
<title>Feedback</title>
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

/* Form Card */
.card {
    background: var(--card-gradient); border-radius: 18px; padding: 25px;
    box-shadow: 8px 8px 20px rgba(0,0,0,0.25), -6px -6px 15px rgba(255,255,255,0.2);
}
.card h3 { font-size: 20px; margin-bottom: 20px; color:#222; }
.card form { display: flex; flex-direction: column; gap: 15px; }
.card form textarea { padding: 12px; border-radius: 8px; border:1px solid #ccc; resize:none; }
.card form input[type=submit] {
    background: var(--primary-gradient); color:#fff; border:none; padding:12px; border-radius:8px;
    cursor:pointer; font-weight:600;
}
.card form input[type=submit]:hover { background: var(--secondary-gradient); }

.feedback-msg { margin-top: 15px; font-size: 15px; color: green; text-align:center; }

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
        <h2>Feedback</h2>
    </div>

    <div class="card">
        <h3>Submit Your Feedback</h3>
        <form method="post">
            <textarea name="feedback" rows="6" placeholder="Write your feedback here..." required><?php if(isset($_POST['feedback'])) echo htmlspecialchars($_POST['feedback']); ?></textarea>
            <input type="submit" name="submit" value="Submit Feedback">
        </form>
        <?php if($feedbackMsg) { echo '<div class="feedback-msg">'.$feedbackMsg.'</div>'; } ?>
    </div>
</div>

</body>
</html>
