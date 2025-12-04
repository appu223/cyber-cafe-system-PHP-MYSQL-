<?php
session_start();
error_reporting(0); // Add error reporting 0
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
        // Handle Active Session: OutTime is not set
        $durationStr = '<span style="color:#1de9b6; font-weight:700;">Still Active</span>';
        $feesStr = '<span style="color:#1de9b6; font-weight:700;">Calculating...</span>';
        
        if (!empty($row['OutTime'])) {
            $inTime = new DateTime($row['InTime']);
            $outTime = new DateTime($row['OutTime']);
            $duration = $outTime->diff($inTime);
            $durationStr = $duration->format('%h hours %i minutes %s seconds');
            $feesStr = number_format($row['Fees'], 2);
        }

        // Apply dark theme styles to the table
        echo '<table class="table table-bordered" style="color: #e0e0e0; border-color: #2a2f4d;">';
        echo '<tr><th style="width: 30%; color: #29d9ff; border-color: #2a2f4d;">User Name</th><td style="border-color: #2a2f4d;">'.htmlspecialchars($row['UserName']).'</td></tr>';
        echo '<tr><th style="color: #29d9ff; border-color: #2a2f4d;">Computer (ID)</th><td style="border-color: #2a2f4d;">'.htmlspecialchars($row['ComputerLocation']).' (ID: '.htmlspecialchars($row['ComputerName']).')</td></tr>';
        echo '<tr><th style="color: #29d9ff; border-color: #2a2f4d;">In Time</th><td style="border-color: #2a2f4d;">'.htmlspecialchars($row['InTime']).'</td></tr>';
        echo '<tr><th style="color: #29d9ff; border-color: #2a2f4d;">Out Time</th><td style="border-color: #2a2f4d;">'.(empty($row['OutTime']) ? '<span style="color:#1de9b6;">N/A (Active)</span>' : htmlspecialchars($row['OutTime'])).'</td></tr>';
        echo '<tr><th style="color: #29d9ff; border-color: #2a2f4d;">Duration</th><td style="border-color: #2a2f4d;">'.$durationStr.'</td></tr>';
        echo '<tr><th style="color: #29d9ff; border-color: #2a2f4d;">Fees</th><td style="border-color: #2a2f4d;">'.$feesStr.'</td></tr>';
        echo '<tr><th style="color: #29d9ff; border-color: #2a2f4d;">Remark</th><td style="border-color: #2a2f4d;">'.(empty($row['Remark']) ? 'No Remark' : htmlspecialchars($row['Remark'])).'</td></tr>';
        echo '</table>';
    } else {
        echo '<p style="color:red;">Session not found!</p>';
    }
}
?>