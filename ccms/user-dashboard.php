<?php
session_start();
error_reporting(E_ALL); // Enable error reporting for debugging
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    header("location: user-login.php");
    exit();
}

// --- Database Connection (using mysqli for all) ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ccmsdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// For includes/dbconnection.php compatibility (if used by other modules)
$con = $conn;

$userID = $_SESSION['user_id'];

// --- Dashboard & Payment History Data Fetch ---
$dashboardUser = []; // For the main dashboard cards and welcome message
$activeSession = null;
$pastSessions = [];

// Fetch user info for dashboard cards and welcome message
$stmtUser = $conn->prepare("SELECT ID, UserName, InTime, OutTime, Fees, Remark, Status, ComputerName FROM tblusers WHERE ID = ?");
$stmtUser->bind_param("i", $userID);
$stmtUser->execute();
$userResult = $stmtUser->get_result();
if ($userResult->num_rows > 0) {
    $dashboardUser = $userResult->fetch_assoc();
}
$stmtUser->close();

// Fetch session/payment history
$query = "SELECT u.InTime, u.OutTime, u.Fees, u.Remark, u.Status, c.ComputerName AS CompName, c.ComputerLocation AS CompLoc
          FROM tblusers u
          LEFT JOIN tblcomputers c ON u.ComputerName = c.ID
          WHERE u.ID = ?
          ORDER BY u.Status = 'In' DESC, u.InTime DESC"; // Active session always on top
$stmtHistory = $conn->prepare($query);
$stmtHistory->bind_param("i", $userID);
$stmtHistory->execute();
$historyResult = $stmtHistory->get_result();

while ($row = $historyResult->fetch_assoc()) {
    if ($row['Status'] == 'In' && $activeSession === null) {
        $activeSession = $row;
    } else {
        $pastSessions[] = $row;
    }
}
$stmtHistory->close();

// --- Print Request Data & Submission Handling ---
$requestMsg = '';
if (isset($_POST['submit_print'])) {
    $filename = $_FILES['userfile']['name'];
    $tmpname = $_FILES['userfile']['tmp_name'];

    $uploadDir = "uploads/";

    // Create the folder if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $folder = $uploadDir . basename($filename);

    if (move_uploaded_file($tmpname, $folder)) {
        $stmtInsertFile = $conn->prepare("INSERT INTO tblfilerequests(UserID, FileName, RequestDate, Status) VALUES(?, ?, NOW(), 'Pending')");
        $stmtInsertFile->bind_param("is", $userID, $filename);
        if ($stmtInsertFile->execute()) {
            $requestMsg = "File request sent successfully!";
        } else {
            $requestMsg = "Database error: " . $stmtInsertFile->error;
        }
        $stmtInsertFile->close();
    } else {
        $requestMsg = "Failed to upload file. Please check folder permissions. Error: " . $_FILES['userfile']['error'];
    }
    // Redirect to prevent form resubmission on refresh and show message
    $_SESSION['request_msg'] = $requestMsg;
    header("Location: user-dashboard.php#print-requests");
    exit();
}
// Retrieve message after redirect
if (isset($_SESSION['request_msg'])) {
    $requestMsg = $_SESSION['request_msg'];
    unset($_SESSION['request_msg']);
}

// --- Feedback Data & Submission Handling ---
$feedbackMsg = '';
if (isset($_POST['submit_feedback'])) {
    $feedback = $_POST['feedback'];

    if (!empty($feedback)) {
        $stmtInsertFeedback = $conn->prepare("INSERT INTO tblfeedback(UserID, Feedback, SubmitDate, Status) VALUES(?, ?, NOW(), 'Pending')");
        $stmtInsertFeedback->bind_param("is", $userID, $feedback);
        if ($stmtInsertFeedback->execute()) {
            $feedbackMsg = "Thank you! Your feedback has been submitted.";
        } else {
            $feedbackMsg = "Failed to submit feedback. Please try again. Error: " . $stmtInsertFeedback->error;
        }
        $stmtInsertFeedback->close();
    } else {
        $feedbackMsg = "Please enter your feedback.";
    }
    // Redirect to prevent form resubmission on refresh and show message
    $_SESSION['feedback_msg'] = $feedbackMsg;
    header("Location: user-dashboard.php#feedback-section");
    exit();
}
// Retrieve message after redirect
if (isset($_SESSION['feedback_msg'])) {
    $feedbackMsg = $_SESSION['feedback_msg'];
    unset($_SESSION['feedback_msg']);
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<style>
/* --- CSS Variables --- */
:root {
    --primary-color: #4A90E2; /* A modern blue */
    --primary-dark: #357ABD;
    --secondary-color: #50E3C2; /* A vibrant teal */
    --accent-color: #FF7043; /* An energizing orange */
    --bg-light: #F4F7F6; /* Light background for the dashboard */
    --bg-dark: #2C3E50; /* Darker background for navbar/sidebar */
    --text-dark: #2F3640;
    --text-light: #ECF0F1;
    --card-bg: #FFFFFF;
    --shadow-light: rgba(0, 0, 0, 0.08);
    --shadow-medium: rgba(0, 0, 0, 0.15);
    --border-radius-lg: 15px;
    --border-radius-md: 10px;
    --font-family-poppins: 'Poppins', sans-serif;
    --font-family-inter: 'Inter', sans-serif;

    /* Payment History specific */
    --payment-primary-color: #6a11cb;
    --payment-secondary-color: #2575fc;
    --payment-accent-color: #ff416c;
    --payment-bg-color: #f0f2f5;
    --payment-card-bg: #ffffff;
    --payment-text-color: #333;
    --payment-text-muted: #666;
    --payment-primary-gradient: linear-gradient(135deg, var(--payment-primary-color), var(--payment-secondary-color));

    /* Print Request & Feedback specific */
    --print-feedback-primary-gradient: linear-gradient(135deg, #6a11cb, #2575fc);
    --print-feedback-secondary-gradient: linear-gradient(135deg, #ff416c, #ff4b2b);
    --print-feedback-card-gradient: linear-gradient(145deg, #f5f7fa, #c3cfe2);
    --print-feedback-dark-bg: #ffffff; /* Changed to match general dashboard light bg */
    --print-feedback-text-color: #000000;
}

/* --- Base Styles --- */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: var(--font-family-poppins);
    background-color: var(--bg-light);
    color: var(--text-dark);
    min-height: 100vh;
    display: flex; /* Use flexbox for main layout */
    overflow-x: hidden; /* Prevent horizontal scroll */
}

/* --- Sidebar --- */
.sidebar {
    width: 250px;
    background-color: var(--bg-dark);
    color: var(--text-light);
    padding: 30px 20px;
    box-shadow: 4px 0 15px var(--shadow-medium);
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
    z-index: 100;
    transition: transform 0.3s ease-in-out;
    transform: translateX(0);
}

.sidebar .logo-section {
    text-align: center;
    margin-bottom: 40px;
    font-size: 28px;
    font-weight: 700;
    color: var(--secondary-color);
    letter-spacing: 1px;
}

.sidebar .nav-menu {
    list-style: none;
    flex-grow: 1;
}

.sidebar .nav-menu li {
    margin-bottom: 15px;
}

.sidebar .nav-menu a {
    display: flex;
    align-items: center;
    gap: 15px;
    color: var(--text-light);
    text-decoration: none;
    padding: 12px 15px;
    border-radius: var(--border-radius-md);
    transition: background-color 0.3s ease, color 0.3s ease;
    font-weight: 500;
}

.sidebar .nav-menu a:hover,
.sidebar .nav-menu a.active {
    background-color: var(--primary-color);
    color: var(--card-bg);
}

.sidebar .nav-menu a i {
    font-size: 20px;
}

/* --- Main Content Area --- */
.main-content {
    flex-grow: 1;
    padding: 30px;
    display: flex;
    flex-direction: column;
    overflow-y: auto; /* Allow scrolling within the main content */
}

/* --- Top Bar (Dashboard Header) --- */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: var(--card-bg);
    padding: 20px 30px;
    border-radius: var(--border-radius-lg);
    box-shadow: 0 5px 20px var(--shadow-light);
    margin-bottom: 30px;
}

.top-bar .welcome-message {
    font-size: 22px;
    font-weight: 600;
    color: var(--text-dark);
}

.top-bar .welcome-message span {
    color: var(--primary-color);
}

.top-bar .user-actions a {
    color: var(--primary-color);
    text-decoration: none;
    padding: 8px 15px;
    border: 1px solid var(--primary-color);
    border-radius: var(--border-radius-md);
    transition: all 0.3s ease;
    font-weight: 500;
}

.top-bar .user-actions a:hover {
    background-color: var(--primary-color);
    color: var(--card-bg);
}

/* --- Dashboard Grid (Default View) --- */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 20px;
}

.dashboard-card {
    background-color: var(--card-bg);
    border-radius: var(--border-radius-lg);
    padding: 30px;
    box-shadow: 0 8px 25px var(--shadow-light);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-top: 5px solid var(--primary-color);
}

.dashboard-card:hover {
    transform: translateY(-8px) scale(1.01);
    box-shadow: 0 12px 30px var(--shadow-medium);
}

.dashboard-card .icon {
    font-size: 48px;
    color: var(--primary-color);
    margin-bottom: 15px;
    background-color: var(--primary-color);
    color: var(--card-bg);
    border-radius: 50%;
    width: 80px;
    height: 80px;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 4px 15px var(--shadow-light);
    transition: background-color 0.3s ease;
}

.dashboard-card:nth-child(2) .icon { background-color: var(--secondary-color); }
.dashboard-card:nth-child(3) .icon { background-color: var(--accent-color); }
.dashboard-card:nth-child(4) .icon { background-color: #6C5CE7; } /* A nice purple */
.dashboard-card:nth-child(5) .icon { background-color: #FDCB6E; } /* A soft yellow */


.dashboard-card h3 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--text-dark);
}

.dashboard-card p {
    font-size: 24px;
    font-weight: 700;
    color: var(--text-dark);
}

.dashboard-card p.status-active {
    color: var(--secondary-color); /* Greenish for active */
}
.dashboard-card p.status-inactive {
    color: var(--accent-color); /* Orangish for inactive/pending */
}

/* --- Section Styling (General for Payments, Print, Feedback) --- */
.module-section {
    background-color: var(--card-bg);
    border-radius: var(--border-radius-lg);
    box-shadow: 0 8px 25px var(--shadow-light);
    padding: 30px;
    margin-bottom: 30px;
    min-height: 400px; /* Ensure sections have some height */
    display: none; /* Hidden by default, shown by JS */
}

.module-section.active {
    display: block; /* Show active section */
}

.module-section h2 {
    font-size: 28px;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 25px;
    border-bottom: 2px solid var(--bg-light);
    padding-bottom: 10px;
}

/* --- Payment History Specific Styles --- */
.active-session-card {
    background: var(--card-bg);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 40px;
    border-left: 5px solid #28a745;
}
.active-session-card .card-header {
    display: flex; align-items: center; gap: 15px;
    margin-bottom: 20px;
}
.active-session-card .card-header i { font-size: 24px; color: #28a745; }
.active-session-card .card-header h3 { margin: 0; font-size: 22px; }
.realtime-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    align-items: center;
    text-align: center;
}
.realtime-box h4 { margin: 0 0 10px 0; color: var(--payment-text-muted); font-weight: 600; }
#live-duration { font-size: 2.5rem; font-weight: 700; color: var(--primary-color); }
#live-payment { font-size: 2.5rem; font-weight: 700; color: var(--accent-color); }
.progress-bar-container { margin-top: 25px; }
.progress-bar {
    width: 100%; height: 10px; background: #e9ecef; border-radius: 5px;
    overflow: hidden;
}
.progress-bar-inner {
    height: 100%; width: 0%;
    background: linear-gradient(90deg, #28a745, #86e49d);
    border-radius: 5px;
    transition: width 1s linear;
}

.history-card {
    background: var(--card-bg); border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 20px;
    padding: 25px;
    border-left: 5px solid var(--primary-color);
}
.history-card table { width: 100%; border-collapse: collapse; }
.history-card th, .history-card td {
    padding: 12px; text-align: left;
    border-bottom: 1px solid #eee;
}
.history-card th { font-weight: 600; color: var(--payment-text-muted); width: 30%; } /* Adjust width for labels */
.history-card .bill-amount { color: var(--accent-color); font-weight: 700; }

/* --- Print Request & Feedback Form Styles --- */
.form-card {
    background: var(--card-bg); /* Using general card bg */
    border-radius: var(--border-radius-lg);
    padding: 30px;
    box-shadow: 0 8px 25px var(--shadow-light);
    border-top: 5px solid var(--secondary-color);
}
.form-card h3 { font-size: 20px; margin-bottom: 20px; color:var(--text-dark); }
.form-card form { display: flex; flex-direction: column; gap: 15px; }
.form-card form input[type=file],
.form-card form textarea {
    padding: 12px;
    border-radius: var(--border-radius-md);
    border: 1px solid #ccc;
    font-family: var(--font-family-poppins);
    font-size: 1rem;
    color: var(--text-dark);
}
.form-card form textarea { resize: vertical; min-height: 120px; }
.form-card form input[type=submit] {
    background: var(--primary-color);
    color: var(--card-bg);
    border: none;
    padding: 12px;
    border-radius: var(--border-radius-md);
    cursor: pointer;
    font-weight: 600;
    transition: background-color 0.3s ease;
}
.form-card form input[type=submit]:hover {
    background: var(--primary-dark);
}

.feedback-msg, .request-msg {
    margin-top: 15px;
    padding: 10px 15px;
    border-radius: var(--border-radius-md);
    text-align: center;
    font-weight: 500;
}
.request-msg.success, .feedback-msg.success { background-color: #e6ffed; color: #28a745; border: 1px solid #28a745; }
.request-msg.error, .feedback-msg.error { background-color: #ffe6e6; color: #dc3545; border: 1px solid #dc3545; }


/* --- Responsive Design --- */
@media (max-width: 1024px) {
    .sidebar {
        width: 200px;
        padding: 20px 15px;
    }
    .sidebar .logo-section {
        font-size: 24px;
    }
    .main-content {
        padding: 20px;
    }
    .top-bar .welcome-message {
        font-size: 20px;
    }
    .dashboard-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    .dashboard-card .icon {
        font-size: 40px;
        width: 70px;
        height: 70px;
    }
}

@media (max-width: 768px) {
    body {
        flex-direction: column; /* Stack sidebar and main content */
    }
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        box-shadow: 0 4px 15px var(--shadow-medium);
        border-radius: 0 0 var(--border-radius-lg) var(--border-radius-lg);
        padding-bottom: 10px;
    }
    .sidebar .nav-menu {
        flex-direction: row; /* Horizontal nav for small screens */
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 20px;
    }
    .sidebar .nav-menu li {
        margin: 5px 10px;
    }
    .sidebar .nav-menu a {
        padding: 8px 12px;
        font-size: 14px;
        gap: 8px;
    }
    .sidebar .nav-menu a i {
        font-size: 16px;
    }
    .logo-section {
        margin-bottom: 20px;
    }
    .main-content {
        padding: 15px;
    }
    .top-bar {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
        padding: 15px;
        margin-bottom: 20px;
    }
    .top-bar .welcome-message {
        font-size: 18px;
    }
    .dashboard-grid {
        grid-template-columns: 1fr; /* Single column layout */
        gap: 15px;
    }
    .dashboard-card {
        padding: 25px;
    }
    .dashboard-card p {
        font-size: 20px;
    }

    .realtime-details {
        grid-template-columns: 1fr; /* Stack on small screens */
    }
}

/* --- Animations --- */
.fade-in {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInAnimation 0.6s ease-out forwards;
}

@keyframes fadeInAnimation {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js" crossorigin="anonymous"></script>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo-section">
        <i class="fas fa-cube"></i> Admin Panel
    </div>
    <ul class="nav-menu">
        <li><a href="#dashboard" class="nav-link active"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="#payment-history" class="nav-link"><i class="fas fa-money-bill-wave"></i> Payments</a></li>
        <li><a href="#print-requests" class="nav-link"><i class="fas fa-print"></i> Print Requests</a></li>
        <li><a href="#feedback-section" class="nav-link"><i class="fas fa-comment-dots"></i> Feedback</a></li>
        <li><a href="user-logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content Area -->
<div class="main-content">
    <!-- Top Bar (Header) -->
    <div class="top-bar">
        <div class="welcome-message">
            Hello, <span><?php echo htmlspecialchars($dashboardUser['UserName'] ?? 'User'); ?></span>!
        </div>
        
    </div>

    <!-- ============================================== -->
    <!-- DASHBOARD SECTION (Default Active) -->
    <!-- ============================================== -->
    <div id="dashboard" class="module-section active">
        <h2>Your Dashboard Overview</h2>
        <div class="dashboard-grid">
            <div class="dashboard-card fade-in" style="animation-delay: 0.1s;">
                <div class="icon"><i class="fas fa-heart-pulse"></i></div>
                <h3>Account Status</h3>
                <p class="status-<?php echo strtolower(htmlspecialchars($dashboardUser['Status'] ?? 'inactive') == 'In' ? 'active' : 'inactive'); ?>">
                    <?php echo htmlspecialchars($dashboardUser['Status'] ?? 'N/A'); ?>
                </p>
            </div>
            <div class="dashboard-card fade-in" style="animation-delay: 0.2s;">
                <div class="icon"><i class="fas fa-clock"></i></div>
                <h3>Session Start</h3>
                <p><?php echo htmlspecialchars($dashboardUser['InTime'] ?? 'N/A'); ?></p>
            </div>
            <div class="dashboard-card fade-in" style="animation-delay: 0.3s;">
                <div class="icon"><i class="fas fa-hourglass-end"></i></div>
                <h3>Session End</h3>
                <p><?php echo $dashboardUser['OutTime'] ? htmlspecialchars($dashboardUser['OutTime']) : 'Pending'; ?></p>
            </div>
            <div class="dashboard-card fade-in" style="animation-delay: 0.4s;">
                <div class="icon"><i class="fas fa-receipt"></i></div>
                <h3>Last Bill Amount</h3>
                <p>₹<?php echo $dashboardUser['Fees'] ? number_format($dashboardUser['Fees'], 2) : '0.00'; ?></p>
            </div>
            <div class="dashboard-card fade-in" style="animation-delay: 0.5s;">
                <div class="icon"><i class="fas fa-comment-alt"></i></div>
                <h3>Admin Remarks</h3>
                <p><?php echo $dashboardUser['Remark'] ? htmlspecialchars($dashboardUser['Remark']) : 'No Remarks Yet'; ?></p>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- PAYMENT HISTORY SECTION -->
    <!-- ============================================== -->
    <div id="payment-history" class="module-section">
        <h2>Payment History for <?php echo htmlspecialchars($dashboardUser['UserName'] ?? 'User'); ?></h2>

        <?php if ($activeSession):
            $inTime = new DateTime($activeSession['InTime']);
            $currentTime = new DateTime();
            $interval = $currentTime->diff($inTime);
            $durationSeconds = $interval->h * 3600 + $interval->i * 60 + $interval->s;
            // Assuming a rate, e.g., 1 Rupee per minute
            $ratePerMinute = 1;
            $currentFees = floor($durationSeconds / 60) * $ratePerMinute;
        ?>
        <div class="active-session-card">
            <div class="card-header">
                <i class="fas fa-satellite-dish"></i>
                <h3>Active Session: <?php echo htmlspecialchars($activeSession['CompName'] ?? 'N/A'); ?></h3>
            </div>
            <div class="realtime-details">
                <div class="realtime-box">
                    <h4><i class="far fa-clock"></i> Session Duration</h4>
                    <div id="live-duration"><?php echo $interval->format('%H:%I:%S'); ?></div>
                </div>
                <div class="realtime-box">
                    <h4><i class="fas fa-rupee-sign"></i> Current Bill</h4>
                    <div id="live-payment">₹ <?php echo number_format($currentFees, 2); ?></div>
                </div>
            </div>
            <div class="progress-bar-container">
                <div class="progress-bar">
                    <div class="progress-bar-inner" id="progress-bar"></div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <h3>Previous Sessions</h3>
        <?php
        if (empty($pastSessions) && $activeSession === null): ?>
            <p>No payment or session history found.</p>
        <?php else:
            $cnt = 1;
            foreach ($pastSessions as $row): ?>
            <div class="history-card">
                <table>
                    <tr>
                        <th>Session #<?php echo $cnt++; ?></th>
                        <td><strong><?php echo htmlspecialchars($row['CompName'] ?? 'N/A'); ?></strong> (<?php echo htmlspecialchars($row['CompLoc'] ?? 'N/A'); ?>)</td>
                    </tr>
                    <tr>
                        <th>In Time</th>
                        <td><?php echo htmlspecialchars($row['InTime']); ?></td>
                    </tr>
                    <tr>
                        <th>Out Time</th>
                        <td><?php echo htmlspecialchars($row['OutTime'] ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th>Duration</th>
                        <td>
                            <?php
                                if (!empty($row['OutTime'])) {
                                    $start = new DateTime($row['InTime']);
                                    $end = new DateTime($row['OutTime']);
                                    echo $end->diff($start)->format('%h hrs %i mins');
                                } else {
                                    echo 'N/A';
                                }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Fee due</th>
                        <td class="bill-amount">₹<?php echo number_format($row['Fees'] ?? 0, 2); ?></td>
                    </tr>
                </table>
            </div>
            <?php endforeach;
        endif; ?>
    </div>

    <!-- ============================================== -->
    <!-- PRINT REQUESTS SECTION -->
    <!-- ============================================== -->
    <div id="print-requests" class="module-section">
        <h2>Send a Print Request</h2>
        <div class="form-card">
            <h3>Upload your file for printing</h3>
            <form method="post" enctype="multipart/form-data">
                <input type="file" name="userfile" required>
                <input type="submit" name="submit_print" value="Send Request">
            </form>
            <?php if($requestMsg) {
                $msgClass = (strpos($requestMsg, 'successfully') !== false) ? 'success' : 'error';
                echo '<div class="request-msg ' . $msgClass . '">'.$requestMsg.'</div>';
            } ?>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- FEEDBACK SECTION -->
    <!-- ============================================== -->
    <div id="feedback-section" class="module-section">
        <h2>Submit Your Feedback</h2>
        <div class="form-card">
            <h3>We appreciate your thoughts!</h3>
            <form method="post">
                <textarea name="feedback" placeholder="Enter your feedback or suggestions here..." required></textarea>
                <input type="submit" name="submit_feedback" value="Submit Feedback">
            </form>
            <?php if($feedbackMsg) {
                $msgClass = (strpos($feedbackMsg, 'submitted') !== false) ? 'success' : 'error';
                echo '<div class="feedback-msg ' . $msgClass . '">'.$feedbackMsg.'</div>';
            } ?>
        </div>
    </div>

</div> <!-- End of Main Content Area -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('.module-section');
    const activeSessionCard = document.querySelector('.active-session-card');
    let sessionStartTime = null;

    <?php if ($activeSession): ?>
        sessionStartTime = new Date("<?php echo $activeSession['InTime']; ?>");
    <?php endif; ?>

    function updateActiveSection(hash) {
        sections.forEach(section => {
            section.classList.remove('active');
            section.classList.remove('fade-in'); // Reset animation
        });
        navLinks.forEach(link => link.classList.remove('active'));

        const targetSection = document.querySelector(hash);
        const targetLink = document.querySelector(`.nav-link[href="${hash}"]`);

        if (targetSection) {
            targetSection.classList.add('active');
            targetSection.classList.add('fade-in');
        }
        if (targetLink) {
            targetLink.classList.add('active');
        }
        // Smooth scroll to section
        if (targetSection) {
            targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Nav link click handling
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const hash = this.getAttribute('href');
            if (hash) {
                history.replaceState(null, '', hash);
                updateActiveSection(hash);
            }
        });
    });

    // Initialize based on current hash or default
    const initialHash = window.location.hash || '#dashboard';
    updateActiveSection(initialHash);

    // Live session timer update (if active session present)
    if (sessionStartTime && activeSessionCard) {
        const liveDurationEl = document.getElementById('live-duration');
        const livePaymentEl = document.getElementById('live-payment');
        const progressBarInner = document.getElementById('progress-bar');
        const ratePerMinute = <?php echo isset($ratePerMinute) ? json_encode($ratePerMinute) : '1'; ?>;

        function updateLive() {
            const now = new Date();
            let diffSeconds = Math.floor((now - sessionStartTime) / 1000);
            if (diffSeconds < 0) diffSeconds = 0;
            const hours = Math.floor(diffSeconds / 3600);
            const minutes = Math.floor((diffSeconds % 3600) / 60);
            const seconds = diffSeconds % 60;
            if (liveDurationEl) {
                liveDurationEl.textContent = String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
            }
            const fees = Math.floor(diffSeconds / 60) * Number(ratePerMinute);
            if (livePaymentEl) {
                livePaymentEl.textContent = '₹ ' + fees.toFixed(2);
            }
            if (progressBarInner) {
                // Example: show how much of the current hour has passed
                const percent = ((minutes % 60) / 60) * 100;
                progressBarInner.style.width = percent + '%';
            }
        }

        updateLive();
        setInterval(updateLive, 1000);
    }

}); // end DOMContentLoaded
</script>
</body>
</html>