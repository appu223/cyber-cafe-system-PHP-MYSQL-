<?php
// =================================================================
// CORRECTION: The order of these first 3 lines is CRITICAL.
// 1. Set the session lifetime FIRST.
ini_set('session.gc_maxlifetime', 28800); // 8 hours

// 2. Start the session AFTER setting its properties.
session_start();

// 3. Include database connection.
include('includes/dbconnection.php');
// =================================================================

// --- AJAX REQUEST HANDLER ---
// This block handles all background requests from JavaScript (auto-stop, manual-stop)
if (!empty($_POST['action'])) {
    // First, check for a valid admin session.
    if (empty($_SESSION['ccmsaid'])) {
        // If the session is gone, send a 401 Unauthorized error and stop.
        http_response_code(401);
        echo json_encode(['error' => 'Admin session expired. Please login again.']);
        exit();
    }

    // Process the session stop request.
    if ($_POST['action'] === 'stop_session') {
        $userID = (int)$_POST['userID'];
        // Validate that 'fees' is a proper number.
        $fees = filter_var($_POST['fees'], FILTER_VALIDATE_FLOAT); 
        $remark = !empty($_POST['remark']) ? htmlspecialchars($_POST['remark']) : 'Session automatically ended.';

        if ($fees === false) {
            http_response_code(400); // Bad Request
            echo json_encode(['error' => 'Invalid fee amount provided.']);
            exit();
        }

        // Use prepared statements to prevent SQL injection.
        $stmt = $con->prepare("UPDATE tblusers SET Status='Active', OutTime=NOW(), Fees=?, Remark=? WHERE ID=?");
        $stmt->bind_param("dsi", $fees, $remark, $userID);

        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => 'Session stopped and bill generated successfully.']);
        } else {
            http_response_code(500); // Internal Server Error
            echo json_encode(['error' => 'Database error: ' . $stmt->error]);
        }
        $stmt->close();
        exit(); // Stop script execution after handling AJAX.
    }
}

// --- NORMAL PAGE LOAD LOGIC ---
// If it's not an AJAX request, proceed with loading the page.
if (empty($_SESSION['ccmsaid'])) {
    header('location:logout.php');
    exit();
}

// Logic to set/update the session end time (from the "Set Duration" form)
if (isset($_POST['set_duration'])) {
    $userID = (int)$_POST['userID'];
    $duration_minutes = (int)$_POST['duration'];

    $stmt = $con->prepare("UPDATE tblusers SET EndTime = NOW() + INTERVAL ? MINUTE WHERE ID = ?");
    $stmt->bind_param("ii", $duration_minutes, $userID);
    $stmt->execute();
    $stmt->close();

    header("Location: stop-session.php?userid=" . $userID);
    exit();
}

// Get UserID from URL and fetch their details
if (!isset($_GET['userid']) || !is_numeric($_GET['userid'])) {
    die("Invalid User ID.");
}
$userID = (int)$_GET['userid'];

$query = mysqli_query($con, "SELECT tblusers.*, tblcomputers.ComputerName as CompName, tblcomputers.ComputerLocation as CompLoc FROM tblusers LEFT JOIN tblcomputers ON tblusers.ComputerName=tblcomputers.ID WHERE tblusers.ID='$userID'");
$session = mysqli_fetch_array($query);

if (!$session) {
    die("Session not found for this user.");
}

$endTime_js = !empty($session['EndTime']) ? date("Y-m-d H:i:s", strtotime($session['EndTime'])) : null;
?>
<!doctype html>
<html>
<head>
    <title>Stop Session & Generate Bill</title>
    <!-- (Your CSS links remain the same) -->
    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .live-details-container { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: .25rem; padding: 1.5rem; margin-bottom: 2rem; }
        .live-details { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; text-align: center; }
        .live-box h4 { color: #6c757d; font-weight: 600; margin-bottom: 10px; font-size: 1rem; }
        #live-duration, #live-payment, #countdown-timer { font-size: 2.2rem; font-weight: 700; }
        #live-duration { color: #007bff; }
        #live-payment { color: #28a745; }
        #countdown-timer { color: #dc3545; }
        .card-header strong { font-size: 1.2rem; }
        .session-ended-overlay { opacity: 0.5; pointer-events: none; }
    </style>
</head>
<body>
    <?php include_once('includes/sidebar.php');?>
    <div id="right-panel" class="right-panel">
        <?php include_once('includes/header.php');?>
        <div class="content mt-3">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-header"><strong>Session Control for <?php echo htmlspecialchars($session['UserName']); ?></strong></div>
                    <div class="card-body card-block">
                        
                        <a href="manage-sessions.php" class="btn btn-secondary mb-3"><i class="fa fa-arrow-left"></i> Back to Manage Sessions</a>
                        
                        <div id="session-status-message" class="alert" style="display:none;" role="alert"></div>

                        <!-- (The rest of your HTML body remains exactly the same) -->
                        <table class="table table-bordered">
                            <tr><th>User:</th><td><?php echo htmlspecialchars($session['UserName']); ?></td></tr>
                            <tr><th>Computer:</th><td><?php echo htmlspecialchars($session['CompName'] . " (" . $session['CompLoc'] . ")"); ?></td></tr>
                            <tr><th>In Time:</th><td><?php echo htmlspecialchars($session['InTime']); ?></td></tr>
                        </table>
                        <hr>
                        
                        <div id="session-controls">
                            <div class="card mb-4">
                                <div class="card-header"><strong>Set Session Duration</strong></div>
                                <div class="card-body">
                                    <form method="post" action="">
                                        <input type="hidden" name="userID" value="<?php echo $userID; ?>">
                                        <div class="form-group">
                                            <label for="duration" class="form-control-label">Enter Duration (in minutes)</label>
                                            <input type="number" id="duration" name="duration" class="form-control" placeholder="e.g., 60" required>
                                        </div>
                                        <button type="submit" name="set_duration" class="btn btn-primary"><i class="fa fa-hourglass-start"></i> Set Duration & Start Countdown</button>
                                    </form>
                                </div>
                            </div>
                            <div class="live-details-container">
                                <h5 class="mb-3 text-center"><strong>Live Session Details</strong></h5>
                                <div class="live-details">
                                    <div class="live-box"><h4><i class="far fa-clock"></i> Live Duration</h4><div id="live-duration">--:--:--</div></div>
                                    <?php if ($endTime_js): ?>
                                    <div class="live-box"><h4><i class="fas fa-stopwatch"></i> Time Remaining</h4><div id="countdown-timer">--:--:--</div></div>
                                    <?php endif; ?>
                                    <div class="live-box"><h4><i class="fas fa-rupee-sign"></i> Live Bill Amount</h4><div id="live-payment">₹ 0.00</div></div>
                                </div>
                            </div>
                            <form id="stop-session-form">
                                <input type="hidden" name="userID" value="<?php echo $userID; ?>">
                                <div class="form-group"><label for="rate" class="form-control-label"><strong>Rate per Hour (₹)</strong></label><input type="number" id="rate" value="50" class="form-control" step="1"></div>
                                <input type="hidden" id="fees" name="fees">
                                <div class="form-group"><label for="remark" class="form-control-label"><strong>Remark</strong> (Optional)</label><textarea name="remark" id="remark" class="form-control" placeholder="e.g., Paid via UPI"></textarea></div>
                                <button type="submit" class="btn btn-danger btn-lg"><i class="fa fa-stop-circle"></i> Manual Stop & Generate Bill</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- (Your JavaScript remains exactly the same) -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const feesInput = document.getElementById('fees');
        const durationEl = document.getElementById('live-duration');
        const paymentEl = document.getElementById('live-payment');
        const countdownEl = document.getElementById('countdown-timer');
        const stopForm = document.getElementById('stop-session-form');
        const controlsContainer = document.getElementById('session-controls');
        const statusMessageEl = document.getElementById('session-status-message');
        
        const startTime = new Date('<?php echo $session['InTime']; ?>');
        const endTime = <?php echo $endTime_js ? "new Date('{$endTime_js}')" : "null"; ?>;
        
        let sessionEnded = false;
        let timerInterval;

        function formatTime(totalSeconds) {
            const hours = Math.floor(totalSeconds / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;
            return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }

        function calculateAndDisplay() {
            if (sessionEnded) return;
            const now = new Date();
            const elapsedSeconds = Math.max(0, Math.floor((now - startTime) / 1000));
            durationEl.textContent = formatTime(elapsedSeconds);
            const ratePerHour = parseFloat(document.getElementById('rate').value) || 0;
            const costPerSecond = ratePerHour / 3600;
            const currentCost = elapsedSeconds * costPerSecond;
            paymentEl.textContent = `₹ ${currentCost.toFixed(2)}`;
            feesInput.value = currentCost.toFixed(2);
            if (endTime && countdownEl) {
                const remainingSeconds = Math.floor((endTime - now) / 1000);
                if (remainingSeconds > 0) {
                    countdownEl.textContent = formatTime(remainingSeconds);
                } else {
                    countdownEl.textContent = "00:00:00";
                    if (!sessionEnded) {
                        sessionEnded = true; 
                        triggerStopSession('auto');
                    }
                }
            }
        }
        
        function finalizeUI(message, isError = false) {
            clearInterval(timerInterval);
            statusMessageEl.textContent = message;
            statusMessageEl.className = isError ? 'alert alert-danger' : 'alert alert-success';
            statusMessageEl.style.display = 'block';
            controlsContainer.classList.add('session-ended-overlay');
        }

        function triggerStopSession(method) {
            if (method === 'auto') {
                console.log('Session time has ended. Automatically generating bill.');
            }
            calculateAndDisplay();
            const formData = new FormData(stopForm);
            formData.append('action', 'stop_session');
            fetch('stop-session.php', { method: 'POST', body: formData })
            .then(async response => {
                const result = await response.json();
                if (response.status === 401) {
                    alert('ERROR: Your Admin session has expired. The final bill was NOT saved. Please log in again.');
                    window.location.href = 'logout.php';
                } else if (!response.ok) {
                    throw new Error(result.error || 'Unknown server error.');
                } else {
                    finalizeUI(result.success);
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                finalizeUI(`A network or server error occurred: ${error.message}`, true);
            });
        }
        
        stopForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to manually stop this session and generate the bill?')) {
                sessionEnded = true;
                triggerStopSession('manual');
            }
        });

        calculateAndDisplay();
        timerInterval = setInterval(calculateAndDisplay, 1000);
    });
    </script>
</body>
</html>