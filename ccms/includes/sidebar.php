<?php
// Ensure session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Simulated admin session for demonstration
$_SESSION['ccmsaid'] = 1;
$adminid = $_SESSION['ccmsaid'];

// --- Database connection would go here ---
// Using a placeholder name for this example
$name = "Admin"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Modern CSS Reset */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7fc;
            /* Add padding to the top of the body to prevent content from being hidden by the fixed header */
            padding-top: 70px;
        }

        /* Main Navigation Bar Styling */
        .top-nav {
            background-color: #1a1a2e; /* A deep, professional navy blue */
            padding: 0 2rem;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: background-color 0.3s ease;
        }

        /* Animated Gradient Border */
        .top-nav::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #8E2DE2, #4A00E0, #03a9f4, #4A00E0, #8E2DE2);
            background-size: 300%;
            animation: gradient-flow 8s linear infinite;
        }

        @keyframes gradient-flow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Logo and Brand Name */
        .brand-logo {
            font-size: 1.5rem;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        .brand-logo i {
            margin-right: 10px;
            color: #e14eca;
        }

        /* Desktop Navigation Menu */
        .nav-menu {
            display: flex;
            align-items: center;
            list-style: none;
        }
        .nav-menu > li > a {
            color: #e0e0e0;
            text-decoration: none;
            padding: 0.7rem 1.1rem;
            margin: 0 0.25rem;
            display: block;
            border-radius: 6px;
            transition: background-color 0.2s ease-in-out, color 0.2s ease-in-out;
            font-weight: 500;
        }
        .nav-menu > li > a:hover, .nav-menu > li > a.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .nav-menu .fa-xs {
            margin-left: 5px;
            opacity: 0.7;
        }

        /* Dropdown Functionality (Click-based) */
        .dropdown { position: relative; }
        .dropdown-menu {
            display: none; /* Hidden by default */
            opacity: 0;
            visibility: hidden;
            position: absolute;
            top: 120%; /* Start slightly lower for animation */
            left: 0;
            background-color: #16213e;
            min-width: 230px;
            list-style: none;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.1);
            transition: opacity 0.3s ease, top 0.3s ease, visibility 0.3s;
        }
        .dropdown-menu.show {
            display: block;
            opacity: 1;
            visibility: visible;
            top: 100%; /* Animate to final position */
        }
        .dropdown-menu a {
            color: #e0e0e0;
            padding: 0.8rem 1.2rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .dropdown-menu a:hover {
            background-color: #8E2DE2;
            color: #fff;
        }
        .dropdown-menu li:first-child a { border-radius: 8px 8px 0 0; }
        .dropdown-menu li:last-child a { border-radius: 0 0 8px 8px; }

        /* User Actions Section */
        .right-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .user-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        /* Notification Dropdown Specifics */
        .notification-dropdown .dropdown-menu {
            right: 0;
            left: auto;
            width: 320px;
        }
        .notification-header {
            padding: 0.8rem 1.2rem;
            font-weight: 600;
            color: #fff;
            background-color: rgba(255,255,255,0.05);
        }
        .notification-item a { white-space: normal; }
        .notification-item i { width: 20px; text-align: center; }

        .notification-bell { position: relative; font-size: 1.3rem; }
        .notification-bell .count {
            position: absolute;
            top: -6px; right: -12px;
            background-color: #e74c3c;
            color: #fff;
            border-radius: 50%;
            width: 22px; height: 22px;
            font-size: 0.75rem;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 2px solid #1a1a2e;
            font-weight: bold;
        }

        /* Mobile Hamburger Menu */
        .hamburger {
            display: none;
            font-size: 1.8rem;
            background: none; border: none;
            color: #fff; cursor: pointer;
            padding: 0.5rem;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .nav-menu {
                display: none;
                flex-direction: column;
                align-items: flex-start;
                position: fixed;
                top: 70px;
                right: -100%; /* Start off-screen */
                width: 300px;
                height: calc(100% - 70px);
                background-color: #1a1a2e;
                padding: 1rem;
                box-shadow: -5px 0 15px rgba(0,0,0,0.2);
                transition: right 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            }
            .nav-menu.active {
                display: flex;
                right: 0; /* Slide in */
            }
            .nav-menu > li { width: 100%; }
            .nav-menu > li > a { margin: 0.2rem 0; }
            .dropdown-menu { position: static; display: none; background: #121222; box-shadow: none; border: none; }
            .dropdown.open .dropdown-menu { display: block; }

            .hamburger { display: block; }
        }
    </style>
</head>
<body>

<header class="top-nav">
    <a href="dashboard.php" class="brand-logo">
        <i class="fas fa-shield-alt"></i> SIS <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
    </a>

    <!-- Desktop Navigation -->
    <ul class="nav-menu" id="navMenu">
        <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle" aria-haspopup="true" aria-expanded="false"><i class="fas fa-laptop-code"></i> Computer <i class="fas fa-chevron-down fa-xs"></i></a>
            <ul class="dropdown-menu">
                <li><a href="add-computer.php"><i class="fas fa-plus-circle"></i> Add Computer</a></li>
                <li><a href="manage-computer.php"><i class="fas fa-tasks"></i> Manage Computer</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle" aria-haspopup="true" aria-expanded="false"><i class="fas fa-users"></i> Users <i class="fas fa-chevron-down fa-xs"></i></a>
            <!-- ALL USER FIELDS ARE NOW VISIBLE HERE -->
            <ul class="dropdown-menu">
                <li><a href="add-users.php"><i class="fas fa-user-plus"></i> Add User</a></li>
                <li><a href="manage-newusers.php"><i class="fas fa-user-clock"></i> Manage New Users</a></li>
                <li><a href="manage-olduser.php"><i class="fas fa-user-check"></i> View Old Users</a></li>
                <li><a href="view-allusers.php"><i class="fas fa-list"></i> All Users</a></li>
                <li><a href="user-filedownload-request.php"><i class="fas fa-file-import"></i> User Request</a></li>
                <li><a href="Afeedback.php"><i class="fas fa-comments"></i> User Feedback</a></li>
            </ul>
        </li>
        <li><a href="search.php"><i class="fas fa-search"></i> Search</a></li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle" aria-haspopup="true" aria-expanded="false"><i class="fas fa-chart-bar"></i> Reports <i class="fas fa-chevron-down fa-xs"></i></a>
            <ul class="dropdown-menu">
                <li><a href="session-history.php"><i class="fas fa-history"></i> Billing History</a></li>
                <li><a href="bwdates-report-ds.php"><i class="fas fa-calendar-alt"></i> Between Dates Report</a></li>
            </ul>
        </li>
        

    <!-- Right Section: User Actions & Mobile Toggle -->
    <div class="right-section">
        <div class="user-actions">
            <div class="dropdown notification-dropdown">
                <a href="#" class="dropdown-toggle notification-bell" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-bell"></i>
                    <span class="count">3</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="notification-header">You have 3 Notifications</li>
                    <li class="notification-item"><a href="#"><i class="fas fa-check-circle" style="color:#2ecc71;"></i> New user registered.</a></li>
                    <li class="notification-item"><a href="#"><i class="fas fa-info-circle" style="color:#3498db;"></i> Server #2 overloaded.</a></li>
                    <li class="notification-item"><a href="#"><i class="fas fa-exclamation-triangle" style="color:#f39c12;"></i> System restart required.</a></li>
                </ul>
            </div>
            <div class="dropdown">
                <a href="#" class="dropdown-toggle" aria-haspopup="true" aria-expanded="false"><i class="fas fa-user-circle"></i> Profile <i class="fas fa-chevron-down fa-xs"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="adminprofile.php"><i class="fas fa-user-edit"></i> My Profile</a></li>
                    <li><a href="change-password.php"><i class="fas fa-cog"></i> Change Password</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
        <button class="hamburger" id="hamburger" aria-label="Menu" aria-expanded="false">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');

    // --- CLICK-ACTIVATED DROPDOWN LOGIC ---
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const parentDropdown = this.parentElement;
            const menu = this.nextElementSibling;
            
            // Close all other open dropdowns
            document.querySelectorAll('.dropdown').forEach(otherDropdown => {
                if (otherDropdown !== parentDropdown) {
                    otherDropdown.classList.remove('open');
                    otherDropdown.querySelector('.dropdown-menu').classList.remove('show');
                    otherDropdown.querySelector('.dropdown-toggle').setAttribute('aria-expanded', 'false');
                }
            });

            // Toggle the current dropdown
            parentDropdown.classList.toggle('open');
            menu.classList.toggle('show');
            const isExpanded = menu.classList.contains('show');
            this.setAttribute('aria-expanded', isExpanded);
        });
    });

    // --- CLICK-AWAY TO CLOSE DROPDOWNS ---
    window.addEventListener('click', function(e) {
        document.querySelectorAll('.dropdown').forEach(dropdown => {
            if (!dropdown.contains(e.target)) {
                dropdown.classList.remove('open');
                dropdown.querySelector('.dropdown-menu').classList.remove('show');
                dropdown.querySelector('.dropdown-toggle').setAttribute('aria-expanded', 'false');
            }
        });
    });

    // --- MOBILE HAMBURGER MENU ---
    hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        const isExpanded = navMenu.classList.contains('active');
        hamburger.setAttribute('aria-expanded', isExpanded);
    });
});
</script>

</body>
</html>