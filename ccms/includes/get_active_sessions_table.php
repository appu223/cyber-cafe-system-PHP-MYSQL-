<?php
// Note: Adjust the include path if 'includes' is not directly under the dashboard file's directory
include('../includes/dbconnection.php'); 

// Ensure connection exists
if (!isset($con)) exit;

// =================================================================
// UPDATED SQL: Filter for Status='In' AND OutTime is NULL (ongoing session)
// =================================================================
$ret = mysqli_query($con, "
    SELECT tblusers.*, tblcomputers.ComputerName, tblcomputers.ComputerLocation 
    FROM tblusers 
    LEFT JOIN tblcomputers ON tblusers.ComputerName = tblcomputers.ID 
    WHERE (tblusers.OutTime IS NULL OR tblusers.OutTime='') 
      AND tblusers.Status = 'In' -- ONLY show users with Status 'In'
    ORDER BY tblusers.InTime DESC
");

$active_users_count = mysqli_num_rows($ret);
?>

<div class="table-responsive">
    <?php if ($active_users_count > 0): ?>
    <table class="table table-dark-custom table-hover m-0">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Computer/Location</th>
                <th>In Time</th>
                <th>Time Elapsed</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $cnt = 1;
            $now = new DateTime(); // Current time for calculation

            while($row = mysqli_fetch_array($ret)) {
                $inTime = new DateTime($row['InTime']);
                $interval = $now->diff($inTime);
                
                // Format duration: H:i:s
                $timeElapsed = $interval->format('%h h %i m %s s');
                
                // Construct the URL for redirection. We pass the user ID as a GET parameter.
                // You can use this ID in manage-sessions.php to highlight or filter the user.
                $redirectUrl = 'manage-sessions.php?highlight_user=' . $row['ID']; 
            ?>
                <!-- Change: We use a button/link instead of a whole-row click trigger -->
                <tr>
                    <th scope="row"><?php echo $cnt;?></th>
                    <td><?php echo htmlspecialchars($row['UserName']);?></td>
                    <td><?php echo htmlspecialchars($row['ComputerLocation'] ? $row['ComputerLocation'] : 'N/A');?></td>
                    <td><?php echo date('H:i:s', strtotime($row['InTime']));?></td>
                    <td class="elapsed-time"><?php echo $timeElapsed;?></td>
                    <td>
                        <!-- The Action button now acts as a hyperlink -->
                        <a href="<?php echo $redirectUrl; ?>" class="btn btn-sm" style="background: #29d9ff; color: #14172b;">
                            <i class="fa fa-eye"></i> View
                        </a>
                    </td>
                </tr>
            <?php 
                $cnt = $cnt + 1;
            } 
            ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="text-center p-5" style="color: #b5b5b5;">No users are currently **In Session**.</p>
    <?php endif; ?>
</div>

<div class="p-3 text-center" style="font-size: 0.8rem; color: #b5b5b5; border-top: 1px solid #1f2238;">
    Total Active Sessions: <strong style="color: #29d9ff;"><?php echo $active_users_count; ?></strong>
</div>