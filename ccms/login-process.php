<?php
// login-process.php - Handles ONLY the login logic

session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ccmsdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  // Use a URL parameter to send the error message back
  header("location: user-login.php?error=db_error");
  exit();
}

// Ensure the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    // Use prepared statements for better security
    $stmt = $conn->prepare("SELECT ID, Status FROM tblusers WHERE Email=? AND Password=?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        if ($row['Status'] == 'In') {
            // SUCCESS: Admin has started the session, allow login
            $_SESSION['user_id'] = $row['ID'];
            // Redirect to the user dashboard
            $stmt->close();
            header("location: user-dashboard.php");
            exit();
        } 
        else if ($row['Status'] == 'Active') {
            // BLOCKED: Session not started
            $stmt->close();
            header("location: user-login.php?error=not_started");
            exit();
        }
        else if ($row['Status'] == 'Pending') {
            // PENDING: Account not approved
            $stmt->close();
            header("location: user-login.php?error=pending");
            exit();
        } 
        else {
            // REJECTED/OTHER: Account not active
            $stmt->close();
            header("location: user-login.php?error=not_active");
            exit();
        }
    } else {
      // Invalid credentials
      $stmt->close();
      header("location: user-login.php?error=invalid_credentials");
      exit();
    }
}
$conn->close();

// Fallback redirect if someone accesses this page directly
header("location: user-login.php");
exit();
?>