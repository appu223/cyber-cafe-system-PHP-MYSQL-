
<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userName = mysqli_real_escape_string($con, $_POST['userName']);
    $userAddress = mysqli_real_escape_string($con, $_POST['userAddress']);
    $mobileNumber = mysqli_real_escape_string($con, $_POST['mobileNumber']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = md5($_POST['password']); // Hashed password

    // --- Check if email or mobile already exists ---
    $checkQuery = mysqli_query($con, "SELECT ID FROM tblusers WHERE Email='$email' OR MobileNumber='$mobileNumber'");
    if (mysqli_num_rows($checkQuery) > 0) {
        echo "<script>alert('Email or Mobile number already exists! Please try again.'); window.location='user-registration.php';</script>";
        exit();
    }

    // --- Generate Unique EntryID ---
    // Example: UID202509300001
    $datePart = date("Ymd"); // e.g., 20250930
    $randNum = mt_rand(1000, 9999); // 4-digit random number
    $entryID = "UID" . $datePart . $randNum;

    // --- Insert into database ---
    $query = mysqli_query($con, "INSERT INTO tblusers(EntryID, UserName, Address, MobileNumber, Email, Password, Status, InTime) 
        VALUES('$entryID', '$userName', '$userAddress', '$mobileNumber', '$email', '$password', 'Pending', NOW())");

    if ($query) {
        echo "<script>alert('Registration successful! Your EntryID is $entryID. Please wait for admin approval.'); window.location='user-login.php';</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.'); window.location='user-registration.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>
<style>
    /* New modern color scheme */
    :root {
        --primary-color: #5cb85c; /* Green for success/primary action */
        --secondary-color: #4cae4c;
        --accent-color: #ff416c; /* For the back button gradient start */
        --accent-color-dark: #ff4b2b; /* For the back button gradient end */
        --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        --input-focus-color: #5bc0de; /* Light blue for focus */
        --text-color: #333;
    }

    /* Background video styles */
    #myVideo {
        position: fixed;
        right: 0;
        bottom: 0;
        min-width: 100%;
        min-height: 100%;
        object-fit: cover;
        z-index: -1; /* Behind everything */
        filter: brightness(0.6); /* Dim for better readability */
    }

    /* Keyframe for entry animation */
    @keyframes fadeInSlide {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        min-height: 100vh;
        margin: 0;
        padding: 20px;
        color: var(--text-color);
    }
    
    .register-box {
        background-color: rgba(255, 255, 255, 0.9); /* Semi-transparent white */
        padding: 30px;
        border-radius: 12px;
        box-shadow: var(--box-shadow); 
        width: 100%;
        max-width: 400px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: fadeInSlide 0.6s ease-out forwards;
        z-index: 1; /* Keep above video */
    }
    
    .register-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }
    
    h2 {
        text-align: center; 
        margin-bottom: 25px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    label {
        display: block; 
        margin-bottom: 8px; 
        font-weight: 500;
        font-size: 0.95em;
    }
    
    input {
        width: 100%; 
        padding: 12px; 
        border: 1px solid #ccc; 
        border-radius: 6px; 
        box-sizing: border-box; 
        margin-bottom: 20px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    
    input:focus {
        border-color: var(--input-focus-color);
        box-shadow: 0 0 0 3px rgba(91, 192, 222, 0.2);
        outline: none;
    }
    
    button {
        width: 100%; 
        padding: 12px; 
        background-color: var(--primary-color); 
        color: white; 
        border: none; 
        border-radius: 6px; 
        cursor: pointer; 
        font-size: 1em;
        font-weight: bold;
        transition: background-color 0.3s ease, transform 0.1s ease;
    }
    
    button:hover {
        background-color: var(--secondary-color);
    }

    button:active {
        transform: scale(0.98);
    }
    
    .back-btn {
        display: block;
        width: 100%;
        padding: 12px;
        margin-top: 15px;
        background: linear-gradient(45deg, var(--accent-color), var(--accent-color-dark));
        color: #fff;
        border: none;
        border-radius: 6px;
        text-align: center;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
        box-sizing: border-box;
    }
    
    .back-btn:hover {
        background: linear-gradient(45deg, var(--accent-color-dark), var(--accent-color));
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(255, 65, 108, 0.4);
    }

    p {
        text-align: center; 
        margin-top: 20px;
        font-size: 0.9em;
        color: #666;
    }
    
    p a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: bold;
        transition: color 0.3s ease;
    }

    p a:hover {
        color: var(--secondary-color);
        text-decoration: underline;
    }

</style>
</head>

<body>

<!-- Background Video -->
<video autoplay muted loop id="myVideo">
    <source src="images/bg.mp4" type="video/mp4">
    Your browser does not support HTML5 video.
</video>

<div class="register-box">
    <h2>User Registration</h2>
    <form method="post" action="register.php" onsubmit="return validateForm()">
        <label for="userName">Username</label>
        <input type="text" id="userName" name="userName" required autocomplete="username">

        <label for="userAddress">Address</label>
        <input type="text" id="userAddress" name="userAddress" required autocomplete="street-address">

        <label for="mobileNumber">Mobile Number</label>
        <input type="text" id="mobileNumber" name="mobileNumber" required autocomplete="tel-national" placeholder="e.g., 10 digits">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required autocomplete="email" placeholder="user@example.com">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="new-password">

        <button type="submit">Create Account</button>
    </form>

    <a href="http://localhost/ProjectFrontend/landing/sis/cafe/homepage-4.html" class="back-btn">← Back to Home</a>

    <p>Already have an account? <a href="user-login.php">Login here</a></p>
</div>

<script>
function validateForm() {
    var mobile = document.getElementById('mobileNumber').value.trim();
    if (isNaN(mobile) || mobile.length !== 10) {
        alert("Mobile number must be exactly 10 digits.");
        return false;
    }
    return true;
}
</script>

</body>
</html>
