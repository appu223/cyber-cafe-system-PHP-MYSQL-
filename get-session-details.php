<?php
session_start();
include('includes/dbconnection.php');
if(empty($_SESSION['ccmsaid'])) exit;

if(isset($_POST['id'])) {
    $id = intval($_POST['id']); // sanitize input

    $ret = mysqli_query($con, "
        SELECT tblusers.*, tblcomputers.ComputerName, tblcomputers.ComputerLocation 
        FROM tblusers 
        LEFT JOIN tblcomputers ON tblusers.ComputerName = tblcomputers.ID 
        WHERE tblusers.ID='$id' LIMIT 1
    ");

    if($row = mysqli_fetch_array($ret)) {
        $inTime = new DateTime($row['InTime']);
        $outTime = new DateTime($row['OutTime']);
        $duration = $outTime->diff($inTime);
        $durationStr = $duration->format('%h hours %i minutes');

        echo '<table class="table table-bordered">';
        echo '<tr><th>User Name</th><td>'.htmlentities($row['UserName']).'</td></tr>';
        echo '<tr><th>Computer</th><td>'.htmlentities($row['ComputerName']).' ('.htmlentities($row['ComputerLocation']).')</td></tr>';
        echo '<tr><th>In Time</th><td>'.htmlentities($row['InTime']).'</td></tr>';
        echo '<tr><th>Out Time</th><td>'.htmlentities($row['OutTime']).'</td></tr>';
        echo '<tr><th>Duration</th><td>'.$durationStr.'</td></tr>';
        echo '<tr><th>Fees</th><td>'.number_format($row['Fees'],2).'</td></tr>';
        echo '<tr><th>Remark</th><td>'.htmlentities($row['Remark']).'</td></tr>';
        echo '</table>';
    } else {
        echo '<p style="color:red;">Session not found!</p>';
    }
}
?>
