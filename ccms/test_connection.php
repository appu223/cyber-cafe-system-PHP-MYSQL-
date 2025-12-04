<?php
// --- File: test_connection.php ---

// Enable full error reporting to see the real error message
error_reporting(E_ALL);
ini_set('display_errors', 1);

$db_host = "localhost";
$db_user = "root";
$db_pass = ""; // Default XAMPP password is empty
$db_name = "ccmsdb";

echo "<h1>Database Connection Test</h1>";
echo "Attempting to connect to MySQL with the following details:<br>";
echo "Host: " . $db_host . "<br>";
echo "Username: " . $db_user . "<br>";
echo "Password: (hidden)<br>";
echo "Database: " . $db_name . "<br>";
echo "<hr>";

// Try to establish the connection
$con = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check the result of the connection attempt
if (!$con) {
    // If it fails, print a very specific error message
    echo "<h2>RESULT: CONNECTION FAILED!</h2>";
    echo "<p style='color:red; font-weight:bold;'>Error: " . mysqli_connect_error() . "</p>";
    echo "<hr>";
    echo "<h3>Next Steps:</h3>";
    echo "<p>Please read the error message above and check the troubleshooting steps I provided.</p>";
} else {
    // If it succeeds, print a success message
    echo "<h2>RESULT: CONNECTION SUCCESSFUL!</h2>";
    echo "<p style='color:green; font-weight:bold;'>PHP was able to connect to your 'ccmsdb' database correctly.</p>";
    
    // Close the connection
    mysqli_close($con);
}
?>