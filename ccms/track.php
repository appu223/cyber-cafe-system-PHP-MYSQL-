<?php
session_start();
error_reporting(0); // Hide errors for a clean user interface

// --- DATABASE CONNECTION ---
// This connection is now primarily for the AJAX backend.
$db_host = "localhost";
$db_user = "root";
$db_pass = ""; // Default XAMPP password is empty
$db_name = "ccmsdb";

$con = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (mysqli_connect_errno()) {
    // This message is a fallback. The primary user feedback comes from the JS.
    die("Database connection failed. Please ensure the MySQL server is running.");
}

// --- AJAX BACKEND LOGIC ---
// This block now handles both tracking and live name search requests.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['query'])) {
    header('Content-Type: application/json');
    $query = mysqli_real_escape_string($con, $_POST['query']);
    $searchType = isset($_POST['searchType']) ? $_POST['searchType'] : 'track';

    $sql = "";
    if ($searchType === 'name_search' && !empty($query)) {
        // --- Live Search by Name ---
        // Searches for any user whose name contains the query text.
        $sql = "SELECT EntryID, UserName, Status FROM tblusers WHERE UserName LIKE '%$query%'";
    } else if ($searchType === 'track') {
        // --- Direct Tracking by ID/Mobile ---
        // Looks for an exact match for tracking purposes.
        $sql = "SELECT EntryID, UserName, Status, InTime FROM tblusers WHERE MobileNumber='$query' OR EntryID='$query'";
    }

    if (!empty($sql)) {
        $result = mysqli_query($con, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            $data = [];
            while ($row = mysqli_fetch_assoc($result)) {
                if(isset($row['InTime'])) {
                     $row['InTimeFormatted'] = date('M d, Y, h:i A', strtotime($row['InTime']));
                }
                $data[] = $row;
            }
            // For tracking, we expect one result. For search, it can be many.
            $response = ($searchType === 'track') ? $data[0] : $data;
            echo json_encode(['success' => true, 'data' => $response]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No results found.']);
        }
    } else {
        // Handle cases with empty query for name search
        echo json_encode(['success' => false, 'message' => 'Search term cannot be empty.']);
    }
    exit; // IMPORTANT: Stop script execution for AJAX requests
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track & Find User Status - SIS Computer Education</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #007BFF;
            --primary-hover: #0056b3;
            --success-color: #28a745;
            --info-color: #17a2b8;
            --pending-color: #ffc107;
            --background-color: #f4f7fc;
            --card-background: rgba(255, 255, 255, 0.9);
            --dark-section-bg: #111827;
            --dark-card-bg: #1f2937;
            --text-color: #333;
            --light-text-color: #e5e7eb;
            --border-color: #dee2e6;
            --border-radius: 12px;
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        #wrapper { width: 100%; max-width: 600px; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeInSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .track-form-container {
            background: var(--card-background);
            padding: 40px 35px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            border: 1px solid rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            text-align: center;
            animation: fadeInSlideUp 0.6s ease-out forwards;
        }
        .track-form-container h2 {
            margin-bottom: 2rem;
            color: var(--text-color);
            font-weight: 700;
        }
        .form-control-lg {
            height: 58px; font-size: 1.1rem; background: #f8f9fa; border: 1px solid var(--border-color);
            border-radius: 8px; transition: all 0.3s ease; text-align: center; font-weight: 500;
        }
        .form-control-lg:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.15); outline: none;
        }
        .btn {
            width: 100%; padding: 15px; font-size: 1.1rem; border: none; border-radius: 8px;
            font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: flex;
            align-items: center; justify-content: center; gap: 10px;
        }
        .btn-track { background: var(--primary-color); color: #fff; margin-top: 1rem; }
        .btn-track:hover { background: var(--primary-hover); transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 123, 255, 0.2); }
        .back-btn { background: transparent; color: #6c757d; margin-top: 1rem; text-decoration: none; }
        .back-btn:hover { background: #e9ecef; color: #5a6268; }

        /* --- LIVE SEARCH RESULTS --- */
        #live-search-results {
            margin-top: 20px;
            text-align: left;
            max-height: 300px;
            overflow-y: auto;
            animation: fadeIn 0.5s ease;
        }
        .user-result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .user-info .user-name { font-weight: 600; }
        .user-info .user-id { font-size: 0.85rem; color: #6c757d; }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
        }
        .status-in { background-color: var(--success-color); }
        .status-active { background-color: var(--info-color); }
        .status-pending { background-color: var(--pending-color); color: #333; }
        .status-default { background-color: #6c757d; }

        /* --- DETAILED TRACKING RESULT SECTION --- */
        #status-result-section {
            width: 100%; margin-top: 40px; display: none; animation: fadeInSlideUp 0.6s ease-out forwards;
        }
        /* (The rest of your detailed timeline CSS from the previous step goes here...) */
        .status-card { background: var(--dark-card-bg); padding: 35px; border-radius: var(--border-radius); border-left: 5px solid var(--primary-color); color: var(--light-text-color); box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3); }
        .status-card h3 { color: #fff; font-weight: 600; margin-bottom: 1.5rem; }
        .status-details strong { color: #9ca3af; } .status-details .value { color: #fff; font-weight: 500; } .status-details .status-value { color: var(--primary-color); font-weight: 700; }
        .status-timeline { list-style: none; padding-left: 0; margin-top: 2.5rem; position: relative; }
        .status-timeline::before { content: ''; position: absolute; left: 12px; top: 5px; bottom: 5px; width: 3px; background: #374151; border-radius: 2px; }
        .status-timeline li { position: relative; padding-left: 45px; margin-bottom: 2rem; } .status-timeline li:last-child { margin-bottom: 0; }
        .status-timeline li::before { content: ''; position: absolute; left: 0; top: 0; width: 26px; height: 26px; border-radius: 50%; background: #374151; border: 3px solid var(--dark-card-bg); transition: all 0.3s ease; }
        .status-timeline li.completed::before { background: var(--primary-color); background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3e%3cpath d='M12.736 3.97a.733.733 0 0 1 1.047 0c.286.286.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z'/%3e%3c/svg%3e"); background-position: center; background-size: 60%; background-repeat: no-repeat; }
        .status-timeline li strong { color: #f9fafb; font-size: 1.1rem; } .status-timeline li p { color: #d1d5db; margin-bottom: 0.2rem; font-size: 0.95rem; } .status-timeline .time { color: var(--primary-color); font-size: 0.9rem; font-weight: 500; }
    </style>
</head>

<body>
    <div id="wrapper">
        <div class="track-form-container">
            <h2>Track & Find User Status</h2>
            <form id="trackingForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="mb-3">
                    <input type="text" id="searchInput" class="form-control form-control-lg" name="query" placeholder="Enter Name, Mobile, or Entry ID" required>
                </div>
                <button type="submit" class="btn btn-track">
                     <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                    <span>Track / Find</span>
                </button>
            </form>
            <a href="http://localhost/ProjectFrontend/landing/sis/cafe/homepage-4.html" class="btn back-btn">← Back to Home</a>
            
            <!-- Container for Live Search Results -->
            <div id="live-search-results"></div>
        </div>

        <!-- Container for Detailed Tracking Result -->
        <section id="status-result-section">
            <div id="result-container"></div>
        </section>
    </div>

    <script>
    const searchInput = document.getElementById('searchInput');
    const trackingForm = document.getElementById('trackingForm');
    const liveResultsContainer = document.getElementById('live-search-results');
    const detailedResultSection = document.getElementById('status-result-section');
    const detailedResultContainer = document.getElementById('result-container');

    // --- LIVE SEARCH FUNCTIONALITY on key input ---
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        // If input contains letters, treat it as a name search.
        if (/[a-zA-Z]/.test(query)) {
            // Clear detailed view if user starts typing a name
            detailedResultSection.style.display = 'none';

            if (query.length > 1) { // Start search after 2 characters
                performSearch(query, 'name_search');
            } else {
                liveResultsContainer.innerHTML = '';
            }
        } else {
            // If only numbers, clear live search results, wait for form submission.
            liveResultsContainer.innerHTML = '';
        }
    });

    // --- TRACKING FUNCTIONALITY on form submission (Enter key or button click) ---
    trackingForm.addEventListener('submit', function(event) {
        event.preventDefault();
        const query = searchInput.value.trim();
        if (query) {
            // Always treat form submission as a direct track attempt
            performSearch(query, 'track');
        }
    });

    function performSearch(query, searchType) {
        const formData = new FormData();
        formData.append('query', query);
        formData.append('searchType', searchType);

        fetch(trackingForm.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (searchType === 'name_search') {
                    displayLiveResults(data.data);
                } else if (searchType === 'track') {
                    displayDetailedResult(data.data);
                }
            } else {
                // Handle no results
                if(searchType === 'name_search') {
                     liveResultsContainer.innerHTML = `<p style="text-align:center; color:#6c757d;">No users found matching "${escapeHTML(query)}".</p>`;
                } else {
                     displayDetailedResult(null); // This will show an error
                }
            }
        })
        .catch(error => console.error('Search Error:', error));
    }
    
    function displayLiveResults(users) {
        liveResultsContainer.innerHTML = ''; // Clear previous results
        detailedResultSection.style.display = 'none'; // Hide detailed view

        users.forEach(user => {
            const { statusBadge, statusText } = getStatusInfo(user.Status);
            const userItem = `
                <div class="user-result-item">
                    <div class="user-info">
                        <div class="user-name">${escapeHTML(user.UserName)}</div>
                        <div class="user-id">ID: ${escapeHTML(user.EntryID)}</div>
                    </div>
                    <span class="status-badge ${statusBadge}">${statusText}</span>
                </div>
            `;
            liveResultsContainer.innerHTML += userItem;
        });
    }

    function displayDetailedResult(result) {
        liveResultsContainer.innerHTML = ''; // Clear live results

        if (!result) {
            detailedResultContainer.innerHTML = `<div class="status-card" style="text-align:center; border-left-color: #dc3545;"><h3 style="color:#ff8a80;">Not Found</h3><p>No registration was found for the provided Mobile Number or Entry ID.</p></div>`;
            detailedResultSection.style.display = 'block';
            return;
        }

        const isCompleted = (result.Status === 'Active' || result.Status === 'In');
        const statusClass = isCompleted ? 'completed' : '';
        const secondStepTitle = isCompleted ? 'Account Activated' : 'Admin Review';
        const secondStepDesc = isCompleted ? 'This user account is active and ready.' : 'The registration is pending admin approval.';

        const resultHTML = `
            <div class="status-card">
                <h3>Status for Entry ID: <span class="value">${escapeHTML(result.EntryID)}</span></h3>
                <div class="status-details">
                    <p><strong>Username:</strong> <span class="value">${escapeHTML(result.UserName)}</span></p>
                    <p><strong>Current Status:</strong> <span class="status-value">${escapeHTML(result.Status)}</span></p>
                </div>
                <ul class="status-timeline">
                    <li class="completed">
                        <strong>Registration Submitted</strong>
                        <p>Initial registration details received.</p>
                        <span class="time">${escapeHTML(result.InTimeFormatted)}</span>
                    </li>
                    <li class="${statusClass}">
                        <strong>${secondStepTitle}</strong>
                        <p>${secondStepDesc}</p>
                    </li>
                </ul>
            </div>
        `;
        
        detailedResultContainer.innerHTML = resultHTML;
        detailedResultSection.style.display = 'block';
        detailedResultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function getStatusInfo(status) {
        switch (status) {
            case 'In': return { statusBadge: 'status-in', statusText: 'In Session' };
            case 'Active': return { statusBadge: 'status-active', statusText: 'Available' };
            case 'Pending': return { statusBadge: 'status-pending', statusText: 'Pending Review' };
            default: return { statusBadge: 'status-default', statusText: status };
        }
    }

    function escapeHTML(str) {
        const p = document.createElement("p");
        p.textContent = str;
        return p.innerHTML;
    }
    </script>
</body>
</html>