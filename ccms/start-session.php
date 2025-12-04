<?php
session_start();
include('includes/dbconnection.php');
if (empty($_SESSION['ccmsaid'])) {
  header('location:logout.php');
} else {

// Logic to handle form submission
if(isset($_POST['start_session'])){
    $userID = (int)$_POST['userID'];
    $compID = (int)$_POST['computerID'];
    
    // Update tblusers: set status to 'In', set InTime, clear old data, assign computer ID
    // Note: It's better to store the Computer ID (an integer) than its name.
    $query = mysqli_query($con, "UPDATE tblusers SET Status='In', InTime=NOW(), OutTime=NULL, Fees=NULL, Remark=NULL, ComputerName='$compID' WHERE ID='$userID'");
    
    if($query){
        // Redirect to the main sessions page after starting
        header('location:manage-sessions.php');
    } else {
        echo "Error: " . mysqli_error($con);
    }
}

// Get UserID from URL
$userID = (int)$_GET['userid'];
$userQuery = mysqli_query($con, "SELECT * FROM tblusers WHERE ID='$userID'");
$user = mysqli_fetch_array($userQuery);
?>

<!doctype html>
<html>
<head>
    <title>Start User Session</title>
    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Optional: Style for disabled options to make them more noticeable */
        option:disabled {
            color: #999;
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    <?php include_once('includes/sidebar.php');?>
    <div id="right-panel" class="right-panel">
        <?php include_once('includes/header.php');?>
        <div class="content mt-3">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header"><strong>Start Session for <?php echo htmlspecialchars($user['UserName']); ?></strong></div>
                    <div class="card-body card-block">
                        <form method="post" action="">
                            <input type="hidden" name="userID" value="<?php echo $userID; ?>">
                            <div class="form-group">
                                <label for="computerID" class="form-control-label">Assign Computer</label>
                                <select name="computerID" id="computerID" class="form-control" required>
                                    <option value="">Select a Computer</option>
                                    <?php
                                    // Fetch all computers
                                    $compQuery = mysqli_query($con, "SELECT * FROM tblcomputers");
                                    while($comp = mysqli_fetch_array($compQuery)){
                                        $computerID = $comp['ID'];
                                        
                                        // Check if this computer is currently assigned to any user with an 'In' status
                                        $statusQuery = mysqli_query($con, "SELECT ID FROM tblusers WHERE ComputerName='$computerID' AND Status='In'");
                                        $isAssigned = mysqli_num_rows($statusQuery) > 0;
                                        
                                        $compLabel = htmlspecialchars($comp['ComputerName']).' - '.htmlspecialchars($comp['ComputerLocation']);

                                        if($isAssigned){
                                            // If assigned, disable the option and add an "(Assigned)" indicator
                                            echo '<option value="'.$computerID.'" disabled>'.$compLabel.' (Assigned)</option>';
                                        } else {
                                            // If not assigned, show as a normal, selectable option
                                            echo '<option value="'.$computerID.'">'.$compLabel.'</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" name="start_session" class="btn btn-primary btn-sm">Confirm & Start Session</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php } ?>