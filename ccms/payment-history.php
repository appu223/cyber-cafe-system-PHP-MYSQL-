<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("location: user-login.php");
    exit();
}

// --- Database Connection ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ccmsdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$userID = $_SESSION['user_id'];

// Fetch user info
$stmtUser = $conn->prepare("SELECT UserName FROM tblusers WHERE ID = ?");
$stmtUser->bind_param("i", $userID);
$stmtUser->execute();
$userResult = $stmtUser->get_result();
$user = $userResult->fetch_assoc();
$stmtUser->close();

// Fetch session/payment history
$query = "SELECT u.InTime, u.OutTime, u.Fees, u.Remark, u.Status, c.ComputerName AS CompName, c.ComputerLocation AS CompLoc 
          FROM tblusers u
          LEFT JOIN tblcomputers c ON u.ComputerName = c.ID
          WHERE u.ID = ?
          ORDER BY u.Status = 'In' DESC, u.InTime DESC"; // Active session always on top
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userID);
$stmt->execute();
$historyResult = $stmt->get_result();
$stmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment History</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
:root {
    --primary-color: #6a11cb;
    --secondary-color: #2575fc;
    --accent-color: #ff416c;
    --bg-color: #f0f2f5;
    --card-bg: #ffffff;
    --text-color: #333;
    --text-muted: #666;
    --primary-gradient: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--bg-color);
    color: var(--text-color);
    margin: 0;
}

/* --- Top Navigation Bar --- */
.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff;
    padding: 15px 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}
.navbar .logo { font-size: 24px; font-weight: 700; background: var(--primary-gradient); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; color: transparent; }
.navbar .nav-links { display: flex; gap: 10px; }
.navbar .nav-links a {
    color: var(--text-muted); text-decoration: none;
    padding: 8px 18px; border-radius: 20px;
    transition: all 0.3s ease; font-weight: 600;
}
.navbar .nav-links a:hover, .navbar .nav-links a.active {
    background: var(--primary-gradient);
    color: #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* --- Main Content Area --- */
.main { padding: 40px 30px; max-width: 900px; margin: auto; }

.header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 30px; border-bottom: 2px solid #ddd; padding-bottom: 15px;
}
.header h2 { font-size: 28px; color: var(--text-color); }

/* --- Active Session Card --- */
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
.realtime-box h4 { margin: 0 0 10px 0; color: var(--text-muted); font-weight: 600; }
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

/* --- Past Sessions History --- */
.history-card {
    background: var(--card-bg); border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 20px;
    padding: 25px;
}
.history-card table { width: 100%; border-collapse: collapse; }
.history-card th, .history-card td {
    padding: 12px; text-align: left;
    border-bottom: 1px solid #eee;
}
.history-card th { font-weight: 600; color: var(--text-muted); }
.history-card .bill-amount { color: var(--accent-color); font-weight: 700; }

</style>
</head>
<body>

<nav class="navbar">
    <div class="logo">User Dashboard</div>
    <div class="nav-links">
        <a href="user-dashboard.php">Home</a>
        <a href="payment-history.php" class="active">Payments</a>
        <a href="print-request.php">Print Req.</a>
        <a href="feedback.php">Feedback</a>
        <a href="user-logout.php">Logout</a>
    </div>
</nav>

<main class="main">
    <div class="header">
        <h2>Payment History for <?php echo htmlspecialchars($user['UserName']); ?></h2>
    </div>

    <?php
    $hasActiveSession = false;
    $cnt = 1;

    // Separate active session from the rest
    $sessions = [];
    while ($row = $historyResult->fetch_assoc()) {
        $sessions[] = $row;
    }

    foreach ($sessions as $row):
        if ($row['Status'] == 'In' && !$hasActiveSession):
            $hasActiveSession = true;
            $inTime = new DateTime($row['InTime']);
    ?>
    <!-- ======================= -->
    <!-- REAL-TIME SESSION CARD  -->
    <!-- ======================= -->
    <div class="active-session-card">
        <div class="card-header">
            <i class="fas fa-satellite-dish"></i>
            <h3>Active Session: <?php echo htmlspecialchars($row['CompName'] ?? 'N/A'); ?></h3>
        </div>
        <div class="realtime-details">
            <div class="realtime-box">
                <h4><i class="far fa-clock"></i> Session Duration</h4>
                <div id="live-duration">00:00:00</div>
            </div>
            <div class="realtime-box">
                <h4><i class="fas fa-rupee-sign"></i> Current Bill</h4>
                <div id="live-payment">₹ 0.00</div>
            </div>
        </div>
        <div class="progress-bar-container">
            <div class="progress-bar">
                <div class="progress-bar-inner" id="progress-bar"></div>
            </div>
        </div>
    </div>
    
    <h3>Previous Sessions</h3>

    <?php else: // This is a past session ?>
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
    <?php endif; endforeach; ?>

    <?php if (!$hasActiveSession && empty($sessions)): ?>
        <p>No payment or session history found.</p>
    <?php endif; ?>

</main>

<?php if ($hasActiveSession): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const RATE_PER_HOUR = 50; // Set your rate per hour here (e.g., 50 for ₹50)
    const durationEl = document.getElementById('live-duration');
    const paymentEl = document.getElementById('live-payment');
    const progressBar = document.getElementById('progress-bar');
    const startTime = new Date('<?php echo $inTime->format("Y-m-d H:i:s"); ?>');

    function updateLiveDetails() {
        const now = new Date();
        const elapsedSeconds = Math.floor((now - startTime) / 1000);
        
        // Calculate Time
        const hours = Math.floor(elapsedSeconds / 3600);
        const minutes = Math.floor((elapsedSeconds % 3600) / 60);
        const seconds = elapsedSeconds % 60;
        durationEl.textContent = 
            `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        // Calculate Payment
        const costPerSecond = RATE_PER_HOUR / 3600;
        const currentCost = elapsedSeconds * costPerSecond;
        paymentEl.textContent = `₹ ${currentCost.toFixed(2)}`;

        // Update Progress Bar (resets every hour)
        const secondsIntoHour = elapsedSeconds % 3600;
        const progressPercentage = (secondsIntoHour / 3600) * 100;
        progressBar.style.width = `${progressPercentage}%`;
    }

    // Initial call to display immediately
    updateLiveDetails();
    
    // Update every second
    setInterval(updateLiveDetails, 1000);
});
</script>
<?php endif; ?>

</body>
</html>