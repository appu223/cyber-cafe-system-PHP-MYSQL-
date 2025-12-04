<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login']))
{
    $adminuser=$_POST['username'];
    $password=md5($_POST['password']);
    $query=mysqli_query($con,"select ID from tbladmin where UserName='$adminuser' && Password='$password'");
    $ret=mysqli_fetch_array($query);
    if($ret>0){
        $_SESSION['ccmsaid']=$ret['ID'];
        header('location:dashboard.php');
    }
    else{
        $msg="Invalid Details.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <style>
        /* 🔥 Fullscreen Video Background */
        #myVideo {
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        /* 🔥 Center container */
        body, html {
            height: 100%;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        /* 🔥 Glass Effect Login Box */
        .login-box {
            width: 380px;
            min-height: 420px;
            padding: 40px 30px;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            color: #fff;
            text-align: center;
            animation: fadeIn 1.2s ease;
        }

        .login-box h3 {
            font-weight: 700;
            margin-bottom: 15px;
            letter-spacing: 1px;
            color: #fff;
        }

        .login-box hr {
            border: 0;
            height: 2px;
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
            margin: 15px 0 25px;
        }

        /* 🔥 Inputs */
        .form-control {
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 30px;
            padding: 12px 20px;
            margin-bottom: 15px;
            color: #fff;
        }
        .form-control::placeholder { color: #ddd; }

        /* 🔥 Buttons */
        .btn-login {
            width: 100%;
            padding: 12px;
            border-radius: 30px;
            border: none;
            background: linear-gradient(45deg, #06beb6, #48b1bf);
            font-weight: bold;
            color: #fff;
            transition: all .3s ease-in-out;
        }
        .btn-login:hover {
            background: linear-gradient(45deg, #48b1bf, #06beb6);
            transform: scale(1.05);
        }

        /* Back Button */
        .back-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 22px;
            border-radius: 25px;
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            color: #fff !important;
            font-weight: bold;
            transition: .3s;
        }
        .back-btn:hover {
            transform: translateY(-2px) scale(1.05);
            text-decoration: none;
            color: #fff;
            background: linear-gradient(45deg, #ff4b2b, #ff416c);
        }

        /* Small fade animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <!-- Background Video -->
    <video autoplay muted loop id="myVideo">
        <source src="images/pap2.mp4" type="video/mp4">
    </video>

    <!-- Login Box -->
    <div class="login-box">
        <h3>SIS-IT-SOLUATIONS</h3>
        <hr/>
        <form action="" method="post" name="login">
            <p style="font-size:16px; color:#ff8080;" align="center">
              <?php if($msg){ echo $msg; } ?>
            </p>
            <input type="text" class="form-control" placeholder="User Name" required name="username">
            <input type="password" class="form-control" placeholder="Password" required name="password">
            
            <div class="text-right mb-3">
                <a href="forgot-password.php" style="color:#ffd;">Forgot Password?</a>
            </div>
            
            <button type="submit" class="btn-login" name="login">Sign in</button>
            <br>
            <a href="http://localhost/ProjectFrontend/landing/sis/cafe/homepage-4.html" class="back-btn">
                <i class="fa fa-arrow-left"></i> Back to Home
            </a>
        </form>
    </div>

</body>
</html>
