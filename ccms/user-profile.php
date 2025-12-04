<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("location: user-login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ccmsdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$userID = $_SESSION['user_id'];
$message = ''; // To store success or error messages

// Fetch user data
$stmt = $conn->prepare("SELECT ID, FullName, Email, MobileNumber, UserName, RegDate FROM tblusers WHERE ID = ?");
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handle form submission for profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobilenumber = $_POST['mobilenumber'];
    $username_new = $_POST['username']; // New variable to avoid conflict with initial fetch

    // Basic validation
    if (empty($fullname) || empty($email) || empty($mobilenumber) || empty($username_new)) {
        $message = '<div class="alert error">All fields are required.</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert error">Invalid email format.</div>';
    } elseif (!preg_match("/^[0-9]{10}$/", $mobilenumber)) {
        $message = '<div class="alert error">Mobile number must be 10 digits.</div>';
    } else {
        // Check if new username or email already exists for another user
        $checkStmt = $conn->prepare("SELECT ID FROM tblusers WHERE (UserName = ? OR Email = ?) AND ID != ?");
        $checkStmt->bind_param("ssi", $username_new, $email, $userID);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        if ($checkResult->num_rows > 0) {
            $message = '<div class="alert error">Username or Email already taken by another account.</div>';
        } else {
            // Update profile
            $updateStmt = $conn->prepare("UPDATE tblusers SET FullName = ?, Email = ?, MobileNumber = ?, UserName = ? WHERE ID = ?");
            $updateStmt->bind_param("ssssi", $fullname, $email, $mobilenumber, $username_new, $userID);
            if ($updateStmt->execute()) {
                $message = '<div class="alert success">Profile updated successfully!</div>';
                // Re-fetch user data to display updated info immediately
                $stmt = $conn->prepare("SELECT ID, FullName, Email, MobileNumber, UserName, RegDate FROM tblusers WHERE ID = ?");
                $stmt->bind_param("i", $userID);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
                $stmt->close();
            } else {
                $message = '<div class="alert error">Error updating profile: ' . $conn->error . '</div>';
            }
            $updateStmt->close();
        }
        $checkStmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Profile</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
    display: flex;
    overflow-x: hidden;
}

/* --- Sidebar (Replicated from dashboard for consistency) --- */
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
}

/* --- Top Bar (Replicated from dashboard for consistency) --- */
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

/* --- Profile Section Specific Styles --- */
.profile-container {
    background-color: var(--card-bg);
    border-radius: var(--border-radius-lg);
    padding: 40px;
    box-shadow: 0 8px 25px var(--shadow-light);
    max-width: 800px;
    margin: 0 auto;
    animation: fadeInAnimation 0.6s ease-out forwards;
}

.profile-container h2 {
    font-size: 28px;
    color: var(--primary-color);
    margin-bottom: 30px;
    text-align: center;
    border-bottom: 2px solid var(--primary-color);
    padding-bottom: 15px;
}

.profile-form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-top: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--text-dark);
    font-size: 15px;
}

.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="password"] {
    padding: 12px 15px;
    border: 1px solid #D1D8DD;
    border-radius: var(--border-radius-md);
    font-family: var(--font-family-poppins);
    font-size: 16px;
    color: var(--text-dark);
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.form-group input[type="text"]:focus,
.form-group input[type="email"]:focus,
.form-group input[type="password"]:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2);
    outline: none;
}

.form-actions {
    grid-column: 1 / -1; /* Span across both columns */
    display: flex;
    justify-content: center;
    margin-top: 30px;
}

.form-actions button {
    background-color: var(--primary-color);
    color: var(--card-bg);
    padding: 14px 30px;
    border: none;
    border-radius: var(--border-radius-md);
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
}

.form-actions button:hover {
    background-color: var(--primary-dark);
    transform: translateY(-2px);
}

/* Alerts for messages */
.alert {
    padding: 15px;
    border-radius: var(--border-radius-md);
    margin-bottom: 20px;
    font-weight: 500;
    text-align: center;
    grid-column: 1 / -1;
}

.alert.success {
    background-color: #D4EDDA;
    color: #155724;
    border: 1px solid #C3E6CB;
}

.alert.error {
    background-color: #F8D7DA;
    color: #721C24;
    border: 1px solid #F5C6CB;
}

/* --- Responsive Design --- */
@media (max-width: 1024px) {
    .sidebar {
        width: 200px;
        padding: 20px 15px;
    }
    .profile-container {
        padding: 30px;
    }
}

@media (max-width: 768px) {
    body {
        flex-direction: column;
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
        flex-direction: row;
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
    .profile-container {
        padding: 25px;
    }
    .profile-form {
        grid-template-columns: 1fr; /* Single column layout for forms */
        gap: 15px;
    }
    .form-actions button {
        width: 100%;
        padding: 12px 20px;
        font-size: 16px;
    }
}

/* --- Animations --- */
@keyframes fadeInAnimation {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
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
        <li><a href="user-dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="payment-history.php"><i class="fas fa-money-bill-wave"></i> Payments</a></li>
        <li><a href="print-request.php"><i class="fas fa-print"></i> Print Requests</a></li>
        <li><a href="feedback.php"><i class="fas fa-comment-dots"></i> Feedback</a></li>
        <li><a href="user-profile.php" class="active"><i class="fas fa-user-circle"></i> Profile</a></li>
        <li><a href="user-logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content Area -->
<div class="main-content">
    <!-- Top Bar (Header) -->
    <div class="top-bar">
        <div class="welcome-message">
            Hello, <span><?php echo htmlspecialchars($user['UserName']); ?></span>!
        </div>
        <div class="user-actions">
            <a href="user-profile.php" class="active"><i class="fas fa-user-circle"></i> Profile</a>
        </div>
    </div>

    <!-- Profile Management Section -->
    <div class="profile-container">
        <h2><i class="fas fa-user-edit"></i> Manage Your Profile</h2>
        <?php echo $message; // Display success or error message ?>
        <form action="" method="POST" class="profile-form">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['FullName']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="mobilenumber">Mobile Number</label>
                <input type="text" id="mobilenumber" name="mobilenumber" value="<?php echo htmlspecialchars($user['MobileNumber']); ?>" maxlength="10" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['UserName']); ?>" required>
            </div>
            <div class="form-group">
                <label>Registration Date</label>
                <input type="text" value="<?php echo htmlspecialchars($user['RegDate']); ?>" disabled>
            </div>
            <!-- Consider adding a password change section if needed, but it's typically separate for security -->
            <div class="form-group">
                <label>Password</label>
                <input type="password" value="********" disabled>
                <small><a href="change-password.php" style="color: var(--primary-color); text-decoration: none; margin-top: 5px; display: block;">Change Password</a></small>
            </div>

            <div class="form-actions">
                <button type="submit" name="update_profile"><i class="fas fa-save"></i> Update Profile</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // Add active class to current sidebar link
    const currentPath = window.location.pathname.split("/").pop();
    const navLinks = document.querySelectorAll(".sidebar .nav-menu a");
    navLinks.forEach(link => {
        if (link.getAttribute("href") === currentPath) {
            link.classList.add("active");
        }
    });
});
</script>

</body>
</html>