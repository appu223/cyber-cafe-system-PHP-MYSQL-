<?php
session_start();
include('includes/dbconnection.php');

// Ensure admin is logged in and form was submitted
if (empty($_SESSION['ccmsaid']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location:logout.php');
    exit();
}

$userID = (int)$_POST['userID'];
$action = $_POST['action'];
$newStatus = '';

if ($action === 'approve') {
    $newStatus = 'Active';
} elseif ($action === 'reject') {
    $newStatus = 'Rejected';
} else {
    // Invalid action
    header('location:manage-newusers.php');
    exit();
}

// Update the user's status in the database
$query = mysqli_query($con, "UPDATE tblusers SET Status='$newStatus' WHERE ID='$userID'");

if ($query) {
    // Success, redirect back to the pending users list
    header('location:manage-newusers.php');
} else {
    // Handle error, maybe show an error message
    echo "Error updating record: " . mysqli_error($con);
}
?>