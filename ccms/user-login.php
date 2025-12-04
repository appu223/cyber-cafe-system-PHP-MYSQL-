<?php
// user-login.php - Displays the form and error messages

// Check for error messages sent from login-process.php
$error_message = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'not_started':
            $error_message = 'Your account is approved. Please ask the administrator to start your session.';
            break;
        case 'pending':
            $error_message = 'Your account is pending approval by the administrator.';
            break;
        case 'not_active':
            $error_message = 'Your account is not active. Please contact support.';
            break;
        case 'invalid_credentials':
            $error_message = 'Invalid email or password.';
            break;
        default:
            $error_message = 'An unknown error occurred.';
            break;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); text-align: center; width: 100%; max-width: 380px; }
        h2 { margin-top: 0; margin-bottom: 20px; color: #333; }
        .form-group { text-align: left; margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        input[type="email"], input[type="password"] { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; border: none; border-radius: 6px; background-color: #007bff; color: white; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px; transition: background-color 0.2s; }
        button:hover { background-color: #0056b3; }
        .back-btn { display: inline-block; width: 100%; box-sizing: border-box; padding: 12px; text-decoration: none; border-radius: 6px; background-color: #6c757d; color: white; font-size: 16px; margin-top: 10px; font-weight: bold; transition: background-color 0.2s; }
        .back-btn:hover { background-color: #5a6268; }
        .error { color: #dc3545; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; }
        .register-link { margin-top: 20px; color: #666; }
        .register-link a { color: #007bff; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>User Login</h2>

        <?php if (!empty($error_message)): ?>
            <!-- Display the error message from the URL -->
            <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <!-- The form now POSTS to our new login-process.php file -->
        <form method="post" action="login-process.php">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
            <a href="http://localhost/ProjectFrontend/landing/sis/cafe/homepage-4.html" class="back-btn">← Back to Home</a>
        </form>
        <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>