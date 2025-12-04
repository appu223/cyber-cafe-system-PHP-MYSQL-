<?php
session_start();
session_unset();
session_destroy();
// Just change this one line
header('location:index.php'); 
?>